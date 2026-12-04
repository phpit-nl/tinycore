<?php

	$aInput = [];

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

	$sEmail = clsArray::getLowercase($aInput, 'email');
	$sPassword = clsArray::getText($aInput, 'password');
	$aResponse = ['data' => []];

	if($sEmail && clsSyntax::isEmail($sEmail) && $sPassword && clsSyntax::isPassword($sPassword))
	{
		if($iUserId = clsUser::doLoginByEmail($sEmail, $sPassword))
		{
			$sExtraColumns = '';
			$sExtraFilter = '';
			$sIpFilter = '';

			if(clsDatabase::isColumn('#_users', 'role'))
			{
				$sExtraColumns .= ", `role` AS `user_role`";
				$sExtraFilter .= "(`role` = '@')";
			}

			if(clsDatabase::isColumn('#_users', 'roles'))
			{
				$sExtraColumns .= ", `roles` AS `user_roles`";
				$sExtraFilter .= ($sExtraFilter ? " OR " : "") . "(`roles` LIKE '\"@\"')";
			}

			if(clsDatabase::isColumn('#_users', 'user_ips'))
			{
				$sExtraColumns .= ", `user_ips`";
				$sIpFilter = " AND ((`user_ips` IS NULL) OR (`user_ips` LIKE '%\"" . clsDatabase::escapeSql(clsBrowser::getIp()) . "\"%'))";
			}

			// Fetch token data
			$sql = "SELECT `record_id` AS `user_id`, `email` AS `user_email`" . $sExtraColumns . " FROM `#_users` WHERE (`record_id` = '" . $iUserId . "') AND (`record_status` IN ('1', '2', '3', '4', '5', '6', '7')) AND (" . ($sExtraFilter ?: '1') . ")" . $sIpFilter . " LIMIT 1;";
			clsJson::query($sql);

			if($aTokenData = clsDatabase::getRecord($sql))
			{
				$aTokenData['session'] = null;

				if(defined('SESSION_ENABLED') && SESSION_ENABLED && session_id())
				{
					$aTokenData['session'] = session_id();
				}

				$aResponse['data'] = [
					'session' => $aTokenData['session'],
					'token' => clsJson::getToken($aTokenData, JWT_SECRET),
					'token_expire' => TIMESTAMP_P1H,
					'user_id' => $iUserId,
					'user_ip' => clsBrowser::getIp(),
				];

				$aResponse['status'] = [
					'code' => 'USER_VALID',
					'description' => 'User was validated.',
					'error' => false,
					'file' => __FILE__,
					'line' => __LINE__,
				];
			}
			else
			{
				$aResponse['status'] = [
					'code' => 'USER_INVALID',
					'description' => 'User invalid or disabled.',
					'error' => true,
					'file' => __FILE__,
					'line' => __LINE__,
				];
			}
		}
		elseif($iModeratorId = clsModerator::doLoginByEmail($sEmail, $sPassword))
		{
			$sExtraColumns = '';
			$sExtraFilter = '';

			if(clsDatabase::isColumn('#_moderators', 'role'))
			{
				$sExtraColumns .= ", `role` AS `moderator_role`";
				$sExtraFilter .= "(`role` = '@')";
			}

			if(clsDatabase::isColumn('#_moderators', 'roles'))
			{
				$sExtraColumns .= ", `roles` AS `moderator_roles`";
				$sExtraFilter .= ($sExtraFilter ? " OR " : "") . "(`roles` LIKE '\"@\"')";
			}

			if(clsDatabase::isColumn('#_moderators', 'moderator_ips'))
			{
				$sExtraColumns .= ", `moderator_ips`";
				$sIpFilter = " AND ((`moderator_ips` IS NULL) OR (`moderator_ips` LIKE '\"" . clsDatabase::escapeSql(clsBrowser::getIp()) . "\"'))";
			}

			// Fetch token data
			$sql = "SELECT `record_id` AS `moderator_id`, `email` AS `moderator_email`" . $sExtraColumns . " FROM `#_moderators` WHERE (`record_id` = '" . $iModeratorId . "') AND (`record_status` IN ('1', '2', '3', '4', '5', '6', '7')) AND (" . ($sExtraFilter ?: '1') . ")" . $sIpFilter . " LIMIT 1;";
			clsJson::query($sql);

			if($aTokenData = clsDatabase::getRecord($sql))
			{
				$aTokenData['session'] = null;

				if(defined('SESSION_ENABLED') && SESSION_ENABLED && session_id())
				{
					$aTokenData['session'] = session_id();
				}

				$aResponse['data'] = [
					'session' => $aTokenData['session'],
					'token' => clsJson::getToken($aTokenData, JWT_SECRET),
					'moderator_id' => $iModeratorId,
					'moderator_ip' => clsBrowser::getIp(),
				];
			}
			else
			{
				$aResponse['status'] = [
					'code' => 'MODERATOR_INVALID',
					'description' => 'Moderator invalid or disabled.',
					'error' => true,
					'file' => __FILE__,
					'line' => __LINE__,
				];
			}
		}
		else
		{
			$aResponse['status'] = [
				'code' => 'LOGIN_INVALID',
				'description' => 'Invalid email and/or password.',
				'error' => true,
				'file' => __FILE__,
				'line' => __LINE__,
			];
		}
	}
	else
	{
		$aResponse['status'] = [
			'code' => 'LOGIN_MISSING',
			'description' => 'Credentials are missing (email/password).',
			'error' => true,
			'file' => __FILE__,
			'line' => __LINE__,
		];
	}

	if(clsDatabase::isTable('#_user_api_logs'))
	{
		$aRecordData = [
			'record_created' => TIMESTAMP_NOW,
			'email' => $sEmail,
			'ip' => clsBrowser::getIp(),
			'response' => $aResponse,
			'status' => ($aResponse['status']['code'] ?? ''),
		];

		clsDatabase::insertById('#_user_api_logs', null, $aRecordData);
	}

	return $aResponse;
