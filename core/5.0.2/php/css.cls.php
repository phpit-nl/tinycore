<?php

	class clsCss
	{
		public static function getColors(?array $aCssFiles = null)
		{
			$aColors = [];

			if(!is_array($aCssFiles))
			{
				$aCssFiles = ['/templates/core/css/core/001 - variables.css', '/templates/default/css/core/001 - variables.css'];
			}

			foreach($aCssFiles as $sCssFile)
			{
				if($sFilePath = clsFile::getAbsolutePath($sCssFile, true))
				{
					if($sFileData = file_get_contents($sFilePath))
					{
						// Strip comments
						while(($iCommentStart = strpos($sFileData, '/*')) !== false)
						{
							if($iCommentEnd = strpos($sFileData, '*/', $iCommentStart))
							{
								$sFileData = substr($sFileData, 0, $iCommentStart) . substr($sFileData, $iCommentEnd);
							}
							else
							{
								$sFileData = substr($sFileData, 0, $iCommentStart);
							}
						}

						if($aLines = explode("\n", str_replace([" ", "\r", "\t"], '', $sFileData)))
						{
							foreach($aLines as $sLine)
							{
								if($sLine && clsString::startsWith($sLine, '--color-') && clsString::endsWith($sLine, ';'))
								{
									list($sKey, $sValue) = explode(':', substr($sLine, 2, -1));

									$sKey = trim($sKey);
									$sValue = trim($sValue);

									if(clsSyntax::isSlug($sKey) && clsSyntax::isColor($sValue))
									{
										$aColors[$sKey] = $sValue;
									}
								}
							}
						}
					}
				}
			}

			return $aColors;
		}

		public static function fixCssCalc(string $sData)
		{
			if((strcmp(clsBrowser::getCode(), 'edge') === 0))
			{
				$sData = str_replace('calc(100%', 'calc(99.99%', $sData);
				$sData = str_replace('calc((100%', 'calc((99.99%', $sData);
				$sData = str_replace('calc(((100%', 'calc(((99.99%', $sData);
				$sData = str_replace('calc((((100%', 'calc((((99.99%', $sData);
			}
			elseif((strcmp(clsBrowser::getCode(), 'msie') === 0))
			{
				$sData = str_replace('calc(100%', 'calc(99.99%', $sData);
				$sData = str_replace('calc((100%', 'calc((99.99%', $sData);
				$sData = str_replace('calc(((100%', 'calc(((99.99%', $sData);
				$sData = str_replace('calc((((100%', 'calc((((99.99%', $sData);
			}

			return $sData;
		}

		public static function getCssBorderRadius(array|int|false $iLeftTop = false, array|int|false $iRightTop = false, array|int|false $iRightBottom = false, array|int|false $iLeftBottom = false)
		{
			$sBrowserName = self::getName();
			$iBrowserVersion = self::getVersion();

			$sCssCode = '';

			if(in_array($sBrowserName, ['chrome', 'safari']))
			{
				if(is_array($iLeftTop))
				{
					$sCssCode .= '-webkit-border-top-left-radius: ' . $iLeftTop[0] . 'px ' . $iLeftTop[1] . 'px;' . LF;
				}
				elseif($iLeftTop !== false)
				{
					$sCssCode .= '-webkit-border-top-left-radius: ' . $iLeftTop . 'px;' . LF;
				}

				if(is_array($iRightTop))
				{
					$sCssCode .= '-webkit-border-top-right-radius: ' . $iRightTop[0] . 'px ' . $iRightTop[1] . 'px;' . LF;
				}
				elseif($iRightTop !== false)
				{
					$sCssCode .= '-webkit-border-top-right-radius: ' . $iRightTop . 'px;' . LF;
				}

				if(is_array($iRightBottom))
				{
					$sCssCode .= '-webkit-border-bottom-right-radius: ' . $iRightBottom[0] . 'px ' . $iRightBottom[1] . 'px;' . LF;
				}
				elseif($iRightBottom !== false)
				{
					$sCssCode .= '-webkit-border-bottom-right-radius: ' . $iRightBottom . 'px;' . LF;
				}

				if(is_array($iLeftBottom))
				{
					$sCssCode .= '-webkit-border-bottom-left-radius: ' . $iLeftBottom[0] . 'px ' . $iLeftBottom[1] . 'px;' . LF;
				}
				elseif($iLeftBottom !== false)
				{
					$sCssCode .= '-webkit-border-bottom-left-radius: ' . $iLeftBottom . 'px;' . LF;
				}
			}
			elseif(in_array($sBrowserName, ['firefox']))
			{
				if(is_array($iLeftTop))
				{
					$sCssCode .= '-moz-border-radius-topleft: ' . $iLeftTop[0] . 'px ' . $iLeftTop[1] . 'px;' . LF;
				}
				elseif($iLeftTop !== false)
				{
					$sCssCode .= '-moz-border-radius-topleft: ' . $iLeftTop . 'px;' . LF;
				}

				if(is_array($iRightTop))
				{
					$sCssCode .= '-moz-border-radius-topright: ' . $iRightTop[0] . 'px ' . $iRightTop[1] . 'px;' . LF;
				}
				elseif($iRightTop !== false)
				{
					$sCssCode .= '-moz-border-radius-topright: ' . $iRightTop . 'px;' . LF;
				}

				if(is_array($iRightBottom))
				{
					$sCssCode .= '-moz-border-radius-bottomright: ' . $iRightBottom[0] . 'px ' . $iRightBottom[1] . 'px;' . LF;
				}
				elseif($iRightBottom !== false)
				{
					$sCssCode .= '-moz-border-radius-bottomright: ' . $iRightBottom . 'px;' . LF;
				}

				if(is_array($iLeftBottom))
				{
					$sCssCode .= '-moz-border-radius-bottomleft: ' . $iLeftBottom[0] . 'px ' . $iLeftBottom[1] . 'px;' . LF;
				}
				elseif($iLeftBottom !== false)
				{
					$sCssCode .= '-moz-border-radius-bottomleft: ' . $iLeftBottom . 'px;' . LF;
				}
			}
			elseif(in_array($sBrowserName, ['msie']))
			{
				if(is_array($iLeftTop))
				{
					$sCssCode .= '-ms-border-top-left-radius: ' . $iLeftTop[0] . 'px ' . $iLeftTop[1] . 'px;' . LF;
				}
				elseif($iLeftTop !== false)
				{
					$sCssCode .= '-ms-border-top-left-radius: ' . $iLeftTop . 'px;' . LF;
				}

				if(is_array($iRightTop))
				{
					$sCssCode .= '-ms-border-top-right-radius: ' . $iRightTop[0] . 'px ' . $iRightTop[1] . 'px;' . LF;
				}
				elseif($iRightTop !== false)
				{
					$sCssCode .= '-ms-border-top-right-radius: ' . $iRightTop . 'px;' . LF;
				}

				if(is_array($iRightBottom))
				{
					$sCssCode .= '-ms-border-bottom-right-radius: ' . $iRightBottom[0] . 'px ' . $iRightBottom[1] . 'px;' . LF;
				}
				elseif($iRightBottom !== false)
				{
					$sCssCode .= '-ms-border-bottom-right-radius: ' . $iRightBottom . 'px;' . LF;
				}

				if(is_array($iLeftBottom))
				{
					$sCssCode .= '-ms-border-bottom-left-radius: ' . $iLeftBottom[0] . 'px ' . $iLeftBottom[1] . 'px;' . LF;
				}
				elseif($iLeftBottom !== false)
				{
					$sCssCode .= '-ms-border-bottom-left-radius: ' . $iLeftBottom . 'px;' . LF;
				}
			}
			elseif(in_array($sBrowserName, ['opera']))
			{
				if(is_array($iLeftTop))
				{
					$sCssCode .= '-o-border-top-left-radius: ' . $iLeftTop[0] . 'px ' . $iLeftTop[1] . 'px;' . LF;
				}
				elseif($iLeftTop !== false)
				{
					$sCssCode .= '-o-border-top-left-radius: ' . $iLeftTop . 'px;' . LF;
				}

				if(is_array($iRightTop))
				{
					$sCssCode .= '-o-border-top-right-radius: ' . $iRightTop[0] . 'px ' . $iRightTop[1] . 'px;' . LF;
				}
				elseif($iRightTop !== false)
				{
					$sCssCode .= '-o-border-top-right-radius: ' . $iRightTop . 'px;' . LF;
				}

				if(is_array($iRightBottom))
				{
					$sCssCode .= '-o-border-bottom-right-radius: ' . $iRightBottom[0] . 'px ' . $iRightBottom[1] . 'px;' . LF;
				}
				elseif($iRightBottom !== false)
				{
					$sCssCode .= '-o-border-bottom-right-radius: ' . $iRightBottom . 'px;' . LF;
				}

				if(is_array($iLeftBottom))
				{
					$sCssCode .= '-o-border-bottom-left-radius: ' . $iLeftBottom[0] . 'px ' . $iLeftBottom[1] . 'px;' . LF;
				}
				elseif($iLeftBottom !== false)
				{
					$sCssCode .= '-o-border-bottom-left-radius: ' . $iLeftBottom . 'px;' . LF;
				}
			}

			if(is_array($iLeftTop))
			{
				$sCssCode .= 'border-top-left-radius: ' . $iLeftTop[0] . 'px ' . $iLeftTop[1] . 'px;' . LF;
			}
			elseif($iLeftTop !== false)
			{
				$sCssCode .= 'border-top-left-radius: ' . $iLeftTop . 'px;' . LF;
			}

			if(is_array($iRightTop))
			{
				$sCssCode .= 'border-top-right-radius: ' . $iRightTop[0] . 'px ' . $iRightTop[1] . 'px;' . LF;
			}
			elseif($iRightTop !== false)
			{
				$sCssCode .= 'border-top-right-radius: ' . $iRightTop . 'px;' . LF;
			}

			if(is_array($iRightBottom))
			{
				$sCssCode .= 'border-bottom-right-radius: ' . $iRightBottom[0] . 'px ' . $iRightBottom[1] . 'px;' . LF;
			}
			elseif($iRightBottom !== false)
			{
				$sCssCode .= 'border-bottom-right-radius: ' . $iRightBottom . 'px;' . LF;
			}

			if(is_array($iLeftBottom))
			{
				$sCssCode .= 'border-bottom-left-radius: ' . $iLeftBottom[0] . 'px ' . $iLeftBottom[1] . 'px;' . LF;
			}
			elseif($iLeftBottom !== false)
			{
				$sCssCode .= 'border-bottom-left-radius: ' . $iLeftBottom . 'px;' . LF;
			}

			return $sCssCode;
		}

		public static function getCssBoxSizing(string $sType = 'border-box')
		{
			$sBrowserName = self::getName();
			$iBrowserVersion = self::getVersion();

			if(clsString::isEqual($sType, 'content-box'))
			{
				return 'box-sizing: content-box !important;';

				if(clsString::isEqual($sBrowserName, 'chrome') && ($iBrowserVersion < 10))
				{
					return '-khtml-box-sizing: content-box !important;';
				}
				elseif(clsString::isEqual($sBrowserName, 'firefox'))
				{
					if(false) // if($iBrowserVersion < 25)
					{
						return '-moz-box-sizing: content-box !important;';
					}
					else
					{
						return 'box-sizing: content-box !important; -moz-box-sizing: content-box !important;';
					}
				}
				elseif(clsString::isEqual($sBrowserName, 'msie'))
				{
					return 'box-sizing: content-box !important; -ms-box-sizing: content-box !important;';
				}
				elseif(clsString::isEqual($sBrowserName, 'safari'))
				{
					return '-webkit-box-sizing: content-box !important;';
				}
				else
				{
					return 'box-sizing: content-box !important;';
				}
			}
			else // if(strcasecmp($sType, 'border-box') === 0)
			{
				return 'box-sizing: border-box !important;';

				if(clsString::isEqual($sBrowserName, 'chrome') && ($iBrowserVersion < 10))
				{
					return '-khtml-box-sizing: border-box !important;';
				}
				elseif(clsString::isEqual($sBrowserName, 'firefox'))
				{
					if(false) // if($iBrowserVersion < 25)
					{
						return '-moz-box-sizing: border-box !important;';
					}
					else
					{
						return 'box-sizing: border-box !important; -moz-box-sizing: border-box !important;';
					}
				}
				elseif(clsString::isEqual($sBrowserName, 'msie'))
				{
					return 'box-sizing: border-box !important; -ms-box-sizing: border-box !important;';
				}
				elseif(clsString::isEqual($sBrowserName, 'safari'))
				{
					return '-webkit-box-sizing: border-box !important;';
				}
				else
				{
					return 'box-sizing: border-box !important;';
				}
			}

			return 'box-sizing: border-box !important;';
		}

		public static function getCssGradient(string $sStartColor, string $sEndColor, bool $bVertical = false)
		{
			$sBrowserName = self::getName();
			$iBrowserVersion = self::getVersion();

			if($bVertical)
			{
				if(clsString::isEqual($sBrowserName, 'chrome'))
				{
					if($iBrowserVersion < 10)
					{
						return 'background: -webkit-gradient(linear, left top, left bottom, color-stop(0%, ' . $sStartColor . '), color-stop(100%, ' . $sEndColor . '));';
					}
					else
					{
						return 'background: -webkit-linear-gradient(top, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%);';
					}
				}
				elseif(clsString::isEqual($sBrowserName, 'firefox'))
				{
					return 'background: -moz-linear-gradient(top, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%);';
				}
				elseif(clsString::isEqual($sBrowserName, 'msie'))
				{
					if($iBrowserVersion < 9)
					{
						return 'filter: progid:DXImageTransform.Microsoft.gradient(startColorstr=\'' . $sStartColor . '\', endColorstr=\'' . $sEndColor . '\', GradientType=0);';
					}
					elseif($iBrowserVersion < 10)
					{
						return 'background: -ms-linear-gradient(top, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%); filter: none;';
					}
					else
					{
						return 'background: -ms-linear-gradient(top, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%);';
					}
				}
				elseif(clsString::isEqual($sBrowserName, 'safari'))
				{
					if($iBrowserVersion < 5)
					{
						return 'background: -webkit-gradient(linear, left top, left bottom, color-stop(0%, ' . $sStartColor . '), color-stop(100%, ' . $sEndColor . '));';
					}
					else
					{
						return 'background: -webkit-linear-gradient(top, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%);';
					}
				}
				elseif(clsString::isEqual($sBrowserName, 'opera'))
				{
					return 'background: -o-linear-gradient(top, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%);';
				}
				else
				{
					return 'background: linear-gradient(to bottom, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%);';
				}
			}
			else
			{
				if(clsString::isEqual($sBrowserName, 'chrome'))
				{
					if($iBrowserVersion < 10)
					{
						return 'background: -webkit-gradient(linear, left top, right top, color-stop(0%, ' . $sStartColor . '), color-stop(100%, ' . $sEndColor . '));';
					}
					else
					{
						return 'background: -webkit-linear-gradient(left, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%);';
					}
				}
				elseif(clsString::isEqual($sBrowserName, 'firefox'))
				{
					return 'background: -moz-linear-gradient(left, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%);';
				}
				elseif(clsString::isEqual($sBrowserName, 'msie'))
				{
					if($iBrowserVersion < 9)
					{
						return 'filter: progid:DXImageTransform.Microsoft.gradient(startColorstr=\'' . $sStartColor . '\', endColorstr=\'' . $sEndColor . '\', GradientType=1);';
					}
					elseif($iBrowserVersion < 10)
					{
						return 'background: -ms-linear-gradient(left, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%); filter: none;';
					}
					else
					{
						return 'background: -ms-linear-gradient(left, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%);';
					}
				}
				elseif(clsString::isEqual($sBrowserName, 'safari'))
				{
					if($iBrowserVersion < 5)
					{
						return 'background: -webkit-gradient(linear, left top, right top, color-stop(0%, ' . $sStartColor . '), color-stop(100%, ' . $sEndColor . '));';
					}
					else
					{
						return 'background: -webkit-linear-gradient(left, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%);';
					}
				}
				elseif(clsString::isEqual($sBrowserName, 'opera'))
				{
					return 'background: -o-linear-gradient(left, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%);';
				}
				else
				{
					return 'background: linear-gradient(to right, ' . $sStartColor . ' 0%, ' . $sEndColor . ' 100%);';
				}
			}
		}

		public static function getCssLinearBackground(array $aData, string|false $sBackgroundColor = false)
		{
			$sCss = '';
			$sCssBackgroundImage = '';
			$sCssBackgroundSize = '';
			$sCssBackgroundPosition = '';
			$iOffset = 0;

			foreach($aData as $k => $v)
			{
				if(is_numeric($v[0]))
				{
					$iPixels = intval($v[0]);
					$sColor = $v[1];
				}
				else
				{
					$iPixels = intval($v[1]);
					$sColor = $v[0];
				}

				if(empty($sColor))
				{
					$sColor = 'rgba(0, 0, 0, 0.0)';
				}

				$sCssBackgroundImage .= ($k ? ', ' : '') . 'linear-gradient(' . $sColor . ', ' . $sColor . ')';
				$sCssBackgroundSize .= ($k ? ', ' : '') . '100% ' . $iPixels . 'px';
				$sCssBackgroundPosition .= ($k ? ', ' : '') . '0px ' . $iOffset . 'px';

				$iOffset += $iPixels;
			}

			if($sBackgroundColor)
			{
				$sCss .= '
	background-color: ' . $sBackgroundColor . ';';
			}

			$sCss .= '
	background-image: ' . $sCssBackgroundImage . ';
	background-position: ' . $sCssBackgroundPosition . ';
	background-repeat: no-repeat;
	background-size: ' . $sCssBackgroundSize . ';';

			return $sCss;
		}

		public static function getCssMinHeight(int $iMinHeight, int $iBorderTop = 0, int $iPaddingTop = 0, int|false $iPaddingBottom = false, int|false $iBorderBottom = false)
		{
			if($iPaddingBottom === false)
			{
				$iPaddingBottom = $iPaddingTop;
			}

			if($iBorderBottom === false)
			{
				$iBorderBottom = $iBorderTop;
			}

			$sBrowserName = self::getName();
			$iBrowserVersion = self::getVersion();

			if(in_array($sBrowserName, ['firefox']) && ($iBrowserVersion < 20))
			{
/* div is treated as content-box instead of border-box */
				return 'min-height: ' . ($iMinHeight - $iBorderTop - $iPaddingTop - $iPaddingBottom - $iBorderBottom) . 'px;';
			}
			elseif(in_array($sBrowserName, ['msie']) && ($iBrowserVersion < 9))
			{
/* div is treated as content-box instead of border-box */
				return 'min-height: ' . ($iMinHeight - $iBorderTop - $iPaddingTop - $iPaddingBottom - $iBorderBottom) . 'px;';
			}
			else
			{
				return 'min-height: ' . ($iMinHeight) . 'px;';
			}
		}

		public static function getCssMinWidth(int $iMinWidth, int $iBorderLeft = 0, int $iPaddingLeft = 0, int|false $iPaddingRight = false, int|false $iBorderRight = false)
		{
			if($iPaddingBottom === false)
			{
				$iPaddingBottom = $iPaddingTop;
			}

			if($iBorderBottom === false)
			{
				$iBorderBottom = $iBorderTop;
			}

			$sBrowserName = self::getName();
			$iBrowserVersion = self::getVersion();

			if(in_array($sBrowserName, array('msie', 'firefox')))
			{
/* div is treated as content-box instead of border-box */
				return 'min-width: ' . ($iMinWidth - $iBorderLeft - $iPaddingLeft - $iPaddingRight - $iBorderRight) . 'px;';
			}
			else
			{
				return 'min-width: ' . ($iMinWidth) . 'px;';
			}
		}

		public static function getCssOpacity(float $fOpacity)
		{
			$sBrowserName = self::getName();
			$iBrowserVersion = self::getVersion();

			if(clsString::isEqual($sBrowserName, 'msie'))
			{
				if(($fOpacity > 0) && ($fOpacity <= 1))
				{
					$fOpacity = round($fOpacity * 100);
				}

				if(true) // if(in_array(self::getCode(), array('msie5', 'msie6', 'msie7', 'msie8')))
				{
					$sOpacity = 'filter: alpha(opacity=' . number_format($fOpacity, 0, '', '') . ');';
				}
				else
				{
					$sOpacity = '-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=' . number_format($fOpacity, 0, '', '') . ')";';
				}
			}
			else
			{
				if($fOpacity > 1)
				{
					$fOpacity = round($fOpacity / 100, 2);
				}

				$sOpacity = 'opacity: ' . number_format($fOpacity, 2, '.', '') . ';';
			}

			return $sOpacity;
		}

		/*
			$iTop = correction for vertical offset of the shadow from border
			$iLeft = correction for horizontal offset of the shadow from border
			$iBlurWidth = amount of pixels of the shadow degredation
			$iBlurOffset = the offset of the "Shadow Blur" from border in pixels
		*/
		public static function getCssShadow(string $sShadowColor, int $iTop, int|false $iLeft = false, int|false $iBlurWidth = false, int|false $iBlurOffset = false)
		{
			if($iLeft === false)
			{
				$iLeft = $iTop;
				$iBlurRadius = ceil(abs($iTop) / 2);
				$iSpread = ceil($iBlurRadius / 2);
			}
			elseif($iBlurWidth === false)
			{
				$iBlurRadius = ceil(min(abs($iTop), abs($iLeft)) / 2);
				$iSpread = ceil($iBlurRadius / 2);
			}
			elseif($iBlurOffset === false)
			{
				$iBlurRadius = ceil($iBlurWidth / 2);
				$iSpread = ceil($iBlurRadius / 2);
			}
			else
			{
				$iBlurRadius = ceil($iBlurWidth / 2);
				$iSpread = $iBlurOffset + ceil($iBlurRadius / 2);
			}

			$sCssCode = '';

			$sBrowserName = self::getName();
			$iBrowserVersion = self::getVersion();

			if(in_array($sBrowserName, ['chrome', 'safari']))
			{
				$sCssCode = '-webkit-box-shadow: ' . $iLeft . 'px ' . $iTop . 'px ' . $iBlurRadius . 'px ' . $iSpread . 'px ' . $sShadowColor . ';';
			}
			elseif(in_array($sBrowserName, ['firefox']))
			{
				$sCssCode = '-moz-box-shadow: ' . $iLeft . 'px ' . $iTop . 'px ' . $iBlurRadius . 'px ' . $iSpread . 'px ' . $sShadowColor . ';';
			}
			elseif(in_array($sBrowserName, ['msie']))
			{
				$sCssCode = '-ms-box-shadow: ' . $iLeft . 'px ' . $iTop . 'px ' . $iBlurRadius . 'px ' . $iSpread . 'px ' . $sShadowColor . ';';
			}
			elseif(in_array($sBrowserName, ['opera']))
			{
				$sCssCode = '-o-box-shadow: ' . $iLeft . 'px ' . $iTop . 'px ' . $iBlurRadius . 'px ' . $iSpread . 'px ' . $sShadowColor . ';';
			}

			$sCssCode .= 'box-shadow: ' . $iLeft . 'px ' . $iTop . 'px ' . $iBlurRadius . 'px ' . $iSpread . 'px ' . $sShadowColor . ';';

			return $sCssCode;
		}

		public static function loadFile(string $sPath, bool $bDebugInfo = false)
		{
			$sData = '';

			if($bDebugInfo)
			{
				$sData = CRLF . CRLF . '/***** FILE: ' . $sPath . ' *****/';
			}

			$sData .= CRLF . trim(clsFile::load($sPath));

			return $sData;
		}

		public static function optimize(string $sData)
		{
			if($sData)
			{
				if(defined('DEBUG_MODE') && DEBUG_MODE)
				{
					$sRandomCode = clsRandom::getCode(16);
					$sData = str_replace('/*****', '[COMMENTSTART:' . $sRandomCode . ']', $sData);
					$sData = str_replace('*****/', '[/COMMENTEND:' . $sRandomCode . ']', $sData);
				}

				// Remove comments
				while(($iOffset1 = strpos($sData, LF . "/" . "*")) !== false)
				{
					if(($iOffset2 = strpos($sData, "*" . "/", $iOffset1)) === false)
					{
						$sData = substr($sData, 0, $iOffset1);
					}
					else
					{
						$sData = substr($sData, 0, $iOffset1) . substr($sData, $iOffset2 + 2);
					}
				}

				// $sData = preg_replace('/\/\*((.|\s)*?)\*\//', '', $sData);
				$sData = preg_replace('/[;\s]\/\/(.*)/', '', $sData);

				// Remove empty lines
				$sData = preg_replace('/(\\r?\\n)+\\s/', CRLF, $sData);

				// Cleanup syntax
				$sData = preg_replace('/\t+/', ' ', $sData);
				$sData = preg_replace('/,\s+\\n/', ',', $sData);
				$sData = preg_replace('/,\s+/', ',', $sData);
				$sData = preg_replace('/[:]\s+/', ':', $sData);
				$sData = preg_replace('/[;]\s+/', ';', $sData);
				$sData = preg_replace('/\\s*[{]\s*/', '{', $sData);
				$sData = preg_replace('/\\s*[}]\s*/', '}' . CRLF, $sData);

				// Remove selectors with no properties
				$sData = preg_replace('/.*[{][}](\\r?\\n)/', '', $sData);

				// Fix media queries
				$sData = str_replace('){', ')' . CRLF . '{' . CRLF, $sData);

				if(defined('DEBUG_MODE') && DEBUG_MODE)
				{
					$sData = str_replace('[COMMENTSTART:' . $sRandomCode . ']', CRLF . CRLF . '/*', $sData);
					$sData = str_replace('[/COMMENTEND:' . $sRandomCode . ']', '*/', $sData);
				}

				// Fix new lines
				$sData = clsString::fixCRLF($sData);
			}

			return trim($sData);
		}

		public static function toSelector(mixed $sCssSelector)
		{
			if(!empty($sCssSelector) && is_string($sCssSelector))
			{
				if((strpos($sCssSelector, '#') === false) && (strpos($sCssSelector, '.') === false))
				{
					$sCssSelector = '#' . $sCssSelector;
				}
			}

			return $sCssSelector;
		}

		public static function toSize(string $sSizeValue, int|false $iDecimals = false, string $sDefaultSizeUnit = 'px')
		{
			$sSizeValue = clsString::replace(',', '.', $sSizeValue);

			// Validate size unit
			if(clsSyntax::isPercentage($sSizeValue)) // [decimal]%
			{
				return $sSizeValue;
			}
			elseif(clsString::startsWith($sSizeValue, 'calc(') || clsString::isEqual($sSizeValue, 'auto'))
			{
				return $sSizeValue;
			}
			else // [int]px
			{
				$iSize = intval($sSizeValue);

				if($iSize < 0)
				{
					return 'calc(100% - ' . abs($iSize) . 'px)';
				}
				else
				{
					return $iSize . 'px';
				}
			}
		}
	}
