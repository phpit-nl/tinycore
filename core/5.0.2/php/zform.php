<?php

class zForm extends oResource
{
	protected static $sResourceLabelColumn = 'title';
	protected static $sResourceTable = '#_forms';

	public function _addEntryFields()
	{
		if($sForm = $this->s('form'))
		{
			$sFormPath = LOCAL_PATH . '/snippets/forms/' . $sForm . '/entry-edit.php';

			if(is_file($sFormPath))
			{
				clsFile::load($sFormPath, ['oForm' => $this]);
			}
		}
	}

	public function _addFormFields()
	{
		if($sForm = $this->s('form'))
		{
			$sFormPath = LOCAL_PATH . '/snippets/forms/' . $sForm . '/form-edit.php';

			if(is_file($sFormPath))
			{
				clsFile::load($sFormPath, ['oForm' => $this]);
			}
		}
	}

	public function deleteEntry(array $aFormData, array $aParams = [])
	{
		$oEntry = null;

		if($sEntryCode = self::getEntryCode())
		{
			if($oEntry = oFormEntry::getInstanceByParams(['filters' => ["`entry_code` = '" . clsString::escapeSql($sEntryCode) . "'", "`form_id` = '" . $this->getId() . "'"]]))
			{
				$aRecordData = [
					'record_status' => 9,
				];

				$oEntry->updateData($aRecordData);
			}
		}

		return $oEntry;
	}

	public static function getEntryCode()
	{
		if($sEntryCode = clsPost::getText('_entry') ?: clsPost::getText('entry_code') ?: clsGet::getText(['entry', 'code']))
		{
			if(strlen($sEntryCode) > 30)
			{
				return $sEntryCode;
			}
		}

		return null;
	}

