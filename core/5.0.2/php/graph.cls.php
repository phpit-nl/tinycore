<?php

	class clsGraph
	{
		public static function getCssColor($xColor)
		{
			if(is_array($xColor))
			{
				if(array_key_exists('alpha', $xColor))
				{
					$iAlpha = $xColor['alpha'];

					if($iAlpha === 0)
					{
						$fAlpha = 1;
					}
					elseif($iAlpha === 127)
					{
						$fAlpha = 0;
					}
					else
					{
						$fAlpha = 1 - ($iAlpha / 127);
					}

					return 'rgba(' . $xColor['red'] . ', ' . $xColor['green'] . ', ' . $xColor['blue'] . ', ' . $fAlpha . ')';
				}
				else
				{
					return 'rgb(' . $xColor['red'] . ', ' . $xColor['green'] . ', ' . $xColor['blue'] . ')';
				}
			}
			elseif(self::isHexColor($xColor))
			{
				return $xColor;
			}

			return '';
		}

		public static function getDecimals(float $fValue, bool $bStripTrailingZero = true, int $iMaxDecimals = 12)
		{
			$sValue = number_format($fValue, $iMaxDecimals, '.', '');

			if($iOffset = strpos($sValue, '.'))
			{
				if($bStripTrailingZero)
				{
					while(substr($sValue, -1, 1) === '0')
					{
						$sValue = substr($sValue, 0, strlen($sValue) - 1);
					}
				}

				return strlen(substr($sValue, $iOffset + 1));
			}

			return 0;
		}

		public static function getStringHeight(int $iFontSize, string|false $sString = false)
		{
			return imagefontheight($iFontSize);
		}

		public static function getStringWidth(int $iFontSize, string|false $sString = false)
		{
			return imagefontwidth($iFontSize) * $sString;
		}

		public static function getRandomColor($xRandomAlpha = false)
		{
			$iRed = rand(0, 255);
			$iGreen = rand(0, 255);
			$iBlue = rand(0, 255);

			if($xRandomAlpha === true)
			{
				$iAlpha = rand(0, 127);
			}
			elseif(is_numeric($xRandomAlpha) && ($xRandomAlpha >= 0) && ($xRandomAlpha < 128))
			{
				$iAlpha = intval($xRandomAlpha);
			}
			else
			{
				$iAlpha = 0;
			}

			return ['red' => $iRed, 'green' => $iGreen, 'blue' => $iBlue, 'alpha' => $iAlpha];
		}

		public static function getRGB($xColor)
		{
			$aColor = ['red' => 0, 'green' => 0, 'blue' => 0];

			if(($xColor === false) || in_array($xColor, array('', 'transparent')))
			{
				$aColor = ['red' => 254, 'green' => 254, 'blue' => 254];
			}
			elseif(is_array($xColor))
			{
				$bFallback = true;

				if(array_key_exists('red', $xColor) && is_numeric($xColor['red']) && ($xColor['red'] >= 0) && ($xColor['red'] < 256))
				{
					$bFallback = false;
					$aColor['red'] = intval($xColor['red']);
				}

				if(array_key_exists('green', $xColor) && is_numeric($xColor['green']) && ($xColor['green'] >= 0) && ($xColor['green'] < 256))
				{
					$bFallback = false;
					$aColor['green'] = intval($xColor['green']);
				}

				if(array_key_exists('blue', $xColor) && is_numeric($xColor['blue']) && ($xColor['blue'] >= 0) && ($xColor['blue'] < 256))
				{
					$bFallback = false;
					$aColor['blue'] = intval($xColor['blue']);
				}

				if($bFallback)
				{
					if(array_key_exists(0, $xColor) && is_numeric($xColor[0]) && ($xColor[0] >= 0) && ($xColor[0] < 256))
					{
						$aColor['red'] = intval($xColor[0]);
					}

					if(array_key_exists(1, $xColor) && is_numeric($xColor[1]) && ($xColor[1] >= 0) && ($xColor[1] < 256))
					{
						$aColor['green'] = intval($xColor[1]);
					}

					if(array_key_exists(2, $xColor) && is_numeric($xColor[2]) && ($xColor[2] >= 0) && ($xColor[2] < 256))
					{
						$aColor['blue'] = intval($xColor[2]);
					}
				}
			}
			elseif(self::isHexColor($xColor))
			{
				$aColor['red'] = hexdec(substr($xColor, 1, 2));
				$aColor['green'] = hexdec(substr($xColor, 3, 2));
				$aColor['blue'] = hexdec(substr($xColor, 5, 2));
			}

			return $aColor;
		}

		public static function getRGBA($xColor)
		{
			$aColor = ['red' => 0, 'green' => 0, 'blue' => 0, 'alpha' => 0];

			if(($xColor === false) || in_array($xColor, ['', 'transparent']))
			{
				$aColor = ['red' => 255, 'green' => 255, 'blue' => 255, 'alpha' => 127];
			}
			elseif(is_array($xColor))
			{
				$bFallback = true;

				if(array_key_exists('red', $xColor) && is_numeric($xColor['red']) && ($xColor['red'] >= 0) && ($xColor['red'] < 256))
				{
					$bFallback = false;
					$aColor['red'] = intval($xColor['red']);
				}

				if(array_key_exists('green', $xColor) && is_numeric($xColor['green']) && ($xColor['green'] >= 0) && ($xColor['green'] < 256))
				{
					$bFallback = false;
					$aColor['green'] = intval($xColor['green']);
				}

				if(array_key_exists('blue', $xColor) && is_numeric($xColor['blue']) && ($xColor['blue'] >= 0) && ($xColor['blue'] < 256))
				{
					$bFallback = false;
					$aColor['blue'] = intval($xColor['blue']);
				}

				if(array_key_exists('alpha', $xColor) && is_numeric($xColor['alpha']) && ($xColor['alpha'] >= 0) && ($xColor['alpha'] < 128))
				{
					$bFallback = false;
					$aColor['alpha'] = intval($xColor['alpha']);
				}

				if($bFallback)
				{
					if(array_key_exists(0, $xColor) && is_numeric($xColor[0]) && ($xColor[0] >= 0) && ($xColor[0] < 256))
					{
						$aColor['red'] = intval($xColor[0]);
					}

					if(array_key_exists(1, $xColor) && is_numeric($xColor[1]) && ($xColor[1] >= 0) && ($xColor[1] < 256))
					{
						$aColor['green'] = intval($xColor[1]);
					}

					if(array_key_exists(2, $xColor) && is_numeric($xColor[2]) && ($xColor[2] >= 0) && ($xColor[2] < 256))
					{
						$aColor['blue'] = intval($xColor[2]);
					}

					if(array_key_exists(3, $xColor) && is_numeric($xColor[3]) && ($xColor[3] >= 0) && ($xColor[3] < 128))
					{
						$aColor['alpha'] = intval($xColor[3]);
					}
				}
			}
			elseif(self::isHexColor($xColor))
			{
				$aColor['red'] = hexdec(substr($xColor, 1, 2));
				$aColor['green'] = hexdec(substr($xColor, 3, 2));
				$aColor['blue'] = hexdec(substr($xColor, 5, 2));
			}

			return $aColor;
		}

		protected static function isHexColor(mixed $sColor)
		{
			if(is_string($sColor) && (strcmp($sColor, '') !== 0))
			{
				$sRegex = '/^[#]{1,1}([0-9a-fA-F]){6,6}$/';
				if(preg_match($sRegex, $sColor))
				{
					return true;
				}
			}

			return false;
		}

		/*
			$sFilePath:		A filepath to output the image
							A filepath to store the image
		*/
		public static function saveImage($rImage, string $sFilePath)
		{
			if(strpos($sFilePath, '/') === false)
			{
				header('Pragma: public');
				header('Expires: 0');
				header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
				header('Content-Type: image/png');
				header('Content-Disposition: attachment; filename="' . $sFilePath . '"');
				imagepng($rImage);
				imagedestroy($rImage);
				exit;
			}
			else
			{
				imagepng($rImage, $sFilePath);
				chmod($sFilePath, 0777);
			}
		}

		public static function setImageBackground($rImage, array|false $aColor = false)
		{
			$iBackgroundColor = false;

			if($aColor === false)
			{
				$iBackgroundColor = imagecolorallocate($rImage, 222, 222, 222);
				imagecolortransparent($rImage, $iBackgroundColor);
			}
			elseif(is_array($aColor))
			{
				if(array_key_exists('alpha', $aColor))
				{
					$iBackgroundColor = imagecolorallocatealpha($rImage, $aColor['red'], $aColor['green'], $aColor['blue'], $aColor['alpha']);
				}
				else
				{
					$iBackgroundColor = imagecolorallocate($rImage, $aColor['red'], $aColor['green'], $aColor['blue']);
				}
			}
			elseif(self::isHexColor($aColor))
			{
				$aColor = self::getRGB($aColor);
				$iBackgroundColor = imagecolorallocate($rImage, $aColor['red'], $aColor['green'], $aColor['blue']);
			}
			else
			{
				$iBackgroundColor = imagecolorallocate($rImage, 255, 255, 255);
			}

			imagefill($rImage, 0, 0, $iBackgroundColor);

			return $iBackgroundColor;
		}

		public static function setImageColor($rImage, array $aColor)
		{
			if(array_key_exists('alpha', $aColor))
			{
				return imagecolorallocatealpha($rImage, $aColor['red'], $aColor['green'], $aColor['blue'], $aColor['alpha']);
			}
			else
			{
				return imagecolorallocate($rImage, $aColor['red'], $aColor['green'], $aColor['blue']);
			}
		}
	}
