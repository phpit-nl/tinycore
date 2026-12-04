<?php

	global $aJson;

	$aJson = [
		'data' => [
			'alerts' => [],
			'content' => null,
			'logs' => [],
			'javascripts' => [],
			'styles' => [],
		],
	];

	$sContentId = clsPost::getText('content');
	$sView = clsPost::getSlug('view') ?: 'default';
	$aJavascripts = clsPost::getArray('javascripts');


	// Signature vaidation
	if(!clsPost::isSigned())
	{
		return clsJson::setError('Invalid signature', __FILE__, __LINE__);
	}


	// Set language
	if($sLanguageCode = clsPost::getSlug('_language'))
	{
		clsUser::setLanguage($sLanguageCode, true);
		clsLanguage::setCode($sLanguageCode);
	}


	$sViewPath = LOCAL_PATH . '/views/data/subviews';
	$sViewFile = $sViewPath . '/' . $sView . '.php';

	if(!is_file($sViewFile))
	{
		$sViewFile = $sViewPath . '/default.php';

		if(!is_file($sViewFile))
		{
			$sViewFile = __DIR__ . '/subviews/default.php';
		}
	}

	if($xContent = clsFile::load($sViewFile, ['aJson' => $aJson]))
	{
		if(is_array($xContent))
		{
			$aJson = $xContent;
		}
		elseif(is_string($xContent))
		{
			if($sContentId)
			{
				// Add HTML
				$aJson['data']['javascripts'][] = "jQuery('" . clsString::escapeJavascript($sContentId) . "').html('" . clsString::escapeJavascript($xContent) . "');";
			}
			else
			{
				$aJson['data']['content'][] = $xContent;
			}
		}
		else
		{
			clsJson::setError('No output found for view: ' . $sView, __FILE__, __LINE__);
		}
	}

	// $aJson['data']['javascripts'][] = "JS_WEBSITE.initLiveSearch();";
	// $aJson['data']['javascripts'][] = "JS_TOOLTIPS.init();";

	if($aJavascripts)
	{
		foreach($aJavascripts as $sJavascript)
		{
			$aJson['data']['javascripts'][] = $sJavascript;
		}
	}

	if(DEBUG_IP || (DEBUG_MODE > 4))
	{
		$aJson['view'] = '/views/data/subview/default.php';

		if(clsString::startsWith($sViewFile, ROOT_PATH))
		{
			$aJson['view'] = substr($sViewFile, strlen(ROOT_PATH));
		}
	}

	return $aJson;
