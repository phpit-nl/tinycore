<?php

	class clsGet
	{
		public static function endsWith($aKeys, $sValue)
		{
			$xValue = clsArray::getText($_GET, $aKeys);
			return clsString::endsWith($xValue, $sValue);
		}

		public static function get($aKeys, $bTrim = true, $bInt = false)
		{
			$xValue = clsArray::get($_GET, $aKeys, $bTrim, $bInt);
			return clsString::toUnicode($xValue);
		}

		public static function getAbs($aKeys, $iDefaultValue = 0)
		{
			$xValue = clsArray::getAbs($_GET, $aKeys, $iDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getArray($aKeys, $aDefaultValue = [], $bRebuild = false)
		{
			$xValue = clsArray::getArray($_GET, $aKeys, $aDefaultValue);

			if($bRebuild && is_array($xValue))
			{
				$xValue = clsArray::rebuild($xValue);
			}

			return clsArray::toUnicode($xValue);
		}

		public static function getBool($aKeys, $bDefaultValue = false)
		{
			$xValue = clsArray::getBool($_GET, $aKeys, $bDefaultValue);
			return $xValue;
		}

		public static function getBoolean($aKeys, $bDefaultValue = false)
		{
			$xValue = clsArray::getBool($_GET, $aKeys, $bDefaultValue);
			return $xValue;
		}

		public static function getCamelCase($aKeys, $sDefaultValue = '')
		{
			if($sValue = clsArray::getSlug($_GET, $aKeys, $sDefaultValue))
			{
				return clsString::toCamelCase($sValue);
			}

			return $sDefaultValue;
		}

		public static function getCode($aKeys, $bForceCase = true, $sDefaultValue = '')
		{
			if($sValue = self::getText($aKeys, null))
			{
				return clsString::toCode($sValue, $bForceCase);
			}

			return $sDefaultValue;
		}

		public static function getCodes($aKeys, $xDefaultValue = [])
		{
			if($xValue = self::getText($aKeys, ''))
			{
				return clsString::getCodes($xValue);
			}

			return $xDefaultValue;
		}

		public static function getCsvstring($aKeys, $sDefaultValue = '')
		{
			$xValue = clsArray::getCsvstring($_GET, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getDate($aKeys, $sDefaultValue = '')
		{
			$xValue = clsArray::getDate($_GET, $aKeys, $sDefaultValue);
			return $xValue;
		}

		public static function getDateTime($aKeys, $sDefaultValue = '')
		{
			$xValue = clsArray::getDateTime($_GET, $aKeys, $sDefaultValue);
			return $xValue;
		}

		public static function getFirst($aKeys, $xDefaultValue = null)
		{
			$xValue = clsArray::getFirst($_GET, $aKeys, $xDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getFloat($aKeys, $iDecimals = 6, $fDefaultValue = 0.000)
		{
			$xValue = clsArray::getText($_GET, $aKeys, $fDefaultValue);

			if(is_string($xValue) && !is_empty($xValue))
			{
				return clsString::toFloat($xValue, $iDecimals);
			}

			return $fDefaultValue;
		}

		public static function getFloats($aKeys, $aDefaultValue = [])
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

		public static function getId($aKeys, $iDefaultValue = 0)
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

		public static function getIds($aKeys, $aDefaultValues = [])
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

		public static function getInt($aKeys, $iDefaultValue = 0)
		{
			return clsArray::getInt($_GET, $aKeys, $iDefaultValue);
		}

		public static function getInteger($aKeys, $iDefaultValue = 0)
		{
			return clsArray::getInteger($_GET, $aKeys, $iDefaultValue);
		}

		public static function getIntegers($aKeys, $aDefaultValues = [])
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

		public static function getKeywords($aKeys, $iMinKeywordLength = 2, $bStrict = false)
		{
			if($sKeywords = clsArray::getText($_GET, $aKeys, null))
			{
				return clsString::getKeywords($sKeywords, $iMinKeywordLength, $bStrict);
			}

			return [];
		}

		public static function getLast($aKeys, $xDefaultValue = null)
		{
			$xValue = clsArray::getLast($_GET, $aKeys, $xDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getLowercase($aKeys, $sDefaultValue = '')
		{
			$xValue = clsArray::getLowercase($_GET, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getOption($aKeys, $aOptions, $xDefaultValue = null)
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

		public static function getResource($aKeys, $sResourceClass)
		{
			return $sResourceClass::getResourceById(static::getId($aKeys));
		}

		public static function getResources($aKeys, $sResourceClass, $bAutoIndex = false)
		{
			return $sResourceClass::getResourcesByIds(static::getIds($aKeys), [], $bAutoIndex);
		}

		public static function getSlug($aKeys, $sDefaultValue = '')
		{
			$xValue = clsArray::getSlug($_GET, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getText($aKeys, $sDefaultValue = '')
		{
			$xValue = clsArray::getText($_GET, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getTime($aKeys, $sDefaultValue = '')
		{
			$xValue = clsArray::getTime($_GET, $aKeys, $sDefaultValue);
			return $xValue;
		}

		public static function getUppercase($aKeys, $sDefaultValue = '')
		{
			$xValue = clsArray::getUppercase($_GET, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function isEmpty($aKeys)
		{
			$xValue = clsArray::isEmpty($_GET, $aKeys);
			return $xValue;
		}

		public static function isEqual($aKeys, $sValue)
		{
			$xValue = clsArray::getText($_GET, $aKeys);
			return (strcasecmp($xValue, $sValue) === 0);
		}

		public static function isNull($aKeys)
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

		public static function startsWith($aKeys, $sValue)
		{
			$xValue = clsArray::getText($_GET, $aKeys);
			return clsString::startsWith($xValue, $sValue);
		}
	}
