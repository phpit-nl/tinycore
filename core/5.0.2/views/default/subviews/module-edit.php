<?php

	oModule::access(__FILE__);

	$sHtml = '';
	$sViewName = 'admin-module-edit';
	$sRedirectUrl = clsSystem::getUrl('admin-module-list');

	$iRecordId = clsGet::getInt(array('module', 'id'));
	$aRecord = false;

	if(!empty($iRecordId))
	{
		$sql = "SELECT * FROM `#_modules` WHERE (`record_id` = '" . $iRecordId . "') AND " . clsModerator::getQueryIsEditable() . " LIMIT 1;";
		$aRecord = clsDatabase::getRecord($sql);
	}

	if(empty($aRecord))
	{
		clsUrl::redirect($sRedirectUrl);
	}

	$oForm = new clsFormBuilder($sViewName, false, $aRecord);

	$aStatusOptions = [
		['label' => t('Enabled'), 'value' => '1'],
		['label' => t('Hidden'), 'value' => '2'],
		['label' => t('Disabled'), 'value' => '0'],
	];

	$oForm->addField(array(
		'label' => t('Name'),
		'max_length' => 100,
		'name' => 'title',
		'type' => 'textfield_text',
	));

	$oForm->addField(array(
		'label' => t('Description'),
		'max_length' => 255,
		'name' => 'description',
		'required' => false,
		'type' => 'textarea_text',
	));

	$oForm->addField(array(
		'default' => '1',
		'label' => t('Display'),
		'name' => 'record_status',
		'type' => 'select',
		'options' => $aStatusOptions,
	));

	$oForm->addField(array(
		'label' => t('Code'),
		'max_length' => 100,
		'name' => 'record_code',
		'type' => 'textfield_text',
	));

	$oForm->addField(array(
		'default' => 999,
		'label' => t('Index'),
		'name' => 'record_index',
		'type' => 'textfield_integer',
	));

	$oForm->addSpacer();

	$oForm->addField(array(
		'label' => t('Font Awesome Icon'),
		'max_length' => 100,
		'name' => 'icon',
		'pattern' => 'fa-[\\-a-z0-9]*',
		'placeholder' => 'fa-database',
		'required' => false,
		'type' => 'textfield_text',
	));

	$oForm->addField(array(
		'label' => t('Default View'),
		'max_length' => 255,
		'placeholder' => 'admin-item-list',
		'name' => 'view',
		'required' => false,
		'type' => 'textfield_text',
	));
	
	$oForm->addSeperator();

	// Domain access
	$sql = "SELECT `title`, `record_id` FROM `#_domains` ORDER BY `record_index` ASC, `title` ASC, `record_id` ASC;";
	$aDomainOptions = clsDatabase::getSelectOptions($sql, 'title', 'record_id', true);

	$oForm->addField(array(
		'instruction' => t('Show modules only for selected domains.'),
		'label' => t('Domain access'),
		'name' => 'access_domains',
		'scroll' => true,
		'type' => 'checkboxes_vertical',
		'options' => $aDomainOptions,
	));


	// Role access
	$aRoleOptions = clsModerator::getRoleOptions(clsModerator::getRoles());
	$aRoleOptions = clsCollection::sortByLabel($aRoleOptions);

	$oForm->addField(array(
		'instruction' => t('Show modules only for selected roles.'),
		'label' => t('Role access'),
		'name' => 'access_roles',
		'scroll' => true,
		'type' => 'checkboxes_vertical',
		'options' => $aRoleOptions,
	));


	// Moderator acceess
	$sql = "SELECT CONCAT(`name`, ' - ', `email`) AS `label`, `record_id` FROM `#_moderators` WHERE (`record_status` IN ('1', '2', '3', '4', '5', '6', '7')) ORDER BY `name` ASC, `record_id` ASC;";
	$aModeratorOptions  = clsDatabase::getSelectOptions($sql, 'label', 'record_id', true);

	$oForm->addField(array(
		'instruction' => t('Show modules only for selected users.'),
		'label' => t('Moderator access'),
		'name' => 'access_moderators',
		'scroll' => true,
		'type' => 'checkboxes_vertical',
		'options' => $aModeratorOptions,
	));

	$oForm->addButton(array(
		'class' => 'web-button button-theme',
		'label' => t('Save'),
		'name' => 'button_save',
		'type' => 'submit',
	));

	$oForm->addButton(array(
		'class' => 'web-button button-theme',
		'label' => t('Cancel'),
		'name' => 'button_cancel',
		'type' => 'button',
		'onclick' => 'javascript: JS_WEBSITE.doRedirect(\'' . clsString::escapeJavascript($sRedirectUrl) . '\');',
	));

	$sDeleteUrl = ROOT_URL . '/index.php?core[view]=admin-module-delete&module[id]=' . $iRecordId;

	$oForm->addButton(array(
		'class' => 'web-button background-red',
		'label' => t('Delete'),
		'name' => 'button_delete',
		'type' => 'button',
		'onclick' => 'javascript: if(confirm(\'' . t('Are you sure you want to delete the selected records?', null, 'database') . '\')) { JS_WEBSITE.doRedirect(\'' . clsString::escapeJavascript($sDeleteUrl) . '\'); }',
	));


	if($oForm->isPosted())
	{
		if($oForm->doPost())
		{
			$oForm->createMissingTableColumns('#_modules');

			$aData = $oForm->getQueryValues();
			$aData['record_updated'] = TIMESTAMP_NOW;

			clsDatabase::updateById('#_modules', $iRecordId, $aData);

			clsSystem::success(clsLanguage::getText('database', 'The record was updated.'), __FILE__, __LINE__);
			clsUrl::redirect($sRedirectUrl);
		}
	}

	$sHtml = '
<div class="web-justified">
	<div class="web-justified">
		<div class="web-panel">
			<div class="panel-title">' . h('Edit Module') . '</div>
			<div class="panel-intro">' . h('Update module information.') . '</div>
			<div class="panel-content">' . $oForm->toHtml() . '
			</div>
		</div>
	</div>
</div>';

	return $sHtml;
