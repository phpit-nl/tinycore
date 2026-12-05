<?php

	class clsLanguage
	{
		public static $aTranslations = [];
		protected static $sLanguageCode = '';
		protected static $aLanguageOptions = null;
		protected static $aMissingTranslations = [];
		protected static $aSwapped = [];

		public static function detect()
		{
			$sLanguageCode = '';

			if(!empty($_GET['core']['language']))
			{
				$sLanguageCode = clsGet::get(array('core', 'language'), true);
			}
			elseif(!empty($_SESSION['core']['language']))
			{
				$sLanguageCode = $_SESSION['core']['language'];
			}
			elseif(!empty($_SESSION['user']['settings']['language']))
			{
				$sLanguageCode = $_SESSION['user']['settings']['language'];
			}
			elseif(!empty($_SESSION['user']['record']['language']))
			{
				$sLanguageCode = $_SESSION['user']['record']['language'];
			}
			elseif(!empty($_SERVER['HTTP_ACCEPT_LANGUAGE']))
			{
				$aLanguageCodes = explode(',', str_replace(';', ',', $_SERVER['HTTP_ACCEPT_LANGUAGE']));

				foreach($aLanguageCodes as $v)
				{
					$v = clsString::toSlug($v);

					if(clsSyntax::isLanguage($v) && ((LOCAL_PATH && clsFolder::isReadable(LOCAL_PATH . '/languages/' . $sLanguageCode)) || (APPLICATION_PATH && clsFolder::isReadable(APPLICATION_PATH . '/languages/' . $sLanguageCode)) || clsFolder::isReadable(CORE_PATH . '/languages/' . $sLanguageCode)))
					{
						$sLanguageCode = $v;
						break;
					}
				}
			}

			// See if language is supported by the framework
			if($sLanguageCode && (clsFolder::isReadable(LOCAL_PATH . '/languages/' . $sLanguageCode) || (defined(APPLICATION_PATH) && clsFolder::isReadable(APPLICATION_PATH . '/languages/' . $sLanguageCode)) || clsFolder::isReadable(CORE_PATH . '/languages/' . $sLanguageCode)))
			{
				return $sLanguageCode;
			}

			return null;
		}

		public static function getCode(bool $bShort = false)
		{
			if(empty(self::$sLanguageCode))
			{
				$sLanguageCode = self::detect();

				if(!empty($sLanguageCode))
				{
					$_SESSION['core']['language'] = $sLanguageCode;
					clsDebug::notice('Found language code: ' . $sLanguageCode, __FILE__, __LINE__);
				}
				else
				{
					$sLanguageCode = 'en-us';
					clsDebug::notice('No language code found, use default: ' . $sLanguageCode, __FILE__, __LINE__);
				}

				self::$sLanguageCode = $sLanguageCode;
			}

			if($bShort)
			{
				return substr(self::$sLanguageCode, 0, 2);
			}

			return self::$sLanguageCode;
		}

		public static function getCountryCode()
		{
			return strtoupper(substr(self::getCode(false), 3, 2));
		}

		public static function getHtml(string $sGroup, array|string $sName = [], array $aParams = [])
		{
			$sText = self::getText($sGroup, $sName, $aParams);
			return clsHtml::escapeHtml($sText, false);
		}

		public static function getLanguageCode(string $sLanguageCode, bool $bShort = false)
		{
			$sLanguageCode = str_replace('_', '-', strtolower($sLanguageCode));

			if(preg_match('/^[a-z]{2,2}-[a-z]{2,2}$/', $sLanguageCode))
			{
				// Language code is OK
			}
			elseif(strpos($sLanguageCode, 'nl') !== false)
			{
				$sLanguageCode = 'nl-nl';
			}
			elseif(strpos($sLanguageCode, 'de') !== false)
			{
				$sLanguageCode = 'de-de';
			}
			elseif(strpos($sLanguageCode, 'es') !== false)
			{
				$sLanguageCode = 'es-es';
			}
			elseif(strpos($sLanguageCode, 'fr') !== false)
			{
				$sLanguageCode = 'fr-fr';
			}
			elseif(strpos($sLanguageCode, 'it') !== false)
			{
				$sLanguageCode = 'it-it';
			}
			else
			{
				$sLanguageCode = 'en-us';
			}

			if($bShort)
			{
				return substr($sLanguageCode, 0, 2);
			}
			else
			{
				return $sLanguageCode;
			}
		}

		public static function getLanguageOptions()
		{
			return self::$aLanguageOptions;
		}

		public static function getLanguageSlug(?string $sLanguageCode = null)
		{
			$sSlug = '';

			if(is_null($sLanguageCode))
			{
				$sLanguageCode = self::getCode();
			}

			if($sLanguageCode)
			{
				if($aLanguageOptions = self::getLanguageOptions())
				{
					foreach($aLanguageOptions as $aOption)
					{
						if(is_array($aOption) && array_key_exists('value', $aOption) && (strcmp($aOption['value'], $sLanguageCode) === 0))
						{
							$sSlug = $sLanguageCode;

							if(!empty($aOption['slug']))
							{
								$sSlug = $aOption['slug'];
							}

							break;
						}
					}
				}
			}
			else
			{
				$sSlug = $sLanguageCode;
			}

			return $sSlug;
		}

		public static function getText(array|string $sGroup, array|string $sName = [], array $aParams = [])
		{
			if(is_array($sGroup))
			{
				if(isset($sGroup[0], $sGroup[1]))
				{
					$aParams = $sName;
					$sName = $sGroup[1];
					$sGroup = $sGroup[0];
				}
				else
				{
					return '';
				}
			}
			elseif(is_array($sName))
			{
				$aParams = $sName;
				$sName = $sGroup;
				$sGroup = false;
			}

			return self::getTranslation($sGroup, $sName, $aParams);
		}

		public static function getTranslation(?string $sGroup, string $sName, array $aParams = [])
		{
			if(empty(self::$sLanguageCode))
			{
				self::getCode();
			}

			if(empty($sGroup))
			{
				$sGroup = 'default';
			}

			if(isset(self::$aTranslations[self::$sLanguageCode][$sGroup]) == false)
			{
				self::$aTranslations[self::$sLanguageCode][$sGroup] = [];

				// Load language files
				self::load($sGroup);
			}

			if(isset(self::$aTranslations[self::$sLanguageCode][$sGroup][$sName]))
			{
				$sText = self::$aTranslations[self::$sLanguageCode][$sGroup][$sName];
			}
			else
			{
				// Register missing translation
				self::setMissingTranslation($sGroup, $sName);

				if(defined('DEBUG_MODE') && (DEBUG_MODE >= 9) && clsUrl::isLocalhost(ROOT_URL))
				{
					$sText = self::$sLanguageCode . ':' . $sGroup . ':' . $sName;
				}
				else
				{
					$sText = $sName;
				}
			}

			if(sizeof($aParams))
			{
				foreach($aParams as $k => $v)
				{
					$sText = str_replace('{' . $k . '}', (string) $v, $sText);
				}
			}

			return $sText;
		}

		public static function getTranslations(string|false $sGroup = false)
		{
			if(empty(self::$sLanguageCode))
			{
				self::getCode();
			}

			if(!is_string($sGroup))
			{
				$sGroup = 'default';
			}

			if(isset(self::$aTranslations[self::$sLanguageCode][$sGroup]) == false)
			{
				self::load($sGroup);
			}

			if(isset(self::$aTranslations[self::$sLanguageCode][$sGroup]) == false)
			{
				return [];
			}

			return self::$aTranslations[self::$sLanguageCode][$sGroup];
		}

		public static function getUbb(string $sGroup, array|string $sName = [], array $aParams = [])
		{
			$sUbb = self::getText($sGroup, $sName, $aParams);
			return clsUbb::toHtml($sUbb, 'span', false, 'm');
		}

		public static function load(mixed $sGroup)
		{
			if(empty(self::$sLanguageCode))
			{
				self::getCode();
			}

			if(!is_string($sGroup))
			{
				$sGroup = 'default';
			}

			if(preg_match('/^[a-z0-9\-\.]+$/', $sGroup))
			{
				$sFileName = '/languages/' . self::$sLanguageCode . '/' . $sGroup . '.php';

				// Load CORE version
				if(is_file(CORE_PATH . $sFileName))
				{
					$aTranslations = clsFile::load(CORE_PATH . $sFileName);

					if($aTranslations && is_array($aTranslations) && sizeof($aTranslations))
					{
						foreach($aTranslations as $k => $v)
						{
							self::$aTranslations[self::$sLanguageCode][$sGroup][$k] = $v;
						}
					}
				}

				// Load APPLICATION version
				if(defined('APPLICATION_PATH') && is_file(APPLICATION_PATH . $sFileName))
				{
					$aTranslations = clsFile::load(APPLICATION_PATH . $sFileName);

					if($aTranslations && is_array($aTranslations) && sizeof($aTranslations))
					{
						foreach($aTranslations as $k => $v)
						{
							self::$aTranslations[self::$sLanguageCode][$sGroup][$k] = $v;
						}
					}
				}

				// Load LOCAL version
				if(is_file(LOCAL_PATH . $sFileName))
				{
					$aTranslations = clsFile::load(LOCAL_PATH . $sFileName);

					if($aTranslations && is_array($aTranslations) && sizeof($aTranslations))
					{
						foreach($aTranslations as $k => $v)
						{
							self::$aTranslations[self::$sLanguageCode][$sGroup][$k] = $v;
						}
					}
				}
			}
		}

		public static function setCode(string $sCode)
		{
			self::setLanguageCode($sCode);
		}

		public static function setLanguage(string $sCode)
		{
			self::setLanguageCode($sCode);
		}

		public static function setLanguageCode(string $sCode)
		{
			self::$sLanguageCode = $sCode;
		}

		public static function setLanguageOptions(array $aLanguageOptions)
		{
			self::$aLanguageOptions = $aLanguageOptions;
		}

		public static function setMissingTranslation(mixed $sGroup, string $sName)
		{
			if(clsUrl::isLocalhost(ROOT_URL))
			{
				if(empty(self::$sLanguageCode))
				{
					self::getCode();
				}

				if(self::$sLanguageCode !== 'en-us')
				{
					$aFolderPaths = [
						'all' => TEMP_PATH . '/translations',
						'backend' => TEMP_PATH . '/translations-backend',
						'frontend' => TEMP_PATH . '/translations-frontend'
					];

					$sGroup = (($sGroup && is_string($sGroup)) ? $sGroup : 'default');

					if(clsUrl::isBackend())
					{
						unset($aFolderPaths['frontend']);
					}
					else
					{
						unset($aFolderPaths['backend']);
					}

					foreach($aFolderPaths as $k => $sFolderPath)
					{
						$sFilePath = $sFolderPath . '/' . self::$sLanguageCode . '.' . $sGroup . '.log';

						if(!is_dir($sFolderPath))
						{
							clsFolder::createGithubFolder($sFolderPath);
						}

						if(empty(self::$aMissingTranslations[$k]))
						{
							self::$aMissingTranslations[$k] = [];
						}

						if(empty(self::$aMissingTranslations[$k][$sGroup]))
						{
							if(is_file($sFilePath))
							{
								self::$aMissingTranslations[$k][$sGroup] = explode(CRLF, trim(file_get_contents($sFilePath)));
							}
							else
							{
								self::$aMissingTranslations[$k][$sGroup] = [];
							}
						}

						if(!in_array($sName, self::$aMissingTranslations[$k][$sGroup]))
						{
							self::$aMissingTranslations[$k][$sGroup][] = $sName;
							file_put_contents($sFilePath, $sName . CRLF, FILE_APPEND);
						}
					}
				}
			}
		}
		
		public static function swap(string $sLanguageCode)
		{
			if(empty(static::$aSwapped))
			{
				static::$aSwapped = [];
			}

			// Store current language
			static::$aSwapped[] = self::getCode();
			
			// Change to new language
			static::setCode($sLanguageCode);
		}
		
		public static function unswap()
		{
			if(empty(static::$aSwapped))
			{
				static::$aSwapped = [];
			}
			else
			{
				// Restore previous language
				$sLanguageCode = array_pop(static::$aSwapped);
				static::setCode($sLanguageCode);
			}
		}
	}

