<?php

	$sForm = clsPost::getSlug('_form');
	$sLanguage = clsPost::getSlug('_language');
	$sMethod = clsPost::getText('_method');
	$sUrl = clsPost::getText('_url');
	$aData = clsPost::getArray('_data');
	$aJson = [];


	if(xUser::getId())
	{
		xUser::doSetup();

		if($sForm && $sLanguage && !empty($aData['settings']) && !empty($aData['hash']))
		{
			clsUser::setLanguage($sLanguage);
			$aSettings = $aData['settings'];
			$sHash = clsArray::toHash($aSettings);

			if($sHash === $aData['hash'])
			{
				if(empty($aSettings['user']) || ($aSettings['user'] == clsUser::getId()))
				{
					$aJson = ['data' => ['javascripts' => []]];

					if($aPaginationData = clsPost::getArray('pagination'))
					{
						if(array_key_exists('index', $aPaginationData))
						{
							$aSettings['offset'] = (($aPaginationData['index'] ?: 0) * $aSettings['limit']);
							$oResourceList = new clsResourceList($aSettings);

							$aJson['data']['javascripts'][] = 'javascript: jQuery(\'form[name="' . $aSettings['name'] . '"]\').attr(\'data\', \'' . clsString::escapeJavascript(clsArray::toJson($oResourceList->getFormData())) . '\');';
							$aJson['data']['javascripts'][] = 'javascript: jQuery(\'form[name="' . $aSettings['name'] . '"] .table-debug .query\').html(\'' . clsString::escapeJavascript(clsDatabase::formatQuery($oResourceList->getQuery(), true)) . '\');';
							$aJson['data']['javascripts'][] = 'javascript: jQuery(\'form[name="' . $aSettings['name'] . '"]\').removeClass(\'resourcelist-loading\');';
							$aJson['data']['javascripts'][] = 'jQuery(\'form[name="' . $aSettings['name'] . '"] .table-body\').replaceWith(\'' . clsString::escapeJavascript($oResourceList->getTableBody()) . '\');';
						}

						if(DEBUG_MODE)
						{
							// $aJson['form-data'] = $oResourceList->getFormData();
							$aJson['query'] = $oResourceList->getQuery();
							$aJson['user'] = xUser::getDebugData();
						}

						return $aJson;
					}

					return clsJson::setError($aJson, 'INVALID_PAGINATION', 'No pagination data found.', __FILE__, __LINE__);
				}
				else
				{
					return clsJson::setError($aJson, 'INVALID_USER', 'User ID does not match.', __FILE__, __LINE__);
				}
			}
			else
			{
				return clsJson::setError($aJson, 'INVALID_HASH', 'Invalid hash.', __FILE__, __LINE__);
			}
		}

		return clsJson::setError($aJson, 'UNKNOWN_FORM', 'Unknown form.', __FILE__, __LINE__);
	}

	return clsJson::setError([], 'UNKNOWN_USER', 'You are not signed in.', __FILE__, __LINE__);
