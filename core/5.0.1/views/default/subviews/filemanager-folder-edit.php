<?php

	$iFolderId = clsPost::getId('folder_id');
	$sFolderName = clsPost::getText('folder_name');
	$iFolderParentId = clsPost::getId('folder_parent');
	$sRegex = '/^([a-zA-Z0-9\'\-\.\s]+)$/';

	$aJson = ['data' => ['alerts' => [], 'javascripts' => []]];

	if($iFolderId && $sFolderName && ($iFolderParentId >= 0) && preg_match($sRegex, $sFolderName))
	{
		if(($iFolderParentId == 0) || ($aParentFolder = clsDatabase::selectById('#_mediafolders', $iFolderParentId)))
		{
			if($aFolder = clsDatabase::selectById('#_mediafolders', $iFolderId))
			{
				$sql = "SELECT `record_id` FROM `#_mediafolders` WHERE (`record_parent` = '" . $iFolderParentId . "') AND (`title` = '" . clsString::escapeSql($sFolderName) . "') AND (NOT `record_id` = '" . $iFolderId . "') LIMIT 1;";
				if(clsDatabase::isRecord($sql))
				{
					$aJson['data']['alerts'][] = t('Folder already exists.', null, 'filemanager');
				}
				else
				{
					$aRecordData = [
						'record_updated' => TIMESTAMP_NOW,
						'record_parent' => $iFolderParentId,
						'title' => $sFolderName,
					];

					clsDatabase::updateById('#_mediafolders', $iFolderId, $aRecordData);
					$aJson['data']['javascripts'][] = 'window.location.reload()';
				}
			}
			else
			{
				$aJson['data']['alerts'][] = t('Folder #{0} not found.', [$iFolderId], 'filemanager');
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
