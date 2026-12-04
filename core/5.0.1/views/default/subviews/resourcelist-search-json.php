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
					$aSettings['offset'] = 0;

					$oResourceList = new clsResourceList($aSettings);

					if(empty($aSettings['resource']))
					{
						if($aSearchFilter = clsPost::getArray('filters'))
						{
							$oResourceList->setSearchFilter($aSearchFilter);
						}

						if($aSearchSort = clsPost::getArray('sort'))
						{
							$oResourceList->setSearchSort($aSearchSort);
						}
					}
					else
					{
						if(empty($_SESSION[$aSettings['resource']]['resourcelist']))
						{
							$_SESSION[$aSettings['resource']]['resourcelist'] = [
								'filters' => [],
								'sort' => [],
							];
						}

						if($aFilterData = clsPost::getArray('filters'))
						{
							$_SESSION[$aSettings['resource']]['resourcelist']['filters'] = $aFilterData;
						}

						if($aSortData = clsPost::getArray('sort'))
						{
							$_SESSION[$aSettings['resource']]['resourcelist']['sort'] = $aSortData;
						}

						$oResourceList->setSearchFilter($_SESSION[$aSettings['resource']]['resourcelist']['filters']);
						$oResourceList->setSearchSort($_SESSION[$aSettings['resource']]['resourcelist']['sort']);
					}

					$aJson['data']['javascripts'][] = 'JS_RESOURCELIST.toggleSearch(\'form[name="' . $aSettings['name'] . '"] .table-body\');';
					$aJson['data']['javascripts'][] = 'jQuery(\'form[name="' . $aSettings['name'] . '"] .table-search-toggle\').addClass(\'background-red\');';
					$aJson['data']['javascripts'][] = 'jQuery(\'form[name="' . $aSettings['name'] . '"] .resourcelist-pagination\').html(\'' . clsString::escapeJavascript($oResourceList->getTablePagination()) . '\');';
					$aJson['data']['javascripts'][] = 'jQuery(\'form[name="' . $aSettings['name'] . '"]\').attr(\'data\', \'' . clsString::escapeJavascript(clsArray::toJson($oResourceList->getFormData())) . '\');';
					$aJson['data']['javascripts'][] = 'jQuery(\'form[name="' . $aSettings['name'] . '"] .table-debug .query\').html(\'' . clsString::escapeJavascript(clsDatabase::formatQuery($oResourceList->getQuery(), true)) . '\');';
					$aJson['data']['javascripts'][] = 'jQuery(\'form[name="' . $aSettings['name'] . '"]\').removeClass(\'resourcelist-loading\');';
					$aJson['data']['javascripts'][] = 'jQuery(\'form[name="' . $aSettings['name'] . '"] .table-body\').replaceWith(\'' . clsString::escapeJavascript($oResourceList->getTableBody()) . '\');';

					if(DEBUG_MODE)
					{
						// $aJson['form-data'] = $oResourceList->getFormData();
						clsJson::query($oResourceList->getQuery());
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
