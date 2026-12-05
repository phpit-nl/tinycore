<?php

	class clsInt
	{
		public static function between(int $iCompare, int|false $iLowest = false, int|false $iHeighest = false)
		{
			if($iLowest === false)
			{
				if($iHeighest === false)
				{
					return false;
				}
				else
				{
					return ($iCompare <= $iHeighest);
				}
			}
			elseif($iHeighest === false)
			{
				return ($iCompare >= $iLowest);
			}
			else
			{
				return (($iCompare >= $iLowest) && ($iCompare <= $iHeighest));
			}
		}

		// Find the number of days in a given month
		public static function daysInMonth(int $iMonth, int|false $iYear = false)
		{
			if($iMonth && clsSyntax::isInt($iMonth) && ($iMonth > 0) && ($iMonth < 13))
			{
				if(($iMonth == 1) || ($iMonth == 3) || ($iMonth == 5) || ($iMonth == 7) || ($iMonth == 8) || ($iMonth == 10) || ($iMonth == 12))
				{
					return 31;
				}
				elseif(($iMonth == 4) || ($iMonth == 6) || ($iMonth == 9) || ($iMonth == 11))
				{
					return 30;
				}
				else // February
				{
					if(($iYear !== false) && (($iYear % 4) == 0) && ((($iYear % 100) != 0) || (($iYear % 400) == 0)))
					{
						return 29;
					}
					else
					{
						return 28;
					}
				}
			}

			return 0;
		}

		// Find the number of days in a given year
		public static function daysInYear(int $iYear)
		{
			if((($iYear % 4) == 0) && (($iYear % 100) == 0) && (($iYear % 400) != 0))
			{
				return 366;
			}
			else
			{
				return 365;
			}
		}

		public static function dayToString(int $iDay, bool $bShort = false)
		{
			$aFullDays = array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
			$aShortDays2 = array('Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su');
			$aShortDays3 = array('Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun');

			if($bShort === 3)
			{
				$sDay = $aShortDays3[$iDay];
			}
			elseif($bShort === 2)
			{
				$sDay = $aShortDays2[$iDay];
			}
			elseif($bShort)
			{
				$sDay = $aShortDays2[$iDay];
			}
			else
			{
				$sDay = $aFullDays[$iDay];
			}

			$sDay = t($sDay, null, 'date');

			if($bShort === 1)
			{
				$sDay = substr($sDay, 0, 1);
			}	

			return $sDay;
		}


		public static function formatToMagnitude($xNumber, string $sInputFormat, int $iDecimals = 0, string $sOutputFormat = '', ?bool $bFullScales = null)
		{
			return clsFloat::formatToMagnitude($xNumber, $sInputFormat, $iDecimals, $sOutputFormat, $bFullScales);
		}

		public static function getAsciiChar(int $iCharId)
		{
			return chr($iCharId);
		}
		
		// Find default copyright years
		public static function getCopyrightYear(int $iStartingYear)
		{
			if(TIMESTAMP_YYYY < $iStartingYear)
			{
				return TIMESTAMP_YYYY . ' - ' . $iStartingYear;
			}
			elseif(TIMESTAMP_YYYY > $iStartingYear)
			{
				return $iStartingYear . ' - ' . TIMESTAMP_YYYY;
			}

			return $iStartingYear;
		}

		public static function getMinMax(int $iValue, int $iMin, int $iMax)
		{
			if($iValue < $iMin)
			{
				return $iMin;
			}
			elseif($iValue > $iMax)
			{
				return $iMax;
			}

			return $iValue;
		}

		// 1 = January, 2 = February, ..., 12 = December
		public static function getMonthName(int $iMonth, bool $bShort = false)
		{
			if($iMonth < 1 || $iMonth > 12)
			{
				return '';
			}

			$aMonths = [
				1 => $bShort ? 'Jan' : 'January',
				2 => $bShort ? 'Feb' : 'February',
				3 => $bShort ? 'Mar' : 'March',
				4 => $bShort ? 'Apr' : 'April',
				5 => $bShort ? 'May' : 'May',
				6 => $bShort ? 'Jun' : 'June',
				7 => $bShort ? 'Jul' : 'July',
				8 => $bShort ? 'Aug' : 'August',
				9 => $bShort ? 'Sep' : 'September',
				10 => $bShort ? 'Oct' : 'October',
				11 => $bShort ? 'Nov' : 'November',
				12 => $bShort ? 'Dec' : 'December'
			];

			return t($aMonths[$iMonth], null, 'date');
		}

		public static function getNextId(string $sId, bool $bPrefixYear = false)
		{
			// Find last digit(s) range
			$aChars = clsString::splitToChars($sId);
			$iNextLength = sizeof($aChars);
			$i = $iNextLength;

			while($i > 0)
			{
				$i--;

				if(!clsSyntax::isInt($aChars[$i]))
				{
					break;
				}
			}

			$sPrefix = clsString::getSubstring($sId, 0, $i + 1);
			$sNumber = clsString::getSubstring($sId, $i + 1);
			$iNumberLength = clsString::getLength($sNumber);

			// See if YEAR is used as prefix
			if($bPrefixYear && ($iNumberLength > 6))
			{
				$iYear = intval(clsString::getSubstring($sNumber, 4));

				if(TIMESTAMP_YYYY != $iYear)
				{
					return clsString::fill($sPrefix . TIMESTAMP_YYYY, '1', '0', $iNextLength);
				}
			}

			$iNumber = intval($sNumber) + 1;
			return clsString::fill($sPrefix, $iNumber, '0', $iNextLength);
		}

		public static function getRemainder(int $iValue, int $iDevider)
		{
			$a = str_split($iValue);
			$r = 0;

			foreach($a as $v)
			{
				$r = ((($r * 10) + intval($v)) % $iDevider);
			}

			return $r;
		}

		public static function getUnicodeChar(int $iCharId)
		{
			return mb_convert_encoding('&#' . intval($iCharId) . ';', 'UTF-8', 'HTML-ENTITIES');
		}

		public static function monthToString(int $iMonth, bool $bShort = false)
		{
			$aFullMonths = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
			$aShortMonths = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

			if($bShort)
			{
				$sMonth = $aShortMonths[$iMonth];
			}
			else
			{
				$sMonth = $aFullMonths[$iMonth];
			}

			return t($sMonth, null, 'date');
		}

		public static function getSchoolYear(int $iMonth = TIMESTAMP_M, int $iYear = TIMESTAMP_Y)
		{
			if($iMonth < 8)
			{
				$iYear--;
			}
			
			return $iYear;
		}

		public static function secondsToTime(int $iSeconds, string $sTime = '00:00:00')
		{
			if($iValue = intval($iSeconds))
			{
				$iHours = floor($iValue / 3600);
				$iValue -= ($iHours * 3600);

				$iMinutes = floor($iValue / 60);
				$iValue -= ($iMinutes * 60);

				$iSeconds = $iValue;

				$sTime = ($iHours < 10 ? '0' : '') . $iHours . ':' . ($iMinutes < 10 ? '0' : '') . $iMinutes  . ':' . ($iSeconds < 10 ? '0' : '') . $iSeconds;
			}

			return $sTime;
		}

		public static function secondsToDays(string|int $iSeconds, ?int $iDefault = null)
		{
			if(is_numeric($iSeconds))
			{
				return floor($iSeconds / 86400);
			}

			return $iDefault;
		}

		public static function toFileSize(int $iBytes, string|false $sFormat = 'mb', int $iDecimals = 0)
		{
			$bDynamic = false;

			if($sFormat === false) // Auto detect
			{
				$bDynamic = true;

				if($iBytes > 1073741824)
				{
					$sFormat = 'gb';
				}
				elseif($iBytes > 1048576)
				{
					$sFormat = 'mb';
				}
				else
				{
					$sFormat = 'kb';
				}
			}

			if(strcasecmp($sFormat, 'kb') === 0)
			{
				return number_format($iBytes / 1024, $iDecimals, ',', '') . ($bDynamic ? ' kb' : '');
			}
			elseif(strcasecmp($sFormat, 'mb') === 0)
			{
				return number_format($iBytes / 1048576, $iDecimals, ',', '') . ($bDynamic ? ' mb' : '');
			}
			elseif(strcasecmp($sFormat, 'gb') === 0)
			{
				return number_format($iBytes / 1073741824, $iDecimals, ',', '') . ($bDynamic ? ' gb' : '');
			}

			return $iBytes;
		}

		public static function toLowercase(string|int $iValue, int $iOffset = 0)
		{
			$a = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z'];

			$iValue = floor($iValue + $iOffset);

			while($iValue > 25)
			{
				$iValue -= 26;
			}

			while($iValue < 0)
			{
				$iValue += 26;
			}

			return $a[$iValue];
		}

		public static function toRoman(int $iValue)
		{
			$iValue = intval($iValue);
			$sResult = '';

			$aRoman = [
				'M' => 1000,
				'CM' => 900,
				'D' => 500,
				'CD' => 400,
				'C' => 100,
				'XC' => 90,
				'L' => 50,
				'XL' => 40,
				'X' => 10,
				'IX' => 9,
				'V' => 5,
				'IV' => 4,
				'I' => 1
			];

			foreach($aRoman as $sRoman => $iRoman)
			{
				$iCount = intval($iValue / $iRoman);
				$sResult .= str_repeat($sRoman, $iCount);

				$iValue = ($iValue % $iRoman);
			}

			return $sResult;
		}

		// 0 = A, 1 = B, ..., 25 = Z
		public static function toUppercase(int $iValue, int $iOffset = 0)
		{
			$a = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'];

			$iValue = floor($iValue + $iOffset);

			while($iValue > 25)
			{
				$iValue -= 26;
			}

			while($iValue < 0)
			{
				$iValue += 26;
			}

			return $a[$iValue];
		}

		public static function zeroFill(int $iValue, int $iSize = 3)
		{
			return clsString::fill('', strval(intval($iValue)), '0', $iSize);
		}
	}
