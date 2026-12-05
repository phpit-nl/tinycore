<?php

	require_once(__DIR__ . '/timestamp.cls.php');

	class clsDate extends clsTimestamp
	{
		public static function format($xDate, array|string $sFormat = 'd-m-Y')
		{
			return parent::format(static::toArray($xDate), $sFormat);
		}

		// dd-mm-yyyy
		// yyyy-mm-dd
		// yyyymmdd
		public static function toArray($xDate, bool $bLeadingZeros = false)
		{
			if(is_empty($xDate))
			{
				return null;
			}

			$y = 0;
			$m = 0;
			$d = 0;
			$h = 0;
			$i = 0;
			$s = 0;

			if(is_array($xDate))
			{
				if(isset($xDate['year']))
				{
					$y = intval($xDate['year']);
				}

				if(isset($xDate['month']) && ($xDate['month'] > 0))
				{
					$m = intval($xDate['month']);
				}

				if(isset($xDate['day']) && ($xDate['day'] > 0))
				{
					$d = intval($xDate['day']);
				}
			}
			elseif(is_numeric($xDate))
			{
				$iLength = clsString::getLength($xDate);

				if($iLength == 14) // yyyymmddhhiiss
				{
					$y = intval(clsString::getSubstring($xDate, 0, -10));
					$m = intval(clsString::getSubstring($xDate, -10, 2));
					$d = intval(clsString::getSubstring($xDate, -8, 2));
					$h = intval(clsString::getSubstring($xDate, -6, 2));
					$i = intval(clsString::getSubstring($xDate, -4, 2));
					$s = intval(clsString::getSubstring($xDate, -2, 2));
				}
				elseif($iLength == 8) // yyyymmdd
				{
					$y = intval(clsString::getSubstring($xDate, -8, -4));
					$m = intval(clsString::getSubstring($xDate, -4, 2));
					$d = intval(clsString::getSubstring($xDate, -2, 2));
				}
				elseif(($iLength == 5) || ($iLength == 6)) // His
				{
					$h = intval(clsString::getSubstring($xDate, -6, 2));
					$i = intval(clsString::getSubstring($xDate, -4, 2));
					$s = intval(clsString::getSubstring($xDate, -2, 2));
				}
				elseif(($iLength == 3) || ($iLength == 4)) // Hi
				{
					$h = intval(clsString::getSubstring($xDate, -4, -2));
					$i = intval(clsString::getSubstring($xDate, -2, 2));
					$s = 0;
				}
				elseif($xDate >= TIMESTAMP_Y2K)
				{
					$y = intval(date('Y', $xDate));
					$m = intval(date('n', $xDate));
					$d = intval(date('j', $xDate));
					$h = intval(date('h', $xDate));
					$i = intval(date('i', $xDate));
					$s = intval(date('s', $xDate));
				}
				else
				{
					return false;
				}
			}
			elseif(is_string($xDate))
			{
				$xDate = clsString::replace('/', '-', trim($xDate));
				$xDate = clsString::replace('.', '-', trim($xDate));

				if(preg_match('/^([0-9]{1,2})[-]([0-9]{1,2})[-]([0-9]{1,4})$/', $xDate)) // d-m-Y
				{
					list($d, $m, $y) = explode('-', $xDate);
				}
				elseif(preg_match('/^([0-9]{1,4})[-]([0-9]{1,2})[-]([0-9]{1,2})$/', $xDate)) // Y-m-d
				{
					list($y, $m, $d) = explode('-', $xDate);
				}
				else
				{
					return false;
				}

				$y = intval($y);
				$m = intval($m);
				$d = intval($d);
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
					// return true;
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

		// Convert time to YYYYMMDD
		public static function toInt($xTimestamp)
		{
			return static::toDate($xTimestamp);
		}

		// Convert timestamp to DD-MM-YYYY, HH:II:SS
		public static function toString($xDate, bool $bShowSeconds = false)
		{
			$sFormat = 'd-m-Y';
			return static::format($xDate, $sFormat);
		}
	}
