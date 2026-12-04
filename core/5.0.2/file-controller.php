<?php

	if(!defined('ROOT_PATH') || !defined('CORE_PATH'))
	{
		die('Access denied (file-controller).');
	}


	// Load core settings
	require_once(CORE_PATH . '/settings/index.php');


	// Load core library
	require_once(CORE_PATH . '/php/index.php');



	$sSelfUrl = clsUrl::getSelfUrl();
	$sSelfPath = clsUrl::getSelfPath();
	clsDebug::debug('Processing request: ' . $sSelfUrl, __FILE__, __LINE__);


	if(strpos(SELF_URL, './') !== false)
	{
		http_response_code(404);
		die('Invalid file path');
	}


	// Override SEO URLs
	if($aSelfPath = explode('/', trim($sSelfPath, '/')))
	{
		$iSize = sizeof($aSelfPath);

		if($iSize === 3)
		{
			if(($aSelfPath[0] == 'data') && preg_match('/^([0-9]+[\-][a-zA-Z0-9]+)$/', $aSelfPath[1]) && (strlen($aSelfPath[1]) == 16) && preg_match('/^([a-zA-Z0-9\-]+)\.([a-z0-9]+)$/', $aSelfPath[2])) // Media File
			{
				$sSelfUrl = ROOT_URL . '/data/media/' . $aSelfPath[1] . '.' . clsFile::getExtension($aSelfPath[2]);
			}
		}
		elseif($iSize === 4)
		{
			if(($aSelfPath[0] == 'data') && is_dir(DATA_PATH . '/' . $aSelfPath[1]) && preg_match('/^([a-zA-Z0-9\-]+)$/', $aSelfPath[2]) && preg_match('/^([a-zA-Z0-9\-]+)\.([a-z0-9]+)$/', $aSelfPath[3])) // SEO File
			{
				$sSelfUrl = ROOT_URL . '/data/' . $aSelfPath[1] . '/' . $aSelfPath[2] . '.' . clsFile::getExtension($aSelfPath[3]);
			}
		}

		// echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
		// print_r($aSelfPath);
		// echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
		// echo $sSelfUrl;
		// exit;
	}


	// Output file
	$sFilePath = clsUrl::getAbsolutePath($sSelfUrl);
	$sFileName = clsFile::getName(clsUrl::getSelfUrl(), false, true) ?: clsFile::getName($sSelfUrl, false, true);


	if($sFileName == 'qrcode.png')
	{
		if($sData = clsGet::getText('data'))
		{
			$sFileMask = clsGet::getText('file') ?: false;
			clsImage::doQrcode($sData, $sFileMask, 'H');
		}
	}
	elseif($sFileName == 'captcha.png')
	{
		if($sKey = clsGet::getSlug('key', 'captcha'))
		{
			clsImage::doCaptcha($sKey);
		}
	}
	elseif($sFileName == 'sitemap.xml')
	{
		$sFilePath = clsUrl::getAbsolutePath(ROOT_PATH . '/sitemap.xml');
	}




	// if(DEBUG_MODE)
	// {
		// echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
		// print_r($sSelfUrl);

		// echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
		// print_r($sSelfPath);

		// echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
		// print_r($sFilePath);

		// echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
		// print_r($sFileName);

		// echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
		// exit;
	// }



	if(empty($sFilePath))
	{
		clsDebug::debug('File not found: ' . $sFileName, __FILE__, __LINE__);
		http_response_code(404);
		die('File not found: ' . $sFileName . ' | ' . $sSelfUrl);
	}

	if(clsFile::getExtension($sFilePath) == 'php')
	{
		clsFile::load($sFilePath);
	}
	elseif(clsFile::getExtension($sFilePath) == 'js')
	{
		$sFileData = file_get_contents($sFilePath);
		$sFileData = str_replace('../', ROOT_URL . '/', $sFileData);
		clsFile::output($sFileData, $sFileName, false, true);
	}
	elseif(clsFile::getExtension($sFilePath) == 'css')
	{
		$sFileData = file_get_contents($sFilePath);
		$sFileData = str_replace('../', ROOT_URL . '/', $sFileData);
		clsFile::output($sFileData, $sFileName, false, true);
	}
	else
	{
		clsFile::output($sFilePath, $sFileName, false, true);
	}
