<?php

	$iClassId = clsGet::getInt(['class', 'id']);
	$aClass = false;
	$sHtml = '';


	if($iClassId)
	{
		$sql = "SELECT `record_id`, `name` FROM `#_manual_classes` WHERE (`record_id` = '" . $iClassId . "') LIMIT 1;";
		$aClass = clsDatabase::getRecord($sql);
	}


	if($aClass)
	{
		$sHtml .= '
<h1>' . clsString::escapeHtml($aClass['name']) . '</h1>';

		$sql = "SELECT `record_id`, `name`, `params`, `static`, `return` FROM `#_manual_functions` WHERE (`class_id` = '" . $aClass['record_id'] . "') ORDER BY `static` ASC, `name` ASC;";
	}
	else
	{
		$sHtml .= '
<h1>Function list</h1>';

		$sql = "SELECT `record_id`, `name`, `params`, `static`, `return` FROM `#_manual_functions` WHERE (`class_id` IS NULL) ORDER BY `static` ASC, `name` ASC;";
	}

	$aFunctions = clsDatabase::getRecords($sql);

	if(sizeof($aFunctions))
	{
		$sHtml .= '
<ul class="function-list">';

		foreach($aFunctions as $aFunction)
		{
			$sFunctionUrl = clsUrl::format('/manual/function/detail', ['function' => ['id' => $aFunction['record_id']]]);
			$sEditUrl = clsUrl::format('/manual/function/edit', ['function' => ['id' => $aFunction['record_id']]]);

			$sHtml .= '
	<li><a href="' . clsString::escapeHtml($sFunctionUrl) . '">' . clsManual::getFunctionHtml($aFunction, $aClass) . '</a>' . (clsModerator::isRole(['S']) ? '<button class="button inline-button" onclick="javascript: JS_WEBSITE.redirect(\'' . clsString::escapeHtml($sEditUrl) . '\');" type="button" title="Edit this function."></button>' : '') . '</li>';
		}

		$sHtml .= '
</ul>';
	}
	else
	{
		$sHtml .= '
<p>No functions available.</p>';
	}


	return $sHtml;
