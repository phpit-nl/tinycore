<?php

	class clsSyntax
	{
		public static function getRegex(?string $sType)
		{
			$aPostalCodes = ['EU' => '([0-9]{4,})', 'NL' => '([0-9]{4,4}[ ]?[a-zA-Z]{2,2})', 'UK' => '([a-zA-Z][a-zA-Z0-9 ]{4,12})'];
			$aDocumentExtensions = explode('|', FILE_EXTENSIONS_DOCUMENT);
			$aFileExtensions = explode('|', FILE_EXTENSIONS_DOCUMENT . '|' . FILE_EXTENSIONS_FILE . '|' . FILE_EXTENSIONS_IMAGE);
			$aImageExtensions = explode('|', FILE_EXTENSIONS_IMAGE);

			$aLinkTypes = [
				'mailto' => 'mailto:(([a-zA-Z0-9\.\-]+)@([a-zA-Z0-9\.\-]+)[\.][a-zA-z]{1,16})',
				'callto' => 'callto:([+]?[a-zA-Z0-9_\-]{6,})',
				'javascript' => 'javascript:(.*)',
				'tel' => 'tel:((([+]?[0-9]{1,3})|([0-9]{4,4})|([0]))([0-9]{9,9}))',
				'url' => '(https?://)([a-zA-Z0-9\.\-]+([:][0-9]{2,6})?)([/?#](.*))?',
			];

			$aRegex = [
				'absfloat' => '^([0-9]{1,8}([\.,][0-9]{1,8})?)$',
				'absint' => '^([0-9]{1,8})$',
				'absinteger' => '^([0-9]{1,8})$',
				'alpha' => '^([a-zA-Z]+)$',
				'alphanum' => '^([a-zA-Z0-9]+)$',
				'alphanumeric' => '^([a-zA-Z0-9]+)$',
				'bool' => '^([01])$',
				'boolean' => '^([01])$',
				'coc' => '^([a-zA-Z0-9\-\.]{8,20})$',
				'code' => '^([a-zA-Z0-9_\-\.]{1,30})$',
				'color' => '^([#][0-9a-fA-F]{6,6})$',
				'country' => '^([a-zA-z]{2,2})$',
				'date' => '^(([0-9]{1,2}[/\-\.][0-9]{1,2}[/\-\.][0-9]{4,4})|([0-9]{4,4}[/\-\.][0-9]{1,2}[/\-\.][0-9]{1,2}))$',
				'date.dmy' => '^([0-9]{1,2}[/\-\.][0-9]{1,2}[/\-\.][0-9]{4,4})$',
				'date.ymd' => '^([0-9]{4,4}[/\-\.][0-9]{1,2}[/\-\.][0-9]{1,2})$',
				'document' => '((.*)((\.' . implode(')|(\.', $aDocumentExtensions) . ')))$',
				'domain' => '^((localhost)|([a-zA-Z0-9\-]+)([\.][a-zA-Z0-9]+))$', // domain.tld
				'domain.port' => '^(((localhost)|([a-zA-Z0-9\-]+)([\.][a-zA-Z0-9]+))([:][0-9]+)?)$', // domain.tld:433 (port optional)
				'domain:port' => '^(((localhost)|([a-zA-Z0-9\-]+)([\.][a-zA-Z0-9]+))[:][0-9]+)$', // domain.tld:433 (port required)
				'email' => '^(([a-zA-Z0-9\.\-_~]{1,40})@([a-zA-Z0-9\.\-]{1,40})[\.][a-zA-z]{1,16})$',
				'file' => '((.*)((\.' . implode(')|(\.', $aFileExtensions) . ')))$',
				'float' => '^([-]{0,1}[0-9]{1,8}([\.,][0-9]{1,8})?)$',
				'hash' => '^(([0-9a-fA-F]{32,32})|([0-9a-fA-F]{40,40})|([0-9a-fA-F]{64,64})|([0-9a-fA-F]{128,128}))$',
				'hostname' => '^(((localhost)|([a-zA-Z0-9\.\-]+[\.][a-zA-Z0-9]+))$', // sub.domain.tld
				'hostname.port' => '^(((localhost)|([a-zA-Z0-9\-\.]+)([\.][a-zA-Z0-9]+))([:][0-9]+)?)$', // sub.domain.tld:433 (port optional)
				'hostname:port' => '^(((localhost)|([a-zA-Z0-9\-\.]+)([\.][a-zA-Z0-9]+))[:][0-9]+)$', // sub.domain.tld:433 (port required)
				'html' => '',
				'iban' => '^(([a-zA-Z]{2,2})([0-9]{2,2})([a-zA-Z]{4,4})([0-9]{10,22}))$',
				'id' => '^([0-9]{0,12})$',
				'image' => '((.*)((\.' . implode(')|(\.', $aImageExtensions) . ')))$',
				'int' => '^([-]{0,1}[0-9]{0,12})$',
				'integer' => '^([-]{0,1}[0-9]{0,12})$',
				'ip' => '^(([0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3})|(([:]?[:]?[0-9a-fA-F]{1,4}){1,8}))$',
				'ip4' => '^(([0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}))$',
				'ip6' => '^(([:]?[:]?[0-9a-fA-F]{1,4}){1,8})$',
				'json' => '^([\{\[](.*)[\}\]])$',
				'link' => '^((' . implode(')|(', $aLinkTypes) . '))$',
				'name' => '^([a-zA-Z0-9, \-\.]{2,})$',
				'numeric' => '^([0-9]+)$',
				'password' => '^([^\s\t\r\n]{4,30})$',
				'password4' => '^([^\s\t\r\n]{4,30})$',
				'password6' => '^([^\s\t\r\n]{6,30})$',
				'password8' => '^([^\s\t\r\n]{8,30})$',
				'password12' => '^([^\s\t\r\n]{12,30})$',
				'percentage' => '^([0-9]{1,8}([\.,][0,9]{1,8})?[%]?)$',
				'phone' => '^(([+]?[1-9]{1})?([0-9\-]{6,15}))$',
				'pixel' => '^([0-9]{1,}(px)?)$',
				'postalcode' => '^(' . implode('|', $aPostalCodes) . ')$',
				'postalcode.eu' => '^(' . $aPostalCodes['EU'] . ')$',
				'postalcode.nl' => '^(' . $aPostalCodes['NL'] . ')$',
				'postalcode.uk' => '^(' . $aPostalCodes['UK'] . ')$',
				'ratio' => '^([0-9]{1,}[:x][0-9]{1,})$',
				'serial' => '^([a-zA-Z0-9\-\.]{6,30})$',
				'size' => '^((auto)|(calc\(.*\))|([-]{0,1}[0-9]{1,8}([\.,]{0,1}[0-9]{1,8})?)|([-]{0,1}[0-9]{1,8}px)|([-]{0,1}[0-9]{1,8}([\.,]{0,1}[0-9]{1,8})?%))$',
				'slug' => '^([a-zA-Z0-9][a-zA-Z0-9\-]{1,100})$',
				'text' => '',
				'time' => '^([0-9]{1,2}[:\.][0-9]{2,2}([:\.][0-9]{2,2})?)$', // Seconds optional
				'time.hi' => '^([0-9]{1,2}[:\.][0-9]{2,2})$', // Seconds forbidden
				'time.his' => '^([0-9]{1,2}[:\.][0-9]{2,2}[:\.][0-9]{2,2})$', // Seconds required
				'timestamp' => '^([0-9]{1,10})$',
				'ubb' => '',
				'unit' => '^([A-Z_]{3,12}[:][a-z0-9]+)$',
				'url' => '^(' . $aLinkTypes['url'] . ')$',
				'vat' => '^([a-zA-Z0-9\-\.]{8,20})$',
				'video' => '^(' . $aLinkTypes['url'] . ')$',
				'youtube' => '^((https?://)(((www\.)?youtube\.com)|((www\.)?youtu\.be))[/](.*))$',
				'#OPTION#' => '#OPTION#',
				'#UNIT#' => '#UNIT#',
			];

			if($sType === null)
			{
				return $aRegex;
			}

			$sType = strtolower($sType);

			if(array_key_exists($sType, $aRegex))
			{
				return $aRegex[$sType];
			}

			clsDebug::quit('No regular expression for: ' . $sType, __FILE__, __LINE__);
			return null;
		}

		public static function hasChars(string $sValue, mixed $aChars = [])
		{
			if(!is_array($aChars))
			{
				$aChars = clsString::splitToChars(strval($aChars));
			}

			foreach($aChars as $sChar)
			{
				if(clsString::getOffset($sValue, $sChar) !== false)
				{
					return true;
				}
			}

			return false;
		}

		// 0123, 0123.4567
		public static function hasLeadingZero(mixed $sValue)
		{
			if(is_string($sValue) && (strlen($sValue) > 1) && (substr($sValue, 0, 1) === '0') && clsSyntax::isInt(substr($sValue, 1, 1)))
			{
				return true;
			}

			return false;
		}

		public static function hasPipes(string $sValue)
		{
			return self::hasChars($sValue, array('|'));
		}

		public static function hasQuotes(string $sValue, array $aQuotes = array('"', '\'', '`'))
		{
			return self::hasChars($sValue, $aQuotes);
		}

		public static function hasSlashes(string $sValue, array $aSlashes = array('/', '\\'))
		{
			return self::hasChars($sValue, $aSlashes);
		}

		// Validate archive (valid file extention)
		public static function isArchiveFile($xValue)
		{
			return self::isFile($xValue, FILE_EXTENSIONS_ARCHIVE);
		}

		// Validate UTF-8
		public static function isAscii($xValue)
		{
			if(is_string($xValue))
			{
				$sEncoding = mb_detect_encoding($xValue, STRING_ENCODINGS_CSV);

				if(!in_array($sEncoding, array('ASCII')))
				{
					return false;
				}
			}
			elseif(is_array($xValue))
			{
				foreach($xValue as $k => $v)
				{
					if(!self::isAscii($v))
					{
						return false;
					}
				}
			}
			elseif(is_null($xValue) || is_bool($xValue) || is_int($xValue) || is_float($xValue))
			{
				return true;
			}
			else
			{
				// Objects and resources are treated as invalid
				return false;
			}

			return true;
		}

		// Validate audio (valid file extention)
		public static function isAudioFile($xValue)
		{
			return self::isFile($xValue, FILE_EXTENSIONS_AUDIO);
		}

		// Is string a code/serial (0-9, a-z, A-Z, -, _)
		public static function isCode($xValue)
		{
			if((is_string($xValue) || is_numeric($xValue)) && (strcmp($xValue, '') !== 0))
			{
				$sRegex = '/^([0-9a-zA-Z\-_]+)$/';
				if(preg_match($sRegex, $xValue))
				{
					return true;
				}
			}

			return false;
		}

		// Is string a valid COC Number
		public static function isCoc($xValue)
		{
			$xValue = clsString::toUppercase($xValue); // Uppercase
			$xValue = clsString::replace('.', '', $xValue); // Remove dots
			$xValue = clsString::replace(' ', '', $xValue); // Remove spaces

			if(preg_match('/[A-Z0-9]{7,30}/i', $xValue))
			{
				return true;
			}

			return false;
		}

		// Is string a hex color code (#FFFFFF)
		public static function isColor($xValue)
		{
			if(is_string($xValue) && (strcmp($xValue, '') !== 0))
			{
				$sRegex = '/^[#]{1,1}([0-9a-fA-F]){6,6}$/';
				if(preg_match($sRegex, $xValue))
				{
					return true;
				}
			}

			return false;
		}

		// Is valid country code
		public static function isCountryCode($xValue)
		{
			$aCountryCodes = array('AD', 'AE', 'AF', 'AG', 'AI', 'AL', 'AM', 'AO', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AW', 'AX', 'AZ', 'BA', 'BB', 'BD', 'BE', 'BF', 'BG', 'BH', 'BI', 'BJ', 'BL', 'BM', 'BN', 'BO', 'BQ', 'BR', 'BS', 'BT', 'BV', 'BW', 'BY', 'BZ', 'CA', 'CC', 'CD', 'CF', 'CG', 'CH', 'CI', 'CK', 'CL', 'CM', 'CN', 'CO', 'CR', 'CU', 'CV', 'CW', 'CX', 'CY', 'CZ', 'DE', 'DJ', 'DK', 'DM', 'DO', 'DZ', 'EC', 'EE', 'EG', 'EH', 'ER', 'ES', 'ET', 'FI', 'FJ', 'FK', 'FM', 'FO', 'FR', 'GA', 'GB', 'GD', 'GE', 'GF', 'GG', 'GH', 'GI', 'GL', 'GM', 'GN', 'GP', 'GQ', 'GR', 'GS', 'GT', 'GU', 'GW', 'GY', 'HK', 'HM', 'HN', 'HR', 'HT', 'HU', 'ID', 'IE', 'IL', 'IM', 'IN', 'IO', 'IQ', 'IR', 'IS', 'IT', 'JE', 'JM', 'JO', 'JP', 'KE', 'KG', 'KH', 'KI', 'KM', 'KN', 'KP', 'KR', 'KW', 'KY', 'KZ', 'LA', 'LB', 'LC', 'LI', 'LK', 'LR', 'LS', 'LT', 'LU', 'LV', 'LY', 'MA', 'MC', 'MD', 'ME', 'MF', 'MG', 'MH', 'MK', 'ML', 'MM', 'MN', 'MO', 'MP', 'MQ', 'MR', 'MS', 'MT', 'MU', 'MV', 'MW', 'MX', 'MY', 'MZ', 'NA', 'NC', 'NE', 'NF', 'NG', 'NI', 'NL', 'NO', 'NP', 'NR', 'NU', 'NZ', 'OM', 'PA', 'PE', 'PF', 'PG', 'PH', 'PK', 'PL', 'PM', 'PN', 'PR', 'PS', 'PT', 'PW', 'PY', 'QA', 'RE', 'RO', 'RS', 'RU', 'RW', 'SA', 'SB', 'SC', 'SD', 'SE', 'SG', 'SH', 'SI', 'SJ', 'SK', 'SL', 'SM', 'SN', 'SO', 'SR', 'SS', 'ST', 'SV', 'SX', 'SY', 'SZ', 'TC', 'TD', 'TF', 'TG', 'TH', 'TJ', 'TK', 'TL', 'TM', 'TN', 'TO', 'TR', 'TT', 'TV', 'TW', 'TZ', 'UA', 'UG', 'UM', 'US', 'UY', 'UZ', 'VA', 'VC', 'VE', 'VG', 'VI', 'VN', 'VU', 'WF', 'WS', 'YE', 'YT', 'ZA', 'ZM', 'ZW');
			return in_array($xValue, $aCountryCodes);
		}

		// Validate CSS
		public static function isCssCode($xValue)
		{
			return is_string($xValue);
		}

		// Validate CSS (valid file extention)
		public static function isCssFile($xValue)
		{
			return self::isFile($xValue, array('css'));
		}

		// Is string a CSV formatted string
		public static function isCsv($xValue)
		{
			// See if value starts with "
			return (strcmp(clsString::getSubstring($xValue, 0, 1), '"') === 0);
		}

		// Is string a CSV formatted string
		public static function isCsvstring($xValue)
		{
			// See if value starts with ", and NO \n present
			if((strcmp(clsString::getSubstring($xValue, 0, 1), '"') === 0))
			{
				if(clsString::getOffset($xValue, "\n") === false)
				{
					return true;
				}
				else
				{
					$aData = explode('"', $xValue);

					foreach($aData as $k => $v)
					{
						if($k % 2)
						{
							// Quoted string
						}
						elseif(clsString::getOffset($v, "\n") !== false)
						{
							// Found \n in unquoted string - Value is CSV data, but no CSVString
							return false;
						}
					}
				}

				return true;
			}

			return false;
		}

		// Is valid country code
		public static function isCurrencyCode($xValue)
		{
			$aCurrencyCodes = array('AFA', 'ALL', 'DZD', 'AOR', 'ARS', 'AMD', 'AWG', 'AUD', 'AZN', 'BSD', 'BHD', 'BDT', 'BBD', 'BYN', 'BZD', 'BMD', 'BTN', 'BOB', 'BWP', 'BRL', 'GBP', 'BND', 'BGN', 'BIF', 'KHR', 'CAD', 'CVE', 'KYD', 'XOF', 'XAF', 'XPF', 'CLP', 'CNY', 'COP', 'KMF', 'CDF', 'CRC', 'HRK', 'CUP', 'CZK', 'DKK', 'DJF', 'DOP', 'XCD', 'EGP', 'SVC', 'ERN', 'EEK', 'ETB', 'EUR', 'FKP', 'FJD', 'GMD', 'GEL', 'GHS', 'GIP', 'XAU', 'XFO', 'GTQ', 'GNF', 'GYD', 'HTG', 'HNL', 'HKD', 'HUF', 'ISK', 'XDR', 'INR', 'IDR', 'IRR', 'IQD', 'ILS', 'JMD', 'JPY', 'JOD', 'KZT', 'KES', 'KWD', 'KGS', 'LAK', 'LVL', 'LBP', 'LSL', 'LRD', 'LYD', 'LTL', 'MOP', 'MKD', 'MGA', 'MWK', 'MYR', 'MVR', 'MRO', 'MUR', 'MXN', 'MDL', 'MNT', 'MAD', 'MZN', 'MMK', 'NAD', 'NPR', 'ANG', 'NZD', 'NIO', 'NGN', 'KPW', 'NOK', 'OMR', 'PKR', 'XPD', 'PAB', 'PGK', 'PYG', 'PEN', 'PHP', 'XPT', 'PLN', 'QAR', 'RON', 'RUB', 'RWF', 'SHP', 'WST', 'STD', 'SAR', 'RSD', 'SCR', 'SLL', 'XAG', 'SGD', 'SBD', 'SOS', 'ZAR', 'KRW', 'LKR', 'SDG', 'SRD', 'SZL', 'SEK', 'CHF', 'SYP', 'TWD', 'TJS', 'TZS', 'THB', 'TOP', 'TTD', 'TND', 'TRY', 'TMT', 'AED', 'UGX', 'XFU', 'UAH', 'UYU', 'USD', 'UZS', 'VUV', 'VEF', 'VND', 'YER', 'ZMK', 'ZWL');
			return in_array($xValue, $aCurrencyCodes);
		}

		// Is string a valid date dd-mm-yyyy, yyyy-mm-dd, yyyymmdd
		public static function isDate($xValue)
		{
			if(!empty($xValue))
			{
				if(is_string($xValue) || is_int($xValue))
				{
					$sString = clsString::replace('/', '-', trim($xValue));
					$sString = clsString::replace('.', '-', trim($xValue));
					$aMatches = [];

					$iYear = 0;
					$iMonth = 0;
					$iDay = 0;

					if(preg_match('/^(([0-9]{4,4})[^0-9]([0-9]{1,2})[^0-9]([0-9]{1,2}))$/', $sString, $aMatches)) // Y-m-d
					{
						$iYear = $aMatches[2];
						$iMonth = $aMatches[3];
						$iDay = $aMatches[4];
					}
					elseif(preg_match('/^(([0-9]{1,2})[^0-9]([0-9]{1,2})[^0-9]([0-9]{4,4}))$/', $sString, $aMatches)) // d-m-Y
					{
						$iDay = $aMatches[2];
						$iMonth = $aMatches[3];
						$iYear = $aMatches[4];
					}
					elseif(preg_match('/^([0-9]{8,8})$/', $sString, $aMatches)) // yyyymmdd
					{
						$iYear = clsString::getSubstring($sString, 0, 4);
						$iMonth = clsString::getSubstring($sString, 4, 2);
						$iDay = clsString::getSubstring($sString, 6, 2);
					}

					if(($iMonth > 0) && ($iMonth < 13))
					{
						$iDaysInMonth = clsInt::daysInMonth($iMonth, $iYear);

						if(($iDay > 0) && ($iDay <= $iDaysInMonth))
						{
							return true;
						}
					}
				}
			}

			return false;
		}


		// Is string a valid datetime (dd-mm-yyyy, uu:mm:ss)
		public static function isDateTime($xValue)
		{
			if(!empty($xValue))
			{
				if(is_string($xValue) || is_int($xValue))
				{
					$sString = clsString::replace('/', '-', trim($xValue));
					$aMatches = [];

					$sDate = false;
					$sTime = false;

					if(preg_match('/^([0-9]{4,4}[-][0-9]{1,2}[-][0-9]{1,2})([^0-9]{1,2})([0-9]{1,2}[:][0-9]{1,2}[:][0-9]{1,2})$/', $sString, $aMatches)) // Y-m-d??H:i:s
					{
						$sDate = $aMatches[1];
						$sTime = $aMatches[3];
					}
					elseif(preg_match('/^([0-9]{4,4}[-][0-9]{1,2}[-][0-9]{1,2})([^0-9]{1,2})([0-9]{1,2}[:][0-9]{1,2})$/', $sString, $aMatches)) // Y-m-d??H:i
					{
						$sDate = $aMatches[1];
						$sTime = $aMatches[3];
					}
					elseif(preg_match('/^([0-9]{1,2}[-][0-9]{1,2}[-][0-9]{4,4})([^0-9]{1,2})([0-9]{1,2}[:][0-9]{1,2}[:][0-9]{1,2})$/', $sString, $aMatches)) // d-m-Y??H:i:s
					{
						$sDate = $aMatches[1];
						$sTime = $aMatches[3];
					}
					elseif(preg_match('/^([0-9]{1,2}[-][0-9]{1,2}[-][0-9]{4,4})([^0-9]{1,2})([0-9]{1,2}[:][0-9]{1,2})$/', $sString, $aMatches)) // d-m-Y??H:i
					{
						$sDate = $aMatches[1];
						$sTime = $aMatches[3];
					}
					elseif(preg_match('/^([0-9]{8,8})([^0-9]{0,2})([0-9]{4,6})$/', $sString, $aMatches)) // yyyymmdd??hhiiss
					{
						$sDate = $aMatches[1];
						$sTime = $aMatches[3];
					}

					if($sDate && $sTime)
					{
						if(self::isDate($sDate) && self::isTime($sTime))
						{
							return true;
						}
					}
				}
			}

			return false;
		}

		public static function isDecimal($xValue, bool $bStrict = false)
		{
			return self::isFloat($xValue, $bStrict);
		}

		// Validate document (valid file extention)
		public static function isDocumentFile($xValue)
		{
			/*
				Allowed document extentions:
				- doc (word document)
				- pdf (pdf document)
				- ppt (powerpoint document)
				- rtf (rich text format document)
				- txt (plain text document)
				- xls (excel document)
			*/

			return self::isFile($xValue, FILE_EXTENSIONS_DOCUMENT);
		}

		// Validate emailaddress
		public static function isEmail($xValue)
		{
			if(is_string($xValue) && (strcmp($xValue, '') !== 0))
			{
				$sRegex = '/^([a-z0-9\-_\.]+)@([a-z0-9\-_\.]+)\.[a-z]{2,12}$/i';
				if(preg_match($sRegex, $xValue))
				{
					// Todo: Check MX record?
					return true;
				}
			}

			return false;
		}

		// Is variable NULL, '', FALSE or an empty array
		public static function isEmpty($xValue, bool $bTreatFalseAsEmpty = false, bool $bTreatEmptyArrayAsEmpty = true)
		{
			if(is_null($xValue))
			{
				return true;
			}
			elseif(is_string($xValue) && (clsString::getLength($xValue) == 0))
			{
				return true;
			}
			elseif($bTreatEmptyArrayAsEmpty && is_array($xValue) && (sizeof($xValue) < 1))
			{
				return true;
			}
			elseif($bTreatFalseAsEmpty && is_bool($xValue) && ($xValue == false))
			{
				return true;
			}

			return false;
		}

		// Is string encrypted
		public static function isEncrypted($xValue)
		{
			if($xValue && is_string($xValue) && (strlen($xValue) > 30))
			{
				if($sData = base64_decode($xValue))
				{
					if($aData = json_decode($sData, true) ?: [])
					{
						return (is_array($aData) && !empty($aData['bytes']) && !empty($aData['method']) && !empty($aData['tag']) && !empty($aData['value']));
					}
				}
			}

			return false;
		}

		// Validate false
		public static function isFalse($xValue, bool $bStrict = false)
		{
			if($bStrict)
			{
				return (is_bool($xValue) && ($xValue === false));
			}

			return ($xValue == false);
		}

		// Is string a valid file name (valid file extention)
		public static function isFile($xValue, array|false $aExtentions = false, bool $bPathValidation = false)
		{
			if($aExtentions === false)
			{
				$aExtentions = FILE_EXTENSIONS_UPLOAD;
			}

			if(!is_array($aExtentions))
			{
				$aExtentions = explode('|', $aExtentions);
			}

			if(is_string($xValue) && (strcmp($xValue, '') !== 0))
			{
				if(clsString::getOffset($xValue, LF) !== false)
				{
					return false;
				}
				elseif(clsString::getOffset($xValue, CR) !== false)
				{
					return false;
				}
				elseif(clsString::getLength($xValue) > 250)
				{
					return false;
				}
				elseif($bPathValidation && !is_file($xValue))
				{
					return false;
				}

				$a = explode('.', $xValue);

				if(sizeof($a) > 1) // ([filename].[ext])
				{
					$sExt = clsString::toLowercase(array_pop($a));

					if(in_array($sExt, $aExtentions))
					{
						return true;
					}
				}
			}

			return false;
		}

		// Validate image (valid file extention)
		public static function isFlashFile($xValue)
		{
			return self::isFile($xValue, FILE_EXTENSIONS_FLASH);
		}

		// Validate float
		// When strict=false, a COMMA and DECIMAL-POINT are allowed as decimal-seperator
		// When strict=true, only DECIMAL-POINT is allowed as decimal-seperator
		public static function isFloat($xValue, bool $bStrict = false)
		{
			if((is_string($xValue) || is_numeric($xValue)) && (strcmp($xValue, '') !== 0))
			{
				$sRegex = '/^[-]?[0-9]+([\.' . ($bStrict ? '' : ',') . '][0-9]+)?$/';
				if(preg_match($sRegex, $xValue))
				{
					return true;
				}
			}

			return false;
		}

		// Is string a hashcode
		public static function isHash($xValue)
		{
			if(is_string($xValue))
			{
				$sRegex = '/^([0-9a-zA-Z]{32,256})$/';
				if(preg_match($sRegex, $xValue))
				{
					return true;
				}
			}

			return false;
		}

		// Is string a hexcode (0-9A-F)
		public static function isHexcode($xValue)
		{
			if((is_string($xValue) || is_numeric($xValue)) && (strcmp($xValue, '') !== 0))
			{
				$sRegex = '/^([0-9a-fA-F]+)$/';
				if(preg_match($sRegex, $xValue))
				{
					return true;
				}
			}

			return false;
		}

		// String is hidden
		public static function isHidden($xValue)
		{
			if($xValue && is_string($xValue))
			{
				if($sFirstChar = clsString::getSubstring($xValue, 0, 1))
				{
					return in_array($sFirstChar, ['.', '_', '-']);
				}
			}

			return false;
		}

		// Treat string as HTML
		public static function isHtml($xValue)
		{
			if(is_null($xValue))
			{
				$xValue = '';
			}

			$aTags = array('div', 'span', 'p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'li', 'ul', 'ol', 'br', 'b', 'u', 'i', 's', 'strong', 'em', 'a', 'button');

			foreach($aTags as $sTag)
			{
				if((clsString::getOffset($xValue, '<' . $sTag . '>') !== false) || (clsString::getOffset($xValue, '<' . $sTag . ' ') !== false) || (clsString::getOffset($xValue, '</' . $sTag . '>') !== false))
				{
					return true;
				}
			}

			// HTML Chars
			if(preg_match('/[&]([a-zA-Z0-9]+)[;]/', $xValue))
			{
				return true;
			}

			return false;
		}

		// Validate HTML
		public static function isHtmlCode($xValue)
		{
			return is_string($xValue);
		}

		public static function isIban(string $sValue)
		{
			if(clsString::getLength($sValue) > 10)
			{
				$sValue = clsString::toUppercase($sValue);

				if(preg_match('/[A-Z]{2,2}[0-9]{2,2}[A-Z0-9]{4,4}[0-9]{10,}/i', $sValue))
				{
					$sCountryCode = clsString::getSubstring($sValue, 0, 2);
					$sVerificationCode = clsString::getSubstring($sValue, 2, 2);
					$sBankCode = clsString::getSubstring($sValue, 4, 4);
					$sAccountNumber = clsString::getSubstring($sValue, 8);

					// Verify checksum
					$sChecksum = $sBankCode . $sAccountNumber . $sCountryCode;
					$sChecksum = clsString::replace(array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'), array(10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35), $sChecksum);
					$sChecksum = $sChecksum . '00';

					$iChecksum = (98 - clsInt::getRemainder($sChecksum, 97));

					if(strcmp($iChecksum, $sVerificationCode) === 0)
					{
						return true;
					}
				}
			}

			return false;
		}

		// Validate image (valid file extention)
		public static function isImageFile($xValue)
		{
			/*
				Allowed image extentions:
				- gif (gif image)
				- jpg (jpg image)
				- jpeg (jpg image)
				- png (png image)
				- webp (png image)
			*/

			return self::isFile($xValue, FILE_EXTENSIONS_IMAGE);
		}

		// Validate integer
		public static function isInt($xValue)
		{
			if((is_string($xValue) || is_numeric($xValue)) && (strcmp($xValue, '') !== 0))
			{
				$sRegex = '/^[-]{0,1}[0-9]{1,}$/';
				if(preg_match($sRegex, $xValue))
				{
					return true;
				}
			}

			return false;
		}

		// Validate IP address
		public static function isIp($xValue)
		{
			return self::isIp4($xValue) || self::isIp6($xValue);
		}

		// Validate IP address
		public static function isIp4($xValue)
		{
			if(is_string($xValue) && (strcmp($xValue, '') !== 0))
			{
				$xValue = strtoupper($xValue);

				$sRegexIp4 = '/^((25[0-5]|(2[0-4]|1{0,1}[0-9]){0,1}[0-9])\.){3,3}(25[0-5]|(2[0-4]|1{0,1}[0-9]){0,1}[0-9])$/';

				if(preg_match($sRegexIp4, $xValue))
				{
					return true;
				}
			}

			return false;
		}

		// Validate IP address
		public static function isIp6($xValue)
		{
			if(is_string($xValue) && (strcmp($xValue, '') !== 0))
			{
				$xValue = strtoupper($xValue);
				$sRegexIp6 = '/^(([0-9A-F]{1,4}:){7,7}[0-9A-F]{1,4}|([0-9A-F]{1,4}:){1,7}:|([0-9A-F]{1,4}:){1,6}:[0-9A-F]{1,4}|([0-9A-F]{1,4}:){1,5}(:[0-9A-F]{1,4}){1,2}|([0-9A-F]{1,4}:){1,4}(:[0-9A-F]{1,4}){1,3}|([0-9A-F]{1,4}:){1,3}(:[0-9A-F]{1,4}){1,4}|([0-9A-F]{1,4}:){1,2}(:[0-9A-F]{1,4}){1,5}|[0-9A-F]{1,4}:((:[0-9A-F]{1,4}){1,6})|:((:[0-9A-F]{1,4}){1,7}|:)|fe80:(:[0-9A-F]{0,4}){0,4}%[0-9a-zA-Z]{1,}|::(ffff(:0{1,4}){0,1}:){0,1}((25[0-5]|(2[0-4]|1{0,1}[0-9]){0,1}[0-9])\.){3,3}(25[0-5]|(2[0-4]|1{0,1}[0-9]){0,1}[0-9])|([0-9A-F]{1,4}:){1,4}:((25[0-5]|(2[0-4]|1{0,1}[0-9]){0,1}[0-9])\.){3,3}(25[0-5]|(2[0-4]|1{0,1}[0-9]){0,1}[0-9]))$/';

				if(preg_match($sRegexIp6, $xValue))
				{
					return true;
				}
			}

			return false;
		}

		// Validate Javascript
		public static function isJavascriptCode($xValue)
		{
			return is_string($xValue);
		}

		// Validate image (valid file extention)
		public static function isJavascriptFile($xValue)
		{
			return self::isFile($xValue, array('js'));
		}

		// Validate Javascript
		public static function isJsCode($xValue)
		{
			return self::isJavascriptCode($xValue);
		}

		// Validate Javascript
		public static function isJsFile($xValue)
		{
			return self::isJavascriptFile($xValue);
		}

		public static function isJson($xValue)
		{
			if(is_string($xValue) && (strcmp($xValue, '') !== 0))
			{
				$sFirstChar = clsString::getSubstring($xValue, 0, 1);
				return in_array($sFirstChar, array('{', '['));
			}

			return false;
		}

		public static function isJsonCsv($xValue)
		{
			if(is_string($xValue) && (strcmp($xValue, '') !== 0))
			{
				$sFirstChar = clsString::getFirstChar($xValue);
				$sLastChar = clsString::getLastChar($xValue);

				return ($sFirstChar == '[') && ($sLastChar == ']');
			}

			return false;
		}

		public static function isKeyword($xValue)
		{
			return (is_string($xValue) && !is_numeric($xValue) && preg_match('/^([a-zA-Z0-9àáâãäåæçèéêëðìíïñòóôõöùúûüýÿÀÁÂÃÄÅÆÇÈÉÊËÐÌÍÎÏÑÒÓÔÕÖ§ÙÚÛÜ$ÝŸ\-\._]{2,30})$/', $xValue));
		}

		public static function isLanguage($xValue)
		{
			return self::isLanguageCode($xValue);
		}

		public static function isLanguageCode($xValue)
		{
			if(strlen($xValue) == 5)
			{
				return (preg_match('/^([a-z]{2,2}[\-][a-z]{2,2})$/', $xValue) == true);
			}

			return false;
		}

		public static function isLatLng($xValue, $xValue2 = null)
		//latlng = jsonformatted array clsString::toArray($xValue)
		{
			if(is_numeric($xValue) && is_numeric($xValue2))
			{
				return (self::isLat($xValue) && self::isLng($xValue2));
			}
			else
			{
				$xValue = clsString::toArray($xValue);

				if(count($xValue) > 1)
				{
					if(array_key_exists('lat', $xValue) && array_key_exists('lng', $xValue))
					{
						return (self::isLat($xValue['lat']) && self::isLng($xValue['lng']));
					}
					elseif(array_key_exists('lat', $xValue) && array_key_exists('lon', $xValue))
					{
						return (self::isLat($xValue['lat']) && self::isLng($xValue['lon']));
					}
					elseif(array_key_exists('latitude', $xValue) && array_key_exists('longitude', $xValue))
					{
						return (self::isLat($xValue['latitude']) && self::isLng($xValue['longitude']));
					}
					elseif(array_key_exists(0, $xValue) && array_key_exists(1, $xValue))
					{
						return (self::isLat($xValue[0]) && self::isLng($xValue[1]));
					}
				}
			}

			return false;
		}

		public static function isLat($xValue)
		{
			if(is_numeric($xValue) && clsFloat::isBetween($xValue, -90, 90))
			{
				return true;
			}

			return false;
		}

		// Validate ISO-8859-??
		public static function isLatin($xValue, bool $bStrict = false)
		{
			if(is_string($xValue))
			{
				$sEncoding = mb_detect_encoding($xValue, STRING_ENCODINGS_CSV);

				if(!$bStrict && clsString::isEqual($sEncoding, 'ASCII'))
				{
					return true;
				}

				if(clsString::startsWith($sEncoding, 'ISO-8859-'))
				{
					return true;
				}

				return false;
			}
			elseif(is_array($xValue))
			{
				foreach($xValue as $k => $v)
				{
					if(!self::isLatin($v))
					{
						return false;
					}
				}
			}
			elseif(is_null($xValue) || is_bool($xValue) || is_int($xValue) || is_float($xValue))
			{
				return true;
			}
			else
			{
				// Objects and resources are treated as invalid
				return false;
			}

			return true;
		}

		public static function isLng($xValue)
		{
			if(is_numeric($xValue) && clsFloat::isBetween($xValue, -180, 180))
			{
				return true;
			}

			return false;
		}

		// Validate password
		public static function isPassword($xValue, string|int|float|bool $bStrict = false)
		{
			if($bStrict)
			{
				$iMinLength = (is_numeric($bStrict) ? intval($bStrict) : 8);

				if(!is_string($xValue) || (strlen($xValue) < $iMinLength) || !preg_replace('/([^a-z]+)/', '', $xValue) || !preg_replace('/([^A-Z]+)/', '', $xValue) || !preg_replace('/([^0-9]+)/', '', $xValue) || !preg_replace('/([a-zA-Z0-9]+)/', '', $xValue))
				{
					return false;
				}

				return true;
			}

			$iLength = clsString::getLength(trim($xValue));

			if(($iLength > 5) && ($iLength < 31))
			{
				if(!self::hasQuotes($xValue))
				{
					return true;
				}
			}

			return false;
		}

		public static function isPercentage(string $sValue)
		{
			$sFirstPart = clsString::getSubstring($sValue, 0, -1);
			$sLastPart = clsString::getSubstring($sValue, -1, 1);

			if(self::isFloat($sFirstPart) && clsString::isEqual($sLastPart, '%'))
			{
				return true;
			}

			return false;
		}

		// Validate telephonenumber
		public static function isPhone($xValue, int $iMinDigits = 10)
		{
			if((is_string($xValue) || is_numeric($xValue)) && (strcmp($xValue, '') !== 0))
			{
				$sRegex = '/^[0-9()+\-\s]{10,}$/';
				if(preg_match($sRegex, $xValue))
				{
					if($iMinDigits)
					{
						$count = 0;
						$a = clsString::splitToBlocks($xValue);

						foreach($a as $k => $v)
						{
							if(clsSyntax::isInt($v))
							{
								$count++;
							}
						}

						if($count >= $iMinDigits)
						{
							return true;
						}

						return false;
					}

					return true;
				}
			}

			return false;
		}

		public static function isPhp($xValue, bool $bStrict = false)
		{
			if(!$bStrict)
			{
				$xValue = trim($xValue);
			}

			if(clsString::startsWith($xValue, '<' . '?php') && clsString::endsWith($xValue, '?' . '>'))
			{
				return true;
			}

			return false;
		}

		// Validate Javascript
		public static function isPhpCode($xValue)
		{
			return is_string($xValue);
		}

		// Validate postalcode
		public static function isPostalCode(?string $sPostalCode, string|false $sCountryCode = false)
		{
			$aChecks = array(
				'BE' => '/^([Bb][\-])?[0-9]{4,4}$/',
				'DE' => '/^([Dd][Ee][\-])?[0-9]{5,5}$/',
				'GB' => '/^([Uu][Kk][\-])?(([a-zA-Z0-9]{2,2}[ \-]{0,1}[a-zA-Z0-9]{2,2}[ \-]{0,1}[a-zA-Z0-9]{2,2})|([a-zA-Z0-9]{3,3}[ \-]{0,1}[a-zA-Z0-9]{3,3}))$/',
				'NL' => '/^([Nn][Ll][\-])?[0-9]{4,4}[ ]{0,1}[a-zA-Z]{2,2}$/',
				'UK' => '/^([Uu][Kk][\-])?(([a-zA-Z0-9]{2,2}[ \-]{0,1}[a-zA-Z0-9]{2,2}[ \-]{0,1}[a-zA-Z0-9]{2,2})|([a-zA-Z0-9]{3,3}[ \-]{0,1}[a-zA-Z0-9]{3,3}))$/',
			);

			if(empty($sPostalCode))
			{
				return false;
			}
			elseif($sCountryCode && array_key_exists($sCountryCode, $aChecks))
			{
				if(preg_match($aChecks[$sCountryCode], $sPostalCode))
				{
					return true;
				}
			}
			elseif(preg_match('/^[0-9]{4,4}[ ]{0,1}[a-zA-Z]{2,2}$/', $sPostalCode)) // NL
			{
				return true;
			}
			elseif(preg_match('/^([a-zA-Z]{0,2}[\-])?[a-zA-Z0-9 ]{4,}$/', $sPostalCode)) // DE, BE, UK, etc
			{
				return true;
			}

			return false;
		}

		public static function isPixels(string $sValue)
		{
			$sFirstPart = clsString::getSubstring($sValue, 0, -2);
			$sLastPart = clsString::getSubstring($sValue, -2, 2);

			if(self::isInt($sFirstPart) && clsString::isEqual($sLastPart, 'px'))
			{
				return true;
			}

			return false;
		}

		public static function isQuoted(string $sValue, array $aQuotes = array('"', '\'', '`'))
		{
			$sFirstChar = clsString::getSubstring($sValue, 0, 1);
			$sLastChar = clsString::getSubstring($sValue, -1, 1);

			if(in_array($sFirstChar, $aQuotes) && clsString::isEqual($sFirstChar, $sLastChar))
			{
				return true;
			}

			return false;
		}

		public static function isRatio(mixed $sValue)
		{
			if(!empty($sValue) && is_string($sValue))
			{
				$sValue = str_replace(':', 'x', $sValue);
				$aRatio = explode('x', $sValue);

				if((sizeof($aRatio) == 2) && !empty($aRatio[0]) && !empty($aRatio[1]) && self::isInt($aRatio[0]) && self::isInt($aRatio[1]))
				{
					return true;
				}
			}

			return false;
		}

		// Is string serialized?
		public static function isSerialize($xValue)
		{
			if(is_string($xValue) && (strcmp($xValue, '') !== 0))
			{
				if(preg_match('/^a:([0-9]+):{/', $xValue) > 0) // Serialized array
				{
					return true;
				}
				elseif(strcasecmp($xValue, 'N;') === 0) // Serialized NULL
				{
					return true;
				}
			}

			return false;
		}

		public static function isSerialized($xValue)
		{
			return self::isSerialize($xValue);
		}

		// Validate CSS size
		public static function isSize($xValue, bool $bFloat = true)
		{
			return (self::isPixels($xValue) || self::isPercentage($xValue) || clsString::startsWith($xValue, 'calc(') || clsString::isEqual($xValue, 'auto') || ($bFloat && self::isFloat($xValue)));
		}

		// Validate slug
		public static function isSlug($xValue, bool $bStrict = true)
		{
			if((is_string($xValue) || is_numeric($xValue)) && (strcmp($xValue, '') !== 0))
			{
				if(preg_match('/^([a-z0-9\-' . ($bStrict ? '' : '|\\/') . ']+)$/', $xValue))
				{
					return true;
				}
			}

			return false;
		}

		// Validate system files (valid file extention)
		public static function isSystemFile($xValue)
		{
			return self::isFile($xValue, FILE_EXTENSIONS_SYSTEM);
		}

		// Validate theme file (valid file extention)
		public static function isThemeFile($xValue)
		{
			return self::isFile($xValue, FILE_EXTENSIONS_THEME);
		}

		// Validate timestamp
		public static function isTime($xValue)
		{
			if((is_string($xValue) || is_numeric($xValue)) && (strcmp($xValue, '') !== 0))
			{
				$aTime = false;

				if(is_string($xValue))
				{
					$xValue = clsString::replace('.', ':', $xValue);
				}

				if(preg_match('/^([0-9]){1,2}([:]){1,1}([0-9]){1,2}$/', $xValue)) // hh:mm
				{
					$aTime = explode(':', $xValue);
					$aTime[] = 0;
				}
				elseif(preg_match('/^([0-9]){1,2}([:]){1,1}([0-9]){1,2}([:]){1,1}([0-9]){1,2}$/', $xValue)) // hh:mm:ss
				{
					$aTime = explode(':', $xValue);
				}
				elseif(preg_match('/^[0-9]{5,6}$/', $xValue)) // hhmmss
				{
					$aTime = array(clsString::getSubstring($xValue, -6, 2), clsString::getSubstring($xValue, -4, 2), clsString::getSubstring($xValue, -2, 2));
				}
				elseif(preg_match('/^[0-9]{3,4}$/', $xValue)) // hhmm
				{
					$aTime = array(clsString::getSubstring($xValue, -4, 2), clsString::getSubstring($xValue, -2, 2), 0);
				}

				if(is_array($aTime))
				{
					if(intval($aTime[0]) < 24)
					{
						if(intval($aTime[1]) < 60)
						{
							if(intval($aTime[2]) < 60)
							{
								return true;
							}
						}
					}
				}
			}

			return false;
		}

		// Validate timestamp (Max. 2038-01-19, 04:14:07)
		public static function isTimestamp($xValue, bool $bStrict = true)
		{
			if(!empty($xValue))
			{
				if(is_string($xValue) || is_int($xValue))
				{
					if(self::isInt($xValue))
					{
						if((clsString::getLength($xValue) > 8) && ($xValue <= TIMESTAMP_MAX))
						{
							return true;
						}
					}

					if($bStrict === false)
					{
						return self::isDateTime($xValue);
					}
				}
			}

			return false;
		}

		public static function isTranslation(mixed $sColumnName)
		{
			if(is_string($sColumnName) && (clsString::getLength($sColumnName) > 6))
			{
				$sCode = clsString::getSubstring($sColumnName, -6, 6);

				if(preg_match('/^([_][a-z][a-z][\-][a-z][a-z])$/', $sCode))
				{
					return true;
				}
			}

			return false;
		}


		// Validate TRUE
		public static function isTrue($xValue, bool $bStrict = false)
		{
			if($bStrict)
			{
				return (is_bool($xValue) && ($xValue === true));
			}

			return ($xValue == true);
		}

		// Treat string as UBB
		public static function isUbb($xValue)
		{
			$aTags = array('p1', 'p2', 'p3', 'h1', 'h2', 'h3', 'm1', 'm2', 'm3', 'b', 'u', 'i', 's', 'link', 'image', 'color', 'list');

			foreach($aTags as $sTag)
			{
				if((clsString::getOffset($xValue, '[' . $sTag . ']') !== false) || (clsString::getOffset($xValue, '[' . $sTag . '=') !== false))
				{
					return true;
				}
			}

			return false;
		}

		// Validate Javascript
		public static function isUbbCode($xValue)
		{
			return is_string($xValue);
		}

		// Validate UTF-8
		public static function isUnicode($xValue, bool $bStrict = false)
		{
			if(is_string($xValue))
			{
				$sEncoding = mb_detect_encoding($xValue, STRING_ENCODINGS_CSV);

				if(!$bStrict && clsString::isEqual($sEncoding, 'ASCII'))
				{
					return true;
				}

				if(clsString::startsWith($sEncoding, 'UTF-'))
				{
					return true;
				}

				return false;
			}
			elseif(is_array($xValue))
			{
				foreach($xValue as $k => $v)
				{
					if(!self::isUnicode($v))
					{
						return false;
					}
				}
			}
			elseif(is_null($xValue) || is_bool($xValue) || is_int($xValue) || is_float($xValue))
			{
				return true;
			}
			else
			{
				// Objects and resources are treated as invalid
				return false;
			}

			return true;
		}

		// Validate URL
		public static function isUrl($xValue, bool $bStrict = false)
		{
			if(is_string($xValue) && (strcmp($xValue, '') !== 0))
			{
				if(preg_match('/^(https|http|ftps|ftp):\/\/([a-zA-Z0-9\-\.\_]+[:](.*)[@])?[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,6}(:[0-9]+)?((\/|#|\\?)(.*))?/', $xValue)) // Domain
				{
					return true;
				}
				elseif(preg_match('/^(https|http|ftps|ftp):\/\/([a-zA-Z0-9\-\.\_]+[:](.*)[@])?([0-9]{1,3})\.([0-9]{1,3})\.([0-9]{1,3})\.([0-9]{1,3})(:[0-9]+)?((\/|#|\\?)(.*))?/', $xValue)) // IP
				{
					$aUrl = parse_url($xValue);

					if(self::isIp($aUrl['host'])) // Valid IP
					{
						return true;
					}
				}
				elseif(preg_match('/^http:\/\/localhost(:[0-9]+)?((\/|#|\\?)(.*))?/', $xValue)) // Localhost
				{
					return true;
				}
				elseif(($bStrict == false) && (clsString::startsWith($xValue, '#') || clsString::startsWith($xValue, 'javascript:') || clsString::startsWith($xValue, 'mailto:') || clsString::startsWith($xValue, 'callto:') || clsString::startsWith($xValue, 'skype:') || clsString::startsWith($xValue, 'tel:')))
				{
					return true;
				}
			}

			return false;
		}

		// Validate VAT Number
		public static function isVat($xValue)
		{
			$xValue = clsString::toUppercase($xValue); // Uppercase
			$xValue = clsString::replace('.', '', $xValue); // Remove dots
			$xValue = clsString::replace(' ', '', $xValue); // Remove spaces

			if(preg_match('/[A-Z0-9]{7,30}/i', $xValue))
			{
				return true;
			}

			return false;
		}

		// Validate video file (valid file extention)
		public static function isVideoFile($xValue)
		{
			return self::isFile($xValue, FILE_EXTENSIONS_VIDEO);
		}

		// Validate string length
		public static function isTextLength($xValue, int|false $iMinLength = false, int|false $iMaxLength = false)
		{
			if($iMinLength === false)
			{
				if($iMaxLength === false)
				{
					return true;
				}
				else
				{
					return (clsString::getLength($xValue) <= $iMaxLength);
				}
			}
			elseif($iMaxLength === false)
			{
				return (clsString::getLength($xValue) >= $iMinLength);
			}
			else
			{
				return ((clsString::getLength($xValue) >= $iMinLength) && (clsString::getLength($xValue) <= $iMaxLength));
			}

			return false;
		}

		public static function isAlpha(string $sString)
		{
			return (preg_match('/^[a-zA-Z]+$/', $sString) == true);
		}

		public static function isAlphaNum(string $sString)
		{
			return (preg_match('/^[a-zA-Z0-9]+$/', $sString) == true);
		}

		public static function isNum(string $sString)
		{
			return (preg_match('/^[0-9]+$/', $sString) == true);
		}

		public static function isWord(string $sString, array|string|false $aAdditionalChars = false)
		{
			$sRegex = '';

			if(is_array($aAdditionalChars))
			{
				$sRegex = implode('', $aAdditionalChars);
			}
			elseif(is_string($aAdditionalChars))
			{
				$sRegex = $aAdditionalChars;
			}

			return (preg_match('/^[a-zA-Z0-9' . clsString::escapeRegex($sRegex) . ']+$/', $sString) == true);
		}

		public static function isZero($xValue)
		{
			return (in_array($xValue, array(0, '0')) == true);
		}
	}
