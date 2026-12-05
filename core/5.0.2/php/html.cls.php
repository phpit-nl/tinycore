<?php

	class clsHtml
	{
		public static function addBR(string $sHtml)
		{
			$bReplace = true;

			if(strpos($sHtml, '<br') !== false)
			{
				$bReplace = false;
			}
			elseif(strpos($sHtml, '<div') !== false)
			{
				$bReplace = false;
			}
			elseif(strpos($sHtml, '<h1') !== false)
			{
				$bReplace = false;
			}
			elseif(strpos($sHtml, '<h2') !== false)
			{
				$bReplace = false;
			}
			elseif(strpos($sHtml, '<h3') !== false)
			{
				$bReplace = false;
			}
			elseif(strpos($sHtml, '<p') !== false)
			{
				$bReplace = false;
			}

			if($bReplace)
			{
				$sHtml = str_replace(array(CRLF, LF, CR), '<br>', $sHtml);
			}

			return $sHtml;
		}

		public static function addJavascript(string $sString)
		{
			if(!clsString::startsWith($sString, 'javascript:'))
			{
				$sString = 'javascript: ' . trim($sString);
			}

			return trim($sString);
		}

		public static function addTabs(string $sHtml, int $iTabCount = 1)
		{
			$sHtml = str_replace("\r\n", "\n", $sHtml);
			$sHtml = str_replace("\r", "\n", $sHtml);
			$aHtml = explode("\n", $sHtml);

			$sOutput = '';

			foreach($aHtml as $i => $sLine)
			{
				if($i)
				{
					$sOutput .= CRLF;
				}

				if(!empty($sLine))
				{
					$sOutput .= str_repeat(TAB, $iTabCount) . $sLine;
				}
			}

			return $sOutput;
		}

		public static function escapeHtml(string $sHtml, bool $bStrict = true)
		{
			if(clsSyntax::isHtml($sHtml))
			{
				return $sHtml;
			}

			return clsString::escapeHtml($sHtml, $bStrict);
		}

		public static function fixEmails(string $sData)
		{
			$aSearch = [];
			$aReplace = [];

			$aMatches = [];
			$sExpr = '/([a-z0-9\.\-\_]+)[@]([a-z0-9\.\-]+)[\.]([a-z]+)/i';
			preg_match_all($sExpr, $sData, $aMatches);

			for($i = 0; $i < sizeof($aMatches[0]); $i++)
			{
				if(in_array($aMatches[0][$i], $aSearch) === false)
				{
					$aSearch[] = $aMatches[0][$i];
					$aReplace[] = clsString::escapeHtmlExtreme($aMatches[0][$i]);
				}
			}

			if(sizeof($aSearch))
			{
				$sData = clsString::replace($aSearch, $aReplace, $sData);
			}

			return $sData;
		}

		// Add rel="nofollow" to links
		public static function fixExternalUrls(string $sData)
		{
			$bNofollowInternal = false;

			$aSearch = [];
			$aReplace = [];

			$aMatches = [];
			$sExpr = '/(<a ([^>]+)>)/i';
			preg_match_all($sExpr, $sData, $aMatches);

			for($i = 0; $i < sizeof($aMatches[0]); $i++)
			{
				if((clsString::getOffset($aMatches[0][$i], ' href="' . FRONTEND_URL) === false) && (clsString::getOffset($aMatches[0][$i], ' href="#') === false) && (clsString::getOffset($aMatches[0][$i], ' href="{') === false) && (clsString::getOffset($aMatches[0][$i], ' href="javascript:') === false) && (clsString::getOffset($aMatches[0][$i], ' href="mailto:') === false) && (clsString::getOffset($aMatches[0][$i], ' href="callto:') === false) && (clsString::getOffset($aMatches[0][$i], ' href="skype:') === false)) // External URL
				{
					$sReplace = clsString::getSubstring($aMatches[0][$i], 0, 3);

					if((clsString::getOffset($aMatches[0][$i], ' name="') === false))
					{
						if((clsString::getOffset($aMatches[0][$i], ' rel="') === false))
						{
							$sReplace .= 'rel="nofollow" ';
						}

						if((clsString::getOffset($aMatches[0][$i], ' target="') === false))
						{
							$sReplace .= 'target="_blank" ';
						}
					}

					$sReplace .= clsString::getSubstring($aMatches[0][$i], 3);
				}
				else // Internal URL
				{
					$sReplace = clsString::getSubstring($aMatches[0][$i], 0, 3);

					if($bNofollowInternal && (clsString::getOffset($aMatches[0][$i], ' rel="') === false))
					{
						$sReplace .= 'rel="nofollow" ';
					}

					if(defined('FILE_EXTENSIONS_DOCUMENT') && (clsString::getOffset($aMatches[0][$i], ' target="') === false))
					{
						$aExtensions = explode('|', FILE_EXTENSIONS_DOCUMENT);

						foreach($aExtensions as $sExtension)
						{
							if((clsString::getOffset($aMatches[0][$i], '.' . $sExtension . '"') !== false) || (clsString::getOffset($aMatches[0][$i], '.' . $sExtension . '?') !== false))
							{
								$sReplace .= 'target="_blank" ';
								break;
							}
						}
					}

					$sReplace .= clsString::getSubstring($aMatches[0][$i], 3);
				}

				$aSearch[] = $aMatches[0][$i];
				$aReplace[] = $sReplace;
			}

			if(sizeof($aSearch))
			{
				$sData = clsString::replace($aSearch, $aReplace, $sData);
			}

			return $sData;
		}

		// Fix Youtube URLs
		public static function fixGoogleMapsLinks(string $sData)
		{
			$aMatches = [];
			preg_match_all('/"http([^"]+)maps\.google\.([^"]+)"/', $sData, $aMatches);

			foreach($aMatches[0] as $k => $v)
			{
				$sSearchUrl = clsString::getSubstring($v, 1, -1);
				$sReplaceUrl = clsString::escapeHtml(clsUrl::fixGoogleMapsLink(clsString::unescapeHtml($sSearchUrl)));

				$sData = clsString::replace($sSearchUrl, $sReplaceUrl, $sData);
			}

			return $sData;
		}

		public static function fixHtml(string $sData)
		{
			while(($iOffset = clsString::getOffset($sData, '<div id="_mcePaste" style="position: absolute; left: -10000px; top: 0px; width: 1px; height: 1px; overflow: hidden;">')) !== false)
			{
				if($iOffset2 = clsString::getOffset($sData, '</div>', $iOffset))
				{
					$sData = trim(clsString::getSubstring($sData, 0, $iOffset) . clsString::getSubstring($sData, $iOffset2 + 6));
				}
			}

			return clsString::replace(array(' id=""', ' class=""', ' style=""', '</img>', ' colspan="1"', ' rowspan="1"', ' id="_mcePaste" style="position: absolute; left: -10000px; top: 0px; width: 1px; height: 1px; overflow-x: hidden; overflow-y: hidden;"', ' id="_mcePaste" style="position: absolute; left: -10000px; top: 0px; width: 1px; height: 1px; overflow: hidden;"'), '', $sData);
		}

		public static function fixImplicitLinks(string $sHtml)
		{
			// Find: http://, https://, ftp://, www., ftp.

			$aMatches = [];
			preg_match_all('/((([a-zA-Z]+:\/\/)|(www\.)|(ftp.))[^\s<"\']+[^,\!\?\.\s<"\'])|([a-zA-Z0-9\-_\.]+@[a-zA-Z0-9\-_\.]+\.[a-zA-Z]+)/', $sHtml, $aMatches);

			$sBuffer = $sHtml;
			$sResult = '';

			foreach($aMatches[0] as $k => $v)
			{
				// Look for URL
				$iPos = clsString::getOffset($sBuffer, $v);
				$sTemp = clsString::getSubstring($sBuffer, 0, $iPos);
				$sBuffer = clsString::getSubstring($sBuffer, clsString::getLength($sTemp . $v));

				// Look for last '<a ' and '</a>'
				$iPos_A_OPEN = strrpos($sTemp, '<a ');
				$iPos_A_CLOSE = strrpos($sTemp, '</a>');

				$bIgnoreLink = false;

				if($iPos_A_OPEN > $iPos_A_CLOSE)
				{
					$bIgnoreLink = true;
				}
				elseif(strcmp(clsString::getSubstring($sTemp, -2, 2), '="') === 0)
				{
					$bIgnoreLink = true;
				}

				if($bIgnoreLink)
				{
					$sResult .= $sTemp . $v;
				}
				else
				{
					if(clsString::startsWith($v, 'http://'))
					{
						$sResult .= $sTemp . '<a href="' . $v . '">' . $v . '</a>';
					}
					elseif(clsString::startsWith($v, 'https://'))
					{
						$sResult .= $sTemp . '<a href="' . $v . '">' . $v . '</a>';
					}
					elseif(clsString::startsWith($v, 'ftp://'))
					{
						$sResult .= $sTemp . '<a href="' . $v . '">' . $v . '</a>';
					}
					elseif(clsString::startsWith($v, 'www.'))
					{
						$sResult .= $sTemp . '<a href="http://' . $v . '">' . $v . '</a>';
					}
					elseif(clsString::startsWith($v, 'ftp.'))
					{
						$sResult .= $sTemp . '<a href="ftp://' . $v . '">' . $v . '</a>';
					}
					elseif(clsSyntax::isEmail($v))
					{
						$sResult .= $sTemp . '<a href="mailto:' . $v . '">' . $v . '</a>';
					}
					else
					{
						$sResult .= $sTemp . $v;
					}
				}
			}

			$sResult .= $sBuffer;

			return $sResult;
		}

		// ..
		public static function fixInternalUrls(string $sHtml)
		{
			/*
				Fix URL errors
			*/
			if(defined('ROOT_URL'))
			{
				$sSubdomain = clsUrl::getSubdomain(ROOT_URL);
				$sDomain = clsUrl::getDomain(ROOT_URL);
				$sTld = clsUrl::getTld(ROOT_URL);

				if(empty($sSubdomain))
				{
					$sHtml = clsString::replace('://www.' . $sDomain . '.' . $sTld, '://' . $sDomain . '.' . $sTld, $sHtml);
				}
				else
				{
					$sHtml = clsString::replace('://' . $sDomain . '.' . $sTld, '://' . $sSubdomain . '.' . $sDomain . '.' . $sTld, $sHtml);
				}

				if(clsUrl::isHttps(ROOT_URL))
				{
					$sHtml = clsString::replace('http://' . ($sSubdomain ? $sSubdomain . '.' : '') . $sDomain . '.' . $sTld, 'https://' . ($sSubdomain ? $sSubdomain . '.' : '') . $sDomain . '.' . $sTld, $sHtml);
				}
			}



			/*
				Optimize URLs
			*/
			$sBaseUrl = ROOT_URL;

			$aSearch = [];
			$aReplace = [];

			$aMatches = [];
			$sExpr = '/("|\')(' . clsString::escapeRegex($sBaseUrl) . '[^"\']*)("|\')/i';
			preg_match_all($sExpr, $sHtml, $aMatches);

			for($i = 0; $i < sizeof($aMatches[0]); $i++)
			{
				if(in_array($aMatches[0][$i], $aSearch) === false)
				{
					$sRealUrl = $aMatches[0][$i];
					$sFixedUrl = $aMatches[2][$i];


					// Detect HTML code in URL
					$bEscapeHtml = false;

					if(clsString::getOffset($sRealUrl, '&amp;') !== false)
					{
						$bEscapeHtml = true;
						$sFixedUrl = clsString::unescapeHtml($sFixedUrl);
					}


					// Replace REAL URL with META URL
					if($bOptimizeUrls)
					{
						$sFixedUrl = clsUrl::optimize($sFixedUrl);
					}

					if($bEscapeHtml)
					{
						$sFixedUrl = clsString::escapeHtml($sFixedUrl);
					}

					// Add URLs to stack
					$aSearch[] = $sRealUrl;
					$aReplace[] = $aMatches[1][$i] . $sFixedUrl . $aMatches[3][$i];
				}
			}

			for($i = 0; $i < sizeof($aSearch); $i++)
			{
				$sHtml = clsString::replace($aSearch[$i], $aReplace[$i], $sHtml);
			}

			return $sHtml;
		}

		public static function fixRelativeUrls(string $sData)
		{
			return clsString::replace(array('href="/', 'href="../', 'src="/', 'src="../'), array('href="' . ROOT_URL . '/', 'href="' . ROOT_URL . '/', 'src="' . ROOT_URL . '/', 'src="' . ROOT_URL . '/'), $sData);
		}

		public static function fixSeoTags(string $sHtml)
		{
			$aSearch = array('<h1>', '<h2>', '<h3>', '<h4>', '<h5>', '<h6>', '<p>', '<p1>', '<p2>', '<p3>');
			$aReplace = array('<h1 class="h1">', '<h2 class="h2">', '<h3 class="h3">', '<h4 class="h4">', '<h5 class="h5">', '<h6 class="h6">', '<p class="p1">', '<p class="p1">', '<p class="p2">', '<p class="p3">');

			$sHtml = clsString::replace($aSearch, $aReplace, $sHtml);

			return $sHtml;
		}

		protected static function fixXhtml(string $sData)
		{
			return clsString::replace(array(' />', '/>'), array('>', '>'), $sData);
		}

		// Fix Youtube URLs
		public static function fixYoutubeLinks(string $sData)
		{
			$aMatches = [];
			preg_match_all('/"http([^"]+)\.youtube\.([^"]+)"/', $sData, $aMatches);

			foreach($aMatches[0] as $k => $v)
			{
				$sSearchUrl = clsString::getSubstring($v, 1, -1);
				$sReplaceUrl = clsUrl::fixYoutubeLink(clsString::unescapeHtml($sSearchUrl));

				$sData = clsString::replace($sSearchUrl, $sReplaceUrl, $sData);
			}

			return $sData;
		}

		public static function getActionParams(string $sAction, $xParams = false, string|false|null $sConfirm = false)
		{
			$sHtml = ' data-action="' . clsString::toSlug($sAction) . '"';

			if(!empty($xParams))
			{
				if(is_array($xParams))
				{
					$sHtml .= ' data-action-params="' . clsString::escapeHtml(clsArray::toJson($xParams)) . '"';
				}
				elseif(is_string($xParams))
				{
					$sHtml .= ' data-action-params="' . clsString::escapeHtml($xParams) . '"';
				}
			}

			if(!empty($sConfirm))
			{
				$sHtml .= ' data-action-confirm="' . clsString::escapeHtml($sConfirm) . '"';
			}

			return $sHtml;
		}

		public static function getAjaxParams(string $sAction, $xParams = false, string|false|null $sConfirm = false)
		{
			$sHtml = ' data-ajax="' . clsString::toSlug($sAction) . '"';

			if(!empty($xParams))
			{
				if(is_array($xParams))
				{
					$sHtml .= ' data-ajax-params="' . clsString::escapeHtml(clsArray::toJson($xParams)) . '"';
				}
				elseif(is_string($xParams))
				{
					$sHtml .= ' data-ajax-params="' . clsString::escapeHtml($xParams) . '"';
				}
			}

			if(!empty($sConfirm))
			{
				$sHtml .= ' data-ajax-confirm="' . clsString::escapeHtml($sConfirm) . '"';
			}

			return $sHtml;
		}

		public static function getAttributeValue(string $sHtml, string $sAttribute)
		{
			$sAttribute = clsString::escapeRegex($sAttribute);

			$aMatches = [];
			preg_match('/' . $sAttribute . '="([^"]+)"/i', $sHtml, $aMatches);

			if(sizeof($aMatches) > 1)
			{
				return clsString::unescapeHtml($aMatches[1]);
			}

			preg_match('/' . $sAttribute . "='([^']+)'/i", $sHtml, $aMatches);

			if(sizeof($aMatches) > 1)
			{
				return clsString::unescapeHtml($aMatches[1]);
			}

			preg_match('/' . $sAttribute . "=([a-zA-Z0-9_-]+)/i", $sHtml, $aMatches);

			if(sizeof($aMatches) > 1)
			{
				return clsString::unescapeHtml($aMatches[1]);
			}

			return '';
		}

		public function getBackgroundImage(array $aMediaData, string $sMethod = 'cover', string $sRatio = '4x3', ?string $sResize = null)
		{
			if($aMediaData) // ['alt' => '', 'name' => '', 'path' => '', 'title' => '', 'url' => '']
			{
				if($sResize)
				{
					$aMediaData['url'] = str_replace('/data/', '/' . $sResize . '/', $aMediaData['url']);
				}

				$sHtml = '<div class="background-image background-image-' . $sMethod . ' ratio-' . $sRatio . '" style="--background-image: url(\'' . clsString::escapeHtml($aMediaData['url']) . '\');">';
				$sHtml .= '<img alt="' . clsString::escapeHtml($aMediaData['alt']) . '" border="0" class="display-400-none" height="100%" src="' . clsString::escapeHtml($aMediaData['url']) . '" title="' . clsString::escapeHtml($aMediaData['title']) . '" width="100%">';
				$sHtml .= '</div>';

				return $sHtml;
			}

			return null;
		}

		public static function getButton(array $aButton)
		{
			$sAttributes = (!empty($aButton['attributes']) ? ' ' . $aButton['attributes'] : '');

			if(clsString::getOffset($sAttributes, ' onclick="') === false)
			{
				if(!empty($aButton['onclick']))
				{
					$sAttributes .= ' onclick="javascript: ' . clsString::escapeHtml($aButton['onclick']) . '"';
				}
				elseif(!empty($aButton['url']))
				{
					if(!empty($aButton['confirm']))
					{
						$sAttributes .= ' onclick="javascript: JS_WEBSITE.redirect(\'' . clsString::escapeHtml(clsString::escapeJavascript($aButton['url'])) . '\', \'' . clsString::escapeHtml(clsString::escapeJavascript($aButton['confirm'])) . '\')"';
					}
					else
					{
						$sAttributes .= ' onclick="javascript: JS_WEBSITE.redirect(\'' . clsString::escapeHtml(clsString::escapeJavascript($aButton['url'])) . '\');"';
					}
				}
			}

			if(!empty($aButton['title']))
			{
				$sAttributes .= ' title="' . clsString::escapeHtml($aButton['title']) . '"';
			}

			$sClass = '';

			if(!empty($aButton['class']))
			{
				$sClass = ' ' . trim($aButton['class']);
			}

			$sType = 'button';

			if(!empty($aButton['type']) && in_array($aButton['type'], array('submit', 'reset')))
			{
				$sType = $aButton['type'];
			}

			$sButton = '<button class="button button-' . $sType . $sClass . '"' . (empty($aButton['id']) ? '' : ' id="' . $aButton['id'] . '"') . (empty($aButton['name']) ? '' : ' name="' . $aButton['name'] . '"') . ' type="' . $sType . '"' . $sAttributes . '>' . clsLanguage::getHtml($aButton['label']) . '</button>';

			return $sButton;
		}

		public static function getContactIcons(array $aMethods, string $sEmail = '', string $sPhone = '', string $sSubject = '', string $sBody = '')
		{
			$sHtml = '<div class="web-contact">';

			foreach($aMethods as $sMethod)
			{
				if(in_array($sMethod, ['email', 'mail', 'mailto']) && $sEmail)
				{
					$sMailParams = '';

					if($sSubject || $sBody)
					{
						$sMailParams .= '?subject=' . clsString::escapeUrl($sSubject) . '&body=' . clsString::escapeUrl($sBody);
					}

					$sHtml .= '<a class="contact contact-mail" href="' . clsString::escapeHtmlExtreme('mailto:' . $sEmail . $sMailParams) . '" rel="nofollow noopener noreferrer" target="_blank"></a>';
				}
				elseif(in_array($sMethod, ['mobile', 'phone']) && $sPhone)
				{
					$sHtml .= '<a class="contact contact-phone" href="' . clsString::escapeHtmlExtreme('tel:+' . clsString::toPhone($sPhone)) . '" rel="nofollow noopener noreferrer" target="_blank"></a>';
				}
			}

			$sHtml .= '</div>';

			return $sHtml;
		}

		public function getContentImage(array $aMediaData, string $sWidth = '', string $sHeight = '', ?string $sResize = null)
		{
			if($aMediaData) // ['alt' => '', 'name' => '', 'path' => '', 'title' => '', 'url' => '']
			{
				$sSmallUrl = str_replace('/data/', '/360x360x3/', $aMediaData['url']); // 0-400
				$sMediumUrl = str_replace('/data/', '/720x720x3/', $aMediaData['url']); // 400-1000
				$sLargeUrl = $aMediaData['url']; // 1000+

				if($sResize)
				{
					$aMediaData['url'] = false;
				}

				$sHtml .= '<img alt="' . clsString::escapeHtml($aMediaData['alt']) . '" border="0"' . ($sHeight ? ' height="' . $sHeight . '"' : '') . ' src="' . clsString::escapeHtml($aMediaData['url']) . '" title="' . clsString::escapeHtml($aMediaData['title']) . '"' . ($sWidth ? ' width="' . $sWidth . '"' : '') . '>';

				return $sHtml;
			}

			return null;
		}

		public static function getDayMonth(int $iTimestamp, ?string $sTitle = null)
		{
			return '<div class="day-month"' . (is_string($sTitle) ? ' title="' . clsString::escapeHtml($sTitle) . '"' : '') . '><div class="day">' . date('d', $iTimestamp) . '</div><div class="month">' . clsDate::monthToString(date('n', $iTimestamp), true) . '</div></div>';
		}

		public static function getEmail(?string $sValue)
		{
			if(!empty($sValue))
			{
				$sValue = clsString::toLowercase($sValue);
				return '<a href="mailto:' . clsString::escapeHtmlExtreme($sValue) . '">' . clsString::escapeHtmlExtreme($sValue) . '</a>';
			}

			return '';
		}

		public static function getGoogleMapCode(array $aParams = [])
		{
			$sGoogleMapsUrl = false;

			if(!empty($aParams['url']))
			{
				$sGoogleMapsUrl = clsUrl::fixGoogleMapsLink($aParams['url']);
			}
			elseif(!empty($aParams['company_name']) || !empty($aParams['address_street']) || !empty($aParams['address_number']) || !empty($aParams['address_postalcode']) || !empty($aParams['address_city']) || !empty($aParams['address_country']))
			{
				$sLanguageCode = clsHtmlBuilder::getLanguage();
				$sAddress = '';

				if(!empty($aParams['company_name']))
				{
					$sAddress .= ($sAddress ? '+' : '') . clsString::escapeUrl($aParams['company_name']);
				}

				if(!empty($aParams['address_street']))
				{
					$sAddress .= ($sAddress ? '+' : '') . clsString::escapeUrl($aParams['address_street']);

					if(!empty($aParams['address_number']))
					{
						$sAddress .= ($sAddress ? '+' : '') . clsString::escapeUrl($aParams['address_number']);
					}

					if(!empty($aParams['address_postalcode']))
					{
						$sAddress .= ($sAddress ? ',+' : '') . clsString::escapeUrl($aParams['address_postalcode']);
					}

					if(!empty($aParams['address_city']))
					{
						$sAddress .= ($sAddress ? ',+' : '') . clsString::escapeUrl($aParams['address_city']);
					}
				}
				elseif(!empty($aParams['address_postalcode']))
				{
					$sAddress .= ($sAddress ? ',+' : '') . clsString::escapeUrl($aParams['address_postalcode']);

					if(!empty($aParams['address_number']))
					{
						$sAddress .= ($sAddress ? ',+' : '') . clsString::escapeUrl($aParams['address_number']);
					}

					if(!empty($aParams['address_city']))
					{
						$sAddress .= ($sAddress ? ',+' : '') . clsString::escapeUrl($aParams['address_city']);
					}
				}
				elseif(!empty($aParams['address_city']))
				{
					$sAddress .= ($sAddress ? ',+' : '') . clsString::escapeUrl($aParams['address_city']);
				}

				if(!empty($aParams['address_country']))
				{
					$sAddress .= ($sAddress ? ',+' : '') . clsString::escapeUrl($aParams['address_country']);
				}

				$sGoogleMapsUrl = 'https://maps.google.' . (clsString::isEqual($sLanguageCode, 'nl-nl') ? 'nl' : 'com') . '/maps?q=' . $sAddress . '&iwloc=near&z=' . (empty($aParams['zoom']) ? '15' : $aParams['zoom']) . '&output=embed';
			}
			elseif(!empty($aParams['lat']) && !empty($aParams['lng']))
			{
				$sGoogleMapsUrl = 'https://maps.google.' . (clsString::isEqual($sLanguageCode, 'nl-nl') ? 'nl' : 'com') . '/maps/@' . $aParams['lat'] . ',' . $aParams['lng'] . ',' . (empty($aParams['zoom']) ? '15' : $aParams['zoom']) . 'z';
			}

			if($sGoogleMapsUrl)
			{
				return '<iframe src="' . clsString::escapeHtml($sGoogleMapsUrl) . '" frameborder="0" allowfullscreen height="100%" width="100%"></iframe>';
			}

			return '';
		}

		// Remove all JS/CSS/Comments
		public static function getHashData(string $sHtml)
		{
			if(($iOffset = stripos($sHtml, '<!DOCTYPE')) !== false) // Remove everything before <!DOCTYPE>
			{
				$sHtml = substr($sHtml, $iOffset);
			}
			elseif(($iOffset = stripos($sHtml, '<html')) !== false) // Remove everything before <html>
			{
				$sHtml = substr($sHtml, $iOffset);
			}

			// Remove inline CSS
			while($iStart = stripos($sHtml, '<style'))
			{
				$iEnd = stripos($sHtml, '</style>', $iStart);

				if($iEnd)
				{
					$sHtml = substr($sHtml, 0, $iStart) . substr($sHtml, $iEnd + 8);
				}
				else
				{
					break;
				}
			}

			// Remove JS
			while($iStart = stripos($sHtml, '<script'))
			{
				$iEnd = stripos($sHtml, '</script>', $iStart);

				if($iEnd)
				{
					$sHtml = substr($sHtml, 0, $iStart) . substr($sHtml, $iEnd + 9);
				}
				else
				{
					break;
				}
			}

			// Remove CSS/media files
			while($iStart = stripos($sHtml, '<link'))
			{
				$iEnd = stripos($sHtml, '>', $iStart);

				if($iEnd)
				{
					$sHtml = substr($sHtml, 0, $iStart) . substr($sHtml, $iEnd + 1);
				}
				else
				{
					break;
				}
			}

			// Remove inline comments
			while($iStart = stripos($sHtml, '<!--'))
			{
				$iEnd = stripos($sHtml, '-->', $iStart);

				if($iEnd)
				{
					$sHtml = substr($sHtml, 0, $iStart) . substr($sHtml, $iEnd + 3);
				}
				else
				{
					break;
				}
			}

			// Remove excessive whitespace
			$sHtml = clsString::trimLines($sHtml);

			// Remove excessive \r
			$sHtml = clsString::fixLF($sHtml);

			// Remove excessive \n
			while(strpos($sHtml, "\n\n\n") !== false)
			{
				$sHtml = str_replace("\n\n\n", "\n\n", $sHtml);
			}

			return $sHtml;
		}

		// Look for <html lang="xx"> or <html language="xx">
		public static function getLanguage(mixed $sHtml)
		{
			if(is_string($sHtml))
			{
				if($iOffset = clsString::getOffset($sHtml, '<head') ?: clsString::getOffset($sHtml, '<body'))
				{
					$sHtml = clsString::getSubstring($sHtml, 0, $iOffset);
				}

				return clsString::toSlug(static::getAttributeValue($sHtml, 'lang') ?: static::getAttributeValue($sHtml, 'language') ?: '');
			}

			return '';
		}

		public static function getLink(string $sUrl, string|false $sClass = false, string|false $sTarget = false, string|false $sTitle = false)
		{
			$sOnclick = false;

			if(clsString::startsWith($sUrl, 'javascript:'))
			{
				$sOnclick = $sUrl;
				$sTarget = false;
				$sUrl = '#false';
			}

			return '<a' . ($sClass ? ' class="' . $sClass . '"' : '') . ' href="' . clsString::escapeHtml($sUrl) . '"' . ($sTarget ? ' target="' . $sTarget . '"' : '') . ($sTitle ? ' title="' . clsString::escapeHtml($sTitle) . '"' : '') . ($sOnclick ? ' onclick="' . clsString::escapeHtml($sOnclick) . '"' : '') . '>';
		}

		public static function getMeta(mixed $aMetas, string $sName)
		{
			if(is_string($aMetas))
			{
				$aMetas = static::getMetas($aMetas);
			}

			if(is_array($aMetas))
			{
				foreach($aMetas as $aMeta)
				{
					if(!empty($aMeta['name']) && clsString::isEqual($aMeta['name'], $sName))
					{
						return $aMeta['content'] ?? '';
					}
					elseif(!empty($aMeta['http-equiv']) && clsString::isEqual($aMeta['http-equiv'], $sName))
					{
						return $aMeta['content'] ?? '';
					}
					elseif(!empty($aMeta['property']) && clsString::isEqual($aMeta['property'], $sName))
					{
						return $aMeta['content'] ?? '';
					}
					elseif(clsString::isEqual('charset', $sName) && !empty($aMeta['charset']))
					{
						return $aMeta['charset'];
					}
				}
			}

			return '';
		}

		public static function getMetas(mixed $sHtml)
		{
			$aMetas = [];
			$aMatches = [];

			if(is_string($sHtml))
			{
				preg_match_all('/<meta([^>]+)>/i', $sHtml, $aMatches);

				foreach($aMatches[0] as $sMatch)
				{
					$aMeta = [
						'charset' => static::getAttributeValue($sMatch, 'charset'),
						'content' => static::getAttributeValue($sMatch, 'content'),
						'http-equiv' => static::getAttributeValue($sMatch, 'http-equiv'),
						'name' => static::getAttributeValue($sMatch, 'name'),
						'property' => static::getAttributeValue($sMatch, 'property'),
					];

					$aMetas[] = $aMeta;
				}
			}

			return $aMetas;
		}

		// https://owlcarousel2.github.io/OwlCarousel2/docs/api-options.html
		public static function getOwlCarousel(array $aSlides, array $aOwlData = [], array $aParams = [])
		{
			$aOwlData = array_merge([
				'autoplay' => true, // true|false
				'autoplayTimeout' => 5000, // Milliseconds
				'autoplayHoverPause' => true,
				'dots' => false,
				'items' => 1,
				'navText' => ['<span' . fa6('fa-chevron-left', 30) . '></span>', t('<span' . fa6('fa-chevron-right', 30) . '></span>')],
				'rewind' => false,
			], $aOwlData);

			$sHtml = '<div class="web-slider owl-carousel ' . trim(empty($aParams['class']) ? 'w300-slides-1 w600-slides-2 w900-slides-3 w1200-slides-4' : $aParams['class']) .  '" id="' . clsString::escapeHtml(empty($aParams['id']) ? 'owl-carousel-' . clsRandom::getCode(32) : $aParams['id']) . '" owl-data="' . clsString::escapeHtml($aOwlData) . '">';

			foreach($aSlides as $sSlide)
			{
				$sHtml .= '<div class="web-slide">' . $sSlide . '</div>';
			}

			$sHtml .= '</div>';

			return $sHtml;
		}

		public static function getPhone(?string $sValue)
		{
			if(!empty($sValue))
			{
				return '<a href="tel:00' . clsString::toPhone($sValue, false) . '">' . clsString::toPhone($sValue, true) . '</a>';
			}

			return '';
		}

		public static function getRecordStatus(int $iValue)
		{
			if(in_array($iValue, array(0, 1, 2, 3, 4, 5, 6, 7, 8, 9)))
			{
				return clsLanguage::getHtml(false, 'RECORD_STATUS:' . $iValue);
			}

			return '';
		}

		public static function getRecordStatusIcon(int $iValue)
		{
			if(is_zero($iValue))
			{
				return '<i class="fas fa-window-close"></i>';
			}
			elseif(is_one($iValue))
			{
				return '<i class="fas fa-check-square"></i>';
			}
			elseif(is_two($iValue))
			{
				return '<i class="fas fa-eye-slash"></i>';
			}
			elseif(is_nine($iValue))
			{
				return '<i class="fas fa-trash"></i>';
			}

			return '';
		}

		public static function getResponsiveImage(array $aImages, string $sImageAlt = '', string $sImageAlign = '')
		{
			$aSizes = [300, 400, 600, 900, 1200];

			foreach($aSizes as $iSize);
			{
				if(empty($aImages[$iSize]))
				{
					clsDebug::quit('No image set for index: ' . $iSize, __FILE__, __LINE__);
				}
			}

			return '<img' . ($sImageAlign ? ' align="' . $sImageAlign . '"' : '') . ($sImageAlt ? ' alt="' . $sImageAlt . '"' : '') . ' height="100%" sizes="' . (empty($aImages[2000]) ? '' : '(min-width: 2020px) 2000px, ') . (empty($aImages[1600]) ? '' : '(min-width: 1620px) 1600px, ') . '(min-width: 1220px) 1200px, (min-width: 920px) 900px, (min-width: 620px) 600px, (min-width: 400px) 400px, 300px" src="' . clsString::escapeHtml($aImages['300']) . '" srcset="' . clsString::escapeHtml($aImages['300']) . ' 300w, ' . clsString::escapeHtml($aImages['400']) . ' 400w, ' . clsString::escapeHtml($aImages['600']) . ' 600w, ' . clsString::escapeHtml($aImages['900']) . ' 900w, ' . clsString::escapeHtml($aImages['1200']) . ' 1200w' . (empty($aImages[2000]) ? '' : ', ' . clsString::escapeHtml($aImages['1600']) . ' 1600w') . (empty($aImages[2000]) ? '' : ', ' . clsString::escapeHtml($aImages['2000']) . ' 2000w') . '" width="100%">';
		}

		public static function getShareIcons(array $aPlatforms, string $sUrl, string $sText = '')
		{
			$sHtml = '<div class="web-share">';

			foreach($aPlatforms as $sPlatform)
			{
				if(in_array($sPlatform, ['email', 'mail', 'mailto']))
				{
					$sHtml .= '<a class="share share-mail" href="' . clsString::escapeHtml('mailto:?subject=' . clsString::escapeUrl($sText) . '&body=' . clsString::escapeUrl($sUrl)) . '" rel="nofollow noopener noreferrer" target="_blank" title="' . h('Share by mail') . '"></a>';
				}
				elseif($sPlatform == 'facebook')
				{
					$sHtml .= '<a class="share share-facebook" href="' . clsString::escapeHtml('https://www.facebook.com/sharer/sharer.php?u=' . clsString::escapeUrl($sUrl)) . '" rel="nofollow noopener noreferrer" target="_blank" title="' . h('Share on Facebook') . '"></a>';
				}
				elseif(clsUser::getId() && ($sPlatform == 'favorite'))
				{
					$sHtml .= '<a class="share share-favorite' . (clsUser::isFavoriteUrl($sUrl) ? ' active' : '') . '" title="' . h('Mark as favorite') . '" favorite-url="' . clsString::escapeHtml($sUrl) . '" onclick="javascript: JS_WEBSITE.setFavorite(\'' . clsString::escapeHtml($sUrl) . '\');"></a>';
				}
				elseif($sPlatform == 'tumblr')
				{
					$sHtml .= '<a class="share share-tumblr" href="' . clsString::escapeHtml('https://www.tumblr.com/share?v=3&u=' . clsString::escapeUrl($sUrl) . '&t=' . clsString::escapeUrl($sText)) . '" rel="nofollow noopener noreferrer" target="_blank" title="' . h('Share on Tumblr') . '"></a>';
				}
				elseif($sPlatform == 'twitter')
				{
					$sHtml .= '<a class="share share-twitter" href="' . clsString::escapeHtml('http://twitter.com/share?text=' . clsString::escapeUrl($sText) . '&url=' . clsString::escapeUrl($sUrl)) . '" rel="nofollow noopener noreferrer" target="_blank" title="' . h('Share on Twitter') . '"></a>';
				}
				elseif($sPlatform == 'whatsapp')
				{
					$sHtml .= '<a class="share share-whatsapp" href="' . clsString::escapeHtml('whatsapp://send?text=' . clsString::escapeUrl($sText) . '%0A%0A' . clsString::escapeUrl($sUrl)) . '" rel="nofollow noopener noreferrer" target="_blank" title="' . h('Share on WhatsApp') . '"></a>';
				}
			}

			$sHtml .= '</div>';

			return $sHtml;
		}

		public static function getUrl(?string $sValue, array|string $sTarget = '_blank')
		{
			if(!empty($sValue))
			{
				$sValue = clsString::toLowercase($sValue);
				return '<a href="' . clsString::escapeHtml($sValue) . '"' . ($sTarget ? ' target="' . clsString::escapeHtml($sTarget, false) . '"' : '') . '>' . clsString::escapeHtml($sValue) . '</a>';
			}

			return '';
		}

		public static function getVideoCode(string $sVideoUrl, int|false|null $iVideoWidth = false, int|false|null $iVideoHeight = false)
		{
			$a = parse_url($sVideoUrl);

			if(!empty($a['host']))
			{
				if(clsString::getOffset($a['host'], 'youtu') !== false)
				{
					$sVideoUrl = clsUrl::fixYoutubeLink($sVideoUrl);
					$sVideoUrl = clsString::replace('/v/', '/embed/', $sVideoUrl);

					return '<iframe' . (empty($iVideoWidth) ? '' : ' width="' . $iVideoWidth . '"') . '' . (empty($iVideoHeight) ? '' : ' height="' . $iVideoHeight . '"') . ' src="' . clsString::escapeHtml($sVideoUrl) . '" frameborder="0"></iframe>';
				}
				elseif(clsString::getOffset($a['host'], 'vimeo') !== false)
				{
					$sVideoUrl = clsUrl::fixVimeoLink($sVideoUrl);

					return '<iframe' . (empty($iVideoWidth) ? '' : ' width="' . $iVideoWidth . '"') . '' . (empty($iVideoHeight) ? '' : ' height="' . $iVideoHeight . '"') . ' src="' . clsString::escapeHtml($sVideoUrl) . '" frameborder="0"></iframe>';
				}
				else
				{
					$iOffset = clsString::getOffset($sVideoUrl, '?');

					if($iOffset !== false)
					{
						$sUrl = clsString::getSubstring($sVideoUrl, 0, $iOffset);
						$sVideoExtension = clsFile::getExtension($sUrl);
					}
					else
					{
						$sVideoExtension = clsFile::getExtension($sVideoUrl);
					}

					if(in_array($sVideoExtension, array('avi', 'mpg', 'mpeg', 'wmv', 'asf'))) // windows media player movies
					{
						$sHtml = '<object' . (empty($iVideoWidth) ? '' : ' width="' . $iVideoWidth . '"') . '' . (empty($iVideoHeight) ? '' : ' height="' . $iVideoHeight . '"') . ' type="video/x-ms-asf" url="' . clsString::escapeHtml($sVideoUrl) . '" data="' . clsString::escapeHtml($sVideoUrl) . '" classid="CLSID:6BF52A52-394A-11d3-B153-00C04F79FAA6">';
						$sHtml .= '<param name="filename" value="' . clsString::escapeHtml($sVideoUrl) . '">';
						$sHtml .= '<param name="autostart" value="1">';
						$sHtml .= '<param name="uimode" value="full">';
						$sHtml .= '<param name="autosize" value="1">';
						$sHtml .= '<param name="playcount" value="1">';
						$sHtml .= '<embed type="application/x-mplayer2" src="' . clsString::escapeHtml($sVideoUrl) . '"' . (empty($iVideoWidth) ? '' : ' width="' . $iVideoWidth . '"') . '' . (empty($iVideoHeight) ? '' : ' height="' . $iVideoHeight . '"') . ' autostart="true" showcontrols="true" pluginspage="http://www.microsoft.com/Windows/MediaPlayer/"></embed>';
						$sHtml .= '</object>';

						return $sHtml;
					}
					elseif(in_array($sVideoExtension, array('mov', 'qt', 'mp4'))) // quicktime movies
					{
						$sHtml = '<object' . (empty($iVideoWidth) ? '' : ' width="' . $iVideoWidth . '"') . '' . (empty($iVideoHeight) ? '' : ' height="' . $iVideoHeight . '"') . ' classid="clsid:02BF25D5-8C17-4B23-BC80-D3488ABDDC6B" codebase="http://www.apple.com/qtactivex/qtplugin.cab">';
						$sHtml .= '<param name="src" value="' . clsString::escapeHtml($sVideoUrl) . '">';
						$sHtml .= '<param name="controller" value="true">';
						$sHtml .= '</object>';

						return $sHtml;
					}
					elseif(in_array($sVideoExtension, array('swf', 'fla'))) // flash movies
					{
						$sHtml = '<object' . (empty($iVideoWidth) ? '' : ' width="' . $iVideoWidth . '"') . '' . (empty($iVideoHeight) ? '' : ' height="' . $iVideoHeight . '"') . ' classid="clsid:d27cdb6e-ae6d-11cf-96b8-444553540000" codebase="http://fpdownload.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=8,0,0,0">';
						$sHtml .= '<param name="src" value="' . clsString::escapeHtml($sVideoUrl) . '">';
						$sHtml .= '<embed src="' . clsString::escapeHtml($sVideoUrl) . '"' . (empty($iVideoWidth) ? '' : ' width="' . $iVideoWidth . '"') . '' . (empty($iVideoHeight) ? '' : ' height="' . $iVideoHeight . '"') . '></embed>';
						$sHtml .= '</object>';

						return $sHtml;
					}
					else
					{
						return '<a href="' . clsString::escapeHtml($sVideoUrl) . '">' . clsString::escapeHtml($sVideoUrl) . '</a>';
					}
				}
			}
		}

		public static function insertImage(string $sHtml, string $sImageUrl, string $sAlign = 'left', int|false $iWidth = false, int|false $iHeight = false, string|false $sImageAltText = false, string|bool $sImageLink = false, string|bool $sImageLinkTarget = false, array $aTags = array('p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'))
		{
			$sImageHtml = '<img alt="' . (($sImageAltText === false) ? '' : clsString::escapeHtml($sImageAltText)) . '" border="0"';

			if($iWidth > 0)
			{
				$sImageHtml .= ' width="' . clsString::escapeHtml($iWidth) . '"';
			}

			if($iHeight > 0)
			{
				$sImageHtml .= ' height="' . clsString::escapeHtml($iHeight) . '"';
			}


			if(strcasecmp($sAlign, 'left') === 0)
			{
				$sImageHtml .= ' class="inline inline-left" align="left"';
			}
			else
			{
				$sImageHtml .= ' class="inline inline-right" align="right"';
			}


			$sImageHtml .= ' src="' . clsString::escapeHtml($sImageUrl) . '">';


			if($sImageLink || $sImageLinkTarget)
			{
				if($sImageLink === true)
				{
					$sImageLink = $sImageUrl;
				}

				if($sImageLinkTarget === true)
				{
					$sImageLinkTarget = 'shadowbox';
				}

				$sImageHtml = '<a href="' . clsString::escapeHtml($sImageLink ? $sImageLink : $sImageUrl) . '"' . ($sImageLinkTarget ? ' target="' . clsString::escapeHtml($sImageLinkTarget) . '"' : '') . '>' . $sImageHtml . '</a>';
			}


			// HTML should not start with real text
			if(preg_match('/[^a-zA-Z0-9]/', clsString::getSubstring($sHtml, 0, 1)))
			{
				$sHtmlLowercase = clsString::toLowercase($sHtml);

				$iTagOffset = 0;
				$sTagName = '';

				foreach($aTags as $k => $sTag)
				{
					$sTag = clsString::toLowercase($sTag);

					if($k)
					{
						$iOffset = clsString::getOffset($sHtmlLowercase, '<' . $sTag);

						if($iTagOffset > $iOffset)
						{
							$iTagOffset = $iOffset;
							$sTagName = $sTag;
						}
					}
					else
					{
						$iTagOffset = clsString::getOffset($sHtmlLowercase, '<' . $sTag);
						$sTagName = $sTag;
					}
				}

				if($sTagName)
				{
					// Find '>' so you know where to insert the image
					$iOffset = clsString::getOffset($sHtmlLowercase, '>', $iTagOffset);

					if($iOffset !== false)
					{
						return clsString::getSubstring($sHtml, 0, $iOffset + 1) . $sImageHtml . clsString::getSubstring($sHtml, $iOffset + 1);
					}
				}
			}

			return $sImageHtml . $sHtml;
		}

		public static function limit(string $sString, int $iMaxStringLength = 0, string $sStringEnd = '..')
		{
			if($iMaxStringLength > 0)
			{
				if(clsString::getLength($sString) > $iMaxStringLength)
				{
					$iMaxStringLength -= clsString::getLength($sStringEnd);

					$aMatches = [];
					$sExpr = '/(<\/?([a-zA-Z0-9]+)([^>]*)>|([&][a-zA-Z0-9]+[;]))/i';
					preg_match_all($sExpr, $sString, $aMatches);

					$aTagStack = [];
					$iLength = 0;

					$sHtml = '';

					foreach($aMatches[1] as $k => $sTagCode)
					{
						if($iLength < $iMaxStringLength)
						{
							if(clsString::getSubstring($sTagCode, 0, 1) == '&')
							{
								$iPos = clsString::getOffset($sString, $sTagCode);
								$sBuffer = clsString::getSubstring($sString, 0, $iPos);
								$sString = clsString::getSubstring($sString, $iPos + clsString::getLength($sTagCode));

								$iBufferLength = clsString::getLength($sBuffer);

								if(($iMaxStringLength - $iLength) <= $iBufferLength)
								{
									$sHtml .= clsString::getSubstring($sBuffer, 0, ($iMaxStringLength - $iLength)) . $sStringEnd;
									$iLength = $iMaxStringLength;
								}
								else
								{
									$sHtml .= $sBuffer;
									$iLength += $iBufferLength;

									$sHtml .= $sTagCode;
									$iLength += 1;
								}
							}
							else
							{
								$sTagName = clsString::toLowercase($aMatches[2][$k]);

								if(clsString::getSubstring($sTagCode, 0, 2) == '</')
								{
									$iPos = clsString::getOffset($sString, $sTagCode);
									$sBuffer = clsString::getSubstring($sString, 0, $iPos);
									$sString = clsString::getSubstring($sString, $iPos + clsString::getLength($sTagCode));

									$iBufferLength = clsString::getLength($sBuffer);

									if(($iMaxStringLength - $iLength) <= $iBufferLength)
									{
										$sHtml .= clsString::getSubstring($sBuffer, 0, ($iMaxStringLength - $iLength)) . $sStringEnd;
										$iLength = $iMaxStringLength;
									}
									else
									{
										$sHtml .= $sBuffer;
										$iLength += $iBufferLength;
									}

									$sHtml .= $sTagCode;

									if(clsString::isEqual($sTagName, $aTagStack[sizeof($aTagStack) - 1]))
									{
										array_pop($aTagStack);
									}
								}
								else
								{
									$iPos = clsString::getOffset($sString, $sTagCode);
									$sBuffer = clsString::getSubstring($sString, 0, $iPos);
									$sString = clsString::getSubstring($sString, $iPos + clsString::getLength($sTagCode));

									$iBufferLength = clsString::getLength($sBuffer);

									if(($iMaxStringLength - $iLength) <= $iBufferLength)
									{
										$sHtml .= clsString::getSubstring($sBuffer, 0, ($iMaxStringLength - $iLength)) . $sStringEnd;
										$iLength = $iMaxStringLength;
									}
									else
									{
										$sHtml .= $sBuffer;
										$iLength += $iBufferLength;

										$sHtml .= $sTagCode;
									}


									if(!in_array($sTagName, array('br', 'hr', 'img', 'input', 'link', 'meta', 'param')))
									{
										array_push($aTagStack, $sTagName);
									}
								}
							}
						}
						else
						{
							while($sTagName = array_pop($aTagStack))
							{
								$sHtml .= '</' . $sTagName . '>';
							}

							break;
						}
					}

					return $sHtml;
				}
			}

			return $sString;
		}

		public static function markKeywords(string $sHtml, array $aKeywords = [], string $sClass = 'keyword')
		{
			if($aKeywords)
			{
				foreach($aKeywords as $sKeyword)
				{
					$sHtml = str_replace($sKeyword, '<span class="' . $sClass . '">' . $sKeyword . '</span>', $sHtml);
				}
			}

			return $sHtml;
		}

		public static function optimize(string $sData, bool $bExtreme = true)
		{
			// Remove xHTML syntax (force HTML valid code)
			$sData = self::fixXhtml($sData);
			$sData = self::fixHtml($sData);

			// Fix URLs
			$sData = self::fixRelativeUrls($sData);
			$sData = self::fixInternalUrls($sData);

			$sData = self::fixYoutubeLinks($sData);
			$sData = self::fixGoogleMapsLinks($sData);

			// Protect e-mailaddresses against cralers
			$sData = self::fixEmails($sData);

			if($bExtreme)
			{
				// Add rel="nofollow" and target="_blank" to external links
				$sData = self::fixExternalUrls($sData);
			}

			// @Fontkit fix for FireFox and IE
			$aHttpHost = explode('.', $_SERVER['HTTP_HOST']);

			if(defined('ROOT_URL') && (sizeof($aHttpHost) == 2))
			{
				$sData = clsString::replace('<link href="' . ROOT_URL, '<link href="', $sData);
			}

			// Optimize /data/ files
			$bFixDataPath = false;

			if($bFixDataPath)
			{
				$sExpr = '/\/data\/([a-zA-Z0-9\-]{16,16})\/([^"\']+)\.([a-zA-Z0-9]+)/';
				$sData = preg_replace($sExpr, '/data/$1.$3', $sData);
			}

			return $sData;
		}

		public static function optimizeWYSIWYG(string $sHtml)
		{
			// Remove xHTML syntax (force HTML valid code)
			$sHtml = self::fixXhtml($sHtml);
			$sHtml = self::fixHtml($sHtml);

			$sHtml = self::fixYoutubeLinks($sHtml);
			$sHtml = self::fixGoogleMapsLinks($sHtml);

			// Protect e-mailaddresses against cralers
			$sHtml = self::fixEmails($sHtml);

			// Fix relative URLs
			$sHtml = clsString::replace('../', ROOT_URL . '/', $sHtml);

			// Remove excessive whitespace
			$sHtml = clsString::trimLines($sHtml, true);

			return $sHtml;
		}

		public static function output(string $sHtml)
		{
			clsFile::output($sHtml, '.html');
		}

		public static function removeTags(string $sData, mixed $aTagNames = array('span'))
		{
			if(!is_array($aTagNames))
			{
				$aTagNames = array($aTagNames);
			}

			$s = $sData;

			foreach($aTagNames as $sTagName)
			{
				$s = clsString::replace(array('<' . $sTagName . '>', '</' . $sTagName . '>'), '', $s);

				preg_match_all('/(<' . $sTagName . '([^>]*)>)/i', $s, $aMatches);

				foreach($aMatches[0] as $v)
				{
					$s = clsString::replace($v, '', $s);
				}
			}

			return $s;
		}

		public static function parseSnippets(?string $sHtml, string $sScope, array $aParams = [])
		{
			$sSnippetPath = '/snippets/' . $sScope;

			if(empty($sHtml))
			{
				return $sHtml;
			}

			$aSnippets = [];
			$iOffset = 0;

			while($iOffset = stripos($sHtml, '[snippet]', $iOffset))
			{
				if($iOffset2 = stripos($sHtml, '[/snippet]', $iOffset))
				{
					$aSnippets[] = substr($sHtml, $iOffset, ($iOffset2 + 10) - $iOffset);
					$iOffset = $iOffset2 + 10;
				}
				else
				{
					break;
				}
			}

			if($aSnippets)
			{
				$aSnippets = array_unique($aSnippets);

				foreach($aSnippets as $sSnippet)
				{
					$sResult = '';

					if($aSnippetParams = @json_decode(trim(substr($sSnippet, 9, -10)), true) ?: [])
					{
						if(!empty($aSnippetParams['name']))
						{
							$sSnippetFile = $sSnippetPath . '/' . clsString::toSlug($aSnippetParams['name']) . '.php';

							if($sSnippetFile = clsFile::getAbsolutePath($sSnippetFile, true))
							{
								$sResult = clsFile::load($sSnippetFile, array_merge($aParams, $aSnippetParams));
							}
							elseif(DEBUG_MODE > 5)
							{
								$sSnippetFile = $sSnippetPath . '/debug.php';

								if($sSnippetFile = clsFile::getAbsolutePath($sSnippetFile, true))
								{
									$sResult = clsFile::load($sSnippetFile, array_merge($aParams, $aSnippetParams));
								}
							}
						}
					}

					$sHtml = str_replace($sSnippet, (is_string($sResult) ? $sResult : ''), $sHtml);
				}
			}

			return $sHtml;
		}

		public static function parseTag(string $sTag, bool $bLowerCase = true)
		{
			$aTag = array(
				'attributes' => [],
				'name' => '',
				'raw' => $sTag,
				'self_closing' => false,
			);

			if(clsString::startsWith($sTag, '<') && clsString::endsWith($sTag, '>'))
			{
				$sTag = trim(substr($sTag, 1, -1));

				// See if tag is self-closing
				if(clsString::getLastChar($sTag) == '/')
				{
					$aTag['self_closing'] = true;
					$sTag = trim(substr($sTag, 0, -1));
				}

				// Find tag name
				if($iOffset = strpos($sTag, ' '))
				{
					$sName = substr($sTag, 0, $iOffset);
					$aTag['name'] = ($bLowerCase ? strtolower($sName) : $sName);
					$sTag = trim(substr($sTag, $iOffset));
				}
				else
				{
					$aTag['name'] = $sTag;
					$sTag = '';
				}

				// Find attributes
				while($sTag)
				{
					$a = [];

					if(preg_match('/^([a-zA-Z0-9\-_:]+)[ ]*[=][ ]*["]([^"]+)["](.*)/', $sTag, $a)) // Match: attribute="value"
					{
						$sName = ($bLowerCase ? strtolower($a[1]) : $a[1]);
						$sValue = trim($a[2]);

						$aTag['attributes'][$sName] = $sValue;
						$sTag = (empty($a[3]) ? '' : trim($a[3]));
					}
					elseif(preg_match('/^([a-zA-Z0-9\-_:]+)[ ]*[=][ ]*[\']([^\']+)[\'](.*)/', $sTag, $a)) // Match: attribute='value'
					{
						$sName = ($bLowerCase ? strtolower($a[1]) : $a[1]);
						$sValue = trim($a[2]);

						$aTag['attributes'][$sName] = $sValue;
						$sTag = (empty($a[3]) ? '' : trim($a[3]));
					}
					elseif(preg_match('/^([a-zA-Z0-9\-_:]+)[ ]*[=][ ]*([a-zA-Z0-9_]+)(.*)/', $sTag, $a)) // Match: attribute=value
					{
						$sName = ($bLowerCase ? strtolower($a[1]) : $a[1]);
						$sValue = trim($a[2]);

						$aTag['attributes'][$sName] = $sValue;
						$sTag = (empty($a[3]) ? '' : trim($a[3]));
					}
					elseif(preg_match('/^([a-zA-Z0-9\-_:]+)[ ](.*)/', $sTag, $a)) // Match: attribute
					{
						$sName = ($bLowerCase ? strtolower($a[1]) : $a[1]);

						$aTag['attributes'][$sName] = '';
						$sTag = (empty($a[2]) ? '' : trim($a[2]));
					}
					else
					{
						$sTag = '';
					}
				}
			}

			return $aTag;
		}

		public static function toPdf(string $sHtml, string|false $sFileName = false, mixed $aParams = [], bool $bDebug = false)
		{
			require_once('php/external/html2pdf/html2pdf.class.php');
			set_time_limit(600);

			if(!is_array($aParams))
			{
				$bDebug = !empty($aParams);
				$aParams = [];
			}

			try
			{
				$aParams['charset'] = 'UTF-8'; // ((array_key_exists('unicode', $aParams) && (strcasecmp($aParams['charset'], 'UTF-8') === 0)) ? 'UTF-8' : 'ISO-8859-15');
				$aParams['unicode'] = (strcasecmp($aParams['charset'], 'UTF-8') === 0);

				if(array_key_exists('margin', $aParams))
				{
					$aPdfMarges[0] = (empty($aParams['margin']['left']) ? 0 : intval($aParams['margin']['left']));
					$aPdfMarges[1] = (empty($aParams['margin']['top']) ? 0 : intval($aParams['margin']['top']));
					$aPdfMarges[2] = (empty($aParams['margin']['right']) ? 0 : intval($aParams['margin']['right']));
					$aPdfMarges[3] = (empty($aParams['margin']['bottom']) ? 0 : intval($aParams['margin']['bottom']));
				}
				else
				{
					$aPdfMarges = array(5, 5, 5, 8); // Default paddings
				}

				$oPdf = new HTML2PDF('P', 'A4', 'nl', $aParams['unicode'], $aParams['charset'], $aPdfMarges);

				if($bDebug)
				{
					$oPdf->setModeDebug();
				}

				$oPdf->setTestTdInOnePage(false);
				$oPdf->pdf->SetDisplayMode('fullpage');

				$oPdf->setDefaultFont('Arial');
				$oPdf->writeHTML($sHtml, $bDebug);

				if((clsString::getOffset($sFileName, '/') === false) && (clsString::getOffset($sFileName, '\\') === false))
				{
					// Download file
					$oPdf->Output($sFileName, 'D');
					exit;
				}
				else
				{
					// Save file on server
					$oPdf->Output($sFileName, 'F');
					chmod($sFileName, 0777);
				}

				return true;
			}
			catch(HTML2PDF_exception $e)
			{
				clsDebug::warning((string) $e, __FILE__, __LINE__);
				clsDebug::notice($sHtml, __FILE__, __LINE__);

				echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
				echo $e;
				echo "<br><br><br><br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
				echo '<code>' . htmlspecialchars($sHtml) . '</code>';
				exit;
			}
		}
	}
