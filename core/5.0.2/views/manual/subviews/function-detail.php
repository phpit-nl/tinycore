<?php

	$iFunctionId = clsGet::getInt(['function', 'id']);
	$aClass = false;
	$aFunction = false;
	$sHtml = '';


	if($iFunctionId)
	{
		$sql = "SELECT * FROM `#_manual_functions` WHERE (`record_id` = '" . $iFunctionId . "') LIMIT 1;";
		$aFunction = clsDatabase::getRecord($sql);

		if(!empty($aFunction['class_id']))
		{
			$sql = "SELECT `record_id`, `name` FROM `#_manual_classes` WHERE (`record_id` = '" . $aFunction['class_id'] . "') LIMIT 1;";
			$aClass = clsDatabase::getRecord($sql);
		}
	}


	if($aFunction)
	{
		$sEditUrl = clsUrl::format('/manual/function/edit', ['function' => ['id' => $aFunction['record_id']]]);


		$sHtml .= '
<h1>' . clsManual::getFunctionHtml($aFunction, $aClass) . '</h1>
<p>View the information available for this function.</p>';


		$sHtml .= '
<h2>' . (clsModerator::isRole(['S']) ? '<button class="button inline-button" onclick="javascript: JS_WEBSITE.redirect(\'' . clsString::escapeHtml($sEditUrl) . '\');" type="button" title="Edit this function."></button>' : '') . 'Description</h2>';

		if(empty($aFunction['description']))
		{
			$sHtml .= '
<p>No information available' . DOTS . '</p>';
		}
		elseif(clsSyntax::isHtml($aFunction['description']))
		{
			$sHtml .= '
<p>' . clsString::trimLines($aFunction['description']) . '</p>';
		}
		else
		{
			$sHtml .= '
<p>' . clsString::toHtml($aFunction['description']) . '</p>';
		}


		$sHtml .= '
<h2>' . (clsModerator::isRole(['S']) ? '<button class="button inline-button" onclick="javascript: JS_WEBSITE.redirect(\'' . clsString::escapeHtml($sEditUrl) . '\');" type="button" title="Edit this function."></button>' : '') . 'Parameters</h2>';

		if(empty($aFunction['param_description']))
		{
			$sHtml .= '
<p>No information available' . DOTS . '</p>';
		}
		elseif(clsSyntax::isHtml($aFunction['param_description']))
		{
			$sHtml .= '
' . clsString::trimLines($aFunction['param_description']);
		}
		else
		{
			$sHtml .= '
' . clsString::toHtml($aFunction['param_description']);
		}


		$sHtml .= '
<h2>' . (clsModerator::isRole(['S']) ? '<button class="button inline-button" onclick="javascript: JS_WEBSITE.redirect(\'' . clsString::escapeHtml($sEditUrl) . '\');" type="button" title="Edit this function."></button>' : '') . 'Return values</h2>';

		if(empty($aFunction['return_description']))
		{
			$sHtml .= '
<p>No information available' . DOTS . '</p>';
		}
		elseif(clsSyntax::isHtml($aFunction['return_description']))
		{
			$sHtml .= '
' . clsString::trimLines($aFunction['return_description']);
		}
		else
		{
			$sHtml .= '
' . clsString::toHtml($aFunction['return_description']);
		}

		return $sHtml;
	}
	else
	{
		$sRedirectUrl = clsUrl::format('/manual');
		clsUrl::redirect($sRedirectUrl);
	}

