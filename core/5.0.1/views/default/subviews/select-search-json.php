<?php

	$sCallback = clsPost::getText('callback');
	$aCallbackParams = clsPost::getArray('params');
	$sElementId = clsPost::getText('id');
	$sSearchText = clsPost::getText('search');
	$iSelectedValue = clsPost::getInt('value');
	$iQueryLimit = clsPost::getInt('limit') ?: 50;

	$aJson = [];

	if(xUser::getId())
	{
		if(is_callable($sCallback))
		{
			$aOptions = call_user_func($sCallback, $aCallbackParams, [$iSelectedValue], clsString::getKeywords($sSearchText), $iQueryLimit, true);
			$sOptionList = '';

			if(!empty($aOptions[0]['value']))
			{
				$sOptionList = '<option value="">-</option>';
			}

			foreach($aOptions as $aOption)
			{
				$bSelected = ($aOption['value'] == $iSelectedValue);

				$sOptionList .= '<option' . ($bSelected ? ' selected="selected"' : '') . ' value="' . clsString::escapeHtml($aOption['value']) . '" title="' . clsString::escapeHtml($aOption['label']) . '">' . clsString::escapeHtml($aOption['label']) . '</option>';
			}

			$aJson['data']['javascripts'][] = 'javascript: jQuery(\'#' . $sElementId . '\').html(\'' . clsString::escapeJavascript($sOptionList) . '\');';
			return $aJson;
		}
		else
		{
			return clsJson::setError($aJson, 'INVALID_CALLBACK', 'Callback is not allowed.', __FILE__, __LINE__);
		}
	}

	return clsJson::setError([], 'UNKNOWN_USER', 'You are not signed in.', __FILE__, __LINE__);
