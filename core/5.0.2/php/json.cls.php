<?php

	class clsJson
	{
		protected static $aData = [];
		protected static $aQueries = [];
		protected static $iHttpStatus = null;

		// Cleanup ASCII control chars
		public static function cleanupAscii(string $sString)
		{
			$aControlCharacters = [chr(0), chr(1), chr(2), chr(3), chr(4), chr(5), chr(6), chr(7), chr(8), chr(10), chr(12), chr(14), chr(15), chr(16), chr(17), chr(18), chr(19), chr(20), chr(21), chr(22), chr(23), chr(24), chr(25), chr(26), chr(27), chr(28), chr(29), chr(30), chr(31)];

			$sString = str_replace($aControlCharacters, '', $sString);
			return $sString;
		}

		/*
			$iNumberFormat = 0		Don't parse string/number format
			$iNumberFormat = 1		Force numeric values to be JSON'ed as a number (cast '123.45' to 123.45)
			$iNumberFormat = 2		Force numeric values to be JSON'ed as a string (cast 123.45 to '123.45')
		*/
		public static function encode($mData, int $iNumberFormat = 0, bool $bEscapeSlash = true)
		{
			// return json_encode($sString, true);

			$s = '';

			if(is_array($mData))
			{
				$bTreatAsObject = false;

				if(sizeof($mData))
				{
					// See if array should be treated as an object
					$i = 0;

					foreach($mData as $k => $v)
					{
						if(is_int($k) && ($k === $i))
						{
							$i++;
						}
						else
						{
							$bTreatAsObject = true;
							break;
						}
					}

					foreach($mData as $k => $v)
					{
						if($s !== '')
						{
							$s .= ',';
						}

						if($bTreatAsObject)
						{
							$s .= static::encode($k) . ':' . static::encode($v, $iNumberFormat, $bEscapeSlash);
						}
						else
						{
							$s .= static::encode($v, $iNumberFormat, $bEscapeSlash);
						}
					}
				}

				if($bTreatAsObject)
				{
					$s = '{' . $s . '}';
				}
				else
				{
					$s = '[' . $s . ']';
				}
			}
			elseif(is_object($mData))
			{
				foreach($mData as $k => $v)
				{
					if($s !== '')
					{
						$s .= ',';
					}

					$s .= static::encode($k) . ':' . static::encode($v, $iNumberFormat, $bEscapeSlash);
				}

				$s = '{' . $s . '}';
			}
			elseif(is_numeric($mData))
			{
				if(($iNumberFormat > 1) || (($iNumberFormat < 1) && is_string($mData))) // Force to string
				{
					$s .= '"' . $mData . '"';
				}
				else // Force to int|float
				{
					if(strpos($mData, '.'))
					{
						$s .= floatval($mData);
					}
					else
					{
						$s .= intval($mData);
					}
				}
			}
			elseif(is_string($mData))
			{
				$mData = static::cleanupAscii($mData);
				if($bEscapeSlash)
				{
					$s .= '"' . str_replace(['\\', '"', "/", "\b", "\f", "\n", "\r", "\t"], ['\\\\', '\\"', '\\/', '\\b', '\\f', '\\n', '\\r', '\\t'], $mData) . '"';
				}
				else
				{
					$s .= '"' . str_replace(['\\', '"', "\b", "\f", "\n", "\r", "\t"], ['\\\\', '\\"', '\\b', '\\f', '\\n', '\\r', '\\t'], $mData) . '"';
				}
			}
			elseif(is_bool($mData))
			{
				$s .= ($mData ? 'true' : 'false');
			}
			elseif(is_null($mData))
			{
				$s .= 'null';
			}
			else
			{
				$s .= $mData;
			}

			if(!$bEscapeSlash)
			{
				$s = str_replace('</', '<\\/', $s);
			}

			return $s;
		}

		public static function decode(array|string $sString)
		{
			if(is_array($sString))
			{
				return $sString;
			}

			$sString = trim($sString ?: '');

			if(strcmp($sString, '') !== 0)
			{
				// return json_decode($sString, true);

				$sChar = substr($sString, 0, 1);

				if($sChar == '{') // Object
				{
					$sString = trim(substr($sString, 1));
					return static::_decode_object($sString);
				}
				elseif($sChar == '[') // Array
				{
					$sString = trim(substr($sString, 1));
					return static::_decode_array($sString);
				}
				elseif($sChar == '"') // String
				{
					$sString = substr($sString, 1);
					return static::_decode_string($sString);
				}
				elseif($sChar == 't') // true
				{
					return true;
				}
				elseif($sChar == 'f') // false
				{
					return false;
				}
				elseif($sChar == 'n') // null
				{
					return null;
				}
				else // Number
				{
					return static::_decode_number($sString);
				}
			}

			return [];
		}

		public static function _decode_array(string &$sString)
		{
			$sString = trim($sString);

			$aValue = [];

			while(isset($sString[0]) && ($sString[0] != ']'))
			{
				if($sString[0] == ',') // Next item
				{
					$sString = trim(substr($sString, 1));
				}
				elseif($sString[0] == '{') // Object
				{
					$sString = trim(substr($sString, 1));
					$aValue[] = static::_decode_object($sString);
				}
				elseif($sString[0] == '[') // Array
				{
					$sString = trim(substr($sString, 1));
					$aValue[] = static::_decode_array($sString);
				}
				elseif($sString[0] == '"') // String
				{
					$sString = substr($sString, 1);
					$aValue[] = static::_decode_string($sString);
				}
				elseif($sString[0] == 't') // True
				{
					$sString = substr($sString, 4);
					$aValue[] = true;
				}
				elseif($sString[0] == 'f') // False
				{
					$sString = substr($sString, 5);
					$aValue[] = false;
				}
				elseif($sString[0] == 'n') // Null
				{
					$sString = substr($sString, 4);
					$aValue[] = null;
				}
				else // Number
				{
					$aValue[] = static::_decode_number($sString);
				}
			}

			if($sString[0] == ']')
			{
				$sString = trim(substr($sString, 1));
			}

			return $aValue;
		}

		public static function _decode_number(string &$sString)
		{
			$sString = trim($sString);

			$sValue = '';
			$bFloat = false;

			for($i = 0; $i < strlen($sString); $i++)
			{
				if(in_array($sString[$i], ['-']))
				{
					// Good
					if($sValue === '')
					{
						$sValue .= $sString[$i];
					}
				}
				elseif(in_array($sString[$i], ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9']))
				{
					// Good
					$sValue .= $sString[$i];
				}
				elseif(($bFloat === false) && ($sString[$i] === '.'))
				{
					// Good
					$bFloat = true;

					if(strlen($sValue) < 1)
					{
						$sValue = '0';
					}

					$sValue .= $sString[$i];
				}
				else
				{
					break;
				}
			}

			$sString = trim(substr($sString, strlen($sValue)));

			if($bFloat)
			{
				return floatval($sValue);
			}
			else
			{
				return intval($sValue);
			}
		}

		public static function _decode_object(string &$sString)
		{
			$sString = trim($sString);

			$aValue = [];

			while(isset($sString[0]) && ($sString[0] != '}'))
			{
				if($sString[0] == ',') // Next key/value
				{
					$sString = trim(substr($sString, 1));
				}
				elseif($sString[0] == '"') // Key found
				{
					// Remove "
					$sString = trim(substr($sString, 1));
					$sKey = static::_decode_string($sString);

					// Remove :
					$sString = trim(substr($sString, 1));

					if($sString[0] == '{') // Object
					{
						$sString = trim(substr($sString, 1));
						$mValue = static::_decode_object($sString);
					}
					elseif($sString[0] == '[') // Array
					{
						$sString = trim(substr($sString, 1));
						$mValue = static::_decode_array($sString);
					}
					elseif($sString[0] == '"') // String
					{
						$sString = substr($sString, 1);
						$mValue = static::_decode_string($sString);
					}
					elseif($sString[0] == 't') // True
					{
						$sString = substr($sString, 4);
						$mValue = true;
					}
					elseif($sString[0] == 'f') // False
					{
						$sString = substr($sString, 5);
						$mValue = false;
					}
					elseif($sString[0] == 'n') // Null
					{
						$sString = substr($sString, 4);
						$mValue = null;
					}
					else // Number
					{
						$mValue = static::_decode_number($sString);
					}

					$aValue[$sKey] = $mValue;
				}
				elseif(is_numeric($sString[0])) // Index found
				{
					// Remove "
					$iKey = static::_decode_number($sString);

					// Remove :
					$sString = trim(substr($sString, 1));

					if($sString[0] == '{') // Object
					{
						$sString = trim(substr($sString, 1));
						$mValue = static::_decode_object($sString);
					}
					elseif($sString[0] == '[') // Array
					{
						$sString = trim(substr($sString, 1));
						$mValue = static::_decode_array($sString);
					}
					elseif($sString[0] == '"') // String
					{
						$sString = substr($sString, 1);
						$mValue = static::_decode_string($sString);
					}
					elseif($sString[0] == 't') // True
					{
						$sString = substr($sString, 4);
						$mValue = true;
					}
					elseif($sString[0] == 'f') // False
					{
						$sString = substr($sString, 5);
						$mValue = false;
					}
					elseif($sString[0] == 'n') // Null
					{
						$sString = substr($sString, 4);
						$mValue = null;
					}
					else // Number
					{
						$mValue = static::_decode_number($sString);
					}

					$aValue[$iKey] = $mValue;
				}
				else
				{

					die('Invalid key for object: ' . $sString);
				}
			}

			if($sString[0] == '}')
			{
				$sString = trim(substr($sString, 1));
			}

			return $aValue;
		}

		public static function _decode_string(string &$sString)
		{
			$sValue = '';

			for($i = 0; $i < strlen($sString); $i++)
			{
				if($sString[$i] == '\\')
				{
					$sValue .= $sString[$i];

					if(isset($sString[$i + 1])) // Escaped character
					{
						$i++;
						$sValue .= $sString[$i];
					}
				}
				elseif($sString[$i] == '"')
				{
					break;
				}
				else
				{
					$sValue .= $sString[$i];
				}
			}

			$sString = trim(substr($sString, strlen($sValue) + 1));

			return str_replace(['\\\\', '\\"', '\\/', '\\b', '\\f', '\\n', '\\r', '\\t'], ['\\', '"', "/", "\b", "\f", "\n", "\r", "\t"], $sValue);
		}

		public static function getPOST(bool $bOverridePOST = false)
		{
			$aInput = [];

			// Fetch raw post data if $_POST was not initiated
			if($sInput = file_get_contents('php://input'))
			{
				if(in_array(substr($sInput, 0, 1), ['{', '['])) // JSON
				{
					$aInput = json_decode($sInput, true) ?: [];
				}
				else // POST
				{
					parse_str($sInput, $aInput);
				}
			}

			if($bOverridePOST)
			{
				$_POST = $aInput;
			}
			elseif(empty($aInput))
			{
				$aInput = $_POST;
			}

			return $aInput;
		}

		public static function loadFile(string $sFile)
		{
			if(file_exists($sFile) && is_file($sFile))
			{
				if($sString = file_get_contents($sFile))
				{
					return static::decode($sString);
				}
			}

			return [];
		}

		// Set error & quit
		public static function quit(array|string $aJson, string|int|null $sCode = null, ?string $sDescription = null, ?string $sFile = null, ?int $iLine = null)
		{
			$aJson['status'] = ['code' => $sCode, 'description' => $sDescription, 'error' => true, 'file' => $sFile, 'http' => (is_int($sCode) ? $sCode : null), 'line' => $iLine];
			clsJson::output($aJson);
		}

		public static function saveFile(string $sFile, array $aData = [])
		{
			$sString = static::encode($aData);

			if(file_put_contents($sFile, $sString))
			{
				@chmod($sFile, 0777);
				return true;
			}

			return false;
		}

		public static function setData(array $aJson)
		{
			static::$aData = array_merge_recursive(static::$aData, $aJson);
		}

		// Set error handling
		public static function setError(mixed $aJson, string|int|null $sCode = null, ?string $sDescription = null, ?string $sFile = null, ?int $iLine = null)
		{
			if(!is_array($aJson))
			{
				$aJson = [];
			}

			$aJson['status'] = ['code' => $sCode, 'description' => $sDescription, 'error' => true, 'file' => $sFile, 'http' => ((is_int($sCode) && ($sCode >= 100) && ($sCode < 600)) ? $sCode : null), 'line' => $iLine];
			return $aJson;
		}

		public static function setHttpStatus(int $iHttpStatus)
		{
			static::$iHttpStatus = $iHttpStatus;
		}

		public static function toArray(array|string $sString)
		{
			return static::decode($sString);
		}

		public static function toCsvstring($xJson, string $sSeperator = ', ')
		{
			$aJson = static::decode($xJson);
			$sCsvstring = '';

			foreach($aJson as $k => $v)
			{
				if(is_string($v) || is_numeric($v))
				{
					$sCsvstring .= ($sCsvstring ? $sSeperator : '') . $v;
				}
				elseif(!is_null($v))
				{
					clsDebug::warning('Cannot transform JSON-string into CSV-string.', __FILE__, __LINE__);
					clsDebug::warning($xJson, __FILE__, __LINE__);
					return ''; // Cannot transform JSON to csvstring.
				}
			}

			return $sCsvstring;
		}





		/*
			Output a JSON array to screen.
			Add's signature when required.
		*/
		public static function output(array|string $aJsonData, string|false $sApiUser = false, string|false $sApiPassword = false, ?bool $bDebug = null)
		{
			$sClientIp = (empty($_SERVER['REMOTE_ADDR']) ? '' : $_SERVER['REMOTE_ADDR']);
			$sServerIp = (empty($_SERVER['SERVER_ADDR']) ? '' : $_SERVER['SERVER_ADDR']);

			if(is_null($bDebug))
			{
				$bDebug = (defined('DEBUG_MODE') && DEBUG_MODE);
			}

			$iNow = (defined('TIMESTAMP_NOW') ? TIMESTAMP_NOW : time());
			$sRequestUrl = '';


			if(!empty(static::$aData))
			{
				$aJsonData = array_merge_recursive(static::$aData, $aJsonData);
			}


			// Add DATA-data
			if(!isset($aJsonData['data']) || !is_array($aJsonData['data']))
			{
				$aJsonData['data'] = [];
			}

			if(!empty(static::$aJavascripts))
			{
				if(empty($aJsonData['data']['javascripts']))
				{
					$aJsonData['data']['javascripts'] = [];
				}

				foreach(static::$aJavascripts as $sJavascript)
				{
					$aJsonData['data']['javascripts'][] = $sJavascript;
				}
			}

			if(!empty(static::$aStyles))
			{
				if(empty($aJsonData['data']['styles']))
				{
					$aJsonData['data']['styles'] = [];
				}

				foreach(static::$aStyles as $sStyle)
				{
					$aJsonData['data']['styles'][] = $sStyle;
				}
			}


			// Add STATUS-data
			if(!array_key_exists('status', $aJsonData) || !is_array($aJsonData['status']))
			{
				$aJsonData['status'] = ['error' => false, 'code' => '', 'description' => '', 'http' => null];
			}


			// Optimize file/line information
			if($bDebug)
			{
				if(!empty($aJsonData['status']['file']))
				{
					$aJsonData['status']['file'] = static::getRelativePath($aJsonData['status']['file']);
				}
			}
			else // Hide file/line information
			{
				if(array_key_exists('file', $aJsonData['status']))
				{
					unset($aJsonData['status']['file']);
				}

				if(array_key_exists('line', $aJsonData['status']))
				{
					unset($aJsonData['status']['line']);
				}
			}


			if($bDebug) // Add debug info?
			{
				if(!empty(static::$aQueries))
				{
					if(empty($aJsonData['queries']))
					{
						$aJsonData['queries'] = [];
					}

					foreach(static::$aQueries as $sQuery)
					{
						$aJsonData['queries'][] = $sQuery;
					}
				}

				// Add DEBUG-data
				if(!isset($aJsonData['debug']) || !is_array($aJsonData['debug']))
				{
					$aJsonData['debug'] = [];
				}

				if(defined('SELF_URL'))
				{
					$sRequestUrl = SELF_URL;
				}
				elseif(empty($_SERVER['REQUEST_URI']) == false)
				{
					$sRequestUrl = $_SERVER['REQUEST_URI'];
				}
				elseif(empty($_SERVER['HTTP_X_REWRITE_URL']) == false)
				{
					$sRequestUrl = $_SERVER['HTTP_X_REWRITE_URL'];
				}

				$aJsonData['debug']['client_ip'] = $sClientIp;
				$aJsonData['debug']['cookie_data'] = $_COOKIE;
				$aJsonData['debug']['debug_mode'] = (defined('DEBUG_MODE') ? DEBUG_MODE : 0);
				$aJsonData['debug']['get_data'] = $_GET;
				$aJsonData['debug']['headers'] = apache_request_headers() ?: [];
				$aJsonData['debug']['moderator_id'] = (empty($_SESSION['moderator']['record']['record_id']) ? null : $_SESSION['moderator']['record']['record_id']);
				$aJsonData['debug']['post_data'] = $_POST;
				$aJsonData['debug']['raw_data'] = file_get_contents('php://input');
				$aJsonData['debug']['request_type'] = $_SERVER['REQUEST_METHOD'];
				$aJsonData['debug']['server_data'] = $_SERVER;
				$aJsonData['debug']['server_ip'] = $sServerIp;
				$aJsonData['debug']['session_id'] = session_id();
				$aJsonData['debug']['time'] = $iNow;
				$aJsonData['debug']['token'] = clsBrowser::getToken() ?: clsPost::getText('token') ?: clsGet::getText('token') ?: null;
				$aJsonData['debug']['user_id'] = (empty($_SESSION['user']['record']['record_id']) ? null : $_SESSION['user']['record']['record_id']);
				$aJsonData['debug']['url'] = $sRequestUrl;
			}
			elseif(array_key_exists('debug', $aJsonData))
			{
				// Remove debug logs
				unset($aJsonData['debug']);
			}


			// Sort keys
			$aJsonData = static::sortKeys($aJsonData);


			// Add SIGNATURE-data
			if($sApiUser && $sApiPassword)
			{
				$aJsonData = static::signData($aJsonData, $sApiUser, $sApiPassword);
			}

			if(!empty($aJsonData['status']['http']))
			{
				http_response_code($aJsonData['status']['http']);
			}

			header('Content-Type: application/json; charset=UTF-8');
			echo clsJson::encode($aJsonData);
			exit;
		}


		/*
			Calculates signature for JSON data.
		*/
		public static function signData(array $aJsonData, string|false $sApiUser = false, string|false $sApiPassword = false)
		{
			$iNow = (defined('TIMESTAMP_NOW') ? TIMESTAMP_NOW : time());



			// Validate DATA
			if(!isset($aJsonData['data']) || !is_array($aJsonData['data']))
			{
				$aJsonData['data'] = [];
			}


			// Validate SHA512 SIGNATURE
			if($sApiPassword)
			{
				$sHashString = static::encode($aJsonData['data'], 0) . '|' . $iNow . '|' . $sApiUser . '|' . $sApiPassword;
				$sHash = hash('SHA512', $sHashString);

				$aJsonData['signature'] = ['time' => $iNow, 'user' => $sApiUser, 'hash' => $sHash];
			}
			else
			{
				$aJsonData['signature'] = ['time' => $iNow, 'user' => $sApiUser, 'hash' => null];
			}

			return $aJsonData;
		}


		/*
			Fetch all JSON related data from GET/POST
		*/
		public static function getData()
		{
			$iNow = (defined('TIMESTAMP_NOW') ? TIMESTAMP_NOW : time());
			$aJsonData = [];


			// Capture $_GET
			if(isset($_GET['json']) && is_array($_GET['json']))
			{
				$aJsonData = $_GET['json'];
			}


			// Capture $_POST (should override $_GET)
			$aJsonData = array_merge_recursive($_POST, $aJsonData);


			// Validate DATA
			if(!isset($aJsonData['data']) || !is_array($aJsonData['data']))
			{
				$aJsonData['data'] = [];
			}


			// Validate SIGNATURE
			if(!isset($aJsonData['signature']) || !is_array($aJsonData['signature']))
			{
				$aJsonData['signature'] = ['time' => $iNow, 'user' => false, 'hash' => false];
			}


			// Validate STATUS
			if(!isset($aJsonData['status']) || !is_array($aJsonData['status']))
			{
				$aJsonData['status'] = ['error' => false, 'code' => '', 'description' => '', 'http' => null];
			}


			return $aJsonData;
		}

		/*
			Verify JSON request data with given user/password (send from client to server)
		*/
		public static function verifyRequest(array $aJsonData, string $sApiUser, string $sApiPassword, bool $bSendOutput = false, bool $bDebug = false)
		{
			$iNow = (defined('TIMESTAMP_NOW') ? TIMESTAMP_NOW : time());

			if(!empty($aJsonData['signature']['hash']) && !empty($aJsonData['signature']['time']) && !empty($aJsonData['signature']['user']))
			{
				// Validate timestamp
				$iMinTime = strtotime('-1 Minutes', $iNow);
				$iMaxTime = strtotime('+1 Minutes', $iNow);

				if(($aJsonData['signature']['time'] < $iMinTime) && ($aJsonData['signature']['time'] > $iMaxTime))
				{
					if($bSendOutput)
					{
						$aJsonData = ['status' => ['error' => true, 'code' => '', 'description' => 'Invalid timestamp in signature.', 'debug' => 'Given time is ' . $aJsonData['signature']['time'] . ', but should be between ' . $iMinTime . ' and ' . $iMaxTime, 'http' => null]];
						static::output($aJsonData, false, false, !empty($aJsonData['debug']['status']));
					}

					if($bDebug)
					{
						echo 'Invalid timestamp in signature.<br>Given time is ' . $aJsonData['signature']['time'] . ', but should be between ' . $iMinTime . ' and ' . $iMaxTime;
					}

					return false;
				}


				// Validate user
				if(strcmp($aJsonData['signature']['user'], $sApiUser) !== 0)
				{
					if($bSendOutput)
					{
						$aJsonData = ['status' => ['error' => true, 'code' => '', 'description' => 'Invalid user in signature.', 'debug' => 'signature[user] does not match the user in our system (Maybe case-sensitive issue?).', 'http' => null]];
						static::output($aJsonData, false, false, !empty($aJsonData['debug']['status']));
					}

					if($bDebug)
					{
						echo 'Invalid user in signature.<br>signature[user] does not match any user in our system.';
					}

					return false;
				}


				// Validate hash
				$sHashString = static::encode($aJsonData['data'], 0) . '|' . $aJsonData['signature']['time'] . '|' . $sApiUser . '|' . $sApiPassword;
				$sHash = hash('SHA512', $sHashString);

				if(strcasecmp($sHash, $aJsonData['signature']['hash']) !== 0)
				{
					if($bSendOutput)
					{
						$aJsonData = ['status' => ['error' => true, 'code' => '', 'description' => 'Invalid hash in signature.', 'debug' => 'Signature should be formatted: SHA512(JSON(data)|TIMESTAMP|API_USER|API_PASSWORD)', 'http' => null]];
						static::output($aJsonData, false, false, !empty($aJsonData['debug']['status']));
					}

					if($bDebug)
					{
						echo 'Invalid hash in signature.<br>Signature should be formatted: SHA512(JSON(data)|TIMESTAMP|API_USER|API_PASSWORD).';
					}

					return false;
				}

				return true;
			}


			if($bSendOutput)
			{
				$aJsonData = ['status' => ['error' => true, 'code' => '', 'description' => 'Invalid signature; time, user and/or hash is missing.', 'http' => null]];
				clsJson::output($aJsonData, false, false, !empty($aJsonData['debug']['status']));
			}

			if($bDebug)
			{
				echo 'Cannot detect signature[time], signature[user] or signature[hash].';
			}

			return false;
		}


		/*
			Verify JSON response data with given user/password (send from server to client)
		*/
		public static function verifyResponse(array $aJsonData, string $sApiUser, string $sApiPassword, bool $bDebug = false)
		{
			$iNow = (defined('TIMESTAMP_NOW') ? TIMESTAMP_NOW : time());

			if(!empty($aJsonData['signature']['hash']) && !empty($aJsonData['signature']['time']) && !empty($aJsonData['signature']['user']))
			{
				// Validate timestamp
				$iMinTime = strtotime('-1 Minutes', $iNow);
				$iMaxTime = strtotime('+1 Minutes', $iNow);

				if(($aJsonData['signature']['time'] < $iMinTime) && ($aJsonData['signature']['time'] > $iMaxTime))
				{
					if($bDebug)
					{
						echo 'Invalid timestamp in signature.<br>Given time is ' . $aJsonData['signature']['time'] . ', but should be between ' . $iMinTime . ' and ' . $iMaxTime;
					}

					return false;
				}


				// Validate user
				if(strcasecmp($aJsonData['signature']['user'], $sApiUser) !== 0)
				{
					if($bDebug)
					{
						echo 'Invalid user in signature.<br>signature[user] does not match any user in our system.';
					}

					return false;
				}


				// Validate hash
				$sHashString = static::encode($aJsonData['data'], 0) . '|' . $aJsonData['signature']['time'] . '|' . $sApiUser . '|' . $sApiPassword;
				$sHash = hash('SHA512', $sHashString);

				if(strcasecmp($sHash, $aJsonData['signature']['hash']) !== 0)
				{
					if($bDebug)
					{
						echo 'Invalid hash in signature.<br>Signature should be formatted: SHA512(JSON(data)|TIMESTAMP|API_USER|API_PASSWORD).';
					}

					return false;
				}

				return true;
			}
			elseif(isset($aJsonData['status']['error']) && !empty($aJsonData['status']['error']))
			{
				// Signature or User can be empty on ERROR
				return true;
			}

			if($bDebug)
			{
				echo 'Cannot detect signature[time], signature[user] or signature[hash].';
			}

			return false;
		}



		public static function getRelativePath(string $sAbsolutePath)
		{
			if(defined('ROOT_PATH') && $sAbsolutePath)
			{
				return clsFile::getRelativePath(str_replace('\\', '/', $sAbsolutePath), false, true);
			}

			return $sAbsolutePath;
		}

		public static function getToken(array $aBody, string $sSecret, int $iExpire = 3600)
		{
			$aHeader = [
				'alg' => 'sha512',
				'exp' => (($iExpire < 1000000) ? (time() + $iExpire) : $iExpire),
				'typ' => 'JWT',
			];

			$sJWT = base64_encode(json_encode($aHeader, JSON_UNESCAPED_UNICODE));
			$sJWT .= '.' . base64_encode(json_encode($aBody, JSON_UNESCAPED_UNICODE));
			$sJWT .= '.' . base64_encode(clsString::toHash($sJWT, 'sha512', $sSecret));

			return $sJWT;
		}

		public static function query(string|false $sQuery, ?string $sFile = null, ?int $iLine = null)
		{
			if($sQuery === false)
			{
				static::$aQueries = [];
			}
			elseif($sFile || $iLine)
			{
				static::$aQueries[] = ['query' => $sQuery, 'file' => $sFile, 'line' => $iLine];
			}
			else
			{
				static::$aQueries[] = $sQuery;
			}
		}

		public static function validateToken(mixed $sToken, string $sSecret)
		{
			if(is_array($sToken)) // Treat as post data
			{
				$sToken = clsBrowser::getToken() ?: clsArray::getText($sToken, 'token') ?: '';
			}
			elseif(!is_string($sToken)) // Analyse post data
			{
				$sToken = clsBrowser::getToken() ?: clsPost::getText('token') ?: '';
			}

			if($aToken = explode('.', $sToken))
			{
				if(sizeof($aToken) == 3)
				{
					$aHeader = json_decode(base64_decode($aToken[0]), true, 3);
					$aBody = json_decode(base64_decode($aToken[1]), true, 3);
					$sSignature = base64_decode($aToken[2]);
					$sSignatureCompare = clsString::toHash($aToken[0] . '.' . $aToken[1], 'sha512', $sSecret);

					if(empty($aHeader['typ']) || ($aHeader['typ'] != 'JWT'))
					{
						return false;
					}
					elseif(empty($aHeader['alg']) || ($aHeader['alg'] != 'sha512'))
					{
						return false;
					}
					elseif(empty($aHeader['exp']) || ($aHeader['exp'] < time()))
					{
						return false;
					}
					elseif(strcasecmp($sSignature, $sSignatureCompare))
					{
						return false;
					}

					return $aBody ?: [];
				}

				return false;
			}

			return null;
		}

		public static function sortKeys(array $aArray)
		{
			ksort($aArray);

			foreach($aArray as $k => $v)
			{
				if(is_array($v))
				{
					$aArray[$k] = static::sortKeys($v);
				}
			}

			return $aArray;
		}

		public static function delete(string $sRequestUrl, array $aRequestData, array $aRequestSettings = [])
		{
			$aRequestSettings['method'] = 'DELETE';
			return clsHttp::json($sRequestUrl, ($aRequestData ? clsJson::encode($aRequestData) : false), $aRequestSettings);
		}

		public static function get(array|string $sRequestUrl, array|bool $aRequestData = false, array|true $aRequestSettings = [])
		{
			$aRequestSettings['method'] = ($aRequestData ? 'POST' : 'GET');
			return clsHttp::json($sRequestUrl, ($aRequestData ? clsJson::encode($aRequestData) : false), $aRequestSettings);
		}

		public static function patch(string $sRequestUrl, array $aRequestData = [], array $aRequestSettings = [])
		{
			$aRequestSettings['method'] = 'PATCH';
			return clsHttp::json($sRequestUrl, ($aRequestData ? clsJson::encode($aRequestData) : false), $aRequestSettings);
		}

		public static function post(string $sRequestUrl, array $aRequestData = [], array $aRequestSettings = [])
		{
			$aRequestSettings['method'] = 'POST';
			return clsHttp::json($sRequestUrl, ($aRequestData ? clsJson::encode($aRequestData) : false), $aRequestSettings);
		}

		public static function put(string $sRequestUrl, array $aRequestData = [], array $aRequestSettings = [])
		{
			$aRequestSettings['method'] = 'PUT';
			return clsHttp::json($sRequestUrl, ($aRequestData ? clsJson::encode($aRequestData) : false), $aRequestSettings);
		}

		public static function getResponseStatus()
		{
			return clsHttp::getResponseStatus();
		}
	}
