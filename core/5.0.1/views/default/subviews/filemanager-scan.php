<?php

	$bScanHiddenFiles = false;
	$bSoftDeleteFiles = true;

	$iFolderId = clsGet::getId(['filemanager', 'folder']);
	$sFilemanagerElement = clsGet::getText(['filemanager', 'element']);
	$sFilemanagerType = clsGet::getText(['filemanager', 'type']);

	$sFolderPath = ROOT_PATH . '/data/media';

	if(!is_dir($sFolderPath))
	{
		if(clsFolder::createGithubFolder($sFolderPath))
		{
			clsUser::success('Folder <b>' . $aFolder['source'] . '/</b> was created.', __FILE__, __LINE__);
		}
		else
		{
			clsUser::warning('Folder <b>' . $aFolder['source'] . '/</b> is missing.', __FILE__, __LINE__);
		}
	}
	elseif(!is_writable($sFolderPath))
	{
		clsUser::warning('Folder <b>' . $aFolder['source'] . '/</b> is not writable.', __FILE__, __LINE__);
	}


	// Find uploaded files in data folder
	$aUploadedFiles = clsFolder::getFiles($sFolderPath, false, false, $bScanHiddenFiles);


	// Find active mediafiles in database
	$sql = "SELECT `record_id`, `record_status`, `source` FROM `#_mediafiles` ORDER BY `record_id` ASC;";
	$aMediafiles = clsDatabase::getKeyRecords($sql, 'source', 'record_id');


	// SoftDelete mediafile from database when source is no longer available in upload folder
	foreach($aMediafiles as $aFile)
	{
		$sFilePath = ROOT_PATH . $aFile['source'];

		if(is_file($sFilePath))
		{
			// File exists!
		}
		elseif($bSoftDeleteFiles) // SoftDelete
		{
			if(!is_nine($aFile['record_status']))
			{
				$aFileData = [
					'record_updated' => TIMESTAMP_NOW,
					'record_status' => 9,
				];

				clsUser::notice('File #' . $aFile['record_id'] . ' (<b>' . clsString::escapeHtml($aFile['source']) . '</b>) is missing and was soft-deleted from the database.', __FILE__, __LINE__);
				clsDatabase::updateById('#_mediafiles', $aFile['record_id'], $aFileData);
			}
		}
		else // HardDelete
		{
			clsUser::notice('File #' . $aFile['record_id'] . ' (<b>' . clsString::escapeHtml($aFile['source']) . '</b>) is missing and was hard-deleted from the database.', __FILE__, __LINE__);
			clsDatabase::deleteById('#_mediafiles', $aFile['record_id']);
		}
	}


	// Create mediafile in database when source is found in folder
	foreach($aUploadedFiles as $sFileName)
	{
		$sFilePath = '/data/media/' . $sFileName;
		$iRecoverId = null;

		if(!array_key_exists($sFilePath, $aMediafiles))
		{
			$sSource = $sFilePath;
			$sExtension = clsFile::getExtension($sFileName);
			$iWidth = null;
			$iHeight = null;
			$iSize = @filesize(ROOT_PATH . $sFilePath) ?: 0;

			if(in_array($sExtension, ['gif', 'jpeg', 'jpg', 'png', 'webp']))
			{
				list($iWidth, $iHeight) = @getimagesize(ROOT_PATH . $sFilePath) ?: [0, 0];
			}

			$aFileData = [
				'record_created' => (@filemtime(ROOT_PATH . $sFilePath) ?: TIMESTAMP_NOW),
				'record_updated' => TIMESTAMP_NOW,
				'record_status' => 1,
				'folder_id' => $iFolderId,
				'title' => ucwords(str_replace('-', ' ', clsFile::getName($sFileName, true))),
				'code' => null,
				'name' => clsFile::getName($sFileName),
				'source' => $sFilePath,
				'extension' => $sExtension,
				'size' => $iSize,
				'width' => $iWidth,
				'height' => $iHeight,
			];

			$sFileCode = clsFile::getName($sFileName, true);

			if((strlen($sFileCode) == 16) && preg_match('/^([0-9]+[\-][a-zA-Z0-9]+)$/', $sFileCode))
			{
				$aFileCode = explode('-', $sFileCode);

				$sql = "SELECT `record_id` FROM `#_mediafiles` WHERE (`record_id` = '" . intval($aFileCode[0]) . "') LIMIT 1;";
				if(!clsDatabase::isRecord($sql))
				{
					$iRecoverId = intval($aFileCode[0]);
					$aFileData['code'] = $sFileCode;
				}
			}

			$iInsertId = clsDatabase::insertById('#_mediafiles', $iRecoverId, $aFileData);

			if(!$iRecoverId)
			{
				$sNewFileCode = substr($iInsertId . '-' . clsRandom::getCode(16), 0, 16);
				$sNewFilePath = '/data/media/' . $sNewFileCode . '.' . $sExtension;

				if(rename(ROOT_PATH . $sFilePath, ROOT_PATH . $sNewFilePath))
				{
					clsUser::notice('File <b>' . $sFilePath . '</b> was renamed to <b>' . $sNewFilePath . '</b>.', __FILE__, __LINE__);
				}

				$aRecordData = [
					'record_updated' => TIMESTAMP_NOW,
					'code' => $sNewFileCode,
					'source' => $sNewFilePath,
				];

				clsDatabase::updateById('#_mediafiles', $iInsertId, $aRecordData);
				clsUser::notice('File <b>/data/media/' . $sFileName . '</b> was missing in the database, and is now added #' . $iInsertId . '.', __FILE__, __LINE__);
			}
			else
			{
				clsUser::notice('File <b>/data/media/' . $sFileName . '</b> was recovered in the database with ID #' . $iRecoverId . '.', __FILE__, __LINE__);
			}
		}
	}

	clsUser::success('All media files were scanned.', __FILE__, __LINE__);

	$sRedirectUrl = clsUrl::format('/filemanager', ['filemanager' => ['element' => $sFilemanagerElement, 'type' => $sFilemanagerType, 'folder' => $iFolderId]]);
	clsUrl::redirect($sRedirectUrl);
