<?php

	// $sql = "TRUNCATE TABLE `#_manual_classes`;";
	// clsDatabase::execute($sql);

	// $sql = "TRUNCATE TABLE `#_manual_functions`;";
	// clsDatabase::execute($sql);

	if(!clsDatabase::isTable('#_manual_classes'))
	{
		$sql = "CREATE TABLE IF NOT EXISTS `#_manual_classes` (
`record_id` int(11) NOT NULL AUTO_INCREMENT,
`record_created` int(11) DEFAULT NULL,
`record_updated` int(11) UNSIGNED DEFAULT NULL,
`construct` tinyint(1) UNSIGNED DEFAULT NULL,
`name` varchar(100) NOT NULL,
`file` varchar(100) DEFAULT NULL,
`description` text DEFAULT NULL,
PRIMARY KEY (`record_id`),
UNIQUE KEY `class` (`name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;";
		clsDatabase::execute($sql);
	}

	if(!clsDatabase::isTable('#_manual_functions'))
	{
		$sql = "CREATE TABLE IF NOT EXISTS `#_manual_functions` (
`record_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
`record_created` int(11) UNSIGNED DEFAULT NULL,
`record_updated` int(11) UNSIGNED DEFAULT NULL,
`class_id` int(11) UNSIGNED DEFAULT NULL,
`static` tinyint(1) UNSIGNED DEFAULT NULL,
`name` varchar(100) DEFAULT NULL,
`description` text DEFAULT NULL,
`params` varchar(255) DEFAULT NULL,
`param_description` text DEFAULT NULL,
`return` varchar(100) DEFAULT NULL,
`return_description` text DEFAULT NULL,
PRIMARY KEY (`record_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;";
		clsDatabase::execute($sql);
	}

	$sLibraryPath = CORE_PATH . '/php';
	$aFiles = clsFolder::getFiles($sLibraryPath, ['php'], false, false);

	// $aFiles = ['moderator.cls.php'];

	foreach($aFiles as $sFile)
	{
		if(in_array($sFile, ['bargraph.cls.php', 'bargraph3.cls.php', 'db.posgres.cls.php', 'index.php', 'xml.lib.php']))
		{
			continue;
		}

echo "<br>\r\nFILE: " . $sFile;

		$sFileData = clsFile::read($sLibraryPath . '/' . $sFile);
		$sFileData = clsString::trimLines($sFileData, true);

		while(strpos($sFileData, "\t\t") !== false)
		{
			$sFileData = str_replace("\t\t", "\t", $sFileData);
		}

		while(strpos($sFileData, "  ") !== false)
		{
			$sFileData = str_replace("  ", " ", $sFileData);
		}

		// Find class name (if any)
		$iOffset = strpos($sFileData, "\nclass ");
		$iConstructOffset = strpos($sFileData, "\npublic function __construct(");
		$bIsObject = (strpos($sFileData, "\npublic function ") || strpos($sFileData, "\nprotected function ") || strpos($sFileData, "\nprivate function "));

		if($iOffset)
		{
			$iOffset += 7;
			$iOffset2 = strpos($sFileData, "\n", $iOffset);

			if($iOffset2)
			{
				$sClassName = trim(substr($sFileData, $iOffset, $iOffset2 - $iOffset));

				if(strpos($sClassName, ' ') !== false)
				{
					$aClassName = explode(' ', $sClassName);
					$sClassName = $aClassName[0];
				}

				$sql = "SELECT `record_id` FROM `#_manual_classes` WHERE (`name` = '" . clsDatabase::escapeSql($sClassName) . "') AND (`file` = '" . clsDatabase::escapeSql($sFile) . "') LIMIT 1;";
				if($iClassId = clsDatabase::getValue($sql))
				{
					$aData = [
						'construct' => ($iConstructOffset ? 1 : 0),
						'record_updated' => TIMESTAMP_NOW,
					];

					$sql = "UPDATE `#_manual_classes` SET " . clsDatabase::getQueryValues($aData) . ";";
					clsDatabase::update($sql);
				}
				else
				{
					$aData = [
						'construct' => ($iConstructOffset ? 1 : 0),
						'file' => $sFile,
						'name' => $sClassName,
						'record_created' => TIMESTAMP_NOW,
						'record_updated' => TIMESTAMP_NOW,
					];

echo "<br>\r\nNEW CLASS: " . $sClassName;

					$sql = "INSERT INTO `#_manual_classes` SET " . clsDatabase::getQueryValues($aData) . ";";
					$iClassId = clsDatabase::insert($sql);
				}

				$iOffset = strpos($sFileData, "\npublic static function", $iOffset2);

				while($iOffset !== false)
				{
					$iOffset += 23;

					if($iOffset2 = strpos($sFileData, "\n", $iOffset))
					{
						$sFunctionCall = trim(substr($sFileData, $iOffset, $iOffset2 - $iOffset));

						$sFunctionName = substr($sFunctionCall, 0, strpos($sFunctionCall, '('));
						$sFunctionParams = substr($sFunctionCall, strpos($sFunctionCall, '(') + 1, strrpos($sFunctionCall, ')') - (strpos($sFunctionCall, '(') + 1));

						if(!clsString::isHidden($sFunctionName))
						{
							$sql = "SELECT `record_id` FROM `#_manual_functions` WHERE (`name` = '" . clsDatabase::escapeSql($sFunctionName) . "') AND (`class_id` = '" . clsDatabase::escapeSql($iClassId) . "') AND (`static` = '1') LIMIT 1;";
							if($iFunctionId = clsDatabase::getValue($sql))
							{
								// Function found
								$aData = [
									'class_id' => $iClassId,
									'params' => $sFunctionParams,
									'record_updated' => TIMESTAMP_NOW,
									'static' => 1,
								];

								$sql = "UPDATE `#_manual_functions` SET " . clsDatabase::getQueryValues($aData) . " WHERE (`record_id` = '" . $iFunctionId . "') LIMIT 1;";
								clsDatabase::update($sql);
							}
							else
							{
								$aData = [
									'class_id' => $iClassId,
									'name' => $sFunctionName,
									'params' => $sFunctionParams,
									'record_created' => TIMESTAMP_NOW,
									'record_updated' => TIMESTAMP_NOW,
									'static' => 1,
								];

echo "<br>\r\nNEW FUNCTION: " . $sFunctionName;

								$sql = "INSERT INTO `#_manual_functions` SET " . clsDatabase::getQueryValues($aData) . ";";
								$iFunctionId = clsDatabase::insert($sql);
							}
						}

						$iOffset = strpos($sFileData, "\npublic static function", $iOffset2);
					}
					else
					{
						$iOffset = false;
					}
				}

				if($bIsObject)
				{
					$iOffset = clsArray::min([strpos($sFileData, "\npublic function", ($iConstructOffset ? $iConstructOffset + 16 : 0)), strpos($sFileData, "\nprotected function", ($iConstructOffset ? $iConstructOffset + 16 : 0))]);

					while(!is_null($iOffset))
					{
						$iOffset = strpos($sFileData, ' function', $iOffset) + 9;

						if($iOffset2 = strpos($sFileData, "\n", $iOffset))
						{
							$sFunctionCall = trim(substr($sFileData, $iOffset, $iOffset2 - $iOffset));

							$sFunctionName = substr($sFunctionCall, 0, strpos($sFunctionCall, '('));
							$sFunctionParams = substr($sFunctionCall, strpos($sFunctionCall, '(') + 1, strrpos($sFunctionCall, ')') - (strpos($sFunctionCall, '(') + 1));

							if(!clsString::isHidden($sFunctionName))
							{
								$sql = "SELECT `record_id` FROM `#_manual_functions` WHERE (`name` = '" . clsDatabase::escapeSql($sFunctionName) . "') AND (`class_id` = '" . clsDatabase::escapeSql($iClassId) . "') AND (`static` = '0') LIMIT 1;";
								if($iFunctionId = clsDatabase::getValue($sql))
								{
									// Function found
									$aData = [
										'class_id' => $iClassId,
										'params' => $sFunctionParams,
										'record_updated' => TIMESTAMP_NOW,
										'static' => 0,
									];

									$sql = "UPDATE `#_manual_functions` SET " . clsDatabase::getQueryValues($aData) . " WHERE (`record_id` = '" . $iFunctionId . "') LIMIT 1;";
									clsDatabase::update($sql);
								}
								else
								{
									$aData = [
										'class_id' => $iClassId,
										'name' => $sFunctionName,
										'params' => $sFunctionParams,
										'record_created' => TIMESTAMP_NOW,
										'record_updated' => TIMESTAMP_NOW,
										'static' => 0,
									];

echo "<br>\r\nNEW FUNCTION: " . $sFunctionName;

									$sql = "INSERT INTO `#_manual_functions` SET " . clsDatabase::getQueryValues($aData) . ";";
									$iFunctionId = clsDatabase::insert($sql);
								}
							}

							$iOffset = clsArray::min([strpos($sFileData, "\npublic function", $iOffset2), strpos($sFileData, "\nprotected function", $iOffset2)]);
						}
						else
						{
							$iOffset = false;
						}
					}
				}
			}
			else
			{
echo "<br>\r\n";
echo __LINE__ . ': No class found in ' . $sFile;
			}
		}
		else
		{
			$iOffset = strpos($sFileData, "\nfunction");

			while($iOffset !== false)
			{
				$iOffset += 9;

				if($iOffset2 = strpos($sFileData, "\n", $iOffset))
				{
					$sFunctionCall = trim(substr($sFileData, $iOffset, $iOffset2 - $iOffset));

					$sFunctionName = substr($sFunctionCall, 0, strpos($sFunctionCall, '('));
					$sFunctionParams = substr($sFunctionCall, strpos($sFunctionCall, '(') + 1, strrpos($sFunctionCall, ')') - (strpos($sFunctionCall, '(') + 1));

					if(!clsString::isHidden($sFunctionName))
					{
						$sql = "SELECT `record_id` FROM `#_manual_functions` WHERE (`name` = '" . clsDatabase::escapeSql($sFunctionName) . "') AND (`class_id` IS NULL) LIMIT 1;";
						if($iFunctionId = clsDatabase::getValue($sql))
						{
							// Function found
							$aData = [
								'record_updated' => TIMESTAMP_NOW,
								'params' => $sFunctionParams,
							];

							$sql = "UPDATE `#_manual_functions` SET " . clsDatabase::getQueryValues($aData) . " WHERE (`record_id` = '" . $iFunctionId . "') LIMIT 1;";
							clsDatabase::update($sql);
						}
						else
						{
							$aData = [
								'record_created' => TIMESTAMP_NOW,
								'record_updated' => TIMESTAMP_NOW,
								'name' => $sFunctionName,
								'params' => $sFunctionParams,
							];

echo "<br>\r\nNEW FUNCTION: " . $sFunctionName;
							$sql = "INSERT INTO `#_manual_functions` SET " . clsDatabase::getQueryValues($aData) . ";";
							$iFunctionId = clsDatabase::insert($sql);
						}
					}

					$iOffset = strpos($sFileData, "\nfunction", $iOffset2);
				}
				else
				{
					$iOffset = false;
				}
			}
		}
	}


exit;
