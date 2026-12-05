<?php

	class clsFolder
	{
		public static function addSlash(string $sPath)
		{
			if(!in_array(substr($sPath, -1, 1), ['\\', '/', '']))
			{
				$sPath .= ((strpos($sPath, '/') === false) ? '\\' : '/'); // Add UNIX or WINDOWS slash
			}

			return $sPath;
		}

		// Remove files in a folder that are older then the specified date/time
		public static function clean(string $sFolderPath, int|false $iTimestamp = false, bool $bRemoveHiddenFiles = true)
		{
			$aFiles = self::getFiles($sFolderPath);

			if($iTimestamp === false)
			{
				$iTimestamp = time();
			}
			elseif($iTimestamp < 1000)
			{
				$iTimestamp = strtotime('-' . $iTimestamp . ' Hours');
			}

			for($i = 0; $i < sizeof($aFiles); $i++)
			{
				if($bRemoveHiddenFiles || !self::isHidden($aFiles[$i]))
				{
					$iFileModifyTime = @filemtime($sFolderPath . '/' . $aFiles[$i]);

					if($iFileModifyTime && ($iFileModifyTime < $iTimestamp))
					{
						@unlink($sFolderPath . '/' . $aFiles[$i]);
					}
				}
			}
		}

		// Create given folder-path
		public static function create(string $sName, string $sRootFolder = '')
		{
			if((strcmp($sRootFolder, '') === 0))
			{
				if($iOffset = strrpos($sName, '\\'))
				{
					$sRootFolder = substr($sName, 0, $iOffset);
				}
				elseif(defined('ROOT_PATH'))
				{
					$sRootFolder = ROOT_PATH;
				}
			}

			if($sRootFolder && (strcmp(substr($sName, 0, strlen($sRootFolder)), $sRootFolder) === 0))
			{
				$sName = substr($sName, strlen($sRootFolder));
			}

			$aFolders = explode('/', str_replace('\\', '/', $sName));
			$sFolder = $sRootFolder;

			for($i = 0; $i < sizeof($aFolders); $i++)
			{
				if(strlen($aFolders[$i]) > 0)
				{
					if(!in_array(substr($sFolder, -1, 1), ['/', '\\']))
					{
						$sFolder .= '/';
					}

					$sFolder .= $aFolders[$i];

					if($sFolder && !is_dir($sFolder))
					{
						if(@mkdir($sFolder, 0777) && chmod($sFolder, 0777))
						{
							// Folder created
							// print_r(BRLF . 'Created directory: ' . $sFolder);
						}
						else
						{
							// die('Cannot create directory: ' . $sFolder);
							return false;
						}
					}
				}
			}

			return true;
		}

		public static function createGithubFolder(string $sFolderPath, bool $bIgnoreSubfolders = false)
		{
			self::create($sFolderPath);
			$sGitFile = $sFolderPath . '/.gitignore';

			if(!is_file($sGitFile))
			{
				if(file_put_contents($sGitFile, "*.?\r\n*.??\r\n*.???\r\n*.????\r\n*.?????\r\n*.??????\r\n*.???????\r\n*.????????" . ($bIgnoreSubfolders ? "\r\n\r\n*/*" : "")))
				{
					@chmod($sGitFile, 0777);
					return true;
				}
			}

			return false;
		}

		// Duplicate an entire folder
		public static function copy(string $sSourceFolder, string $sDestinationFolder, string $sRootFolder = '')
		{
			@set_time_limit(600);

			$sSourceFolder = self::getAbsolutePath($sSourceFolder);
			$sDestinationFolder = self::getAbsolutePath($sDestinationFolder);

			if(self::create($sDestinationFolder, $sRootFolder))
			{
				// Copy folders
				$aFolders = self::getFolders($sSourceFolder);

				foreach($aFolders as $sFolder)
				{
					self::copy($sSourceFolder . '/' . $sFolder, $sDestinationFolder . '/' . $sFolder, $sRootFolder);
				}

				// Copy files
				$aFiles = self::getFiles($sSourceFolder);

				foreach($aFiles as $sFile)
				{
					clsFile::copy($sSourceFolder . '/' . $sFile, $sDestinationFolder . '/' . $sFile);
				}

				return true;
			}

			return false;
		}

		// Remove folder and all its inner folders/files
		public static function delete(string $sFolderPath, bool $bDeleteSelf = true)
		{
			if(is_dir($sFolderPath))
			{
				$aFolders = self::getFolders($sFolderPath);
				$aFiles = self::getFiles($sFolderPath);

				for($i = 0; $i < sizeof($aFolders); $i++)
				{
					self::delete($sFolderPath . '/' . $aFolders[$i]);
				}

				for($i = 0; $i < sizeof($aFiles); $i++)
				{
					@unlink($sFolderPath . '/' . $aFiles[$i]);
				}

				if($bDeleteSelf)
				{
					return rmdir($sFolderPath);
				}
			}

			return true;
		}

		public static function deleteSlash(string $sPath)
		{
			return self::removeSlash($sPath);
		}

		// Translate relative path to absolute path (autodetect local/app/core/root)
		public static function getAbsolutePath(mixed $sRelativePath, bool $bVerifyPath = false)
		{
			$sAbsolutePath = false;

			if(is_string($sRelativePath) && clsString::getLength($sRelativePath) && (clsString::getOffset($sRelativePath, './') === false) && (clsString::getOffset($sRelativePath, '.\\') === false))
			{
				// Detect absolute paths
				if(LOCAL_PATH && clsFile::startsWith($sRelativePath, LOCAL_PATH . '/'))
				{
					$sAbsolutePath = $sRelativePath;
				}
				elseif(APPLICATION_PATH && clsFile::startsWith($sRelativePath, APPLICATION_PATH . '/'))
				{
					$sAbsolutePath = $sRelativePath;
				}
				elseif(CORE_PATH && clsFile::startsWith($sRelativePath, CORE_PATH . '/'))
				{
					$sAbsolutePath = $sRelativePath;
				}
				elseif(($iOffset = clsString::getOffset($sRelativePath, '/views/')) !== false)
				{
					$sRelativePath = clsString::getSubstring($sRelativePath, $iOffset);
				}
				elseif(($iOffset = clsString::getOffset($sRelativePath, '/snippets/')) !== false)
				{
					$sRelativePath = clsString::getSubstring($sRelativePath, $iOffset);
				}
				elseif(($iOffset = clsString::getOffset($sRelativePath, '/data/')) !== false)
				{
					$sAbsolutePath = DATA_PATH . clsString::getSubstring($sRelativePath, $iOffset + 5);
				}
				elseif(($iOffset = clsString::getOffset($sRelativePath, '/temp/')) !== false)
				{
					$sAbsolutePath = TEMP_PATH . clsString::getSubstring($sRelativePath, $iOffset + 5);
				}
				elseif(($iOffset = clsString::getOffset($sRelativePath, '/local/')) !== false)
				{
					$sAbsolutePath = LOCAL_PATH . clsString::getSubstring($sRelativePath, $iOffset + 6);
				}
				elseif(ROOT_PATH && clsFile::startsWith($sRelativePath, ROOT_PATH . '/'))
				{
					$sAbsolutePath = $sRelativePath;
				}

// echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
// echo $sAbsolutePath;
// echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
// echo $sRelativePath;

				if(!$sAbsolutePath)
				{
					$sRelativePath = clsString::setLeftSlash($sRelativePath, true);

					$sLocalPath = (LOCAL_PATH ?: '') . $sRelativePath;
					$sApplicationPath = (APPLICATION_PATH ?: '') . $sRelativePath;
					$sCorePath = CORE_PATH . $sRelativePath;
					$sRootPath = ROOT_PATH . $sRelativePath;

					if(LOCAL_PATH && is_dir($sLocalPath))
					{
						$sAbsolutePath = $sLocalPath;
						$bVerifyPath = false;
					}
					elseif(APPLICATION_PATH && is_dir($sApplicationPath))
					{
						$sAbsolutePath = $sApplicationPath;
						$bVerifyPath = false;
					}
					elseif(CORE_PATH && is_dir($sCorePath))
					{
						$sAbsolutePath = $sCorePath;
						$bVerifyPath = false;
					}
					else
					{
						$sAbsolutePath = $sRootPath;
					}
				}

// echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
// echo $sAbsolutePath;
// echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
// echo $sRelativePath;


				if(!$bVerifyPath || is_dir($sAbsolutePath))
				{
					return $sAbsolutePath;
				}

				clsDebug::warning('Cannot find folder: ' . $sAbsolutePath, __FILE__, __LINE__);
				return false;
			}

			clsDebug::warning('Cannot find folder: ' . $sRelativePath, __FILE__, __LINE__);
			return false;
		}

		// Get file count
		public static function getFileCount(string $sFolderPath, bool $bRecursive = false)
		{
			$iCount = 0;

			if(is_dir($sFolderPath))
			{
				if($bRecursive)
				{
					@set_time_limit(60);

					$aFolders = self::getFolders($sFolderPath);

					for($i = 0; $i < sizeof($aFolders); $i++)
					{
						$iCount += self::getFileCount($sFolderPath . '/' . $aFolders[$i], $bRecursive);
					}
				}

				$iCount += sizeof(self::getFiles($sFolderPath));
			}

			return $iCount;
		}

		// Retrieve the file list of a folder
		public static function getFiles(string $sFolderPath, array|false $aExtensions = false, bool $bRecursive = false, bool $bHiddenFiles = true, string|false $sSort = 'strcasecmp', bool $bSortReverse = false)
		{
			$bTimestamp = (strcasecmp($sSort, 'filemtime') === 0);

			$aAllFiles = [];
			$aFiles = [];
			$aTimestamps = [];

			if(is_dir($sFolderPath))
			{
				if($bRecursive)
				{
					$aFolders = self::getFolders($sFolderPath);

					foreach($aFolders as $sFolder)
					{
						if($bHiddenFiles || !in_array(substr($sFolder, 0, 1), ['.', '_', '-']))
						{
							$a = self::getFiles($sFolderPath . '/' . $sFolder, $aExtensions, $bRecursive, $bHiddenFiles, $sSort, $bSortReverse);

							foreach($a as $v)
							{
								$aAllFiles[] = '/' . $sFolder . $v;
							}
						}
					}
				}

				if($oHandle = opendir($sFolderPath))
				{
					while(($sFile = readdir($oHandle)) !== false)
					{
						if($sFile == '.')
						{
							// Current Dir
						}
						elseif($sFile == '..')
						{
							// Parent Dir
						}
						elseif(is_file($sFolderPath . '/' . $sFile))
						{
							if($bHiddenFiles || !in_array(substr($sFile, 0, 1), ['.', '_', '-']))
							{
								if($aExtensions)
								{
									if(in_array(clsFile::getExtension($sFile), $aExtensions))
									{
										$aTimestamps[] = ($bTimestamp ? filemtime($sFolderPath . '/' . $sFile) : 0);
										$aFiles[] = ($bRecursive ? '/' : '') . $sFile;
									}
								}
								else
								{
									$aTimestamps[] = ($bTimestamp ? filemtime($sFolderPath . '/' . $sFile) : 0);
									$aFiles[] = ($bRecursive ? '/' : '') . $sFile;
								}
							}
						}
					}

					closedir($oHandle);

					if(sizeof($aFiles) > 1)
					{
						if(strcasecmp($sSort, 'filemtime') === 0)
						{
							asort($aTimestamps);
							$aFileIndexes = array_keys($aTimestamps);

							$aSorted = [];

							foreach($aFileIndexes as $iIndex)
							{
								$aSorted[] = $aFiles[$iIndex];
							}

							$aFiles = $aSorted;
						}
						elseif(strcasecmp($sSort, 'strnatcasecmp') === 0)
						{
							usort($aFiles, 'strnatcasecmp');
						}
						elseif(strcasecmp($sSort, 'strnatcmp') === 0)
						{
							usort($aFiles, 'strnatcmp');
						}
						elseif(strcasecmp($sSort, 'strcmp') === 0)
						{
							usort($aFiles, 'strcmp');
						}
						elseif($sSort !== false)
						{
							usort($aFiles, 'strcasecmp');
						}

						if($bSortReverse)
						{
							$aFiles = array_reverse($aFiles);
						}
					}

					foreach($aFiles as $v)
					{
						$aAllFiles[] = $v;
					}
				}
			}

			return $aAllFiles;
		}

		// Retrieve the file list of a folder
		public static function getFilesAndFolders(string $sFolderPath, array|false $aExtensions = false, bool $bRecursive = false, bool $bHiddenFiles = true, string $sSort = 'strcasecmp', bool $bSortReverse = false)
		{
			$aFiles = self::getFiles($sFolderPath, $aExtensions, $bRecursive, $bHiddenFiles, $sSort, $bSortReverse);
			$aFolders = self::getFolders($sFolderPath, $bHiddenFiles);

			return [$aFiles, $aFolders];
		}

		public static function getFolder(string $sFolderPath)
		{
			return substr($sFolderPath, 0, strlen($sFolderPath) - strlen(self::getName($sFolderPath)) - 1);
		}

		// Get folder count
		public static function getFolderCount(string $sFolderPath)
		{
			$iCount = 0;

			if(is_dir($sFolderPath))
			{
				$iCount += sizeof(self::getFolders($sFolderPath));
			}

			return $iCount;
		}

		// Retrieve the inner folder list of a folder.
		public static function getFolders(string $sFolderPath, bool $bHiddenFiles = true)
		{
			$aFolders = [];

			if(is_dir($sFolderPath))
			{
				if($oHandle = opendir($sFolderPath))
				{
					while(($sFoldername = readdir($oHandle)) !== false)
					{
						if($bHiddenFiles || !in_array(substr($sFoldername, 0, 1), ['.', '_', '-']))
						{
							if($sFoldername == '.')
							{
								// Current Dir
							}
							elseif($sFoldername == '..')
							{
								// Parent Dir
							}
							elseif(is_dir($sFolderPath . '/' . $sFoldername))
							{
								$aFolders[] = $sFoldername;
							}
						}
					}

					if(sizeof($aFolders) > 1)
					{
						usort($aFolders, 'strcasecmp');
					}

					closedir($oHandle);
				}
			}

			return $aFolders;
		}

		public static function getFolderOptions(string $sFolderPath, array $aParams = [])
		{
			$aOptions = [];

			if($aFolders = self::getFolders($sFolderPath, false))
			{
				foreach($aFolders as $sFolder)
				{
					$aOptions[] = ['label' => $sFolder, 'value' => $sFolder, 'path' => $sFolderPath . '/' . $sFolder];
				}
			}

			return clsArray::toOptions($aOptions, $aParams);
		}

		public static function getName(array|string $sFolderPath)
		{
			$a = explode('/', $sFolderPath);
			return $a[sizeof($a) - 1];
		}

		// Translate absolute path to relative path (autodetect core/local)
		public static function getRelativePath(mixed $sAbsolutePath, bool $bVerifyPath = false)
		{
			$sRelativePath = false;

			if(is_string($sAbsolutePath) && clsString::getLength($sAbsolutePath) && (clsString::getOffset($sAbsolutePath, './') === false) && (clsString::getOffset($sAbsolutePath, '.\\') === false))
			{
				$sAbsolutePath = clsString::replace('\\', '/', $sAbsolutePath);
				$sAbsolutePath = clsString::setRightSlash($sAbsolutePath, false);

				if(clsFile::startsWith($sAbsolutePath, DATA_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(DATA_PATH) - 4);
				}
				elseif(clsFile::startsWith($sAbsolutePath, TEMP_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(TEMP_PATH) - 4);
				}
				elseif(LOCAL_PATH && clsFile::startsWith($sAbsolutePath, LOCAL_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(LOCAL_PATH));
				}
				elseif(APPLICATION_PATH && clsFile::startsWith($sAbsolutePath, APPLICATION_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(APPLICATION_PATH));
				}
				elseif(clsFile::startsWith($sAbsolutePath, CORE_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(CORE_PATH));
				}
				else
				{
					$sRelativePath = clsString::setLeftSlash($sAbsolutePath, true);
				}

				if($bVerifyPath)
				{
					$sLocalPath = (LOCAL_PATH ?: CORE_PATH) . $sRelativePath;
					$sApplicationPath = (APPLICATION_PATH ?: CORE_PATH) . $sRelativePath;
					$sCorePath = CORE_PATH . $sRelativePath;

					if(is_dir($sLocalPath) || is_dir($sApplicationPath) || is_dir($sCorePath))
					{
						// File exists
					}
					else
					{
						clsDebug::warning('Cannot find file: ' . $sRelativePath, __FILE__, __LINE__);
						return false;
					}
				}
			}

			return $sRelativePath;
		}

		// Get folder size
		public static function getSize(string $sFolderPath, bool $bRecursive = true)
		{
			$iBytes = 0;

			if(is_dir($sFolderPath))
			{
				@set_time_limit(60);

				if($bRecursive)
				{
					$aFolders = self::getFolders($sFolderPath);

					for($i = 0; $i < sizeof($aFolders); $i++)
					{
						$iBytes += self::getSize($sFolderPath . '/' . $aFolders[$i]);
					}
				}

				$aFiles = self::getFiles($sFolderPath);

				for($i = 0; $i < sizeof($aFiles); $i++)
				{
					$iBytes += clsFile::getSize($sFolderPath . '/' . $aFiles[$i]);
				}
			}

			return $iBytes;
		}

		// Include PHP files from folder
		public static function includeFiles(string $sRelativePath, bool $bHiddenFiles = false)
		{
			if(!defined('CORE_PATH') || !defined('LOCAL_PATH') || !defined('APPLICATION_PATH'))
			{
				if(DEBUG_MODE)
				{
					echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
					debug_print_backtrace();
					exit;
				}
			}

			if(clsString::startsWith($sRelativePath, ROOT_PATH)) // AbsolutePath
			{
				$aFiles = self::getFiles($sRelativePath, ['php'], false, $bHiddenFiles);

				foreach($aFiles as $sFile)
				{
					require_once($sRelativePath . '/' . $sFile);
				}
			}
			else
			{
				// Find all local & core libraries
				$aCoreFiles = self::getFiles(CORE_PATH . '/' . $sRelativePath, ['php'], false, $bHiddenFiles);
				$aApplicationFiles = (APPLICATION_PATH ? self::getFiles(APPLICATION_PATH . '/' . $sRelativePath, ['php'], false, $bHiddenFiles) : []);
				$aLocalFiles = (LOCAL_PATH ? self::getFiles(LOCAL_PATH . '/' . $sRelativePath, ['php'], false, $bHiddenFiles) : []);

				$aFiles = array_unique(array_merge($aLocalFiles, $aApplicationFiles, $aCoreFiles));

				// Try to load local version, else application version, else core version
				foreach($aFiles as $sFile)
				{
					if(LOCAL_PATH && is_file(LOCAL_PATH . '/' . $sRelativePath . '/' . $sFile))
					{
						require_once(LOCAL_PATH . '/' . $sRelativePath . '/' . $sFile);
					}
					elseif(APPLICATION_PATH && is_file(APPLICATION_PATH . '/' . $sRelativePath . '/' . $sFile))
					{
						require_once(APPLICATION_PATH . '/' . $sRelativePath . '/' . $sFile);
					}
					elseif(is_file(CORE_PATH . '/' . $sRelativePath . '/' . $sFile))
					{
						require_once(CORE_PATH . '/' . $sRelativePath . '/' . $sFile);
					}
				}
			}
		}

		public static function isHardware(string $sFolderPath, string|false $sHardware = false, bool $bStrict = true)
		{
			$aAllHardware = ['computer', 'phone', 'tablet'];

			if($sHardware === false)
			{
				$sHardware = clsBrowser::getHardware();
			}

			$sFolderName = self::getName($sFolderPath);

			if(clsString::isEqual($sFolderName, $sHardware) || (($bStrict === false) && (strpos($sFolderName, $sHardware) !== false)))
			{
				// Valid for hardware
				return true;
			}
			else
			{
				foreach($aAllHardware as $sHardware)
				{
					if(clsString::isEqual($sFolderName, $sHardware) || (($bStrict === false) && (strpos($sFolderName, $sHardware) !== false)))
					{
						// Invalid for hardware
						return false;
					}
				}
			}

			// Hardware independent
			return true;
		}

		public static function isHidden(string $sFolderPath)
		{
			$sFolderName = self::getName($sFolderPath);
			$sFirstChar = clsString::getSubstring($sFolderName, 0, 1);

			return (in_array($sFirstChar, ['.', '_', '-']) == true);
		}

		// See if given folder-path exists on local server
		public static function isReadable(string $sFolderPath)
		{
			return (is_dir($sFolderPath) ? true : false);
		}

		// See if given folder-path is a writable folder
		public static function isWritable(string $sFolderPath)
		{
			return ((is_dir($sFolderPath) && is_writable($sFolderPath)) ? true : false);
		}

		public static function merge(string $sSourcePath, string $sTargetPath, array|false $aExtensions = false, bool $bRecursive = false, bool $bHiddenFiles = true)
		{
			if(is_dir($sSourcePath) && is_dir($sTargetPath))
			{
				if($aFiles = clsFolder::getFiles($sSourcePath, $aExtensions, $bRecursive, $bHiddenFiles))
				{
					foreach($aFiles as $sFile)
					{
						$sSourceFile = $sSourcePath . '/' . $sFile;
						$sTargetFile = $sTargetPath . '/' . $sFile;

						if(is_file($sTargetPath))
						{
							unlink($sTargetFile);
						}

						copy($sSourceFile, $sTargetFile);
						@chmod($sSourcePath, 0777);
					}
				}

				if($bRecursive)
				{
					if($aFolders = clsFolder::getFolders($sSourcePath))
					{
						foreach($aFolders as $sFolder)
						{
							$sSourceFolder = $sSourcePath . '/' . $sFolder;
							$sTargetFolder = $sTargetPath . '/' . $sFolder;

							if(clsFolder::create($sTargetFolder))
							{
								clsFolder::merge($sSourceFolder, $sTargetFolder, $aExtensions, $bRecursive, $bHiddenFiles);
							}
						}
					}
				}
			}
		}

		public static function removeSlash(string $sPath)
		{
			if(in_array(substr($sPath, -1, 1), ['\\', '/']))
			{
				$sPath = substr($sPath, 0, -1);
			}

			return $sPath;
		}

		public static function toZip(string $sSourcePath, string $sDestinationPath, string $sZipPath = '')
		{
			$bOutput = false;

			if((strpos($sDestinationPath, '/') === false) && (strpos($sDestinationPath, '\\') === false))
			{
				$bOutput = true;
				$sOutputFileName = $sDestinationPath;
				$sDestinationPath = clsFile::getTemp();
			}

			$sSourcePath = self::removeSlash($sSourcePath);

			if(!is_dir($sSourcePath))
			{
				return false;
			}

			$iLength = strlen($sSourcePath) + 1;

			$oZipArchive = new ZipArchive();
			$oZipArchive->open($sDestinationPath, ZIPARCHIVE::CREATE);

			if(strlen($sZipPath))
			{
				$a = explode('/', str_replace('\\', '/', $sZipPath));
				$s = '';

				foreach($a as $k => $v)
				{
					if(strlen($v))
					{
						$s .= ($s ? '/' : '') . $v;
						$oZipArchive->addEmptyDir($s);
					}
				}

				$sZipPath = $s;
			}

			self::__toZip($sSourcePath, $oZipArchive, $iLength, $sZipPath);

			$oZipArchive->close();

			if($bOutput)
			{
				header('Pragma: public');
				header('Expires: 0');
				header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
				header('Content-Type: application/force-download');
				header('Content-Type: application/octet-stream');
				header('Content-Type: application/download');
				header('Content-Disposition: attachment; filename="' . $sOutputFileName . '"');
				header('Content-Length: ' . filesize($sDestinationPath));
				header('Content-Transfer-Encoding: binary');
				readfile($sDestinationPath);
				exit;
			}
			else
			{
				@chmod($sDestinationPath, 0777);
			}

			return true;
		}

		private static function __toZip(string $sSourcePath, object &$oZipArchive, int $iLength, string $sZipPath = '')
		{
			$oHandle = opendir($sSourcePath);
			$sZipPath = self::addSlash($sZipPath);

			while($sFileName = readdir($oHandle))
			{
				if(($sFileName != '.') && ($sFileName != '..'))
				{
					$sFilePath = $sSourcePath . '/' . $sFileName;

					// Remove prefix from file path before add to zip.
					$sRelativePath = $sZipPath . substr($sFilePath, $iLength);

					if(is_file($sFilePath))
					{
						$oZipArchive->addFile($sFilePath, $sRelativePath);
					}
					elseif(is_dir($sFilePath))
					{
						$oZipArchive->addEmptyDir($sRelativePath);
						self::__toZip($sFilePath, $oZipArchive, $iLength, $sZipPath);
					}
				}
			}

			closedir($oHandle);
		}
	}
