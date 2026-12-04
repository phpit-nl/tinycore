<?php

	oModule::access(__FILE__);

	$sHtml = '';
	$sViewName = 'admin-module-import';
	$sRedirectUrl = clsSystem::getUrl('admin-module-list');

	$aImportOptions = [];

	$sApplicationPath = APPLICATION_PATH . '/views/admin/subviews';
	$sLocalPath = LOCAL_PATH . '/views/admin/subviews';

	$aFiles = array_unique(array_merge(clsFolder::getFiles($sApplicationPath), clsFolder::getFiles($sLocalPath)));
	sort($aFiles);
	

	$sql = "SELECT DISTINCT `record_code` FROM `#_modules` ORDER BY `record_code` ASC;";
	$aModuleCodes = clsDatabase::getValues($sql);

	foreach($aFiles as $sFile)
	{
		if(!clsFile::isHidden($sFile) && clsString::endsWith($sFile, '-list.php'))
		{
			$sModuleCode = substr($sFile, 0, -9);

			if($bInstalled = in_array($sModuleCode, $aModuleCodes))
			{
				// $aImportOptions[] = ['label' => '<span style="color: green; font-weight: bold;">' . ucfirst($sModuleCode) . '</span>', 'value' => $sModuleCode, 'html' => true];
			}
			else
			{
				$aImportOptions[] = ['label' => ucfirst($sModuleCode), 'value' => $sModuleCode];
			}
		}
	}

	$oForm = new clsFormBuilder($sViewName, false);

	$oForm->addField(array(
		'label' => false,
		'name' => 'import',
		'type' => 'checkboxes_vertical',
		'options' => $aImportOptions,
	));

	$oForm->addButton(array(
		'class' => 'web-button button-theme',
		'label' => t('Import'),
		'name' => 'button_import',
		'type' => 'submit',
	));

	$oForm->addButton(array(
		'class' => 'web-button button-theme',
		'label' => t('Cancel'),
		'name' => 'button_cancel',
		'type' => 'button',
		'onclick' => 'javascript: JS_WEBSITE.doRedirect(\'' . clsString::escapeJavascript($sRedirectUrl) . '\');',
	));

	if($oForm->isPosted())
	{
		if($oForm->doPost())
		{
			if($aSelectedModules = clsPost::getArray('import'))
			{
				foreach($aSelectedModules as $sModulesCode)
				{
					if(in_array($sModulesCode, $aSelectedModules))
					{
						$aRecordData = [
							'record_created' => TIMESTAMP_NOW,
							'record_updated' => TIMESTAMP_NOW,
							'record_status' => 1,
							'record_index' => 999,
							'record_code' => $sModulesCode,
							'title' => ucfirst($sModulesCode),
							'access_roles' => ['A', 'S'],
						];

						$iInsertId = clsDatabase::insertById('#_modules', $aRecordData);
					}
				}
			}
			
			clsSystem::success(clsLanguage::getText('database', 'The selected modules were installed. Please verify moderator access.'), __FILE__, __LINE__);
			clsUrl::redirect($sRedirectUrl);
		}
	}

	$sHtml = '
<div class="web-justified">
	<div class="web-justified">
		<div class="web-panel">
			<div class="panel-title">' . h('Import') . '</div>
			<div class="panel-intro">' . h('Insert or Delete modules.') . '</div>
			<div class="panel-content">' . $oForm->toHtml() . '
			</div>
		</div>
	</div>
</div>';

	return $sHtml;
