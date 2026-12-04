<?php

	$iFileId = clsPost::getInt('file_id');
	$iFileParent = clsPost::getId('file_parent') ?: 0;
	$sFileTitle = clsPost::getText('file_title');
	$sFileDescription = clsPost::getText('file_description');
	$aFileLatLng = clsPost::getArray('file_latlng');
	$sFileLocation = clsPost::getText('file_location');
	$sFileDate = clsPost::getDate('file_date');
	$aFileKeywords = clsPost::getArray('file_keywords');
	$sSeoName = clsPost::getText('seo_name');
	$sSeoTitle = clsPost::getText('seo_title');
	$sSeoDescription = clsPost::getText('seo_description');


	$sRegex = '/^([a-zA-Z0-9\'\-\.\s]+)$/';

	$aJson = ['data' => ['alerts' => [], 'javascripts' => []]];

	if($iFileId && $sFileTitle && preg_match($sRegex, $sFileTitle))
	{
		if($oFile = oMediaFile::getResourceById($iFileId))
		{
			if(sizeof($aFileLatLng) && clsSyntax::isFloat($aFileLatLng[0]) && clsSyntax::isFloat($aFileLatLng[1]))
			{
				$aFileLatLng[0] = clsString::toFloat($aFileLatLng[0]);
				$aFileLatLng[1] = clsString::toFloat($aFileLatLng[1]);
			}
			else
			{
				$aFileLatLng = null;
			}

			if($oFile->isImage())
			{
				$aRecordData = [
					'record_updated' => TIMESTAMP_NOW,
					'title' => $sFileTitle,
					'description' => $sFileDescription,
					'folder_id' => $iFileParent,
					'record_keywords' => $aFileKeywords,
					'latlng' => $aFileLatLng,
					'location' => $sFileLocation,
					'date' => $sFileDate,
					'seo_name' => $sSeoName,
					'seo_title' => $sSeoTitle,
					'seo_description' => $sSeoDescription,
				];
			}
			else
			{
				$aRecordData = [
					'record_updated' => TIMESTAMP_NOW,
					'title' => $sFileTitle,
					'description' => $sFileDescription,
					'folder_id' => $iFileParent,
					'record_keywords' => $aFileKeywords,
					'latlng' => null,
					'location' => null,
					'date' => $sFileDate,
					'seo_name' => $sSeoName,
					'seo_title' => $sSeoTitle,
					'seo_description' => null,
				];
			}

			$oFile->mergeData($aRecordData);
			$oFile->updateSearch();

			$aJson['data']['javascripts'][] = 'window.location.reload()';
		}
		else
		{
			$aJson['data']['alerts'][] = 'File #' . $iFileId . ' not found.';
		}
	}
	else
	{
		$aJson['data']['alerts'][] = 'Invalid file name.';
	}

	return $aJson;
