<?php

	class clsUser
	{
		protected static $aRecordSettings = null;
		protected static $sUserModel = 'oUser';
		protected static $aUserRoles = ['U', 'M', 'A', 'S', '@'];
		protected static $sUserSession = 'user';
		protected static $sUserTable = '#_users';
		protected static $oUser = null;

		public static function debug(string $sText, string|false $sFile = false, int|false $iLine = false)
		{
			return static::message('debug', $sText, $sFile, $iLine);
		}

		public static function doInstall()
		{
			if(!clsDatabase::isTable(static::$sUserTable))
			{
				$sql = "CREATE TABLE `" . clsDatabase::escapeName(static::$sUserTable) . "` (
	`record_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`record_created` int(11) UNSIGNED DEFAULT NULL,
	`record_updated` int(11) UNSIGNED DEFAULT NULL,
	`record_status` tinyint(1) UNSIGNED DEFAULT NULL,
	`record_settings` longtext DEFAULT NULL,
	`name` varchar(50) DEFAULT NULL,
	`email` varchar(100) DEFAULT NULL,
	`email_validation_code` varchar(32) DEFAULT NULL,
	`password` varchar(255) DEFAULT NULL,
	`password_recovery_code` varchar(32) DEFAULT NULL,
	`phone` varchar(20) DEFAULT NULL,
	`role` varchar(1) DEFAULT NULL,
	`language` varchar(5) DEFAULT 'nl-nl',
	`login_timestamp` INT(11) UNSIGNED DEFAULT NULL,
	`failed_count` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`failed_timestamp` INT(11) UNSIGNED DEFAULT NULL,
	`failed_ip` TEXT DEFAULT NULL,
	`recover_code` VARCHAR(32) DEFAULT NULL,
	`recover_count` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`recover_timestamp` INT(11) UNSIGNED DEFAULT NULL,
	`register_code` VARCHAR(32) DEFAULT NULL,
	`register_count` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`register_timestamp` INT(11) UNSIGNED DEFAULT NULL,
	PRIMARY KEY (`record_id`),
	UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
				clsDatabase::execute($sql);

				$sql = "INSERT INTO `" . clsDatabase::escapeName(static::$sUserTable) . "` SET
`record_id` = '1',
`record_created` = '" . TIMESTAMP_Y2K . "',
`record_updated` = '" . TIMESTAMP_Y2K . "',
`record_status` = '1',
`name` = 'Martijn Wieringa',
`email` = 'me.wieringa@gmail.com',
`password` = 'df939cadc0a743a4c5fcd7128673f91529dc745ade15dab193926c44cb675da67fa45ce0f37e7aa953656d7bb7b268d48cada3cb5401356a75c066c059e4576c',
`phone` = '31641811343',
`role` = 'S',
`language` = 'nl-nl';";
				clsDatabase::execute($sql);
			}

			if(!clsDatabase::isTable('#_user_access_logs'))
			{
				$sql = "CREATE TABLE `#_user_access_logs` (
	`record_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`record_created` int(11) UNSIGNED DEFAULT NULL,
	`user_id` int(11) UNSIGNED DEFAULT NULL,
	`ip` varchar(64) DEFAULT NULL,
	`forwarded_ip` varchar(64) DEFAULT NULL,
	`browser` text DEFAULT NULL,
	`headers` text DEFAULT NULL,
	PRIMARY KEY (`record_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
				clsDatabase::execute($sql);
			}

			if(!clsDatabase::isTable('#_user_favorites'))
			{
				$sql = "CREATE TABLE `#_user_favorites` (
  `record_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `table_name` varchar(32) DEFAULT NULL,
  `table_id` int(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`record_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
				clsDatabase::execute($sql);
			}
		}

		public static function doLoginByEmail(string $sEmail, string|false $sPassword = false, bool $bCheckStatus = true)
		{
			static::doInstall();

			if(static::isFailed($sEmail))
			{
				clsDebug::quit(t('Too many login attempts. Please try again after: {0}', [date('H:i', strtotime('+6 minutes'))]), __FILE__, __LINE__);
			}

			if($sPassword === false)
			{
				$sql = "SELECT * FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`email` = '" . clsDatabase::escapeSql($sEmail) . "')" . ($bCheckStatus ? " AND (`record_status` IN ('1', '2', '3', '4', '5', '6', '7'))" : "") . " ORDER BY `record_id` ASC LIMIT 1;";
			}
			else
			{
				$sEncryptedPassword = clsString::toHash($sPassword);
				$sql = "SELECT * FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`email` = '" . clsDatabase::escapeSql($sEmail) . "') AND (`password` = '" . clsDatabase::escapeSql($sEncryptedPassword) . "')" . ($bCheckStatus ? " AND (`record_status` IN ('1', '2', '3', '4', '5', '6', '7'))" : "") . " ORDER BY `record_id` ASC LIMIT 1;";
			}

			if($aUser = clsDatabase::getRecord($sql))
			{
				static::setAccessLog($aUser);

				$_SESSION[static::$sUserSession]['record'] = $aUser;
				return $aUser['record_id'];
			}
			else
			{
				static::setFailed($sEmail);
			}

			return 0;
		}

		public static function doLoginById(int $iId, bool $bCheckStatus = true)
		{
			static::doInstall();

			$sql = "SELECT * FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`record_id` = '" . clsDatabase::escapeSql($iId) . "')" . ($bCheckStatus ? " AND (`record_status` IN ('1', '2', '3', '4', '5', '6', '7'))" : "") . " LIMIT 1;";
			if($aUser = clsDatabase::getRecord($sql))
			{
				static::setAccessLog($aUser);

				$_SESSION[static::$sUserSession]['record'] = $aUser;
				return $aUser['record_id'];
			}

			return 0;
		}

		public static function doLoginByUsername(string $sUsername, string|false $sPassword = false, bool $bCheckStatus = true)
		{
			static::doInstall();

			if(static::isFailed($sUsername))
			{
				clsDebug::quit(t('Too many login attempts. Please try again after: {0}', [date('H:i', strtotime('+6 minutes'))]), __FILE__, __LINE__);
			}

			if($sPassword === false)
			{
				$sql = "SELECT * FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`username` = '" . clsDatabase::escapeSql($sUsername) . "')" . ($bCheckStatus ? " AND (`record_status` IN ('1', '2', '3', '4', '5', '6', '7'))" : "") . " ORDER BY `record_id` ASC LIMIT 1;";
			}
			else
			{
				$sEncryptedPassword = clsString::toHash($sPassword);
				$sql = "SELECT * FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`username` = '" . clsDatabase::escapeSql($sUsername) . "') AND (`password` = '" . clsDatabase::escapeSql($sEncryptedPassword) . "')" . ($bCheckStatus ? " AND (`record_status` IN ('1', '2', '3', '4', '5', '6', '7'))" : "") . " ORDER BY `record_id` ASC LIMIT 1;";
			}

			if($aUser = clsDatabase::getRecord($sql))
			{
				static::setAccessLog($aUser);

				$_SESSION[static::$sUserSession]['record'] = $aUser;
				return $aUser['record_id'];
			}
			else
			{
				static::setFailed($sUsername);
			}

			return 0;
		}

		public static function doLogout()
		{
			$_SESSION[static::$sUserSession]['record']['record_id'] = 0;
			$_SESSION[static::$sUserSession]['record']['role'] = '';
			$_SESSION[static::$sUserSession]['record']['roles'] = null;
			// $_SESSION[static::$sUserSession]['settings'] = [];

			return true;
		}

		public static function doRecover(string $sEmail)
		{
			$sql = "SELECT `record_id` FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`email` = '" . clsDatabase::escapeSql($sEmail) . "') AND (`record_status` IN ('1', '2', '3', '4', '5', '6', '7')) LIMIT 1;";
			$iUserId = clsDatabase::getValue($sql);

			if(empty($iUserId))
			{
				return false;
			}

			$aRecordData = [
				'password_recovery_code' => clsRandom::getCode(32),
			];

			clsDatabase::updateById(static::$sUserTable, $iUserId, $aRecordData);


			// Send email validation code
			if($sModel = static::getModel())
			{
				$oUser = new $sModel($iUserId);
				$oUser->doMail('user-recover');
			}

			return $iUserId;
		}

		public static function doRegister(string $sEmail, string|false|null $sPassword = false, string|false|null $sName = false, bool $bEmailValidation = true)
		{
			$sql = "SELECT `record_id` FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`email` = '" . clsDatabase::escapeSql($sEmail) . "') LIMIT 1;";
			if(clsDatabase::isRecord($sql))
			{
				return false;
			}

			if(empty($sName))
			{
				$sName = $sEmail;
			}

			if(empty($sPassword))
			{
				$sEncryptedPassword = clsRandom::getCode(64);
			}
			else
			{
				$sEncryptedPassword = clsString::toHash($sPassword);
			}

			$aRecordData = [
				'record_created' => TIMESTAMP_NOW,
				'record_updated' => TIMESTAMP_NOW,
				'record_status' => 1,
				'name' => $sName ?: null,
				'email' => $sEmail ?: null,
				'email_validation_code' => null,
				'password' => $sEncryptedPassword,
				'password_recovery_code' => null,
				'role' => 'U',
			];

			if($bEmailValidation)
			{
				$aRecordData['email_validation_code'] = clsRandom::getCode(32);
			}

			$iInsertId = clsDatabase::insertById(static::$sUserTable, $aRecordData);

			// Send email validation code
			if($iInsertId && $bEmailValidation)
			{
				if($sModel = static::getModel())
				{
					$oUser = new $sModel($iInsertId);
					$oUser->doMail('user-register');
				}
			}

			return $iInsertId;
		}

		public static function error(string $sText, string|false $sFile = false, int|false $iLine = false)
		{
			return static::message('error', $sText, $sFile, $iLine);
		}

		public static function flushMessages()
		{
			$_SESSION[static::$sUserSession]['messages'] = [];
		}

		public static function get(array|string $sKey)
		{
			if(empty($_SESSION[static::$sUserSession]))
			{
				return null;
			}

			if(!empty($_SESSION[static::$sUserSession]['settings']) && array_key_exists($sKey, $_SESSION[static::$sUserSession]['settings']))
			{
				return $_SESSION[static::$sUserSession]['settings'][$sKey];
			}
			elseif(!empty($_SESSION[static::$sUserSession]['record']) && array_key_exists($sKey, $_SESSION[static::$sUserSession]['record']))
			{
				return $_SESSION[static::$sUserSession]['record'][$sKey];
			}

			if(is_null(static::$aRecordSettings))
			{
				if(!empty($_SESSION[static::$sUserSession]['record']['record_settings']))
				{
					static::$aRecordSettings = clsJson::toArray($_SESSION[static::$sUserSession]['record']['record_settings']);
				}
				else
				{
					static::$aRecordSettings = [];
				}
			}

			if(static::$aRecordSettings && array_key_exists($sKey, static::$aRecordSettings))
			{
				return static::$aRecordSettings[$sKey];
			}

			return null;
		}

		public static function getContentLanguage(bool $bFallback = false)
		{
			if(!empty($_SESSION[static::$sUserSession]['settings']['content_language']))
			{
				return $_SESSION[static::$sUserSession]['settings']['content_language'];
			}

			if($bFallback && !empty($_SESSION[static::$sUserSession]['settings']['language']))
			{
				return $_SESSION[static::$sUserSession]['settings']['language'];
			}

			return '';
		}

		// Cookie preferences
		public static function getCookie(string $sName)
		{
			if(empty($_SESSION[static::$sUserSession]['cookies']))
			{
				$_SESSION[static::$sUserSession]['cookies'] = [];
			}

			if(array_key_exists($sName, $_SESSION[static::$sUserSession]['cookies']))
			{
				return $_SESSION[static::$sUserSession]['cookies'][$sName];
			}

			return null;
		}

		public static function getCookies(array|string|null $aNames = null)
		{
			$aCookies = [];

			if($aNames && is_array($aNames))
			{
				foreach($aNames as $sName)
				{
					$aCookies[$sName] = static::getCookie($sName);
				}
			}
			elseif(!empty($_SESSION[static::$sUserSession]['cookies']))
			{
				$aCookies = $_SESSION[static::$sUserSession]['cookies'];
			}

			return $aCookies;
		}

		public static function getDebugData()
		{
			if(empty($_SESSION[static::$sUserSession]['record']))
			{
				return [];
			}

			return [
				'record_id' => $_SESSION[static::$sUserSession]['record']['record_id'],
				'name' => $_SESSION[static::$sUserSession]['record']['name'],
				'email' => $_SESSION[static::$sUserSession]['record']['email'],
				'role' => $_SESSION[static::$sUserSession]['record']['role'],
			];
		}

		public static function getEditLanguage(bool $bFallback = false)
		{
			if(!empty($_SESSION[static::$sUserSession]['settings']['content_language']))
			{
				return $_SESSION[static::$sUserSession]['settings']['content_language'];
			}

			if($bFallback && !empty($_SESSION[static::$sUserSession]['settings']['language']))
			{
				return $_SESSION[static::$sUserSession]['settings']['language'];
			}

			return '';
		}

		public static function getEmail()
		{
			if(!empty($_SESSION[static::$sUserSession]['record']['email']))
			{
				return $_SESSION[static::$sUserSession]['record']['email'];
			}
			elseif(!empty($_SESSION[static::$sUserSession]['settings']['email']))
			{
				return $_SESSION[static::$sUserSession]['settings']['email'];
			}

			return '';
		}

		public static function getFavorite(string $sTableName, int $iTableId)
		{
			if(static::getId() && clsDatabase::isTable('#_user_favorites') && clsDatabase::isTable($sTableName) && ($iTableId = intval($iTableId)))
			{
				$sql = "SELECT * FROM `#_user_favorites` WHERE (`user_id` = '" . static::getId() . "') AND (`table_name` = '" . clsString::escapeSql($sTableName) . "') AND (`table_id` = '" . $iTableId . "') LIMIT 1;";
				return clsDatabase::getRecord($sql);
			}

			return [];
		}

		public static function getFavoriteIds(string $sTableName, ?array $aTableIds = null)
		{
			if(static::getId() && clsDatabase::isTable('#_user_favorites') && clsDatabase::isTable($sTableName))
			{
				$sql = "SELECT `table_id` FROM `#_user_favorites` WHERE (`user_id` = '" . static::getId() . "') AND (`table_name` = '" . clsString::escapeSql($sTableName) . "')" . (is_array($aTableIds) ? " AND " . clsDatabase::getQueryIn($aTableIds, 'table_id', true, true) : "") . " ORDER BY `table_id` ASC;";
				return clsDatabase::getValues($sql);
			}

			return [];
		}

		public static function getFavorites(string $sTableName, ?array $aTableIds = null)
		{
			if(static::getId() && clsDatabase::isTable('#_user_favorites') && clsDatabase::isTable($sTableName))
			{
				$sql = "SELECT * FROM `#_user_favorites` WHERE (`user_id` = '" . static::getId() . "') AND (`table_name` = '" . clsString::escapeSql($sTableName) . "')" . (is_array($aTableIds) ? " AND " . clsDatabase::getQueryIn($aTableIds, 'table_id', true, true) : "") . " ORDER BY `table_id` ASC;";
				return clsDatabase::getRecords($sql);
			}

			return [];
		}

		public static function getId()
		{
			return static::getRecordId();
		}

		public static function getLanguage()
		{
			if(!empty($_SESSION[static::$sUserSession]['settings']['language']))
			{
				return $_SESSION[static::$sUserSession]['settings']['language'];
			}
			elseif(!empty($_SESSION[static::$sUserSession]['record']['language']))
			{
				return $_SESSION[static::$sUserSession]['record']['language'];
			}

			return '';
		}

		public static function getMessages(bool $bFlushMessages = false)
		{
			$aMessages = [];

			if(isset($_SESSION[static::$sUserSession]['messages']) && is_array($_SESSION[static::$sUserSession]['messages']) && sizeof($_SESSION[static::$sUserSession]['messages']))
			{
				$aMessages = $_SESSION[static::$sUserSession]['messages'];
			}

			if($bFlushMessages)
			{
				static::flushMessages();
			}

			return $aMessages;
		}

		public static function getMessagesHtml(bool $bFlushMessages = true)
		{
			$sHtml = '';

			if(isset($_SESSION[static::$sUserSession]['messages']) && is_array($_SESSION[static::$sUserSession]['messages']) && sizeof($_SESSION[static::$sUserSession]['messages']))
			{
				foreach($_SESSION[static::$sUserSession]['messages'] as $k => $v)
				{
					$sMessage = clsHtml::escapeHtml($v['text']);

					if(!empty($v['file']) && defined('DEBUG_MODE') && DEBUG_MODE)
					{
						$sMessage .= '<code>DEBUG: ' . clsFile::getRelativePath($v['file'], false, true) . ':' . $v['line'] . '</code>';
					}

					$sHtml .= '<div class="user-message user-message-' . $v['type'] . '">' . $sMessage . '</div>';
				}
			}

			if($sHtml)
			{
				$sHtml = '<div class="user-messages">' . $sHtml . '</div>';
			}

			if($bFlushMessages)
			{
				static::flushMessages();
			}

			return $sHtml;
		}

		// See if MFA is enabled for the current user model.
		// 0: Disabled MFA
		// 1: Enabled MFA (Required)
		// 2: Enabled MFA (Optional)
		public static function isMFA(array $aParams = [])
		{
			if(defined('MFA_MODE') && !is_null(MFA_MODE))
			{
				return MFA_MODE;
			}

			if($sModel = static::getModel())
			{
				if(is_callable([$sModel, 'isMFA']))
				{
					return $sModel::isMFA($aParams);
				}
			}

			return null;
		}

		public static function getInitials()
		{
			if($sName = static::getName())
			{
				$aParts = explode(' ', $sName);
				$sInitials = '';

				foreach($aParts as $sPart)
				{
					$sChar = substr($sPart, 0, 1);

					if(ctype_upper($sChar)) // uppercase?
					{
						$sInitials .= $sChar;
					}
				}

				return substr($sInitials, 0, 2);
			}

			return '';
		}

		public static function getModel()
		{
			return static::$sUserModel ?: 'oUser';
		}

		public static function getName()
		{
			if(!empty($_SESSION[static::$sUserSession]['record']['name']))
			{
				return $_SESSION[static::$sUserSession]['record']['name'];
			}
			elseif(!empty($_SESSION[static::$sUserSession]['settings']['name']))
			{
				return $_SESSION[static::$sUserSession]['settings']['name'];
			}

			return '';
		}

		public static function getPhone(string|false $sFormat = false)
		{
			$sPhone = '';

			if(!empty($_SESSION[static::$sUserSession]['record']['phone']))
			{
				$sPhone = $_SESSION[static::$sUserSession]['record']['phone'];
			}
			elseif(!empty($_SESSION[static::$sUserSession]['settings']['phone']))
			{
				$sPhone = $_SESSION[static::$sUserSession]['settings']['phone'];
			}

			if($sPhone && $sFormat)
			{
				$sPhone = clsString::toPhone($sPhone, $sFormat);
			}

			return $sPhone;
		}

		public static function getRecordId()
		{
			if(!empty($_SESSION[static::$sUserSession]['record']['record_id']))
			{
				return $_SESSION[static::$sUserSession]['record']['record_id'];
			}

			return 0;
		}

		public static function getRole()
		{
			if(!empty($_SESSION[static::$sUserSession]['record']['roles']))
			{
				return preg_replace('/([^a-zA-Z]+)/', '', $_SESSION[static::$sUserSession]['record']['roles']);
			}
			elseif(!empty($_SESSION[static::$sUserSession]['record']['role']))
			{
				return strtoupper($_SESSION[static::$sUserSession]['record']['role']);
			}

			return (static::getId() ? 'U' : null);
		}

		public static function getRoleName(array|string|false $sRole = false)
		{
			if($sRole === false)
			{
				$sRole = static::getRole();
			}

			if(is_array($sRole))
			{
				$sRole = implode('', $sRole);
			}

			if(is_string($sRole))
			{
				$sRole = substr($sRole, 0, 1);

				if(in_array($sRole, static::$aUserRoles))
				{
					return clsLanguage::getText('default', 'USER:' . $sRole);
				}
			}

			return '';
		}

		public static function getRoleOptions(?array $aRoles = null, bool $bRequired = true, bool $bSortByLabel = false)
		{
			$aOptions = [];

			if(!is_array($aRoles))
			{
				$aRoles = static::$aUserRoles;
			}

			foreach($aRoles as $v)
			{
				if(in_array($v, static::$aUserRoles))
				{
					$aOptions[] = array('label' => clsLanguage::getText('default', 'USER:' . $v) . ((DEBUG_MODE > 2) ? ' (' . $v . ')' : ''), 'value' => $v);
				}
			}

			$iCount = sizeof($aOptions);

			if($bSortByLabel && ($iCount > 1))
			{
				$aOptions = clsCollection::sortByLabel($aOptions);
			}

			if(!$bRequired || ($iCount < 1))
			{
				array_unshift($aOptions, array('label' => '-', 'value' => ''));
			}

			return $aOptions;
		}

		public static function getRoleValues()
		{
			return static::$aUserRoles;
		}

		public static function getSettings()
		{
			return (empty($_SESSION[static::$sUserSession]['settings']) ? [] : $_SESSION[static::$sUserSession]['settings']);
		}

		public static function getSystemLanguage(bool $bFallback = false)
		{
			if(!empty($_SESSION[static::$sUserSession]['settings']['system_language']))
			{
				return $_SESSION[static::$sUserSession]['settings']['system_language'];
			}

			if($bFallback && !empty($_SESSION[static::$sUserSession]['settings']['language']))
			{
				return $_SESSION[static::$sUserSession]['settings']['language'];
			}

			return '';
		}

		public static function getTextSize()
		{
			if($oUser = static::getUser())
			{
				return $oUser->i('text_size') ?: 100; // Default: 100%
			}

			return 100;
		}

		public static function getUser()
		{
			if($iUserId = static::getId())
			{
				if($sModel = static::getModel())
				{
					if(is_null(static::$oUser))
					{
						if(method_exists($sModel, 'getInstanceById'))
						{
							static::$oUser = $sModel::getInstanceById($iUserId);
						}
						elseif(method_exists($sModel, 'getResourceById'))
						{
							static::$oUser = $sModel::getResourceById($iUserId);
						}
					}

					return static::$oUser;
				}
			}

			return null;
		}

		public static function hasMessages()
		{
			return sizeof($_SESSION[static::$sUserSession]['messages']);
		}

		public static function isFailed(string $sUsername, int $iCount = 5)
		{
			$iRecordId = false;

			if(clsDatabase::isColumn(static::$sUserTable, 'failed_count') && clsDatabase::isColumn(static::$sUserTable, 'failed_timestamp') && clsDatabase::isColumn(static::$sUserTable, 'failed_ip'))
			{
				if(clsDatabase::isColumn(static::$sUserTable, 'username'))
				{
					$sql = "SELECT `record_id` FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`username` = '" . clsDatabase::escapeSql($sUsername) . "') AND (`failed_count` >= '" . intval($iCount) . "') AND (`failed_timestamp` >= '" . TIMESTAMP_M5I . "') LIMIT 1;";
					$iRecordId = clsDatabase::getValue($sql);
				}
				elseif(clsDatabase::isColumn(static::$sUserTable, 'email') && clsSyntax::isEmail($sUsername))
				{
					$sql = "SELECT `record_id` FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`email` = '" . clsDatabase::escapeSql($sUsername) . "') AND (`failed_count` >= '" . intval($iCount) . "') AND (`failed_timestamp` >= '" . TIMESTAMP_M5I . "') LIMIT 1;";
					$iRecordId = clsDatabase::getValue($sql);
				}
			}

			return $iRecordId;
		}

		public static function isFavorite(string $sTableName, int $iTableId)
		{
			if(static::getId() && clsDatabase::isTable('#_user_favorites') && clsDatabase::isTable($sTableName) && ($iTableId = intval($iTableId)))
			{
				if(static::getFavorite($sTableName, $iTableId))
				{
					return true;
				}
			}

			return false;
		}

		public static function isFavoriteUrl(string $sUrl)
		{
			if(clsString::startsWith($sUrl, ROOT_URL))
			{
				$sUrl = substr($sUrl, strlen(ROOT_URL));
			}

			$sql = "SELECT `table_name`, `table_id` FROM `#_urls` WHERE (`url` = '" . clsString::escapeSql($sUrl) . "') LIMIT 1;";
			if($aUrl = clsDatabase::getRecord($sql))
			{
				return static::isFavorite($aUrl['table_name'], $aUrl['table_id']);
			}

			return false;
		}

		public static function isRegistered(string $sEmail)
		{
			$sql = "SELECT `record_id` FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`email` = '" . clsString::escapeSql($sEmail) . "') LIMIT 1;";
			return clsDatabase::getValue($sql);
		}

		public static function isRole(array|string $aRoles, bool $bMatchAll = false)
		{
			if(is_string($aRoles))
			{
				$aRoles = str_split(strtoupper($aRoles));
			}

			$aUserRoles = str_split(static::getRole());

			if($bMatchAll)
			{
				foreach($aUserRoles as $sRole)
				{
					if(!in_array($sRole, $aRoles))
					{
						return false;
					}
				}

				return true;
			}
			else
			{
				foreach($aUserRoles as $sRole)
				{
					if(in_array($sRole, $aRoles))
					{
						return true;
					}
				}
			}

			return false;
		}

		public static function message(string $sType, object|array|string $sText, string|false $sFile = false, int|false $iLine = false)
		{
			if(DEBUG_MODE || ($sType != 'debug'))
			{
				if(is_array($sText) || is_object($sText))
				{
					$sText = clsDebug::arrayToString($sText);
				}

				if(!isset($_SESSION[static::$sUserSession]['messages']) || !is_array($_SESSION[static::$sUserSession]['messages']))
				{
					$_SESSION[static::$sUserSession]['messages'] = [];
				}

				// Add message to debug queue
				$_SESSION[static::$sUserSession]['messages'][] = array('type' => strval($sType), 'text' => $sText, 'file' => $sFile, 'line' => $iLine);

				return true;
			}
		}

		public static function notice(string $sText, string|false $sFile = false, int|false $iLine = false)
		{
			return static::message('notice', $sText, $sFile, $iLine);
		}

		public static function query(string $sQuery, string|false $sFile = false, int|false $iLine = false)
		{
			return static::message('debug', clsDatabase::formatQuery($sQuery, true), $sFile, $iLine);
		}

		public static function removeFavorite(string $sTableName, int $iTableId)
		{
			if(static::getId() && clsDatabase::isTable('#_user_favorites') && clsDatabase::isTable($sTableName) && ($iTableId = intval($iTableId)))
			{
				if($aRecord = static::getFavorite($sTableName, $iTableId))
				{
					clsDatabase::deleteById('#_user_favorites', $aRecord['record_id']);
				}

				return true;
			}

			return false;
		}

		public static function set(string $sKey, $xValue = null)
		{
			$_SESSION[static::$sUserSession]['settings'][$sKey] = $xValue;
		}

		public static function setAccessLog(array $aUser)
		{
			$aRecordData = [];

			if(!empty($aUser['record_id']) && clsDatabase::isColumn(static::$sUserTable, 'login_timestamp'))
			{
				$aRecordData['login_timestamp'] = TIMESTAMP_NOW;
			}

			if(clsDatabase::isColumn(static::$sUserTable, 'failed_count') && clsDatabase::isColumn(static::$sUserTable, 'failed_timestamp') && clsDatabase::isColumn(static::$sUserTable, 'failed_ip'))
			{
				$aRecordData['failed_count'] = 0;
				// $aRecordData['failed_timestamp'] = 0;
				$aRecordData['failed_ip'] = null;
			}

			if($aRecordData)
			{
				clsDatabase::updateById('#_users', $aUser['record_id'], $aRecordData);
			}

			if(clsDatabase::isTable('#_user_access_logs'))
			{
				$aRecordData = [
					'record_created' => TIMESTAMP_NOW,
					'user_id' => $aUser['record_id'],
					'ip' => clsBrowser::getIp(),
					'forwarded_ip' => clsBrowser::getForwardedIp(),
					'browser' => clsBrowser::getInfo(),
					'headers' => clsBrowser::getHeaders(),
				];

				clsDatabase::insertById('#_user_access_logs', null, $aRecordData);
			}

			return false;
		}

		public static function setFailed(mixed $sUsername)
		{
			if(!empty($sUsername) && clsDatabase::isColumn(static::$sUserTable, 'failed_count') && clsDatabase::isColumn(static::$sUserTable, 'failed_timestamp'))
			{
				if(clsDatabase::isColumn(static::$sUserTable, 'username') && is_string($sUsername))
				{
					$sql = "UPDATE `" . clsDatabase::escapeName(static::$sUserTable) . "` SET `failed_count` = (`failed_count` + 1), `failed_timestamp` = '" . TIMESTAMP_NOW . "' WHERE (`username` = '" . clsDatabase::escapeSql($sUsername) . "') LIMIT 1;";
					clsDatabase::execute($sql);
				}
				elseif(clsDatabase::isColumn(static::$sUserTable, 'email') && clsSyntax::isEmail($sUsername))
				{
					$sql = "UPDATE `" . clsDatabase::escapeName(static::$sUserTable) . "` SET `failed_count` = (`failed_count` + 1), `failed_timestamp` = '" . TIMESTAMP_NOW . "' WHERE (`email` = '" . clsDatabase::escapeSql($sUsername) . "') LIMIT 1;";
					clsDatabase::execute($sql);
				}
			}
		}

		public static function setContentLanguage(mixed $sContentLanguage)
		{
			$_SESSION[static::$sUserSession]['settings']['content_language'] = (is_string($sContentLanguage) ? clsString::toSlug($sContentLanguage) : null);
		}

		public static function setCookie(string $sName, $xValue = null)
		{
			if(empty($_SESSION[static::$sUserSession]['cookies']))
			{
				$_SESSION[static::$sUserSession]['cookies'] = [];
			}

			$_SESSION[static::$sUserSession]['cookies'][$sName] = $bCookies;
		}

		public static function setFavorite(string $sTableName, int $iTableId)
		{
			if(static::getId() && clsDatabase::isTable('#_user_favorites') && clsDatabase::isTable($sTableName) && ($iTableId = intval($iTableId)))
			{
				if(!static::getFavorite($sTableName, $iTableId))
				{
					$aRecordData = [
						'user_id' => clsUser::getId(),
						'table_name' => $sTableName,
						'table_id' => $iTableId,
					];

					clsDatabase::insertById('#_user_favorites', $aRecordData);
				}

				return true;
			}

			return false;
		}

		public static function setLanguage(mixed $sSytemLanguage = 'en-us', string|bool $sContentLanguage = false)
		{
			$_SESSION[static::$sUserSession]['settings']['language'] = (is_string($sSytemLanguage) ? clsString::toSlug($sSytemLanguage) : null);
			$_SESSION[static::$sUserSession]['settings']['system_language'] = (is_string($sSytemLanguage) ? clsString::toSlug($sSytemLanguage) : null);

			if($sContentLanguage === true)
			{
				$_SESSION[static::$sUserSession]['settings']['content_language'] = (is_string($sSytemLanguage) ? clsString::toSlug($sSytemLanguage) : null);
			}
			elseif(is_string($sContentLanguage))
			{
				$_SESSION[static::$sUserSession]['settings']['content_language'] = (is_string($sContentLanguage) ? clsString::toSlug($sContentLanguage) : null);
			}
		}

		public static function setModel(string $sModel = 'oUser')
		{
			if(class_exists($sModel, false))
			{
				static::$sUserModel = $sModel;
				static::$sUserSession = $sModel::getResourceSlug();
				static::$sUserTable = $sModel::getResourceTable();

				if($aOptions = $sModel::getRoleOptions())
				{
					static::$aUserRoles = clsOptions::getValues($aOptions);
				}
			}
			else
			{
				clsDebug::quit('Unknown class/model: ' . $sModel, __FILE__, __LINE__);
			}
		}

		public static function setRoleOptions(mixed $aRoleOptions)
		{
			if($aRoleOptions && is_array($aRoleOptions))
			{
				static::$aUserRoles = [];

				foreach($aRoleOptions as $aOption)
				{
					static::$aUserRoles[] = $aOption['value'];
				}
			}
		}

		public static function setRoleValues(array $aRoles)
		{
			static::$aUserRoles = $aRoles;
		}

		public static function setSystemLanguage(mixed $sSystemLanguage)
		{
			$_SESSION[static::$sUserSession]['settings']['language'] = (is_string($sSystemLanguage) ? clsString::toSlug($sSystemLanguage) : null);
			$_SESSION[static::$sUserSession]['settings']['system_language'] = (is_string($sSystemLanguage) ? clsString::toSlug($sSystemLanguage) : null);
		}

		public static function setTextSize(int $iTextSize)
		{
			if($oUser = static::getUser())
			{
				$oUser->setTextSize($iTextSize);
			}
		}

		public static function success(string $sText, string|false $sFile = false, int|false $iLine = false)
		{
			return static::message('success', $sText, $sFile, $iLine);
		}

		public static function testLoginByEmail(string $sEmail, string|false $sPassword = false, bool $bCheckStatus = true)
		{
			if($sPassword === false)
			{
				$sql = "SELECT `record_id` FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`email` = '" . clsDatabase::escapeSql($sEmail) . "')" . ($bCheckStatus ? " AND (`record_status` IN ('1', '2', '3', '4', '5', '6', '7'))" : "") . " ORDER BY `record_id` ASC LIMIT 1;";
			}
			else
			{
				$sEncryptedPassword = clsString::toHash($sPassword);
				$sql = "SELECT `record_id` FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`email` = '" . clsDatabase::escapeSql($sEmail) . "') AND (`password` = '" . clsDatabase::escapeSql($sEncryptedPassword) . "')" . ($bCheckStatus ? " AND (`record_status` IN ('1', '2', '3', '4', '5', '6', '7'))" : "") . " ORDER BY `record_id` ASC LIMIT 1;";
			}

			if($aUser = clsDatabase::getRecord($sql))
			{
				return $aUser['record_id'];
			}

			return 0;
		}

		public static function testLoginByUsername(string $sUsername, string|false $sPassword = false, bool $bCheckStatus = true)
		{
			if($sPassword === false)
			{
				$sql = "SELECT `record_id` FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`username` = '" . clsDatabase::escapeSql($sUsername) . "')" . ($bCheckStatus ? " AND (`record_status` IN ('1', '2', '3', '4', '5', '6', '7'))" : "") . " ORDER BY `record_id` ASC LIMIT 1;";
			}
			else
			{
				$sEncryptedPassword = clsString::toHash($sPassword);
				$sql = "SELECT `record_id` FROM `" . clsDatabase::escapeName(static::$sUserTable) . "` WHERE (`username` = '" . clsDatabase::escapeSql($sUsername) . "') AND (`password` = '" . clsDatabase::escapeSql($sEncryptedPassword) . "')" . ($bCheckStatus ? " AND (`record_status` IN ('1', '2', '3', '4', '5', '6', '7'))" : "") . " ORDER BY `record_id` ASC LIMIT 1;";
			}

			if($aUser = clsDatabase::getRecord($sql))
			{
				return $aUser['record_id'];
			}

			return 0;
		}

		public static function toggleFavorite(string $sTableName, int $iTableId)
		{
			if(static::getId() && clsDatabase::isTable('#_user_favorites') && clsDatabase::isTable($sTableName) && ($iTableId = intval($iTableId)))
			{
				if($aRecord = static::getFavorite($sTableName, $iTableId)) // Delete
				{
					clsDatabase::deleteById('#_user_favorites', $aRecord['record_id']);
					return 2;
				}
				else // Insert
				{
					$aRecordData = [
						'user_id' => clsUser::getId(),
						'table_name' => $sTableName,
						'table_id' => $iTableId,
					];

					clsDatabase::insertById('#_user_favorites', $aRecordData);
					return 1;
				}
			}

			return false;
		}

		public static function warning(string $sText, string|false $sFile = false, int|false $iLine = false)
		{
			return static::message('warning', $sText, $sFile, $iLine);
		}
	}
