<?php

	$sJsData = '';



	// Load core files
	$sJsPath = clsFile::getAbsolutePath('/templates/core/js');
	$aJsFolders = clsFolder::getFolders($sJsPath);

	foreach($aJsFolders as $sJsFolder)
	{
		if(!clsFile::isHidden($sJsFolder))
		{
			$aFiles = clsFolder::getFiles($sJsPath . '/' . $sJsFolder);

			foreach($aFiles as $sFile)
			{
				if(!clsFile::isHidden($sFile))
				{
					$sJsData .= CRLF;

					if(defined('DEBUG_MODE') && DEBUG_MODE)
					{
						$sJsData .= CRLF . '/***** FILE: /core/js/' . $sJsFolder . '/' . $sFile . ' *****/';
					}

					$sJsData .= CRLF . trim(clsFile::load($sJsPath . '/' . $sJsFolder . '/' . $sFile));
				}
			}
		}
	}



	// Load local files
	$sJsPath = __DIR__ . '/js';
	$aJsFolders = clsFolder::getFolders($sJsPath);

	foreach($aJsFolders as $sJsFolder)
	{
		if(!clsFile::isHidden($sJsFolder))
		{
			$aFiles = clsFolder::getFiles($sJsPath . '/' . $sJsFolder);

			foreach($aFiles as $sFile)
			{
				if(!clsFile::isHidden($sFile))
				{
					$sJsData .= CRLF;

					if(defined('DEBUG_MODE') && DEBUG_MODE)
					{
						$sJsData .= CRLF . '/***** FILE: /' . basename(__DIR__) . '/js/' . $sJsFolder . '/' . $sFile . ' *****/';
					}

					$sJsData .= CRLF . trim(clsFile::load($sJsPath . '/' . $sJsFolder . '/' . $sFile));
				}
			}
		}
	}



	// Optimize output
	$sJsData = clsJavascript::optimize($sJsData);
	$sJsData = str_replace('../', ROOT_URL . '/', $sJsData);

	header('Pragma: public');
	header('Expires: 0');
	header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
	header('Content-Type: text/javascript');
	header('Content-Disposition: attachment; filename="default.js"');
	header('Content-Transfer-Encoding: binary');

	echo $sJsData;
	exit;
