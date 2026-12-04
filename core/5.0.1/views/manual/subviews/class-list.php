<?php

	$sHtml = '';

	$sUrl = clsUrl::format('/manual/notepadplusplus');


	$sHtml .= '
<h1>Speciale tools</h1>
<ul>
	<li><a href="' . clsString::escapeHtml($sUrl) . '">Notepad++ Functielijst</a></li>
</ul>';

/*
	$sHtml .= '
<h1>Class list</h1>';

	$sql = "SELECT * FROM `#_manual_classes` ORDER BY `name` ASC;";
	$aRecords = clsDatabase::getRecords($sql);

	if(sizeof($aRecords))
	{
		$sHtml .= '
<ul>';

		foreach($aRecords as $aRecord)
		{
			$sUrl = clsUrl::format('/manual/function/list', ['class' => ['id' => $aRecord['record_id']]]);

			$sHtml .= '
	<li><a href="' . clsString::escapeHtml($sUrl) . '">' . clsString::escapeHtml($aRecord['name']) . '</a></li>';
		}

		$sHtml .= '
</ul>';
	}
	else
	{
		$sHtml .= '
<p>No functions available.</p>';
	}
*/

	return $sHtml;
