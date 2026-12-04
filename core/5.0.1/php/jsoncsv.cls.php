<?php

	class clsJsonCsv
	{
		public static function add($sJsonCsv, $sValue, $bUnique = false, $bSort = false, $bCleanup = false)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::add($aJsonCsv, $sValue, $bUnique, $bSort);

			if($bCleanup)
			{
				$aJsonCsv = clsArray::remove($aJsonCsv, '');
			}

			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function addIndex($sJsonCsv, $sValue, $iIndex = false)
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

		public static function cleanup($sJsonCsv, $aCleanupValues = array(''))
		{
			return self::remove($sJsonCsv, $aCleanupValues, false);
		}

		public static function find($sJsonCsv, $sValue)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			return clsArray::find($aJsonCsv, $sValue);
		}

		public static function countEmptyValues($sJsonCsv, $aEmptyValues = array(''))
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			return clsArray::countEmptyValues($aJsonCsv, $aEmptyValues);
		}

		public static function countNonEmptyValues($sJsonCsv, $aEmptyValues = array(''))
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			return clsArray::countNonEmptyValues($aJsonCsv, $aEmptyValues);
		}

		public static function getFirst($sJsonCsv, $iCount = 1)
		{
			return clsArray::getFirst(self::toArray($sJsonCsv), $iCount);
		}

		public static function getLast($sJsonCsv, $iCount = 1)
		{
			return clsArray::getLast(self::toArray($sJsonCsv), $iCount);
		}

		public static function hasEmptyValues($sJsonCsv, $aEmptyValues = array(''))
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			return clsArray::hasEmptyValues($aJsonCsv, $aEmptyValues);
		}

		public static function hasNonEmptyValues($sJsonCsv, $aEmptyValues = array(''))
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			return clsArray::hasNonEmptyValues($aJsonCsv, $aEmptyValues);
		}

		public static function optimize($sJsonCsv)
		{
			return clsArray::toJsonCsv(self::toArray($sJsonCsv));
		}

		public static function preserve($sJsonCsv, $aValues = [], $bPreserveKeys = false)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::preserve($aJsonCsv, $aValues, $bPreserveKeys);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function remove($sJsonCsv, $aValues = [], $bPreserveKeys = false)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::remove($aJsonCsv, $aValues, $bPreserveKeys);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function sortAsc($sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);

			if(sizeof($aJsonCsv) > 1)
			{
				sort($aJsonCsv);
			}

			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function sortDesc($sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);

			if(sizeof($aJsonCsv) > 1)
			{
				sort($aJsonCsv);
				$aJsonCsv = array_reverse($aJsonCsv);
			}

			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function toArray($sData)
		{
			return clsJson::toArray($sData) ?: [];
		}

		public static function toInterval($sJsonCsv, $aIntervals = [], $iDecimals = false)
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

		public static function parseToDates($sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToDates($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function parseToDateTimes($sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToDateTimes($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function parseToEmails($sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToEmails($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function parseToFloats($sJsonCsv, $iDecimals = false)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToFloats($aJsonCsv, $iDecimals);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function parseToIntegers($sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToIntegers($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function parseToPhones($sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToPhones($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function parseToTimes($sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::parseToTimes($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}

		public static function toString($sJsonCsv)
		{
			return clsArray::toJsonCsv(self::toArray($sJsonCsv), ',', true);
		}

		public static function toText($sJsonCsv, $sSeperator = ', ', $bQuotes = false)
		{
			return clsArray::toCsvstring(self::toArray($sJsonCsv), $sSeperator, $bQuotes);
		}

		public static function unique($sJsonCsv)
		{
			$aJsonCsv = self::toArray($sJsonCsv);
			$aJsonCsv = clsArray::unique($aJsonCsv);
			return clsArray::toJsonCsv($aJsonCsv);
		}
    }
