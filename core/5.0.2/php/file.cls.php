<?php

	class clsFile
	{
		public static function addCode(string $sFile, string|false|null $sCode = false)
		{
			$bRandomCode = false;

			if(!is_string($sCode) || empty($sCode))
			{
				$bRandomCode = true;
			}

			$sFilePath = self::getFolder($sFile);
			$sFileExtension = self::getExtension($sFile);
			$sFileName = self::getName($sFile, true, true);

			if($bRandomCode)
			{
				if(empty($sFilePath))
				{
					$sCode = clsRandom::getCode(32);
				}
				else
				{
					do
					{
						$sCode = clsRandom::getCode(32);
					}
					while(is_file($sFilePath . '/' . $sFileName . '.' . $sCode . '.' . $sFileExtension));
				}
			}

			if(empty($sFilePath))
			{
				if(clsString::startsWith($sFile, '/'))
				{
					return '/' . $sFileName . '.' . $sCode . '.' . $sFileExtension;
				}
				elseif(clsString::startsWith($sFile, '\\'))
				{
					return '\\' . $sFileName . '.' . $sCode . '.' . $sFileExtension;
				}
				else
				{
					return $sFileName . '.' . $sCode . '.' . $sFileExtension;
				}
			}
			else
			{
				return $sFilePath . '/' . $sFileName . '.' . $sCode . '.' . $sFileExtension;
			}
		}

		public static function append(string $sFilePath, string $sData = '')
		{
			$sFilePath = self::getAbsolutePath($sFilePath);
			clsFolder::create(self::getFolder($sFilePath));

			touch($sFilePath);
			@chmod($sFilePath, 0777);

			if(file_put_contents($sFilePath, $sData, FILE_APPEND))
			{
				return true;
			}

			return false;
		}

		public static function copy(string $sSourcePath, string $sDestinationPath)
		{
			$sSourcePath = self::getAbsolutePath($sSourcePath);
			$sDestinationPath = self::getAbsolutePath($sDestinationPath);

			if(copy($sSourcePath, $sDestinationPath))
			{
				@chmod($sDestinationPath, 0777);

				return true;
			}

			return false;
		}

		public static function delete(string $sFilePath)
		{
			$sFilePath = self::getAbsolutePath($sFilePath);

			if($sFilePath && self::isReadable($sFilePath))
			{
				if(@unlink($sFilePath))
				{
					return true;
				}
			}

			return false;
		}

		public static function download(string $sRemoteUrl, string|false $sFilePath = false, bool $bDebug = false)
		{
			return clsHttp::download($sRemoteUrl, $sFilePath, false, ['debug' => $bDebug]);
		}

		public static function escapeName(array|string $sFileName, bool $bAllowSpaces = false)
		{
			$sFileName = clsString::replaceAccents($sFileName, true);
			$sFileName = preg_replace('/([^a-zA-Z0-9\-_\.' . ($bAllowSpaces ? ' ' : '') . ']+)/', '-', $sFileName);

			// A file name should not start with a .-_ or space
			$sFirstChar = clsString::getSubstring($sFileName, 0, 1);

			while(in_array($sFirstChar, ['.', '-', '_', ' ']))
			{
				$sFileName = clsString::getSubstring($sFileName, 1);
				$sFirstChar = clsString::getSubstring($sFileName, 0, 1);
			}

			// A file name should not end with a .-_ or space
			$sLastChar = clsString::getSubstring($sFileName, -1, 1);

			while(in_array($sLastChar, ['.', '-', '_', ' ']))
			{
				$sFileName = clsString::getSubstring($sFileName, 0, -1);
				$sLastChar = clsString::getSubstring($sFileName, -1, 1);
			}

			return $sFileName;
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
				elseif(($iOffset = clsString::getOffset($sRelativePath, '/snippets/')) !== false)
				{
					$sRelativePath = clsString::getSubstring($sRelativePath, $iOffset);
				}
				elseif(($iOffset = clsString::getOffset($sRelativePath, '/views/')) !== false)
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

				if(!$sAbsolutePath)
				{
					$sRelativePath = clsString::setLeftSlash($sRelativePath, true);

					$sLocalPath = (LOCAL_PATH ?: '') . $sRelativePath;
					$sApplicationPath = (APPLICATION_PATH ?: '') . $sRelativePath;
					$sCorePath = CORE_PATH . $sRelativePath;
					$sRootPath = ROOT_PATH . $sRelativePath;

					if(LOCAL_PATH && is_file($sLocalPath))
					{
						$sAbsolutePath = $sLocalPath;
						$bVerifyPath = false;
					}
					elseif(APPLICATION_PATH && is_file($sApplicationPath))
					{
						$sAbsolutePath = $sApplicationPath;
						$bVerifyPath = false;
					}
					elseif(CORE_PATH && is_file($sCorePath))
					{
						$sAbsolutePath = $sCorePath;
						$bVerifyPath = false;
					}
					else
					{
						$sAbsolutePath = $sRootPath;
					}
				}

				if(!$bVerifyPath || is_file($sAbsolutePath))
				{
					return $sAbsolutePath;
				}

				clsDebug::warning('Cannot find file: ' . $sAbsolutePath, __FILE__, __LINE__);
				return false;
			}

			clsDebug::warning('Cannot find file: ' . $sRelativePath, __FILE__, __LINE__);
			return false;
		}

		public static function getData(string $sFilePath)
		{
			$sFilePath = self::getAbsolutePath($sFilePath);

			if(self::isReadable($sFilePath))
			{
				return file_get_contents($sFilePath);
			}

			return '';
		}

		public static function getEtag(string $sFilePath)
		{
			$sFilePath = self::getAbsolutePath($sFilePath);
			return md5($sFilePath);
		}

		public static function getExtension(string $sFilePath, bool $bLowerCase = true)
		{
			$sExtension = '';

			if(($iOffset = clsString::getOffset($sFilePath, '?')) !== false)
			{
				$sFilePath = clsString::getSubstring($sFilePath, 0, $iOffset);
			}

			if(($iOffset = clsString::getOffset($sFilePath, '#')) !== false)
			{
				$sFilePath = clsString::getSubstring($sFilePath, 0, $iOffset);
			}

			if(strpos($sFilePath, '.') >= 0)
			{
				$a = explode('.', $sFilePath);
				$sExtension = array_pop($a);

				if($bLowerCase === true) // Force to lowercase
				{
					$sExtension = clsString::toLowercase($sExtension);
				}
			}

			return $sExtension;
		}

		public static function getFolder(string $sFilePath)
		{
			if($iOffset = strrpos($sFilePath, '/'))
			{
				return clsString::getSubstring($sFilePath, 0, $iOffset);
			}
			elseif($iOffset = strrpos($sFilePath, '\\'))
			{
				return clsString::getSubstring($sFilePath, 0, $iOffset);
			}
			else
			{
				return '';
			}

			// return clsString::getLength($sFilePath) - clsString::getLength(self::getName($sFilePath)) - 1);
		}

		public static function getFolderName(string $sFilePath)
		{
			$aFilePath = explode('/', str_replace('\\', '/', $sFilePath));

			array_pop($aFilePath); // File Name
			return array_pop($aFilePath); // Folder Name
		}

		// Find absolute path to include
		public static function getIncludePath(mixed $sAbsolutePath)
		{
			if(is_string($sAbsolutePath) && clsString::getLength($sAbsolutePath) && (clsString::getOffset($sAbsolutePath, './') === false) && (clsString::getOffset($sAbsolutePath, '.\\') === false))
			{
				$sAbsolutePath = clsString::replace('\\', '/', $sAbsolutePath);

				if(LOCAL_PATH && clsFile::startsWith($sAbsolutePath, LOCAL_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(LOCAL_PATH) + 1);
				}
				elseif(APPLICATION_PATH && clsFile::startsWith($sAbsolutePath, APPLICATION_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(APPLICATION_PATH) + 1);
				}
				elseif(clsFile::startsWith($sAbsolutePath, CORE_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(CORE_PATH) + 1);
				}
				else
				{
					$sRelativePath = $sAbsolutePath;
				}

				$sIncludePath = self::getAbsolutePath($sRelativePath, true);

				if($sIncludePath)
				{
					return $sIncludePath;
				}
			}

			clsDebug::error('Cannot detect include: ' . $sAbsolutePath, __FILE__, __LINE__);
			clsDebug::quit('File not found: ' . $sAbsolutePath, __FILE__, __LINE__);
		}

		public static function getLabel(array|string $sFilePath)
		{
			$sFileName = self::getName($sFilePath, true);

			if($iOffset = clsString::getOffset($sFileName, '.'))
			{
				$sFileName = clsString::getSubstring($sFileName, 0, $iOffset);
			}

			if(clsString::getOffset($sFileName, ' ') === false)
			{
				if(clsString::getOffset($sFileName, '_') !== false)
				{
					$sFileName = clsString::replace('_', ' ', $sFileName);
				}
				elseif(clsString::getOffset($sFileName, '-') !== false)
				{
					$sFileName = clsString::replace('-', ' ', $sFileName);
				}
			}

			return $sFileName;
		}

		public static function getMime(string $sFilePath, bool $bForceAttachment = false)
		{
			$sExtension = self::getExtension($sFilePath);
			$sMime = 'application/octet-stream';
			// $sMime = 'application/force-download';

			switch($sExtension)
			{
				case 'asf' : $sMime = 'video/x-ms-asf'; break;
				case 'asx' : $sMime = 'video/x-ms-asf'; break;
				case 'avi' : $sMime = 'video/avi'; break;
				case 'css' : $sMime = 'text/css'; break;
				case 'dv' : $sMime = 'video/x-dv'; break;
				case 'dvi' : $sMime = 'application/x-dvi'; break;
				case 'gif' : $sMime = 'image/gif'; break;
				case 'ico' : $sMime = 'image/x-icon'; break;
				case 'jfif' : $sMime = 'image/jpeg'; break;
				case 'jpe' : $sMime = 'image/jpeg'; break;
				case 'jpeg' : $sMime = 'image/jpeg'; break;
				case 'jpg' : $sMime = 'image/jpeg'; break;
				case 'js' : $sMime = 'text/javascript'; break;
				case 'mov' : $sMime = 'video/quicktime'; break;
				case 'mpeg' : $sMime = 'video/mpeg'; break;
				case 'otf' : $sMime = 'font/otf'; break;
				case 'png' : $sMime = 'image/png'; break;
				case 'qif' : $sMime = 'image/x-quicktime'; break;
				case 'qt' : $sMime = 'video/quicktime'; break;
				case 'qtc' : $sMime = 'video/x-qtc'; break;
				case 'qti' : $sMime = 'image/x-quicktime'; break;
				case 'qtif' : $sMime = 'image/x-quicktime'; break;
				case 'rf' : $sMime = 'image/vnd.rn-realflash'; break;
				case 'svg' : $sMime = 'image/svg+xml'; break;
				case 'swf' : $sMime = 'application/x-shockwave-flash'; break;
				case 'tif' : $sMime = 'image/tiff'; break;
				case 'tiff' : $sMime = 'image/tiff'; break;
				case 'ttf' : $sMime = 'font/ttf'; break;
				case 'webp' : $sMime = 'image/webp'; break;
				case 'woff' : $sMime = 'font/woff'; break;
				case 'woff2' : $sMime = 'font/woff2'; break;
				case 'xml' : $sMime = 'application/xml'; break;
			}

			if(!$bForceAttachment && ($sMime == 'application/octet-stream')) // Find pretty mimes of documents
			{
				switch($sExtension)
				{
					case 'css' : $sMime = 'text/css'; break;
					case 'csv' : $sMime = 'text/csv'; break;
					case 'doc' : $sMime = 'application/msword'; break;
					case 'docx' : $sMime = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'; break;
					case 'html' : $sMime = 'text/html'; break;
					case 'json' : $sMime = 'application/json'; break;
					case 'odp' : $sMime = 'application/vnd.oasis.opendocument.presentation'; break;
					case 'ods' : $sMime = 'application/vnd.oasis.opendocument.spreadsheet'; break;
					case 'odt' : $sMime = 'application/vnd.oasis.opendocument.text'; break;
					case 'pdf' : $sMime = 'application/pdf'; break;
					case 'ppt' : $sMime = 'application/vnd.ms-powerpoint'; break;
					case 'pptx' : $sMime = 'application/vnd.openxmlformats-officedocument.presentationml.presentation'; break;
					case 'rtf' : $sMime = 'application/rtf'; break;
					case 'txt' : $sMime = 'text/plain'; break;
					case 'vsd' : $sMime = 'application/vnd.visio'; break;
					case 'xls' : $sMime = 'application/vnd.ms-excel'; break;
					case 'xlsx' : $sMime = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'; break;
					case 'xml' : $sMime = 'text/xml'; break;
				}
			}

			return $sMime;
		}

		public static function getHash(string $sFilePath)
		{
			if($sName = self::getName($sFilePath))
			{
				$aName = explode('.', $sName);
				$iCount = sizeof($aName);

				if($iCount > 2)
				{
					$sHash = $aName[$iCount - 2];

					if(strlen($sHash) >= 32)
					{
						return $sHash;
					}
				}
			}

			return '';
		}

		public static function getMask(string $sFilePath)
		{
			return self::getName($sFilePath, false, true);
		}

		public static function getName(array|string $sFilePath, bool $bRemoveExtension = false, bool $bRemoveHash = false)
		{
			if(($iOffset = clsString::getOffset($sFilePath, '?')) !== false)
			{
				$sFilePath = clsString::getSubstring($sFilePath, 0, $iOffset);
			}

			$sFilePath = clsString::replace('\\', '/', $sFilePath); // Windows fix

			$a = explode('/', $sFilePath);
			$sFileName = $a[sizeof($a) - 1];

			if($bRemoveExtension || $bRemoveHash)
			{
				$aFileName = explode('.', $sFileName);
				$sFileExtension = '';
				$sFileHash = '';

				$iSize = sizeof($aFileName);
				$iLength = clsString::getLength($aFileName[$iSize - 1]);

				// Find extension
				if(($iSize > 1) && ($iLength < 32))
				{
					$sFileExtension = array_pop($aFileName);

					$iSize--;
					$iLength = clsString::getLength($aFileName[$iSize - 1]);
				}

				// Find hash
				if(($iSize > 1) && ($iLength >= 32))
				{
					$sFileHash = array_pop($aFileName);
				}

				$sFileName = implode('.', $aFileName);

				if(!$bRemoveHash && $sFileHash)
				{
					$sFileName .= '.' . $sFileHash;
				}

				if(!$bRemoveExtension && $sFileExtension)
				{
					$sFileName .= '.' . $sFileExtension;
				}
			}

			return $sFileName;
		}

		// Translate absolute path to relative path (autodetect core/local)
		public static function getRelativePath(mixed $sAbsolutePath, bool $bVerifyPath = false, bool $bSlashLeft = false)
		{
			$sRelativePath = false;

			if(is_string($sAbsolutePath) && clsString::getLength($sAbsolutePath) && (clsString::getOffset($sAbsolutePath, './') === false) && (clsString::getOffset($sAbsolutePath, '.\\') === false))
			{
				$sAbsolutePath = clsString::replace('\\', '/', $sAbsolutePath);
				$sAbsolutePath = clsString::setRightSlash($sAbsolutePath, false);

				if(clsFile::startsWith($sAbsolutePath, DATA_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(DATA_PATH) - 5);
				}
				elseif(clsFile::startsWith($sAbsolutePath, TEMP_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(TEMP_PATH) - 5);
				}
				elseif(LOCAL_PATH && clsFile::startsWith($sAbsolutePath, LOCAL_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(LOCAL_PATH) + 1);
				}
				elseif(APPLICATION_PATH && clsFile::startsWith($sAbsolutePath, APPLICATION_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(APPLICATION_PATH) + 1);
				}
				elseif(clsFile::startsWith($sAbsolutePath, CORE_PATH . '/'))
				{
					$sRelativePath = clsString::getSubstring($sAbsolutePath, clsString::getLength(CORE_PATH) + 1);
				}
				else
				{
					$sRelativePath = clsString::setLeftSlash($sAbsolutePath, false);
				}

				if($bVerifyPath)
				{
					$sLocalPath = (LOCAL_PATH ?: CORE_PATH) . '/' . $sRelativePath;
					$sApplicationPath = (APPLICATION_PATH ?: CORE_PATH) . '/' . $sRelativePath;
					$sCorePath = CORE_PATH . '/' . $sRelativePath;

					if(is_file($sLocalPath) || is_file($sApplicationPath) || is_file($sCorePath))
					{
						// File exists
					}
					else
					{
						clsDebug::warning('Cannot find file: ' . $sRelativePath, __FILE__, __LINE__);
						return false;
					}
				}

				$sRelativePath = clsString::setLeftSlash($sRelativePath, $bSlashLeft);
			}

			return $sRelativePath;
		}

		public static function getSize(string $sFilePath, string|false $sUnit = false, int $iDecimals = 3)
		{
			$sFilePath = self::getAbsolutePath($sFilePath);

			if(self::isReadable($sFilePath))
			{
				$iSize = filesize($sFilePath);

				if(is_string($sUnit))
				{
					$sUnit = strtolower($sUnit);

					if(in_array($sUnit, ['bit']))
					{
						return round($iSize * 8, $iDecimals);
					}
					elseif(in_array($sUnit, ['byte', 'bytes']))
					{
						return round($iSize, $iDecimals);
					}
					elseif(in_array($sUnit, ['kb', 'kilobyte', 'kilobytes']))
					{
						return round($iSize / 1024, $iDecimals);
					}
					elseif(in_array($sUnit, ['mb', 'megabyte', 'megabytes']))
					{
						return round($iSize / 1048576, $iDecimals);
					}
					elseif(in_array($sUnit, ['gb', 'gigabyte', 'gigabytes']))
					{
						return round($iSize / 1073741824, $iDecimals);
					}
					elseif(in_array($sUnit, ['tb', 'terabyte', 'terabytes']))
					{
						return round($iSize / 1099511627776, $iDecimals);
					}
				}

				return $iSize;
			}

			return 0;
		}

		public static function getSvgData(string $sFilePath)
		{
			$sSvgData = clsFile::read($sFilePath);

			$sSearchStart = '<svg';
			$sSearchEnd = '</svg>';

			$iStart = clsString::getOffset($sSvgData, $sSearchStart);
			$iEnd = clsString::getOffset($sSvgData, $sSearchEnd);

			if(($iStart === false) || ($iEnd === false))
			{
				if(defined('DEBUG_MODE') && DEBUG_MODE)
				{
					clsDebug::quit('Cannot load SVG file: ' . $sFilePath, __FILE__, __LINE__);
				}

				return '';
			}
			else
			{
				$sSvgData = clsString::getSubstring($sSvgData, $iStart, $iEnd - $iStart + clsString::getLength($sSearchEnd));
				$sSvgData = clsString::replace("\r\n", "\n", $sSvgData);
				$sSvgData = clsString::replace("\r", "\n", $sSvgData);

				$aLines = explode("\n", $sSvgData);
				$aTrimmedLines = [];
				$sBuffer = '';

				foreach($aLines as $sLine)
				{
					$sLine = trim($sLine);

					if(clsString::getSubstring($sLine, 0, 1) == '<')
					{
						$aTrimmedLines[] = $sBuffer;
						$sBuffer = $sLine;
					}
					else
					{
						$sBuffer .= ($sBuffer ? ' ' : '') . $sLine;
					}
				}

				$aTrimmedLines[] = $sBuffer;


				$sData = '';

				foreach($aTrimmedLines as $sLine)
				{
					if($sLine)
					{
						if((clsString::getSubstring($sLine, 0, 1) == '<') && (clsString::getSubstring($sLine, -2, 2) == '/>'))
						{
							$a = explode(' ', clsString::getSubstring($sLine, 1));
							$sData .= $sLine . '</' . $a[0] . '>';
						}
						else
						{
							$sData .= $sLine;
						}
					}
				}

				$sData = clsString::replace('/>', '>', $sData);

				return $sData;
			}
		}

		public static function getTemp(string|false $sPrefix = false)
		{
			if(is_dir(TEMP_PATH . '/temp') && is_writable(TEMP_PATH . '/temp'))
			{
				do
				{
					$sDestinationPath = TEMP_PATH . '/temp/' . clsRandom::getCode(64);
				}
				while(is_file($sDestinationPath));

				return $sDestinationPath;
			}
			else
			{
				clsDebug::quit('Cannot find /temp/temp/ folder.', __FILE__, __LINE__);
			}

			if($sPrefix === false)
			{
				$sPrefix = strtoupper(md5(__FILE__ . time()));
			}

			return tempnam(sys_get_temp_dir(), $sPrefix);
		}

		public static function getTime(string $sFilePath, string|false $sDateFormat = false)
		{
			$sFilePath = self::getAbsolutePath($sFilePath);

			if($sDateFormat)
			{
				return date($sDateFormat, filemtime($sFilePath));
			}
			else
			{
				return filemtime($sFilePath);
			}
		}

		public static function getTitle(array|string $sFilePath)
		{
			$sFileName = self::getName($sFilePath, true);
			$sFileTitle = clsString::replace('_', ' ', $sFileName);

			if($iOffset = clsString::getOffset($sFileTitle, '.'))
			{
				$sFileTitle = clsString::getSubstring($sFileTitle, 0, $iOffset);
			}

			if(clsString::getOffset($sFileTitle, ' ') === false)
			{
				$sFileTitle = clsString::replace('-', ' ', $sFileTitle);
			}

			$sFileTitle = ucwords($sFileTitle);

			return $sFileTitle;
		}

		public static function getType(string $sFilePath)
		{
			if(clsSyntax::isAudioFile($sFilePath))
			{
				return 'audio';
			}
			elseif(clsSyntax::isDocumentFile($sFilePath))
			{
				return 'document';
			}
			elseif(clsSyntax::isFlashFile($sFilePath))
			{
				return 'flash';
			}
			elseif(clsSyntax::isImageFile($sFilePath))
			{
				return 'image';
			}
			elseif(clsSyntax::isSystemFile($sFilePath))
			{
				return 'system';
			}
			elseif(clsSyntax::isVideoFile($sFilePath))
			{
				return 'video';
			}

			return 'unknown';
		}

		public static function hasExtension(mixed $sFile)
		{
			if($sFile && is_string($sFile))
			{
				if($aFile = explode('.', $sFile))
				{
					if(sizeof($aFile) > 1)
					{
						$sFileExtension = array_pop($aFile);
						return in_array($sFileExtension, explode('|', FILE_EXTENSIONS_UPLOAD));
					}
				}
			}

			return false;
		}

		// See if file is placed in core
		public static function isCore(string $sRelativePath)
		{
			$sRelativePath = clsString::setLeftSlash($sRelativePath, true);
			return is_file(CORE_PATH . $sRelativePath);
		}

		// See if file exists in local or static
		public static function isCoreOrLocal(string $sRelativePath)
		{
			return (self::isCore($sRelativePath) || self::isLocal($sRelativePath));
		}

		public static function isHardware(string $sFilePath, string|false $sHardware = false)
		{
			$aAllHardware = ['computer', 'phone', 'tablet'];

			if($sHardware === false)
			{
				$sHardware = clsBrowser::getHardware();
			}

			if(clsString::getOffset($sFilePath, '.' . $sHardware . '.') !== false)
			{
				// Valid for hardware
				return true;
			}
			else
			{
				foreach($aAllHardware as $sHardware)
				{
					if(clsString::getOffset($sFilePath, '.' . $sHardware . '.') !== false)
					{
						// Invalid for hardware
						return false;
					}
				}
			}

			// Hardware independent
			return true;
		}

		public static function isHidden(string $sFilePath)
		{
			$sFileName = self::getName($sFilePath);
			$sFirstChar = clsString::getSubstring($sFileName, 0, 1);

			return (in_array($sFirstChar, ['.', '_', '-']) == true);
		}

		// See if file is placed local
		public static function isLocal(string $sRelativePath)
		{
			$sRelativePath = clsString::setLeftSlash($sRelativePath, true);
			return LOCAL_PATH && is_file(LOCAL_PATH . $sRelativePath);
		}

		// See if file exists in local or static
		public static function isLocalOrCore(string $sRelativePath)
		{
			return (self::isLocal($sRelativePath) || self::isCore($sRelativePath));
		}

		public static function isPlatform(string $sFilePath, string $sPlatform)
		{
			if(clsString::getOffset($sFilePath, '.' . $sPlatform . '.') !== false)
			{
				// For current platform
				return true;
			}

			$aAllPlatforms = ['computer', 'phone', 'tablet'];

			foreach($aAllPlatforms as $sPlatform)
			{
				if(clsString::getOffset($sFilePath, '.' . $sPlatform . '.') !== false)
				{
					// For other platform
					return false;
				}
			}

			// Platform independant
			return true;
		}

		public static function isReadable(string $sFilePath)
		{
			$sFilePath = self::getAbsolutePath($sFilePath);

			if($sFilePath && is_file($sFilePath))
			{
				return (is_readable($sFilePath) ? true : false);
			}

			return false;
		}

		public static function isResizable(string $sFilePath)
		{
			if($sExtension = self::getExtension($sFilePath))
			{
				return in_array($sExtension, ['gif', 'jpeg', 'jpg', 'png', 'webp']);
			}

			return false;
		}

		public static function isWritable(string $sFilePath)
		{
			$sFilePath = self::getAbsolutePath($sFilePath);

			if($sFilePath && is_file($sFilePath))
			{
				return (is_writable($sFilePath) ? true : false);
			}

			return false;
		}

		// Load a PHP file, providing upto 10 arguments, without the worry of overwriting existing variables
		// Output is received via a 'return [any string]', or caught via 'output buffering' (ob) functions
		public static function load(string $sFilePath, $_____aParams = [])
		{
			$_____sFilePath = self::getAbsolutePath($sFilePath, true);
			$_____sFileData = '';

			if(!is_file($_____sFilePath))
			{
				clsDebug::warning('File not found: ' . $sFilePath, __FILE__, __LINE__);
				return '';
			}

			if(is_array($_____aParams))
			{
				foreach($_____aParams as $k => $v)
				{
					${$k} = $v;
				}

				if(!isset($aParams))
				{
					$aParams = $_____aParams;
				}
			}

			if($_____sFilePath)
			{
                if(strcasecmp(clsString::getSubstring($_____sFilePath, -9, 9), '.html.php') === 0)
                {
                    ob_start();

                    $_____sFileData = include($_____sFilePath);

                    if($_____sFileData === 1)
                    {
                        if(ob_get_length())
                        {
                            $_____sFileData = ob_get_contents();
                        }
                        else
                        {
                            $_____sFileData = '';
                        }
                    }

                    ob_end_clean();
                }
				elseif(strcasecmp(clsString::getSubstring($_____sFilePath, -4, 4), '.php') !== 0)
				{
					$_____sFileData = clsFile::read($_____sFilePath);

					if(clsString::getOffset($_____sFileData, '<?php') !== false)
					{
						// Detect invalid open tags
						if(ini_get('short_open_tag'))
						{
							$aMatches = [];
							preg_match_all('/<\?([a-zA-Z]*)/', $_____sFileData, $aMatches);

							foreach($aMatches[1] as $v)
							{
								if(strcasecmp($v, 'php') !== 0)
								{
									die('Error in file: ' . $_____sFilePath . '.' . CRLF . 'File contains invalid PHP syntax (It uses "<' . '?" instead of "<' . '?php").');
								}
							}
						}

						ob_start();

						$_____sFileData = include($_____sFilePath);

						if($_____sFileData === 1)
						{
							if(ob_get_length())
							{
								$_____sFileData = ob_get_contents();
							}
							else
							{
								$_____sFileData = '';
							}
						}

						ob_end_clean();
					}
				}
				else
				{
					// Include file
					$_____sFileData = include($_____sFilePath);

					if($_____sFileData === 1)
					{
						$_____sFileData = '';
					}
				}
			}
			elseif(class_exists('clsDebug', false))
			{
				clsDebug::warning('Cannot load file: ' . $sFilePath, __FILE__, __LINE__);
			}

			return $_____sFileData;
		}

		public static function move(string $sSourcePath, string $sDestinationPath)
		{
			$sSourcePath = self::getAbsolutePath($sSourcePath);
			$sDestinationPath = self::getAbsolutePath($sDestinationPath);

			clsFolder::create(self::getFolder($sDestinationPath));

			if(rename($sSourcePath, $sDestinationPath))
			{
				@chmod($sDestinationPath, 0777);
				return true;
			}

			return false;
		}

		public static function output(string $sFilePath, string|false|null $sFileMask = false, bool $bForceDownload = false, bool $bCache = false, ?bool $bGzip = null)
		{
			// Files to display inline
			$aInlineFiles = explode('|', FILE_EXTENSIONS_INLINE);
			$aGzipFiles = [];

			if(defined('FILE_EXTENSIONS_GZIP'))
			{
				$aGzipFiles = explode('|', FILE_EXTENSIONS_GZIP);
			}

			if((clsString::getOffset($sFilePath, LF) === false) && is_file($sFilePath)) // FilePath?
			{
				$sFileExtension = self::getExtension($sFilePath);
				$sFileMime = self::getMime($sFilePath, $bForceDownload);
				$sFileName = self::getName($sFilePath, false, true);
				$iFileSize = self::getSize($sFilePath);
				$sFileData = false;

				if($sFileMask === false)
				{
					$sFileMask = $sFileName;
				}
			}
			elseif($sFileMask) // FileData?
			{
				$sFileExtension = self::getExtension($sFileMask);
				$sFileMime = self::getMime($sFileMask, $bForceDownload);
				$sFileData = $sFilePath;
				$sFilePath = false;

				$iFileSize = clsString::getLength($sFileData);

				if(strpos($sFileMask, '.') === false)
				{
					$sFileMask = '';
				}
			}
			else
			{
				echo 'File not found';
				exit;
			}

			if(!in_array($sFileExtension, $aInlineFiles))
			{
				$bForceDownload = true;
			}

			if(is_null($bGzip) && !empty($iFileSize))
			{
				$bGzip = in_array($sFileExtension, $aGzipFiles) && ($iFileSize < 10485760); // Up to 10 MB
			}

			if($bCache)
			{
				header('Expires: ' . gmdate('D, d M Y H:i:s ', TIMESTAMP_P1Y) . 'GMT');
				header('Cache-Control: max-age=31536000');
				header('Pragma: public');
			}
			else
			{
				header('Expires: 0');
				header('Cache-Control: no-store, no-cache, max-age=0, must-revalidate, proxy-revalidate post-check=0, pre-check=0');
			}

			// Output file
			if($bForceDownload)
			{
				header('Content-Type: application/force-download');
				header('Content-Type: application/octet-stream');
				header('Content-Type: application/download');
				header('Content-Disposition: attachment' . (empty($sFileMask) ? '' : '; filename="' . $sFileMask . '"'));
			}
			else
			{
				header('Content-Type: ' . $sFileMime);
				header('Content-Disposition: inline' . (empty($sFileMask) ? '' : '; filename="' . $sFileMask . '"'));
			}

			if($bGzip)
			{
				if($sFileData === false)
				{
					$sFileData = file_get_contents($sFilePath);
				}

				require_once('php/gzip.cls.php');
				list($aHeaders, $sFileData) = clsGzip::compress($sFileData);

				// Send additional headers
				foreach($aHeaders as $sHeader)
				{
					header($sHeader);
				}

				header('Content-Length: ' . strlen($sFileData));
			}
			else
			{
				header('Content-Length: ' . $iFileSize);
			}

			header('Content-Transfer-Encoding: binary');

			if(!empty($sFileMask))
			{
				header('X-File-Source: ' . $sFileMask);
			}

			if($sFileData === false)
			{
				readfile($sFilePath);
			}
			else
			{
				echo $sFileData;
			}

			exit;
		}

		public static function parseLines(string $sFilePath, string $sParseFunction)
		{
			$iLineCount = 0;

			if($oHandler = fopen($sFilePath, 'r'))
			{
				while(($sLine = fgets($oHandler)) !== false)
				{
					$iLineCount++;
					call_user_func($sParseFunction, $sLine, $iLineCount);
				}

				fclose($oHandler);
			}
			else
			{
				clsDebug::quit('Cannot read file: ' . $sFilePath, __FILE__, __LINE__);
			}

			return $iLineCount;
		}

		public static function read(string $sFilePath)
		{
			$sFilePath = self::getAbsolutePath($sFilePath);

			if(self::isReadable($sFilePath))
			{
				return file_get_contents($sFilePath);
			}

			return '';
		}

		public static function removeExtension(mixed $sFile)
		{
			if($sFile && is_string($sFile))
			{
				if($aFile = explode('.', $sFile))
				{
					if(sizeof($aFile) > 1)
					{
						$sFileExtension = array_pop($aFile);

						if(in_array($sFileExtension, explode('|', FILE_EXTENSIONS_UPLOAD)))
						{
							return implode('.', $aFile);
						}
					}
				}
			}

			return $sFile;
		}

		public static function scrape(string $sRemoteUrl, string|false $sFilePath = false, bool $bDebug = false)
		{
			return clsHttp::scrape($sRemoteUrl, $sFilePath, false, ['debug' => $bDebug]);
		}

		public static function setHash(string $sFile, string|false $sHash = false)
		{
			return self::setCode($sFile, $sHash);
		}

		// Manage lockfile
		public static function setLock(string $sFilePath, int|false $iTimestamp = false)
		{
			if(($iTimestamp === false) || ($iTimestamp <= 0))
			{
				self::delete($sFilePath);

				return true;
			}

			if($iTimestamp < 100000)
			{
				$iTimestamp = time() - $iTimestamp;
			}

			if(self::isReadable($sFilePath) == false) // Create a new lockfile
			{
				touch($sFilePath);
				@chmod($sFilePath, 0777);

				return true;
			}
			elseif($iTimestamp && (filemtime($sFilePath) < $iTimestamp)) // Override lockfile when it's too old
			{
				touch($sFilePath);
				@chmod($sFilePath, 0777);

				return true;
			}

			return false;
		}

		public static function startsWith(string $sFilePath, string $sRootPath)
		{
			$sFilePath = clsString::replace('\\', '/', $sFilePath);
			$sRootPath = clsString::replace('\\', '/', $sRootPath);

			return clsString::startsWith($sFilePath, $sRootPath);
		}

		public static function toZip(array|string $sSourcePath, string $sDestinationPath, string $sZipPath = '')
		{
			if(is_array($sSourcePath))
			{
				$aFiles = $sSourcePath;
			}
			else
			{
				$aFiles = [$sSourcePath];
			}

			$bOutput = false;

			if((clsString::getOffset($sDestinationPath, '/') === false) && (clsString::getOffset($sDestinationPath, '\\') === false))
			{
				$bOutput = true;
				$sOutputFileName = $sDestinationPath;
				$sDestinationPath = self::getTemp();
			}

			$oZipArchive = new ZipArchive();
			$oZipArchive->open($sDestinationPath, ZIPARCHIVE::CREATE);

			if(clsString::getLength($sZipPath))
			{
				$a = explode('/', clsString::replace('\\', '/', $sZipPath));
				$s = '';

				foreach($a as $k => $v)
				{
					if(clsString::getLength($v))
					{
						$s .= ($s ? '/' : '') . $v;
						// $oZipArchive->addEmptyDir($s);
					}
				}

				$sZipPath = $s . ($s ? '/' : '');
			}

			foreach($aFiles as $k => $v)
			{
				if(is_array($v))
				{
					if(isset($v['path'], $v['name']))
					{
						$sFileName = $v['name'];
						$sFilePath = $v['path'];
					}
					else
					{
						continue;
					}
				}
				else
				{
					$sFileName = basename($v);
					$sFilePath = $v;
				}

				if(is_file($sFilePath))
				{
					$sRelativePath = $sZipPath . $sFileName;
					$oZipArchive->addFile($sFilePath, $sRelativePath);
				}
			}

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

		public static function truncate(string $sFilePath)
		{
			$sFilePath = self::getAbsolutePath($sFilePath);
			return self::write($sFilePath, '');
		}

		// Unzip a ZIP archive
		// Use $aEntryPaths to unzip specific files and folders from the archive file.
		public static function unzip(string $sSourceFile, string $sDestinationPath, bool $bCreateZipFolder = false, array|false $aEntryPaths = false, bool $bOverrideFiles = true)
		{
			// See if source is a valid .ZIP file
			if(!is_file($sSourceFile))
			{
				echo '<b>ZIP Error</b><br>Invalid archive: ' . $sSourceFile . '<br>File not found.';
				exit;
			}
			elseif(strcasecmp(clsString::getSubstring($sSourceFile, -4, 4), '.zip') !== 0)
			{
				echo '<b>ZIP Error</b><br>Invalid archive: ' . $sSourceFile . '<br>File extension should be ".zip"';
				exit;
			}

			clsFolder::create($sDestinationPath);

			if(!is_dir($sDestinationPath) || !is_writable($sDestinationPath))
			{
				echo '<b>ZIP Error</b><br>Invalid destination path: ' . $sDestinationPath;
				exit;
			}

			if($bCreateZipFolder)
			{
				// Use filename as foldername, 'archive.zip' will append '/archive' to the destination path
				$sDestinationPath .= '/' . self::getName($sSourceFile, true);
			}

			if(class_exists('ZipArchive'))
			{
				$oArchive = new ZipArchive();

				if($oArchive->open($sSourceFile) === true)
				{
					$oArchive->extractTo($sDestinationPath);
					$oArchive->close();
				}
				else
				{
					echo '<b>ZIP Error</b><br>Cannot extract ' . $sEntryName . ' from archive ' . $sSourceFile;
					exit;
				}
			}
			elseif($oArchive = zip_open($sSourceFile))
			{
				// Set time limit to unzip all data (or script will timeout)
				set_time_limit(600);

				// Create destination folder
				self::_unzip_createFolders($sDestinationPath);

				// For each file in the ZIP-archive
				while($oArchiveEntry = zip_read($oArchive))
				{
					// Find entry name (eg. my/file/here.gif)
					$sEntryName = zip_entry_name($oArchiveEntry);
					$bUnzipEntry = true;

					if($aEntryPaths && is_array($aEntryPaths))
					{
						$bUnzipEntry = false;

						foreach($aEntryPaths as $k => $v)
						{
							if(clsString::getOffset($sEntryName, $v) === 0)
							{
								$bUnzipEntry = true;
							}
						}
					}

					if($bUnzipEntry)
					{
						// The name of the file to save on the disk
						$sEntryPath = $sDestinationPath . '/' . $sEntryName;

						if(clsString::getSubstring($sEntryPath, -1, 1) == '/') // Folder
						{
							self::_unzip_createFolders($sDestinationPath . '/' . clsString::getSubstring($sEntryName, 0, -1));
						}
						elseif(($bOverrideFiles === true) || !is_file($sEntryPath))
						{
							$iSlashPosition = strrpos($sEntryName, '/');

							// Entry should be placed within a subfolder
							if($iSlashPosition !== false)
							{
								// Create destination folder
								self::_unzip_createFolders($sDestinationPath . '/' . clsString::getSubstring($sEntryName, 0, $iSlashPosition));
							}

							// Open the entry
							if(zip_entry_open($oArchive, $oArchiveEntry, 'r'))
							{
								// Get the content of the zip entry
								$sFileData = zip_entry_read($oArchiveEntry, zip_entry_filesize($oArchiveEntry));

								if(file_put_contents($sEntryPath, $sFileData) === false)
								{
									echo '<b>ZIP Error</b><br>Cannot save ' . $sEntryName . ' to ' . $sEntryPath;
									exit;
								}
								else
								{
									@chmod($sEntryPath, 0777);
								}

								// Close the entry
								zip_entry_close($oArchiveEntry);
							}
							else
							{
								echo '<b>ZIP Error</b><br>Cannot extract ' . $sEntryName . ' from archive ' . $sSourceFile;
								exit;
							}
						}
					}
				}

				// Close the zip-file
				zip_close($oArchive);
			}
			else
			{
				echo '<b>ZIP Error</b><br>Cannot open ' . $sSourceFile . '<br>File is not a valid archive.';
				exit;
			}

			return $sDestinationPath;
		}

		public static function _unzip_createFolders(string $sFolderPath)
		{
			if(!is_dir($sFolderPath))
			{
				$iSlashPosition = strrpos($sFolderPath, '\\');

				if($iSlashPosition !== false) // Windows
				{
					$aDirectories = explode('/', clsString::getSubstring($sFolderPath, $iSlashPosition + 1));
					$sFolderPath = clsString::getSubstring($sFolderPath, 0, $iSlashPosition + 1);
				}
				else // Unix
				{
					$aDirectories = explode('/', $sFolderPath);
					$sFolderPath = '/';

					array_pop($aDirectories);
				}

				foreach($aDirectories as $sDirectory)
				{
					$sFolderPath .= $sDirectory;

					if(!is_dir($sFolderPath))
					{
						if(@mkdir($sFolderPath, 0777))
						{
							@chmod($sFolderPath, 0777);
						}
						else
						{
							echo '<b>ZIP Error</b><br>Cannot create folder: ' . $sFolderPath;
							exit;
						}
					}

					$sFolderPath .= '/';
				}
			}

			return true;
		}

		public static function useFile(string $sFilePath, int|false $iTimestamp = false, int $iMinBytes = 0)
		{
			if(is_file($sFilePath)) // See if file exists
			{
				if(($iMinBytes <= 0) || (filesize($sFilePath) >= $iMinBytes)) // See if file has enough content
				{
					if($iTimestamp) // Validate timestamp
					{
						if(filemtime($sFilePath) <= $iTimestamp) // File to old
						{
							return false;
						}
					}

					return true;
				}
			}

			return false;
		}

		public static function write(string $sFilePath, string $sData)
		{
			$sFilePath = self::getAbsolutePath($sFilePath);
			clsFolder::create(self::getFolder($sFilePath));

			touch($sFilePath);
			@chmod($sFilePath, 0777);

			if(file_put_contents($sFilePath, $sData))
			{
				return true;
			}

			return false;
		}
	}
