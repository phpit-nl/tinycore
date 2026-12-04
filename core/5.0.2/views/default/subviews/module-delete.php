<?php

	oModule::access(__FILE__);

	$sViewName = 'admin-module-delete';
	$sRedirectUrl = clsSystem::getUrl('admin-module-list');

	$iRecordId = clsGet::getInt(array('module', 'id'));
	$aRecord = false;
	$bSoftDelete = true;

	if(!empty($iRecordId))
	{
		$sql = "SELECT `record_id` FROM `#_modules` WHERE (`record_id` = '" . $iRecordId . "') AND " . clsModerator::getQueryIsEditable() . " LIMIT 1;";
		if(clsDatabase::isRecord($sql))
		{
			if($bSoftDelete)
			{
				// Set record status to 'deleted' (soft delete)
				$sql = "UPDATE `#_modules` SET `record_status` = '9' WHERE (`record_id` = '" . $iRecordId . "') LIMIT 1;";
				clsDatabase::execute($sql);
			}
			else
			{
				// Remove the record from database (hard delete)
				$sql = "DELETE FROM `#_modules` WHERE (`record_id` = '" . $iRecordId . "') LIMIT 1;";
				clsDatabase::execute($sql);
			}

			clsSystem::success(clsLanguage::getText('database', 'The record was deleted.'), __FILE__, __LINE__);
		}
	}

	clsUrl::redirect($sRedirectUrl);
