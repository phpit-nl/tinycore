<?php

	class clsCsv
	{
		public static function getColumnIndexByLabel(array &$aCsvData, mixed $sLabel)
		{
			if(!empty($aCsvData[0]) && is_array($aCsvData[0]))
			{
				foreach($aCsvData[0] as $iColumnIndex => $sColumnLabel)
				{
					if(is_string($sLabel))
					{
						if($sLabel == $sColumnLabel)
						{
							return $iColumnIndex;
						}
					}
					elseif(is_array($sLabel))
					{
						foreach($sLabel as $v)
						{
							if($v == $sColumnLabel)
							{
								return $iColumnIndex;
							}
						}
					}
				}
			}

			return null;
		}

		public static function getLabels(array &$aCsvData)
		{
			$aLabels = [];

			if(!empty($aCsvData[0]) && is_array($aCsvData[0]))
			{
				foreach($aCsvData[0] as $iColumnIndex => $sColumnLabel)
				{
					if(empty($sColumnLabel))
					{
						$aLabels[$iColumnIndex] = clsInt::toUppercase($iColumnIndex);
					}
					else
					{
						$aLabels[$iColumnIndex] = trim($sColumnLabel);
					}
				}
			}

			return $aLabels;
		}

		public static function getLabelSelectOptions(array &$aCsvData)
		{
			$aOptions = [];

			if(!empty($aCsvData[0]) && is_array($aCsvData[0]))
			{
				foreach($aCsvData[0] as $iColumnIndex => $sColumnLabel)
				{
					if(empty($sColumnLabel))
					{
						$aOptions[] = ['label' => clsInt::toUppercase($iColumnIndex), 'value' => $iColumnIndex];
					}
					else
					{
						$aOptions[] = ['label' => trim($sColumnLabel), 'value' => $iColumnIndex];
					}
				}
			}

			return $aOptions;
		}

		public static function getMaxRowLength(array &$aCsvData)
		{
			return clsCollection::getMaxRowLength($aCsvData);
		}

		public static function getPreviewHtml(mixed &$aCsvData, string|int|false $iMaxRows = false, bool $bLabels = true)
		{
			if(!is_array($aCsvData) || empty($aCsvData[0]) || !is_array($aCsvData[0]))
			{
				return '';
			}

			$iMaxColumns = self::getMaxRowLength($aCsvData);
			$iCount = sizeof($aCsvData);

			if(is_numeric($iMaxRows))
			{
				$iMaxRows = min($iMaxRows, $iCount);
			}
			else
			{
				$iMaxRows = $iCount;
			}

			$sHtml = '<div style="width: 100%; overflow-x: scroll;"><table border="0" cellpadding="5" cellspacing="0" class="list">';

			if($bLabels)
			{
				$sHtml .= '<thead><tr class="head">';

				for($c = 0; $c < $iMaxColumns; $c++)
				{
					$sValue = array_key_exists($c, $aCsvData[0]) ? $aCsvData[0][$c] : null;
					$sHtml .= '<td align="left" valign="top"><div class="nowrap" style="max-width: 200px;"><b>' . (is_empty($sValue) ? '&nbsp;' : clsString::escapeHtml($sValue)) . '</b></div></td>';
				}

				$sHtml .= '</tr></thead>';
			}

			$iRowCount = 0;
			$sHtml .= '<tbody>';

			for($r = ($bLabels ? 1 : 0); $r < $iMaxRows; $r++)
			{
				$sHtml .= '<tr class="' . (($iRowCount % 2) ? 'odd' : 'even') . '">';

				for($c = 0; $c < $iMaxColumns; $c++)
				{
					$sValue = array_key_exists($c, $aCsvData[$r]) ? $aCsvData[$r][$c] : null;
					$sHtml .= '<td align="left" valign="top"><div class="nowrap" style="max-width: 200px;">' . (is_empty($sValue) ? '&nbsp;' : clsString::escapeHtml($sValue)) . '</div></td>';
				}

				$sHtml .= '</tr>';
				$iRowCount++;
			}

			$sHtml .= '</tbody></table></div>';

			return $sHtml;
		}

		public static function getSeperator(mixed &$sCsvData)
		{
			if(is_string($sCsvData))
			{
				if($iOffset = strpos($sCsvData, '","') !== false)
				{
					if($iOffset2 = strpos($sCsvData, '";"') !== false)
					{
						if($iOffset2 < $iOffset)
						{
							return ';';
						}
					}

					return ',';
				}
				elseif(strpos($sCsvData, '";"') !== false)
				{
					return ';';
				}
				elseif($iOffset = strpos($sCsvData, ',,') !== false)
				{
					if($iOffset2 = strpos($sCsvData, ';;') !== false)
					{
						if($iOffset2 < $iOffset)
						{
							return ';';
						}
					}

					return ',';
				}
				elseif(strpos($sCsvData, ';;') !== false)
				{
					return ';';
				}
				elseif($iOffset = strpos($sCsvData, ',') !== false)
				{
					if($iOffset2 = strpos($sCsvData, ';') !== false)
					{
						if($iOffset2 < $iOffset)
						{
							return ';';
						}
					}

					return ',';
				}
				elseif(strpos($sCsvData, ';') !== false)
				{
					return ';';
				}
			}

			return ',';
		}

		public static function isEmptyRow(array $aRow)
		{
			foreach($aRow as $v)
			{
				if(!is_empty(trim($v)))
				{
					return false;
				}
			}

			return true;
		}

		public static function toArray(mixed $sData, mixed $sSeperator = ',', array|string|null $aCallback = null)
		{
			if(is_array($sData))
			{
				// debug_print_backtrace();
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
			elseif((strpos($sData, ",") !== false) || (strpos($sData, ";") !== false) || (strpos($sData, "\n") !== false) || (strpos($sData, "\r") !== false))
			{
				// Data found
			}
			elseif(@is_file($sData))
			{
				$sData = file_get_contents($sData);
			}

			$sData = str_replace(["\r\n", "\r"], ["\n", "\n"], trim($sData));

			$aCsv = [];
			$aLine = [];

			$bQuoted = false; // Flag: quoted string

			$sQuotedValue = ''; // Quoted value
			$sUnquotedValue = ''; // Unquoted value

			if(!is_string($sSeperator))
			{
				$sSeperator = self::getSeperator($sData);
			}

			if($aCallback)
			{
				if(is_string($aCallback))
				{
					$aCallback = [$aCallback];
				}

				foreach($aCallback as $sCallback)
				{
					if(is_string($sCallback) && is_callable($sCallback))
					{
						$sData = call_user_func($sCallback, $sData);
					}
				}
			}
			
			for($i = 0; $i < strlen($sData); $i++)
			{
				$sChar = $sData[$i];

				if($bQuoted)
				{
					if($sChar == '"')
					{
						if(isset($sData[$i + 1]) && ($sData[$i + 1] == '"')) // Peak next char
						{
							$sQuotedValue .= $sChar;
							$i++;
						}
						else
						{
							// Set flags
							$bQuoted = false;
						}
					}
					else
					{
						$sQuotedValue .= $sChar;
					}
				}
				else
				{
					if($sChar == LF) // Start a new line
					{
						if(strlen($sQuotedValue) > 0)
						{
							$aLine[] = $sQuotedValue;
							$sQuotedValue = '';
						}
						else
						{
							$sUnquotedValue = trim($sUnquotedValue);

							// Add unquoted value to line
							$aLine[] = $sUnquotedValue;
						}

						// Reset unquoted value
						$sUnquotedValue = '';

						// Add line to CSV
						$aCsv[] = $aLine;

						// Reset line
						$aLine = [];
					}
					elseif($sChar == '"') // Start new quoted value
					{
						// Set flags
						$bQuoted = true;
					}
					elseif((!is_string($sSeperator) && in_array($sChar, [',', ';'])) || ($sChar === $sSeperator))
					{
						$sSeperator = $sChar;

						if(strlen($sQuotedValue) > 0)
						{
							// Add quoted value to line
							$aLine[] = $sQuotedValue;

							// Reset quoted value
							$sQuotedValue = '';
						}
						else
						{
							$sUnquotedValue = trim($sUnquotedValue);

							// Add unquoted data to line (possible unquoted values?)
							$aLine[] = $sUnquotedValue;
						}

						// Reset unquoted data
						$sUnquotedValue = '';
					}
					else // Add to unquoted data char
					{
						$sUnquotedValue .= $sChar;
					}
				}
			}

			// Clean up
			if(strlen($sQuotedValue) > 0)
			{
				// Add buffer to line
				$aLine[] = $sQuotedValue;

				// Reset quoted data
				$sQuotedValue = '';
			}
			else
			{
				$sUnquotedValue = trim($sUnquotedValue);

				// Add unquoted data to line (possible unquoted values?)
				$aLine[] = $sUnquotedValue;
			}

			$aCsv[] = $aLine;

			return $aCsv;
		}

		public static function toTable(array|string $sCsvData, bool $bHeaders = false, bool $bTrim = true, bool $bUbb = false)
		{
			if($bTrim)
			{
				$sCsvData = self::trim($sCsvData);
			}

			$aCsvData = self::toArray($sCsvData);
			$sHtml = '';

			if(sizeof($aCsvData))
			{
				$iColumnCount = 0;

				for($r = 0; $r < sizeof($aCsvData); $r++)
				{
					if(isset($aCsvData[$r]))
					{
						for($c = $iColumnCount; $c < sizeof($aCsvData[$r]); $c++)
						{
							if(isset($aCsvData[$r][$c]) && !is_empty($aCsvData[$r][$c]))
							{
								$iColumnCount = $c;
							}
						}
					}
				}

				$sHtml = '<table border="0" cellpadding="0" cellspacing="0" class="csv">';

				if($bHeaders) // First row is header
				{
					$sHtml .= '<tr>';

					for($c = 0; $c <= $iColumnCount; $c++)
					{
						if(isset($aCsvData[0][$c]) && !is_empty(trim($aCsvData[0][$c])))
						{
							if($bUbb)
							{
								$sValue = clsUbb::toLabel($aCsvData[0][$c]);
							}
							else
							{
								$sValue = clsString::escapeHtml($aCsvData[0][$c]);
							}
						}
						else
						{
							$sValue = '&nbsp;';
						}

						$sHtml .= '<th align="left" valign="top">' . $sValue . '</th>';
					}

					$sHtml .= '</tr>';
				}

				for($r = ($bHeaders ? 1 : 0); $r < sizeof($aCsvData); $r++)
				{
					$sHtml .= '<tr>';

					for($c = 0; $c <= $iColumnCount; $c++)
					{
						if(isset($aCsvData[$r][$c]) && !is_empty(trim($aCsvData[$r][$c])))
						{
							if($bUbb)
							{
								$sValue = clsUbb::toLabel($aCsvData[$r][$c]);
							}
							else
							{
								$sValue = clsString::escapeHtml($aCsvData[$r][$c]);
							}
						}
						else
						{
							$sValue = '&nbsp;';
						}

						$sHtml .= '<td align="left" valign="top">' . $sValue . '</td>';
					}

					$sHtml .= '</tr>';
				}

				$sHtml .= '</table>';
			}

			return $sHtml;
		}

		public static function trim(string $sCsvData, bool $bTrimBefore = true, bool $bTrimAfter = true, bool $bTrimBetween = false, bool $bTrimLines = false)
		{
			$aCsvData = self::toArray($sCsvData);
			$aRows = false;
			$aCachedRows = [];

			if(sizeof($aCsvData))
			{
				for($r = 0; $r < sizeof($aCsvData); $r++)
				{
					$bDataFound = false;

					for($c = 0; $c < sizeof($aCsvData[$r]); $c++)
					{
						if(!is_empty(trim($aCsvData[$r][$c])))
						{
							$bDataFound = true;
							break;
						}
					}

					if($bDataFound)
					{
						// Add cache?
						if(sizeof($aCachedRows))
						{
							$aRows = array_merge($aRows, $aCachedRows);
							$aCachedRows = [];
						}

						$aRows[] = $aCsvData[$r];
					}
					elseif(((sizeof($aRows) < 1) && $bTrimBefore) || $bTrimBetween)
					{
						// Do not cache row
					}
					else
					{
						$aCachedRows[] = $aCsvData[$r];
					}
				}

				if(!$bTrimAfter)
				{
					// Add cache?
					if(sizeof($aCachedRows))
					{
						$aRows = array_merge($aRows, $aCachedRows);
					}
				}
			}

			return $aRows;
		}
	}
