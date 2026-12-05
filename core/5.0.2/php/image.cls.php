<?php

	if(!defined('IMAGE_MAX_RESIZE'))
	{
		define('IMAGE_MAX_RESIZE', false);
	}

	class clsImage
	{
		public static function doCaptcha(string $sCaptchaKey = 'captcha', int $iCaptchaLength = 3)
		{
			// Load Captcha library
			require_once('php/external/captcha/captcha.cls.php');

			$oCaptcha = new Captcha();
			$oCaptcha->draw($iCaptchaLength, $sCaptchaKey, false);
			exit;
		}

		public static function doQrcode(?string $sData = null, string|false $sFileMask = false, string $sQuality = 'L')
		{
			$sData = ($sData ?: clsGet::get('data'));

			if(is_empty($sData))
			{
				die('No data available.');
			}
			else
			{
				if(!in_array($sQuality, ['L', 'M', 'Q', 'H']))
				{
					$sQuality = 'L';
				}

				// Load QR library
				require_once('php/external/qrcode/qrlib.php');
				QRcode::png($sData, $sFileMask, $sQuality, 10, 2);
				exit;
			}
		}

		public static function getAbsolutePath(string $sImagePath)
		{
			return clsUrl::getAbsolutePath($sImagePath);
		}

		// Creates an image that fully covers the given ratio
		public static function getCoverByRatio(string $sSourcePath, string $sTargetPath, string $sTargetRatio = '4x3', int $iTargetQuality = 90)
		{
			clsDebug::notice('Generating a new image', __FILE__, __LINE__);
			clsDebug::notice('Source: ' . $sSourcePath);
			clsDebug::notice('Target: ' . $sTargetPath);
			clsDebug::notice('Format: ' . $sTargetRatio);
			clsDebug::notice('Quality: ' . $iTargetQuality);

			$iFileSize = filesize($sSourcePath);

			if(defined('IMAGE_MAX_RESIZE') && IMAGE_MAX_RESIZE && ($iFileSize > IMAGE_MAX_RESIZE)) // Too big to resize?
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
				clsDebug::quit('File "' . $sSourcePath . '" is too big resize (' . round($iFileSize / 1048576, 3) . 'mb).', __FILE__, __LINE__);
			}
			elseif($iFileSize > 1048576)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
			}
			elseif($iFileSize > 1024)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1024, 3) . 'kb');
			}
			else
			{
				clsDebug::notice('Size: ' . round($iFileSize, 3) . 'b');
			}

			$aSourceWidthAndHeight = self::getWidthAndHeight($sSourcePath);
			$aTargetRatio = self::getRatio($sTargetRatio);

			// See if width or height is leading
			$iMaxSourceHeight = ceil($aSourceWidthAndHeight[0] / $aTargetRatio[0] * $aTargetRatio[1]);
			$iMaxSourceWidth = ceil($aSourceWidthAndHeight[1] / $aTargetRatio[1] * $aTargetRatio[0]);

			if($aSourceWidthAndHeight[0] > $iMaxSourceWidth) // Height is leading
			{
				$iImageWidth = ceil(($aSourceWidthAndHeight[1] / $aTargetRatio[1]) * $aTargetRatio[0]);
				$iImageHeight = $aSourceWidthAndHeight[1];
				$sImageBackground = false; // Transparent
				$iImageQuality = $iTargetQuality;

				$iSourceTop = 0;
				$iSourceLeft = floor(($aSourceWidthAndHeight[0] - $iImageWidth) / 2);
				$iSourceWidth = $iImageWidth;
				$iSourceHeight = $aSourceWidthAndHeight[1];

				$iTargetTop = 0;
				$iTargetLeft = 0;
				$iTargetWidth = $iImageWidth;
				$iTargetHeight = $iImageHeight;
			}
			elseif($aSourceWidthAndHeight[1] > $iMaxSourceHeight) // Width is leading
			{
				$iImageWidth = $aSourceWidthAndHeight[0];
				$iImageHeight = ceil(($aSourceWidthAndHeight[0] / $aTargetRatio[0]) * $aTargetRatio[1]);
				$sImageBackground = false; // Transparent
				$iImageQuality = $iTargetQuality;

				$iSourceTop = floor(($aSourceWidthAndHeight[1] - $iImageHeight) / 2);
				$iSourceLeft = 0;
				$iSourceWidth = $aSourceWidthAndHeight[0];
				$iSourceHeight = $iImageHeight;

				$iTargetTop = 0;
				$iTargetLeft = 0;
				$iTargetWidth = $iImageWidth;
				$iTargetHeight = $iImageHeight;
			}
			else // Ratio is OK, do not resize
			{
				$iImageWidth = $aSourceWidthAndHeight[0];
				$iImageHeight = $aSourceWidthAndHeight[1];
				$sImageBackground = false; // Transparent
				$iImageQuality = $iTargetQuality;

				$iSourceTop = floor(($aSourceWidthAndHeight[1] - $iImageHeight) / 2);
				$iSourceLeft = 0;
				$iSourceWidth = $aSourceWidthAndHeight[0];
				$iSourceHeight = $iImageHeight;

				$iTargetTop = 0;
				$iTargetLeft = 0;
				$iTargetWidth = $iImageWidth;
				$iTargetHeight = $iImageHeight;
			}

