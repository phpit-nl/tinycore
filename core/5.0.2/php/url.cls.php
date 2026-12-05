<?php

	class clsUrl
	{
		protected static $bInitUrls = true;
		protected static $aMetaUrls = [];
		protected static $aRealUrls = [];

		public static function addLanguage(string $sUrl, string|false $sLanguageCode = false)
		{
			if($sLanguageCode === false)
			{
				$sLanguageCode = clsLanguage::getCode(true);
			}

			if(strpos($sUrl, '?') === false)
			{
				return $sUrl . '?core[language]=' . $sLanguageCode;
			}
			else
			{
				return $sUrl . '&core[language]=' . $sLanguageCode;
			}

			return $sUrl;
		}

		public static function addRedirect(string $sUrl, ?string $sFormName = null)
		{
			if($sRedirectUrl = clsUrl::getRedirect(null, $sFormName))
			{
				if((strpos($sUrl, '&core[redirect]=') === false) && (strpos($sUrl, '?core[redirect]=') === false))
				{
					$sUrl = clsUrl::setParam($sUrl, 'core[redirect]', $sRedirectUrl);
				}
			}

			return $sUrl;
		}

		public static function addTimestamp(string $sUrl, bool $bAdd = true, bool $bAddDaily = false)
		{
			if($bAdd)
			{
				$iTime = ((defined('TIMESTAMP_NOW') && TIMESTAMP_NOW) ? TIMESTAMP_NOW : time());

				if(strpos($sUrl, '?') === false)
				{
					return $sUrl . '?t=' . $iTime;
				}
				else
				{
					return $sUrl . '&t=' . $iTime;
				}
			}
			elseif($bAddDaily)
			{
				$iTime = date('Ymd', ((defined('TIMESTAMP_NOW') && TIMESTAMP_NOW) ? TIMESTAMP_NOW : time()));

				if(strpos($sUrl, '?') === false)
				{
					return $sUrl . '?t=' . $iTime;
				}
				else
				{
					return $sUrl . '&t=' . $iTime;
				}
			}

			return $sUrl;
		}

		public static function decode(string $sUrl)
		{
			return urldecode(str_replace(array('%20', '%40'), array(' ', '@'), $sUrl));
		}

		public static function encode(string $sUrl)
		{
			return str_replace(array('+', '@'), array('%20', '%40'), urlencode($sUrl));
		}

		public static function fixGoogleMapsLink(string $sUrl)
		{
			if(strpos($sUrl, 'maps.google.') !== false)
			{
				$a = parse_url($sUrl);

				if(isset($a['query']))
				{
					$aQuery = clsHttpQuery::toArray($a['query']);

					if(!empty($aQuery['q']))
					{
						if(strpos(strtolower($aQuery['q']), 'nederland') === false)
						{
							$aQuery['q'] .= ' Nederland';
						}

						$sLanguageCode = clsHtmlBuilder::getLanguage();
						$sUrl = 'https://maps.google.' . ((strcasecmp($sLanguageCode, 'nl-nl') === 0) ? 'nl' : 'com') . '/maps?q=' . clsUrl::encode($aQuery['q']) . '&iwloc=near&z=15&output=embed';
					}
				}
			}

			return $sUrl;
		}

		public static function fixInputLink(string $sUrl)
		{
			// Remove \, ./ and ../
			$sUrl = str_replace('\\', '', $sUrl);

			while(strpos($sUrl, './') !== false)
			{
				$sUrl = str_replace('./', '/', $sUrl);
			}

			// Validate protocol
			$aProtocols = array('http://', 'https://', 'ftp://', 'ftps://', '#', 'javascript:', 'mailto:', 'callto:', 'skype:');
			$bMatchFound = false;

			foreach($aProtocols as $sProtocol)
			{
				if(strcasecmp(substr($sUrl, 0, strlen($sProtocol)), $sProtocol) === 0)
				{
					$bMatchFound = true;
					break;
				}
			}

			if($bMatchFound === false)
			{
				if(strcasecmp(substr($sUrl, 0, 1), '/') === 0)
				{
					$sUrl = ROOT_URL . $sUrl;
				}
				else
				{
					$a = explode('/', $sUrl);
					$b = explode('.', $a[0]);

					if(sizeof($b) > 2)
					{
						$sUrl = 'http://' . $sUrl;
					}
					else
					{
						$sUrl = 'http://www.' . $sUrl;
					}
				}
			}

			return $sUrl;
		}

		public static function fixVimeoLink(string $sUrl)
		{
			if(strpos($sUrl, 'vimeo.') !== false)
			{
				$iVideoId = 0;

				$sSearch1 = 'vimeo.com/video/';
				$sSearch2 = 'vimeo.com/';

				if($iPos = strpos($sUrl, $sSearch1))
				{
					$iVideoId = intval(substr($sUrl, $iPos + strlen($sSearch1)));
				}
				elseif($iPos = strpos($sUrl, $sSearch2))
				{
					$iVideoId = intval(substr($sUrl, $iPos + strlen($sSearch2)));
				}

				if(!empty($iVideoId))
				{
					$sUrl = 'https://player.vimeo.com/video/' . $iVideoId;
				}
			}

			return $sUrl;
		}

		public static function fixYoutubeLink(string $sUrl, bool $bForceEmbed = false)
		{
			$a = parse_url($sUrl);
			$q = [];

			if(empty($a['host']))
			{
				return $sUrl;
			}

			if(isset($a['query']))
			{
				parse_str($a['query'], $q);
			}

			if(strpos($a['host'], 'youtu') !== false)
			{
				$bProfileUrl = false;

				if($bForceEmbed || strpos($sUrl, '/embed/') > 0)
				{
					$s = 'https://www.youtube.com/embed/';
				}
				elseif(strpos($sUrl, '/user/') > 0)
				{
					$s = 'https://www.youtube.com/user/';
					$bProfileUrl = true;
				}
				else
				{
					$s = 'https://www.youtube.com/v/';
				}

				if(isset($q['v']))
				{
					$s .= $q['v'];
				}
				elseif(!empty($a['path']))
				{
					$p = explode('/', $a['path']);
					$_p = array_pop($p);
					$s .= $_p;
				}
				else
				{
					return $sUrl;
				}

				if($bProfileUrl)
				{

				}
				else
				{
					$s .= '?rel=0&wmode=transparent&fs=1&hl=nl_nl';
				}

				return $s;
			}

			return $sUrl;
		}

		public static function format(array|string|null $sUrl, $xParams = [])
		{
			$sFormattedUrl = '';

			if(empty($sUrl))
			{
				$sFormattedUrl = ROOT_URL;
			}
			elseif(is_array($sUrl))
			{
				$sFormattedUrl = ROOT_URL . '?' . clsHttpQuery::toString($sUrl);
			}
			elseif(clsString::startsWith($sUrl, '/'))
			{
				$sFormattedUrl = ROOT_URL . $sUrl;
			}
			elseif(clsString::startsWith($sUrl, '?'))
			{
				$sFormattedUrl = ROOT_URL . $sUrl;
			}
			elseif(clsString::startsWith($sUrl, 'http://'))
			{
				$sFormattedUrl = $sUrl;
			}
			elseif(clsString::startsWith($sUrl, 'https://'))
			{
				$sFormattedUrl = $sUrl;
			}
			elseif(clsSyntax::isSlug($sUrl))
			{
				$sFormattedUrl = ROOT_URL . '/' . $sUrl;
			}
			else
			{
				$sFormattedUrl = $sUrl;
			}

			if($xParams)
			{
				if(is_array($xParams))
				{
					$sFormattedUrl .= (strpos($sFormattedUrl, '?') ? '&' : '?') . clsHttpQuery::toString($xParams);
				}
				elseif(is_string($xParams))
				{
					$sFormattedUrl .= (strpos($sFormattedUrl, '?') ? '&' : '?') . $xParams;
				}
			}

			return $sFormattedUrl;
		}

		public static function getAbsolutePath(?string $sUrl)
		{
			if(empty($sUrl))
			{
				return false;
			}

			$sPath = '';


			// Detect ?
			$iOffset = strpos($sUrl, '?');

			if($iOffset !== false)
			{
				$sUrl = substr($sUrl, 0, $iOffset);
			}


			// Detect #
			$iOffset = strpos($sUrl, '#');

			if($iOffset !== false)
			{
				$sUrl = substr($sUrl, 0, $iOffset);
			}


			// Detect /data/, /image/, /temp/ or /templates/ folder
			$iDataOffset = strpos($sUrl, '/data/');
			$iTempOffset = strpos($sUrl, '/temp/');
			$iTemplatesOffset = strpos($sUrl, '/templates/');

			if($iDataOffset !== false)
			{
				$aPath = explode('/', substr($sUrl, $iDataOffset + 6));
				clsDebug::debug('Found relative path: ' . substr($sUrl, $iDataOffset), __FILE__, __LINE__);

				// Capture hashed files /data/folder/hash/file.extension
				// Should be: /data/folder/file.hash.extension
				if((sizeof($aPath) == 3) && preg_match('/^([a-zA-Z0-9\-]+)$/i', $aPath[1]))
				{
					$sRelativePath = '/data/' . $aPath[0] . '/' . clsFile::getName($aPath[2], true) . '.' . $aPath[1] . '.' . clsFile::getExtension($aPath[2]);
				}
				else
				{
					$sRelativePath = '/data/' . substr($sUrl, $iDataOffset + 6);
				}

				if(ROOT_PATH && is_file(ROOT_PATH . $sRelativePath))
				{
					$sPath = ROOT_PATH . $sRelativePath;
				}
				elseif(defined('APPLICATION_PATH') && APPLICATION_PATH && is_file(APPLICATION_PATH . $sRelativePath))
				{
					$sPath = APPLICATION_PATH . $sRelativePath;
				}
				elseif(defined('CORE_PATH') && CORE_PATH && is_file(CORE_PATH . $sRelativePath))
				{
					$sPath = CORE_PATH . $sRelativePath;
				}
				else
				{
					$sPath = ROOT_PATH . $sRelativePath;
				}
			}
			elseif($iTempOffset !== false)
			{
				$sTemp = (defined('TEMP_PATH') ? TEMP_PATH : ROOT_PATH . '/temp');
				$sPath = $sTemp . '/' . substr($sUrl, $iTempOffset + 6);
			}
			elseif($iTemplatesOffset !== false)
			{
				// Local file or Core file?
				$sLocalPath = LOCAL_PATH . substr($sUrl, $iTemplatesOffset);
				$sLocalPathPHP = $sLocalPath . '.php';

				$sApplicationPath = null;
				$sApplicationPathPHP = null;

				if(defined('APPLICATION_PATH') && APPLICATION_PATH)
				{
					$sApplicationPath = APPLICATION_PATH . substr($sUrl, $iTemplatesOffset);
					$sApplicationPathPHP = $sLocalPath . '.php';
				}

				$sCorePath = CORE_PATH . substr($sUrl, $iTemplatesOffset);
				$sCorePathPHP = $sCorePath . '.php';

				if(is_file($sLocalPath))
				{
					$sPath = $sLocalPath;
				}
				elseif(is_file($sLocalPathPHP))
				{
					$sPath = $sLocalPathPHP;
				}
				elseif(defined('APPLICATION_PATH') && APPLICATION_PATH && is_file($sApplicationPath))
				{
					$sPath = $sApplicationPath;
				}
				elseif(defined('APPLICATION_PATH') && APPLICATION_PATH && is_file($sApplicationPathPHP))
				{
					$sPath = $sApplicationPathPHP;
				}
				elseif(is_file($sCorePath))
				{
					$sPath = $sCorePath;
				}
				elseif(is_file($sCorePathPHP))
				{
					$sPath = $sCorePathPHP;
				}
				else
				{
					$sPath = $sLocalPath;
				}
			}
			elseif(defined('STATIC_URL') && clsString::startsWith($sUrl, STATIC_URL))
			{
				$sTemp = substr($sUrl, strlen(STATIC_URL));
				clsDebug::debug('Found relative path: ' . $sTemp, __FILE__, __LINE__);

				if(is_file(ROOT_PATH . $sTemp))
				{
					$sPath = ROOT_PATH . $sTemp;
				}
				elseif(is_file(LOCAL_PATH . $sTemp))
				{
					$sPath = LOCAL_PATH . $sTemp;
				}
				elseif(is_file(CORE_PATH . $sTemp))
				{
					$sPath = CORE_PATH . $sTemp;
				}
				elseif(is_file(ROOT_PATH . $sTemp . '.php'))
				{
					$sPath = ROOT_PATH . $sTemp . '.php';
				}
				elseif(is_file(LOCAL_PATH . $sTemp . '.php'))
				{
					$sPath = LOCAL_PATH . $sTemp . '.php';
				}
				elseif(is_file(CORE_PATH . $sTemp . '.php'))
				{
					$sPath = CORE_PATH . $sTemp . '.php';
				}
			}
			elseif(defined('ROOT_URL') && clsString::startsWith($sUrl, ROOT_URL))
			{
				$sTemp = substr($sUrl, strlen(ROOT_URL));
				clsDebug::debug('Found relative path: ' . $sTemp, __FILE__, __LINE__);

				if(is_file(ROOT_PATH . $sTemp))
				{
					$sPath = ROOT_PATH . $sTemp;
				}
				elseif(is_file(LOCAL_PATH . $sTemp))
				{
					$sPath = LOCAL_PATH . $sTemp;
				}
				elseif(defined('APPLICATION_PATH') && APPLICATION_PATH && is_file(APPLICATION_PATH . $sTemp))
				{
					$sPath = APPLICATION_PATH . $sTemp;
				}
				elseif(is_file(CORE_PATH . $sTemp))
				{
					$sPath = CORE_PATH . $sTemp;
				}
				elseif(is_file(ROOT_PATH . $sTemp . '.php'))
				{
					$sPath = ROOT_PATH . $sTemp . '.php';
				}
				elseif(is_file(LOCAL_PATH . $sTemp . '.php'))
				{
					$sPath = LOCAL_PATH . $sTemp . '.php';
				}
				elseif(defined('APPLICATION_PATH') && APPLICATION_PATH && is_file(APPLICATION_PATH . $sTemp . '.php'))
				{
					$sPath = APPLICATION_PATH . $sTemp . '.php';
				}
				elseif(is_file(CORE_PATH . $sTemp . '.php'))
				{
					$sPath = CORE_PATH . $sTemp . '.php';
				}
			}

			clsDebug::debug('Found absolute path: ' . $sPath, __FILE__, __LINE__);

			// Validate file or dir
			if($sPath && file_exists($sPath))
			{
				clsDebug::debug('Path is valid!', __FILE__, __LINE__);
				return $sPath;
			}

			clsDebug::debug('Path is invalid!', __FILE__, __LINE__);
			return false;
		}

		public static function getAnchor(string $sUrl, string $sLabel, string|false $sTitle = false, string|false $sClass = false)
		{
			$sIcon = '';
			$sHref = '';
			$sOnclick = '';
			$sRel = '';
			$sTarget = '';

			// Check for FontAwesome icon
			if(preg_match('/^(fab|s)([0-9]+)[=]["]([^"]+)["]/', trim($sLabel)))
			{
				$sIcon = trim($sLabel);
				$sLabel = '';
			}

			if(clsString::startsWith($sUrl, ROOT_URL))
			{
				$sHref = $sUrl;
			}
			elseif(clsString::startsWith($sUrl, '../'))
			{
				$sHref = ROOT_URL . substr($sUrl, 2);
			}
			elseif(clsString::startsWith($sUrl, '/'))
			{
				$sHref = ROOT_URL . $sUrl;
			}
			elseif(clsString::startsWith($sUrl, '#'))
			{
				$sHref = $sUrl;
			}
			elseif(clsString::startsWith($sUrl, 'javascript:'))
			{
				$sHref = '#false';
				$sOnclick = $sUrl;
			}
			else // Treat as external link/URL
			{
				$sHref = $sUrl;
				$sRel = 'nofollow noopener noreferrer';
				$sTarget = '_blank';
			}

			return '<a' . ($sClass ? ' class="' . $sClass . '"' : '') . ($sIcon ? ' ' . $sIcon : '') . ' href="' . clsString::escapeHtml($sHref) . '"' . ($sOnclick ? ' onclick="' . clsString::escapeHtml($sOnclick) . '"' : '') . ($sRel ? ' rel="' . clsString::escapeHtml($sRel) . '"' : '') . ($sTarget ? ' target="' . $sTarget . '"' : '') . ($sTitle ? ' title="' . clsString::escapeHtml($sTitle) . '"' : '') . '>' . ($sLabel ? clsString::escapeHtml($sLabel) : '') . '</a>';
		}

		public static function getBasePath(string $sUrl, bool $bLeadingSlash = true)
		{
			$aUrl = parse_url($sUrl);
			$sBasePath = clsString::setLeftSlash(empty($aUrl['path']) ? '' : $aUrl['path'], $bLeadingSlash);

			$iOffset = strpos($sBasePath, '?');

			if($iOffset !== false)
			{
				$sBasePath = substr($sBasePath, 0, $iOffset);
			}

			$iOffset = strpos($sBasePath, '#');

			if($iOffset !== false)
			{
				$sBasePath = substr($sBasePath, 0, $iOffset);
			}

			return $sBasePath;
		}

		public static function getBaseUrl(string $sUrl)
		{
			$aUrl = parse_url($sUrl);

			$sBaseUrl = (empty($aUrl['scheme']) ? 'http' : $aUrl['scheme']) . '://' . $aUrl['host'];

			if(!empty($aUrl['port']))
			{
				$sBaseUrl .= ':' . $aUrl['port'];
			}

			return $sBaseUrl;
		}

		public static function getDomain(string $sUrl, string $sDefault = '')
		{
			$aUrl = parse_url($sUrl);

			if(isset($aUrl['host']))
			{
				$aHost = explode('.', strtolower($aUrl['host']));

				$sTld = array_pop($aHost); // Find tld
				$sDomain = array_pop($aHost); // Find domain

				return $sDomain;
			}

			return $sDefault;
		}

		public static function getDomainAndTld(string $sUrl, string $sDefault = '')
		{
			$aUrl = parse_url($sUrl);

			if(isset($aUrl['host']))
			{
				$aHost = explode('.', strtolower($aUrl['host']));

				$sTld = array_pop($aHost); // Find tld
				$sDomain = array_pop($aHost); // Find domain

				if($sTld == 'localhost')
				{
					return $sTld;
				}
				else
				{
					return $sDomain . '.' . $sTld;
				}
			}

			return $sDefault;
		}

		public static function getExtension(string $sUrl, bool $bStrict = false)
		{
			if(strpos($sUrl, '://') === false)
			{
				$aHost = explode('.', $sUrl);
			}
			else
			{
				$sHost = static::getHost($sUrl, '', true);
				$aHost = explode('.', $sHost);
			}

			if(sizeof($aHost) > 1)
			{
				$sExtension = array_pop($aHost); // Fetch TLD
				array_shift($aHost); // Remove domainname

				if(!$bStrict && $aHost) // Add extra subTLDs
				{
					$aHost = array_reverse($aHost);

					foreach($aHost as $v)
					{
						if(in_array($v, ['co', 'com', 'gov', 'net', 'org']))
						{
							$sExtension = $v . '.' . $sExtension;
						}
						else
						{
							break;
						}
					}
				}

				return $sExtension;
			}

			return null;
		}

		public static function getHost(string $sUrl, string $sDefault = '', bool $bRemoveWWW = false)
		{
			$aUrl = parse_url($sUrl);

			if(isset($aUrl['host']))
			{
				$sHost = strtolower($aUrl['host']);

				if($bRemoveWWW && clsString::startsWith($sHost, 'www.'))
				{
					$sHost = substr($sHost, 4);
				}

				return $sHost;
			}

			return $sDefault;
		}

		public static function getIp(string $sUrl)
		{
			if(clsSyntax::isUrl($sUrl))
			{
				$aUrl = parse_url($sUrl);

				if(!empty($aUrl['host']))
				{
					$sIp = @gethostbyname($aUrl['host']);

					if(clsSyntax::isIp($sIp))
					{
						return $sIp;
					}
				}
			}

			return null;
		}

		public static function getLanguage(string $sUrl)
		{
			if($iOffset = strpos($sUrl, 'core[language]='))
			{
				if($sLanguage = substr($sUrl, $iOffset + 15, 5))
				{
					if(preg_match('/^([a-z][a-z]\-[a-z][a-z])$/', $sLanguage))
					{
						return $sLanguage;
					}
				}
			}

			if(clsString::startsWith($sUrl, ROOT_URL))
			{
				$sUrl = substr($sUrl, strlen(ROOT_URL));
			}

			if($aUrl = explode('/', trim($sUrl, '/')))
			{
				if(preg_match('/^([a-z][a-z]\-[a-z][a-z])$/', $aUrl[0]))
				{
					return $aUrl[0];
				}
				elseif(preg_match('/^([a-zA-Z0-9\-]+)$/', $aUrl[0]))
				{
					return $aUrl[0];
				}
			}

			return null;
		}

		public static function getLocalPath()
		{
			if(defined('LOCAL_PATH'))
			{
				return LOCAL_PATH;
			}

			clsDebug::quit('LOCAL_PATH is not defined.', __FILE__, __LINE__);
		}

		public static function getParam(string $sUrl, string $sParamName)
		{
			return clsHttpQuery::getValue($sUrl, $sParamName);
		}

		public static function getParams(string $sUrl)
		{
			$aParams = [];

			$iOffset = clsString::getOffset($sUrl, '?');

			if($iOffset !== false)
			{
				@parse_str(clsString::getSubstring($sUrl, $iOffset + 1), $aParams);
			}

			return $aParams;
		}

		public static function getPath(string $sUrl, bool $bLeadingSlash = true)
		{
			$aUrl = parse_url($sUrl);

			if(!empty($aUrl['path']))
			{
				return $aUrl['path'];
			}

			return ($bLeadingSlash ? '/' : '');
		}

		public static function getRedirect(?string $sFallbackUrl = null, ?string $sFormName = null)
		{
			if($sFormName && clsPost::isForm($sFormName))
			{
				if($sUrl = clsPost::getText('_redirect_url'))
				{
					return $sUrl;
				}
			}

			if($sUrl = clsGet::getText(['core', 'redirect']))
			{
				return $sUrl;
			}

			return $sFallbackUrl;
		}

		public static function getReferer(?string $sFallbackUrl = null)
		{
			if(empty($_SERVER['HTTP_REFERER']) || ($_SERVER['HTTP_REFERER'] == SELF_URL))
			{
				return $sFallbackUrl;
			}

			return $_SERVER['HTTP_REFERER'];
		}

		public static function getRootPath()
		{
			if(defined('ROOT_PATH'))
			{
				return ROOT_PATH;
			}

			clsDebug::quit('ROOT_PATH is not defined.', __FILE__, __LINE__);
		}

		public static function getRootUrl()
		{
			if(defined('ROOT_URL'))
			{
				return ROOT_URL;
			}

			clsDebug::quit('ROOT_URL is not defined.', __FILE__, __LINE__);
		}

		public static function getScheme(string $sUrl, string|false $sDefault = false)
		{
			if($sUrl && ($iPos = strpos($sUrl, '://')))
			{
				return substr($sUrl, 0, $iPos);
			}
			elseif($sDefault)
			{
				return $sDefault;
			}
			elseif(isset($_SERVER['HTTPS']) && (strcasecmp($_SERVER['HTTPS'], 'on') === 0))
			{
				return 'https';
			}
			else
			{
				return 'http';
			}
		}

		public static function getSelfPath()
		{
			if(defined('SELF_PATH'))
			{
				return SELF_PATH;
			}

			$sPath = substr(self::getSelfUrl(), strlen(ROOT_URL));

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

			$sPath = clsString::toSlug($sPath);

			define('SELF_PATH', $sPath);
			return $sPath;
		}

		public static function getSelfUrl()
		{
			if(defined('SELF_URL'))
			{
				return SELF_URL;
			}

			// Try to autodetect SELF_URL
			$sSelfUrl = '';

			if(!empty($_SERVER['HTTPS']) && (strcasecmp($_SERVER['HTTPS'], 'ON') === 0))
			{
				$sSelfUrl .= 'https://';
			}
			else
			{
				$sSelfUrl .= 'http://';
			}

			if(!empty($_SERVER['HTTP_HOST']))
			{
				$sSelfUrl .= $_SERVER['HTTP_HOST'];
			}
			else
			{
				$sHost = $_SERVER['HTTP_HOST'];

				if(strcasecmp(substr($sHost, 0, 9), 'localhost') !== 0)
				{
					$aHost = explode('.', $sHost);

					if(sizeof($aHost) < 3)
					{
						$sHost = 'www.' . $sHost;
					}
					else
					{
						$sHost = str_replace('static.', 'www.', $sHost);
					}
				}

				$sSelfUrl .= $sHost;
			}

			if(isset($_SERVER['REQUEST_URI']))
			{
				if(empty($_SERVER['REQUEST_URI']) == false)
				{
					$sSelfUrl .= $_SERVER['REQUEST_URI'];
				}
			}
			elseif(isset($_SERVER['HTTP_X_REWRITE_URL']))
			{
				if(empty($_SERVER['HTTP_X_REWRITE_URL']) == false)
				{
					$sSelfUrl .= $_SERVER['HTTP_X_REWRITE_URL'];
				}
			}

			// Escape params in $_GET when required
			if(($iOffset = strpos($sSelfUrl, '?')) !== false)
			{
				$sPath = substr($sSelfUrl, 0, $iOffset);
				$sParams = substr($sSelfUrl, $iOffset + 1);

				$sParams = str_replace(array(':', '/', '\\', '?'), array('%3A', '%2F', '%5C', '%3F'), $sParams);
				$sSelfUrl = $sPath . '?' . $sParams;
			}

			if($bDefineConstant && !defined('SELF_URL'))
			{
				define('SELF_URL', $sSelfUrl);
			}

			return $sSelfUrl;
		}

		public static function getSubdomain(string $sUrl, string $sDefault = '')
		{
			$aUrl = parse_url($sUrl);

			if(isset($aUrl['host']))
			{
				$aHost = explode('.', strtolower($aUrl['host']));

				$sTld = array_pop($aHost); // Find tld
				$sDomain = array_pop($aHost); // Find domain

				if(sizeof($aHost) > 0)
				{
					return implode('.', $aHost);
				}
			}

			return $sDefault;
		}

		public static function getTempPath()
		{
			if(defined('TEMP_PATH'))
			{
				return TEMP_PATH;
			}

			clsDebug::quit('TEMP_PATH is not defined.', __FILE__, __LINE__);
		}

		public static function getTld(string $sUrl, string $sDefault = 'nl')
		{
			$aUrl = parse_url($sUrl);

			if(isset($aUrl['host']))
			{
				$aHost = explode('.', strtolower($aUrl['host']));

				$sTld = array_pop($aHost); // Find tld

				if($sTld != 'localhost')
				{
					return $sTld;
				}
			}

			return $sDefault;
		}

		public static function getViewPath(string $sUrl, bool $bUseDefault = false)
		{
			// Strip ROOT_URL
			if(clsString::startsWith($sUrl, ROOT_URL))
			{
				$sUrl = substr($sUrl, strlen(ROOT_URL));
			}
			elseif(strpos($sUrl, '://') !== false)
			{
				return false;
			}

			// Strip ?query=
			if($iOffset = strpos($sUrl, '?'))
			{
				$sUrl = substr($sUrl, 0, $iOffset);
			}

			$sViewName = clsString::toSlug($sUrl);
			$sViewPath = clsFile::getAbsolutePath('/views/' . $sViewName . '.php', true);
			
			// See if view has a custom controller
			$aViewName = explode('-', $sViewName);

			if(!$sViewPath)
			{
				$sViewPath = clsFile::getAbsolutePath('/views/' . $aViewName[0] . '/index.php', true);

				if(!$sViewPath)
				{
					if($bUseDefault)
					{
						$_GET['core']['view'] = implode('-', $aViewName);
						return $sViewPath = clsFile::getAbsolutePath('/views/default/index.php', true);
					}

					return false;
				}
			}

			return $sViewPath;
		}

		public static function isBackend(string $sUrl = SELF_URL, string $sFolder = 'admin')
		{
			if(strpos($sUrl, ROOT_URL . '/' . $sFolder . '/') === 0)
			{
				return true;
			}
			elseif(strpos($sUrl, ROOT_URL . '/' . $sFolder . '-') === 0)
			{
				return true;
			}
			elseif(strpos($sUrl, '/' . $sFolder . '/') === 0)
			{
				return true;
			}
			elseif(strpos($sUrl, '/' . $sFolder . '-') === 0)
			{
				return true;
			}
			elseif(strpos($sUrl, '?core[view]=' . $sFolder . '-') > 0)
			{
				return true;
			}
			elseif(strpos($sUrl, '&core[view]=' . $sFolder . '-') > 0)
			{
				return true;
			}

			return false;
		}

		public static function isHost(string $sUrl, string $sHost)
		{
			if(strpos($sUrl, '://') === false)
			{
				$sUrl = 'https://' . $sUrl;
			}

			if(strpos($sHost, '://') === false)
			{
				$sHost = 'https://' . $sHost;
			}

			return (strcasecmp(self::getHost($sUrl, '', true), self::getHost($sHost, '', true)) === 0);
		}

		public static function isFile(string $sUrl)
		{
			$sFilePath = self::getAbsolutePath($sUrl);
			return !empty($sFilePath);
		}

		public static function isHttp(string $sUrl)
		{
			return (strcasecmp('http://', substr($sUrl, 0, 7)) === 0);
		}

		public static function isHttps(string $sUrl)
		{
			return (strcasecmp('https://', substr($sUrl, 0, 8)) === 0);
		}

		public static function isLocalhost(string $sUrl)
		{
			return strpos($sUrl, '://localhost') !== false;
		}

		public static function isScript(string $sUrl)
		{
			if(defined('ROOT_URL') && clsString::startsWith($sUrl, ROOT_URL . '/api/'))
			{
				return true;
			}

			$aUrl = explode('?', $sUrl);
			$aFile = explode('.', $aUrl[0]);

			if(sizeof($aFile) > 1)
			{
				$sFileExtension = array_pop($aFile);

				if(preg_match('/^[a-z]{2,10}$/', $sFileExtension))
				{
					return in_array($sFileExtension, ['css', 'csv', 'js', 'json', 'pdf', 'xls', 'xlsx']);
				}
			}

			return false;
		}

		public static function isTargetBlank(string $sUrl)
		{
			if(defined('ROOT_URL'))
			{
				$sUrl = clsString::toLowercase($sUrl);

				if(clsString::startsWith($sUrl, ROOT_URL))
				{
					return false;
				}
				elseif(clsString::hasOffset($sUrl, '://'))
				{
					return true;
				}
				elseif(clsString::startsWith($sUrl, '#'))
				{
					return false;
				}
				elseif(clsString::startsWith($sUrl, '?'))
				{
					return false;
				}
				elseif(clsString::startsWith($sUrl, 'callto:'))
				{
					return false;
				}
				elseif(clsString::startsWith($sUrl, 'javascript:'))
				{
					return false;
				}
				elseif(clsString::startsWith($sUrl, 'mailto:'))
				{
					return false;
				}
				elseif(clsString::startsWith($sUrl, 'skype:'))
				{
					return false;
				}
				elseif(clsString::startsWith($sUrl, 'tel:'))
				{
					return false;
				}

				return true;
			}

			return false;
		}

		public static function redirect(string $sUrl, bool $bPermanentRedirect = false)
		{
			if(headers_sent() || ob_get_length())
			{
				echo '<p>Please continue at <a href="' . clsString::escapeHtml($sUrl) . '">' . clsString::escapeHtml($sUrl) . '</a></p>';
			}
			elseif($bPermanentRedirect)
			{
				header('HTTP/1.1 301 Moved Permanently');
				header('Location: ' . $sUrl);
			}
			else
			{
				header('Location: ' . $sUrl);
			}

			exit;
		}

		public static function removeParam(string $sUrl, string $sParamName)
		{
			return clsHttpQuery::removeKey($sUrl, $sParamName);
		}

		public static function removeScheme(string|false|null $sUrl = false, string|false $sDefault = false)
		{
			if(!empty($sUrl) && is_string($sUrl))
			{
				$sSearch = '://';
				$iOffset = strpos($sUrl, $sSearch);

				if($iOffset !== false)
				{
					return substr($sUrl, $iOffset + strlen($sSearch));
				}
			}

			if($sDefault)
			{
				return $sDefault;
			}

			return $sUrl;
		}

		public static function setParam(string $sUrl, string $sParamName, string $sParamValue)
		{
			return clsHttpQuery::setKey($sUrl, $sParamName, $sParamValue);
		}

		public static function setParams(string $sUrl, array $aParams = [])
		{
			return clsHttpQuery::setKeys($sUrl, $aParams);
		}

		public static function toHttp(string $sUrl)
		{
			if($iOffset = strpos($sUrl, '://'))
			{
				return 'http' . substr($sUrl, $iOffset);
			}

			return $sUrl;
		}

		public static function toHttps(string $sUrl)
		{
			if($iOffset = strpos($sUrl, '://'))
			{
				return 'https' . substr($sUrl, $iOffset);
			}

			return $sUrl;
		}
	}
