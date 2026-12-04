<?php

	class clsImageUrl
	{
		public static function getAbsolutePath($sImagePath)
		{
			return clsUrl::getAbsolutePath($sImagePath);
		}

		// Creates an image that fully covers the given ratio
		public static function getCoverByRatio($sSourceUrl, $sTargetUrl = false, $sTargetRatio = '4x3', $iTargetQuality = 90)
		{
			$sSourcePath = self::getAbsolutePath($sSourceUrl);

			if($sSourcePath)
			{
				if($sTargetUrl)
				{
					$sTargetPath = self::getTargetPath($sTargetUrl);
				}
				else
				{
					$sFileHash = clsString::toHash($sSourceUrl . '|coverbyratio|' . strval($sTargetRatio) . '|' . strval($iTargetQuality));

					$sTargetFile = clsFile::getName($sSourcePath, true, true) . '.' . $sFileHash . '.' . clsFile::getExtension($sSourcePath, true);
					$sTargetPath = DATA_PATH . '/thumbs/' . $sTargetFile;
					$sTargetUrl = DATA_URL . '/thumbs/' . $sTargetFile;
				}

				if(clsImage::getCoverByRatio($sSourcePath, $sTargetPath, $sTargetRatio, $iTargetQuality))
				{
					return $sTargetUrl;
				}
			}

			return $sSourceUrl;
		}

		// Creates an image that fully covers the given size
		public static function getCoverBySize($sSourceUrl, $sTargetUrl = false, $iTargetWidth = 0, $iTargetHeight = 0, $iTargetQuality = 90)
		{
			$sSourcePath = self::getAbsolutePath($sSourceUrl);

			if($sSourcePath)
			{
				if($sTargetUrl)
				{
					$sTargetPath = self::getTargetPath($sTargetUrl);
				}
				else
				{
					$sFileHash = clsString::toHash($sSourceUrl . '|coverbysize|' . strval($iTargetWidth) . '|' . strval($iTargetHeight) . '|' . strval($iTargetQuality));

					$sTargetFile = clsFile::getName($sSourcePath, true, true) . '.' . $sFileHash . '.' . clsFile::getExtension($sSourcePath, true);
					$sTargetPath = DATA_PATH . '/thumbs/' . $sTargetFile;
					$sTargetUrl = DATA_URL . '/thumbs/' . $sTargetFile;
				}

				if(clsImage::getCoverBySize($sSourcePath, $sTargetPath, $iTargetWidth, $iTargetHeight, $iTargetQuality))
				{
					return $sTargetUrl;
				}
			}

			return $sSourceUrl;
		}

		// Creates an image that contains the given ratio
		public static function getContainByRatio($sSourceUrl, $sTargetUrl = false, $sTargetRatio = '4x3', $sTargetBackgroundColor = false, $iTargetQuality = 90)
		{
			$sSourcePath = self::getAbsolutePath($sSourceUrl);

			if($sSourcePath)
			{
				if($sTargetUrl)
				{
					$sTargetPath = self::getTargetPath($sTargetUrl);
				}
				else
				{
					$sFileHash = clsString::toHash($sSourceUrl . '|containbyratio|' . strval($sTargetRatio) . '|' . strval($sTargetBackgroundColor) . '|' . strval($iTargetQuality));

					$sTargetFile = clsFile::getName($sSourcePath, true, true) . '.' . $sFileHash . '.' . clsFile::getExtension($sSourcePath, true);
					$sTargetPath = DATA_PATH . '/thumbs/' . $sTargetFile;
					$sTargetUrl = DATA_URL . '/thumbs/' . $sTargetFile;
				}

				if(clsImage::getContainByRatio($sSourcePath, $sTargetPath, $sTargetRatio, $sTargetBackgroundColor, $iTargetQuality))
				{
					return $sTargetUrl;
				}
			}

			return $sSourceUrl;
		}

		// Creates an image that contains the given size
		public static function getContainBySize($sSourceUrl, $sTargetUrl = false, $iTargetWidth = 0, $iTargetHeight = 0, $sTargetBackgroundColor = false, $iTargetQuality = 90)
		{
			$sSourcePath = self::getAbsolutePath($sSourceUrl);

			if($sSourcePath)
			{
				if($sTargetUrl)
				{
					$sTargetPath = self::getTargetPath($sTargetUrl);
				}
				else
				{
					$sFileHash = clsString::toHash($sSourceUrl . '|containbysize|' . strval($iTargetWidth) . '|' . strval($iTargetHeight) . '|' . strval($sTargetBackgroundColor) . '|' . strval($iTargetQuality));

					$sTargetFile = clsFile::getName($sSourcePath, true, true) . '.' . $sFileHash . '.' . clsFile::getExtension($sSourcePath, true);
					$sTargetPath = DATA_PATH . '/thumbs/' . $sTargetFile;
					$sTargetUrl = DATA_URL . '/thumbs/' . $sTargetFile;
				}

				if(clsImage::getContainBySize($sSourcePath, $sTargetPath, $iTargetWidth, $iTargetHeight, $sTargetBackgroundColor, $iTargetQuality))
				{
					return $sTargetUrl;
				}
			}

			return $sSourceUrl;
		}

		public static function getHeight($sSourceUrl, $iMaxWidth = 0, $iMaxHeight = 0)
		{
			list($iWidth, $iHeight) = self::getWidthAndHeight($sSourceUrl, $iMaxWidth, $iMaxHeight);
			return $iHeight;
		}

		// Calculate max width an height for given dimensions
		public static function getMaxWidthAndHeight($iOriginalWidth, $iOriginalHeight, $iMaxWidth = 0, $iMaxHeight = 0)
		{
			return clsImage::getMaxWidthAndHeight($iOriginalWidth, $iOriginalHeight, $iMaxWidth, $iMaxHeight);
		}

		public static function getRatio($sRatio)
		{
			return clsImage::getRatio($sRatio);
		}

		// Creates a resized image
		public static function getResize($iImageWidth, $iImageHeight, $sImageBackground, $sSourceUrl, $iSourceTop, $iSourceLeft, $iSourceWidth, $iSourceHeight, $sTargetUrl, $iTargetTop, $iTargetLeft, $iTargetWidth, $iTargetHeight, $iImageQuality = 90)
		{
			$sSourcePath = self::getAbsolutePath($sSourceUrl);

			if($sSourcePath)
			{
				if($sTargetUrl)
				{
					$sTargetPath = self::getTargetPath($sTargetUrl);
				}
				else
				{
					$sFileHash = clsString::toHash($sSourceUrl . '|resize|' . strval($iTargetWidth) . '|' . strval($iTargetHeight) . '|' . strval($sTargetBackgroundColor) . '|' . strval($iTargetQuality));

					$sTargetFile = clsFile::getName($sSourcePath, true, true) . '.' . $sFileHash . '.' . clsFile::getExtension($sSourcePath, true);
					$sTargetPath = DATA_PATH . '/thumbs/' . $sTargetFile;
					$sTargetUrl = DATA_URL . '/thumbs/' . $sTargetFile;
				}

				if(clsImage::getResize($iImageWidth, $iImageHeight, $sImageBackground, $sSourcePath, $iSourceTop, $iSourceLeft, $iSourceWidth, $iSourceHeight, $sTargetPath, $iTargetTop, $iTargetLeft, $iTargetWidth, $iTargetHeight, $iImageQuality))
				{
					return $sTargetUrl;
				}
			}

			return $sSourceUrl;
		}

		// Resizes an image to fit iMaxWidth and iMaxHeight, but preserve original image ratio
		public static function getResizeByMax($sSourceUrl, $sTargetUrl, $iMaxTargetWidth, $iMaxTargetHeight = false, $iTargetQuality = 90)
		{
			$sSourcePath = self::getAbsolutePath($sSourceUrl);

			if($sSourcePath)
			{
				if($sTargetUrl)
				{
					$sTargetPath = self::getTargetPath($sTargetUrl);
				}
				else
				{
					$sFileHash = clsString::toHash($sSourceUrl . '|resizebymax|' . strval($iTargetWidth) . '|' . strval($iTargetHeight) . '|' . strval($sTargetBackgroundColor) . '|' . strval($iTargetQuality));

					$sTargetFile = clsFile::getName($sSourcePath, true, true) . '.' . $sFileHash . '.' . clsFile::getExtension($sSourcePath, true);
					$sTargetPath = DATA_PATH . '/thumbs/' . $sTargetFile;
					$sTargetUrl = DATA_URL . '/thumbs/' . $sTargetFile;
				}

				if(clsImage::getResizeByMax($sSourcePath, $sTargetPath, $iMaxTargetWidth, $iMaxTargetHeight, $iTargetQuality))
				{
					return $sTargetUrl;
				}
			}

			return $sSourceUrl;
		}

		public static function getRGB($sColor)
		{
			if(preg_match('/^[#]{1,1}([0-9a-fA-F]){6,6}$/', $sColor))
			{
				return array('red' => hexdec(substr($sColor, 1, 2)), 'green' => hexdec(substr($sColor, 3, 2)), 'blue' => hexdec(substr($sColor, 5, 2)));
			}

			return array(0, 0, 0, 'red' => 0, 'green' => 0, 'blue' => 0);
		}

		// Resizes an image to fit iMaxWidth and iMaxHeight, ignores original image ratio
		public static function getThumb($sSourceUrl, $sTargetUrl, $iTargetWidth, $iTargetHeight = false, $iTargetQuality = 90)
		{
			$sSourcePath = self::getAbsolutePath($sSourceUrl);

			if($sSourcePath)
			{
				if($sTargetUrl)
				{
					$sTargetPath = self::getTargetPath($sTargetUrl);
				}
				else
				{
					$sFileHash = clsString::toHash($sSourceUrl . '|thumb|' . strval($iTargetWidth) . '|' . strval($iTargetHeight) . '|' . strval($iTargetQuality));

					$sTargetFile = clsFile::getName($sSourcePath, true, true) . '.' . $sFileHash . '.' . clsFile::getExtension($sSourcePath, true);
					$sTargetPath = DATA_PATH . '/thumbs/' . $sTargetFile;
					$sTargetUrl = DATA_URL . '/thumbs/' . $sTargetFile;
				}

				if(clsImage::getThumb($sSourcePath, $sTargetPath, $iTargetWidth, $iTargetHeight, $iTargetQuality))
				{
					return $sTargetUrl;
				}
			}

			return $sSourceUrl;
		}

		public static function getTargetPath($sTargetUrl)
		{
			if(clsString::startsWith($sTargetUrl, DATA_URL))
			{
				return DATA_PATH . substr($sTargetUrl, strlen(DATA_URL));
			}
			
			return false;
		}

		public static function getType()
		{
		}

		public static function getWatermark()
		{
		}

		public static function getWidth($sImagePath, $iMaxWidth = 0, $iMaxHeight = 0)
		{
			list($iWidth, $iHeight) = self::getWidthAndHeight($sImagePath, $iMaxWidth, $iMaxHeight);
			return $iWidth;
		}

		public static function getWidthAndHeight($sImagePath, $iMaxWidth = 0, $iMaxHeight = 0)
		{
			$sSourcePath = self::getAbsolutePath($sSourceUrl);

			if($sSourcePath)
			{
				return clsImage::getWidthAndHeight($sSourcePath, $iMaxWidth, $iMaxHeight);
			}

			return array(0, 0);
		}
	}
