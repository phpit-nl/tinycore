<?php

	/*
		This class supports the creating of a standard forms.
	*/

	require_once('php/resourcefield.cls.php');

	class clsResourceForm
	{
		protected $sName = '';
		protected $aSettings = [];
		protected $aButtons = [];

		protected $aData = [];
		protected $aErrors = [];
		protected $aFields = [];
		protected $aLanguages = [];
		protected $aTabs = [];
		protected $sActiveTab = null;
		protected $bReloadTabs = false; // When changing tabs, reload the page to show the correct fields

		protected $bUploadFiles = false;
		protected $aUploadedFiles = [];

		public function __construct(?array $aOptions = null, array|bool|null $aData = null)
		{
			if(!is_array($aOptions))
			{
				$aOptions = [];
			}

			if(!empty($aOptions['name']))
			{
				$this->sName = $aOptions['name'];
			}
			else
			{
				$this->sName = 'resourceform_' . clsRandom::getCode(32);
			}

			if(is_bool($aData))
			{
				if(empty($aData))
				{
					// Reset form data in session
					$this->setSavedData(null);
				}

				// Load form data from session (if any)
				$aData = $this->getSavedData();
			}

			$this->aData = $aData;

			if(empty($aOptions['action']))
			{
				$aOptions['action'] = '';
			}

			if(empty($aOptions['ajax']))
			{
				$aOptions['ajax'] = false;
			}

			if(empty($aOptions['after']))
			{
				$aOptions['after'] = '';
			}

			if(empty($aOptions['append']))
			{
				$aOptions['append'] = '';
			}

			if(empty($aOptions['before']))
			{
				$aOptions['before'] = '';
			}

			if(empty($aOptions['buttons']))
			{
				$aOptions['buttons'] = [];
				// $aOptions['buttons'][] = array('name' => '', 'type' => 'submit', 'label' => clsLanguage::getTranslation('resourceform', 'Submit'));
			}

			$aOptions['captcha'] = !empty($aOptions['captcha']);
			$aOptions['captcha_no_labels'] = !empty($aOptions['captcha_no_labels']);

			if(empty($aOptions['class']))
			{
				$aOptions['class'] = '';
			}

			if(empty($aOptions['css']))
			{
				$aOptions['css'] = '';
			}

			if(empty($aOptions['disabled']))
			{
				$aOptions['disabled'] = false;
			}

			$aOptions['form_no_labels'] = !empty($aOptions['form_no_labels']);

			if(empty($aOptions['language']) || !clsSyntax::isLanguage($aOptions['language']))
			{
				$aOptions['language'] = '';
			}

			if(empty($aOptions['languages']))
			{
				$this->aLanguages = ['en-us', 'nl-nl'];
			}
			else
			{
				$this->aLanguages = clsString::toArray($aOptions['languages']);
			}

			if(empty($aOptions['onsubmit']))
			{
				$aOptions['onsubmit'] = '';
			}

			if(empty($aOptions['prepend']))
			{
				$aOptions['prepend'] = '';
			}

			if(array_key_exists('reload_tabs', $aOptions))
			{
				$this->bReloadTabs = (!empty($aOptions['reload_tabs']));
			}

			// Active Tab
			if(empty($aOptions['tab']))
			{
				$aOptions['tab'] = '';
			}

			$aOptions['protection'] = !empty($aOptions['protection']);

			// If user is signed in,
			if(class_exists('clsUser', false) && clsUser::getId())
			{
				$aOptions['captcha'] = false;
			}

			$this->aSettings = $aOptions;


			// Add fields
			if(!empty($aOptions['fields']) && is_array($aOptions['fields']))
			{
				$this->setFields($aOptions['fields']);
			}


			// Add buttons
			if(!empty($aOptions['buttons']) && is_array($aOptions['buttons']))
			{
				$this->addButtons($aOptions['buttons']);
			}


			// Add buttons
			if(!empty($aOptions['tabs']) && is_array($aOptions['tabs']))
			{
				$this->addTabs($aOptions['tabs']);
			}
		}

		public function addButton(mixed $aButton)
		{
			if(is_array($aButton))
			{
				if(empty($aButton['class']))
				{
					$aButton['class'] = '';
				}

				if(empty($aButton['confirm']))
				{
					$aButton['confirm'] = '';
				}

				if(empty($aButton['label']))
				{
					$aButton['label'] = '';
				}

				if(empty($aButton['name']))
				{
					$aButton['name'] = '';
				}

				if(empty($aButton['onclick']))
				{
					if(empty($aButton['url']))
					{
						$aButton['onclick'] = '';
					}
					elseif(!empty($aButton['target']))
					{
						$aButton['onclick'] = 'JS_WEBSITE.open(\'' . clsString::escapeJavascript($aButton['url']) . '\');';
					}
					else
					{
						$aButton['onclick'] = 'JS_WEBSITE.redirect(\'' . clsString::escapeJavascript($aButton['url']) . '\');';
					}
				}
				elseif(clsString::startsWith($aButton['onclick'], 'javascript:'))
				{
					$aButton['onclick'] = trim(substr($aButton['onclick'], 11));
				}

				if(!empty($aButton['confirm']))
				{
					if(!empty($aButton['onclick']))
					{
						$aButton['onclick'] = "if(confirm('" . clsString::escapeJavascript($aButton['confirm']) . "')) { " . $aButton['onclick'] . " } else { return false; }";
					}
					else
					{
						$aButton['onclick'] = "return confirm('" . clsString::escapeJavascript($aButton['confirm']) . "');";

						if(empty($aButton['type']))
						{
							$aButton['type'] = 'submit';
						}
					}
				}

				if(empty($aButton['roles']))
				{
					$aButton['roles'] = [];
				}
				else
				{
					$aButton['roles'] = clsString::toArray($aButton['roles']);
				}

				if(empty($aButton['title']))
				{
					$aButton['title'] = '';
				}

				if(empty($aButton['type']))
				{
					if(empty($aButton['onclick']))
					{
						$aButton['type'] = 'submit';
					}
					else
					{
						$aButton['type'] = 'button';
					}
				}

				$this->aButtons[] = $aButton;
			}
			elseif(is_string($aButton))
			{
				
			}
			else
			{
				$this->aButtons[] = false;
			}
		}

		public function addButtons(array $aButtons)
		{
			foreach($aButtons as $aButton)
			{
				$this->addButton($aButton);
			}
		}

		public function addButtonSpacer()
		{
			$this->addButton(false);
		}

		public function addField(array $aField)
		{
			$xData = null;

			if(!$this->bReloadTabs || !$this->sActiveTab || empty($aField['tab']) || ($aField['tab'] == $this->sActiveTab)) // Only add fields that are in the active tab(s)
			{
				if(!empty($aField['name']) && is_array($this->aData))
				{
					if(!empty($aField['type']) && in_array($aField['type'], ['textarea_multilanguage', 'textfield_multilanguage'])) // Language Field
					{
						foreach($this->getLanguages() as $sLanguage)
						{
							if(array_key_exists($sLanguage, $this->aData) && array_key_exists($aField['name'], $this->aData[$sLanguage]))
							{
								$xData[$sLanguage] = $this->aData[$sLanguage][$aField['name']];
							}
						}
					}
					elseif(array_key_exists($aField['name'], $this->aData)) // Setting Field
					{
						$xData = $this->aData[$aField['name']];
					}
				}

				$this->aFields[] = new clsResourceField($this, $aField, $xData);

				if(!empty($aField['type']) && in_array($aField['type'], ['upload_bulk', 'upload_document', 'upload_documents', 'upload_file', 'upload_files', 'upload_image', 'upload_images']))
				{
					$this->bUploadFiles = true;
				}
			}
		}

		public function addFields(array $aFields)
		{
			foreach($aFields as $aField)
			{
				$this->addField($aField);
			}
		}

		public function addHtml(string $sHtml, array $aFieldSettings = [])
		{
			$this->addField(array_merge([
				'default' => $sHtml,
				'label' => '',
				'name' => false,
				'required' => false,
				'type' => 'html',
			], $aFieldSettings));
		}

		public function addJsCode(string $sCode, string $sType = 'ONREADY')
		{
			if(empty($this->aSettings['javascripts']))
			{
				$this->aSettings['javascripts'] = [$sType => []];
			}
			elseif(empty($this->aSettings['javascripts'][$sType]))
			{
				$this->aSettings['javascripts'][$sType] = [];
			}

			$this->aSettings['javascripts'][$sType][] = $sCode;
		}

		public function addSeparator(array $aFieldSettings = [])
		{
			$this->addField(array_merge([
				'default' => '<hr>',
				'label' => false,
				'name' => false,
				'required' => false,
				'type' => 'html',
			], $aFieldSettings));
		}

		public function addSeperator(array $aFieldSettings = [])
		{
			return $this->addSeparator($aFieldSettings);
		}

		public function addSpacer(array $aFieldSettings = [])
		{
			$this->addField(array_merge([
				'default' => '&nbsp;',
				'label' => '',
				'name' => false,
				'required' => false,
				'type' => 'html',
			], $aFieldSettings));
		}

		public function addTab(array $aTab)
		{
			if(empty($aTab['label']))
			{
				clsDebug::quit('No label found for tab.', __FILE__, __LINE__);
			}
			elseif(empty($aTab['value']))
			{
				clsDebug::quit('No value found for tab.', __FILE__, __LINE__);
			}
			else
			{
				if(empty($this->aTabs)) // Add JS?
				{
					$this->addJsCode("JS_TABS.init('#" . $this->sName . " > .resourceform-tabs');");
				}

				if($this->bReloadTabs && empty($this->sActiveTab))
				{
					$this->setActiveTab($aTab['value']);
				}

				$this->aTabs[] = $aTab;
			}
		}

		public function addTabs(array|string $aTabs)
		{
			foreach($aTabs as $aTab)
			{
				$this->addTab($aTab);
			}
		}

		public function createMissingTableColumns(string $sTableName)
		{
			if(DEBUG_MODE >= 5)
			{
				foreach($this->aFields as $oField)
				{
					$sColumnName = $oField->getName();

					if(empty($sColumnName) || $oField->isReadonly() || $oField->isDisabled() || !$oField->isQueryValue())
					{
						// Do not create column
					}
					elseif(!clsDatabase::isColumn($sTableName, $sColumnName))
					{
						$sFieldType = $oField->getSetting('input_type');

						if($sColumnName == 'record_key')
						{
							$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` VARCHAR(100) DEFAULT NULL;";
						}
						elseif(clsString::endsWith($sColumnName, '_id'))
						{
							$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` INT(11) UNSIGNED DEFAULT NULL;";
						}
						elseif(clsString::endsWith($sColumnName, '_ids'))
						{
							$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` TEXT DEFAULT NULL;";
						}
						elseif(in_array($sFieldType, ['textfield_date', 'textfield_datetime', 'textfield_integer', 'textfield_time', 'textfield_timestamp'])) // INT(11)
						{
							$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` INT(11) UNSIGNED DEFAULT NULL;";
						}
						elseif(in_array($sFieldType, ['textfield_float'])) // DECIMAL(16,4)
						{
							$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` DECIMAL(16,4) DEFAULT NULL;";
						}
						elseif(in_array($sFieldType, ['textarea_code', 'textarea_csv', 'textarea_html', 'textarea_json', 'textarea_psv', 'textarea_ssv', 'textarea_text', 'textarea_translation', 'textarea_ubb', 'textarea_wysiwyg'])) // LONGTEXT
						{
							$iMaxLength = $oField->getSetting('max_length');
							
							if($iMaxLength && ($iMaxLength <= 1024)) // VARCHAR
							{
								$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` VARCHAR(" . $iMaxLength . ") DEFAULT NULL;";
							}
							elseif($iMaxLength && ($iMaxLength <= 65535)) // TEXT
							{
								$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` TEXT DEFAULT NULL;";
							}
							elseif($iMaxLength && ($iMaxLength <= 16777215)) // MEDIUMTEXT
							{
								$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` TEXT DEFAULT NULL;";
							}
							else // LONGTEXT
							{
								$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` LONGTEXT DEFAULT NULL;";
							}
						}
						elseif(in_array($sFieldType, ['media_document', 'media_file', 'media_image'])) // TEXT
						{
							$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` TEXT DEFAULT NULL;";
						}
						else // VARCHAR(255)
						{
							$iMaxLength = $oField->getSetting('max_length') ?: 255;

							if($iMaxLength && ($iMaxLength <= 1024)) // VARCHAR
							{
								$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` VARCHAR(" . $iMaxLength . ") DEFAULT NULL;";
							}
							elseif($iMaxLength && ($iMaxLength <= 65535)) // TEXT
							{
								$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` TEXT DEFAULT NULL;";
							}
							elseif($iMaxLength && ($iMaxLength <= 16777215)) // MEDIUMTEXT
							{
								$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` TEXT DEFAULT NULL;";
							}
							else // LONGTEXT
							{
								$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumnName) . "` LONGTEXT DEFAULT NULL;";
							}
						}

						if(clsDatabase::execute($sql, true))
						{
							clsUser::notice(t('Column "{0}" was added to table {1}.', [$sColumnName, $sTableName]), __FILE__, __LINE__);
							clsUser::debug($sql, __FILE__, __LINE__);
						}
					}
				}
			}
		}

		// Remove uploaded files from server
		public function deleteUploadedFiles()
		{
			// Remove uploaded files
			foreach($this->aUploadedFiles as $sFilePath)
			{
				@unlink($sFilePath);
			}

			$this->aUploadedFiles = [];
		}

		public function doPost(bool $bSetDefaultError = true, bool $bStoreFiles = true)
		{
			if(clsPost::isForm($this->sName, $this->aSettings['protection']))
			{
				$bPostValid = true;


				// Capture special URLs
				foreach(['cancel_url', 'continue_url', 'copy_url', 'delete_url', 'next_url', 'redirect_url', 'save_url', 'update_url'] as $sKey)
				{
					if($sUrl = clsPost::getText('_' . $sKey))
					{
						$this->aSettings[$sKey] = $sUrl;
					}
				}


				// Validate fields
				foreach($this->aFields as $oField)
				{
					$bFieldValid = $oField->doPost();

					if($bFieldValid === false)
					{
						$bPostValid = false;
					}
				}


				// Validate captcha
				if(!empty($this->aSettings['captcha']))
				{
					$sCaptcha = clsPost::getText('captcha_code');

					if(is_empty($sCaptcha) || empty($_SESSION['captcha'][$this->getName()]) || (strcasecmp($sCaptcha, $_SESSION['captcha'][$this->getName()]) !== 0))
					{
						$bPostValid = false;
						$this->aErrors[] = ['type' => 'warning', 'text' => clsLanguage::getTranslation('resourceform', 'Invalid captcha entered'), 'file' => __FILE__, 'line' => __LINE__];
					}
					else
					{
						// Reset captcha, so it can't be used again
						$_SESSION['captcha'][$this->getName()] = '';
					}
				}


				// Validate Post Protection
				if($bPostValid && $this->aSettings['protection'])
				{
					if(clsResourceForm::validateProtectionField($this->sName))
					{
						// OK!
					}
					else
					{
						$bPostValid = false;
						$this->aErrors[] = ['type' => 'error', 'text' => clsLanguage::getTranslation('resourceform', 'Form protection check failed! Please try again.'), 'file' => __FILE__, 'line' => __LINE__];
					}
				}


				if(!$bPostValid && $bSetDefaultError)
				{
					$this->setError(false, __FILE__, __LINE__);
				}

				if($bPostValid && $bStoreFiles)
				{
					$this->doStoreFiles();
				}

				return $bPostValid;
			}

			return false;
		}

		public function doStoreFiles()
		{
			foreach($this->aFields as $oField)
			{
				$oField->doStoreFiles();
			}
		}

		public function get(array|string $sKey, $xDefault = null)
		{
			if(array_key_exists($sKey, $this->aSettings))
			{
				return $this->aSettings[$sKey];
			}

			return $xDefault;
		}

		public function getActiveTab()
		{
			return $this->sActiveTab;
		}

		public function getAfter(array $aParams = [])
		{
			if(!empty($this->aSettings['after_callback']))
			{
				if(is_callable($this->aSettings['after_callback']))
				{
					if(!empty($this->aSettings['after_params']))
					{
						return call_user_func_array($this->aSettings['after_callback'], $this->aSettings['after_params']);
					}
					else
					{
						return call_user_func($this->aSettings['after_callback']);
					}
				}
				else
				{
					clsDebug::quit('Unknown callback function "' . $this->aSettings['after_callback'] . '"', __FILE__, __LINE__);
				}
			}
			elseif(!empty($this->aSettings['after_html']))
			{
				return $this->aSettings['after_html'];
			}
			elseif(!empty($this->aSettings['after']))
			{
				return $this->aSettings['after'];
			}

			return '';
		}

		public function getAppend(array $aParams = [])
		{
			if(!empty($this->aSettings['append_callback']))
			{
				if(is_callable($this->aSettings['append_callback']))
				{
					if(!empty($this->aSettings['append_params']))
					{
						return call_user_func_array($this->aSettings['append_callback'], $this->aSettings['append_params']);
					}
					else
					{
						return call_user_func($this->aSettings['append_callback']);
					}
				}
				else
				{
					clsDebug::quit('Unknown callback function "' . $this->aSettings['append_callback'] . '"', __FILE__, __LINE__);
				}
			}
			elseif(!empty($this->aSettings['append_html']))
			{
				return $this->aSettings['append_html'];
			}
			elseif(!empty($this->aSettings['append']))
			{
				return $this->aSettings['append'];
			}

			return '';
		}

		public function getBefore(array $aParams = [])
		{
			if(!empty($this->aSettings['before_callback']))
			{
				if(is_callable($this->aSettings['before_callback']))
				{
					if(!empty($this->aSettings['before_params']))
					{
						return call_user_func_array($this->aSettings['before_callback'], $this->aSettings['before_params']);
					}
					else
					{
						return call_user_func($this->aSettings['before_callback']);
					}
				}
				else
				{
					clsDebug::quit('Unknown callback function "' . $this->aSettings['before_callback'] . '"', __FILE__, __LINE__);
				}
			}
			elseif(!empty($this->aSettings['before_html']))
			{
				return $this->aSettings['before_html'];
			}
			elseif(!empty($this->aSettings['before']))
			{
				return $this->aSettings['before'];
			}

			return '';
		}

		public function getCss()
		{
			return $this->aSettings['css'];
		}

		public function getData()
		{
			return $this->aData ?: [];
		}

		public function getEncType()
		{
			if($this->bUploadFiles)
			{
				return ' enctype="multipart/form-data"';
			}

			return '';
		}

		public function getError(int $iIndex = 0)
		{
			if(sizeof($this->aErrors) > $iIndex)
			{
				return $this->aErrors[$iIndex];
			}

			return false;
		}

		public function getErrors()
		{
			return $this->aErrors;
		}

		public function getField(string $sFieldName)
		{
			foreach($this->aFields as $oField)
			{
				if(strcmp($oField->getName(), $sFieldName) === 0)
				{
					return $oField;
				}
			}

			return null;
		}

		public function getFields()
		{
			return $this->aFields;
		}

		public function getFieldValue(string $sFieldName)
		{
			if($oField = $this->getField($sFieldName))
			{
				return $oField->getValue();
			}

			return null;
		}

		public static function getFormData(string $sFormName)
		{
			if(!empty($_SESSION['forms'][$sFormName]['data']))
			{
				return $_SESSION['forms'][$sFormName]['data'];
			}

			return null;
		}

		public function getJavascript(bool $bSections = true)
		{
			if($bSections)
			{
				return $this->aSettings['javascripts'];
			}
			else
			{
				$aJavascripts = [];

				if(!empty($this->aSettings['javascripts']) && is_array($this->aSettings['javascripts']))
				{
					foreach($this->aSettings['javascripts'] as $k => $aSnippets)
					{
						foreach($aSnippets as $sSnippet)
						{
							$aJavascripts[] = $sSnippet;
						}
					}
				}

				return $aJavascripts;
			}
		}

		public function getLanguage()
		{
			return $this->aSettings['language'];
		}

		public function getLanguages()
		{
			return $this->aLanguages;
		}

		public function getName()
		{
			return $this->sName;
		}

		public function getPrepend(array $aParams = [])
		{
			if(!empty($this->aSettings['prepend_callback']))
			{
				if(is_callable($this->aSettings['prepend_callback']))
				{
					if(!empty($this->aSettings['prepend_params']))
					{
						return call_user_func_array($this->aSettings['prepend_callback'], $this->aSettings['prepend_params']);
					}
					else
					{
						return call_user_func($this->aSettings['prepend_callback']);
					}
				}
				else
				{
					clsDebug::quit('Unknown callback function "' . $this->aSettings['prepend_callback'] . '"', __FILE__, __LINE__);
				}
			}
			elseif(!empty($this->aSettings['prepend_html']))
			{
				return $this->aSettings['prepend_html'];
			}
			elseif(!empty($this->aSettings['prepend']))
			{
				return $this->aSettings['prepend'];
			}

			return '';
		}

		public static function getProtectionField(?string $sFormName)
		{
			if(!empty($sFormName))
			{
				$_SESSION['forms'][$sFormName]['secure_field_name'] = clsRandom::getCode(32);
				$_SESSION['forms'][$sFormName]['secure_field_value'] = clsRandom::getCode(32);

				return '<input name="' . clsString::escapeHtml($_SESSION['forms'][$sFormName]['secure_field_name']) . '" type="hidden" value="' . clsString::escapeHtml($_SESSION['forms'][$sFormName]['secure_field_value']) . '">
				<input style="display: none !important;" name="this_form_email" type="text" value="">';
			}

			return '';
		}

		public function getQueryValue(string $sFieldName)
		{
			if($oField = $this->getField($sFieldName))
			{
				return $oField->getQueryValue();
			}

			return null;
		}

		public function getSavedData()
		{
			return clsResourceForm::getFormData($this->sName);
		}

		public function getValues(?string $sGroupName = null, ?string $sLanguageCode = null)
		{
			$aValues = [];

			foreach($this->aFields as $oField)
			{
				$bAddValue = true;

				if(!is_null($sGroupName) && !$oField->isGroup($sGroupName))
				{
					$bAddValue = false;
				}
				elseif(!is_null($sLanguageCode) && !$oField->isLanguage($sLanguageCode))
				{
					$bAddValue = false;
				}

				if($bAddValue)
				{
					if($k = $oField->getName())
					{
						$aValues[$k] = $oField->getValue();
					}
				}
			}

			ksort($aValues);
			return $aValues;
		}

		public function hasErrors()
		{
			return sizeof($this->aErrors);
		}

		public function hideCaptchaLabels()
		{
			return !empty($this->aSettings['captcha_no_labels']);
		}

		public function hideLabels()
		{
			return !empty($this->aSettings['form_no_labels']);
		}

		public function isDisabled()
		{
			return !empty($this->aSettings['disabled']);
		}

		public function isPosted(bool $bDoPost = false)
		{
			if(!empty($this->sName))
			{
				if(clsPost::isForm($this->sName, $this->aSettings['protection']))
				{
					if($bDoPost)
					{
						return $this->doPost();
					}

					return true;
				}

				return false;
			}

			return false;
		}

		public function loadCss(mixed $oHtmlBuilder)
		{
			if(is_object($oHtmlBuilder) && is_array($this->aSettings['css']) && sizeof($this->aSettings['css']))
			{
				foreach($this->aSettings['css'] as $k => $v)
				{
					$oHtmlBuilder->addCssCode($v);
				}
			}
		}

		// Add errors to system message board
		public function loadErrors()
		{
			if(sizeof($this->aErrors))
			{
				foreach($this->aErrors as $aError)
				{
					clsUser::message($aError['type'], $aError['text'], $aError['file'], $aError['line']);
				}

				return true;
			}

			return false;
		}

		public function loadJavascript(mixed $oHtmlBuilder)
		{
			if($oHtmlBuilder && is_object($oHtmlBuilder))
			{
				if(!empty($this->aSettings['javascripts']) && is_array($this->aSettings['javascripts']))
				{
					foreach($this->aSettings['javascripts'] as $k => $aSnippets)
					{
						$k = clsString::toUppercase($k);

						if(in_array($k, array('HEAD_BEFORE_FILES', 'HEADER_BEFORE_FILES', 'HEAD', 'HEADER', 'HEAD_AFTER_FILES', 'HEADER_AFTER_FILES', 'BODY_BEFORE_FILES', 'BODY', 'BODY_AFTER_FILES', 'BODY_READY', 'READY', 'BODY_ONREADY', 'ONREADY', 'BODY_ONLOAD', 'ONLOAD', 'BODY_LOAD', 'LOAD')))
						{
							foreach($aSnippets as $sSnippet)
							{
								$oHtmlBuilder->addJsCode($sSnippet, $k);
							}
						}
					}
				}
			}
		}

		public function saveData()
		{
			clsResourceForm::setFormData($this->sName, $this->getQueryValues());
		}

		public function set(string $sKey, $xValue)
		{
			$this->aSettings[$sKey] = $xValue;
		}

		public function setActiveTab(mixed $sTab = true)
		{
			if(is_bool($sTab) && $sTab) // Detect active tab from post/get
			{
				$this->sActiveTab = clsPost::getText('_tabname', null) ?: clsGet::getText(['resourceform', 'tab'], null);
			}
			elseif(is_string($sTab) && not_empty($sTab))
			{
				$this->sActiveTab = $sTab;
			}

			if(empty($this->sActiveTab) && $this->aTabs)
			{
				// Set default active tab to first tab
				foreach($this->aTabs as $aTab)
				{
					$this->sActiveTab = $aTab['value'];
					break;
				}
			}

			if($this->bReloadTabs && $this->sActiveTab && $this->aFields)
			{
				$aFields = [];

				// Remove fields that are not in the active tab(s)
				foreach($this->aFields as $iFieldIndex => $oField)
				{
					if($oField->getTab() == $this->sActiveTab)
					{
						$aFields[] = $oField;
					}
				}

				$this->aFields = $aFields;
			}
		}

		public function setButtons(array $aButtons)
		{
			$this->aButtons = [];

			foreach($aButtons as $aButton)
			{
				$this->addButton($aButton);
			}
		}

		public function setCaptcha(bool $bCaptcha, bool $bHideCaptchaLabels = false)
		{
			$this->aSettings['captcha'] = $bCaptcha;
			$this->aSettings['captcha_no_labels'] = $bHideCaptchaLabels;
		}

		public function setData(array $aData, bool $bMerge = true)
		{
			if(!$bMerge)
			{
				$this->aData = [];
			}

			foreach($aData as $k => $v)
			{
				$this->aData[$k] = $v;
			}
		}

		public function setError(array|string|false $sText = false, string|false $sFile = false, string|int|false $iLine = false)
		{
			if($sText === false)
			{
				$sText = clsLanguage::getText('resourceform', 'Form cannot be submitted. Please verify your input.');
			}

			clsUser::error($sText, $sFile, $iLine);
		}

		public function setFields(array $aFields)
		{
			$this->bUploadFiles = false;
			$this->aFields = [];

			foreach($aFields as $aField)
			{
				$this->addField($aFields);
			}
		}

		public static function setFormData(?string $sFormName, ?array $aData = null)
		{
			if(!empty($sFormName))
			{
				$_SESSION['forms'][$sFormName]['data'] = $aData;
			}
		}

		public function setReloadTabs(bool $bReload = true)
		{
			$this->bReloadTabs = ($bReload ? true : false);
			$this->setActiveTab($bReload);
		}

		public function setSavedData(?array $aData = null)
		{
			clsResourceForm::setFormData($this->sName, $aData);
		}

		public function setUploadedFile(string $sFilePath)
		{
			$this->aUploadedFiles[] = $sFilePath;
		}

		// Load form output as html
		public function toHtml(array $aParams = [])
		{
			global $oHtmlBuilder;
			$iTabActive = null;
			$sTabActive = null;

			if($this->aTabs)
			{
				if(clsPost::isForm($this->sName))
				{
					$sTabActive = clsPost::getText('_tabname', null) ?: clsPost::getText('_tabindex', null) ?: clsPost::getText('_tab', null) ?: clsGet::getText(['resourceform', 'tab'], null) ?: clsGet::getText(['core', 'tab'], null);
				}
				else
				{
					$sTabActive = clsGet::getText(['resourceform', 'tab'], null) ?: clsGet::getText(['core', 'tab'], null);
				}

				if($sTabActive)
				{
					if(is_numeric($sTabActive) && isset($this->aTabs[$sTabActive]))
					{
						$iTabActive = intval($sTabActive);
					}
					else
					{
						foreach($this->aTabs as $iTabIndex => $aTab)
						{
							if(!empty($aTab['value']) && ($aTab['value'] == $sTabActive))
							{
								$iTabActive = $iTabIndex;
								break;
							}
						}
					}
				}

				if(is_null($iTabActive))
				{
					$iTabActive = 0;

					foreach($this->aTabs as $iTabIndex => $aTab)
					{
						if(!empty($aTab['active']))
						{
							$iTabActive = $iTabIndex;
						}
					}
				}
			}

			$sHtml = '';

			if($sBefore = $this->getBefore($aParams))
			{
				$sHtml .= '
<div class="resourceform-before">
	' . clsHtml::addTabs(trim($sBefore), 1) . '
</div>';
			}

			$sHtml .= '
<form action="' . clsString::escapeHtml($this->aSettings['action']) . '" class="resourceform' . (empty($this->aSettings['class']) ? '' : ' ' . trim($this->aSettings['class'])) . (clsPost::isForm($this->sName) ? ' posted' : ' not-posted') . '"' . $this->getEncType() . ' id="' . clsString::escapeHtml($this->sName) . '" lang="' . clsLanguage::getCode() . '" method="post"' . (empty($this->aSettings['attributes']) ? '' : ' ' . $this->aSettings['attributes']) . ' name="' . clsString::escapeHtml($this->sName) . '"' . (empty($this->aSettings['onsubmit']) ? ' onsubmit="javascript: return JS_RESOURCEFORM.' . (empty($this->aSettings['ajax']) ? 'submit' : 'post') . 'Form(this);"' : ' onsubmit="' . clsString::escapeHtml($this->aSettings['onsubmit']) . '"') . '>
	<div class="resourceform-hidden hidden">
		<input name="_form" type="hidden" value="' . clsString::escapeHtml($this->sName) . '">';

			if($this->aTabs)
			{
				$sHtml .= '
		<input name="_tab" type="hidden" value="' . $iTabActive . '">
		<input name="_tabindex" type="hidden" value="' . $iTabActive . '">
		<input name="_tabname" type="hidden" value="' . clsString::escapeHtml($this->sActiveTab ?: '') . '">';
			}

			// Capture special URLs
			foreach(['cancel_url', 'continue_url', 'copy_url', 'delete_url', 'next_url', 'redirect_url', 'save_url', 'update_url'] as $sKey)
			{
				if(!empty($this->aSettings[$sKey]))
				{
					$sHtml .= '
		<input name="_' . $sKey . '" type="hidden" value="' . clsString::escapeHtml($this->aSettings[$sKey]) . '">';
				}
			}

			foreach($this->aFields as $oField)
			{
				if($oField->isTextfieldHidden())
				{
					$sHtml .= '
		<input id="' . clsString::escapeHtml($oField->getId()) . '" name="' . clsString::escapeHtml($oField->getName()) . '" type="hidden" value="' . clsString::escapeHtml($oField->getValue()) . '">';
				}
			}

			if($this->aSettings['protection'])
			{
				$sHtml .= '
		' . clsResourceForm::getProtectionField($this->sName);
			}

			$sHtml .= '
	</div>';

			if($sPrepend = $this->getPrepend($aParams))
			{
				$sHtml .= '
	<div class="resourceform-prepend">' . $sPrepend . '</div>';
			}

			if($this->aTabs)
			{
				$sHtml .= '
	<div class="resourceform-tabs">
		<ul class="resourceform-tabs-labels">';

				foreach($this->aTabs as $iTabIndex => $aTab)
				{
					$sTabOnclick = '';

					if($this->bReloadTabs)
					{
						$sTabUrl = clsUrl::setParam(SELF_URL, 'resourceform[tab]', $aTab['value']);
						$sTabOnclick = ' onclick="JS_WEBSITE.redirect(\'' . clsString::escapeHtml($sTabUrl) . '\')"';
					}

					$sHtml .= '
			<li' . (($iTabActive === $iTabIndex) ? ' class="active"' : $sTabOnclick) . ' resourceform-tabindex="' . $iTabIndex . '" resourceform-tabname="' . clsString::escapeHtml($aTab['value']) . '"><div class="tab-label">' . clsString::escapeHtml($aTab['label']) . '</div></li>';
				}

				$sHtml .= '
		</ul>
		<ul class="resourceform-tabs-contents">';

				foreach($this->aTabs as $iTabIndex => $aTab)
				{
					$sFieldsHtml = '';

					foreach($this->aFields as $oField)
					{
						if(!$oField->isHidden() && !$oField->isTextfieldHidden() && $oField->isTab($aTab['value']))
						{
							$sFieldsHtml .= clsHtml::addTabs($oField->toHtml(), 4);
						}
					}

					if(empty($sFieldsHtml))
					{
						if($this->bReloadTabs)
						{
							$sFieldsHtml = '<i>' . clsLanguage::getTranslation('resourceform', 'Loading content..') . '</i>';
						}
						else
						{
							$sFieldsHtml = '<i>' . clsLanguage::getTranslation('resourceform', 'No fields available for this tab..') . '</i>';
						}
					}

					$sHtml .= '
			<li' . (($iTabActive === $iTabIndex) ? ' class="active"' : '') . '><div class="tab-content">' . $sFieldsHtml . '
			</div></li>';
				}

				$sHtml .= '
		</ul>
	</div>';
			}
			else
			{
				$sHtml .= '
	<div class="resourceform-fields">';

			foreach($this->aFields as $oField)
			{
				if(!$oField->isHidden() && !$oField->isTextfieldHidden())
				{
					$sHtml .= clsHtml::addTabs($oField->toHtml(), 2);
				}
			}

			$sHtml .= '
	</div>';
			}

			if(!empty($this->aSettings['captcha']))
			{
				$aInputCaptcha = [
					'input_type' => 'textfield_text',
					'required' => true,
					'max_length' => 10
				];

				if($this->hideCaptchaLabels() || $this->hideLabels())
				{
					$sHtml .= '
	<div class="resourcefield-input input captcha">
		<div class="captcha-group">
			<div class="captcha-image"><img onclick="javascript: this.src=\'' . (ROOT_URL . '/captcha.png?key=' . $this->sName) . '\';" src="' . ROOT_URL . '/captcha.png?key=' . $this->sName . '"></div>
			<div class="captcha-input"><input class="textfield textfield-text width-auto" name="captcha_code" placeholder="' . h('Please insert Captcha here') . '" data-resourcefield-validation="' . clsString::escapeHtml(clsArray::toJson($aInputCaptcha)) . '" type="text"></div>
		</div>
	</div>';
				}
				else
				{
					$sHtml .= '
	<div class="resourcefield-input input captcha">
		<div class="resourcefield-columns">
			<div class="resourcefield-column">
				<div class="resourcefield-label"><div class="label">Captcha</div></div>
			</div>
			<div class="captcha-group">
				<div class="resourcefield-column">
					<div class="captcha-group">
						<div class="captcha-image"><img onclick="javascript: this.src=\'' . (ROOT_URL . '/captcha.png?key=' . $this->sName) . '\';" src="' . ROOT_URL . '/captcha.png?key=' . $this->sName . '"></div>
						<div class="captcha-input"><input class="textfield textfield-text width-auto" name="captcha_code" placeholder="' . h('Please insert Captcha here') . '" data-resourcefield-validation="' . clsString::escapeHtml(clsArray::toJson($aInputCaptcha)) . '" type="text"></div>
					</div>
				</div>
			</div>
		</div>
	</div>';
				}
			}


			if($this->aButtons)
			{
				$sHtml .= '
	<div class="resourceform-buttons' . (empty($this->aSettings['buttons-class']) ? '' : ' ' . trim($this->aSettings['buttons-class'])) . '">';

				foreach($this->aButtons as $aButton)
				{
					if(empty($aButton['roles']) || in_array(clsUser::getRole(), $aButton['roles']))
					{
						if(is_array($aButton))
						{
							$sHtml .= '<button' . (empty($aButton['class']) ? '' : ' class="' . clsString::escapeHtml($aButton['class']) . '"') . ' name="' . clsString::escapeHtml($aButton['name']) . '"' . (empty($aButton['onclick']) ? '' : ' onclick="javascript: ' . clsString::escapeHtml($aButton['onclick']) . '"') . (empty($aButton['title']) ? '' : ' title="' . clsString::escapeHtml($aButton['title']) . '"') . ' type="' . ($aButton['type']) . '">' . clsString::escapeHtml($aButton['label']) . '</button>';
						}
						else
						{
							$sHtml .= '<div class="button-spacer"></div>';
						}
					}
				}

				$sHtml .= '</div>';
			}

			if($sAppend = $this->getAppend($aParams))
			{
				$sHtml .= '
	<div class="resourceform-append">' . $sAppend . '</div>';
			}

			$sHtml .= '
</form>';

			if($sAfter = $this->getAfter($aParams))
			{
				$sHtml .= '
<div class="resourceform-after">
	' . clsHtml::addTabs(trim($sAfter), 1) . '
</div>';
			}

			if($oHtmlBuilder && is_object($oHtmlBuilder))
			{
				$this->loadCss($oHtmlBuilder);
				$this->loadJavascript($oHtmlBuilder);
			}

			return $sHtml;
		}

		public static function validateProtectionField(string $sFormName, bool $bPostValid = true)
		{
			if(!empty($_SESSION['forms'][$sFormName]['secure_field_name']) && !empty($_SESSION['forms'][$sFormName]['secure_field_value']))
			{
				$sSecureFieldName = $_SESSION['forms'][$sFormName]['secure_field_name'];
				$sSecureFieldValue = $_SESSION['forms'][$sFormName]['secure_field_value'];

				$sPostedSecureFieldValue = clsPost::getText($sSecureFieldName);

				if((strcmp($sSecureFieldValue, $sPostedSecureFieldValue) === 0) && empty($_POST['this_form_email']))
				{
					$_SESSION['forms'][$sFormName]['secure_field_name'] = '';
					$_SESSION['forms'][$sFormName]['secure_field_value'] = '';

					$bPostValid = true;
				}
				else
				{
					$bPostValid = false;
				}
			}

			return $bPostValid;
		}



		// Get raw values (value as entered by user) - As entered by the user
		// Get form values (value as presented to the user) - Dates/Numbers are friendly formatted
		// Get query values (value as parsed for database) - Dates/Numbers are not formatted










		public function getTranslationQueryValues(?string $sLanguageCode)
		{
			$aValues = [];

			foreach($this->aFields as $oField)
			{
				if($oField->isQueryValue() && $oField->isGroup(false))
				{
					if($k = $oField->getName())
					{
						if($oField->isTranslation($sLanguageCode))
						{
							if(empty($sLanguageCode))
							{
								$aValues[$k] = $oField->getQueryValue();
							}
							else
							{
								$aValues[$k] = '';

								if($aTranslations = $oField->getQueryValue())
								{
									if(array_key_exists($sLanguageCode, $aTranslations))
									{
										$aValues[$k] = $aTranslations[$sLanguageCode];
									}
								}
							}
						}
					}
				}
			}

			ksort($aValues);
			return $aValues;
		}




		// Fetch all values (settings & translations combined) that match a specific group
		// false = field has NO group
		// true = field has ANY group
		// name = field matches group
		public function getGroupValues(string|false $sGroupName = false, bool $bTranslations = true)
		{
			$aValues = [];
			$aTranslations = [];
			$bTranslationsFound = false;

			foreach($this->getLanguages() as $sLanguageCode)
			{
				$aTranslations[$sLanguageCode] = [];
			}

			foreach($this->aFields as $oField)
			{
				if($oField->isQueryValue())
				{
					if($oField->isGroup($sGroupName))
					{
						if($k = $oField->getName())
						{
							if($oField->hasTranslations()) // Translations
							{
								if($aFieldTranslations = $oField->getQueryValue())
								{
									$bTranslationsFound = true;

									foreach($aFieldTranslations as $sLanguage => $sText)
									{
										$aTranslations[$sLanguage][$k] = $sText;
									}
								}
							}
							else
							{
								$aValues[$k] = $oField->getQueryValue();
							}
						}
					}
				}
			}

			if($bTranslations && $bTranslationsFound)
			{
				$aValues = array_merge($aValues, $aTranslations);
			}

			ksort($aValues);
			return $aValues;
		}

		// Fetch all values (settings & translations combined)
		public function getQueryValues(bool $bTranslations = true)
		{
			$aValues = [];
			$aTranslations = [];
			$bTranslationsFound = false;

			foreach($this->getLanguages() as $sLanguageCode)
			{
				$aTranslations[$sLanguageCode] = [];
			}

			foreach($this->aFields as $oField)
			{
				if($oField->isQueryValue())
				{
					if($k = $oField->getName())
					{
						if($oField->hasTranslations()) // Translations
						{
							if($aFieldTranslations = $oField->getQueryValue())
							{
								$bTranslationsFound = true;

								foreach($aFieldTranslations as $sLanguage => $sText)
								{
									$aTranslations[$sLanguage][$k] = $sText;
								}
							}
						}
						else
						{
							$aValues[$k] = $oField->getQueryValue();
						}
					}
				}
			}

			if($bTranslations && $bTranslationsFound)
			{
				$aValues = array_merge($aValues, $aTranslations);
			}

			ksort($aValues);
			return $aValues;
		}

		// Fetch only settings
		public function getSettingValues()
		{
			$aValues = [];

			foreach($this->aFields as $oField)
			{
				if($oField->isQueryValue())
				{
					if($k = $oField->getName())
					{
						if(!$oField->hasTranslations())
						{
							$aValues[$k] = $oField->getQueryValue();
						}
					}
				}
			}

			ksort($aValues);
			return $aValues;
		}

		// Fetch only translations
		public function getTranslationValues()
		{
			$aTranslations = [];
			$bTranslationsFound = false;

			foreach($this->getLanguages() as $sLanguageCode)
			{
				$aTranslations[$sLanguageCode] = [];
			}

			foreach($this->aFields as $oField)
			{
				if($oField->isQueryValue())
				{
					if($k = $oField->getName())
					{
						if($oField->hasTranslations()) // Translations
						{
							if($aFieldTranslations = $oField->getQueryValue())
							{
								$bTranslationsFound = true;

								foreach($aFieldTranslations as $sLanguage => $sText)
								{
									$aTranslations[$sLanguage][$k] = $sText;
								}
							}
						}
					}
				}
			}

			return $aTranslations;
		}
	}
