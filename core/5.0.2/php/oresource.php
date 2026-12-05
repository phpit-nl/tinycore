<?php

	require_once('php/resourcefield.cls.php');
	require_once('php/resourceform.cls.php');
	require_once('php/resourcelist.cls.php');

	class oResource
	{
		protected $aRecord = null;
		protected $aRecordSettings = null;
		protected $aRecordTranslations = null;
		protected static $aRecordTypes = null;

		protected static $aResources = [];
		protected static $aResourceConfig = null;
		protected static $aResourceInfo = [];
		protected static $sResourceLabelColumn = null;
		protected static $aResourceLanguages = ['en-us', 'nl-nl'];
		protected static $aResourceSearchColumns = null;
		protected static $sResourceTable = null;
		protected static $sResourceValueColumn = 'record_id';


		public function __construct(mixed $aRecord, array $aParams = [])
		{
			if(is_array($aRecord))
			{
				$this->aRecord = $aRecord;
			}
			elseif(is_numeric($aRecord))
			{
				if($aRecord = clsDatabase::selectById(static::getResourceTable(), intval($aRecord)))
				{
					$this->aRecord = $aRecord;
				}
			}

			if($this->aRecord)
			{
				$this->aRecordSettings = [];
				$this->aRecordTranslations = [];

				if(array_key_exists('record_settings', $this->aRecord))
				{
					$this->aRecordSettings = clsJson::toArray($this->aRecord['record_settings']);
				}

				if(!empty($this->aRecord['record_id']) && ($sTranslationTable = static::getTranslationTable()))
				{
					$sql = "SELECT * FROM `" . clsDatabase::escapeName($sTranslationTable) . "` AS `t` WHERE (`t`.`record_id` = '" . $this->aRecord['record_id'] . "') ORDER BY `t`.`record_language` ASC;";
					if($aTranslations = clsDatabase::getKeyRecords($sql, 'record_language'))
					{
						foreach($aTranslations as $sLanguageCode => $aTranslation)
						{
							if(empty($this->aRecordTranslations[$sLanguageCode]))
							{
								$this->aRecordTranslations[$sLanguageCode] = [];
							}

							$this->aRecordTranslations[$sLanguageCode] = array_merge($this->aRecordTranslations[$sLanguageCode], $aTranslation);
						}
					}
				}
				elseif(array_key_exists('record_translations', $this->aRecord))
				{
					$this->aRecordTranslations = clsJson::toArray($this->aRecord['record_translations']);
				}
			}
		}

		// Retrieve setting as an array
		public function a(string $sKey, $xDefault = [])
		{
			if($sValue = $this->v($sKey, $xDefault))
			{
				$a = clsString::toArray($sValue);

				if(is_array($a))
				{
					return $a;
				}
			}

			return $xDefault;
		}

		// Can you add a resource
		public static function allowResourceAdd(?object $oResource = null, array $aParams = [])
		{
			return true;
		}

		// Can you backup resources
		public static function allowResourceBackup(?object $oResource = null, array $aParams = [])
		{
			return true;
		}

		// Can you configurate a resource
		public static function allowResourceConfig(array $aParams = [])
		{
			return true;
		}

		// Can you copy a resource
		public static function allowResourceCopy(?object $oResource = null, array $aParams = [])
		{
			return true;
		}

		// Can you delete a resource
		public static function allowResourceDelete(?object $oResource = null, array $aParams = [])
		{
			return true;
		}

		// Can you edit a resource
		public static function allowResourceEdit(?object $oResource = null, array $aParams = [])
		{
			return true;
		}

		// Can you export a resource
		public static function allowResourceExport(?object $oResource = null, array $aParams = [])
		{
			return true;
		}

		// Can you import a resource
		public static function allowResourceImport(?object $oResource = null, array $aParams = [])
		{
			return true;
		}

		// Can you list resources
		public static function allowResourceList(array $aParams = [])
		{
			return true;
		}

		// Can you restore resources
		public static function allowResourceRestore(?object $oResource = null, array $aParams = [])
		{
			return true;
		}

		// Can you view resources
		public static function allowResourceView(array $aParams = [])
		{
			return true;
		}

		// Can you search resources
		public static function allowResourceSearch(array $aParams = [])
		{
			$sDefaultFile = clsFile::getAbsolutePath('/snippets/search/default.php');
			$sSnippetFile = clsFile::getAbsolutePath('/snippets/search/' . static::getResourceType() . '.php');
			return static::isColumn('record_search') && (is_file($sSnippetFile) || ((DEBUG_MODE >= 5) && is_file($sDefaultFile)));
		}

		// All values are a match
		public function and($sKey, $aValues)
		{
			if($a = $this->a($sKey))
			{
				foreach($aValues as $v)
				{
					if(!in_array($v, $a))
					{
						return false;
					}
				}

				return true;
			}

			return false;
		}

		public function backupData(bool $bForce = false)
		{
			if(static::allowResourceBackup($this))
			{
				if($bForce || !$this->hasBackup(true))
				{
					$aRecordData = [
						'record_created' => TIMESTAMP_NOW,
						'record_code' => clsRandom::getCode(50),
						'record_settings' => $this->getRecordData(),
						'resource_class' => static::getResourceClass(),
						'resource_date' => TIMESTAMP_YMD,
						'resource_id' => $this->getId(),
					];

					return clsDatabase::insertById('#_resource_backups', null, $aRecordData);
				}
			}

			return null;
		}

		public static function bulkResourceDelete(array $aRecordIds = [], ?string $sValue = null, array $aParams = [])
		{
			foreach($aRecordIds as $iRecordId)
			{
				if($oResource = static::getResourceById($iRecordId))
				{
					if(static::allowResourceDelete($oResource, $aParams))
					{
						static::saveResourceDelete(null, $oResource, $aParams);

						if(method_exists($oResource, '_bulkResourceDelete'))
						{
							$oResource->_bulkResourceDelete($sValue, $aParams);
						}
					}
				}
			}

			return true;
		}

		public static function bulkResourceExport(array $aRecordIds = [], ?string $sValue = null, array $aParams = [])
		{
			$aExportData = [];

			if($a = static::getExportHeader($aParams))
			{
				$aExportData[] = $a;
			}

			foreach($aRecordIds as $iRecordId)
			{
				if($oResource = static::getResourceById($iRecordId))
				{
					if(static::allowResourceExport($oResource, $aParams))
					{
						if($a = $oResource->getExportData($aParams))
						{
							$aExportData[] = $a;
						}
					}
				}
			}

			if($aExportData)
			{
				// Save export to disk
				$sFileName = static::getResourceSlug() . '-' . date('Ymd') . '.' . clsRandom::getCode(32) . '.csv';
				$sFilePath = ROOT_PATH . '/data/temp/' . $sFileName;
				$sFileUrl = ROOT_URL . '/data/temp/' . $sFileName;

				clsArray::toCsv($aExportData, $sFilePath, (empty($aParams['seperator']) ? ';' : $aParams['seperator']));

				return [
					'data' => [
						'javascripts' => [
							'window.open(\'' . $sFileUrl . '\');',
						],
					],
				];
			}
			else
			{
				return [
					'data' => [
						'javascripts' => [
							'alert(\'' . clsString::escapeJavascript(t('No export data found.')) . '\');',
						],
					],
				];
			}
		}

		public static function bulkResourceUpdateRecordStatus(array $aRecordIds = [], ?string $sValue = null, array $aParams = [])
		{
			if(is_numeric($sValue))
			{
				foreach($aRecordIds as $iRecordId)
				{
					if($oResource = static::getResourceById($iRecordId))
					{
						if(static::allowResourceEdit($oResource, $aParams))
						{
							$oResource->mergeData(['record_status' => intval($sValue)]);

							if(method_exists($oResource, '_bulkResourceUpdateRecordStatus'))
							{
								$oResource->_bulkResourceUpdateRecordStatus($sValue, $aParams);
							}
						}
					}
				}
			}

			return true;
		}

		public static function bulkResourceUpdateRecordType(array $aRecordIds = [], ?string $sValue = null, array $aParams = [])
		{
			foreach($aRecordIds as $iRecordId)
			{
				if($oResource = static::getResourceById($iRecordId))
				{
					if(static::allowResourceEdit($oResource, $aParams))
					{
						$oResource->mergeData(['record_type' => $sValue]);

						if(method_exists($oResource, '_bulkResourceUpdateRecordType'))
						{
							$oResource->_bulkResourceUpdateRecordType($sValue, $aParams);
						}
					}
				}
			}

			return true;
		}

		public static function bulkResourceUpdateStatus(array $aRecordIds = [], ?string $sValue = null, array $aParams = [])
		{
			if(is_numeric($sValue))
			{
				foreach($aRecordIds as $iRecordId)
				{
					if($oResource = static::getResourceById($iRecordId))
					{
						if(static::allowResourceEdit($oResource, $aParams))
						{
							$oResource->mergeData(['status' => intval($sValue)]);

							if(method_exists($oResource, '_bulkResourceUpdateStatus'))
							{
								$oResource->_bulkResourceUpdateStatus($sValue, $aParams);
							}
						}
					}
				}
			}

			return true;
		}

		// Parse to content
		public function c(string $sKey, array $aParams = [])
		{
			if($sText = $this->v($sKey, ''))
			{
				// Fix ===
				if(!empty($aParams['glue']) && is_string($aParams['glue']))
				{
					$sText = clsString::splitbyChar($sText, '=', $aParams['glue']);
				}

				// Fix <br>
				$sText = clsString::escapeBR($sText, $aParams['spacing'] ?? 7);
			}

			return $sText;
		}

		public function __call($sMethod, $__aParams = [])
		{
			$aParams = $__aParams[0] ?? [];

			if(substr($sMethod, 0, 3) === 'get')
			{
				if(substr($sMethod, -2, 2) === 'Id') // $oResource->getResourceId()
				{
					if($aResourceInfo = static::getResourceInfo(strtolower(substr($sMethod, 3, -2))))
					{
						if(!$iRecordId = $this->i($aResourceInfo['name'] . '_id'))
						{
							if(!clsDatabase::isColumn(static::getResourceTable(), $aResourceInfo['name'] . '_id')) // Column not found in resource table
							{
								if(clsDatabase::isColumn($aResourceInfo['class']::getResourceTable(), static::getResourceName() . '_id')) // Resource is FOREIGN_KEY in related table
								{
									$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName($aResourceInfo['class']::getResourceTable()) . "` AS `r` WHERE (`r`.`" .  clsDatabase::escapeName(static::getResourceName() . '_id') . "` = '" . $this->getId() . "')" . static::_getResourceFilter($aParams, true) . static::_getResourceSort($aParams) . " LIMIT 1;";
									$iRecordId = clsDatabase::getValue($sql);
								}
								elseif(clsDatabase::isColumn($aResourceInfo['class']::getResourceTable(), static::getResourceName() . '_ids')) // Resource is FOREIGN_KEY in related table
								{
									$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName($aResourceInfo['class']::getResourceTable()) . "` AS `r` WHERE (`r`.`" .  clsDatabase::escapeName(static::getResourceName() . '_ids') . "` LIKE '%\"" . $this->getId() . "\"%')" . static::_getResourceFilter($aParams, true) . static::_getResourceSort($aParams) . " LIMIT 1;";
									$iRecordId = clsDatabase::getValue($sql);
								}
							}
						}

						return $iRecordId;
					}
				}
				elseif(substr($sMethod, -3, 3) === 'Ids') // $oResource->getResourceIds()
				{
					if($aResourceInfo = static::getResourceInfo(strtolower(substr($sMethod, 3, -3))))
					{
						if(!$aRecordIds = $this->a($aResourceInfo['name'] . '_ids'))
						{
							if(!clsDatabase::isColumn(static::getResourceTable(), $aResourceInfo['name'] . '_ids')) // Column not found in resource table
							{
								if(clsDatabase::isColumn($aResourceInfo['class']::getResourceTable(), static::getResourceName() . '_id')) // Resource is FOREIGN_KEY in related table
								{
									$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName($aResourceInfo['class']::getResourceTable()) . "` AS `r` WHERE (`r`.`" .  clsDatabase::escapeName(static::getResourceName() . '_id') . "` = '" . $this->getId() . "')" . static::_getResourceFilter($aParams, true) . static::_getResourceSort($aParams) . " LIMIT 1;";
									$aRecordIds = clsDatabase::getValues($sql);
								}
								elseif(clsDatabase::isColumn($aResourceInfo['class']::getResourceTable(), static::getResourceName() . '_ids')) // Resource is FOREIGN_KEY in related table
								{
									$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName($aResourceInfo['class']::getResourceTable()) . "` AS `r` WHERE (`r`.`" .  clsDatabase::escapeName(static::getResourceName() . '_ids') . "` LIKE '%\"" . $this->getId() . "\"%')" . static::_getResourceFilter($aParams, true) . static::_getResourceSort($aParams) . " LIMIT 1;";
									$aRecordIds = clsDatabase::getValues($sql);
								}
							}
						}

						return $aRecordIds;
					}
				}
				elseif($aResourceInfo = static::getResourceInfo(substr($sMethod, 3)))
				{
					if(empty($aResourceInfo['plural'])) // $oResource->getResource()
					{
						if(!$iRecordId = $this->i($aResourceInfo['name'] . '_id'))
						{
							if(!clsDatabase::isColumn(static::getResourceTable(), $aResourceInfo['name'] . '_id')) // Column not found in resource table
							{
								if(clsDatabase::isColumn($aResourceInfo['class']::getResourceTable(), static::getResourceName() . '_id')) // Resource is FOREIGN_KEY in related table
								{
									$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName($aResourceInfo['class']::getResourceTable()) . "` AS `r` WHERE (`r`.`" .  clsDatabase::escapeName(static::getResourceName() . '_id') . "` = '" . $this->getId() . "')" . static::_getResourceFilter($aParams, true) . static::_getResourceSort($aParams) . " LIMIT 1;";
									$iRecordId = clsDatabase::getValue($sql);
								}
								elseif(clsDatabase::isColumn($aResourceInfo['class']::getResourceTable(), static::getResourceName() . '_ids')) // Resource is FOREIGN_KEY in related table
								{
									$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName($aResourceInfo['class']::getResourceTable()) . "` AS `r` WHERE (`r`.`" .  clsDatabase::escapeName(static::getResourceName() . '_ids') . "` LIKE '%\"" . $this->getId() . "\"%')" . static::_getResourceFilter($aParams, true) . static::_getResourceSort($aParams) . " LIMIT 1;";
									$iRecordId = clsDatabase::getValue($sql);
								}
							}
						}

						if($iRecordId)
						{
							if($oResource = $aResourceInfo['class']::getResourceById($iRecordId, $aParams))
							{
								return $oResource;
							}
						}

						return null;
					}
					else // $oResource->getResources()
					{
						$aResources = [];

						if(!$aRecordIds = $this->a($aResourceInfo['name'] . '_ids'))
						{
							if(!clsDatabase::isColumn(static::getResourceTable(), $aResourceInfo['name'] . '_ids')) // Column not found in resource table
							{
								if(clsDatabase::isColumn($aResourceInfo['class']::getResourceTable(), static::getResourceName() . '_id')) // FOREIGN_KEY found
								{
									$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName($aResourceInfo['class']::getResourceTable()) . "` AS `r` WHERE (`r`.`" .  clsDatabase::escapeName(static::getResourceName() . '_id') . "` = '" . $this->getId() . "')" . static::_getResourceFilter($aParams, true) . static::_getResourceSort($aParams);
									$aRecordIds = clsDatabase::getValues($sql);
								}
								elseif(clsDatabase::isColumn($aResourceInfo['class']::getResourceTable(), static::getResourceName() . '_ids')) // Resource is FOREIGN_KEY in related table
								{
									$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName($aResourceInfo['class']::getResourceTable()) . "` AS `r` WHERE (`r`.`" .  clsDatabase::escapeName(static::getResourceName() . '_ids') . "` LIKE '%\"" . $this->getId() . "\"%')" . static::_getResourceFilter($aParams, true) . static::_getResourceSort($aParams);
									$aRecordIds = clsDatabase::getValues($sql);
								}
							}
						}

						foreach($aRecordIds as $iRecordId)
						{
							if($iRecordId && ($oResource = $aResourceInfo['class']::getResourceById($iRecordId, $aParams)))
							{
								$aResources[] = $oResource;
							}
						}

						return $aResources;
					}
				}
			}

			clsDebug::quit(t('Unknown method: "{0}" for resource: "{1}"', [$sMethod, get_called_class()]), __FILE__, __LINE__);
		}

		public static function __callStatic($sMethod, $aParams = [])
		{
			clsDebug::quit(t('Unknown method: "{0}" for resource: "{1}"', [$sMethod, get_called_class()]), __FILE__, __LINE__);
		}

		// add, edit, copy
		public function cleanupData(?string $sMethod = null)
		{
			if(method_exists(static::getResourceClass(), '_cleanupData'))
			{
				if($this->_cleanupData($sMethod))
				{
					$this->reloadData();
				}
			}
		}

		public static function clearResource(int $iRecordId)
		{
			$sResourceClass = get_called_class();

			if(!empty(static::$aResources[$sResourceClass]))
			{
				if(array_key_exists($iRecordId, static::$aResources[$sResourceClass]))
				{
					unset(static::$aResources[$sResourceClass][$iRecordId]);
					return true;
				}
			}

			return false;
		}

		public static function clearResources(?array $aRecordIds = null)
		{
			if(is_array($aRecordIds))
			{
				foreach($aRecordIds as $iRecordId)
				{
					static::clearResource($iRecordId);
				}

				return true;
			}
			else // Flush all
			{
				$sResourceClass = get_called_class();

				if(!empty(static::$aResources[$sResourceClass]))
				{
					static::$aResources[$sResourceClass] = [];
					return true;
				}

				return false;
			}
		}

		public function copyData(array $aParams = [])
		{
			if($oInsert = $this->copyResource($aParams))
			{
				return $oInsert->getId();
			}

			return null;
		}

		public function copyResource(array $aParams = [])
		{
			$aRecordData = $this->getRecordData();

			foreach(['record_id', 'record_created', 'record_touched', 'record_updated'] as $sKey)
			{
				if(array_key_exists($sKey, $aRecordData))
				{
					unset($aRecordData[$sKey]);
				}
			}

			if(!empty($aParams['data']) && is_array($aParams['data']))
			{
				$aRecordData = array_merge($aRecordData, $aParams['data']);
			}

			if($iInsertId = static::insertData($aRecordData, !DEBUG_MODE))
			{
				if($oInsert = static::getResourceById($iInsertId))
				{
					$oInsert->cleanupData('copy');
					$oInsert->updateSearch($aParams['keywords'] ?? []);
					return $oInsert;
				}
			}

			return null;
		}

		// Retrieve setting as csv
		public function csv(string $sKey, string|false $sSeperator = false)
		{
			if($sData = $this->v($sKey))
			{
				return clsCsv::toArray($sData, $sSeperator);
			}

			return [];
		}

		// Retrieve setting as a date
		public function d(string $sKey, string|false $sFormat = false, $xDefault = null)
		{
			return $this->date($sKey, $sFormat, $xDefault);
		}

		public function date(string $sKey, string|false $sFormat = false, $xDefault = null)
		{
			if($sValue = $this->v($sKey))
			{
				if($sFormat)
				{
					$sValue = clsDateTime::format($sValue, $sFormat);

					$aSearch = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'];
					$aReplace = [clsLanguage::getTranslation('date', 'January'), clsLanguage::getTranslation('date', 'February'), clsLanguage::getTranslation('date', 'March'), clsLanguage::getTranslation('date', 'April'), clsLanguage::getTranslation('date', 'May'), clsLanguage::getTranslation('date', 'June'), clsLanguage::getTranslation('date', 'July'), clsLanguage::getTranslation('date', 'August'), clsLanguage::getTranslation('date', 'September'), clsLanguage::getTranslation('date', 'October'), clsLanguage::getTranslation('date', 'November'), clsLanguage::getTranslation('date', 'December'), clsLanguage::getTranslation('date', 'Jan'), clsLanguage::getTranslation('date', 'Feb'), clsLanguage::getTranslation('date', 'Mar'), clsLanguage::getTranslation('date', 'Apr'), clsLanguage::getTranslation('date', 'May'), clsLanguage::getTranslation('date', 'Jun'), clsLanguage::getTranslation('date', 'Jul'), clsLanguage::getTranslation('date', 'Aug'), clsLanguage::getTranslation('date', 'Sep'), clsLanguage::getTranslation('date', 'Oct'), clsLanguage::getTranslation('date', 'Nov'), clsLanguage::getTranslation('date', 'Dec'), clsLanguage::getTranslation('date', 'Sunday'), clsLanguage::getTranslation('date', 'Monday'), clsLanguage::getTranslation('date', 'Tuesday'), clsLanguage::getTranslation('date', 'Wednesday'), clsLanguage::getTranslation('date', 'Thursday'), clsLanguage::getTranslation('date', 'Friday'), clsLanguage::getTranslation('date', 'Saturday'), clsLanguage::getTranslation('date', 'Sun'), clsLanguage::getTranslation('date', 'Mon'), clsLanguage::getTranslation('date', 'Tue'), clsLanguage::getTranslation('date', 'Wed'), clsLanguage::getTranslation('date', 'Thu'), clsLanguage::getTranslation('date', 'Fri'), clsLanguage::getTranslation('date', 'Sat'), clsLanguage::getTranslation('date', 'Su'), clsLanguage::getTranslation('date', 'Mo'), clsLanguage::getTranslation('date', 'Tu'), clsLanguage::getTranslation('date', 'We'), clsLanguage::getTranslation('date', 'Th'), clsLanguage::getTranslation('date', 'Fr'), clsLanguage::getTranslation('date', 'Sa')];

					return clsString::replace($aSearch, $aReplace, $sValue);
				}

				return $sValue;
			}

			return $xDefault;
		}

		public function deleteData(bool $bHardDelete = false)
		{
			if($bHardDelete) // Hard Delete
			{
				clsDatabase::deleteById(static::getResourceTable(), $this->getId());

				if($sTranslationTable = static::getTranslationTable())
				{
					$sql = "DELETE FROM `" . clsDatabase::escapeName($sTranslationTable) . "` WHERE (`record_id` = '" . $this->aRecord['record_id'] . "');";
					clsDatabase::execute($sql);
				}

				$this->clearResource($this->getId());
			}
			else // Soft Delete
			{
				$aRecordData = [
					'record_status' => 9,
				];

				if(static::isColumn('record_deleted'))
				{
					$aRecordData['record_deleted'] = TIMESTAMP_NOW;
				}

				if(static::isColumn('record_updated'))
				{
					$aRecordData['record_updated'] = TIMESTAMP_NOW;
				}

				$this->mergeData($aRecordData);
			}
		}

		public static function exportCSV(array $aResources, array $aParams = [])
		{
			$aParams = array_merge([
				'columns' => [],
				'file' => 'export.csv',
				'seperator' => ',',
			], $aParams);

			$aCsv = [];

			if($aParams['columns'])
			{
				$aLine = [];

				foreach($aParams['columns'] as $aColumn)
				{
					$aLine[] = ($aColumn['label'] ?? '');
				}

				$aCsv[] = $aLine;

				foreach($aResources as $oResource)
				{
					$aLine = [];

					foreach($aParams['columns'] as $aColumn)
					{
						if(!empty($aColumn['value']))
						{
							$aLine[] = $oResource->v($aColumn['value']);
						}
					}

					$aCsv[] = $aLine;
				}
			}
			else
			{
				$aCsv[] = static::getExportHeader();

				foreach($aResources as $oResource)
				{
					$aCsv[] = $oResource->getExportData();
				}
			}

			clsArray::toCsv($aCsv, $aParams['file'], $aParams['seperator']);
		}

		public static function exportXLS(array $aResources, array $aParams = [])
		{
			$aParams = array_merge([
				'columns' => [],
				'file' => 'export.xls',
			], $aParams);

			$aCsv = [];

			if($aParams['columns'])
			{
				$aLine = [];

				foreach($aParams['columns'] as $aColumn)
				{
					$aLine[] = ($aColumn['label'] ?? '');
				}

				$aCsv[] = $aLine;

				foreach($aResources as $oResource)
				{
					$aLine = [];

					foreach($aParams['columns'] as $aColumn)
					{
						if(!empty($aColumn['value']))
						{
							$aLine[] = $oResource->v($aColumn['value']);
						}
					}

					$aCsv[] = $aLine;
				}
			}
			else
			{
				$aCsv[] = static::getExportHeader();

				foreach($aResources as $oResource)
				{
					$aCsv[] = $oResource->getExportData();
				}
			}

			clsArray::toExcel($aCsv, $aParams['file']);
		}

		// Retrieve setting as a floating decimal number
		public function f(string $sKey, int|false $iDecimals = false, $xDefault = null)
		{
			$sValue = $this->v($sKey);

			if(!is_empty($sValue) && clsSyntax::isFloat($sValue))
			{
				return clsString::toFloat($sValue, $iDecimals);
			}

			return $xDefault;
		}

		public static function formatArray(clsResourceList $oResourceList, array $aRecord, array $aColumn, mixed $aColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($aColumnValue)
			{
				if(is_numeric($aColumnValue) && array_key_exists('array_key', $aColumn))
				{
					if($oResource = static::getResourceById($aColumnValue))
					{
						$aColumnValue = $oResource->a($aColumn['array_key']);
					}
				}
				elseif(is_string($aColumnValue))
				{
					$aColumnValue = clsString::toArray($aColumnValue);
				}

				if(is_array($aColumnValue))
				{
					return (implode(', ', clsString::toArray($aColumnValue)) ?: '');
				}
			}

			return '';
		}

		public static function formatArrayCount(clsResourceList $oResourceList, array $aRecord, array $aColumn, mixed $aColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($aColumnValue)
			{
				if(is_numeric($aColumnValue) && array_key_exists('array_key', $aColumn))
				{
					if($oResource = static::getResourceById($aColumnValue))
					{
						$aColumnValue = $oResource->a($aColumn['array_key']);
					}
				}
				elseif(is_string($aColumnValue))
				{
					$aColumnValue = clsString::toArray($aColumnValue);
				}

				if(is_array($aColumnValue))
				{
					return sizeof($aColumnValue) . 'x';
				}
			}

			return '0x';
		}

		public static function formatArrayValue(clsResourceList $oResourceList, array $aRecord, array $aColumn, mixed $aColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sDefault = '';

			if(array_key_exists('array_default', $aColumn))
			{
				$sDefault = $aColumn['array_default'];
			}

			if($aColumnValue && array_key_exists('array_key', $aColumn))
			{
				if(is_numeric($aColumnValue))
				{
					if($oResource = static::getResourceById($aColumnValue))
					{
						return $oResource->v($aColumn['array_key']) ?? $sDefault;
					}
				}
				elseif(is_string($aColumnValue))
				{
					$aColumnValue = clsString::toArray($aColumnValue);
				}

				if(is_array($aColumnValue) && array_key_exists($aColumn['array_key'], $aColumnValue))
				{
					return ($aColumnValue[$aColumn['array_key']] ?? $sDefault);
				}
			}

			return $sDefault;
		}

		public static function formatCountry(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return '<div class="text text-' . $sColumnValue . '" title="' . $sColumnValue . '">' . h($sColumnValue, null, 'countries') . '</div>';
			}

			return '&nbsp;';
		}

		public static function formatDate(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if($sColumnValue)
			{
				return clsDate::format($sColumnValue, 'd-m-Y');
			}

			return '&nbsp;';
		}

		public static function formatDateTime(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if($sColumnValue)
			{
				return clsDateTime::format($sColumnValue, 'd-m-Y, H:i:s');
			}

			return '&nbsp;';
		}

		public static function formatDateTimeDate(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if($sColumnValue)
			{
				return clsDateTime::format($sColumnValue, 'd-m-Y');
			}

			return '&nbsp;';
		}

		public static function formatDateTimeTime(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if($sColumnValue)
			{
				return clsDateTime::format($sColumnValue, 'H:i:s');
			}

			return '&nbsp;';
		}

		public static function formatEmail(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if($sColumnValue)
			{
				if(empty($aColumn['masked']))
				{
					return clsHtml::getEmail($sColumnValue);
				}
				else
				{
					$sEmail = clsString::toLowercase($sColumnValue);
					$sEmail = clsString::maskEmail($sEmail);

					return '<div class="text">' . clsString::escapeHtmlExtreme($sEmail) . '</div>';
				}
			}

			return '&nbsp;';
		}

		public static function formatEuro(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if(!is_empty($sColumnValue))
			{
				$iDecimals = 2;
				$fValue = clsString::toFloat($sColumnValue, $iDecimals);
				return '€ ' . number_format($fValue, $iDecimals, ',', '');
			}

			return '&nbsp;';
		}

		public static function formatFileSize(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if(is_numeric($sColumnValue))
			{
				$iValue = intval($sColumnValue);

				if($iValue > 1073741824)
				{
					return round($iValue / 1048576, 3) . ' gb';
				}
				elseif($iValue > 1048576)
				{
					return round($iValue / 1048576, 3) . ' mb';
				}
				else
				{
					return round($iValue / 1024, 3) . ' kb';
				}
			}

			return '&nbsp;';
		}

		public static function formatFloat(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if(!is_empty($sColumnValue))
			{
				return ($aColumn['value_prefix'] ?? '') . clsFloat::toString($sColumnValue, false) . ($aColumn['value_suffix'] ?? '');
			}

			return '&nbsp;';
		}

		public static function formatFloat1(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if(!is_empty($sColumnValue))
			{
				return ($aColumn['value_prefix'] ?? '') . clsFloat::toString($sColumnValue, 1) . ($aColumn['value_suffix'] ?? '');
			}

			return '&nbsp;';
		}

		public static function formatFloat2(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if(!is_empty($sColumnValue))
			{
				return ($aColumn['value_prefix'] ?? '') . clsFloat::toString($sColumnValue, 2) . ($aColumn['value_suffix'] ?? '');
			}

			return '&nbsp;';
		}

		public static function formatFloat3(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if(!is_empty($sColumnValue))
			{
				return ($aColumn['value_prefix'] ?? '') . clsFloat::toString($sColumnValue, 3) . ($aColumn['value_suffix'] ?? '');
			}

			return '&nbsp;';
		}

		public static function formatIcon(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if(!is_empty($sColumnValue))
			{
				$sActionIcon = (empty($aColumn['icon']) ? $sColumnValue : $aColumn['icon']);
				$sActionClass = (empty($aColumn['icon_class']) ? '' : $aColumn['icon_class']);

				if(strpos($sActionIcon, '::'))
				{
					$sActionIcon = call_user_func($sActionIcon, $oResourceList, $aRecord, $aColumn, $sColumnValue, $iRecordIndex, $iLayer);
				}

				if(strpos($sActionClass, '::'))
				{
					$sActionClass = call_user_func($sActionClass, $oResourceList, $aRecord, $aColumn, $sColumnValue, $iRecordIndex, $iLayer);
				}

				if(!empty($aColumn['url']))
				{
					$sActionUrl = $aColumn['url'];

					if(strpos($sActionUrl, '::'))
					{
						$sActionUrl = call_user_func($sActionClass, $oResourceList, $aRecord, $aColumn, $sColumnValue, $iRecordIndex, $iLayer);
					}

					if(substr($sActionUrl, 0, 1) == '/')
					{
						$sActionUrl = VIEW_URL . $sActionUrl;
					}

					if(stripos($sActionUrl, '{value}') === false)
					{
						$sActionUrl .= clsString::escapeUrl($sColumnValue);
					}
					else
					{
						$sActionUrl = str_ireplace('{value}', clsString::escapeUrl($sColumnValue), $sActionUrl);
					}

					return '<a' . ($sActionClass ? ' class="' . $sActionClass . '"' : '') . fa6($sActionIcon, 40) . ' href="' . clsString::escapeHtml($sActionUrl) . '"' . (empty($aColumn['icon_title']) ? '' : ' title="' . clsString::escapeHtml($aColumn['icon_title']) . '"') . (empty($aColumn['icon_target']) ? '' : ' target="' . clsString::escapeHtml($aColumn['icon_target']) . '"') . '></a>';
				}
				elseif(!empty($aColumn['onclick']))
				{
					$sActionOnclick = $aColumn['onclick'];
					$sActionOnclick = str_replace('{value}', clsString::escapeJavascript($sColumnValue), $sActionOnclick);

					return '<div' . ($sActionClass ? ' class="' . $sActionClass . '"' : '') . fa6($sActionIcon, 40) . ' onclick="' . clsString::escapeHtml($sActionOnclick) . '"' . (empty($aColumn['icon_title']) ? '' : ' title="' . clsString::escapeHtml($aColumn['icon_title']) . '"') . '></div>';
				}
				elseif(clsString::startsWith($sColumnValue, 'https://') || clsString::startsWith($sColumnValue, 'http://'))
				{
					$sActionUrl = $sColumnValue;
					return '<a' . ($sActionClass ? ' class="' . $sActionClass . '"' : '') . fa6($sActionIcon, 40) . ' href="' . clsString::escapeHtml($sActionUrl) . '"' . (empty($aColumn['icon_title']) ? '' : ' title="' . clsString::escapeHtml($aColumn['icon_title']) . '"') . (empty($aColumn['icon_target']) ? ' target="_blank"' : ' target="' . clsString::escapeHtml($aColumn['icon_target']) . '"') . '></a>';
				}
				elseif(clsString::startsWith($sColumnValue, '/'))
				{
					$sActionUrl = VIEW_URL . $sColumnValue;

					if(substr($sActionUrl, 0, 1) == '/')
					{
						$sActionUrl = VIEW_URL . $sActionUrl;
					}

					return '<a' . ($sActionClass ? ' class="' . $sActionClass . '"' : '') . fa6($sActionIcon, 40) . ' href="' . clsString::escapeHtml($sActionUrl) . '"' . (empty($aColumn['icon_title']) ? '' : ' title="' . clsString::escapeHtml($aColumn['icon_title']) . '"') . (empty($aColumn['icon_target']) ? ' target="_blank"' : ' target="' . clsString::escapeHtml($aColumn['icon_target']) . '"') . '></a>';
				}
				else
				{
					return '<div' . ($sActionClass ? ' class="' . $sActionClass . '"' : '') . fa6($sActionIcon, 40) . '' . (empty($aColumn['icon_title']) ? '' : ' title="' . clsString::escapeHtml($aColumn['icon_title']) . '"') . '></div>';
				}
			}

			return '';
		}

		public static function formatIconCheck(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
			return static::formatIcon($oResourceList, $aRecord, $aColumn, $sColumnValue, $iRecordIndex, $iLayer);
		}

		public static function formatInt(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if(!is_empty($sColumnValue))
			{
				return ($aColumn['value_prefix'] ?? '') . ($sColumnValue) . ($aColumn['value_suffix'] ?? '');
			}

			return '';
		}

		public static function formatLabel(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if($oResource = static::getResourceById($sColumnValue))
				{
					return $oResource->getLabel($aColumn);
				}
			}

			return '';
		}

		public static function formatLabelAndId(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if($oResource = static::getResourceById($sColumnValue))
				{
					return $oResource->getLabel($aColumn) . ' #' . $oResource->getId();
				}
			}

			return '';
		}

		public static function formatLabels(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if($aIds = clsJson::toArray($sColumnValue))
				{
					$aLabels = [];

					foreach($aIds as $iId)
					{
						if($oResource = static::getResourceById($iId))
						{
							if($sLabel = $oResource->getLabel($aColumn))
							{
								$aLabels[] = $sLabel;
							}
						}
					}

					if($aLabels)
					{
						sort($aLabels);
						return implode(', ', $aLabels);
					}
				}
			}

			return '';
		}

		public static function formatLanguage(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if($sColumnValue)
			{
				return '<div class="text text-' . clsString::escapeHtml($sColumnValue) . '" title="' . h($sColumnValue, null, 'languages') . '">' . clsString::escapeHtml($sColumnValue) . '</div>';
			}

			return '&nbsp;';
		}

		public static function formatLink(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if($sColumnValue)
			{
				$sUrl = $sColumnValue;

				if(clsString::startsWith($sUrl, '/'))
				{
					$sUrl = VIEW_URL . $sUrl;
				}
				elseif(clsString::startsWith($sUrl, ROOT_URL))
				{
					$sColumnValue = substr($sUrl, strlen(ROOT_URL));
				}

				return '<a href="' . clsString::escapeHtml($sUrl, false) . '" target="_blank" title="' . clsString::escapeHtml($sUrl, false) . '">' . clsString::escapeHtml($sColumnValue, false) . '</a>';
			}

			return '&nbsp;';
		}

		public static function formatLowercase(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return strtolower($sColumnValue);
			}

			return '';
		}

		public static function formatName(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if($oResource = static::getResourceById($sColumnValue))
				{
					return $oResource->v('name');
				}
			}

			return '';
		}

		public static function formatNameAndId(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if($oResource = static::getResourceById($sColumnValue))
				{
					return $oResource->v('name') . ' #' . $oResource->getId();
				}
			}

			return '';
		}

		public static function formatNames(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if($aIds = clsJson::toArray($sColumnValue))
				{
					$aNames = [];

					foreach($aIds as $iId)
					{
						if($oResource = static::getResourceById($iId))
						{
							if($sName = $oResource->v('name'))
							{
								$aNames[] = $sName;
							}
						}
					}

					if($aNames)
					{
						sort($aNames);
						return implode(', ', $aNames);
					}
				}
			}

			return '';
		}

		public static function formatOption(clsResourceList $oResourceList, array $aRecord, array $aColumn, ?string $sColumnValue, int $iRecordIndex)
		{
			if(!is_null($sColumnValue) && !empty($aRecord['record_id']))
			{
				if($oResource = static::getResourceById($aRecord['record_id']))
				{
					return $oResource->getOptionLabel($aColumn['setting'] ?? $aColumn['name'] ?? '');
				}
			}

			return '';
		}

		public static function formatOptions(clsResourceList $oResourceList, array $aRecord, array $aColumn, ?string $sColumnValue, int $iRecordIndex)
		{
			if(!is_null($sColumnValue) && !empty($aRecord['record_id']))
			{
				if($oResource = static::getResourceById($aRecord['record_id']))
				{
					return implode(', ', $oResource->getOptionLabels($aColumn['setting'] ?? $aColumn['name'] ?? ''));
				}
			}

			return '';
		}

		public static function formatPeriod(clsResourceList $oResourceList, array $aRecord, array $aColumn, array $aColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if(empty($aRecord['date_end']))
			{
				if(empty($aRecord['date_start']))
				{
					return '-';
				}
				else
				{
					return clsDate::format($aRecord['date_start']);			
				}
			}
			elseif(empty($aRecord['date_start']))
			{
				return clsDate::format($aRecord['date_end']);
			}

			return clsDate::format($aRecord['date_start']) . ' ' . t('t/m') . ' ' . clsDate::format($aRecord['date_end']);
		}

		public static function formatPhone(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if($sColumnValue)
			{
				if(empty($aColumn['masked']))
				{
					return clsHtml::getPhone($sColumnValue);
				}
				else
				{
					$sPhone = clsString::toPhone($sColumnValue, true);
					$sPhone = clsString::maskPhone($sPhone);

					return '<div class="text">' . clsString::escapeHtmlExtreme($sPhone) . '</div>';
				}
			}

			return '&nbsp;';
		}

		public static function formatRecordIcon(clsResourceList $oResourceList, array $aRecord, array $aColumn, ?string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sIcon = '';

			if(!empty($sColumnValue) && clsString::startsWith($sColumnValue, 'fa-'))
			{
				$sIcon = $sColumnValue;
			}
			elseif(!empty($aRecord['record_icon']) && clsString::startsWith($aRecord['record_icon'], 'fa-'))
			{
				$sIcon = $aRecord['record_icon'];
			}

			if($sIcon)
			{
				return '<div' . fa($sIcon, 40) . '></div>';
			}

			return $sColumnValue;
		}

		public static function formatRecordStatus(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return t('RECORD_STATUS:' . $sColumnValue);
			}

			return '&nbsp;';
		}

		public static function formatRecordType(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				$aOptions = static::getRecordTypeOptions();
				
				if($aOption = clsOptions::getOptionByValue($aOptions, $sColumnValue))
				{
					return $aOption['label'];
				}
			}

			return '-';
		}

		public static function formatStatus(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if(is_numeric($sColumnValue))
			{
				if($aOptions = static::getStatusOptions())
				{
					return clsOptions::getLabelByValue($aOptions, $sColumnValue) ?? '&nbsp;';
				}
			}

			return '&nbsp;';
		}

		public static function formatText(clsResourceList $oResourceList, array $aRecord, array $aColumn, array|string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if(is_strnum($sColumnValue))
			{
				return strval($sColumnValue);
			}
			elseif(is_array($sColumnValue))
			{
				return implode(', ', $sColumnValue);
			}

			return '';
		}

		public static function formatTimestamp(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if($sColumnValue)
			{
				return date('d-m-Y, H:i:s', $sColumnValue);
			}

			return '&nbsp;';
		}

		public static function formatTimestampDate(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if($sColumnValue)
			{
				return date('d-m-Y', $sColumnValue);
			}

			return '&nbsp;';
		}

		public static function formatTimestampTime(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if($sColumnValue)
			{
				return date('H:i:s', $sColumnValue);
			}

			return '&nbsp;';
		}

		public static function formatTitle(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if($oResource = static::getResourceById($sColumnValue))
				{
					return $oResource->v('title');
				}
			}

			return '';
		}

		public static function formatTitleAndId(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if($oResource = static::getResourceById($sColumnValue))
				{
					return $oResource->v('title') . ' #' . $oResource->getId();
				}
			}

			return '';
		}

		public static function formatTitles(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if($aIds = clsJson::toArray($sColumnValue))
				{
					$aTitles = [];

					foreach($aIds as $iId)
					{
						if($oResource = static::getResourceById($iId))
						{
							if($sTitle = $oResource->v('title'))
							{
								$aTitles[] = $sTitle;
							}
						}
					}

					if($aTitles)
					{
						sort($aTitles);
						return implode(', ', $aTitles);
					}
				}
			}

			return '';
		}

		public static function formatTranslation(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return t($sColumnValue);
			}

			return '';
		}

		public static function formatTranslationUcfirst(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex)
		{
			if($sColumnValue)
			{
				return h(ucfirst($sColumnValue));
			}

			return '&nbsp;';
		}

		public static function formatUppercase(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return clsString::toUppercase($sColumnValue);
			}

			return '';
		}

		public static function formatUppercaseFirst(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return ucfirst($sColumnValue);
			}

			return '';
		}

		public static function formatUppercaseWords(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return ucwords($sColumnValue);
			}

			return '';
		}

		public static function formatUrl(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if(clsString::startsWith($sColumnValue, ROOT_URL))
				{
					return '<a href="' . clsString::escapeHtml($sColumnValue) . '" target="_blank">' . clsString::escapeHtml(substr($sColumnValue, strlen(ROOT_URL))) . '</a>';
				}
				elseif(clsString::startsWith($sColumnValue, '/'))
				{
					return '<a href="' . clsString::escapeHtml(VIEW_URL . $sColumnValue) . '" target="_blank">' . clsString::escapeHtml($sColumnValue) . '</a>';
				}
				else
				{
					return '<a href="' . clsString::escapeHtml($sColumnValue) . '" target="_blank">' . clsString::escapeHtml($sColumnValue) . '</a>';
				}
			}

			return '';
		}

		public static function formatYesNo(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if(in_array(strval($sColumnValue), ['1', 'y', 'Y', 'yes', 'Yes', 'YES']))
				{
					return t('Yes');
				}
				elseif(in_array(strval($sColumnValue), ['2', 'm', 'M', 'maybe', 'Maybe', 'MAYBE']))
				{
					return t('Maybe');
				}
			}
			elseif(is_empty($sColumnValue)) // null or empty string
			{
				return '';
			}

			return t('No');
		}

		public function getAddress(string|false $sPrefix = false)
		{
			if($sPrefix && substr($sPrefix, -1) != '_')
			{
				$sPrefix .= '_';
			}

			$aAddress = [
				'address' => null,
				'address_city' => $this->s($sPrefix . 'address_city'),
				'address_country' => $this->s($sPrefix . 'address_country'),
				'address_country_code' => $this->getCountryCode($sPrefix . 'address_country_code'),
				'address_country_name' => $this->s($sPrefix . 'address_country') ?: $this->getCountryName($sPrefix . 'address_country_code'),
				'address_csv' => null,
				'address_municipality' => $this->s($sPrefix . 'address_municipality'),
				'address_municipality_code' => $this->s($sPrefix . 'address_municipality_code'),
				'address_number' => $this->s($sPrefix . 'address_number'),
				'address_postalcode' => $this->s($sPrefix . 'address_postalcode'),
				'address_postalcode_city' => null,
				'address_region' => $this->s($sPrefix . 'address_region'),
				'address_region_code' => $this->s($sPrefix . 'address_region_code'),
				'address_street' => $this->s($sPrefix . 'address_street'),
				'address_street_number' => null,
				'address_street_number_unit' => null,
				'address_unit' => $this->s($sPrefix . 'address_unit'),
			];

			if(!empty($aAddress['address_postalcode']))
			{
				$aAddress['address_postalcode'] = clsString::toPostalcode($aAddress['address_postalcode'], $aAddress['address_country_code'] ?: 'NL');
			}

			if($a = $this->a($sPrefix . 'address'))
			{
				if(!empty($a[0]) && empty($aAddress['address_street']))
				{
					$aAddress['address_street'] = $a[0];

					if(!empty($a[1]))
					{
						$aAddress['address_number'] = $a[1];

						if(!empty($a[2]))
						{
							$aAddress['address_unit'] = $a[2];
						}
						else
						{
							$aAddress['address_unit'] = '';
						}
					}
				}
			}

			$aAddress['address'] = clsString::toAddress($aAddress);
			$aAddress['address_csv'] = implode(', ', explode(CRLF, $aAddress['address']));

			if($aAddress['address_postalcode'] && $aAddress['address_city'])
			{
				$aAddress['address_postalcode_city'] = $aAddress['address_postalcode'] . ', ' . $aAddress['address_city'];
			}
			elseif($aAddress['address_postalcode'])
			{
				$aAddress['address_postalcode_city'] = $aAddress['address_postalcode'];
			}
			elseif($aAddress['address_city'])
			{
				$aAddress['address_postalcode_city'] = $aAddress['address_city'];
			}

			$aAddress['address_street_number'] = clsString::toAddress($aAddress['address_street'], $aAddress['address_number']);
			$aAddress['address_street_number_unit'] = clsString::toAddress($aAddress['address_street'], $aAddress['address_number'], $aAddress['address_unit']);

			return $aAddress;
		}

		public static function getConfig(?string $sKey = null, $xDefault = null)
		{
			if(is_null(static::$aResourceConfig))
			{
				static::$aResourceConfig = [];

				if(clsDatabase::isTable('#_modules'))
				{
					$sql = "SELECT `data` FROM `#_modules` WHERE (`record_status` < '9') AND (`resource` = '" . clsDatabase::escapeSql(static::getResourceClass()) . "') LIMIT 1;";
					if($aRecord = clsDatabase::getRecord($sql))
					{
						static::$aResourceConfig = clsJson::toArray($aRecord['data']);
					}
				}
			}

			if($sKey && is_string($sKey))
			{
				if(array_key_exists($sKey, static::$aResourceConfig))
				{
					return static::$aResourceConfig[$sKey];
				}

				return $xDefault;
			}

			return static::$aResourceConfig;
		}

		public function getCountryCode(string $sKey)
		{
			if($sCode = $this->v($sKey))
			{
				return strtoupper(substr(trim($sCode), 0, 2));
			}

			return null;
		}

		public function getCountryName(string $sKey)
		{
			if($sCode = $this->getCountryCode($sKey))
			{
				return t($sCode, null, 'countries');
			}

			return null;
		}

		public function getDebugLink(string $sLinkPrefix = '', ?bool $bLinkShow = null)
		{
			if(is_null($bLinkShow))
			{
				$bLinkShow = DEBUG_MODE;
			}

			if($bLinkShow)
			{
				$sEditUrl = VIEW_URL . '/resource/edit?resource[type]=' . $this->getResourceType() . '&record[id]=' . $this->getId();
				return $sLinkPrefix . '<a class="link-id color-orange text-underline" href="' . clsString::escapeHtml($sEditUrl) . '" title="' . h('Edit') . '">#' . $this->getId() . '</a>';
			}

			return '';
		}

		public function getExportData(array $aParams = [])
		{
			return [];
		}

		public static function getExportHeader(array $aParams = [])
		{
			return [];
		}

		public static function getIconClass(clsResourceList $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sIconClass = 'color-blue';

			if(is_zero($sColumnValue) || is_nine($sColumnValue))
			{
				$sIconClass = 'color-red';
			}
			elseif(is_one($sColumnValue))
			{
				$sIconClass = 'color-green';
			}
			elseif(is_two($sColumnValue))
			{
				$sIconClass = 'color-orange';
			}
			elseif(is_three($sColumnValue))
			{
				$sIconClass = 'color-yellow';
			}

			return $sIconClass;
		}

		public function getId()
		{
			return $this->getRecordId();
		}

		public static function getInlineMenu(?object $oResource = null, array $aParams = [])
		{
			return null;
		}

		public function getLabel(array $aParams = [])
		{
			$sColumn = (static::getResourceLabelColumn() ?: 'label');

			if(is_array($sColumn))
			{
				$sLabel = '';

				foreach($sColumn as $sKey)
				{
					if($iCheck = $this->isValue($sKey))
					{
						if($iCheck == 2)
						{
							$sLabel .= $this->t($sKey);
						}
						else
						{
							$sLabel .= $this->s($sKey, '');
						}
					}
					else
					{
						$sLabel .= $sColumn;
					}
				}
			}
			else
			{
				$sLabel = $this->v($sColumn, '');
			}

			return $sLabel;
		}

		public static function getLanguageOptions(array $aParams = [])
		{
			if(clsDatabase::isTable('#_languages'))
			{
				$aOptions = [];

				$sql = "SELECT *, `record_status` AS `display` FROM `#_languages` WHERE (`record_status` < '9') ORDER BY `record_index` ASC, `record_code` ASC;";
				if($aRecords = clsDatabase::getRecords($sql))
				{
					foreach($aRecords as $aRecord)
					{
						$aRecord['label'] = t($aRecord['record_code'], null, 'languages');
						$aRecord['value'] = $aRecord['record_code'];

						$aOptions[] = $aRecord;
					}
				}
			}
			else
			{
				$aOptions = clsLanguage::getLanguageOptions();
			}

			return clsArray::toOptions($aOptions, $aParams);
		}

		public function getImageData(string $sColumnName)
		{
			if($sImage = $this->s($sColumnName))
			{
				$aWidthHeight = clsImage::getWidthAndHeight(ROOT_PATH . $sImage);

				return [
					'extension' => clsFile::getExtension($sImage),
					'height' => $aWidthHeight[1] ?? null,
					'name' => clsFile::getName($sImage, false, true),
					'path' => ROOT_PATH . $sImage,
					'size' => clsFile::getSize(ROOT_PATH . $sImage),
					'src' => ROOT_URL . $sImage,
					'url' => ROOT_URL . $sImage,
					'width' => $aWidthHeight[0] ?? null,
				];
			}

			return null;
		}

		public function getMediaData(string $sColumnName, array $aSeoData = [], bool $bForceSeoData = true)
		{
			$aMediaData = null;

			if($aData = $this->a($sColumnName))
			{
				if($sMediaPath = $aData[0])
				{
					$aMediaData = [
						'alt' => (empty($aData[3]) ? '' : $aData[3]),
						'extension' => null,
						'height' => null,
						'name' => (empty($aData[1]) ? '' : $aData[1]),
						'path' => $sMediaPath,
						'size' => null,
						'src' => $sMediaPath,
						'title' => (empty($aData[2]) ? '' : $aData[2]),
						'url' => $sMediaPath,
						'width' => null,
					];

					if(($bForceSeoData || empty($aMediaData['alt'])) && !empty($aSeoData['alt']))
					{
						$aMediaData['alt'] = $aSeoData['alt'];
					}

					if(($bForceSeoData || empty($aMediaData['name'])) && !empty($aSeoData['name']))
					{
						$aMediaData['name'] = $aSeoData['name'];
					}

					if(clsString::startsWith($sMediaPath, '/data/'))
					{
						$aMediaData['path'] = ROOT_PATH . $sMediaPath;
						$aMediaData['url'] = $aMediaData['src'] = ROOT_URL . $sMediaPath;
					}

					if(($bForceSeoData || empty($aMediaData['title'])) && !empty($aSeoData['title']))
					{
						$aMediaData['title'] = $aSeoData['title'];
					}

					if($oMediaFile = oMediaFile::getResourceByPath($sMediaPath))
					{
						// Patch empty values with default values
						$aMediaData['alt'] = ($aMediaData['alt'] ?: $oMediaFile->s('description') ?: '');
						$aMediaData['extension'] = $oMediaFile->s('extension');
						$aMediaData['name'] = ($aMediaData['name'] ?: $oMediaFile->s('name') ?: '');
						$aMediaData['title'] = ($aMediaData['title'] ?: $oMediaFile->s('title') ?: '');

						if(!empty($aMediaData['name']))
						{
							$aMediaData['url'] = $aMediaData['src'] = $oMediaFile->getFancyUrl($aMediaData['name']);
						}

						$aMediaData['height'] = $oMediaFile->s('height');
						$aMediaData['size'] = $oMediaFile->s('size');
						$aMediaData['width'] = $oMediaFile->s('width');
					}
					elseif(is_file($aMediaData['path']))
					{
						$aMediaData['extension'] = clsFile::getExtension($aMediaData['path']);
						$aMediaData['size'] = filesize($aMediaData['path']);

						if(in_array($aMediaData['extension'], ['gif', 'jpg', 'jpeg', 'png', 'webp'])) // Image
						{
							if($aDimensions = clsImage::getWidthAndHeight($aMediaData['path']))
							{
								$aMediaData['width'] = $aDimensions[0];
								$aMediaData['height'] = $aDimensions[1];
							}
						}
					}
				}
			}

			return $aMediaData;
		}

		public function getName(array $aParams = [])
		{
			return $this->v('name');
		}

		public function getNextId(array $aParams = [])
		{
			if(empty($aParams['filters']))
			{
				$aParams['filters'][] = "(`r`.`record_status` < '9')";
			}

			if(empty($aParams['sort']))
			{
				$aParams['sort'][] = "r.record_id:ASC";
			}

			$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE " . static::_getResourceFilter($aParams, false) . static::_getResourceSort($aParams) . static::_getResourceLimit($aParams) . ";";
			if($aRecordIds = clsDatabase::getValues($sql))
			{
				foreach($aRecordIds as $i => $iRecordId)
				{
					if($iRecordId == $this->getId())
					{
						if(!empty($aRecordIds[$i + 1]))
						{
							return $aRecordIds[$i + 1];
						}

						break;
					}
				}
			}

			return null;
		}

		public function getOption(string $sKey, array $aParams = [])
		{
			$sColumn = ($aParams['setting'] ?? $aParams['column'] ?? $sKey);
			$sValue = ($aParams['value'] ?? $this->s($sKey));

			if(substr($sColumn, -3) === 'ies')
			{
				$sColumn = substr($sColumn, 0, -3) . 'y';
			}
			elseif(substr($sColumn, -3) === '_id')
			{
				$sColumn = substr($sColumn, 0, -3);
			}
			elseif(substr($sColumn, -4) === '_ids')
			{
				$sColumn = substr($sColumn, 0, -4);
			}

			if($aColumn = preg_split('/([^a-zA-Z0-9]+)/', $sColumn))
			{
				$aOptions = [];

				if(!empty($aParams['options']))
				{
					$aOptions = $aParams['options'];
				}
				else
				{
					// Fetch options from static method
					$sMethod = ($aParams['method'] ?? ('get' . implode('', array_map('ucfirst', $aColumn)) . 'Options'));
				
					if(method_exists(static::class, $sMethod))
					{
						$aOptions = call_user_func([static::class, $sMethod], $aParams);
					}
				}

				return clsOptions::getOptionByValue($aOptions, $sValue);
			}

			return null;
		}

		public function getOptionLabel(string $sKey, array $aParams = [])
		{
			if($aOption = $this->getOption($sKey, $aParams))
			{
				return $aOption['label'];
			}

			return null;
		}

		public function getOptionLabels(string $sKey, array $aParams = [])
		{
			if($aOptions = $this->getOptions($sKey, $aParams))
			{
				return array_column($aOptions, 'label');
			}

			return [];
		}

		public function getOptions(string $sKey, array $aParams = [])
		{
			$a = [];
			$sColumn = ($aParams['column'] ?? $sKey);
			$aValues = clsString::toArray($aParams['values'] ?? $aParams['value'] ?? $this->a($sKey));

			if(substr($sColumn, -3) === 'ies')
			{
				$sColumn = substr($sColumn, 0, -3) . 'y';
			}
			elseif(substr($sColumn, -3) === '_id')
			{
				$sColumn = substr($sColumn, 0, -3);
			}
			elseif(substr($sColumn, -4) === '_ids')
			{
				$sColumn = substr($sColumn, 0, -4);
			}

			if($aColumn = preg_split('/([^a-zA-Z0-9]+)/', $sColumn))
			{
				$aOptions = [];

				if(!empty($aParams['options']))
				{
					$aOptions = $aParams['options'];
				}
				else
				{
					// Fetch options from static method
					$sMethod = ($aParams['method'] ?? ('get' . implode('', array_map('ucfirst', $aColumn)) . 'Options'));

					if(method_exists(static::class, $sMethod))
					{
						$aOptions = call_user_func([static::class, $sMethod], $aParams);
					}
				}

				foreach($aValues as $sValue)
				{
					if($aOption = clsOptions::getOptionByValue($aOptions, $sValue))
					{
						$a[] = $aOption;
					}
				}
			}

			return $a;
		}

		public function getOptionValue(string $sKey, array $aParams = [])
		{
			if($aOption = $this->getOption($sKey, $aParams))
			{
				return $aOption['value'];
			}

			return null;
		}

		public function getOptionValues(string $sKey, array $aParams = [])
		{
			if($aOptions = $this->getOptions($sKey, $aParams))
			{
				return array_column($aOptions, 'value');
			}

			return [];
		}

		public function getPrevId(array $aParams = [])
		{
			if(empty($aParams['filters']))
			{
				$aParams['filters'][] = "(`r`.`record_status` < '9')";
			}

			if(empty($aParams['sort']))
			{
				$aParams['sort'][] = "r.record_id:ASC";
			}

			$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE " . static::_getResourceFilter($aParams, false) . static::_getResourceSort($aParams) . static::_getResourceLimit($aParams) . ";";
			if($aRecordIds = clsDatabase::getValues($sql))
			{
				foreach($aRecordIds as $i => $iRecordId)
				{
					if($iRecordId == $this->getId())
					{
						if(!empty($aRecordIds[$i - 1]))
						{
							return $aRecordIds[$i - 1];
						}

						break;
					}
				}
			}

			return null;
		}

		public function getRecord()
		{
			return $this->aRecord;
		}

		public function getRecordAncestorIds(array $aParams = [])
		{
			$aAncestorIds = [];
			$oResource = $this;

			while($oParent = $oResource->getRecordParent())
			{
				$aAncestorIds[] = $oParent->getId();
				$oResource = $oParent;
			}

			return $aAncestorIds;
		}

		public function getRecordAncestors(array $aParams = [])
		{
			$aAncestors = [];
			$oResource = $this;

			while($oParent = $oResource->getRecordParent())
			{
				$aAncestors[] = $oParent;
				$oResource = $oParent;
			}

			return $aAncestors;
		}

		public function getBackup(string|int|null $iDate = null)
		{
			if($iDate && !is_numeric($iDate))
			{
				$iDate = TIMESTAMP_YMD;
			}

			$sql = "SELECT * FROM `#_resource_backups` WHERE (`resource_class` = '" . clsDatabase::escapeSql(static::getResourceClass()) . "') AND (`resource_id` = '" . clsDatabase::escapeSql($this->getId()) . "')" . ($iDate ? " AND (`resource_date` = '" . clsDatabase::escapeSql($iDate) . "')" : "") . " ORDER BY `resource_date` DESC, `record_id` DESC;";
			if($aRecord = clsDatabase::getRecord($sql))
			{
				return new oResourceBackup($aRecord);
			}

			return null;
		}

		public function getBackupOptions(array $aParams = [])
		{
			$sql = "SELECT `resource_date` AS `label`, `record_id` AS `value`, `record_created` FROM `#_resource_backups` WHERE (`resource_class` = '" . clsDatabase::escapeSql(static::getResourceClass()) . "') AND (`resource_id` = '" . clsDatabase::escapeSql($this->getId()) . "') ORDER BY `resource_date` DESC, `resource_id` DESC;";
			if($aOptions = clsDatabase::getRecords($sql))
			{
				$iDate = null;
				$iDuplicate = 0;

				foreach($aOptions as $i => &$aOption)
				{
					$aOption['label'] = date('d-m-Y', $aOption['record_created']); // Use backup date

					if($iDate == $aOption['label']) // When multiple backups on 1 day, use backup date & time
					{
						if(!$iDuplicate)
						{
							$iDuplicate++;
							$aOptions[$i - 1]['label'] = date('d-m-Y, H:i:s', $aOptions[$i - 1]['record_created']);
						}

						$iDuplicate++;
						$aOption['label'] = date('d-m-Y, H:i:s', $aOption['record_created']);
					}
					else
					{
						$iDate = $aOption['label'];
						$iDuplicate = 0;
					}
				}
			}

			return clsArray::toOptions($aOptions, $aParams);
		}

		public function getBreadcrumb(array $aParams = [])
		{
			$aParams = array_merge([
				'after' => false, 
				'before' => false,
				'key' => 'record_breadcrumb',
				'glue' => false, 
				'title' => false,
			], $aParams);

			$aBreadcrumbs = $this->a($aParams['key']);
			
			if($sTitle = $aParams['title'])
			{
				$aBreadcrumbs[] = is_string($sTitle) ? $sTitle : $this->v('title');
			}

			if(!is_string($aParams['glue']))
			{
				return $aBreadcrumbs;
			}

			$sBreadcrumbs = '';

			if($sBefore = $aParams['before'])
			{
				$sBreadcrumbs .= is_string($sBefore) ? $sBefore : $aParams['glue'];
			}

			$sBreadcrumbs .= implode($aParams['glue'], $aBreadcrumbs);

			if($sAfter = $aParams['after'])
			{
				$sBreadcrumbs .= is_string($sAfter) ? $sAfter : $aParams['glue'];
			}

			return $sBreadcrumbs;
		}

		public function getRecordChildren(array $aParams = [], ?bool $bAutoIndex = null)
		{
			if(array_key_exists('autoindex', $aParams) && is_bool($aParams['autoindex']))
			{
				$bAutoIndex = $aParams['autoindex'];
			}

			if($aRecordIds = static::getRecordChildrenIds($aParams))
			{
				return static::getResourcesByIds($aRecordIds, $aParams, $bAutoIndex);
			}

			return [];
		}

		public function getRecordChildrenIds(array $aParams = [])
		{
			if(static::isColumn('record_children'))
			{
				return $this->a('record_children');
			}
			else
			{
				$sResourceTable = static::getResourceTable();

				if($sTranslationTable = static::getTranslationTable())
				{
					$sql = "SELECT `record_id`";
					$sql .= " FROM `" . clsDatabase::escapeName($sResourceTable) . "` AS `r`, `" . clsDatabase::escapeName($sTranslationTable) . "` AS `t`";
					$sql .= " WHERE (`r`.`record_id` = `t`.`record_id`) AND (`t`.`record_language` = '" . clsUser::getContentLanguage() . "')";
					$sql .= " AND (`r`.`record_parent` = '" . $this->getId() . "')";

					if($sResourceFilter = static::_getResourceFilter($aParams, false))
					{
						$sql .= " AND " . $sResourceFilter;
					}
					elseif(static::isColumn('r.record_status'))
					{
						$sql .= " AND (`r`.`record_status` < '9')";
					}

					if($sQuerySort = static::_getResourceSort($aParams, false))
					{
						$sql .= " ORDER BY " . $sQuerySort;
					}
					else
					{
						$sql .= " ORDER BY `r`.`record_index` ASC, `r`.`record_id` DESC";
					}

					$sql .= " LIMIT " . (static::_getResourceLimit($aParams, false) ?: "100");
					$sql .= ";";

					return clsDatabase::getValues($sql);
				}
				else
				{
					$sql = "SELECT `record_id`";
					$sql .= " FROM `" . clsDatabase::escapeName($sResourceTable) . "` AS `r`";
					$sql .= " WHERE (`r`.`record_parent` = '" . $this->getId() . "')";

					if($sResourceFilter = static::_getResourceFilter($aParams, false))
					{
						$sql .= " AND " . $sResourceFilter;
					}
					elseif(static::isColumn('r.record_status'))
					{
						$sql .= " AND (`r`.`record_status` < '9')";
					}

					if($sQuerySort = static::_getResourceSort($aParams, false))
					{
						$sql .= " ORDER BY " . $sQuerySort;
					}
					else
					{
						$sql .= " ORDER BY `r`.`record_index` ASC, `r`.`record_id` DESC";
					}

					$sql .= " LIMIT " . (static::_getResourceLimit($aParams, false) ?: "100");
					$sql .= ";";

					return clsDatabase::getValues($sql);
				}
			}

			return [];
		}

		public function getRecordCode()
		{
			return $this->s('record_code');
		}

		public function getRecordCreated(string|false $sFormat = false, $xDefault = null)
		{
			return $this->d('record_created', $sFormat, $xDefault);
		}

		public function getRecordData()
		{
			$aRecordData = array_merge($this->aRecordTranslations ?: [], $this->aRecordSettings ?: [], $this->aRecord ?: []);

			if(array_key_exists('record_settings', $aRecordData))
			{
				unset($aRecordData['record_settings']);
			}

			if(array_key_exists('record_translations', $aRecordData))
			{
				unset($aRecordData['record_translations']);
			}

			return $aRecordData;
		}

		public function getRecordId()
		{
			return $this->s('record_id');
		}

		public function getRecordIndex()
		{
			return $this->s('record_index');
		}

		public function getRecordKey()
		{
			return $this->s('record_key');
		}

		public function getRecordKeywords()
		{
			return $this->a('record_keywords');
		}

		public function getRecordLanguage()
		{
			if(static::getTranslationTable())
			{
				return $this->t('record_language');
			}

			return $this->s('record_language');
		}

		public function getRecordLocked()
		{
			return $this->i('record_locked', 0);
		}

		public function getRecordParent(array $aParams = [])
		{
			if($iParentId = $this->s('record_parent'))
			{
				return static::getResourceById($iParentId, $aParams);
			}

			return null;
		}

		public function getRecordParentId()
		{
			return $this->s('record_parent');
		}

		public function getRecordPublished(string|false $sFormat = false, $xDefault = null)
		{
			return $this->d('record_published', $sFormat, $xDefault);
		}

		public function getRecordSettings()
		{
			return $this->aRecordSettings;
		}

		public function getRecordStatus(?int $iDefaultStatus = null)
		{
			return $this->s('record_status', $iDefaultStatus);
		}

		public function getRecordStatusLabel(array $aParams = [])
		{
			$iStatus = $this->s('record_status');

			if(is_numeric($iStatus))
			{
				if($aOptions = static::getRecordStatusOptions($aParams))
				{
					return clsOptions::getLabelByValue($aOptions, $iStatus) ?? null;
				}
			}

			return null;
		}

		public function getRecordStatusOption(array $aParams = [])
		{
			$iStatus = $this->s('record_status');

			if(is_numeric($iStatus))
			{
				if($aOptions = static::getRecordStatusOptions($aParams))
				{
					return clsOptions::getOptionByValue($aOptions, $iStatus) ?? null;
				}
			}

			return null;
		}
	
		public static function getRecordStatusOptions(array $aStatusses = [0, 1, 2, 9], array $aParams = [])
		{
			$aOptions = [];

			foreach($aStatusses as $iStatus)
			{
				$aOptions[] = ['label' => t('RECORD_STATUS:' . $iStatus), 'value' => $iStatus];
			}

			return clsArray::toOptions($aOptions, $aParams);
		}

		public function getRecordStatusValue(array $aParams = [])
		{
			$iStatus = $this->s('record_status');

			if(is_numeric($iStatus))
			{
				if($aOptions = static::getRecordStatusOptions($aParams))
				{
					if(clsOptions::getOptionByValue($aOptions, $iStatus))
					{
						return $iStatus;
					}
				}
			}

			return null;
		}

		public function getRecordTags(mixed $aParams = [])
		{
			if(empty($aParams))
			{
				return $this->a('record_tags');
			}
			elseif(!is_array($aParams))
			{
				$aParams = [];
			}

			$sHtml = '';

			if($aTags = $this->a('record_tags'))
			{
				foreach($aTags as $sTag)
				{
					$sUrl = (empty($aParams['url']) ? '/search?search[tag]=' : $aParams['url']);

					if(clsString::startsWith($sUrl, '/'))
					{
						$sUrl = VIEW_URL . $sUrl;
					}

					if(strpos($sUrl, '{value}') === false)
					{
						$sUrl .= clsString::escapeUrl($sTag);
					}
					else
					{
						$sUrl = str_replace('{value}', clsString::escapeUrl($sTag), $sUrl);
					}

					$sHtml .= ($sHtml ? ', ' : '') . '<a class="color-theme text-underline" href="' . clsString::escapeHtml($sUrl) . '">' . clsString::escapeHtml($sTag) . '</a>';
				}
			}

			return $sHtml;
		}

		public function getRecordTouched(string|false $sFormat = false, $xDefault = null)
		{
			return $this->d('record_touched', $sFormat, $xDefault);
		}

		public function getRecordTranslations()
		{
			return $this->aRecordTranslations;
		}

		public function getRecordType()
		{
			return $this->s('record_type');
		}

		public function getRecordTypes()
		{
			return $this->a('record_types');
		}

		public function getRecordTypeLabel(array $aParams = [])
		{
			$sType = $this->s('record_type');

			if(is_strnum($sType))
			{
				if($aOptions = static::getRecordTypeOptions($aParams))
				{
					return clsOptions::getLabelByValue($aOptions, $sType) ?? null;
				}
			}

			return null;
		}

		public function getRecordTypeOption(array $aParams = [])
		{
			$sType = $this->s('record_type');

			if(is_strnum($sType))
			{
				if($aOptions = static::getRecordTypeOptions($aParams))
				{
					return clsOptions::getOptionByValue($aOptions, $sType) ?? null;
				}
			}

			return null;
		}

		public static function getRecordTypeOptions(array $aParams = [], array $aSelectedIds = [])
		{
			$aOptions = [];

			if(is_array(static::$aRecordTypes))
			{
				$aOptions = static::$aRecordTypes;
			}

			return clsArray::toOptions($aOptions, $aParams);
		}

		public function getRecordTypeValue(array $aParams = [])
		{
			$sType = $this->s('record_type');

			if(is_strnum($sType))
			{
				if($aOptions = static::getRecordTypeOptions($aParams))
				{
					if(clsOptions::getOptionByValue($aOptions, $sType))
					{
						return $sType;
					}
				}
			}

			return null;
		}

		public function getRecordUpdated(string|false $sFormat = false, $xDefault = null)
		{
			return $this->d('record_updated', $sFormat, $xDefault);
		}

		public function getRecordUrl(string|bool $bAbsoluteUrl = false, mixed $aParams = [])
		{
			$sUrl = $this->s('record_url');

			if($sUrl && $bAbsoluteUrl)
			{
				$sUrl = (is_string($bAbsoluteUrl) ? $bAbsoluteUrl : ROOT_URL) . $sUrl;
			}

			if($sUrl && $aParams)
			{
				if(is_array($aParams))
				{
					$sUrl .= (strpos($sUrl, '?') ? '&' : '?') . clsHttpQuery::toString($aParams);
				}
				elseif(is_string($aParams))
				{
					$sUrl .= (strpos($sUrl, '?') ? '&' : '?') . $aParams;
				}
			}

			return $sUrl;
		}

		public function getRecordVersion($xDefault = 0)
		{
			return $this->s('record_version', $xDefault);
		}

		public static function getResourceAddedUrl(?object $oResource = null, array $aParams = [])
		{
			return false;
		}

		public static function getResourceByCode(string $sRecordCode, array $aParams = [])
		{
			$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE (" . (empty($aParams['casesensitive']) ? "" : "BINARY ")  . "`r`.`record_code` = '" . clsDatabase::escapeSql($sRecordCode) . "')" . static::_getResourceFilter($aParams) . static::_getResourceSort($aParams) . " LIMIT 1;";
			if($iRecordId = clsDatabase::getValue($sql))
			{
				return static::getResourceById($iRecordId);
			}

			return null;
		}

		public static function getResourceByColumn(string $sColumn, $xValue, array $aParams = [])
		{
			$aResources = [];
			$sResourceTable = static::getResourceTable();
			$sTranslationTable = static::getTranslationTable();

			$sTableName = 'r';
			$sQueryFilter = "";

			if($sTranslationTable && clsDatabase::isColumn(static::getTranslationTable(), $sColumn))
			{
				$sTableName = 't';
			}

			if($sQueryFilter = static::__getResourcesByColumn($sTableName, $sColumn, $xValue, !empty($aParams['casesensitive'])))
			{
				if($sTranslationTable && clsDatabase::isColumn(static::getTranslationTable(), $sColumn))
				{
					$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r`, `" . clsDatabase::escapeName(static::getTranslationTable()) . "` AS `t` WHERE (`r`.`record_id` = `t`.`record_id`) AND (`t`.`record_language` = '" . clsUser::getContentLanguage() . "') AND " . $sQueryFilter . static::_getResourceFilter($aParams) . static::_getResourceSort($aParams) . " LIMIT 1;";
					if($iRecordId = clsDatabase::getValue($sql))
					{
						return static::getResourceById($iRecordId);
					}
				}
				elseif($sResourceTable && clsDatabase::isColumn(static::getResourceTable(), 'title'))
				{
					$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE " . $sQueryFilter . static::_getResourceFilter($aParams) . static::_getResourceSort($aParams) . " LIMIT 1;";
					if($iRecordId = clsDatabase::getValue($sql))
					{
						return static::getResourceById($iRecordId);
					}
				}
			}

			return $aResources;
		}

		public static function getResourceByGET(array $aKeys, array $aParams = [])
		{
			if($iRecordId = clsGet::getId($aKeys))
			{
				return static::getResourceById($iRecordId, $aParams);
			}

			return null;
		}

		public static function getResourceById(string|int $iRecordId, array $aParams = [])
		{
			if(!is_numeric($iRecordId) || ($iRecordId < 0))
			{
				return null;
			}

			$iRecordId = intval($iRecordId);
			$sResourceClass = get_called_class();

			if(!array_key_exists($sResourceClass, static::$aResources))
			{
				static::$aResources[$sResourceClass] = [0 => null];
			}

			if(!array_key_exists($iRecordId, static::$aResources[$sResourceClass]))
			{
				static::$aResources[$sResourceClass][$iRecordId] = null;

				if(static::getResourceTable())
				{
					$sql = "SELECT * FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE (`r`.`record_id` = '" . $iRecordId . "')" . static::_getResourceFilter($aParams) . " LIMIT 1;";
					if($aRecord = clsDatabase::getRecord($sql))
					{
						static::$aResources[$sResourceClass][$iRecordId] = new $sResourceClass($aRecord);
					}
				}
				elseif(DEBUG_MODE)
				{
					clsDebug::quit('Class "' . $sResourceClass . '" has no $sResourceTable', __FILE__, __LINE__);
				}
			}

			return static::$aResources[$sResourceClass][$iRecordId];
		}

		public static function getResourceByKey(string $sRecordKey, array $aParams = [])
		{
			if(clsDatabase::isColumn(static::getResourceTable(), 'record_id')) // Use caching
			{
				$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE (" . (empty($aParams['casesensitive']) ? "" : "BINARY ")  . "`r`.`record_key` = '" . clsDatabase::escapeSql($sRecordKey) . "')" . static::_getResourceFilter($aParams) . " LIMIT 1;";
				if($iRecordId = clsDatabase::getValue($sql))
				{
					return static::getResourceById($iRecordId);
				}
			}
			else
			{
				$sResourceClass = get_called_class();

				$sql = "SELECT * FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE (" . (empty($aParams['casesensitive']) ? "" : "BINARY ")  . "`r`.`record_key` = '" . clsDatabase::escapeSql($sRecordKey) . "')" . static::_getResourceFilter($aParams) . " LIMIT 1;";
				if($aRecord = clsDatabase::getRecord($sql))
				{
					return new $sResourceClass($aRecord);
				}
			}

			return null;
		}

		public static function getResourceByParams(array $aParams = [])
		{
			$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE " . static::_getResourceFilter($aParams, false) . static::_getResourceSort($aParams) . " LIMIT 1;";
			if($iRecordId = clsDatabase::getValue($sql))
			{
				return static::getResourceById($iRecordId);
			}

			return null;
		}

		public static function getResourceByPath(string $sPath, array $aParams = [])
		{
			if(clsString::startsWith($sPath, ROOT_PATH))
			{
				$sPath = substr($sPath, strlen(ROOT_PATH));
			}

			$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE (`record_url` = '" . clsDatabase::escapeSql($sPath) . "')" . static::_getResourceFilter($aParams) . " LIMIT 1;";
			if($iRecordId = clsDatabase::getValue($sql, 'record_id'))
			{
				return static::getResourceById($iRecordId);
			}

			return null;
		}

		public static function getResourceByPOST(array $aKeys, array $aParams = [])
		{
			if($iRecordId = clsPost::getId($aKeys))
			{
				return static::getResourceById($iRecordId, $aParams);
			}
			elseif($sValue = clsPost::getText($aKeys))
			{
				if(clsDatabase::isColumn(static::getResourceTable(), 'record_key'))
				{
					return static::getResourceByKey($sValue, $aParams);
				}

				if(clsDatabase::isColumn(static::getResourceTable(), 'record_code'))
				{
					return static::getResourceByCode($sValue, $aParams);
				}
			}

			return null;
		}

		public static function getResourceByQuery(string $sQuery, array $aParams = [])
		{
			if($iRecordId = clsDatabase::getValue($sQuery, 'record_id'))
			{
				return static::getResourceById($iRecordId);
			}

			return null;
		}

		public static function getResourceByTitle(string $sTitle, array $aParams = [])
		{
			return static::getResourceByColumn('title', $sTitle, $aParams);
		}

		public static function getResourceByUrl(string $sUrl, array $aParams = [])
		{
			if(clsString::startsWith($sUrl, ROOT_URL))
			{
				$sUrl = substr($sUrl, strlen(ROOT_URL));
			}

			if($iOffset = strpos($sUrl, '?'))
			{
				$sUrl = substr($sUrl, 0, $iOffset);
			}

			$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE (`record_url` = '" . clsDatabase::escapeSql($sUrl) . "')" . static::_getResourceFilter($aParams) . " LIMIT 1;";
			if($iRecordId = clsDatabase::getValue($sql, 'record_id'))
			{
				return static::getResourceById($iRecordId);
			}

			return null;
		}

		// Convert resource class/code/name/object/slug/title/type to "oResourceClassName" (class)
		public static function getResourceClass($xResource = null)
		{
			if($aResourceInfo = static::getResourceInfo($xResource))
			{
				return $aResourceInfo['class'];
			}

			return null;
		}

		public static function getResourceClasses()
		{
			$aClasses = [];

			foreach(get_declared_classes() as $sClass)
			{
				if(preg_match('/^([o][A-Z][a-zA-Z0-9]+)$/', $sClass) && in_array('oResource', class_parents($sClass))) // oNameOfTheResource
				{
					$aClasses[] = $sClass;
				}
			}

			usort($aClasses, 'strcasecmp');
			return $aClasses;
		}

		// Convert resource class/code/name/object/slug/title/type to "RESOURCE_CLASS_NAME" (code)
		public static function getResourceCode($xResource = null)
		{
			if($aResourceInfo = static::getResourceInfo($xResource))
			{
				return $aResourceInfo['code'];
			}

			return null;
		}

		public static function getResourceConfiguratedUrl(?object $oResource = null, array $aParams = [])
		{
			return false;
		}

		public static function getResourceCopiedUrl(?object $oResource = null, array $aParams = [])
		{
			return false;
		}

		public static function getResourceDeletedUrl(?object $oResource = null, array $aParams = [])
		{
			return false;
		}

		protected static function _getResourceFilter(array $aParams, bool $bOperator = true)
		{
			$sQueryFilter = '';

			if(!empty($aParams['filters']) && is_array($aParams['filters']))
			{
				foreach($aParams['filters'] as $sFilter)
				{
					if(!empty($sFilter) && is_string($sFilter))
					{
						$sQueryFilter .= ($sQueryFilter ? " AND " : "") . "(" . $sFilter . ")";
					}
				}
			}
			elseif(!empty($aParams['filters']) && is_string($aParams['filters']))
			{
				$sQueryFilter .= $aParams['filters'];
			}

			if($sQueryFilter)
			{
				$sQueryFilter = ($bOperator ? " AND " : "") . "(" . $sQueryFilter . ")";
			}
			else
			{
				$sQueryFilter = ($bOperator ? " AND " : "") . "(1)";
			}

			return $sQueryFilter;
		}

		// Get resource information by class/code/name/object/slug/title/type.
		public static function getResourceInfo($xResource = null)
		{
			if(is_string($xResource))
			{
				$aResourceInfo = [
					'class' => null, // Class: oResourceClassName
					'code' => null, // Code: RESOURCE_CLASS_NAME
					'name' => null, // Name: resourceclassname
					'plural' => null, // Input is singular (false) or plural (true)?
					'slug' => null, // Slug: resource-class-name
					'title' => null, // Title: Resource Class Name(s)
				];

				if(substr($xResource, -3, 3) === '_id')
				{
					$xResource = substr($xResource, 0, -3);
				}
				elseif(substr($xResource, -4, 4) === '_ids')
				{
					$xResource = substr($xResource, 0, -4);
				}

				$xResource = preg_replace('/([^a-z0-9]+)/', '', strtolower($xResource));

				if(!is_array(static::$aResourceInfo) || !array_key_exists($xResource, static::$aResourceInfo))
				{
					static::$aResourceInfo[$xResource] = null;

					foreach(static::getResourceClasses() as $sClass)
					{
						$sPlural = clsString::toPlural($sClass);

						if(strcasecmp($xResource, $sClass) === 0) // Singular
						{
							$aResourceInfo['class'] = $sClass;
							$aResourceInfo['plural'] = false;
							break;
						}
						elseif(strcasecmp($xResource, $sPlural) === 0) // Plural
						{
							$aResourceInfo['class'] = $sClass;
							$aResourceInfo['plural'] = true;
							break;
						}
						elseif(strcasecmp($xResource, substr($sClass, 1)) === 0) // Singular
						{
							$aResourceInfo['class'] = $sClass;
							$aResourceInfo['plural'] = false;
							break;
						}
						elseif(strcasecmp($xResource, substr($sPlural, 1)) === 0) // Plural
						{
							$aResourceInfo['class'] = $sClass;
							$aResourceInfo['plural'] = true;
							break;
						}
					}

					if(empty($aResourceInfo['class']) || !class_exists($aResourceInfo['class'], false))
					{
						clsDebug::quit(t('Unknown resource type: "{0}"', [$xResource]), __FILE__, __LINE__);
					}
					else
					{
						$aCamelCase = clsString::splitCamelCase(substr($aResourceInfo['class'], 1));

						$aResourceInfo['code'] = strtoupper(implode('_', $aCamelCase));
						$aResourceInfo['name'] = strtolower(implode('', $aCamelCase));
						$aResourceInfo['slug'] = strtolower(implode('-', $aCamelCase));
						$aResourceInfo['title'] = implode(' ', $aCamelCase);

						static::$aResourceInfo[$xResource] = $aResourceInfo;
					}
				}

				return static::$aResourceInfo[$xResource];
			}
			elseif(is_null($xResource))
			{
				return static::getResourceInfo(get_called_class());
			}
			elseif(is_object($xResource))
			{
				return static::getResourceInfo(get_class($xResource));
			}

			return null;
		}

		public static function getResourceLabelColumn()
		{
			return static::$sResourceLabelColumn;
		}

		public static function getResourceLanguages()
		{
			return static::$aResourceLanguages ?: [];
		}

		protected static function _getResourceLimit(array $aParams = [], bool $bOperator = true)
		{
			$sQueryLimit = '';

			if(array_key_exists('limit', $aParams) && is_numeric($aParams['limit']))
			{
				$sQueryLimit .= ($bOperator ? " LIMIT " : "") . intval($aParams['limit']);
			}

			if(array_key_exists('offset', $aParams) && is_numeric($aParams['offset']))
			{
				$sQueryLimit .= " OFFSET " . intval($aParams['offset']);
			}

			return $sQueryLimit;
		}

		// Convert resource class/code/name/object/slug/title/type to "resourceclassname" (name)
		public static function getResourceName($xResource = null)
		{
			if($aResourceInfo = static::getResourceInfo($xResource))
			{
				return $aResourceInfo['name'];
			}

			return null;
		}

		// Convert resource class/code/name/object/slug/title/type to "resource-class-name" (slug)
		public static function getResourceSlug($xResource = null)
		{
			if($aResourceInfo = static::getResourceInfo($xResource))
			{
				return $aResourceInfo['slug'];
			}

			return null;
		}

		protected static function _getResourceSort(array $aParams = [], bool $bOperator = true)
		{
			$sResourceTable = static::getResourceTable();
			$sTranslationTable = static::getTranslationTable();

			$sQuerySort = '';

			if(empty($aParams['sort']))
			{
				$aParams['sort'] = ['r.record_id:ASC'];
			}
			elseif(is_array($aParams['sort']))
			{
				if(strpos(implode(' ', $aParams['sort']), 'record_id') === false)
				{
					$aParams['sort'][] = 'r.record_id:ASC';
				}
			}
			elseif(is_string($aParams['sort']))
			{
				if(strpos($aParams['sort'], 'record_id') === false)
				{
					$aParams['sort'] .= ", `r`.`record_id` ASC";
				}
			}

			if(!empty($aParams['sort']))
			{
				if(is_string($aParams['sort'])) // `column_a` ASC, `column_b` DESC
				{
					$sQuerySort .= $aParams['sort'];
				}
				elseif(is_array($aParams['sort'])) //
				{
					foreach($aParams['sort'] as $k => $v)
					{
						if(is_numeric($k)) // ["column_a", "column_b:DESC", "column_c:ASC"]
						{
							$sName = $v;
							$sSort = 'ASC';

							if($iOffset = strpos($v, ':'))
							{
								list($sName, $sSort) = explode(':', $v, 2);
							}

							if(!strpos($sName, '.'))
							{
								if($sResourceTable && clsDatabase::isColumn($sResourceTable, $sName))
								{
									$sName = 'r.' . $sName;
								}
								elseif($sTranslationTable && clsDatabase::isColumn($sTranslationTable, $sName))
								{
									$sName = 't.' . $sName;
								}
							}

							$sQuerySort .= ($sQuerySort ? ", " : "") . "`" . clsDatabase::escapeName($sName) . "` " . (($sSort != 'DESC') ? 'ASC' : 'DESC');
						}
						elseif(is_string($k)) // ["column_a" => "ASC", "column_b" => "DESC"]
						{
							if(!strpos($k, '.'))
							{
								if($sResourceTable && clsDatabase::isColumn($sResourceTable, $k))
								{
									$k = 'r.' . $k;
								}
								elseif($sTranslationTable && clsDatabase::isColumn($sTranslationTable, $k))
								{
									$k = 't.' . $k;
								}
							}

							$sQuerySort .= ($sQuerySort ? ", " : "") . "`" . clsDatabase::escapeName($k) . "` " . (($v != 'DESC') ? 'ASC' : 'DESC');
						}
					}
				}
			}

			if($sQuerySort)
			{
				$sQuerySort = ($bOperator ? " ORDER BY " : "") . $sQuerySort;
			}

			return $sQuerySort;
		}

		public function getResourceUrl(string $sType, array $aParams = [])
		{
			$sUrl = VIEW_URL . '/resource/' . $sType . '?core[resource]=' . static::getResourceClass() . '&resource[id]=' . $this->getId();

			if(!empty($aParams['redirect']) && is_string($aParams['redirect']))
			{
				$sUrl .= '&core[redirect]=' . clsString::escapeUrl($aParams['redirect']);
			}

			if(!empty($aParams['params']) && is_array($aParams['params']))
			{
				$sUrl .= '&' . clsArray::toHttpQuery($aParams['params']);
			}

			return $sUrl; 
		}

		public static function getResourcesByColumn(string $sColumn, $xValue, array $aParams = [], bool $bAutoIndex = true)
		{
			if(array_key_exists('autoindex', $aParams) && is_bool($aParams['autoindex']))
			{
				$bAutoIndex = $aParams['autoindex'];
			}

			$aResources = [];
			$sResourceTable = static::getResourceTable();
			$sTranslationTable = static::getTranslationTable();

			$sTableName = 'r';
			$sQueryFilter = "";

			if($sTranslationTable && clsDatabase::isColumn(static::getTranslationTable(), $sColumn))
			{
				$sTableName = 't';
			}

			if($sQueryFilter = static::__getResourcesByColumn($sTableName, $sColumn, $xValue, !empty($aParams['casesensitive'])))
			{
				if($sTranslationTable && clsDatabase::isColumn(static::getTranslationTable(), $sColumn))
				{
					$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r`, `" . clsDatabase::escapeName(static::getTranslationTable()) . "` AS `t` WHERE (`r`.`record_id` = `t`.`record_id`) AND (`t`.`record_language` = '" . clsUser::getContentLanguage() . "') AND " . $sQueryFilter . static::_getResourceFilter($aParams) . static::_getResourceSort($aParams) . static::_getResourceLimit($aParams) . ";";

					if(!empty($aParams['debug']))
					{
						clsUser::query($sql, __FILE__, __LINE__);
					}

					if(!empty($aParams['json']))
					{
						clsJson::query($sql, __FILE__, __LINE__);
					}

					if($aRecordIds = clsDatabase::getValues($sql))
					{
						foreach($aRecordIds as $iRecordId)
						{
							if($oResource = static::getResourceById($iRecordId))
							{
								if(!$bAutoIndex)
								{
									$aResources[] = $oResource;
								}
								else
								{
									$aResources[$iRecordId] = $oResource;
								}
							}
						}
					}
				}
				elseif($sResourceTable && clsDatabase::isColumn(static::getResourceTable(), 'title'))
				{
					$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE " . $sQueryFilter . static::_getResourceFilter($aParams) . static::_getResourceSort($aParams) . static::_getResourceLimit($aParams) . ";";

					if(!empty($aParams['debug']))
					{
						clsUser::query($sql, __FILE__, __LINE__);
					}

					if(!empty($aParams['json']))
					{
						clsJson::query($sql, __FILE__, __LINE__);
					}

					if($aRecordIds = clsDatabase::getValues($sql))
					{
						foreach($aRecordIds as $iRecordId)
						{
							if($oResource = static::getResourceById($iRecordId))
							{
								if($bAutoIndex || !empty($aParams['autoindex']))
								{
									$aResources[] = $oResource;
								}
								else
								{
									$aResources[$iRecordId] = $oResource;
								}
							}
						}
					}
				}
			}

			return $aResources;
		}

		public static function __getResourcesByColumn(string $sTableName, string $sColumn, $xValue, bool $bCaseSensitive = false)
		{
			$sQueryFilter = "";

			if(is_array($xValue))
			{
				foreach($xValue as $v)
				{
					$sQueryFilter .= ($sQueryFilter ? " OR " : "") . static::__getResourcesByColumn($sTableName, $sColumn, $v);
				}

				$sQueryFilter = ($sQueryFilter ? "(" . $sQueryFilter . ")" : "");
			}
			elseif(is_empty($xValue))
			{
				$sQueryFilter = "((`" . $sTableName . "`.`" . clsDatabase::escapeName($sColumn) . "` IS NULL) OR (`" . $sTableName . "`.`" . clsDatabase::escapeName($sColumn) . "` = ''))";
			}
			elseif(is_strnum($xValue))
			{
				$sQueryFilter = "(" . ($bCaseSensitive ? "BINARY " : "")  . "`" . $sTableName . "`.`" . clsDatabase::escapeName($sColumn) . "` = '" . clsDatabase::escapeSql($xValue) . "')";
			}

			return $sQueryFilter;
		}

		public static function getResourcesByCode(string $sRecordCode, array $aParams = [], bool $bAutoIndex = true)
		{
			if(array_key_exists('autoindex', $aParams) && is_bool($aParams['autoindex']))
			{
				$bAutoIndex = $aParams['autoindex'];
			}

			$aResources = [];

			$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE (`r`.`record_code` = '" . clsDatabase::escapeSql($sRecordCode) . "')" . static::_getResourceFilter($aParams) . static::_getResourceSort($aParams) . static::_getResourceLimit($aParams) . ";";

			if(!empty($aParams['debug']))
			{
				clsUser::query($sql, __FILE__, __LINE__);
			}

			if(!empty($aParams['json']))
			{
				clsJson::query($sql, __FILE__, __LINE__);
			}

			if($aRecordIds = clsDatabase::getValues($sql))
			{
				foreach($aRecordIds as $iRecordId)
				{
					if($oResource = static::getResourceById($iRecordId))
					{
						if($bAutoIndex)
						{
							$aResources[] = $oResource;
						}
						else
						{
							$aResources[$iRecordId] = $oResource;
						}
					}
				}
			}

			return $aResources;
		}

		public static function getResourcesByGET(array $aKeys, array $aParams = [], bool $bAutoIndex = false)
		{
			if($aRecordIds = clsGet::getIds($aKeys))
			{
				return static::getResourcesByIds($aRecordIds, $aParams, $bAutoIndex);
			}

			return [];
		}

		public static function getResourcesByIds(array $aRecordIds, array $aParams = [], bool $bAutoIndex = false)
		{
			if(array_key_exists('autoindex', $aParams) && is_bool($aParams['autoindex']))
			{
				$bAutoIndex = $aParams['autoindex'];
			}

			$aResources = [];

			foreach($aRecordIds as $iRecordId)
			{
				if($oResource = static::getResourceById($iRecordId, $aParams))
				{
					if($bAutoIndex)
					{
						$aResources[] = $oResource;
					}
					else
					{
						$aResources[$iRecordId] = $oResource;
					}
				}
			}

			return $aResources;
		}

		public static function getResourcesByKeyword(string $sKeyword, array $aParams = [], bool $bAutoIndex = true)
		{
			if(array_key_exists('autoindex', $aParams) && is_bool($aParams['autoindex']))
			{
				$bAutoIndex = $aParams['autoindex'];
			}

			$aResources = [];

			$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE (`r`.`record_keywords` LIKE '%\"" . clsDatabase::escapeSql($sKeyword, true) . "\"%')" . static::_getResourceFilter($aParams) . static::_getResourceSort($aParams) . static::_getResourceLimit($aParams) . ";";

			if(!empty($aParams['debug']))
			{
				clsUser::query($sql, __FILE__, __LINE__);
			}

			if(!empty($aParams['json']))
			{
				clsJson::query($sql, __FILE__, __LINE__);
			}

			if($aRecordIds = clsDatabase::getValues($sql))
			{
				foreach($aRecordIds as $iRecordId)
				{
					if($oResource = static::getResourceById($iRecordId))
					{
						if($bAutoIndex)
						{
							$aResources[] = $oResource;
						}
						else
						{
							$aResources[$iRecordId] = $oResource;
						}
					}
				}
			}

			return $aResources;
		}

		public static function getResourcesByParams(array $aParams = [], bool $bAutoIndex = true)
		{
			if(array_key_exists('autoindex', $aParams) && is_bool($aParams['autoindex']))
			{
				$bAutoIndex = $aParams['autoindex'];
			}

			$aResources = [];

			$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE " . static::_getResourceFilter($aParams, false) . static::_getResourceSort($aParams) . static::_getResourceLimit($aParams) . ";";
			
			if(!empty($aParams['debug']))
			{
				clsUser::query($sql, __FILE__, __LINE__);
			}

			if(!empty($aParams['json']))
			{
				clsJson::query($sql, __FILE__, __LINE__);
			}

			if($aRecordIds = clsDatabase::getValues($sql))
			{
				foreach($aRecordIds as $iRecordId)
				{
					if($oResource = static::getResourceById($iRecordId))
					{
						if($bAutoIndex)
						{
							$aResources[] = $oResource;
						}
						else
						{
							$aResources[$iRecordId] = $oResource;
						}
					}
				}
			}

			return $aResources;
		}

		public static function getResourcesByParentId(int $iParentId = 0, array $aParams = [], bool $bAutoIndex = true)
		{
			if(array_key_exists('autoindex', $aParams) && is_bool($aParams['autoindex']))
			{
				$bAutoIndex = $aParams['autoindex'];
			}

			$aResources = [];

			if(clsDatabase::isColumn(static::getResourceTable(), 'record_parent'))
			{
				// Detect sort columns
				$aParams['sort'] = [];

				if(clsDatabase::isColumn(static::getResourceTable(), 'record_index'))
				{
					$aParams['sort'][] = 'record_index:ASC';
				}

				$aParams['sort'][] = 'record_id:ASC';

				$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE (`r`.`record_parent` = '" . intval($iParentId) . "')" . static::_getResourceFilter($aParams, false) . static::_getResourceSort($aParams) . ";";

				if(!empty($aParams['debug']))
				{
					clsUser::query($sql, __FILE__, __LINE__);
				}

				if(!empty($aParams['json']))
				{
					clsJson::query($sql, __FILE__, __LINE__);
				}

				if($aRecordIds = clsDatabase::getValues($sql))
				{
					foreach($aRecordIds as $iRecordId)
					{
						if($oResource = static::getResourceById($iRecordId))
						{
							if($bAutoIndex)
							{
								$aResources[] = $oResource;
							}
							else
							{
								$aResources[$iRecordId] = $oResource;
							}
						}
					}
				}
			}

			return $aResources;
		}

		public static function getResourcesByPOST(array $aKeys, array $aParams = [], bool $bAutoIndex = false)
		{
			if($aRecordIds = clsPost::getIds($aKeys))
			{
				return static::getResourcesByIds($aRecordIds, $aParams, $bAutoIndex);
			}

			return [];
		}

		public static function getResourcesByQuery(string $sQuery, array $aParams = [], bool $bAutoIndex = true)
		{
			if($aRecordIds = clsDatabase::getValues($sQuery, 'record_id'))
			{
				return static::getResourcesByIds($aRecordIds, $aParams, $bAutoIndex);
			}

			return [];
		}

		public static function getResourcesBySearch(array|string $aKeywords, array $aParams = [], bool $bAutoIndex = true)
		{
			if(array_key_exists('autoindex', $aParams) && is_bool($aParams['autoindex']))
			{
				$bAutoIndex = $aParams['autoindex'];
			}

			$aResources = [];

			if($aKeywords)
			{
				if(is_string($aKeywords))
				{
					$aKeywords = clsString::getKeywords($aKeywords);
				}

				if(clsDatabase::isColumn(static::getResourceTable(), 'record_search'))
				{
					$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE " . clsDatabase::getQueryForSearch(['r.record_search'], $aKeywords, false) . static::_getResourceFilter($aParams, true) . static::_getResourceSort($aParams) . static::_getResourceLimit($aParams) . ";";

					if(!empty($aParams['debug']))
					{
						clsUser::query($sql, __FILE__, __LINE__);
					}

					if(!empty($aParams['json']))
					{
						clsJson::query($sql, __FILE__, __LINE__);
					}

					if($aRecordIds = clsDatabase::getValues($sql))
					{
						foreach($aRecordIds as $iRecordId)
						{
							if($bAutoIndex)
							{
								$aResources[] = static::getResourceById($iRecordId);
							}
							else
							{
								$aResources[$iRecordId] = static::getResourceById($iRecordId);
							}
						}
					}
				}
			}

			return $aResources;
		}

		public static function getResourcesByTag(string $sTag, array $aParams = [], bool $bAutoIndex = true)
		{
			if(array_key_exists('autoindex', $aParams) && is_bool($aParams['autoindex']))
			{
				$bAutoIndex = $aParams['autoindex'];
			}

			$aResources = [];

			$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE (`r`.`record_tags` LIKE '%\"" . clsDatabase::escapeSql($sTag, true) . "\"%')" . static::_getResourceFilter($aParams) . static::_getResourceSort($aParams) . static::_getResourceLimit($aParams) . ";";

			if(!empty($aParams['debug']))
			{
				clsUser::query($sql, __FILE__, __LINE__);
			}

			if(!empty($aParams['json']))
			{
				clsJson::query($sql, __FILE__, __LINE__);
			}

			if($aRecordIds = clsDatabase::getValues($sql))
			{
				foreach($aRecordIds as $iRecordId)
				{
					if($oResource = static::getResourceById($iRecordId))
					{
						if($bAutoIndex)
						{
							$aResources[] = $oResource;
						}
						else
						{
							$aResources[$iRecordId] = $oResource;
						}
					}
				}
			}

			return $aResources;
		}

		public static function getResourcesByType(string $sRecordType, array $aParams = [], bool $bAutoIndex = true)
		{
			if(array_key_exists('autoindex', $aParams) && is_bool($aParams['autoindex']))
			{
				$bAutoIndex = $aParams['autoindex'];
			}

			$aResources = [];

			if(clsDatabase::isColumn(static::getResourceTable(), 'record_type'))
			{
				$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE (`r`.`record_type` = '" . clsDatabase::escapeSql($sRecordType) . "')" . static::_getResourceFilter($aParams, false) . static::_getResourceSort($aParams) . static::_getResourceLimit($aParams) . ";";
			}
			elseif(clsDatabase::isColumn(static::getResourceTable(), 'record_types'))
			{
				$sql = "SELECT `r`.`record_id` FROM `" . clsDatabase::escapeName(static::getResourceTable()) . "` AS `r` WHERE (`r`.`record_types` LIKE '%\"" . clsDatabase::escapeSql($sRecordType, true) . "\"%')" . static::_getResourceFilter($aParams, false) . static::_getResourceSort($aParams) . static::_getResourceLimit($aParams) . ";";
			}
			else
			{
				return $aResources; // No record_type or record_types column
			}

			if(!empty($aParams['debug']))
			{
				clsUser::query($sql, __FILE__, __LINE__);
			}

			if(!empty($aParams['json']))
			{
				clsJson::query($sql, __FILE__, __LINE__);
			}

			if($aRecordIds = clsDatabase::getValues($sql))
			{
				foreach($aRecordIds as $iRecordId)
				{
					if($oResource = static::getResourceById($iRecordId))
					{
						if($bAutoIndex)
						{
							$aResources[] = $oResource;
						}
						else
						{
							$aResources[$iRecordId] = $oResource;
						}
					}
				}
			}

			return $aResources;
		}

		public static function getResourceSearchColumns()
		{
			return static::$aResourceSearchColumns ?: [];
		}

		protected function _getResourceSearchKeywords(?array $aColums = null, array $aKeywords = [])
		{
			if(!is_array($aColums))
			{
				$aColums = static::getResourceSearchColumns() ?: [];
			}

			if($aColums && is_array($aColums)) // Find keywords in ALL columns
			{
				foreach($this->aRecord as $k => $v)
				{
					if($v && in_array($k, $aColums) && is_string($v) && !is_numeric($v))
					{
						// Strip HTML
						if(strpos($k, '_html') || strpos($k, '_wysiwyg'))
						{
							$v = clsString::removeHtml($v);
							$v = html_entity_decode($v);
						}

						$v = clsString::replaceAccents($v);
						$v = clsString::toLowercase($v);

						if(clsSyntax::isJson($v))
						{
							if($a = clsJson::toArray($v))
							{
								$v = implode(' ', $a);
							}
						}

						$aKeywords = array_merge($aKeywords, clsString::getKeywords($v));
					}
				}

				foreach($this->aRecordSettings as $k => $v)
				{
					if($v && in_array($k, $aColums) && is_string($v) && !is_numeric($v))
					{
						// Strip HTML
						if(strpos($k, '_html') || strpos($k, '_wysiwyg'))
						{
							$v = clsString::removeHtml($v);
							$v = html_entity_decode($v);
						}

						$v = clsString::replaceAccents($v);
						$v = clsString::toLowercase($v);

						$aKeywords = array_merge($aKeywords, clsString::getKeywords($v));
					}
				}

				foreach($this->aRecordTranslations as $sLanguageCode => $aTranslations)
				{
					foreach($aTranslations as $k => $v)
					{
						if($v && in_array($k, $aColums) && is_string($v) && !is_numeric($v))
						{
							// Strip HTML
							if(strpos($k, '_html') || strpos($k, '_wysiwyg'))
							{
								$v = clsString::removeHtml($v);
								$v = html_entity_decode($v);
							}

							$v = clsString::replaceAccents($v);
							$v = clsString::toLowercase($v);

							$aKeywords = array_merge($aKeywords, clsString::getKeywords($v));
						}
					}
				}

				$aKeywords = array_filter($aKeywords, 'clsSyntax::isKeyword');
				$aKeywords = array_unique($aKeywords);
				sort($aKeywords);
			}

			return $aKeywords;
		}

		public static function getResourceSearchOptions(array $aParams = [], array $aSelectedIds = [], array $aSearchKeywords = [], int $iSearchLimit = 50, bool $bIncludeSelectedValues = true)
		{
			if($bIncludeSelectedValues)
			{
				$aParams = array_merge([
					'filters' => ["(`r`.`record_status` < '9') OR ("  . clsDatabase::getQueryIn($aSelectedIds, 'r.record_id', true, true) . ")"],
				], $aParams);
			}
			else
			{
				$aParams = array_merge([
					'filters' => ["(`r`.`record_status` < '9')", "(NOT "  . clsDatabase::getQueryIn($aSelectedIds, 'r.record_id', true, true) . ")"],
				], $aParams);
			}

			if($aSearchKeywords)
			{
				$sLabelColumn = (empty($aParams['label']) ? static::getResourceLabelColumn() : $aParams['label']);
				$aSearchColumns = (empty($aParams['search_columns']) ? static::getResourceSearchColumns() ?: static::_labelToSearchColumns($sLabelColumn) : $aParams['search_columns']);

				$aParams['filters'][] = clsDatabase::getQueryForSearch($aSearchColumns, $aSearchKeywords);
			}

			return static::getResourceSelectOptions($aParams, $aSelectedIds);
		}

		public static function getResourceSelectOptions(array $aParams = [], array $aSelectedIds = [])
		{
			$sResourceTable = static::getResourceTable();

			$sLabelColumn = (empty($aParams['label']) ? static::getResourceLabelColumn() : $aParams['label']);
			$sValueColumn = (empty($aParams['value']) ? static::getResourceValueColumn() : $aParams['value']);

			if(!empty($aParams['selected_ids']) && is_array($aParams['selected_ids']))
			{
				$aSelectedIds = array_merge($aSelectedIds ?: [], $aParams['selected_ids']);
				$aSelectedIds = array_unique($aSelectedIds);
				unset($aParams['selected_ids']);
			}

			$sQueryColumns = "";
			$sQuerySort = "";
			$sql = "";

			if($sTranslationTable = static::getTranslationTable())
			{
				if(is_array($sLabelColumn))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . static::_labelToQuerySelect($sLabelColumn) . " AS `label`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . static::_labelToQuerySort($sLabelColumn);
				}
				elseif(clsDatabase::isColumn($sResourceTable, $sLabelColumn))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sLabelColumn) . "` AS `label`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sLabelColumn) . "`";
				}
				elseif(clsDatabase::isColumn($sTranslationTable, $sLabelColumn))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`t`.`" . clsDatabase::escapeName($sLabelColumn) . "` AS `label`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`t`.`" . clsDatabase::escapeName($sLabelColumn) . "`";
				}
				else
				{
					clsDebug::quit(t('Unknown label-column "{0}" for table "{1}"', [$sLabelColumn, $sResourceTable]), __FILE__, __LINE__);
				}

				if(clsDatabase::isColumn($sResourceTable, $sValueColumn))
				{
					$sQueryColumns .= ", `r`.`" . clsDatabase::escapeName($sValueColumn) . "` AS `value`";
				}
				elseif(clsDatabase::isColumn($sTranslationTable, $sValueColumn))
				{
					$sQueryColumns .= ", `t`.`" . clsDatabase::escapeName($sValueColumn) . "` AS `value`";
				}
				else
				{
					clsDebug::quit(t('Unknown value-column "{0}" for table "{1}"', [$sValueColumn, $sResourceTable]), __FILE__, __LINE__);
				}

				if($bRecordId = static::isColumn('r.record_id'))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`record_id`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`record_id` ASC";
				}

				// Add extra columns
				if(!empty($aParams['columns']) && is_array($aParams['columns']))
				{
					foreach($aParams['columns'] as $sColumn)
					{
						if(clsDatabase::isColumn($sResourceTable, $sColumn))
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sColumn) . "`";
						}
						elseif(clsDatabase::isColumn($sTranslationTable, $sColumn))
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`t`.`" . clsDatabase::escapeName($sColumn) . "`";
						}
						else
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . clsDatabase::escapeName($sColumn);
						}
					}
				}

				$sql = "SELECT " . $sQueryColumns;
				$sql .= " FROM `" . clsDatabase::escapeName($sResourceTable) . "` AS `r`, `" . clsDatabase::escapeName($sTranslationTable) . "` AS `t`";
				$sql .= " WHERE (`r`.`record_id` = `t`.`record_id`) AND (`t`.`record_language` = '" . clsUser::getContentLanguage() . "')";

				if($sResourceFilter = static::_getResourceFilter($aParams, false))
				{
					if($aSelectedIds)
					{
						$sql .= " AND ((" . $sResourceFilter . ") OR (" . clsDatabase::getQueryIn($aSelectedIds, 'r.record_id', true, true) . "))";
					}
					else
					{
						$sql .= " AND " . $sResourceFilter;
					}
				}
				elseif(static::isColumn('r.record_status'))
				{
					$sql .= " AND (`r`.`record_status` < '9')";
				}

				$sql .= " ORDER BY " . (static::_getResourceSort($aParams, false) ?: $sQuerySort);
				$sql .= " LIMIT " . (static::_getResourceLimit($aParams, false) ?: "100");
				$sql .= ";";
			}
			else
			{
				if(is_array($sLabelColumn))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . static::_labelToQuerySelect($sLabelColumn) . " AS `label`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . static::_labelToQuerySort($sLabelColumn);
				}
				elseif(clsDatabase::isColumn($sResourceTable, $sLabelColumn))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sLabelColumn) . "` AS `label`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sLabelColumn) . "`";
				}
				else
				{
					clsDebug::quit(t('Unknown label-column "{0}" for table "{1}"', [$sLabelColumn, $sResourceTable]), __FILE__, __LINE__);
				}

				if(clsDatabase::isColumn($sResourceTable, $sValueColumn))
				{
					$sQueryColumns .= ", `r`.`" . clsDatabase::escapeName($sValueColumn) . "` AS `value`";
				}
				else
				{
					clsDebug::quit(t('Unknown value-column "{0}" for table "{1}"', [$sValueColumn, $sResourceTable]), __FILE__, __LINE__);
				}

				if($bRecordId = static::isColumn('r.record_id'))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`record_id`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`record_id` ASC";
				}

				if(!empty($aParams['columns']) && is_array($aParams['columns']))
				{
					foreach($aParams['columns'] as $sColumn)
					{
						if(clsDatabase::isColumn($sResourceTable, $sColumn))
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sColumn) . "`";
						}
						else
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`" . clsDatabase::escapeName($sColumn) . "`";
						}
					}
				}

				$sql = "SELECT " . $sQueryColumns;
				$sql .= " FROM `" . clsDatabase::escapeName($sResourceTable) . "` AS `r`";

				if($sResourceFilter = static::_getResourceFilter($aParams, false))
				{
					if($aSelectedIds)
					{
						$sql .= " WHERE ((" . $sResourceFilter . ") OR (" . clsDatabase::getQueryIn($aSelectedIds, 'r.record_id', true, true) . "))";
					}
					else
					{
						$sql .= " WHERE " . $sResourceFilter;
					}
				}
				elseif(static::isColumn('r.record_status'))
				{
					$sql .= " WHERE (`r`.`record_status` < '9')";
				}

				$sql .= " ORDER BY " . (static::_getResourceSort($aParams, false) ?: $sQuerySort);
				$sql .= " LIMIT " . (static::_getResourceLimit($aParams, false) ?: "100");
				$sql .= ";";
			}

			if(DEBUG_MODE > 6)
			{
				clsUser::query($sql, __FILE__, __LINE__);
				clsJson::query($sql, __FILE__, __LINE__);
			}

			$aOptions = clsDatabase::getRecords($sql);

			return clsArray::toOptions($aOptions, $aParams);
		}

		public static function getResourceTable()
		{
			return static::$sResourceTable;
		}

		// Convert resource class/code/name/object/slug/title/type to "Resource Class Name(s)" (name)
		public static function getResourceTitle($xResource = null, bool $bPlural = false)
		{
			if(is_bool($xResource))
			{
				$bPlural = $xResource;
				$xResource = null;
			}

			if($aResourceInfo = static::getResourceInfo($xResource))
			{
				if($bPlural)
				{
					return clsString::toPlural($aResourceInfo['title'], false);
				}

				return $aResourceInfo['title'];
			}

			return null;
		}

		public static function getResourceTreeOptions(array $aParams = [], array $aSelectedIds = [])
		{
			$sResourceTable = static::getResourceTable();

			$sLabelColumn = (empty($aParams['label']) ? static::getResourceLabelColumn() : $aParams['label']);
			$sValueColumn = (empty($aParams['value']) ? static::getResourceValueColumn() : $aParams['value']);

			$sQueryColumns = "";
			$sQuerySort = "";
			$sql = "";

			if($sTranslationTable = static::getTranslationTable())
			{
				if($bRecordParent = static::isColumn('r.record_parent'))
				{
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`record_parent` ASC";
				}

				if($bRecordIndex = static::isColumn('r.record_index'))
				{
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`record_index` ASC";
				}

				if(is_array($sLabelColumn))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . static::_labelToQuerySelect($sLabelColumn) . " AS `label`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . static::_labelToQuerySort($sLabelColumn);
				}
				elseif(clsDatabase::isColumn($sResourceTable, $sLabelColumn))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sLabelColumn) . "` AS `label`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sLabelColumn) . "` ASC";
				}
				elseif(clsDatabase::isColumn($sTranslationTable, $sLabelColumn))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`t`.`" . clsDatabase::escapeName($sLabelColumn) . "` AS `label`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`t`.`" . clsDatabase::escapeName($sLabelColumn) . "` ASC";
				}
				else
				{
					clsDebug::quit(t('Unknown label-column "{0}" for table "{1}"', [$sLabelColumn, $sResourceTable]), __FILE__, __LINE__);
				}

				if(clsDatabase::isColumn($sResourceTable, $sValueColumn))
				{
					$sQueryColumns .= ", `r`.`" . clsDatabase::escapeName($sValueColumn) . "` AS `value`";
				}
				elseif(clsDatabase::isColumn($sTranslationTable, $sValueColumn))
				{
					$sQueryColumns .= ", `t`.`" . clsDatabase::escapeName($sValueColumn) . "` AS `value`";
				}
				else
				{
					clsDebug::quit(t('Unknown value-column "{0}" for table "{1}"', [$sValueColumn, $sResourceTable]), __FILE__, __LINE__);
				}

				if($bRecordParent)
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`record_parent`";
				}

				if($bRecordIndex)
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`record_index`";
				}

				if(!empty($aParams['sort']))
				{
					$sQuerySort .= ", " . static::_getResourceSort($aParams, false);
				}

				if($bRecordId = static::isColumn('r.record_id'))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`record_id`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`record_id` ASC";
				}

				if(!empty($aParams['columns']) && is_array($aParams['columns']))
				{
					foreach($aParams['columns'] as $sColumn)
					{
						if(clsDatabase::isColumn($sResourceTable, $sColumn))
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sColumn) . "`";
						}
						elseif(clsDatabase::isColumn($sTranslationTable, $sColumn))
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`t`.`" . clsDatabase::escapeName($sColumn) . "`";
						}
						else
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`" . clsDatabase::escapeName($sColumn) . "`";
						}
					}
				}

				$sql = "SELECT " . $sQueryColumns;
				$sql .= " FROM `" . clsDatabase::escapeName($sResourceTable) . "` AS `r`, `" . clsDatabase::escapeName($sTranslationTable) . "` AS `t`";
				$sql .= " WHERE (`r`.`record_id` = `t`.`record_id`) AND (`t`.`record_language` = '" . clsUser::getContentLanguage() . "')";

				if($sResourceFilter = static::_getResourceFilter($aParams))
				{
					$sql .= $sResourceFilter;
				}
				elseif(static::isColumn('r.record_status'))
				{
					$sql .= " AND (`r`.`record_status` < '9')";
				}

				$sql .= " ORDER BY " . $sQuerySort;
				$sql .= " LIMIT " . (static::_getResourceLimit($aParams, false) ?: "100");
				$sql .= ";";
			}
			else
			{
				if($bRecordParent = static::isColumn('r.record_parent'))
				{
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`record_parent` ASC";
				}

				if($bRecordIndex = static::isColumn('r.record_index'))
				{
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`record_index` ASC";
				}

				if(true)
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . static::_labelToQuerySelect($sLabelColumn) . " AS `label`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . static::_labelToQuerySort($sLabelColumn);
				}
				elseif(clsDatabase::isColumn($sResourceTable, $sLabelColumn))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sLabelColumn) . "` AS `label`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sLabelColumn) . "` ASC";
				}
				else
				{
					clsDebug::quit(t('Unknown label-column "{0}" for table "{1}".', [$sLabelColumn, $sResourceTable]), __FILE__, __LINE__);
				}

				if(clsDatabase::isColumn($sResourceTable, $sValueColumn))
				{
					$sQueryColumns .= ", `" . clsDatabase::escapeName($sValueColumn) . "` AS `value`";
				}
				else
				{
					clsDebug::quit(t('Unknown value-column "{0}" for table "{1}"', [$sValueColumn, $sResourceTable]), __FILE__, __LINE__);
				}

				if($bRecordParent)
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`record_parent`";
				}

				if($bRecordIndex)
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`record_index`";
				}

				if(!empty($aParams['sort']))
				{
					$sQuerySort .= ", " . static::_getResourceSort($aParams, false);
				}

				if($bRecordId = static::isColumn('r.record_id'))
				{
					$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`record_id`";
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`record_id` ASC";
				}

				if(!empty($aParams['columns']) && is_array($aParams['columns']))
				{
					foreach($aParams['columns'] as $sColumn)
					{
						if(clsDatabase::isColumn($sResourceTable, $sColumn))
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sColumn) . "`";
						}
						else
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`" . clsDatabase::escapeName($sColumn) . "`";
						}
					}
				}

				$sql = "SELECT " . $sQueryColumns;
				$sql .= " FROM `" . clsDatabase::escapeName($sResourceTable) . "` AS `r`";

				if($sResourceFilter = static::_getResourceFilter($aParams, false))
				{
					$sql .= ' WHERE ' . $sResourceFilter;
				}
				elseif(static::isColumn('r.record_status'))
				{
					$sql .= " WHERE (`r`.`record_status` < '9')";
				}

				$sql .= " ORDER BY " . $sQuerySort;
				$sql .= " LIMIT " . (static::_getResourceLimit($aParams, false) ?: "100");
				$sql .= ";";
			}

			if(DEBUG_MODE > 6)
			{
				clsUser::query($sql, __FILE__, __LINE__);
				clsJson::query($sql, __FILE__, __LINE__);
			}

			$aOptions = clsDatabase::getRecords($sql);
			$aOptions = clsArray::toOptions($aOptions, $aParams);

			$aOptions = clsOptions::getTreeOptions($aOptions, 0, 0, ($aParams['tree_option_prefix'] ?? ''));

			return $aOptions;
		}

		public static function getResourceUpdatedUrl(?object $oResource = null, array $aParams = [])
		{
			return false;
		}

		public function getStatusLabel(array $aParams = [])
		{
			$iStatus = $this->s('status');

			if(is_numeric($iStatus))
			{
				if($aOptions = static::getStatusOptions($aParams))
				{
					return clsOptions::getLabelByValue($aOptions, $iStatus) ?? null;
				}
			}

			return null;
		}

		public function getStatusOption(array $aParams = [])
		{
			$iStatus = $this->s('status');

			if(is_numeric($iStatus))
			{
				if($aOptions = static::getStatusOptions($aParams))
				{
					return clsOptions::getOptionByValue($aOptions, $iStatus) ?? null;
				}
			}

			return null;
		}

		public static function getStatusOptions(array $aParams = [])
		{
			$sPrefix = strtoupper(static::getResourceClass()) . '_STATUS:';
			$iMin = (empty($aParams['min']) ? 0 : $aParams['min']);
			$iMax = (empty($aParams['max']) ? 10 : $aParams['max']);

			if(!empty($aParams['status_code']))
			{
				$sPrefix = strtoupper($aParams['status_code']) . ':';
			}

			if($iMax < $iMin) // Flip Min/Max
			{
				[$iMin, $iMax] = [$iMax, $iMin];
			}

			$aOptions = [];

			if(!empty($aParams['values']) && is_array($aParams['values']))
			{
				foreach($aParams['values'] as $i)
				{
					$sCode = $sPrefix . strval($i);
					$sLabel = t($sCode);

					if($sCode != $sLabel)
					{
						$aOptions[] = ['label' => $sLabel, 'value' => $i];
					}
				}
			}
			else
			{
				while($iMin < $iMax)
				{
					$sCode = $sPrefix . $iMin;
					$sLabel = t($sCode);

					if($sCode != $sLabel)
					{
						$aOptions[] = ['label' => $sLabel, 'value' => $iMin];
					}

					$iMin++;
				}
			}

			if(empty($aOptions))
			{
				$aOptions[] = ['label' => t($sPrefix . '0'), 'value' => 0];
				$aOptions[] = ['label' => t($sPrefix . '1'), 'value' => 1];
			}

			$aOptions = clsArray::toOptions($aOptions, $aParams);

			return $aOptions;
		}

		public function getStatusValue(array $aParams = [])
		{
			$iStatus = $this->s('status');

			if(is_numeric($iStatus))
			{
				if($aOptions = static::getStatusOptions($aParams))
				{
					if(clsOptions::getOptionByValue($aOptions, $iStatus))
					{
						return $iStatus;
					}
				}
			}

			return null;
		}

		public function getTitle(array $aParams = [])
		{
			return $this->v('title');
		}

		public static function getTranslationTable(bool $bValidate = true)
		{
			$sTranslationTable = static::$sResourceTable . '_translations';

			if(!$bValidate || clsDatabase::isTable($sTranslationTable))
			{
				return $sTranslationTable;
			}

			return null;
		}

		// Convert resource class/code/name/object/slug/title/type to "resourceclassname" (type)
		public static function getResourceType($xResource = null)
		{
			return static::getResourceSlug($xResource);
		}

		public static function getResourceValueColumn()
		{
			return static::$sResourceValueColumn;
		}

		public function getTypeLabel(array $aParams = [])
		{
			$sType = $this->s('type');

			if(is_strnum($sType))
			{
				if($aOptions = static::getTypeOptions($aParams))
				{
					return clsOptions::getLabelByValue($aOptions, $sType) ?? null;
				}
			}

			return null;
		}

		public function getTypeOption(array $aParams = [])
		{
			$sType = $this->s('type');

			if(is_strnum($sType))
			{
				if($aOptions = static::getTypeOptions($aParams))
				{
					return clsOptions::getOptionByValue($aOptions, $sType) ?? null;
				}
			}

			return null;
		}

		public function getTypeValue(array $aParams = [])
		{
			$sType = $this->s('type');

			if(is_strnum($sType))
			{
				if($aOptions = static::getTypeOptions($aParams))
				{
					if(clsOptions::getOptionByValue($aOptions, $sType))
					{
						return $sType;
					}
				}
			}

			return null;
		}

		public function getValue(array $aParams = [])
		{
			return $this->v(static::getResourceValueColumn() ?: 'record_id');
		}

		public function h(string $sKey, ?string $sLanguageCode = null)
		{
			$sValue = $this->v($sKey, null, $sLanguageCode);
			return clsString::escapeHtml($sValue ?? '');
		}

		public function hasBackup(string|int|true $iDate = true)
		{
			if($iDate && !is_numeric($iDate))
			{
				$iDate = TIMESTAMP_YMD;
			}

			$sql = "SELECT COUNT(`record_id`) AS `count` FROM `#_resource_backups` WHERE (`resource_class` = '" . clsDatabase::escapeSql(static::getResourceClass()) . "') AND (`resource_id` = '" . clsDatabase::escapeSql($this->getId()) . "')" . ($iDate ? " AND (`resource_date` = '" . clsDatabase::escapeSql($iDate) . "')" : "") . ";";
			return clsDatabase::getValue($sql);
		}

		public static function hasConfiguration()
		{
			return method_exists(static::getResourceClass(), '_setResourceConfigFields');
		}

		public static function hasTranslations(?bool $bCheckTable = null)
		{
			if($bCheckTable === false) // Check translation column
			{
				return clsDatabase::isColumn(static::getResourceTable(), 'record_translations');
			}
			elseif($bCheckTable === true) // Check translation table
			{
				return clsDatabase::isTable(static::getResourceTable() . '_translations');
			}

			// Check translation column and table
			return clsDatabase::isColumn(static::getResourceTable(), 'record_translations') || clsDatabase::isTable(static::getResourceTable() . '_translations');
		}

		public function h_br(string $sKey, ?string $sLanguageCode = null)
		{
			$sValue = $this->v($sKey, null, $sLanguageCode);
			return clsString::escapeHtmlBR($sValue ?? '');
		}

		public function i(string $sKey, $xDefault = null)
		{
			$sValue = $this->v($sKey);

			if(!is_null($sValue) && clsSyntax::isInt($sValue))
			{
				return clsString::toInt($sValue);
			}

			return $xDefault;
		}

		public function in(string $sKey, mixed $aValues, bool $bStrict = false)
		{
			if(!is_array($aValues))
			{
				$aValues = [$aValues];
			}

			if($bStrict)
			{
				return in_array($this->s($sKey), $aValues);
			}

			foreach($aValues as $k => $v)
			{
				if($this->is($k, $v, false))
				{
					return true;
				}
			}

			return false;
		}

		public static function insertData(array $aData, bool $bIgnoreErrors = true)
		{
			$aRecordData = [];
			$aTranslations = [];

			if($sResourceTable = static::getResourceTable())
			{
				if($aResourceColumns = clsDatabase::getColumns($sResourceTable))
				{
					$sTranslationTable = static::getTranslationTable();
					$aTranslationColumns = ($sTranslationTable ? clsDatabase::getColumns($sTranslationTable) : []);
					$aLanguageCodes = static::getResourceLanguages();

					foreach($aLanguageCodes as $sLanguageCode)
					{
						$aTranslations[$sLanguageCode] = ['record_id' => null, 'record_language' => $sLanguageCode]; // Set FK
					}

					if($bRecordSettings = in_array('record_settings', $aResourceColumns))
					{
						$aRecordData['record_settings'] = [];
					}

					if($bRecordTranslations = in_array('record_translations', $aResourceColumns))
					{
						$aRecordData['record_translations'] = [];
					}

					foreach($aData as $k => $v)
					{
						if(in_array($k, ['record_settings', 'record_translations']))
						{
							// Ignore
						}
						elseif(in_array($k, $aLanguageCodes)) // Translation
						{
							foreach($v as $k2 => $v2)
							{
								if(in_array($k2, $aTranslationColumns)) // Save in translation table
								{
									$aTranslations[$k][$k2] = $v2;

									// Key should be stored in translation table, not in column.
									if($bRecordTranslations && array_key_exists($k, $aRecordData['record_translations']) && array_key_exists($k2, $aRecordData['record_translations'][$k]))
									{
										unset($aRecordData['record_translations'][$k][$k2]); // Cleanup
									}
								}
								elseif($bRecordTranslations) // Save in translation column
								{
									if(empty($aRecordData['record_translations'][$k]))
									{
										$aRecordData['record_translations'][$k] = [];
									}

									$aRecordData['record_translations'][$k][$k2] = $v2;
								}
							}
						}
						elseif(in_array($k, $aResourceColumns)) // Column
						{
							$aRecordData[$k] = $v;
						}
						elseif($bRecordSettings) // Setting
						{
							$aRecordData['record_settings'][$k] = $v;
						}
					}

					if(in_array('record_created', $aResourceColumns) && !array_key_exists('record_created', $aData))
					{
						$aRecordData['record_created'] = TIMESTAMP_NOW;
					}

					if(in_array('record_updated', $aResourceColumns) && !array_key_exists('record_updated', $aData))
					{
						$aRecordData['record_updated'] = TIMESTAMP_NOW;
					}

					if(in_array('record_touched', $aResourceColumns) && !array_key_exists('record_touched', $aData))
					{
						$aRecordData['record_touched'] = TIMESTAMP_NOW;
					}

					if($iInsertId = clsDatabase::insertById($sResourceTable, null, $aRecordData, $bIgnoreErrors))
					{
						if($sTranslationTable)
						{
							foreach($aTranslations as $aTranslation)
							{
								$aTranslation['record_id'] = $iInsertId; // Set FK
								clsDatabase::insertById($sTranslationTable, null, $aTranslation, $bIgnoreErrors);
							}
						}

						return $iInsertId;
					}
				}
			}

			return false;
		}

		public static function insertResource(array $aData, bool $bIgnoreErrors = true)
		{
			if($iInsertId = static::insertData($aData, $bIgnoreErrors))
			{
				return static::getResourceById($iInsertId);
			}

			return null;
		}

		public function is(string $sKey, $xValue, bool $bStrict = false)
		{
			if($bStrict)
			{
				return ($this->s($sKey) === $xValue);
			}

			return ($this->s($sKey) == $xValue);
		}

		public static function isColumn(mixed $sColumnName)
		{
			if(is_string($sColumnName))
			{
				if(strpos($sColumnName, '.'))
				{
					$aColumnName = explode('.', $sColumnName, 2);

					if($aColumnName[0] == 't')
					{
						if($sTranslationTable = static::getTranslationTable())
						{
							if(clsDatabase::isColumn($sTranslationTable, $aColumnName[1]))
							{
								return 2;
							}
						}
					}
					elseif($aColumnName[0] == 'r')
					{
						if($sResourceTable = static::getResourceTable())
						{
							if(clsDatabase::isColumn($sResourceTable, $aColumnName[1]))
							{
								return 1;
							}
						}
					}
				}
				else
				{
					if($sTranslationTable = static::getTranslationTable())
					{
						if(clsDatabase::isColumn($sTranslationTable, $sColumnName))
						{
							return 2;
						}
					}

					if($sResourceTable = static::getResourceTable())
					{
						if(clsDatabase::isColumn($sResourceTable, $sColumnName))
						{
							return 1;
						}
					}
				}
			}

			return false;
		}

		// Is the record soft-deleted
		public function isDeleted()
		{
			return $this->isStatus([9]);
		}

		// Is the record disabled
		public function isDisabled()
		{
			return $this->isStatus([0]);
		}

		public function isEmpty(string $sKey)
		{
			return is_empty($this->v($sKey));
		}

		// Is the record enabled
		public function isEnabled()
		{
			return $this->isStatus([1, 2, 3, 4, 5, 6, 7, 8], true);
		}

		// Is the record hidden for item-list (opposite of isListed)
		public function isHidden()
		{
			return $this->isStatus([2]);
		}

		// Is the record locked for editing
		public function isListed(bool $bListHidden = false)
		{
			if($bListHidden)
			{
				return $this->isStatus([0, 1, 2, 3, 4, 5, 6, 7, 8]);
			}

			return $this->isStatus([0, 1, 3, 4, 5, 6, 7, 8]);
		}

		public function isLocked(array|int $iLockedStatus = 1)
		{
			$iRecordLocked = $this->i('record_locked', 0);

			if(is_array($iLockedStatus))
			{
				return in_array($iRecordLocked, $iLockedStatus);
			}

			return ($iRecordLocked == $iLockedStatus);
		}

		// Is the record specially marked
		public function isMarked()
		{
			return $this->isStatus([3, 4, 5, 6, 7, 8]);
		}

		public static function isResource(string $sResourceName)
		{
			if(in_array($sResourceName, static::getResourceClasses()))
			{
				if(class_exists($sResourceName, false))
				{
					return true;
				}
			}

			return true;
		}

		public function isStatus(mixed $aRecordStatuses, bool $bDefault = false)
		{
			if(is_numeric($aRecordStatuses))
			{
				$aRecordStatuses = [$aRecordStatuses];
			}

			if(is_array($aRecordStatuses) && array_key_exists('record_status', $this->aRecord))
			{
				return in_array($this->aRecord['record_status'], $aRecordStatuses);
			}

			return $bDefault;
		}

		public function isValue(string $sKey)
		{
			if(clsString::startsWith($sKey, 'r.'))
			{
				$sKey = substr($sKey, 2);

				if(array_key_exists($sKey, $this->aRecord) || array_key_exists($sKey, $this->aRecordSettings))
				{
					return 1;
				}
			}
			elseif(clsString::startsWith($sKey, 't.'))
			{
				$sKey = substr($sKey, 2);

				foreach($this->aRecordTranslations as $sLanguageCode => $aTranslation)
				{
					if(array_key_exists($sKey, $aTranslation))
					{
						return 2;
					}
				}
			}
			elseif(array_key_exists($sKey, $this->aRecord) || array_key_exists($sKey, $this->aRecordSettings))
			{
				return 1;
			}
			else
			{
				foreach($this->aRecordTranslations as $sLanguageCode => $aTranslation)
				{
					if(array_key_exists($sKey, $aTranslation))
					{
						return 2;
					}
				}
			}

			return false;
		}

		public function keywordsToHtml(array $aParams = [])
		{
			$sHtml = '';

			if($aKeywords = $this->a('record_keywords'))
			{
				foreach($aKeywords as $sKeyword)
				{
					$sUrl = (empty($aParams['url']) ? VIEW_URL . '/search?search[keyword]=' : $aParams['url']);

					if(strpos($sUrl, '{value}') === false)
					{
						$sUrl .= clsString::escapeUrl($sKeyword);
					}
					else
					{
						$sUrl = str_replace('{value}', clsString::escapeUrl($sKeyword), $sUrl);
					}

					$sHtml .= ($sHtml ? ', ' : '') . '<a class="color-theme text-underline" href="' . clsString::escapeHtml($sUrl) . '">' . clsString::escapeHtml($sKeyword) . '</a>';
				}
			}

			return $sHtml;
		}

		protected static function _labelToSearchColumns(array|string $sLabelColumn)
		{
			$aSearchColumns = [];

			if(is_array($sLabelColumn))
			{
				$aLabelColumns = $sLabelColumn;
			}
			else
			{
				$aLabelColumns = [$sLabelColumn];
			}

			foreach($aLabelColumns as $sColumn)
			{
				if($iCheck = static::isColumn($sColumn))
				{
					if(strpos($sColumn, '.'))
					{
						$aSearchColumns[] = $sColumn;
					}
					else
					{
						$aSearchColumns[] = (is_two($iCheck) ? 't.' : 'r.') . $sColumn;
					}
				}
			}

			return $aSearchColumns;
		}

		protected static function _labelToQuerySelect(array|string $sLabelColumn)
		{
			if(is_array($sLabelColumn))
			{
				$aLabelColumns = $sLabelColumn;

				$sQuery = "";

				foreach($aLabelColumns as $sColumn)
				{
					$sQuery .= ($sQuery ? ", " : "");

					if($iCheck = static::isColumn($sColumn)) // 1: resource-column, 2: translation-column, 0: not found
					{
						if(strpos($sColumn, '.'))
						{
							$sQuery .= "`" . clsDatabase::escapeName($sColumn) . "`";
						}
						else
						{
							$sQuery .= "`" . clsDatabase::escapeName((is_two($iCheck) ? 't.' : 'r.') . $sColumn) . "`";
						}
					}
					else
					{
						$sQuery .= "'" . clsDatabase::escapeSql($sColumn) . "'";
					}
				}

				return "CONCAT(" . $sQuery . ")";
			}

			return "`" . clsDatabase::escapeName($sLabelColumn) . "`";
		}

		protected static function _labelToQuerySort(array|string $sLabelColumn)
		{
			$sQuerySort = "";

			if(is_array($sLabelColumn))
			{
				$aLabelColumns = $sLabelColumn;
			}
			else
			{
				$aLabelColumns = [$sLabelColumn];
			}

			foreach($aLabelColumns as $sColumn)
			{
				if($iCheck = static::isColumn($sColumn))
				{
					if(strpos($sColumn, '.'))
					{
						$sQuerySort .= ($sQuerySort ? ", " : "") . "`" . clsDatabase::escapeName($sColumn) . "` ASC";
					}
					else
					{
						$sQuerySort .= ($sQuerySort ? ", " : "") . "`" . clsDatabase::escapeName((is_two($iCheck) ? 't.' : 'r.') . $sColumn) . "` ASC";
					}
				}
			}

			return $sQuerySort;
		}

		// Load form to add a new resource
		public static function loadResourceAdd(?object $oResource = null, array $aParams = [])
		{
			$aSettings = [
				'buttons-class' => 'panel-buttons',
				'languages' => static::getResourceLanguages(),
				'name' => 'resource-add',
			];

			$oResourceForm = new clsResourceForm(array_merge($aSettings, $aParams), $oResource?->getRecordData());

			if(method_exists(static::getResourceClass(), '_setResourceAddFields'))
			{
				static::_setResourceAddFields($oResourceForm, $oResource, $aParams, false);
			}
			elseif(method_exists(static::getResourceClass(), '_setResourceFields'))
			{
				static::_setResourceFields($oResourceForm, $oResource, $aParams, false);
			}

			return $oResourceForm;
		}

		// Load form to add a new resource
		public static function loadResourceConfig(array $aParams = [])
		{
			if(!clsDatabase::isTable('#_modules'))
			{
				clsDebug::quit('Table #_modules is required to save configuration.', __FILE__, __LINE__);
			}

			$aSettings = [
				'buttons-class' => 'panel-buttons',
				'languages' => static::getResourceLanguages(),
				'name' => 'resource-config',
			];

			$aFormData = [];

			$sql = "SELECT * FROM `#_modules` WHERE (`resource` = '" . static::getResourceClass() . "') LIMIT 1;";
			if($aModule = clsDatabase::getRecord($sql))
			{
				if(!empty($aModule['data']))
				{
					$aFormData = clsString::toArray($aModule['data']);
				}
			}

			$oResourceForm = new clsResourceForm(array_merge($aSettings, $aParams), $aFormData);

			if(method_exists(static::getResourceClass(), '_setResourceConfigFields'))
			{
				static::_setResourceConfigFields($oResourceForm, $aParams);
			}
			else
			{
				$oResourceForm->addHtml('<i>No configuration available for this resource.</i>');
			}

			return $oResourceForm;
		}

		// Load form to copy a new resource
		public static function loadResourceCopy(?object $oResource = null, array $aParams = [])
		{
			$aSettings = [
				'buttons-class' => 'panel-buttons',
				'languages' => static::getResourceLanguages(),
				'name' => 'resource-copy',
			];

			$oResourceForm = new clsResourceForm(array_merge($aSettings, $aParams), $oResource?->getRecordData());

			if(method_exists(static::getResourceClass(), '_setResourceCopyFields'))
			{
				static::_setResourceCopyFields($oResourceForm, $oResource, $aParams);
			}
			elseif(method_exists(static::getResourceClass(), '_setResourceFields'))
			{
				static::_setResourceFields($oResourceForm, $oResource, $aParams, false);
			}

			return $oResourceForm;
		}

		// Load form to delete an existing resource
		public static function loadResourceDelete(?object $oResource = null, array $aParams = [])
		{
			return null; // No delete options/steps required
		}

		// Load form to edit an existing resource
		public static function loadResourceEdit(?object $oResource = null, array $aParams = [])
		{
			$aSettings = [
				'buttons-class' => 'panel-buttons',
				'languages' => static::getResourceLanguages(),
				'name' => 'resource-edit',
			];

			$oResourceForm = new clsResourceForm(array_merge($aSettings, $aParams), $oResource?->getRecordData());

			if(method_exists(static::getResourceClass(), '_setResourceEditFields'))
			{
				static::_setResourceEditFields($oResourceForm, $oResource, $aParams);
			}
			elseif(method_exists(static::getResourceClass(), '_setResourceFields'))
			{
				static::_setResourceFields($oResourceForm, $oResource, $aParams, true);
			}

			return $oResourceForm;
		}

		public static function loadResourceList(array $aParams = [])
		{
			$aParams = array_merge([
				'add' => false, // record-add link (true|false|url)
				'bulkactions' => [], // Available bulkactions [['label' => 'Bulkaction name', 'value' => 'BULKACTION_NAME', 'type' => null, 'callback' => 'oResource::callbackBulkaction']]
				'bulkaction_callback' => null, // Universal callback
				'checkboxes' => true, // Allow bulkactions for multiple records
				'class' => '', // html classes for list
				'columns' => [], // The columns you want to display
				'content_language' => clsLanguage::getCode(),
				'description' => null,
				'filters' => [], // Record filters that are always active for this list
				'height' => 475, // Max height of the list body
				'legenda' => null,
				'limit' => 50,
				'offset' => 0,
				'radioboxes' => false, // Allow bulkactions for a single record
				'resource' => get_called_class(),
				'search' => 'popup',
				'search_filters' => ["`record_status` IN ('0', '1')"], // Record filters that are set by the user in search/filter for this list
				'search_sort' => [], // Record sorting that was set by the user in search/filter for this list
				'sort' => [],
				'statusses' => clsDatabase::getStatusOptions([1, 2, 0, 9]),
				'system_language' => clsLanguage::getCode(),
				'tree' => false, // Display records as tree using record_parent and record_index to order the records
			], $aParams);

			if(empty($aParams['bulkaction_callback']) && is_callable(get_called_class() . '::saveResourceList'))
			{
				$aParams['bulkaction_callback'] = get_called_class() . '::saveResourceList';
			}

			return new clsResourceList($aParams);
		}

		public static function loadResourceView(?object $oResource = null, array $aParams = [])
		{
			return $oResource->toView($aParams);
		}

		// Fetch text with simple markup for: _italic_, *bold*, ~strikethrough~, `code`
		public function markup(string $sKey, array $aParams = [])
		{
			if($sHtml = $this->h($sKey, ($aParams['language'] ?? null)))
			{
				// Cursief _WORD_
				$sHtml = preg_replace('/_([^_\r\n]+?)_/', '<span class="text-italic">$1</span>', $sHtml);

				// Bold *WORD*
				$sHtml = preg_replace('/\*([^*\r\n]+?)\*/', '<span class="text-bold">$1</span>', $sHtml);

				// Strikethrough ~WORD~
				$sHtml = preg_replace('/~([^~\r\n]+?)~/', '<span class="text-strike">$1</span>', $sHtml);

				// Code `WORD`
				$sHtml = preg_replace('/`([^`\r\n]+?)`/', '<span class="text-code">$1</span>', $sHtml);

				// Fix new line
				$sHtml = trim($sHtml);

				if(strpos($sHtml, '<br>') === false)
				{
					$sHtml = str_replace([CRLF, LF, CR, '&NewLine;'], '<br>', $sHtml);
				}
			}

			return $sHtml;
		}

		public function mergeData(array $aData, bool $bUpdateData = true, bool $bIgnoreErrors = true)
		{
			if($sResourceTable = static::getResourceTable())
			{
				$aLanguageCodes = static::getResourceLanguages();

				if($aResourceColumns = clsDatabase::getColumns($sResourceTable))
				{
					foreach($aData as $k => $v)
					{
						if(in_array($k, $aLanguageCodes)) // Translation
						{
							if(empty($this->aRecordTranslations[$k]))
							{
								$this->aRecordTranslations[$k] = [];
							}

							$this->aRecordTranslations[$k] = array_merge($this->aRecordTranslations[$k], $v);
						}
						elseif(in_array($k, $aResourceColumns)) // Column
						{
							$this->aRecord[$k] = $v;
						}
						else // Setting
						{
							$this->aRecordSettings[$k] = $v;
						}
					}

					if($bUpdateData)
					{
						$this->saveData($bIgnoreErrors);
					}
				}
			}

			return true;
		}

		public static function getNextCode(?string $sCode, string $sColumn = 'record_code')
		{
			if(!empty($sCode) && strpos($sCode, '{'))
			{
				$aSearch = ['{Y}', '{YY}', '{YYYY}', '{M}', '{MM}', '{N}', '{NN}', '{NNN}', '{NNNN}', '{NNNNN}', '{NNNNNN}', '{NNNNNNN}', '{NNNNNNNN}'];
				$aReplace = [TIMESTAMP_Y, TIMESTAMP_YY, TIMESTAMP_YYYY, TIMESTAMP_M, TIMESTAMP_MM, '', '', '', '', '', '', '', ''];
				$sPrefix = str_replace($aSearch, $aReplace, $sCode);
				$sNext = '00000001';

				$sql = "SELECT `" . clsDatabase::escapeName($sColumn) . "` FROM `" . static::getResourceTable() . "` WHERE (`" . clsDatabase::escapeName($sColumn) . "` LIKE '" . clsString::escapeSql($sPrefix) . "%') AND (`record_status` < '9') ORDER BY `" . clsDatabase::escapeName($sColumn) . "` DESC LIMIT 1;";
				clsUser::query($sql, __FILE__, __LINE__);
				if($sValue = clsDatabase::getValue($sql))
				{
					$sNext = '0000000' . intval(substr($sValue, strlen($sPrefix))) + 1;
				}

				$aSearch = ['{Y}', '{YY}', '{YYYY}', '{M}', '{MM}', '{N}', '{NN}', '{NNN}', '{NNNN}', '{NNNNN}', '{NNNNNN}', '{NNNNNNN}', '{NNNNNNNN}'];
				$aReplace = [TIMESTAMP_Y, TIMESTAMP_YY, TIMESTAMP_YYYY, TIMESTAMP_M, TIMESTAMP_MM, substr($sNext, -1), substr($sNext, -2), substr($sNext, -3), substr($sNext, -4), substr($sNext, -5), substr($sNext, -6), substr($sNext, -7), substr($sNext, -8)];
				return str_replace($aSearch, $aReplace, $sCode);
			}

			return $sCode;
		}

		// Get selected $aOption
		public function o(string $sKey, $xDefault = null)
		{
			return $this->getOption($sKey) ?? $xDefault;
		}

		// Get the label for the selected option
		public function ol(string $sKey, array $aParams = [])
		{
			return $this->getOptionLabel($sKey, $aParams);
		}

		// At least 1 of the values is a match
		public function or($sKey, $aValues)
		{
			if($a = $this->a($sKey))
			{
				foreach($aValues as $v)
				{
					if(in_array($v, $a))
					{
						return true;
					}
				}
			}

			return false;
		}

		// Get selected $aOption
		public function ov(string $sKey, array $aParams = [])
		{
			return $this->getOptionValue($sKey, $aParams);
		}

		/*
			Fetch value from ancestor
		*/
		public function p(string $sKey, $xDefault = null, bool $bArrayMerge = false)
		{
			$xValue = null;

			if($bArrayMerge)
			{
				$aValues = $this->a($sKey);
				$aValues = array_filter($aValues, 'not_empty'); // Remove empty values

				$oParent = $this;

				while($oParent = $oParent->getRecordParent())
				{
					if($aParentValues = $oParent->a($sKey))
					{
						$aParentValues = array_filter($aParentValues, 'not_empty'); // Remove empty values
						$aValues = array_merge($aValues, $aParentValues);
					}
				}

				return $aValues;
			}
			else
			{
				$xValue = $this->v($sKey, null);

				if(is_null($xValue))
				{
					$oParent = $this;

					while($oParent = $oParent->getRecordParent())
					{
						$v = $oParent->v($sKey, null);

						if(!is_null($v))
						{
							$xValue = $v;
							break;
						}
					}
				}

				if(clsSyntax::isJson($xValue))
				{
					return clsJson::toArray($xValue);
				}
			}

			return ($xValue ?? $xDefault);
		}

		public function pa(string $sKey, $xDefault = [])
		{
			$oResource = $this;

			while($oResource)
			{
				$v = $oResource->v($sKey, null);

				if(is_empty($v))
				{
					$oResource = $oResource->getRecordParent();
				}
				else
				{
					return $oResource->a($sKey, $xDefault);
				}
			}

			return $xDefault;
		}
		
		public function pd(string $sKey, string|false $sFormat = false, $xDefault = null)
		{
			$oResource = $this;

			while($oResource)
			{
				$v = $oResource->v($sKey, null);

				if(is_empty($v))
				{
					$oResource = $oResource->getRecordParent();
				}
				else
				{
					return $oResource->d($sKey, $sFormat, $xDefault);
				}
			}

			return $xDefault;
		}

		// Retrieve setting as a floating decimal number
		public function pf(string $sKey, int|false $iDecimals = false, $xDefault = null)
		{
			$oResource = $this;

			while($oResource)
			{
				$v = $oResource->v($sKey, null);

				if(is_empty($v))
				{
					$oResource = $oResource->getRecordParent();
				}
				else
				{
					return $oResource->f($sKey, $iDecimals, $xDefault);
				}
			}

			return $xDefault;
		}
		
		public function ph(string $sKey, ?string $sLanguageCode = null)
		{
			$oResource = $this;

			while($oResource)
			{
				$v = $oResource->v($sKey, null, $sLanguageCode);

				if(is_empty($v))
				{
					$oResource = $oResource->getRecordParent();
				}
				else
				{
					return $oResource->h($sKey, $iDecimals);
				}
			}

			return '';
		}

		public function pi(string $sKey, $xDefault = null)
		{
			$oResource = $this;

			while($oResource)
			{
				$v = $oResource->v($sKey, null);

				if(is_empty($v))
				{
					$oResource = $oResource->getRecordParent();
				}
				else
				{
					return $oResource->i($sKey, $xDefault);
				}
			}

			return $xDefault;
		}

		public function po(string $sKey, $xDefault = null)
		{
			$oResource = $this;

			while($oResource)
			{
				$v = $oResource->v($sKey, null);

				if(is_empty($v))
				{
					$oResource = $oResource->getRecordParent();
				}
				else
				{
					return $oResource->o($sKey, $xDefault);
				}
			}

			return $xDefault;
		}

		// Get setting
		public function ps(string $sKey, $xDefault = null)
		{
			$oResource = $this;

			while($oResource)
			{
				$v = $oResource->v($sKey, null);

				if(is_empty($v))
				{
					$oResource = $oResource->getRecordParent();
				}
				else
				{
					return $oResource->s($sKey, $xDefault);
				}
			}

			return $xDefault;
		}

		// Get translation
		public function pt(string $sKey, ?string $sLanguageCode = null)
		{
			$oResource = $this;

			while($oResource)
			{
				$v = $oResource->v($sKey, null, $sLanguageCode);

				if(is_empty($v))
				{
					$oResource = $oResource->getRecordParent();
				}
				else
				{
					return $v;
				}
			}

			return '';
		}

		public function pv(string $sKey, $xDefault = null, ?string $sLanguageCode = null)
		{
			$oResource = $this;

			while($oResource)
			{
				$v = $oResource->v($sKey, null, $sLanguageCode);

				if(is_empty($v))
				{
					$oResource = $oResource->getRecordParent();
				}
				else
				{
					return $v;
				}
			}

			return $xDefault;
		}
		
		public function reloadData()
		{
			if($this->aRecord = clsDatabase::selectById(static::getResourceTable(), $this->getId()))
			{
				$this->aRecordSettings = [];
				$this->aRecordTranslations = [];

				if(array_key_exists('record_settings', $this->aRecord))
				{
					$this->aRecordSettings = clsJson::toArray($this->aRecord['record_settings']);
				}

				if(array_key_exists('record_translations', $this->aRecord))
				{
					$this->aRecordTranslations = clsJson::toArray($this->aRecord['record_translations']);
				}

				if($sTranslationTable = static::getTranslationTable())
				{
					$sql = "SELECT * FROM `" . clsDatabase::escapeName($sTranslationTable) . "` AS `t` WHERE (`t`.`record_id` = '" . $this->getId() . "') ORDER BY `t`.`record_language` ASC;";
					if($aTranslations = clsDatabase::getKeyRecords($sql, 'record_language'))
					{
						foreach($aTranslations as $sLanguageCode => $aTranslation)
						{
							if(empty($this->aRecordTranslations[$sLanguageCode]))
							{
								$this->aRecordTranslations[$sLanguageCode] = [];
							}

							$this->aRecordTranslations[$sLanguageCode] = array_merge($this->aRecordTranslations[$sLanguageCode], $aTranslation);
						}
					}
				}
			}
		}

		// Get setting
		public function s(string $sKey, $xDefault = null)
		{
			if(is_array($this->aRecord) && array_key_exists($sKey, $this->aRecord) && !is_null($this->aRecord[$sKey]))
			{
				return $this->aRecord[$sKey];
			}
			elseif(is_array($this->aRecordSettings) && array_key_exists($sKey, $this->aRecordSettings) && !is_null($this->aRecordSettings[$sKey]))
			{
				return $this->aRecordSettings[$sKey];
			}
			elseif(strpos($sKey, '.'))
			{
				$k = explode('.', $sKey);

				if($a = $this->a(array_shift($k)))
				{
					$v = clsArray::getValue($a, $k);

					if(!is_null($v))
					{
						return $v;
					}
				}
			}

			return $xDefault;
		}

		public function saveData(bool $bIgnoreErrors = true)
		{
			if($sResourceTable = static::getResourceTable())
			{
				if($aResourceColumns = clsDatabase::getColumns($sResourceTable))
				{
					$aRecordData = $this->aRecord;

					if($bRecordSettings = in_array('record_settings', $aResourceColumns))
					{
						$aRecordData['record_settings'] = $this->aRecordSettings;
					}


						
					// Seperate translations from other data
					$sTranslationTable = static::getTranslationTable();
					$aTranslationColumns = ($sTranslationTable ? clsDatabase::getColumns($sTranslationTable) : []);
					$aLanguageCodes = static::getResourceLanguages();
					$aTranslations = [];
					
					if($bRecordTranslations = in_array('record_translations', $aResourceColumns))
					{
						$aRecordData['record_translations'] = $this->aRecordTranslations;
					}

					if($sTranslationTable)
					{
						// Reload all translations (Lookup record_id to store them properly)
						foreach($aLanguageCodes as $sLanguageCode)
						{
							$sql = "SELECT * FROM `" . clsDatabase::escapeName($sTranslationTable) . "` AS `t` WHERE (`t`.`record_id` = '" . $this->getId() . "') AND (`t`.`record_language` = '" . clsDatabase::escapeSql($sLanguageCode) . "') LIMIT 1;";
							if($aTranslation = clsDatabase::getRecord($sql))
							{
								$aTranslations[$sLanguageCode] = $aTranslation;
							}
							else
							{
								$aTranslations[$sLanguageCode] = ['record_id' => null, 'record_language' => $sLanguageCode]; // Set FK
							}
						}

						// Save translations
						foreach($this->aRecordTranslations as $sLanguageCode => $aTranslation)
						{
							foreach($aTranslation as $k => $v)
							{
								if(in_array($k, $aTranslationColumns))
								{
									$aTranslations[$sLanguageCode][$k] = $v;

									if($bRecordTranslations && !empty($aRecordData['record_translations'][$sLanguageCode]) && array_key_exists($k, $aRecordData['record_translations'][$sLanguageCode]))
									{
										unset($aRecordData['record_translations'][$sLanguageCode][$k]); // Cleanup
									}
								}
							}
						}
					}

// echo __FILE__ . ':' . __LINE__ . BRLF;
// echo clsArray::toTable($aRecordData);

					$bResult = clsDatabase::updateById($sResourceTable, $this->getId(), $aRecordData, $bIgnoreErrors);


					if($sTranslationTable)
					{
						foreach($aTranslations as $sLanguageCode => $aTranslation)
						{
							if(empty($aTranslation['record_id']))
							{
								$aTranslation['record_id'] = $this->getId();

								if(clsDatabase::insertById($sTranslationTable, null, $aTranslation, $bIgnoreErrors))
								{
									$bResult = true;
								}
							}
							else
							{
								$sql = "UPDATE `" . clsDatabase::escapeName($sTranslationTable) . "` SET " . clsDatabase::getQueryValues($aTranslation) . " WHERE (`record_id` = '" . $this->getId() . "') AND (`record_language` = '" . clsString::escapeSql($sLanguageCode) . "') LIMIT 1;";
								if(clsDatabase::update($sql, $bIgnoreErrors))
								{
									$bResult = true;
								}
							}
						}
					}

					return $bResult;
				}
			}

			return false;
		}

		// Default callback for creating new resources
		public static function saveResourceAdd(?clsResourceForm $oResourceForm = null, ?object $oResource = null, array $aParams = [])
		{
			$aRecordData = $oResourceForm->getQueryValues();

			if(!empty($aParams['data']) && is_array($aParams['data']))
			{
				$aRecordData = array_merge($aRecordData, $aParams['data']);
			}

			if($iInsertId = static::insertData($aRecordData, !DEBUG_MODE))
			{
				if($oInsert = static::getResourceById($iInsertId))
				{
					if(method_exists(static::getResourceClass(), '_saveResourceAdd'))
					{
						static::_saveResourceAdd($oResourceForm, $oInsert, $aParams);
					}

					$oInsert->cleanupData('add');
					$oInsert->updateSearch($aParams['keywords'] ?? []);
					return $oInsert;
				}
			}

			return null;
		}

		// Default callback for updating existing resources
		public static function saveResourceConfig(?clsResourceForm $oResourceForm = null, array $aParams = [])
		{
			$sql = "SELECT * FROM `#_modules` WHERE (`resource` = '" . clsString::escapeHtml(static::getResourceClass()) . "') LIMIT 1;";
			$aModuleData = $oResourceForm->getQueryValues();

			if(!empty($aParams['data']) && is_array($aParams['data']))
			{
				$aModuleData = array_merge($aModuleData, $aParams['data']);
			}

			if($aModule = clsDatabase::getRecord($sql))
			{
				$aModule['data'] = clsString::toArray($aModule['data']);
				$aModuleData = array_merge($aModule['data'], $aModuleData);

				$aRecordData = [
					'record_updated' => TIMESTAMP_NOW,
					'data' => $aModuleData,
				];

				clsDatabase::updateById('#_modules', $aModule['record_id'], $aRecordData);
			}
			else
			{
				$aRecordData = [
					'record_created' => TIMESTAMP_NOW,
					'record_updated' => TIMESTAMP_NOW,
					'resource' => static::getResourceClass(),
					'data' => $aModuleData,
				];

				clsDatabase::insertById('#_modules', null, $aRecordData);
			}

			if(method_exists(static::getResourceClass(), '_saveResourceConfig'))
			{
				static::_saveResourceConfig($oResourceForm, clsDatabase::getRecord($sql), $aParams);
			}

			return true;
		}

		// Default callback for creating new resources
		public static function saveResourceCopy(?clsResourceForm $oResourceForm = null, ?object $oResource = null, array $aParams = [])
		{
			$aRecordData = $oResourceForm->getQueryValues();

			if(!empty($aParams['data']) && is_array($aParams['data']))
			{
				$aRecordData = array_merge($aRecordData, $aParams['data']);
			}
			else
			{
				$aParams['data'] = [];
			}

			if($aRecordData = array_merge($oResource->getRecordData(), $aRecordData))
			{
				if(array_key_exists('record_created', $aRecordData) && !array_key_exists('record_created', $aParams['data']))
				{
					$aRecordData['record_created'] = TIMESTAMP_NOW;
				}

				if(array_key_exists('record_updated', $aRecordData) && !array_key_exists('record_updated', $aParams['data']))
				{
					$aRecordData['record_updated'] = TIMESTAMP_NOW;
				}

				if(array_key_exists('record_id', $aRecordData) && !array_key_exists('record_id', $aParams['data']))
				{
					unset($aRecordData['record_id']);
				}

				if($oInsert = static::insertResource($aRecordData, !DEBUG_MODE))
				{
					if(method_exists(static::getResourceClass(), '_saveResourceCopy'))
					{
						static::_saveResourceCopy($oResourceForm, $oInsert, $aParams);
					}

					$oInsert->cleanupData('copy');
					$oInsert->updateSearch($aParams['keywords'] ?? []);
					return $oInsert;
				}
			}

			return null;
		}

		// Default callback for deleting existing resources
		public static function saveResourceDelete(?clsResourceForm $oResourceForm = null, ?object $oResource = null, array $aParams = [])
		{
			$bHardDelete = false;

			if($oResource && ($oResource->s('record_status') < 9))
			{
				$oResource->deleteData($bHardDelete);

				if(method_exists(static::getResourceClass(), '_saveResourceDelete'))
				{
					static::_saveResourceDelete($oResourceForm, $oResource, $aParams);
				}

				return true;
			}

			return false;
		}

		// Default callback for updating existing resources
		public static function saveResourceEdit(?clsResourceForm $oResourceForm = null, object|string|int|float|null $oResource = null, array $aParams = [])
		{
			$aRecordData = $oResourceForm->getQueryValues();

			if(!empty($aParams['data']) && is_array($aParams['data']))
			{
				$aRecordData = array_merge($aRecordData, $aParams['data']);
			}

			if($oResource)
			{
				if(is_object($oResource))
				{
					$bUpdate = $oResource->mergeData($aRecordData, true, !DEBUG_MODE);
				}
				elseif(is_numeric($oResource))
				{
					if($oResource = static::getResourceById($oResource))
					{
						$bUpdate = $oResource->mergeData($aRecordData, true, !DEBUG_MODE);
					}
				}

				if(method_exists(static::getResourceClass(), '_saveResourceEdit'))
				{
					static::_saveResourceEdit($oResourceForm, $oResource, $aParams);
				}

				$oResource->cleanupData('edit');
				$oResource->updateSearch($aParams['keywords'] ?? []);

				if($bUpdate)
				{
					return $oResource;
				}
			}

			return null;
		}

		// Default callback for bulkactions
		public static function saveResourceList(string $sBulkactionName, array $aRecordIds = [], ?string $sValue = null)
		{
			return false;
		}

		// Standard buttons for a resource form
		/*
			$bEdit
				0/false: Save/Cancel
				1/true: Save/Update/Delete/Cancel
				2: Copy/Cancel
				3: Continue/Cancel
		*/
		protected static function _setResourceButtons(clsResourceForm $oResourceForm, ?object $oResource = null, array $aParams = [], mixed $aButtons = true)
		{
			$sSaveUrl = VIEW_URL . '/resource/list?core[resource]=' . static::getResourceClass();
			$sCancelUrl = VIEW_URL . '/resource/list?core[resource]=' . static::getResourceClass();
			$sDeleteUrl = VIEW_URL . '/resource/delete?core[resource]=' . static::getResourceClass() . '&resource[id]=' . ($oResource?->getId() ?: 0);
			$sViewUrl = VIEW_URL . '/resource/view?core[resource]=' . static::getResourceClass() . '&resource[id]=' . ($oResource?->getId() ?: 0);

			if($sUrl = $aParams['save_url'] ?? $oResourceForm->get('save_url') ?? $oResourceForm->get('redirect_url'))
			{
				$sSaveUrl = $sUrl;
			}

			if($sUrl = $aParams['cancel_url'] ?? $oResourceForm->get('cancel_url') ?? $oResourceForm->get('redirect_url'))
			{
				$sCancelUrl = $sUrl;
			}

			if($sUrl = $aParams['view_url'] ?? $oResourceForm->get('view_url'))
			{
				$sDeleteUrl = $sUrl;
			}

			if($sUrl = $aParams['delete_url'] ?? $oResourceForm->get('delete_url'))
			{
				$sViewUrl = $sUrl;
			}

			if((strpos($sDeleteUrl, '&core[redirect]=') === false) && (strpos($sDeleteUrl, '?core[redirect]=') === false))
			{
				if($sUrl = $aParams['redirect_url'] ?? $oResourceForm->get('redirect_url'))
				{
					$sDeleteUrl = clsUrl::setParam($sDeleteUrl, 'core[redirect]', $sUrl);
				}
				else
				{
					$sDeleteUrl = clsUrl::addRedirect($sDeleteUrl, $oResourceForm->getName());
				}
			}



			if(is_bool($aButtons))
			{
				$aButtons = ($aButtons ? ['SAVE', 'UPDATE', 'COPY', 'DELETE', 'CANCEL'] : ['SAVE', 'CONTINUE', 'CANCEL']);
			}
			elseif(is_string($aButtons))
			{
				$aButtons = clsString::toArray(strtoupper($aButtons));
			}
			elseif(!is_array($aButtons))
			{
				$aButtons = [];
			}
			else
			{
				$aButtons = explode('|', strtoupper(implode('|', $aButtons)));
			}

			if($oResourceForm->isDisabled())
			{
				// Do not add any buttons
			}
			elseif($aButtons)
			{
				if(in_array('SAVE', $aButtons))
				{
					if(static::allowResourceAdd($oResource))
					{
						$oResourceForm->addButton([
							'class' => 'web-button background-theme',
							'label' => t('Save'),
							'name' => 'button_save',
							'type' => 'submit',
						]);
					}
				}

				if(in_array('CONTINUE', $aButtons))
				{
					$oResourceForm->addButton([
						'class' => 'web-button background-theme',
						'label' => t('Continue'),
						'name' => 'button_continue',
						'type' => 'submit',
					]);
				}

				if(in_array('NEXT', $aButtons))
				{
					$oResourceForm->addButton([
						'class' => 'web-button background-theme',
						'label' => t('Next'),
						'name' => 'button_next',
						'type' => 'submit',
					]);
				}

				if(in_array('UPDATE', $aButtons))
				{
					if(static::allowResourceEdit($oResource))
					{
						$oResourceForm->addButton([
							'class' => 'web-button background-theme',
							'label' => t('Update'),
							'name' => 'button_update',
							'type' => 'submit',
						]);
					}
				}

				if(in_array('COPY', $aButtons))
				{
					if(static::allowResourceCopy($oResource))
					{
						$oResourceForm->addButton([
							'class' => 'web-button background-orange',
							'label' => t('Copy'),
							'name' => 'button_copy',
							'type' => 'submit',
							'onclick' => 'javascript: return confirm(\'' . t('Are you sure you want to copy this resource?') . '\');',
						]);
					}
				}

				if(in_array('DELETE', $aButtons))
				{
					if(static::allowResourceDelete($oResource))
					{
						$oResourceForm->addButton([
							'class' => 'web-button background-red',
							'label' => t('Delete'),
							'name' => 'button_delete',
							'type' => 'button',
							'onclick' => 'javascript: if(confirm(\'' . t('Are you sure you want to delete this resource?') . '\')) { JS_WEBSITE.redirect(\'' . clsString::escapeJavascript($sDeleteUrl) . '\'); }',
						]);
					}
				}

				if(in_array('CANCEL', $aButtons))
				{
					$oResourceForm->addButton([
						'class' => 'web-button',
						'label' => t('Cancel'),
						'name' => 'button_cancel',
						'type' => 'button',
						'onclick' => 'javascript: JS_WEBSITE.redirect(\'' . clsString::escapeJavascript($sCancelUrl) . '\');',
					]);
				}

				if(in_array('VIEW', $aButtons))
				{
					$oResourceForm->addButton([
						'class' => 'web-button background-blue',
						'label' => t('View'),
						'name' => 'button_view',
						'type' => 'button',
						'onclick' => 'javascript: JS_WEBSITE.redirect(\'' . clsString::escapeJavascript($sViewUrl) . '\');',
					]);
				}
			}
		}

		protected static function _setResourceConfigButtons(clsResourceForm $oResourceForm, array $aParams = [], array|true $aButtons = true)
		{
			if($aButtons === true)
			{
				$aButtons = ['SAVE', 'UPDATE', 'CANCEL'];
			}

			static::_setResourceButtons($oResourceForm, null, $aParams, $aButtons);
		}

		public static function setResourceLanguages(array $aLanguageCodes = ['en-us', 'nl-nl'])
		{
			static::$aResourceLanguages = [];

			foreach($aLanguageCodes as $sLanguageCode)
			{
				if(clsSyntax::isLanguageCode($sLanguageCode))
				{
					static::$aResourceLanguages[] = $sLanguageCode;
				}
			}

			if(empty(static::$aResourceLanguages))
			{
				clsDebug::quit('No resource languages found.', __FILE__, __LINE__);
			}
		}

		public function setValue(string $sKey, $xValue, bool $bSetRecordUpdated = true)
		{
			$aRecordData = [
				$sKey => $xValue,
			];

			if(!$bSetRecordUpdated)
			{
				// Preserve current timestamp
				$aRecordData['record_updated'] = $this->aRecord['record_updated'];
			}

			$this->mergeData($aRecordData, true, !DEBUG_MODE);
		}

		public static function sortByParentIndexLabel($a, $b)
		{
			if($aa = $a?->s('record_parent'))
			{
				$bb = ($b?->s('record_parent') ?: 0);

				if($aa != $bb)
				{
					return $aa - $bb;
				}
			}

			if($aa = $a?->s('record_index'))
			{
				$bb = ($b?->s('record_index') ?: 0);

				if($aa != $bb)
				{
					return $aa - $bb;
				}
			}

			if($aa = $a?->getLabel(['sort' => true]))
			{
				$bb = $b?->getLabel(['sort' => true]);

				if($aa != $bb)
				{
					return strcasecmp($aa, $bb);
				}
			}

			return -1;
		}

		public static function sortByParentIndexName($a, $b)
		{
			if($aa = $a?->s('record_parent'))
			{
				$bb = ($b?->s('record_parent') ?: 0);

				if($aa != $bb)
				{
					return $aa - $bb;
				}
			}

			if($aa = $a?->s('record_index'))
			{
				$bb = ($b?->s('record_index') ?: 0);

				if($aa != $bb)
				{
					return $aa - $bb;
				}
			}

			if($aa = $a?->getName(['sort' => true]))
			{
				$bb = $b?->getName(['sort' => true]);

				if($aa != $bb)
				{
					return strcasecmp($aa, $bb);
				}
			}

			return -1;
		}

		public static function sortByParentIndexTitle($a, $b)
		{
			if($aa = $a?->s('record_parent'))
			{
				$bb = ($b?->s('record_parent') ?: 0);

				if($aa != $bb)
				{
					return $aa - $bb;
				}
			}

			if($aa = $a?->s('record_index'))
			{
				$bb = ($b?->s('record_index') ?: 0);

				if($aa != $bb)
				{
					return $aa - $bb;
				}
			}

			if($aa = $a?->getTitle(['sort' => true]))
			{
				$bb = $b?->getTitle(['sort' => true]);

				if($aa != $bb)
				{
					return strcasecmp($aa, $bb);
				}
			}

			return -1;
		}

		public static function sortByLabel($a, $b)
		{
			if($aa = $a?->getLabel(['sort' => true]))
			{
				if($bb = $b?->getLabel(['sort' => true]))
				{
					return strcasecmp($aa, $bb);
				}
			}

			return -1;
		}

		public static function sortByName($a, $b)
		{
			if($aa = $a?->getName(['sort' => true]))
			{
				if($bb = $b?->getName(['sort' => true]))
				{
					return strcasecmp($aa, $bb);
				}
			}

			return -1;
		}

		public static function sortByRecordCode($a, $b)
		{
			if($aa = $a?->getRecordCode())
			{
				if($bb = $b?->getRecordCode())
				{
					return strcasecmp($aa, $bb);
				}
			}

			return -1;
		}

		public static function sortByRecordId($a, $b)
		{
			if($aa = $a->getId())
			{
				if($bb = $b->getId())
				{
					return strcasecmp($aa, $bb);
				}
			}

			return -1;
		}

		public static function sortByRecordIndex($a, $b)
		{
			return ($a?->s('record_index', 0) - $b?->s('record_index', 0));
		}

		public static function sortByRecordKey($a, $b)
		{
			if($aa = $a?->getRecordKey())
			{
				if($bb = $b?->getRecordKey())
				{
					return strcasecmp($aa, $bb);
				}
			}

			return -1;
		}

		public static function sortByTitle($a, $b)
		{
			if($aa = $a?->getTitle(['sort' => true]))
			{
				if($bb = $b?->getTitle(['sort' => true]))
				{
					return strcasecmp($aa, $bb);
				}
			}

			return -1;
		}

		// Get translation
		public function t(string $sKey, ?string $sLanguageCode = null)
		{
			if(!is_string($sLanguageCode))
			{
				$sLanguageCode = clsUser::getContentLanguage(true);
			}

			if(is_array($this->aRecordTranslations))
			{
				if(array_key_exists($sLanguageCode, $this->aRecordTranslations))
				{
					if(array_key_exists($sKey, $this->aRecordTranslations[$sLanguageCode]))
					{
						if(is_string($this->aRecordTranslations[$sLanguageCode][$sKey]))
						{
							return $this->aRecordTranslations[$sLanguageCode][$sKey];
						}
						elseif(is_numeric($this->aRecordTranslations[$sLanguageCode][$sKey]))
						{
							return strval($this->aRecordTranslations[$sLanguageCode][$sKey]);
						}
					}
				}
			}

			return '';
		}

		public function time(string $sKey, string|false $sFormat = false, $xDefault = null)
		{
			if($sValue = $this->v($sKey))
			{
				if($sFormat)
				{
					$sValue = clsTime::format($sValue, $sFormat);
				}

				return $sValue;
			}

			return $xDefault;
		}

		public function toAttr(array $aParams = [])
		{
			$sName = (empty($aParams['name']) ? 'data-' . $this::getResourceName() : $aParams['name']); 
			$aRecordData = $this->getRecordData();

			if(!empty($aParams['data']) && is_array($aParams['data']))
			{
				$aRecordData = array_merge($aRecordData, $aParams['data']);
			}

			// Parse numbers
			$aRecordData = clsArray::parseNumbers($aRecordData);

			return ' ' . clsString::escapeHtml($sName) . '="' . clsString::escapeHtml(json_encode($aRecordData, JSON_UNESCAPED_UNICODE)) . '"';
		}

		public function toAttribute(array $aParams = [])
		{
			$aRecordData = $this->getRecordData();

			if(!empty($aParams['data']) && is_array($aParams['data']))
			{
				$aRecordData = array_merge($aRecordData, $aParams['data']);
			}

			// Parse numbers
			$aRecordData = clsArray::parseNumbers($aRecordData);

			return clsString::escapeHtml(json_encode($aRecordData, JSON_UNESCAPED_UNICODE));
		}

		public function toBlock(array $aParams = [])
		{
			$sResourceClass = static::getResourceClass();
			$sSnippetFile = clsFile::getAbsolutePath('/snippets/blocks/' . static::getResourceType() . '.php');

			if(is_file($sSnippetFile))
			{
				return clsFile::load($sSnippetFile, array_merge(['oResource' => $this, $sResourceClass => $this], $aParams));
			}

			clsDebug::quit('Unknown /snippet/blocks/' . static::getResourceType() . '.php', __FILE__, __LINE__);
		}

		public function toCard(array $aParams = [])
		{
			$sResourceClass = static::getResourceClass();
			$sSnippetFile = clsFile::getAbsolutePath('/snippets/cards/' . static::getResourceType() . '.php');

			if(is_file($sSnippetFile))
			{
				return clsFile::load($sSnippetFile, array_merge(['oResource' => $this, $sResourceClass => $this], $aParams));
			}

			clsDebug::quit('Unknown /snippet/cards/' . static::getResourceType() . '.php', __FILE__, __LINE__);
		}

		public function toContent(array $aParams = [])
		{
			$sResourceClass = static::getResourceClass();
			$sSnippetFile = clsFile::getAbsolutePath('/snippets/contents/' . static::getResourceType() . '.php');

			if(is_file($sSnippetFile))
			{
				return clsFile::load($sSnippetFile, array_merge(['oResource' => $this, $sResourceClass => $this], $aParams));
			}

			clsDebug::quit('Unknown /snippet/contents/' . static::getResourceType() . '.php', __FILE__, __LINE__);
		}

		public function toHtml(array $aParams = [])
		{
			$sResourceClass = static::getResourceClass();
			$sSnippetFile = clsFile::getAbsolutePath('/snippets/html/' . static::getResourceType() . '.php');

			if(is_file($sSnippetFile))
			{
				return clsFile::load($sSnippetFile, array_merge(['oResource' => $this, $sResourceClass => $this], $aParams));
			}

			clsDebug::quit('Unknown /snippet/html/' . static::getResourceType() . '.php', __FILE__, __LINE__);
		}

		public function toPage(array $aParams = [])
		{
			$sResourceClass = static::getResourceClass();
			$sSnippetFile = clsFile::getAbsolutePath('/snippets/pages/' . static::getResourceType() . '.php');

			if(is_file($sSnippetFile))
			{
				return clsFile::load($sSnippetFile, array_merge(['oResource' => $this, $sResourceClass => $this], $aParams));
			}

			clsDebug::quit('Unknown /snippet/pages/' . static::getResourceType() . '.php', __FILE__, __LINE__);
		}

		public function toRow(array $aParams = [])
		{
			$sResourceClass = static::getResourceClass();
			$sSnippetFile = clsFile::getAbsolutePath('/snippets/rows/' . static::getResourceType() . '.php');

			if(is_file($sSnippetFile))
			{
				return clsFile::load($sSnippetFile, array_merge(['oResource' => $this, $sResourceClass => $this], $aParams));
			}

			clsDebug::quit('Unknown /snippet/rows/' . static::getResourceType() . '.php', __FILE__, __LINE__);
		}

		public function toSearch(array $aParams = [])
		{
			$sResourceClass = static::getResourceClass();

			$sDefaultFile = clsFile::getAbsolutePath('/snippets/search/default.php');
			$sSnippetFile = clsFile::getAbsolutePath('/snippets/search/' . static::getResourceType() . '.php');

			if(is_file($sSnippetFile))
			{
				return clsFile::load($sSnippetFile, array_merge(['oResource' => $this, $sResourceClass => $this], $aParams));
			}
			elseif((DEBUG_MODE >= 5) && is_file($sDefaultFile))
			{
				return clsFile::load($sDefaultFile, array_merge(['oResource' => $this, $sResourceClass => $this], $aParams));
			}

			clsDebug::quit('Unknown /snippet/search/' . static::getResourceType() . '.php', __FILE__, __LINE__);
		}

		public function toSection(array $aParams = [])
		{
			$sResourceClass = static::getResourceClass();
			$sSnippetFile = clsFile::getAbsolutePath('/snippets/sections/' . static::getResourceType() . '.php');

			if(is_file($sSnippetFile))
			{
				return clsFile::load($sSnippetFile, array_merge(['oResource' => $this, $sResourceClass => $this], $aParams));
			}

			clsDebug::quit('Unknown /snippet/sections/' . static::getResourceType() . '.php', __FILE__, __LINE__);
		}

		public function toSlide(array $aParams = [])
		{
			$sResourceClass = static::getResourceClass();
			$sSnippetFile = clsFile::getAbsolutePath('/snippets/slides/' . static::getResourceType() . '.php');

			if(is_file($sSnippetFile))
			{
				return clsFile::load($sSnippetFile, array_merge(['oResource' => $this, $sResourceClass => $this], $aParams));
			}

			clsDebug::quit('Unknown /snippet/slides/' . static::getResourceType() . '.php', __FILE__, __LINE__);
		}

		public function toTable()
		{
			return clsArray::toTable($this->getRecordData(), true);
		}

		public function toTile(array $aParams = [])
		{
			$sResourceClass = static::getResourceClass();
			$sSnippetFile = clsFile::getAbsolutePath('/snippets/tiles/' . static::getResourceType() . '.php');

			if(is_file($sSnippetFile))
			{
				return clsFile::load($sSnippetFile, array_merge(['oResource' => $this, $sResourceClass => $this], $aParams));
			}

			clsDebug::quit('Unknown /snippet/tiles/' . static::getResourceType() . '.php', __FILE__, __LINE__);
		}

		public function toView(array $aParams = [])
		{
			$sResourceClass = static::getResourceClass();
			$sSnippetFile = clsFile::getAbsolutePath('/snippets/views/' . static::getResourceType() . '.php');

			if(is_file($sSnippetFile))
			{
				return clsFile::load($sSnippetFile, array_merge(['oResource' => $this, $sResourceClass => $this], $aParams));
			}

			clsDebug::quit('Unknown /snippet/views/' . static::getResourceType() . '.php', __FILE__, __LINE__);
		}

		public function updateData(array $aData, bool $bIgnoreErrors = true)
		{
			if($sResourceTable = static::getResourceTable())
			{
				if($aResourceColumns = clsDatabase::getColumns($sResourceTable))
				{
					if(in_array('record_updated', $aResourceColumns) && !array_key_exists('record_updated', $aData))
					{
						$aData['record_updated'] = TIMESTAMP_NOW;
					}

					if(in_array('record_touched', $aResourceColumns) && !array_key_exists('record_touched', $aData))
					{
						$aData['record_touched'] = TIMESTAMP_NOW;
					}
				}
			}

			return $this->mergeData($aData, true, $bIgnoreErrors);
		}

		public function updateSearch(array $aAdditionalKeywords = [], bool $bCreateColumn = false)
		{
			if($sResourceTable = static::getResourceTable())
			{
				if($aColumns = static::getResourceSearchColumns())
				{
					if($bCreateColumn && !static::isColumn('r.record_search'))
					{
						$sql = "ALTER TABLE `" . clsDatabase::escapeName($sResourceTable) . "` ADD COLUMN `record_search` MEDIUMTEXT DEFAULT NULL;";
						clsDatabase::execute($sql, true);
					}

					if($bCreateColumn || static::isColumn('r.record_search'))
					{
						$aKeywords = $this->_getResourceSearchKeywords($aColumns, $aAdditionalKeywords);
						return clsDatabase::updateById($sResourceTable, $this->getId(), ['record_search' => $aKeywords]);
					}
				}
			}

			return false;
		}

		public function v(string $sKey, $xDefault = null, ?string $sLanguageCode = null)
		{
			if($sTranslationTable = static::getTranslationTable())
			{
				if(!clsDatabase::isColumn(static::getResourceTable(), $sKey) && clsDatabase::isColumn($sTranslationTable, $sKey))
				{
					return $this->t($sKey, $sLanguageCode) ?? $xDefault;
				}
			}

			return $this->s($sKey, $xDefault);
		}

		public function wysiwyg(string $sKey, $xDefault = null, ?string $sLanguageCode = null)
		{
			if($sHtml = $this->v($sKey, null, $sLanguageCode))
			{
				return clsHtml::optimizeWYSIWYG($sHtml);
			}

			return $xDefault;
		}
	}
