<?php

	class clsBrowserData
	{
		protected $sBrowserInfo = null;
		protected $sBrowserCode = null;
		protected $sBrowserName = null;
		protected $iBrowserVersion = null;
		protected $bBrowserPhone = null;
		protected $bBrowserTablet = null;
		protected $aBrowserHeaders = [];

		protected $sBrowserPlatform = null;
		protected $sBrowserLanguage = null;
		protected $sBrowserIp = null;
		protected $sBrowserForwardedIp = null;
		protected $bBrowserGzip = null;

		protected $sOperatingSystemCode = null;
		protected $sOperatingSystemName = null;
		protected $sOperatingSystemFullName = null;
		protected $iOperatingSystemVersion = null;

		protected static $aAllLanguages = ['af-za', 'am-et', 'ar-sa', 'ar-ae', 'ar-bh', 'ar-dz', 'ar-eg', 'ar-iq', 'ar-jo', 'ar-kw', 'ar-lb', 'ar-ly', 'ar-ma', 'ar-om', 'ar-qa', 'ar-sy', 'ar-tn', 'ar-ye', 'as-in', 'az-az', 'ba-ru', 'be-by', 'bg-bg', 'bn-bd', 'bn-in', 'bo-cn', 'br-fr', 'bs-ba', 'ca-es', 'co-fr', 'cs-cz', 'cy-gb', 'da-dk', 'de-at', 'de-ch', 'de-de', 'de-li', 'de-lu', 'dv-mv', 'el-gr', 'en-us', 'en-au', 'en-bz', 'en-ca', 'en-gb', 'en-ie', 'en-in', 'en-jm', 'en-my', 'en-nz', 'en-ph', 'en-sg', 'en-tt', 'en-za', 'en-zw', 'es-ar', 'es-bo', 'es-cl', 'es-co', 'es-cr', 'es-do', 'es-ec', 'es-es', 'es-gt', 'es-hn', 'es-mx', 'es-ni', 'es-pa', 'es-pe', 'es-pr', 'es-py', 'es-sv', 'es-us', 'es-uy', 'es-ve', 'et-ee', 'eu-es', 'fa-ir', 'fi-fi', 'fo-fo', 'fr-be', 'fr-ca', 'fr-ch', 'fr-fr', 'fr-lu', 'fr-mc', 'fy-nl', 'ga-ie', 'gd-gb', 'gl-es', 'gu-in', 'ha-ng', 'he-il', 'hi-in', 'hr-ba', 'hr-hr', 'ht-ht', 'hu-hu', 'hy-am', 'id-id', 'ig-ng', 'ii-cn', 'is-is', 'it-ch', 'it-it', 'iu-ca', 'ja-jp', 'jv-id', 'ka-ge', 'kk-kz', 'kl-gl', 'km-kh', 'kn-in', 'ko-kr', 'ky-kg', 'ky-kz', 'lb-lu', 'lo-la', 'lt-lt', 'lv-lv', 'mg-mg', 'mi-nz', 'mk-mk', 'ml-in', 'mn-cn', 'mn-mn', 'mr-in', 'ms-bn', 'ms-my', 'mt-mt', 'my-mm', 'nb-no', 'ne-np', 'nl-be', 'nl-nl', 'nn-no', 'no-no', 'ny-mw', 'oc-fr', 'or-in', 'pa-in', 'pl-pl', 'ps-af', 'pt-br', 'pt-pt', 'qu-bo', 'qu-ec', 'qu-pe', 'rm-ch', 'ro-ro', 'ru-ru', 'rw-rw', 'sa-in', 'sd-in', 'sd-pk', 'se-fi', 'se-no', 'se-se', 'si-lk', 'sk-sk', 'sl-si', 'sm-as', 'sm-ws', 'sn-zw', 'so-so', 'sq-al', 'sr-ba', 'sr-me', 'sr-rs', 'su-id', 'sv-fi', 'sv-se', 'sw-ke', 'ta-in', 'te-in', 'tg-tj', 'th-th', 'ti-er', 'ti-et', 'tk-tm', 'tl-ph', 'tn-za', 'tr-tr', 'ts-za', 'tt-ru', 'ug-cn', 'uk-ua', 'ur-pk', 'uz-uz', 'vi-vn', 'wo-sn', 'xh-za', 'yo-ng', 'zh-cn', 'zh-hk', 'zh-mo', 'zh-sg', 'zh-tw', 'zu-za'];
		protected static $aAllCrawlers = ['46.163.65.154', '85.17.242.41', '94.23.225.68', '94.236.103.109', '109.71.48.146', '195.64.77.210'];
		protected static $aIpData = null;

		public function __construct(?string $sBrowserInfo, array|false $aBrowserHeaders = false, string|false $sBrowserIp = false)
		{
			$this->sBrowserCode = 'unknown';
			$this->sBrowserName = 'Unknown';
			$this->iBrowserVersion = 1;
			$this->aBrowserHeaders = $aBrowserHeaders;

			$this->sBrowserIp = $sBrowserIp;
			$this->sBrowserForwardedIp = (empty($aBrowserHeaders['HTTP_X_FORWARDED_FOR']) ? '' : $aBrowserHeaders['HTTP_X_FORWARDED_FOR']);

			if(!empty($sBrowserInfo))
			{
				$this->sBrowserInfo = $sBrowserInfo;

				$sBrowserRaw = strtolower($sBrowserInfo);

				if(strstr($sBrowserRaw, 'opera')) // Opera
				{
					$iStrPos = strpos($sBrowserRaw, ' version/');

					if($iStrPos !== false)
					{
						$this->sBrowserCode = 'opera';
						$this->sBrowserName = 'Opera';
						$this->iBrowserVersion = intval(substr($sBrowserRaw, $iStrPos + 9));
					}
				}
				elseif(strstr($sBrowserRaw, ' opr/')) // Opera
				{
					$iStrPos = strpos($sBrowserRaw, ' opr/');

					if($iStrPos !== false)
					{
						$this->sBrowserCode = 'opera';
						$this->sBrowserName = 'Opera';
						$this->iBrowserVersion = intval(substr($sBrowserRaw, $iStrPos + 5));
					}
				}
				elseif(strstr($sBrowserRaw, ' msie ')) // IE
				{
					$iStrPos = strpos($sBrowserRaw, ' msie ');

					if($iStrPos !== false)
					{
						$this->sBrowserCode = 'msie';
						$this->sBrowserName = 'Internet Explorer';
						$this->iBrowserVersion = intval(substr($sBrowserRaw, $iStrPos + 6));
					}
				}
				elseif(strstr($sBrowserRaw, ' edge/')) // IE - Edge
				{
					$iStrPos = strpos($sBrowserRaw, ' edge/');

					if($iStrPos !== false)
					{
						$this->sBrowserCode = 'edge';
						$this->sBrowserName = 'Microsoft Edge';
						$this->iBrowserVersion = intval(substr($sBrowserRaw, $iStrPos + 6));
					}
				}
				elseif(strstr($sBrowserRaw, 'firefox')) // Mozilla Firefox
				{
					$iStrPos = strpos($sBrowserRaw, ' firefox/');

					if($iStrPos !== false)
					{
						$this->sBrowserCode = 'firefox';
						$this->sBrowserName = 'Mozilla Firefox';
						$this->iBrowserVersion = intval(substr($sBrowserRaw, $iStrPos + 9));
					}
				}
				elseif(strstr($sBrowserRaw, ' fxios/')) // Mozilla Firefox for iOS
				{
					$iStrPos = strpos($sBrowserRaw, ' fxios/');

					if($iStrPos !== false)
					{
						$this->sBrowserCode = 'firefoxios';
						$this->sBrowserName = 'Mozilla Firefox for iOS';
						$this->iBrowserVersion = intval(substr($sBrowserRaw, $iStrPos + 7));
					}
				}
				elseif(strstr($sBrowserRaw, 'chrome')) // Google Chrome
				{
					$iStrPos = strpos($sBrowserRaw, ' chrome/');

					if($iStrPos !== false)
					{
						$this->sBrowserCode = 'chrome';
						$this->sBrowserName = 'Google Chrome';
						$this->iBrowserVersion = intval(substr($sBrowserRaw, $iStrPos + 8));
					}
				}
				elseif(strstr($sBrowserRaw, ' crios/')) // Google Chrome for iOS
				{
					$iStrPos = strpos($sBrowserRaw, ' crios/');

					if($iStrPos !== false)
					{
						$this->sBrowserCode = 'chromeios';
						$this->sBrowserName = 'Google Chrome for iOS';
						$this->iBrowserVersion = intval(substr($sBrowserRaw, $iStrPos + 7));
					}
				}
				elseif(strstr($sBrowserRaw, 'safari')) // Safari
				{
					$iStrPos = strpos($sBrowserRaw, ' version/');

					if($iStrPos !== false)
					{
						$this->sBrowserCode = 'safari';
						$this->sBrowserName = 'Apple Safari';
						$this->iBrowserVersion = intval(substr($sBrowserRaw, $iStrPos + 9));
					}
				}
				elseif(strstr($sBrowserRaw, 'applewebkit')) // Safari
				{
					$iStrPos = strpos($sBrowserRaw, ' applewebkit/');

					if($iStrPos !== false)
					{
						$this->sBrowserCode = 'safari';
						$this->sBrowserName = 'Apple Safari';
						$this->iBrowserVersion = intval(substr($sBrowserRaw, $iStrPos + 13));
					}
				}
				elseif(strstr($sBrowserRaw, 'trident/')) // MSIE 11+
				{
					$iStrPos = strpos($sBrowserRaw, ' rv:');

					if($iStrPos !== false)
					{
						$this->sBrowserCode = 'msie';
						$this->sBrowserName = 'Internet Explorer';
						$this->iBrowserVersion = intval(substr($sBrowserRaw, $iStrPos + 4));
					}
				}

				$this->bBrowserGzip = ((isset($_SERVER['HTTP_ACCEPT_ENCODING']) && (strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') !== false)) ? true : false);

				// Detect OS
				if(strstr($sBrowserRaw, 'android ')) // Android
				{
					$iStrPos = strpos($sBrowserRaw, 'android ');

					if($iStrPos !== false)
					{
						$this->sOperatingSystemCode = 'android';
						$this->sOperatingSystemName = 'Android';
						$this->iOperatingSystemVersion = intval(substr($sBrowserRaw, $iStrPos + 8));
					}
				}
				elseif(strstr($sBrowserRaw, 'windows nt ')) // Windows
				{
					$iStrPos = strpos($sBrowserRaw, 'windows nt ');

					if($iStrPos !== false)
					{
						$this->sOperatingSystemCode = 'windows';
						$this->sOperatingSystemName = 'Microsoft Windows';
						$this->iOperatingSystemVersion = intval(substr($sBrowserRaw, $iStrPos + 11));
					}
				}
				elseif(strstr($sBrowserRaw, 'windows xp')) // Windows
				{
					$iStrPos = strpos($sBrowserRaw, 'windows nt ');

					if($iStrPos !== false)
					{
						$this->sOperatingSystemCode = 'windows';
						$this->sOperatingSystemName = 'Microsoft Windows';
						$this->iOperatingSystemVersion = 5;
					}
				}
				elseif(strstr($sBrowserRaw, ' os 11')) // iOS
				{
					$iStrPos = strpos($sBrowserRaw, ' os 11');

					if($iStrPos !== false)
					{
						$this->sOperatingSystemCode = 'ios';
						$this->sOperatingSystemName = 'Apple iOS';
						$this->iOperatingSystemVersion = intval(substr($sBrowserRaw, $iStrPos + 4));
					}
				}
				elseif(strstr($sBrowserRaw, ' ios 11')) // iOS
				{
					$iStrPos = strpos($sBrowserRaw, ' ios 11');

					if($iStrPos !== false)
					{
						$this->sOperatingSystemCode = 'ios';
						$this->sOperatingSystemName = 'Apple iOS';
						$this->iOperatingSystemVersion = intval(substr($sBrowserRaw, $iStrPos + 5));
					}
				}
				elseif(strstr($sBrowserRaw, ' os 10')) // iOS
				{
					$iStrPos = strpos($sBrowserRaw, ' os 10');

					if($iStrPos !== false)
					{
						$this->sOperatingSystemCode = 'ios';
						$this->sOperatingSystemName = 'Apple iOS';
						$this->iOperatingSystemVersion = intval(substr($sBrowserRaw, $iStrPos + 4));
					}
				}
				elseif(strstr($sBrowserRaw, ' ios 10')) // iOS
				{
					$iStrPos = strpos($sBrowserRaw, ' ios 10');

					if($iStrPos !== false)
					{
						$this->sOperatingSystemCode = 'ios';
						$this->sOperatingSystemName = 'Apple iOS';
						$this->iOperatingSystemVersion = intval(substr($sBrowserRaw, $iStrPos + 5));
					}
				}
				elseif(strstr($sBrowserRaw, ' os x')) // iOS
				{
					$iStrPos = strpos($sBrowserRaw, ' os x');

					if($iStrPos !== false)
					{
						$this->sOperatingSystemCode = 'ios';
						$this->sOperatingSystemName = 'Apple iOS';
						$this->iOperatingSystemVersion = 10;
					}
				}
				elseif(strstr($sBrowserRaw, ' ios x')) // iOS
				{
					$iStrPos = strpos($sBrowserRaw, ' ios x');

					if($iStrPos !== false)
					{
						$this->sOperatingSystemCode = 'ios';
						$this->sOperatingSystemName = 'Apple iOS';
						$this->iOperatingSystemVersion = 10;
					}
				}
				elseif(strstr($sBrowserRaw, 'linux')) // Linux
				{
					$iStrPos = strpos($sBrowserRaw, 'linux ');

					if($iStrPos !== false)
					{
						$this->sOperatingSystemCode = 'linux';
						$this->sOperatingSystemName = 'Linux';
						$this->iOperatingSystemVersion = 0;
					}
				}
				elseif(strstr($sBrowserRaw, 'unix')) // Unix
				{
					$iStrPos = strpos($sBrowserRaw, ' unix;');

					if($iStrPos !== false)
					{
						$this->sOperatingSystemCode = 'unix';
						$this->sOperatingSystemName = 'Unix';
						$this->iOperatingSystemVersion = 0;
					}
				}
			}
		}

		public function getCode()
		{
			return $this->sBrowserCode;
		}

		public function getForwardedIp(bool $bOptimize = true)
		{
			return clsString::toIp($this->sBrowserForwardedIp, $bOptimize);
		}

		public function getGzip()
		{
			return $this->bBrowserGzip;
		}

		public function getHardware()
		{
			if($this->isComputer())
			{
				return 'computer';
			}
			elseif($this->isTablet())
			{
				return 'tablet';
			}

			return 'phone';
		}

		public function getHeader(string $sKey, bool $bLowerCase = false)
		{
			if(array_key_exists($sKey, $this->aBrowserHeaders))
			{
				if($bLowerCase)
				{
					return strtolower($this->aBrowserHeaders[$sKey]);
				}

				return $this->aBrowserHeaders[$sKey];
			}

			return '';
		}

		public function getHeaders()
		{
			return $this->aBrowserHeaders;
		}

		public function getInfo()
		{
			return $this->sBrowserInfo;
		}

		public function getIp(bool $bOptimize = true)
		{
			return clsString::toIp($this->sBrowserIp, $bOptimize);
		}

		public function getIpCountry(string|false $sIp = false)
		{
			if(empty($_SESSION['browser']['ip-data']['country_code']))
			{
				$this->getIpData($sIp);

				if(empty($_SESSION['browser']['ip-data']['country_code']))
				{
					return '';
				}
			}

			return $_SESSION['browser']['ip-data']['country_code'];
		}

		public function getIpData(string|false $sIp = false)
		{
			if($sIp === false)
			{
				$sIp = $this->getIp(true);
			}
			else
			{
				$sIp = clsString::toIp($sIp, true);
			}

			if(empty($_SESSION['browser']['ip-data']))
			{
				$_SESSION['browser']['ip-data'] = [];
			}

			if(empty($_SESSION['browser']['ip-data'][$sIp]))
			{
				$_SESSION['browser']['ip-data'][$sIp] = [];

				if(function_exists('geoip_country_code_by_name'))
				{
					if($sCountryCode = geoip_country_code_by_name($sIp))
					{
						$_SESSION['browser']['ip-data'][$sIp] = [
							'ip' => $sIp,
							'continent_code' => null,
							'continent_name' => @geoip_continent_code_by_name($sCountryCode) ?: null,
							'country_code' => $sCountryCode,
							'country_name' => @geoip_country_name_by_name($sIp) ?: null,
							'state_province_code' => @geoip_region_by_name($sIp) ?: null,
							'state_province_name' => null,
							'city' => null,
						];

						if(!empty($_SESSION['browser']['ip-data'][$sIp]['state_province_code']))
						{
							$_SESSION['browser']['ip-data'][$sIp]['state_province_name'] = geoip_region_name_by_code($sCountryCode, $_SESSION['browser']['ip-data'][$sIp]['state_province_code']);
						}

						// echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
						// echo clsArray::toTable($_SESSION['browser']);
					}
				}
				else // Fetch data from database
				{
					if(!clsDatabase::isTable('#_ip_data'))
					{
						$sql = "CREATE TABLE IF NOT EXISTS `#_ip_data` (`record_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, `record_created` int(11) UNSIGNED NOT NULL, `ip` varchar(64) CHARACTER SET utf8 DEFAULT NULL, `data` text CHARACTER SET utf8, PRIMARY KEY (`record_id`)) ENGINE=InnoDB DEFAULT CHARSET=UTF8;";
						clsDatabase::execute($sql);
					}

					if(clsSyntax::isIp4($sIp)) // IPv4
					{
						$aIp = explode('.', $sIp);

						$sql = "SELECT `data` FROM `#_ip_data` WHERE (`ip` LIKE '" . $aIp[0] . "." . $aIp[1] . ".%') LIMIT 1;";
						if($sIpData = clsDatabase::getValue($sql))
						{
							$_SESSION['browser']['ip-data'][$sIp] = clsJson::toArray($sIpData);
							return $_SESSION['browser']['ip-data'][$sIp];
						}
					}
					elseif(clsSyntax::isIp6($sIp)) // IPv6
					{
						$aIp = explode(':', $sIp);

						$sql = "SELECT `data` FROM `#_ip_data` WHERE (`ip` LIKE '" . $aIp[0] . ":" . $aIp[1] . ":" . $aIp[2] . ":" . $aIp[3] . ":%') LIMIT 1;";
						if($sIpData = clsDatabase::getValue($sql))
						{
							$_SESSION['browser']['ip-data'][$sIp] = clsJson::toArray($sIpData);
							return $_SESSION['browser']['ip-data'][$sIp];
						}
					}
					else
					{
						$sql = "SELECT `data` FROM `#_ip_data` WHERE (`ip` = '" . clsDatabase::escapeSql($sIp) . "') LIMIT 1;";
						if($sIpData = clsDatabase::getValue($sql))
						{
							$_SESSION['browser']['ip-data'][$sIp] = clsJson::toArray($sIpData);
							return $_SESSION['browser']['ip-data'][$sIp];
						}
					}

					if(class_exists('clsHttp', false))
					{
						$sUrl = 'https://api.php-it.nl/ip/' . $sIp;
						$aJsonData = clsHttp::json($sUrl);

						if(!empty($aJsonData) && is_array($aJsonData) && !empty($aJsonData['data']) && is_array($aJsonData['data']) && !empty($aJsonData['code']) && ($aJsonData['code'] == 200))
						{
							$sql = "INSERT INTO `#_ip_data` SET `record_created` = '" . TIMESTAMP_NOW . "', `ip` = '" . clsDatabase::escapeSql($sIp) . "', `data` = " . clsDatabase::getQueryValue($aJsonData['data']) . ";";
							clsDatabase::execute($sql);

							$_SESSION['browser']['ip-data'][$sIp] = $aJsonData['data'];
						}
					}
				}
			}

			return $_SESSION['browser']['ip-data'][$sIp];
		}

		public function getLanguage(bool $bShort = false)
		{
			return $this->getLanguageCode($bShort);
		}

		public function getLanguageCode(bool $bShort = false)
		{
			if(empty($this->sBrowserLanguage))
			{
				$sLanguageCode = '';

				if($sHeader = $this->getHeader('HTTP_ACCEPT_LANGUAGE', true))
				{
					$a = explode(',', $sHeader);
					$sCountryCode = strtolower($this->getIpCountry());

					foreach($a as $v)
					{
						$v = substr($v, 0, 5);

						if(in_array($v, static::$aAllLanguages))
						{
							$sLanguageCode = $v;
							break;
						}
						else
						{
							$v = substr($v, 0, 2);

							if(in_array($v . '-' . $sCountryCode, static::$aAllLanguages))
							{
								$sLanguageCode = $v . '-' . $sCountryCode;
								break;
							}
							elseif(in_array($v . '-' . $v, static::$aAllLanguages))
							{
								$sLanguageCode = $v . '-' . $v;
								break;
							}
							else
							{
								foreach(static::$aAllLanguages as $w)
								{
									if($v == substr($w, 0, 2))
									{
										$sLanguageCode = $w;
										break(2);
									}
								}
							}
						}
					}
				}

				$this->sBrowserLanguage = $sLanguageCode;
			}

			if($bShort)
			{
				return substr($this->sBrowserLanguage, 0, 2);
			}

			return $this->sBrowserLanguage;
		}

		public function getName()
		{
			return $this->sBrowserName;
		}

		public function getOsCode()
		{
			return $this->sOperatingSystemCode;
		}

		public function getOsName()
		{
			return $this->sOperatingSystemName;
		}

		public function getOsVersion()
		{
			return $this->iOperatingSystemVersion;
		}

		public function getVersion()
		{
			return $this->iBrowserVersion;
		}

		public function isComputer()
		{
			return !($this->isPhone() || $this->isTablet());
		}

		public function isCrawler(string|false $sIp = false)
		{
			if($sIp === false)
			{
				$sIp = $this->getIp(true);
			}
			else
			{
				$sIp = clsString::toIp($sIp, true);
			}

			if(in_array($sIp, static::$aAllCrawlers))
			{
				return true;
			}

			$sHttpUserAgent = $this->getHeader('HTTP_USER_AGENT', true);

			$aCrawlerKeywords = [
				'accoona', 'ajax', 'aladin', 'altavista', 'ask jeeves', 'bilbo', 'estyle', 'eule', 'exaleadcloud', 'fireball', 'google', 'internetseer', 'ilse', 'java', 'lycos', 'mfe_expand', 'ning/', 'northernlight', 'nutch', 'scooter', 'scrubby', 'slurp', 'vagabondo', 'yahoo', 'zend_http_client',
				'bot', 'capture', 'collect', 'copier', 'crawler', 'digger', 'extract', 'feed', 'fetch', 'find', 'grab', 'harvest', 'lead', 'leach', 'leech', 'mail', 'miner', 'ninja', 'rambler', 'recorder', 'reaper', 'robo', 'scrapy', 'search', 'seek', 'slurp', 'snagger', 'spider', 'stripper', 'sweeper', 'wire', 'worm',
			];

			foreach($aCrawlerKeywords as $sKeyword)
			{
				if(strpos($sHttpUserAgent, $sKeyword) !== false)
				{
					return true;
				}
			}

			if($sHttpReferer = $this->getHeader('HTTP_REFERER', true))
			{
				$aUrl = parse_url(strtolower($sHttpReferer));

				$aRefererKeywords = [
					'semalt'
				];

				foreach($aRefererKeywords as $sKeyword)
				{
					if(strpos($aUrl['host'], $sKeyword) !== false)
					{
						return true;
					}
				}
			}

			return false;
		}

		public function isIE(array|false $aVersions = false)
		{
			if($sBrowserCode = $this->getCode())
			{
				if(strcasecmp($sBrowserCode, 'msie') === 0)
				{
					if(is_array($aVersions))
					{
						return in_array($this->getVersion(), $aVersions);
					}

					return true;
				}
			}

			return false;
		}

		public function isMobile()
		{
			return $this->isPhone();
		}

		public function isOutdated()
		{
			$bOutdated = false;

			$sBrowserCode = $this->getName();
			$iBrowserVersion = $this->getVersion();

			if(strcmp($sBrowserCode, 'chrome') === 0)
			{
				$bOutdated = ($iBrowserVersion < 60);
			}
			elseif(strcmp($sBrowserCode, 'firefox') === 0)
			{
				$bOutdated = ($iBrowserVersion < 60);
			}
			elseif(strcmp($sBrowserCode, 'msie') === 0)
			{
				$bOutdated = ($iBrowserVersion < 11);
			}
			elseif(strcmp($sBrowserCode, 'edge') === 0)
			{
				$bOutdated = ($iBrowserVersion < 60);
			}
			elseif(strcmp($sBrowserCode, 'opera') === 0)
			{
				$bOutdated = ($iBrowserVersion < 60);
			}
			elseif(strcmp($sBrowserCode, 'safari') === 0)
			{
				$bOutdated = ($iBrowserVersion < 10);
			}

			return $bOutdated;
		}

		public function isPhone()
		{
			if($this->bBrowserPhone === null)
			{
				$this->bBrowserPhone = false;

				$sHttpUserAgent = strtolower($this->sBrowserInfo ?? '');
				$aKeywords = ['android', 'blackberry', 'emporia', 'htc', ' lg', 'nokia', 'mobile', 'opera mini', 'phone', 'samsung', 'sony', 'wap', '(x11;'];

				foreach($aKeywords as $sKeyword)
				{
					if(strpos($sHttpUserAgent, $sKeyword) !== false)
					{
						$this->bBrowserPhone = true;
						break;
					}
				}

				if(strpos($this->getHeader('HTTP_ACCEPT', true), 'application/vnd.wap.xhtml+xml') > 0)
				{
					$this->bBrowserPhone = true;
				}

				if($this->getHeader('HTTP_X_WAP_PROFILE') || $this->getHeader('HTTP_PROFILE'))
				{
					$this->bBrowserPhone = true;
				}

				if(strpos($this->getHeader('ALL_HTTP', true), 'operamini') > 0)
				{
					$this->bBrowserPhone = true;
				}

				if($this->isTablet())
				{
					$this->bBrowserPhone = false;
				}
			}

			return $this->bBrowserPhone;
		}

		// Detect JAVA, AJAX, PHP or ZEND scripts
		public function isScript()
		{
			$sHttpUserAgent = $this->getHeader('HTTP_USER_AGENT', true);
			$sHttpUserAgent .= ' ' . $this->getHeader('HTTP_X_USERAGENT', true);

			$aKeys = ['ajax', ' chrome-lighthouse', ' java', 'java/', 'java ', 'php', 'zend_http_client'];

			foreach($aKeys as $k => $v)
			{
				if(strpos($sHttpUserAgent, $v) !== false)
				{
					return true;
				}
			}

			return false;
		}

		public function isTablet()
		{
			if($this->bBrowserTablet === null)
			{
				$this->bBrowserTablet = false;
				$sHttpUserAgent = strtolower($this->sBrowserInfo);


				// Detect android tablets
				if((strpos($sHttpUserAgent, 'android') !== false) && (strpos($sHttpUserAgent, 'mobile') === false) && (strpos($sHttpUserAgent, 'phone') === false))
				{
					$this->bBrowserTablet = true;
				}
				else
				{
					// Detect keywords
					$aKeywords = ['ipad', 'tab', 'at100', 'b1-', 'b2-', 'b3-', 'b4-', 'b5-', 'eclair', 'froyo', 'gt-n', 'gt-p', 'ideos', 'sm-t', 'st-1016'];

					foreach($aKeywords as $sKeyword)
					{
						if(strpos($sHttpUserAgent, $sKeyword) !== false)
						{
							$this->bBrowserTablet = true;
							break;
						}
					}
				}
			}

			return $this->bBrowserTablet;
		}

		public function isTouch()
		{
			return ($this->isPhone() || $this->isTablet());
		}

		public function toTable(array|int $aParams = [])
		{
			$sTable = '<table border="1" cellpadding="10" cellspacing="0">';
			$sTable .= '<tr><td>COUNTRY</td><td>' . clsString::escapeHtml($this->getIpCountry()) . '</td></tr>';
			$sTable .= '<tr><td>LANGUAGE</td><td>' . clsString::escapeHtml($this->getLanguageCode()) . '</td></tr>';
			$sTable .= '<tr><td>INFO</td><td>' . clsString::escapeHtml($this->getInfo()) . '</td></tr>';
			$sTable .= '<tr><td>BROWSER CODE</td><td>' . clsString::escapeHtml($this->getCode()) . '</td></tr>';
			$sTable .= '<tr><td>BROWSER NAME</td><td>' . clsString::escapeHtml($this->getName()) . '</td></tr>';
			$sTable .= '<tr><td>BROWSER VERSION</td><td>' . clsString::escapeHtml($this->getVersion()) . '</td></tr>';
			$sTable .= '<tr><td>HARDWARE</td><td>' . clsString::escapeHtml(ucfirst($this->getHardware())) . '</td></tr>';
			$sTable .= '<tr><td>OPERATING SYSTEM CODE</td><td>' . clsString::escapeHtml($this->getOsCode()) . '</td></tr>';
			$sTable .= '<tr><td>OPERATING SYSTEM NAME</td><td>' . clsString::escapeHtml($this->getOsName()) . '</td></tr>';
			$sTable .= '<tr><td>OPERATING SYSTEM VERSION</td><td>' . clsString::escapeHtml($this->getOsVersion()) . '</td></tr>';

			foreach($aParams as $k => $v)
			{
				$sTable .= '<tr><td>' . strtoupper($k) . '</td><td>' . clsString::escapeHtml($v) . '</td></tr>';
			}

			$sTable .= '</table>';

			return $sTable;
		}
	}
