<?php

	class clsDebug
	{
		protected static $iCounter = null;
		protected static $iTimeout = null;
		protected static $iIndent;
		protected static $aMessages;
		protected static $bFileCreated;
		protected static $sFilePath;
		protected static $bDoSetup = true;
		protected static $aMemoryUsages = [];
		protected static $aMicroTimes = [];

		public static function add(string $sType, object|array|string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			self::doSetup();

			$iDebugMode = self::getDebugMode();
			$bAddMessage = false;

			if($iDebugMode > 1)
			{
				$bAddMessage = true;
			}
			elseif($iDebugMode > 0)
			{
				// Only add debug messages for files in local path
				if(LOCAL_PATH && is_string($sFile))
				{
					$bAddMessage = clsFile::startsWith($sFile, LOCAL_PATH);
				}
				else
				{
					$bAddMessage = true;
				}
			}

			if($bAddMessage)
			{
				if($bPrint)
				{
					print_r("\r\n\r\n");
					print_r($sText);
				}

				if(is_array($sText) || is_object($sText))
				{
					$sText = self::_arrayToString($sText);
				}

				// Add message to debug queue
				self::$aMessages[] = ['type' => $sType, 'text' => $sText, 'file' => $sFile, 'line' => $iLine, 'indent' => self::$iIndent];

				// Write message to debug file
				self::_writeToFile($sText, $sType, $sFile, $iLine);
				return true;
			}

			return false;
		}

		public static function banned(object|array|string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			if(is_array($sText) || is_object($sText))
			{
				$sText = self::_arrayToString($sText);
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

		public static function doSetup()
		{
			if(self::$bDoSetup)
			{
				self::$bDoSetup = false;

				self::$iIndent = 0;
				self::$aMessages = [];

				self::$bFileCreated = false;
				self::$sFilePath = TEMP_PATH . '/debug/' . time() . ' (IP ' . $_SERVER['REMOTE_ADDR'] . ').log';

				// Cleanup debug logs older then 1 hour
				clsFolder::clean(TEMP_PATH . '/debug', 1, false);
			}
		}

		public static function error(string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			return self::add('error', $sText, $sFile, $iLine, $bPrint);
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
			$iApplicationPathLength = clsString::getLength(APPLICATION_PATH ?: '');
			$iLocalPathLength = clsString::getLength(LOCAL_PATH ?: '');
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
				elseif(APPLICATION_PATH && clsFile::startsWith($v['file'], APPLICATION_PATH))
				{
					$sFileLocation = 'APPLICATION';
					$sFilePath = clsString::getSubstring($v['file'], $iApplicationPathLength);
				}
				elseif(LOCAL_PATH && clsFile::startsWith($v['file'], LOCAL_PATH))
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

		public static function getColors(array|false $aBacktrace = false)
		{
			$aColors = ['theme', 'theme2', 'theme3', 'action', 'green', 'yellow', 'orange', 'red', 'blue', 'purple'];

			$sHtml = '
<link rel="stylesheet" href="' . ROOT_URL . '/templates/default/default.css">
<table border="0" cellpadding="5" cellspacing="3">
	<tr>
		<td width="30">&nbsp;</td>
		<td width="150"><b>Primary</b></td>
		<td width="30">&nbsp;</td>
		<td width="150"><b>Dark</b></td>
		<td width="30">&nbsp;</td>
		<td width="150"><b>Light</b></td>
		<td width="30">&nbsp;</td>
		<td width="150"><b>Row</b></td>
	</tr>';

			foreach($aColors as $sColor)
			{
				$sHtml .= '<tr>';

				foreach(['', '-dark', '-light', 'row-'] as $sVariant)
				{
					$sHtml .= '<td height="30" style="background-color: var(--color-' . clsString::escapeHtml($sColor . $sVariant) . ');">&nbsp;</td>';
					$sHtml .= '<td align="left" valign="top">' . clsString::escapeHtml($sColor . $sVariant) . '</td>';
				}

				$sHtml .= '</tr>';
			}

			$sHtml .= '</table>';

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
				$aFilters = ['IS_', '_PATH', '_URL', '_ID'];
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
					if((strpos($k, '_PASS') !== false) || (strpos($k, '_KEY') !== false) || (strpos($k, '_SECRET') !== false))
					{
						$aSettings[$k] = '** HIDDEN **';
					}
					elseif(in_array($k, ['CORE_UPDATED', 'NOW']) || clsString::startsWith($k, 'TIMESTAMP_'))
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

		public static function getCounter(int $iCounter = 10, bool $bExitOnZero = true)
		{
			if(is_null(static::$iCounter))
			{
				static::$iCounter = ($iCounter ? $iCounter : null);
			}
			else
			{
				if(static::$iCounter > 0)
				{
					static::$iCounter--;
				}

				if($bExitOnZero && (static::$iCounter <= 0))
				{
					echo BRLF . 'DEBUG: COUNTER HAS REACHED 0, EXITING SCRIPT..';
					exit;
				}
			}

			return static::$iCounter;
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

		public static function getFunctions(array|false $aFilters = false)
		{
			// Functions
			$aFunctions = get_defined_functions();
			$aFunctions = $aFunctions['user'];

			$aSettings = [];

			foreach($aFunctions as $k => $v)
			{
				$aSettings[$k] = $v;
			}

			sort($aSettings);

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

			$aLibraries = [];

			foreach($aClasses as $k => $v)
			{
				if(clsString::startsWith($v, 'cls'))
				{
					$aLibraries[] = $v;
				}
			}

			return clsArray::toTable($aLibraries);
		}

		public static function getModels(array|false $aFilters = false)
		{
			// Functions
			$aClasses = get_declared_classes();
			ksort($aClasses);

			$aModels = [];

			foreach($aClasses as $k => $v)
			{
				if(preg_match('/^[o][A-Z](.*)$/', $v))
				{
					$aModels[] = $v;
				}
			}

			return clsArray::toTable($aModels);
		}

		public static function getMemoryTable()
		{
			$aTableData = [];
			$aTableData[] = ['Description', 'Memory Usage', 'File', 'Line'];

			foreach(self::$aMemoryUsages as $i => $aUsage)
			{
				$aTableData[] = [($aUsage['description'] ?? ''), clsInt::toFileSize($aUsage['usage'] ?? 0, 'mb', 2) . ' MB', ($aUsage['file'] ?? ''), ($aUsage['line'] ?? '')];
			}

			return clsArray::toCsvTable($aTableData);
		}

		public static function getMessages()
		{
			if(isset(self::$aMessages) && is_array(self::$aMessages) && sizeof(self::$aMessages))
			{
				return self::$aMessages;
			}

			return [];
		}

		public static function getMicrotimeTable()
		{
			$aTableData = [];
			$aTableData[] = ['Description', 'Start', 'Stop', 'Elapsed'];

			foreach(self::$aMicroTimes as $i => $aMicroTime)
			{
				if(!empty($aMicroTime['stop']))
				{
					continue;
				}
				elseif(!empty(self::$aMicroTimes[$i + 1]))
				{
					$sDescription = ($aMicroTime['description'] ?? '');
					$aTime = explode(' ', $aMicroTime['time']);
					$aNext = explode(' ', self::$aMicroTimes[$i + 1]['time']);
					$fDifference = ($aNext[0] + $aNext[1]) - ($aTime[0] + $aTime[1]);

					$iHours = floor($fDifference / 3600);
					$iMinutes = floor(($fDifference - $iHours) / 60);
					$iSeconds = floor($fDifference - $iHours - $iMinutes);
					$iMilli = round(($fDifference - $iHours - $iMinutes - $iSeconds) * 1000000);
					$sDifference = clsInt::zeroFill($iHours, 2) . ':' . clsInt::zeroFill($iMinutes, 2) . ':' . clsInt::zeroFill($iSeconds, 2) . '.' . clsInt::zeroFill($iMilli, 6);

					$aTableData[] = [$sDescription, date('H:i:s', $aTime[1]) . '.' . substr($aTime[0], 2, 6), date('H:i:s', $aNext[1]) . '.' . substr($aNext[0], 2, 6), $sDifference];
				}
				else
				{
					$sDescription = ($aMicroTime['description'] ?? '');
					$aTime = explode(' ', $aMicroTime['time']);
					$aTableData[] = [$sDescription, date('H:i:s', $aTime[1]) . '.' . substr($aTime[0], 2, 6), '-', '-'];
				}
			}

			return clsArray::toCsvTable($aTableData);
		}

		public static function getTimeout(int $iTimeout = 10, bool $bQuitOnTimeout = true)
		{
			if(is_null(static::$iTimeout))
			{
				$iTimeout = intval($iTimeout ?: 0);
				static::$iTimeout = ($iTimeout ? strtotime('+' . $iTimeout . ' seconds') : null);
			}
			elseif(static::$iTimeout <= time())
			{
				if($bQuitOnTimeout)
				{
					clsDebug::quit('Timeout was reached, exiting script..', __FILE__, __LINE__);
				}

				return false;
			}

			return true;
		}

		public static function getObjectLibraries(array|false $aFilters = false)
		{
			// Functions
			$aClasses = get_declared_classes();
			sort($aClasses);

			$aSettings = [];

			foreach($aClasses as $k => $v)
			{
				if(strcmp(substr($v, 0, 1), 'o') === 0)
				{
					$aSettings[] = $v;
				}
			}

			return clsArray::toTable($aSettings);
		}

		public static function getStaticLibraries(array|false $aFilters = false)
		{
			// Functions
			$aClasses = get_declared_classes();
			sort($aClasses);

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
					elseif(APPLICATION_PATH && clsFile::startsWith($aMessage['file'], APPLICATION_PATH . '/'))
					{
						$sFileLocation = 'APPLICATION';
						$sFileName = clsString::getSubstring($aMessage['file'], clsString::getLength(APPLICATION_PATH));
					}
					elseif(LOCAL_PATH && clsFile::startsWith($aMessage['file'], LOCAL_PATH . '/'))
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

		public static function notice(string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			return self::add('notice', $sText, $sFile, $iLine, $bPrint);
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

		public static function quit(object|array|string $sText, string|false $sFile = false, string|int|false $iLine = false, bool $bPrint = false, string|false|null $sRedirectUrl = false)
		{
			if(is_array($sText) || is_object($sText))
			{
				$sText = self::_arrayToString($sText);
			}

			self::add('error', $sText, $sFile, $iLine, $bPrint);

			if(empty($sRedirectUrl) || !is_string($sRedirectUrl))
			{
				$sRedirectUrl = '';

				if(defined('ROOT_URL'))
				{
					$sRedirectUrl .= ROOT_URL;
				}

				if(!empty($_GET['core']['view']))
				{
					$sView = clsGet::getLowercase(['core', 'view']);
					$sRedirectUrl .= '/index.php?core[view]=' . $sView;
				}
				elseif(empty($sRedirectUrl))
				{
					$sRedirectUrl .= '/index.php';
				}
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

		public static function setMemory(string|false|null $sDescription = null, ?string $sFile = null, ?int $iLine = null)
		{
			if($sDescription === false) // Reset
			{
				self::$aMemoryUsages = [];
			}
			else
			{
				self::$aMemoryUsages[] = ['description' => $sDescription, 'usage' => memory_get_usage(), 'file' => $sFile, 'line' => $iLine];
			}
		}

		public static function setMicrotime(string|false|null $sDescription = null)
		{
			if($sDescription === false) // Reset
			{
				self::$aMicroTimes = [];
			}
			else
			{
				self::$aMicroTimes[] = ['description' => $sDescription, 'time' => microtime(), 'stop' => false];
			}
		}

		public static function stopMicrotime(int|bool $iRemoveLines = 0)
		{
			$sMicrotime = microtime();

			if(is_bool($iRemoveLines))
			{
				self::$aMicroTimes = [];
			}
			elseif($iRemoveLines > 0)
			{
				for($i = 0; $i < $iRemoveLines; $i++)
				{
					array_pop(self::$aMicroTimes);
				}
			}

			self::$aMicroTimes[] = ['description' => null, 'time' => $sMicrotime, 'stop' => true];
		}

		public static function success(string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			return self::add('success', $sText, $sFile, $iLine, $bPrint);
		}

		public static function warning(string $sText, string|false $sFile = false, int|false $iLine = false, bool $bPrint = false)
		{
			return self::add('warning', $sText, $sFile, $iLine, $bPrint);
		}

		public static function _arrayToString(array $aData, int|false $iIndent = false)
		{
			$sText = '';

			foreach($aData as $k => $v)
			{
				$sText .= ($sText ? CRLF : '') . $k . ': ' . clsArray::toString($v);
			}

			return $sText;
		}

		public static function _writeToFile(object|array|string $sText, ?string $sType = 'notice', string|false $sFile = false, int|false $iLine = false)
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
						if($sFile && is_file($sFile))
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
						$s .= CRLF . $sVar . ' = [' . self::_formatArray($v) . '];';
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
				$s .= '[' . self::_formatArray($aArray) . '];';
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
					$s .= '[' . self::_formatArray($v) . ']';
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
