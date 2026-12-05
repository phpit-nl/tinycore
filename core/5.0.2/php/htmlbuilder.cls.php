<?php

	/*
		Buffer to manage & structure the HTML output
	*/

	class clsHtmlBuilder
	{
		private static $LANGUAGE_CODE = 'en-us';

		private $sTitle = '';
		private $sDescription = '';
		private $sKeywords = '';
		private $sRobots = '';

		private $aAlternateUrls = [];
		private $sCharset = 'UTF-8';
		private $sLanguageCode = 'en-us';
		private $aMetas = [];
		private $aTags = [];
		private $sTagManagerCode = '';
		private $aTagManagerConsent = []; //['ad_storage' => 'denied', 'analytics_storage' => 'denied', 'functionality_storage' => 'denied', 'personalization_storage' => 'denied', 'security_storage' => 'denied'];/* or 'granted' values*/
		// https://developers.google.com/tag-platform/devguides/privacy#consent_mode_terminology

		private $sCanonicalUrl = '';
		private $sFaviconUrl = '/favicon.ico';
		private $aIconUrls = [];
		private $sNextUrl = '';
		private $sPreviousUrl = '';

		private $aHeadCssCodeBeforeFiles = [];
		private $aHeadCssFiles = [];
		private $aHeadCssCodeAfterFiles = [];

		private $aHeadJsCodeBeforeFiles = [];
		private $aHeadJsFiles = [];
		private $aHeadJsCodeAfterFiles = [];
		private $aHeadModuleFiles = [];

		private $aBodyJsCodeBeforeFiles = [];
		private $aBodyJsFiles = [];
		private $aBodyJsCodeAfterFiles = [];
		private $sBodyJsAlert = [];
		private $aBodyJsOnready = [];
		private $aBodyModuleFiles = [];
		private $aBodyStructuredData = [];

		private $aBodyAttributes = [];
		private $aBodyClasses = [];
		private $aBodyComments = [];
		private $aBodyHtml = [];

		private $sOpenGraphTitle = '';
		private $sOpenGraphDescription = '';
		private $sOpenGraphImage = '';
		private $sOpenGraphUrl = '';
		private $sOpenGraphType = 'website';
		private $sOpenGraphLocale = ''; // nl_NL

		private $bSelect2 = false; // Select2 added to output
		private $bTinyMCE = false; // TinyMCE added to output

		private $aSettings = [];

		public function __construct(array|bool|null $aThemeLibraries = false)
		{
			$this->sLanguageCode = clsHtmlBuilder::getLanguage();

			// Add default libraries
			if(!empty($aThemeLibraries))
			{
				$this->addLibraries(is_bool($aThemeLibraries) ? array('jquery', 'jqueryui', 'fontawesome', 'default') : $aThemeLibraries);
			}
		}

		// Load HTML output
		public function toHtml()
		{
			$iDebugMode = (defined('DEBUG_MODE') ? DEBUG_MODE : 0);

			// Add default body classes
			$this->addBodyClass('hardware-' . clsBrowser::getHardware());

			// Create HTML output
			$sHtml = '<!DOCTYPE html>' . CRLF . '<html' . ($this->sLanguageCode ? ' lang="' . strtolower(substr($this->sLanguageCode, 0, 2)) . '"' : '') . '>' . CRLF . TAB . '<head>' . CRLF . CRLF . TAB . TAB . '<title>' . clsString::escapeHtml($this->sTitle) . '</title>' . CRLF;

			if(!empty($this->sDescription))
			{
				$sHtml .= CRLF . TAB . TAB . '<meta name="description" content="' . clsString::escapeHtml($this->sDescription, false) . '">';
			}

			if(!empty($this->sKeywords))
			{
				$sHtml .= CRLF . TAB . TAB . '<meta name="keywords" content="' . clsString::escapeHtml($this->sKeywords, false) . '">';
			}

			if(!empty($this->sRobots))
			{
				$sHtml .= CRLF . TAB . TAB . '<meta name="robots" content="' . clsString::escapeHtml($this->sRobots, false) . '">';
			}

			if(sizeof($this->aMetas) > 0)
			{
				for($i = 0; $i < sizeof($this->aMetas); $i++)
				{
					$sHtml .= CRLF . TAB . TAB . '<meta';

					foreach($this->aMetas[$i] as $key => $val)
					{
						$sHtml .= ' ' . clsString::escapeHtml($key) . '="' . clsString::escapeHtml($val, false) . '"';
					}

					$sHtml .= '>';
				}
			}

			$sHtml .= CRLF . TAB . TAB . '<meta name="viewport" content="width=device-width, initial-scale=1.0">';


			// Open Graph
			$sHtml .= CRLF;

			if($this->sOpenGraphTitle)
			{
				$sHtml .= CRLF . TAB . TAB . '<meta property="og:title" content="' . clsString::escapeHtml($this->sOpenGraphTitle) . '">';
			}
			elseif($this->sTitle)
			{
				$sHtml .= CRLF . TAB . TAB . '<meta property="og:title" content="' . clsString::escapeHtml($this->sTitle) . '">';
			}

			if($this->sOpenGraphDescription)
			{
				$sHtml .= CRLF . TAB . TAB . '<meta property="og:description" content="' . clsString::escapeHtml($this->sOpenGraphDescription) . '">';
			}
			else
			{
				$sDescription = '';

				for($i = 0; $i < sizeof($this->aMetas); $i++)
				{
					foreach($this->aMetas[$i] as $key => $val)
					{
						if(clsString::isEqual($key, 'description'))
						{
							$sDescription = $val;
							break;
						}
					}
				}

				if($sDescription)
				{
					$sHtml .= CRLF . TAB . TAB . '<meta property="og:description" content="' . clsString::escapeHtml($sDescription) . '">';
				}
			}

			if($this->sOpenGraphType)
			{
				$sHtml .= CRLF . TAB . TAB . '<meta property="og:type" content="' . clsString::escapeHtml($this->sOpenGraphType) . '">';
			}
			else
			{
				$sHtml .= CRLF . TAB . TAB . '<meta property="og:type" content="website">';
			}

			if($this->sOpenGraphImage)
			{
				$sHtml .= CRLF . TAB . TAB . '<meta property="og:image" content="' . clsString::escapeHtml($this->sOpenGraphImage, false) . '">';
			}

			if($this->sOpenGraphUrl)
			{
				$sHtml .= CRLF . TAB . TAB . '<meta property="og:url" content="' . clsString::escapeHtml($this->sOpenGraphUrl, false) . '">';
			}
			elseif($this->sCanonicalUrl)
			{
				$sHtml .= CRLF . TAB . TAB . '<meta property="og:url" content="' . clsString::escapeHtml($this->sCanonicalUrl, false) . '">';
			}
			elseif(defined('SELF_URL'))
			{
				$sHtml .= CRLF . TAB . TAB . '<meta property="og:url" content="' . clsString::escapeHtml(SELF_URL, false) . '">';
			}

			if($this->sOpenGraphLocale)
			{
				$sHtml .= CRLF . TAB . TAB . '<meta property="og:locale" content="' . clsString::escapeHtml($this->sOpenGraphLocale, false) . '">';
			}
			elseif($this->sLanguageCode)
			{
				if(strlen($this->sLanguageCode) < 5)
				{
					$sLanguageCode = strtolower(substr($this->sLanguageCode, 0, 2)) . '_' . strtoupper(substr($this->sLanguageCode, 0, 2));
				}
				else
				{
					$sLanguageCode = strtolower(substr($this->sLanguageCode, 0, 2)) . '_' . strtoupper(substr($this->sLanguageCode, 3, 2));
				}

				$sHtml .= CRLF . TAB . TAB . '<meta property="og:locale" content="' . clsString::escapeHtml($sLanguageCode, false) . '">';
			}
			else
			{
				$sHtml .= CRLF . TAB . TAB . '<meta property="og:locale" content="nl_NL">';
			}


			// Include favicon.ico
			if(clsSyntax::isUrl($this->sFaviconUrl) && clsUrl::isFile($this->sFaviconUrl))
			{
				$sHtml .= CRLF . CRLF . TAB . TAB . '<link rel="shortcut icon" href="' . clsString::escapeHtml(clsUrl::addTimestamp($this->sFaviconUrl, $iDebugMode, true), false) . '" type="image/x-icon">';
			}
			else
			{
				$this->sFaviconUrl = '/favicon.ico';

				if(defined('TEMPLATE_URL') && defined('TEMPLATE_PATH') && clsFile::isReadable(TEMPLATE_PATH . $this->sFaviconUrl))
				{
					$sHtml .= CRLF . CRLF . TAB . TAB . '<link rel="shortcut icon" href="' . clsString::escapeHtml(clsUrl::addTimestamp(TEMPLATE_URL . $this->sFaviconUrl, $iDebugMode, true), false) . '" type="image/x-icon">';
				}
				elseif(is_file(ROOT_PATH . $this->sFaviconUrl))
				{
					$sHtml .= CRLF . CRLF . TAB . TAB . '<link rel="shortcut icon" href="' . clsString::escapeHtml(clsUrl::addTimestamp(ROOT_URL . $this->sFaviconUrl, $iDebugMode, true), false) . '" type="image/x-icon">';
				}
			}

			foreach($this->aIconUrls as $iSize => $sIconUrl)
			{
				$sHtml .= CRLF . TAB . TAB . '<link rel="icon" href="' . clsString::escapeHtml($sIconUrl, false) . '" size="' . $iSize . 'x' . $iSize . '" type="image/' . clsFile::getExtension($sIconUrl) . '">';
			}

			if(!empty($this->sCanonicalUrl))
			{
				$sHtml .= CRLF . CRLF . TAB . TAB . '<link rel="canonical" href="' . clsString::escapeHtml($this->sCanonicalUrl, false) . '">' . CRLF;
			}
			elseif(defined('SELF_URL'))
			{
				if(!clsString::startsWith(SELF_URL, ROOT_URL . '/index.php')) // Optimized URL
				{
					$sCanonicalUrl = false;

					$iOffset = strpos(SELF_URL, '?');

					if($iOffset !== false)
					{
						$sCanonicalUrl = substr(SELF_URL, 0, $iOffset);
					}
					else
					{
						$iOffset = strpos(SELF_URL, '#');

						if($iOffset !== false)
						{
							$sCanonicalUrl = substr(SELF_URL, 0, $iOffset);
						}
					}

					if($sCanonicalUrl)
					{
						$sHtml .= CRLF . CRLF . TAB . TAB . '<link rel="canonical" href="' . clsString::escapeHtml($sCanonicalUrl, false) . '">' . CRLF;
					}
				}
			}

			if(!empty($this->sNextUrl))
			{
				$sHtml .= TAB . TAB . '<link rel="next" href="' . clsString::escapeHtml($this->sNextUrl, false) . '">' . CRLF;
			}

			if(!empty($this->sPreviousUrl))
			{
				$sHtml .= TAB . TAB . '<link rel="prev" href="' . clsString::escapeHtml($this->sPreviousUrl, false) . '">' . CRLF;
			}

			if($this->aAlternateUrls)
			{
				foreach($this->aAlternateUrls as $sLanguage => $sUrl)
				{
					$sHtml .= TAB . TAB . '<link rel="alternate" hreflang="' . clsString::escapeHtml($sLanguage, false) . '" href="' . clsString::escapeHtml($sUrl, false) . '">' . CRLF;
				}
			}

			// Include inline css
			if(sizeof($this->aHeadCssCodeBeforeFiles) > 0)
			{
				$sHtml .= CRLF . TAB . TAB . '<style type="text/css">' . CRLF . CRLF;

				for($i = 0; $i < sizeof($this->aHeadCssCodeBeforeFiles); $i++)
				{
					$sHtml .= $this->aHeadCssCodeBeforeFiles[$i] . CRLF;
				}

				$sHtml .= CRLF . TAB . TAB . '</style>' . CRLF;
			}

			// Include CSS files
			if(sizeof($this->aHeadCssFiles) > 0)
			{
				$sHtml .= CRLF;

				for($i = 0; $i < sizeof($this->aHeadCssFiles); $i++)
				{
					$sCssUrl = $this->aHeadCssFiles[$i]['href'];
					$bLocal = clsString::startsWith($sCssUrl, ROOT_URL);

					if($bLocal)
					{
						$sCssUrl = clsUrl::addLanguage($sCssUrl, $this->getLanguageCode());
						$sCssUrl = clsUrl::addTimestamp($sCssUrl, $iDebugMode, true);
					}

					$sHtml .= TAB . TAB . '<link href="' . clsString::escapeHtml($sCssUrl, false) . '"' . ($this->aHeadCssFiles[$i]['media'] ? ' media="' . clsString::escapeHtml($this->aHeadCssFiles[$i]['media']) . '"' : '') . ' rel="stylesheet" type="text/css">' . CRLF;
				}
			}

			// Include inline css
			if(sizeof($this->aHeadCssCodeAfterFiles) > 0)
			{
				$sHtml .= CRLF . TAB . TAB . '<style type="text/css">' . CRLF . CRLF;

				for($i = 0; $i < sizeof($this->aHeadCssCodeAfterFiles); $i++)
				{
					$sHtml .= $this->aHeadCssCodeAfterFiles[$i] . CRLF;
				}

				$sHtml .= CRLF . TAB . TAB . '</style>' . CRLF;
			}

			// Include inline javascript
			if(sizeof($this->aHeadJsCodeBeforeFiles))
			{
				$sHtml .= CRLF . TAB . TAB . '<script type="text/javascript">' . CRLF . CRLF;

				for($i = 0; $i < sizeof($this->aHeadJsCodeBeforeFiles); $i++)
				{
					$sHtml .= $this->aHeadJsCodeBeforeFiles[$i] . CRLF;
				}

				$sHtml .= CRLF . TAB . TAB . '</script>' . CRLF;
			}

			// Include JS files
			if(sizeof($this->aHeadJsFiles) > 0)
			{
				$sHtml .= CRLF;

				for($i = 0; $i < sizeof($this->aHeadJsFiles); $i++)
				{
					$sJavascriptUrl = $this->aHeadJsFiles[$i];
					$bLocal = clsString::startsWith($sJavascriptUrl, ROOT_URL);

					if($bLocal)
					{
						$sJavascriptUrl = clsUrl::addLanguage($sJavascriptUrl, $this->getLanguageCode());
						$sJavascriptUrl = clsUrl::addTimestamp($sJavascriptUrl, $iDebugMode, true);
					}

					$sHtml .= TAB . TAB . '<script src="' . clsString::escapeHtml($sJavascriptUrl, false) . '" type="text/javascript"></script>' . CRLF;
				}
			}

			// Include module files
			if(sizeof($this->aHeadModuleFiles) > 0)
			{
				$sHtml .= CRLF;

				for($i = 0; $i < sizeof($this->aHeadModuleFiles); $i++)
				{
					$sJavascriptUrl = $this->aHeadModuleFiles[$i];
					$bLocal = clsString::startsWith($sJavascriptUrl, ROOT_URL);

					if($bLocal)
					{
						$sJavascriptUrl = clsUrl::addLanguage($sJavascriptUrl, $this->getLanguageCode());
						$sJavascriptUrl = clsUrl::addTimestamp($sJavascriptUrl, $iDebugMode, true);
					}

					$sHtml .= TAB . TAB . '<script src="' . clsString::escapeHtml($sJavascriptUrl, false) . '" type="module"></script>' . CRLF;
				}
			}

			// Include inline javascript
			if(sizeof($this->aHeadJsCodeAfterFiles) > 0)
			{
				$sHtml .= CRLF . TAB . TAB . '<script type="text/javascript">' . CRLF . CRLF;

				for($i = 0; $i < sizeof($this->aHeadJsCodeAfterFiles); $i++)
				{
					$sHtml .= $this->aHeadJsCodeAfterFiles[$i] . CRLF;
				}

				$sHtml .= CRLF . TAB . TAB . '</script>' . CRLF;
			}

			if(!empty($this->sTagManagerCode))
			{
				if(!empty($this->aTagManagerConsent))
				{
					$sHtml .= "
		<!-- Google Tag Manager Consent -->
		<script type=\"text/javascript\">window.dataLayer = window.dataLayer || [];function gtag(){dataLayer.push(arguments)};gtag('consent', 'default', " . json_encode($this->aTagManagerConsent, JSON_UNESCAPED_UNICODE) . ");</script>
		<!-- End Google Tag Manager Consent -->";
				}

				$sHtml .= "
		<!-- Google Tag Manager -->
		<script type=\"text/javascript\">(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','" . $this->sTagManagerCode . "');</script>
		<!-- End Google Tag Manager -->";
			}


			$sHtml .= CRLF . TAB . '</head>' . CRLF . TAB . '<body';

			foreach($this->aBodyAttributes as $k => $v)
			{
				$sHtml .= ' ' . trim($k) . '="' . clsString::escapeHtml(trim($v)) . '"';
			}

			$sHtml .= '>' . CRLF;

			// Add comments
			if(sizeof($this->aBodyComments) > 0)
			{
				$sHtml .= CRLF . '<!--' . CRLF . CRLF;

				for($i = 0; $i < sizeof($this->aBodyComments); $i++)
				{
					$sHtml .= TAB . $this->aBodyComments[$i] . CRLF;
				}

				$sHtml .= CRLF . '-->' . CRLF;
			}

			// Include body
			if(sizeof($this->aBodyHtml) > 0)
			{
				if(is_empty($this->aBodyHtml[0]) || clsString::startsWith($this->aBodyHtml[0], TAB) || clsString::startsWith($this->aBodyHtml[0], CRLF) || clsString::startsWith($this->aBodyHtml[0], LF))
				{
					// $sHtml .= CRLF;
				}
				else
				{
					$sHtml .= CRLF;
				}

				for($i = 0; $i < sizeof($this->aBodyHtml); $i++)
				{
					$sHtml .= $this->aBodyHtml[$i] . CRLF;
				}
			}

			// Include inline javascript
			if(sizeof($this->aBodyJsCodeBeforeFiles))
			{
				$sHtml .= CRLF . TAB . TAB . '<script type="text/javascript">' . CRLF . CRLF;

				for($i = 0; $i < sizeof($this->aBodyJsCodeBeforeFiles); $i++)
				{
					$sHtml .= $this->aBodyJsCodeBeforeFiles[$i] . CRLF;
				}

				$sHtml .= CRLF . TAB . TAB . '</script>' . CRLF;
			}

			// Include JS files
			if(sizeof($this->aBodyJsFiles) > 0)
			{
				$sHtml .= CRLF;

				for($i = 0; $i < sizeof($this->aBodyJsFiles); $i++)
				{
					$sJavascriptUrl = $this->aBodyJsFiles[$i];
					$bLocal = clsString::startsWith($sJavascriptUrl, ROOT_URL);

					if($bLocal)
					{
						$sJavascriptUrl = clsUrl::addLanguage($sJavascriptUrl, $this->getLanguageCode());
						$sJavascriptUrl = clsUrl::addTimestamp($sJavascriptUrl, $iDebugMode, true);
					}

					$sHtml .= TAB . TAB . '<script src="' . clsString::escapeHtml($sJavascriptUrl, false) . '" type="text/javascript"></script>' . CRLF;
				}
			}

			if(sizeof($this->aBodyModuleFiles) > 0)
			{
				$sHtml .= CRLF;

				for($i = 0; $i < sizeof($this->aBodyModuleFiles); $i++)
				{
					$sJavascriptUrl = $this->aBodyModuleFiles[$i];
					$bLocal = clsString::startsWith($sJavascriptUrl, ROOT_URL);

					if($bLocal)
					{
						$sJavascriptUrl = clsUrl::addLanguage($sJavascriptUrl, $this->getLanguageCode());
						$sJavascriptUrl = clsUrl::addTimestamp($sJavascriptUrl, $iDebugMode, true);
					}

					$sHtml .= TAB . TAB . '<script src="' . clsString::escapeHtml($sJavascriptUrl, false) . '" type="module"></script>' . CRLF;
				}
			}

			if(sizeof($this->aBodyStructuredData) > 0)
			{
				$sHtml .= CRLF . TAB . TAB . '<script type="application/ld+json">';
				$sStructuredData = '';

				if($bMultipleData = (sizeof($this->aBodyStructuredData) > 1))
				{
					usort($this->aBodyStructuredData, function($a, $b){
						return strcmp($a['@type'], $b['@type']);
					});
				}

				if(DEBUG_MODE)
				{
					$sHtml .= CRLF . ($bMultipleData ? '[' : '');

					foreach($this->aBodyStructuredData as $i => $aStructuredData)
					{
						$bEscapingQuote = false;
						$bWithinQuotes = false;
						$iTabCount = 0;
						$sDataObject = '';

						foreach(str_split(clsJson::encode($aStructuredData, 0, false)) as $sCharacter)
						{
							//For the purpose of formatting don't format between the keys and values of JSON
							if($sCharacter === '"' && !$bEscapingQuote){ $bWithinQuotes = !$bWithinQuotes; }

							// Add linefeed and tabs before closing bracket
							if($sCharacter === '}' && !$bWithinQuotes){ $sDataObject .= CRLF . str_repeat(TAB, --$iTabCount); }

							$sDataObject .= $sCharacter;

							if(!$bWithinQuotes)
							{
								// Add space after : before value
								if($sCharacter === ':'){ $sDataObject .= ' '; }
								// Add linefeed and tabs after opening bracket
								if($sCharacter === '{'){ $sDataObject .= CRLF . str_repeat(TAB, ++$iTabCount); }
								// Add linefeed and tabs after comma
								if($sCharacter === ','){ $sDataObject .= CRLF . str_repeat(TAB, $iTabCount); }
							}

							// This is a failsafe to prevent \" (escaped double quotes) to set formatting off
							$bEscapingQuote = $sCharacter === '\\';
						}

						$sHtml .= ($i ? ',' . CRLF : '') . $sDataObject;
					}

					$sHtml .= ($bMultipleData ? ']' : '');
				}
				else
				{
					$sHtml .= CRLF . ($bMultipleData ? '[' . CRLF . TAB : '');

					foreach($this->aBodyStructuredData as $i => $aStructuredData)
					{
						$sHtml .= ($i ? ',' . CRLF . TAB : '') . clsJson::encode($aStructuredData, 0, false);
					}

					$sHtml .= ($bMultipleData ? CRLF . ']' : '');
				}

				$sHtml .= CRLF . TAB . TAB . '</script>' . CRLF;
			}

			// Include inline javascript
			if(sizeof($this->aBodyJsCodeAfterFiles) || sizeof($this->aBodyJsOnready) || !empty($this->sBodyJsAlert))
			{
				$sHtml .= CRLF . TAB . TAB . '<script type="text/javascript">' . CRLF . CRLF;

				for($i = 0; $i < sizeof($this->aBodyJsCodeAfterFiles); $i++)
				{
					$sHtml .= $this->aBodyJsCodeAfterFiles[$i] . CRLF;
				}

				if(sizeof($this->aBodyJsOnready) || !empty($this->sBodyJsAlert))
				{
					if(sizeof($this->aBodyJsOnready))
					{
						$sHtml .= CRLF . CRLF . CRLF;
					}

					$sHtml .= 'jQuery(document).ready(function() { ' . CRLF . CRLF;

					for($i = 0; $i < sizeof($this->aBodyJsOnready); $i++)
					{
						$sHtml .= TAB . $this->aBodyJsOnready[$i] . CRLF;
					}

					$sHtml .= (!empty($this->sBodyJsAlert) ? ((sizeof($this->aBodyJsOnready) > 0) ? CRLF : '') . 'setTimeout(\'alert(\\\'' . clsString::escapeJavascript($this->sBodyJsAlert) . '\\\')\', 250);' . CRLF : '');
					$sHtml .= CRLF . '});';
				}

				$sHtml .= CRLF . TAB . TAB . '</script>' . CRLF;
			}

			$sHtml .= CRLF . TAB . '</body>' . CRLF . '</html>';

			// Search & replace tags in html output
			foreach($this->aTags as $k => $v)
			{
				$sHtml = str_replace('{' . $k . '}', $v, $sHtml);
			}

			if(!empty($_GET['core']['code']))
			{
				$sHtml = str_replace("\r\n", '<br>', clsString::escapeHtml($sHtml));
			}

			return $sHtml;
		}

		public function output(callable|string|null $sCallback = null)
		{
			$sHtml = $this->toHtml();

			if($sCallback && is_callable($sCallback))
			{
				$sHtml = call_user_func($sCallback, $sHtml);
			}

			header('Content-Type: text/html; charset=' . $this->sCharset);
			echo $sHtml;
			exit;
		}

		public function addBody(string $sCode)
		{
			$this->addHtmlCode($sCode);
		}

		// Add inline css code to the page
		public function addBodyClass(string $sClassName)
		{
			$this->setBodyAttribute('class', $sClassName, true);
		}

		public function addBodyCode(string $sCode)
		{
			$this->addHtmlCode($sCode);
		}

		// Add inline css code to the page
		public function addClass(string $sClassName)
		{
			$this->setBodyAttribute('class', $sClassName, true);
		}

		// Add html to the body of the page
		public function addComments(string $sText)
		{
			$aLines = explode(LF, str_replace(CR, '', $sText));

			for($i = 0; $i < sizeof($aLines); $i++)
			{
				$this->aBodyComments[] = ($aLines[$i]);
			}
		}

		// Add inline css code to the page
		public function addCssCode(string $sCode, string $sType = 'after')
		{
			$aLines = explode(LF, str_replace(CR, '', $sCode));
			$sType = strtolower($sType);

			if(strpos($sType, 'before') !== false)
			{
				for($i = 0; $i < sizeof($aLines); $i++)
				{
					$this->aHeadCssCodeBeforeFiles[] = ($aLines[$i]);
				}
			}
			else
			{
				for($i = 0; $i < sizeof($aLines); $i++)
				{
					$this->aHeadCssCodeAfterFiles[] = ($aLines[$i]);
				}
			}
		}

		// Add a css file to the page
		public function addCssFile(string $sHref, ?string $sMedia = '', bool $bUnshift = false)
		{
			if(empty($sMedia))
			{
				$sMedia = '';
			}

			$bFound = false;

			for($i = 0; $i < sizeof($this->aHeadCssFiles); $i++)
			{
				if((strcasecmp($this->aHeadCssFiles[$i]['href'], $sHref) === 0) && (strcasecmp($this->aHeadCssFiles[$i]['media'], $sMedia) === 0))
				{
					$bFound = true;
					break;
				}
			}

			if($bFound === false)
			{
				if($bUnshift)
				{
					array_unshift($this->aHeadCssFiles, array('href' => $sHref, 'media' => $sMedia));
				}
				else
				{
					array_push($this->aHeadCssFiles, array('href' => $sHref, 'media' => $sMedia));
				}
			}
		}

		public function addHtml(string $sCode)
		{
			$this->addHtmlCode($sCode);
		}

		// Add html to the body of the page
		public function addHtmlCode(string $sCode)
		{
			$aLines = explode(LF, str_replace(CR, '', $sCode));

			for($i = 0; $i < sizeof($aLines); $i++)
			{
				$this->aBodyHtml[] = ($aLines[$i]);
			}
		}

		// Add icons
		public function addIcon(string $sIconUrl, int $iSize = 32)
		{
			if($iSize = intval($iSize))
			{
				$this->aIconUrls[$iSize] = $sIconUrl;
			}
		}

		// Add inline javascript code to the page
		public function addJsCode(string $sCode, mixed $sType = 'ONREADY')
		{
			$aLines = explode(LF, str_replace(CR, '', $sCode));

			if(is_string($sType))
			{
				$sType = strtoupper($sType);

				if(in_array($sType, array('HEAD_BEFORE_FILES', 'HEADER_BEFORE_FILES')))
				{
					for($i = 0; $i < sizeof($aLines); $i++)
					{
						$this->aHeadJsCodeBeforeFiles[] = ($aLines[$i]);
					}
				}
				elseif(in_array($sType, array('HEAD', 'HEADER', 'HEAD_AFTER_FILES', 'HEADER_AFTER_FILES')))
				{
					for($i = 0; $i < sizeof($aLines); $i++)
					{
						$this->aHeadJsCodeAfterFiles[] = ($aLines[$i]);
					}
				}
				elseif(in_array($sType, array('BODY_BEFORE_FILES')))
				{
					for($i = 0; $i < sizeof($aLines); $i++)
					{
						$this->aBodyJsCodeBeforeFiles[] = ($aLines[$i]);
					}
				}
				elseif(in_array($sType, array('BODY', 'BODY_AFTER_FILES')))
				{
					for($i = 0; $i < sizeof($aLines); $i++)
					{
						$this->aBodyJsCodeAfterFiles[] = ($aLines[$i]);
					}
				}
				else // if(in_array($sType, array('BODY_ONREADY')))
				{
					for($i = 0; $i < sizeof($aLines); $i++)
					{
						$this->aBodyJsOnready[] = ($aLines[$i]);
					}
				}
			}
		}

		// Add a javascript file to the page
		public function addJsFile(string $sHref, mixed $sType = 'body', bool $bUnshift = false)
		{
			if(!empty($sType) && is_string($sType) && in_array($sType, array('head', 'header', 'HEAD', 'HEADER')))
			{
				if(!in_array($sHref, $this->aHeadJsFiles))
				{
					if($bUnshift)
					{
						array_unshift($this->aHeadJsFiles, $sHref);
					}
					else
					{
						array_push($this->aHeadJsFiles, $sHref);
					}
				}
			}
			else
			{
				if(!in_array($sHref, $this->aBodyJsFiles))
				{
					if($bUnshift)
					{
						array_unshift($this->aBodyJsFiles, $sHref);
					}
					else
					{
						array_push($this->aBodyJsFiles, $sHref);
					}
				}
			}
		}

		public function addLibraries(mixed $aLibraries = array('jquery', 'jqueryui', 'fontawesome', 'default'))
		{
			if(!is_array($aLibraries))
			{
				$aLibraries = array($aLibraries);
			}

			foreach($aLibraries as $sLibrary)
			{
				if(clsString::isEqual('jquery', $sLibrary))
				{
					$this->addJsFile(ROOT_URL . '/templates/default/jquery/jquery-3.3.1.min.js');
				}
				elseif(clsString::isEqual('jqueryui', $sLibrary))
				{
					$this->addJsFile(ROOT_URL . '/templates/default/jquery/jquery-ui.min.js');
					$this->addCssFile(ROOT_URL . '/templates/default/jquery/jquery-ui.structure.min.css');
					$this->addCssFile(ROOT_URL . '/templates/default/jquery/jquery-ui.theme.min.css');
				}
				elseif(clsString::isEqual('fontawesome', $sLibrary))
				{
					$this->addCssFile('https://use.fontawesome.com/releases/v5.6.3/css/all.css');
				}
				elseif(clsString::isEqual('default', $sLibrary))
				{
					$this->addCssFile(ROOT_URL . '/templates/default/default.css');
					$this->addJsFile(ROOT_URL . '/templates/default/default.js');
				}
			}
		}

		public function addModuleFile(string $sHref, mixed $sType = 'body', bool $bUnshift = false)
		{
			if(!empty($sType) && is_string($sType) && in_array($sType, array('head', 'header', 'HEAD', 'HEADER')))
			{
				if(!in_array($sHref, $this->aHeadModuleFiles))
				{
					if($bUnshift)
					{
						array_unshift($this->aHeadModuleFiles, $sHref);
					}
					else
					{
						array_push($this->aHeadModuleFiles, $sHref);
					}
				}
			}
			else
			{
				if(!in_array($sHref, $this->aBodyModuleFiles))
				{
					if($bUnshift)
					{
						array_unshift($this->aBodyModuleFiles, $sHref);
					}
					else
					{
						array_push($this->aBodyModuleFiles, $sHref);
					}
				}
			}
		}

		public function addStructuredData($xData, ?string $sType = null, ?string $sContext = 'https://schema.org')
		{
			$aStructuredDataCollection = [];

			if(empty($xData))
			{
				if(DEBUG_MODE)
				{
// warn where origin is? Last backtrace?
// warn where/what data comes from within database? To determine which page/setting/etc. is culprit.
					clsDebug::warning('Data is empty', __FILE__, __LINE__);
				}

				return false;
			}
			elseif(is_string($xData))
			{
				if(!in_array(substr(trim($xData), 0, 1), ['{', '[']))
				{
					// Assume it contains html
					$xData = trim(clsString::removeHtml($xData));
				}

				$aJson = @json_decode($xData, true);

				if(json_last_error() !== JSON_ERROR_NONE && DEBUG_MODE)
				{
// warn where origin is? Last backtrace?
// warn where/what data comes from within database? To determine which page/setting/etc. is culprit.
					clsDebug::warning('Json last error message: ' . json_last_error_msg(), __FILE__, __LINE__);
					clsDebug::warning($xData, __FILE__, __LINE__);
					clsDebug::quit('Illigal structured input.', __FILE__, __LINE__);
				}
				else
				{
					$aStructuredDataCollection = strpos($xData, '{') === 0 ? [$aJson] : $aJson;
				}
			}
			elseif(is_array($xData))
			{
				// We assume this function is called with a single entry of data in the first parameter. Call function multiple times to add multiple entries.
				$aStructuredDataCollection = [$xData];
			}

			foreach($aStructuredDataCollection as $key => $aData)
			{
				if(!isset($aData['@type']))
				{
					if(!empty($sType))
					{
						$aData = array_merge(['@type' => $sType], $aData);
					}
				}
				elseif(!empty($sType))
				{
					$aData['@type'] = $sType;
				}

				if(!isset($aData['@context']))
				{
					if(!empty($sContext))
					{
						$aData = array_merge(['@context' => $sContext], $aData);
					}
				}
				elseif(!empty($sContext))
				{
					$aData['@context'] = $sContext;
				}

				if((!isset($aData['@type']) || !isset($aData['@context'])) && DEBUG_MODE)
				{
// warn where origin is? Last backtrace?
// warn where/what data comes from within database? To determine which page/setting/etc. is culprit.
					clsDebug::warning($aData, __FILE__, __LINE__);
					clsDebug::quit('Structured data is incomplete.', __FILE__, __LINE__);
				}
				else
				{
					// Push data
					$this->aBodyStructuredData[] = $aData;
				}
			}

			return false;
		}

		// See: https://select2.org/
		public function addSelect2()
		{
			if(!$this->bSelect2)
			{
				$this->bSelect2 = true;

				if(defined('CDN_URL'))
				{
					$this->addJsFile(CDN_URL . '/select2/dist/js/select2.min.js');
					$this->addCssFile(CDN_URL . '/select2/dist/css/select2.min.css');
				}
				else
				{
					$this->addJsFile('https://cdn.php-it.nl/select2/dist/js/select2.min.js');
					$this->addCssFile('https://cdn.php-it.nl/select2/dist/css/select2.min.css');
				}

				$sJavascript = "jQuery('select.jquery-select2:not([disabled])').each(function() { var sData = jQuery(this).attr('jquery-select2') || '{}'; var oData = JSON.parse(sData) || {}; jQuery(this).select2(oData); });";
				$this->addJsCode($sJavascript, 'READY');
			}
		}

		public function addTinyMCE()
		{
			if(!$this->bTinyMCE)
			{
				$this->bTinyMCE = true;

				if(defined('CDN_URL'))
				{
					$this->addJsFile(CDN_URL . '/tinymce/tinymce.min.js');
				}
				else
				{
					$this->addJsFile('https://cdn.php-it.nl/tinymce/tinymce.min.js');
				}

				$sJavascript = "
tinymce.init({
	selector: 'input.textfield-wysiwyg:not([disabled])',
	height: 110,
	menubar: false,
	plugins: [
		'advlist anchor charmap hr image lists link visualblocks code fullscreen table paste code'
	],
	toolbar: 'bold italic underline strikethrough | forecolor backcolor | link anchor | removeformat code',
	content_style: 'body { font-family: Arial; font-size: 14px; }',
	link_list: '" . ROOT_URL . "/tinymce/link/list?url=" . clsString::escapeUrl(SELF_URL) . "&t=" . TIMESTAMP_NOW . "',
	relative_urls : false,
	remove_script_host : false,
	convert_urls : true
});

tinymce.init({
	selector: 'textarea.textarea-wysiwyg:not([disabled])',
	height: 330,
	menubar: false,
	plugins: [
		'advlist anchor charmap hr image lists link visualblocks code fullscreen table paste code'
	],
	toolbar: 'formatselect | bullist numlist outdent indent | bold italic underline strikethrough | forecolor backcolor | link anchor | removeformat code',
	content_style: 'body { font-family: Arial; font-size: 14px; } body p > img { float: left; max-width: 300px; margin: 0px 15px 15px 0px; vertical-align: top; } body p > img[align=\"right\"] { float: right; margin: 0px 0px 15px 15px; }',
	link_list: '" . ROOT_URL . "/tinymce/link/list?url=" . clsString::escapeUrl(SELF_URL) . "&t=" . TIMESTAMP_NOW . "',
	relative_urls : false,
	remove_script_host : false,
	convert_urls : true
});";
				$this->addJsCode($sJavascript, 'READY');
			}

			return true;
		}

		public function get(array|string $sKey)
		{
			$sKey = clsString::toSlug($sKey);

			if(array_key_exists($sKey, $this->aSettings))
			{
				return $this->aSettings[$sKey];
			}

			return null;
		}

		public function getSettings()
		{
			return $this->aSettings;
		}

		public function set(array|string $sKey, $xValue = null)
		{
			if(is_array($sKey))
			{
				foreach($sKey as $k => $v)
				{
					$k = clsString::toSlug($k);
					$this->aSettings[$k] = $v;
				}
			}
			else
			{
				$sKey = clsString::toSlug($sKey);
				$this->aSettings[$sKey] = $xValue;
			}
		}

		public function setAlternateUrl(string $sLanguage, string $sUrl)
		{
			$this->aAlternateUrls[$sLanguage] = $sUrl;
		}

		public function setAlternateUrls(array $aAlternateUrls)
		{
			$this->aAlternateUrls = $aAlternateUrls;
		}

		// Add inline css code to the page
		public function setBodyAttribute(string $sKey, string $sValue = '', bool $bAppend = true)
		{
			if(empty($this->aBodyAttributes[$sKey]) || ($bAppend === false))
			{
				$this->aBodyAttributes[$sKey] = $sValue;
			}
			else
			{
				$this->aBodyAttributes[$sKey] .= ' ' . $sValue;
			}
		}

		// Add inline css code to the page
		public function setBodyClass(string $sClassName)
		{
			$this->setBodyAttribute('class', $sClassName, true);
		}

		// Set a javascript alert to the page (ideal for login/errormessages on backend).
		public function setJsAlert(string|false $sAlertText = false)
		{
			$this->sBodyJsAlert = $sJavascriptAlert;
		}

		// Set Canonical URL
		public function setCanonicalUrl(string $sUrl)
		{
			$this->sCanonicalUrl = $sUrl;
		}

		// Set Meta Description
		public function setDescription(string $sDescription)
		{
			$this->sDescription = $sDescription;
		}

		// Set favicon (should be located in BASE_DIR
		public function setFavicon(string|false $sFavicon = false)
		{
			$this->sFaviconUrl = $sFavicon;
		}

		// Set Meta Keywords
		public function setKeywords(string $sKeywords)
		{
			$this->sKeywords = $sKeywords;
		}

		// Set document language
		public static function setLanguage(string $sLanguageCode)
		{
			self::$LANGUAGE_CODE = $sLanguageCode;
		}

		// Set document language
		public function setLanguageCode(string $sLanguageCode = 'en-us')
		{
			clsHtmlBuilder::setLanguage($sLanguageCode);
			$this->sLanguageCode = $sLanguageCode;
		}

		// Set meta tags for the page (if the given key exist, it's value will be overwritten).
		public function setMeta($key, $value, $type = 'name') // Types: name|http-equiv
		{
			$found = false;

			for($i = 0; $i < sizeof($this->aMetas); $i++)
			{
				$meta = $this->aMetas[$i];

				if((array_key_exists($type, $meta)) && (strcasecmp($meta[$type], $key) === 0))
				{
					$meta['content'] = $value;
					$this->aMetas[$i] = $meta;

					$found = true;
					break;
				}
			}

			if($found === false)
			{
				$meta = [];
				$meta[$type] = $key;
				$meta['content'] = $value;
				$this->aMetas[] = $meta;
			}
		}

		// Set Next URL
		public function setNextUrl(string $sUrl)
		{
			$this->sNextUrl = $sUrl;
		}

		// Set Meta Robots
		public function setRobots(string $sRobots = 'index/follow')
		{
			$this->sRobots = $sRobots;
		}

		public function setScroll(string|int|null $iTop = null, string|int|null $iLeft = null)
		{
			if($iTop === null)
			{
				if(!empty($_GET['scroll']['top']))
				{
					$iTop = intval($_GET['scroll']['top']);
				}
			}

			if($iLeft === null)
			{
				if(!empty($_GET['scroll']['left']))
				{
					$iLeft = intval($_GET['scroll']['left']);
				}
			}

			$sJavascript = "";

			if(is_numeric($iTop))
			{
				$sJavascript .= "
jQuery('html').scrollTop(" . $iTop . ");";
			}

			if(is_numeric($iLeft))
			{
				$sJavascript .= "
jQuery('html').scrollLeft(" . $iLeft . ");";
			}

			if($sJavascript)
			{
				$this->addJsCode($sJavascript, 'READY');
			}
		}

		public function setOpenGraphTitle(string $sTitle = '')
		{
			$this->sOpenGraphTitle = $sTitle;
		}

		public function setOpenGraphDescription(string $sDescription = '')
		{
			$this->sOpenGraphDescription = $sDescription;
		}

		public function setOpenGraphImage(string $sImage = '')
		{
			$this->sOpenGraphImage = $sImage;
		}

		public function setOpenGraphUrl(string $sUrl = '')
		{
			$this->sOpenGraphUrl = $sUrl;
		}

		public function setOpenGraphType(string $sType = 'website')
		{
			$this->sOpenGraphType = $sType;
		}

		public function setOpenGraphLocale(string $sLocale = 'nl_NL')
		{
			$this->sOpenGraphLocale = $sLocale;
		}

		// Set Previous URL
		public function setPrevUrl(string $sUrl)
		{
			$this->setPreviousUrl($sUrl);
		}

		// Set Previous URL
		public function setPreviousUrl(string $sUrl)
		{
			$this->sPreviousUrl = $sUrl;
		}

		public function setTagManager(string $sCode, array $aConsent = [])
		{
			$this->sTagManagerCode = $sCode;
			$this->aTagManagerConsent = $aConsent;
		}

		// Set the title of the page
		public function setTitle(string $sTitle)
		{
			$this->sTitle = $sTitle;
		}

		// Get the current tag value
		public function getTag(string $sName)
		{
			if($this->issetTag($sName))
			{
				return $this->aTags[$sName];
			}

			return '';
		}

		// See if given tag is set
		public function issetTag(string $sName)
		{
			return (isset($this->aTags[$sName]) == true);
		}

		// Add a tag to the tag-list
		public function setTag(string $sName, string $sValue, bool $bOverride = true)
		{
			if($bOverride || !$this->issetTag($sName))
			{
				$this->aTags[$sName] = $sValue;
			}
		}

		public static function getLanguage(bool $bShort = false)
		{
			if($bShort)
			{
				return strtolower(substr(self::$LANGUAGE_CODE, 0, 2));
			}

			return self::$LANGUAGE_CODE;
		}

		public function getLanguageCode(bool $bShort = false)
		{
			if($bShort)
			{
				return substr($this->sLanguageCode, 0, 2);
			}

			return $this->sLanguageCode;
		}
	}
