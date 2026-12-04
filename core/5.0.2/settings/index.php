<?php

	$aFiles = [];

	// Core settings
	$aFiles[] = 'settings/accents.php';
	$aFiles[] = 'settings/charset.php';
	$aFiles[] = 'settings/constants.php';
	$aFiles[] = 'settings/countries.php';
	$aFiles[] = 'settings/date.php';
	$aFiles[] = 'settings/file-extensions.php';
	$aFiles[] = 'settings/mfa.php';
	$aFiles[] = 'settings/paths.php';
	$aFiles[] = 'settings/php-ini.php';
	$aFiles[] = 'settings/sessions.php';
	$aFiles[] = 'settings/version.php';

	$aFiles[] = 'settings/debug.php';

	foreach($aFiles as $sFile)
	{
		require_once(CORE_PATH . '/' . $sFile);
	}


	// Application settings
	if(defined('APPLICATION_PATH') && is_file(APPLICATION_PATH . '/settings/index.php'))
	{
		require_once(APPLICATION_PATH . '/settings/index.php');
	}


	// Local settings
	if(defined('LOCAL_PATH') && is_file(LOCAL_PATH . '/settings/index.php'))
	{
		require_once(LOCAL_PATH . '/settings/index.php');
	}
