<?php

	if(!defined('ROOT_PATH'))
	{
		die('ROOT_PATH not defined.');
	}

	if(!defined('CORE_PATH'))
	{
		define('CORE_PATH', ROOT_PATH . '/core');
	}

	if(!defined('LOCAL_PATH'))
	{
		define('LOCAL_PATH', ROOT_PATH . '/local');
	}

	if(!defined('APPLICATION_PATH'))
	{
		define('APPLICATION_PATH', LOCAL_PATH);
	}

	if(!defined('LOCAL_PATH'))
	{
		define('LOCAL_PATH', ROOT_PATH . '/local');
	}

	if(!defined('ROOT_URL'))
	{
		define('ROOT_URL', (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST']);
		// die('ROOT_URL not defined.');
	}

	if(!defined('SELF_URL'))
	{
		define('SELF_URL', (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
	}

	if(!defined('SELF_PATH'))
	{
		// $sPath = $_SERVER['REQUEST_URI'];
		$sPath = substr(SELF_URL, strlen(ROOT_URL));

		if(($iOffset = strpos($sPath, '/index.php')) !== false)
		{
			$sPath = substr($sPath, 0, $iOffset);
		}
		elseif(($iOffset = strpos($sPath, '?')) !== false)
		{
			$sPath = substr($sPath, 0, $iOffset);
		}
		elseif(($iOffset = strpos($sPath, '#')) !== false)
		{
			$sPath = substr($sPath, 0, $iOffset);
		}

		if(substr($sPath, -1, 1) === '/') // Remove trailing slash
		{
			$sPath = substr($sPath, 0, -1);
		}

		define('SELF_PATH', $sPath);
	}


	if(!defined('DATA_URL'))
	{
		define('DATA_URL', ROOT_URL . '/data');
	}

	if(!defined('DATA_PATH'))
	{
		define('DATA_PATH', ROOT_PATH . '/data');
	}

	if(!defined('TEMP_PATH'))
	{
		define('TEMP_PATH', ROOT_PATH . '/temp');
	}

	if(!defined('UPLOAD_PATH'))
	{
		define('UPLOAD_PATH', TEMP_PATH . '/uploads');
	}



	if(!defined('CORE_IMAGES_PATH'))
	{
		define('CORE_IMAGES_PATH', CORE_PATH . '/images');
	}

	if(!defined('LOCAL_IMAGES_PATH'))
	{
		define('LOCAL_IMAGES_PATH', LOCAL_PATH . '/images');
	}



	if(!defined('CORE_TEMPLATES_PATH'))
	{
		define('CORE_TEMPLATES_PATH', CORE_PATH . '/templates');
	}

	if(!defined('LOCAL_TEMPLATE_PATH'))
	{
		define('LOCAL_TEMPLATES_PATH', LOCAL_PATH . '/templates');
	}

	if(!defined('TEMPLATES_PATH'))
	{
		define('TEMPLATES_PATH', LOCAL_TEMPLATES_PATH);
	}


	ini_set('include_path', LOCAL_PATH . (APPLICATION_PATH ? PATH_SEPARATOR . APPLICATION_PATH : '') . PATH_SEPARATOR . CORE_PATH . PATH_SEPARATOR . ROOT_PATH);
