<?php

	if(!function_exists('apache_request_headers'))
	{
		function apache_request_headers()
		{
			$aHeaders = [];

			foreach($_SERVER as $k => $v)
			{
				if(substr($k, 0, 5) == 'HTTP_')
				{
					$k = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($k, 5)))));
					$aHeaders[$k] = $v;
				}
				else
				{
					$k = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', $k))));
					$aHeaders[$k] = $v;
				}
			}

			ksort($aHeaders);
			return $aHeaders;
		}
	}

	function is_eight(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 8);
	}

	function is_eleven(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 11);
	}

	function is_empty(mixed $sValue, bool $bStrict = false)
	{
		if(is_array($sValue))
		{
			if(sizeof($sValue))
			{
				if(!$bStrict)
				{
					foreach($sValue as $v)
					{
						if(!is_empty($v, false))
						{
							return false;
						}
					}

					return true;
				}

				return false;
			}

			return true;
		}

		return ((!$bStrict && is_null($sValue)) || (is_string($sValue) && (strlen($sValue) == 0)));
	}

	function is_falnul($xValue, bool $bStrict = true)
	{
		return is_null($xValue) || is_false($xValue, $bStrict);
	}

	function is_false(string|false|null $sValue, bool $bStrict = true)
	{
		if($bStrict)
		{
			return ($sValue === false);
		}

		if($sValue === false)
		{
			return true;
		}
		elseif($sValue === null)
		{
			return true;
		}

		return in_array(strtolower(strval($sValue)), ['', '0', 'false', 'no', 'off']);
	}

	function is_fifteen(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 15);
	}

	function is_five(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 5);
	}

	function is_four(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 4);
	}

	function is_fourteen(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 14);
	}

	function is_function(string $sFunctionName, bool $bStrict = true)
	{
		if(strpos($sFunctionName, '::') === false)
		{
			return function_exists($sFunctionName);
		}
		elseif($aMethod = explode('::', $sFunctionName))
		{
			return method_exists($aMethod[0], $aMethod[1]);
		}

		return false;
	}

	function is_nine(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 9);
	}

	function is_nulfal($xValue, bool $bStrict = true)
	{
		return is_null($xValue) || is_false($xValue, $bStrict);
	}

	function is_numstr($xValue)
	{
		return is_string($xValue) || is_numeric($xValue);
	}

	function is_one(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 1);
	}

	function is_seven(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 7);
	}

	function is_six(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 6);
	}

	function is_status(mixed $sValue, mixed $sStatus, bool $bCaseSensitive = false)
	{
		if(is_numeric($sValue))
		{
			if(preg_match('/([0-9]+)[.,]([0-9]+)/', strval($sValue)) || preg_match('/([0-9]+)[.,]([0-9]+)/', strval($sStatus)))
			{
				$fValue = floatval(str_replace(',', '.', strval($sValue)));
				$fStatus = floatval(str_replace(',', '.', strval($sStatus)));

				return ($fValue == $fStatus);
			}
			elseif(preg_match('/([0-9]+)/', strval($sValue)) && preg_match('/([0-9]+)/', $sStatus))
			{
				return ($sValue == $sStatus);
			}
			elseif(is_string($sValue) && is_string($sStatus))
			{
				if($bCaseSensitive)
				{
					return (strcmp($sValue, $sStatus) === 0);
				}

				return (strcasecmp($sValue, $sStatus) === 0);
			}
		}

		return false;
	}

	function is_strnum($xValue)
	{
		return is_string($xValue) || is_numeric($xValue);
	}

	function is_thirteen(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 13);
	}

	function is_three(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 3);
	}

	function is_trashed(string $sValue)
	{
		return (intval($sValue) == 99);
	}

	function is_ten(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 10);
	}

	function is_true(string|true $sValue, bool $bStrict = true)
	{
		if($bStrict)
		{
			return ($sValue === true);
		}

		if($sValue === true)
		{
			return true;
		}

		return in_array(strtolower(strval($sValue)), ['1', 'on', 'true', 'yes']);
	}

	function is_twelve(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 12);
	}

	function is_two(string $sValue, bool $bStrict = true)
	{
		return is_status($sValue, 2);
	}

	function is_zero(string $sValue, bool $bStrict = true)
	{
		if(!$bStrict && is_empty($sValue))
		{
			return true;
		}

		return is_status($sValue, 0);
	}

	if(!function_exists('mb_chr'))
	{
		// Only works for UTF-8
		function mb_chr($string, $encoding = 'UTF-8')
		{
			clsDebug::quit('mb_chr() is not implemented yet.', __FILE__, __LINE__);
			return '';
		}
	}

	if(!function_exists('mb_ord'))
	{
		// Only works for UTF-8
		function mb_ord($string, $encoding = 'UTF-8')
		{
			$offset = 0;
			$code = ord(substr($string, $offset, 1));

			if($code >= 128) // otherwise 0xxxxxxx
			{
				if($code < 224)
				{
					$bytesnumber = 2; // 110xxxxx
				}
				elseif($code < 240)
				{
					$bytesnumber = 3; // 1110xxxx
				}
				elseif($code < 248)
				{
					$bytesnumber = 4; // 11110xxx
				}

				$codetemp = $code - 192 - ($bytesnumber > 2 ? 32 : 0) - ($bytesnumber > 3 ? 16 : 0);

				for($i = 2; $i <= $bytesnumber; $i++)
				{
					$offset++;
					$code2 = ord(substr($string, $offset, 1)) - 128; // 10xxxxxx
					$codetemp = ($codetemp * 64) + $code2;
				}

				$code = $codetemp;
			}

			$offset += 1;

			if($offset >= strlen($string))
			{
				$offset = -1;
			}

			return $code;
		}
	}

	function min_max(float $fValue, float $fMin = -2147483648, float $fMax = 2147483647)
	{
		if($fValue < $fMin)
		{
			return $fMin;
		}

		if($fValue > $fMax)
		{
			return $fMax;
		}

		return $fValue;
	}

	function not_empty(string $sValue, bool $bStrict = false)
	{
		return !is_empty($sValue, $bStrict);
	}

	function utf8_unserialize($serialized_string)
	{
		$position = 0;
		return utf8_unserialize_value($serialized_string, $position);
	}

	function utf8_unserialize_value($string, &$position)
	{
		$type = $string[$position];
		$position++;

		switch ($type) {
			case 'N':
				$position++;
				return null;

			case 'b':
				$position++;
				$value = $string[$position] === '1';
				$position += 2;
				return $value;

			case 'i':
				$position++;
				$semicolon_pos = strpos($string, ';', $position);
				$value = (int) substr($string, $position, $semicolon_pos - $position);
				$position = $semicolon_pos + 1;
				return $value;

			case 'd':
				$position++;
				$semicolon_pos = strpos($string, ';', $position);
				$value = (float) substr($string, $position, $semicolon_pos - $position);
				$position = $semicolon_pos + 1;
				return $value;

			case 's':
				$position++;
				$colon_pos = strpos($string, ':', $position);
				$length = (int) substr($string, $position, $colon_pos - $position);
				$position = $colon_pos + 2; // Skip over colon and quote
				$utf8_position = strpos($string, '"', $position + $length);
				$utf8_length = $utf8_position - $position;
				// $value = substr($string, $position, $length);
				$value = substr($string, $position, $utf8_length);

				$position += $utf8_length + 2; // Skip over string and closing quote and semicolon
				return $value;

			case 'a':
				$position++;
				$colon_pos = strpos($string, ':', $position);
				$length = (int) substr($string, $position, $colon_pos - $position);
				$position = $colon_pos + 2; // Skip over colon and opening brace
				$array = [];

				for ($i = 0; $i < $length; $i++) {
					$key = utf8_unserialize_value($string, $position);
					$value = utf8_unserialize_value($string, $position);
					$array[$key] = $value;
				}

				$position++; // Skip over closing brace
				return $array;

			default:
				die("Unknown type: $type at position $position - " . substr($string, $position - 5));
		}
	}
