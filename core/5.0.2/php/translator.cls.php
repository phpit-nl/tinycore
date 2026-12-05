<?php

	class clsTranslator
	{
		protected static $sSourceLanguage = null;
		protected static $aSourceLanguages = array('bg-bg', 'cs-cs', 'da-da', 'de-de', 'el-el', 'en-gb', 'en-us', 'es-es', 'et-et', 'fi-fi', 'fr-fr', 'hu-hu', 'it-it', 'ja-ja', 'lt-lt', 'lv-lv', 'nl-nl', 'pl-pl', 'pt-pt', 'pt-br', 'ro-ro', 'ru-ru', 'sk-sk', 'sl-sl', 'sv-sv', 'zh-zh');
		protected static $sTargetLanguage = null;
		protected static $aTargetLanguages = array('bg-bg', 'cs-cs', 'da-da', 'de-de', 'el-el', 'en-gb', 'en-us', 'es-es', 'et-et', 'fi-fi', 'fr-fr', 'hu-hu', 'it-it', 'ja-ja', 'lt-lt', 'lv-lv', 'nl-nl', 'pl-pl', 'pt-pt', 'pt-br', 'ro-ro', 'ru-ru', 'sk-sk', 'sl-sl', 'sv-sv', 'zh-zh');

		public static function doInstall()
		{
			if(!clsDatabase::isTable('#_translations'))
			{
				$sql = "CREATE TABLE IF NOT EXISTS `#_translations` (
	`record_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
	`source_language` varchar(5) DEFAULT NULL,
	`source_text` longtext DEFAULT NULL,
	`target_language` varchar(5) DEFAULT NULL,
	`target_text` longtext DEFAULT NULL,
	PRIMARY KEY (`record_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
				clsDatabase::execute($sql);
			}
		}

		public static function getHtml(string $sSourceText, array|string $aParams = [])
		{
			$sql = "SELECT `target_text` FROM `#_translations` WHERE (`target_language` = '" . clsString::escapeSql(self::$sTargetLanguage) . "') AND (`source_language` = '" . clsString::escapeSql(self::$sSourceLanguage) . "') AND (`source_text` = '" . clsString::escapeSql($sSourceText) . "') LIMIT 1;";
			$sText = clsDatabase::getValue($sql);

			if(sizeof($aParams))
			{
				foreach($aParams as $k => $v)
				{
					$sText = str_replace('{' . $k . '}', (string) $v, $sText);
				}
			}
		}

		public static function setSourceLanguage(string $sSourceLanguage)
		{
			if(!in_array($sSourceLanguage, self::$aSourceLanguages))
			{
				clsDebug::quit('Invalid source language: ' . $sSourceLanguage, __FILE__, __LINE__);
			}

			self::$sSourceLanguage = $sSourceLanguage;
		}

		public static function setTargetLanguage(string $sTargetLanguage)
		{
			if(!in_array($sTargetLanguage, self::$aTargetLanguages))
			{
				clsDebug::quit('Invalid target language: ' . $sTargetLanguage, __FILE__, __LINE__);
			}

			self::$sTargetLanguage = $sTargetLanguage;
		}

		public static function getText(array|string $sSourceText, array|string $aParams = [])
		{
			if(empty(self::$sSourceLanguage))
			{
				clsDebug::quit('No source language was set.', __FILE__, __LINE__);
			}
			elseif(empty(self::$sTargetLanguage))
			{
				clsDebug::quit('No target language was set.', __FILE__, __LINE__);
			}

			// See if translation exists?
			$sql = "SELECT `target_text` FROM `#_translations` WHERE (`target_language` = '" . clsString::escapeSql(self::$sTargetLanguage) . "') AND (`source_language` = '" . clsString::escapeSql(self::$sSourceLanguage) . "') AND (`source_text` = '" . clsString::escapeSql($sSourceText) . "') LIMIT 1;";
			$sText = clsDatabase::getValue($sql);

			if(is_false($sText))
			{
				$sRequestUrl = 'https://tools.gmu.online/translator/translation.json';
				$aPostData = array(
					'source_language' => self::$sSourceLanguage,
					'source_text' => $sSourceText,
					'target_language' => self::$sTargetLanguage,
				);

				set_time_limit(180);
				$aResponse = clsHttp::json($sRequestUrl, $aPostData);

				if($aResponse)
				{
					if(empty($aResponse['error']) && !empty($aResponse['source_language']) && !empty($aResponse['source_text']) && !empty($aResponse['target_language']) && !empty($aResponse['target_text']))
					{
						$aRecordData = array(
							'source_language' => $aResponse['source_language'],
							'source_text' => $aResponse['source_text'],
							'target_language' => $aResponse['target_language'],
							'target_text' => $aResponse['target_text']
						);

						$sql = "INSERT INTO `#_translations` SET " . clsDatabase::getQueryValues($aRecordData);
						clsDatabase::execute($sql);

						$sText = $aResponse['target_text'];
					}
					else
					{
						clsDebug::error('Error while translating.', __FILE__, __LINE__);
						clsDebug::quit($aResponse, __FILE__, __LINE__);
					}
				}
				else
				{
					clsDebug::error('Error while translating.', __FILE__, __LINE__);
					clsDebug::quit('No JSON response.', __FILE__, __LINE__);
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
	}