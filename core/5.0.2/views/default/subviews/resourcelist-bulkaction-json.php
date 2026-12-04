<?php

	global $aJson;

	$sForm = clsPost::getSlug('_form');
	$sLanguage = clsPost::getSlug('_language');
	$sMethod = clsPost::getText('_method');
	$sUrl = clsPost::getText('_url');
	$aData = clsPost::getArray('_data');

	$aJson = ['data' => ['javascripts' => []]];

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
					if($aBulkaction = clsPost::getArray('bulkaction'))
					{
						if(!empty($aBulkaction['method']) && !empty($aBulkaction['resource']))
						{
							foreach($aSettings['bulkactions'] as $aAction)
							{
								if($aAction['value'] == $aBulkaction['method'])
								{
									$aRecordIds = clsPost::getIds(['bulkaction', 'record_ids']);

									if(!empty($aAction['url']))
									{
										$sRedirectUrl = $aAction['url'] . (strpos($aAction['url'], '?') ? '&' : '?') . 'core[resource]=' . clsString::escapeUrl($aBulkaction['resource']);

										foreach($aRecordIds as $i => $iId)
										{
											$sRedirectUrl .= ($i ? '' : '&record_id=' . intval($iId)) . '&record_ids[' . $i . ']=' . intval($iId);
										}

										if(array_key_exists('value', $aBulkaction) && !is_null($aBulkaction['value']))
										{
											$sRedirectUrl .= '&value=' . clsString::escapeUrl($aBulkaction['value']);
										}

										if(!empty($aAction['url_params']))
										{
											$sRedirectUrl .= clsArray::toHttpQuery($aAction['url_params']);
										}

										if(clsString::startsWith($sRedirectUrl, '/'))
										{
											$sRedirectUrl = VIEW_URL . $sRedirectUrl;
										}

										$aJson['data']['javascripts'][] = "JS_WEBSITE.redirect('" . clsString::escapeJavascript($sRedirectUrl) . "');";
									}
									elseif(!empty($aAction['callback']))
									{
										if(is_function($aAction['callback']))
										{
											if($aResponse = call_user_func($aAction['callback'], $aRecordIds, ($aBulkaction['value'] ?? null), ($aAction['callback_params'] ?? [])))
											{
												if(is_array($aResponse) && (array_key_exists('data', $aResponse) || array_key_exists('status', $aResponse)))
												{
													$aJson = $aResponse;
													$aJson['data']['javascripts'][] = "javascript: jQuery('form[name=\"" . $aSettings['name'] . "\"]').removeClass('resourcelist-loading');";
												}
												else
												{
													$aJson['data']['javascripts'][] = "JS_RESOURCELIST.reload('form[name=\"" . $aSettings['name'] . "\"]', '" . t('Bulkaction executed.') . "');";
												}
											}
											else
											{
												$aJson['data']['javascripts'][] = "JS_RESOURCELIST.reload('form[name=\"" . $aSettings['name'] . "\"]', '" . t('Bulkaction failed.') . "');";
											}
										}
										else
										{
											return clsJson::setError($aJson, 'INVALID_BULKACTION_CALLBACK', 'Unknown callback: ' . $aAction['callback'], __FILE__, __LINE__);
										}
									}
								}
							}
						}
					}

					if(DEBUG_MODE)
					{
						$aJson['bulkaction'] = $aBulkaction;
						$aJson['user'] = xUser::getDebugData();
					}

					return $aJson;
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
