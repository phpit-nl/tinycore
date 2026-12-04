<?php

class TinyPDF_Helper
{
	// Find the fontcode for current style
	public static function getFontCode($aStyle)
	{
		$sFontFamily = (empty($aStyle['fontfamily']) ? '' : $aStyle['fontfamily']);
		$sFontStyle = (empty($aStyle['bold']) ? '' : 'b') . (empty($aStyle['italic']) ? '' : 'i');

		return trim(preg_replace('/[^a-z]+/', '-', strtolower($sFontFamily)), '-') . '.' . $sFontStyle; // font-family.bi
	}

	// Validate size syntax
	public static function isSize($fSize)
	{
		if(is_numeric($fSize))
		{
			return true;
		}
		elseif(is_string($fSize))
		{
			$sSize = strtolower(strval($fSize));
			$sUnit = trim(substr($sSize, -2, 2));
			$sValue = trim(substr($sSize, 0, -2));

			return is_numeric($sValue) && in_array($sUnit, ['cm', 'in', 'mm', 'pt', 'px']);
		}

		return false;
	}

	// Convert size to prefered unit | Note: PDF uses 72pt/inch
	public static function toSize($fSize, $sUnit = null)
	{
		if($fSize === null)
		{
			return null;
		}

		$fValue = null;

		if(is_numeric($fSize)) // Size in points
		{
			$fValue = $fSize;
		}
		elseif(is_string($fSize))
		{
			$sSize = strtolower(trim($fSize));
			$sSizeUnit = trim(substr($sSize, -2, 2));
			$sSizeValue = trim(substr($sSize, 0, -2));

			if(is_numeric($sSizeValue))
			{
				if($sSizeUnit == 'cm')
				{
					$fValue = floatval($sSizeValue) * (72 / 2.54);
				}
				elseif($sSizeUnit == 'in')
				{
					$fValue = floatval($sSizeValue) * 72;
				}
				elseif($sSizeUnit == 'mm')
				{
					$fValue = floatval($sSizeValue) * (72 / 25.4);
				}
				elseif($sSizeUnit == 'pt')
				{
					$fValue = floatval($sSizeValue);
				}
				elseif($sSizeUnit == 'px')
				{
					$fValue = floatval($sSizeValue);
				}
			}
		}

		if($fValue === null)
		{
			$this->setError('Incorrect size: ' . strval($fSize), __FILE__, __LINE__);
		}
		elseif($sUnit && in_array($sUnit, ['cm', 'in', 'mm', 'pt', 'px']))
		{
			if($sUnit == 'cm')
			{
				return number_format($fValue / (72 / 2.54), 3, '.', '') . 'cm';
			}
			elseif($sUnit == 'in')
			{
				return number_format($fValue / 72, 3, '.', '') . 'in';
			}
			elseif($sUnit == 'mm')
			{
				return number_format($fValue / (72 / 25.4), 3, '.', '') . 'mm';
			}
			elseif($sUnit == 'pt')
			{
				return number_format($fValue, 3, '.', '') . 'pt';
			}
			elseif($sUnit == 'px')
			{
				return number_format($fValue, 3, '.', '') . 'px';
			}
		}

		return $fValue;
	}

	public function write($sString)
	{
		
	}
}