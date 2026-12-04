<?php

	oModule::access(__FILE__);

	// Setup database tables
	oModule::doInstall();




	$sHtml = '';
	$sViewName = 'admin-module-list';

	// Process bulkactions
	if(clsPost::isForm($sViewName))
	{
		$aSelectedRecordIds = clsPost::getIntegers('records');
		$bSoftDelete = true;

		if($aSelectedRecordIds)
		{
			// Filter records when required
			$sql = "SELECT `record_id` FROM `#_modules` WHERE " . clsDatabase::getQueryIsListed(false, clsModerator::isDS()) . " AND " . clsModerator::getQueryIsEditable() . " AND " . clsDatabase::getQueryIn($aSelectedRecordIds, 'record_id', true, true) . " ORDER BY `record_id` ASC;";
			$aSelectedRecordIds = clsDatabase::getValues($sql);
		}

		if($aSelectedRecordIds)
		{
			if(clsPost::isButton('records_add'))
			{
				$sRedirectUrl = clsSystem::getUrl('admin-module-add', array('module' => array('id' => $aSelectedRecordIds[0])));
				clsUrl::redirect($sRedirectUrl);
			}
			elseif(clsPost::isButton('records_disable'))
			{
				clsTableBuilder::doBulkactionValues('#_modules', $aSelectedRecordIds, array('record_status' => '0'));
			}
			elseif(clsPost::isButton('records_enable'))
			{
				clsTableBuilder::doBulkactionValues('#_modules', $aSelectedRecordIds, array('record_status' => '1'));
			}
			elseif(clsPost::isButton('records_hide'))
			{
				clsTableBuilder::doBulkactionValues('#_modules', $aSelectedRecordIds, array('record_status' => '2'));
			}
		}
		elseif(clsPost::isButton('records_add'))
		{
			$sRedirectUrl = clsSystem::getUrl('admin-module-add');
			clsUrl::redirect($sRedirectUrl);
		}
		else
		{
			clsSystem::warning(clsLanguage::getText('database', 'No records were selected.'), __FILE__, __LINE__);
		}
	}

	$sql = "SELECT `record_id`, `record_index`, `record_status`, `icon`, `record_code`, `title`, `view`, `access_domains`, `access_moderators`, `access_roles` FROM `#_modules` WHERE " . clsDatabase::getQueryIsListed(false, clsModerator::isDS()) . getApplicationSearchQuery(['title']) . " ORDER BY `record_index` ASC, `title` ASC, `record_id` ASC;";
	$aRecords = clsDatabase::getRecords($sql);

	clsSystem::query($sql, __FILE__, __LINE__);

	$aTableOptions = [
		'checkboxes' => true,
		'radioboxes' => false,
		'statusses' => true,

		'protection' => true,
		'scrollable' => false,
		// 'toggable' => 'lb_getRecordData',
	];

	$oTableBuilder = new clsTableBuilder($sViewName, $aTableOptions, $aRecords);

	$oTableBuilder->addColumn(['name' => 'record_id', 'label' => '', 'callback' => 'lb_getFontAwesomeIcon', 'width' => 39]);
	$oTableBuilder->addColumn(['name' => 'title', 'label' => t('Name'), 'width' => 200]);
	// $oTableBuilder->addColumn(['name' => 'record_id', 'label' => '', 'callback' => 'lb_getViewButton', 'width' => 39]);
	$oTableBuilder->addColumn(['name' => 'record_id', 'label' => '', 'callback' => 'lb_getEditButton', 'width' => 39]);
	// $oTableBuilder->addColumn(['name' => 'record_id', 'label' => '', 'callback' => 'lb_getAccessButton', 'width' => 39]);
	$oTableBuilder->addColumn(['name' => 'record_index', 'label' => t('Sort order'), 'width' => 120]);
	$oTableBuilder->addColumn(['name' => 'record_code', 'label' => t('Code'), 'width' => 120]);
	$oTableBuilder->addColumn(['name' => 'record_id', 'label' => t('Domains'), 'callback' => 'lb_getDomainAccess', 'width' => 120]);
	$oTableBuilder->addColumn(['name' => 'record_id', 'label' => t('Roles'), 'callback' => 'lb_getRoleAccess', 'width' => 180]);
	$oTableBuilder->addColumn(['name' => 'record_id', 'label' => t('Moderators'), 'callback' => 'lb_getModeratorAccess', 'width' => 180]);


	// Bulkaction buttons
	$sAddUrl = ROOT_URL . '/index.php?core[view]=admin-module-add';
	$oTableBuilder->addButton(['name' => 'records_enable', 'label' => t('Enable'), 'type' => 'submit', 'onclick' => 'javascript: return confirm(\'' . clsString::escapeJavascript(clsLanguage::getText('database', 'Are you sure you want to enable the selected records?')) . '\')']);
	$oTableBuilder->addButton(['name' => 'records_hide', 'label' => t('Hide'), 'type' => 'submit', 'onclick' => 'javascript: return confirm(\'' . clsString::escapeJavascript(clsLanguage::getText('database', 'Are you sure you want to hide the selected records?')) . '\')']);
	$oTableBuilder->addButton(['name' => 'records_disable', 'label' => t('Disable'), 'type' => 'submit', 'onclick' => 'javascript: return confirm(\'' . clsString::escapeJavascript(clsLanguage::getText('database', 'Are you sure you want to disable the selected records?')) . '\')']);
	$oTableBuilder->addButton(['type' => 'spacer']);
	$oTableBuilder->addButton(['name' => 'records_add', 'class' => 'background-green-dark', 'label' => t('Add'), 'type' => 'submit']);
	
	$sImportUrl = ROOT_URL . '/index.php?core[view]=admin-module-import';
	$oTableBuilder->addButton(['name' => 'records_import', 'class' => 'background-green-dark', 'label' => t('Import'), 'type' => 'button', 'onclick' => 'JS_UTIL.redirect(\'' . $sImportUrl . '\');']);


	$sHtml = '
