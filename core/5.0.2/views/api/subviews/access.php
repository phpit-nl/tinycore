<?php

/*
	$sqlModeratorApiAccess = "CREATE TABLE IF NOT EXISTS `#_moderator_api_access` (
		`record_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
		`table_name` varchar(64) DEFAULT NULL,
		`table_id` int(11) UNSIGNED DEFAULT NULL,
		`access` varchar(32) NOT NULL DEFAULT '[\"C\",\"R\",\"U\",\"D\"]',
		`moderator_id` int(11) UNSIGNED DEFAULT NULL,
		PRIMARY KEY (`record_id`)
	);"
*/
/*
	$sqlUserApiAccess = "CREATE TABLE IF NOT EXISTS `#_user_api_access` (
		`record_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
		`table_name` varchar(64) DEFAULT NULL,
		`table_id` int(11) UNSIGNED DEFAULT NULL,
		`access` varchar(32) NOT NULL DEFAULT '[\"C\",\"R\",\"U\",\"D\"]',
		`user_id` int(11) UNSIGNED DEFAULT NULL,
		PRIMARY KEY (`record_id`)
	);"
*/

	global $aTokenData, $aTokenRecord;
	// URL: /api/access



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


	// Push debug information
	$aResponse = [
		'data' => [],
	];


	// Table Filter
	$sTableFilter = '';

	if(!empty($aInput['tables']))
	{
		$sTableNames = '';

		foreach($aInput['tables'] as $i => $sTableName)
		{
			if(substr($sTableName, 0, 2) == '#_')
			{
				$sTableNames .= ($sTableNames ? ", " : "") . "'" . clsDatabase::escapeSql($sTableName) . "'";
			}
		}

		if($sTableNames)
		{
			$sTableFilter = " AND (`table_name` IN (" . $sTableNames . "))";
		}
	}

	if(!empty($aTokenData['user_id']) && clsDatabase::isTable('#_user_api_access'))
	{
		$sql = "SELECT `table_name`, `table_id`, `access` FROM `#_user_api_access` WHERE ((`user_id` = '" . $aTokenData['user_id'] . "') OR (`user_id` = '0'))" . $sTableFilter . " ORDER BY `table_name` ASC, `table_id` ASC;";
		clsJson::query($sql);
	}
	elseif(!empty($aTokenData['moderator_id']) && clsDatabase::isTable('#_moderator_api_access'))
	{
		$sql = "SELECT `table_name`, `table_id`, `access` FROM `#_moderator_api_access` WHERE ((`moderator_id` = '" . $aTokenData['moderator_id'] . "') OR (`moderator_id` = '0'))" . $sTableFilter . " ORDER BY `table_name` ASC, `table_id` ASC;";
		clsJson::query($sql);
	}
	else
	{
		return clsJson::setError($aResponse, 'UNKNOWN_ACCESS_METHOD', 'This API has no CRUD restrictions on its recources/records.', __FILE__, __LINE__);
	}

	if($aRecords = clsDatabase::getRecords($sql))
	{
		foreach($aRecords as $aRecord)
		{
			$aResponse['data'][] = [
				'columns' => clsDatabase::getColumnDefinitions($aRecord['table_name'], true),
				'create' => clsDatabase::getTableCreate($aRecord['table_name']),
				'crud' => clsJson::toArray($aRecord['access']),
				'id' => $aRecord['table_id'] ?: null,
				'table' => $aRecord['table_name'],
				'type' => substr($aRecord['table_name'], 2),
			];
		}
	}

	return $aResponse;
