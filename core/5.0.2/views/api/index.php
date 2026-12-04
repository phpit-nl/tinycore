<?php

	if(!defined('API_SECRET'))
	{
		define('API_SECRET', 'd#xRzJ&qP2tfF5ZR#aJMXA^rFr^7MzWzhqFC4UzbV6r$tpr*uRTtyydnW7$3sk!Q');
	}

	if(!defined('API_SECRET') || empty(API_SECRET))
	{
		if(defined('DEBUG_MODE') && (DEBUG_MODE > 1))
		{
			return clsJson::setError([], 'API_DISABLED', 'API access is disabled for this application. API_SECRET are empty.', __FILE__< __LINE__);
		}
		else
		{
			return clsJson::setError([], 'API_DISABLED', 'API access is disabled for this application.', __FILE__< __LINE__);
		}
	}
	elseif(!defined('JWT_SECRET'))
	{
		define('JWT_SECRET', clsString::toHash('{"url":"' . ROOT_URL . '","secret":"' . API_SECRET . '"}'));
	}


	global $aTokenData, $aTokenRecord;
	$aTokenRecord = null;


	$sConfigFile = LOCAL_PATH . '/views/api/config.php';

	if(is_file($sConfigFile))
	{
		include_once($sConfigFile);
	}


	// Check requested view
	$sViewPath = '/views/api/subviews/default.php';
	$aSelfPath = explode('/', trim(SELF_PATH, '/'));
	$sResourceType = null;


	if(!empty($aSelfPath[0]))
	{
		if($aSelfPath[0] == 'api')
		{
			if(!empty($aSelfPath[1])) // Find subview
			{
				$sResourceType = clsString::toCode($aSelfPath[1], false);
				$sViewPath = '/views/api/subviews/' . clsString::toSlug($aSelfPath[1]) . '.php';
			}
		}
		else
		{
			$sResourceType = clsString::toCode($aSelfPath[0], false);
			$sViewPath = '/views/api/subviews/' . clsString::toSlug($aSelfPath[0]) . '.php';
		}
	}


	if(defined('LOCAL_PATH') && is_file(LOCAL_PATH . $sViewPath))
	{
		$sViewPath = LOCAL_PATH . $sViewPath;
	}
	elseif(defined('APPLICATION_PATH') && is_file(APPLICATION_PATH . $sViewPath))
	{
		$sViewPath = APPLICATION_PATH . $sViewPath;
	}
	elseif(defined('CORE_PATH') && is_file(CORE_PATH . $sViewPath))
	{
		$sViewPath = CORE_PATH . $sViewPath;
	}
	elseif($sResourceType && clsDatabase::isTable('#_' . $sResourceType))
	{
		$sViewPath = CORE_PATH . '/views/api/subviews/resources.php';
	}
	else
	{
		$sViewPath = CORE_PATH . '/views/api/subviews/unknown.php';
	}



	// Check for Authentication
	if(!in_array(clsFile::getName($sViewPath), ['login.php', 'ping.php', 'unknown.php']))
	{
		if($aTokenData = clsJson::validateToken($_POST, JWT_SECRET)) // Validate Token
		{
			// Token is valid
		}
		elseif(defined('SESSION_ENABLED') && SESSION_ENABLED && clsUser::getId()) // Signed in as user
		{
			// User is valid
			$sql = "SELECT * FROM #_user_tokens` WHERE (`session` = '" . clsString::escapeSql(session_id()) . "') AND (`user_id` = '" . clsUser::getId() . "') AND (`record_created` >= '" . TIMESTAMP_M1D . "') LIMIT 1;";
			$aTokenRecord = clsDatabase::getRecord($sql, true);
		}
		elseif(is_null($aTokenData))
		{
			if(clsDatabase::isTable('#_user_api_logs'))
			{
				$aRecordData = [
					'record_created' => TIMESTAMP_NOW,
					'email' => $sEmail,
					'ip' => clsBrowser::getIp(),
					'response' => [
						'status' => [
							'code' => 'TOKEN_MISSING',
							'description' => 'No token found in request.',
							'error' => true,
							'file' => __FILE__,
							'line' => __LINE__,
						]
					],
					'status' => 'TOKEN_MISSING',
				];

				clsDatabase::insertById('#_user_api_logs', null, $aRecordData);
			}

			return clsJson::setError([], 'TOKEN_MISSING', 'No token found in request.', __FILE__, __LINE__);
		}
		else
		{
			if(clsDatabase::isTable('#_user_api_logs'))
			{
				$aRecordData = [
					'record_created' => TIMESTAMP_NOW,
					'email' => $sEmail,
					'ip' => clsBrowser::getIp(),
					'response' => [
						'status' => [
							'code' => 'TOKEN_INVALID',
							'description' => 'Token was invalid or expired.',
							'error' => true,
							'file' => __FILE__,
							'line' => __LINE__,
						]
					],
					'status' => 'TOKEN_INVALID',
				];

				clsDatabase::insertById('#_user_api_logs', null, $aRecordData);
			}

			return clsJson::setError(['data' => $aTokenData], 'TOKEN_INVALID', 'Token was invalid or expired.', __FILE__, __LINE__);
		}
	}


	// Load requested view
	return include($sViewPath);