/*
	echo "<br><br><br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
	print_r('<br>THUMB<br>: ' . $sTargetPath);
	print_r('<br>ORIGINAL<br>W: ' . $aSourceWidthAndHeight[0] . '<br>H: ' . $aSourceWidthAndHeight[1]);
	print_r('<br>IMAGE<br>W: ' . $iImageWidth . '<br>H: ' . $iImageHeight);
	print_r('<br>SOURCE<br>W: ' . $iSourceWidth . '<br>H: ' . $iSourceHeight . '<br>T: ' . $iSourceTop . '<br>L: ' . $iSourceLeft);
	print_r('<br>TARGET<br>W: ' . $iTargetWidth . '<br>H: ' . $iTargetHeight . '<br>T: ' . $iTargetTop . '<br>L: ' . $iTargetLeft);
	exit;
*/

			return self::getResize($iImageWidth, $iImageHeight, $sImageBackground, $sSourcePath, $iSourceTop, $iSourceLeft, $iSourceWidth, $iSourceHeight, $sTargetPath, $iTargetTop, $iTargetLeft, $iTargetWidth, $iTargetHeight, $iImageQuality);
		}

		// Creates an image that fully covers the given size
		public static function getCoverBySize(string $sSourcePath, string $sTargetPath, int $iTargetWidth = 0, int $iTargetHeight = 0, int $iTargetQuality = 90)
		{
			clsDebug::notice('Generating a new image', __FILE__, __LINE__);
			clsDebug::notice('Source: ' . $sSourcePath);
			clsDebug::notice('Target: ' . $sTargetPath);
			clsDebug::notice('Format: ' . $iTargetWidth . 'x' . $iTargetHeight);
			clsDebug::notice('Quality: ' . $iTargetQuality);

			$iFileSize = filesize($sSourcePath);

			if(defined('IMAGE_MAX_RESIZE') && IMAGE_MAX_RESIZE && ($iFileSize > IMAGE_MAX_RESIZE)) // Too big to resize?
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
				clsDebug::quit('File "' . $sSourcePath . '" is too big resize (' . round($iFileSize / 1048576, 3) . 'mb).', __FILE__, __LINE__);
			}
			elseif($iFileSize > 1048576)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
			}
			elseif($iFileSize > 1024)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1024, 3) . 'kb');
			}
			else
			{
				clsDebug::notice('Size: ' . round($iFileSize, 3) . 'b');
			}

			$aSourceWidthAndHeight = self::getWidthAndHeight($sSourcePath);

			// See if width or height is leading
			$iMaxSourceHeight = round($aSourceWidthAndHeight[0] / $iTargetWidth * $iTargetHeight);
			$iMaxSourceWidth = round($aSourceWidthAndHeight[1] / $iTargetHeight * $iTargetWidth);

			if($aSourceWidthAndHeight[0] > $iMaxSourceWidth) // Height is leading
			{
				$iImageWidth = $iTargetWidth;
				$iImageHeight = $iTargetHeight;
				$sImageBackground = false; // Transparent
				$iImageQuality = $iTargetQuality;

				$iSourceTop = 0;
				$iSourceLeft = floor(($aSourceWidthAndHeight[0] - $iMaxSourceWidth) / 2);
				$iSourceWidth = $iMaxSourceWidth;
				$iSourceHeight = $aSourceWidthAndHeight[1];

				$iTargetTop = 0;
				$iTargetLeft = 0;
				$iTargetWidth = $iImageWidth;
				$iTargetHeight = $iImageHeight;
			}
			elseif($aSourceWidthAndHeight[1] > $iMaxSourceHeight) // Width is leading
			{
				$iImageWidth = $iTargetWidth;
				$iImageHeight = $iTargetHeight;
				$sImageBackground = false; // Transparent
				$iImageQuality = $iTargetQuality;

				$iSourceTop = floor(($aSourceWidthAndHeight[1] - $iMaxSourceHeight) / 2);
				$iSourceLeft = 0;
				$iSourceWidth = $aSourceWidthAndHeight[0];
				$iSourceHeight = $iMaxSourceHeight;

				$iTargetTop = 0;
				$iTargetLeft = 0;
				$iTargetWidth = $iImageWidth;
				$iTargetHeight = $iImageHeight;
			}
			else // Ratio is OK, do not resize
			{
				$iImageWidth = $iTargetWidth;
				$iImageHeight = $iTargetHeight;
				$sImageBackground = false; // Transparent
				$iImageQuality = $iTargetQuality;

				$iSourceTop = 0;
				$iSourceLeft = 0;
				$iSourceWidth = $aSourceWidthAndHeight[0];
				$iSourceHeight = $aSourceWidthAndHeight[1];

				$iTargetTop = 0;
				$iTargetLeft = 0;
				$iTargetWidth = $iImageWidth;
				$iTargetHeight = $iImageHeight;
			}

