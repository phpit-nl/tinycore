<?php

class oMailLog extends oResource
{
	protected static $sResourceLabelColumn = 'subject';
	protected static $aResourceSearchColumns = ['subject', 'body', 'to'];
	protected static $sResourceTable = '#_maillogs';

	public static function doInstall()
	{
		if(!clsDatabase::isTable(static::getResourceTable()))
		{
			$sql = "CREATE TABLE `" . clsDatabase::escapeName(static::getResourceTable()) . "` (
	`record_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`record_created` INT UNSIGNED DEFAULT NULL,
	`record_updated` INT UNSIGNED DEFAULT NULL,
	`record_code` VARCHAR(100) DEFAULT NULL,
	`record_status` TINYINT UNSIGNED NOT NULL DEFAULT '1',
	`mailaccount_id` INT UNSIGNED DEFAULT NULL,
	`mailtemplate_id` INT UNSIGNED DEFAULT NULL,
	`user_id` INT UNSIGNED DEFAULT NULL,
	`resource_class` VARCHAR(50) DEFAULT NULL,
	`resource_id` INT UNSIGNED DEFAULT NULL,
	`sent_datetime` VARCHAR(30) DEFAULT NULL,
	`sender_name` VARCHAR(100) DEFAULT NULL,
	`sender_email` VARCHAR(100) DEFAULT NULL,
	`receiver_company` VARCHAR(100) DEFAULT NULL,
	`receiver_name` VARCHAR(100) DEFAULT NULL,
	`receiver_email` VARCHAR(100) DEFAULT NULL,
	`cc` TEXT DEFAULT NULL,
	`bcc` TEXT DEFAULT NULL,
	`subject` VARCHAR(255) DEFAULT NULL,
	`body` MEDIUMTEXT DEFAULT NULL,
	`attachments` TEXT DEFAULT NULL,
	`priority` TINYINT UNSIGNED NOT NULL DEFAULT '1',
	`bounce` VARCHAR(100) DEFAULT NULL,
	`count` TINYINT UNSIGNED NOT NULL DEFAULT '1',
	PRIMARY KEY (`record_id`),
    KEY (`mailaccount_id`),
    KEY (`user_id`),
    KEY (`mailtemplate_id`)
);";
			clsDatabase::execute($sql);
		}
	}

	public static function getPriorityOptions(array $aParams = [])
	{
		$aOptions = [
			['label' => t('High'), 'value' => 1],
			['label' => t('Normal'), 'value' => 2],
			['label' => t('Low'), 'value' => 3],
		];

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
				// ['label' => t('Selected resources: Export ({0})', [',']), 'value' => 'BULKACTION_RESOURCE_EXPORT_CSV', 'callback' => static::getResourceClass() . '::bulkResourceExport', 'callback_params' => ['seperator' => ',']],
				// ['label' => t('Selected resources: Export ({0})', [';']), 'value' => 'BULKACTION_RESOURCE_EXPORT_EXCEL', 'callback' => static::getResourceClass() . '::bulkResourceExport', 'callback_params' => ['seperator' => ';']],
			],
			'checkboxes' => true,
			'columns' => [
				['label' => false, 'name' => 'record_id', 'callback' => 'clsResourceList::formatIcon', 'icon' => 'fa-edit', 'icon_title' => t('Edit'), 'url' => '/resource/edit?core[resource]=' . static::getResourceClass() . '&resource[id]={value}', 'width' => 40],
				['label' => false, 'name' => 'record_id', 'callback' => 'clsResourceList::formatIcon', 'icon' => 'fa-search', 'icon_title' => t('View'), 'url' => '/resource/view?core[resource]=' . static::getResourceClass() . '&resource[id]={value}', 'width' => 40],
				['label' => 'ID', 'name' => 'record_id', 'width' => 60],
				['label' => t('Sent on'), 'name' => 'sent_datetime', 'search' => 'datetime', 'sort' => true, 'width' => 180, 'callback' => 'oMailTemplate::formatDateTime'],
				['label' => t('From'), 'name' => 'sender_email', 'search' => 'text', 'sort' => true, 'width' => 240],
				['label' => t('To'), 'name' => 'receiver_email', 'search' => 'text', 'sort' => true, 'width' => 240],
				['label' => t('Subject'), 'name' => 'subject', 'search' => 'text', 'sort' => true, 'width' => 240],
				['label' => t('User'), 'name' => 'user_id', 'search' => 'text', 'sort' => true, 'width' => 240, 'callback' => 'oUser::formatName'],
				['label' => t('Template'), 'name' => 'mailtemplate_id', 'search' => 'text', 'sort' => true, 'width' => 280, 'callback' => 'oMailTemplate::formatTitle'],
				['label' => t('Sender'), 'name' => 'mailaccount_id', 'search' => 'text', 'sort' => true, 'width' => 280, 'callback' => 'oMailAccount::formatTitle'],
				// ['label' => t('Status'), 'name' => 'record_status', 'width' => 60, 'callback' => 'clsResourceList::formatInt'],
			],
			'filters' => [],
			'resource' => static::getResourceClass(),
			// 'search_filters' => ["`r`.`record_status` IN ('0', '1', '2')"], // Optional search filters
			'search_filters' => ["`r`.`record_status` < '9'"], // Optional search filters
		];

		if($iUserId = clsGet::getId(['user', 'id']))
		{
			$aSettings['filters'][] = "`user_id` = '" . $iUserId . "'";
		}

		if($iMailAccountId = clsGet::getId(['mailaccount', 'id']))
		{
			$aSettings['filters'][] = "`mailaccount_id` = '" . $iMailAccountId . "'";
		}

		if($iMailTemplateId = clsGet::getId(['mailtemplate', 'id']))
		{
			$aSettings['filters'][] = "`mailtemplate_id` = '" . $iMailTemplateId . "'";
		}

		return parent::loadResourceList(array_merge($aSettings, $aParams));
	}

	protected static function _setResourceConfigFields(object $oForm, array $aParams = [])
	{
		$oForm->addTab(['label' => t('General'), 'value' => 'general']);

		// $oForm->addHtml(clsArray::toTable(oMailLog::getConfig()), ['tab' => 'general']);

		$oForm->addField([
			'default' => 0,
			'label' => t('Remove logs'),
			'name' => 'remove_logs',
			'options' => [
				['label' => t('Never'), 'value' => 0],
				['label' => t('After 1 month'), 'value' => 1],
				['label' => t('After 3 months'), 'value' => 3],
				['label' => t('After 6 months'), 'value' => 6],
				['label' => t('After 1 year'), 'value' => 12],
			],
			'tab' => 'general',
			'type' => 'select',
		]);

		static::_setResourceButtons($oForm, null, $aParams, ['SAVE', 'CANCEL']);
	}

	protected static function _setResourceFields(object $oForm, ?object $oResource = null, array $aParams = [], bool $bEdit = false)
	{
		$oForm->addTab(['label' => t('General'), 'value' => 'general']);

		$oForm->addField([
			'default' => 1,
			'label' => t('Status'),
			'name' => 'record_status',
			'options' => clsDatabase::getStatusOptions([1, 2, 0, 9]),
			'tab' => 'general',
			'type' => 'select',
		]);

		$oForm->addSpacer(['tab' => 'general']);

		$oForm->addField([
			'label' => t('Sender'),
			'name' => 'mailaccount_id',
			'onchange' => "jQuery('#from').val(jQuery(this).find('option:selected').getData('email'));",
			'options' => oMailAccount::getResourceSelectOptions(['empty' => true, 'columns' => ['email'], 'filters' => ["(`r`.`record_id` = '" . ($oResource?->s('mailaccount_id') ?: '0') . "') OR (`record_status` = '1')"], 'add_data' => true]),
			'required' => false,
			'tab' => 'general',
			'type' => 'select',
		]);

		$oForm->addField([
			'label' => t('Template'),
			'name' => 'mailtemplate_id',
			'options' => oMailTemplate::getResourceSelectOptions(['empty' => true, 'filters' => ["(`r`.`record_id` = '" . ($oResource?->s('mailtemplate_id') ?: '0') . "') OR (`record_status` = '1')"]]),
			'required' => false,
			'tab' => 'general',
			'type' => 'select',
		]);

		$oForm->addField([
			'label' => t('User'),
			'name' => 'user_id',
			'onchange' => "jQuery('#name').val(jQuery(this).find('option:selected').getData('name')); jQuery('#to').val(jQuery(this).find('option:selected').getData('email'));",
			'options' => oUser::getResourceSelectOptions(['empty' => true, 'columns' => ['email', 'name'], 'filters' => ["(`r`.`record_id` = '" . ($oResource?->s('user_id') ?: '0') . "') OR (`record_status` = '1')"], 'add_data' => true]),
			'required' => false,
			'tab' => 'general',
			'type' => 'select',
		]);

		$oForm->addSpacer(['tab' => 'general']);

		$oForm->addField([
			'label' => t('Sent on'),
			'name' => 'sent_datetime',
			'required' => false,
			'tab' => 'general',
			'type' => 'textfield_datetime',
		]);

		$oForm->addField([
			'label' => t('Sender Name'),
			'max_length' => 200,
			'name' => 'sender_name',
			'placeholder' => t('Name') . '..',
			'required' => false,
			'tab' => 'general',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Sender Email'),
			'max_length' => 200,
			'name' => 'sender_email',
			'placeholder' => t('email@example.com'),
			'required' => false,
			'tab' => 'general',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Receiver Company'),
			'max_length' => 200,
			'name' => 'receiver_company',
			'placeholder' => t('Company') . '..',
			'required' => false,
			'tab' => 'general',
			'type' => 'textfield_text',
		]);


		$oForm->addField([
			'label' => t('Receiver Name'),
			'max_length' => 200,
			'name' => 'receiver_name',
			'placeholder' => t('Name') . '..',
			'required' => false,
			'tab' => 'general',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Receiver Email'),
			'max_length' => 200,
			'name' => 'receiver_email',
			'placeholder' => t('email@example.com'),
			'required' => false,
			'tab' => 'general',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => t('Email CC'),
			'max_length' => 200,
			'name' => 'cc',
			'placeholder' => t('email@example.com') . ', ' . t('email@example.com') . ', ..',
			'required' => false,
			'tab' => 'general',
			'type' => 'textfield_csvstring',
		]);

		$oForm->addField([
			'label' => t('Email BCC'),
			'max_length' => 200,
			'name' => 'bcc',
			'placeholder' => t('email@example.com') . ', ' . t('email@example.com') . ', ..',
			'required' => false,
			'tab' => 'general',
			'type' => 'textfield_csvstring',
		]);

		$oForm->addField([
			'default' => 2,
			'label' => t('Priority'),
			'name' => 'priority',
			'options' => static::getPriorityOptions(),
			'required' => false,
			'tab' => 'general',
			'type' => 'select',
		]);

		$oForm->addSpacer(['tab' => 'general']);

		$oForm->addField([
			'label' => t('Email Subject'),
			'max_length' => 200,
			'name' => 'subject',
			'placeholder' => t('Email Subject') . '..',
			'required' => false,
			'tab' => 'general',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'height' => 400,
			'label' => t('Email Body'),
			'name' => 'body',
			'placeholder' => t('Email Body') . '..',
			'required' => false,
			'tab' => 'general',
			'type' => 'textarea_text',
		]);

		$oForm->addField([
			'height' => 600,
			'label' => t('Email Attachments'),
			'name' => 'attachments',
			'placeholder' => t('Attachments'),
			'required' => false,
			'tab' => 'general',
			'type' => 'upload_files',
		]);

		if($oResource)
		{
			$oForm->addTab(['label' => t('Preview'), 'value' => 'preview']);

			if($sTo = $oResource->s('reciever_email'))
			{
				$oForm->addField([
					'default' => $sTo,
					'label' => t('Email To'),
					'required' => false,
					'tab' => 'preview',
					'type' => 'text',
				]);
			}

			if($sCC = $oResource->s('cc'))
			{
				$oForm->addField([
					'default' => $sCC,
					'label' => t('Email CC'),
					'required' => false,
					'tab' => 'preview',
					'type' => 'text',
				]);
			}

			if($sSubject = $oResource->s('subject'))
			{
				$oForm->addField([
					'default' => '<b>' . clsString::escapeHtml($sSubject) . '</b>',
					'label' => t('Email Subject'),
					'required' => false,
					'tab' => 'preview',
					'type' => 'html',
				]);
			}

			if($sBody = $oResource->s('body'))
			{
				if(!clsSyntax::isHtml($sBody))
				{
					$sBody = clsString::escapeHtmlBR($oResource->s('body'));
				}

				$oForm->addField([
					'default' => '<div style="border: #888888 solid 1px; padding: 17px 20px 17px 20px; max-height: 800px; overflow: auto;">' . $sBody . '</div>',
					'label' => t('Email Body'),
					'required' => false,
					'tab' => 'preview',
					'type' => 'html',
				]);
			}

			if($aAttachments = $oResource->a('attachments'))
			{
				$sAttachments = '<ul>';

				foreach($aAttachments as $i => $sAttachment)
				{
					$sAttachments .= '<li><a class="text-underline" href="' . clsString::escapeHtml(ROOT_URL . $sAttachment) . '" target="_blank">' . clsString::escapeHtml(clsFile::getName($sAttachment, false, true)) . '</a></li>';
				}

				$sAttachments .= '</ul>';

				$oForm->addField([
					'default' => $sAttachments,
					'label' => t('Email Attachments'),
					'required' => false,
					'tab' => 'preview',
					'type' => 'html',
				]);
			}
		}

		static::_setResourceButtons($oForm, $oResource, $aParams, $bEdit);

		if($oResource)
		{
			static::_setResourceButtons($oForm, $oResource, $aParams, ['VIEW']);
		}

		return $oForm;
	}
}
