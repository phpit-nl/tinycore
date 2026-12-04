<?php

	if(!empty($_COOKIE['DEBUG_MODE']))
	{
		// Allow displaying errors
		@ini_set('display_errors', 1);
		@ini_set('display_startup_errors', 1);
		@error_reporting(E_ALL | E_STRICT);

		// Set error log path
		@ini_set('log_errors', 1);
	}

	$aJson = [
		'data' => [
			'javascripts' => [],
			'logs' => [],
		],
		'logs' => [],
	];

	if($sForm = clsPost::getSlug('_form')) // Detect Form
	{
		if($sLanguageCode = clsPost::getSlug('_language'))
		{
			clsUser::setLanguage($sLanguageCode, true);
			clsLanguage::setCode($sLanguageCode);
		}

		$sFormPath = LOCAL_PATH . '/snippets/forms/' . $sForm . '/json.php';
		$sFormPathAlt = LOCAL_PATH . '/snippets/forms/' . $sForm . '-json.php';

		if(is_file($sFormPath))
		{
			$aJson['source'] = $sFormPath;

			if($aResponse = include($sFormPath))
			{
				return $aResponse;
			}
		}
		elseif(is_file($sFormPathAlt))
		{
			$aJson['source'] = $sFormPathAlt;

			if($aResponse = include($sFormPathAlt))
			{
				return $aResponse;
			}
		}

		return clsJson::setError($aJson, 'UNKNOWN_FORM', 'Unknown form: "' . $sForm . '".', __FILE__, __LINE__);
	}

	return $aJson;
