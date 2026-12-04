<?php

	$sHtml = '<h1>PHP Browser Information</h1>' . clsBrowser::toTable(array('SESSION ID' => session_id()), 275);
	$sHtml .= '<h1>JS Browser Information</h1>';

	$sHtml .= '
<script type="text/javascript">

	var sHtml = \'\';
	sHtml += \'<table border="1" cellpadding="10" cellspacing="0" width="100%"><tbody>\';
	sHtml += \'<tr><td width="275">URL</td><td>\' + window.document.location.href + \'</td></tr>\';
	sHtml += \'<tr><td>LANGUAGE</td><td>\' + window.navigator.language + \'</td></tr>\';
	sHtml += \'<tr><td>INFO</td><td>\' + window.navigator.userAgent + \'</td></tr>\';
	sHtml += \'<tr><td>SCREEN SIZE</td><td>\' + window.screen.width + \' x \' + window.screen.height + \'</td></tr>\';
	sHtml += \'<tr><td>WINDOW SIZE</td><td>\' + window.screen.availWidth + \' x \' + window.screen.availHeight + \'</td></tr>\';
	sHtml += \'<tr><td>DOCUMENT SIZE</td><td>\' + window.document.body.clientWidth + \' x \' + window.document.body.clientHeight + \'</td></tr>\';
	sHtml += \'</tbody></table>\';

	document.write(sHtml);
</script>';


	// Fetch cookie information
	$sHtml .= '<h1>Cookie Information</h1>' . clsCookie::toTable(275);


	// Fetch IP information
	$aData = clsBrowser::getIpData();

	$sHtml .= '<h1>IP Information</h1>';
	$sHtml .= '<table border="1" cellpadding="10" cellspacing="0" width="100%"><tbody>';
	
	foreach($aData as $k => $v)
	{
		$sHtml .= '<tr><td align="left" valign="top" width="275">' . clsString::escapeHtml($k) . '</td><td>' . clsString::escapeHtml($v) . '</td></tr>';
	}

	$sHtml .= '</tbody></table>';
	$sHtml .= '<p>&nbsp;</p><p>&nbsp;</p>';
	
	return $sHtml;

	
