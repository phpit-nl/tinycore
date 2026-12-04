<?php

	if(!defined('ROOT_PATH') || !defined('CORE_PATH'))
	{
		die('Access denied (resize-controller).');
	}


	// Load core settings
	require_once(CORE_PATH . '/settings/index.php');


	// Load core library
	require_once(CORE_PATH . '/php/index.php');


	$sSelfUrl = clsUrl::getSelfUrl();
	clsDebug::debug('Processing request: ' . $sSelfUrl, __FILE__, __LINE__);


	if(strpos(SELF_URL, './') !== false)
	{
		http_response_code(404);
		die('Invalid file path');
	}



	// Find relative path
	$aSelfPath = explode('/', trim(substr($sSelfUrl, strlen(ROOT_URL)), '/'));

	// Override SEO URLs
	if($iSize = sizeof($aSelfPath))
	{
		if($iSize === 2)
		{
			$aFilename = explode('.', $aSelfPath[1]);

			if(preg_match('/^([0-9]+[\-][a-zA-Z0-9]+)$/', $aFilename[0]) && (strlen($aFilename[0]) == 16) && preg_match('/^([a-zA-Z0-9\-\.]+)\.([a-z0-9]+)$/', $aSelfPath[1])) // /0x0x0/{file}.{extension} || /0x0x0/{file}.{extension}.{new-extension}
			{
				$aSelfPath = [$aSelfPath[0], 'media', $aFilename[0] . '.' . $aFilename[1]];
			}
		}
		elseif($iSize === 3)
		{
			if(is_dir(DATA_PATH . '/' . $aSelfPath[1]) && preg_match('/^([a-zA-Z0-9\-\.]+)\.([a-z0-9]+)$/', $aSelfPath[2])) // /0x0x0/{folder}/{file}.{extension} || /0x0x0/{folder}/{file}.{extension}.{new-extension}
			{
				$aFilename = explode('.', $aSelfPath[2]);
				$aSelfPath = [$aSelfPath[0], $aSelfPath[1], $aFilename[0] . '.' . $aFilename[1]];
			}
			elseif(preg_match('/^([0-9]+[\-][a-zA-Z0-9]+)$/', $aSelfPath[1]) && (strlen($aSelfPath[1]) == 16) && preg_match('/^([a-zA-Z0-9\-\.]+)\.([a-z0-9]+)$/', $aSelfPath[2])) // /0x0x0/{file}/{SEO-url}.{extension} || /0x0x0/{file}/{SEO-url}.{extension}.{new-extension}
			{
				$aFilename = explode('.', $aSelfPath[2]);
				$aSelfPath = [$aSelfPath[0], 'media', $aSelfPath[1] . '.' . $aFilename[1]];
			}
		}
		elseif($iSize === 4)
		{
			if(is_dir(DATA_PATH . '/' . $aSelfPath[1]) && preg_match('/^([a-zA-Z0-9\-]+)$/', $aSelfPath[2]) && preg_match('/^([a-zA-Z0-9\-\.]+)\.([a-z0-9]+)$/', $aSelfPath[3])) // /0x0x0/{folder}/{file}/{SEO-url}.{extension} || /0x0x0/{folder}/{file}/{SEO-url}.{extension}.{new-extension}
			{
				$aFilename = explode('.', $aSelfPath[3]);
				$aSelfPath = [$aSelfPath[0], $aSelfPath[1], $aSelfPath[2] . '.' . $aFilename[1]];
			}
		}

		// echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
		// print_r($aSelfPath);
		// echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
		// echo $sSelfUrl;
		// exit;
	}



	// Find resize options
	$sTargetOptions = array_shift($aSelfPath);
	list($iTargetWidth, $iTargetHeight, $iTargetMethod) = explode('x', $sTargetOptions);
	$sTargetName = $sFileName = array_pop($aSelfPath);
	$aFileName = explode('.', $sFileName);

	$sTargetExtension = array_pop($aFileName);
	$sSourceExtension = array_pop($aFileName);


	// Check for extension change
	if(!in_array($sTargetExtension, ['gif', 'jpeg', 'jpg', 'png', 'webp']))
	{
		clsDebug::debug('Image not found: ' . $sSelfUrl, __FILE__, __LINE__);
		http_response_code(404);
		die('Image not found: ' . $sSelfUrl);
	}
	elseif(!in_array($sSourceExtension, ['gif', 'jpeg', 'jpg', 'png', 'webp']))
	{
		$sSourceExtension = $sTargetExtension;
	}
	else
	{
		$sFileName = clsFile::getName($sFileName, true);
	}



	// Check source file
	$sSourcePath = DATA_PATH . '/' . implode('/', $aSelfPath) . '/' . $sFileName;

	if(!is_file($sSourcePath))
	{
		clsDebug::debug('Image not found: ' . $sSelfUrl, __FILE__, __LINE__);
		http_response_code(404);
		die('Image not found: ' . $sSelfUrl);
	}


	if(is_zero($iTargetWidth) && is_zero($iTargetHeight))
	{
		list($iTargetWidth, $iTargetHeight) = clsImage::getWidthAndHeight($sSourcePath);
	}
	elseif(is_zero($iTargetWidth) || is_zero($iTargetHeight))
	{
		list($iTargetWidth, $iTargetHeight) = clsImage::getWidthAndHeight($sSourcePath, $iTargetWidth, $iTargetHeight);
	}


	// Check target file
	$sTargetPath = TEMP_PATH . '/thumbs/' . clsFile::getName($sTargetName, true) . '.' . $sTargetOptions . '.' . clsFile::getExtension($sTargetName);

	if(!is_file($sTargetPath))
	{
		if(is_zero($iTargetMethod)) // Resize/Max
		{
			clsImage::getResizeByMax($sSourcePath, $sTargetPath, $iTargetWidth, $iTargetHeight);
		}
		elseif(is_one($iTargetMethod)) // Cover
		{
			clsImage::getCoverBySize($sSourcePath, $sTargetPath, $iTargetWidth, $iTargetHeight);
		}
		elseif(is_two($iTargetMethod)) // Contain
		{
			clsImage::getContainBySize($sSourcePath, $sTargetPath, $iTargetWidth, $iTargetHeight);
		}
		elseif(is_three($iTargetMethod)) // Resize/Max
		{
			clsImage::getResizeByMax($sSourcePath, $sTargetPath, $iTargetWidth, $iTargetHeight);
		}
		elseif(is_four($iTargetMethod)) // Stretch/Thumb
		{
			clsImage::getThumb($sSourcePath, $sTargetPath, $iTargetWidth, $iTargetHeight);
		}
		else
		{
			clsDebug::debug('Unknown resize method: ' . $iTargetMethod, __FILE__, __LINE__);
			http_response_code(404);
			die('Unknown resize method: ' . $iTargetMethod);
		}
	}

	clsFile::output($sTargetPath, $sTargetName, false, true);
