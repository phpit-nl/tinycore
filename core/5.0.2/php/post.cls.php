<?php

	class clsPost
	{
		public static function allowCapture()
		{
			if(clsBrowser::isScript())
			{
				return false;
			}
			elseif(strpos(SELF_URL, '/api/'))
			{
				return false;
			}
			elseif(clsUrl::isScript(SELF_URL))
			{
				return false;
			}

			return true;
		}

		public static function doCapture(string $sRedirect, string|false $sUploadPath = false)
		{
			// Setup $_POST cache in session
			if(empty($_SESSION['__POST']))
			{
				$_SESSION['__POST'] = false;
			}


			// See if POST data is available
			if(sizeof($_POST) > 0)
			{
				$bCapture = self::allowCapture();

				// Store $_POST data in cache
				$_SESSION['__POST'] = $_POST;

				// Add session id to $_GET, so it will by added to the querystring when required.
				if(empty($_COOKIE[session_name()]))
				{
					if($bCapture)
					{
						if((clsString::getOffset(ROOT_URL, '://localhost') !== false) || (clsString::getOffset(ROOT_URL, '://127.0.0.1') !== false) || (clsString::getOffset(ROOT_URL, '://192.168.') !== false))
						{
							die('Your browser doesn\'t seem to accept cookies. Please allow the use of sessions to secure your identity and form data.<br>Note: You\'re browser doesn\'t seem to support cookies from localhost or local IP\'s?<br><br><a href="' . ROOT_URL . '">Continue</a>');
						}
						else
						{
							die('Your browser doesn\'t seem to accept cookies. Please allow the use of sessions to secure your identity and form data.<br><br><a href="' . ROOT_URL . '">Continue</a>');
						}
					}
				}

				if($sUploadPath && $bCapture) // Catch uploaded files
				{
					foreach($_FILES as $k => $v)
					{
						if(is_array($v['tmp_name'])) // Multiple files
						{
							$_SESSION['__POST'][$k] = [];

							for($i = 0; $i < sizeof($v['tmp_name']); $i++)
							{
								$aFile = ['name' => '', 'type' => '', 'tmp_name' => '', 'tmp_path' => $sUploadPath, 'error' => 0, 'size' => 0];

								if(isset($v['name'][$i]))
								{
									$aFile['name'] = $v['name'][$i];
								}

								if(isset($v['type'][$i]))
								{
									$aFile['type'] = $v['type'][$i];
								}

								if(isset($v['error'][$i]))
								{
									$aFile['error'] = $v['error'][$i];
								}

								if(isset($v['size'][$i]))
								{
									$aFile['size'] = $v['size'][$i];
								}

								if(is_uploaded_file($v['tmp_name'][$i]) && empty($v['error'][$i]))
								{
									$sTempName = clsRandom::getCode(64);

									if(move_uploaded_file($v['tmp_name'][$i], $sUploadPath . '/' . $sTempName . '.data'))
									{
										@chmod($sUploadPath . '/' . $sTempName . '.data', 0777);
										$aFile['tmp_name'] = $sTempName;

										// Create info file
										file_put_contents($sUploadPath . '/' . $sTempName . '.json', json_encode($aFile, JSON_UNESCAPED_UNICODE));
										@chmod($sUploadPath . '/' . $sTempName . '.json', 0777);
									}
									else
									{
										$aFile['error'] = 5;
									}

									$_SESSION['__POST'][$k][] = $aFile;
								}
								else
								{
									$_SESSION['__POST'][$k][] = $aFile;
								}
							}
						}
						else // Single file
						{
							if(is_uploaded_file($v['tmp_name']) && empty($v['error']))
							{
								$aFile = ['name' => '', 'type' => '', 'tmp_name' => '', 'tmp_path' => $sUploadPath, 'error' => 0, 'size' => 0];

								if(isset($v['name']))
								{
									$aFile['name'] = $v['name'];
								}

								if(isset($v['type']))
								{
									$aFile['type'] = $v['type'];
								}

								if(isset($v['error']))
								{
									$aFile['error'] = $v['error'];
								}

								if(isset($v['size']))
								{
									$aFile['size'] = $v['size'];
								}

								$sTempName = clsRandom::getCode(64);

								if(move_uploaded_file($v['tmp_name'], $sUploadPath . '/' . $sTempName . '.data'))
								{
									@chmod($sUploadPath . '/' . $sTempName . '.data', 0777);

									$v['tmp_name'] = $sTempName;

									// Create info file
									file_put_contents($sUploadPath . '/' . $sTempName . '.json', json_encode($v, JSON_UNESCAPED_UNICODE));
									@chmod($sUploadPath . '/' . $sTempName . '.json', 0777);
								}
								else
								{
									$aFile['error'] = 5;
								}

								$_SESSION['__POST'][$k] = $v;
							}
							else
							{
								$_SESSION['__POST'][$k] = $v;
							}
						}
					}
				}

				if($bCapture)
				{
					clsUrl::redirect($sRedirect);
				}
				else
				{
					$_POST = $_SESSION['__POST'];
					$_SESSION['__POST'] = false;
				}
			}
			elseif($_SESSION['__POST'])
			{
				// Load $_POST data from cache
				$_POST = $_SESSION['__POST'];
				$_SESSION['__POST'] = false;
			}
		}

		public static function get(array|string $aKeys, bool $bTrim = true, bool $bInt = false)
		{
			$xValue = clsArray::get($_POST, $aKeys, $bTrim, $bInt);
			return clsString::toUnicode($xValue);
		}

		public static function getAbs(array|string $aKeys, int $iDefaultValue = 0)
		{
			$xValue = clsArray::getAbs($_POST, $aKeys, $iDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getArray(array|string $aKeys, array $aDefaultValue = [], bool $bRebuild = false)
		{
			$xValue = clsArray::getArray($_POST, $aKeys, $aDefaultValue);

			if($bRebuild && is_array($xValue))
			{
				$xValue = clsArray::rebuild($xValue);
			}

			return clsArray::toUnicode($xValue);
		}

		public static function getBool(array|string $aKeys, bool $bDefaultValue = false)
		{
			$xValue = clsArray::getBool($_POST, $aKeys, $bDefaultValue);
			return $xValue;
		}

		public static function getBoolean(array|string $aKeys, bool $bDefaultValue = false)
		{
			$xValue = clsArray::getBool($_POST, $aKeys, $bDefaultValue);
			return $xValue;
		}

		public static function getButton(string $sButtonName)
		{
			return (array_key_exists($sButtonName, $_POST) || array_key_exists($sButtonName . '_x', $_POST));
		}

		public static function getCamelCase(array|string $aKeys, string $sDefaultValue = '')
		{
			if($sValue = clsArray::getSlug($_POST, $aKeys, $sDefaultValue))
			{
				return clsString::toCamelCase($sValue);
			}

			return $sDefaultValue;
		}

		public static function getCodes(array|string $aKeys, $xDefaultValue = [])
		{
			if($xValue = self::getText($aKeys, ''))
			{
				return clsString::getCodes($xValue);
			}

			return $xDefaultValue;
		}

		public static function getCsvstring(array|string $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getCsvstring($_POST, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getDate(array|string $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getDate($_POST, $aKeys, $sDefaultValue);
			return $xValue;
		}

		public static function getDateTime(array|string $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getDateTime($_POST, $aKeys, $sDefaultValue);
			return $xValue;
		}

		// Save file submitted by POST request to a given folder, returns generated file name.
		public static function getFile(string $sKey, string $sSavePath, array|false $aExtensions = false, string|false $sUploadPath = false)
		{
			return self::saveFile($sKey, $sSavePath, $aExtensions, $sUploadPath);
		}

		public static function getFirst(array|string $aKeys, $xDefaultValue = null)
		{
			$xValue = clsArray::getFirst($_POST, $aKeys, $xDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getFloat(array|string $aKeys, int $iDecimals = 6, float $fDefaultValue = 0.000)
		{
			$xValue = clsArray::getText($_POST, $aKeys, $fDefaultValue);

			if(is_string($xValue) && !is_empty($xValue))
			{
				return clsString::toFloat($xValue, $iDecimals);
			}

			return $fDefaultValue;
		}

		public static function getFloats(array|string $aKeys, array $aDefaultValue = [])
		{
			$xValue = clsArray::getArray($_POST, $aKeys, $aDefaultValue);

			$a = [];

			foreach($xValue as $v)
			{
				if(is_strnum($v) && clsSyntax::isFloat($v))
				{
					$a[] = clsString::toFloat($v, 8);
				}
			}

			return $a;
		}

		public static function getId(array|string $aKeys, ?int $iDefaultValue = null)
		{
			if($iId = self::getInt($aKeys, null))
			{
				if($iId > 0)
				{
					return $iId;
				}
			}

			return $iDefaultValue;
		}

		public static function getIds(array|string $aKeys, array $aDefaultValues = [])
		{
			$aResults = [];

			if($aIds = self::getIntegers($aKeys, $aDefaultValues))
			{
				foreach($aIds as $iId)
				{
					if($iId > 0)
					{
						$aResults[] = $iId;
					}
				}
			}

			return $aResults;
		}

		public static function getInt(array|string $aKeys, ?int $iDefaultValue = 0)
		{
			return clsArray::getInt($_POST, $aKeys, $iDefaultValue);
		}

		public static function getInteger(array|string $aKeys, int $iDefaultValue = 0)
		{
			return clsArray::getInteger($_POST, $aKeys, $iDefaultValue);
		}

		public static function getIntegers(array|string $aKeys, array $aDefaultValues = [])
		{
			$xValue = clsArray::getArray($_POST, $aKeys, $aDefaultValues);

			$a = [];

			foreach($xValue as $v)
			{
				if(is_numeric($v) && clsSyntax::isInt($v))
				{
					$a[] = intval($v);
				}
			}

			return $a;
		}

		public static function getKeywords(array|string $aKeys, int $iMinKeywordLength = 2, bool $bStrict = false)
		{
			if($sKeywords = clsArray::getText($_POST, $aKeys))
			{
				return clsString::getKeywords($sKeywords, $iMinKeywordLength, $bStrict);
			}

			return [];
		}

		public static function getLast(array|string $aKeys, $xDefaultValue = null)
		{
			$xValue = clsArray::getLast($_POST, $aKeys, $xDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getLowercase(array|string $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getLowercase($_POST, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getOption(array|string $aKeys, array $aOptions, $xDefaultValue = null)
		{
			$xValue = clsArray::getText($_POST, $aKeys);

			if($xValue !== '')
			{
				foreach($aOptions as $aOption)
				{
					if(is_array($aOption) && array_key_exists('value', $aOption))
					{
						if($aOption['value'] == $xValue)
						{
							return $aOption;
						}
					}
					elseif(is_string($aOption))
					{
						if($aOption == $xValue)
						{
							return $aOption;
						}
					}
					elseif(is_numeric($aOption))
					{
						if($aOption == $xValue)
						{
							return $aOption;
						}
					}
				}
			}

			return $xDefaultValue;
		}

		public static function getResource(array|string $aKeys, string $sResourceClass)
		{
			if($iRecordId = static::getId($aKeys))
			{
				return $sResourceClass::getResourceById($iRecordId);
			}

			return null;
		}

		public static function getResources(array|string $aKeys, string $sResourceClass, bool $bAutoIndex = false)
		{
			if($aRecordIds = static::getIds($aKeys))
			{
				return $sResourceClass::getResourcesByIds($aRecordIds, [], $bAutoIndex);
			}

			return [];
		}

		public static function getSlug(array|string $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getSlug($_POST, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getText(array|string $aKeys, ?string $sDefaultValue = '')
		{
			$xValue = clsArray::getText($_POST, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function getTime(array|string $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getTime($_POST, $aKeys, $sDefaultValue);
			return $xValue;
		}

		public static function getUppercase(array|string|int $aKeys, string $sDefaultValue = '')
		{
			$xValue = clsArray::getUppercase($_POST, $aKeys, $sDefaultValue);
			return clsString::toUnicode($xValue);
		}

		public static function isButton(array|string $sButtonName)
		{
			if(is_array($sButtonName))
			{
				foreach($sButtonName as $v)
				{
					if(self::getButton($v))
					{
						return true;
					}
				}

				return false;
			}

			return self::getButton($sButtonName);
		}

		public static function isEmpty(array|string $aKeys)
		{
			$xValue = clsArray::isEmpty($_POST, $aKeys);
			return $xValue;
		}

		public static function isForm(string $sFormName, bool $bProtection = false)
		{
			if(array_key_exists('_form', $_POST) && is_string($_POST['_form']) && (strcasecmp($_POST['_form'], $sFormName) === 0))
			{
				if($bProtection)
				{
					return clsFormBuilder::validateProtectionField($sFormName);
				}

				return true;
			}

			return false;
		}

		public static function isNull(array|string $aKeys)
		{
			$xValue = clsArray::isNull($_POST, $aKeys);
			return $xValue;
		}

		public static function isSigned()
		{
			$sSignatureDate = clsPost::getDate('_signature_date');
			$sSignaturePass = clsPost::getText('_signature_pass');

			$aSignatureDates = [
				date('Ymd', TIMESTAMP_M1D), // Yesterday
				TIMESTAMP_YMD,              // Today
				date('Ymd', TIMESTAMP_P1D), // Tomorrow
			];

			if($sSignatureDate && $sSignaturePass && in_array($sSignatureDate, $aSignatureDates))
			{
				return strcmp($sSignaturePass, clsString::toHash($sSignatureDate)) === 0;
			}

			return false;
		}

		public static function isUnicode(array|string $aKeys)
		{
			$xValue = clsArray::get($_POST, $aKeys);
			return clsSyntax::isUnicode($xValue);
		}

		// Save file submitted by POST request to a given folder, returns generated file name.
		public static function saveFile(string $sKey, string $sSavePath, array|false $aExtensions = false, bool $bFullHash = true)
		{
			$aData = false;

			if(array_key_exists($sKey, $_FILES))
			{
				$aData = $_FILES[$sKey];
			}
			else
			{
				clsDebug::warning('Field "' . $sKey . '" not found, or is not a file in $_POST', __FILE__, __LINE__);
				return false;
			}

			if(is_array($aData))
			{
				if(empty($aData['name']))
				{
					clsDebug::warning('File has no name.', __FILE__, __LINE__);
				}
				elseif(!empty($aData['error']))
				{
					clsDebug::warning('File was not succesfully uploaded to the server.', __FILE__, __LINE__);
				}
				elseif(strcmp($aData['error'], '4') === 0)
				{
					clsDebug::warning('No file was uploaded.', __FILE__, __LINE__);
					return false;
				}
				elseif(empty($aData['tmp_name']))
				{
					clsDebug::warning('File has no tmp_name.', __FILE__, __LINE__);
				}
				elseif(!is_uploaded_file($aData['tmp_name']))
				{
					clsDebug::warning('File was not found in temp upload folder.', __FILE__, __LINE__);
				}
				elseif(!clsSyntax::isFile($aData['name'], $aExtensions)) // Validates extension of uploaded file
				{
					clsDebug::warning('Uploaded file "' . $aData['name'] . '" has an invalid extension.', __FILE__, __LINE__);
				}
				elseif(!is_dir($sSavePath))
				{
					clsDebug::error('Folder "' . $sSavePath . '" does not exist.', __FILE__, __LINE__);
				}
				elseif(!is_writable($sSavePath))
				{
					clsDebug::error('Folder "' . $sSavePath . '" has no writing privileges.', __FILE__, __LINE__);
				}
				else
				{
					do
					{
						if($bFullHash)
						{
							$sFileName = clsRandom::getCode(32) . '.' . clsFile::getExtension($aData['name']);
						}
						else
						{
							$sFileName = clsFile::getName($aData['name'], true) . '.' . clsRandom::getCode(32) . '.' . clsFile::getExtension($aData['name']);
						}

						$sFilePath = $sSavePath . DS . $sFileName;
					}
					while(is_file($sFilePath));

					if(@move_uploaded_file($aData['tmp_name'], $sFilePath))
					{
						@chmod($sFilePath, 0777);
						return $sFileName;
					}
					else
					{
						clsDebug::warning('Cannot move file "' . $aData['name'] . '" to "' . $sFilePath . '".', __FILE__, __LINE__);
					}
				}
			}
			elseif($aData !== false)
			{
				clsDebug::warning('Field "' . $sKey . '" is not an array. Don\'t forget to add enctype="multipart/form-data" to your form!', __FILE__, __LINE__);
			}

			return false;
		}

		public static function saveSearch(bool $bReset = false)
		{
			if($bReset || empty($_SESSION['search']))
			{
				$_SESSION['search'] = ['query' => '', 'filters' => []];
			}

			if(clsPost::isForm('search'))
			{
				$_SESSION['search']['query'] = clsPost::getText('query');
				$_SESSION['search']['filters'] = clsPost::getArray('filters');
			}
			elseif(clsGet::getInt(['search', 'reset']))
			{
				$_SESSION['search']['query'] = '';
				$_SESSION['search']['filters'] = [];
			}
		}

		public static function toTable()
		{
			return clsArray::toTable($_POST, true);
		}

		public static function validateSignature(?array $aJson = null)
		{
			// Validate signature
			$sSignatureDate = clsPost::getText('_signature_date');
			$sSignaturePass = clsPost::getText('_signature_pass');

			if($sSignatureDate && $sSignaturePass)
			{
				if($sSignatureDate >= date('Ymd', strtotime('-2 Hours')))
				{
					if($sSignaturePass === clsString::toHash($sSignatureDate))
					{
						return $aJson ?? true;
					}
					else
					{
						clsJson::quit($aJson ?? [], 'INVALID_SIGNATURE', 'The request signature is invalid. Found: ' . $sSignaturePass . ', Expecting: ' . clsString::toHash($sSignatureDate), __FILE__, __LINE__);
					}
				}
				else
				{
					clsJson::quit($aJson ?? [], 'EXPIRED_SIGNATURE', 'The request signature has expired. Found: ' . $sSignatureDate . ', Expecting: ' . date('Ymd', strtotime('-2 Hours')), __FILE__, __LINE__);
				}
			}

			clsJson::quit($aJson ?? [], 'UNKNOWN_SIGNATURE', 'No signature date/pass found.', __FILE__, __LINE__);
		}
	}
