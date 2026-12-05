<?php

class zFormEntry extends oResource
{
	protected static $sResourceTable = '#_formentries';

	public static function doInstall()
	{
		if(!clsDatabase::isTable(static::getResourceTable()))
		{
			$sql = "CREATE TABLE `" . clsDatabase::escapeName(static::getResourceTable()) . "` (
	`record_id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`record_created` INT(11) UNSIGNED DEFAULT NULL,
	`record_updated` INT(11) UNSIGNED DEFAULT NULL,
	`record_settings` LONGTEXT DEFAULT NULL,
	`record_code` VARCHAR(50) DEFAULT NULL,
	`record_status` TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',

	`entry_code` VARCHAR(100) DEFAULT NULL,
	`entry_state` VARCHAR(50) DEFAULT NULL,
	`entry_checks` TEXT DEFAULT NULL,
	`entry_notes` TEXT DEFAULT NULL,

	`form_id` INT(11) UNSIGNED DEFAULT NULL,
	`form_multistep` TINYINT(1) UNSIGNED DEFAULT NULL,

	`client_browser` VARCHAR(255) DEFAULT NULL,
	`client_ip` VARCHAR(255) DEFAULT NULL,
	`client_country_code` VARCHAR(2) DEFAULT NULL,
	`client_language_code` VARCHAR(5) DEFAULT NULL,
	`client_url` VARCHAR(255) DEFAULT NULL,
	`client_session` VARCHAR(255) DEFAULT NULL,

	`user_id` INT(11) UNSIGNED DEFAULT NULL,
	`user_language_code` VARCHAR(5) DEFAULT NULL,
	`user_country_code` VARCHAR(2) DEFAULT NULL,
	`user_currency_code` VARCHAR(3) DEFAULT NULL,

	`company_name` VARCHAR(50) DEFAULT NULL,
	`company_coc_number` VARCHAR(50) DEFAULT NULL,
	`company_vat_number` VARCHAR(50) DEFAULT NULL,
	`company_iban` VARCHAR(50) DEFAULT NULL,

	`contact_jobtitle` VARCHAR(50) DEFAULT NULL,
	`contact_salutation` VARCHAR(50) DEFAULT NULL,
	`contact_name` VARCHAR(50) DEFAULT NULL,
	`contact_firstname` VARCHAR(50) DEFAULT NULL,
	`contact_insertionname` VARCHAR(50) DEFAULT NULL,
	`contact_lastname` VARCHAR(50) DEFAULT NULL,
	`contact_email` VARCHAR(50) DEFAULT NULL,
	`contact_phone` VARCHAR(50) DEFAULT NULL,
	`contact_website` VARCHAR(50) DEFAULT NULL,
	`contact_birthday` INT(11) DEFAULT NULL,
	`contact_bsn` VARCHAR(50) DEFAULT NULL,
	`contact_iban` VARCHAR(50) DEFAULT NULL,

	`address_street` VARCHAR(50) DEFAULT NULL,
	`address_number` VARCHAR(10) DEFAULT NULL,
	`address_unit` VARCHAR(50) DEFAULT NULL,
	`address_postalcode` VARCHAR(10) DEFAULT NULL,
	`address_city` VARCHAR(50) DEFAULT NULL,
	`address_region` VARCHAR(50) DEFAULT NULL,
	`address_region_code` VARCHAR(5) DEFAULT NULL,
	`address_country` VARCHAR(50) DEFAULT NULL,
	`address_country_code` VARCHAR(2) DEFAULT NULL,

	`message_subject` VARCHAR(255) DEFAULT NULL,
	`message_body` MEDIUMTEXT DEFAULT NULL,

	`api_code` VARCHAR(50) DEFAULT NULL,
	`api_status` TINYINT(1) DEFAULT NULL,
	`api_reference` VARCHAR(50) DEFAULT NULL,
	`api_data` LONGTEXT DEFAULT NULL,

	`post_data` LONGTEXT DEFAULT NULL,

	PRIMARY KEY (`record_id`)
);";
			clsDatabase::execute($sql);
		}
	}

	public static function formatCompanyName(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
	{
		if($sColumnValue)
		{
			return $sColumnValue;
		}

		return '-';
	}

	public static function formatContactName(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
	{
		if($sColumnValue)
		{
			return $sColumnValue;
		}
		elseif(!empty($aRecord['contact_firstname']))
		{
			$sName = $aRecord['contact_firstname'];

			if(!empty($aRecord['contact_insertionname']))
			{
				$sName .= ' ' . $aRecord['contact_insertionname'];
			}

			if(!empty($aRecord['contact_lastname']))
			{
				$sName .= ' ' . $aRecord['contact_lastname'];
			}

			return $sName;
		}
		elseif(!empty($aRecord['contact_lastname']))
		{
			return $aRecord['contact_lastname'];
		}

		return '-';
	}

	public static function formatEntryState(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
	{
		if($sColumnValue)
		{
			if(!empty($aRecord['form_id']))
			{
				if($oForm = oForm::getResourceById($aRecord['form_id']))
				{
					$aOptions = $oForm->getEntryStateOptions();

					if($aOption = clsOptions::getOptionByValue($aOptions, $sColumnValue))
					{
						return $aOption['label'];
					}
				}
			}

			return $sColumnValue;
		}

		return '-';
	}

	public function getExportData(array $aParams = [])
	{
		return [
			$this->d('record_created', 'd-m-Y, H:i:s'),

			// Form Data
			$this->getForm()?->s('title'),
			$this->getOptionLabel('entry_state', ['form' => $this->getForm()]),

			// Client Data
			$this->s('client_browser'),
			$this->s('client_ip'),
			$this->s('client_country_code'),
			$this->s('client_language_code'),
			$this->s('client_url'),
			$this->s('client_session'),
			
			// User Data
			$this->s('user_id'),
			$this->s('user_language_code'),
			$this->s('user_country_code'),
			$this->s('user_currency_code'),
			
			// Company Data
			$this->s('company_name'),
			$this->s('company_coc_number'),
			$this->s('company_vat_number'),
			$this->s('company_iban'),
			
			// Contact Data
			$this->s('contact_jobtitle'),
			$this->s('contact_salutation'),
			$this->s('contact_name'),
			$this->s('contact_firstname'),
			$this->s('contact_insertionname'),
			$this->s('contact_lastname'),
			$this->s('contact_email'),
			$this->s('contact_phone'),
			$this->s('contact_website'),
			$this->d('contact_birthday', 'd-m-Y'),
			$this->s('contact_bsn'),
			$this->s('contact_iban'),
			
			// Message Data
			$this->s('message_subject'),
			$this->s('message_body'),

			// Address Data
			$this->s('address_street'),
			$this->s('address_number'),
			$this->s('address_unit'),
			$this->s('address_postalcode'),
			$this->s('address_city'),
			$this->s('address_region'),
			$this->s('address_region_code'),
			$this->s('address_country'),
			$this->s('address_country_code'),

			// API Data
			$this->s('api_code'),
			$this->s('api_status'),
			$this->s('api_reference'),
		];
	}

	public static function getExportHeader(array $aParams = [])
	{
		return [
			// Form Data
			t('Date'),
			t('Form'),
			t('State'),

			// Client Data
			t('Browser'),
			t('Browser IP'),
			t('Browser Country'),
			t('Browser Language'),
			t('Browser URL'),
			t('Browser Session'),
			
			// User Data
			t('User ID'),
			t('User Language'),
			t('User Country'),
			t('User Currency'),
			
			// Company Data
			t('Company Name'),
			t('Company COC'),
			t('Company VAT'),
			t('Company IBAN'),
			
			// Contact Data
			t('Contact Job Title'),
			t('Contact Salutation'),
			t('Contact Name'),
			t('Contact Firstname'),
			t('Contact Insertionname'),
			t('Contact Lastname'),
			t('Contact Email'),
			t('Contact Phone'),
			t('Contact Website'),
			t('Contact Birthday'),
			t('Contact BSN'),
			t('Contact IBAN'),
			
			// Message Data
			t('Message Subject'),
			t('Message Body'),

			// Address Data
			t('Address Street'),
			t('Address Number'),
			t('Address Unit'),
			t('Address Postalcode'),
			t('Address City'),
			t('Address Region'),
			t('Address Region Code'),
			t('Address Country'),
			t('Address Country Code'),

			// API Data
			t('Api Code'),
			t('Api Status'),
			t('Api Reference'),
		];
	}

	public static function getEntryCheckOptions(array $aParams = [])
	{
		$aOptions = [];

		if(!empty($aParams['oForm']))
		{
			$aOptions = $aParams['oForm']->getEntryCheckOptions();
		}

		return clsArray::toOptions($aOptions, $aParams);
	}

	public static function getEntryStateOptions(array $aParams = [])
	{
		$aOptions = [];

		if(!empty($aParams['oForm']))
		{
			$aOptions = $aParams['oForm']->getEntryStateOptions($aParams);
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

	public static function getStatusOptions(array $aParams = [])
	{
		$aOptions = [];

		for($i = 0; $i < 100; $i++)
		{
			$sLabel = t('FORMENTRY_STATUS:' . $i);

			if(!clsString::startsWith($sLabel, 'FORMENTRY_STATUS:'))
			{
				$aOptions[] = ['label' => t('FORMENTRY_STATUS:' . $i), 'value' => $i];
			}
		}

		// $aOptions = clsOptions::sortByLabel($aOptions);

		if(!empty($aParams['empty']))
		{
			array_unshift($aOptions, ['label' => (is_bool($aParams['empty']) ? '-' : $aParams['empty']), 'value' => '']);
		}

		return $aOptions;
	}

/*
	public static function insertData($aData, $bIgnoreErrors = true)
	{
		$oForm = null;

		if($sFormCode = clsPost::getText('_form'))
		{
			if(clsSyntax::isInt($sFormCode))
			{
				$oForm = oForm::getResourceById($sFormCode);
			}
			else
			{
				$oForm = oForm::getResourceByCode($sFormCode);
			}
		}

		if($oForm)
		{
			$aRecordData = array_merge([
				'record_created' => TIMESTAMP_NOW,
				'record_updated' => TIMESTAMP_NOW,
				'record_code' => clsRandom::getCode(50),
				'record_status' => 1,

				'state' => null,

				// Form data
				'form_id' => $oForm->getRecordId(),
				'form_multistep' => clsPost::getInt('_step'),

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

				// Company data
				'company_name' => substr(clsPost::getText('company_name'), 0, 50),
				'company_coc_number' => substr(clsPost::getText('company_coc_number'), 0, 50),
				'company_vat_number' => substr(clsPost::getText('company_vat_number'), 0, 50),
				'company_iban' => substr(clsPost::getText('company_iban'), 0, 50),

				// Contact data
				'contact_jobtitle' => substr(clsPost::getText('contact_jobtitle'), 0, 50),
				'contact_salutation' => substr(clsPost::getText('contact_salutation'), 0, 50),
				'contact_name' => substr(clsPost::getText('contact_name'), 0, 50),
				'contact_firstname' => substr(clsPost::getText('contact_firstname'), 0, 50),
				'contact_insertionname' => substr(clsPost::getText('contact_insertionname'), 0, 50),
				'contact_lastname' => substr(clsPost::getText('contact_lastname'), 0, 50),
				'contact_email' => substr(clsPost::getText('contact_email'), 0, 50),
				'contact_phone' => substr(clsPost::getText('contact_phone'), 0, 50),
				'contact_website' => substr(clsPost::getText('contact_website'), 0, 50),
				'contact_birthday' => clsPost::getDate('contact_birthday'), // YYYYMMDD
				'contact_bsn' => substr(clsPost::getText('contact_bsn'), 0, 50),
				'contact_iban' => substr(clsPost::getText('contact_iban'), 0, 50),

				// Address data
				'address_street' => substr(clsPost::getText('address_street'), 0, 50),
				'address_number' => clsPost::getInt('address_number') ?: null,
				'address_unit' => substr(clsPost::getText('address_unit'), 0, 50),
				'address_postalcode' => substr(clsPost::getText('address_postalcode'), 0, 10),
				'address_city' => substr(clsPost::getText('address_city'), 0, 50),
				'address_region' => substr(clsPost::getText('address_region'), 0, 50),
				'address_region_code' => substr(clsPost::getText('address_region_code'), 0, 5),
				'address_country' => substr(clsPost::getText('address_country'), 0, 50),
				'address_country_code' => substr(clsPost::getText('address_country_code'), 0, 2),

				// Message data
				'message_subject' => clsPost::getText('message_subject'),
				'message_body' => clsPost::getText('message_body'),
			], $aData);

			return parent::insertData($aRecordData, $bIgnoreErrors);
		}
	}
*/

	public static function loadGraph(object $oForm, array $aParams = [])
	{
		global $oHtmlBuilder;
		$oHtmlBuilder->addJsFile('https://cdn.jsdelivr.net/npm/chart.js@3.2.1/dist/chart.min.js');

		$aParams = array_merge([
			'height' => 300,
			'width' => 800,
		], $aParams);


		// GRAPH DATA
		$iTimestampStart = strtotime('-1 Year', TIMESTAMP_BOM);
		$iTimestampEnd = TIMESTAMP_EOM;

		$aDateLabels = [];
		$aStateOptions = $oForm->getEntryStateOptions(['default_color' => 'gray']);

		$aStateCounts = [];

		$sQueryFilter = "";
		
		if(!empty($aParams['filters']))
		{
			$sQueryFilter = " AND (" . implode(") AND (", $aParams['filters']) . ")";
		}

		while($iTimestampStart < $iTimestampEnd)
		{
			$aDateLabels[] = h(date('F', $iTimestampStart), null, 'date');
			$iBeginOfMonth = $iTimestampStart;
			$iEndOfMonth = strtotime('+1 Month', $iBeginOfMonth);

			$sDateFilter = "(`record_created` >= '" . $iBeginOfMonth . "') AND (`record_created` < '" . $iEndOfMonth . "') AND (`record_status` = '1')" . $sQueryFilter;

			$sql = "SELECT COUNT(`record_id`) AS `count` FROM `#_formentries` WHERE " . $sDateFilter . ";";
			$aStateCounts['total'][] = clsDatabase::getValue($sql) ?: 0;

			foreach($aStateOptions as $aStateOption)
			{
				$sState = $aStateOption['value'];

				if(empty($aStateCounts[$sState]))
				{
					$aStateCounts[$sState] = [];
				}

				$sql = "SELECT COUNT(`record_id`) AS `count` FROM `#_formentries` WHERE " . $sDateFilter . " AND (`entry_state` = '" . clsString::escapeSql($sState) . "');";
				$aStateCounts[$sState][] = clsDatabase::getValue($sql) ?: 0;
			}

			$iTimestampStart = strtotime('+1 Month', $iTimestampStart);
		}

		$aGraphLabels = $aDateLabels;
		$aGraphData = [
			['label' => t('Total'), 'color' => 'gray', 'data' => $aStateCounts['total']],
		];

		foreach($aStateOptions as $aStateOption)
		{
			$aStateOption['data'] = $aStateCounts[$aStateOption['value']];
			$aGraphData[] = $aStateOption;
		}

		$sHtml = '
<div class="web-block margin-bottom">
	<div class="block-html overflow-scroll">' . clsStatistics::getLineGraph($aParams['width'], $aParams['height'], $aGraphLabels, $aGraphData) . '</div>
</div>';

		return $sHtml;
	}

