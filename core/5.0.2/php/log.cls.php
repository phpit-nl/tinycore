<?php

	class clsLog
	{
		protected static $iIndent;
		protected static $aMessages;
		protected static $bFileCreated;
		protected static $sFilePath;
		protected static $bDoSetup = true;

		public static function add(string $sType, object|array|string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			self::doSetup();

			if($bPrint)
			{
				print_r("\r\n\r\n");
				print_r($sText);
			}

			if(is_array($sText) || is_object($sText))
			{
				$sText = self::arrayToString($sText);
			}

			// Add message to debug queue
			self::$aMessages[] = array('type' => $sType, 'text' => $sText, 'file' => $sFile, 'line' => $iLine, 'indent' => self::$iIndent);

			// Write message to debug file
			self::writeToFile($sText, $sType, $sFile, $iLine);
			return true;
		}

		public static function doSetup()
		{
			if(self::$bDoSetup)
			{
				self::$bDoSetup = false;

				self::$iIndent = 0;
				self::$aMessages = [];

				self::$bFileCreated = false;
				self::$sFilePath = TEMP_PATH . '/logs/' . time() . ' (IP ' . $_SERVER['REMOTE_ADDR'] . ').log';

				// Cleanup logs older then 168 hour
				clsFolder::clean(TEMP_PATH . '/logs', 24, false);
			}
		}

		public static function getDebugMode()
		{
			if(defined('DEBUG_MODE'))
			{
				return DEBUG_MODE;
			}

			return 0;
		}

		public static function getFile()
		{
			self::doSetup();
			return self::$sFilePath;
		}

		public static function banned(object|array|string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			if(is_array($sText) || is_object($sText))
			{
				$sText = self::arrayToString($sText);
			}

			self::add('error', $sText, $sFile, $iLine, $bPrint);
			clsBrowser::setBan($sText, 3600);

			echo '<b>Error:</b> ' . $sText;
			exit;
		}

		public static function blank()
		{
			return self::add('', '', false, false, false);
		}

		public static function debug(string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			if(self::getDebugMode())
			{
				return self::add('debug', $sText, $sFile, $iLine, $bPrint);
			}
		}

		public static function error(string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			return self::add('error', $sText, $sFile, $iLine, $bPrint);
		}

		public static function notice(string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			return self::add('notice', $sText, $sFile, $iLine, $bPrint);
		}

		public static function quit(object|array|string $sText, string|false $sFile = false, string|int|false $iLine = false, bool $bPrint = false)
		{
			if(is_array($sText) || is_object($sText))
			{
				$sText = self::arrayToString($sText);
			}

			self::add('error', $sText, $sFile, $iLine, $bPrint);

			$sRedirectUrl = '';

			if(defined('ROOT_URL'))
			{
				$sRedirectUrl .= ROOT_URL;
			}

			if(!empty($_GET['core']['view']))
			{
				$sView = clsGet::getLowercase(array('core', 'view'));
				$sRedirectUrl .= '/index.php?core[view]=' . $sView;
			}
			elseif(empty($sRedirectUrl))
			{
				$sRedirectUrl .= '/index.php';
			}

			if(self::getDebugMode()) // Show some debug data
			{
				// Report error message
				echo '<b>Error:</b> ' . clsString::escapeHtml($sText) . '<br><b>File:</b> ' . clsString::escapeHtml($sFile) . '<br><b>Line:</b> ' . $iLine . '<br><br>Please continue at <a href="' . clsString::escapeHtml($sRedirectUrl) . '" target="_top">' . clsString::escapeHtml($sRedirectUrl) . '</a>';

				if(self::getDebugMode() > 1)
				{
					echo '<br><br><br><b>Backtrace:</b><br>';
					echo self::getBacktrace();

					echo '<br><br><br><b>Debug messages:</b><br>';
					echo self::getTable();
				}
			}
			else
			{
				// Report error message
				echo '<b>Error:</b> ' . clsString::escapeHtml($sText) . '<br><br>If the error keeps occuring, please notify the webmaster.<br><br>Please continue at <a href="' . clsString::escapeHtml($sRedirectUrl) . '" target="_top">' . clsString::escapeHtml($sRedirectUrl) . '</a><br><br>&nbsp;';
			}

			exit;
		}

		public static function success(string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			return self::add('success', $sText, $sFile, $iLine, $bPrint);
		}

		public static function warning(string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			return self::add('warning', $sText, $sFile, $iLine, $bPrint);
		}

		public static function getMessages()
		{
			if(isset(self::$aMessages) && is_array(self::$aMessages) && sizeof(self::$aMessages))
			{
				return self::$aMessages;
			}

			return [];
		}

		public static function getBacktrace(array|false $aBacktrace = false)
		{
			if($aBacktrace === false)
			{
				$aBacktrace = debug_backtrace();
			}

			$sHtml = '
<table width="100%" border="0" cellpadding="3" cellspacing="2" width="100%">
	<tr bgcolor="#C0C0C0">
		<td align="left" valign="top" width="100"><b>#</b></td>
		<td align="left" valign="top" width="auto"><b>Calling</b></td>
		<td align="left" colspan="2" valign="top" width="400"><b>File</b></td>
		<td align="left" valign="top" width="60"><b>Line</b></td>
	</tr>';

			$iCorePathLength = clsString::getLength(CORE_PATH);
			$iLocalPathLength = clsString::getLength(LOCAL_PATH);
			$iRootPathLength = clsString::getLength(ROOT_PATH);

			$aBacktrace = array_reverse($aBacktrace);

			foreach($aBacktrace as $k => $v)
			{
				$sTrColor = (($k % 2) ? '#F0F0F0' : '#E0E0E0');
				$v['file'] = str_replace('\\', '/', $v['file']);

				if(clsFile::startsWith($v['file'], CORE_PATH))
				{
					$sFileLocation = 'CORE';
					$sFilePath = clsString::getSubstring($v['file'], $iCorePathLength);
				}
				elseif(clsFile::startsWith($v['file'], LOCAL_PATH))
				{
					$sFileLocation = 'LOCAL';
					$sFilePath = clsString::getSubstring($v['file'], $iLocalPathLength);
				}
				elseif(clsFile::startsWith($v['file'], ROOT_PATH))
				{
					$sFileLocation = 'ROOT';
					$sFilePath = clsString::getSubstring($v['file'], $iRootPathLength);
				}
				else
				{
					$sFileLocation = 'UNKNOWN';
					$sFilePath = $v['file'];
				}

				$sFunction = '';

				if(!empty($v['class']))
				{
					$sFunction .= $v['class'] . $v['type'];
				}

				$sFunction .= $v['function'] . '()';

				$sHtml .= '
	<tr bgcolor="' . $sTrColor . '">
		<td align="left" valign="top">' . clsString::escapeHtml($k + 1) . '</td>
		<td align="left" valign="top">' . clsString::escapeHtml($sFunction) . '</td>
		<td align="left" valign="top" width="60">' . clsString::escapeHtml($sFileLocation) . '</td>
		<td align="left" valign="top" width="340">' . clsString::escapeHtml($sFilePath) . '</td>
		<td align="left" valign="top" width="60">' . clsString::escapeHtml($v['line']) . '</td>
	</tr>';
			}

			$sHtml .= '
</table>';

			return $sHtml;
		}

		public static function getConstants(array|bool $aFilters = false)
		{
			// Constants
			$aAllConstants = get_defined_constants(true);
			$aConstants = $aAllConstants['user'];
			ksort($aConstants);

			$aSettings = [];

			if($aFilters === true)
			{
				$aFilters = array('IS_', '_PATH', '_URL', '_ID');
			}

			foreach($aConstants as $k => $v)
			{
				$bShowConstant = false;

				if(!is_array($aFilters))
				{
					$bShowConstant = true;
				}
				else
				{
					foreach($aFilters as $sFilter)
					{
						if(strpos($k, $sFilter) !== false)
						{
							$bShowConstant = true;
							break;
						}
					}
				}

				if($bShowConstant)
				{
					if(strpos($k, '_PASS') !== false)
					{
						$aSettings[$k] = '** HIDDEN **';
					}
					elseif(in_array($k, array('CORE_UPDATED', 'NOW')) || clsString::startsWith($k, 'TIMESTAMP_'))
					{
						if($v > 99999999)
						{
							$aSettings[$k] = $v . ' / ' . date('Y-m-d, H:i:s', $v);
						}
						else
						{
							$aSettings[$k] = $v;
						}
					}
					elseif(clsString::startsWith($k, 'FILE_EXTENSIONS_'))
					{
						$aSettings[$k] = implode(' | ', explode('|', $v));
					}
					else
					{
						$aSettings[$k] = $v;
					}
				}
			}

			return clsArray::toTable($aSettings);
		}

		public static function getFunctions(array|false $aFilters = false)
		{
			// Functions
			$aFunctions = get_defined_functions();
			$aFunctions = $aFunctions['user'];
			ksort($aFunctions);

			$aSettings = [];

			foreach($aFunctions as $k => $v)
			{
				$aSettings[$k] = $v;
			}

			return clsArray::toTable($aSettings);
		}

		public static function getHtml(bool $bWrapperClass = false)
		{
			$sHtml = '';

			if(isset(self::$aMessages) && is_array(self::$aMessages) && sizeof(self::$aMessages))
			{
				foreach(self::$aMessages as $k => $v)
				{
					$sHtml .= '<div class="debug-message debug-message-' . $v['type'] . ' debug-message-indent-' . $v['indent'] . '">' . htmlspecialchars($v['text']) . '</div>';
				}
			}

			if($sHtml && $bWrapperClass)
			{
				$sHtml = '<div class="debug-messages">' . $sHtml . '</div>';
			}

			return $sHtml;
		}

		public static function getLibraries(array|false $aFilters = false)
		{
			// Functions
			$aClasses = get_declared_classes();
			ksort($aClasses);

			$aSettings = [];

			foreach($aClasses as $k => $v)
			{
				if(clsString::startsWith($v, 'cls'))
				{
					$aSettings[] = $v;
				}
			}

			return clsArray::toTable($aSettings);
		}

		public static function getTable()
		{
			$aDebugMessages = self::getMessages();

			$sHtml = '';

			if(sizeof($aDebugMessages))
			{
				$sHtml .= '
<table width="100%" border="0" cellpadding="3" cellspacing="2" width="100%">
	<tr bgcolor="#C0C0C0">
		<td align="left" valign="top" width="100"><b>Type</b></td>
		<td align="left" valign="top" width="auto"><b>Message</b></td>
		<td align="left" colspan="2" valign="top" width="400"><b>File</b></td>
		<td align="left" valign="top" width="60"><b>Line</b></td>
	</tr>';

				foreach($aDebugMessages as $k => $aMessage)
				{
					if(clsFile::startsWith($aMessage['file'], CORE_PATH . '/'))
					{
						$sFileLocation = 'CORE';
						$sFileName = clsString::getSubstring($aMessage['file'], clsString::getLength(CORE_PATH));
					}
					elseif(clsFile::startsWith($aMessage['file'], LOCAL_PATH . '/'))
					{
						$sFileLocation = 'LOCAL';
						$sFileName = clsString::getSubstring($aMessage['file'], clsString::getLength(LOCAL_PATH));
					}
					elseif(clsFile::startsWith($aMessage['file'], ROOT_PATH . '/'))
					{
						$sFileLocation = 'ROOT';
						$sFileName = clsString::getSubstring($aMessage['file'], clsString::getLength(ROOT_PATH));
					}
					else
					{
						$sFileLocation = '';
						$sFileName = $aMessage['file'];
					}

					if($aMessage['type'] == 'error') // RED
					{
						$sTrColor = (($k % 2) ? '#FFF0F0' : '#FFE0E0');
					}
					elseif($aMessage['type'] == 'notice') // GRAY - DEFAULT
					{
						$sTrColor = (($k % 2) ? '#F0F0F0' : '#E0E0E0'); // GRAY
					}
					elseif($aMessage['type'] == 'success') // GREEN
					{
						$sTrColor = (($k % 2) ? '#F0FFF0' : '#E0FFE0');
					}
					elseif($aMessage['type'] == 'warning') // ORANGE
					{
						$sTrColor = (($k % 2) ? '#FFF8F0' : '#FFF0E0');
					}
					else
					{
						$sTrColor = (($k % 2) ? '#F0F0F0' : '#E0E0E0');
					}

					$sHtml .= '
	<tr bgcolor="' . $sTrColor . '">
		<td align="left" valign="top">' . clsString::escapeHtml(clsString::toUppercase($aMessage['type'])) . '&nbsp;</td>
		<td align="left" valign="top">' . clsString::escapeHtml($aMessage['text']) . '</td>
		<td align="left" valign="top" width="60">' . clsString::escapeHtml($sFileLocation) . '</td>
		<td align="left" valign="top" width="340">' . clsString::escapeHtml(clsString::replace('\\', '/', $sFileName)) . '</td>
		<td align="left" valign="top">' . clsString::escapeHtml($aMessage['line']) . '</td>
	</tr>';
				}
			}

			$sHtml .= '
</table>';

			return $sHtml;
		}

		public static function hasMessages()
		{
			return sizeof(self::$aMessages);
		}

		public static function indent()
		{
			self::$iIndent++;
			return self::$iIndent;
		}

		public static function outdent()
		{
			self::$iIndent--;

			if(self::$iIndent < 0)
			{
				self::$iIndent = 0;
			}

			return self::$iIndent;
		}


		public static function arrayToString(array $aData, int|false $iIndent = false)
		{
			$sText = '';

			foreach($aData as $k => $v)
			{
				$sText .= ($sText ? CRLF : '') . $k . ': ' . clsArray::toString($v);
			}

			return $sText;
		}

		public static function writeToFile(object|array|string $sText, ?string $sType = 'notice', string|false $sFile = false, int|false $iLine = false)
		{
			if(self::$sFilePath)
			{
				if(is_array($sText) || is_object($sText))
				{
					$sText = clsArray::toText($sText);
				}

				$sType = clsString::toUppercase($sType);
				$sText = clsString::replace(CR, '', $sText);

				if(empty($sType))
				{
					$sDebugText = '

----------------------------------------------------------------------------------------------------';
				}
				else
				{
					$sDebugText = '

' . $sType . ': ' . clsString::repeat(' ', 10 - clsString::getLength($sType)) . clsString::repeat('    ', self::$iIndent) . clsString::replace(LF, CRLF . '            ' . clsString::repeat('    ', self::$iIndent), $sText);

					if($sFile !== false)
					{
						if(is_file($sFile))
						{
							$sDebugText .= '
FILE:       ' . clsString::repeat('    ', self::$iIndent) . $sFile;
						}
						else
						{
							$sDebugText .= '
HOOK:       ' . clsString::repeat('    ', self::$iIndent) . $sFile;
						}
					}

					if($iLine !== false)
					{
						$sDebugText .= '
LINE:       ' . clsString::repeat('    ', self::$iIndent) . $iLine;
					}
				}

				if(self::$bFileCreated === false)
				{
					self::$bFileCreated = true;

					@touch(self::$sFilePath);
					@chmod(self::$sFilePath, 0777);
				}

				if(file_put_contents(self::$sFilePath, $sDebugText, FILE_APPEND))
				{
					return true;
				}
			}

			return false;
		}

		public static function formatArray(array $aArray, string|false $sVariableName = false)
		{
			$s = '';

			if($sVariableName)
			{
				$bHideIndexes = self::_formatArray_hideIndexes($aArray);

				foreach($aArray as $k => $v)
				{
					if($bHideIndexes)
					{
						$sVar = $sVariableName . '[]';
					}
					elseif(is_string($k))
					{
						$sVar = $sVariableName . "['" . clsString::escapeQuotes($k) . "']";
					}
					else
					{
						$sVar = $sVariableName . '[' . $k . ']';
					}

					if(is_array($v))
					{
						$s .= CRLF . $sVar . ' = array(' . self::_formatArray($v) . ');';
					}
					elseif(is_bool($v))
					{
						$s .= CRLF . $sVar . ' = ' . ($v ? 'true' : 'false') . ';';
					}
					elseif(is_float($v))
					{
						$s .= CRLF . $sVar . ' = ' . $v . ';';
					}
					elseif(is_integer($v))
					{
						$s .= CRLF . $sVar . ' = ' . $v . ';';
					}
					elseif(is_object($v))
					{
					}
					elseif(is_string($v))
					{
						$s .= CRLF . $sVar . " = '" . clsString::escapeQuotes($v) . "';";
					}
				}

				$s = trim($s);
			}
			else
			{
				$s .= 'array(' . self::_formatArray($aArray) . ');';
			}

			return $s;
		}

		public static function _formatArray(array $aArray)
		{
			$s = '';
			$bHideIndexes = self::_formatArray_hideIndexes($aArray);

			foreach($aArray as $k => $v)
			{
				$s .= ($s ? ', ' : '');

				if(!$bHideIndexes)
				{
					$s .= "'" . $k . "' => ";
				}

				if(is_array($v))
				{
					$s .= 'array(' . self::_formatArray($v) . ')';
				}
				elseif(is_bool($v))
				{
					$s .= ($v ? 'true' : 'false');
				}
				elseif(is_float($v))
				{
					$s .= $v;
				}
				elseif(is_integer($v))
				{
					$s .= $v;
				}
				elseif(is_object($v))
				{
				}
				elseif(is_string($v))
				{
					$s .= "'" . clsString::escapeQuotes($v) . "'";
				}
			}

			return $s;
		}

		public static function _formatArray_hideIndexes(array $aArray)
		{
			$iIndex = 0;

			foreach($aArray as $k => $v)
			{
				if(!is_int($k) || ($iIndex !== $k))
				{
					return false;
				}

				$iIndex++;
			}

			return true;
		}
	}
