<?php

	class clsTimestamp
	{
		// Get days since 01-01-2000
		public static function daysInDate($xTimestamp, int $iOffsetYear = 2000)
		{
			$aTimestamp = static::toArray($xTimestamp);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			$iYears = $aTimestamp['year'];
			$iMonths = $aTimestamp['month'];
			$iDays = $aTimestamp['day'];

			$iCount = 0;

			if($iYears >= $iOffsetYear)
			{
				for($i = $iOffsetYear; $i < $iYears; $i++)
				{
					$iCount += clsInt::daysInYear($i);
				}

				for($i = 1; $i < $iMonths; $i++)
				{
					$iCount += clsInt::daysInMonth($i, $iYears);
				}

				$iCount += $iDays;
			}

			return $iCount;
		}

		// Find the number of days in a given month
		public static function daysInMonth($xTimestamp)
		{
			$aTimestamp = static::toArray($xTimestamp);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return clsInt::daysInMonth($aTimestamp['month'], $aTimestamp['year']);
		}

		// Find the number of days in a given year
		public static function daysInYear($xTimestamp)
		{
			$aTimestamp = static::toArray($xTimestamp);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return clsInt::daysInYear($aTimestamp['year']);
		}

		public static function dayToString($xTimestamp, bool $bShort = false)
		{
			$aTimestamp = static::toArray($xTimestamp);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return clsInt::dayToString($aTimestamp['day'], $bShort);
		}

		public static function format($xTimestamp, array|string $sFormat = 'd-m-Y, H:i:s')
		{
			if($aTimestamp = static::toArray($xTimestamp))
			{
				$iTimestamp = mktime($aTimestamp['hour'], $aTimestamp['minute'], $aTimestamp['second'], $aTimestamp['month'], $aTimestamp['day'], $aTimestamp['year']);

				if($sFormat)
				{
					return clsTimestamp::getTranslation($aTimestamp, $sFormat);
				}

				return $iTimestamp;
			}

			return null;
		}

		// Find the current age of a person bij his birthday
		public static function getAge($xTimestamp)
		{
			$aTimestamp = static::toArray($xTimestamp);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			$iBirthYear = $aTimestamp['year'];
			$iBirthMonth = $aTimestamp['month'];
			$iBirthDay = $aTimestamp['day'];

			$iCurrentYear = date('Y', TIMESTAMP_NOW);
			$iCurrentMonth = date('n', TIMESTAMP_NOW);
			$iCurrentDay = date('j', TIMESTAMP_NOW);

			if($iCurrentYear > $iBirthYear)
			{
				if($iCurrentMonth > $iBirthMonth)
				{
					return ($iCurrentYear - $iBirthYear);
				}
				elseif($iCurrentMonth == $iBirthMonth)
				{
					if($iCurrentDay >= $iBirthDay)
					{
						return ($iCurrentYear - $iBirthYear);
					}
					else
					{
						return (($iCurrentYear - $iBirthYear) - 1);
					}
				}
				else
				{
					return (($iCurrentYear - $iBirthYear) - 1);
				}
			}

			return 0;
		}
		
		// Find default copyright years
		public static function getCopyrightYear($xTimestamp)
		{
			$aTimestamp = static::toArray($xTimestamp);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return clsInt::getCopyrightYear($aTimestamp['year']);
		}

		public static function getDay($xTimestamp, bool $bLeadingZeros = false)
		{
			$aTimestamp = static::toArray($xTimestamp, $bLeadingZeros);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['day'];
		}

		public static function getDayName($xTimestamp, bool $bShort = false)
		{
			return static::getWeekdayName($xTimestamp, $bShort);
		}

		public static function getDays($xTimestamp, bool $bLeadingZeros = false)
		{
			$aTimestamp = static::toArray($xTimestamp, $bLeadingZeros);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['day'];
		}
		
		public static function getHour($xTimestamp, bool $bLeadingZeros = false)
		{
			$aTimestamp = static::toArray($xTimestamp, $bLeadingZeros);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['hour'];
		}

		public static function getHours($xTimestamp, bool $bLeadingZeros = false)
		{
			$aTimestamp = static::toArray($xTimestamp, $bLeadingZeros);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['hour'];
		}

		public static function getIntervals(?bool $bPlural = null)
		{
			if(is_null($bPlural))
			{
				return [
					'hour' => t('Hour', null, 'date'),
					'minute' => t('Minute', null, 'date'),
					'second' => t('Second', null, 'date'),
					'day' => t('Day', null, 'date'),
					'week' => t('Week', null, 'date'),
					'month' => t('Month', null, 'date'),
					'year' => t('Year', null, 'date'),
					'hours' => t('Hours', null, 'date'),
					'minutes' => t('Minutes', null, 'date'),
					'seconds' => t('Seconds', null, 'date'),
					'days' => t('Days', null, 'date'),
					'weeks' => t('Weeks', null, 'date'),
					'months' => t('Months', null, 'date'),
					'years' => t('Years', null, 'date')
				];
			}
			elseif($bPlural)
			{
				return [
					'hour' => t('Hours', null, 'date'),
					'minute' => t('Minutes', null, 'date'),
					'second' => t('Seconds', null, 'date'),
					'day' => t('Days', null, 'date'),
					'week' => t('Weeks', null, 'date'),
					'month' => t('Months', null, 'date'),
					'year' => t('Years', null, 'date'),
					'hours' => t('Hours', null, 'date'),
					'minutes' => t('Minutes', null, 'date'),
					'seconds' => t('Seconds', null, 'date'),
					'days' => t('Days', null, 'date'),
					'weeks' => t('Weeks', null, 'date'),
					'months' => t('Months', null, 'date'),
					'years' => t('Years', null, 'date')
				];
			}
			else
			{
				return [
					'hour' => t('Hour', null, 'date'),
					'minute' => t('Minute', null, 'date'),
					'second' => t('Second', null, 'date'),
					'day' => t('Day', null, 'date'),
					'week' => t('Week', null, 'date'),
					'month' => t('Month', null, 'date'),
					'year' => t('Year', null, 'date'),
					'hours' => t('Hour', null, 'date'),
					'minutes' => t('Minute', null, 'date'),
					'seconds' => t('Second', null, 'date'),
					'days' => t('Day', null, 'date'),
					'weeks' => t('Week', null, 'date'),
					'months' => t('Month', null, 'date'),
					'years' => t('Year', null, 'date')
				];
			}
		}

		// Parse microtime
		public static function getMicrotime(string|false $sMicrotime = false)
		{
			if($sMicrotime === false)
			{
				$sMicrotime = microtime();
			}

			list($usec, $sec) = explode(' ', $sMicrotime);
			return ((float) $usec + (float) $sec);
		}

		public static function getMinute($xTimestamp, bool $bLeadingZeros = false)
		{
			$aTimestamp = static::toArray($xTimestamp, $bLeadingZeros);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['minute'];
		}

		public static function getMinutes($xTimestamp, bool $bLeadingZeros = false)
		{
			$aTimestamp = static::toArray($xTimestamp, $bLeadingZeros);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['minute'];
		}

		public static function getMonth($xTimestamp, bool $bLeadingZeros = false)
		{
			$aTimestamp = static::toArray($xTimestamp, $bLeadingZeros);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['month'];
		}

		public static function getMonthName($xTimestamp, bool $bShort = false)
		{
			if($iMonth = static::getMonth($xTimestamp))
			{
				return clsInt::monthToString($iMonth, $bShort);
			}

			return null;
		}

		public static function getMonths($xTimestamp, bool $bLeadingZeros = false)
		{
			$aTimestamp = static::toArray($xTimestamp, $bLeadingZeros);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['month'];
		}

		public static function getQuarter($xTimestamp)
		{
			if($iMonth = static::getMonth($xTimestamp))
			{
				if($iMonth < 4)
				{
					return 1; // Q1
				}
				elseif($iMonth < 7)
				{
					return 2; // Q2
				}
				elseif($iMonth < 10)
				{
					return 3; // Q3
				}
				elseif($iMonth < 13)
				{
					return 4; // Q4
				}
			}

			return null;
		}

		public static function getSchoolYear($xTimestamp)
		{
			$aTimestamp = static::toArray($xTimestamp);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return clsInt::getSchoolYear($aTimestamp['month'], $aTimestamp['year']);
		}

		public static function getSecond($xTimestamp, bool $bLeadingZeros = false)
		{
			$aTimestamp = static::toArray($xTimestamp, $bLeadingZeros);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['second'];
		}

		public static function getSeconds($xTimestamp, bool $bLeadingZeros = false)
		{
			$aTimestamp = static::toArray($xTimestamp, $bLeadingZeros);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['second'];
		}

		public static function getTranslation($xTimestamp, string $sFormat = 'l j F Y')
		{
			$aTimestamp = static::toArray($xTimestamp);

			if(empty($aTimestamp))
			{
				if($xTimestamp && is_string($xTimestamp))
				{
					$sTimestamp = $xTimestamp;
				}
				else
				{
					return $aTimestamp;
				}
			}
			else
			{
				$iTimestamp = mktime($aTimestamp['hour'], $aTimestamp['minute'], $aTimestamp['second'], $aTimestamp['month'], $aTimestamp['day'], $aTimestamp['year']);
				$sTimestamp = date($sFormat, $iTimestamp);
			}

			$aSearch = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'];
			$aReplace = [t('January', null, 'date'), t('February', null, 'date'), t('March', null, 'date'), t('April', null, 'date'), t('May', null, 'date'), t('June', null, 'date'), t('July', null, 'date'), t('August', null, 'date'), t('September', null, 'date'), t('October', null, 'date'), t('November', null, 'date'), t('December', null, 'date'), t('Jan', null, 'date'), t('Feb', null, 'date'), t('Mar', null, 'date'), t('Apr', null, 'date'), t('May', null, 'date'), t('Jun', null, 'date'), t('Jul', null, 'date'), t('Aug', null, 'date'), t('Sep', null, 'date'), t('Oct', null, 'date'), t('Nov', null, 'date'), t('Dec', null, 'date'), t('Sunday', null, 'date'), t('Monday', null, 'date'), t('Tuesday', null, 'date'), t('Wednesday', null, 'date'), t('Thursday', null, 'date'), t('Friday', null, 'date'), t('Saturday', null, 'date'), t('Sun', null, 'date'), t('Mon', null, 'date'), t('Tue', null, 'date'), t('Wed', null, 'date'), t('Thu', null, 'date'), t('Fri', null, 'date'), t('Sat', null, 'date'), t('Su', null, 'date'), t('Mo', null, 'date'), t('Tu', null, 'date'), t('We', null, 'date'), t('Th', null, 'date'), t('Fr', null, 'date'), t('Sa', null, 'date')];

			return clsString::replace($aSearch, $aReplace, $sTimestamp);
		}

		// Weeknumber
		public static function getWeek($xTimestamp)
		{
			$iTimestamp = static::toTimestamp($xTimestamp);

			if(empty($iTimestamp))
			{
				return $iTimestamp;
			}

			return date('W', $iTimestamp);
		}

		// 1 = Monday, 2 = Tuesday, 3 = Wednesday, 4 = Thursday, 5 = Friday, 6 = Saturday, 7 = Sunday
		public static function getWeekday($xTimestamp)
		{
			$iTimestamp = static::toTimestamp($xTimestamp);

			if(empty($iTimestamp))
			{
				return $iTimestamp;
			}

			return date('N', $iTimestamp);
		}

		// 1 = Monday, 2 = Tuesday, 3 = Wednesday, 4 = Thursday, 5 = Friday, 6 = Saturday, 7 = Sunday
		public static function getWeekdayName($xTimestamp, bool $bShort = false)
		{
			if($iWeekday = static::getWeekday($xTimestamp))
			{
				return clsInt::dayToString($iWeekday, $bShort);
			}

			return null;
		}

		public static function getYear($xTimestamp, bool $bLeadingZeros = false)
		{
			$aTimestamp = static::toArray($xTimestamp, $bLeadingZeros);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['year'];
		}

		public static function getYears($xTimestamp, bool $bLeadingZeros = false)
		{
			$aTimestamp = static::toArray($xTimestamp, $bLeadingZeros);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['year'];
		}

		public static function sortAsc(mixed $aInput)
		{
			$aTimestamps = [];

			if(is_array($aInput))
			{
				foreach($aInput as $xTimestamp)
				{
					$iTimestamp = static::toTimestamp($xTimestamp);

					if(!is_false($iTimestamp) && !is_null($iTimestamp))
					{
						$aTimestamps[] = $iTimestamp;
					}
				}

				if(sizeof($aTimestamps) > 1)
				{
					sort($aTimestamps);
				}
			}

			return $aTimestamps;
		}

		public static function sortDesc(array $aInput)
		{
			$aTimestamps = clsDate::sortAsc($aInput);
			return array_reverse($aTimestamps);
		}

		public static function toArray($xTimestamp, bool $bLeadingZeros = false)
		{
			if(is_empty($xTimestamp))
			{
				return null;
			}

			$y = 0;
			$m = 0;
			$d = 0;
			$h = 0;
			$i = 0;
			$s = 0;

			if(is_array($xTimestamp))
			{
				if(isset($xTimestamp['year']))
				{
					$y = intval($xTimestamp['year']);
				}

				if(isset($xTimestamp['month']) && ($xTimestamp['month'] > 0))
				{
					$m = intval($xTimestamp['month']);
				}

				if(isset($xTimestamp['day']) && ($xTimestamp['day'] > 0))
				{
					$d = intval($xTimestamp['day']);
				}

				if(isset($xTimestamp['hour']))
				{
					$h = intval($xTimestamp['hour']);
				}

				if(isset($xTimestamp['minute']))
				{
					$i = intval($xTimestamp['minute']);
				}

				if(isset($xTimestamp['second']))
				{
					$s = intval($xTimestamp['second']);
				}
			}
			elseif(is_numeric($xTimestamp))
			{
				$iLength = clsString::getLength($xTimestamp);

				if($iLength == 14) // yyyymmddhhiiss
				{
					$y = intval(clsString::getSubstring($xTimestamp, 0, -10));
					$m = intval(clsString::getSubstring($xTimestamp, -10, 2));
					$d = intval(clsString::getSubstring($xTimestamp, -8, 2));
					$h = intval(clsString::getSubstring($xTimestamp, -6, 2));
					$i = intval(clsString::getSubstring($xTimestamp, -4, 2));
					$s = intval(clsString::getSubstring($xTimestamp, -2, 2));
				}
				elseif($iLength == 8) // yyyymmdd
				{
					$y = intval(clsString::getSubstring($xTimestamp, -8, -4));
					$m = intval(clsString::getSubstring($xTimestamp, -4, 2));
					$d = intval(clsString::getSubstring($xTimestamp, -2, 2));
				}
				elseif(($iLength == 5) || ($iLength == 6)) // His
				{
					$h = intval(clsString::getSubstring($xTimestamp, -6, 2));
					$i = intval(clsString::getSubstring($xTimestamp, -4, 2));
					$s = intval(clsString::getSubstring($xTimestamp, -2, 2));
				}
				elseif(($iLength == 3) || ($iLength == 4)) // Hi
				{
					$h = intval(clsString::getSubstring($xTimestamp, -4, -2));
					$i = intval(clsString::getSubstring($xTimestamp, -2, 2));
					$s = 0;
				}
				elseif($xTimestamp >= TIMESTAMP_Y2K)
				{
					$y = intval(date('Y', $xTimestamp));
					$m = intval(date('n', $xTimestamp));
					$d = intval(date('j', $xTimestamp));
					$h = intval(date('H', $xTimestamp));
					$i = intval(date('i', $xTimestamp));
					$s = intval(date('s', $xTimestamp));
				}
				else
				{
					return false;
				}
			}
			else
			{
				return false;
			}

			// echo '<br>$y = ' . $y . '<br>$m = ' . $m . '<br>$d = ' . $d . '<br>$h = ' . $h . '<br>$i = ' . $i . '<br>$s = ' . $s . '<br>';

			if(($m > 0) && ($m < 13))
			{
				$iDaysInMonth = clsInt::daysInMonth($m, $y);

				if(($d > 0) && ($d <= $iDaysInMonth))
				{
					// OK
				}
				else
				{
					return false;
				}
			}

			if($h < 24)
			{
				if($i < 60)
				{
					if($s < 60)
					{
						// OK
					}
					else
					{
						return false;
					}
				}
				else
				{
					return false;
				}
			}
			else
			{
				return false;
			}

			if($bLeadingZeros)
			{
				return ['day' => clsInt::zeroFill($d, 2), 'hour' => clsInt::zeroFill($h, 2), 'minute' => clsInt::zeroFill($i, 2), 'month' => clsInt::zeroFill($m, 2), 'second' => clsInt::zeroFill($s, 2), 'year' => '' . $y];
			}
			else
			{
				return ['day' => $d, 'hour' => $h, 'minute' => $i, 'month' => $m, 'second' => $s, 'year' => $y];
			}
		}

		// Convert to YYYYMMDD
		public static function toDate($xTimestamp)
		{
			return static::format($xTimestamp, 'Ymd');
		}

		// Convert to YYYYMMDDHHIISS
		public static function toDateTime($xTimestamp)
		{
			return static::format($xTimestamp, 'YmdHis');
		}

		public static function toHours($xTimestamp)
		{
			$aTimestamp = static::toArray($xTimestamp, true);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return $aTimestamp['hour'] + ($aTimestamp['minute'] / 60) + ($aTimestamp['second'] / 3600);
		}

		// Convert to UNIX_TIMESTAMP
		public static function toInt($xTimestamp)
		{
			return static::toTimestamp($xTimestamp);
		}

		public static function toMinutes($xTimestamp, bool $bRound = false)
		{
			$aTimestamp = static::toArray($xTimestamp, true);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return ($aTimestamp['hour'] * 60) + ($aTimestamp['minute']) + ($aTimestamp['second'] / 60);
		}

		public static function toSeconds($xTimestamp, bool $bRound = false)
		{
			$aTimestamp = static::toArray($xTimestamp, true);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return ($aTimestamp['hour'] * 3600) + ($aTimestamp['minute'] * 60) + ($aTimestamp['second']);
		}

		// Convert timestamp to DD-MM-YYYY, HH:II(:SS)
		public static function toString($xTimestamp, bool $bShowSeconds = false)
		{
			$sFormat = 'd-m-Y, H:i' . ($bShowSeconds ? ':s' : '');
			return static::format($xTimestamp, $sFormat);
		}

		public static function toTable($xTimestamp)
		{
			return clsArray::toTable([		
				'Age' => static::getAge($xTimestamp),
				'Array' => static::toArray($xTimestamp),
				'Class' => get_called_class(),
				'Date' => static::toDate($xTimestamp),
				'DateTime' => static::toDateTime($xTimestamp),
				'Day' => static::getDay($xTimestamp),
				'Days in Date' => static::daysInDate($xTimestamp),
				'Days in Month' => static::daysInMonth($xTimestamp),
				'Days in Year' => static::daysInYear($xTimestamp),
				'Hour' => static::getHour($xTimestamp),
				'Int' => static::toInt($xTimestamp),
				'Minute' => static::getMinute($xTimestamp),
				'Month Name' => static::getMonthName($xTimestamp),
				'Month' => static::getMonth($xTimestamp),
				'Quarter' => static::getQuarter($xTimestamp),
				'School Year' => static::getSchoolYear($xTimestamp),
				'Second' => static::getSecond($xTimestamp),
				'Source' => $xTimestamp,
				'String' => static::toString($xTimestamp),
				'Time' => static::toTime($xTimestamp),
				'Timestamp' => static::toTimestamp($xTimestamp),
				'Weekday Name' => static::getWeekdayName($xTimestamp),
				'Weekday' => static::getWeekday($xTimestamp),
				'Weeknumber' => static::getWeek($xTimestamp),
				'Year' => static::getYear($xTimestamp),
			]);
		}

		// Convert to HHIISS
		public static function toTime($xTimestamp)
		{
			return static::format($xTimestamp, 'His');
		}

		// Convert to UNIX_TIMESTAMP
		public static function toTimestamp($xTimestamp)
		{
			$aTimestamp = static::toArray($xTimestamp, false);

			if(empty($aTimestamp))
			{
				return $aTimestamp;
			}

			return mktime($aTimestamp['hour'], $aTimestamp['minute'], $aTimestamp['second'], $aTimestamp['month'], $aTimestamp['day'], $aTimestamp['year']);
		}
	}
