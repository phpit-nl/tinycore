<?php

	class clsJsonCsv
	{
		public static function add(string $sJsonCsv, string $sValue, bool $bUnique = false, bool $bSort = false, bool $bCleanup = false)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::add($aJsonCsv, $sValue, $bUnique, $bSort);

			if($bCleanup)
			{
				$aJsonCsv = clsArray::remove($aJsonCsv, '');
			}

			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function addIndex(string $sJsonCsv, string $sValue, int|false $iIndex = false)
		{
			$aJsonCsv = self::toArray($sJsonCsv);

			$a = [];
			$bAdded = false;

			foreach($aJsonCsv as $k => $v)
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

			return clsArray::toJsonCsv($a);
		}

		public static function cleanup(string $sJsonCsv, array $aCleanupValues = array(''))
		{
			return self::remove($sJsonCsv, $aCleanupValues, false);
		}

		public static function find(string $sJsonCsv, string $sValue)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			return clsArray::find($aJsonCsv, $sValue);
		}

		public static function countEmptyValues(string $sJsonCsv, array $aEmptyValues = array(''))
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			return clsArray::countEmptyValues($aJsonCsv, $aEmptyValues);
		}

		public static function countNonEmptyValues(string $sJsonCsv, array $aEmptyValues = array(''))
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			return clsArray::countNonEmptyValues($aJsonCsv, $aEmptyValues);
		}

		public static function getFirst(string $sJsonCsv, int $iCount = 1)
		{
			return clsArray::getFirst(self::toArray($sJsonCsv), $iCount);
		}

		public static function getLast(string $sJsonCsv, int $iCount = 1)
		{
			return clsArray::getLast(self::toArray($sJsonCsv), $iCount);
		}

		public static function hasEmptyValues(string $sJsonCsv, array $aEmptyValues = array(''))
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			return clsArray::hasEmptyValues($aJsonCsv, $aEmptyValues);
		}

		public static function hasNonEmptyValues(string $sJsonCsv, array $aEmptyValues = array(''))
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			return clsArray::hasNonEmptyValues($aJsonCsv, $aEmptyValues);
		}

		public static function optimize(string $sJsonCsv)
		{
			return clsArray::toJsonCsv(self::toArray($sJsonCsv));
		}

		public static function preserve(string $sJsonCsv, array $aValues = [], bool $bPreserveKeys = false)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::preserve($aJsonCsv, $aValues, $bPreserveKeys);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function remove(string $sJsonCsv, array|string $aValues = [], bool $bPreserveKeys = false)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::remove($aJsonCsv, $aValues, $bPreserveKeys);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function sortAsc(string $sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);

			if(sizeof($aJsonCsv) > 1)
			{
				sort($aJsonCsv);
			}

			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function sortDesc(string $sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);

			if(sizeof($aJsonCsv) > 1)
			{
				sort($aJsonCsv);
				$aJsonCsv = array_reverse($aJsonCsv);
			}

			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function toArray(array|string $sData)
		{
			return clsJson::toArray($sData) ?: [];
		}

		public static function toInterval(string $sJsonCsv, array $aIntervals = [], int|false $iDecimals = false)
		{
			$sInterval = '';

			if($sJsonCsv)
			{
				$a = self::toArray($sJsonCsv);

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

		public static function parseToDates(string $sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToDates($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function parseToDateTimes(string $sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToDateTimes($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function parseToEmails(string $sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToEmails($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function parseToFloats(string $sJsonCsv, int|false $iDecimals = false)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToFloats($aJsonCsv, $iDecimals);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function parseToIntegers(string $sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToIntegers($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function parseToPhones(string $sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToPhones($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function parseToTimes(string $sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToTimes($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function toString(string $sJsonCsv)
		{
			return clsArray::toJsonCsv(self::toArray($sJsonCsv), ',', true);
		}

		public static function toText(string $sJsonCsv, string $sSeperator = ', ', bool $bQuotes = false)
		{
			return clsArray::toCsvstring(self::toArray($sJsonCsv), $sSeperator, $bQuotes);
		}

		public static function unique(string $sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::unique($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}
    }
