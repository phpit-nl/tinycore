<?php

	if(!defined('ROOT_PATH') || !defined('CORE_PATH'))
	{
		die('Access denied (controller).');
	}

	ignore_user_abort(true);


	// Load core settings
	require_once(CORE_PATH . '/settings/index.php');


	// Load core library
	require_once(CORE_PATH . '/php/index.php');


	clsDebug::debug('Processing request: ' . clsUrl::getSelfUrl(), __FILE__, __LINE__);


	// Setup database
	if(!clsDatabase::isConnected(true))
	{
		clsDebug::quit('Cannot connect to database.', __FILE__, __LINE__);
	}


	// Setup session
	$sCookieHost = clsUrl::getHost(ROOT_URL);
	$bCookieHttps = clsUrl::isHttps(ROOT_URL);
	$sCookiePath = '/';



	if($aRootUrl = parse_url(ROOT_URL))
	{
		if(!empty($aRootUrl['path']))
		{
			$sCookiePath .= trim($aRootUrl['path'], '/') . '/';
		}
	}

	if(SESSION_ENABLED)
	{
		$iSessionExpire = SESSION_EXPIRE; // Expiration Hours
		ini_set('session.gc_maxlifetime', 3600 * $iSessionExpire);
		ini_set('session.cookie_lifetime', 3600 * $iSessionExpire);

		/*
			In almost every project, subdomain should have their own session ID.
			In a few projects, all subdomains share the same session ID.
		*/

		if(defined('SESSION_SUBDOMAIN_PROTECTION') && !SESSION_SUBDOMAIN_PROTECTION && !clsUrl::isLocalhost(ROOT_URL)) // Share session over all subdomains?
		{
			$aCookieHost = explode('.', $sCookieHost);

			while(sizeof($aCookieHost) > 2) // We only want domain + tld
			{
				array_shift($aCookieHost);
			}

			// Prefix domainname with '.' to match all subdomains
			$sCookieHost = '.' . implode('.', $aCookieHost);
		}

		session_cache_expire(60 * $iSessionExpire);
		session_set_cookie_params(3600 * $iSessionExpire, $sCookiePath, $sCookieHost, $bCookieHttps, true);
		session_start();

		if(!empty($_GET['core']['session']) && is_string($_GET['core']['session']) && (strcasecmp($_GET['core']['session'], 'reset') === 0))
		{
			$_SESSION = [];
		}
	}
	else
	{
		$_SESSION = [];
	}


	// Reset session data (for multiple projects on same hostname)
	if(!defined('SESSION_SUBDOMAIN_PROTECTION') || SESSION_SUBDOMAIN_PROTECTION)
	{
		if(!empty($_SESSION['core']['root_url']) && (strcmp($_SESSION['core']['root_url'], ROOT_URL) !== 0))
		{
			if(DEBUG_MODE > 5)
			{
				clsDebug::quit('Cannot setup session for ' . ROOT_URL . '; Session already started for ' . $_SESSION['core']['root_url'] . '; Reset your session using: ?core[session]=reset', __FILE__, __LINE__, false, ROOT_URL . '?core[session]=reset');
			}

			$_SESSION = [];
		}
	}

	if(empty($_SESSION))
	{
		define('NEW_SESSION', true);

		$_SESSION['core'] = [];
		$_SESSION['core']['root_url'] = ROOT_URL;

		$_SESSION['moderator'] = ['messages' => [], 'record' => [], 'settings' => []];
		$_SESSION['user'] = ['messages' => [], 'record' => [], 'settings' => []];

		clsFolder::clean(DATA_PATH . '/temp', 1, false);

		clsFolder::clean(TEMP_PATH . '/cronjobs', 168, false);
		clsFolder::clean(TEMP_PATH . '/debug', 1, false);
		clsFolder::clean(TEMP_PATH . '/sessions', 168, false);
		clsFolder::clean(TEMP_PATH . '/temp', 1, false);
		clsFolder::clean(TEMP_PATH . '/uploads', 1, false);
	}
	else
	{
		define('NEW_SESSION', false);
	}


	// Browser checks
	if($sError = clsBrowser::isBlocked(true))
	{
		clsDebug::quit($sError, __FILE__, __LINE__);
	}
	elseif($sError = clsBrowser::isBanned(true))
	{
		clsDebug::quit($sError, __FILE__, __LINE__);
	}
	elseif(clsBrowser::isOutdated(true))
	{
		clsDebug::quit('Your browser is too outdated and is no longer supported. Please update your browser!', __FILE__, __LINE__);
	}


	// Capture POST data
	clsPost::doCapture(SELF_URL, UPLOAD_PATH);


	/*
		A request like "/admin-order-list" or "?core[view]=admin-order-list" will point to:
		../views/admin-order-list.php
		../views/admin/index.php
		../views/default.php
	*/
	$sViewName = (clsGet::getSlug(['core', 'view']) ?: clsString::toSlug(clsUrl::getSelfPath()) ?: 'default');
	$sViewPath = clsFile::getAbsolutePath('/views/' . $sViewName . '.php');

	if(empty($_GET['core']) || !is_array($_GET['core']))
	{
		$_GET['core'] = [];
	}

	clsGet::patch();

	$_GET['core']['view'] = $sViewName;

	// See if view has a custom controller
	$aViewName = explode('-', $sViewName);

	if(!is_file($sViewPath))
	{
		clsDebug::warning('File not found: ' . $sViewPath, __FILE__, __LINE__);
		$sViewPath = clsFile::getAbsolutePath('/views/' . $aViewName[0] . '/index.php');
	}

	if(!is_file($sViewPath))
	{
		if(DEBUG_MODE)
		{
			clsDebug::warning('File not found: ' . $sViewPath, __FILE__, __LINE__);
			clsDebug::warning('Unknown or invalid view: ' . substr($sViewPath, strpos($sViewPath, '/views/')), __FILE__, __LINE__);
		}

		$sViewPath = clsFile::getAbsolutePath('/views/default.php');
	}

	clsDebug::debug('Loading view: ' . clsFile::getRelativePath($sViewPath, false, true), __FILE__, __LINE__);
	$xOutput = include($sViewPath);

	if(is_array($xOutput)) // Treat as JSON output
	{
		clsJson::output($xOutput, false, false, DEBUG_MODE > 1);

		// header('Content-Type: application/json; charset=UTF-8');
		// echo clsArray::toJson($xOutput);
		// exit;
	}
	elseif(is_string($xOutput)) // Treat as HTML output
	{
		clsFile::output($xOutput, '.html');
	}
	elseif(headers_sent() || ob_get_length())
	{
		clsDebug::debug('Output was sent by view.', __FILE__, __LINE__);
	}
	else
	{
		clsDebug::quit('No output found for view: ' . clsFile::getRelativePath($sViewPath, false, true), __FILE__, __LINE__);
	}
