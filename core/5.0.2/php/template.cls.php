<?php

	class clsTemplate
	{
		protected $sFile;
		protected $sData;
		protected $aTags;
		protected $sType;

		public function __construct(string|false $sData = false, string $sType = 'html')
		{
			// Assign default {tags}
			$this->aTags = [
				'browser.ip' => clsBrowser::getIp(),
				'browser.name' => clsBrowser::getName(),
				'browser.path' => SELF_PATH,
				'browser.url' => SELF_URL,
				'browser.version' => clsBrowser::getVersion(),
				'content' => null,
				'content.style' => clsTemplate::getStyle([]),
				'content.style.default' => clsTemplate::getStyle(['color' => '#000000', 'font-family' => 'Arial, sans-serif', 'font-size' => '14px']),
				'content.style.inherit' => clsTemplate::getStyle([]),
				'content.style.text' => clsTemplate::getStyle(['color' => '#000000', 'font-family' => 'Arial, sans-serif', 'font-size' => '14px']),
				'content.style.title' => clsTemplate::getStyle(['color' => '#000000', 'font-family' => 'Arial, sans-serif', 'font-size' => '24px', 'font-weight' => 'bold']),
				'system.date' => date('d-m-Y', TIMESTAMP_NOW),
				'system.date.day' => date('d', TIMESTAMP_NOW),
				'system.date.month' => date('m', TIMESTAMP_NOW),
				'system.date.year' => date('Y', TIMESTAMP_NOW),
				'system.ip' => $_SERVER['REMOTE_ADDR'],
				'system.path' => ROOT_PATH,
				'system.time' => date('H:i', TIMESTAMP_NOW),
				'system.time.hour' => date('H', TIMESTAMP_NOW),
				'system.time.minute' => date('i', TIMESTAMP_NOW),
				'system.time.second' => date('s', TIMESTAMP_NOW),
				'system.url' => ROOT_URL,
				'user.currency' => 'EUR',
				'user.email' => clsUser::getEmail(),
				'user.id' => clsUser::getId(),
				'user.language' => clsUser::getLanguage(),
				'user.name' => clsUser::getName(),
				'website.cdn' => ROOT_URL,
				'website.path' => ROOT_PATH,
				'website.url' => ROOT_URL,
			];

			$this->setData($sData, $sType);
		}

		public static function doInstall()
		{
			if(class_exists('oMailLog'))
			{
				oMailLog::doInstall();
			}
			elseif(!clsDatabase::isTable('#_maillogs'))
			{
				$sql = "CREATE TABLE IF NOT EXISTS `#_maillogs` (
	`record_id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`record_created` INT(11) UNSIGNED DEFAULT NULL,
	`record_updated` INT(11) UNSIGNED DEFAULT NULL,
	`record_status` TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
	`name` VARCHAR(100) DEFAULT NULL,
	`from` VARCHAR(100) DEFAULT NULL,
	`to` TEXT DEFAULT NULL,
	`cc` TEXT DEFAULT NULL,
	`bcc` TEXT DEFAULT NULL,
	`subject` VARCHAR(200) DEFAULT NULL,
	`body` MEDIUMTEXT DEFAULT NULL,
	`attachments` TEXT DEFAULT NULL,
	`priority` TINYINT(3) UNSIGNED NOT NULL DEFAULT '3',
	`bounce` VARCHAR(100) DEFAULT NULL,
	`count` TINYINT(3) UNSIGNED NOT NULL DEFAULT '0',
	PRIMARY KEY (`record_id`)
);";
				clsDatabase::execute($sql);
			}
		}

		// Render the template output
		public function getData(bool $bProcessTags = true)
		{
			$sData = $this->sData ?: '';

			if(!$sData && $this->sFile)
			{
				if(clsString::endsWith($this->sFile, '.php'))
				{
					$sData = clsFile::load($this->sFile, ['aTags' => $this->aTags]);
				}
			}

			if($bProcessTags)
			{
				$sContent = null;
				$aSearch = [];
				$aReplace = [];
				
				foreach($this->aTags as $k => $v)
				{
					if(is_null($v))
					{
						continue;
					}
					elseif(clsString::isEqual($k, 'content'))
					{
						$sContent = strval($v);
					}
					else
					{						
						$aSearch[] = '{' . strval($k) . '}';
						$aReplace[] = strval($v);
					}
				}

				if(!is_null($sContent))
				{
					$sData = str_replace('{content}', $sContent, $sData);
				}

				$sData = str_replace($aSearch, $aReplace, $sData);

				if(strpos($sData, '{') !== false)
				{
					// Replace nested tags
					$sData = str_replace($aSearch, $aReplace, $sData);
				}
			}

			return $sData;
		}

		// Detect all {tags} in raw template data
		public function getDataTags(string|false $sData = false)
		{
			if($sData === false)
			{
				$sData = $this->sData;
			}

			// Get tags
			$matches = [];
			preg_match_all('/{([a-zA-Z0-9_\-\.]+)}/', $sData, $matches);

			$aTags = array_unique($matches[1]);
			sort($aTags);

			return $aTags;
		}

		public function getTags()
		{
			ksort($this->aTags);
			return $this->aTags;
		}

		// See if {tag} is set in $this->aTags
		public function issetTag(string $sName)
		{
			return (isset($this->aTags[$sName]) ? true : false);
		}

		public static function getStyle(array $aStyle)
		{
			$sStyle = '';

			if(!empty($aStyle['background']))
			{
				$sStyle .= 'background: ' . $aStyle['background'] . ';';
			}

			if(!empty($aStyle['background-color']))
			{
				$sStyle .= 'background-color: ' . $aStyle['background-color'] . ';';
			}

			if(!empty($aStyle['border-radius']))
			{
				$sStyle .= 'border-radius: ' . $aStyle['border-radius'] . ';';
			}

			if(!empty($aStyle['color']))
			{
				$sStyle .= 'color: ' . $aStyle['color'] . ';';
			}
			else
			{
				$sStyle .= 'color: inherit;';
			}

			if(!empty($aStyle['font-family']))
			{
				$sStyle .= ' font-family: ' . $aStyle['font-family'] . ';';
			}
			elseif(!empty($aStyle['family']))
			{
				$sStyle .= ' font-family: ' . $aStyle['family'] . ';';
			}
			elseif(!empty($aStyle['font']))
			{
				$sStyle .= ' font-family: ' . $aStyle['font'] . ';';
			}
			else
			{
				$sStyle .= ' font-family: inherit;';
			}

			if(!empty($aStyle['font-size']))
			{
				$sStyle .= ' font-size: ' . $aStyle['font-size'] . ';';
			}
			elseif(!empty($aStyle['size']))
			{
				$sStyle .= ' font-size: ' . $aStyle['size'] . ';';
			}
			else
			{
				$sStyle .= ' font-size: inherit;';
			}

			if(!empty($aStyle['font-weight']))
			{
				$sStyle .= ' font-weight: ' . $aStyle['font-weight'] . ';';
			}
			elseif(!empty($aStyle['bold']))
			{
				$sStyle .= ' font-weight: bold;';
			}
			elseif(array_key_exists('bold', $aStyle) && ($aStyle['bold'] === false))
			{
				$sStyle .= ' font-weight: normal;';
			}
			else
			{
				$sStyle .= ' font-weight: inherit;';
			}

			if(!empty($aStyle['font-style']))
			{
				$sStyle .= ' font-style: ' . $aStyle['font-style'] . ';';
			}
			elseif(!empty($aStyle['italic']))
			{
				$sStyle .= ' font-style: italic;';
			}
			elseif(array_key_exists('italic', $aStyle) && ($aStyle['italic'] === false))
			{
				$sStyle .= ' font-style: normal;';
			}
			else
			{
				$sStyle .= ' font-style: inherit;';
			}

			if(!empty($aStyle['text-decoration']))
			{
				$sStyle .= ' text-decoration: ' . $aStyle['text-decoration'] . ';';
			}
			elseif(!empty($aStyle['underline']))
			{
				$sStyle .= ' text-decoration: underline;';
			}
			elseif(array_key_exists('underline', $aStyle) && ($aStyle['underline'] === false))
			{
				$sStyle .= ' text-decoration: none;';
			}
			else
			{
				$sStyle .= ' text-decoration: inherit;';
			}

			return $sStyle;
		}

		// See if {tag} exists in template data
		public function isTag(string $sName)
		{
			$aTags = $this->getTags();
			return (in_array($sName, $aTags) ? true : false);
		}

		/*
			$sTemplate 		- Path to file or Content
			$aMailSettings 	- ['name' => '', 'from' => '', 'to' => '', 'cc' => ['mail@example.com', 'mail@example.com', ..], 'subject' => '', 'attachments' => [], 'priority' => 3, 'bounce' => false]
			$aMailContent 	- ['tag.name' => '<b>Tag</b> value', ..]
		*/
		public static function sendMail(?string $sTemplate, array $aMailSettings, ?array $aMailContent = null)
		{
			$aMailSettings = array_merge([
				'name' => '', // Sender name
				'from' => '', // Sender email
				'to' => [], // Reciever emails
				'cc' => [], // CC emails
				'bcc' => [], // BCC emails
				'subject' => '', //
				'content' => '',
				'attachments' => [], //
				'priority' => 3, // Priority: 1 (high), 2 or 3 (low)
				'bounce' => false, // Bounce email
				'debug' => false,
			], $aMailSettings);

			if(empty($sTemplate))
			{
				clsDebug::quit('Cannot send mail. Template is empty.', __FILE__, __LINE__);
			}

			if(clsString::startsWith($sTemplate, '/') && !clsString::startsWith($sTemplate, ROOT_PATH) && !strpos($sTemplate, LF))
			{
				$sTemplate = ROOT_PATH . $sTemplate;
			}

			$oTemplate = new clsTemplate($sTemplate);

			$oTemplate->setRecord($aMailSettings, 'mail.');

			if($aMailContent && is_array($aMailContent))
			{
				$oTemplate->setRecord($aMailContent);
			}

			if(empty($aMailSettings['from']) || empty($aMailSettings['to']) || empty($aMailSettings['subject']))
			{
				clsDebug::quit('Cannot send mail. Missing required fields (from, to, subject)', __FILE__, __LINE__);
			}
			else
			{
				$iMailCount = 0;
				$aMailTo = [];
				$aMailCc = [];
				$aMailBcc = [];

				if(is_string($aMailSettings['to']))
				{
					$aMailTo = clsString::toArray($aMailSettings['to']);
				}
				elseif(is_array($aMailSettings['to']))
				{
					$aMailTo = $aMailSettings['to'];
				}

				if(is_string($aMailSettings['cc']))
				{
					$aMailCc = clsString::toArray($aMailSettings['cc']);
				}
				elseif(is_array($aMailSettings['cc']))
				{
					$aMailCc = $aMailSettings['cc'];
				}

				if(is_string($aMailSettings['bcc']))
				{
					$aMailBcc = clsString::toArray($aMailSettings['bcc']);
				}
				elseif(is_array($aMailSettings['bcc']))
				{
					$aMailBcc = $aMailSettings['bcc'];
				}

				$aMailTo = array_unique(array_filter($aMailTo, 'clsSyntax::isEmail'));
				$aMailCc = array_unique(array_filter($aMailCc, 'clsSyntax::isEmail'));
				$aMailBcc = array_unique(array_filter($aMailBcc, 'clsSyntax::isEmail'));

				// Save mail in logs
				self::doInstall();

				foreach($aMailTo as $sEmail)
				{
					if($sEmail && clsSyntax::isEmail($sEmail))
					{
						$oTemplate->setTag('mail.to', $sEmail);
						$sMailBody = $oTemplate->getData();

						if(!$sMailBody)
						{
							$sMailBody = $aMailSettings['content'] ?: '';
						}

						if(!empty($aMailSettings['debug']))
						{
							ksort($aMailSettings);
							ksort($oTemplate->aTags);

							echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
							echo "\r\n<br><br><b>MAIL SETTINGS</b><br>\r\n";
							echo clsArray::toTable($aMailSettings);
							echo "\r\n<br><br><b>MAIL TAGS</b><br>\r\n";
							echo clsArray::toTable($oTemplate->aTags);
							echo "\r\n<br><br><b>MAIL PREVIEW</b><br>\r\n";
							echo $sMailBody;
							exit;
						}

						clsMail::sendHtml((empty($aMailSettings['name']) ? $aMailSettings['from'] : $aMailSettings['name']), $aMailSettings['from'], $sEmail, $aMailSettings['subject'], $sMailBody, (empty($aMailSettings['attachments']) ? false : $aMailSettings['attachments']), (empty($aMailSettings['priority']) ? 3 : $aMailSettings['priority']), (empty($aMailSettings['bounce']) ? false : $aMailSettings['bounce']), $aMailCc, $aMailBcc);
						$iMailCount = 1 + sizeof($aMailCc) + sizeof($aMailBcc);

						$aRecordData = [
							'record_created' => TIMESTAMP_NOW,
							'record_updated' => TIMESTAMP_NOW,
							'datetime' => TIMESTAMP_YMDHIS,
							'name' => $aMailSettings['name'],
							'from' => $aMailSettings['from'],
							'to' => $sEmail,
							'cc' => $aMailCc,
							'bcc' => $aMailBcc,
							'subject' => $aMailSettings['subject'],
							'body' => $sMailBody,
							'attachments' => $aMailSettings['attachments'],
							'priority' => $aMailSettings['priority'],
							'bounce' => $aMailSettings['bounce'],
							'count' => $iMailCount,
						];

						clsDatabase::insertById('#_maillogs', $aRecordData);
					}
				}

				return $iMailCount;
			}

			return false;
		}

		// Set the raw template data
		public function setData(string|false $sData = false, string $sType = 'html')
		{
			$this->sData = '';
			$this->sFile = false;
			$this->sType = $sType;

			if(is_string($sData))
			{
				if(strpos($sData, LF) !== false || strpos($sData, CR) !== false)
				{
					$this->sData = $sData;
				}
				elseif(clsString::endsWith($sData, '.php'))
				{
					$this->sFile = $sData;
					$this->sType = 'html';
				}
				elseif(clsString::endsWith($sData, '.html'))
				{
					$this->sData = clsFile::read($sData);
					$this->sFile = $sData;
					$this->sType = 'html';
				}
				elseif(clsString::endsWith($sData, '.txt'))
				{
					$this->sData = clsFile::read($sData);
					$this->sFile = $sData;
					$this->sType = 'text';
				}
				else
				{
					$this->sData = $sData;
				}
			}
		}

		// Assign a value to a tag
		public function setRecord(array $aRecord, string $sPrefix = '', ?bool $bEscapeHtmlBR = null)
		{
			if($bEscapeHtmlBR || (is_null($bEscapeHtmlBR) && ($this->sType == 'html')))
			{
				$aRecord = clsArray::escapeHtmlBR($aRecord);
			}

			foreach($aRecord as $k => $v)
			{
				if(is_null($v))
				{
					$this->aTags[$sPrefix . $k] = 'null';
				}
				elseif(is_array($v))
				{
					if($v)
					{
						$a = clsArray::flatten($v, $sPrefix . $k . '.');

						foreach($a as $k2 => $v2)
						{
							$this->aTags[$k2] = $v2;
						}
					}
				}
				elseif(is_bool($v))
				{
					$this->aTags[$sPrefix . $k] = ($v ? 'true' : 'false');
				}
				elseif(is_numeric($v))
				{
					$this->aTags[$sPrefix . $k] = $v;
				}
				elseif(is_string($v))
				{
					$this->aTags[$sPrefix . $k] = strval($v);
				}
			}
		}

		public function setStyle(array $aStyle, ?string $sElement = null)
		{
			$this->aTags['content.style' . ($sElement ? '.' . $sElement : '')] = clsTemplate::getStyle($aStyle);
		}

		// Assign a value to a tag
		public function setTag(string $sName, mixed $sValue, bool $bOverride = true, ?bool $bEscapeHtmlBR = null)
		{
			if(is_null($sValue))
			{
				$sValue = 'null';
			}
			elseif(is_array($sValue))
			{
				if($sValue)
				{
					$this->setTags(clsArray::flatten($sValue, $sName . '.'), $bEscapeHtmlBR);
					return true;
				}
			}
			elseif(is_bool($sValue))
			{
				$sValue = ($sValue ? 'true' : 'false');
			}
			elseif(is_numeric($sValue))
			{
				$sValue = $sValue;
			}
			elseif(is_string($sValue))
			{
				$sValue = strval($sValue);

				if($bEscapeHtmlBR || (is_null($bEscapeHtmlBR) && ($this->sType == 'html')))
				{
					$sValue = clsString::escapeHtmlBR($sValue);
				}
			}

			if($bOverride || !array_key_exists($sName, $this->aTags))
			{
				$this->aTags[$sName] = $sValue;
				return true;
			}

			return false;
		}

		public function setTags(array $aTags, ?bool $bEscapeHtmlBR = null)
		{
			foreach($aTags as $k => $v)
			{
				$this->setTag($k, $v, true, $bEscapeHtmlBR);
			}
		}
	}