/*
	echo "<br><br><br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
	print_r('<br>THUMB<br>: ' . $sTargetPath);
	print_r('<br>ORIGINAL<br>W: ' . $aSourceWidthAndHeight[0] . '<br>H: ' . $aSourceWidthAndHeight[1]);
	print_r('<br>IMAGE<br>W: ' . $iImageWidth . '<br>H: ' . $iImageHeight);
	print_r('<br>SOURCE<br>W: ' . $iSourceWidth . '<br>H: ' . $iSourceHeight . '<br>T: ' . $iSourceTop . '<br>L: ' . $iSourceLeft);
	print_r('<br>TARGET<br>W: ' . $iTargetWidth . '<br>H: ' . $iTargetHeight . '<br>T: ' . $iTargetTop . '<br>L: ' . $iTargetLeft);
	exit;
*/

			return self::getResize($iImageWidth, $iImageHeight, $sImageBackground, $sSourcePath, $iSourceTop, $iSourceLeft, $iSourceWidth, $iSourceHeight, $sTargetPath, $iTargetTop, $iTargetLeft, $iTargetWidth, $iTargetHeight, $iImageQuality);
		}

		// Creates an image that contains the given ratio
		public static function getContainByRatio(string $sSourcePath, string $sTargetPath, string $sTargetRatio = '4x3', string|false $sTargetBackgroundColor = false, int $iTargetQuality = 90)
		{
			clsDebug::notice('Generating a new image', __FILE__, __LINE__);
			clsDebug::notice('Source: ' . $sSourcePath);
			clsDebug::notice('Target: ' . $sTargetPath);
			clsDebug::notice('Format: ' . $sTargetRatio);
			clsDebug::notice('Quality: ' . $iTargetQuality);

			$iFileSize = filesize($sSourcePath);

			if(defined('IMAGE_MAX_RESIZE') && IMAGE_MAX_RESIZE && ($iFileSize > IMAGE_MAX_RESIZE)) // Too big to resize?
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
				clsDebug::quit('File "' . $sSourcePath . '" is too big resize (' . round($iFileSize / 1048576, 3) . 'mb).', __FILE__, __LINE__);
			}
			elseif($iFileSize > 1048576)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
			}
			elseif($iFileSize > 1024)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1024, 3) . 'kb');
			}
			else
			{
				clsDebug::notice('Size: ' . round($iFileSize, 3) . 'b');
			}

			$aSourceWidthAndHeight = self::getWidthAndHeight($sSourcePath);
			$aTargetRatio = self::getRatio($sTargetRatio);

			// See if width or height is leading
			$iMaxSourceHeight = ceil($aSourceWidthAndHeight[0] / $aTargetRatio[0] * $aTargetRatio[1]);
			$iMaxSourceWidth = ceil($aSourceWidthAndHeight[1] / $aTargetRatio[1] * $aTargetRatio[0]);

			if($aSourceWidthAndHeight[0] > $iMaxSourceWidth) // Width is leading
			{
				$iImageWidth = $aSourceWidthAndHeight[0];
				$iImageHeight = $iMaxSourceHeight;
				$sImageBackground = $sTargetBackgroundColor; // Transparent
				$iImageQuality = $iTargetQuality;

				$iSourceTop = 0;
				$iSourceLeft = 0;
				$iSourceWidth = $aSourceWidthAndHeight[0];
				$iSourceHeight = $aSourceWidthAndHeight[1];

				$iTargetWidth = $iImageWidth;
				$iTargetHeight = ceil(($iImageWidth / $aSourceWidthAndHeight[0]) * $aSourceWidthAndHeight[1]);
				$iTargetTop = floor(($iImageHeight - $iTargetHeight) / 2);
				$iTargetLeft = floor(($iImageWidth - $iTargetWidth) / 2);
			}
			elseif($aSourceWidthAndHeight[1] > $iMaxSourceHeight) // Height is leading
			{
				$iImageWidth = $iMaxSourceWidth;
				$iImageHeight = $aSourceWidthAndHeight[1];
				$sImageBackground = false; // Transparent
				$iImageQuality = $iTargetQuality;

				$iSourceTop = 0;
				$iSourceLeft = 0;
				$iSourceWidth = $aSourceWidthAndHeight[0];
				$iSourceHeight = $aSourceWidthAndHeight[1];

				$iTargetWidth = ceil(($iImageHeight / $aSourceWidthAndHeight[1]) * $aSourceWidthAndHeight[0]);
				$iTargetHeight = $iImageHeight;
				$iTargetTop = floor(($iImageHeight - $iTargetHeight) / 2);
				$iTargetLeft = floor(($iImageWidth - $iTargetWidth) / 2);
			}
			else // Ratio is OK, do not resize
			{
				$iImageWidth = $aSourceWidthAndHeight[0];
				$iImageHeight = $aSourceWidthAndHeight[1];
				$sImageBackground = false; // Transparent
				$iImageQuality = $iTargetQuality;

				$iSourceTop = 0;
				$iSourceLeft = 0;
				$iSourceWidth = $aSourceWidthAndHeight[0];
				$iSourceHeight = $aSourceWidthAndHeight[1];

				$iTargetTop = 0;
				$iTargetLeft = 0;
				$iTargetWidth = $iImageWidth;
				$iTargetHeight = $iImageHeight;
			}

