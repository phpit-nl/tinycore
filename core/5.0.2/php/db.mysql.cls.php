<?php

	class clsDB_MYSQL
	{
		protected $oDatabase = null;
		protected $aSettings = [];
		protected $aTables = false;
		protected $aTableColumns = [];
		protected $sSortColumn = false;

		public function __construct()
		{
		}

		public function autoconnect()
		{
			if(!$this->isConnected(false))
			{
				if(defined('DATABASE_USER') && defined('DATABASE_PASS') && defined('DATABASE_NAME') && defined('DATABASE_HOST') && defined('DATABASE_PREFIX') && defined('DATABASE_CHARSET'))
				{
					if(DATABASE_NAME && DATABASE_USER)
					{
						$this->connect(DATABASE_USER, DATABASE_PASS, DATABASE_NAME, DATABASE_HOST, DATABASE_PREFIX, DATABASE_CHARSET);
					}

					return true;
				}

				clsDebug::quit('No database configuration available in /config.php', __FILE__, __LINE__);
			}

			return true;
		}

		public function checkPrefix(string $sTableName)
		{
			if($sPrefix = $this->getPrefix())
			{
				return (substr($sTableName, 0, (strlen($sPrefix) + 1)) === ($sPrefix . '_'));
			}

			return true;
		}

		public function connect(string $sUser, string $sPass, string|false $sName = false, string $sHost = 'localhost', string|false $sPrefix = false, string|false $sCharset = false)
		{
			mysqli_report(MYSQLI_REPORT_OFF);

			$this->oDatabase = new mysqli($sHost, $sUser, $sPass, $sName);

			// Connect to database server
			if($this->oDatabase->connect_errno)
			{
				// Error while connection to server
				clsDebug::error($this->oDatabase->connect_error, __FILE__, __LINE__);
				clsDebug::quit('Error while connecting to SQL database.', __FILE__, __LINE__);
			}
			else
			{
				// Locked to requested database
				$this->aSettings['user'] = $sUser;
				$this->aSettings['pass'] = '**********'; // $this->aSettings['pass'] = $sPass;
				$this->aSettings['name'] = $sName;
				$this->aSettings['host'] = $sHost;
				$this->aSettings['prefix'] = $sPrefix;
				$this->aSettings['charset'] = $sCharset;

				if(($sCharset == 'UTF-8') || ($sCharset == 'UTF8'))
				{
					// Set communication characterset
					$this->oDatabase->set_charset('utf8mb4');

					$sql = "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;";
					self::execute($sql);
				}
			}
		}

		public function createNumberColumn(string $sTable, string $sColumn, int $iLength = 11, int $iDecimals = 0, bool $bUnsigned = true, ?string $sAfter = null)
		{
			if(!clsDatabase::isColumn($sTable, $sColumn))
			{
				$sType = "INT(11)";

				if($iDecimals) // DECIMAL
				{
					$sType = "DECIMAL(" . ($iLength + $iDecimals) . "," . $iDecimals . ")";
				}
				elseif($iLength < 4) // TINYINT
				{
					$sType = "TINYINT(" . $iLength . ")";
				}
				elseif($iLength > 11)
				{
					$sType = "BIGINT(" . $iLength . ")";
				}

				$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTable) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumn) . "` " . $sType . ($bUnsigned ? " UNSIGNED" : "") . " DEFAULT NULL" . ($sAfter ? " AFTER `" . $sAfter . "`" : "") . ";";
				clsDatabase::execute($sql);

				return true;
			}

			return false;
		}

		public function createTextColumn(string $sTable, string $sColumn, string|int|null $iLength = null, ?string $sAfter = null)
		{
			if(!clsDatabase::isColumn($sTable, $sColumn))
			{
				$sType = 'TEXT';

				if(is_numeric($iLength) && ($iLength <= 1024))
				{
					$sType = "VARCHAR(" . $iLength . ")";
				}
				elseif(is_string($iLength) && (strcasecmp($iLength, 'medium') === 0))
				{
					$sType = 'MEDIUMTEXT';
				}
				elseif(is_string($iLength) && (strcasecmp($iLength, 'long') === 0))
				{
					$sType = 'LONGTEXT';
				}

				$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTable) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumn) . "` " . $sType . " DEFAULT NULL" . ($sAfter ? " AFTER `" . $sAfter . "`" : "") . ";";
				clsDatabase::execute($sql);

				return true;
			}

			return false;
		}

		public function createVARCHAR(string $sTable, string $sColumn, int $iLength = 255, ?string $sAfter = null)
		{
			$sql = "ALTER TABLE `" . clsDatabase::escapeName($sTable) . "` ADD COLUMN `" . clsDatabase::escapeName($sColumn) . "` VARCHAR(" . $iLength . ") DEFAULT NULL" . ($sAfter ? " AFTER `" . $sAfter . "`" : "") . ";";
			clsDatabase::execute($sql);
		}

		public function delete(string $sQuery, bool $bIgnoreError = false)
		{
			if($this->execute($sQuery, $bIgnoreError))
			{
				return $this->getAffectedRows();
			}

			return false;
		}

		public function duplicateTable(string $sOldTableName, string $sNewTableName, bool $bCopyRecords = true, int|false $iAutoIncrement = false)
		{
			$aRecordset1 = $this->oDatabase->query('SHOW TABLE STATUS');

			while($aRecord1 = $aRecordset1->fetch_assoc())
			{
				@set_time_limit(600);

				$sTable = $aRecord1['Name'];

				if(is_int($iAutoIncrement))
				{
					$sAutoIncrement = $iAutoIncrement;
				}
				else
				{
					$sAutoIncrement = (empty($aRecord1['Auto_increment']) ? '1' : $aRecord1['Auto_increment']);
				}

				if(strcmp($sTable, $sOldTableName) === 0)
				{
					$aRecordset3 = $this->oDatabase->query('SHOW CREATE TABLE `' . $sTable . '`');

					while($aRecord3 = $aRecordset3->fetch_assoc())
					{
						$sql = clsString::replace('CREATE TABLE `' . $sOldTableName . '` (', 'CREATE TABLE `' . $sNewTableName . '` (', $aRecord3['Create Table']);
						$sql = clsString::replace(CR, '', $sql);
						$sql = clsString::replace(LF, CRLF, $sql);

						if(($iStrPos = clsString::getOffsetRight($sql, ' ENGINE=')) !== false)
						{
							if(($iStrPos = clsString::getOffset($sql, ' ', $iStrPos + 8)) !== false)
							{
								$sql = clsString::getSubstring($sql, 0, $iStrPos);
							}
						}

						$sql .= ' AUTO_INCREMENT=' . $sAutoIncrement . ';';
						$this->execute($sql);
					}
				}
			}

			if($bCopyRecords)
			{
				// Copy records to table
				$sql = "INSERT INTO `" . $sNewTableName . "` SELECT * FROM `" . $sOldTableName . "`;";
				$this->execute($sql);
			}

			return true;
		}

		// Escape database/table/column name (only a-z, A-Z, 0-9, - and _ are allowed)
		public function escapeName(mixed $sName, bool $bLookForTable = false)
		{
			$sPrefix = '';

			if($bLookForTable && is_array($sName) && !empty($sName[0]) && !empty($sName[1]))
			{
				$sTable = strval($sName[0]);
				$sColumn = strval($sName[1]);

				return $this->escapeName($sTable) . "`.`" . $this->escapeName($sColumn);
			}
			elseif(is_string($sName))
			{
				if(strpos($sName, "`.`"))
				{
					return $this->escapeName(explode("`.`", $sName), true);
				}
				elseif(strpos($sName, "."))
				{
					return $this->escapeName(explode(".", $sName), true);
				}

				if(clsString::getSubstring($sName, 0, 2) == '#_') // Name starts with prefix
				{
					$sPrefix = '#_';
					$sName = clsString::getSubstring($sName, 2);
				}

				return $sPrefix . preg_replace('/([^a-zA-Z0-9\-_]+)/', '', $sName);
			}

			clsDebug::quit('Illigal database/table/column name: ' . clsJson::encode($sName), __FILE__, __LINE__);
		}

		public function escapeSql(string $sSqlValue, bool $bLikeValue = false)
		{
			return clsString::escapeSql($sSqlValue, $bLikeValue);
		}

		// Function to execute a SQL statement (eg. DELETE/INSERT/UPDATE).
		public function execute(string $sQuery, bool $bIgnoreError = false)
		{
			if($this->isConnected())
			{
				$sQuery = $this->_setPrefix($sQuery);

				try
				{
					if($this->oDatabase->query($sQuery))
					{
						return true;
					}
					elseif($bIgnoreError === false)
					{
						$this->_reportError($sQuery);
					}
				}
				catch(Exception $oException)
				{
					if(!$bIgnoreError)
					{
						$this->_reportError($sQuery);
					}
				}
			}
			else
			{
				clsDebug::quit('Trying to execute query without a database connection.', __FILE__, __LINE__);
			}

			return false;
		}

		public static function findRecord(string $sTable, mixed $aRecordData, bool $bEmptyToNull = true)
		{
			$sql = "SELECT `record_id` FROM `" . clsDatabase::escapeName($sTable) . "` WHERE ";
			$sQuery = "";

			if(is_array($aRecordData))
			{
				foreach($aRecordData as $k => $v)
				{
					if(is_null($v))
					{
						$sQuery .= ($sQuery ? " AND " : "") . " (`" . clsDatabase::escapeName($k) . "` IS NULL)";
					}
					elseif($v === '')
					{
						if($bEmptyToNull === true)
						{
							$sQuery .= ($sQuery ? " AND " : "") . " (`" . clsDatabase::escapeName($k) . "` IS NULL)";
						}
						elseif($bEmptyToNull === false)
						{
							$sQuery .= ($sQuery ? " AND " : "") . " (`" . clsDatabase::escapeName($k) . "` = '')";
						}
						else
						{
							$sQuery .= ($sQuery ? " AND " : "") . " ((`" . clsDatabase::escapeName($k) . "` = '') OR (`" . clsDatabase::escapeName($k) . "` IS NULL))";
						}
					}
					elseif(is_array($v))
					{
						$sQuery .= ($sQuery ? " AND " : "") . " (`" . clsDatabase::escapeName($k) . "` = '" . clsDatabase::escapeSql(clsArray::toJson($v)) . "')";
					}
					elseif(is_bool($v))
					{
						$sQuery .= ($sQuery ? " AND " : "") . " (`" . clsDatabase::escapeName($k) . "` = '" . ($v ? '1' : '0') . "')";
					}
					else
					{
						$sQuery .= ($sQuery ? " AND " : "") . " (`" . clsDatabase::escapeName($k) . "` = '" . clsDatabase::escapeSql($v) . "')";
					}
				}
			}
			elseif(is_numeric($aRecordData))
			{
				$sQuery .= ($sQuery ? " AND " : "") . " (`record_id` = '" . intval($aRecordData) . "')";
			}
			elseif(is_string($aRecordData))
			{
				$sQuery .= ($sQuery ? " AND " : "") . " (`record_code` = '" . clsDatabase::escapeSql($aRecordData) . "')";
			}
			else
			{
				return false;
			}

			$sql .= $sQuery . " ORDER BY `record_id` ASC LIMIT 1";
			return clsDatabase::getValue($sql);
		}

		// Returns the number of affected rows (only works after an INSERT, UPDATE or DELETE-statement).
		public function getAffectedRows()
		{
			return $this->oDatabase->affected_rows;
		}

		public function getAutoIncrementId(string $sTable)
		{
			return $this->getAutoIncrementValue($sTable);
		}

		public function getAutoIncrementValue(string $sTable)
		{
			$this->isConnected();
			$sTable = str_replace('#_', $this->aSettings['prefix'] . '_', $sTable);

			$sql = "SELECT `auto_increment` FROM `INFORMATION_SCHEMA`.`TABLES` WHERE `table_name` = '" . $this->escapeSql($sTable) . "';";
			return $this->getValue($sql, 'auto_increment');
		}

		public function getCheckboxOptions(string $sQuery, string $sLabelColumn, string $sValueColumn = 'record_id', int $iParentId = 0, int $iLayer = 0, string $sPrefix = '')
		{
			$aRecords = $this->getRecords($sQuery);

			if(sizeof($aRecords) && array_key_exists($sLabelColumn, $aRecords[0]) && array_key_exists($sValueColumn, $aRecords[0]) && array_key_exists('record_id', $aRecords[0]) && array_key_exists('record_parent', $aRecords[0]))
			{
				return $this->_getTreeOptions($aRecords, $sLabelColumn, $sValueColumn, $iParentId, $iLayer, $sPrefix);
			}

			return [];
		}

		public function getChildrenIds(string $sQuery, array|int $iRecordId)
		{
			$aRecords = $this->getRecords($sQuery);

			$aChildrenIds = [];

			if(sizeof($aRecords) && array_key_exists('record_id', $aRecords[0]) && array_key_exists('record_parent', $aRecords[0]))
			{
				if(is_array($iRecordId))
				{
					$iRecordId = $iRecordId['record_id'];
				}

				foreach($aRecords as $aRecord)
				{
					if(array_key_exists('record_parent', $aRecord) && ($aRecord['record_parent'] == $iRecordId))
					{
						$aChildrenIds[] = $aRecord['record_id'];
					}
				}
			}

			return $aChildrenIds;
		}

		public function getColumnDefinitions(string $sTable, bool $bNameAsKey = false)
		{
			$this->isConnected();
			$aColumns = [];

			$sQuery = "SHOW COLUMNS FROM `" . $this->escapeName($sTable) . "`;";
			$aResults = $this->getRecords($sQuery, true);

			for($i = 0; $i < sizeof($aResults); $i++)
			{
				$iOffsetOpen = strpos($aResults[$i]['Type'], '(');
				$iOffsetClose = strpos($aResults[$i]['Type'], ')');

				if(($iOffsetOpen === false) || ($iOffsetClose === false))
				{
					$iSize = null;
				}
				else
				{
					$iOffsetOpen += 1;
					$iSize = intval(substr($aResults[$i]['Type'], $iOffsetOpen, $iOffsetClose - $iOffsetOpen));
				}

				$aColumn = [
					'name' => $aResults[$i]['Field'],
					'type' => $aResults[$i]['Type'],
					'default' => $aResults[$i]['Default'],
					'null' => ($aResults[$i]['Null'] == 'YES'),
					'key' => $aResults[$i]['Key'],
					'size' => $iSize,
					'max' => null,
					'min' => null,

					'is_autoincrement' => (clsString::getOffset($aResults[$i]['Extra'], 'auto_increment') !== false),
					'is_key' => !empty($aResults[$i]['Key']),
					'is_pk' => (!empty($aResults[$i]['Key']) && ($aResults[$i]['Key'] == 'PRI')),
					'is_fk' => false, // Column name ends with "_id" or "_ids" (but not "record_id").
					'is_unsigned' => (clsString::getOffset($aResults[$i]['Type'], 'unsigned') !== false),

					'is_type_blob' => (clsString::getOffset($aResults[$i]['Type'], 'blob') !== false),
					'is_type_date' => (clsString::getOffset($aResults[$i]['Type'], 'date') !== false),
					'is_type_decimal' => (clsString::getOffset($aResults[$i]['Type'], 'decimal') !== false),
					'is_type_integer' => (clsString::getOffset($aResults[$i]['Type'], 'int') !== false),
					'is_type_json' => (clsString::getOffset($aResults[$i]['Type'], 'json') !== false),
					'is_type_text' => ((clsString::getOffset($aResults[$i]['Type'], 'text') !== false) || (clsString::getOffset($aResults[$i]['Type'], 'char') !== false)),
				];

				if(clsString::endsWith($aColumn['name'], '_id') && !clsString::isEqual($aColumn['name'], 'record_id'))
				{
					$aColumn['is_fk'] = true;
				}
				elseif(clsString::endsWith($aColumn['name'], '_ids'))
				{
					$aColumn['is_fk'] = true;
				}

				if(strcasecmp($aResults[$i]['Type'], 'text') === 0)
				{
					$aColumn['size'] = 65535;
				}
				elseif(strcasecmp($aResults[$i]['Type'], 'mediumtext') === 0)
				{
					$aColumn['size'] = 16777215;
				}
				elseif(strcasecmp($aResults[$i]['Type'], 'longtext') === 0)
				{
					$aColumn['size'] = 4294967295;
				}
				elseif(strcasecmp($aResults[$i]['Type'], 'tinytext') === 0)
				{
					$aColumn['size'] = 255;
				}
				elseif(strcasecmp($aResults[$i]['Type'], 'int unsigned') === 0)
				{
					$aColumn['min'] = 0;
					$aColumn['max'] = 4294967295;
				}
				elseif(strcasecmp($aResults[$i]['Type'], 'int') === 0)
				{
					$aColumn['min'] = -2147483648;
					$aColumn['max'] = 2147483647;
				}
				elseif(strcasecmp($aResults[$i]['Type'], 'tinyint unsigned') === 0)
				{
					$aColumn['min'] = 0;
					$aColumn['max'] = 255;
				}
				elseif(strcasecmp($aResults[$i]['Type'], 'tinyint') === 0)
				{
					$aColumn['min'] = -128;
					$aColumn['max'] = 127;
				}

				if($bNameAsKey)
				{
					$aColumns[$aColumn['name']] = $aColumn;
				}
				else
				{
					$aColumns[] = $aColumn;
				}
			}

			return $aColumns;
		}

		public function getColumnsErrors(string $sTableName, array $aColumnDefinitions, bool $bStrict = true)
		{
			$aColumnsWithErrors = [];
			$aCompare = clsDatabase::getColumnDefinitions($sTableName, true);
			foreach($aColumnDefinitions as $sColumnName => $aColumn)
			{
				if(array_key_exists($sColumnName, $aCompare))
				{
					foreach($aColumn as $k => $v)
					{
						if(!$bStrict && ($k == 'size' || $k == 'type'))
						{
							if(!is_null($aCompare[$sColumnName][$k]) && !is_null($v))
							{
								$sCompareValueSizeReplaced = preg_replace('/\([^)]+\)/', '', $aCompare[$sColumnName][$k]);
								$sValueSizeReplace = preg_replace('/\([^)]+\)/', '', $v);

								if($sCompareValueSizeReplaced !== $sValueSizeReplace)
								{
									$aColumnsWithErrors[] = $sColumnName;
									break;
								}
							}
						}
						elseif($aCompare[$sColumnName][$k] !== $v)
						{
							$aColumnsWithErrors[] = $sColumnName;
							break;
						}
					}
				}
				else
				{
					$aColumnsWithErrors[] = $sColumnName;
				}
			}

			return $aColumnsWithErrors;
		}

		// Returns the list of fieldnames within a table.
		public function getColumns(string $sTable, bool $bSort = true, bool $bReload = false)
		{
			if(!$this->isConnected())
			{
				return false;
			}

			if($bReload || !isset($this->aTableColumns[$sTable]))
			{
				$aColumns = [];

				$sQuery = "SHOW COLUMNS FROM `" . $this->escapeName($sTable) . "`;";
				$aResults = $this->getRecords($sQuery, true, true);

				for($i = 1; $i < sizeof($aResults); $i++)
				{
					$aColumns[] = $aResults[$i][$aResults[0][0]];
				}

				if($bSort)
				{
					if(sizeof($aColumns) > 1)
					{
						usort($aColumns, 'strcasecmp');
					}
				}

				$this->aTableColumns[$sTable] = $aColumns;
			}

			return $this->aTableColumns[$sTable];
		}

		// Returns the number of records found after running a SQL-statement.
		// No results will return 0.
		public function getCount(string $sQuery, bool $bIgnoreError = true)
		{
			$aResults = $this->getRecords($sQuery, $bIgnoreError, false);
			return sizeof($aResults);
		}

		// Detect database name
		public function getDatabase()
		{
			$sQuery = "SHOW DATABASE();";
			return $this->getValue($sQuery);
		}

		// Detect database name
		public function getDatabaseName()
		{
			return $this->aSettings['name'];
		}

		// Returns the last created record-id (only works after an INSERT-statement).
		public function getId()
		{
			return $this->getInsertId();
		}

		public function getIndentOptions(string $sQuery, string $sLabelColumn, string $sValueColumn = 'record_id', int $iParentId = 0, int $iLayer = 0, string $sPrefix = '')
		{
			return $this->getTreeOptions($sQuery, $sLabelColumn, $sValueColumn, $iParentId, $iLayer, $sPrefix);
		}

		// Returns the last created record-id (only works after an INSERT-statement).
		public function getInsertId()
		{
			return $this->oDatabase->insert_id;
		}

		public function getKeyRecords(string $sQuery, string|false|null $sKeyColumn = 'record_id')
		{
			$aRecords = $this->getRecords($sQuery);

			if(is_array($aRecords) && sizeof($aRecords))
			{
				// Autodetect key column
				if(empty($sKeyColumn))
				{
					foreach($aRecords[0] as $k => $v)
					{
						if($sKeyColumn === false)
						{
							$sKeyColumn = $k;
						}
						else
						{
							break;
						}
					}
				}

				// Fill array
				$aResult = [];

				for($i = 0; $i < sizeof($aRecords); $i++)
				{
					$aResult[$aRecords[$i][$sKeyColumn]] = $aRecords[$i];
				}

				return $aResult;
			}

			return [];
		}

		public function getKeyValues(string $sQuery, string|false $sKeyColumn = false, string|false $sValueColumn = false)
		{
			$aRecords = $this->getRecords($sQuery);

			if(is_array($aRecords) && sizeof($aRecords))
			{
				// Autodetect key & value column
				foreach($aRecords[0] as $k => $v)
				{
					if($sKeyColumn === false)
					{
						if(($sValueColumn === false) || !clsString::isEqual($k, $sValueColumn))
						{
							$sKeyColumn = $k;
						}
					}
					elseif($sValueColumn === false)
					{
						if(!clsString::isEqual($k, $sKeyColumn))
						{
							$sValueColumn = $k;
						}
					}
					else
					{
						break;
					}
				}

				// Fill array
				$aResult = [];

				for($i = 0; $i < sizeof($aRecords); $i++)
				{
					$aResult[$aRecords[$i][$sKeyColumn]] = $aRecords[$i][$sValueColumn];
				}

				return $aResult;
			}

			return [];
		}

		public function getLastError()
		{
			if($this->oDatabase->errno)
			{
				return $this->oDatabase->error;
			}

			return false;
		}

		// Detect database name
		public function getName()
		{
			return $this->aSettings['name'];
		}

		public function getNextId(string $sTable, string $sColumn = 'record_id', string $sPrefix = '', int $iLength = 20, int $iOffset = 1)
		{
			if(clsString::getOffset($sPrefix, '{') !== false)
			{
				$sPrefix = clsString::replace(['{Y}', '{y}', '{M}', '{m}', '{D}', '{d}'], [TIMESTAMP_YYYY, TIMESTAMP_YYYY, TIMESTAMP_MM, TIMESTAMP_MM, TIMESTAMP_DD, TIMESTAMP_DD], $sPrefix);
			}

			$iLength += clsString::getLength($sPrefix);

			$sql = "SELECT `" . $this->escapeName($sColumn) . "` FROM `" . $this->escapeName($sTable) . "`" . ($sPrefix ? " WHERE (`" . $this->escapeName($sColumn) . "` LIKE '" . $sPrefix . "%')" : "") . " ORDER BY `" . $this->escapeName($sColumn) . "` DESC LIMIT 1;";
			if($aRecord = $this->getRecord($sql))
			{
				$iOffset = intval(clsString::getSubstring($aRecord[$sColumn], clsString::getLength($sPrefix))) + 1;
				return clsString::fill($sPrefix, $iOffset, '0', $iLength);
			}
			else
			{
				return clsString::fill($sPrefix, $iOffset, '0', $iLength);
			}
		}

		public function getNextRecordId(string $sQuery, int $iRecordId, bool $bLoop = false)
		{
			$a = $this->getPrevNextRecordId($sQuery, $iRecordId, $bLoop);
			return $a[1];
		}

		public function getResource(string $sQuery, string $sClassName)
		{
			return static::getObject($sQuery, $sClassName);
		}

		public function getObject(string $sQuery, string $sClassName)
		{
			$oObject = null;

			if(class_exists($sClassName, false))
			{
				if($aRecord = $this->getRecord($sQuery))
				{
					$oObject = new $sClassName($aRecord);
				}
			}
			else
			{
				die('SQL Error: Unknown class - ' . $sClassName);
			}

			return $oObject;
		}

		public function getResources(string $sQuery, string $sClassName, ?string $sSortFunction = null)
		{
			return static::getObjects($sQuery, $sClassName, $sSortFunction = null);
		}

		public function getObjects(string $sQuery, string $sClassName, callable|string|null $sSortFunction = null)
		{
			$aObjects = [];

			if(class_exists($sClassName, false))
			{
				if($aRecords = $this->getRecords($sQuery))
				{
					foreach($aRecords as $aRecord)
					{
						$aObjects[] = new $sClassName($aRecord);
					}

					if($sSortFunction && is_callable($sSortFunction))
					{
						usort($aObjects, $sSortFunction);
					}
				}
			}
			else
			{
				die('SQL Error: Unknown class - ' . $sClassName);
			}

			return $aObjects;
		}

		public function getKeyResources(string $sQuery, string $sClassName, string $sKeyColumn = 'record_id')
		{
			return static::getKeyObjects($sQuery, $sClassName, $sKeyColumn);
		}

		public function getKeyObjects(string $sQuery, string $sClassName, string $sKeyColumn = 'record_id')
		{
			$aObjects = [];

			if(class_exists($sClassName, false))
			{
				if($aRecords = $this->getRecords($sQuery))
				{
					foreach($aRecords as $aRecord)
					{
						if(array_key_exists($sKeyColumn, $aRecord))
						{
							$aObjects[$aRecord[$sKeyColumn]] = new $sClassName($aRecord);
						}
					}

					ksort($aObjects);
				}
			}
			else
			{
				die('SQL Error: Unknown class - ' . $sClassName);
			}

			return $aObjects;
		}

		public function getParentId(string $sQuery, array|int $iRecordId)
		{
			$aRecords = $this->getRecords($sQuery);

			if(sizeof($aRecords) && array_key_exists('record_id', $aRecords[0]) && array_key_exists('record_parent', $aRecords[0]))
			{
				if(is_array($iRecordId))
				{
					$iRecordId = $iRecordId['record_id'];
				}

				foreach($aRecords as $aRecord)
				{
					if($aRecord['record_id'] == $iRecordId)
					{
						return $aRecord['record_parent'];
					}
				}
			}

			return false;
		}

		public function getPrefix()
		{
			$this->isConnected();
			return (empty($this->aSettings['prefix']) ? '' : $this->aSettings['prefix']);
		}

		public function getPrevNextRecordId(array|string $sQuery, int $iRecordId, bool $bLoop = false)
		{
			if(is_array($sQuery))
			{
				$aRecordIds = $sQuery;
			}
			else
			{
				$aRecordIds = $this->getValues($sQuery, 'record_id');
			}

			$iSize = sizeof($aRecordIds);
			$iCurrentIndex = false;
			$iPrevId = false;
			$iNextId = false;

			foreach($aRecordIds as $k => $v)
			{
				if($v == $iRecordId)
				{
					$iCurrentIndex = $k;
				}
			}

			if($iCurrentIndex !== false)
			{
				// Previous ID
				if(($iCurrentIndex - 1) < 0)
				{
					if($bLoop)
					{
						$iPrevId = $aRecordIds[$iSize - 1];
					}
				}
				else
				{
					$iPrevId = $aRecordIds[$iCurrentIndex - 1];
				}

				if($iPrevId === $iRecordId)
				{
					$iPrevId = false;
				}


				// Next ID
				if(($iCurrentIndex + 1) >= $iSize)
				{
					if($bLoop)
					{
						$iNextId = $aRecordIds[0];
					}
				}
				else
				{
					$iNextId = $aRecordIds[$iCurrentIndex + 1];
				}

				if($iNextId === $iRecordId)
				{
					$iNextId = false;
				}
			}

			return [$iPrevId, $iNextId];
		}

		public function getPrevRecordId(string $sQuery, int $iRecordId, bool $bLoop = false)
		{
			$a = $this->getPrevNextRecordId($sQuery, $iRecordId, $bLoop);
			return $a[0];
		}

		public function getQueryCopy(string $sTable, array $aRecord, array $aCustomColumns = [], array $aIgnoreColums = [], bool $bIgnoreRecordColumns = false, bool $bIgnoreHiddenColumns = false)
		{
			$aQueryValues = [];

			foreach($aRecord as $k => $v)
			{
				if($bIgnoreRecordColumns && clsString::startsWith($k, 'record_'))
				{
					// Ignore column
				}
				elseif($bIgnoreHiddenColumns && clsString::isHidden($k))
				{
					// Ignore column
				}
				elseif(array_key_exists($k, $aCustomColumns) || array_key_exists($k, $aIgnoreColums) || in_array($k, $aIgnoreColums))
				{
					// Ignore column
				}
				elseif(is_null($v))
				{
					$aQueryValues[$k] = $v;
				}
				elseif(is_strnum($v))
				{
					$aQueryValues[$k] = $v;
				}
				elseif(is_array($v))
				{
					$aQueryValues[$k] = $v;
				}
			}

			if(sizeof($aCustomColumns))
			{
				foreach($aCustomColumns as $k => $v)
				{
					if(is_null($v))
					{
						$aQueryValues[$k] = $v;
					}
					elseif(is_strnum($v))
					{
						$aQueryValues[$k] = $v;
					}
					elseif(is_array($v))
					{
						$aQueryValues[$k] = $v;
					}
				}
			}

			return "INSERT INTO `" . $this->escapeName($sTable) . "` SET " . $this->getQueryValues($aQueryValues) . ";";
		}

		// Find value in CSV field
		public function getQueryForCsv(string $sColumn = '', $xValue = [], bool $bAllowEmpty = false)
		{
			$sQuery = '';

			if(is_empty($xValue))
			{
				$sQuery .= "(0)";
			}
			elseif(is_array($xValue))
			{
				foreach($xValue as $sValue)
				{
					$sQuery .= ($sQuery ? " OR " : "") . "(`" . $this->escapeName($sColumn, true) . "` LIKE '%\"" . $this->escapeSql($sValue, true) . "\"%')";
				}

				$sQuery = "(" . $sQuery . ")";
			}
			else
			{
				$sValue = $xValue;
				$sQuery .= "(`" . $this->escapeName($sColumn, true) . "` LIKE '%\"" . $this->escapeSql($sValue) . "\"%')";
			}

			if($bAllowEmpty)
			{
				$sQuery = "((`" . $this->escapeName($sColumn, true) . "` IS NULL) OR (`" . $this->escapeName($sColumn, true) . "` = '') OR (" . $sQuery . "))";
			}

			return $sQuery;
		}

		public function getQueryForSearch(mixed $aColumns = [], mixed $aValues = [], bool $bAddCsvQuotes = false, bool $bLowerCase = false)
		{
			if(((is_array($aColumns) && sizeof($aColumns)) || (!is_array($aColumns) && clsString::getLength($aColumns))) && ((is_array($aValues) && sizeof($aValues)) || (!is_array($aValues) && clsString::getLength($aValues))))
			{
				// Good
			}
			else
			{
				return "(1)";
			}

			$sQuery = '';

			if(is_array($aColumns))
			{
				if(is_array($aValues))
				{
					foreach($aValues as $sValue)
					{
						if($bAddCsvQuotes)
						{
							$sValue = '"' . $sValue . '"';
						}

						$sQuery .= ($sQuery ? " AND " : "");

						$s = "";

						foreach($aColumns as $sColumn)
						{
							if($bLowerCase)
							{
								$s .= ($s ? " OR " : "") . "LOWER(`" . $this->escapeName($sColumn, true) . "`) LIKE '%" . $this->escapeSql(mb_strtolower($sValue), true) . "%'";
							}
							else
							{
								$s .= ($s ? " OR " : "") . "(`" . $this->escapeName($sColumn, true) . "` LIKE '%" . $this->escapeSql($sValue, true) . "%')";
							}
						}

						$sQuery .= "(" . $s . ")";
					}
				}
				else
				{
					$sValue = $aValues;

					if($bAddCsvQuotes)
					{
						$sValue = '"' . $sValue . '"';
					}

					$s = "";

					foreach($aColumns as $sColumn)
					{
						if($bLowerCase)
						{
							$s .= ($s ? " OR " : "") . "LOWER(`" . $this->escapeName($sColumn, true) . "`) LIKE '%" . $this->escapeSql(mb_strtolower($sValue), true) . "%'";
						}
						else
						{
							$s .= ($s ? " OR " : "") . "(`" . $this->escapeName($sColumn, true) . "` LIKE '%" . $this->escapeSql($sValue, true) . "%')";
						}
					}

					$sQuery .= "(" . $s . ")";
				}
			}
			else
			{
				$sColumn = $aColumns;

				if(is_array($aValues))
				{
					$s = "";

					foreach($aValues as $sValue)
					{
						if($bAddCsvQuotes)
						{
							$sValue = '"' . $sValue . '"';
						}

						if($bLowerCase)
						{
							$s .= ($s ? " OR " : "") . "LOWER(`" . $this->escapeName($sColumn, true) . "`) LIKE '%" . $this->escapeSql(mb_strtolower($sValue), true) . "%'";
						}
						else
						{
							$s .= ($s ? " OR " : "") . "(`" . $this->escapeName($sColumn, true) . "` LIKE '%" . $this->escapeSql($sValue, true) . "%')";
						}
					}

					$sQuery .= "(" . $s . ")";
				}
				else
				{
					$sValue = $aValues;

					if($bAddCsvQuotes)
					{
						$sValue = '"' . $sValue . '"';
					}

					if($bLowerCase)
					{
						$s .= ($s ? " OR " : "") . "LOWER(`" . $this->escapeName($sColumn, true) . "`) LIKE '%" . $this->escapeSql(mb_strtolower($sValue), true) . "%'";
					}
					else
					{
						$s .= ($s ? " OR " : "") . "(`" . $this->escapeName($sColumn, true) . "` LIKE '%" . $this->escapeSql($sValue, true) . "%')";
					}
				}
			}

			return $sQuery;
		}

		public function getQueryIn(array $aValues, string|false $sColumn = false, bool $bEscapeSql = true, bool $bEscapeInt = false)
		{
			$sQuery = "";

			if(is_empty($aValues))
			{
				return "(0)";
			}

			if($bEscapeInt)
			{
				foreach($aValues as $k => $v)
				{
					if(is_numeric($v))
					{
						$sQuery .= ($sQuery ? "," : "") . "'" . intval($v) . "'";
					}
				}
			}
			elseif($bEscapeSql)
			{
				foreach($aValues as $k => $v)
				{
					if(is_strnum($v))
					{
						$sQuery .= ($sQuery ? "," : "") . "'" . $this->escapeSql($v) . "'";
					}
				}
			}
			else
			{
				foreach($aValues as $k => $v)
				{
					if(is_strnum($v))
					{
						$sQuery .= ($sQuery ? "," : "") . "'" . $v . "'";
					}
				}
			}

            $sDefault = ($bEscapeInt ? '-1' : 'NULL');

			if($sColumn)
			{
				return "(`" . $this->escapeName($sColumn, true) . "` IN (" . ($sQuery ?: $sDefault) . "))";
			}

			return "(" . ($sQuery ?: $sDefault) . ")";
		}

		public function getQueryInCsv(mixed $aValues, string|false $sColumn = false, bool $bEscapeSql = true, bool $bEscapeInt = false)
		{
			if(!is_array($aValues))
			{
				$aValues = [$aValues];
			}

			if($bEscapeInt)
			{
				$aIntegers = [];

				foreach($aValues as $k => $v)
				{
					if(is_numeric($v) && clsSyntax::isInt($v))
					{
						$aIntegers[] = intval($v);
					}
				}

				$aValues = $aIntegers;
			}

			return static::getQueryForCsv($sColumn, $aValues, false);
		}

		public function getQueryValue($xValue, bool $bEmptyToNull = true)
		{
			if(is_numeric($xValue))
			{
				$sQueryValue = "'" . $this->escapeSql($xValue) . "'";
			}
			elseif(is_string($xValue))
			{
				if($bEmptyToNull && ($xValue === ''))
				{
					$sQueryValue = "NULL";
				}
				else
				{
					$sQueryValue = "'" . $this->escapeSql($xValue) . "'";
				}
			}
			elseif(is_null($xValue))
			{
				$sQueryValue = "NULL";
			}
			elseif(is_object($xValue) || is_array($xValue))
			{
				if(empty($xValue))
				{
					if($bEmptyToNull)
					{
						$sQueryValue = "NULL";
					}
					else
					{
						$sQueryValue = "[]";
					}
				}
				elseif(clsArray::isCompatibleForCsv($xValue))
				{
					$sQueryValue = "'" . $this->escapeSql(clsArray::toJsonCsv($xValue)) . "'";
				}
				else
				{
					$sQueryValue = "'" . $this->escapeSql(clsArray::toJson($xValue)) . "'";
				}
			}
			elseif(is_bool($xValue))
			{
				$sQueryValue = "'" . $this->escapeSql($xValue ? '1' : '0') . "'";
			}
			else
			{
				$sQueryValue = "NULL";
			}

			return $sQueryValue;
		}

		public function getQueryValues(array $aArray, bool $bEmptyToNull = true)
		{
			$sQueryValues = "";

			foreach($aArray as $k => $v)
			{
				$sQueryValues .= ($sQueryValues ? ", " : "") . "`" . $this->escapeName($k) . "` = " . $this->getQueryValue($v, $bEmptyToNull);
			}

			return $sQueryValues;
		}

		// Returns upto 1 record after running a SQL-statement.
		// No results will return FALSE.
		public function getRecord(string $sQuery, bool $bIgnoreError = false)
		{
			$aResults = $this->getRecords($sQuery, $bIgnoreError, false);

			if(sizeof($aResults) > 0)
			{
				return $aResults[0];
			}

			return false;
		}

		// Get first matching record from a recordset
		// method: 0=IS|1=HAS|2=START|3=END
		public function getRecordByColumn(string $sQuery, string $sColumn, $xValue, int $iOffset = 0, bool $bCaseSensitive = false, callable|string $sMethod = 'equal')
		{
			$aRecords = $this->getRecords($sQuery, true, false);
			$aResult = false;
			$sMethod = strtolower($sMethod);

			for($i = $iOffset; $i < sizeof($aRecords); $i++)
			{
				if(array_key_exists($sColumn, $aRecords[$i]))
				{
					if(in_array($sMethod, ['contain', 'contains', 'has', 'sub', 'substring'])) // Match partial
					{
						if(clsString::getOffset($aRecords[$i][$sColumn], $xValue, 0, $bCaseSensitive) !== false)
						{
							$aResult = $aRecords[$i];
							break;
						}
					}
					elseif(in_array($sMethod, ['start', 'starts', 'startswith'])) // Match start
					{
						if(clsString::startsWith($aRecords[$i][$sColumn], $xValue, $bCaseSensitive))
						{
							$aResult = $aRecords[$i];
							break;
						}
					}
					elseif(in_array($sMethod, ['end', 'ends', 'endswith'])) // Match end
					{
						if(clsString::endsWith($aRecords[$i][$sColumn], $xValue, $bCaseSensitive))
						{
							$aResult = $aRecords[$i];
							break;
						}
					}
					elseif(in_array($sMethod, ['equal', 'equals', 'is'])) // Full match
					{
						if(clsString::isEqual($aRecords[$i][$sColumn], $xValue, $bCaseSensitive))
						{
							$aResult = $aRecords[$i];
							break;
						}
					}
					elseif(is_callable($sMethod))
					{
						if(call_user_func_array($sMethod, [$aRecords[$i][$sColumn], $xValue, $bCaseSensitive]))
						{
							$aResult = $aRecords[$i];
							break;
						}
					}
					else
					{
						clsDebug::quit('Unknown filter method: ' . $sMethod, __FILE__, __LINE__);
					}
				}
			}

			return $aResult;
		}

		public function getRecordById(string $sQuery, int $iRecordId)
		{
			$aRecords = $this->getRecords($sQuery, true, false);

			foreach($aRecords as $aRecord)
			{
				if(array_key_exists('record_id', $aRecord))
				{
					if(clsString::isEqual($aRecord['record_id'], $iRecordId, true))
					{
						return $aRecord;
					}
				}
			}

			return false;
		}

		public function getRecordByKey(string $sQuery, string $sRecordKey, bool $bCaseSensitive = false)
		{
			$aRecords = $this->getRecords($sQuery, true, false);

			foreach($aRecords as $aRecord)
			{
				if(array_key_exists('record_key', $aRecord))
				{
					if(clsString::isEqual($aRecord['record_key'], $sRecordKey, $bCaseSensitive))
					{
						return $aRecord;
					}
				}
			}

			return false;
		}

		// Get first index of a matching record from a recordset
		public function getRecordIndexByColumn(string $sQuery, string $sColumn, string $sValue, int $iOffset = 0)
		{
			$aRecords = $this->getRecords($sQuery, true, false);
			$aResult = false;

			for($i = $iOffset; $i < sizeof($aRecords); $i++)
			{
				if(array_key_exists($sColumn, $aRecords[$i]) && clsString::isEqual($aRecords[$i][$sColumn], $sValue, false))
				{
					$aResult = $i;
					break;
				}
			}

			return $aResult;
		}

		// Returns all records as a 2D array after running a SQL-statement.
		public function getRecords(mixed $sQuery, bool $bIgnoreError = false, bool $bAddHeader = false, string|false $sIndexColumn = false)
		{
			if(!is_string($sQuery))
			{
				if(is_array($sQuery)) // Treat as SQL result
				{
					return $sQuery;
				}

				return [];
			}

			$sQuery = $this->_setPrefix($sQuery);
			$aResults = [];

			if($this->isConnected())
			{
				try
				{
					if($aRecords = $this->oDatabase->query($sQuery))
					{
						if($bAddHeader)
						{
							$aHeader = [];

							if($aRecords->num_rows > 0)
							{
								$aResult = $aRecords->fetch_assoc();

								foreach($aResult as $sKey => $sVal)
								{
									$aHeader[] = $sKey;
								}

								$aResults[] = $aHeader;
								$aResults[] = $aResult;
							}
							else
							{
								while($aField = $aRecords->fetch_field())
								{
									$aHeader[] = $aField->name;
								}

								$aResults[] = $aHeader;
							}
						}

						if($sIndexColumn)
						{
							while($aResult = $aRecords->fetch_assoc())
							{
								$k = $aResult[$sIndexColumn];
								$aResults[$k] = $aResult;
							}
						}
						else
						{
							while($aResult = $aRecords->fetch_assoc())
							{
								$aResults[] = $aResult;
							}
						}

						$aRecords->free();
					}
					elseif(!$bIgnoreError)
					{
						$this->_reportError($sQuery);
					}
				}
				catch(Exception $oException)
				{
					if(!$bIgnoreError)
					{
						$this->_reportError($sQuery);
					}
				}
			}
			else
			{
				clsDebug::quit('Trying to execute query without a database connection.', __FILE__, __LINE__);
			}

			return $aResults;
		}

		// Get first matching record from a recordset
		// method: 0=IS|1=HAS|2=START|3=END
		public function getRecordsByColumn(string $sQuery, string $sColumn, $xValue, int $iOffset = 0, bool $bCaseSensitive = false, callable|string $sMethod = 'equal')
		{
			$aRecords = $this->getRecords($sQuery, true, false);
			$aResults = [];
			$sMethod = strtolower($sMethod);

			for($i = $iOffset; $i < sizeof($aRecords); $i++)
			{
				if(array_key_exists($sColumn, $aRecords[$i]))
				{
					if(in_array($sMethod, ['contain', 'contains', 'has', 'sub', 'substring'])) // Match partial
					{
						if(clsString::getOffset($aRecords[$i][$sColumn], $xValue, 0, $bCaseSensitive) !== false)
						{
							$aResults[] = $aRecords[$i];
						}
					}
					elseif(in_array($sMethod, ['start', 'starts', 'startswith'])) // Match start
					{
						if(clsString::startsWith($aRecords[$i][$sColumn], $xValue, $bCaseSensitive))
						{
							$aResults[] = $aRecords[$i];
						}
					}
					elseif(in_array($sMethod, ['end', 'ends', 'endswith'])) // Match end
					{
						if(clsString::endsWith($aRecords[$i][$sColumn], $xValue, $bCaseSensitive))
						{
							$aResults[] = $aRecords[$i];
						}
					}
					elseif(in_array($sMethod, ['equal', 'equals', 'is'])) // Full match
					{
						if(clsString::isEqual($aRecords[$i][$sColumn], $xValue, $bCaseSensitive))
						{
							$aResults[] = $aRecords[$i];
						}
					}
					elseif(is_callable($sMethod))
					{
						if(call_user_func_array($sMethod, [$aRecords[$i][$sColumn], $xValue, $bCaseSensitive]))
						{
							$aResults[] = $aRecords[$i];
						}
					}
					else
					{
						clsDebug::quit('Unknown filter method: ' . $sMethod, __FILE__, __LINE__);
					}
				}
			}

			return $aResults;
		}

		public function getRecordsById(string $sQuery, mixed $aRecordIds)
		{
			if(!is_array($aRecordIds))
			{
				$aRecordIds = clsString::toArray($aRecordIds);
			}

			$aRecords = $this->getRecords($sQuery, true, false);

			// Order the records in the same way as given by $aRecordIds
			$aResults = [];

			foreach($aRecordIds as $sRecordId)
			{
				foreach($aRecords as $aRecord)
				{
					if(array_key_exists('record_id', $aRecord))
					{
						if(clsString::isEqual($aRecord['record_id'], $sRecordId, true))
						{
							$aResults[] = $aRecord;
							break;
						}
					}
				}
			}

			return $aResults;
		}

		public function getRecordsByKey(string $sQuery, mixed $aRecordKeys, bool $bCaseSensitive = false)
		{
			if(!is_array($aRecordKeys))
			{
				$aRecordKeys = clsString::toArray($aRecordKeys);
			}

			$aRecords = $this->getRecords($sQuery, true, false);

			// Order the records in the same way as given by $aRecordKeys
			$aResults = [];

			foreach($aRecordKeys as $sRecordKey)
			{
				foreach($aRecords as $aRecord)
				{
					if(array_key_exists('record_key', $aRecord))
					{
						if(clsString::isEqual($aRecord['record_key'], $sRecordKey, $bCaseSensitive))
						{
							$aResults[] = $aRecord;
							break;
						}
					}
				}
			}

			return $aResults;
		}

		public function getResult(string $sQuery, bool $bIgnoreError = false)
		{
			return $this->getResults($sQuery, $bIgnoreError);
		}

		// Returns all records as a 2D array after running a SQL-statement.
		public function getResults(mixed $sQuery, bool $bIgnoreError = false)
		{
			if(!is_string($sQuery))
			{
				return null;
			}

			$sQuery = $this->_setPrefix($sQuery);

			if($this->isConnected())
			{
				try
				{
					return $this->oDatabase->query($sQuery);
				}
				catch(Exception $oException)
				{
					if(!$bIgnoreError)
					{
						$this->_reportError($sQuery);
					}
				}
			}
			else
			{
				clsDebug::quit('Trying to execute query without a database connection.', __FILE__, __LINE__);
			}

			return null;
		}

		public function getSelectOptions(array|string $sQuery, string $sLabelColumn, string $sValueColumn = 'record_id', string|false $sEmptyLabel = false)
		{
			$aRecords = $this->getRecords($sQuery);
			$aSelectOptions = [];

			if(is_string($sEmptyLabel) && !is_empty($sEmptyLabel))
			{
				$aSelectOptions[] = ['label' => $sEmptyLabel, 'value' => ''];
			}

			if(sizeof($aRecords) && array_key_exists($sLabelColumn, $aRecords[0]) && array_key_exists($sValueColumn, $aRecords[0]))
			{
				foreach($aRecords as $aRecord)
				{
					$aSelectOptions[] = ['label' => $aRecord[$sLabelColumn], 'value' => $aRecord[$sValueColumn]];
				}
			}

			return $aSelectOptions;
		}

		public static function getStatusOptions(array $aStatusses = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9], bool $bRequired = true, bool $bBackgroundColors = false)
		{
			$aOptions = [];

			foreach($aStatusses as $v)
			{
				if(clsSyntax::isInt($v))
				{
					$aOptions[] = ['label' => clsLanguage::getText(false, 'RECORD_STATUS:' . $v), 'value' => $v, 'class' => ($bBackgroundColors ? 'background-status-' . $v : '')];
				}
			}

			if(!$bRequired || !$aOptions)
			{
				array_unshift($aOptions, ['label' => '-', 'value' => '']);
			}

			return $aOptions;
		}

		public function getTableCreate(string $sTableName)
		{
			$sql = "SHOW CREATE TABLE `" . clsDatabase::escapeName($sTableName) . "`";
			if($sQuery = clsDatabase::getValue($sql, 'Create Table'))
			{
				$sQuery = "CREATE TABLE IF NOT EXISTS `#_" . substr($sQuery, strpos($sQuery, '_') + 1);
				$sQuery = clsString::replace(CR, '', $sQuery);
				$sQuery = clsString::replace(LF, CRLF, $sQuery);

				if(($iStrPos = clsString::getOffsetRight($sQuery, ' ENGINE=')) !== false)
				{
					if(($iStrPos = clsString::getOffset($sQuery, ' ', $iStrPos + 8)) !== false)
					{
						$sQuery = clsString::getSubstring($sQuery, 0, $iStrPos);
					}
				}

				$sQuery .= ' AUTO_INCREMENT=1;';
				return $sQuery;
			}

			return false;
		}

		// Returns the list of tables within the current database.
		// $bPrefix comments:	Doesn't properly work when there are prefixes like: #gmu_ & #gmu_test and you only want #gmu_
		// 						Also do we want to replace the prefix with '#'?
		public function getTables(bool $bSort = true, bool $bReload = false, bool $bPrefix = true)
		{
			if(!$this->isConnected())
			{
				return [];
			}

			if(!$this->getPrefix())
			{
				$bPrefix = false;
			}

			if($bReload || ($this->aTables === false))
			{
				$aTables = [];
				$this->aTableColumns = [];

				$sQuery = "SHOW TABLES FROM `" . $this->aSettings['name'] . "`;";
				$aResults = $this->getRecords($sQuery, false, true);

				if($bPrefix)
				{
					for($i = 1; $i < sizeof($aResults); $i++)
					{
						$sTableName = $aResults[$i][$aResults[0][0]];

						if($this->checkPrefix($sTableName))
						{
							$aTables[] = $sTableName;
						}
					}
				}
				else
				{
					for($i = 1; $i < sizeof($aResults); $i++)
					{
						$aTables[] = $aResults[$i][$aResults[0][0]];
					}
				}

				if($bSort)
				{
					if(sizeof($aTables) > 1)
					{
						usort($aTables, 'strcasecmp');
					}
				}

				$this->aTables = $aTables;
			}

			return $this->aTables;
		}

		public function getTreeOptions(string $sQuery, string $sLabelColumn, string $sValueColumn = 'record_id', int $iParentId = 0, int $iLayer = 0, string $sPrefix = '----')
		{
			$aRecords = $this->getRecords($sQuery);

			if(sizeof($aRecords) && array_key_exists($sLabelColumn, $aRecords[0]) && array_key_exists($sValueColumn, $aRecords[0]) && array_key_exists('record_id', $aRecords[0]) && array_key_exists('record_parent', $aRecords[0]))
			{
				return $this->_getTreeOptions($aRecords, $sLabelColumn, $sValueColumn, $iParentId, $iLayer, $sPrefix);
			}

			return [];
		}

		protected function _getTreeOptions(array &$aRecords, string $sLabelColumn, string $sValueColumn, int $iParentId = 0, int $iLayer = 0, string $sPrefix = '')
		{
			$aTreeOptions = [];

			foreach($aRecords as $k => $aRecord)
			{
				if($aRecord['record_parent'] == $iParentId)
				{
					$aTreeOptions[] = ['label' => (($iLayer && $sPrefix) ? str_repeat($sPrefix, $iLayer) . ' ' : '') . $aRecord[$sLabelColumn], 'value' => $aRecord[$sValueColumn], 'layer' => $iLayer, 'indent' => $iLayer];

					$a = $this->_getTreeOptions($aRecords, $sLabelColumn, $sValueColumn, $aRecord['record_id'], $iLayer + 1, $sPrefix);
					$aTreeOptions = array_merge($aTreeOptions, $a);
				}
			}

			return $aTreeOptions;
		}

		public function getUniqueValues(string $sQuery, string|false $sColumn = false, bool $bSortByValue = false, bool $bRemoveEmpty = false)
		{
			$aValues = $this->getValues($sQuery, $sColumn, false);
			$aValues = array_unique($aValues);

			// Remove all empty values
			if($bRemoveEmpty)
			{
				$aValues = array_filter($aValues, 'not_empty');
			}

			if($bSortByValue)
			{
				sort($aValues);
			}

			return $aValues;
		}

		public function getValue(string $sQuery, string|bool $sColumn = false, bool $bIgnoreError = false)
		{
			if($sColumn === true)
			{
				$sColumn = false;
				$bIgnoreError = true;
			}

			$aRecord = $this->getRecord($sQuery, $bIgnoreError);

			if(is_array($aRecord) && sizeof($aRecord))
			{
				if($sColumn === false) // Detect first column name
				{
					foreach($aRecord as $k => $v)
					{
						$sColumn = $k;
						break;
					}
				}

				return $aRecord[$sColumn];
			}

			return false;
		}

		// Get first matching record from a recordset
		public function getValueByColumn(string $sQuery, string $sColumn, $xValue, string $sReturnColumn = 'record_id', int $iOffset = 0, bool $bCaseSensitive = false, string $sMethod = 'equal')
		{
			$aRecord = $this->getRecordByColumn($sQuery, $sColumn, $xValue, $iOffset, $bCaseSensitive, $sMethod);

			if(is_array($aRecord) && array_key_exists($sReturnColumn, $aRecord))
			{
				return $aRecord[$sReturnColumn];
			}

			return false;
		}

		public function getValues(string $sQuery, string|bool $sColumn = false, bool $bIgnoreError = false)
		{
			if($sColumn === true)
			{
				$sColumn = false;
				$bIgnoreError = true;
			}

			$aRecords = $this->getRecords($sQuery, $bIgnoreError);

			if(is_array($aRecords) && sizeof($aRecords))
			{
				if($sColumn === false) // Detect first column name
				{
					foreach($aRecords[0] as $k => $v)
					{
						$sColumn = $k;
						break;
					}
				}

				$aResult = [];

				for($i = 0; $i < sizeof($aRecords); $i++)
				{
					if(array_key_exists($sColumn, $aRecords[$i]))
					{
						$aResult[] = $aRecords[$i][$sColumn];
					}
				}

				return $aResult;
			}

			return [];
		}

		// Get all matching records from a recordset
		// method: 0=IS|1=HAS|2=START|3=END
		public function getValuesByColumn(string $sQuery, string $sColumn, $xValue = 0, string $sReturnColumn = 'record_id', int $iOffset = 0, bool $bCaseSensitive = false, string $sMethod = 'equal')
		{
			$aRecords = $this->getRecordsByColumn($sQuery, $sColumn, $xValue, $iOffset, $bCaseSensitive, $sMethod);

			$aValues = [];

			foreach($aRecords as $aRecord)
			{
				if(array_key_exists($sReturnColumn, $aRecord))
				{
					$aValues[] = $aRecord[$sReturnColumn];
				}
			}

			return $aValues;
		}

		public function hasChildren(string $sQuery, array|int $iRecordId)
		{
			$aRecords = $this->getRecords($sQuery);

			if(sizeof($aRecords) && array_key_exists('record_id', $aRecords[0]) && array_key_exists('record_parent', $aRecords[0]))
			{
				if(is_array($iRecordId))
				{
					$iRecordId = $iRecordId['record_id'];
				}

				foreach($aRecords as $aRecord)
				{
					if($aRecord['record_parent'] == $iRecordId)
					{
						return true;
					}
				}
			}

			return false;
		}

		public function hasParent(string $sQuery, array|int $iRecordId)
		{
			$aRecords = $this->getRecords($sQuery);

			if(sizeof($aRecords) && array_key_exists('record_id', $aRecords[0]) && array_key_exists('record_parent', $aRecords[0]))
			{
				if(is_array($iRecordId))
				{
					$iRecordId = $iRecordId['record_id'];
				}

				foreach($aRecords as $aRecord)
				{
					if($aRecord['record_id'] == $iRecordId)
					{
						return !empty($aRecord['record_parent']);
					}
				}
			}

			return false;
		}

		public function insert(string $sQuery, bool $bIgnoreError = false)
		{
			if($this->execute($sQuery, $bIgnoreError))
			{
				return $this->getInsertId();
			}

			return false;
		}

		// Returns true if a column exists, false otherwise.
		// Note: Columnnames are CASE SENSITIVE in MySQL!!
		public function isColumn(array|string $sTable, string $sColumn, bool $bReload = false)
		{
			// Get all columns withing table
			$aColumns = $this->getColumns($sTable, true, $bReload);
			return in_array($sColumn, $aColumns);
		}

		public function isConnected(bool $bAutoConnect = true)
		{
			if($bAutoConnect && empty($this->oDatabase))
			{
				return $this->autoconnect();
			}

			return !empty($this->oDatabase);
		}

		// Returns TRUE when record found, FALSE otherwise
		public function isRecord(string $sQuery, bool $bIgnoreError = true)
		{
			$aResults = $this->getRecords($sQuery, $bIgnoreError, false);

			if(sizeof($aResults) > 0)
			{
				return true;
			}

			return false;
		}

		// See if $record is equal to $compare
		public function isRecordEqual(array $aRecord, array $aCompare, ?array $aValidateColumns = null, ?array $aIgnoreColumns = null, bool $bIgnoreRecordColumns = true)
		{
			foreach($aCompare as $k => $v)
			{
				if(!array_key_exists($k, $aRecord))
				{
					// Ignore
				}
				elseif($aValidateColumns && !in_array($k, $aValidateColumns))
				{
					// Ignore
				}
				elseif($aIgnoreColumns && in_array($k, $aIgnoreColumns))
				{
					// Ignore
				}
				elseif($bIgnoreRecordColumns && (substr($k, 0, 7) == 'record_'))
				{
					// Ignore
				}
				elseif(is_numeric($v) && is_numeric($aRecord[$k]))
				{
					if(round($v, 8) != round($aRecord[$k], 8))
					{
						return false;
					}
				}
				else
				{
					if($this->getQueryValue($v) != $this->getQueryValue($aRecord[$k]))
					{
						return false;
					}
				}
			}

			return true;
		}

		// Returns true if table exists, false otherwise.
		// Note: Tablenames are CASE SENSITIVE in MySQL!!
		public function isTable(string $sTable)
		{
			if(!$this->isConnected())
			{
				return false;
			}

			if($this->aSettings['prefix'] !== false)
			{
				if(clsString::getSubstring($sTable, 0, 2) == '#_') // Tablename starts with #_
				{
					$sTable = $this->aSettings['prefix'] . '_' . clsString::getSubstring($sTable, 2);
				}
			}

			// Get all tables withing database
			$aTables = $this->getTables();
			return in_array($sTable, $aTables);
		}

		// Returns true if a column contains a translation (columname ends with _xx-xx), false otherwise.
		// Note: Column names are CASE SENSITIVE in MySQL!!
		public function isTranslation(string $sColumn)
		{
			$sColumn = substr($sColumn, -6, 6);

			if(preg_match('/^_[a-z][a-z]-[a-z][a-z]$/', $sColumn))
			{
				return true;
			}

			return false;
		}

		public function reloadTables()
		{
			$this->getTables(true, true);
		}

		public function removeDuplicateRecords(array $aRecords, array|false $aColumns = false)
		{
			$aResults = [];

			for($i = 0; $i < sizeof($aRecords); $i++)
			{
				if($aRecords[$i])
				{
					// Save record
					$aResults[] = $aRecords[$i];

					// Remove duplicate records
					for($j = ($i + 1); $j < sizeof($aRecords); $j++)
					{
						if($aRecords[$j])
						{
							$bMatch = true;

							foreach($aRecords[$i] as $k => $v)
							{
								if(($aColumns === false) || in_array($k, $aColumns))
								{
									if(array_key_exists($k, $aRecords[$j]) && clsString::isEqual($aRecords[$j][$k], $v, true))
									{
										// Column matches
										// echo 'Column ' . $k . ' of Record ' . $j . ' matches.' . BRLF;
									}
									else
									{
										// echo 'Column ' . $k . ' of Record ' . $j . ' does not match.' . BRLF;
										$bMatch = false;
										break;
									}
								}
							}

							if($bMatch)
							{
								// echo 'Removing #' . $j . BRLF;
								$aRecords[$j] = false;
							}
						}
					}
				}
			}

			return $aResults;
		}

		public function _reportError(string $sQuery)
		{
			$sReport = '
<h1>Error in query:</h1>

<h3>Query:</h3>
<pre>' . $sQuery . '</pre>

<h3>Error number:</h3>
<pre>' . htmlentities($this->oDatabase->errno) . '</pre>

<h3>Error message:</h3>
<pre>' . htmlentities($this->oDatabase->error) . '</pre>

<h3>Debug backtrace:</h3>';

			if(method_exists('clsArray', 'toTable'))
			{
				$sReport .= clsArray::toTable(debug_backtrace(), true);
			}
			else
			{
				$sReport .= '<pre>' . var_export(debug_backtrace(), true) . '</pre>';
			}

			if(class_exists('clsDebug', false))
			{
				clsDebug::notice($sQuery, __FILE__, __LINE__);
				clsDebug::notice($this->oDatabase->error, __FILE__, __LINE__);
				clsDebug::notice(debug_backtrace(), __FILE__, __LINE__);
			}

			if(defined('DEBUG_MODE') && DEBUG_MODE)
			{
				die($sReport);
			}
			else
			{
				die('A database error occured. Please contact your webmaster.');
			}
		}

		public function setPrefix(string $sTablePrefix)
		{
			$this->aSettings['prefix'] = $sTablePrefix;
		}

		// Replace tablenames with # for the given prefix
		public function _setPrefix(string $sQuery)
		{
			if(!$this->isConnected())
			{
				clsDebug::quit('Trying to execute query without a database connection.', __FILE__, __LINE__);
			}

			if($this->aSettings['prefix'] !== false)
			{
				return clsString::replace('`#_', '`' . $this->aSettings['prefix'] . '_', $sQuery);
			}

			return $sQuery;
		}

		public function toCsv(mixed $aValues)
		{
			if(is_array($aValues) && sizeof($aValues))
			{
				return clsArray::toCsv($aValues);
			}

			return '';
		}

		// Build a JSON-string from an array
		public function toJson(mixed $aValues)
		{
			if(is_array($aValues) && sizeof($aValues))
			{
				return clsArray::toJson($aValues);
			}

			return null;
		}

		// Build a JSONCSV-string from an array
		public function toJsonCsv(array $aArray, bool $bStrict = true)
		{
			return clsArray::toJsonCsv($aArray, $bStrict);
		}

		public function update(string $sQuery, bool $bIgnoreError = false)
		{
			if($this->execute($sQuery, $bIgnoreError))
			{
				return $this->getAffectedRows();
			}

			return 0;
		}
	}
