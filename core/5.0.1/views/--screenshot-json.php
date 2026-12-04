<?php

	$sBinaryPath = 'C:\Program Files\Google\Chrome\Application\chrome.exe';
	$sUrl = clsGet::getText('url') ?: 'https://nu.nl';
	$sType = clsGet::getText('type') ?: 'jpg';
	$sFile = clsGet::getText('file') ?: clsString::toHash($sUrl) . '.' . date('Ymd.His') . '.' . clsRandom::getCode(32) . '.pdf';
	$sFilePath = DATA_PATH . '/screenshots';
	$sFileUrl = ROOT_URL . '/data/screenshots';

	$aJson = [];

	if(!is_file($sBinaryPath))
	{
		$sBinaryPath = 'C:\Program Files (x86)\Google\Chrome\Application\chrome.exe';
	}

	if(empty($sUrl) || !clsSyntax::isUrl($sUrl))
	{
		$aJson = [
			'data' => [
				'error' => 'Unknown or invalid URL.',
				'file' => $sFile,
				'binary_log' => null,
				'binary_path' => $sBinaryPath,
				'pdf' => null,
				'url' => $sUrl,
			]
		];
	}
	elseif(empty($sFile) || !preg_match('/^([a-zA-Z0-9\-\.]+).pdf$/', $sFile))
	{
		$aJson = [
			'data' => [
				'error' => 'Unknown or invalid file.',
				'file' => $sFile,
				'binary_log' => null,
				'binary_path' => $sBinaryPath,
				'pdf' => null,
				'url' => $sUrl,
			]
		];
	}
	elseif(!is_dir($sFilePath) || !is_writable($sFilePath))
	{
		$aJson = [
			'data' => [
				'error' => 'Cannot save PDF to folder: ' . substr($sFilePath, strlen(ROOT_PATH)),
				'file' => $sFile,
				'binary_log' => null,
				'binary_path' => $sBinaryPath,
				'pdf' => null,
				'url' => $sUrl,
			]
		];
	}
	else
	{
		$sSavePath = $sFilePath . '/' . $sFile;
		$sSaveUrl = $sFileUrl . '/' . $sFile;

		if(is_file($sSavePath))
		{
			unlink($sSavePath);
		}

		set_time_limit(300);

		// $sCommand = '"' . $sBinaryPath . '" --enable-logging --headless --disable-gpu --screenshot="' . $sTempPath . '" --window-size=1200,2000 "' . $sUrl . '"';
		$sCommand = '"' . $sBinaryPath . '" --enable-logging --headless --disable-gpu --print-to-pdf-no-header --print-to-pdf="' . $sSavePath . '" --window-size=920,5000 "' . $sUrl . '"';

		if($sOutput = shell_exec($sCommand . ' 2>&1'))
		{
			$aJson = [
				'data' => [
					'error' => null,
					'file' => $sFile,
					'binary_log' => $sOutput,
					'binary_path' => $sBinaryPath,
					'pdf' => $sSaveUrl,
					'url' => $sUrl,
				]
			];
		}
		else
		{
			$aJson = [
				'data' => [
					'error' => 'Binary Error: Cannot create PDF.',
					'file' => $sFile,
					'binary_log' => $sOutput,
					'binary_path' => $sBinaryPath,
					'pdf' => null,
					'url' => $sUrl,
				]
			];
		}
	}

	clsJson::output($aJson);