/*
	echo "<br><br><br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
	print_r('<br>THUMB<br>: ' . $sTargetPath);
	print_r('<br>ORIGINAL<br>W: ' . $aSourceWidthAndHeight[0] . '<br>H: ' . $aSourceWidthAndHeight[1]);
	print_r('<br>IMAGE<br>W: ' . $iImageWidth . '<br>H: ' . $iImageHeight);
	print_r('<br>SOURCE<br>W: ' . $iSourceWidth . '<br>H: ' . $iSourceHeight . '<br>T: ' . $iSourceTop . '<br>L: ' . $iSourceLeft);
	print_r('<br>TARGET<br>W: ' . $iTargetWidth . '<br>H: ' . $iTargetHeight . '<br>T: ' . $iTargetTop . '<br>L: ' . $iTargetLeft);
	exit;
*/

			return self::getResize($iImageWidth, $iImageHeight, $sImageBackground, $sSourcePath, $iSourceTop, $iSourceLeft, $iSourceWidth, $iSourceHeight, $sTargetPath, $iTargetTop, $iTargetLeft, $iTargetWidth, $iTargetHeight, $iImageQuality);
		}

		// Creates an image that contains the given size
		public static function getContainBySize(string $sSourcePath, string $sTargetPath, int $iTargetWidth = 0, int $iTargetHeight = 0, string|false $sTargetBackgroundColor = false, int $iTargetQuality = 90)
		{
			clsDebug::notice('Generating a new image', __FILE__, __LINE__);
			clsDebug::notice('Source: ' . $sSourcePath);
			clsDebug::notice('Target: ' . $sTargetPath);
			clsDebug::notice('Format: ' . $iTargetWidth . 'x' . $iTargetHeight);
			clsDebug::notice('Quality: ' . $iTargetQuality);

			$iFileSize = filesize($sSourcePath);

			if(defined('IMAGE_MAX_RESIZE') && IMAGE_MAX_RESIZE && ($iFileSize > IMAGE_MAX_RESIZE)) // Too big to resize?
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
				clsDebug::quit('File "' . $sSourcePath . '" is too big resize (' . round($iFileSize / 1048576, 3) . 'mb).', __FILE__, __LINE__);
			}
			elseif($iFileSize > 1048576)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
			}
			elseif($iFileSize > 1024)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1024, 3) . 'kb');
			}
			else
			{
				clsDebug::notice('Size: ' . round($iFileSize, 3) . 'b');
			}

			$aSourceWidthAndHeight = self::getWidthAndHeight($sSourcePath);

			// See if width or height is leading
			$iMaxSourceHeight = ceil($aSourceWidthAndHeight[0] / $iTargetWidth * $iTargetHeight);
			$iMaxSourceWidth = ceil($aSourceWidthAndHeight[1] / $iTargetHeight * $iTargetWidth);

			if($aSourceWidthAndHeight[0] > $iMaxSourceWidth) // Width is leading
			{
				$iImageWidth = $iTargetWidth;
				$iImageHeight = $iTargetHeight;
				$sImageBackground = $sTargetBackgroundColor; // Transparent
				$iImageQuality = $iTargetQuality;

				$iSourceTop = 0;
				$iSourceLeft = 0;
				$iSourceWidth = $aSourceWidthAndHeight[0];
				$iSourceHeight = $aSourceWidthAndHeight[1];

				$iTargetWidth = $iImageWidth;
				$iTargetHeight = ceil(($aSourceWidthAndHeight[1] / $aSourceWidthAndHeight[0]) * $iImageWidth);
				$iTargetTop = floor(($iImageHeight - $iTargetHeight) / 2);
				$iTargetLeft = 0;
			}
			elseif($aSourceWidthAndHeight[1] > $iMaxSourceHeight) // Height is leading
			{
				$iImageWidth = $iTargetWidth;
				$iImageHeight = $iTargetHeight;
				$sImageBackground = $sTargetBackgroundColor; // Transparent
				$iImageQuality = $iTargetQuality;

				$iSourceTop = 0;
				$iSourceLeft = 0;
				$iSourceWidth = $aSourceWidthAndHeight[0];
				$iSourceHeight = $aSourceWidthAndHeight[1];

				$iTargetWidth = ceil(($aSourceWidthAndHeight[0] / $aSourceWidthAndHeight[1]) * $iImageHeight);
				$iTargetHeight = $iImageHeight;
				$iTargetTop = 0;
				$iTargetLeft = floor(($iImageWidth - $iTargetWidth) / 2);
			}
			else // Ratio is OK, do not resize
			{
				$iImageWidth = $iTargetWidth;
				$iImageHeight = $iTargetHeight;
				$sImageBackground = $sTargetBackgroundColor; // Transparent
				$iImageQuality = $iTargetQuality;

				$iSourceTop = 0;
				$iSourceLeft = 0;
				$iSourceWidth = $aSourceWidthAndHeight[0];
				$iSourceHeight = $aSourceWidthAndHeight[1];

				$iTargetTop = 0;
				$iTargetLeft = 0;
				// $iTargetWidth = $iTargetWidth;
				// $iTargetHeight = $iTargetHeight;
			}

