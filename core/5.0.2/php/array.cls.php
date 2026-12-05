<?php

	class clsArray
	{
		public static $_SORT_COLUMNS = false;
		public static $_DISTRIBUTE_VALUES = [];

		// Add a value to an array
		public static function addValue(array $aArray, $xValue, bool $bUnique = false, callable|bool $bSort = false)
		{
			if(!$bUnique || !in_array($xValue, $aArray, true))
			{
				$aArray[] = $xValue;
			}

			if($bUnique)
			{
				$aArray = array_unique($aArray);
			}

			if($bSort)
			{
				if(is_callable($bSort))
				{
					usort($aArray, $bSort);
				}
				else
				{
					sort($aArray);
				}
			}

			return $aArray;
		}

		// Add a value to the end of an array
		public static function appendValue(array $aArray, $xValue)
		{
			array_push($aArray, $xValue);
			return $aArray;
		}

		public static function cleanupUTF8(array $aArray)
		{
			foreach($aArray as $k => $v)
			{
				if(is_array($v))
				{
					$aArray[$k] = self::cleanupUTF8($v);
				}
				elseif(is_string($v))
				{
					$aArray[$k] = clsString::cleanupUTF8($v);
				}
			}

			return $aArray;
		}

		// Count empty values in an array (null or '')
		public static function countEmptyValues(array $aArray, array $aEmptyValues = [null, ''])
		{
			return self::countValue($aArray, $aEmptyValues, true);
		}

		// Count non-empty values in an array (NOT null or '')
		public static function countNonEmptyValues(array $aArray, array $aEmptyValues = [null, ''])
		{
			return self::countNotValue($aArray, $aEmptyValues, true);
		}

		// Count occurences of values not equal to given value(s)
		public static function countNotValue(array $aArray, $xValue, bool $bStrict = true)
		{
			$iCount = 0;

			if(is_array($xValue))
			{
				$aValues = $xValue;
			}
			else
			{
				$aValues = [$xValue];
			}

			if($bStrict)
			{
				foreach($aArray as $v)
				{
					if(is_numeric($v) || is_bool($v) || is_null($v) || is_string($v)) // Ignore arrays, objects and resources
					{
						foreach($aValues as $xValue)
						{
							if(gettype($xValue) == gettype($v))
							{
								if($xValue === $v)
								{
									// Match found, do not count
								}
								else
								{
									$iCount++;
								}
							}
							else
							{
								$iCount++;
							}
						}
					}
					else
					{
						$iCount++;
					}
				}
			}
			else // Numeric strings should be treated as equal to numbers. Alsno ignore case
			{
				foreach($aArray as $v)
				{
					if(is_numeric($v) || is_string($v)) // Ignore arrays, objects and resources
					{
						foreach($aValues as $xValue)
						{
							if(is_numeric($v) || is_string($v))
							{
								if(strcasecmp($xValue, $v) === 0)
								{
									// Match found, do not count
								}
								else
								{
									$iCount++;
								}
							}
						}
					}
					elseif(is_bool($v) || is_null($v)) // Ignore arrays, objects and resources
					{
						foreach($aValues as $xValue)
						{
							if($xValue === $v)
							{
								// Match found, do not count
							}
							else
							{
								$iCount++;
							}
						}
					}
					else
					{
						$iCount++;
					}
				}
			}

			return $iCount;
		}

		// Count occurences of values equal to given value(s)
		public static function countValue(array $aArray, $xValue, bool $bStrict = true)
		{
			$iCount = 0;

			if(is_array($xValue))
			{
				$aValues = $xValue;
			}
			else
			{
				$aValues = [$xValue];
			}

			if($bStrict)
			{
				foreach($aValues as $xValue)
				{
					if(is_numeric($xValue) || is_bool($xValue) || is_null($xValue) || is_string($xValue)) // Ignore arrays, objects and resources
					{
						foreach($aArray as $v)
						{
							if(gettype($xValue) == gettype($v))
							{
								if($xValue === $v)
								{
									$iCount++;
								}
							}
						}
					}
				}
			}
			else // '1' should be treated as equal to 1.
			{
				foreach($aValues as $xValue)
				{
					if(is_numeric($xValue) || is_string($xValue)) // Ignore arrays, objects and resources
					{
						foreach($aArray as $v)
						{
							if(is_numeric($v) || is_string($v))
							{
								if(strcasecmp($xValue, $v) === 0)
								{
									$iCount++;
								}
							}
						}
					}
					elseif(is_bool($xValue) || is_null($xValue)) // Ignore arrays, objects and resources
					{
						foreach($aArray as $v)
						{
							if(gettype($xValue) == gettype($v))
							{
								if($xValue === $v)
								{
									$iCount++;
								}
							}
						}
					}
				}
			}

			return $iCount;
		}

		public static function distributeValues(?array $aValues)
		{
			if(empty($aValues))
			{
				return [];
			}

			$aValueCounts = array_count_values($aValues);
			arsort($aValueCounts);
			$iLength = count($aValues);
			$aResult = array_fill(0, $iLength, null);
			static::$_DISTRIBUTE_VALUES = $aValues;

			foreach($aValueCounts as $xValue => $iCount)
			{
				$iSpacing = floor($iLength / $iCount);
				$iPosition = 0;

				for($i = 0; $i < $iCount; $i++)
				{
					while ($iPosition < $iLength && $aResult[$iPosition] !== null)
					{
						$iPosition++;
					}
					
					if ($iPosition < $iLength) {
						$aResult[$iPosition] = $xValue;
						$iPosition += $iSpacing;
					}
				}
			}

			
			// Fill any remaining gaps
			$aRemaining = array_filter($aValues, function($xValue) use ($aResult) {
				return count(array_keys($aResult, $xValue)) < count(array_keys(static::$_DISTRIBUTE_VALUES, $xValue));
			});
			
			foreach ($aResult as $i => &$xValue) {
				if ($xValue === null && !empty($aRemaining)) {
					$xValue = array_shift($aRemaining);
				}
			}
			
			return $aResult;
		}

		public static function escapeHtml(array|string $aArray)
		{
			foreach($aArray as $k => $v)
			{
				if((substr($k, -5) == '_html') || (strpos($k, '_html_') !== false) || (substr($k, -5) == '_wysiwyg') || (strpos($k, '_wysiwyg_') !== false))
				{
					continue;
				}
				elseif(is_array($v))
				{
					$aArray[$k] = static::escapeHtml($v);
				}
				elseif(is_string($v))
				{
					$aArray[$k] = clsString::escapeHtml($v);
				}
			}

			return $aArray;
		}

		public static function escapeHtmlBR(array|string $aArray)
		{
			foreach($aArray as $k => $v)
			{
				if((substr($k, -5) == '_html') || (strpos($k, '_html_') !== false) || (substr($k, -5) == '_wysiwyg') || (strpos($k, '_wysiwyg_') !== false))
				{
					continue;
				}
				elseif(is_array($v))
				{
					$aArray[$k] = static::escapeHtmlBR($v);
				}
				elseif(is_string($v))
				{
					$aArray[$k] = clsString::escapeHtmlBR($v);
				}
			}

			return $aArray;
		}

		public static function flatten(mixed $aArray, string $sKeys = '')
		{
			$aReturn = [];

			if(is_array($aArray))
			{
				foreach($aArray as $k => $v)
				{
					if(is_array($v))
					{
						$aReturn = array_merge($aReturn, self::flatten($v, $sKeys . $k . '.'));
					}
					else
					{
						$aReturn[$sKeys . $k] = $v;
					}
				}
			}

			return $aReturn;
		}

		public static function filterByLabel(array $aOptions, array $aValues)
		{
			$aResult = [];

			foreach($aOptions as $aOption)
			{
				if(array_key_exists('label', $aOption) && in_array($aOption['label'], $aValues))
				{
					$aResult[] = $aOption;
				}
			}

			return $aResult;
		}

		public static function filterByValue(array $aOptions, array $aValues)
		{
			$aResult = [];

			foreach($aOptions as $aOption)
			{
				if(array_key_exists('value', $aOption) && in_array($aOption['value'], $aValues))
				{
					$aResult[] = $aOption;
				}
			}

			return $aResult;
		}

		// For array of integers or floats, get closest bounds
		public static function getClosestBounds(array $aArray, $xValue, bool $bReturnArrayKeyValue = false)
		{
			$aResponse = self::getClosestMatchingBounds($aArray, $xValue);

			return $bReturnArrayKeyValue ? ['lowest' => [array_key_first($aResponse['all_matches']['lowest']) => $aResponse['all_matches']['lowest'][array_key_first($aResponse['all_matches']['lowest'])]], 'highest' => [array_key_first($aResponse['all_matches']['highest']) => $aResponse['all_matches']['highest'][array_key_first($aResponse['all_matches']['highest'])]]] : $aResponse['bounds'];
		}

		// For array of integers or floats, get closest bounds and matching bounds if there are multiple bounds on one side
		public static function getClosestMatchingBounds(array $aArray, $xValue)
		{
			// Sort the array, keep keys
			$aCheckArray = $aArray;
			asort($aCheckArray);
			$xKeyLow = array_key_first($aCheckArray);
			$xKeyHigh = array_key_last($aCheckArray);
			$aLowestBounds = array_intersect($aArray, [$aCheckArray[$xKeyLow]]);
			$aHighestBounds = array_intersect($aArray, [$aCheckArray[$xKeyHigh]]);

			// Edge cases: below or above range
			if($xValue < $aCheckArray[$xKeyLow])
			{
				return ['bounds' => [null, $aArray[$xKeyLow]], 'all_matches' => ['lowest' => null, 'highest' => $aLowestBounds]];
			}
			elseif($xValue > $aCheckArray[$xKeyHigh])
			{
				return ['bounds' => [$aArray[$xKeyHigh], null], 'all_matches' => ['lowest' => $aHighestBounds, 'highest' => null]];
			}

			// Binary search to find bounds
			while(true)
			{
				$iFirstPartLength = array_search(array_key_last(array_slice($aCheckArray, 0, ceil(count($aCheckArray) / 2), true)), array_keys($aCheckArray));

				$xMidValue = $aCheckArray[array_key_last(array_slice($aCheckArray, 0, ceil(count($aCheckArray) / 2), true))];
				$aMidValues = array_intersect($aCheckArray, [$xMidValue]);
				$aCheckArrayFirstPart = array_slice($aCheckArray, 0, array_search(array_key_last($aMidValues), array_keys($aCheckArray)) + 1, true);
				$aCheckArrayLastPart = array_slice($aCheckArray, array_search(array_key_first($aMidValues), array_keys($aCheckArray)), null, true);

				// Check where the bounds are at
				if($xMidValue == $xValue) // Bounds are same as xValue
				{
					$aLowestBounds = array_intersect($aArray, [$xMidValue]);
					$aHighestBounds = array_intersect($aArray, [$xMidValue]);

					return ['bounds' => [$xMidValue, $xMidValue], 'all_matches' => ['lowest' => $aLowestBounds, 'highest' => $aHighestBounds]];
				}
				elseif($xMidValue > $xValue)
				{
					$aCheckArray = $aCheckArrayFirstPart;
					$xKeyHigh = array_key_last($aMidValues);
				}
				elseif($xMidValue < $xValue)
				{
					$aCheckArray = $aCheckArrayLastPart;
					$xKeyLow = array_key_first($aMidValues);
				}

				$aLowestBounds = array_intersect($aArray, [$aCheckArray[$xKeyLow]]);
				$aHighestBounds = array_intersect($aArray, [$aCheckArray[$xKeyHigh]]);

				if((count($aLowestBounds) + count($aHighestBounds)) == count($aCheckArray))
				{
					break;
				}
			}

			return ['bounds' => [$aArray[$xKeyLow], $aArray[$xKeyHigh]], 'all_matches' => ['lowest' => $aLowestBounds, 'highest' => $aHighestBounds]];
		}

		// For array of integers or floats, get closest value
		public static function getClosestValue(array $aArray, $xValue, int|true $iRoundingDirection = 0, bool $bReturnArrayKeyValue = false)
		{
			$bReturnArrayKeyValue = ($iRoundingDirection === true) ? $iRoundingDirection : $bReturnArrayKeyValue;
			$aResponse = self::getClosestValues($aArray, $xValue, $iRoundingDirection);

			return $bReturnArrayKeyValue ? [array_key_first($aResponse['all_matches']) => $aResponse['all_matches'][array_key_first($aResponse['all_matches'])]] : $aResponse['value'];
		}

		// For array of integers or floats, get closest value with matching key => values if there are multiple keys with the same value
		public static function getClosestValues(array $aArray, $xValue, int $iRoundingDirection = 0)
		{
			$aResponse = self::getClosestMatchingBounds($aArray, $xValue);
			$aBounds = $aResponse['bounds'];

			// Determine rounding direction if not set
			if(!(($iRoundingDirection === -1) || ($iRoundingDirection === 1)))
			{
				$iRoundingDirection = (($xValue - $aBounds[0]) < ($aBounds[1] - $xValue)) ? -1 : 1;
			}

			$xReturnValue = ($aBounds[(($iRoundingDirection < 1) ? 0 : 1)]) ?? $aBounds[(($iRoundingDirection < 1) ? 1 : 0)];
			$aAllMatches = (($iRoundingDirection < 1) ? $aResponse['all_matches']['lowest'] : $aResponse['all_matches']['highest']) ?? (($iRoundingDirection < 1) ? $aResponse['all_matches']['highest'] : $aResponse['all_matches']['lowest']);

			return ['value' => $xReturnValue, 'all_matches' => $aAllMatches];
		}

		// Get the key for a given value
		public static function getKey(array $aArray, $xValue)
		{
			foreach($aArray as $k => $v)
			{
				if($v == $xValue)
				{
					return $k;
				}
			}

			return false;
		}

		// Find the number of indexes in the given array
		public static function getLength(array|string $aArray)
		{
			return sizeof($aArray);
		}

		public static function getRandomValue(array $aArray)
		{
			if($a = static::randomPick($aArray, 1))
			{
				return $a[0];
			}

			return null;
		}

		public static function getRandomValues(array $aArray, int $iCount = 1)
		{
			return static::randomPick($aArray, $iCount);
		}

		// Find the values for the given keys
		public static function getValueByKey(array $aArray, mixed $sKey)
		{
			if(is_numeric($sKey) || is_string($sKey))
			{
				if(array_key_exists($sKey, $aArray))
				{
					return $aArray[$sKey];
				}
			}

			return null;
		}

		// Find the values for the given keys
		public static function getValuesByKeys(array $aArray, array $aKeys, bool $bPreserveKeys = false)
		{
			$aResults = [];

			foreach($aKeys as $sKey)
			{
				if(is_numeric($sKey) || is_string($sKey))
				{
					if(array_key_exists($sKey, $aArray))
					{
						if($bPreserveKeys)
						{
							$aResults[$sKey] = $aArray[$sKey];
						}
						else
						{
							$aResults[] = $aArray[$sKey];
						}
					}
				}
			}

			return $aResults;
		}

		// See if array contains empty values (null or '')
		public static function hasEmptyValues(array $aArray, array $aEmptyValues = [null, ''])
		{
			return self::hasValue($aArray, $aEmptyValues, true);
		}

		// See if array contains non-empty values (NOT null or '')
		public static function hasNonEmptyValues(array $aArray, array $aEmptyValues = [null, ''])
		{
			return self::hasNotValue($aArray, $aEmptyValues, true);
		}

		// See if a value exists other then given values
		public static function hasNotValue(array $aArray, $xValue, bool $bStrict = true)
		{
			if(is_array($xValue))
			{
				$aValues = $xValue;
			}
			else
			{
				$aValues = [$xValue];
			}

			if($bStrict)
			{
				foreach($aArray as $v)
				{
					if(is_numeric($v) || is_bool($v) || is_null($v) || is_string($v)) // Ignore arrays, objects and resources
					{
						foreach($aValues as $xValue)
						{
							if(gettype($xValue) == gettype($v))
							{
								if($xValue === $v)
								{
									// Match found, do not count
								}
								else
								{
									return true;
								}
							}
							else
							{
								return true;
							}
						}
					}
					else
					{
						return true;
					}
				}
			}
			else // Numeric strings should be treated as equal to numbers. Alsno ignore case
			{
				foreach($aArray as $v)
				{
					if(is_numeric($v) || is_string($v)) // Ignore arrays, objects and resources
					{
						foreach($aValues as $xValue)
						{
							if(is_numeric($v) || is_string($v))
							{
								if(strcasecmp($xValue, $v) === 0)
								{
									// Match found, do not count
								}
								else
								{
									return true;
								}
							}
						}
					}
					elseif(is_bool($v) || is_null($v)) // Ignore arrays, objects and resources
					{
						foreach($aValues as $xValue)
						{
							if($xValue === $v)
							{
								// Match found, do not count
							}
							else
							{
								return true;
							}
						}
					}
					else
					{
						return true;
					}
				}
			}

			return false;
		}

		// Count occurences of a given values
		public static function hasValue(array $aArray, $xValue, bool $bStrict = true)
		{
			$iCount = 0;

			if(is_array($xValue))
			{
				$aValues = $xValue;
			}
			else
			{
				$aValues = [$xValue];
			}

			if($bStrict)
			{
				foreach($aValues as $xValue)
				{
					if(is_numeric($xValue) || is_bool($xValue) || is_null($xValue) || is_string($xValue)) // Ignore arrays, objects and resources
					{
						foreach($aArray as $v)
						{
							if(gettype($xValue) == gettype($v))
							{
								if($xValue === $v)
								{
									return true;
								}
							}
						}
					}
				}
			}
			else // '1' should be treated as equal to 1.
			{
				foreach($aValues as $xValue)
				{
					if(is_numeric($xValue) || is_string($xValue)) // Ignore arrays, objects and resources
					{
						foreach($aArray as $v)
						{
							if(is_numeric($v) || is_string($v))
							{
								if(strcasecmp($xValue, $v) === 0)
								{
									return true;
								}
							}
						}
					}
					elseif(is_bool($xValue) || is_null($xValue)) // Ignore arrays, objects and resources
					{
						foreach($aArray as $v)
						{
							if(gettype($xValue) == gettype($v))
							{
								if($xValue === $v)
								{
									return true;
								}
							}
						}
					}
				}
			}

			return false;
		}

		public static function hasKeys(array $aArray)
		{
			$iIndex = 0;

			foreach($aArray as $i => $v)
			{
				if(!clsSyntax::isInt($i) || ($i != $iIndex))
				{
					return true;
				}

				$iIndex++;
			}

			return false;
		}

		// Preserve all values that exist in $aArray1 and $aArray2
		public static function intersect(array $aArray1, array $aArray2)
		{
			return clsArray::rebuild(array_intersect($aArray1, $aArray2));
		}

		// See if array has valid indexes (0-N) and all values are strings and/or numbers
		public static function isCompatibleForCsv(array $aArray)
		{
			$iIndex = 0;

			foreach($aArray as $i => $v)
			{
				if(($i !== $iIndex) || !is_strnum($v))
				{
					return false;
				}

				$iIndex++;
			}

			return true;
		}

		// See if a specific key exists in an array
		public static function isKey(array $aArray, $xKey, bool $bCheckNotNull = false)
		{
			if(array_key_exists($xKey, $aArray))
			{
				if($bNotNull)
				{
					return !is_null(self::getValue($aArray, $xKey));
				}

				return true;
			}

			return false;
		}

		// See if a specific key exists in an array and has a NON-null value
		public static function isValue(array $aArray, $xKey, bool $bCheckNotEmpty = false)
		{
			if(array_key_exists($xKey, $aArray))
			{
				if($bCheckNotEmpty)
				{
					return !is_empty(self::getValue($aArray, $xKey));
				}

				return !is_null(self::getValue($aArray, $xKey));
			}

			return false;
		}

		// Join an array to a string.
		public static function join(array $aArray, string $sGlue = '')
		{
			return implode($sGlue, $aArray);
		}

		public static function joinKeys(array $aArray, string $sGlue = '')
		{
			return implode($sGlue, array_keys($aArray));
		}

		// Join key value pairs and then join all pairs of an array to a string.
		// Example: joinMapped([key => value, key2 => value2], ',', '=')
		// Result: key=value,key2=value2
		public static function joinKeyValues(array $aArray, string $sGlue = '', string $sKeyValueGlue = '')
		{
			return implode($sGlue, array_map(
				function($k, $v) use($sKeyValueGlue) {
					return $k . $sKeyValueGlue . $v;
				},
				array_keys($aArray),
				array_values($aArray)
				)
			);
		}

		public static function joinValues(array $aArray, string $sGlue = '')
		{
			return static::join($aArray, $sGlue);
		}

		// $aMappedIds = ['old-id' => 'new-id', ..], $iIds = 'old-id'
		public static function mapId(array $aMappedIds, string|int $iId = 0)
		{
			if($iId && is_string($iId))
			{
				$iId = intval(preg_replace('/^([^0-9]+)/', '', $iId));
			}

			if($iId && $aMappedIds && array_key_exists($iId, $aMappedIds))
			{
				return $aMappedIds[$iId];
			}

			return null;
		}

		// $aMappedIds = ['old-id' => 'new-id', ..], $aIds = ['old-id', 'old-id']
		public static function mapIds(mixed $aMappedIds, mixed $aIds = [], bool $bPreserveKeys = false)
		{
			$aReturn = [];

			if($aIds && is_string($aIds))
			{
				$aIds = clsString::toArray($aIds);
			}

			if(is_array($aIds) && is_array($aMappedIds))
			{
				if($bPreserveKeys)
				{
					foreach($aIds as $k => $iId)
					{
						$aReturn[$k] = ($aMappedIds[$iId] ?? null);
					}
				}
				else
				{
					foreach($aIds as $iId)
					{
						if(array_key_exists($iId, $aMappedIds) && !is_null($aMappedIds[$iId]))
						{
							$aReturn[] = $aMappedIds[$iId];
						}
					}
				}
			}

			return $aReturn;
		}

		public static function mapKeys(array $aArray, array $aKeys)
		{
			$aReturn = [];

			foreach($aKeys as $sOldKey => $sNewKey)
			{
				$aReturn[$sNewKey] = array_key_exists($sOldKey, $aArray) ? $aArray[$sOldKey] : null;
			}

			return $aReturn;
		}

		public static function max(array $aArray)
		{
			$fMax = null;

			foreach($aArray as $v)
			{
				if(clsSyntax::isFloat($v))
				{
					$v = clsString::toFloat($v);

					if(is_null($fMax) || ($fMax < $v))
					{
						$fMax = $v;
					}
				}
			}

			return $fMax;
		}

		// Merge 2 arrays together (keys from $aArray1 will be overwriten when the key exists in $aArray2)
		public static function merge(mixed $aArray1, mixed $aArray2, bool $bOverrideIndex = false)
		{
			if(is_array($aArray1))
			{
				if(is_array($aArray2))
				{
					foreach($aArray2 as $k => $v)
					{
						if(!$bOverrideIndex && is_int($k)) // Only override keys, never indexes
						{
							$aArray1[] = $v;
						}
						elseif(array_key_exists($k, $aArray1) && is_array($v))
						{
							$aArray1[$k] = self::merge($aArray1[$k], $aArray2[$k]);
						}
						else
						{
							$aArray1[$k] = $v;
						}
					}
				}

				return $aArray1;
			}
			elseif(is_array($aArray2))
			{
				return $aArray2;
			}

			return [];
		}

		public static function min(array $aArray)
		{
			$fMin = null;

			foreach($aArray as $v)
			{
				if(clsSyntax::isFloat($v))
				{
					$v = clsString::toFloat($v);

					if(is_null($fMin) || ($fMin > $v))
					{
						$fMin = $v;
					}
				}
			}

			return $fMin;
		}

		public static function output(array|string $aArray)
		{
			if(headers_sent() || ob_get_contents())
			{
				echo self::toTable($aArray);
				exit;
			}
			else
			{
				header('Content-Type: application/json; charset=UTF-8');
				echo clsJson::encode($aArray);
				exit;
			}
		}

		public static function parseNumbers(array $aArray, bool $bRemoveLeadingZeros = false)
		{
			foreach($aArray as $k => $v)
			{
				if(is_array($v))
				{
					$aArray[$k] = static::parseNumbers($v);
				}
				elseif(is_string($v))
				{
					if(clsSyntax::isInt($v))
					{
						if($bRemoveLeadingZeros || !clsSyntax::hasLeadingZero($v))
						{
							$aArray[$k] = intval($v);
						}
					}
					elseif(clsSyntax::isFloat($v))
					{
						if($bRemoveLeadingZeros || !clsSyntax::hasLeadingZero($v))
						{
							$aArray[$k] = intval($v);
						}
					}
				}
			}

			return $aArray;
		}

		// Parse array values to dates (yyyymmdd), and remove invalid values
		public static function parseToDates(mixed $aArray, bool $bDateAsString = false)
		{
			$aResult = [];

			if(is_array($aArray))
			{
				foreach($aArray as $xValue)
				{
					if(clsSyntax::isDate($xValue))
					{
						if($bDateAsString) // Convert to dd-mm-yyyy
						{
							$aResult[] = clsDate::toString($xValue);
						}
						else // Convert to yyyymmdd
						{
							$aResult[] = clsDate::toDate($xValue);
						}
					}
				}
			}

			return $aResult;
		}

		// Parse array values to datetimes (yyyymmddhhiiss), and remove invalid values
		public static function parseToDateTimes(mixed $aArray, bool $bDateTimeAsString = false, bool $bHideSeconds = true)
		{
			$aResult = [];

			if(is_array($aArray))
			{
				foreach($aArray as $xValue)
				{
					if(clsSyntax::isDateTime($xValue))
					{
						if($bDateAsString) // Convert to dd-mm-yyyy, hh:ii:ss
						{
							$aResult[] = clsDateTime::toString($xValue, $bHideSeconds);
						}
						else // Convert to yyyymmddhhiiss
						{
							$aResult[] = clsDateTime::toDateTime($xValue);
						}
					}
				}
			}

			return $aResult;
		}

		// Parse array values to emailadresses (john@example.com), and remove invalid values
		public static function parseToEmails(mixed $aArray)
		{
			$aResult = [];

			if(is_array($aArray))
			{
				foreach($aArray as $xValue)
				{
					if(clsSyntax::isEmail($xValue))
					{
						$aResult[] = strtolower($xValue);
					}
				}
			}

			return $aResult;
		}

		// Parse array values to float values, and remove invalid values
		public static function parseToFloats(mixed $aArray, int|false $iDecimals = false)
		{
			$aResult = [];

			if(is_array($aArray))
			{
				foreach($aArray as $xValue)
				{
					if((is_string($xValue) || is_numeric($xValue)) && clsSyntax::isFloat($xValue))
					{
						$aResult[] = clsString::toFloat($xValue, $iDecimals);
					}
				}
			}

			return $aResult;
		}

		// Parse array values to integer values, and remove invalid values
		public static function parseToIntegers(mixed $aArray)
		{
			$aResult = [];

			if(is_array($aArray))
			{
				foreach($aArray as $xValue)
				{
					if((is_string($xValue) || is_numeric($xValue)) && clsSyntax::isInt($xValue))
					{
						$aResult[] = intval($xValue);
					}
				}
			}

			return $aResult;
		}

		// Parse array values to times (hhiiss), and remove invalid values
		public static function parseToTimes(mixed $aArray, bool $bTimeAsString = false, bool $bHideSeconds = false)
		{
			$aResult = [];

			if(is_array($aArray))
			{
				foreach($aArray as $xValue)
				{
					if(clsSyntax::isTime($xValue))
					{
						if($bTimeAsString) // Convert hh:ii:ss
						{
							$aResult[] = clsTime::toString($xValue, $bHideSeconds);
						}
						else // Convert to hhiiss
						{
							$aResult[] = clsTime::toTime($xValue);
						}
					}
				}
			}

			return $aResult;
		}

		// Add a value to the start of an an array
		public static function prependValue(array $aArray, $xValue)
		{
			array_unshift($aArray, $xValue);
			return $aArray;
		}

		// Remove values that don't exist in $aValues
		public static function preserve(mixed $aArray, mixed $aValues, bool $bPreserveKeys = false)
		{
			if(!is_array($aValues))
			{
				$aValues = [$aValues];
			}

			if(is_array($aArray))
			{
				$aResult = [];

				foreach($aArray as $k => $v)
				{
					if(!in_array($v, $aValues, true))
					{
						// Remove
					}
					elseif($bPreserveKeys)
					{
						$aResult[$k] = $v;
					}
					else
					{
						$aResult[] = $v;
					}
				}

				return $aResult;
			}

			return [];
		}

		// Remove items that exist in $aValues
		public static function remove(array $aArray, array|string $aValues = [], bool $bPreserveKeys = false)
		{
			return static::removeValues($aArray, $aValues, $bPreserveKeys);
		}

		public static function removeKeys(array $aArray, mixed $aKeys = [], bool $bPreserveKeys = true)
		{
			if(!is_array($aKeys))
			{
				$aKeys = [$aKeys];
			}

			$aResult = [];

			foreach($aArray as $k => $v)
			{
				if(in_array($k, $aKeys))
				{
					if($bPreserveKeys)
					{
						$aResult[$k] = $v;
					}
					else
					{
						$aResult[] = $v;
					}
				}
			}

			return $aResult;
		}

		public static function removeValues(array $aArray, mixed $aValues = [], bool $bPreserveKeys = false)
		{
			if(!is_array($aValues))
			{
				$aValues = [$aValues];
			}

			$aResult = [];

			foreach($aArray as $k => $v)
			{
				if(in_array($v, $aValues))
				{
					if($bPreserveKeys)
					{
						$aResult[$k] = $v;
					}
					else
					{
						$aResult[] = $v;
					}
				}
			}

			return $aResult;
		}


		// Reverse an array
		public static function reverse(array $aArray, bool $bPreserveKeys = true)
		{
			return array_reverse($aArray, $bPreserveKeys);
		}

		// Rebuid array so missing indexes are repaired
		public static function rebuild(array $aArray, bool $bRecursive = true)
		{
			$aResult = [];

			ksort($aArray);

			foreach($aArray as $k => $v)
			{
				if(is_int($k))
				{
					if($bRecursive && is_array($v))
					{
						$v = self::rebuild($v);
					}

					$aResult[] = $v;
				}
			}

			foreach($aArray as $k => $v)
			{
				if(!is_int($k))
				{
					if($bRecursive && is_array($v))
					{
						$v = self::rebuild($v);
					}

					$aResult[$k] = $v;
				}
			}

			return $aResult;
		}

		public static function setEmpty(mixed $aArray, ?string $sEmptyValue = null)
		{
			if(is_array($aArray))
			{
				foreach($aArray as $k => $v)
				{
					if(is_array($v))
					{
						$aArray[$k] = self::setEmpty($v, $sEmptyValue);
					}
					elseif(is_empty($v))
					{
						$aArray[$k] = $sEmptyValue;
					}
				}
			}

			return $aArray;
		}

		// Sort array values ASCENDING (a-z)
		public static function sortAsc(array $aArray)
		{
			sort($aArray);
			return $aArray;
		}

		// Sort array values DESCENDING (z-a)
		public static function sortDesc(array $aArray)
		{
			sort($aArray);
			return array_reverse($aArray);
		}

		// Parse an array to a string (handy fo debug)
		public static function toCode(mixed $aArray, int $iRecursive = 10)
		{
			$sString = '';

			if(is_array($aArray))
			{
				$sString = '[';

				if(self::getLength($aArray))
				{
					$bHasKeys = self::hasKeys($aArray);

					foreach($aArray as $k => $v)
					{
						if($bHasKeys)
						{
							$sString .= '\'' . $k . '\' => ';
						}

						if(is_object($v))
						{
							// Ignore
						}
						elseif(is_array($v))
						{
							if($iRecursive > 0)
							{
								$sString .= self::toCode($v, $iRecursive - 1) . ', ';
							}
							else
							{
								$sString .= '[]';
							}
						}
						elseif($v === true)
						{
							$sString .= 'true, ';
						}
						elseif($v === false)
						{
							$sString .= 'false, ';
						}
						elseif($v === null)
						{
							$sString .= 'null, ';
						}
						elseif(is_numeric($v))
						{
							$sString .= strval($v) . ', ';
						}
						elseif(is_string($v))
						{
							$sString .= '\'' . clsString::escapeQuotes($v) . '\', ';
						}
					}

					$sString = clsString::getSubstring($sString, 0, -2); // Remove last comma-and-space
				}

				$sString .= ']';
			}
			elseif(is_object($aArray))
			{
				// $sString = '[' . get_class($aArray) . ' object]';
			}
			elseif(is_bool($aArray))
			{
				$sString = ($aArray ? 'true' : 'false');
			}
			elseif(is_null($aArray))
			{
				$sString = 'null';
			}
			elseif(is_numeric($aArray))
			{
				$sString = strval($aArray);
			}
			elseif(is_string($aArray))
			{
				$sString = $aArray;
			}

			return $sString;
		}

		public static function toCsv(array &$aArray, string|false $sFileName = false, string $sSeperator = ',')
		{
			return clsCollection::toCsv($aArray, $sFileName, $sSeperator);
		}

		// Parse a 1D array to a csvstring
		public static function toCsvstring(mixed $aArray, string $sSeperator = ',', bool $bStrict = true)
		{
			$sData = '';

			if(is_array($aArray) == false)
			{
				if(clsSyntax::isCsv($aArray))
				{
					$aArray = clsCsvstring::toArray($aArray);
				}
				else
				{
					return '';
				}
			}

			if(isset($aArray[0]) && is_array($aArray[0]))
			{
				$aArray = $aArray[0];
			}

			// See if any of the values contain quotes or seperator-sign
			if($bStrict === false)
			{
				$sArrayCheck = implode('', $aArray);

				if((clsString::getOffset($sArrayCheck, trim($sSeperator)) !== false) || (clsString::getOffset($sArrayCheck, '"') !== false))
				{
					$bStrict = true;
				}
			}

			foreach($aArray as $k => $v)
			{
				if($sData)
				{
					$sData .= $sSeperator;
				}

				if($bStrict)
				{
					$sData .= '"' . clsString::replace('"', '""', strval($v)) . '"';
				}
				else
				{
					$sData .= trim(strval($v));
				}
			}

			return $sData;
		}

		// Parse an array to a table
		public static function toCsvTable(array $aCsvData, int|false $iHeader = 50, int $iMax = 1000, bool $bEscapeHtml = true)
		{
			if($iHeader === false)
			{
				$iHeader = 50;
				$bEscapeHtml = false;
			}

			$aCsvHeader = array_shift($aCsvData);
			$sData = '<table border="0" cellpadding="3" cellspacing="2" width="100%"><tr bgcolor="' . ($iHeader ? '#C0C0C0' : '#F0F0F0') . '">';

			foreach($aCsvHeader as $sColumnName)
			{
				if(is_null($sColumnName) || is_false($sColumnName) || is_empty($sColumnName))
				{
					$sData .= '<td align="left" valign="top"><b>&nbsp;</b></td>';
				}
				elseif($iHeader)
				{
					$sData .= '<td align="left" valign="top"><b>' . ($bEscapeHtml ? nl2br(clsString::escapeHtml($sColumnName), false) : $sColumnName) . '</b></td>';
				}
				else
				{
					$sData .= '<td align="left" valign="top">' . ($bEscapeHtml ? nl2br(clsString::escapeHtml($sColumnName), false) : $sColumnName) . '</td>';
				}
			}

			$sData .= '</tr>';

			$iLineCount = 0;

			foreach($aCsvData as $aCsvLine)
			{
				if($iLineCount && $iHeader && (($iLineCount % $iHeader) === 0))
				{
					$sData .= '<tr bgcolor="#C0C0C0">';

					foreach($aCsvHeader as $sColumnName)
					{
						if(is_null($sColumnName) || is_false($sColumnName) || is_empty($sColumnName))
						{
							$sData .= '<td align="left" valign="top"><b>&nbsp;</b></td>';
						}
						else
						{
							$sData .= '<td align="left" valign="top"><b>' . ($bEscapeHtml ? nl2br(clsString::escapeHtml($sColumnName), false) : $sColumnName) . '</b></td>';
						}
					}

					$sData .= '</tr>';
				}
				elseif($iLineCount > $iMax)
				{
					break;
				}

				$sData .= '<tr bgcolor="' . (($iLineCount % 2) ? '#E0E0E0' : '#F0F0F0') . '">';

				foreach($aCsvLine as $sColumnValue)
				{
					if(is_null($sColumnValue) || is_false($sColumnValue) || is_empty($sColumnValue))
					{
						$sData .= '<td align="left" valign="top">&nbsp;</td>';
					}
					else
					{
						$sData .= '<td align="left" valign="top">' . ($bEscapeHtml ? nl2br(clsString::escapeHtml($sColumnValue), false) : $sColumnValue) . '</td>';
					}
				}

				$sData .= '</tr>';
				$iLineCount++;
			}

			$sData .= '</table>';

			return $sData;
		}

		public static function toExcel(array &$aArray, string|false $sFileName = false)
		{
			return clsCollection::toExcel($aArray, $sFileName);
		}

		// Build a JSON-string from an array
		public static function toHash(array $aArray, string|false $sHashMethod = false, string|false $sHashSalt = false)
		{
			return clsString::toHash(clsJson::encode($aArray), $sHashMethod, $sHashSalt);
		}

		// Build a HTTP Query String from an array
		public static function toHttpQuery(array $aArray, string $sPrefix = '')
		{
			return clsHttpQuery::encode($aArray, $sPrefix);
		}

		// Build a JSON-string from an array
		public static function toJson(array $aArray, bool $bEscapeHtml = false)
		{
			if($bEscapeHtml)
			{
				return clsString::escapeHtml(clsJson::encode($aArray));
			}

			return clsJson::encode($aArray);
		}

		// Build a JSONCSV-string from an array
		public static function toJsonCsv(mixed $aArray, bool $bStrict = false)
		{
			$sJsonCsv = '';

			if(is_array($aArray))
			{
				foreach($aArray as $k => $v)
				{
					if(is_strnum($v))
					{
						$sJsonCsv .= ($sJsonCsv ? ',' : '') . '"' . clsString::escapeQuotes($v, true) . '"';
					}
					elseif(!$bStrict) // Accept special values
					{
						if(is_null($v))
						{
							$sJsonCsv .= ($sJsonCsv ? ',' : '') . 'null';
						}
						elseif(is_true($v, true))
						{
							$sJsonCsv .= ($sJsonCsv ? ',' : '') . 'true';
						}
						elseif(is_false($v, true))
						{
							$sJsonCsv .= ($sJsonCsv ? ',' : '') . 'false';
						}
					}
				}
			}

			return ($sJsonCsv ? '[' . $sJsonCsv . ']' : null);
		}

		public static function toLanguageCodes(mixed $aLanguageCodes)
		{
			if($aLanguageCodes && is_array($aLanguageCodes))
			{
				return array_filter(array_map('clsString::toLanguageCode', $aLanguageCodes));
			}

			return [];
		}

		public static function toOptions(array $aArray, array $aParams = [])
		{
			$aOptions = [];
			$bDebug = (array_key_exists('debug', $aParams) && $aParams['debug']) || (!array_key_exists('debug', $aParams) && (DEBUG_MODE > 3));
			$bData = (array_key_exists('add_data', $aParams) && $aParams['add_data']);

			if(!array_key_exists('add_value', $aParams) && $bDebug)
			{
				$aParams['add_value'] = true;
			}

			if(array_key_exists('display', $aParams) && !empty($aParams['display']) && (is_string($aParams['display']) || is_array($aParams['display'])))
			{
				if(is_callable($aParams['display']))
				{
					$aArray = call_user_func($aParams['display'], $aArray);
				}
			}

			foreach($aArray as $v)
			{
				if(is_array($v) && array_key_exists('display', $v))
				{
					if(is_false($v['display']) || is_zero($v['display']))
					{
						// Always skip
						continue;
					}
					elseif(is_true($v['display']) || is_one($v['display']))
					{
						// Always keep
					}
					elseif(is_two($v['display']))
					{
						// Keep when value matches
						if(array_key_exists('value', $aParams))
						{
							if(strcmp($v['value'], $aParams['value']) !== 0)
							{
								continue;
							}
						}
						elseif(array_key_exists('values', $aParams))
						{
							if(!in_array($v['value'], $aParams['values']))
							{
								continue;
							}
						}
					}
				}

				if(is_numeric($v))
				{
					if($v > 255)
					{
						$bDebug = false;
					}

					$aOptions[] = ['label' => t($v), 'value' => clsString::toSlug($v)];
				}
				elseif(is_string($v))
				{
					$aOptions[] = ['label' => t($v), 'value' => clsString::toSlug($v)];
				}
				elseif(is_array($v))
				{
					if($bData)
					{
						$v['attributes'] = ' data="' . clsArray::toJson($v, true) . '"';
					}

					if(array_key_exists('label', $v) && array_key_exists('value', $v))
					{
						$aOptions[] = $v;
					}
					elseif(array_key_exists('label', $v) && array_key_exists('record_id', $v))
					{
						$v['value'] = $v['record_id'];
						$aOptions[] = $v;
					}
					elseif(array_key_exists('label', $v))
					{
						$v['value'] = $v['label'];
						$aOptions[] = $v;
					}
					elseif(array_key_exists('title', $v) && array_key_exists('value', $v))
					{
						$v['label'] = $v['title'];
						$aOptions[] = $v;
					}
					elseif(array_key_exists('title', $v) && array_key_exists('record_id', $v))
					{
						$v['label'] = $v['title'];
						$v['value'] = $v['record_id'];
						$aOptions[] = $v;
					}
					elseif(array_key_exists('title', $v))
					{
						$v['label'] = $v['title'];
						$v['value'] = $v['title'];
						$aOptions[] = $v;
					}
				}
				elseif(is_object($v) && is_subclass_of($v, 'oResource'))
				{
					if($bData)
					{
						$aOption = ['label' => $v->getLabel(), 'value' => $v->getId()];
						$aOption['attributes'] = ' data="' . clsArray::toJson($v->getRecordData(), true) . '"';

						$aOptions[] = $aOption;
					}
					else
					{
						$aOptions[] = ['label' => $v->getLabel(), 'value' => $v->getId()];
					}
				}
			}

			if(!empty($aParams['sort']))
			{
				if(is_string($aParams['sort']) && is_callable($aParams['sort']))
				{
					usort($aOptions, $aParams['sort']);
				}
				elseif(is_bool($aParams['sort']))
				{
					$aOptions = clsOptions::sortByLabel($aOptions);
				}
			}

			if(!empty($aParams['empty']))
			{
				$a = ['label' => '-', 'value' => ''];

				if(is_array($aParams['empty']))
				{
					$a = $aParams['empty'];
				}
				else
				{
					if(array_key_exists('empty_label', $aParams) && (is_string($aParams['empty_label']) || is_numeric($aParams['empty_label'])))
					{
						$a['label'] = strval($aParams['empty_label']);
					}
					elseif(is_string($aParams['empty']) || is_numeric($aParams['empty']))
					{
						$a['label'] = $aParams['empty'];
					}

					if(array_key_exists('empty_value', $aParams) && (is_string($aParams['empty_value']) || is_numeric($aParams['empty_value'])))
					{
						$a['value'] = strval($aParams['empty_value']);
					}
				}

				array_unshift($aOptions, $a);
			}

			if(!empty($aParams['add_value']))
			{
				foreach($aOptions as $i => $aOption)
				{
					if(array_key_exists('value', $aOption) && !is_empty($aOption['value']) && array_key_exists('label', $aOption) && !is_empty($aOption['label']) && (strcmp($aOption['label'], $aOption['value']) !== 0))
					{
						if(!clsString::endsWith($aOptions[$i]['label'], ' (' . $aOption['value'] . ')'))
						{
							$aOptions[$i]['label'] .= ' (' . $aOption['value'] . ')';
						}
					}
				}
			}

			return $aOptions;
		}

		public static function toPsv(array &$aArray, string|false $sFileName = false)
		{
			return clsCollection::toCsv($aArray, $sFileName, '|');
		}

		// Build a Serialized-string from an array
		public static function toSerialize(array $aArray)
		{
			die('Never use serialize in UNICODE!');
			return clsSerialize::encode($aArray);
		}

		public static function toSsv(array &$aArray, string|false $sFileName = false)
		{
			return clsCollection::toCsv($aArray, $sFileName, ';');
		}

		// Parse an array to a string (handy fo debug)
		public static function toString(mixed $aArray, int $iRecursive = 2)
		{
			$sString = '';

			if(is_array($aArray))
			{
				$sString = '[';

				if(self::getLength($aArray))
				{
					foreach($aArray as $k => $v)
					{
						$sString .= '[' . $k . '] = ';

						if(is_object($v))
						{
							$sString .= '{' . get_class($v) . ' object}, ';
						}
						elseif(is_array($v))
						{
							if($iRecursive > 0)
							{
								$sString .= self::toString($v, $iRecursive - 1) . ', ';
							}
							else
							{
								$sString .= '[...], ';
							}
						}
						elseif($v === true)
						{
							$sString .= 'TRUE, ';
						}
						elseif($v === false)
						{
							$sString .= 'FALSE, ';
						}
						elseif($v === null)
						{
							$sString .= 'NULL, ';
						}
						elseif(is_numeric($v))
						{
							$sString .= strval($v) . ', ';
						}
						elseif(is_string($v))
						{
							$sString .= '\'' . $v . '\', ';
						}
					}

					$sString = clsString::getSubstring($sString, 0, -2); // Remove last comma-and-space
				}

				$sString .= ']';
			}
			elseif(is_object($aArray))
			{
				$sString = '[' . get_class($aArray) . ' object]';
			}
			elseif(is_bool($aArray))
			{
				$sString = ($aArray ? 'TRUE' : 'FALSE');
			}
			elseif(is_null($aArray))
			{
				$sString = 'NULL';
			}
			elseif(is_numeric($aArray))
			{
				$sString = strval($aArray);
			}
			elseif(is_string($aArray))
			{
				$sString = $aArray;
			}

			return $sString;
		}

		// Parse an array to a HTML <table> (handy fo debug)
		public static function toTable(mixed $aArray, bool $bRecursive = true, string|int $iKeyWidth = '100', bool $bShowNull = true, bool $bShowHeader = true)
		{
			$sHtml = '<table border="0" cellpadding="3" cellspacing="2" width="100%">';

			if($bShowHeader)
			{
				$sHtml .= '<tr bgcolor="#C0C0C0">'
			. '<td align="left" valign="top" width="' . $iKeyWidth . '"><b>key</b></td>'
			. '<td align="left" valign="top" width="auto"><b>value</b></td>'
			. '</tr>';
			}

			$i = 0;

			if(is_array($aArray))
			{
				foreach($aArray as $k => $v)
				{
					$sHtml .= '<tr bgcolor="' . (($i % 2) ? '#F0F0F0' : '#E0E0E0') . '">'
					. '<td align="left" valign="top" width="' . $iKeyWidth . '"><b>' . clsString::escapeHtml($k) . '</b></td>'
					. '<td align="left" valign="top" width="auto">';

					if(is_object($v))
					{
						$sHtml .= '[' . get_class($v) . ' object]';
					}
					elseif(is_array($v))
					{
						if($bRecursive)
						{
							$sHtml .= self::toTable($v, $bRecursive, $iKeyWidth, $bShowNull);
						}
						else
						{
							$sHtml .= clsString::escapeHtmlBR(self::toString($v));
						}
					}
					elseif($v === true)
					{
						$sHtml .= 'TRUE';
					}
					elseif($v === false)
					{
						$sHtml .= 'FALSE';
					}
					elseif($v === null)
					{
						$sHtml .= ($bShowNull ? 'NULL' : '&nbsp;');
					}
					else
					{
						$sHtml .= ((strcmp($v, '') !== 0) ? clsString::escapeHtmlBR($v) : '&nbsp;');
					}

					$sHtml .= '</td>'
					. '</tr>';

					$i++;
				}
			}

			if($i < 1)
			{
				$sHtml .= '<tr><td bgcolor="#F0F0F0" colspan="3">-</td></tr>';
			}

			$sHtml .= '</table>';

			return $sHtml;
		}

		public static function toUnicode(array $aArray)
		{
			foreach($aArray as $k => $v)
			{
				if(is_string($v))
				{
					$aArray[$k] = clsString::toUnicode($v);
				}
				elseif(is_array($v))
				{
					$aArray[$k] = clsArray::toUnicode($v);
				}
			}

			return $aArray;
		}

		// Trim all string values in an array
		public static function trim(mixed $aArray)
		{
			if(is_array($aArray))
			{
				$aResult = [];

				foreach($aArray as $k => $v)
				{
					if(is_array($v))
					{
						$aResult[$k] = self::trim($v);
					}
					elseif(is_string($v))
					{
						$aResult[$k] = trim($v);
					}
				}

				return $aResult;
			}

			return [];
		}

		public static function randomPick(array $aArray, int $iCount = 1, bool $bKeepIndexOrder = false)
		{
			$aSelectedIndexes = [];
			$iArraySize = self::getLength($aArray);

			if($iArraySize < $iCount)
			{
				$iCount = $iArraySize;
			}

			for($i = 0; $i < $iCount; $i++)
			{
				do
				{
					$iRandomIndex = rand(0, $iArraySize - 1);
				}
				while(in_array($iRandomIndex, $aSelectedIndexes));

				$aSelectedIndexes[] = $iRandomIndex;
			}

			if($bKeepIndexOrder)
			{
				sort($aSelectedIndexes);
			}

			$aSelectedItems = [];

			foreach($aSelectedIndexes as $iIndex)
			{
				$aSelectedItems[] = $aArray[$iIndex];
			}

			return $aSelectedItems;
		}

		public static function unique(mixed $aArray, bool $bCaseSensitive = false)
		{
			if(is_array($aArray) && (sizeof($aArray) > 1))
			{
				if($bCaseSensitive)
				{
					return array_unique($aArray);
				}
				else
				{
					$aLowercaseArray = array_map('strtolower', $aArray);
					$aUniqueArray = array_unique($aLowercaseArray);
					return array_intersect_key($aArray, $aUniqueArray);
				}
			}

			return $aArray;
		}












		/*
			Special get-and-parse functions for arrays
		*/
		public static function get(array|string $aArray, $xKey, bool $bTrim = true, bool $bInt = false)
		{
			$xValue = self::getValue($aArray, $xKey);

			if($bTrim)
			{
				if(is_string($xValue))
				{
					$xValue = trim($xValue);
				}
			}

			if($bInt)
			{
				if(is_string($xValue))
				{
					$xValue = intval($xValue);
				}
				elseif(!is_int($xValue))
				{
					$xValue = 0;
				}
			}

			return $xValue;
		}

		public static function getAbs(array $aArray, $xKey, $xDefaultValue = 0)
		{
			$iValue = self::getInteger($aArray, $xKey, $xDefaultValue);

			if($iValue < 0)
			{
				$iValue = $xDefaultValue;
			}

			return $iValue;
		}

		public static function getArray(array|string $aArray, $xKey, array $aDefaultValue = [])
		{
			$aValue = self::get($aArray, $xKey);

			if(is_array($aValue))
			{
				return $aValue;
			}
			elseif(is_string($aValue))
			{
				return clsString::toArray($aValue);
			}

			return $aDefaultValue;
		}

		public static function getBool(array $aArray, $xKey, bool $bDefaultValue = false)
		{
			return self::getBoolean($aArray, $xKey, $bDefaultValue);
		}

		public static function getBoolean(array|string $aArray, $xKey, bool $bDefaultValue = false)
		{
			if(!self::isEmpty($aArray, $xKey))
			{
				$sValue = clsString::toLowercase(self::getText($aArray, $xKey));

				if(clsString::getLength($sValue))
				{
					if(in_array($sValue, ['0', 'empty', 'false', 'no', 'none', 'null', 'off', 'undefined'], true))
					{
						return false;
					}

					return true;
				}

				return false;
			}

			return $bDefaultValue;
		}

		public static function getCsvstring(array $aArray, $xKey, bool $bDefaultValue = false)
		{
			$xValue = clsArray::getValue($aArray, $xKey);

			if(is_array($xValue))
			{
				return clsArray::toCsvstring($xValue);
			}
			elseif(is_string($xValue))
			{
				return clsCsvstring::optimize($xValue);
			}

			return '';
		}

		// Fetch YYYYMMDD
		public static function getDate(array|string $aArray, $xKey, ?string $sDefaultValue = null)
		{
			if($sDate = self::getText($aArray, $xKey, $sDefaultValue))
			{
				if(clsSyntax::isDate($sDate))
				{
					return clsString::toDate($sDate);
				}
			}

			return $sDefaultValue;
		}

		// Fetch YYYYMMDDHHIISS
		public static function getDateTime(array $aArray, $xKey, ?string $sDefaultValue = null)
		{
			if($sDateTime = self::getText($aArray, $xKey, $sDefaultValue))
			{
				if(clsSyntax::isDateTime($sDateTime))
				{
					return clsString::toDateTime($sDateTime);
				}
			}

			return $sDefaultValue;
		}

		public static function getFirst(array $aArray, $xKey, $xDefaultValue = null)
		{
			$aValue = self::getArray($aArray, $xKey);

			if(is_array($aValue) && self::getLength($aValue))
			{
				return array_shift($aValue);
			}

			return $xDefaultValue;
		}

		public static function getFloat(array $aArray, $xKey, int $iDecimals = 6, float $fDefaultValue = 0.000)
		{
			$sValue = self::get($aArray, $xKey);

			if(clsSyntax::isFloat($sValue))
			{
				return clsString::toFloat($sValue, $iDecimals);
			}

			return $fDefaultValue;
		}

		public static function getInt(array|string $aArray, $xKey, ?int $iDefaultValue = 0)
		{
			return self::getInteger($aArray, $xKey, $iDefaultValue);
		}

		public static function getInteger(array $aArray, $xKey, ?int $iDefaultValue = 0)
		{
			$sValue = self::get($aArray, $xKey);

			if(clsSyntax::isInt($sValue))
			{
				return intval($sValue);
			}

			return $iDefaultValue;
		}

		public static function getIntegers(array|string $aArray, array $aKeys, array $aDefaultValue = [])
		{
			$xValue = clsArray::getArray($aArray, $aKeys, $aDefaultValue);

			$a = [];

			foreach($xValue as $v)
			{
				if(is_numeric($v) && clsSyntax::isInt($v))
				{
					$a[] = intval($v);
				}
			}

			return $a;
		}

		public static function getLast(array $aArray, $xKey, $xDefaultValue = null)
		{
			$aValue = self::getArray($aArray, $xKey);

			if(is_array($aValue) && self::getLength($aValue))
			{
				return array_pop($aValue);
			}

			return $xDefaultValue;
		}

		public static function getLowercase(array|string $aArray, $xKey, string $sDefaultValue = '')
		{
			return clsString::toLowercase(self::getText($aArray, $xKey, $sDefaultValue));
		}

		public static function getSlug(array|string $aArray, $xKey, string $sDefaultValue = '')
		{
			if(!self::isEmpty($aArray, $xKey))
			{
				$xValue = self::get($aArray, $xKey, true);

				if(is_string($xValue))
				{
					return clsString::toSlug($xValue);
				}
			}

			return $sDefaultValue;
		}

		public static function getText(array|string $aArray, $xKey, array|string|null $sDefaultValue = '')
		{
			if(!self::isEmpty($aArray, $xKey))
			{
				$xValue = self::get($aArray, $xKey, true);

				if(is_string($xValue) || is_int($xValue) || is_float($xValue))
				{
					return strval($xValue);
				}
			}

			return $sDefaultValue;
		}

		// Fetch HHIISS
		public static function getTime(array $aArray, $xKey, ?string $sDefaultValue = null)
		{
			if($sTime = self::getText($aArray, $xKey, $sDefaultValue))
			{
				if(clsSyntax::isTime($sTime))
				{
					return clsString::toTime($sTime);
				}
			}

			return $sDefaultValue;
		}

		// Fetch UNIX TIMESTAMP
		public static function getTimestamp(array $aArray, $xKey, ?string $sDefaultValue = null)
		{
			if($sDateTime = self::getText($aArray, $xKey, $sDefaultValue))
			{
				if(clsSyntax::isDateTime($sDateTime) || clsSyntax::isDate($sDateTime))
				{
					return clsString::toTimestamp($sDateTime);
				}
			}

			return $sDefaultValue;
		}

		// Fetch translation from array
		public static function getTranslation(mixed $aTranslations, mixed $aLanguageCodes, ?string $sDefaultValue = null)
		{
			if($aTranslations && is_array($aTranslations) && $aLanguageCodes && is_array($aLanguageCodes))
			{
				foreach($aLanguageCodes as $sLanguageCode)
				{
					if(is_string($sLanguageCode) && not_empty($sLanguageCode) && array_key_exists($sLanguageCode, $aTranslations) && is_string($aTranslations[$sLanguageCode]) && not_empty($aTranslations[$sLanguageCode]))
					{
						return $aTranslations[$sLanguageCode];
					}
				}
			}

			return $sDefaultValue;
		}

		public static function getUppercase(array|string|int $aArray, $xKey, string $sDefaultValue = '')
		{
			return clsString::toUppercase(self::getText($aArray, $xKey, $sDefaultValue));
		}

		// Get the value for a given key; if $xKey = ['k1', 'k2'], it will return $a['k1']['k2']
		public static function getValue(mixed $aArray, $xKey = [])
		{
			$xValue = null;

			if(is_array($aArray))
			{
				if(is_array($xKey))
				{
					if(self::getLength($xKey))
					{
						$sKey = array_shift($xKey);

						if(array_key_exists($sKey, $aArray))
						{
							if(self::getLength($xKey))
							{
								$xValue = self::getValue($aArray[$sKey], $xKey);
							}
							else
							{
								$xValue = $aArray[$sKey];
							}
						}
					}
					else
					{
						return $aArray;
					}
				}
				elseif(array_key_exists($xKey, $aArray))
				{
					$xValue = $aArray[$xKey];
				}
			}

			return $xValue;
		}

		public static function is(array $aArray, $xKey)
		{
			return self::isValue($aArray, $xKey);
		}

		public static function isEmpty(array $aArray, $xKey)
		{
			$xValue = self::get($aArray, $xKey);
			return is_empty($xValue);
		}

		public static function isEqual(array|string $aArray, $xKey, $xCompare)
		{
			$xValue = self::getText($aArray, $xKey);
			return clsString::isEqual($xValue, $xCompare);
		}

		public static function isFalse(array $aArray, $xKey)
		{
			$xValue = self::get($aArray, $xKey);
			return is_false($xValue);
		}

		public static function isNull(array $aArray, $xKey)
		{
			$xValue = self::get($aArray, $xKey);
			return is_null($xValue);
		}

		public static function isTrue(array $aArray, $xKey)
		{
			$xValue = self::get($aArray, $xKey);
			return is_true($xValue);
		}

		public static function maskData(array $aArray, array|true $aKeys = ['pass', 'password'])
		{
			if($aKeys === true)
			{
				$aKeys = ['email', 'mail', 'pass', 'password', 'phone'];
			}

			foreach($aArray as $k => $v)
			{
				if(is_array($v))
				{
					$aArray[$k] = static::maskData($v, $aKeys);
				}
				elseif(is_string($k))
				{
					foreach($aKeys as $sKey)
					{
						if(clsString::isEqual($k, $sKey) || clsString::endsWith($k, '_' . $sKey))
						{
							if($sKey == 'email')
							{
								$aArray[$k] = clsString::maskEmail($v);
							}
							elseif($sKey == 'mail')
							{
								$aArray[$k] = clsString::maskEmail($v);
							}
							elseif($sKey == 'pass')
							{
								$aArray[$k] = clsString::maskPassword($v);
							}
							elseif($sKey == 'password')
							{
								$aArray[$k] = clsString::maskPassword($v);
							}
							elseif($sKey == 'phone')
							{
								$aArray[$k] = clsString::maskPhone($v);
							}
						}
					}
				}
			}

			return $aArray;
		}
	}
