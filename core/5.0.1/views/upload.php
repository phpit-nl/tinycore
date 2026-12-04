<?php

	// Move uploaded file to /temp/uploads
	$aUploadStatus = [];
	$sUploadFolder = TEMP_PATH . '/uploads';
	$aUploadedFiles = [];

	$aFiles = [];
	$aErrors = [];

	// Single file or multiple files?
	if(!empty($_POST['file']) && is_array($_POST['file']))
	{
		$aUploadedFiles = [$_POST['file']];
	}
	elseif(!empty($_POST['files']) && is_array($_POST['files']))
	{
		$aUploadedFiles = $_POST['files'];
	}

	if(sizeof($aUploadedFiles))
	{
		foreach($aUploadedFiles as $aUploadedFile)
		{
			if(!empty($aUploadedFile['name']) && !empty($aUploadedFile['tmp_name']) && is_file($sUploadFolder . '/' . $aUploadedFile['tmp_name'] . '.data') && is_file($sUploadFolder . '/' . $aUploadedFile['tmp_name'] . '.json'))
			{
				$sFileName = clsFile::getName($aUploadedFile['name']);
				$sFileExtension = clsFile::getExtension($aUploadedFile['name']);
				$iFileSize = filesize($sUploadFolder . '/' . $aUploadedFile['tmp_name'] . '.data');

				if(empty($sFileExtension) || !in_array($sFileExtension, explode('|', FILE_EXTENSIONS_UPLOAD)))
				{
					$aErrors[] = ['text' => clsLanguage::getText('upload', 'Upload error for file "{0}". Invalid file extension (.{1}).', [$aUploadedFile['name'], $sFileExtension]), 'file' => '/views/upload.php', 'line' => __LINE__];
				}
				else
				{
					$aFiles[] = ['mask' => $sFileName, 'name' => $sFileName, 'path' => null, 'size' => $iFileSize, 'url' => ROOT_URL . '/upload/preview?file=' . clsString::escapeUrl($aUploadedFile['tmp_name']), 'upload' => $aUploadedFile['tmp_name']];
				}
			}
			else
			{
				$aErrors[] = ['text' => clsLanguage::getText('upload', 'Upload error for file "{0}". File not found: {1}', [$aUploadedFile['name'], '/temp/uploads/' . $aUploadedFile['tmp_name'] . '.data']), 'file' => '/views/upload.php', 'line' => __LINE__];
			}
		}

		$iErrorCount = sizeof($aErrors);
		$iFileCount = sizeof($aFiles);

		if($iErrorCount)
		{
			$aUploadStatus = ['success' => false, 'text' => clsLanguage::getText('upload', '{0} files could not be uploaded.', [$iErrorCount]), 'errors' => $aErrors, 'files' => $aFiles];
		}
		elseif($iFileCount == 1)
		{
			$aUploadStatus = ['success' => true, 'text' => clsLanguage::getText('upload', '1 file was uploaded.', [$iFileCount]), 'errors' => $aErrors, 'files' => $aFiles];
		}
		else
		{
			$aUploadStatus = ['success' => true, 'text' => clsLanguage::getText('upload', '{0} files were uploaded.', [$iFileCount]), 'errors' => $aErrors, 'files' => $aFiles];
		}
	}
	else
	{
		$aUploadStatus = ['success' => true, 'text' => clsLanguage::getText('upload', 'No files found.'), 'errors' => $aErrors, 'files' => $aFiles];
	}

	header('Content-Type: application/json');
	echo json_encode($aUploadStatus, JSON_UNESCAPED_UNICODE);
	exit;