/*
	echo "<br><br><br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
	print_r('<br>THUMB<br>: ' . $sTargetPath);
	print_r('<br>ORIGINAL<br>W: ' . $aSourceWidthAndHeight[0] . '<br>H: ' . $aSourceWidthAndHeight[1]);
	print_r('<br>IMAGE<br>W: ' . $iImageWidth . '<br>H: ' . $iImageHeight);
	print_r('<br>SOURCE<br>W: ' . $iSourceWidth . '<br>H: ' . $iSourceHeight . '<br>T: ' . $iSourceTop . '<br>L: ' . $iSourceLeft);
	print_r('<br>TARGET<br>W: ' . $iTargetWidth . '<br>H: ' . $iTargetHeight . '<br>T: ' . $iTargetTop . '<br>L: ' . $iTargetLeft);
	exit;
*/

			return self::getResize($iImageWidth, $iImageHeight, $sImageBackground, $sSourcePath, $iSourceTop, $iSourceLeft, $iSourceWidth, $iSourceHeight, $sTargetPath, $iTargetTop, $iTargetLeft, $iTargetWidth, $iTargetHeight, $iImageQuality);
		}

		public static function getHeight(string $sImagePath, int $iMaxWidth = 0, int $iMaxHeight = 0)
		{
			list($iWidth, $iHeight) = self::getWidthAndHeight($sImagePath, $iMaxWidth, $iMaxHeight);
			return $iHeight;
		}

		// Calculate max width an height for given dimensions
		public static function getMaxWidthAndHeight(int $iOriginalWidth, int $iOriginalHeight, int $iMaxWidth = 0, int $iMaxHeight = 0)
		{
			$iOriginalWidth = intval($iOriginalWidth);
			$iOriginalHeight = intval($iOriginalHeight);

			$iMaxWidth = intval($iMaxWidth);
			$iMaxHeight = intval($iMaxHeight);

			$iSuggestedWidth = $iOriginalWidth;
			$iSuggestedHeight = $iOriginalHeight;

			if(($iMaxHeight > 0) && ($iOriginalHeight > $iMaxHeight))
			{
				$iSuggestedWidth = ceil(($iOriginalWidth / $iOriginalHeight) * $iMaxHeight);
				$iSuggestedHeight = $iMaxHeight;

				if(($iMaxWidth > 0) && ($iSuggestedWidth > $iMaxWidth))
				{
					$iSuggestedWidth = $iMaxWidth;
					$iSuggestedHeight = ceil(($iOriginalHeight / $iOriginalWidth) * $iMaxWidth);
				}
			}
			elseif(($iMaxWidth > 0) && ($iOriginalWidth > $iMaxWidth))
			{
				$iSuggestedWidth = $iMaxWidth;
				$iSuggestedHeight = ceil(($iOriginalHeight / $iOriginalWidth) * $iMaxWidth);
			}
			else
			{
				$iSuggestedWidth = $iOriginalWidth;
				$iSuggestedHeight = $iOriginalHeight;
			}

			if($iSuggestedWidth < 1)
			{
				$iSuggestedWidth = 1;
			}

			if($iSuggestedHeight < 1)
			{
				$iSuggestedHeight = 1;
			}

			return array($iSuggestedWidth, $iSuggestedHeight);
		}

		public static function getRatio(string $sRatio)
		{
			$sRatio = str_replace(':', 'x', $sRatio);

			if(clsSyntax::isRatio($sRatio))
			{
				$aRatio = explode('x', $sRatio);
				return array(intval($aRatio[0]), intval($aRatio[1]), 'width' => intval($aRatio[0]), 'height' => intval($aRatio[1]));
			}

			return array(4, 3, 'width' => 4, 'height' => 3);
		}

		// Creates a resized image
		public static function getResize(int $iImageWidth, int $iImageHeight, mixed $sImageBackground, string $sSourcePath, int $iSourceTop, int $iSourceLeft, int $iSourceWidth, int $iSourceHeight, string $sTargetPath, int $iTargetTop, int $iTargetLeft, int $iTargetWidth, int $iTargetHeight, int $iImageQuality = 90)
		{
			clsDebug::notice('Generating a new image', __FILE__, __LINE__);
			clsDebug::notice('Source: ' . $sSourcePath);
			clsDebug::notice('Target: ' . $sTargetPath);
			clsDebug::notice('Format: ' . $iImageWidth . 'x' . $iImageHeight);
			clsDebug::notice('Quality: ' . $iImageQuality);

			$iFileSize = filesize($sSourcePath);

			if(defined('IMAGE_MAX_RESIZE') && IMAGE_MAX_RESIZE && ($iFileSize > IMAGE_MAX_RESIZE)) // Too big to resize?
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
				clsDebug::quit('File "' . $sSourcePath . '" is too big resize (' . round($iFileSize / 1048576, 3) . 'mb).', __FILE__, __LINE__);
			}
			elseif($iFileSize > 1048576)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
			}
			elseif($iFileSize > 1024)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1024, 3) . 'kb');
			}
			else
			{
				clsDebug::notice('Size: ' . round($iFileSize, 3) . 'b');
			}

			$bResult = false;
			$oSourceData = false;

			$iImageWidth = intval($iImageWidth);
			$iImageHeight = intval($iImageHeight);
			$iTargetWidth = intval($iTargetWidth);
			$iTargetHeight = intval($iTargetHeight);
			$iImageQuality = intval($iImageQuality);
			$bTargetTransparant = false;

			$sSourceExtension = clsFile::getExtension($sSourcePath);
			$sTargetExtension = clsFile::getExtension($sTargetPath);

			if(in_array($sTargetExtension, array('gif', 'png', 'webp')))
			{
				$bTargetTransparant = ($sImageBackground === false);
			}

			if(strcasecmp($sSourceExtension, 'gif') === 0)
			{
				$oSourceData = @imagecreatefromgif($sSourcePath);

				if(!$oSourceData)
				{
					clsDebug::notice('Invalid gif file detected: ' . $sSourcePath, __FILE__, __LINE__);
				}
			}
			elseif((strcasecmp($sSourceExtension, 'jpg') === 0) || (strcasecmp($sSourceExtension, 'jpeg') === 0))
			{
				if($bTargetTransparant)
				{
					$sImageBackground = '#FFFFFF';
					$bTargetTransparant = false;
				}

				$oSourceData = @imagecreatefromjpeg($sSourcePath);

				if(!$oSourceData)
				{
					clsDebug::notice('Invalid jpg/jpeg file detected: ' . $sSourcePath, __FILE__, __LINE__);
				}
				elseif($bTargetTransparant)
				{
					$sTargetExtension = 'png';
				}
			}
			elseif(strcasecmp($sSourceExtension, 'png') === 0)
			{
				$oSourceData = @imagecreatefrompng($sSourcePath);

				if(!$oSourceData)
				{
					clsDebug::notice('Invalid png file detected: ' . $sSourcePath, __FILE__, __LINE__);
				}
			}
			elseif(strcasecmp($sSourceExtension, 'webp') === 0)
			{
				$oSourceData = @imagecreatefromwebp($sSourcePath);

				if(!$oSourceData)
				{
					clsDebug::notice('Invalid webp file detected: ' . $sSourcePath, __FILE__, __LINE__);
				}
			}

			if($oSourceData)
			{
				$oImageData = imagecreatetruecolor($iImageWidth, $iImageHeight);

				if($sImageBackground === false) // Transparent background
				{
					$iColorIndex = imagecolorallocatealpha($oImageData, 255, 255, 255, 127);
					imagecolortransparent($oImageData, $iColorIndex);
				}
				elseif(is_string($sImageBackground) && preg_match('/[#][0-9A-Fa-f]{6,6}/', $sImageBackground)) // Color by HEXCOLOR
				{
					$aBackgroundColor = self::getRGB($sImageBackground);
					$iColorIndex = imagecolorallocate($oImageData, $aBackgroundColor['red'], $aBackgroundColor['green'], $aBackgroundColor['blue']);
				}
				elseif(is_array($sImageBackground) && isset($sImageBackground['red']) && isset($sImageBackground['green']) && isset($sImageBackground['blue'])) // Color by array
				{
					if(isset($sImageBackground['alpha']))
					{
						$iColorIndex = imagecolorallocatealpha($oImageData, $sImageBackground['red'], $sImageBackground['green'], $sImageBackground['blue'], $sImageBackground['alpha']);
					}
					else
					{
						$iColorIndex = imagecolorallocate($oImageData, $sImageBackground['red'], $sImageBackground['green'], $sImageBackground['blue']);
					}
				}
				else // White background
				{
					$iColorIndex = imagecolorallocate($oImageData, 255, 255, 255);
				}

				imagefill($oImageData, 0, 0, $iColorIndex);

				if(imagecopyresampled($oImageData, $oSourceData, $iTargetLeft, $iTargetTop, $iSourceLeft, $iSourceTop, $iTargetWidth, $iTargetHeight, $iSourceWidth, $iSourceHeight))
				{
					if(strcasecmp($sTargetExtension, 'gif') === 0)
					{
						if(imagegif($oImageData, $sTargetPath))
						{
							$bResult = true;
						}
					}
					elseif((strcasecmp($sTargetExtension, 'jpg') === 0) || (strcasecmp($sTargetExtension, 'jpeg') === 0))
					{
						if(imagejpeg($oImageData, $sTargetPath, $iImageQuality))
						{
							$bResult = true;
						}
					}
					elseif(strcasecmp($sTargetExtension, 'png') === 0)
					{
						if(imagepng($oImageData, $sTargetPath))
						{
							$bResult = true;
						}
					}
					elseif(strcasecmp($sTargetExtension, 'webp') === 0)
					{
						if(imagewebp($oImageData, $sTargetPath))
						{
							$bResult = true;
						}
					}
				}

				imagedestroy($oSourceData);
				imagedestroy($oImageData);
			}

			if($bResult)
			{
				if(@chmod($sTargetPath, 0777) == false)
				{
					clsDebug::notice('Cannot CHMOD file: ' . $sTargetPath, __FILE__, __LINE__);
				}
			}

			return $bResult;
		}

		// Resizes an image to fit iMaxWidth and iMaxHeight, but preserve original image ratio
		public static function getResizeByMax(string $sSourcePath, string $sTargetPath, int $iMaxTargetWidth, int|false $iMaxTargetHeight = false, int $iTargetQuality = 90)
		{
			clsDebug::notice('Generating a new image', __FILE__, __LINE__);
			clsDebug::notice('Source: ' . $sSourcePath);
			clsDebug::notice('Target: ' . $sTargetPath);
			clsDebug::notice('Max Format: ' . $iMaxTargetWidth . 'x' . $iMaxTargetHeight);
			clsDebug::notice('Quality: ' . $iTargetQuality);

			$bSimpleCopy = false;
			$iFileSize = filesize($sSourcePath);

			if(defined('IMAGE_MAX_RESIZE') && IMAGE_MAX_RESIZE && ($iFileSize > IMAGE_MAX_RESIZE)) // Too big to resize?
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
				clsDebug::quit('File "' . $sSourcePath . '" is too big resize (' . round($iFileSize / 1048576, 3) . 'mb).', __FILE__, __LINE__);
			}
			elseif($iFileSize > 1048576)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
			}
			elseif($iFileSize > 1024)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1024, 3) . 'kb');
			}
			else
			{
				clsDebug::notice('Size: ' . round($iFileSize, 3) . 'b');
			}

			$aSourceWidthAndHeight = self::getWidthAndHeight($sSourcePath);
			$aSourceMaxWidthAndHeight = self::getWidthAndHeight($sSourcePath, ($iMaxTargetWidth ?: 0), ($iMaxTargetHeight ?: 0));

			// Resize by max-height
			$iImageWidth = $aSourceMaxWidthAndHeight[0];
			$iImageHeight = $aSourceMaxWidthAndHeight[1];
			$sImageBackground = false; // Transparent
			$iImageQuality = $iTargetQuality;

			$iSourceTop = 0;
			$iSourceLeft = 0;
			$iSourceWidth = $aSourceWidthAndHeight[0];
			$iSourceHeight = $aSourceWidthAndHeight[1];

			$iTargetWidth = $iImageWidth;
			$iTargetHeight = $iImageHeight;
			$iTargetTop = 0;
			$iTargetLeft = 0;

			if(($aSourceMaxWidthAndHeight[0] >= $aSourceWidthAndHeight[0]) && ($aSourceMaxWidthAndHeight[1] >= $aSourceWidthAndHeight[1]))
			{
				if($sSourcePath == $sTargetPath)
				{
					return true;
				}

				// Simple copy
				if(copy($sSourcePath, $sTargetPath))
				{
					@chmod($sTargetPath, 0777);
					return true;
				}

				return false;
			}
			else
			{
/*
	echo "<br><br><br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
	print_r('<br>THUMB<br>: ' . $sTargetPath);
	print_r('<br>ORIGINAL<br>W: ' . $aSourceWidthAndHeight[0] . '<br>H: ' . $aSourceWidthAndHeight[1]);
	print_r('<br>IMAGE<br>W: ' . $iImageWidth . '<br>H: ' . $iImageHeight);
	print_r('<br>SOURCE<br>W: ' . $iSourceWidth . '<br>H: ' . $iSourceHeight . '<br>T: ' . $iSourceTop . '<br>L: ' . $iSourceLeft);
	print_r('<br>TARGET<br>W: ' . $iTargetWidth . '<br>H: ' . $iTargetHeight . '<br>T: ' . $iTargetTop . '<br>L: ' . $iTargetLeft);
	exit;
*/
				return self::getResize($iImageWidth, $iImageHeight, $sImageBackground, $sSourcePath, $iSourceTop, $iSourceLeft, $iSourceWidth, $iSourceHeight, $sTargetPath, $iTargetTop, $iTargetLeft, $iTargetWidth, $iTargetHeight, $iImageQuality);
			}
		}

		public static function getResizeUrl(string $sImagePath, int $iWidth = 0, int $iHeight = 0, string $sMethod = 'max', string|false $sExtension = false)
		{
			$iMethod = 3;

			if(is_numeric($sMethod) && ($sMethod >= 0) && ($sMethod < 5))
			{
				$iMethod = intval($sMethod);
			}
			elseif(strcasecmp($sMethod, 'contain') === 0)
			{
				$iMethod = 2;
			}
			elseif(strcasecmp($sMethod, 'cover') === 0)
			{
				$iMethod = 1;
			}
			elseif(strcasecmp($sMethod, 'max') === 0)
			{
				$iMethod = 0;
			}
			elseif(strcasecmp($sMethod, 'resize') === 0)
			{
				$iMethod = 3;
			}
			elseif(strcasecmp($sMethod, 'stretch') === 0)
			{
				$iMethod = 4;
			}
			elseif(strcasecmp($sMethod, 'thumb') === 0)
			{
				$iMethod = 4;
			}

			if($sExtension && (strcasecmp(clsFile::getExtension($sImagePath), $sExtension) !== 0))
			{
				$sImagePath .= '.' . $sExtension;
			}

			return str_replace('/data/', '/' .  $iWidth . 'x' . $iHeight . 'x' . $iMethod . '/', $sImagePath);
		}

		public static function getRGB(string $sColor)
		{
			if(preg_match('/^[#]{1,1}([0-9a-fA-F]){6,6}$/', $sColor))
			{
				return array('red' => hexdec(substr($sColor, 1, 2)), 'green' => hexdec(substr($sColor, 3, 2)), 'blue' => hexdec(substr($sColor, 5, 2)));
			}

			return array(0, 0, 0, 'red' => 0, 'green' => 0, 'blue' => 0);
		}

		// Resizes an image to fit iMaxWidth and iMaxHeight, ignores original image ratio
		public static function getThumb(string $sSourcePath, string $sTargetPath, int $iTargetWidth, int|false $iTargetHeight = false, int $iTargetQuality = 90)
		{
			clsDebug::notice('Generating a new image', __FILE__, __LINE__);
			clsDebug::notice('Source: ' . $sSourcePath);
			clsDebug::notice('Target: ' . $sTargetPath);
			clsDebug::notice('Format: ' . $iTargetWidth . 'x' . $iTargetHeight);
			clsDebug::notice('Quality: ' . $iTargetQuality);

			$bSimpleCopy = false;
			$iFileSize = filesize($sSourcePath);

			if(defined('IMAGE_MAX_RESIZE') && IMAGE_MAX_RESIZE && ($iFileSize > IMAGE_MAX_RESIZE)) // Too big to resize?
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
				clsDebug::quit('File "' . $sSourcePath . '" is too big resize (' . round($iFileSize / 1048576, 3) . 'mb).', __FILE__, __LINE__);
			}
			elseif($iFileSize > 1048576)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1048576, 3) . 'mb');
			}
			elseif($iFileSize > 1024)
			{
				clsDebug::notice('Size: ' . round($iFileSize / 1024, 3) . 'kb');
			}
			else
			{
				clsDebug::notice('Size: ' . round($iFileSize, 3) . 'b');
			}

			$aSourceWidthAndHeight = self::getWidthAndHeight($sSourcePath);

			// Resize by max-height
			$iImageWidth = $iTargetWidth;
			$iImageHeight = $iTargetHeight;
			$sImageBackground = false; // Transparent
			$iImageQuality = $iTargetQuality;

			$iSourceTop = 0;
			$iSourceLeft = 0;
			$iSourceWidth = $aSourceWidthAndHeight[0];
			$iSourceHeight = $aSourceWidthAndHeight[1];

			$iTargetTop = 0;
			$iTargetLeft = 0;
			$iTargetWidth = $iTargetWidth;
			$iTargetHeight = $iTargetHeight;

