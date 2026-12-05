<?php

	require_once(__DIR__ . '/timestamp.cls.php');

	class clsTime extends clsTimestamp
	{
		public static function format($xTime, array|string $sFormat = 'H:i:s')
		{
			return parent::format(static::toArray($xTime), $sFormat);
		}

		// hh:ii:ss
		// hh:ii
		// hhiiss
		// hhii
		public static function toArray($xTime, bool $bLeadingZeros = false)
		{
			$y = 2000;
			$m = 1;
			$d = 1;
			$h = 0;
			$i = 0;
			$s = 0;

			if(is_array($xTime))
			{
				if(isset($xTime['hour']))
				{
					$h = intval($xTime['hour']);
				}

				if(isset($xTime['minute']))
				{
					$i = intval($xTime['minute']);
				}

				if(isset($xTime['second']))
				{
					$s = intval($xTime['second']);
				}
			}
			elseif(is_numeric($xTime))
			{
				$iLength = clsString::getLength($xTime);

				if($iLength == 14) // yyyymmddhhiiss
				{
					$y = intval(clsString::getSubstring($xTime, 0, -10));
					$m = intval(clsString::getSubstring($xTime, -10, 2));
					$d = intval(clsString::getSubstring($xTime, -8, 2));
					$h = intval(clsString::getSubstring($xTime, -6, 2));
					$i = intval(clsString::getSubstring($xTime, -4, 2));
					$s = intval(clsString::getSubstring($xTime, -2, 2));
				}
				elseif($iLength == 8) // yyyymmdd
				{
					$y = intval(clsString::getSubstring($xTime, -8, -4));
					$m = intval(clsString::getSubstring($xTime, -4, 2));
					$d = intval(clsString::getSubstring($xTime, -2, 2));
				}
				elseif(($iLength == 5) || ($iLength == 6)) // His
				{
					$h = intval(clsString::getSubstring($xTime, -6, 2));
					$i = intval(clsString::getSubstring($xTime, -4, 2));
					$s = intval(clsString::getSubstring($xTime, -2, 2));
				}
				elseif(($iLength == 3) || ($iLength == 4)) // Hi
				{
					$h = intval(clsString::getSubstring($xTime, -4, -2));
					$i = intval(clsString::getSubstring($xTime, -2, 2));
					$s = 0;
				}
				elseif($xTime >= TIMESTAMP_Y2K)
				{
					$y = intval(date('Y', $xTime));
					$m = intval(date('n', $xTime));
					$d = intval(date('j', $xTime));
					$h = intval(date('h', $xTime));
					$i = intval(date('i', $xTime));
					$s = intval(date('s', $xTime));
				}
				else
				{
					return false;
				}
			}
			elseif(is_string($xTime))
			{
				$aMatches = [];

				if(is_string($xTime))
				{
					$xTime = clsString::replace('.', ':', $xTime);
				}

				if(preg_match('/^([0-9]{1,2})[:]([0-9]{1,2})[:]([0-9]{1,2})$/', $xTime)) // H:i:s
				{
					list($h, $i, $s) = explode(':', $xTime);
				}
				elseif(preg_match('/^([0-9]{1,2})[:]([0-9]{1,2})$/', $xTime)) // H:i
				{
					list($h, $i) = explode(':', $xTime);
					$s = 0;
				}
			}

			$h = intval($h);
			$i = intval($i);
			$s = intval($s);

			// echo '<br>$y = ' . $y . '<br>$m = ' . $m . '<br>$d = ' . $d . '<br>$h = ' . $h . '<br>$i = ' . $i . '<br>$s = ' . $s . '<br>';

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

		// Convert time to HHIISS
		public static function toInt($xTimestamp)
		{
			return static::toTime($xTimestamp);
		}

		// Convert Time to HH:II(:SS)
		public static function toString($xTime, bool $bShowSeconds = false)
		{
			$sFormat = 'H:i' . ($xTime ? ':s' : '');
			return static::format($xTime, $sFormat);
		}
	}
