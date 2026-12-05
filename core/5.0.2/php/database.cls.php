<?php

	/*
		Record Statuses: (Enabled/Hidden/Deleted)
		0:	Disabled, Visible a.k.a. "Disabled"
		1:	Enabled, Visible a.k.a. "Enabled"
		2:	Enabled, Hidden	a.k.a. "Hidden"
		3-7: Enabled, Visible a.k.a. "Marked"
		8:	Disabled, Hidden a.k.a. "Archived"
		9:	Disabled, Hidden, Deleted a.k.a. "Deleted"
	*/

	require_once(__DIR__ . '/db.cls.php');

	class clsDatabase
	{
		protected static $oDatabase = null;

		public static function init(bool $bAutoConnect = true)
		{
			self::$oDatabase = new clsDB();

			if($bAutoConnect)
			{
				return self::$oDatabase->autoconnect();
			}
		}

		public static function __callStatic($sFunctionName, $aArguments = [])
		{
			if(is_callable(array(self::$oDatabase, $sFunctionName)))
			{
				return call_user_func_array(array(self::$oDatabase, $sFunctionName), $aArguments);
			}
			else
			{
				clsDebug::quit('Cannot call clsDatabase::' . $sFunctionName . '()', __FILE__, __LINE__);
			}
		}

		public static function isArchived(int $iStatus, bool $bStrict = false)
		{
			$aStatusses = [8];
			return self::isStatus($iStatus, $aStatusses);
		}

		public static function isDeleted(int $iStatus, bool $bStrict = false)
		{
			$aStatusses = [9];
			return self::isStatus($iStatus, $aStatusses);
		}

		public static function isDisabled(int $iStatus, bool $bStrict = false)
		{
			$aStatusses = ($bStrict ? [0] : [0, 8, 9]);
			return self::isStatus($iStatus, $aStatusses);
		}

		public static function isEnabled(int $iStatus, bool $bStrict = false)
		{
			$aStatusses = ($bStrict ? [1] : [1, 2, 3, 4, 5, 6, 7]);
			return self::isStatus($iStatus, $aStatusses);
		}

		public static function isHidden(int $iStatus, bool $bStrict = false)
		{
			$aStatusses = ($bStrict ? [2] : [2, 8, 9]);
			return self::isStatus($iStatus, $aStatusses);
		}

		public static function isListed(int $iStatus, bool $bShowHidden = false, bool $bShowArchived = false, bool $bShowDeleted = false)
		{
			$aStatusses = [0, 1, 3, 4, 5, 6, 7];

			if($bShowHidden)
			{
				$aStatusses[] = 2;
			}

			if($bShowArchived)
			{
				$aStatusses[] = 8;
			}

			if($bShowDeleted)
			{
				$aStatusses[] = 9;
			}

			return self::isStatus($iStatus, $aStatusses);
		}

		public static function isMarked(int $iStatus)
		{
			$aStatusses = [3, 4, 5, 6, 7];
			return self::isStatus($iStatus, $aStatusses);
		}

		public static function isStatus(array|string|int $iStatus, mixed $aStatusses = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9])
		{
			if(is_array($aStatusses))
			{
				if(is_numeric($iStatus))
				{
					return in_array($iStatus, $aStatusses);
				}
			}
			elseif(is_numeric($aStatusses))
			{
				if(is_numeric($iStatus))
				{
					return ($iStatus == $aStatusses);
				}
			}

			return false;
		}

		public static function setRecordIndex(string $sTable, int $iRecordId, int $iParentId = 0, ?int $iAfterId = 0)
		{
			$sql = "SELECT `record_id` FROM `" . $sTable . "` WHERE (`record_parent` = '" . intval($iParentId) . "') ORDER BY `record_index` ASC, `record_id` ASC;";
			$aIds = clsDatabase::getValues($sql);

			$iRecordIndex = 0;
			$iIndex = 0;

			if(empty($iAfterId))
			{
				$iIndex++;

				foreach($aIds as $iId)
				{
					$sql = "UPDATE `" . $sTable . "` SET `record_index` = '" . $iIndex . "' WHERE (`record_id` = '" . intval($iId) . "') LIMIT 1;";
					clsDatabase::execute($sql);

					if($iId != $iRecordId)
					{
						$iIndex++;
					}
				}
			}
			else
			{
				foreach($aIds as $iId)
				{
					$sql = "UPDATE `" . $sTable . "` SET `record_index` = '" . $iIndex . "' WHERE (`record_id` = '" . intval($iId) . "') LIMIT 1;";
					clsDatabase::execute($sql);

					if($iId != $iRecordId)
					{
						$iIndex++;
					}

					if($iId == $iAfterId)
					{
						$iRecordIndex = $iIndex;

						if($iId != $iRecordId)
						{
							$iIndex++;
						}
					}
				}
			}

			$sql = "UPDATE `" . $sTable . "` SET `record_parent` = '" . intval($iParentId) . "', `record_index` = '" . $iRecordIndex . "' WHERE (`record_id` = '" . intval($iRecordId) . "') LIMIT 1;";
			clsDatabase::execute($sql);

			return $iRecordIndex;
		}

		public static function deleteById(string $sTableName, int $iTableId, bool $bSoftDelete = false, bool $bIgnoreErrors = true)
		{
			if($bSoftDelete)
			{
				$sql = "UPDATE `" . self::escapeName($sTableName) . "` SET `record_status` = '9' WHERE (`record_id` = '" . intval($iTableId) . "') LIMIT 1;";
			}
			else
			{
				$sql = "DELETE FROM `" . self::escapeName($sTableName) . "` WHERE (`record_id` = '" . intval($iTableId) . "') LIMIT 1;";
			}

			return self::delete($sql, $bIgnoreErrors);
		}

		public static function deleteByIds(string $sTableName, array $aTableIds, bool $bSoftDelete = false, bool $bIgnoreErrors = true)
		{
			if($bSoftDelete)
			{
				$sql = "UPDATE `" . self::escapeName($sTableName) . "` SET `record_status` = '9' WHERE (`record_id` IN ('" . implode("', '", $aTableIds) . "')) LIMIT 1;";
				if(self::execute($sql, $bIgnoreErrors))
				{
					return self::getAffectedRows();
				}

				return 0;
			}
			else
			{
				$sql = "DELETE FROM `" . self::escapeName($sTableName) . "` WHERE (`record_id` IN ('" . implode("', '", $aTableIds) . "')) LIMIT 1;";
				return self::delete($sql, $bIgnoreErrors);
			}
		}

		public static function deleteByQuery(string $sTableName, string $sQueryFilter, bool $bSoftDelete = false, bool $bIgnoreErrors = true)
		{
			if($bSoftDelete)
			{
				$sql = "UPDATE `" . self::escapeName($sTableName) . "` SET `record_status` = '9' WHERE (" . $sQueryFilter . ");";
				if(self::execute($sql, $bIgnoreErrors))
				{
					return self::getAffectedRows();
				}

				return 0;
			}
			else
			{
				$sql = "DELETE FROM `" . self::escapeName($sTableName) . "` WHERE (" . $sQueryFilter . ");";
				return self::delete($sql, $bIgnoreErrors);
			}
		}

		public static function insertById(string $sTableName, array|string|int|null $iTableId, ?array $aRecordData = null, bool $bIgnoreErrors = true)
		{
			if(is_array($iTableId))
			{
				$aRecordData = $iTableId;
			}
			elseif(is_numeric($iTableId))
			{
				if(!is_array($aRecordData))
				{
					$aRecordData = [];
				}

				$aRecordData['record_id'] = $iTableId;
			}
			elseif(!is_array($aRecordData))
			{
				return null;
			}

			$sql = "INSERT INTO `" . self::escapeName($sTableName) . "` SET " . self::getQueryValues($aRecordData) . ";";
			return self::insert($sql, $bIgnoreErrors);
		}

		public static function reloadTables()
		{
			self::$oDatabase->reloadTables();
		}

		public static function selectById(string $sTableName, int $iTableId, bool $bIgnoreErrors = true)
		{
			$sql = "SELECT * FROM `" . self::escapeName($sTableName) . "` WHERE (`record_id` = '" . intval($iTableId) . "') LIMIT 1;";
			return self::getRecord($sql, $bIgnoreErrors);
		}

		public static function selectByIds(string $sTableName, array $aTableIds, bool $bRecordIdAsKey = false, bool $bIgnoreErrors = true)
		{
			if($aTableIds = array_filter($aTableIds, 'is_numeric'))
			{
				$sql = "SELECT * FROM `" . self::escapeName($sTableName) . "` WHERE (`record_id` IN ('" . implode("', '", $aTableIds) . "')) ORDER BY `record_id` ASC;";
				if($bRecordIdAsKey)
				{
					return self::getKeyRecords($sql);
				}
				else
				{
					return self::getRecords($sql, $bIgnoreErrors);
				}
			}

			return [];
		}

		public static function selectByQuery(string $sTableName, ?string $sQueryFilter = null, ?string $sQuerySort = null, int $iQueryLimit = 0, int $iQueryOffset = 0, bool $bRecordIdAsKey = false, bool $bIgnoreErrors = true)
		{
			$sql = "SELECT * FROM `" . self::escapeName($sTableName) . "` WHERE (" . $sQueryFilter . ") ORDER BY " . $sQuerySort . ($iQueryLimit ? " LIMIT " . $iQueryLimit : "") . ($iQueryOffset ? " OFFSET " . $iQueryOffset : "") . ";";

			if($bRecordIdAsKey)
			{
				return self::getKeyRecords($sql);
			}
			else
			{
				return self::getRecords($sql, $bIgnoreErrors);
			}
		}

		public static function selectColumnsByQuery(array|string $aColumns, string $sTableName, string $sQueryFilter, string $sQuerySort, int $iQueryLimit = 0, int $iQueryOffset = 0, bool $bRecordIdAsKey = false, bool $bIgnoreErrors = true)
		{
			$sQueryColumns = '';

			if(is_string($aColumns))
			{
				$aColumns = [$aColumns];
			}

			foreach($aColumns as $sColumn)
			{
				$sQueryColumns .= ($sQueryColumns ? ', ' : '') . '`' . clsDatabase::escapeName($sColumn) . '`';
			}

			$sql = "SELECT " . $sQueryColumns . " FROM `" . self::escapeName($sTableName) . "` WHERE (" . $sQueryFilter . ") ORDER BY " . $sQuerySort . ($iQueryLimit ? " LIMIT " . $iQueryLimit : "") . ($iQueryOffset ? " OFFSET " . $iQueryOffset : "") . ";";

			if($bRecordIdAsKey)
			{
				return self::getKeyRecords($sql);
			}
			else
			{
				return self::getRecords($sql, $bIgnoreErrors);
			}
		}

		public static function updateById(string $sTableName, ?int $iTableId, array $aRecordData, bool $bIgnoreErrors = true)
		{
			if(is_null($iTableId) || is_false($iTableId))
			{
				return self::insertById($sTableName, null, $aRecordData, $bIgnoreErrors);
			}

			$sql = "UPDATE `" . self::escapeName($sTableName) . "` SET " . self::getQueryValues($aRecordData) . " WHERE (`record_id` = '" . intval($iTableId) . "') LIMIT 1;";
			return self::update($sql, $bIgnoreErrors);
		}

		public static function updateByIds(string $sTableName, array $aTableIds, array $aRecordData, bool $bIgnoreErrors = true)
		{
			$sql = "UPDATE `" . self::escapeName($sTableName) . "` SET " . self::getQueryValues($aRecordData) . " WHERE (`record_id` IN ('" . implode("', '", $aTableIds) . "'));";
			return self::update($sql, $bIgnoreErrors);
		}

		public static function updateByQuery(string $sTableName, string $sQueryFilter, array $aRecordData, bool $bIgnoreErrors = true)
		{
			$sql = "UPDATE `" . self::escapeName($sTableName) . "` SET " . self::getQueryValues($aRecordData) . " WHERE (" . $sQueryFilter . ");";
			return self::update($sql, $bIgnoreErrors);
		}

		public static function fetch(object $oResults)
		{
			if($oResults)
			{
				return $oResults->fetch_assoc();
			}

			return null;
		}

		public static function formatQuery(string $sQuery, bool $bHtml = false)
		{
			if($bHtml)
			{
				$sQuery = clsString::escapeHtml($sQuery);
			}

			$aQuery = str_split($sQuery);

			$sQueryKeyword = '';
			$sQueryFormatted = '';

			$iParentheses = 0;
			$bQuote = false;
			$bBacktick = false;

			for($i = 0; $i < sizeof($aQuery); $i++)
			{
				$sChar = $aQuery[$i];

				if($bQuote || $bBacktick)
				{
					if($sChar == '\\')
					{
						$sQueryFormatted .= $sChar . $aQuery[$i + 1];
						$i++;
					}
					elseif($bQuote && ($sChar == '\''))
					{
						$sQueryFormatted .= $sChar;
						$bQuote = false;
					}
					elseif($bBacktick && ($sChar == '`'))
					{
						$sQueryFormatted .= $sChar;
						$bBacktick = false;
					}
					elseif($sChar == "\n")
					{
						$sQueryFormatted .= '\\n';
					}
					elseif($sChar == "\r")
					{
						$sQueryFormatted .= '\\r';
					}
					elseif($sChar == "\t")
					{
						$sQueryFormatted .= '\\t';
					}
					else
					{
						$sQueryFormatted .= $sChar;
					}
				}
				else
				{
					// Highlight query keywords
					if(preg_match('/[^a-zA-Z]/', $sChar))
					{
						$sKeyword = trim(strtolower($sQueryKeyword));

						if(in_array($sKeyword, ['and', 'as', 'asc', 'desc', 'from', 'group by', 'having', 'in', 'insert into', 'is', 'join', 'left join', 'limit', 'offset', 'or', 'order by', 'right join', 'select', 'set', 'update', 'where']))
						{
							if(($iParentheses < 1) && in_array($sKeyword, ['and', 'from', 'group by', 'having', 'insert into', 'join', 'left join', 'limit', 'or', 'order by', 'right join', 'select', 'set', 'update', 'where']))
							{
								// NewLine before keyword
								$sQueryFormatted .= ($sQueryFormatted ? ($bHtml ? BRLF : CRLF) : '');
							}

							$sQueryFormatted .= '<b>' . strtoupper($sQueryKeyword) . '</b>';
							$sQueryKeyword = '';
						}
					}

					if($sChar == '\'')
					{
						$sQueryFormatted .= $sQueryKeyword . $sChar;
						$sQueryKeyword = '';

						$bQuote = true;
					}
					elseif($sChar == '`')
					{
						$sQueryFormatted .= $sQueryKeyword . $sChar;
						$sQueryKeyword = '';

						$bBacktick = true;
					}
					elseif($sChar == '(')
					{
						$sQueryFormatted .= $sQueryKeyword . $sChar;
						$sQueryKeyword = '';

						$iParentheses++;
					}
					elseif($sChar == ')')
					{
						$sQueryFormatted .= $sQueryKeyword . $sChar;
						$sQueryKeyword = '';

						$iParentheses--;
					}
					elseif(preg_match('/[a-zA-Z\s]/', $sChar))
					{
						$sQueryKeyword .= $sChar;
					}
					else
					{
						$sQueryFormatted .= $sQueryKeyword . $sChar;
						$sQueryKeyword = '';
					}
				}
			}

			if($bHtml)
			{
				return '<span class="text-code">' . $sQueryFormatted . $sQueryKeyword . '</span>';
			}

			return $sQueryFormatted . $sQueryKeyword;
		}

		public static function getRestrictedKeywords(string $sQuery)
		{
			$aQuery = str_split(clsString::fixLF($sQuery));

			$sBuffer = '';
			$aKeywords = [];
			$bQuote = false;
			$bBacktick = false;

			for($i = 0; $i < sizeof($aQuery); $i++)
			{
				$sChar = $aQuery[$i];

				if($bQuote)
				{
					if($sChar == '\\')
					{
						$i++;
					}
					elseif($sChar == '\'')
					{
						$bQuote = false;
					}
				}
				elseif($bBacktick)
				{
					if($sChar == '\\')
					{
						$i++;
					}
					elseif($sChar == '`')
					{
						$bBacktick = false;
					}
				}
				else
				{
					if(preg_match('/[^a-zA-Z]/', $sChar))
					{
						if($sKeyword = strtoupper(trim($sBuffer)))
						{
							if(in_array($sKeyword, ['ALTER', 'BACKUP', 'COLUMN', 'CONSTRAINT', 'CREATE', 'DATABASE', 'DELETE', 'DISTINCT', 'DROP', 'FROM', 'GROUP', 'HAVING', 'INDEX', 'INSERT', 'INTO', 'LIMIT', 'OFFSET', 'PROCEDURE', 'REPLACE', 'SELECT', 'SET', 'TABLE', 'TRUNCATE',  'UPDATE', 'VALUES', 'VIEW', 'WHERE']))
							{
								$aKeywords[] = $sKeyword;
							}
						}

						$sBuffer = '';
					}

					if($sChar == '\'')
					{
						$bQuote = true;
					}
					elseif($sChar == '`')
					{
						$bBacktick = true;
					}
					elseif(preg_match('/[a-zA-Z0-9_]/', $sChar))
					{
						$sBuffer .= $sChar;
					}
				}
			}

			return $aKeywords;
		}

		public static function setAutoIncrement(string $sTableName, int $iValue)
		{
			$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTableName) . "` AUTO_INCREMENT=" . intval($iValue) . ";";
			clsDatabase::execute($sql);
		}

		public static function truncate(string $sTableName)
		{
			$sql = "TRUNCATE TABLE `" . clsDatabase::escapeName($sTableName) . "`;";
			clsDatabase::execute($sql);
		}
	}

	clsDatabase::init(false);
