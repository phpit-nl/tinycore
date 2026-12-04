<?php

	// $aFileSearchColumns = ['record_keywords', 'record_search', 'name', 'title', 'description', 'location', 'code', 'extension', 'source', 'seo_name', 'seo_description', 'seo_title'];
	$aFileSearchColumns = ['record_keywords', 'record_search', 'name', 'title', 'description', 'location', 'code', 'extension', 'seo_name', 'seo_description', 'seo_title'];
	$aFolderSearchColumns = ['title'];

	$aJson = [
		'data' => [
			'javascripts' => []
		],
		'queries' => [],
	];

	if(!clsUser::getId())
	{
		return clsJson::setError($aJson, 'ACCESS_DENIED', 'User is not signed in.', __FILE__, __LINE__);
	}

	if(empty($_SESSION['filemanager']))
	{
		$_SESSION['filemanager'] = [
			'search' => '',
		];
	}

	if(clsPost::isForm('filemanager-search'))
	{
		$iFolderId = clsPost::getId('folder_id');
		$sElementId = clsPost::getText('_id');

		$sFilemanagerElement = clsPost::getText('filemanager_element');
		$sFilemanagerType = clsPost::getText('filemanager_type');
		$sFilemanagerValue = clsPost::getText('filemanager_value');

		$_SESSION['filemanager']['search'] = clsPost::getText('search');

		if($sSearch = $_SESSION['filemanager']['search'])
		{
			$aKeywords = clsString::getKeywords($sSearch, 1);

			if($iFolderId)
			{
				$aFolderIds = oMediaFolder::getSubFolderIds($iFolderId, 10);
				$sql_folders = "SELECT * FROM `#_mediafolders` WHERE (`record_status` = '1') AND (`record_id` IN ('" . implode("', '", $aFolderIds) . "')) AND (" . clsDatabase::getQueryForSearch($aFolderSearchColumns, $aKeywords) . ") ORDER BY `record_created` DESC, `title` ASC, `record_id` ASC LIMIT 100;";

				$aFolderIds[] = $iFolderId;
				$sql_files = "SELECT * FROM `#_mediafiles` WHERE (`record_status` = '1') AND (`folder_id` IN ('" . implode("', '", $aFolderIds) . "')) AND (" . clsDatabase::getQueryForSearch($aFileSearchColumns, $aKeywords) . ") ORDER BY `record_created` DESC, `title` ASC, `record_id` ASC LIMIT 100;";
			}
			else
			{
				$sql_folders = "SELECT * FROM `#_mediafolders` WHERE (`record_status` = '1') AND (" . clsDatabase::getQueryForSearch($aFolderSearchColumns, $aKeywords) . ") ORDER BY `record_created` DESC, `title` ASC, `record_id` ASC LIMIT 100;";
				$sql_files = "SELECT * FROM `#_mediafiles` WHERE (`record_status` = '1') AND (" . clsDatabase::getQueryForSearch($aFileSearchColumns, $aKeywords) . ") ORDER BY `record_created` DESC, `title` ASC, `record_id` ASC LIMIT 100;";
			}
		}
		else
		{
			$sql_folders = "SELECT * FROM `#_mediafolders` WHERE (`record_status` = '1') AND (`record_parent` = '" . ($iFolderId ?: 0) . "') ORDER BY `title` ASC, `record_id` ASC LIMIT 100;";
			$sql_files = "SELECT * FROM `#_mediafiles` WHERE (`record_status` = '1') AND (`folder_id` = '" . ($iFolderId ?: 0) . "') ORDER BY `title` ASC, `record_id` ASC;";
		}

		$aJson['queries'][] = $sql_folders;
		$aJson['queries'][] = $sql_files;

		if($sElementId)
		{
			$sMediaHtml = '';

			if($aFolders = clsDatabase::getResources($sql_folders, 'oMediaFolder'))
			{
				foreach($aFolders as $i => $oFolder)
				{
					$sMediaHtml .= '<div class="tile tile-folder" onclick="javascript: selectFolder(' . $oFolder->getId() . ');" title="' . h('Filemanager', [], 'filemanager') . ': ' . $oFolder->getFolderPath(true) . '"><div class="label">' . clsString::escapeHtml($oFolder->s('title')) . '</div></div>';
				}
			}

			if($aFiles = clsDatabase::getResources($sql_files, 'oMediaFile'))
			{
				foreach($aFiles as $i => $oFile)
				{
					$bSelectable = ($sFilemanagerElement && $oFile->isType($sFilemanagerType));

					if($oFile->isImage())
					{
						$sImageUrl = $oFile->getSourceUrl();
						$sMediaHtml .= '<div class="tile tile-image extension extension-' . $oFile->getExtension() . '" onclick="javascript: setPreview(' . clsString::escapeHtml((clsArray::toJson($oFile->getPreviewData()))) . ');" title="' . clsString::escapeHtml($oFile->s('title')) . ' (' . ($oFile->getExtension(true) ?: '??') . ')"><div class="background-image background-image-cover" style="--background-image: url(\'' . clsString::escapeHtml($sImageUrl) . '\');"></div><div class="label">' . clsString::escapeHtml($oFile->s('title')) . '</div>' . ($bSelectable ? '<div class="select-icon" onclick="javascript: selectFile(' . clsString::escapeHtml((clsArray::toJson($oFile->getPreviewData()))) . ');" title="' . h('Select this image.', null, 'filemanager') . '"></div>' : '') . '</div>';
					}
					elseif($oFile->isDocument())
					{
						$sMediaHtml .= '<div class="tile tile-document extension extension-' . $oFile->getExtension() . '" onclick="javascript: setPreview(' . clsString::escapeHtml((clsArray::toJson($oFile->getPreviewData()))) . ');" title="' . clsString::escapeHtml($oFile->s('title')) . ' (' . ($oFile->getExtension(true) ?: '??') . ')"><div class="label">' . clsString::escapeHtml($oFile->s('title')) . '</div>' . ($bSelectable ? '<div class="select-icon" onclick="javascript: selectFile(' . clsString::escapeHtml((clsArray::toJson($oFile->getPreviewData()))) . ');" title="' . h('Select this document.', null, 'filemanager') . '"></div>' : '') . '</div>';
					}
					else
					{
						$sMediaHtml .= '<div class="tile tile-file extension extension-' . $oFile->getExtension() . '" onclick="javascript: setPreview(' . clsString::escapeHtml((clsArray::toJson($oFile->getPreviewData()))) . ');" title="' . clsString::escapeHtml($oFile->s('title')) . ' (' . ($oFile->getExtension(true) ?: '??') . ')"><div class="label">' . clsString::escapeHtml($oFile->s('title')) . '</div>' . ($bSelectable ? '<div class="select-icon" onclick="javascript: selectFile(' . clsString::escapeHtml((clsArray::toJson($oFile->getPreviewData()))) . ');" title="' . h('Select this file.', null, 'filemanager') . '"></div>' : '') . '</div>';
					}
				}
			}

			$aJson['data']['javascripts'][] = "jQuery('#" . $sElementId . "').html('" . clsString::escapeQuotes($sMediaHtml) . "');";
		}
	}

	return $aJson;
