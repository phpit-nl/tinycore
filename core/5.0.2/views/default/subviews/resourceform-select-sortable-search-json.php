<?php

	$sCallback = clsPost::getText('callback');
	$sElementId = clsPost::getText('id');
	$sSearchText = clsPost::getText('search');
	$aSelectedValues = clsPost::getIntegers('values');
	$iQueryLimit = clsPost::getInt('limit') ?: 50;

	$aJson = [];

	if(xUser::getId())
	{
		xUser::doSetup();

		if(is_callable($sCallback))
		{
			$aOptions = call_user_func($sCallback, $sSearchText, $aSelectedValues, $iQueryLimit, false);
			$sOptionList = '';
			
			foreach($aOptions as $aOption)
			{
				$sOptionList .= '<li class="text-nowrap ui-sortable-handle" data-value="' . clsString::escapeHtml($aOption['value']) . '" title="' . clsString::escapeHtml($aOption['label']) . '">' . clsString::escapeHtml($aOption['label']) . '<button class="select-sortable-button" onclick="javascript: doSelectSortableClick(this);" type="button"></button></li>';
			}

			$aJson['data']['javascripts'][] = 'javascript: jQuery(\'#' . $sElementId . '\').closest(\'.recordfield-input\').find(\'.select-sortable .right .ui-sortable\').html(\'' . clsString::escapeJavascript($sOptionList) . '\');';

			return $aJson;
		}
		else
		{
			return clsJson::setError($aJson, 'INVALID_CALLBACK', 'Callback is not allowed.', __FILE__, __LINE__);
		}
	}

	return clsJson::setError([], 'UNKNOWN_USER', 'You are not signed in.', __FILE__, __LINE__);
