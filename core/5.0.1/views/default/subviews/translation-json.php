<?php

	$aJson = [
		'data' => [
			'alerts' => [],
			'javascripts' => [],
		],
	];

	$sSourceText = clsPost::getText('source_text');
	$sSourceLanguage = clsPost::getText('source_language');

	$sTargetId = clsPost::getText('target_id');
	$sTargetLanguage = clsPost::getText('target_language');

	/// $sRequestUrl = 'https://tools.gmu.online/translator/translation.json';
	$sRequestUrl = 'https://deepl.php-it.nl/translate.json';
	$aRequestData = [
		'source_language' => $sSourceLanguage,
		'source_text' => $sSourceText,
		'target_language' => $sTargetLanguage,
	];


	$iTranslationCredits = 0;
	$iWordCount = str_word_count($sSourceText);

	if(xUser::getId())
	{
		// Find credits
		$iTranslationCredits = xUser::getTranslationCredits();
	}

	if($iTranslationCredits > $iWordCount)
	{
		if($sResponse = clsHttp::post($sRequestUrl, $aRequestData))
		{
			if($aResponse = clsJson::toArray($sResponse))
			{
				if(empty($aResponse['status']['error']))
				{
					// Update credits
					xUser::updateTranslationCredits($iWordCount);


					$aJson['data']['javascripts'][] = "jQuery('" . $sTargetId . "').val('" . clsString::escapeQuotes($aResponse['target_text']) . "');";
					$aJson['api_response'] = $aResponse;

					foreach([10000, 5000, 2000, 1000, 500, 200, 100, 50, 20, 10] as $iCheck)
					{
						if(($iTranslationCredits >= $iCheck) && (($iTranslationCredits - $iWordCount) <= $iCheck))
						{
							$aJson['data']['alerts'][] = h('You have {0} credits left.', [$iTranslationCredits - $iWordCount]);
							break;
						}
					}
				}
				else
				{
					return clsJson::setError(['api_response' => $aResponse], $aResponse['status']['code'], $aResponse['status']['message'], __FILE__, __LINE__);
				}
			}
			else
			{
				return clsJson::setError(['api_response' => $sResponse], 'TRANSLATION_ERROR', 'No JSON response from API.', __FILE__, __LINE__);
			}
		}
		else
		{
			return clsJson::setError([], 'TRANSLATION_ERROR', 'Error while fetching translation.', __FILE__, __LINE__);
		}
	}
	else
	{
		$aJson['data']['alerts'][] = h('You don\'t have enough credits to translate this sentence.');
		// return clsJson::setError([], 'CREDIT_ERROR', 'Not enough credits to translate.', __FILE__, __LINE__);
	}

	return $aJson;
