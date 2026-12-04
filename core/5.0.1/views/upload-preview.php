<?php

	$sUploadFolder = TEMP_PATH . '/uploads';

	if($sUploadCode = clsGet::getText('file'))
	{
		if($aMedia = clsMedia::getUploadInfo($sUploadCode))
		{
			clsFile::output($aMedia['data_path'], $aMedia['mask']);
		}
	}

	echo 'Unknown file.';
	exit;
