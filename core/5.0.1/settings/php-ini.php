<?php

	@ini_set('default_charset', STRING_ENCODING);
	@ini_set('short_open_tag', 0);

	// @ignore_user_abort(true);
	@set_time_limit(60);



	// Microsoft IIS Server fix
	if(empty($_SERVER['REQUEST_URI']))
	{
		$sRequestUri = '';

		if(empty($_SERVER['HTTPS']) || (strcasecmp($_SERVER['HTTPS'], 'on') !== 0))
		{
			$sRequestUri .= 'http://';
		}
		else
		{
			$sRequestUri .= 'https://';
		}

		if(!empty($_SERVER['HTTP_HOST']))
		{
			$sRequestUri .= $_SERVER['HTTP_HOST'];
		}
		elseif(!empty($_SERVER['SERVER_NAME']))
		{
			$sRequestUri .= $_SERVER['SERVER_NAME'];
		}

		if(!empty($_SERVER['HTTP_X_REWRITE_URL']))
		{
			$sRequestUri .= $_SERVER['HTTP_X_REWRITE_URL'];
		}

		$_SERVER['REQUEST_URI'] = $sRequestUri;
	}



	// Fix IPv6
	if(empty($_SERVER['REMOTE_ADDR']) || in_array($_SERVER['REMOTE_ADDR'], array('::1')))
	{
		$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
	}



	// Find max upload size
	$iPostFileCountMax = intval(ini_get('max_file_uploads'));
	$iPostFileSizeMax = intval(ini_get('upload_max_filesize'));
	$iPostDataSizeMax = intval(ini_get('post_max_size'));

	if($iPostFileSizeMax > $iPostDataSizeMax)
	{
		$iPostFileSizeMax = $iPostDataSizeMax;
	}

	define('POST_FILE_SIZE_MAX_MB', $iPostDataSizeMax);
	define('POST_DATA_SIZE_MAX_MB', $iPostFileSizeMax);

	define('POST_FILE_SIZE_MAX', $iPostDataSizeMax * 1048576);
	define('POST_DATA_SIZE_MAX', $iPostFileSizeMax * 1048576);
	define('POST_FILE_COUNT_MAX', $iPostFileCountMax);
