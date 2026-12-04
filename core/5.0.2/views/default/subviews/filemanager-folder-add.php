<?php

	$sFolderName = clsPost::getText('folder_name');
	$iFolderParentId = clsPost::getInt('folder_parent');
	$sRegex = '/^([a-zA-Z0-9\'\-\.\s]+)$/';

	$aJson = ['data' => ['alerts' => [], 'javascripts' => []]];

	if(($iFolderParentId >= 0) && $sFolderName && preg_match($sRegex, $sFolderName))
	{
		if(($iFolderParentId == 0) || ($aFolder = clsDatabase::selectById('#_mediafolders', $iFolderParentId)))
		{
			$sql = "SELECT `record_id` FROM `#_mediafolders` WHERE (`record_parent` = '" . $iFolderParentId . "') AND (`title` = '" . clsString::escapeSql($sFolderName) . "') LIMIT 1;";
			if(clsDatabase::isRecord($sql))
			{
				$aJson['data']['alerts'][] = t('Folder already exists.', null, 'filemanager');
			}
			else
			{
				$aRecordData = [
					'record_created' => TIMESTAMP_NOW,
					'record_updated' => TIMESTAMP_NOW,
					'record_parent' => $iFolderParentId,
					'record_status' => 1,
					'title' => $sFolderName,
					// 'source' => ($iFolderParentId ? $aFolder['source'] : '/data/media'),
				];

				clsDatabase::insertById('#_mediafolders', null, $aRecordData, false);
				$aJson['data']['javascripts'][] = 'window.location.reload()';
			}
		}
		else
		{
			$aJson['data']['alerts'][] = t('Folder #{0} not found.', [$iFolderParentId], 'filemanager');
		}
	}
	else
	{
		$aJson['data']['alerts'][] = t('Invalid folder name.', null, 'filemanager');
	}

	return $aJson;
