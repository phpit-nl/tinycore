<?php

	require_once(__DIR__ . '/timestamp.cls.php');

	class clsDatetime extends clsTimestamp
	{
		public static function format($xDateTime, array|string $sFormat = 'd-m-Y, H:i:s')
		{
			return parent::format(static::toArray($xDateTime), $sFormat);
		}

		// yyyymmddhhiiss
		// yyyy-mm-ddThh:ii:ss+02:00
		// yyyy-mm-dd??hh:ii:ss
		// yyyy-mm-dd?hh:ii:ss
		// yyyy-mm-dd??hh:ii
		// yyyy-mm-dd?hh:ii
		// dd-mm-yyyy??hh:ii:ss
		// dd-mm-yyyy?hh:ii:ss
		// dd-mm-yyyy??hh:ii
		// dd-mm-yyyy?hh:ii
		public static function toArray($xDateTime, bool $bLeadingZeros = false)
		{
			if(is_empty($xDateTime))
			{
				return null;
			}
			elseif(is_string($xDateTime) && clsSyntax::isJson($xDateTime))
			{
				$xDateTime = clsJson::toArray($xDateTime);
			}
			
			if(is_array($xDateTime) && (sizeof($xDateTime) == 2))
			{
				if(!empty($xDateTime[0]) && clsSyntax::isDate($xDateTime[0]))
				{
					if(!empty($xDateTime[1]) && clsSyntax::isTime($xDateTime[1]))
					{
						$xDateTime = clsDate::format($xDateTime[0], 'Ymd') . clsTime::format($xDateTime[1], 'His');
					}
					else
					{
						$xDateTime = clsDate::format($xDateTime[0], 'Ymd') . '000000';
					}
				}
				elseif(!empty($xDateTime[1]) && clsSyntax::isTime($xDateTime[1]))
				{
					$xDateTime = '00000000' . clsTime::format($xDateTime[1], 'His');
				}
			}

			$y = 0;
			$m = 0;
			$d = 0;
			$h = 0;
			$i = 0;
			$s = 0;

			if(is_array($xDateTime))
			{
				if(isset($xDateTime['year']))
				{
					$y = intval($xDateTime['year']);
				}

				if(isset($xDateTime['month']) && ($xDateTime['month'] > 0))
				{
					$m = intval($xDateTime['month']);
				}

				if(isset($xDateTime['day']) && ($xDateTime['day'] > 0))
				{
					$d = intval($xDateTime['day']);
				}

				if(isset($xDateTime['hour']))
				{
					$h = intval($xDateTime['hour']);
				}

				if(isset($xDateTime['minute']))
				{
					$i = intval($xDateTime['minute']);
				}

				if(isset($xDateTime['second']))
				{
					$s = intval($xDateTime['second']);
				}
			}
			elseif(is_numeric($xDateTime))
			{
				$iLength = clsString::getLength($xDateTime);

				if($iLength == 14) // yyyymmddhhiiss
				{
					$y = intval(clsString::getSubstring($xDateTime, 0, -10));
					$m = intval(clsString::getSubstring($xDateTime, -10, 2));
					$d = intval(clsString::getSubstring($xDateTime, -8, 2));
					$h = intval(clsString::getSubstring($xDateTime, -6, 2));
					$i = intval(clsString::getSubstring($xDateTime, -4, 2));
					$s = intval(clsString::getSubstring($xDateTime, -2, 2));
				}
				elseif($iLength == 8) // yyyymmdd
				{
					$y = intval(clsString::getSubstring($xDateTime, -8, -4));
					$m = intval(clsString::getSubstring($xDateTime, -4, 2));
					$d = intval(clsString::getSubstring($xDateTime, -2, 2));
				}
				elseif(($iLength == 5) || ($iLength == 6)) // His
				{
					$h = intval(clsString::getSubstring($xDateTime, -6, 2));
					$i = intval(clsString::getSubstring($xDateTime, -4, 2));
					$s = intval(clsString::getSubstring($xDateTime, -2, 2));
				}
				elseif(($iLength == 3) || ($iLength == 4)) // Hi
				{
					$h = intval(clsString::getSubstring($xDateTime, -4, -2));
					$i = intval(clsString::getSubstring($xDateTime, -2, 2));
					$s = 0;
				}
				elseif($xDateTime >= TIMESTAMP_Y2K)
				{
					$y = intval(date('Y', $xDateTime));
					$m = intval(date('n', $xDateTime));
					$d = intval(date('j', $xDateTime));
					$h = intval(date('h', $xDateTime));
					$i = intval(date('i', $xDateTime));
					$s = intval(date('s', $xDateTime));
				}
				else
				{
					return false;
				}
			}
			elseif(is_string($xDateTime))
			{
				$xDateTime = clsString::replace('/', '-', trim($xDateTime));
				$xDateTime = clsString::replace('.', '-', trim($xDateTime));
				$aMatches = [];

				if(preg_match('/^([0-9]{4,4}[-][0-9]{1,2}[-][0-9]{1,2})([T])([0-9]{1,2}[:][0-9]{1,2}[:][0-9]{1,2})([Z])?$/', $xDateTime, $aMatches)) // Y-m-dTH:i:sZ
				{
					$sDate = $aMatches[1];
					$sTime = $aMatches[3];

					list($y, $m, $d) = explode('-', $sDate);
					list($h, $i, $s) = explode(':', $sTime);
				}
				elseif(preg_match('/^([0-9]{4,4}[-][0-9]{1,2}[-][0-9]{1,2})([T])([0-9]{1,2}[:][0-9]{1,2}[:][0-9]{1,2})([+\-])([0-9]{2,2}[:][0-9]{2,2})$/', $xDateTime, $aMatches)) // Y-m-dTH:i:s+02:00
				{
					$sDate = $aMatches[1];
					$sTime = $aMatches[3];

					list($y, $m, $d) = explode('-', $sDate);
					list($h, $i, $s) = explode(':', $sTime);

					$sZone = $aMatches[5];
					$sZonePosNeg = $aMatches[4];

					list($zh, $zi) = explode(':', $sZone);

					if($sZonePosNeg === '+')
					{
						$h -= intval($zh);
						$i -= intval($zi);
					}
					else
					{
						$h += intval($zh);
						$i += intval($zi);
					}
				}
				elseif(preg_match('/^([0-9]{4,4}[-][0-9]{1,2}[-][0-9]{1,2})([^0-9]{1,2})([0-9]{1,2}[:][0-9]{1,2}[:][0-9]{1,2})$/', $xDateTime, $aMatches)) // Y-m-d??H:i:s
				{
					$sDate = $aMatches[1];
					$sTime = $aMatches[3];

					list($y, $m, $d) = explode('-', $sDate);
					list($h, $i, $s) = explode(':', $sTime);
				}
				elseif(preg_match('/^([0-9]{4,4}[-][0-9]{1,2}[-][0-9]{1,2})([^0-9]{1,2})([0-9]{1,2}[:][0-9]{1,2})$/', $xDateTime, $aMatches)) // Y-m-d??H:i
				{
					$sDate = $aMatches[1];
					$sTime = $aMatches[3];

					list($y, $m, $d) = explode('-', $sDate);
					list($h, $i) = explode(':', $sTime);
					$s = 0;
				}
				elseif(preg_match('/^([0-9]{1,2}[-][0-9]{1,2}[-][0-9]{4,4})([^0-9]{1,2})([0-9]{1,2}[:][0-9]{1,2}[:][0-9]{1,2})$/', $xDateTime, $aMatches)) // d-m-Y??H:i:s
				{
					$sDate = $aMatches[1];
					$sTime = $aMatches[3];

					list($d, $m, $y) = explode('-', $sDate);
					list($h, $i, $s) = explode(':', $sTime);
				}
				elseif(preg_match('/^([0-9]{1,2}[-][0-9]{1,2}[-][0-9]{4,4})([^0-9]{1,2})([0-9]{1,2}[:][0-9]{1,2})$/', $xDateTime, $aMatches)) // d-m-Y??H:i
				{
					$sDate = $aMatches[1];
					$sTime = $aMatches[3];

					list($d, $m, $y) = explode('-', $sDate);
					list($h, $i) = explode(':', $sTime);
					$s = 0;
				}
				else
				{
					return false;
				}

				$y = intval($y);
				$m = intval($m);
				$d = intval($d);
				$h = intval($h);
				$i = intval($i);
				$s = intval($s);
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

		// Convert time to YYYYMMDDHHIISS
		public static function toInt($xTimestamp)
		{
			return static::toDateTime($xTimestamp);
		}

		// Convert DateTime to DD-MM-YYYY, HH:II(:SS)
		public static function toString($xDateTime, bool $bShowSeconds = false)
		{
			$sFormat = 'd-m-Y, H:i' . ($bShowSeconds ? ':s' : '');
			return static::format($xDateTime, $sFormat);
		}
	}
