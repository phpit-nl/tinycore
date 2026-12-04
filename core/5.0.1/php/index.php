<?php

	// Load base model
	require_once('php/oresource.php');


	// Load all libraries
	$aFiles = scandir(__DIR__);
	usort($aFiles, 'strnatcasecmp');

	foreach($aFiles as $sFile)
	{
		if(!in_array($sFile, ['.', '..', 'index.php', 'oresource.php']) && !in_array(substr($sFile, 0, 1), ['.', '-', '_']) && is_file(__DIR__ . '/' . $sFile)) // Ignore Reserved & Hidden Files
		{
			require_once('php/' . $sFile);
		}
	}


	// Application specific PHP libraries
	if(defined('APPLICATION_PATH') && APPLICATION_PATH)
	{
		$sLibrary = APPLICATION_PATH . '/php/index.php';

		if(is_file($sLibrary))
		{
			require_once($sLibrary);
		}
	}


	// Client specific PHP libraries
	if(defined('LOCAL_PATH') && LOCAL_PATH)
	{
		$sLibrary = LOCAL_PATH . '/php/index.php';

		if(is_file($sLibrary))
		{
			require_once($sLibrary);
		}
	}
