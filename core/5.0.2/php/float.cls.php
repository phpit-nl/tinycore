<?php

	class clsFloat
	{
		public static $iMaxDecimals = 8;
		public static $sMoneyFormat = '{N},{D}';

		public static function between(float $fCompare, float|false $fLowest = false, float|false $fHeighest = false)
		{
			if($fLowest === false)
			{
				if($fHeighest === false)
				{
					return false;
				}
				else
				{
					return ($fCompare <= $fHeighest);
				}
			}
			elseif($fHeighest === false)
			{
				return ($fCompare >= $fLowest);
			}
			else
			{
				return (($fCompare >= $fLowest) && ($fCompare <= $fHeighest));
			}
		}

		public static function calculatePaymentFee(float $fPrice, float $fSurchargePercentage = 0.00, float $fSurchargeFixed = 0.00, int|false $iDecimals = false)
		{
			$fPrice = clsString::toFloat($fPrice);
			$fSurchargeFactor = clsString::toFloat($fSurchargePercentage) / 100;
			$fSurchargeFixed = clsString::toFloat($fSurchargeFixed);

			if($fSurchargePercentage >= 100) // Protection for endless loop!
			{
				clsDebug::quit('Invalid percentage, should be less then 100, but found: "' . $fSurchargePercentage . '".', __FILE__, __LINE__);
			}

			if($fSurchargePercentage > 0)
			{
				$fPaymentFee = (($fPrice * $fSurchargeFactor) + $fSurchargeFixed);
				$fCorrectionFee = $fPaymentFee;

				while($fCorrectionFee > 0.0001)
				{
					$fCorrectionFee = ($fCorrectionFee * $fSurchargeFactor);
					$fPaymentFee += $fCorrectionFee;
				}

				// $fPaymentFee += $fSurchargeFixed;
			}
			else
			{
				$fPaymentFee = $fSurchargeFixed;
			}

			return round($fPaymentFee, $iDecimals);
		}

		// Calculate PRICE excl VAT
		public static function calculatePriceExclVat(float $fPrice, float $fVatPercentage = 21.00, bool $bPricesInclVat = true)
		{
			if($bPricesInclVat)
			{
/*
	Be aware of decimal errors when extracting VAT!

	EXAMPLE OF A DECIMAL ERROR:

	Imagine a product with a price of 100 EURO, incl 21% VAT
	Product price excl vat: 			((100.00 / 121) * 100)   =   82.644628   =>   82.64
	Product vat: 						((100.00 / 121) * 21)    =   17.355372   =>   17.36

	If we recalculate the product price incl VAT by using calculated product price excl VAT
	Product price incl vat (82.64):		((82.64 / 100) * 121)    =     99.9944   =>   99.99 (UNACCEPTABLE RESULT*)
	Product price incl vat (82.65):		((82.65 / 100) * 121)    =    100.0065   =>  100.01 (ACCEPTABLE RESULT**)

	* When the calculated product price is EUR 82.44, this means you charge EUR 17.36 VAT.
	That's EUR 0.01 too much VAT (and we don't want our customers to pay too much VAT)!

	* When the calculated product price would be EUR 82.65, this means you charge EUR 17.35 VAT.
	That's (after rounding) EUR 0.01 too little VAT! Because of rounding, this is accepted by the government
*/


				// Calculate price excl VAT
				$fPriceExcl = ($fPrice / (100 + $fVatPercentage)) * 100;
				$fPriceRounded = round($fPriceExcl, 2);

				// Recalculate price incl VAT
				$fPriceIncl = round(($fPriceRounded / 100) * (100 + $fVatPercentage), 2);

				if($fPriceIncl < $fPrice)
				{
					return round($fPriceRounded + 0.01, 2);
				}
				else
				{
					return $fPriceRounded;
				}
			}

			return round($fPrice, 2);
		}

		// Calculate PRICE incl VAT
		public static function calculatePriceInclVat(float $fPrice, float $fVatPercentage = 21.00, bool $bPricesInclVat = true)
		{
			if($bPricesInclVat)
			{
				return round($fPrice, 2);
			}

			return round(($fPrice / 100) * (100 + $fVatPercentage), 2);
		}

		public static function calculateShipmentFee(float $fPrice, float $fSurchargePercentage = 0.00, float $fSurchargeFixed = 0.00, int|false $iDecimals = false)
		{
			return self::calculatePaymentFee($fPrice, $fSurchargePercentage, $fSurchargeFixed, $iDecimals);
		}

		// Calculate VAT in a given price
		public static function calculateVat(float $fPrice, float $fVatPercentage = 21.00, bool $bPricesInclVat = true)
		{
			if($bPricesInclVat)
			{
				$fPriceExclVat = self::calculatePriceExclVat($fPrice, $fVatPercentage, $bPricesInclVat);
				return round($fPrice - $fPriceExclVat, 2);
			}
			else
			{
				$fPriceInclVat = self::calculatePriceInclVat($fPrice, $fVatPercentage, $bPricesInclVat);
				return round($fPriceInclVat - $fPrice, 2);
			}
		}

		public static function ceil(float $fValue, int $iDecimals = 0)
		{
			if(($iDecimals > 0) && strpos($fValue, '.'))
			{
				$fCorrection = floatval('0.' . str_repeat('0', $iDecimals) . '5');
				return round($fValue + $fCorrection, $iDecimals);
			}
			else
			{
				return ceil($fValue);
			}
		}

		public static function countDecimals(float $fValue, int|bool $iMaxDecimals = false, bool $bIgnoreZeros = false)
		{
			if(is_bool($iMaxDecimals) && $iMaxDecimals)
			{
				$iMaxDecimals = false;
				$bIgnoreZeros = true;
			}

			if($iMaxDecimals !== false)
			{
				$fValue = round($fValue, $iMaxDecimals);
			}

			$a = explode('.', $fValue);

			if(isset($a[1]))
			{
				$s = '' . $a[1];

				if($bIgnoreZeros)
				{
					while(substr($s, -1, 1) === '0')
					{
						$s = substr($s, 0, -1);
					}
				}

				return strlen($s);
			}

			return 0;
		}

		public static function countLeadingZerosFromExponent(float $fValue) // To determine how many zeroes there are after a comma so this can be represented visually for /\d\.\dE[+-]?\d/ floats
		{
			$fValue = floatval($fValue);
			$sValue = strval($fValue);

			if(stripos($sValue, 'e') !== false)
			{
				[$sBase, $sExponent] = explode('e', strtolower($sValue));
				$iExponent = intval($sExponent);

				return ($iExponent < 0) ? (abs($iExponent) - 1) : 0;
			}
			elseif(strpos($sValue, '.') !== false)
			{
				[$sIntegers, $sDecimals] = explode('.', $sValue);
				$sNonZeroDigits = ltrim($sDecimals, '0');

				return strlen($sNonZeroDigits) > 0 ? strpos($sDecimals, $sNonZeroDigits[0]) : 0;
			}
			else
			{
				return 0;
			}
		}

		public static function floor(float $fValue, int $iDecimals = 0)
		{
			if(($iDecimals > 0) && strpos($fValue, '.'))
			{
				$fCorrection = floatval('0.' . str_repeat('0', $iDecimals) . '5');
				return round($fValue - $fCorrection, $iDecimals);
			}
			else
			{
				return floor($fValue);
			}
		}

		public static function format(string $sFormat, array|string|float $fValue, int $iMaxDecimals = 2)
		{
			$fValue = self::round($fValue, $iMaxDecimals);
			$a = explode('.', $fValue);

			$n = $a[0];
			$d = 0;

			if(isset($a[1]))
			{
				$d = $a[1];
			}

			while(strlen($d) < $iMaxDecimals)
			{
				$d .= '0';
			}

			return clsString::replace(['{n}', '{d}'], [$n, $d], $sFormat);
		}

		public static function formatToMagnitude($xNumber, ?string $sInputFormat, int|false $iDecimals = 0, mixed $sOutputFormat = '', ?bool $bFullScales = null) // Parameters in this function are considered case sensitive (this is due to formats and scales being case sensitive) // $xNumber: can be float, integer or numeric string there's no support to put the format in this parameter (yet) // $iDecimals: if false system will determine amount of decimals // $sOutputFormat: give the output format you want as a string (if boolean is given $sOutputFormat will become $bFullScales) // $bFullScales if set to true a compact scale will be used instead: ommitting centi, deci, deca and hecto from $aScales; will default to true // Nice to have: give input format within $xNumber and autodetermine $aFormats[] and $aScales[]; parameter for minimal (maybe even maximal) $sOutputFormat/scale;
		{
			$aFormats = ["m" /* meter */, "g" /* gram */, "s" /* second */, "K" /* kelvin */, "mol" /* mole */, "cd" /* candela */, "l" /* liter */, "L" /* liter (academic) */, "t" /* tonne (metric ton) */, "eV" /* electronvolt */, "bar" /* bar */, "cal" /* calorie */, "B" /* byte */, "bit" /* bit */, "N" /* newton */, "Pa" /* pascal */, "J" /* joule */, "V" /* volt */, "VAh" /* volt-ampere-hour */, "A" /* ampere */, "Ah" /* ampere-hour */, "W" /* watt */, "Wh" /* watt-hour */, "Hz" /* hertz */, "Ω" /* ohm */, "ohm" /* ohm (non-symbol) */, "T" /* tesla */, "H" /* henry */, "S" /* siemens */, "F" /* farad */, "lx" /* lux */, "Bq" /* becquerel */, "Gy" /* gray */, "Sv" /* sievert */, "kat" /* katal */,];
			$aScales = ["y" => -24 /* yocto */, "z" => -21 /* zepto */, "a" => -18 /* atto */, "f" => -15 /* femto */, "p" => -12 /* pico */, "n" => -9 /* nano */, "µ" => -6 /* micro */, "m" => -3 /* milli */, "c" => -2 /* centi */, "d" => -1 /* deci */, "" => 0 /* base unit */, "da" => 1 /* deca */, "h" => 2 /* hecto */, "k" => 3 /* kilo */, "M" => 6 /* mega */, "G" => 9 /* giga */, "T" => 12 /* tera */, "P" => 15 /* peta */, "E" => 18 /* exa */, "Z" => 21 /* zetta */, "Y" => 24 /* yotta */,];
			$aUnitModifiers = ["" /* no modifier */, "²" /* square */, "2" /* square */,"³" /* cubic */, "3" /* cubic */,];

			$fNumber = clsString::toFloat($xNumber);
			$sInputFormat = empty($sInputFormat) ? ' ' : $sInputFormat;
			$sFormat = $sInputFormat;
			$iDecimals = ($iDecimals !== false) ? intval($iDecimals) : false;
			$bFullScales = is_null($bFullScales) ? ($sOutputFormat !== false) : ($bFullScales !== false);
			$sOutputFormat = (is_bool($sOutputFormat) || is_empty($sOutputFormat)) ? false : $sOutputFormat;

			$sOutput = clsFloat::toText($fNumber, $iDecimals) . $sInputFormat;

			// Figure out modifier
			if($iModifierId = intval(array_search(mb_substr($sFormat, -1, null, 'UTF-8'), $aUnitModifiers)))
			{
				$sFormat = mb_substr($sFormat, 0, -1, 'UTF-8');
			}

			$iModifier = ($iModifierId > 2) ? 3 : (($iModifierId > 0) ? 2 : 1);


			// Figure out the base input format (will keep given input format if none found)
			// Also figure out the input prefix scale
			$sInputPrefixFormat = "";

			if(($iFormatId = array_search($sFormat, $aFormats)) !== false)
			{
				$sFormat = $aFormats[$iFormatId];
			}
			elseif(strlen($sFormat) > 1)
			{
				if((($iFormatId = array_search(substr($sFormat, 1), $aFormats)) !== false) && (array_search(substr($sFormat, 0, 1), array_keys($aScales)) !== false))
				{
					$sInputPrefixFormat = substr($sFormat, 0, 1);
					$sFormat = $aFormats[$iFormatId];
				}
				elseif(strlen($sFormat) > 2)
				{
					if((($iFormatId = array_search(substr($sFormat, 2), $aFormats)) !== false) && (array_search(substr($sFormat, 0, 2), array_keys($aScales)) !== false))
					{
						$sInputPrefixFormat = substr($sFormat, 0, 2);
						$sFormat = $aFormats[$iFormatId];
					}
				}
			}


			// Figure out output string
			if(is_string($sOutputFormat))
			{
				$sOutputFormat = $sOutputFormat;

				// Figure out modifier for output
				if($iModifierId = intval(array_search(mb_substr($sOutputFormat, -1, null, 'UTF-8'), $aUnitModifiers)))
				{
					$sOutputFormat = substr($sOutputFormat, 0, -1);
				}

				// Figure out the base ouput format (will keep given ouput format if none found)
				// Also figure out the ouput prefix scale
				$sOutputPrefixFormat = "";

				if(($iFormatId = array_search($sOutputFormat, $aFormats)) !== false)
				{
					$sFormat = $aFormats[$iFormatId];
				}
				elseif(strlen($sOutputFormat) > 1)
				{
					if((($iFormatId = array_search(substr($sOutputFormat, 1), $aFormats)) !== false) && (array_search(substr($sOutputFormat, 0, 1), array_keys($aScales)) !== false))
					{
						$sOutputPrefixFormat = substr($sOutputFormat, 0, 1);
						$sFormat = $aFormats[$iFormatId];
					}
					elseif(strlen($sOutputFormat) > 2)
					{
						if((($iFormatId = array_search(substr($sOutputFormat, 2), $aFormats)) !== false) && (array_search(substr($sOutputFormat, 0, 2), array_keys($aScales)) !== false))
						{
							$sOutputPrefixFormat = substr($sOutputFormat, 0, 2);
							$sFormat = $aFormats[$iFormatId];
						}
					}
				}

				// Check if prefixes exist otherwise just $sOutput input like in beginning of function
				if((array_search($sInputPrefixFormat, array_keys($aScales)) !== false) && (array_search($sOutputPrefixFormat, array_keys($aScales)) !== false))
				{
					$iOldScale = $aScales[$sInputPrefixFormat];
					$iNewScale = $aScales[$sOutputPrefixFormat];
					$iModifier = ($iModifierId > 2) ? 3 : (($iModifierId > 0) ? 2 : 1);
					$fNumber = $fNumber / pow(10, (($iNewScale - $iOldScale) * $iModifier));
					$sOutput = clsFloat::toText($fNumber, $iDecimals) . ' ' . $sOutputPrefixFormat . $sFormat . $aUnitModifiers[$iModifierId];
				}
			}
			else // Dynamic scales (automatic determeting)
			{
				if($bFullScales === false)
				{
					// Auto format using the compact scale, skipping non 10³ scale steps (centi, deci, deca, hecto)
					$aScales = array_diff($aScales, [-2, -1, 1, 2]);
				}

				$iOldScale = $aScales[$sInputPrefixFormat];
				// Calculate with $fNumber from base unit scale
				$fNumber = $fNumber * pow(10, $iOldScale * $iModifier);
				// Pre-determine $iNumberLength as base unit scale, reset if not true
				$iNumberLength = 0;

				if($fNumber > -1 && $fNumber < 1)
				{
					$iNumberLength = 0 - (1 + clsFloat::countLeadingZerosFromExponent($fNumber));
				}
				elseif($fNumber > 1 || $fNumber < -1)
				{
					$iNumberLength = floor(strlen(strval(floor($fNumber))) / $iModifier) - 1;
				}

				$aNewScale = clsArray::getClosestValue($aScales, $iNumberLength, -1, true);
				$sOutputPrefixFormat = array_key_first($aNewScale);
				$iNewScale = $aNewScale[$sOutputPrefixFormat];

				$fNumber = $fNumber / pow(10, $iNewScale * $iModifier);
				$sOutput = clsFloat::toText($fNumber, $iDecimals) . ' ' . $sOutputPrefixFormat . $sFormat . $aUnitModifiers[$iModifierId];
			}

			return $sOutput;
		}

		public static function getMoney(float $fPrice)
		{
			$sCode = '';
			$sSymbol = '';

			if($fPrice < 0)
			{
				$fPrice = abs($fPrice);
				list($iNumber, $iDigits) = self::splitDecimals($fPrice);

				$sNumber = '-' . strval($iNumber);
				$sNumberWithDots = '-' . number_format($iNumber, 0, '', '.');
				$sNumberWithCommas = '-' . number_format($iNumber, 0, '', ',');
				$sDigits = ($iDigits < 10 ? '0' : '') . $iDigits;
			}
			else
			{
				list($iNumber, $iDigits) = self::splitDecimals($fPrice);

				$sNumber = strval($iNumber);
				$sNumberWithDots = number_format($iNumber, 0, '', '.');
				$sNumberWithCommas = number_format($iNumber, 0, '', ',');
				$sDigits = ($iDigits < 10 ? '0' : '') . $iDigits;
			}

			return str_replace(['{N.N}', '{N,N}', '{N}', '{D}', '{S}', '{C}'], [$sNumberWithDots, $sNumberWithCommas, $sNumber, $sDigits, $sSymbol, $sCode], self::$sMoneyFormat);
		}

		public static function getRest(float $fHaystack, float $fNeedle = 1, int $iRound = 8)
		{
			if($fNeedle == 0)
			{
				return 0;
			}
			else
			{
				$bNegative = false;

				if($fNeedle < 0)
				{
					$fNeedle = ($fNeedle * -1);
				}

				if($fHaystack < 0)
				{
					$bNegative = true;
					$fHaystack = ($fHaystack * -1);
				}

				while($fHaystack >= $fNeedle)
				{
					$fHaystack = round($fHaystack - $fNeedle, $iRound); // Avoid problems with float values
				}

				if($bNegative && $fHaystack)
				{
					$fHaystack = ($fHaystack * -1);
				}

				return $fHaystack;
			}
		}

		public static function round(float $fValue, int|false $iDecimals = false, float|false $fRound = false)
		{
			$fValue = clsFloat::toFloat($fValue);

			if($fRound !== false)
			{
				$fRest = clsFloat::getRest($fValue, $fRound);

				if($fRest > 0)
				{
					$fValue = (($fValue - $fRest) + $fRound);
				}
			}

			if($iDecimals !== false)
			{
				return round($fValue, $iDecimals);
			}

			return $fValue;
		}

		public static function setMoney($xFormat, $xCurrency = null)
		{
			$sMoneyFormat = '{N},{D}';

			if(is_string($xFormat) && (strpos($xFormat, '":"') !== false))
			{
				$xFormat = json_decode($xFormat);
			}

			if(is_string($xFormat))
			{
				$sMoneyFormat = $xFormat;
			}
			elseif(is_array($xFormat))
			{
				if(!empty($xFormat['format']))
				{
					$sMoneyFormat = $xFormat['format'];
				}

				if(!empty($xFormat['code']))
				{
					$sMoneyFormat = str_replace('{C}', $xFormat['code'], $sMoneyFormat);
				}

				if(!empty($xFormat['symbol']))
				{
					$sMoneyFormat = str_replace('{S}', $xFormat['symbol'], $sMoneyFormat);
				}
			}

			if($xCurrency)
			{
				if(is_string($xCurrency) && (strpos($xCurrency, '":"') !== false))
				{
					$xCurrency = json_decode($xCurrency);
				}

				if(is_array($xCurrency))
				{
					if(!empty($xCurrency['code']))
					{
						$sMoneyFormat = str_replace('{C}', $xCurrency['code'], $sMoneyFormat);
					}

					if(!empty($xCurrency['symbol']))
					{
						$sMoneyFormat = str_replace('{S}', $xCurrency['symbol'], $sMoneyFormat);
					}
				}
			}

			self::$sMoneyFormat = $sMoneyFormat;

			return $sMoneyFormat;
		}

		public static function splitDecimals(float $fValue, int $iDecimals = 2)
		{
			$iNumber = floor($fValue);
			$iDigits = round(round(($fValue - $iNumber) * pow(10, self::$iMaxDecimals)) / pow(10, self::$iMaxDecimals - $iDecimals));

			if($iDigits >= pow(10, $iDecimals))
			{
				$iNumber++;
				$iDigits -= pow(10, $iDecimals);
			}

			return [$iNumber, $iDigits];
		}

		public static function toDollar($xFloat, string|false $sThousandSign = false)
		{
			if(is_empty($xFloat))
			{
				return $xFloat;
			}

			return '$ ' . self::toText($xFloat, 2, ',', $sThousandSign);
		}

		public static function toEur($xFloat, string|false $sThousandSign = false)
		{
			if(is_empty($xFloat))
			{
				return $xFloat;
			}

			return 'EUR ' . self::toText($xFloat, 2, ',', $sThousandSign);
		}

		public static function toEuro($xFloat, string|false $sThousandSign = false)
		{
			if(is_empty($xFloat))
			{
				return $xFloat;
			}

			return '€ ' . self::toText($xFloat, 2, ',', $sThousandSign);
		}

		public static function toFloat($xFloat, int|false $iDecimals = false)
		{
			if(is_empty($xFloat))
			{
				return $xFloat;
			}

			$fValue = 0;

			if(is_float($sString) || is_int($sString))
			{
				$fValue = $sString;
			}
			elseif(is_string($sString))
			{
				$iComma = strpos($sString, ',');
				$iPeriod = strpos($sString, '.');

				if(($iComma !== false) && ($iPeriod !== false))
				{
					if($iComma < $iPeriod) // American Notation: 1,000,000.00
					{
						$sString = self::replace(',', '', $sString);
					}
					else // Europe Notation: 1.000.000,00
					{
						$sString = self::replace('.', '', $sString);
					}
				}

				// Fix decimal sign
				$sString = self::replace(',', '.', $sString);

				if(is_numeric($sString))
				{
					$iRound = (($iDecimals !== false) ? 8 : $iDecimals) + 1;

					$aValue = explode('.', $sString);
					$sDecimals = '';

					if(sizeof($aValue) > 1)
					{
						$sDecimals = array_pop($aValue);
						$sDecimals = substr($sDecimals, 0, $iRound);
					}

					$fValue = floatval(implode('', $aValue) . '.' . ($sDecimals ?: '0'));
				}
			}

			if($iDecimals !== false)
			{
				$fValue = round($fValue, $iDecimals);
			}

			return $fValue;
		}

		// Format 5.5 to 5:30
		public static function toHours($xFloat)
		{
			$fValue = clsString::toFloat($xFloat);

			$iHours = floor($fValue);
			$iMinutes = floor(($fValue - $iHours) * 60);

			return $iHours . ':' . (($iMinutes < 10) ? '0' : '') . $iMinutes;
		}

		public static function toMoney($xFloat, string|false $sThousandSign = false)
		{
			if(is_empty($xFloat))
			{
				return $xFloat;
			}

			return '€ ' . self::toText($xFloat, 2, ',', $sThousandSign);
		}

		public static function toString(float $fValue, int|false $iDecimals = false, string|false $sDecimalSign = false, string|false $sThousandSign = false)
		{
			return self::toText($fValue, $iDecimals, $sDecimalSign, $sThousandSign);
		}

		public static function toText(mixed $fValue, string|int|false $iDecimals = false, string|false $sDecimalSign = false, string|false $sThousandSign = false)
		{
			if(is_empty($fValue))
			{
				return $fValue;
			}

			if(!is_float($fValue) && !is_integer($fValue))
			{
				if(strpos($fValue, '.') === false)
				{
					$fValue = clsString::replace(',', '.', $fValue);
				}
				else
				{
					$fValue = clsString::replace(',', '', $fValue);
				}

				if(clsSyntax::isFloat($fValue) == false)
				{
					$fValue = 0.00;
				}
			}

			if($sDecimalSign === false)
			{
				$sDecimalSign = ',';
			}

			if($sThousandSign === false)
			{
				$sThousandSign = '';
			}

			if(!is_numeric($iDecimals))
			{
				$sValue = '' . round($fValue, self::$iMaxDecimals);

				if(($iOffset = strpos($sValue, '.')) !== false)
				{
					// Find number of decimals, but limit upto self::$iMaxDecimals
					$iDecimals = min(strlen($sValue) - ($iOffset + 1), self::$iMaxDecimals);
				}
				else
				{
					// No decimals found
					$iDecimals = 0;
				}
			}

			return number_format($fValue, $iDecimals, $sDecimalSign, $sThousandSign);
		}
	}
