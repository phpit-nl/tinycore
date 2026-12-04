<?php

	// Set debug mode
	if(!defined('DEBUG_MODE'))
	{
		// Debug mode
		if(in_array($_SERVER['REMOTE_ADDR'], array('::1', '127.0.0.1')) || (substr($_SERVER['REMOTE_ADDR'], 0, 8) == '192.168.'))
		{
			define('DEBUG_MODE', 2);
		}
		else
		{
			define('DEBUG_MODE', 0);
		}
	}

	if(!defined('DEBUG_IP'))
	{
		define('DEBUG_IP', 0);
	}

	// Apply DEBUG settings
	if(DEBUG_MODE)
	{
		// Allow displaying errors
		@ini_set('display_errors', 1);
		@ini_set('display_startup_errors', 1);
		@error_reporting(E_ALL | E_STRICT);

		// Set error log path
		@ini_set('log_errors', 1);
	}
	else
	{
		// Allow displaying errors
		@ini_set('display_errors', 0);
		@ini_set('display_startup_errors', 0);
		@error_reporting(E_ALL | E_STRICT);

		// Set error log path
		@ini_set('log_errors', 1);
	}


	// Set log folder
	$sLogPath = ROOT_PATH . '/temp/logs';

	if(is_dir($sLogPath))
	{
		if(is_writable($sLogPath))
		{
			$iLogFolder = 1;
			@ini_set('error_log', $sLogPath . '/php.' . $_SERVER['REMOTE_ADDR'] . '.log');
		}
		else
		{
			die($sLogPath . ' is not writable.');
		}
	}
	else
	{
		die($sLogPath . ' does not exists.');
	}
