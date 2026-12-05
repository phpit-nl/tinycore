<?php

	class clsCsvstring
	{
		public static function add(string $sCsvstring, string $sValue, bool $bUnique = false, bool $bSort = false, bool $bCleanup = false)
		{
			$aCsvstring = self::toArray($sCsvstring);
			$aCsvstring = clsArray::add($aCsvstring, $sValue, $bUnique, $bSort);

			if($bCleanup)
			{
				$aCsvstring = clsArray::remove($aCsvstring, '');
			}

			return clsArray::toCsvstring($aCsvstring);
		}

		public static function addIndex(string $sCsvstring, string $sValue, int|false $iIndex = false)
		{
			$aCsvstring = self::toArray($sCsvstring);

			$a = [];
			$bAdded = false;

			foreach($aCsvstring as $k => $v)
			{
				if($k === $iIndex)
				{
					$bAdded = true;
					$a[] = $sValue;
				}

				$a[] = $v;
			}

			if(!$bAdded)
			{
				$a[] = $sValue;
			}

			return clsArray::toCsvstring($a);
		}

		public static function cleanup(string $sCsvstring, array $aCleanupValues = [''])
		{
			return self::remove($sCsvstring, $aCleanupValues, false);
		}

		public static function find(string $sCsvstring, string $sValue)
		{
			$aCsvstring = self::toArray($sCsvstring);
			return clsArray::find($aCsvstring, $sValue);
		}

		public static function countEmptyValues(string $sCsvstring, array $aEmptyValues = [''])
		{
			$aCsvstring = self::toArray($sCsvstring);
			return clsArray::countEmptyValues($aCsvstring, $aEmptyValues);
		}

		public static function countNonEmptyValues(string $sCsvstring, array $aEmptyValues = [''])
		{
			$aCsvstring = self::toArray($sCsvstring);
			return clsArray::countNonEmptyValues($aCsvstring, $aEmptyValues);
		}

		public static function getFirst(string $sCsvstring, int $iCount = 1)
		{
			return clsArray::getFirst(self::toArray($sCsvstring), $iCount);
		}

		public static function getLast(string $sCsvstring, int $iCount = 1)
		{
			return clsArray::getLast(self::toArray($sCsvstring), $iCount);
		}

		// Find , or ; as seperator
		// If not found, return , as default
		// If found, return the first one found
		public static function getSeperator(mixed $sCsvstring)
		{
			$sSeperator = '';

			if($sCsvstring && is_string($sCsvstring))
			{
				$sCsvstring = ' ' . $sCsvstring;
				$iOffset = false;

				if($iSeperator = strpos($sCsvstring, '";"'))
				{
					if(is_false($iOffset) || ($iSeperator < $iOffset))
					{
						$iOffset = $iSeperator;
						$sSeperator = ';';
					}
				}

				if($iSeperator = strpos($sCsvstring, '","'))
				{
					if(is_false($iOffset) || ($iSeperator < $iOffset))
					{
						$iOffset = $iSeperator;
						$sSeperator = ',';
					}
				}

				if(!$iOffset)
				{
					if($iSeperator = strpos($sCsvstring, ';'))
					{
						if(is_false($iOffset) || ($iSeperator < $iOffset))
						{
							$iOffset = $iSeperator;
							$sSeperator = ';';
						}
					}

					if($iSeperator = strpos($sCsvstring, ','))
					{
						if(is_false($iOffset) || ($iSeperator < $iOffset))
						{
							$iOffset = $iSeperator;
							$sSeperator = ',';
						}
					}
				}
			}

			return $sSeperator ?: ',';
		}

		public static function hasEmptyValues(string $sCsvstring, array $aEmptyValues = [''])
		{
			$aCsvstring = self::toArray($sCsvstring);
			return clsArray::hasEmptyValues($aCsvstring, $aEmptyValues);
		}

		public static function hasNonEmptyValues(string $sCsvstring, array $aEmptyValues = [''])
		{
			$aCsvstring = self::toArray($sCsvstring);
			return clsArray::hasNonEmptyValues($aCsvstring, $aEmptyValues);
		}

		public static function optimize(string $sCsvstring)
		{
			return clsArray::toCsvstring(self::toArray($sCsvstring), ',', true);
		}

		public static function preserve(string $sCsvstring, array $aValues = [], bool $bPreserveKeys = false)
		{
			$aCsvstring = self::toArray($sCsvstring);
			$aCsvstring = clsArray::preserve($aCsvstring, $aValues, $bPreserveKeys);
			return clsArray::toCsvstring($aCsvstring);
		}

		public static function remove(string $sCsvstring, array|string $aValues = [], bool $bPreserveKeys = false)
		{
			$aCsvstring = self::toArray($sCsvstring);
			$aCsvstring = clsArray::remove($aCsvstring, $aValues, $bPreserveKeys);
			return clsArray::toCsvstring($aCsvstring);
		}

		public static function sortAsc(string $sCsvstring)
		{
			$aCsvstring = self::toArray($sCsvstring);

			if(sizeof($aCsvstring) > 1)
			{
				sort($aCsvstring);
			}

			return clsArray::toCsvstring($aCsvstring);
		}

		public static function sortDesc(string $sCsvstring)
		{
			$aCsvstring = self::toArray($sCsvstring);

			if(sizeof($aCsvstring) > 1)
			{
				sort($aCsvstring);
				$aCsvstring = array_reverse($aCsvstring);
			}

			return clsArray::toCsvstring($aCsvstring);
		}

		public static function toArray(mixed $sData, string|false $sSeperator = ',')
		{
			if(is_array($sData))
			{
				return $sData;
			}
			elseif(!is_string($sData))
			{
				return [];
			}
			elseif(strlen($sData) < 1)
			{
				return [''];
			}
			elseif(strpos($sData, '"') === false)
			{
				$aData = [];

				if($sSeperator === false)
				{
					$sSeperator = self::getSeperator($sData);
				}

				if(strpos($sData, $sSeperator) !== false)
				{
					$aData = explode($sSeperator, $sData);
				}
				elseif(strpos($sData, ',') !== false)
				{
					$aData = explode(',', $sData);
				}
				elseif(strpos($sData, ';') !== false)
				{
					$aData = explode(';', $sData);
				}
				else
				{
					$aData = [$sData];
				}

				foreach($aData as $k => $v)
				{
					$aData[$k] = trim($v);
				}

				return $aData;
			}

			$aData = clsCsv::toArray($sData, $sSeperator);

			if(sizeof($aData))
			{
				return $aData[0];
			}

			return [];
		}

		public static function toInterval(string $sCsvstring, array $aIntervals = [], int|false $iDecimals = false)
		{
			$sInterval = '';

			if($sCsvstring)
			{
				$a = self::toArray($sCsvstring);

				if(isset($a[0]) && isset($a[1]) && !is_empty($a[0]))
				{
					$bIsOne = false;

					if(clsSyntax::isFloat($a[0]))
					{
						$fValue = clsString::toFloat($a[0]);
						$bIsOne = ($fValue == 1.00);
						$sInterval .= clsFloat::toString($fValue, $iDecimals);
					}
					else
					{
						$sInterval .= $a[0];
					}

					$sInterval .= ' ';

					if(array_key_exists($a[1], $aIntervals))
					{
						if(is_string($aIntervals[$a[1]]))
						{
							$sInterval .= $aIntervals[$a[1]];
						}
						elseif(is_array($aIntervals[$a[1]]))
						{
							if($bIsOne && isset($aIntervals[$a[1]][1]))
							{
								$sInterval .= $aIntervals[$a[1]][1];
							}
							elseif(isset($aIntervals[$a[1]][0]))
							{
								$sInterval .= $aIntervals[$a[1]][0];
							}
							else
							{
								$sInterval .= $a[1];
							}
						}
						else
						{
							$sInterval .= $a[1];
						}
					}
					else
					{
						$sInterval .= $a[1];
					}

					$sInterval = trim($sInterval);
				}
			}

			return $sInterval;
		}

		public static function parseToDates(string $sCsvstring)
		{
			$aCsvstring = self::toArray($sCsvstring);
			$aCsvstring = clsArray::parseToDates($aCsvstring);
			return clsArray::toCsvstring($aCsvstring);
		}

		public static function parseToDateTimes(string $sCsvstring)
		{
			$aCsvstring = self::toArray($sCsvstring);
			$aCsvstring = clsArray::parseToDateTimes($aCsvstring);
			return clsArray::toCsvstring($aCsvstring);
		}

		public static function parseToEmails(string $sCsvstring)
		{
			$aCsvstring = self::toArray($sCsvstring);
			$aCsvstring = clsArray::parseToEmails($aCsvstring);
			return clsArray::toCsvstring($aCsvstring);
		}

		public static function parseToFloats(string $sCsvstring, int|false $iDecimals = false)
		{
			$aCsvstring = self::toArray($sCsvstring);
			$aCsvstring = clsArray::parseToFloats($aCsvstring, $iDecimals);
			return clsArray::toCsvstring($aCsvstring);
		}

		public static function parseToIntegers(string $sCsvstring)
		{
			$aCsvstring = self::toArray($sCsvstring);
			$aCsvstring = clsArray::parseToIntegers($aCsvstring);
			return clsArray::toCsvstring($aCsvstring);
		}

		public static function parseToPhones(string $sCsvstring)
		{
			$aCsvstring = self::toArray($sCsvstring);
			$aCsvstring = clsArray::parseToPhones($aCsvstring);
			return clsArray::toCsvstring($aCsvstring);
		}

		public static function parseToTimes(string $sCsvstring)
		{
			$aCsvstring = self::toArray($sCsvstring);
			$aCsvstring = clsArray::parseToTimes($aCsvstring);
			return clsArray::toCsvstring($aCsvstring);
		}

		public static function toString(array|string|null $sCsvstring)
		{
			return clsArray::toCsvstring(self::toArray($sCsvstring), ',', true);
		}

		public static function toText(array|string|null $sCsvstring, string $sSeperator = ', ', bool $bQuotes = false)
		{
			return clsArray::toCsvstring(self::toArray($sCsvstring), $sSeperator, $bQuotes);
		}

		public static function unique(string $sCsvstring)
		{
			$aCsvstring = self::toArray($sCsvstring);
			$aCsvstring = clsArray::unique($aCsvstring);
			return clsArray::toCsvstring($aCsvstring);
		}
    }
