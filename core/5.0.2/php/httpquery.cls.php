<?php

	class clsHttpQuery
	{
		// Add array keys & values to httpquery
		public static function addArray(string $sUrl, array $aData = [], bool $bSort = false)
		{
			if(sizeof($aData))
			{
				$a = parse_url($sUrl);
				$s = (empty($a['scheme']) ? 'http' : $a['scheme']) . '://' . $a['host'] . (empty($a['port']) ? '' : ':' . $a['port']) . (empty($a['path']) ? '/' : $a['path']);
				$f = (empty($a['fragment']) ? '' : '#' . $a['fragment']);

				$q = [];

				if(isset($a['query']))
				{
					parse_str($a['query'], $q);
				}

				$q = clsArray::merge($q, $aData);

				if($bSort)
				{
					$q = clsArray::sortAsc($q);
				}

				if(sizeof($q))
				{
					$s .= '?' . self::encode($q);
				}

				$s .= $f;

				$s = clsString::replace(array('%5B', '%5D'), array('[', ']'), $s);

				return $s;
			}

			return $sUrl;
		}

		// Format httpquery as array
		public static function decode(string $sUrl)
		{
			$iOffset = clsString::getOffset($sUrl, '?');

			if($iOffset !== false)
			{
				$sUrl = clsString::getSubstring($sUrl, $iOffset + 1);
			}

			$aQuery = [];
			@parse_str($sUrl, $aQuery);

			return $aQuery;
		}

		public static function encode(mixed $aQuery, string $sPrefix = '')
		{
			$s = '';

			if(!empty($aQuery) && is_array($aQuery))
			{
				foreach($aQuery as $k => $v)
				{
					if($s)
					{
						$s .= '&';
					}

					if(is_array($v) || is_object($v))
					{
						$s .= self::encode($v, ($sPrefix ? $sPrefix . '[' . $k . ']' : $k));
					}
					else
					{
						$s .= ($sPrefix ? $sPrefix . '[' . $k . ']' : $k) . '=' . clsString::escapeUrl($v);
					}
				}
			}

			return $s;
		}

		public static function getValue(string $sUrl, string $sKey)
		{
			$iPos = clsString::getOffset($sUrl, '?' . $sKey . '=');

			if($iPos !== false)
			{
				$sUrl = clsString::getSubstring($sUrl, $iPos + clsString::getLength($sKey) + 2);
				$aData = explode('&', $sUrl);
				return $aData[0];
			}

			$iPos = clsString::getOffset($sUrl, '&' . $sKey . '=');

			if($iPos !== false)
			{
				$sUrl = clsString::getSubstring($sUrl, $iPos + clsString::getLength($sKey) + 2);
				$aData = explode('&', $sUrl);
				return $aData[0];
			}

			return '';
		}

		public static function removeKey(string $sUrl, string $sKey)
		{
			$iOffset = clsString::getOffset($sUrl, '?');

			if($iOffset > 0)
			{
				$aParams = explode('&', clsString::getSubstring($sUrl, $iOffset + 1));
				$sUrl = clsString::getSubstring($sUrl, 0, $iOffset + 1);

				$iParamCount = 0;

				foreach($aParams as $sParam)
				{
					if(clsString::startsWith($sParam, $sKey . '=') || clsString::startsWith($sParam, $sKey . '['))
					{
						// Delete key
					}
					else
					{
						// Preserve key
						if($iParamCount)
						{
							$sUrl .= '&';
						}

						$sUrl .= $sParam;
						$iParamCount++;
					}
				}
			}

			return trim(trim($sUrl, '&'), '?');
		}

		public static function setKey(string $sUrl, string $sKey, string $sValue)
		{
			$bKeyFound = false;
			$iOffset = clsString::getOffset($sUrl, '?');

			if($iOffset > 0)
			{
				$aParams = explode('&', clsString::getSubstring($sUrl, $iOffset + 1));
				$sUrl = clsString::getSubstring($sUrl, 0, $iOffset + 1);

				$iParamCount = 0;

				foreach($aParams as $sParam)
				{
					if(clsString::startsWith($sParam, $sKey . '='))
					{
						// Insert new value
						$bKeyFound = true;

						if($iParamCount)
						{
							$sUrl .= '&';
						}

						$sUrl .= $sKey . '=' . clsString::escapeUrl($sValue);
						$iParamCount++;
					}
					elseif(clsString::startsWith($sParam, $sKey . '['))
					{
						// Delete key
					}
					else
					{
						// Preserve key
						if($iParamCount)
						{
							$sUrl .= '&';
						}

						$sUrl .= $sParam;
						$iParamCount++;
					}
				}
			}

			if($bKeyFound === false)
			{
				// Insert value
				$sUrl .= ((clsString::getOffset($sUrl, '?') === false) ? '?' : '&') . $sKey . '=' . clsString::escapeUrl($sValue);
			}

			return $sUrl;
		}

		public static function setKeys(string $sUrl, array $aUrlQuery = [])
		{
			foreach($aUrlQuery as $sKey => $sValue)
			{
				$sUrl = self::setKey($sUrl, $sKey, $sValue);
			}

			return $sUrl;
		}

		public static function toArray(array|string $sUrl)
		{
			return self::decode($sUrl);
		}

		public static function toString(array|string|null $sUrl)
		{
			return self::encode($sUrl);
		}
	}
