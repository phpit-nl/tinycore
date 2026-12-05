<?php

	class clsSession
	{
		public static function start()
		{
			// Set session path
			session_save_path(ROOT_PATH . '/temp/sessions');

			$sSessionId = self::getId();

			// Set cookie lifetime & cookie path
			$sCookiePath = '/';
			$sCookieDomain = clsUrl::getHost(ROOT_URL);
			$bCookieSecureHttps = clsUrl::isHttps(ROOT_URL);
			$bCookieSecureJavascript = true;

			if(strpos($sCookieDomain, ':'))
			{
				list($sCookieDomain, $sCookiePort) = explode(':', $sCookieDomain);
			}

			clsDebug::notice($_COOKIE, __FILE__, __LINE__);

			$iSessionTime = 0; // Default 0 (expire when browser closes)

			if(defined('SESSION_TIME'))
			{
				$iSessionTime = SESSION_TIME;
			}

			if(false) // if(in_array($_SERVER['REMOTE_ADDR'], array('94.215.107.214', '127.0.0.1')))
			{
				$aSessionData = [];
				$aSessionData['SESSION_ID'] = $sSessionId;
				$aSessionData['SESSION_TIME'] = $iSessionTime;
				$aSessionData['SESSION_SAVE_PATH'] = session_save_path();
				$aSessionData['COOKIE_PATH'] = $sCookiePath;
				$aSessionData['COOKIE_DOMAIN'] = $sCookieDomain;
				$aSessionData['COOKIE_SECURE_HTTPS'] = ($bCookieSecureHttps ? 'TRUE' : 'FALSE');
				$aSessionData['COOKIE_SECURE_JAVASCRIPT'] = ($bCookieSecureJavascript ? 'TRUE' : 'FALSE');

				echo clsArray::toTable($aSessionData);
				exit;
			}

			if(strcasecmp($sCookieDomain, 'localhost') === 0)
			{
				// session_set_cookie_params($iSessionTime, $sCookiePath . '/', 'localhost', $bCookieSecureHttps, $bCookieSecureJavascript);
				session_set_cookie_params($iSessionTime, '/', 'localhost', false, $bCookieSecureJavascript);
			}
			elseif(clsString::startsWith($sCookieDomain, '192.168.'))
			{
				session_set_cookie_params($iSessionTime, '/', $sCookieDomain, false, $bCookieSecureJavascript);
			}
			else
			{
				session_set_cookie_params($iSessionTime, $sCookiePath, $sCookieDomain, $bCookieSecureHttps, $bCookieSecureJavascript);
			}

			self::isDataSend();

			session_id($sSessionId);

			if(!session_start())
			{
				die('Error while calling session_start()');
			}

			$_SESSION['session'] = [];
			$_SESSION['session']['ROOT_URL'] = ROOT_URL;
			$_SESSION['session']['REMOTE_ADDR'] = (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : false);
			$_SESSION['session']['HTTP_USER_AGENT'] = (isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : false);
			$_SESSION['session']['HTTP_X_FORWARDED_FOR'] = (isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : false);
		}

		public static function renewId(string|false $sRedirectUrl = false)
		{
			// Save old session data
			$aSessionData = $_SESSION;
			session_write_close();

			self::isDataSend();

			// Create new session ID
			$sSessionId = self::getId(false); // Force a new ID
			session_id($sSessionId);
			session_start();


			// Restore session data
			$_SESSION = $aSessionData;


			if($sRedirectUrl !== false)
			{
				clsUrl::redirect($sRedirectUrl);
			}
		}

		// Lookup session id (or generate a new one)
		public static function getId(array|bool $bRestoreSession = true)
		{
			$sSessionName = session_name();

			do
			{
				$sSessionId = clsRandom::getCode(32, false, true); // Generate unique ID, hexadecimal
			}
			while(is_file(session_save_path() . '/sess_' . $sSessionId));

			if($bRestoreSession) // Try to restore session
			{
				$sRestoreSessionId = false;

				if(isset($_GET[$sSessionName]))
				{
					if(preg_match('/^[0-9a-fA-F]{32,32}$/', $_GET[$sSessionName]))
					{
						$sRestoreSessionId = $_GET[$sSessionName];
					}
					else
					{
						unset($_GET[$sSessionName]);
					}
				}

				if(isset($_COOKIE[$sSessionName]))
				{
					if(preg_match('/^[0-9a-fA-F]{32,32}$/', $_COOKIE[$sSessionName]))
					{
						$sRestoreSessionId = $_COOKIE[$sSessionName];
					}
					else
					{
						unset($_COOKIE[$sSessionName]);
					}
				}

				// See if given Session ID realy exists
				if($sRestoreSessionId)
				{
					if(is_file(session_save_path() . '/sess_' . $sRestoreSessionId))
					{
						$sSessionId = $sRestoreSessionId;
					}
					else
					{
						clsDebug::warning('Cannot restore session, session file not found: ' . session_save_path() . '/sess_' . $sRestoreSessionId, __FILE__, __LINE__);
					}
				}
			}
			else
			{
				unset($_GET[$sSessionName]);
				unset($_COOKIE[$sSessionName]);
			}

			return $sSessionId;
		}

		public static function isDataSend(string $sWarning = 'Headers/Data already sent.')
		{
			$bDebug = (defined('DEBUG_MODE') && (DEBUG_MODE > 0));

			if(ob_get_length() || headers_sent())
			{
				if($bDebug)
				{
					$sWarning .= '<br>';
					$sWarning .= '<br>';
					$sWarning .= '<br>';
					$sWarning .= 'Headers send: ' . (headers_sent() ? 'TRUE' : 'FALSE');
					$sWarning .= '<br>';
					$sWarning .= 'Data send: ' . (ob_get_length() ? ob_get_length() . ' bytes' : 'FALSE');
					$sWarning .= '<br>';
					$sWarning .= '<br>';
					$sWarning .= '<br>';
					$sWarning .= 'FILE: ' . __FILE__;
					$sWarning .= '<br>';
					$sWarning .= 'LINE: ' . __LINE__;
				}

				echo $sWarning;
				exit;
			}
		}

		public static function hasCookie(bool $bFileCheck = true)
		{
			$sSessionName = session_name();

			if(!empty($_COOKIE[$sSessionName]) && is_string($_COOKIE[$sSessionName]))
			{
				$sSessionId = $_COOKIE[$sSessionName];

				if(preg_match('/^[0-9a-fA-F]{32,32}$/', $sSessionId))
				{
					if($bFileCheck)
					{
						if(is_file(FRONTEND_PATH . '/temp/sessions/sess_' . $sSessionId))
						{
							return true;
						}
					}
					else
					{
						return true;
					}
				}
			}

			return false;
		}
	}
