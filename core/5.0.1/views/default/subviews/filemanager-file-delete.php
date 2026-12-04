<?php

	$iFileId = clsPost::getInt('file_id');

	if($iFileId)
	{
		if($aFile = clsDatabase::selectById('#_mediafiles', $iFileId))
		{
			$aRecordData = [
				'record_updated' => TIMESTAMP_NOW,
				'record_status' => 9,
			];

			clsDatabase::updateById('#_mediafiles', $iFileId, $aRecordData);
			$aJson['data']['javascripts'][] = 'window.location.reload()';
		}
		else
		{
			$aJson['data']['alerts'][] = 'File #' . $iFileId . ' not found.';
		}
	}
	else
	{
		$aJson['data']['alerts'][] = 'Invalid file ID.';
	}

	return $aJson;