<div class="web-justified">
	<div class="web-justified">
		<div class="web-panel">
			<div class="panel-title">' . h('Modules') . '</div>
			<div class="panel-intro">' . h('List of registered modules.') . '</div>
			<div class="panel-content">' . $oTableBuilder->toHtml() . '
			</div>
		</div>
	</div>
</div>';

	return $sHtml;





	function lb_getFontAwesomeIcon($oTableBuilder, $aRecord, $aColumn, $sValue, $iRecordIndex)
	{
		if(!empty($aRecord['record_code']))
		{
			if($aRecord['view'] && clsString::startsWith($aRecord['view'], 'javascript:'))
			{
				$sOnclick = $aRecord['view'];
				return '<div class="tablebuilder-icon"><a' . fa($aRecord['icon'] ?: 'fa-database', 40) . ' href="#" onclick="' . clsString::escapeHtml($sOnclick) . '" title="' . h('Icon') . '"></a></div>';
			}
			else
			{
				$sViewUrl = ROOT_URL . '?core[view]=' . ($aRecord['view'] ?: 'admin-' . $aRecord['record_code'] . '-list');
				return '<div class="tablebuilder-icon"><a' . fa($aRecord['icon'] ?: 'fa-database', 40) . ' href="' . clsString::escapeHtml($sViewUrl) . '" target="_blank" title="' . h('Icon') . '"></a></div>';
			}
		}

		return '&nbsp;';
	}

	function lb_getDomainAccess($oTableBuilder, $aRecord, $aColumn, $sValue, $iRecordIndex)
	{
		if(!empty($aRecord['access_domains']))
		{
			return sizeof(clsJson::toArray($aRecord['access_domains']));
		}

		return '<i>All domains</i>';
	}

	function lb_getModeratorAccess($oTableBuilder, $aRecord, $aColumn, $sValue, $iRecordIndex)
	{
		if(!empty($aRecord['access_roles']) || !empty($aRecord['access_moderators']))
		{
			if($aModerators = clsJson::toArray($aRecord['access_moderators']))
			{
				return sizeof($aModerators) . ' ' . t('Moderators');
			}

			return '-';
		}

		return '<i>All moderators</i>';
	}

	function lb_getRoleAccess($oTableBuilder, $aRecord, $aColumn, $sValue, $iRecordIndex)
	{
		if(!empty($aRecord['access_roles']) || !empty($aRecord['access_moderators']))
		{
			if($aRoles = clsJson::toArray($aRecord['access_roles']))
			{
				return implode(', ', $aRoles);
			}

			return '-';
		}

		return '<i>All roles</i>';
	}

	function lb_getEditButton($oTableBuilder, $aRecord, $aColumn, $sValue, $iRecordIndex)
	{
		$bEdit = true;

		if(clsModerator::isSupervisor())
		{
			$bEdit = in_array($aRecord['record_status'], array(0, 1, 2, 3, 4, 5, 6));
		}
		elseif(clsModerator::isAdministrator())
		{
			$bEdit = in_array($aRecord['record_status'], array(0, 1, 2, 3, 4, 5));
		}
		else
		{
			$bEdit = in_array($aRecord['record_status'], array(0, 1, 2, 3, 4));
		}

		if($bEdit)
		{
			$sEditUrl = ROOT_URL . '/index.php?core[view]=admin-module-edit&module[id]=' . intval($sValue);
			return '<div class="tablebuilder-icon"><a' . fa('fa-edit', 40) . ' href="' . clsString::escapeHtml($sEditUrl) . '" title="' . h('Edit') . '"></a></div>';
		}

		return '&nbsp;';
	}

	function lb_getViewButton($oTableBuilder, $aRecord, $aColumn, $sValue, $iRecordIndex)
	{
		if(!empty($aRecord['record_code']))
		{
			if($aRecord['view'] && clsString::startsWith($aRecord['view'], 'javascript:'))
			{
				$sOnclick = $aRecord['view'];
				return '<div class="tablebuilder-icon"><a' . fa('fa-search', 40) . ' href="#" onclick="' . clsString::escapeHtml($sOnclick) . '" title="' . h('View') . '"></a></div>';
			}
			else
			{
				$sViewUrl = ROOT_URL . '?core[view]=admin-' . $aRecord['record_code'] . '-list&search[reset]=1';
				return '<div class="tablebuilder-icon"><a' . fa('fa-search', 40) . ' href="' . clsString::escapeHtml($sViewUrl) . '" target="_blank" title="' . h('View') . '"></a></div>';
			}
		}

		return '&nbsp;';
	}