	// Create a clsResourceList object
	public static function loadResourceList(array $aParams = [])
	{
		$aSettings = [
			'add' => false,
			'before_callback' => 'oFormEntry::loadResourceListBefore',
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
				['label' => false, 'name' => 'record_id', 'callback' => 'clsResourceList::formatIcon', 'icon' => 'fa-edit', 'url' => '/resource/edit?core[resource]=' . static::getResourceClass() . '&resource[id]={value}', 'width' => 40],
				['label' => t('Date'), 'name' => 'record_created', 'search' => 'text', 'sort' => true, 'width' => 180],
				['label' => t('State'), 'name' => 'entry_state', 'search' => 'text', 'sort' => true, 'width' => 160, 'callback' => 'oFormEntry::formatEntryState'],
				['label' => t('Company'), 'name' => 'company_name', 'search' => 'text', 'sort' => true, 'width' => 240, 'callback' => 'oFormEntry::formatCompanyName'],
				['label' => t('Contact'), 'name' => 'contact_name', 'search' => 'text', 'sort' => true, 'width' => 240, 'callback' => 'oFormEntry::formatContactName'],
				['label' => t('Email'), 'name' => 'contact_email', 'search' => 'text', 'sort' => true, 'width' => 280],
				['label' => t('Phone'), 'name' => 'contact_phone', 'search' => 'text', 'sort' => true, 'width' => 180, 'callback' => 'oFormEntry::formatPhone'],
				['label' => t('Form'), 'name' => 'form_id', 'search' => 'text', 'sort' => true, 'width' => 320, 'callback' => 'oForm::formatTitle'],
				['label' => t('Url'), 'name' => 'client_url', 'search' => 'text', 'sort' => true, 'width' => 600],
				// ['label' => 'Status', 'name' => 'record_status', 'callback' => 'clsResourceList::formatRecordStatus'],
			],
			'filters' => [], // Forced list filters
			'resource' => static::getResourceClass(),
			'search_filters' => ["`r`.`record_status` IN ('0', '1', '2')"], // Optional search filters
			'sort' => ["record_created:DESC", "company_name:ASC", "contact_name:ASC"],
		];

