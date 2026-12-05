<?php

	/*
		Class to controll DATA, TEMP and UPLOADED files
	*/

	class clsMedia
	{
		public static function getDataInfo(mixed $sFile, bool $bValidate = true)
		{
			$aInfo = null;

			if(is_string($sFile))
			{
				$sDataPath = self::getDataPath($sFile, $bValidate, true);

				if($sDataPath)
				{
					$aInfo = array(
						'mask' => clsFile::getName($sDataPath, false, true),
						'name' => clsFile::getName($sDataPath),
						'path' => $sDataPath,
						'relative_path' => self::getDataPath($sFile, $bValidate, false),
						'size' => clsFile::getSize($sDataPath),
						'upload' => false,
						'url' => self::getDataUrl($sDataPath),
					);
				}
			}

			return $aInfo;
		}

		public static function getDataPath(mixed $sFile, bool $bValidate = true, bool $bAbsolutePath = true)
		{
			$sAbsolutePath = null;
			$sRelativePath = null;

			if(is_string($sFile))
			{
				if(clsString::startsWith($sFile, DATA_PATH . '/'))
				{
					$sAbsolutePath = $sFile;
					$sRelativePath = substr($sFile, strlen(DATA_PATH) - 5);
				}
				elseif(clsString::startsWith($sFile, '/data/'))
				{
					$sAbsolutePath = DATA_PATH . substr($sFile, 5);
					$sRelativePath = $sFile;
				}

				if($sAbsolutePath && (!$bValidate || is_file($sAbsolutePath)))
				{
					return ($bAbsolutePath ? $sAbsolutePath : $sRelativePath);
				}
			}

			return null;
		}

		public static function getDataUrl(mixed $sFile, bool $bValidate = true)
		{
			if(is_string($sFile))
			{
				if(clsString::startsWith($sFile, DATA_PATH . '/'))
				{
					$sUrl = ROOT_URL . substr($sFile, strlen(DATA_PATH) - 5);

					if(!$bValidate || is_file($sFile))
					{
						return $sUrl;
					}
				}
				elseif(clsString::startsWith($sFile, '/data/'))
				{
					$sUrl = ROOT_URL . $sFile;
					$sFile = DATA_PATH . substr($sFile, 5);

					if(!$bValidate || is_file($sFile))
					{
						return $sUrl;
					}
				}
			}

			return null;
		}

		public static function getFileInfo(mixed $sFile, bool $bValidate = true)
		{
			$aInfo = null;

			if(is_string($sFile))
			{
				if(self::isData($sFile, $bValidate))
				{
					$aInfo = self::getDataInfo($sFile);
				}
				elseif(self::isTemp($sFile, $bValidate))
				{
					$aInfo = self::getTempInfo($sFile);
				}
				elseif(self::isUpload($sFile, $bValidate))
				{
					$aInfo = self::getUploadInfo($sFile);
				}
			}

			return $aInfo;
		}

		public static function getFilePath(mixed $sFile, bool $bValidate = true, bool $bAbsolutePath = true)
		{
			$sAbsolutePath = null;
			$sRelativePath = null;

			if(is_string($sFile))
			{
				if(self::isData($sFile, $bValidate))
				{
					return self::getDataPath($sFile, $bValidate, $bAbsolutePath);
				}
				elseif(self::isTemp($sFile, $bValidate))
				{
					return self::getTempPath($sFile, $bValidate, $bAbsolutePath);
				}
				elseif(self::isUpload($sFile, $bValidate))
				{
					return self::getUploadPath($sFile, $bValidate, $bAbsolutePath);
				}
			}

			return null;
		}

		public static function getFileUrl(mixed $sFile, bool $bValidate = true)
		{
			if(is_string($sFile))
			{
				if(clsString::startsWith($sFile, DATA_PATH . '/'))
				{
					$sUrl = ROOT_URL . substr($sFile, strlen(DATA_PATH) - 5);

					if(!$bValidate || is_file($sFile))
					{
						return $sUrl;
					}
				}
				elseif(clsString::startsWith($sFile, '/data/'))
				{
					$sUrl = ROOT_URL . $sFile;
					$sFile = DATA_PATH . substr($sFile, 5);

					if(!$bValidate || is_file($sFile))
					{
						return $sUrl;
					}
				}
			}

			return null;
		}

		public static function getTempInfo(mixed $sFile, bool $bValidate = true)
		{
			$aInfo = null;

			if(is_string($sFile))
			{
				$sTempPath = self::getTempPath($sFile, $bValidate, true);

				if($sTempPath)
				{
					$aInfo = array(
						'mask' => clsFile::getName($sTempPath, false, true),
						'name' => clsFile::getName($sTempPath),
						'path' => $sTempPath,
						'relative_path' => self::getTempPath($sFile, $bValidate, false),
						'size' => clsFile::getSize($sTempPath),
						'upload' => false,
						'url' => false,
					);
				}
			}

			return $aInfo;
		}

		public static function getTempPath(mixed $sFile, bool $bValidate = true, bool $bAbsolutePath = true)
		{
			$sAbsolutePath = null;
			$sRelativePath = null;

			if(is_string($sFile))
			{
				if(clsString::startsWith($sFile, TEMP_PATH . '/'))
				{
					$sAbsolutePath = $sFile;
					$sRelativePath = substr($sFile, strlen(TEMP_PATH) - 5);
				}
				elseif(clsString::startsWith($sFile, '/temp/'))
				{
					$sAbsolutePath = TEMP_PATH . substr($sFile, 5);
					$sRelativePath = $sFile;
				}

				if($sAbsolutePath && (!$bValidate || is_file($sAbsolutePath)))
				{
					return ($bAbsolutePath ? $sAbsolutePath : $sRelativePath);
				}
			}

			return null;
		}

		public static function getTempUrl(string $sFile, bool $bValidate = true)
		{
			// Temp files are NEVER allowed to be viewed
			return null;
		}

		public static function getUploadInfo(mixed $sFile)
		{
			$aInfo = null;

			if(is_string($sFile) && clsSyntax::isAlphaNum($sFile))
			{
				$sDataPath = TEMP_PATH . '/uploads/' . $sFile . '.json';
				$sInfoPath = TEMP_PATH . '/uploads/' . $sFile . '.json';

				if(is_file($sDataPath) && is_file($sInfoPath))
				{
					$aInfo = json_decode(file_get_contents($sInfoPath), true);

					$aInfo['data_path'] = TEMP_PATH . '/uploads/' . $sFile . '.data';
					$aInfo['info_path'] = TEMP_PATH . '/uploads/' . $sFile . '.json';
					$aInfo['mask'] = $aInfo['name'];
					$aInfo['relative_path'] = '/temp/uploads/' . $sFile . '.data';
					$aInfo['upload'] = $sFile;
					$aInfo['url'] = false;
				}
			}

			return $aInfo;
		}

		public static function getUploadPath(mixed $sFile, bool $bValidate = true, bool $bAbsolutePath = true)
		{
			$sAbsolutePath = null;
			$sRelativePath = null;

			if(is_string($sFile))
			{
				if(self::isUpload($sFile))
				{
					$sAbsolutePath = TEMP_PATH . '/uploads/' . $sFile . '.data';
					$sRelativePath = $sFile . '.data';
				}

				if($sAbsolutePath && (!$bValidate || is_file($sAbsolutePath)))
				{
					return ($bAbsolutePath ? $sAbsolutePath : $sRelativePath);
				}
			}

			return null;
		}

		public static function getUploadUrl(string $sFile, bool $bValidate = true)
		{
			// Files in upload directory are NEVER allowed to be viewed
			return null;
		}



		public static function isData(string $sFile, bool $bValidate = true)
		{
			return (self::getDataPath($sFile, $bValidate) ? true : false);
		}

		public static function isFile(string $sFile, array|bool $bValidate = true)
		{
			return (self::getFilePath($sFile, $bValidate) ? true : false);
		}

		public static function isTemp(string $sFile, bool $bValidate = true)
		{
			return (self::getTempPath($sFile, $bValidate) ? true : false);
		}

		public static function isUpload(mixed $sFile, bool $bValidate = true)
		{
			if(is_string($sFile) && clsSyntax::isAlphaNum($sFile))
			{
				return is_file(TEMP_PATH . '/uploads/' . $sFile . '.data') && is_file(TEMP_PATH . '/uploads/' . $sFile . '.json');
			}
		}
	}
