<?php

	global $aTokenData, $aTokenRecord;
	// URL: /api/resource/id/action?filter=[filter]&sort=[sort]&limit=[limit]


	$sMethod = strtoupper($_SERVER['REQUEST_METHOD']);
	$aListColumns = [];
	$sListFilter = '';
	$sListSort = '';
	$sListLimit = '';

	$aPath = explode('/', trim(SELF_PATH, '/'));
	$sVersion = array_shift($aPath); // [api]
	$sResourceType = strtolower(trim(array_shift($aPath), '_')); // [resource]
	$sResourceTable = '#_' . $sResourceType;
	$aResourceAccess = null;
	$iResourceId = intval(array_shift($aPath) ?: 0); // [code/id]
	$sAction = (array_shift($aPath) ?: ''); // [action], if any


	// Detect request INPUT
	if($sInput = file_get_contents('php://input'))
	{
		if(in_array(substr($sInput, 0, 1), ['{', '['])) // JSON
		{
			$aInput = json_decode($sInput, true) ?: [];
		}
		else // POST
		{
			parse_str($sInput, $aInput);
		}
	}
	else
	{
		$aInput = $_POST;
	}



	// Detect filter/sort/limit
	if((($sMethod == 'GET') || ($sMethod == 'POST')) && empty($iResourceId))
	{
		$aListColumns = clsGet::getArray('columns');
		$sListFilter = clsGet::getText('filter');
		$sListSort = clsGet::getLowercase('sort');
		$sListLimit = clsGet::getLowercase('limit');
		$iListOffset = clsGet::getInt('offset');

		if(!empty($aInput['columns']) && is_array($aInput['columns']))
		{
			$aListColumns = $aInput['columns'];
		}

		if(!empty($aInput['filter']) && is_strnum($aInput['filter']))
		{
			$sListFilter = strval($aInput['filter']);
		}

		if(!empty($aInput['sort']) && is_strnum($aInput['sort']))
		{
			$sListSort = strval($aInput['sort']);
		}

		if(!empty($aInput['limit']) && is_strnum($aInput['limit']))
		{
			$sListLimit = strval($aInput['limit']);
		}
	}



	// Push debug information
	$aResponse = [
		'data' => [],
		'debug' => [
			'queries' => [],
			'api' => [
				'action' => $sAction,
				'columns' => $aListColumns,
				'endpoint' => SELF_PATH,
				'input' => $aInput,
				'filter' => $sListFilter,
				'limit' => $sListLimit,
				'method' => $sMethod,
				'resource_id' => $iResourceId ?: null,
				'resource_table' => $sResourceTable,
				'resource_type' => $sResourceType,
				'offset' => $iListOffset,
				'sort' => $sListSort,
				'token_data' => $aTokenData,
				'version' => $sVersion,
			],
		],
		'token_data' => $aTokenData,
	];



	// Reset invalid data
	if(empty($aInput['data']) || !is_array($aInput['data']))
	{
		$aInput['data'] = [];
	}



	// Error handling for request
	if(!in_array($sMethod, ['DELETE', 'GET', 'PATCH', 'POST', 'PUT']))
	{
		return clsJson::setError($aResponse, 'UNKNOWN_REQUEST_METHOD', 'Unknown request method: ' . $sMethod, __FILE__, __LINE__);
	}
	elseif(in_array($sMethod, ['DELETE', 'PATCH']) && empty($iResourceId))
	{
		return clsJson::setError($aResponse, 'UNKNOWN_RESOURCE_ID', 'For method ' . $sMethod . ', an resource ID is required.', __FILE__, __LINE__);
	}
	elseif(!preg_match('/^([a-z0-9_]+)$/', $sResourceType))
	{
		return clsJson::setError($aResponse, 'INVALID_RESOURCE_TYPE', 'Invalid resource type: ' . $sResourceType, __FILE__, __LINE__);
	}
	elseif(!clsDatabase::isColumn('#_' . $sResourceType, 'record_id'))
	{
		return clsJson::setError($aResponse, 'ILLEGAL_RESOURCE_TYPE', 'Illigal resource type: ' . $sResourceType, __FILE__, __LINE__);
	}



	// Validate access
	if($bRestrictedAccess = clsDatabase::isTable('#_user_api_access'))
	{
		$sCrud = 'X';

		if($sMethod == 'PUT') // CREATE
		{
			$sCrud = 'C';
		}
		elseif(($sMethod == 'GET') || ($sMethod == 'POST')) // READ
		{
			$sCrud = 'R';
		}
		elseif($sMethod == 'PATCH') // UPDATE
		{
			$sCrud = 'U';
		}
		elseif($sMethod == 'DELETE') // DELETE
		{
			$sCrud = 'D';
		}

		/*
			CRUD can be set generic for all resources 			- table_id = 0
			CRUD can be set generic for a specific record_id 	- table_id = [id]
		*/

		if($iResourceId)
		{
			$sql = "SELECT * FROM `#_user_api_access` WHERE (`table_name` = '" . clsString::escapeSql($sResourceTable) . "') AND ((`table_id` = '" . clsString::escapeSql($iResourceId) . "') OR (`table_id` = '0')) AND ((`user_id` = '" . clsString::escapeSql($aTokenData['user_id']) . "') OR (`user_id` = '0')) AND (`access` LIKE '%\"" . clsString::escapeSql($sCrud) . "\"%') ORDER BY `table_id` DESC, `user_id` DESC LIMIT 1;";
			clsJson::query($sql);
		}
		else
		{
			$sql = "SELECT * FROM `#_user_api_access` WHERE (`table_name` = '" . clsString::escapeSql($sResourceTable) . "') AND ((`user_id` = '" . clsString::escapeSql($aTokenData['user_id']) . "') OR (`user_id` = '0')) AND (`access` LIKE '%\"" . clsString::escapeSql($sCrud) . "\"%') ORDER BY `table_id` DESC, `user_id` DESC LIMIT 1;";
			clsJson::query($sql);
		}

		$aResponse['debug']['queries'][] = $sql;

		if($aResourceAccess = clsDatabase::getRecord($sql))
		{
			$aResourceAccess['access'] = clsJson::toArray($aResourceAccess['access']);
			$aResponse['debug']['api']['resource_access'] = $aResourceAccess;
		}
		elseif($iResourceId)
		{
			return clsJson::setError($aResponse, 'CRUD_DENIED', 'The requested CRUD action is not allowed for resource #' . ($iResourceId) . ' and/or user #' . $aTokenData['user_id'], __FILE__, __LINE__);
		}
		else
		{
			return clsJson::setError($aResponse, 'CRUD_DENIED', 'The requested CRUD action is not allowed for ' . ($sResourceTable) . ' resources and/or user #' . $aTokenData['user_id'], __FILE__, __LINE__);
		}
	}



	// Fetch resource
	if($iResourceId)
	{
		$sql = "SELECT * FROM `" . clsDatabase::escapeName($sResourceTable) . "` WHERE (`record_id` = '" . intval($iResourceId) . "') LIMIT 1;";
		clsJson::query($sql);

		if($aResource = clsDatabase::getRecord($sql, true))
		{
			$aResponse['debug']['queries'][] = $sql;
			$aResponse['data'] = protectRecord($aResource, $aResourceAccess);
		}
		else
		{
			return clsJson::setError($aResponse, 'UNKNOWN_RESOURCE_ID', 'Unknown resource ID: ' . $iResourceId, __FILE__, __LINE__);
		}
	}



	// Perform method
	if($sMethod == 'DELETE')
	{
		if(!empty($aResponse['data']['record_id']))
		{
			$sql = "DELETE FROM `" . clsDatabase::escapeName($sResourceTable) . "` WHERE (`record_id` = '" . intval($aResponse['data']['record_id']) . "') LIMIT 1;";
			clsJson::query($sql);
			clsDatabase::execute($sql, true);

			updateMetaUrl(false, $sResourceTable, $aResponse['data']['record_id']);
			$aResponse['debug']['queries'][] = $sql;
		}
		else
		{
			return clsJson::setError($aResponse, 'UNKNOWN_RESOURCE_ID', 'This resource has no valid id.', __FILE__, __LINE__);
		}
	}
	elseif(($sMethod == 'GET') || ($sMethod == 'POST'))
	{
		if(empty($iResourceId)) // Fetch list
		{
			$aResourceKeys = clsDatabase::getColumns($sResourceTable);

			$sQueryColumns = "";
			$sQueryFilter = "";
			$sQuerySort = "`record_id` ASC";
			$iQueryLimit = 100;
			$iQueryOffset = $iListOffset;

			// $aResponse['debug']['api']['query'] = [];
			// $aResponse['debug']['api']['query']['filter'] = $sQueryFilter;
			// $aResponse['debug']['api']['query']['sort'] = $sQuerySort;
			// $aResponse['debug']['api']['query']['limit'] = $iQueryLimit;
			// $aResponse['debug']['api']['query']['offset'] = $iQueryOffset;

			if($aListColumns)
			{
				$aListColumns = array_unique(array_filter($aListColumns));

				foreach($aListColumns as $sColumn)
				{
					if(clsDatabase::isColumn($sResourceTable, $sColumn))
					{
						$sQueryColumns .= ($sQueryColumns ? ', ' : '') . "`" . clsDatabase::escapeName($sColumn) . "`";
					}
				}
			}

			if($sListFilter && is_strnum($sListFilter))
			{
				// Filter keywords
				if($aRestrictedKeywords = clsDatabase::getRestrictedKeywords($sListFilter))
				{
					return clsJson::setError($aResponse, 'INVALID_FILTER', 'Filter contains restricted keyword(s): ' . implode(', ', $aRestrictedKeywords), __FILE__, __LINE__);
				}
				else
				{
					$sQueryFilter = $sListFilter;
				}
			}

			if($sListSort && is_strnum($sListSort))
			{
				if(preg_match('/^([a-zA-Z0-9_]+[:][a-zA-Z]+)([,;][a-zA-Z0-9_]+[:][a-zA-Z]+){0,}$/', $sListSort))
				{
					$aSort = explode(';', str_replace(',', ';', $sListSort));
					$sQuerySort = "";

					foreach($aSort as $s)
					{
						$a = explode(':', $s);

						if(in_array($a[0], $aResourceKeys))
						{
							$sQuerySort .= ($sQuerySort ? ", " : "") . "`" . clsDatabase::escapeName($a[0]) . "` " . ((substr($a[1], 0, 1) == 'd') ? "DESC" : "ASC");
						}
						else
						{
							return clsJson::setError($aResponse, 'UNKNOWN_SORT_COLUMN', 'Invalid sort column: ' . $a[0], __FILE__, __LINE__);
						}
					}
				}
				else
				{
					return clsJson::setError($aResponse, 'INVALID_SORT', 'Invalid sort: ' . $sListSort, __FILE__, __LINE__);
				}
			}

			if($sListLimit && is_strnum($sListLimit))
			{
				if(preg_match('/^([0-9]+)[,;]([0-9]+)$/', $sListLimit))
				{
					$aLimit = explode(';', str_replace(',', ';', $sListLimit));
					$iQueryLimit = intval($aLimit[0]) ?: 100;
					$iQueryOffset = intval($aLimit[1]);
				}
				elseif(preg_match('/^([0-9]+)$/', $sListLimit))
				{
					$iQueryLimit = intval($sListLimit) ?: 100;
				}
				else
				{
					return clsJson::setError($aResponse, 'INVALID_LIMIT', 'Invalid limit/offset: ' . $sListLimit, __FILE__, __LINE__);
				}
			}


			// Filter access by ID
			if($bRestrictedAccess)
			{
				if(is_zero($aResourceAccess['table_id']))
				{
					// All records are accessable, no need to filter
				}
				elseif(!empty($aResourceAccess['table_id'])) // ID
				{
					$sql = "SELECT DISTINCT `table_id` FROM `#_user_api_access` WHERE (`table_name` = '" . clsString::escapeSql($sResourceTable) . "') AND ((`user_id` = '" . $aTokenData['user_id'] . "') OR (`user_id` = '0')) AND (`access` LIKE '%\"R\"%') ORDER BY `table_id` ASC;";
					$aRecordIds = clsDatabase::getValues($sql);

					$sQueryFilter = ($sQueryFilter ? "(" . $sQueryFilter . ") AND " : "") . clsDatabase::getQueryIn($aRecordIds, 'record_id', true, true);
				}
			}

			$sql = "SELECT " . ($sQueryColumns ?: '*') . " FROM `" . clsDatabase::escapeName($sResourceTable) . "` WHERE (" . ($sQueryFilter ?: "1") . ") ORDER BY " . $sQuerySort . " LIMIT " . $iQueryLimit . " OFFSET " . $iQueryOffset . ";";
			clsJson::query($sql);

			if($aRecords = clsDatabase::getRecords($sql, true))
			{
				$aResponse['data'] = protectRecords($aRecords, $aResourceAccess);
			}
			elseif($sError = clsDatabase::getLastError())
			{
				return clsJson::setError($aResponse, 'INVALID_QUERY', $sError, __FILE__, __LINE__);
			}
			else
			{
				$aResponse['data'] = [];
			}
		}
	}
	elseif($sMethod == 'PATCH')
	{
		$aResourceKeys = array_keys($aResource);

		foreach($aInput['data'] as $k => $v)
		{
			if(!in_array($k, $aResourceKeys)) // Key exists
			{
				return clsJson::setError($aResponse, 'UNKNOWN_RESOURCE_KEY', 'Unknown resource key: ' . $k, __FILE__, __LINE__);
			}
			// elseif(in_array($k, ['record_id', 'record_created', 'record_updated']) || clsString::isHidden($k))
			// {
				// return clsJson::setError($aResponse, 'RESTRICTED_RESOURCE_KEY', 'Restricted resource key "' . $k . '"; this key cannot be updated.', __FILE__, __LINE__);
			// }
			elseif(!isInputValid($k, $v)) // Value is valid
			{
				return clsJson::setError($aResponse, 'INVALID_RESOURCE_VALUE', 'Invalid value for resource key "' . $k . '": ' . json_encode($v), __FILE__, __LINE__);
			}
		}

		if(clsDatabase::isColumn($sResourceTable, 'record_updated') && !array_key_exists('record_updated', $aInput['data']))
		{
			$aInput['data']['record_updated'] = TIMESTAMP_NOW;
		}

		if(!empty($aResponse['data']['record_id']))
		{
			$sql = "UPDATE `" . clsDatabase::escapeName($sResourceTable) . "` SET " . clsDatabase::getQueryValues($aInput['data']) . " WHERE (`record_id` = '" . intval($aResponse['data']['record_id']) . "') LIMIT 1;";
			clsJson::query($sql);

			clsDatabase::execute($sql);

			updateMetaUrl($aInput['data'], $sResourceTable, $aResponse['data']['record_id']);
			$aResponse['debug']['queries'][] = $sql;
		}
		else
		{
			return clsJson::setError($aResponse, 'UNKNOWN_RESOURCE_ID', 'This resource has no valid id.', __FILE__, __LINE__);
		}

		$aResponse['data'] = array_merge($aResource, $aInput['data'] ?: []);
	}
	elseif($sMethod == 'PUT')
	{
		$aResourceKeys = clsDatabase::getColumns('#_' . $sResourceType);

		foreach($aInput['data'] as $k => $v)
		{
			if(!in_array($k, $aResourceKeys)) // Key exists
			{
				return clsJson::setError($aResponse, 'UNKNOWN_RESOURCE_KEY', 'Unknown resource key: ' . $k, __FILE__, __LINE__);
			}
			// elseif(in_array($k, ['record_id', 'record_created', 'record_updated']))
			// {
				// unset($aInput['data'][$k]);
			// }
			elseif(!isInputValid($k, $v)) // Value is valid
			{
				return clsJson::setError($aResponse, 'INVALID_RESOURCE_VALUE', 'Invalid value for resource key "' . $k . '": ' . json_encode($v), __FILE__, __LINE__);
			}
		}

		if(clsDatabase::isColumn($sResourceTable, 'record_created') && !array_key_exists('record_created', $aInput['data']))
		{
			$aInput['data']['record_created'] = TIMESTAMP_NOW;
		}

		if(clsDatabase::isColumn($sResourceTable, 'record_updated') && !array_key_exists('record_updated', $aInput['data']))
		{
			$aInput['data']['record_updated'] = TIMESTAMP_NOW;
		}

		$sql = "INSERT INTO `" . clsDatabase::escapeName($sResourceTable) . "` SET " . clsDatabase::getQueryValues($aInput['data']) . ";";
		$iInsertId = clsDatabase::insert($sql);
		clsJson::query($sql);

		// http_response_code(201);
		updateMetaUrl($aInput['data'], $sResourceTable, $iInsertId);

		$sql = "SELECT * FROM `" . clsDatabase::escapeName($sResourceTable) . "` WHERE (`record_id` = '" . intval($iInsertId) . "') LIMIT 1;";
		$aResponse['data'] = protectRecord(clsDatabase::getRecord($sql), $aResourceAccess);
		clsJson::query($sql);
	}

	return $aResponse;


	function isInputValid($sKey, $xValue)
	{
		return true;
	}

	function updateMetaUrl($aData, $sTableName, $sTableId)
	{
		if($aData === false)
		{
			oUrl::unregister($sTableName, $sTableId);
		}
		elseif(array_key_exists('meta_url', $aData))
		{
			oUrl::register($aData['meta_url'], $sTableName, $sTableId, (isset($aData['sitemap_priority']) ? $aData['sitemap_priority'] : 0.5), (isset($aData['language']) ? $aData['language'] : null));
		}
	}

	function protectRecord($aRecord, $aResourceAccess = null)
	{
		if(!empty($aResourceAccess['protection']))
		{
			if($aProtection = clsJson::toArray($aResourceAccess['protection']))
			{
				if(!empty($aProtection['columns']))
				{
					foreach($aProtection['columns'] as $aColumn)
					{
						if(!empty($aColumn['protection_function']) && is_callable($aColumn['protection_function']))
						{
							if(!empty($aColumn['name']) && array_key_exists($aColumn['name'], $aRecord))
							{
								$aRecord[$aColumn['name']] = call_user_func_array($aColumn['protection_function'], [$aRecord[$aColumn['name']], $aRecord, $aColumn['protection_params'] ?? []]);
							}
						}
					}
				}
			}
		}
		
		return $aRecord;
	}

	function protectRecords($aRecords, $aResourceAccess = null)
	{
		if(empty($aResourceAccess['protection']))
		{
			return $aRecords;
		}

		$aResults = [];

		foreach($aRecords as $aRecord)
		{
			if($aRecord = protectRecord($aRecord, $aResourceAccess))
			{
				$aResults[] = $aRecord;
			}
		}

		return $aResults;
	}

	
	