	public static function doInstall()
	{
		oFormEntry::doInstall();
		
		if(!clsDatabase::isTable(static::getResourceTable()))
		{
			$sql = "CREATE TABLE `" . clsDatabase::escapeName(static::getResourceTable()) . "` (
	`record_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`record_key` varchar(100) DEFAULT NULL,
	`record_created` int(11) UNSIGNED NOT NULL,
	`record_updated` int(11) UNSIGNED NOT NULL,
	`record_status` tinyint(3) UNSIGNED NOT NULL DEFAULT '1',

	`title` varchar(100) DEFAULT NULL,
	`description` varchar(500) DEFAULT NULL,
    `form` varchar(100) DEFAULT NULL,
	`settings` LONGTEXT DEFAULT NULL,

	`api_tokens` MEDIUMTEXT DEFAULT NULL,
	`api_ipaddresses` MEDIUMTEXT DEFAULT NULL,

	`hash_method` VARCHAR(255) DEFAULT NULL,
	`hash_salt` VARCHAR(255) DEFAULT NULL,

	`entry_checks` TEXT DEFAULT NULL,
	`entry_states` TEXT DEFAULT NULL,

	`user_ids` VARCHAR(255) DEFAULT NULL,

	PRIMARY KEY (`record_id`)
);";
			clsDatabase::execute($sql);
		}

		// Create missing menu items for forms
		if(clsDatabase::isTable('#_menuitems'))
		{
			$sql = "SELECT `record_id` FROM `" . clsDatabase::escapeName('#_menuitems') . "` WHERE (`resource` = 'oForm') LIMIT 1;";
			if($iParentId = clsDatabase::getValue($sql))
			{
				$sql = "SELECT `record_id`, `title` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` WHERE (`record_status` < '9') ORDER BY `record_id` ASC;";
				if($aForms = clsDatabase::getRecords($sql))
				{
					foreach($aForms as $aForm)
					{
						$sUrl = '/resource/list?core[resource]=oformentry&form[id]=' . $aForm['record_id'];

						$sql = "SELECT `record_id` FROM `" . clsDatabase::escapeName('#_menuitems') . "` WHERE (`url` = '" . clsDatabase::escapeSql($sUrl) . "') LIMIT 1;";
						if(!clsDatabase::getRecord($sql))
						{
							$aRecordData = [
								'record_created' => TIMESTAMP_NOW,
								'record_updated' => TIMESTAMP_NOW,
								'record_status' => 1,
								'record_parent' => $iParentId,
								'record_type' => 'item',
								'access' => ['S', 'A', 'M', 'U'],
								'icon' => 'fa-comment-dots',
								'en-us' => ['label' => $aForm['title']],
								'nl-nl' => ['label' => $aForm['title']],
								'url' => $sUrl,
							];

							oMenuItem::insertData($aRecordData, DEBUG_MODE);
						}
					}
				}
			}
		}
	}

	public function fetchEntry(array $aFormData, array $aParams = [])
	{
		$oEntry = null;

		if($sEntryCode = self::getEntryCode())
		{
			$oEntry = oFormEntry::getInstanceByParams(['filters' => ["`entry_code` = '" . clsString::escapeSql($sEntryCode) . "'", "`form_id` = '" . $this->getId() . "'"]]);
		}

		return $oEntry;
	}

	public static function formatEntryCount(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
	{
		if($sColumnValue)
		{
			$sql = "SELECT COUNT(`record_id`) FROM `#_formentries` WHERE (`form_id` = '" . clsDatabase::escapeSql($sColumnValue) . "') AND (`record_status` < '9');";
			return clsDatabase::getValue($sql) . 'x';
		}

		return '0x';
	}

	public function generateHash(array $aParams = [])
	{
		if($this->s('hash_method') && $this->s('hash_salt'))
		{
			return clsString::toHash(['form' => strval($this->getId()), 'date' => strval(TIMESTAMP_YMD)], $this->s('hash_method') ?: false, $this->s('hash_salt') ?: false);
		}

		return null;
	}

	public function getEntryCheckOptions(array $aParams = [])
	{
		$aOptions = [];

		if($aEntryChecks = $this->a('entry_checks'))
		{
			foreach($aEntryChecks as $sEntryCheck)
			{
				$sEntryValue = $sEntryCheck;
				$sEntryColor = '';

				if(strpos($sEntryCheck, '/') !== false)
				{
					$aEntryCheck = explode('/', $sEntryCheck);

					$sEntryCheck = trim($aEntryCheck[0]);
					$sEntryValue = trim($aEntryCheck[1] ?? '') ?: $sEntryCheck;
					$sEntryColor = trim($aEntryCheck[2] ?? '');
				}

				$aOptions[] = ['label' => t($sEntryCheck), 'value' => $sEntryValue, 'color' => $sEntryColor];
			}
		}

		return clsArray::toOptions($aOptions, $aParams);
	}

	public function getEntryStateOptions(array $aParams = [])
	{
		$aOptions = [];

		if($aEntryStates = $this->a('entry_states'))
		{
			foreach($aEntryStates as $sEntryState)
			{
				$sEntryValue = $sEntryState;
				$sEntryColor = '';

				if(strpos($sEntryState, '/') !== false)
				{
					$aEntryState = explode('/', $sEntryState);

					$sEntryState = trim($aEntryState[0]);
					$sEntryValue = trim($aEntryState[1] ?? '') ?: $sEntryState;
					$sEntryColor = trim($aEntryState[2] ?? '');
				}

				if(empty($sEntryColor) && !empty($aParams['default_color']))
				{
					$sEntryColor = $aParams['default_color'];
				}

				$aOptions[] = ['label' => t($sEntryState), 'value' => $sEntryValue, 'color' => $sEntryColor];
			}
		}

		if(empty($aOptions))
		{
			$aOptions[] = ['label' => t('New'), 'value' => 'new', 'color' => 'blue'];
			$aOptions[] = ['label' => t('Incomplete'), 'value' => 'incomplete', 'color' => 'yellow'];
			$aOptions[] = ['label' => t('In Progress'), 'value' => 'in_progress', 'color' => 'orange'];
			$aOptions[] = ['label' => t('Completed'), 'value' => 'completed', 'color' => 'green'];
			$aOptions[] = ['label' => t('Rejected'), 'value' => 'rejected', 'color' => 'red'];
			$aOptions[] = ['label' => t('Spam'), 'value' => 'spam', 'color' => 'red'];
		}

		return clsArray::toOptions($aOptions, $aParams);
	}

	public static function getFormOptions(array $aParams = [])
	{
		$aOptions = [];

		$sFormPath = LOCAL_PATH . '/snippets/forms';

		if($aFolders = clsFolder::getFolders($sFormPath, false))
		{
			foreach($aFolders as $sFolder)
			{
				$aOptions[] = ['label' => $sFolder, 'value' => $sFolder];
			}
		}

		return clsArray::toOptions($aOptions, $aParams);
	}

	public static function getHashMethodOptions(array $aParams = [])
	{
		$aOptions = [];

		// $aOptions[] = ['label' => 'SHA1024', 'value' => 'sha1024'];
		$aOptions[] = ['label' => 'SHA512', 'value' => 'sha512'];
		$aOptions[] = ['label' => 'SHA256', 'value' => 'sha256'];
		$aOptions[] = ['label' => 'MD5', 'value' => 'md5'];

		return clsArray::toOptions($aOptions, $aParams);
	}

	public static function getMultistepOptions(array $aParams = [])
	{
		$aOptions = [];
		$aOptions[] = ['label' => t('This form takes {0} step to complete.', [1]), 'value' => '1'];
		$aOptions[] = ['label' => t('This form takes {0} steps to complete.', [2]), 'value' => '2'];
		$aOptions[] = ['label' => t('This form takes {0} steps to complete.', [3]), 'value' => '3'];
		$aOptions[] = ['label' => t('This form takes {0} steps to complete.', [4]), 'value' => '4'];
		$aOptions[] = ['label' => t('This form takes {0} steps to complete.', [5]), 'value' => '5'];
		$aOptions[] = ['label' => t('This form takes {0} steps to complete.', [6]), 'value' => '6'];
		$aOptions[] = ['label' => t('This form takes {0} steps to complete.', [7]), 'value' => '7'];
		$aOptions[] = ['label' => t('This form takes {0} steps to complete.', [8]), 'value' => '8'];
		$aOptions[] = ['label' => t('This form takes {0} steps to complete.', [9]), 'value' => '9'];

		return clsArray::toOptions($aOptions, $aParams);
	}

	public static function getSecurityOptions(array $aParams = [])
	{
		$aOptions = [];
		$aOptions[] = ['label' => 'CAPTCHA', 'value' => 'captcha'];
		// $aOptions[] = ['label' => 'Hash', 'value' => 'hash'];
		$aOptions[] = ['label' => 'HoneyPot', 'value' => 'honeypot'];
		$aOptions[] = ['label' => 'Signature Date/Pass', 'value' => 'signature'];
		$aOptions[] = ['label' => 'Token', 'value' => 'token'];

		return clsArray::toOptions($aOptions, $aParams);
	}

	// Create a clsResourceList object
	public static function loadResourceList(array $aParams = [])
	{
		$aSettings = [
			'add' => true,
			'bulkactions' => [
				// ['label' => t('Bulkaction A'), 'value' => 'BULKACTION_A', 'callback' => static::getResourceClass() . '::doBulkactionA'],
				['label' => t('Selected resources: Update Record Status'), 'type' => 'select', 'value' => 'BULKACTION_RESOURCE_UPDATE_RECORD_STATUS', 'options' => [['label' => '--- ' . t('Choose a status') . ' ---', 'value' => ''], ['label' => t('Enable'), 'value' => '1'], ['label' => t('Hide'), 'value' => '2'], ['label' => t('Disable'), 'value' => '0'], ['label' => t('Delete'), 'value' => '9']], 'callback' => static::getResourceClass() . '::bulkResourceUpdateRecordStatus'],
				// ['label' => t('Selected resources: Update Record Type'), 'type' => 'select', 'value' => 'BULKACTION_RESOURCE_UPDATE_RECORD_TYPE', 'options' => [['label' => '--- ' . t('Choose a type') . ' ---', 'value' => '']], 'callback' => static::getResourceClass() . '::bulkResourceUpdateRecordType'],
				['label' => t('Selected resource: Copy'), 'value' => 'BULKACTION_RESOURCE_COPY', 'url' => '/resource/add'],
				['label' => t('Selected resources: Delete'), 'value' => 'BULKACTION_RESOURCE_DELETE', 'callback' => static::getResourceClass() . '::bulkResourceDelete'],
				['label' => t('Selected resources: Export ({0})', [',']), 'value' => 'BULKACTION_RESOURCE_EXPORT_CSV', 'callback' => static::getResourceClass() . '::bulkResourceExport', 'callback_params' => ['seperator' => ',']],
				['label' => t('Selected resources: Export ({0})', [';']), 'value' => 'BULKACTION_RESOURCE_EXPORT_EXCEL', 'callback' => static::getResourceClass() . '::bulkResourceExport', 'callback_params' => ['seperator' => ';']],
			],
			'checkboxes' => true,
			'columns' => [
				// ['label' => 'ID', 'name' => 'record_id', 'width' => 60],
				['label' => false, 'name' => 'record_id', 'callback' => 'clsResourceList::formatIcon', 'icon' => 'fa-edit', 'icon_title' => t('Edit'), 'url' => '/resource/edit?core[resource]=' . static::getResourceClass() . '&resource[id]={value}', 'width' => 40],
				['label' => false, 'name' => 'record_id', 'callback' => 'clsResourceList::formatIcon', 'icon' => 'fa-comment-dots', 'icon_title' => t('View entries'), 'url' => '/resource/list?core[resource]=oformentry&form[id]={value}', 'width' => 40],
				['label' => 'ID', 'name' => 'record_id', 'width' => 60],
				['label' => t('Name'), 'name' => 'title', 'search' => 'text', 'sort' => true, 'width' => 240],
				['label' => t('Code'), 'name' => 'record_key', 'search' => 'text', 'sort' => true, 'width' => 200],
				['label' => t('Form Entries'), 'name' => 'record_id', 'search' => 'text', 'sort' => true, 'width' => 200, 'callback' => 'oForm::formatEntryCount'],
				['label' => t('Managed By'), 'name' => 'user_ids', 'search' => 'text', 'sort' => true, 'width' => 400, 'callback' => 'oUser::formatNames'],
				// ['label' => 'Status', 'name' => 'record_status', 'callback' => 'clsResourceList::formatRecordStatus'],
			],
			'filters' => [], // Forced list filters
			'resource' => static::getResourceClass(),
			'search_filters' => ["`r`.`record_status` IN ('0', '1', '2')"], // Optional search filters
			'sort' => ["title:ASC"],
		];

		return parent::loadResourceList(array_merge($aSettings, $aParams));
	}

	// Never show CAPTCHA to signed in users
	public function requireCaptcha()
	{
		return in_array('captcha', $this->a('security')) && !clsUser::getId();
	}

	public function requireHash()
	{
		// return in_array('hash', $this->a('security')) && not_empty($this->s('hash_method'));
		return in_array('hash', $this->a('security'));
	}

	public function requireHoneyPot()
	{
		return in_array('honeypot', $this->a('security'));
	}

	public function requireSignature()
	{
		return in_array('signature', $this->a('security'));
	}

	public function requireToken()
	{
		// return in_array('token', $this->a('security')) && (sizeof(array_filter($this->a('api_tokens'))) > 0);
		return in_array('token', $this->a('security'));
	}

	public function saveEntry(array $aFormData, array $aParams = [])
	{
		$bInsert = false;
        $aColumns = clsDatabase::getColumns('#_form_entries');
        $aColumnDefinition = clsDatabase::getColumnDefinitions('#_form_entries', true);

		ksort($aFormData, SORT_NATURAL);

        $aRecordData = [
            'record_created' => TIMESTAMP_NOW,
            'record_updated' => TIMESTAMP_NOW,
            'record_settings' => [],
            'record_status' => 1,

			// Form data
			'form_id' => $this->getId(),
            'form_data' => [],
			'form_multistep' => (($this->s('multistep') > 1) ? ($aFormData['_step'] ?? null) : null),

			// Browser data
			'client_browser' => substr(clsBrowser::getInfo(), 0, 255),
			'client_ip' => substr(clsBrowser::getIp(), 0, 255),
			'client_country_code' => substr(clsBrowser::getIpCountry(), 0, 2),
			'client_language_code' => substr(clsBrowser::getLanguageCode(), 0, 5),
			'client_url' => substr(clsPost::getText('_url') ?: SELF_URL, strlen(ROOT_URL)),
			'client_session' => substr(session_id(), 0, 255),

			// User data
			'user_id' => xUser::getId(),
			'user_language_code' => substr(xUser::getLanguage(), 0, 5),
			'user_country_code' => substr(xUser::getCountry(), 0, 2),
			'user_currency_code' => substr(xUser::getCurrency(), 0, 3),

			// Raw $_POST data
			'post_data' => [TIMESTAMP_NOW => $aFormData],
        ];

        foreach($aFormData as $k => $v)
        {
            if(!in_array($k, ['record_id', 'record_created', 'record_updated', 'record_settings', 'record_status', 'form', 'form_id', 'form_data', 'form_multistep', 'entry_checks', 'entry_state', 'entry_notes', 'post_data', 'token']) && !clsSyntax::isHidden($k))
            {
				$bInsert = true;

				if(in_array($k, $aColumns))
                {
                    if(!empty($aColumnDefinition[$k]['is_type_decimal']))
                    {
						if(clsSyntax::isDecimal($v))
						{
	   	                    $aRecordData[$k] = clsString::toDecimal($v);
						}
						else
						{
							$aRecordData['form_data'][$k] = $v;
						}
                    }
                    elseif(!empty($aColumnDefinition[$k]['is_type_integer']))
                    {
						if(clsSyntax::isInt($v))
						{
	   	                    $aRecordData[$k] = clsString::toInt(trim($v));
						}
						else
						{
							$aRecordData['form_data'][$k] = $v;
						}
                    }
                    elseif(!empty($aColumnDefinition[$k]['is_type_text']))
                    {
						if(empty($aColumnDefinition[$k]['size']))
						{
							// $aRecordData[$k] = substr(strval($v), 0, 65535);
							$aRecordData[$k] = strval($v);
						}
						else
						{
	                        $aRecordData[$k] = substr(strval($v), 0, $aColumnDefinition[$k]['size']);
						}
                    }
					else
					{
						$aRecordData[$k] = $v;
					}
                }
                else
                {
					$aRecordData['form_data'][$k] = $v;
                }
            }
        }

        ksort($aRecordData['form_data'], SORT_NATURAL);
        $aRecordData['record_settings'] = $aRecordData['form_data'];

		return ($bInsert ? oFormEntry::insertResource($aRecordData, DEBUG_MODE >= 5) : null);
	}

	public function updateEntry(array $aFormData, array $aParams = [])
	{
        $aColumns = clsDatabase::getColumns('#_form_entries');
        $aColumnDefinition = clsDatabase::getColumnDefinitions('#_form_entries', true);
		$oEntry = null;
		$bUpdate = false;

		ksort($aFormData, SORT_NATURAL);

		if($sEntryCode = self::getEntryCode())
		{
			if($oEntry = oFormEntry::getInstanceByParams(['filters' => ["`entry_code` = '" . clsString::escapeSql($sEntryCode) . "'", "`form_id` = '" . $this->getId() . "'"]]))
			{
				$aRecordData = [
					'record_updated' => TIMESTAMP_NOW,
					'record_settings' => $oEntry->a('record_settings'),
					'post_data' => $oEntry->a('post_data'),
				];

				$aRecordData['post_data'][TIMESTAMP_NOW] = $aFormData;

				foreach($aFormData as $k => $v)
				{
					if(!in_array($k, ['record_id', 'record_created', 'record_updated', 'record_settings', 'record_status', 'form', 'form_id', 'form_data', 'form_multistep', 'entry_checks', 'entry_state', 'entry_notes', 'post_data', 'token']) && !clsSyntax::isHidden($k))
					{
						$bUpdate = true;

						if(in_array($k, $aColumns))
						{
							if(!empty($aColumnDefinition[$k]['is_type_decimal']))
							{
								if(clsSyntax::isDecimal($v))
								{
									$aRecordData[$k] = clsString::toDecimal($v);
								}
								else
								{
									$aRecordData['form_data'][$k] = $v;
								}
							}
							elseif(!empty($aColumnDefinition[$k]['is_type_integer']))
							{
								if(clsSyntax::isInt($v))
								{
									$aRecordData[$k] = clsString::toInt(trim($v));
								}
								else
								{
									$aRecordData['form_data'][$k] = $v;
								}
							}
							elseif(!empty($aColumnDefinition[$k]['is_type_text']))
							{
								if(empty($aColumnDefinition[$k]['size']))
								{
									// $aRecordData[$k] = substr(strval($v), 0, 65535);
									$aRecordData[$k] = strval($v);
								}
								else
								{
									$aRecordData[$k] = substr(strval($v), 0, $aColumnDefinition[$k]['size']);
								}
							}
							else
							{
								$aRecordData[$k] = $v;
							}
						}
						else
						{
							$aRecordData['form_data'][$k] = $v;
							$aRecordData['record_settings'][$k] = $v;
						}
					}
				}

				if($bUpdate)
				{
					$oEntry->updateData($aRecordData);
				}
			}
		}

		return $oEntry;
	}

	public static function _setResourceFields(object $oForm, ?object $oResource = null, array $aParams = [], bool $bEdit = false)
	{
		$oForm->addTab(['label' => t('General'), 'value' => 'general']);
		$oForm->addTab(['label' => t('Security'), 'value' => 'security']);
		$oForm->addTab(['label' => t('Entries'), 'value' => 'entries']);

		$oForm->addField([
			'instruction' => t('Select the snippet/code to use for this form. Form snippets can be found in: {0}', ['/snippets/forms/']),
			'label' => t('Code'),
			'name' => 'record_key',
			'onchange' => ($oResource ? "" : "jQuery('#title').val(this.value);"),
			'options' => static::getFormOptions(['empty' => true]),
			'tab' => 'general',
			'type' => 'select',
		]);

		$oForm->addField([
			'label' => t('Name'),
			'max_length' => 100,
			'name' => 'title',
			'placeholder' => t('Enter a recognizable name/title for this form.'),
			'tab' => 'general',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Description'),
			'max_length' => 50000,
			'name' => 'description',
			'required' => false,
			'tab' => 'general',
			'type' => 'textarea_text',
		]);

		$oForm->addField([
			'label' => t('Status'),
			'name' => 'record_status',
			'options' => clsDatabase::getStatusOptions([1, 0, 9]),
			'tab' => 'general',
			'type' => 'select',
		]);

		$oForm->addField([
			'label' => t('Security'),
			'name' => 'security',
			'options' => static::getSecurityOptions(),
			'required' => false,
			'tab' => 'security',
			'type' => 'checkboxes_vertical',
		]);

		$oForm->addSpacer(['tab' => 'security']);

		$oForm->addField([
			'icon' => 'fa-calculator',
			'icon_onclick' => "if(jQuery('#api_tokens').val()) { jQuery('#api_tokens').val(jQuery('#api_tokens').val() + ', ' + JS_WEBSITE.getRandomCode(32)); } else { jQuery('#api_tokens').val(JS_WEBSITE.getRandomCode(32)); }",
			'label' => t('API Tokens'),
			'name' => 'api_tokens',
			'required' => false,
			'tab' => 'security',
			'type' => 'textfield_csvstring',
		]);

		$oForm->addField([
			'instruction' => t('Set an API token and IP restrictions to allow external systems to submit data to this form.'),
			'label' => t('API Client IP\'s'),
			'name' => 'api_ipaddresses',
			'placeholder' => t('Whitelisted IP addresses.'),
			'required' => false,
			'tab' => 'security',
			'type' => 'textfield_csvstring',
		]);

		$oForm->addSpacer(['tab' => 'security']);

		$oForm->addField([
			'label' => t('HASH Method'),
			'name' => 'hash_method',
			'options' => static::getHashMethodOptions(['empty' => true]),
			'required' => false,
			'tab' => 'security',
			'type' => 'select',
		]);

		$oForm->addField([
			'instruction' => t('Set a HASH method/salt to validate when submitting data to this form.'),
			'label' => t('HASH Salt'),
			'max_length' => 255,
			'min_length' => 32,
			'name' => 'hash_salt',
			'required' => false,
			'tab' => 'security',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'instruction' => t('How many steps does it take to fill out this form?'),
			'label' => t('Multi-Step'),
			'name' => 'multistep',
			'options' => static::getMultistepOptions(['empty' => true]),
			'required' => false,
			'tab' => 'entries',
			'type' => 'select',
		]);

		$oForm->addField([
			'label' => t('Available States'),
			'name' => 'entry_states',
			'placeholder' => 'Label/Value/Color, Label/Value/Color, ..',
			'required' => false,
			'tab' => 'entries',
			'type' => 'textfield_csvstring',
		]);

		$oForm->addField([
			'label' => t('Available Checks'),
			'name' => 'entry_checks',
			'placeholder' => 'Label/Value/Color, Label/Value/Color, ..',
			'required' => false,
			'tab' => 'entries',
			'type' => 'textfield_csvstring',
		]);

		$oForm->addSpacer(['tab' => 'entries']);

		$oForm->addField([
			'instruction' => t('Select the users who will manage the entries for this form.'),
			'label' => t('Managed By'),
			'name' => 'user_ids',
			'options' => oUser::getResourceSelectOptions(['filters' => ["`record_status` IN ('1')"], 'role' => true, 'sort' => ['name:ASC']], $oResource?->a('user_ids')),
			'required' => false,
			'tab' => 'entries',
			'type' => 'checkboxes_vertical',
		]);

		static::_setResourceButtons($oForm, $oResource, $aParams, $bEdit);

		if($oResource)
		{
			static::_setResourceButtons($oForm, $oResource, $aParams, ['VIEW']);
			$oResource->_addFormFields();
		}

        $oForm->createMissingTableColumns(static::getResourceTable());

		return $oForm;
	}

	public static function setSecurityFields(?object $oForm = null)
	{
		$aFields = [];

		$aFields[] = [
				'default' => TIMESTAMP_YMD,
				'name' => '_signature_date',
				'type' => 'textfield_hidden',
		];

		$aFields[] = [
				'default' => $oForm->generateHash(),
				'name' => '_signature_pass',
				'type' => 'textfield_hidden',
		];

		if(in_array('honeypot', $oForm->a('security')))
		{
			$aFields[] = [
				'default' => '',
				'name' => '_email',
				'type' => 'textfield_hidden',
			];
		}

		if(in_array('captcha', $oForm->a('security')))
		{
			$oForm->setCaptcha(true);
		}

		if($oForm)
		{
			foreach($aFields as $aField)
			{
				$oForm->addField($aField);
			}
		}

		return $aFields;
	}

	public function validateSignature(string $sDate, string $sHash)
	{
		if($sDate && $sHash && clsSyntax::isDate($sDate) && clsSyntax::isHash($sHash))
		{
			// Date is yesterday or today
			if(($sDate > TIMESTAMP_YMD) || ($sDate < date('Ymd', strtotime('-2 Hours'))))
			{
				return false;
			}

			// Recreate the hash
			$sHashString = clsString::toHash(['form' => strval($this->getId()), 'date' => strval($sDate)], ($this->s('hash_method') ?: false), ($this->s('hash_salt') ?: false));

			return (strcmp($sHash, $sHashString) === 0);
		}

		return false;
	}

	public function validateHoneyPot(array|string $aFieldNames = [])
	{
		if(in_array('honeypot', $this->a('security')))
		{
			if(is_string($aFieldNames))
			{
				$aFieldNames = [$aFieldNames];
			}

			foreach($aFieldNames as $sFieldName)
			{
				if(!array_key_exists($sFieldName, $_POST) || !empty($_POST[$sFieldName]))
				{
					return false;
				}
			}
		}

		return true;
	}

	public function validateIP(mixed $sIP = true)
	{
		if($sIP)
		{
			if(!is_string($sIP))
			{
				$sIP = clsBrowser::getIP();
			}

			if($aIPs = $this->a('api_ipaddresses'))
			{
				return in_array($sIP, $aIPs);
			}

			return true;
		}

		return false;
	}

	public function validateToken(string $sToken)
	{
		if($sToken)
		{
			if($aTokens = $this->a('api_tokens'))
			{
				return in_array($sToken, $aTokens);
			}
		}

		return false;
	}
}
