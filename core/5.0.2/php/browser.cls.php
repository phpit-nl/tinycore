<?php

	if(!isset($_SERVER['HTTP_USER_AGENT']))
	{
		$_SERVER['HTTP_USER_AGENT'] = '';
	}

	class clsBrowser
	{
		protected static $oBrowserData = null;

		public static function __callStatic($sMethod, $aParams = [])
		{
			if(method_exists('clsBrowserData', $sMethod))
			{
				return call_user_func_array([static::getData(), $sMethod], $aParams);
			}
		}

		public static function getData()
		{
			if(is_null(static::$oBrowserData))
			{
				static::$oBrowserData = new clsBrowserData($_SERVER['HTTP_USER_AGENT'], static::_getHeaders(), $_SERVER['REMOTE_ADDR']);
			}

			return static::$oBrowserData;
		}

		private static function _getHeaders()
		{
			$aHeaders = [];

			$aHeaders['ALL_HTTP'] = (empty($_SERVER['ALL_HTTP']) ? '' : $_SERVER['ALL_HTTP']);
			$aHeaders['HTTP_ACCEPT'] = (empty($_SERVER['HTTP_ACCEPT']) ? '' : $_SERVER['HTTP_ACCEPT']);
			$aHeaders['HTTP_ACCEPT_LANGUAGE'] = (empty($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? '' : $_SERVER['HTTP_ACCEPT_LANGUAGE']);
			$aHeaders['HTTP_REFERER'] = (empty($_SERVER['HTTP_REFERER']) ? '' : $_SERVER['HTTP_REFERER']);
			$aHeaders['HTTP_USER_AGENT'] = (empty($_SERVER['HTTP_USER_AGENT']) ? '' : $_SERVER['HTTP_USER_AGENT']);
			$aHeaders['HTTP_X_FORWARDED_FOR'] = (empty($_SERVER['HTTP_X_FORWARDED_FOR']) ? '' : $_SERVER['HTTP_X_FORWARDED_FOR']);
			$aHeaders['HTTP_X_USERAGENT'] = (empty($_SERVER['HTTP_X_USERAGENT']) ? '' : $_SERVER['HTTP_X_USERAGENT']);
			$aHeaders['HTTP_X_WAP_PROFILE'] = (empty($_SERVER['HTTP_X_WAP_PROFILE']) ? '' : $_SERVER['HTTP_X_WAP_PROFILE']);
			$aHeaders['REMOTE_ADDR'] = (empty($_SERVER['REMOTE_ADDR']) ? '' : $_SERVER['REMOTE_ADDR']);

			return $aHeaders;
		}

		public static function getRequestHeader(string $sHeaderKey)
		{
			foreach(apache_request_headers() as $k => $v)
			{
				if(strcasecmp($k, $sHeaderKey) === 0)
				{
					return $v;
				}
			}

			return null;
		}

		public static function getSignature()
		{
			if($sSignature = self::getRequestHeader('X-Signature') ?: self::getRequestHeader('Signature'))
			{
				return $sSignature;
			}

			return '';
		}

		public static function getToken()
		{
			if($sToken = static::getRequestHeader('Authentication'))
			{
				if(strtolower(substr(trim($sToken), 0, 7)) == 'bearer ')
				{
					return trim(substr(trim($sToken), 7));
				}

				return $sToken;
			}
			elseif($sToken = static::getRequestHeader('Authorization'))
			{
				if(strtolower(substr(trim($sToken), 0, 7)) == 'bearer ')
				{
					return trim(substr(trim($sToken), 7));
				}

				return $sToken;
			}
			elseif(!empty($_POST['token']) && is_string($_POST['token']))
			{
				return trim($_POST['token']);
			}
			elseif(!empty($_POST['signature']['token']) && is_string($_POST['signature']['token']))
			{
				return trim($_POST['signature']['token']);
			}
			elseif($sInput = file_get_contents('php://input'))
			{
				$aInput = [];

				if(in_array(substr($sInput, 0, 1), ['{', '['])) // JSON
				{
					$aInput = json_decode($sInput, true) ?: [];
				}
				else // POST
				{
					parse_str($sInput, $aInput);
				}

				if(!empty($aInput['token']) && is_string($aInput['token']))
				{
					return trim($aInput['token']);
				}
			}

			return '';
		}

		public static function isBanned(bool $bGetReason = false)
		{
			// Log browsers in /temp/logs/
			$sFilePath = ROOT_PATH . '/temp/banned/' . clsBrowser::getIp() . '.json';

			if(is_file($sFilePath))
			{
				$aFileData = clsJson::loadFile($sFilePath);
				$iFileTime = filemtime($sFilePath);

				if($iFileTime < strtotime('-1 Hour'))
				{
					@unlink($sFilePath);
					return false;
				}

				if($bGetReason)
				{
					return (empty($aFileData['description']) ? 'No access allowed for IP: ' . clsBrowser::getIp() : $aFileData['description']);
				}

				return true;
			}

			return false;
		}

		public static function isBlocked(bool $bGetReason = false)
		{
			$bCreateLog = true;

			if(defined('BLACKLIST_COUNTRIES') && BLACKLIST_COUNTRIES) // IP/Country Check
			{
				$sCountryCode = static::getIpCountry();
				$aCountryCodes = explode('|', BLACKLIST_COUNTRIES);

				if(in_array($sCountryCode, $aCountryCodes))
				{
					if($bCreateLog)
					{
						// Log browsers in /temp/logs/
						$sFilePath = ROOT_PATH . '/temp/blocked/' . clsBrowser::getIp() . '.json';
						$aFileData = clsBrowser::toArray();

						clsJson::saveFile($sFilePath, $aFileData);
					}

					return ($bGetReason ? 'No access allowed for country ' . $sCountryCode . '.' : true);
				}
			}

			if(defined('WHITELIST_COUNTRIES') && WHITELIST_COUNTRIES) // IP/Country Check
			{
				$sCountryCode = static::getIpCountry();
				$aCountryCodes = explode('|', WHITELIST_COUNTRIES);

				if(!in_array($sCountryCode, $aCountryCodes))
				{
					if($bCreateLog)
					{
						// Log browsers in /temp/logs/
						$sFilePath = ROOT_PATH . '/temp/blocked/' . clsBrowser::getIp() . '.json';
						$aFileData = clsBrowser::toArray();

						clsJson::saveFile($sFilePath, $aFileData);
					}

					return ($bGetReason ? 'No access allowed for country: ' . $sCountryCode : true);
				}
			}

			return false;
		}

		public static function saveStatistics()
		{
			if(!clsDatabase::isConnected())
			{
				return false;
			}

			if(!clsDatabase::isTable('#_browsers'))
			{
				$sql = "CREATE TABLE `#_browsers` (
`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
`ip` VARCHAR(64) NOT NULL,
`country` VARCHAR(2) DEFAULT NULL,
`http_user_agent` VARCHAR(255) NOT NULL,
`http_accept_language` VARCHAR(255) NOT NULL,
`code` VARCHAR(10) NOT NULL,
`name` VARCHAR(20) NOT NULL,
`version` TINYINT(3) UNSIGNED NOT NULL DEFAULT '0',
`language` VARCHAR(5) NOT NULL,
`is_phone` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
`is_tablet` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
`is_crawler` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
`is_outdated` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
`is_blocked` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
`is_banned` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
PRIMARY KEY (`id`)
);";
				clsDatabase::execute($sql);
			}

			$sRemoteAddr = substr(static::getHeader('REMOTE_ADDR'), 0, 64);
			$sHttpUserAgent = substr(static::getHeader('HTTP_USER_AGENT'), 0, 255);
			$sHttpAcceptLanguage = substr(static::getHeader('HTTP_ACCEPT_LANGUAGE'), 0, 100);

			$sql = "SELECT `id` FROM `#_browsers` WHERE (`ip` = '" . clsString::escapeSql($sRemoteAddr) . "') AND (`http_user_agent` = '" . clsString::escapeSql($sHttpUserAgent) . "') AND (`http_accept_language` = '" . clsString::escapeSql($sHttpAcceptLanguage) . "') LIMIT 1;";
			if($aBrowserRecord = clsDatabase::getRecord($sql))
			{
				$sql = "UPDATE `#_browsers` SET `views` = (`views` + 1) WHERE (`record_id` = '" . $aBrowserRecord['record_id'] . "') LIMIT 1;";
				clsDatabase::execute($sql);
			}
			else
			{
				$sql = "INSERT INTO `#_browsers` SET
`ip` = '" . clsString::escapeSql($sRemoteAddr) . "',
`country` = '" . clsString::escapeSql($this->getIpCountry()) . "',
`http_user_agent` = '" . clsString::escapeSql($sHttpUserAgent) . "',
`http_accept_language` = '" . clsString::escapeSql($sHttpAcceptLanguage) . "',
`code` = '" . clsString::escapeSql(static::getCode()) . "',
`name` = '" . clsString::escapeSql(static::getName()) . "',
`version` = '" . clsString::escapeSql(static::getVersion()) . "',
`language` = '" . clsString::escapeSql(static::getLanguageCode()) . "',
`is_phone` = '" . clsString::escapeSql(static::isPhone() ? '1' : '0') . "',
`is_tablet` = '" . clsString::escapeSql(static::isTablet() ? '1' : '0') . "',
`is_crawler` = '" . clsString::escapeSql(static::isCrawler() ? '1' : '0') . "',
`is_outdated` = '" . clsString::escapeSql(static::isOutdated() ? '1' : '0') . "',
`is_blocked` = '" . clsString::escapeSql(static::isBlocked() ? '1' : '0') . "',
`is_banned` = '" . clsString::escapeSql(static::isBanned() ? '1' : '0') . "',
`views` = '1';";
				clsDatabase::execute($sql);
			}
		}

		public static function setBanned(string|false $sDescription = false)
		{
			// Log browsers in /temp/logs/
			$sFilePath = ROOT_PATH . '/temp/banned/' . clsBrowser::getIp() . '.json';
			$aFileData = static::toArray(['description' => $sDescription ?: 'No access allowed for IP: ' . clsBrowser::getIp()]);

			clsJson::saveFile($sFilePath, $aFileData);
		}

		public static function toArray(array|string $aParams = [])
		{
			$aJson = [];

			$aJson['ip'] = static::getIp();
			$aJson['country'] = static::getIpCountry();
			$aJson['language'] = static::getLanguageCode();
			$aJson['info'] = static::getInfo();

			$aJson['browser']['code'] = static::getCode();
			$aJson['browser']['name'] = static::getName();
			$aJson['browser']['version'] = static::getVersion();

			$aJson['hardware']['computer'] = static::isComputer();
			$aJson['hardware']['phone'] = static::isPhone();
			$aJson['hardware']['tablet'] = static::isTablet();

			$aJson['operating system']['code'] = static::getOsCode();
			$aJson['operating system']['name'] = static::getOsName();
			$aJson['operating system']['version'] = static::getOsVersion();

			foreach($aParams as $k => $v)
			{
				$aJson[$k] = $v;
			}

			return $aJson;
		}

		public static function toTable(array|int $aParams = [], int|false $iLabelWidth = false)
		{
			$sTable = '<table border="1" cellpadding="10" cellspacing="0" width="100%">';
			$sTable .= '<tr><td width="' . (intval($iLabelWidth) ?: 'auto') . '">IP</td><td>' . clsString::escapeHtml(static::getIp()) . '</td></tr>';
			$sTable .= '<tr><td>COUNTRY</td><td>' . clsString::escapeHtml(static::getIpCountry()) . '</td></tr>';
			$sTable .= '<tr><td>LANGUAGE</td><td>' . clsString::escapeHtml(static::getLanguageCode()) . '</td></tr>';
			$sTable .= '<tr><td>INFO</td><td>' . clsString::escapeHtml(static::getInfo()) . '</td></tr>';
			$sTable .= '<tr><td>BROWSER CODE</td><td>' . clsString::escapeHtml(static::getCode()) . '</td></tr>';
			$sTable .= '<tr><td>BROWSER NAME</td><td>' . clsString::escapeHtml(static::getName()) . '</td></tr>';
			$sTable .= '<tr><td>BROWSER VERSION</td><td>' . clsString::escapeHtml(static::getVersion()) . '</td></tr>';
			$sTable .= '<tr><td>HARDWARE</td><td>' . clsString::escapeHtml(ucfirst(static::getHardware())) . '</td></tr>';
			$sTable .= '<tr><td>OPERATING SYSTEM CODE</td><td>' . clsString::escapeHtml(static::getOsCode()) . '</td></tr>';
			$sTable .= '<tr><td>OPERATING SYSTEM NAME</td><td>' . clsString::escapeHtml(static::getOsName()) . '</td></tr>';
			$sTable .= '<tr><td>OPERATING SYSTEM VERSION</td><td>' . clsString::escapeHtml(static::getOsVersion()) . '</td></tr>';

			foreach($aParams as $k => $v)
			{
				$sTable .= '<tr><td>' . strtoupper($k) . '</td><td>' . clsString::escapeHtml($v) . '</td></tr>';
			}

			$sTable .= '</table>';

			return $sTable;
		}
	}
