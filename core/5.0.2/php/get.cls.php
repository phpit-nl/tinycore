<?php

	class clsGet
	{
		public static function endsWith(array|string $aKeys, string $sValue)
		{
			$xValue = clsArray::getText($_GET, $aKeys);
			return clsString::endsWith($xValue, $sValue);
		}

		public static function get(array|string $aKeys, bool $bTrim = true, bool $bInt = false)
		{
			$xValue = clsArray::get($_GET, $aKeys, $bTrim, $bInt);
			return clsString::toUnicode($xValue);
		}

		public static function getAbs(array|string $aKeys, int $iDefaultValue = 0)
		{
			$xValue = clsArray::getAbs($_GET, $aKeys, $iDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getArray(array|string $aKeys, array $aDefaultValue = [], bool $bRebuild = false)
		{
			$xValue = clsArray::getArray($_GET, $aKeys, $aDefaultValue);

			if($bRebuild && is_array($xValue))
			{
				$xValue = clsArray::rebuild($xValue);
			}

			return clsArray::toUnicode($xValue);
		}

		public static function getBool(array|string $aKeys, bool $bDefaultValue = false)
		{
			$xValue = clsArray::getBool($_GET, $aKeys, $bDefaultValue);
			return $xValue;
		}

		public static function getBoolean(array|string $aKeys, bool $bDefaultValue = false)
		{
			$xValue = clsArray::getBool($_GET, $aKeys, $bDefaultValue);
			return $xValue;
		}

		public static function getCamelCase(array|string $aKeys, string $sDefaultValue = '')
		{
			if($sValue = clsArray::getSlug($_GET, $aKeys, $sDefaultValue))
			{
				return clsString::toCamelCase($sValue);
			}

			return $sDefaultValue;
		}

		public static function getCode(array|string|int $aKeys, bool $bForceCase = true, string $sDefaultValue = '')
		{
			if($sValue = self::getText($aKeys, null))
			{
				return clsString::toCode($sValue, $bForceCase);
			}

			return $sDefaultValue;
		}

		public static function getCodes(array|string $aKeys, $xDefaultValue = [])
		{
			if($xValue = self::getText($aKeys, ''))
			{
				return clsString::getCodes($xValue);
			}

			return $xDefaultValue;
		}

		public static function getCsvstring(array|string $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getCsvstring($_GET, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getDate(array|string $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getDate($_GET, $aKeys, $sDefaultValue);
			return $xValue;
		}

		public static function getDateTime(array|string $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getDateTime($_GET, $aKeys, $sDefaultValue);
			return $xValue;
		}

		public static function getFirst(array|string $aKeys, $xDefaultValue = null)
		{
			$xValue = clsArray::getFirst($_GET, $aKeys, $xDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getFloat(array|string $aKeys, int $iDecimals = 6, float $fDefaultValue = 0.000)
		{
			$xValue = clsArray::getText($_GET, $aKeys, $fDefaultValue);

			if(is_string($xValue) && !is_empty($xValue))
			{
				return clsString::toFloat($xValue, $iDecimals);
			}

			return $fDefaultValue;
		}

		public static function getFloats(array|string $aKeys, array $aDefaultValue = [])
		{
			$xValue = clsArray::getArray($_GET, $aKeys, $aDefaultValue);

			$a = [];

			foreach($xValue as $v)
			{
				if(is_strnum($v) && clsSyntax::isFloat($v))
				{
					$a[] = clsString::toFloat($v, 8);
				}
			}

			return $a;
		}

		public static function getId(array|string $aKeys, int $iDefaultValue = 0)
		{
			if($iId = self::getInt($aKeys, $iDefaultValue))
			{
				if($iId > 0)
				{
					return $iId;
				}
			}

			return null;
		}

		public static function getIds(array|string $aKeys, array $aDefaultValues = [])
		{
			$aResults = [];

			if($aIds = self::getIntegers($aKeys, $aDefaultValues))
			{
				foreach($aIds as $iId)
				{
					if($iId > 0)
					{
						$aResults[] = $iId;
					}
				}
			}

			return $aResults;
		}

		public static function getInt(array|string $aKeys, ?int $iDefaultValue = 0)
		{
			return clsArray::getInt($_GET, $aKeys, $iDefaultValue);
		}

		public static function getInteger(array|string $aKeys, int $iDefaultValue = 0)
		{
			return clsArray::getInteger($_GET, $aKeys, $iDefaultValue);
		}

		public static function getIntegers(array|string $aKeys, array $aDefaultValues = [])
		{
			$xValue = clsArray::getArray($_GET, $aKeys, $aDefaultValues);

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

		public static function getKeywords(array|string $aKeys, int $iMinKeywordLength = 2, bool $bStrict = false)
		{
			if($sKeywords = clsArray::getText($_GET, $aKeys, null))
			{
				return clsString::getKeywords($sKeywords, $iMinKeywordLength, $bStrict);
			}

			return [];
		}

		public static function getLast(array|string $aKeys, $xDefaultValue = null)
		{
			$xValue = clsArray::getLast($_GET, $aKeys, $xDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getLowercase(array|string $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getLowercase($_GET, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getOption(array|string $aKeys, array $aOptions, $xDefaultValue = null)
		{
			$xValue = clsArray::getText($_GET, $aKeys);

			if($xValue !== '')
			{
				foreach($aOptions as $aOption)
				{
					if(is_array($aOption) && array_key_exists('value', $aOption))
					{
						if($aOption['value'] == $xValue)
						{
							return $aOption;
						}
					}
					elseif(is_string($aOption))
					{
						if($aOption == $xValue)
						{
							return $aOption;
						}
					}
					elseif(is_numeric($aOption))
					{
						if($aOption == $xValue)
						{
							return $aOption;
						}
					}
				}
			}

			return $xDefaultValue;
		}

		public static function getResource(array|string $aKeys, string $sResourceClass)
		{
			return $sResourceClass::getResourceById(static::getId($aKeys));
		}

		public static function getResources(array|string $aKeys, string $sResourceClass, bool $bAutoIndex = false)
		{
			return $sResourceClass::getResourcesByIds(static::getIds($aKeys), [], $bAutoIndex);
		}

		public static function getSlug(array|string $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getSlug($_GET, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getText(array|string $aKeys, ?string $sDefaultValue = '')
		{
			$xValue = clsArray::getText($_GET, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getTime(array|string $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getTime($_GET, $aKeys, $sDefaultValue);
			return $xValue;
		}

		public static function getUppercase(array|string|int $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getUppercase($_GET, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function isEmpty(array|string $aKeys)
		{
			$xValue = clsArray::isEmpty($_GET, $aKeys);
			return $xValue;
		}

		public static function isEqual(array|string $aKeys, string $sValue)
		{
			$xValue = clsArray::getText($_GET, $aKeys);
			return (strcasecmp($xValue, $sValue) === 0);
		}

		public static function isNull(array|string $aKeys)
		{
			$xValue = clsArray::isNull($_GET, $aKeys);
			return $xValue;
		}

		public static function patch()
		{
			$sRequestUrl = $_SERVER['REQUEST_URI'];

			if($iOffset = strpos($sRequestUrl, '?'))
			{
				$aQueryString = [];
				$sQueryString = substr($sRequestUrl, $iOffset + 1);

				parse_str($sQueryString, $aQueryString);

				if(is_array($aQueryString) && sizeof($aQueryString))
				{
					$_GET = array_merge($_GET, $aQueryString);
				}
			}
		}

		public static function startsWith(array|string $aKeys, string $sValue)
		{
			$xValue = clsArray::getText($_GET, $aKeys);
			return clsString::startsWith($xValue, $sValue);
		}
	}
