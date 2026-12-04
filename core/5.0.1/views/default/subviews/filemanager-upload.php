<?php

	$iFolderId = clsGet::getInt(['filemanager', 'folder']);

	if(!clsModerator::getId())
	{
		clsUrl::redirect(ROOT_URL);
	}


	$aDebug = [
		'$_FILES' => $_FILES,
		'$_GET' => $_GET,
		'$_POST' => $_POST,
		'UPLOAD_PATH' => UPLOAD_PATH,
	];

	if($oFolder = oMediaFolder::getResourceById($iFolderId))
	{
		$sTempPath = UPLOAD_PATH;
		$sDataPath = $oFolder->getSourcePath();

		$bUploadError = false;

		if(!empty($_POST['bulkuploader']) && is_array($_POST['bulkuploader']))
		{
			foreach($_POST['bulkuploader'] as $aUploadedFile)
			{
				if(!empty($aUploadedFile['error']) && is_four($aUploadedFile['error']))
				{
					// No file was uploaded
				}
				elseif(empty($aUploadedFile['name']))
				{
					$bUploadError = true;
					$aDebug[] = array('error' => 'File name is empty', 'file' => 'filemanager-upload', 'line' => __LINE__);
				}
				elseif(empty($aUploadedFile['tmp_name']))
				{
					$bUploadError = true;
					$aDebug[] = array('error' => 'File tmp_name is empty', 'file' => 'filemanager-upload', 'line' => __LINE__);
				}
				elseif(!is_file($sTempPath . '/' . $aUploadedFile['tmp_name'] . '.json'))
				{
					$bUploadError = true;
					$aDebug[] = array('error' => 'File not found in /temp/uploads', 'file' => 'filemanager-upload', 'line' => __LINE__);
				}
				elseif(!is_file($sTempPath . '/' . $aUploadedFile['tmp_name'] . '.data'))
				{
					$bUploadError = true;
					$aDebug[] = array('error' => 'File not found in /temp/uploads', 'file' => 'filemanager-upload', 'line' => __LINE__);
				}
				else
				{
					$sJsonFile = $sTempPath . '/' . $aUploadedFile['tmp_name'] . '.json';
					$sTempFile = $sTempPath . '/' . $aUploadedFile['tmp_name'] . '.data';

					$sFileName = clsFile::getName($aUploadedFile['name'], false);
					$sFileTitle = clsFile::getName($aUploadedFile['name'], true);
					$sFileExtension = clsFile::getExtension($aUploadedFile['name']);

					if($sFileExtension == 'jpeg')
					{
						$sFileExtension = 'jpg';
					}

					if(!empty($sFileExtension) && in_array($sFileExtension, explode('|', FILE_EXTENSIONS_UPLOAD)))
					{
						$aRecordData = [
							'record_created' => TIMESTAMP_NOW,
							'record_updated' => TIMESTAMP_NOW,
							'record_status' => 1,
							'folder_id' => $iFolderId,
							'name' => $sFileName,
							'title' => $sFileTitle,
							'extension' => $sFileExtension,
							'date' => TIMESTAMP_YMD,
						];

						if($iInsertId = clsDatabase::insertById('#_mediafiles', $aRecordData))
						{
							$sDataName = substr($iInsertId . '-' . clsRandom::getCode(16), 0, 16);
							$sDataFile = $sDataPath . '/' . $sDataName . '.' . $sFileExtension;

							if(rename($sTempFile, $sDataFile))
							{
								@chmod($sDataFile, 0777);
								$aDebug[] = array('error' => 'File "' . $aUploadedFile['name'] . '" uploaded succesfully.', 'file' => 'filemanager-upload', 'line' => __LINE__);

								$iFileSize = @filesize($sDataFile);
								$iFileWidth = 0;
								$iFileHeight = 0;

								if(in_array($sFileExtension, ['gif', 'jpg', 'png', 'webp']))
								{
									// Resize image?
									if(!empty($_POST['resize']) && is_numeric($_POST['resize']) && in_array($_POST['resize'], ['800', '1600', '2400', '3200', '4000']))
									{
										$aDebug['RESIZE'] = $_POST['resize'];
										clsImage::getResizeByMax($sDataFile, $sDataFile, $_POST['resize'], $_POST['resize'], 90);
									}

									list($iFileWidth, $iFileHeight) = @getimagesize($sDataFile);
								}

								$aRecordData = [
									'record_updated' => TIMESTAMP_NOW,
									'code' => $sDataName,
									'size' => $iFileSize,
									'source' => '/data/media/' . $sDataName . '.' . $sFileExtension,
									'height' => ($iFileHeight ?: null),
									'width' => ($iFileWidth ?: null),
								];

								clsDatabase::updateById('#_mediafiles', $iInsertId, $aRecordData);
							}
							else
							{
								$aRecordData = [
									'record_updated' => TIMESTAMP_NOW,
									'record_status' => 9,
								];

								clsDatabase::updateById('#_mediafiles', $iInsertId, $aRecordData);
							}

							unlink($sTempPath . '/' . $aUploadedFile['tmp_name'] . '.json');
						}
						else
						{
							$bUploadError = true;
							$aDebug[] = array('error' => 'Cannot move file from /temp/upload/ to ' . $oFolder->getSource(), 'file' => 'filemanager-upload', 'line' => __LINE__);
						}
					}
					else
					{
						$bUploadError = true;
						$aDebug[] = array('error' => 'Invalid file extension.', 'file' => 'filemanager-upload', 'line' => __LINE__);
					}
				}
			}
		}
		else
		{
			$bUploadError = true;
			$aDebug[] = array('error' => 'Geen bestanden geupload.', 'file' => 'filemanager-upload', 'line' => __LINE__);
		}

		if($bUploadError)
		{
			$aJson = array('success' => false, 'error' => 'Niet alle bestanden konden worden geupload.', 'debug' => $aDebug);
		}
		else
		{
			$aJson = array('success' => true, 'error' => 'De bestanden zijn geupload', 'debug' => $aDebug);
		}
	}
	else
	{
		$aJson = array('success' => false, 'error' => 'U heeft geen rechten om bestanden te kunnen uploaden in deze map.', 'debug' => $aDebug);
	}

	header('Content-Type: application/json');
	echo json_encode($aJson);
	exit;
