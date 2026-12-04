<?php

	$sCallback = clsPost::getText('callback');
	$aCallbackParams = clsPost::getArray('params');
	$sElementId = clsPost::getText('id');
	$sSearchText = clsPost::getText('search');
	$aSelectedValues = clsPost::getIntegers('values');
	$iQueryLimit = clsPost::getInt('limit') ?: 50;

	$aJson = [];

	if(xUser::getId())
	{
		if(is_callable($sCallback))
		{
			$aOptions = call_user_func($sCallback, $aCallbackParams, $aSelectedValues, clsString::getKeywords($sSearchText), $iQueryLimit, false);
			$sOptionList = '';
			
			foreach($aOptions as $aOption)
			{
				$sOptionList .= '<li class="text-nowrap ui-sortable-handle" data-value="' . clsString::escapeHtml($aOption['value']) . '" title="' . clsString::escapeHtml($aOption['label']) . '">' . clsString::escapeHtml($aOption['label']) . '<button class="select-sortable-button" onclick="javascript: JS_RESOURCEFORM.doSelectSortableClick(this);" type="button"></button></li>';
			}

			$aJson['data']['javascripts'][] = 'javascript: jQuery(\'#' . $sElementId . '\').closest(\'.resourcefield-input\').find(\'.select-sortable .right .ui-sortable\').html(\'' . clsString::escapeJavascript($sOptionList) . '\');';

			return $aJson;
		}
		else
		{
			return clsJson::setError($aJson, 'INVALID_CALLBACK', 'Callback is not allowed.', __FILE__, __LINE__);
		}
	}

	return clsJson::setError([], 'UNKNOWN_USER', 'You are not signed in.', __FILE__, __LINE__);