/*
	echo "<br><br><br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
	print_r('<br>THUMB<br>: ' . $sTargetPath);
	print_r('<br>ORIGINAL<br>W: ' . $aSourceWidthAndHeight[0] . '<br>H: ' . $aSourceWidthAndHeight[1]);
	print_r('<br>IMAGE<br>W: ' . $iImageWidth . '<br>H: ' . $iImageHeight);
	print_r('<br>SOURCE<br>W: ' . $iSourceWidth . '<br>H: ' . $iSourceHeight . '<br>T: ' . $iSourceTop . '<br>L: ' . $iSourceLeft);
	print_r('<br>TARGET<br>W: ' . $iTargetWidth . '<br>H: ' . $iTargetHeight . '<br>T: ' . $iTargetTop . '<br>L: ' . $iTargetLeft);
	exit;
*/

			return self::getResize($iImageWidth, $iImageHeight, $sImageBackground, $sSourcePath, $iSourceTop, $iSourceLeft, $iSourceWidth, $iSourceHeight, $sTargetPath, $iTargetTop, $iTargetLeft, $iTargetWidth, $iTargetHeight, $iImageQuality);
		}

		public static function getType()
		{
		}

		public static function getWatermark()
		{
		}

		public static function getWidth(string $sImagePath, int $iMaxWidth = 0, int $iMaxHeight = 0)
		{
			list($iWidth, $iHeight) = self::getWidthAndHeight($sImagePath, $iMaxWidth, $iMaxHeight);
			return $iWidth;
		}

		public static function getWidthAndHeight(string $sImagePath, int $iMaxWidth = 0, int $iMaxHeight = 0)
		{
			if(is_file($sImagePath) && is_readable($sImagePath) && filesize($sImagePath))
			{
				$aImageSize = @getimagesize($sImagePath);

				if(is_array($aImageSize))
				{
					if($iMaxWidth || $iMaxHeight)
					{
						return self::getMaxWidthAndHeight($aImageSize[0], $aImageSize[1], $iMaxWidth, $iMaxHeight);
					}
					else
					{
						return $aImageSize;
					}
				}
			}

			return [0, 0];
		}
	}