		if($sFormId = clsGet::getId(['form', 'id']))
		{
			$aSettings['filters'][] = "`form_id` = '" . clsString::escapeSql($sFormId) . "'";
		}

		return parent::loadResourceList(array_merge($aSettings, $aParams));
	}

	public static function loadResourceListBefore(array $aParams = [])
	{
		$oForm = null;
		$sHtml = '';

		$aQueryFilters = [];

		if($iFormId = clsGet::getId(['form', 'id']))
		{
			if($oForm = oForm::getResourceById($iFormId))
			{
				$aQueryFilters[] = "`form_id` = '" . $iFormId . "'";
			}
		}

		if($oForm)
		{
			$sHtml .= '<div class="margin-bottom-10">' .  h('Results are filtered for: {0}.', ['<b>' . $oForm->s('title') . '</b>']) . '</div>';
			$sHtml .= static::loadGraph($oForm, ['filters' => $aQueryFilters]);
		}

		return $sHtml;
	}

	public static function _saveResourceAdd(object $oResourceForm, object $oInsert, array $aParams = [])
	{
		$aRecordData = ['record_code' => clsRandom::getCode(50)];
		$oInsert->updateData($aRecordData);
	}

	public static function _saveResourceCopy(object $oResourceForm, object $oInsert, array $aParams = [])
	{
		$aRecordData = ['record_code' => clsRandom::getCode(50)];
		$oInsert->updateData($aRecordData);
	}

	public static function _saveResourceEdit(object $oResourceForm, object $oResource, array $aParams = [])
	{
		if(!$oResource->s('record_code'))
		{
			$aRecordData = ['record_code' => clsRandom::getCode(50)];
			$oResource->updateData($aRecordData);
		}
	}

	public static function _setResourceFields(object $oForm, ?object $oResource = null, array $aParams = [], bool $bEdit = false)
	{
		$oParentForm = oForm::getResourceByGET(['form', 'id']);

		if($oResource)
		{
			$oForm->set('save_url', VIEW_URL . '/resource/list?core[resource]=' . static::getResourceClass() . '&form[id]=' . $oResource->s('form_id'));
			$oForm->set('cancel_url', VIEW_URL . '/resource/list?core[resource]=' . static::getResourceClass() . '&form[id]=' . $oResource->s('form_id'));

			$oParentForm = $oResource->getForm();
		}

		$aApiData = $oResource?->a('api_data');
		$aBrowserData = array_filter([
			'client_browser' => $oResource?->s('client_browser'),
			'client_ip' => $oResource?->s('client_ip'),
			'client_country_code' => $oResource?->s('client_country_code'),
			'client_language_code' => $oResource?->s('client_language_code'),
			'client_url' => $oResource?->s('client_url'),
			'client_session' => $oResource?->s('client_session'),
		]);
		$aUserData = array_filter([
			'user_id' => $oResource?->s('user_id'),
			'user_language_code' => $oResource?->s('user_language_code'),
			'user_country_code' => $oResource?->s('user_country_code'),
			'user_currency_code' => $oResource?->s('user_currency_code'),
		]);
		$aFormData = $oResource?->a('form_data');
		$aPostData = $oResource?->a('post_data');

		$oForm->addTab(['label' => t('General'), 'value' => 'general']);
		$oForm->addTab(['label' => t('Contact'), 'value' => 'contact']);
		$oForm->addTab(['label' => t('Address'), 'value' => 'address']);
		$oForm->addTab(['label' => t('Message'), 'value' => 'message']);

		if($aFormData)
		{
			$oForm->addTab(['label' => t('Content'), 'value' => 'content']);
		}

		if($aBrowserData)
		{
			$oForm->addTab(['label' => t('Browser Data'), 'value' => 'browser']);
		}

		if($aUserData)
		{
			$oForm->addTab(['label' => t('User Data'), 'value' => 'user']);
		}

		if($aApiData)
		{
			$oForm->addTab(['label' => t('API Data'), 'value' => 'api']);
		}

		if($aPostData)
		{
			$oForm->addTab(['label' => t('POST Data'), 'value' => 'post']);
		}

		$oForm->addField([
			'default' => $oParentForm?->getId(),
			'label' => t('Form'),
			'name' => 'form_id',
			'options' => oForm::getResourceSelectOptions(['empty' => true, 'label' => ['title', ' (#', 'record_id', ')'], 'value' => 'record_id', 'filters' => ["(`record_status` = '1')" . ($oParentForm ? " OR (`record_id` = '" . $oParentForm->getId() . "')" : "")], 'sort' => ["title:ASC"]]),
			'required' => false,
			'tab' => 'general',
			'type' => 'select',
		]);

/*
		if($oResource)
		{
			$oForm->addSpacer(['tab' => 'general']);

			$oForm->addField([
				'default' => $oResource->d('record_created', 'd-m-Y, H:i:s'),
				'label' => t('Created on'),
				'tab' => 'general',
				'type' => 'html',
			]);

			$oForm->addField([
				'default' => $oResource->d('record_updated', 'd-m-Y, H:i:s'),
				'label' => t('Updated on'),
				'tab' => 'general',
				'type' => 'html',
			]);
		}
*/

		$oForm->addField([
			'label' => t('Record Status'),
			'name' => 'record_status',
			'options' => clsDatabase::getStatusOptions([1, 0, 9]),
			'tab' => 'general',
			'type' => 'select',
		]);

		if($oParentForm)
		{
			$oForm->addSpacer(['tab' => 'general']);
			$oForm->addHtml('<div class="text-bold text-uppercase text-size-150 color-theme">' . h('Process Entry') . '</div>', ['label' => false, 'tab' => 'general']);

			$oForm->addField([
				'label' => t('Internal State'),
				'name' => 'entry_state',
				'options' => static::getEntryStateOptions(['empty' => true, 'oForm' => $oParentForm]),
				'required' => false,
				'tab' => 'general',
				'type' => 'select',
			]);

			if($aEntryCheckOptions = static::getEntryCheckOptions(['oForm' => $oParentForm]))
			{
				$oForm->addField([
					'label' => t('Internal Checks'),
					'name' => 'entry_checks',
					'options' => $aEntryCheckOptions,
					'required' => false,
					'tab' => 'general',
					'type' => 'checkboxes_vertical',
				]);
			}

			$oForm->addField([
				'height' => 300,
				'label' => t('Internal Notes'),
				'name' => 'entry_notes',
				'placeholder' => t('Notes') . '..',
				'required' => false,
				'tab' => 'general',
				'type' => 'textarea_text',
			]);

			if($iMultiStep = $oParentForm->s('multistep'))
			{
				$oForm->addSpacer(['tab' => 'general']);

				$oForm->addField([
					'default' => 1,
					'instruction' => h('Multistep form: User got to step {0} of {1} steps.', [$oResource->s('form_multistep', '1'),  $iMultiStep]),
					'label' => t('Multistep'),
					'min_value' => 1,
					'max_value' => $iMultiStep,
					'name' => 'form_multistep',
					'tab' => 'general',
					'type' => 'textfield_integer',
				]);
			}
		}



		// CLIENT DATA
		if($aBrowserData)
		{
			$oForm->addField([
				'default' => '<span class="color-theme text-bold text-size-200">' . h('Browser') . '</span>',
				'label' => false,
				'tab' => 'browser',
				'type' => 'html',
			]);

			$oForm->addField([
				'label' => t('Code'),
				'max_length' => 255,
				'name' => 'client_browser',
				'placeholder' => 'Mozilla/5.0',
				'required' => false,
				'tab' => 'browser',
				'type' => 'textfield_text',
			]);

			$oForm->addField([
				'label' => t('IP'),
				'max_length' => 255,
				'name' => 'client_ip',
				'placeholder' => '123.123.123.123',
				'required' => false,
				'tab' => 'browser',
				'type' => 'textfield_text',
			]);

			$oForm->addField([
				'label' => t('Country'),
				'max_length' => 2,
				'name' => 'client_country_code',
				'placeholder' => 'NL',
				'required' => false,
				'tab' => 'browser',
				'type' => 'textfield_text',
			]);

			$oForm->addField([
				'label' => t('Language'),
				'max_length' => 5,
				'name' => 'client_language_code',
				'placeholder' => 'nl-nl',
				'required' => false,
				'tab' => 'browser',
				'type' => 'textfield_text',
			]);

			$oForm->addField([
				'label' => t('URL'),
				'max_length' => 255,
				'name' => 'client_url',
				'placeholder' => '/form-url',
				'required' => false,
				'tab' => 'browser',
				'type' => 'textfield_text',
			]);

			$oForm->addField([
				'label' => t('Session'),
				'max_length' => 255,
				'name' => 'client_session',
				'required' => false,
				'tab' => 'browser',
				'type' => 'textfield_text',
			]);
		}

		// USER
		if($aUserData)
		{
			$oForm->addField([
				'default' => '<span class="color-theme text-bold text-size-200">' . h('User') . '</span>',
				'label' => false,
				'tab' => 'user',
				'type' => 'html',
			]);

			$oForm->addField([
				'label' => t('ID'),
				'name' => 'user_id',
				'required' => false,
				'tab' => 'user',
				'type' => 'textfield_integer',
			]);

			$oForm->addField([
				'label' => t('Country'),
				'max_length' => 2,
				'name' => 'user_country_code',
				'placeholder' => 'NL',
				'required' => false,
				'tab' => 'user',
				'type' => 'textfield_text',
			]);

			$oForm->addField([
				'label' => t('Language'),
				'max_length' => 5,
				'name' => 'user_language_code',
				'placeholder' => 'nl-nl',
				'required' => false,
				'tab' => 'user',
				'type' => 'textfield_text',
			]);

			$oForm->addField([
				'label' => t('Currency'),
				'max_length' => 3,
				'name' => 'user_currency_code',
				'placeholder' => 'EUR',
				'required' => false,
				'tab' => 'user',
				'type' => 'textfield_text',
			]);
		}

		// MESSAGE
		$oForm->addField([
			'default' => '<span class="color-theme text-bold text-size-200">' . h('Message') . '</span>',
			'label' => false,
			'tab' => 'message',
			'type' => 'html',
		]);

		$oForm->addField([
			'label' => t('Subject'),
			'max_length' => 255,
			'name' => 'message_subject',
			'placeholder' => t('Subject') . '..',
			'required' => false,
			'tab' => 'message',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'height' => 600,
			'label' => t('Message'),
			'name' => 'message_body',
			'placeholder' => t('Message') . '..',
			'required' => false,
			'tab' => 'message',
			'type' => 'textarea_text',
		]);


		// FORM_DATA
		if($aFormData)
		{
			$oForm->addField([
				'default' => '<span class="color-theme text-bold text-size-200">' . h('Content') . '</span>',
				'label' => false,
				'tab' => 'content',
				'type' => 'html',
			]);

			$oForm->addField([
				'default' => clsArray::toTable($aFormData),
				'label' => false,
				'required' => false,
				'tab' => 'content',
				'type' => 'html',
			]);
		}


		// CONTACT DATA
		$oForm->addField([
			'default' => '<span class="color-theme text-bold text-size-200">' . h('Company') . '</span>',
			'label' => false,
			'tab' => 'contact',
			'type' => 'html',
		]);

		$oForm->addField([
			'label' => t('Company'),
			'max_length' => 50,
			'name' => 'company_name',
			'placeholder' => t('Company') . '..',
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('COC Number'),
			'name' => 'company_coc_number',
			'max_length' => 50,
			'placeholder' => t('NL123456789'),
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('VAT Number'),
			'max_length' => 50,
			'name' => 'company_vat_number',
			'placeholder' => t('NL987654321-B99'),
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('IBAN'),
			'max_length' => 50,
			'name' => 'company_iban',
			'placeholder' => t('NL99BANK0123456789'),
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_iban',
		]);

		$oForm->addSpacer(['tab' => 'contact']);

		$oForm->addField([
			'default' => '<span class="color-theme text-bold text-size-200">' . h('Contact') . '</span>',
			'label' => false,
			'tab' => 'contact',
			'type' => 'html',
		]);

		$oForm->addField([
			'label' => t('Job Title'),
			'max_length' => 50,
			'name' => 'contact_jobtitle',
			'placeholder' => t('Job Title'),
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Salutation'),
			'max_length' => 50,
			'name' => 'contact_salutation',
			'placeholder' => t('Mr'),
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Fullname'),
			'max_length' => 50,
			'name' => 'contact_name',
			'placeholder' => t('Fullname') . '..',
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Firstname'),
			'max_length' => 50,
			'name' => 'contact_firstname',
			'placeholder' => t('Firstname') . '..',
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Lastname'),
			'max_length' => 50,
			'name' => 'contact_lastname',
			'placeholder' => t('Lastname') . '..',
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Email'),
			'max_length' => 50,
			'name' => 'contact_email',
			'placeholder' => t('example@email.com'),
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_email',
		]);

		$oForm->addField([
			'label' => t('Phone'),
			'max_length' => 50,
			'name' => 'contact_phone',
			'placeholder' => t('06-12345678'),
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_phone',
		]);

		$oForm->addField([
			'label' => t('Website'),
			'max_length' => 50,
			'name' => 'contact_website',
			'placeholder' => 'https://www.example.com',
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Birthday'),
			'name' => 'contact_birthday',
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_date',
		]);

		$oForm->addField([
			'label' => t('BSN'),
			'max_length' => 50,
			'name' => 'contact_bsn',
			'placeholder' => 'NL123456789',
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('IBAN'),
			'max_length' => 50,
			'name' => 'contact_iban',
			'placeholder' => t('NL99BANK0123456789'),
			'required' => false,
			'tab' => 'contact',
			'type' => 'textfield_iban',
		]);

		$oForm->addField([
			'default' => '<span class="color-theme text-bold text-size-200">' . h('Address') . '</span>',
			'label' => false,
			'tab' => 'address',
			'type' => 'html',
		]);

		$oForm->addField([
			'label' => t('Street'),
			'max_length' => 50,
			'name' => 'address_street',
			'placeholder' => t('Streetname') . '..',
			'required' => false,
			'tab' => 'address',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Number'),
			'max_length' => 50,
			'name' => 'address_number',
			'placeholder' => 1,
			'required' => false,
			'tab' => 'address',
			'type' => 'textfield_integer',
		]);

		$oForm->addField([
			'label' => t('Unit'),
			'max_length' => 50,
			'name' => 'address_unit',
			'placeholder' => 'a',
			'required' => false,
			'tab' => 'address',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Postalcode'),
			'max_length' => 10,
			'min_length' => 3,
			'name' => 'address_postalcode',
			'placeholder' => '1234 AB',
			'required' => false,
			'tab' => 'address',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('City'),
			'max_length' => 50,
			'name' => 'address_city',
			'placeholder' => t('City') . '..',
			'required' => false,
			'tab' => 'address',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Region'),
			'max_length' => 50,
			'name' => 'address_region',
			'placeholder' => t('Region') . '..',
			'required' => false,
			'tab' => 'address',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Region Code'),
			'max_length' => 5,
			'name' => 'address_region_code',
			'placeholder' => t('RC'),
			'required' => false,
			'tab' => 'address',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Country'),
			'max_length' => 50,
			'name' => 'address_country',
			'placeholder' => t('Country') . '..',
			'required' => false,
			'tab' => 'address',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Country Code'),
			'max_length' => 5,
			'name' => 'address_country_code',
			'placeholder' => 'NL',
			'required' => false,
			'tab' => 'address',
			'type' => 'textfield_text',
		]);

		if($oResource && ($oResource->s('address_postalcode') || $oResource->s('address_city') || $oResource->s('address_country')))
		{
			$sUrl = 'https://www.google.com/maps/search/?api=1&query=' . clsString::escapeUrl($oResource->s('address_street') . ' ' . $oResource->s('address_number') . ', ' . $oResource->s('address_postalcode') . ' ' . $oResource->s('address_city') . ', ' . $oResource->s('address_country'));
			$oForm->addHtml('<a class="web-button background-blue" href="' . clsString::escapeHtml($sUrl) . '" target="_blank">' . h('View address on Google Maps') . '</a>', ['label' => '', 'tab' => 'address']);
		}

		// API
		if($aApiData)
		{
			$oForm->addField([
				'default' => '<span class="color-theme text-bold text-size-200">' . h('API') . '</span>',
				'label' => false,
				'tab' => 'api',
				'type' => 'html',
			]);

			$oForm->addField([
				'label' => t('Code'),
				'max_length' => 50,
				'name' => 'api_code',
				'required' => false,
				'tab' => 'api',
				'type' => 'textfield_text',
			]);

			$oForm->addField([
				'label' => t('Status'),
				'max_length' => 50,
				'name' => 'api_status',
				'required' => false,
				'tab' => 'api',
				'type' => 'textfield_text',
			]);

			$oForm->addField([
				'label' => t('Reference'),
				'max_length' => 50,
				'name' => 'api_reference',
				'required' => false,
				'tab' => 'api',
				'type' => 'textfield_text',
			]);

			$oForm->addField([
				'default' => clsArray::toTable($aApiData),
				'label' => false,
				'tab' => 'api',
				'type' => 'html',
			]);
		}


		// DATA
		if($aPostData)
		{
			$oForm->addField([
				'default' => '<span class="color-theme text-bold text-size-200">$_POST</span>',
				'label' => false,
				'tab' => 'post',
				'type' => 'html',
			]);

			$oForm->addField([
				'default' => clsArray::toTable($aPostData),
				'label' => false,
				'required' => false,
				'tab' => 'post',
				'type' => 'html',
			]);
		}

		static::_setResourceButtons($oForm, $oResource, $aParams, $bEdit);

		if($oResource)
		{
			$oResource->getForm()->_addEntryFields();
		}

		return $oForm;
	}
}
