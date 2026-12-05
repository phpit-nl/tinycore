<?php

	class clsString
	{
		public static function cleanupUTF8(mixed $sValue)
		{
			if(!empty($sValue) && is_string($sValue))
			{
				// Ensure valid UTF-8 encoding
				if(!mb_check_encoding($sValue, 'UTF-8'))
				{
					$sValue = mb_convert_encoding($sValue, 'UTF-8', 'UTF-8');
				}
				
				// Remove 4-byte UTF-8 characters (emojis) that cause MySQL issues with utf8 charset
				$sValue = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $sValue);
				
				// Remove control characters except tab, newline, and carriage return
				$sValue = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $sValue);
			}

			return $sValue;
		}

		public static function compare(string $sString, string $sCompare, bool $bCaseSensitive = true)
		{
			if($bCaseSensitive)
			{
				return strcmp($sString, $sCompare);
			}

			return strcmp(self::toLowercase($sString), self::toLowercase($sCompare));
		}

		// See if string contains another string
		public static function contains(string $sHaystack, string $sNeedle, bool $bCaseSensitive = false)
		{
			return (self::getOffset($sHaystack, $sNeedle, 0, $bCaseSensitive) !== false);
		}

		// Does a string matches some keywords
		public static function containsAll(string $sString, mixed $aKeywords = [], bool $bCaseSensitive = false)
		{
			if(!is_array($aKeywords))
			{
				$aKeywords = array($aKeywords);
			}

			foreach($aKeywords as $sKeyword)
			{
				if(self::getLength($sKeyword) && (self::getOffset($sString, $sKeyword, 0, $bCaseSensitive) === false))
				{
					return false;
				}
			}

			return true;
		}

		public static function containsAny(string $sString, mixed $aKeywords = [], bool $bCaseSensitive = false)
		{
			if(!is_array($aKeywords))
			{
				$aKeywords = array($aKeywords);
			}

			foreach($aKeywords as $sKeyword)
			{
				if(self::getLength($sKeyword) && (self::getOffset($sString, $sKeyword, 0, $bCaseSensitive) !== false))
				{
					return true;
				}
			}

			return false;
		}

		public static function containsNone(string $sString, array $aKeywords = [], bool $bCaseSensitive = false)
		{
			return !static::containsAny($sString, $aKeywords, $bCaseSensitive);
		}

		public static function decrypt(mixed $sString, string $sPassword = ENCRYPTION_PASS)
		{
			if($sString && is_string($sString) && (strlen($sString) > 30))
			{
				$aData = json_decode(base64_decode($sString), true) ?: [];

				if(is_array($aData) && !empty($aData['bytes']) && !empty($aData['method']) && !empty($aData['tag']) && !empty($aData['value']))
				{
					return openssl_decrypt($aData['value'], $aData['method'], $sPassword, 0, base64_decode($aData['bytes']), base64_decode($aData['tag'])) ?: '';
				}
			}

			return '';
		}

		public static function detectMailInjection(string $sString)
		{
			// Check for most common mail headers
			if(preg_match('/cc:|bcc:|to:|from:|content-disposition:|content-style:|content-type:/i', $sString))
			{
				return true;
			}

			return false;
		}

		public static function detectSqlInjection(string $sString)
		{
			return clsSyntax::hasQuotes($sString);
		}

		public static function emFirstWord(string $sText)
		{
			return self::tagFirstWord($sText, 'em', false);
		}

		public static function encrypt(string $sString, string $sPassword = ENCRYPTION_PASS, string $sEncryptionMethod = 'aes-256-gcm')
		{
			if(clsSyntax::isEncrypted($sString))
			{
				return $sString;
			}
			elseif(!clsSyntax::isPassword($sPassword, 16))
			{
				clsDebug::quit('Invalid encryption password: Password is not strong enough ([a-zA-Z0-9] + symbols, 16+ chars).', __FILE__, __LINE__);
			}
			elseif(in_array($sEncryptionMethod, openssl_get_cipher_methods()))
			{
				$iEncryptionLength = openssl_cipher_iv_length($sEncryptionMethod);
				$sEncryptionBytes = openssl_random_pseudo_bytes($iEncryptionLength);
				$sEncryptedString = openssl_encrypt($sString, $sEncryptionMethod, $sPassword, 0, $sEncryptionBytes, $sEncryptionTag);

				$aData = [
					'bytes' => base64_encode($sEncryptionBytes),
					'method' => $sEncryptionMethod,
					'tag' => base64_encode($sEncryptionTag),
					'value' => $sEncryptedString,
				];

				return base64_encode(json_encode($aData));
			}

			clsDebug::quit('Unknown encryption: ' . $sEncryptionMethod, __FILE__, __LINE__);
		}

		// See if string ends with another string
		public static function endsWith(string $sHaystack, string $sNeedle, bool $bCaseSensitive = false)
		{
			$sMatch = self::getSubstring($sHaystack, 0 - self::getLength($sNeedle));
			return self::isEqual($sMatch, $sNeedle, $bCaseSensitive);
		}

		public static function escapeBR(mixed $sString, string|int|false $iSpacing = false)
		{
			if(is_array($sString))
			{
				$sString = trim(implode(CRLF, $sString));
			}
			else
			{
				$sString = strval($sString);
			}

			foreach(['<br>', '<br/>', '<br />'] as $sNeedle)
			{
				if(strpos($sString, $sNeedle) !== false)
				{
					return $sString;
				}
			}

			$sString = trim(str_replace(array(CRLF, LF, CR, '&NewLine;', '&#13;'), '<br>', $sString));

			// Fix tables
			$sString = str_replace([
				// '<br><table',
				'<br></table>',
				'<br><thead',
				'<br></thead>',
				'<br><tbody',
				'<br></tbody>',
				'<br><tr',
				'<br></tr>',
				'<br><td',
				'<br></td>',
			], [
				// '<table',
				'</table>',
				'<thead',
				'</thead>',
				'<tbody',
				'</tbody>',
				'<tr',
				'</tr>',
				'<td',
				'</td>',
			], $sString);

			if($iSpacing && is_numeric($iSpacing))
			{
				for($i = 10; $i > 1; $i--)
				{
					$sString = str_replace(str_repeat('<br>', $i), '<div style="line-height: ' . $iSpacing . 'px">' . str_repeat('&nbsp;<br>', $i - 2) . '&nbsp;</div>', $sString);
				}
			}
			else
			{
				$sString = str_replace('</table><br>', '</table>', $sString);
			}

			return $sString;
		}

		public static function escapeCsv(string $sString)
		{
			return self::replace('"', '""', $sString);
		}

		public static function escapeHtml(mixed $sString, bool $bStrict = false)
		{
			if(is_array($sString))
			{
				$sString = json_encode($sString, JSON_UNESCAPED_UNICODE);
			}
			elseif(!is_string($sString) && !is_numeric($sString))
			{
				return '';
			}

			if($bStrict)
			{
				$sString = htmlentities($sString, ENT_COMPAT | ENT_HTML5, STRING_ENCODING, true);

				if(strpos($sString, "\r&NewLine;") !== false)
				{
					$sString = str_replace("\r&NewLine;", "&NewLine;", $sString);
				}
			}
			else
			{
				$sString = str_replace(array('&', '<', '>', '"'), array('&amp;', '&lt;', '&gt;', '&quot;'), $sString);
			}

			return $sString;
		}

		public static function escapeHtmlBR(array|string|null $sString, string|int|false $iSpacing = false)
		{
			if(is_array($sString))
			{
				$sString = implode(CRLF, $sString);
			}

			$sString = clsString::escapeHtml(trim($sString ?? ''));
			$sString = str_replace(array(CRLF, LF, CR, '&NewLine;'), '<br>', $sString);

			if($iSpacing && is_numeric($iSpacing))
			{
				while(strpos($sString, '<br><br>') !== false)
				{
					$sString = str_replace('<br><br>', '<div style="line-height: ' . $iSpacing . 'px">&nbsp;</div>', $sString);
				}
			}

			return $sString;
		}

		public static function escapeHtmlCode(array|string|null $sString, string|int|false $iSpacing = false)
		{
			if(is_array($sString))
			{
				$sString = implode(CRLF, $sString);
			}

			$sString = clsString::escapeHtml(trim($sString ?? ''));
			$sString = str_replace(array(CRLF, LF, CR, '&NewLine;'), '<br>', $sString);

			if($iSpacing && is_numeric($iSpacing))
			{
				while(strpos($sString, '<br><br>') !== false)
				{
					$sString = str_replace('<br><br>', '<div style="line-height: ' . $iSpacing . 'px">&nbsp;</div>', $sString);
				}
			}

			return $sString;
		}

		public static function escapeHtmlNL(array|string $sString)
		{
			if(is_array($sString))
			{
				$sString = implode(CRLF, $sString);
			}

			$sString = clsString::escapeHtml($sString);
			return str_replace(array(CRLF, LF, CR), '&NewLine;', $sString);
		}

		public static function escapeHtmlExtreme(string $sString)
		{
			$aCharacter = self::splitToChars($sString);
			$sResult = '';

			foreach($aCharacter as $sChar)
			{
				$iAscii = mb_ord($sChar, STRING_ENCODING);

				if($iAscii > 31)
				{
					$sResult .= '&#' . $iAscii . ';';
				}
			}

			return $sResult;
		}

		// Parse string to a javascript value.
		public static function escapeJavascript(?string $sString, bool $bEscapeSpecialChars = false)
		{
			$sString = self::replace(array("\\", "'", "\r", "\n"), array("\\\\", "\'", "", "\\n"), strval($sString));

			if($bEscapeSpecialChars)
			{
				// Apply special fixes
				$sString = self::replace(array("@"), array("' + '@' + '"), $sString);
			}

			return $sString;
		}

		public static function escapeJavascriptValue(array|string|null $sString, bool $bEscapeJavascript = true, bool $bEscapeHtml = true)
		{
			if(is_array($sString))
			{
				$sString = json_encode($sString, JSON_UNESCAPED_UNICODE);
			}

			if($bEscapeJavascript)
			{
				$sString = clsString::escapeJavascript(strval($sString));
			}

			if($bEscapeHtml)
			{
				$sString = clsString::escapeHtml(strval($sString));
			}

			return $sString;
		}

		// Parse string to a javascript value.
		public static function escapeJs(string $sString, bool $bEscapeSpecialChars = false)
		{
			return self::escapeJavascript($sString, $bEscapeSpecialChars);
		}

		public static function escapeJsValue(string $sString, bool $bEscapeJavascript = true, bool $bEscapeHtml = true)
		{
			return self::escapeJavascriptValue($sString, $bEscapeJavascript, $bEscapeHtml);
		}

		public static function escapeQuotes(string $sString, bool $bDoubleQuote = false)
		{
			if($bDoubleQuote)
			{
				return self::replace(array('\\', '"'), array('\\\\', '\"'), $sString);
			}
			else
			{
				return self::replace(array("\\", "'"), array("\\\\", "\'"), $sString);
			}
		}

		// Escape Regular expression special characters
		public static function escapeRegex(string $sString)
		{
			// Escape special characters: \/[]()|?^.*+$
			$aSearch = array('\\', '/', '[', ']', '(', ')', '|', '?', '^', '.', '*', '+', '$');
			$aReplace = array('\\\\', '\\/', '\[', ']', '\(', '\)', '\|', '\?', '\^', '\.', '\*', '\+', '\\$');

			$sString = self::replace($aSearch, $aReplace, $sString);

			return $sString;
		}

		// Parse string to a mysql value.
		public static function escapeSql(string $sString, bool $bLikeValue = false)
		{
			if($bLikeValue)
			{
				// Replace magic LIKE symbols
				// _ : represents a single character in a LIKE value
				// % : represents 0 or more character in a LIKE value
				$sString = self::replace(array('\\', '\'', '_', '%'), array('\\\\', '\\\'', '\\_', '\\%'), $sString);
			}
			else
			{
				$sString = self::replace(array('\\', '\''), array('\\\\', '\\\''), $sString);
			}

			return $sString;
		}

		public static function escapeTextarea(array|string $sString)
		{
			if(is_array($sString))
			{
				$sString = implode(CRLF, $sString);
			}

			$sString = clsString::escapeHtml($sString);
			return str_replace(array(CRLF, LF, CR), '&NewLine;', $sString);
		}

		public static function escapeUnicode(string $sString)
		{
			$aCharacter = self::splitToChars($sString);
			$sResult = '';

			foreach($aCharacter as $sChar)
			{
				$iAscii = mb_ord($sChar, STRING_ENCODING);

				if($iAscii > 31)
				{
					$sResult .= '\u' . self::repeat('0', 4 - self::getLength($iAscii)) . $iAscii;
				}
			}

			return $sResult;
		}

		// Parse string to a url value.
		public static function escapeUrl(?string $sString, bool $bOptimizedEscape = false)
		{
			$aCharacter = self::splitToChars($sString);
			$sData = '';

			foreach($aCharacter as $sChar)
			{
				$iAscii = mb_ord($sChar, STRING_ENCODING);

				if($iAscii < 16)
				{
					$sData .= '%0' . self::toUppercase(dechex($iAscii));
				}
				elseif(!$bOptimizedEscape && in_array($iAscii, array(45, 46, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 65, 66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 80, 81, 82, 83, 84, 85, 86, 87, 88, 89, 90, 97, 98, 99, 100, 101, 102, 103, 104, 105, 106, 107, 108, 109, 110, 111, 112, 113, 114, 115, 116, 117, 118, 119, 120, 121, 122)))
				{
					$sData .= $sChar;
				}
				else
				{
					$sData .= '%' . self::toUppercase(dechex($iAscii));
				}
			}

			return $sData;
		}

		// Parse string to XML value
		public static function escapeXml(string $sString, bool $bReplaceAccents = false, bool $bForceCdata = true)
		{
			$sString = self::replace(']]>', ']]]]><![CDATA[>', $sString);

			if($bReplaceAccents)
			{
				$sString = self::replaceAccents($sString);
			}

			if($sString === '')
			{
				return $sString;
			}
			elseif(!$bForceCdata)
			{
				if(!self::containsAny($sString, ['&', '<', '>', '"', "'"]))
				{
					return trim($sString);
				}
			}

			return '<![CDATA[' . trim($sString) . ']]>';
		}

		public static function explode(string $sNeedle, string $sHaystack, int $iLimit = PHP_INT_MAX)
		{
			return explode($sNeedle, $sHaystack, $iLimit);
		}

		// Fillup a sting
		public static function fill(string|int|false $sLeftString = false, string|int|false $sRightString = false, string $sFillChar = ' ', int $iStringLength = 50)
		{
			if(is_int($sLeftString))
			{
				$sRightString = strval($sLeftString);
			}
			elseif(!is_string($sLeftString))
			{
				$sLeftString = '';
			}

			if(is_int($sRightString))
			{
				$sRightString = strval($sRightString);
			}
			elseif(!is_string($sRightString))
			{
				$sRightString = '';
			}

			$iFillLength = $iStringLength - self::getLength($sLeftString) - self::getLength($sRightString);
			$sFillString = '';

			if($iFillLength > 0)
			{
				$sFillString = self::repeat($sFillChar, $iFillLength);
			}

			return $sLeftString . $sFillString . $sRightString;
		}

		public static function fixCRLF(?string $sString)
		{
			if(!is_null($sString))
			{
				$sString = str_replace("\r\n", "\n", $sString);
				$sString = str_replace("\r", "\n", $sString);
				$sString = str_replace("\n", "\r\n", $sString);
			}

			return $sString;
		}

		public static function fixLF(?string $sString)
		{
			if(!is_null($sString))
			{
				$sString = str_replace("\r\n", "\n", $sString);
				$sString = str_replace("\r", "\n", $sString);
			}

			return $sString;
		}

		public static function fixWhitespace(string $sString)
		{
			// Trim
			$sString = trim($sString);

			// Replace tabs for spaces
			$sString = str_replace(TAB, ' ', $sString);
			$sString = str_replace(' ', ' ', $sString);

			// Replace double spaces for single spaces
			while(strpos($sString, '  ') !== false)
			{
				$sString = str_replace('  ', ' ', $sString);
			}

			// Fix some common mistakes
			$sString = str_replace('° C', '°C', $sString);
			$sString = str_replace('° F', '°F', $sString);

			return trim(clsString::trimLines($sString)); // Trim lines
		}

		public static function getCharCode(string $sString, int $iOffset = 0)
		{
			$sChar = self::getSubstring($sString, $iOffset, 1);

			if(mb_check_encoding($sChar, STRING_ENCODING))
			{
				return hexdec(bin2hex($sChar));
			}

			return false;
		}

		public static function getCharCount(string $sString, string $sChar)
		{
			$a = explode($sChar, $sString);
			return (sizeof($a) - 1);
		}

		public static function getCharHex(string $sString, int $iOffset = 0)
		{
			$sChar = self::getSubstring($sString, $iOffset, 1);

			if(mb_check_encoding($sChar, STRING_ENCODING))
			{
				return bin2hex($sChar);
			}

			return false;
		}

		public static function getCodes(mixed $sString, bool $bUnique = false, bool $bSort = false)
		{
			$aCodes = [];

			if(is_array($sString))
			{
				$aCodes = $sString;
			}
			elseif(is_string($sString))
			{
				$aCodes = preg_split('/[^a-zA-Z0-9_\.\-|]+/', $sString ?? '');
			}

			if($aCodes = array_filter($aCodes, 'not_empty'))
			{
				if($bUnique)
				{
					$aCodes = array_unique($aCodes);
				}

				if($bSort)
				{
					sort($aCodes);
				}
			}

			return $aCodes;
		}

		public static function getFirstChar(string $sString, int $iLength = 1)
		{
			return self::getSubstring($sString, 0, $iLength);
		}

		public static function getFirstLine(string $sString)
		{
			$aLines = explode("\n", str_replace("\r", "\n", trim($sString)));

			// Find sentence ending (.?!)
			$sRegex = '/(([a-zA-Z0-9"\']{2,})([\\.\\?!]))([\\s]+)([a-zA-Z0-9]{2,})/';
			$aMatches = [];

			preg_match_all($sRegex, $aLines[0], $aMatches);

			if(isset($aMatches[0][0]))
			{
				$iPos = clsString::getOffset($sString, $aMatches[0][0]);
				$sFirstLine = clsString::getSubstring($sString, 0, $iPos + clsString::getLength($aMatches[1][0]));
			}
			else
			{
				$sFirstLine = $aLines[0];
			}

			return $sFirstLine;
		}

		public static function getInitials(mixed $sString, bool $bUcfirst = false)
		{
			$sResult = '';

			if(is_string($sString))
			{
				$sString = clsString::replaceAccents($sString);
				// $sString = preg_replace('/[^a-zA-Z\s]+/', '', $sString);

				if($bUcfirst)
				{
					$sString = ucfirst($sString);
				}

				$sString = preg_replace('/[^A-Z\s]+/', '', $sString);

				if($a = explode(' ', $sString))
				{
					foreach($a as $s)
					{
						$sResult .= substr($s, 0, 1);
					}
				}
			}

			return strtoupper($sResult);
		}

		public static function getKeywords(?string $sString, int $iMinKeywordLength = 2, bool $bStrict = false)
		{
			$a = [];
			$aKeywords = [];

			if($bStrict)
			{
				preg_match_all('/([^\s]+)/', clsString::toLowercase($sString ?? ''), $a);
			}
			else
			{
				preg_match_all('/(\p{L}|[0-9\-\.])+/u', clsString::toLowercase($sString ?? ''), $a);
			}

			foreach($a[0] as $k => $v)
			{
				// Fix .. and strip period from last word in line.
				if(self::getOffset($v, '.') !== false)
				{
					while(self::getOffset($v, '..') !== false)
					{
						$v = self::replace('..', '.', $v);
					}

					if(self::endsWith($v, '.'))
					{
						if(self::getCharCount($v, '.') == 1)
						{
							$v = self::getSubstring($v, 0, -1);
						}
					}
				}

				if(self::getLength($v) >= $iMinKeywordLength)
				{
					$aKeywords[] = $v;
				}
			}

			return array_unique($aKeywords);
		}

		public static function getLastChar(string $sString, int $iLength = 1)
		{
			return self::getSubstring($sString, 0 - $iLength, $iLength);
		}

		public static function getLength(mixed $sString)
		{
			if(!is_string($sString))
			{
				return 0;
			}

			return mb_strlen($sString, STRING_ENCODING);
		}

		public static function getLines(array|string $sString, bool $bTrimLines = true)
		{
			if(is_array($sString))
			{
				return $sString;
			}

			$aLines = explode("\n", self::replace(array("\r\n", "\r"), "\n", trim($sString)));

			if($bTrimLines)
			{
				foreach($aLines as $i => $sLine)
				{
					$aLines[$i] = trim($sLine);
				}
			}

			return $aLines;
		}

		public static function getLiveSearch(mixed $aStrings, string|bool $sGlue = false, bool $bEscapeHtml = true)
		{
			if(!is_array($aStrings))
			{
				$aStrings = [strval($aStrings)];
			}

			if($sGlue === true)
			{
				$sGlue = ' ';
			}

			$aStrings = clsArray::flatten($aStrings);
			$aKeywords = [];

			foreach($aStrings as $sString)
			{
				if(is_string($sString))
				{
					if($a = static::getPopulairKeywords($sString, false, 2))
					{
						$aKeywords = array_merge($aKeywords, $a);
					}
				}
			}

			$aKeywords = array_unique($aKeywords);
			sort($aKeywords);

			if(is_string($sGlue))
			{
				$sResult = implode($sGlue, $aKeywords);
				return ($bEscapeHtml ? clsString::escapeHtml($sResult) : $sResult);
			}

			return $aKeywords;
		}

		public static function getPopulairKeywords(string $sString, int|false $iMaxKeywords = false, int $iMinKeywordLength = 4)
		{
			$sString = clsString::removeHtml($sString);
			$sString = clsString::removeUbb($sString);
			$sString = clsString::toLowercase($sString);

			$aKeywords = self::getKeywords($sString, $iMinKeywordLength, false);
			$aKeywordCount = [];
			$iKeywordCountMax = 0;

			foreach($aKeywords as $sKeyword)
			{
				if(empty($aKeywordCount[$sKeyword]))
				{
					$aKeywordCount[$sKeyword] = 1;
				}
				else
				{
					$aKeywordCount[$sKeyword]++;
				}

				if($iKeywordCountMax < $aKeywordCount[$sKeyword])
				{
					$iKeywordCountMax = $aKeywordCount[$sKeyword];
				}
			}

			$iKeywordCount = 0;
			$aKeywords = [];

			while($iKeywordCountMax > 0)
			{
				foreach($aKeywordCount as $sKeyword => $iCount)
				{
					if($iCount === $iKeywordCountMax)
					{
						$aKeywords[] = $sKeyword;
						$iKeywordCount++;

						if($iMaxKeywords && ($iKeywordCount >= $iMaxKeywords))
						{
							return $aKeywords;
						}
					}
				}

				$iKeywordCountMax--;
			}

			return $aKeywords;
		}

		public static function getQuotedString(string $sString, string|false $sQuote = false, int $iOffset = 0)
		{
			// Detect double quote or single quote (" or ')
			if($sQuote === false)
			{
				$iPos1 = self::getOffset($sString, '"');
				$iPos2 = self::getOffset($sString, '\'');

				if($iPos1 !== false)
				{
					if($iPos2 !== false)
					{
						if($iPos1 < $iPos2)
						{
							return self::getQuotedString($sString, '"', $iOffset);
						}
						else
						{
							return self::getQuotedString($sString, '\'', $iOffset);
						}
					}
					else
					{
						return self::getQuotedString($sString, '"', $iOffset);
					}
				}
				elseif($iPos2 !== false)
				{
					return self::getQuotedString($sString, '\'', $iOffset);
				}

				return false;
			}

			// Find first quoted string
			$iPos1 = self::getOffset($sString, $sQuote, $iOffset);
			$iPos2 = self::getOffset($sString, '$', $iOffset);

			if($iPos1 !== false)
			{
				if(($iPos2 === false) || ($iPos1 < $iPos2)) // Only detect quoted 'string', ignore $string
				{
					$sResult = '';

					for($i = ($iPos1 + 1); $i < self::getLength($sString); $i++)
					{
						$sChar = $sString[$i];

						if($sChar == '\\') // Escape Character
						{
							$sResult .= $sChar . $sQuote;
							$i++;
						}
						elseif($sChar == $sQuote)
						{
							return self::removeQuotes($sResult);
						}
						else
						{
							$sResult .= $sChar;
						}
					}
				}
			}

			return false;
		}

		public static function getSequence(string $sAlphaNum, ?bool $bReturnPrefix = null, ?bool $bReturnSuffix = null)
		{
			if(($bReturnPrefix === true) && ($bReturnSuffix === null))
			{
				$bReturnSuffix = true;
			}

			$aAlphaNum = preg_split('/([0-9]+)/', $sAlphaNum, -1, PREG_SPLIT_NO_EMPTY|PREG_SPLIT_DELIM_CAPTURE);

			$sPrefix = '';
			$sSequence = '';
			$sSuffix = '';

			foreach($aAlphaNum as $v)
			{
				if(is_numeric($v))
				{
					$sPrefix .= $sSequence . $sSuffix;
					$sSequence = $v;
					$sSuffix = '';
				}
				else
				{
					$sSuffix .= $v;
				}
			}

			if($sSuffix && is_empty($sPrefix) && is_empty($sSequence))
			{
				$sPrefix = $sSuffix;
				$sSequence = '0';
				$sSuffix = '';
			}

			// Check for leading zero
			$iSequenceLength = strlen($sSequence);

			if($iSequenceLength > 1)
			{
				$iSequence = intval($sSequence);
				$iNumberLength = strlen($iSequence + 1);

				$sPrefix .= str_repeat('0', $iSequenceLength - $iNumberLength);
			}

			if($bReturnPrefix && $bReturnSuffix)
			{
				return array($sPrefix, (int) $iSequence, $sSuffix);
			}
			elseif($bReturnPrefix)
			{
				return array($sPrefix, (int) $iSequence);
			}
			elseif($bReturnSuffix)
			{
				return array((int) $iSequence, $sSuffix);
			}
			else
			{
				return (int) $iSequence;
			}
		}

		public static function getSequenceNext(string $sAlphaNum)
		{
			list($sPrefix, $iSequence, $sSuffix) = self::getSequence($sAlphaNum, true, true);
			// print_r([$sAlphaNum, $sPrefix, $iSequence, $sSuffix]);

			return $sPrefix . ($iSequence + 1) . $sSuffix;
		}

		public static function getWords(string $sString, bool $bSort = false, bool $bUnique = false, bool $bLowerCase = false, bool $bReplaceAccents = false, bool $bFilterKeywords = true)
		{
			if($bReplaceAccents)
			{
				$sString = self::replaceAccents($sString);
				$sString = trim(preg_replace('/[^a-zA-Z0-9]+/', ';', $sString), ';');
			}
			else
			{
				$sString = trim(preg_replace('/[^a-zA-Z0-9àáâãäåæçèéêëðìíïñòóôõöùúûüýÿÀÁÂÃÄÅÆÇÈÉÊËÐÌÍÎÏÑÒÓÔÕÖ§ÙÚÛÜ$ÝŸ]+/', ';', $sString), ';');
			}

			if($bLowerCase)
			{
				$sString = clsString::toLowercase($sString);
			}

			$aWords = explode(';', $sString);

			if($bFilterKeywords)
			{
				$aWords = array_filter($aWords, 'clsSyntax::isKeyword');
			}

			if($bUnique)
			{
				$aWords = array_unique($aWords);
			}

			if($bSort)
			{
				sort($aWords);
			}

			return $aWords;
		}

		public static function hasBR(string $sString)
		{
			return (strpos($sString, '<br') !== false);
		}

		public static function hasLeftSlash(string $sString)
		{
			$sFirstChar = self::getFirstChar($sString);
			return (in_array($sFirstChar, array('\\', '/')) == true);
		}

		public static function hasRightSlash(string $sString)
		{
			$sLastChar = self::getLastChar($sString);
			return (in_array($sLastChar, array('\\', '/')) == true);
		}

		// Match a value to an array with values; like in_[]
		public static function inArray(string $sNeedle, array $aHaystack, bool $bCaseSensitive = false, string $sMatchType = 'full') // Match: FULL, START, END, SUB
		{
			if(self::isEqual($sMatchType, 'start')) // $aHaystack[k] starts with $sNeedle
			{
				foreach($aHaystack as $k => $v)
				{
					if(self::startsWith($v, $sNeedle, $bCaseSensitive))
					{
						return true;
					}
				}
			}
			elseif(self::isEqual($sMatchType, 'end')) // $aHaystack[k] ends with $sNeedle
			{
				foreach($aHaystack as $k => $v)
				{
					if(self::endsWith($v, $sNeedle, $bCaseSensitive))
					{
						return true;
					}
				}
			}
			elseif(self::isEqual($sMatchType, 'sub')) // $sNeedle in $aHaystack[k]
			{
				foreach($aHaystack as $k => $v)
				{
					if(self::contains($v, $sNeedle, $bCaseSensitive))
					{
						return true;
					}
				}
			}
			else // $sNeedle is $aHaystack[k]
			{
				foreach($aHaystack as $k => $v)
				{
					if(self::isEqual($v, $sNeedle, $bCaseSensitive))
					{
						return true;
					}
				}
			}

			return false;
		}

		// See if string is equal to another string
		public static function isEmpty(mixed $sString)
		{
			if(is_array($sString))
			{
				return empty($sString);
			}
			elseif(is_null($sString))
			{
				return true;
			}
			elseif(is_string($sString))
			{
				return ($sString === '');
			}

			return false;
		}

		// See if string is equal to another string
		public static function isEqual(string $sString, array|string $sCompare, bool $bCaseSensitive = false)
		{
			if(is_array($sCompare))
			{
				if($bCaseSensitive)
				{
					return (in_array($sString, $sCompare) == true);
				}

				foreach($sCompare as $sMatch)
				{
					if(self::compare($sString, $sMatch, true) === 0)
					{
						return true;
					}
				}

				return false;
			}

			return (self::compare($sString, $sCompare, $bCaseSensitive) === 0);
		}


		public static function isHidden(string $sString)
		{
			$sFirstChar = clsString::getSubstring($sString, 0, 1);
			return (in_array($sFirstChar, array('.', '_', '-')) == true);
		}

		// Limit the string to maximum number of characters
		public static function limit(string $sString, int $iMaxStringLength = 0, string $sStringEnd = '..')
		{
			if($iMaxStringLength > 0)
			{
				if(self::getLength($sString) > $iMaxStringLength)
				{
					return trim(self::getSubstring($sString, 0, $iMaxStringLength - self::getLength($sStringEnd))) . $sStringEnd;
				}
			}

			return $sString;
		}

		public static function getOffset(string $sHaystack, string $sNeedle, int $iOffset = 0, bool $bCaseSensitive = true)
		{
			return self::getOffsetLeft($sHaystack, $sNeedle, $iOffset, $bCaseSensitive);
		}

		public static function getOffsetLeft(mixed $sHaystack, string $sNeedle, int $iOffset = 0, bool $bCaseSensitive = true)
		{
			if(!is_string($sHaystack))
			{
				$sHaystack = '';
			}

			if($bCaseSensitive)
			{
				return mb_strpos($sHaystack, $sNeedle, $iOffset, STRING_ENCODING);
			}
			else
			{
				return mb_stripos($sHaystack, $sNeedle, $iOffset, STRING_ENCODING);
			}
		}

		public static function getOffsetRight(mixed $sHaystack, string $sNeedle, int $iOffset = 0, bool $bCaseSensitive = true)
		{
			if(!is_string($sHaystack))
			{
				$sHaystack = '';
			}

			if($bCaseSensitive)
			{
				return mb_strrpos($sHaystack, $sNeedle, $iOffset, STRING_ENCODING);
			}
			else
			{
				return mb_strripos($sHaystack, $sNeedle, $iOffset, STRING_ENCODING);
			}
		}

		public static function getSubstring(string $sString, int $iStart = 0, int|false $iLength = false)
		{
			$iStringLength = self::getLength($sString);

			if(($iLength === 0) || ($iStringLength === 0))
			{
				return '';
			}

			if($iStart < 0)
			{
				$iStart += $iStringLength;

				if($iStart < 0)
				{
					if($iLength === false)
					{
						return $sString;
					}
					elseif($iLength < 0)
					{
						$iStart = 0;
						$iLength += $iStringLength;
					}
					else
					{
						$iLength += $iStart;
						$iStart = 0;

						if($iLength <= 0)
						{
							return '';
						}
					}
				}
				else
				{
					if($iLength === false)
					{
						$iLength = ($iStringLength - $iStart);
					}
					elseif($iLength < 0)
					{
						$iLength += ($iStringLength - $iStart);
					}
				}
			}
			elseif($iLength === false)
			{
				$iLength = ($iStringLength - $iStart);
			}
			elseif($iLength < 0)
			{
				$iLength += ($iStringLength - $iStart);
			}

			return mb_substr('' . $sString, $iStart, $iLength, STRING_ENCODING);
		}

		public static function getYesOrNo(string $sYesOrNo)
		{
			if(is_true($sYesOrNo, false))
			{
				return 'Ja';
			}
			elseif(is_false($sYesOrNo, false))
			{
				return 'Nee';
			}

			return '';
		}

		public static function getYesOrNoOrUnknown(string $sYesOrNo)
		{
			if(is_empty($sYesOrNo))
			{
				return 'Onbekend';
			}
			elseif(is_true($sYesOrNo, false))
			{
				return 'Ja';
			}
			elseif(is_false($sYesOrNo, false))
			{
				return 'Nee';
			}

			return 'Onbekend';
		}

		public static function hasOffset(string $sHaystack, string $sNeedle, int $iOffset = 0, bool $bCaseSensitive = true)
		{
			return (self::getOffsetLeft($sHaystack, $sNeedle, $iOffset, $bCaseSensitive) !== false);
		}

		public static function mask(string $sString, int $iCount = 3, string $sMask = '*')
		{
			if(!is_strnum($sString))
			{
				return '';
			}

			$iLength = strlen(strval($sString));

			if($iLength > ($iCount * 2))
			{
				$sString = substr($sString, 0, $iCount) . str_repeat($sMask, $iLength - ($iCount * 2)) . substr($sString, $iLength - $iCount, $iCount);
			}

			return $sString;
		}

		public static function maskAll(string $sString, string $sMask = '*')
		{
			if(!is_strnum($sString))
			{
				return '';
			}

			$iLength = strlen(strval($sString));
			return str_repeat($sMask, $iLength);
		}

		public static function maskEmail(string $sEmail)
		{
			if(!is_strnum($sEmail))
			{
				return '';
			}

			$aEmail = explode('@', strval($sEmail));
			$iNameLength = strlen($aEmail[0]);
			$iDomainLength = strlen($aEmail[1]);

			if($iNameLength > 7)
			{
				$sEmail = static::mask($aEmail[0], 3);
			}
			elseif($iNameLength > 5)
			{
				$sEmail = static::mask($aEmail[0], 2);
			}
			else
			{
				$sEmail = static::mask($aEmail[0], 1);
			}

			$sEmail .= '@';

			if($iDomainLength > 7)
			{
				$sEmail .= static::mask($aEmail[1], 3);
			}
			elseif($iDomainLength > 5)
			{
				$sEmail .= static::mask($aEmail[1], 2);
			}
			else
			{
				$sEmail .= static::mask($aEmail[1], 1);
			}

			return $sEmail;
		}

		public static function maskPassword(string $sPhone)
		{
			return static::mask($sPhone, 0);
		}

		public static function maskPhone(string $sPhone)
		{
			return static::mask($sPhone, 3);
		}

		// Match $sString with any of the $aMatches, $aMatches may contain wildcards using '*'
		public static function matchAll(mixed $sString, array $aMatches)
		{
			if(is_string($sString))
			{
				foreach($aMatches as $sMatch)
				{
					if($sMatch && !preg_match('/' . str_replace('\*', '(.*)', preg_quote($sMatch, '/')) . '/i', $sString))
					{
						return false;
					}
				}
			}

			return true;
		}

		public static function matchAny(mixed $sString, array $aMatches)
		{
			if(is_string($sString))
			{
				foreach($aMatches as $sMatch)
				{
					if($sMatch && preg_match('/' . str_replace('\*', '(.*)', preg_quote($sMatch, '/')) . '/i', $sString))
					{
						return true;
					}
				}
			}

			return false;
		}

		public static function recrypt(string $sString, ?string $sPasswordOld = null, ?string $sPasswordNew = null, string $sEncryptionMethod = 'aes-256-gcm')
		{
			if(is_null($sPasswordOld))
			{
				$sPasswordOld = (defined('ENCRYPTION_PASS_OLD') ? ENCRYPTION_PASS_OLD : ENCRYPTION_PASS);
			}

			if(is_null($sPasswordNew))
			{
				$sPasswordNew = (defined('ENCRYPTION_PASS_NEW') ? ENCRYPTION_PASS_NEW : ENCRYPTION_PASS);
			}

			if($sData = static::decrypt($sString, $sPasswordOld))
			{
				return static::encrypt($sData, $sPasswordNew, $sEncryptionMethod);
			}

			clsDebug::quit('Cannot decrypt data.', __FILE__, __LINE__);
		}

		// Remove HTML tags
		public static function removeEmoticons(string $sString)
		{
			$sString = preg_replace('/[\x{1F600}-\x{1F64F}'
				. '\x{1F300}-\x{1F5FF}'
				. '\x{1F680}-\x{1F6FF}'
				. '\x{2600}-\x{26FF}'
				. '\x{2700}-\x{27BF}]+/u', '', $sString);

			return trim(preg_replace('/\s+/', ' ', $sString));
		}

		public static function removeHtml(string $sString)
		{
			return self::unescapeHtml(preg_replace('/<[a-z0-9!\/]([^>]*)>/i', ' ', $sString), true);
		}

		public static function removeParentheses(string $sString, int $iRepeat = 1)
		{
			for($i = 0; $i < $iRepeat; $i++)
			{
				$iOffset = strrpos($sString, ' (');

				if($iOffset === false)
				{
					break;
				}
				else
				{
					$sString = trim(self::getSubstring($sString, 0, $iOffset));
				}
			}

			return $sString;
		}

		public static function removeQuotes(string $sString)
		{
			$aCharacters = self::splitToBlocks($sString, 1);
			$bEscaped = false;
			$sResult = '';

			foreach($aCharacters as $i => $c)
			{
				if($bEscaped)
				{
					$sResult .= $c;
					$bEscaped = false;
				}
				elseif($c == '\\')
				{
					$bEscaped = true;
				}
				else
				{
					$sResult .= $c;
				}
			}

			return $sResult;
		}

		// Remove HTML tags
		public static function removeUbb(string $sString)
		{
			return self::unescapeHtml(preg_replace('/\[[a-z0-9!\/]([^\]]*)\]/i', ' ', $sString), true);
		}

		// Repeat a string a few time.
		public static function repeat(string $sString, int $iRepeat = 1)
		{
			$sData = '';

			for($i = 0; $i < $iRepeat; $i++)
			{
				$sData .= $sString;
			}

			return $sData;
		}

		// Replace {tags}
		public static function replace(array|string $aNeedle, array|string $aReplace, string $sHaystack, bool $bCaseSensitive = true)
		{
			if($bCaseSensitive)
			{
				return str_replace($aNeedle, $aReplace, strval($sHaystack));
			}
			else
			{
				return str_ireplace($aNeedle, $aReplace, strval($sHaystack));
			}
		}

		// Replace some special characters with alphabetical alternatives
		public static function replaceAccents(string $sString)
		{
			$aSearch = explode('|', ACCENTS_SEARCH);
			$aReplace = explode('|', ACCENTS_REPLACE);
			return self::replace($aSearch, $aReplace, $sString);
		}

		// Strips all punctuations.
		public static function replacePunctuation(string $sString, string $sReplace = '')
		{
			return preg_replace('/[^a-zA-Z0-9\\s]+/', $sReplace, $sString);
		}

		public static function setLeftSlash(string $sString, bool $bSlash = true)
		{
			$sFirstChar = self::getFirstChar($sString);

			if($bSlash) // Add slash
			{
				if(in_array($sFirstChar, array('\\', '/')))
				{
					return $sString;
				}

				return '/' . $sString;
			}
			else // Remove slash
			{
				if(!in_array($sFirstChar, array('\\', '/')))
				{
					return $sString;
				}

				return self::getSubstring($sString, 1);
			}
		}

		public static function setQuotes(string $sString, string|bool $bQuotes = false, bool $bTrim = false, bool $bStrict = false)
		{
			if($bTrim)
			{
				$sString = trim($sString);
			}

			$sFirstChar = self::getFirstChar($sString);
			$sLastChar = self::getLastChar($sString);

			if($bQuotes) // Add quotes
			{
				// Compare with 'single quote', 'double quote' and 'backtick'
				if(in_array($sFirstChar, array('\'', '"', '`')) && ($sFirstChar == $sLastChar)) // Already quoted
				{
					if($bStrict) // Replace current quotes with requested quotes
					{
						$sString = self::getSubstring($sString, 1, -1);

						if($bTrim)
						{
							$sString = trim($sString);
						}
					}
					else // Allow current quotes
					{
						return $sString;
					}
				}

				$sRequestedQuote = '\'';

				// Compare with 'single quote', 'double quote' and 'backtick'
				if(is_string($bQuotes) && in_array($bQuotes, array('\'', '"', '`')))
				{
					$sRequestedQuote = $bQuotes;
				}

				return $sRequestedQuote . $sString . $sRequestedQuote;
			}
			else // Remove quotes
			{
				// Compare with 'single quote', 'double quote' and 'backtick'
				if(in_array($sFirstChar, array('\'', '"', '`')) && ($sFirstChar == $sLastChar)) // Found quotes
				{
					$sString = self::getSubstring($sString, 1, -1);

					if($bTrim)
					{
						$sString = trim($sString);
					}
				}

				return $sString;
			}
		}

		public static function setRightSlash(string $sString, bool $bSlash = true)
		{
			$sLastChar = self::getLastChar($sString);

			if($bSlash) // Add slash
			{
				if(in_array($sLastChar, array('\\', '/')))
				{
					return $sString;
				}

				return $sString . '/';
			}
			else // Remove slash
			{
				if(!in_array($sLastChar, array('\\', '/')))
				{
					return $sString;
				}

				return self::getSubstring($sString, 0, -1);
			}
		}

		public static function setSlash(string $sString, bool $bLeftSlash = false, bool $bRightSlash = false)
		{
			$sString = self::setLeftSlash($sString, $bLeftSlash);
			$sString = self::setRightSlash($sString, $bRightSlash);

			return $sString;
		}

		public static function slugToTitle(string $sString)
		{
			return ucwords(str_replace(['-', '_', '.'], ' ', $sString));
		}

		public static function split(string $sString, mixed $aSplitters = [], bool $bCaptureSplitters = true)
		{
			$aSplittedString = [];

			if(is_string($aSplitters) && self::getLength($aSplitters))
			{
				$aSplitters = array($aSplitters);
			}
			elseif(!is_array($aSplitters))
			{
				return self::splitToChars($sString);
			}

			while(self::getLength($sString))
			{
				$iSplitOffset = false;
				$iSplitLength = 0;

				foreach($aSplitters as $sSplit)
				{
					$iOffset = self::getOffset($sString, $sSplit);

					if($iOffset !== false)
					{
						if(($iSplitOffset === false) || ($iSplitOffset > $iOffset) || (($iSplitOffset == $iOffset) && ($iSplitLength < self::getLength($sSplit))))
						{
							$iSplitOffset = $iOffset;
							$iSplitLength = self::getLength($sSplit);
						}
					}
				}

				if($iSplitOffset === false)
				{
					$aSplittedString[] = $sString;
					$sString = '';
				}
				else
				{
					$aSplittedString[] = self::getSubstring($sString, 0, $iSplitOffset);

					if($bCaptureSplitters)
					{
						$aSplittedString[] = self::getSubstring($sString, $iSplitOffset, $iSplitLength);
					}

					$sString = self::getSubstring($sString, $iSplitOffset + $iSplitLength);
				}
			}

			return $aSplittedString;
		}

		public static function splitAddress(mixed $sAddress)
		{
			$aResult = null;

			if(is_string($sAddress) && strlen($sAddress))
			{
				if($aAddress = explode(' ', trim(str_replace(['	', '  '], ' ', $sAddress))))
				{
					$aResult = ['', '', '']; // Street, number, unit

					if(preg_match('/\s([0-9]+)([a-zA-Z0-9]+)$/', $sAddress)) // .. street numberunit
					{
						$s = array_pop($aAddress);
						$i = intval($s);
						$u = substr($s, strlen(strval($i)));

						$aResult[0] = implode(' ', $aAddress);
						$aResult[1] = $i;
						$aResult[2] = $u;
					}
					elseif(preg_match('/\s([0-9]+)[\-]([a-zA-Z0-9]+)$/', $sAddress)) // .. street number-unit
					{
						$a = explode('-', array_pop($aAddress));

						$aResult[0] = implode(' ', $aAddress);
						$aResult[1] = $a[0];
						$aResult[2] = $a[1];
					}
					elseif(preg_match('/\s([0-9]+)[\.]([a-zA-Z0-9]+)$/', $sAddress)) // .. street number.unit
					{
						$a = explode('-', array_pop($aAddress));

						$aResult[0] = implode(' ', $aAddress);
						$aResult[1] = $a[0];
						$aResult[2] = $a[1];
					}
					elseif(preg_match('/\s([0-9]+)[\/]([a-zA-Z0-9]+)$/', $sAddress)) // .. street number/unit
					{
						$a = explode('/', array_pop($aAddress));

						$aResult[0] = implode(' ', $aAddress);
						$aResult[1] = $a[0];
						$aResult[2] = $a[1];
					}
					elseif(preg_match('/\s([0-9]+)[ ]([a-zA-Z0-9]+)$/', $sAddress)) // .. street number unit
					{
						$aResult[2] = array_pop($aAddress);
						$aResult[1] = array_pop($aAddress);
						$aResult[0] = implode(' ', $aAddress);
					}
					elseif(preg_match('/\s([0-9]+)$/', $sAddress)) // street number
					{
						$s = array_pop($aAddress);

						$aResult[0] = implode(' ', $aAddress);
						$aResult[1] = intval($s);
						$aResult[2] = '';
					}
					else
					{
						$aResult[0] = $sAddress;
						$aResult[1] = '';
						$aResult[2] = '';
					}
				}
				else
				{
					$aResult[0] = $sAddress;
					$aResult[1] = '';
					$aResult[2] = '';
				}
			}

			return $aResult;
		}

		public static function splitByChar(string $sText, string $sChar, ?string $sGlue = null, bool $bTrim = true)
		{
			$aParts = [];
			$a = preg_split('/([\r\n][' . preg_quote($sChar) . ']{3,}[\r\n])/', $sText);

			foreach($a as $s)
			{
				if($bTrim)
				{
					$s = trim($s);
				}

				if($s !== '')
				{
					$aParts[] = $s;
				}
			}

			if(is_string($sGlue))
			{
				return implode($sGlue, $aParts);
			}

			return $aParts;
		}

		public static function splitCamelCase(mixed $sCamelCase)
		{
			$aWords = [];

			if(is_string($sCamelCase) && strlen($sCamelCase))
			{
				$sBuffer = '';
				$aMatches = [];

				if(preg_match_all('/([A-Z][a-z0-9]+)|([A-Za-z0-9])/', trim($sCamelCase), $aMatches))
				{
					$aWords = [];

					foreach($aMatches[0] as $sMatch)
					{
						if(strlen($sMatch) > 1)
						{
							if(strlen($sBuffer))
							{
								$aWords[] = $sBuffer;
								$sBuffer = '';
							}

							$aWords[] = $sMatch;
						}
						elseif(preg_match('/^[a-zA-Z0-9]$/', $sMatch))
						{
							$sBuffer .= $sMatch;
						}
						elseif(strlen($sBuffer))
						{
							$aWords[] = $sBuffer;
							$sBuffer = '';
						}
					}

					if(strlen($sBuffer))
					{
						$aWords[] = $sBuffer;
					}
				}
			}

			return $aWords;
		}

		// Split an emailaddress
		public static function splitEmail(string $sEmail, bool $bRemoveAt = false)
		{
			$a = explode('@', $sEmail);

			if(sizeof($a) === 2)
			{
				$aEmail = [];
				$aEmail[] = self::toLowercase($a[0]);

				if(!$bRemoveAt)
				{
					$aEmail[] = '@';
				}

				$aEmail[] = self::toLowercase($a[1]);

				return $aEmail;
			}

			return null;
		}

		// Split a string into blocks
		public static function splitToBlocks(string $sString, int $iBlockLength = 1)
		{
			$aArray = [];

			while(self::getLength($sString) > $iBlockLength)
			{
				$aArray[] = self::getSubstring($sString, 0, $iBlockLength);
				$sString = self::getSubstring($sString, $iBlockLength);
			}

			$aArray[] = $sString;

			return $aArray;
		}

		public static function splitToChars(mixed $sString)
		{
			if(is_string($sString) || is_numeric($sString))
			{
				return preg_split('//u', strval($sString), -1, PREG_SPLIT_NO_EMPTY);
			}

			return [];
		}

		// See if string starts with another string
		public static function startsWith(string $sHaystack, string $sNeedle, bool $bCaseSensitive = false)
		{
			$sMatch = self::getSubstring($sHaystack, 0, self::getLength($sNeedle));
			return self::isEqual($sMatch, $sNeedle, $bCaseSensitive);
		}

		// Add a HTML tag to first word in string
		public static function tagFirstWord(string $sString, string $sHtmlTag = 'em', string|false $sHtmlAttributes = false)
		{
			$iOffset = self::getOffset($sString, ' ');

			if($iOffset === false)
			{
				$sData = '<' . $sHtmlTag . ($sHtmlAttributes ? ' ' . $sHtmlAttributes : '') . '>' . self::escapeHtml($sString) . '</' . $sHtmlTag . '>';
			}
			else
			{
				$sData = '<' . $sHtmlTag . ($sHtmlAttributes ? ' ' . $sHtmlAttributes : '') . '</' . $sHtmlTag . '>' . self::escapeHtml(self::getSubstring($sString, $iOffset));
			}

			return $sData;
		}

		public static function toAddress(array|string|null $sStreet = null, ?string $sNumber = null, ?string $sUnit = null, ?string $sPostalcode = null, ?string $sCity = null, ?string $sRegion = null, ?string $sCountry = null, ?string $sMunicipality = null)
		{
			if($sStreet && is_array($sStreet))
			{
				$aAddress = $sStreet;

				$sStreet = ($aAddress['address_street'] ?? null);
				$sNumber = ($aAddress['address_number'] ?? null);
				$sUnit = ($aAddress['address_unit'] ?? null);	
				$sPostalcode = ($aAddress['address_postalcode'] ?? null);
				$sCity = ($aAddress['address_city'] ?? null);
				$sRegion = ($aAddress['address_region'] ?? null);
				$sCountry = ($aAddress['address_country'] ?? $aAddress['address_country_name'] ?? null);
				$sMunicipality = ($aAddress['address_municipality'] ?? null);
			}

			$sAddress = '';

			if($sMunicipality)
			{
				if($sCity)
				{
					if(strcasecmp($sCity, $sMunicipality)) // Not equal
					{
						$sCity .= ' (' . $sMunicipality . ')';
					}
				}
				else
				{
					$sCity = $sMunicipality;
				}
			}

			if($sStreet)
			{
				$sAddress .= $sStreet;

				if($sNumber)
				{
					$sAddress .= ' ' . $sNumber;

					if($sUnit)
					{
						$sAddress .= ' ' . $sUnit;
					}
				}

				if($sPostalcode && $sCity)
				{
					$sAddress .= CRLF . $sPostalcode . ', ' . $sCity;
				}
				elseif($sPostalcode)
				{
					$sAddress .= CRLF . $sPostalcode;
				}
				elseif($sCity)
				{
					$sAddress .= CRLF . $sCity;
				}
			}
			elseif($sPostalcode)
			{
				$sAddress .= $sPostalcode;

				if($sNumber)
				{
					$sAddress .= ' ' . $sNumber;

					if($sUnit)
					{
						$sAddress .= ' ' . $sUnit;
					}
				}

				if($sCity)
				{
					$sAddress .= CRLF . $sCity;
				}
			}

			if($sRegion)
			{
				$sAddress .= CRLF . $sRegion;
			}

			if($sCountry)
			{
				$sAddress .= CRLF . $sCountry;
			}

			return $sAddress;
		}

		public static function toArray(mixed $sString, string|false $sSeperator = false)
		{
			if(is_array($sString))
			{
				return $sString;
			}
			elseif(is_numeric($sString))
			{
				return array($sString);
			}
			elseif(is_string($sString))
			{
				if(clsSyntax::isJson($sString))
				{
					return clsJson::toArray($sString);
				}
				elseif(clsSyntax::isSerialize($sString))
				{
					return clsSerialize::toArray($sString);
				}
				elseif(clsSyntax::isCsvstring($sString))
				{
					return clsCsvstring::toArray($sString, $sSeperator);
				}
				elseif(clsSyntax::isCsv($sString))
				{
					return clsCsv::toArray($sString, $sSeperator);
				}
				elseif($sSeperator && is_string($sSeperator))
				{
					return clsCsvstring::toArray($sString, $sSeperator);
				}
				elseif(strpos($sString, '|') !== false)
				{
					return clsCsvstring::toArray($sString, '|');
				}
				elseif(strpos($sString, ';') !== false)
				{
					return clsCsvstring::toArray($sString, ';');
				}
				elseif(strpos($sString, ',') !== false)
				{
					return clsCsvstring::toArray($sString, ',');
				}
				else
				{
					return array($sString);
				}
			}

			return [];
		}

		// Remove all characters above ASCII 127 and control characters (except \t, \r, \n)
		public static function toAscii(string $sString, bool $bStrict = false)
		{
			if($bStrict === false)
			{
				$sString = self::replaceAccents($sString);

				// Repair some 127+ charachters used by office.
				$aSearch = array(' ', '‚', '„', '…', 'ˆ', '‹', '‘', '’', '“', '”', '–', '—', '›', '¦', '¨', '«', '­', '¯', '±', '²', '³', '´', '·', '¸', '»', '¼', '½', '¾');
				$aReplace = array(' ', ',', '"', '...', '^', '<', '\'', '\'', '"', '"', '-', '-', '>', '|', '"', '<<', '-', '-', '+/-', '2', '3', '\'', '.', ',', '>>', '1/4', '1/2', '3/4');
				$sString = self::replace($aSearch, $aReplace, $sString);
			}

			$sString = preg_replace('/[^0-9A-Za-z\\s!"#\$%&\'\(\)\*\+,\-\.\/:;<=>\?@\[\\\]\^_`\{\|\}~]/', '', $sString);
			return $sString;
		}

		public static function toCamelCase(mixed $sString)
		{
			$sResult = '';

			if(is_string($sString) && strlen($sString))
			{
				if($aWords = explode('-', self::toSlug($sString)))
				{
					foreach($aWords as $sWord)
					{
						$sResult .= ucfirst(strtolower($sWord));
					}
				}
			}

			return $sResult;
		}

		public static function toCleancase(?string $sString)
		{
			// To many uppercase?
			$sUppercase = preg_replace('/([^A-Z]+)/', '', $sString);

			if(strlen($sUppercase) >= (strlen($sString) / 4))
			{
				$sString = mb_convert_case($sString ?? '', MB_CASE_LOWER, STRING_ENCODING);
				$sString = ucwords($sString);
			}
			else
			{
				$sString = ucfirst($sString);
			}

			return $sString;
		}

		public static function toCode(string $sString, bool $bForceCase = true)
		{
			$sString = self::replaceAccents($sString);

			if($bForceCase === true)
			{
				$sString = self::toUppercase($sString);
			}
			elseif($bForceCase === false)
			{
				$sString = self::toLowercase($sString);
			}

			$sString = preg_replace('/[^a-zA-Z0-9]+/', '_', $sString);
			$sString = trim($sString, '_');

			return $sString;
		}

		public static function toDate(string $sString)
		{
			return clsDate::toDate($sString);
		}

		public static function toDateTime(string $sString)
		{
			return clsDateTime::toDateTime($sString);
		}

		public static function toDecimal(string $sString, int|false $iDecimals = false, bool $bStrict = true)
		{
			return self::toFloat($sString, $iDecimals, $bStrict);
		}

		public static function toFileName(string $sString, bool $bSlashes = false)
		{
			$sString = self::replaceAccents($sString);
			$sString = self::toLowercase($sString);

			return preg_replace('/[^a-zA-Z0-9\.' . ($bSlashes ? '\\/' : '') . ']+/', '-', $sString);
		}


		public static function toFloat(mixed $sString, string|int|false $iDecimals = false, bool $bStrict = true)
		{
			$fValue = 0;

			if(is_float($sString) || is_int($sString))
			{
				$fValue = $sString;
			}
			elseif(is_string($sString))
			{
				if($bStrict === false)
				{
					$sString = preg_replace('/[^0-9\.\,\-]+/', '', $sString);
				}

				$iComma = strpos($sString, ',');
				$iPeriod = strpos($sString, '.');

				if(($iComma !== false) && ($iPeriod !== false))
				{
					if($iComma < $iPeriod) // American Notation: 1,000,000.00
					{
						$sString = self::replace(',', '', $sString);
					}
					else // Europe Notation: 1.000.000,00
					{
						$sString = self::replace('.', '', $sString);
					}
				}

				// Fix decimal sign
				$sString = self::replace(',', '.', $sString);

				if(is_numeric($sString))
				{
					$iRound = (($iDecimals === false) ? 8 : $iDecimals);
					$sValue = strval(round($sString * pow(10, $iRound)));

					$fValue = floatval(substr($sValue, 0, strlen($sValue) - $iRound) . '.' . substr($sValue, 0 - $iRound));
				}
			}

			if(is_numeric($iDecimals))
			{
				$fValue = round($fValue, $iDecimals);
			}

			return $fValue;
		}

		public static function toHash(mixed $sString, string|false $sHashMethod = false, string|false $sHashSalt = false)
		{
			if(!is_string($sString))
			{
				$sString = json_encode($sString);
			}

			if(($sHashMethod === false) || (is_string($sHashMethod) && ($sHashMethod == 'hash')))
			{
				if(defined('HASH_METHOD') && is_string(HASH_METHOD))
				{
					$sHashMethod = HASH_METHOD;
				}
				else
				{
					$sHashMethod = 'SHA512';
				}
			}

			if($sHashSalt === false)
			{
				if(defined('HASH_SALT') && is_string(HASH_SALT))
				{
					$sHashSalt = HASH_SALT;
				}
				else
				{
					$sHashSalt = '';
				}
			}

			if($sHashMethod == 'b64')
			{
				return base64_encode($sHashSalt . $sString);
			}
			elseif($sHashMethod == 'md5')
			{
				return md5($sHashSalt . $sString);
			}

			return hash($sHashMethod, $sHashSalt . $sString);
		}

		public static function toHtml(string $sString)
		{
			$sString = clsString::fixCRLF($sString);
			$sHtml = clsString::escapeHtml($sString);

			$sHtml = str_replace("&NewLine;", '<br>', $sHtml);
			// $sHtml = str_replace("\r\n", "<br>", $sHtml);

			return $sHtml;
		}

		public static function toIban(string $sString)
		{
			$sString = strtoupper($sString);
			$sString = preg_replace('/([^0-9A-Z]+)/', '', $sString);
			return $sString;
		}

		public static function toId(string $sString)
		{
			$sString = self::toSlug($sString);
			return str_replace('-', '_', $sString);
		}

		public static function toIndex(string $sChar, int $iCorrection = 0)
		{
			$aIndexes = array('a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5, 'f' => 6, 'g' => 7, 'h' => 8, 'i' => 9, 'j' => 10, 'k' => 11, 'l' => 12, 'm' => 13, 'n' => 14, 'o' => 15, 'p' => 16, 'q' => 17, 'r' => 18, 's' => 19, 't' => 20, 'u' => 21, 'v' => 22, 'w' => 23, 'x' => 24, 'y' => 25, 'z' => 26);

			$sChar = self::toLowercase(self::getFirstChar($sChar));

			if(isset($aIndexes[$sChar]))
			{
				return ($aIndexes[$sChar] + $iCorrection);
			}

			return 0;
		}

		public static function toInt(string $sString, int|false $iDecimals = false, bool $bStrict = true)
		{
			return self::toInteger($sString, $iDecimals, $bStrict);
		}

		public static function toInteger(?string $sString, int|false $iDecimals = false, bool $bStrict = true)
		{
			if(is_null($sString))
			{
				return 0;
			}
			elseif($bStrict && (is_int($iDecimals) || !$iDecimals))
			{
				$iValue = 0;

				if(preg_match('/^[\-]?[0-9]+([\.,][0-9]+)?$/', $sString ?? ''))
				{
					$iValue = round(self::replace(',', '.', $sString));
				}

				return $iValue;
			}
			else
			{
				$sString = preg_replace('/([^0-9]+)/', '', $sString ?? '');
				return intval($sString);
			}
		}

		public static function toIp(string $sString)
		{
			$sIp = '';

			if(in_array($sString, array('127.0.0.1', '::1', 'localhost')))
			{
				$sIp = '127.0.0.1';
			}
			elseif(clsSyntax::isIp($sString))
			{
				if(strpos($sString, '.')) // IP4
				{
					$aIp = explode('.', $sString);

					foreach($aIp as $i => $v)
					{
						$sIp .= ($i ? '.' : '') . intval($v);
					}
				}
				else // IP6
				{
					$aIp = explode(':', $sString);
					$iBlockLength = sizeof($aIp);

					foreach($aIp as $i => $v)
					{
						if($v === '')
						{
							$sIp .= str_repeat(':0000', 9 - $iBlockLength);
						}
						else
						{
							$sIp .= ($i ? ':' : '') . clsString::fill('', $v, '0', 4);
						}
					}

				}
			}

			return $sIp;
		}

		public static function toLanguageCode(mixed $sLanguageCode)
		{
			$aLanguageCodes = [
				'en' => 'en-us',
				'en-au' => 'en-us',
				'en-gb' => 'en-us',
				'en-uk' => 'en-us',
				'gb' => 'en-us',
				'uk' => 'en-us',
				'us' => 'en-us',
			];

			if($sLanguageCode && is_string($sLanguageCode))
			{
				$sLanguageCode = str_replace('_', '-', strtolower($sLanguageCode));
				$aLanguageNames = clsOptions::getLanguageNames();

				if(array_key_exists($sLanguageCode, $aLanguageCodes))
				{
					return $aLanguageCodes[$sLanguageCode];
				}

				if(preg_match('/^[a-z]{2,2}-[a-z]{2,2}$/', $sLanguageCode))
				{
					if(array_key_exists($sLanguageCode, $aLanguageNames))
					{
						return $aLanguageNames[$sLanguageCode];
					}
				}
				elseif(preg_match('/^[a-z]{2,2}$/', $sLanguageCode))
				{
					$sLanguageCode .= '-';

					foreach($aLanguageNames as $k => $v)
					{
						if($sLanguageCode == substr($k, 0, 3))
						{
							return $v['code'];
						}
					}
				}
			}

			return null;
		}

		public static function toLowercase(?string $sString)
		{
			return mb_convert_case($sString ?? '', MB_CASE_LOWER, STRING_ENCODING);
		}

		public static function toPassword(mixed $sString, string|bool $sEncryptionPassword = false)
		{
			if($sString && is_string($sString) && (strlen($sString) >= 6))
			{
				if(strlen($sString) > 30) // Hashed or Encrypted
				{
					if(clsSyntax::isEncrypted($sString))
					{
						if($sEncryptionPassword)
						{
							if($sPassword = clsString::decrypt($sString, (($sEncryptionPassword === true) ? ENCRYPTION_PASS : $sEncryptionPassword)))
							{
								$sString = $sPassword;
							}
							else
							{
								return 'Invalid';
							}
						}
						else
						{
							return 'Encrypted';
						}
					}
					else
					{
						return 'Hashed';
					}
				}

				return substr($sString, 0, 2) . str_repeat('*', strlen($sString) - 4) . substr($sString, -2, 2);
			}

			return $sString;
		}

		public static function toName(?string $sFirstName = null, ?string $sMiddleName = null, ?string $sLastName = null)
		{
			$sName = '';

			if($sFirstName && is_string($sFirstName))
			{
				$sName = ucfirst($sFirstName);

				if($sLastName && is_string($sLastName))
				{
					if($sMiddleName && is_string($sMiddleName))
					{
						if($sName)
						{
							$sName .= ' ';
						}

						$sName .= $sMiddleName;
					}

					if($sName)
					{
						$sName .= ' ';
					}

					$sName .= ucfirst($sLastName);
				}
			}
			elseif($sLastName && is_string($sLastName))
			{
				$sName .= ucfirst($sLastName);

				if($sMiddleName && is_string($sMiddleName))
				{
					$sName .= ', ' . $sMiddleName;
				}
			}

			return $sName;
		}

		// Convert phone number to 31612345678
		public static function toPhone(?string $sString, string|bool $bUserFriendly = false)
		{
			if(empty($sString))
			{
				return '';
			}

			$sString = trim($sString);

			if(self::getSubstring($sString, 0, 2) == '00')
			{
				$sString = self::getSubstring($sString, 2);
			}
			elseif(self::getSubstring($sString, 0, 1) == '0')
			{
				$sString = '31' . self::getSubstring($sString, 1);
			}
			elseif(self::getSubstring($sString, 0, 1) == '+')
			{
				$sString = self::getSubstring($sString, 1);
			}

			$sString = str_replace('(0)', '', $sString);
			$sString = preg_replace('/([^0-9]+)/', '', $sString);

			if($bUserFriendly)
			{
				if(!is_bool($bUserFriendly) && is_string($bUserFriendly) && !is_one($bUserFriendly))
				{
					$sString = $bUserFriendly . $sString;
				}
				elseif(self::getSubstring($sString, 0, 2) == '31')
				{
					$sString = '0' . self::getSubstring($sString, 2);
				}
				else
				{
					$sString = '+' . $sString;
				}
			}

			return $sString;
		}

		public static function toPlural(string $sWord, bool $bMatchCase = true)
		{
			$aExceptions = ['child' => 'children', 'deer' => 'deer', 'foot' => 'feet', 'goose' => 'geese', 'louse' => 'lice', 'man' => 'men', 'mouse' => 'mice', 'sheep' => 'sheep', 'survey' => 'surveys', 'tooth' => 'teeth', 'woman' => 'women'];

			$sResult = '';

			foreach($aExceptions as $k => $v)
			{
				if(strcasecmp($sWord, $k) === 0)
				{
					$sResult = $v;
				}
			}

			if(!strlen($sResult))
			{
				$sLastChar = substr($sWord, -1, 1);

				if($sLastChar === 'o')
				{
					$sResult = $sWord . 'es';
				}
				elseif($sLastChar === 's')
				{
					$sResult = $sWord . 'es';
				}
				elseif($sLastChar === 'x')
				{
					$sResult = $sWord . 'es';
				}
				elseif($sLastChar === 'y')
				{
					$sResult = substr($sWord, 0, -1) . 'ies';
				}
				else
				{
					$sResult = $sWord . 's';
				}
			}

			if($bMatchCase && strlen($sResult))
			{
				if(strtoupper($sWord) === $sWord)
				{
					return strtoupper($sResult);
				}
				elseif(ucwords($sWord) === $sWord)
				{
					return ucwords($sResult);
				}
				elseif(ucfirst($sWord) === $sWord)
				{
					return ucfirst($sResult);
				}
			}

			return $sResult;
		}

		// Convert phone number to 31612345678
		public static function toPostalCode(mixed $sString, string|false $sCountryCode = false)
		{
			if(!empty($sString) && is_string($sString))
			{
				if((is_false($sCountryCode) || ($sCountryCode == 'NL')) && clsSyntax::isPostalCode($sString, 'NL')) // 9999XX
				{
					return str_replace('_', '', clsString::toCode($sString));
				}
				elseif((is_false($sCountryCode) || ($sCountryCode == 'UK')) && clsSyntax::isPostalCode($sString, 'UK')) // ABC-123
				{
					return str_replace('_', '-', clsString::toCode($sString));
				}
				elseif(clsSyntax::isPostalCode($sString, $sCountryCode)) // 9999??
				{
					return clsString::toUppercase($sString);
				}
			}
			elseif(is_numeric($sString))
			{
				return $sString;
			}

			return '';
		}

		// Convert string into serial
		public static function toSerial(string $sString, int $iBlockLength = 4, string $sSeperator = '-')
		{
			$sString = self::replaceAccents($sString);
			$sString = self::toUppercase($sString);
			$sString = preg_replace('/[^a-zA-Z0-9]+/', '', $sString);

			return implode($sSeperator, self::splitToBlocks($sString, $iBlockLength));
		}

		public static function toSlug(string $sString, mixed $aCustomChars = [], string $sReplace = '-')
		{
			$sString = self::replaceAccents($sString);
			$sString = self::toLowercase($sString);
			$sRegex = '/[^a-zA-Z0-9]+/';

			if(is_array($aCustomChars))
			{
				$sRegex = '/[^a-z0-9' . clsString::escapeRegex(implode('', $aCustomChars)) . ']+/';
			}
			elseif(is_string($aCustomChars))
			{
				$sRegex = '/[^a-z0-9' . clsString::escapeRegex($aCustomChars) . ']+/';
			}
			elseif($aCustomChars === true)
			{
				$sRegex = '/[^a-z0-9' . clsString::escapeRegex(implode('', ['\\', '.'])) . ']+/';
			}

			return trim(preg_replace($sRegex, $sReplace, $sString), $sReplace);
		}

		public static function toTime(string $sString)
		{
			return clsTime::toTime($sString);
		}

		public static function toTimestamp(string $sString)
		{
			return clsTimestamp::toTimestamp($sString);
		}

		// Fix commen conversion problems between ISO-8859-15 and UTF8
		public static function toUnicode(mixed $sString)
		{
			if(is_string($sString))
			{
				$sEncoding = mb_detect_encoding($sString, STRING_ENCODINGS_CSV);

				if(in_array($sEncoding, ['ISO-8859-1', 'ISO-8859-15'])) // Do not convert when ASCII or UTF-8
				{
					$sString = mb_convert_encoding($sString, 'UTF-8', $sEncoding);
				}
			}

			return $sString;
		}

		public static function toUppercase(?string $sString)
		{
			return mb_convert_case($sString ?? '', MB_CASE_UPPER, STRING_ENCODING);
		}

		public static function toVat(string $sString)
		{
			$sString = strtoupper($sString);
			$sString = preg_replace('/([^0-9A-Z\.]+)/', '', $sString);
			return $sString;
		}

		public static function trimLines(string $sString, $xReplaceNewLines = false)
		{
			$aLines = explode("\n", self::replace(["\r\n", "\r"], "\n", trim($sString)));
			$sString = '';
			$bNewLine = false;

			foreach($aLines as $sLine)
			{
				if($bNewLine)
				{
					$sString .= ($xReplaceNewLines === true) ? "\r\n" : strval($xReplaceNewLines);
				}

				$sString .= trim($sLine);
				$bNewLine = !is_falnul($xReplaceNewLines);
			}

			return trim($sString);
		}

		// Unescape escaped HTML
		public static function unescapeHtml(string $sString)
		{
			// Fix for html_entity_decode bug
			// echo 'ASCII: ' + ord(html_entity_decode("&nbsp;", ENT_COMPAT | ENT_HTML5, STRING_ENCODING)); // Output 'ASCII: 194' instead of 'ASCII: 32'
			$sString = str_replace('&nbsp;', ' ', $sString);

			return html_entity_decode($sString, ENT_COMPAT | ENT_HTML5, STRING_ENCODING);
		}

		// Unescape XML characters from a string
		public static function unescapeXml(string $sString, bool $bExtended = false)
		{
			if($bExtended)
			{
				$sString = trim($sString);

				// Look for ]]]]><![CDATA[>
				$sString = self::replace(']]]]><![CDATA[>', ']]>', $sString);

				// Look for <![CDATA[ ... ]]>
				if((strcasecmp(self::getSubstring($sString, 0, 9), '<![CDATA[') === 0) && (strcasecmp(self::getSubstring($sString, -3), ']]>') === 0))
				{
					$sString = trim(self::getSubstring($sString, 9, -3));
				}

				// Replace common strange codes
				$sString = self::replace(array('&apos;', '&#8217;'), array('\'', '\''), $sString);
				$sString = self::replace(array('&#xa;', '&#xd;', '&#xA;', '&#xD;'), array("\n", "\r", "\n", "\r"), $sString);

				// Reverse basic encoding
				$sString = self::unescapeHtml($sString);
			}
			else
			{
				$sString = self::replace(array('&lt;', '&gt;', '&quot;', '&amp;', '&apos;', '&#xa;', '&#xd;', '&#xA;', '&#xD;'), array('<', '>', '"', '&', '\'', "\n", "\r", "\n", "\r"), $sString);
			}

			// Fix common ASCII & UTF8 errors
			// $sString = self::fixAscii($sString);
			// $sString = clsString::fixUtf8($sString);
			
			return $sString;
		}
	}
