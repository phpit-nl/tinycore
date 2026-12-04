<?php

	if(empty($_SESSION['manual-search']) || !is_array($_SESSION['manual-search']))
	{
		$_SESSION['manual-search'] = ['query' => ''];
	}

	if(clsPost::isForm('manual-search'))
	{
		$_SESSION['manual-search']['query'] = (clsPost::getText('query') ?: '');
	}

	if(empty($_SESSION['manual-search']['query']))
	{
		$sHtml = '
<h1>Search results</h1>
<p>Please submit a search request.</p>';

		return $sHtml;
	}
	else
	{
		$aKeywords = clsString::getKeywords($_SESSION['manual-search']['query']);

		$sql = "SELECT `#_manual_functions`.`record_id` AS `function_id`, `#_manual_functions`.`name` AS `function_name`, `#_manual_functions`.`params`, `#_manual_functions`.`static`, `#_manual_functions`.`return`, `#_manual_functions`.`class_id`, `#_manual_classes`.`name` AS `class_name` 
FROM `#_manual_functions` LEFT JOIN `#_manual_classes` ON (`#_manual_functions`.`class_id` = `#_manual_classes`.`record_id`) 
WHERE " . clsDatabase::getQueryForSearch(['#_manual_functions.name', '#_manual_classes.name'], $aKeywords) . "
ORDER BY `#_manual_classes`.`name` ASC, `#_manual_functions`.`name` ASC, `#_manual_functions`.`record_id` ASC LIMIT 100;";
		$aRecords = clsDatabase::getRecords($sql);
	}

	$iResultCount = sizeof($aRecords);

	if($iResultCount === 1)
	{
		$sFunctionUrl = clsUrl::format('/manual/function/detail', ['function' => ['id' => $aRecords[0]['function_id']]]);
		clsUrl::redirect($sFunctionUrl);
	}

	$sHtml = '
<h1>Search results</h1>
<p>Results for &quot;<b>' . clsString::escapeHtml(empty($_SESSION['manual-search']['query']) ? '' : $_SESSION['manual-search']['query']) . '</b>&quot;.<br>' . (($iResultCount < 100) ? 'Found ' . $iResultCount . ' results.' : 'Limited to 100 results.') . '</p>';

	if($iResultCount)
	{
		$sHtml .= '
<ul class="function-list">';

		foreach($aRecords as $aRecord)
		{
			$sFunctionUrl = clsUrl::format('/manual/function/detail', ['function' => ['id' => $aRecord['function_id']]]);

			$sHtml .= '
	<li><a href="' . clsString::escapeHtml($sFunctionUrl) . '">' . clsManual::getFunctionHtml($aRecord) . '</a></li>';
		}

		$sHtml .= '
</ul>';
	}
	else
	{
		$sHtml .= '
<p>No results found' . DOTS . '</p>';
	}

	return $sHtml;

