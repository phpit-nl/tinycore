<?php

	// A collection is a list of records
	class clsCollection
	{
		public static $_SORT_COLUMNS = false;

		// Add a row to the collection
		public static function addColumn(&$aCollection, $xColumn, $xValue)
		{
			return self::setColumn($aCollection, $xColumn, $xValue);
		}

		// Add a row to the collection
		public static function addRow($aCollection, $aRow, $iRowIndex = null)
		{
			if(is_int($iRowIndex) && (self::getLength($aCollection) > $iRowIndex))
			{
				$aRows = [];

				foreach($aCollection as $k => $v)
				{
					if($k === $iRowIndex)
					{
						$aRows[] = $aRow;
					}

					$aRows[] = $v;
				}

				return $aRows;
			}

			$aCollection[] = $aRow;
			return $aCollection;
		}

		// Find the number of rows in the given collection
		public static function isCollection(&$aCollection)
		{
			return is_array($aCollection) && sizeof($aCollection) && isset($aCollection[0]) && is_array($aCollection[0]);
		}

		// Get all values from given column
		public static function getColumn(&$aCollection, $xColumn)
		{
			$aColumnValues = [];

			if(is_array($aCollection))
			{
				foreach($aCollection as $iRowIndex => $aRow)
				{
					if(array_key_exists($xColumn, $aCollection[$iRowIndex]))
					{
						$aColumnValues[] = $aCollection[$iRowIndex][$xColumn];
					}
					else
					{
						$aColumnValues[] = null;
					}
				}
			}

			return $aColumnValues;
		}

		// Find the number of rows in the given collection
		public static function getLength(&$aCollection)
		{
			return sizeof($aCollection);
		}

		// Find the number of rows in the given collection
		public static function getMaxRowLength(&$aCollection)
		{
			$iMaxRowLength = 0;
			$iLength = self::getLength($aCollection);

			for($i = 0; $i < $iLength; $i++)
			{
				$iRowLength = self::getLength($aCollection[$i]);

				if($iRowLength > $iMaxRowLength)
				{
					$iMaxRowLength = $iRowLength;
				}
			}

			return $iMaxRowLength;
		}

		// Get a specific row
		public static function getRow(&$aCollection, $iRowIndex)
		{
			if(array_key_exists($iRowIndex, $aCollection))
			{
				return $aCollection[$iRowIndex];
			}

			return null;
		}

		// Get a specific row where a the given column has the given value
		public static function getRowByColumnValue(&$aCollection, $iRowIndex, $xColumn, $xValue)
		{
			if(is_array($aCollection))
			{
				foreach($aCollection as $iRowIndex => $aRow)
				{
					if(array_key_exists($xColumn, $aCollection[$iRowIndex]))
					{
						if($aCollection[$iRowIndex][$xColumn] == $xValue)
						{
							return $aCollection[$iRowIndex];
						}
					}
				}
			}

			return null;
		}

		// Get a specific row where a the given column has the given value
		public static function getRowsByColumnValue(&$aCollection, $iRowIndex, $xColumn, $xValue)
		{
			$aRows = [];

			if(is_array($aCollection))
			{
				foreach($aCollection as $iRowIndex => $aRow)
				{
					if(array_key_exists($xColumn, $aCollection[$iRowIndex]))
					{
						if($aCollection[$iRowIndex][$xColumn] == $xValue)
						{
							$aRows[] = $aCollection[$iRowIndex];
						}
					}
				}
			}

			return $aRows;
		}

		public static function getSelectOptions(&$aCollection, $sLabelColumn, $sValueColumn = 'record_id')
		{
			$aSelectOptions = [];

			if(sizeof($aCollection) && array_key_exists($sLabelColumn, $aCollection[0]) && array_key_exists($sValueColumn, $aCollection[0]))
			{
				foreach($aCollection as $aRow)
				{
					$aSelectOptions[] = ['label' => $aRow[$sLabelColumn], 'value' => $aRow[$sValueColumn]];
				}
			}

			return $aSelectOptions;
		}

		public static function getTreeOptions(&$aCollection, $sLabelColumn, $sValueColumn = 'record_id', $iParentId = 0, $iLayer = 0)
		{
			if(sizeof($aCollection) && array_key_exists($sLabelColumn, $aCollection[0]) && array_key_exists($sValueColumn, $aCollection[0]) && array_key_exists('record_id', $aCollection[0]) && array_key_exists('record_parent', $aCollection[0]))
			{
				return self::__getTreeOptions($aCollection, $sLabelColumn, $sValueColumn, $iParentId, $iLayer);
			}

			return [];
		}

		public static function __getTreeOptions(&$aCollection, $sLabelColumn, $sValueColumn, $iParentId = 0, $iLayer = 0)
		{
			$aTreeOptions = [];

			foreach($aCollection as $k => $aRow)
			{
				if(array_key_exists('record_parent') && ($aRow['record_parent'] == $iParentId))
				{
					$aTreeOptions[] = ['label' => $aRow[$sLabelColumn], 'value' => $aRow[$sValueColumn], 'layer' => $iLayer];

					$a = self::__getTreeOptions($aCollection, $sLabelColumn, $sValueColumn, $aRow['record_id'], $iLayer + 1);
					$aTreeOptions = array_merge($aTreeOptions, $a);
				}
			}

			return $aTreeOptions;
		}

		// Get a specific value from given row and column
		public static function getValue(&$aCollection, $iRowIndex, $xColumn)
		{
			if(is_array($aCollection))
			{
				if(isset($aCollection[$iRowIndex]) && array_key_exists($xColumn, $aCollection[$iRowIndex]))
				{
					return $aCollection[$iRowIndex][$xColumn];
				}
			}

			return null;
		}

		// See if column exists in first row of collection
		public static function hasColumn(&$aCollection, $xColumn, $bStrict = false)
		{
			if(is_array($aCollection))
			{
				if(isset($aCollection[0]) && array_key_exists($xColumn, $aCollection[0]))
				{
					if($bStrict)
					{
						$iLength = self::getLength($aCollection);

						for($i = 1; $i < $iLength; $i++)
						{
							if(!array_key_exists($xColumn, $aCollection[$i]))
							{
								return false;
							}
						}
					}

					return true;
				}
			}

			return false;
		}

		// See if column exists in first row of collection
		public static function hasRow(&$aCollection, $iRowIndex)
		{
			if(is_array($aCollection))
			{
				return array_key_exists($iRowIndex, $aCollection);
			}

			return false;
		}

		// Remove a column from a collection
		public static function removeColumn($aCollection, $xColumn)
		{
			$iLength = self::getLength($aCollection);

			for($i = 0; $i < $iLength; $i++)
			{
				if(array_key_exists($xColumn, $aCollection[$i]))
				{
					unset($aCollection[$i][$xColumn]);
				}
			}

			return $aCollection;
		}

		// Remove the given row from the collection
		public static function removeRow($aCollection, $iRowIndex)
		{
			if(is_int($iRowIndex) && (self::getLength($aCollection) > $iRowIndex))
			{
				$aRows = [];

				foreach($aCollection as $k => $v)
				{
					if($k !== $iRowIndex)
					{
						$aRows[] = $v;
					}
				}

				return $aRows;
			}

			return $aCollection;
		}

		// Update the given column for ALL rows
		public static function setColumn($aCollection, $xColumn, $xValue)
		{
			$iLength = self::getLength($aCollection);

			for($i = 0; $i < $iLength; $i++)
			{
				$aCollection[$i][$xColumn] = $xValue;
			}

			return $aCollection;
		}

		// Update the given column for ALL rows
		public static function setRow($aCollection, $iRowIndex, $aRow)
		{
			$iLength = self::getLength($aCollection);

			if($iRowIndex <= $iLength)
			{
				$aCollection[$iRowIndex] = $aRow;
			}

			return $aCollection;
		}

		// Update the given column for ALL rows
		public static function setValue($aCollection, $iRowIndex, $xColumn, $xValue)
		{
			if(isset($aCollection[$iRowIndex]))
			{
				$aCollection[$iRowIndex][$xColumn] = $xValue;
			}

			return $aCollection;
		}

		// Sort collection by column using strcasecmp()
		public static function sortByColumns($aCollection, $aSortColumns)
		{
			$aColumns = [];

			foreach($aSortColumns as $xColumn)
			{
				$sColumnName = '';
				$sColumnSort = 'ASC';

				if(is_array($xColumn))
				{
					if(array_key_exists('column', $aColumn))
					{
						$sColumnName = $aColumn['column'];
					}
					elseif(isset($aColumn[0]))
					{
						$sColumnName = $aColumn[0];
					}

					if(array_key_exists('sort', $aColumn))
					{
						$sColumnSort = $aColumn['sort'];
					}
					elseif(isset($aColumn[1]))
					{
						$sColumnSort = $aColumn[1];
					}

					$sColumnSortUppercase = clsString::toUppercase($sColumnSort);

					if(in_array($sColumnSortUppercase, ['ASC', 'DESC']))
					{
						$sColumnSort = $sColumnSortUppercase;
					}
					elseif(!is_callable($sColumnSort))
					{
						clsDebug::quit('Unknown sort function: ' . $sColumnSort, __FILE__, __LINE__);
					}
				}
				elseif(is_strnum($xColumn))
				{
					$sColumnName = $xColumn;
				}

				if(!empty($sColumnName))
				{
					$aColumns[] = ['column' => $sColumnName, 'sort' => $sColumnSort];
				}
			}

			self::$_SORT_COLUMNS = $aColumns;
			usort($aCollection, 'clsCollection::_sortByColumns');
			self::$_SORT_COLUMNS = false;

			return $aCollection;
		}

		public static function _sortByColumns($a, $b)
		{
			if(self::$_SORT_COLUMNS !== false)
			{
				foreach(self::$_SORT_COLUMNS as $k => $v)
				{
					$sColumn = $v['column'];
					$sSort = $v['sort'];

					if($sColumn !== false)
					{
						$iResult = 0;

						if(isset($a[$sColumn]) && isset($b[$sColumn]))
						{
							$bNumeric = (is_numeric($a[$sColumn]) && is_numeric($b[$sColumn]));

							if($sSort == 'ASC')
							{
								if($bNumeric)
								{
									$iCompare = $a[$sColumn] - $b[$sColumn];
								}
								else
								{
									$iCompare = strcasecmp($a[$sColumn], $b[$sColumn]);
								}

								if($iCompare > 0)
								{
									$iResult = 1;
								}
								elseif($iCompare < 0)
								{
									$iResult = -1;
								}
							}
							elseif($sSort == 'DESC')
							{
								if($bNumeric)
								{
									$iCompare = $a[$sColumn] - $b[$sColumn];
								}
								else
								{
									$iCompare = strcasecmp($a[$sColumn], $b[$sColumn]);
								}

								if($iCompare > 0)
								{
									$iResult = -1;
								}
								elseif($iCompare < 0)
								{
									$iResult = 1;
								}
							}
							elseif(is_callable($sSort))
							{
								$iCompare = call_user_func($sSort, $a, $b);

								if($iCompare > 0)
								{
									$iResult = 1;
								}
								elseif($iCompare < 0)
								{
									$iResult = -1;
								}
							}
						}

						if($iResult != 0)
						{
							return $iResult;
						}
					}
				}
			}

			return 0;
		}

		// Sort collection by column using strnatcasecmp()
		public static function sortByColumnsNatural($aCollection, $aSortColumns)
		{
			$aColumns = [];

			foreach($aSortColumns as $xColumn)
			{
				$sColumnName = '';
				$sColumnSort = 'ASC';

				if(is_array($xColumn))
				{
					if(array_key_exists('column', $aColumn))
					{
						$sColumnName = $aColumn['column'];
					}
					elseif(isset($aColumn[0]))
					{
						$sColumnName = $aColumn[0];
					}

					if(array_key_exists('sort', $aColumn))
					{
						$sColumnSort = $aColumn['sort'];
					}
					elseif(isset($aColumn[1]))
					{
						$sColumnSort = $aColumn[1];
					}

					$sColumnSortUppercase = clsString::toUppercase($sColumnSort);

					if(in_array($sColumnSortUppercase, ['ASC', 'DESC']))
					{
						$sColumnSort = $sColumnSortUppercase;
					}
					elseif(!is_callable($sColumnSort))
					{
						clsDebug::quit('Unknown sort function: ' . $sColumnSort, __FILE__, __LINE__);
					}
				}
				elseif(is_string($xColumn) || is_numeric($xColumn))
				{
					$sColumnName = $xColumn;
				}

				if(!empty($sColumnName))
				{
					$aColumns[] = ['column' => $sColumnName, 'sort' => $sColumnSort];
				}
			}

			self::$_SORT_COLUMNS = $aColumns;
			usort($aCollection, 'clsCollection::_sortByColumnsNatural');
			self::$_SORT_COLUMNS = false;

			return $aCollection;
		}

		public static function _sortByColumnsNatural($a, $b)
		{
			if(self::$_SORT_COLUMNS !== false)
			{
				foreach(self::$_SORT_COLUMNS as $k => $v)
				{
					$sColumn = $v['column'];
					$sSort = $v['sort'];

					if($sColumn !== false)
					{
						$iResult = 0;

						if(isset($a[$sColumn]) && isset($b[$sColumn]))
						{
							$bNumeric = (is_numeric($a[$sColumn]) && is_numeric($b[$sColumn]));

							if(strcasecmp($sSort, 'ASC') === 0)
							{
								if($bNumeric)
								{
									$iCompare = $a[$sColumn] - $b[$sColumn];
								}
								else
								{
									$iCompare = strnatcasecmp($a[$sColumn], $b[$sColumn]);
								}

								if($iCompare > 0)
								{
									$iResult = 1;
								}
								elseif($iCompare < 0)
								{
									$iResult = -1;
								}
							}
							elseif(strcasecmp($sSort, 'DESC') === 0)
							{
								if($bNumeric)
								{
									$iCompare = $a[$sColumn] - $b[$sColumn];
								}
								else
								{
									$iCompare = strnatcasecmp($a[$sColumn], $b[$sColumn]);
								}

								if($iCompare > 0)
								{
									$iResult = -1;
								}
								elseif($iCompare < 0)
								{
									$iResult = 1;
								}
							}
							elseif(is_callable($sSort))
							{
								$iCompare = call_user_func($sSort, $a, $b);

								if($iCompare > 0)
								{
									$iResult = 1;
								}
								elseif($iCompare < 0)
								{
									$iResult = -1;
								}
							}
						}

						if($iResult != 0)
						{
							return $iResult;
						}
					}
				}
			}

			return 0;
		}

		// Sort collection by column 'record_id'
		public static function sortByRecordId($aCollection)
		{
			usort($aCollection, 'clsCollection::_sortByRecordId');
			return $aCollection;
		}

		public static function _sortByRecordId($a, $b)
		{
			if(array_key_exists('record_id', $a))
			{
				if(array_key_exists('record_id', $b))
				{
					return ($b['record_id'] - $a['record_id']);
				}
				else
				{
					return 1;
				}
			}

			return -1;
		}

		// Sort collection by column 'record_index'
		public static function sortByRecordIndex($aCollection)
		{
			usort($aCollection, 'clsCollection::_sortByRecordIndex');
			return $aCollection;
		}

		// Sort collection by column 'record_index'
		public static function sortByRecordIndexAsc($aCollection)
		{
			return self::sortByRecordIndex($aCollection);
		}

		// Sort collection by column 'record_index'
		public static function sortByRecordIndexDesc($aCollection)
		{
			return array_reverse(self::sortByRecordIndex($aCollection));
		}

		public static function _sortByRecordIndex($a, $b)
		{
			if(array_key_exists('record_index', $a))
			{
				if(array_key_exists('record_index', $b))
				{
					return strnatcasecmp($a['record_index'], $b['record_index']);
				}
				else
				{
					return 1;
				}
			}

			return -1;
		}

		// Sort collection by column 'index'
		public static function sortByIndex($aCollection)
		{
			usort($aCollection, 'clsCollection::_sortByIndex');
			return $aCollection;
		}

		// Sort collection by column 'index'
		public static function sortByIndexAsc($aCollection)
		{
			return self::sortByIndex($aCollection);
		}

		// Sort collection by column 'index'
		public static function sortByIndexDesc($aCollection)
		{
			return array_reverse(self::sortByIndex($aCollection));
		}

		public static function _sortByIndex($a, $b)
		{
			if(array_key_exists('index', $a))
			{
				if(array_key_exists('index', $b))
				{
					return strnatcasecmp($a['index'], $b['index']);
				}
				else
				{
					return 1;
				}
			}

			return -1;
		}

		// Sort collection by column 'index'
		public static function sortByIndexLabel($aCollection)
		{
			usort($aCollection, 'clsCollection::_sortByIndexLabel');
			return $aCollection;
		}

		// Sort collection by column 'index'
		public static function sortByIndexLabelAsc($aCollection)
		{
			return self::sortByIndex($aCollection);
		}

		// Sort collection by column 'index'
		public static function sortByIndexLabelDesc($aCollection)
		{
			return array_reverse(self::sortByIndexLabel($aCollection));
		}

		public static function _sortByIndexLabel($a, $b)
		{
			if(array_key_exists('record_parent', $a))
			{
				if(array_key_exists('record_parent', $b))
				{
					if($iCompare = ($a['record_parent'] - $b['record_parent']))
					{
						return $iCompare;
					}
				}
				else
				{
					return 1;
				}
			}

			if(array_key_exists('record_index', $a))
			{
				if(array_key_exists('record_index', $b))
				{
					if($iCompare = ($a['record_index'] - $b['record_index']))
					{
						return $iCompare;
					}
				}
				else
				{
					return 1;
				}
			}

			if(array_key_exists('label', $a))
			{
				if(array_key_exists('label', $b))
				{
					if($iCompare = strnatcasecmp($a['label'], $b['label']))
					{
						return $iCompare;
					}
				}
				else
				{
					return 1;
				}
			}

			return -1;
		}

		// Sort collection by column 'label'
		public static function sortByLabel($aCollection)
		{
			usort($aCollection, 'clsCollection::_sortByLabel');
			return $aCollection;
		}

		public static function sortByLabelAsc($aCollection)
		{
			return self::sortByLabel($aCollection);
		}

		public static function sortByLabelDesc($aCollection)
		{
			return array_reverse(self::sortByLabel($aCollection));
		}

		public static function _sortByLabel($a, $b)
		{
			if(array_key_exists('label', $a))
			{
				if(array_key_exists('label', $b))
				{
					return strnatcasecmp(clsString::replaceAccents($a['label']), clsString::replaceAccents($b['label']));
				}
				else
				{
					return 1;
				}
			}

			return -1;
		}

		// Sort collection by lat/lng coordinates closest to given lat/lng
		public static function sortByLatLng($aCollection, $fLat = 0.00, $fLng = 0.00, $sLatKey = 'lat', $sLngKey = 'lng')
		{
			$aSorted = [];
			$iLength = self::getLength($aCollection);

			for($i = 0; $i < $iLength; $i++)
			{
				$fMinValue = null;
				$sKey = null;

				foreach($aCollection as $k => $aRow)
				{
					if($aRow && array_key_exists($sLatKey, $aRow) && array_key_exists($sLngKey, $aRow))
					{
						$fLatValue = abs(max($fLat, $aRow[$sLatKey]) - min($fLat, $aRow[$sLatKey]));
						$fLngValue = abs(max($fLng, $aRow[$sLngKey]) - min($fLng, $aRow[$sLngKey]));

						if($fLatValue > 180)
						{
							$fLatValue = (360 - $fLatValue);
						}

						if($fLngValue > 180)
						{
							$fLngValue = (360 - $fLngValue);
						}

						$fValue = sqrt(($fLatValue * $fLatValue) + ($fLngValue * $fLngValue));

						if(is_null($fMinValue) || ($fMinValue > $fValue))
						{
							$fMinValue = $fValue;
							$sKey = $k;
						}
					}
				}

				if(!is_null($sKey))
				{
					$aSorted[] = $aCollection[$sKey];
					$aCollection[$sKey] = null;
				}
			}

			return $aSorted;
		}

		// Sort collection by column 'value'
		public static function sortByValue($aCollection)
		{
			usort($aCollection, 'clsCollection::_sortByValue');
			return $aCollection;
		}

		// Sort collection by column 'value'
		public static function sortByValueAsc($aCollection)
		{
			return self::sortByValue($aCollection);
		}

		// Sort collection by column 'value'
		public static function sortByValueDesc($aCollection)
		{
			return array_reverse(self::sortByValue($aCollection));
		}

		public static function _sortByValue($a, $b)
		{
			if(array_key_exists('value', $a))
			{
				if(array_key_exists('value', $b))
				{
					return strnatcasecmp($a['value'], $b['value']);
				}
				else
				{
					return 1;
				}
			}

			return -1;
		}

		// Parse collection to CSV data
		public static function toCsv(&$aArray, $sFileName = false, $sSeperator = ',')
		{
			$sData = '';
			$bDataFound = false;

			if(is_array($aArray))
			{
				foreach($aArray as $k1 => $v1)
				{
					if(is_array($v1))
					{
						foreach($v1 as $k2 => $v2)
						{
							$bDataFound = true;

							if(is_string($v2) || is_numeric($v2))
							{
								$sData .= '"' . clsString::replace('"', '""', strval($v2)) . '"';
							}
							elseif(is_array($v2) || is_object($v2))
							{
								$sData .= '"' . clsString::replace('"', '""', strval(clsArray::toJson($v2))) . '"';
							}
							elseif(is_bool($v2))
							{
								$sData .= '"' . strval($v2 ? '1' : '0') . '"';
							}
							else
							{
								$sData .= '""';
							}

							$sData .= $sSeperator;
						}

						$sData = clsString::getSubstring($sData, 0, clsString::getLength($sData) - clsString::getLength($sSeperator)) . LF;
					}
					else
					{
						$sData .= LF;
					}
				}

				// Remove last LF
				$sData = clsString::getSubstring($sData, 0, -1);
			}

			if(!$bDataFound)
			{
				$sData = clsArray::toCsvstring($aArray);
			}

			if($sFileName)
			{
				if(defined('DATA_PATH') && clsFile::startsWith($sFileName, DATA_PATH . '/'))
				{
					clsFile::write($sFileName, $sData);
				}
				elseif(defined('TEMP_PATH') && clsFile::startsWith($sFileName, TEMP_PATH . '/'))
				{
					clsFile::write($sFileName, $sData);
				}
				else
				{
					clsFile::output($sData, $sFileName, true);
				}
			}
			else
			{
				return $sData;
			}
		}

		public static function toExcel(&$aData, $sFileName = false)
		{
			require_once('php/external/excelsheet.php');

			$oExcel = new Excelsheet($sFileName);

			foreach($aData as $aLine)
			{
				$oExcel->addRow($aLine);
			}

			$sData = $oExcel->getSheet();

			if($sFileName)
			{
				if((strpos($sFileName, '/') === false) && (strpos($sFileName, '\\') === false)) // Output file
				{
					header('Pragma: public');
					header('Expires: 0');
					header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
					header('Content-Type: application/force-download');
					header('Content-Type: application/octet-stream');
					header('Content-Type: application/download');
					header('Content-Disposition: attachment; filename=' . $sFileName);
					header('Content-Transfer-Encoding: binary');
					echo $sData;
					exit;
				}
				else // Save file
				{
					clsFile::write($sFileName, $sData);
				}
			}
			else
			{
				return $sData;
			}
		}

		// Build a JSON-string from a collection
		public static function toJson(&$aCollection)
		{
			return clsJson::encode($aCollection);
		}

		// Build a Serialized-string from a collection
		public static function toSerialize(&$aCollection)
		{
			return clsSerialize::encode($aCollection);
		}

		// Parse a collection to a string (handy fo debug)
		public static function toString(&$aCollection, $iRecursive = 2)
		{
			return clsArray::toString($aCollection, $iRecursive);
		}

		// Parse a collection to a HTML <table> (handy fo debug)
		public static function toTable(&$aCollection, $bRecursive = true, $iKeyWidth = '100')
		{
			return clsArray::toTable($aCollection, $bRecursive, $iKeyWidth);
		}
	}
