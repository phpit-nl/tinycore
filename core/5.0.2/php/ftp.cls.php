<?php

/*

	// Test credentials
	if(clsFtp::test($sHostname, $sUsername, $sPassword))
	{
		echo 'CREDENTIALS WORK!';
	}
	else
	{
		echo 'CREDENTIALS DONT WORK!';
	}


	$oFTP = new clsFtp();
	$oFTP->connect($sHostname, $sUsername, $sPassword, $iPortNumber = 21, $bPassiveMode = true);

	// Upload existing file
	$oFTP->uploadFile($sLocalPath, $sRemotePath = '', $iFileChmod = 0644, $iFolderChmod = 0755);

	// Create new file
	$oFTP->createFile($sRemotePath, $sData = '', $iFileChmod = 0644, $iFolderChmod = 0755);
*/

	class clsFtp
	{
		protected $oConnection = null;
		protected $sRemotePath = null;

		public static function addSlash(string $sPath)
		{
			if(!in_array(substr($sPath, -1, 1), ['\\', '/', '']))
			{
				$sPath .= ((strpos($sPath, '/') === false) ? '\\' : '/'); // Add UNIX or WINDOWS slash
			}

			return $sPath;
		}

		public function connect(string $sHostname, string|false $sUsername = false, string|false $sPassword = false, int|false $iPortNumber = false, bool $bPassiveMode = false, bool $bIgnoreError = false)
		{
			$aHostname = parse_url($sHostname);

			if(!empty($aHostname['host']))
			{
				$sFtpAddress = $aHostname['host'];
			}
			elseif(!empty($aHostname['path']))
			{
				$sFtpAddress = $aHostname['path'];
			}
			else
			{
				$sFtpAddress = $sHostname;
			}

			if($iPortNumber === false)
			{
				if(!empty($aHostname['port']))
				{
					$iPortNumber = intval($aHostname['port']);
				}
				else
				{
					$iPortNumber = 21;
				}
			}

			if($this->oConnection = ftp_connect($sFtpAddress, $iPortNumber, 30))
			{
				@set_time_limit(3600); // Working with FTP requires enought processing time

				if(($sUsername !== false) && ($sPassword !== false))
				{
					if(ftp_login($this->oConnection, $sUsername, $sPassword))
					{
						// Login success
						if($bPassiveMode)
						{
							ftp_set_option($this->oConnection, FTP_USEPASVADDRESS, false);
							@ftp_pasv($this->oConnection, true);
						}
					}
					elseif($bIgnoreError === false)
					{
						echo '<b>FTP Error</b><br>Hostname: ' . $sFtpAddress . ':' . $iPortNumber . '<br>Username: ' . $sUsername . '<br>Password: ********<br>Error: Login error - Invalid username and/or password.';
						exit;
					}
				}
			}
			elseif($bIgnoreError === false)
			{
				echo '<b>FTP Error</b><br>Hostname: ' . $sFtpAddress . '<br>Username: ' . $sUsername . '<br>Password: ********<br>Error: Connection error - Can\'t find hostname.';
				exit;
			}

			return $this->oConnection;
		}

		// Create a new file
		public function createFile(string $sRemotePath, string $sData = '', int $iFileChmod = 0644, int $iFolderChmod = 0755)
		{
			if($this->oConnection === false)
			{
				return false;
			}

			$bResult = false;

			$oFile = tmpfile();
			fwrite($oFile, $sData);
			rewind($oFile);

			$sFolderName = dirname($sRemotePath);
			$sFileName = basename($sRemotePath);

			if($this->createFolder($sFolderName, $iFolderChmod))
			{
				if(ftp_fput($this->oConnection, $sFileName, $oFile, FTP_BINARY, 0))
				{
					@ftp_chmod($this->oConnection, $iFileChmod, $sFileName);
					$bResult = true;
				}
			}

			return $bResult;
		}

		// Create a new folder
		public function createFolder(string $sRemotePath, int|false $iChmod = 0755)
		{
			if($this->oConnection === false)
			{
				return false;
			}

			$bResult = true;

			if(@ftp_chdir($this->oConnection, $sRemotePath))
			{
				// Folder exists, do nothing
			}
			else
			{
				$aPath = explode('/', $sRemotePath);
				$sFolderPath = '';

				foreach($aPath as $sFolderName)
				{
					if(!empty($sFolderName))
					{
						$sFolderPath .= '/' . $sFolderName;

						if(@ftp_chdir($this->oConnection, $sFolderPath))
						{
							// Folder exists
						}
						else
						{
							if(@ftp_mkdir($this->oConnection, $sFolderName))
							{
								if($iChmod !== false)
								{
									@ftp_chmod($this->oConnection, $iChmod, $sFolderName);
								}

								@ftp_chdir($this->oConnection, $sFolderName);
							}
							else
							{
								$bResult = false;
								break;
							}
						}
					}
				}
			}

			return $bResult;
		}

		public function deleteFile(string $sRemotePath)
		{
			return self::removeFile($sRemotePath);
		}

		public function deleteFolder(string $sRemotePath)
		{
			return self::removeFolder($sRemotePath);
		}

		public static function deleteSlash(string $sPath)
		{
			return self::removeSlash($sPath);
		}

		public function disconnect()
		{
			if($this->oConnection === false)
			{
				return false;
			}

			if(@ftp_close($this->oConnection))
			{
				$this->oConnection = false;
			}

			return true;
		}

		public function downloadFile(string $sRemotePath, string $sLocalPath)
		{
			if($this->oConnection === false)
			{
				return false;
			}

			// No file extension found, add local filename to remote path
			if(strpos(basename($sLocalPath), '.') === false)
			{
				$sLocalPath .= '/' . basename($sRemotePath);
			}

			$bResult = false;

			if(clsFolder::create(dirname($sLocalPath)))
			{
				if(is_file($sLocalPath))
				{
					@unlink($sLocalPath);
				}

				if(ftp_get($this->oConnection, $sLocalPath, $sRemotePath, FTP_BINARY, 0))
				{
					@chmod($sLocalPath, 0777);
					$bResult = true;
				}
			}

			return $bResult;
		}

		public function downloadFolder(string $sRemotePath, string $sLocalPath, int|false $iTimestamp = false, $_bInit = true)
		{
			if($_bInit)
			{
				// echo ('Creating folder: "' . $sLocalPath . '"' . "<br>\n");
				if(!clsFolder::create($sLocalPath))
				{
					die('Cannot create folder: "' . $sLocalPath . '"');
				}
			}

			list($aFiles, $aFolders) = $this->getFilesAndFolders($sRemotePath, false);

			foreach($aFolders as $sFolder)
			{
				$this->downloadFolder($sRemotePath . '/' . $sFolder, $sLocalPath . '/' . $sFolder, $iTimestamp, false);
			}

			foreach($aFiles as $sFile)
			{
				if($iTimestamp && (clsFile::getTime($sLocalPath . '/' . $sFile) < $iTimestamp))
				{
					continue;
				}

				if($this->downloadFile($sRemotePath . '/' . $sFile, $sLocalPath . '/' . $sFile))
				{
					// Success
					// echo ('Downloading file: "' . $sRemotePath . '/' . $sFile . '" to "' . $sLocalPath . '/' . $sFile . '"' . "<br>\n");
				}
				else
				{
					die('Cannot download file: "' . $sRemotePath . '/' . $sFile . '" to "' . $sLocalPath . '/' . $sFile . '"');
				}
			}
		}

		// Parse string 'rwxrwxrwx' to integer '511' (Octaal: 0777).
		public static function getChmod(string $sChmod)
		{
			$a = str_split($sChmod, 1);
			$aChmod = [0, 0, 0];

			if($a[0] == 'r')
			{
				$aChmod[0] += 4;
			}

			if($a[1] == 'w')
			{
				$aChmod[0] += 2;
			}

			if($a[2] == 'x')
			{
				$aChmod[0] += 1;
			}

			if($a[3] == 'r')
			{
				$aChmod[1] += 4;
			}

			if($a[4] == 'w')
			{
				$aChmod[1] += 2;
			}

			if($a[5] == 'x')
			{
				$aChmod[1] += 1;
			}

			if($a[6] == 'r')
			{
				$aChmod[2] += 4;
			}

			if($a[7] == 'w')
			{
				$aChmod[2] += 2;
			}

			if($a[8] == 'x')
			{
				$aChmod[2] += 1;
			}

			return (($aChmod[0] * 64) + ($aChmod[1] * 8) + $aChmod[2]);
		}

		// Retrieve all files & folders at given $sRemotePath
		public function getFilesAndFolders(string $sRemotePath = '', bool $bExtended = false)
		{
			if(!$this->oConnection)
			{
				echo '<b>FTP Error</b><br>No FTP connection available.';
				exit;
			}

			$aMonths = ['Jan' => 1, 'Feb' => 2, 'Mar' => 3, 'Apr' => 4, 'May' => 5, 'Jun' => 6, 'Jul' => 7, 'Aug' => 8, 'Sep' => 9, 'Oct' => 10, 'Nov' => 11, 'Dec' => 12];

			$aFiles = [];
			$aFolders = [];

			$sRemotePath = self::removeSlash($sRemotePath);
			$aLines = ftp_rawlist($this->oConnection, $sRemotePath);
			$i = 0;

			if(is_array($aLines) && sizeof($aLines))
			{
				foreach($aLines as $sLine)
				{
					$aMatch = preg_split('/([\s]+)/', $sLine, 9);

					if(substr($aMatch[0], 0, 1) == 'd')
					{
						if($bExtended)
						{
							$oDate = mktime(0, 0, 0, intval($aMonths[$aMatch[5]]), intval($aMatch[6]), intval($aMatch[7]));

							$iChmod = self::getChmod(substr($aMatch[0], 1));
							$sChmod = decoct($iChmod);
							$sChmod = str_repeat('0', 4 - strlen($sChmod)) . $sChmod;

							$aFolders[] = ['name' => $aMatch[8], 'path' => self::addSlash($sRemotePath) . $aMatch[8], 'size' => $aMatch[4], 'date' => $oDate, 'chmod' => $iChmod, 'chmod_octaal' => $sChmod, 'chmod_text' => substr($aMatch[0], 1)];
						}
						else
						{
							$aFolders[] = $aMatch[8];
						}
					}
					elseif(substr($aMatch[0], 0, 1) == '-')
					{
						if($bExtended)
						{
							$oDate = mktime(0, 0, 0, intval($aMonths[$aMatch[5]]), intval($aMatch[6]), intval($aMatch[7]));

							$iChmod = self::getChmod(substr($aMatch[0], 1));
							$sChmod = decoct($iChmod);
							$sChmod = str_repeat('0', 4 - strlen($sChmod)) . $sChmod;

							$aFiles[] = ['name' => $aMatch[8], 'path' => self::addSlash($sRemotePath) . $aMatch[8], 'size' => $aMatch[4], 'date' => $oDate, 'chmod' => $iChmod, 'chmod_octaal' => $sChmod, 'chmod_text' => substr($aMatch[0], 1)];
						}
						else
						{
							$aFiles[] = $aMatch[8];
						}
					}
				}
			}

			return [$aFiles, $aFolders];
		}

		// Retrieve all files at given $sRemotePath
		public function getFiles(string $sRemotePath, array|bool $bExtended = false)
		{
			if(!$this->oConnection)
			{
				echo '<b>FTP Error</b><br>No FTP connection available.';
				exit;
			}

			$aMonths = ['Jan' => 1, 'Feb' => 2, 'Mar' => 3, 'Apr' => 4, 'May' => 5, 'Jun' => 6, 'Jul' => 7, 'Aug' => 8, 'Sep' => 9, 'Oct' => 10, 'Nov' => 11, 'Dec' => 12];
			$aFiles = [];

			$sRemotePath = self::removeSlash($sRemotePath);
			$aLines = ftp_rawlist($this->oConnection, $sRemotePath);
			$i = 0;

			if(sizeof($aLines))
			{
				foreach($aLines as $sLine)
				{
					$aMatch = preg_split('/([\s]+)/', $sLine, 9);

					if(substr($aMatch[0], 0, 1) == '-')
					{
						if($bExtended)
						{
							$oDate = mktime(0, 0, 0, intval($aMonths[$aMatch[5]]), intval($aMatch[6]), intval($aMatch[7]));

							$iChmod = self::getChmod(substr($aMatch[0], 1));
							$sChmod = decoct($iChmod);
							$sChmod = str_repeat('0', 4 - strlen($sChmod)) . $sChmod;

							$aFiles[] = ['name' => $aMatch[8], 'path' => self::addSlash($sRemotePath) . $aMatch[8], 'size' => $aMatch[4], 'date' => $oDate, 'chmod' => $iChmod, 'chmod_octaal' => $sChmod, 'chmod_text' => substr($aMatch[0], 1)];
						}
						else
						{
							$aFiles[] = $aMatch[8];
						}
					}
				}
			}

			return $aFiles;
		}

		// Retrieve all folders at given $sRemotePath
		public function getFolders(string $sRemotePath, bool $bExtended = false)
		{
			if(!$this->oConnection)
			{
				echo '<b>FTP Error</b><br>No FTP connection available.';
				exit;
			}

			$aMonths = ['Jan' => 1, 'Feb' => 2, 'Mar' => 3, 'Apr' => 4, 'May' => 5, 'Jun' => 6, 'Jul' => 7, 'Aug' => 8, 'Sep' => 9, 'Oct' => 10, 'Nov' => 11, 'Dec' => 12];
			$aFolders = [];

			$sRemotePath = self::removeSlash($sRemotePath);
			$aLines = ftp_rawlist($this->oConnection, $sRemotePath);
			$i = 0;

			if(sizeof($aLines))
			{
				foreach($aLines as $sLine)
				{
					$aMatch = preg_split('/([\s]+)/', $sLine, 9);

					if(substr($aMatch[0], 0, 1) == 'd')
					{
						if($bExtended)
						{
							$oDate = mktime(0, 0, 0, intval($aMonths[$aMatch[5]]), intval($aMatch[6]), intval($aMatch[7]));

							$iChmod = self::getChmod(substr($aMatch[0], 1));
							$sChmod = decoct($iChmod);
							$sChmod = str_repeat('0', 4 - strlen($sChmod)) . $sChmod;

							$aFolders[] = ['name' => $aMatch[8], 'path' => self::addSlash($sRemotePath) . $aMatch[8], 'size' => $aMatch[4], 'date' => $oDate, 'chmod' => $iChmod, 'chmod_octaal' => $sChmod, 'chmod_text' => substr($aMatch[0], 1)];
						}
						else
						{
							$aFolders[] = $aMatch[8];
						}
					}
				}
			}

			return $aFolders;
		}

		public function getRemotePath()
		{
			if($this->oConnection === false)
			{
				return false;
			}

			return ftp_pwd($this->oConnection);
		}

		public function isFile(string $sRemotePath)
		{
			if($this->oConnection === false)
			{
				return false;
			}

			$sFileName = basename($sRemotePath);
			$sFolderPath = dirname($sRemotePath);

			if(@ftp_chdir($this->oConnection, $sFolderPath))
			{
				$aFiles = $this->getFiles($sFolderPath);

				if(is_array($aFiles) && in_array($sFileName, $aFiles))
				{
					return true;
				}
			}

			return false;
		}

		public function isFolder(string $sRemotePath)
		{
			if($this->oConnection === false)
			{
				return false;
			}

			if(@ftp_chdir($this->oConnection, $sRemotePath))
			{
				return true;
			}

			return false;
		}

		public function removeFile(string $sRemotePath)
		{
			if($this->oConnection === false)
			{
				return false;
			}

			$sFolderName = dirname($sRemotePath);
			$sFileName = basename($sRemotePath);

			return ftp_delete($this->oConnection, $sRemotePath);
		}

		public function removeFolder(string $sRemotePath)
		{
			if($this->oConnection === false)
			{
				return false;
			}

			list($aFiles, $aFolders) = $this->getFilesAndFolders($sRemotePath);

			foreach($aFiles as $k => $v)
			{
				$this->removeFile($sRemotePath . '/' . $v);
			}

			foreach($aFolders as $k => $v)
			{
				$this->removeFolder($sRemotePath . '/' . $v);
			}

			return ftp_rmdir($this->oConnection, $sRemotePath);
		}

		public static function removeSlash(string $sPath)
		{
			if(in_array(substr($sPath, -1, 1), ['\\', '/']))
			{
				$sPath = substr($sPath, 0, -1);
			}

			return $sPath;
		}

		public function setRemotePath(string $sRemotePath)
		{
			if($this->oConnection === false)
			{
				return false;
			}

			return @ftp_chdir($this->oConnection, $sRemotePath);
		}

		// Upload a file
		public function uploadFile(string $sLocalPath, ?string $sRemotePath = '', int $iFileChmod = 0644, int $iFolderChmod = 0755)
		{
			if($this->oConnection === false)
			{
				return false;
			}

			if(is_file($sLocalPath) === false)
			{
				return false;
			}

			if(empty($sRemotePath))
			{
				$sRemotePath = ftp_pwd($this->oConnection) . basename($sLocalPath);
			}
			else
			{
				// No file extension found, add local filename to remote path
				if(strpos(basename($sRemotePath), '.') === false)
				{
					$sRemotePath .= '/' . basename($sLocalPath);
				}
			}

			$bResult = false;

			$sFolderName = dirname($sRemotePath);
			$sFileName = basename($sRemotePath);

			if($this->createFolder($sFolderName, $iFolderChmod))
			{
				if($oFile = fopen($sLocalPath, 'r'))
				{
					if(ftp_fput($this->oConnection, $sFileName, $oFile, FTP_BINARY, 0))
					{
						@ftp_chmod($this->oConnection, $iFileChmod, $sFileName);
						$bResult = true;
					}

					fclose($oFile);
				}
			}

			return $bResult;
		}

		public function uploadFolder(string $sLocalPath, ?string $sRemotePath, int $iFileChmod = 0644, int $iFolderChmod = 0755, int|false $iTimestamp = false, $_bInit = true)
		{
			if(empty($sRemotePath))
			{
				$sRemotePath = ftp_pwd($this->oConnection);
			}

			if($_bInit)
			{
				// echo ('Creating folder: "' . $sRemotePath . '"' . "<br>\n");
				$this->createFolder($sRemotePath);
			}

			list($aFiles, $aFolders) = clsFolder::getFilesAndFolders($sLocalPath);

			foreach($aFolders as $sFolder)
			{
				// echo ('Creating folder: "' . $sRemotePath . '/' . $sFolder . '"' . "<br>\n");
				if($this->createFolder($sRemotePath . '/' . $sFolder))
				{
					$this->uploadFolder($sLocalPath . '/' . $sFolder, $sRemotePath . '/' . $sFolder, $iFileChmod, $iFolderChmod, $iTimestamp, false);
				}
				else
				{
					die('Cannot create folder: "' . $sRemotePath . '/' . $sFolder . '"');
				}
			}

			foreach($aFiles as $sFile)
			{
				if($iTimestamp && (clsFile::getTime($sLocalPath . '/' . $sFile) < $iTimestamp))
				{
					continue;
				}

				if($this->uploadFile($sLocalPath . '/' . $sFile, $sRemotePath . '/' . $sFile, $iFileChmod, $iFolderChmod))
				{
					// Success
					// echo ('Uploading file: "' . $sLocalPath . '/' . $sFile . '"' . "<br>\n");
				}
				else
				{
					die('Cannot upload file: "' . $sLocalPath . '/' . $sFile . '" to "' . $sRemotePath . '/' . $sFile . '"');
				}
			}
		}

		public function setChmod(string $sRemotePath, int $iChmod)
		{
			ftp_chdir($this->oConnection, $iChmod, $sRemotePath);
		}

		public static function test(string $sHostname, string|false $sUsername = false, string|false $sPassword = false)
		{
			if($oConnection = @ftp_connect($sHostname))
			{
				if(($sUsername !== false) && ($sPassword !== false))
				{
					if(@ftp_login($oConnection, $sUsername, $sPassword))
					{
						@ftp_close($oConnection);
						return true;
					}

					@ftp_close($oConnection);
					return false;
				}

				@ftp_close($oConnection);
				return true;
			}

			return false;
		}
	}
