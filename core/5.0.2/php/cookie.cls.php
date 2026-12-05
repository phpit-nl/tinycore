<?php

/* The naming conventions for the cookies (advertising, analytics, functionality, personalization, security) come from GTM (Google Tag Manager)
In GTM there's a Consent Mode to make sure that tags only fire when a certain consent is given.
Tags ussually create certain cookies, the GTM consent mode breaks apart the types of cookies in five categories: 
advertising, analytics, functionality, personalization, security
- advertising:
	Storage (cookies) related to advertising
- analytics:
	Storage (cookies) related to analytics
- functionality:
	Storage (cookies) related to functionality (e.g. language, currency and other website settings)
		* These cookies are deemed necessary for our SESSION
- personalization:
	Storage (cookies) related to personalization (e.g. video recommendations, user preferences across multiple platforms be that websites or browsers)
- security:
	Storage (cookies) related to security (e.g. authentication functionality, fraud prevention, and other user protection)
		* These cookies are deemed necessary for our CAPTCHA and other security measurements
*/

	class clsCookie
	{
		public static function add(string $sCookieName, string $sCookieValue, int $iCookieExpire = 0)
		{
			// Set cookie lifetime & cookie path
			$sCookieDomain = clsUrl::getHost(ROOT_URL);
			$sCookiePath = clsUrl::getBasePath(ROOT_URL);
			$bCookieSecureHttps = clsUrl::isHttps(ROOT_URL);
			$bCookieSecureJavascript = true;

			if(strpos($sCookieDomain, ':'))
			{
				list($sCookieDomain, $sCookiePort) = explode(':', $sCookieDomain);
			}

			// Don't set cookie to same value
			$bCookieRenew = empty($_SESSION['clsCookie::add'][$sCookieName]);
			$_SESSION['clsCookie::add'][$sCookieName] = true;

			if(!$bCookieRenew && self::isEqual($sCookieName, $sCookieValue))
			{
				return true;
			}

			if(version_compare(PHP_VERSION, '7.3.0') >= 0)
			{
				$aCookieOptions = [
					'expires' => $iCookieExpire,
					'path' => $sCookiePath, 
					'domain' => $sCookieDomain,
					'secure' => $bCookieSecureJavascript,
					'httponly' => $bCookieSecureHttps,
					'samesite' => 'None' // None || Lax  || Strict
				];

				$bCookie = setcookie($sCookieName, $sCookieValue, $aCookieOptions);
			}
			else
			{
				$bCookie = setcookie($sCookieName, $sCookieValue, $iCookieExpire, $sCookiePath, $sCookieDomain, $bCookieSecureHttps, $bCookieSecureJavascript);
			}

			if($bCookie)
			{
				if(is_empty($sCookieValue))
				{
					if(isset($_COOKIE[$sCookieName]))
					{
						unset($_COOKIE[$sCookieName]);
					}
				}
				else
				{
					$_COOKIE[$sCookieName] = $sCookieValue;
				}
			}

			return $bCookie;
		}
		
		public static function allow(?bool $bShare = null)
		{
			if(is_bool($bShare))
			{
				clsUser::setCookie($bShare);
			}

			return clsUser::getCookie();
		}

		public static function allowAdvertising(?bool $bShare = null)
		{
			if(is_bool($bShare))
			{
				clsUser::setCookie('advertising', $bShare);
			}

			return clsUser::getCookie('advertising');
		}

		public static function allowAnalytics(?bool $bShare = null)
		{
			if(is_bool($bShare))
			{
				clsUser::setCookie('analytics', $bShare);
			}

			return clsUser::getCookie('analytics');
		}

		public static function allowData(?bool $bShare = null)
		{
			if(is_bool($bShare))
			{
				clsUser::setCookie('data', $bShare);
			}

			return clsUser::getCookie('data');
		}

		public static function allowFunctionality(?bool $bShare = null)
		{
			if(is_bool($bShare))
			{
				clsUser::setCookie('functionality', $bShare);
			}

			return clsUser::getCookie('functionality');
		}

		public static function allowPersonalization(?bool $bShare = null)
		{
			if(is_bool($bShare))
			{
				clsUser::setCookie('personalization', $bShare);
			}

			return clsUser::getCookie('personalization');
		}

		public static function allowSecurity(?bool $bShare = null)
		{
			if(is_bool($bShare))
			{
				clsUser::setCookie('security', $bShare);
			}

			return clsUser::getCookie('security');
		}

		public static function get(array|string $sCookieName)
		{
			if(array_key_exists($sCookieName, $_COOKIE))
			{
				return $_COOKIE[$sCookieName];
			}

			return '';
		}

		public static function isEmpty(string $sCookieName)
		{
			if(array_key_exists($sCookieName, $_COOKIE))
			{
				return is_empty($_COOKIE[$sCookieName]);
			}

			return true;
		}

		public static function isEqual(string $sCookieName, mixed $sCookieValue)
		{
			if(array_key_exists($sCookieName, $_COOKIE))
			{
				if(is_empty($sCookieValue))
				{
					return is_empty($_COOKIE[$sCookieName]);
				}
				elseif(is_string($sCookieValue) || is_numeric($sCookieValue))
				{
					return (strcmp($_COOKIE[$sCookieName], $sCookieValue) === 0);
				}

				return false;
			}
			else
			{
				return is_empty($sCookieValue);
			}
		}

		public static function isNull(string $sCookieName, string $sCookieValue)
		{
			if(array_key_exists($sCookieName, $_COOKIE))
			{
				return is_null($_COOKIE[$sCookieName]);
			}

			return true;
		}

		public static function remove(string $sCookieName)
		{
			self::add($sCookieName, '', time() - 3600);
		}

		public static function set(string $sCookieName, string $sCookieValue, int $iCookieExpire = 0)
		{
			self::add($sCookieName, $sCookieValue, $iCookieExpire);
		}

		public static function toTable(array|int $iLabelWidth = 200)
		{
			$sHtml = '<table border="1" cellpadding="10" cellspacing="0" width="100%">';
			$sHtml .= '<tbody>';
			
			foreach($_COOKIE as $k => $v)
			{
				$sHtml .= '<tr><td align="left" valign="top" width="' . $iLabelWidth . '">' . clsString::escapeHtml($k) . '</td><td>' . clsString::escapeHtml($v) . '</td></tr>';
			}

			$sHtml .= '</tbody>';
			$sHtml .= '</table>';

			return $sHtml;
		}
	}
