<?php

	class clsHttp
	{
		protected static $aResponseInfo = null;

		// Destroy a resource
		public static function delete(string $sRequestUrl, array $aRequestSettings = [])
		{
			$aRequestSettings['method'] = 'DELETE';
			return self::execute($sRequestUrl, false, $aRequestSettings);
		}

		// Fetch a file/image and store it
		public static function download(string $sRequestUrl, string $sFilePath, array|false $aRequestData = false, array $aRequestSettings = [])
		{
			$aRequestSettings['trim'] = false;
			$aRequestSettings['path'] = $sFilePath; // Download & Write to file (prevent memory usage)

			return self::execute($sRequestUrl, $aRequestData, $aRequestSettings);
		}

		// Execute a HTTP Request
		public static function execute(string $sRequestUrl, array|string|false $aRequestData = false, array $aRequestSettings = [])
		{
			static::$aResponseInfo = null;

			$bRequestDebug = !empty($aRequestSettings['debug']); // Enable debug mode (Default: false)
			$bRequestHeader = (array_key_exists('header', $aRequestSettings) && !empty($aRequestSettings['return'])); // Include header in response? (Default: false)
			$aRequestHeaders = (empty($aRequestSettings['headers']) ? [] : $aRequestSettings['headers']); // Additional headers (Default: [])
			$sRequestMethod = (array_key_exists('method', $aRequestSettings) ? strtoupper($aRequestSettings['method']) : false);
			$bRequestRedirect = !(array_key_exists('redirect', $aRequestSettings) && empty($aRequestSettings['redirect'])); // Follow "Location: ??" in header (Default: true)
			$iRequestTimeout = (array_key_exists('timeout', $aRequestSettings) && intval($aRequestSettings['timeout'])) ? intval($aRequestSettings['timeout']) : 30; // Set cURL timeout (Default: 30)
			$bRequestTrim = !(array_key_exists('trim', $aRequestSettings) && empty($aRequestSettings['trim'])); // Trim response (Default: true)
			$bRequestUnicode = !(array_key_exists('unicode', $aRequestSettings) && empty($aRequestSettings['unicode'])); // Force unicode (Default: true)
			$sRequestPath = (empty($aRequestSettings['path']) ? false : strval($aRequestSettings['path'])); // Stream response to this file and return true/false instead of the response (Default: false)
			$bJson = false;

			foreach($aRequestHeaders as $sKey => $sHeader)
			{
				if(!is_numeric($sKey)) // Keyed headers need to be restuructured
				{
					if(strpos($sKey, ': ') === false)
					{
						$aRequestHeaders[] = $sKey . ': ' . $sHeader;
					}

					unset($aRequestHeaders[$sKey]);
				}
			}

			if(!empty($aRequestSettings['bearer']))
			{
				$aRequestHeaders[] = 'Authorization: Bearer ' . strval($aRequestSettings['bearer']);
			}
			elseif(!empty($aRequestSettings['token']))
			{
				$aRequestHeaders[] = 'Authorization: ' . strval($aRequestSettings['token']);
			}

			if(!empty($aRequestSettings['signature']))
			{
				$aRequestHeaders[] = 'X-Signature: ' . strval($aRequestSettings['signature']);
			}


			$sUrl = '';
			$aUrl = parse_url($sRequestUrl);

			$iUrlQueryOffset = strpos($sRequestUrl, '?');
			$sUrlQuery = '';

			if($iUrlQueryOffset !== false)
			{
				$sUrlQuery = substr($sRequestUrl, $iUrlQueryOffset + 1);
				$sUrlQuery = str_replace(':', '%3A', $sUrlQuery);

				$aUrl['query'] = $sUrlQuery;
			}

			if(in_array($aUrl['scheme'], array('ssl', 'https')))
			{
				$sUrl .= 'https://';

				if(empty($aUrl['port']))
				{
					$aUrl['port'] = 443;
				}
			}
			else
			{
				$sUrl .= 'http://';

				if(empty($aUrl['port']))
				{
					$aUrl['port'] = 80;
				}
			}

			$sUrl .= $aUrl['host'] . (empty($aUrl['path']) ? '/' : $aUrl['path']) . (!empty($aUrl['query']) ? '?' . $aUrl['query'] : '');

			if(is_array($aRequestData))
			{
				$sPostData = clsString::replace(array('%5B', '%5D'), array('[', ']'), http_build_query($aRequestData));
			}
			elseif(is_string($aRequestData))
			{
				$sPostData = $aRequestData;
				$bJson = in_array(substr($sPostData, 0, 1), ['{', '[']); // Detect JSON formatted POST data
			}
			else
			{
				$sPostData = false;
			}


			// Stream the response directly to a file (memory usage stays limited to the cURL buffer)
			$oFile = false;
			$sFileTempPath = false;

			if($sRequestPath = clsFile::getAbsolutePath($sRequestPath))
			{
				$sFolderPath = dirname($sRequestPath);

				if(!is_dir($sFolderPath) && !@mkdir($sFolderPath, 0777, true) && !is_dir($sFolderPath))
				{
					if($bRequestDebug)
					{
						die('clsHttp::execute() - Unable to create folder: ' . $sFolderPath);
					}

					return false;
				}

				// Write to a temporary file first, so an incomplete download never replaces the target file
				$sFileTempPath = $sRequestPath . '.' . uniqid() . '.part';
				$oFile = @fopen($sFileTempPath, 'wb');

				if($oFile === false)
				{
					if($bRequestDebug)
					{
						die('clsHttp::execute() - Unable to open file for writing: ' . $sFileTempPath);
					}

					return false;
				}
			}


			$oCurl = curl_init();

			if($bRequestRedirect)
			{
				curl_setopt($oCurl, CURLOPT_COOKIEFILE, TEMP_PATH . '/cookies/' . md5($sRequestUrl) . '.txt');
				curl_setopt($oCurl, CURLOPT_COOKIEJAR, TEMP_PATH . '/cookies/' . md5($sRequestUrl) . '.txt');
			}

			curl_setopt($oCurl, CURLOPT_FOLLOWLOCATION, $bRequestRedirect);
			curl_setopt($oCurl, CURLOPT_HEADER, ($bRequestHeader && !$oFile)); // Never write headers into the file
			curl_setopt($oCurl, CURLOPT_PORT, $aUrl['port']);

			if($oFile)
			{
				curl_setopt($oCurl, CURLOPT_FILE, $oFile);
			}
			else
			{
				curl_setopt($oCurl, CURLOPT_RETURNTRANSFER, 1);
			}

			curl_setopt($oCurl, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($oCurl, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($oCurl, CURLOPT_TIMEOUT, $iRequestTimeout);
			curl_setopt($oCurl, CURLOPT_URL, $sUrl);
			curl_setopt($oCurl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/84.0.4147.105 Safari/537.36');

			if($sPostData)
			{
				$aRequestHeaders[] = 'Content-Length: ' . clsString::getLength($sPostData);

				if($bJson)
				{
					$aRequestHeaders[] = 'Content-Type: application/json; charset=UTF-8';

					if(empty($sRequestMethod) || ($sRequestMethod == 'GET'))
					{
						$sRequestMethod = 'POST';
					}
				}
				else
				{
					$aRequestHeaders[] = 'Content-Type: application/x-www-form-urlencoded; charset=UTF-8';
					curl_setopt($oCurl, CURLOPT_POST, true);
				}

				curl_setopt($oCurl, CURLOPT_POSTFIELDS, $sPostData);
			}

			if($sRequestMethod && in_array($sRequestMethod, ['DELETE', 'GET', 'PATCH', 'POST', 'PUT']))
			{
				curl_setopt($oCurl, CURLOPT_CUSTOMREQUEST, $sRequestMethod);
			}

			if($aRequestHeaders)
			{
				curl_setopt($oCurl, CURLOPT_HTTPHEADER, $aRequestHeaders);
			}


			if($bRequestDebug === true)
			{
				$sRequest  = 'Requested URL: ' . $sUrl . "\r\n";
				$sRequest .= 'Portnumber: ' . $aUrl['port'] . "\r\n";
				$sRequest .= 'Timeout: ' . $iRequestTimeout . "\r\n\r\n";

				if($aRequestHeaders)
				{
					$sRequest .= implode("\r\n", $aRequestHeaders) . "\r\n\r\n";
				}

				if($sPostData)
				{
					$sRequest .= 'Posted data: ' . $sPostData . "\r\n";
				}

				echo "\r\n" . "\r\n" . '<h1>SEND DATA:</h1>' . "\r\n" . '<code style="display: block; background: #E0E0E0; border: #000000 solid 1px; padding: 10px;">' . clsString::replace(array("\n", "\r"), array('<br>' . "\r\n", ''), clsString::escapeHtml($sRequest)) . '</code>' . "\r\n" . "\r\n";
			}

			if($bRequestDebug)
			{
				$sResponse = @curl_exec($oCurl);
			}
			else
			{
				$sResponse = curl_exec($oCurl);
			}

			static::$aResponseInfo = curl_getinfo($oCurl);
			$sCurlError = curl_error($oCurl);

			// curl_close($oCurl);


			// Response was streamed to a file
			if($oFile)
			{
				fclose($oFile);

				$iResponseStatus = intval(static::getResponseInfo('http_code', 0));

				if($bRequestDebug === true)
				{
					$sReceived  = 'Status: ' . $iResponseStatus . "\r\n";
					$sReceived .= 'File: ' . $sRequestPath . "\r\n";
					$sReceived .= 'Size: ' . intval(static::getResponseInfo('size_download', 0)) . ' bytes' . "\r\n";

					echo "\r\n" . "\r\n" . '<h1>RECIEVED DATA:</h1>' . "\r\n" . '<code style="display: block; background: #E0E0E0; border: #000000 solid 1px; padding: 10px;">' . clsString::replace(array("\n", "\r"), array('<br>' . "\r\n", ''), clsString::escapeHtml($sReceived)) . '</code>' . "\r\n" . "\r\n";
				}

				if(($sResponse === false) || ($iResponseStatus >= 400))
				{
					@unlink($sFileTempPath);

					if($bRequestDebug && ($sResponse === false))
					{
						debug_print_backtrace();
						die('clsHttp::execute() - Curl error: ' . $sCurlError);
					}

					return false;
				}

				if(@rename($sFileTempPath, $sRequestPath))
				{
					@chmod($sRequestPath, 0777);
					return true;
				}

				@unlink($sFileTempPath);
				return false;
			}


			// Force to unicode
			if($bRequestUnicode)
			{
				$sResponse = clsString::toUnicode($sResponse);
			}


			if($bRequestDebug === true)
			{
				echo "\r\n" . "\r\n" . '<h1>RECIEVED DATA:</h1>' . "\r\n" . '<code style="display: block; background: #E0E0E0; border: #000000 solid 1px; padding: 10px;">' . clsString::replace(array("\n", "\r"), array('<br>' . "\r\n", ''), clsString::escapeHtml($sResponse)) . '</code>' . "\r\n" . "\r\n";
			}


			if($sResponse === false)
			{
				if($bRequestDebug)
				{
					debug_print_backtrace();
					die('clsHttp::execute() - Curl error: ' . $sCurlError);
				}

				return false;
			}
			elseif(empty($sResponse))
			{
				return '';
			}

			if($bRequestTrim)
			{
				return trim($sResponse);
			}

			return $sResponse;
		}

		// Retrieve Resource(s) - Use $aRequestData to submit filter/sort instructions
		public static function get(array|string $sRequestUrl, array|bool|null $aRequestData = false, array|true $aRequestSettings = [])
		{
			$aRequestSettings['method'] = (empty($aRequestData) ? 'GET' : 'POST');
			return self::execute($sRequestUrl, $aRequestData, $aRequestSettings);
		}

		// Retrieve Resource(s) - Use $aRequestData to submit filter/sort instructions
		public static function json(string $sRequestUrl, array|false $aRequestData = false, array $aRequestSettings = [])
		{
			if($sResponse = self::execute($sRequestUrl, $aRequestData, $aRequestSettings))
			{
				if(is_string($sResponse) && in_array(substr($sResponse, 0, 1), ['{', '[']))
				{
					return json_decode($sResponse, true);
				}
				elseif(is_string($sResponse) && ($sResponse !== ''))
				{
					return ['data' => $sResponse, 'status' => static::getResponseStatus()];
				}
				elseif(defined('DEBUG_MODE') && DEBUG_MODE)
				{
					echo 'Invalid HTTP response for: ' . $sRequestUrl;

					if(is_array($aRequestData))
					{
						echo BRLF . '================================================================================' . BRLF;
						echo clsArray::toTable($aRequestData);
					}

					echo BRLF . '================================================================================' . BRLF;
					echo strval($sResponse);
					echo BRLF . '================================================================================' . BRLF;
					echo 'FILE: ' . __FILE__ . BRLF . 'LINE: ' . __LINE__;
					exit;
				}

				clsDebug::quit('Invalid HTTP response for: ' . $sRequestUrl, __FILE__, __LINE__);
			}

			return [];
		}

		// Update an existing Resource
		public static function patch(string $sRequestUrl, array $aRequestData = [], array $aRequestSettings = [])
		{
			$aRequestSettings['method'] = 'PATCH';
			return self::execute($sRequestUrl, $aRequestData, $aRequestSettings);
		}

		// Retrieve Resource(s) - Use $aRequestData to submit filter/sort instructions
		public static function post(string $sRequestUrl, array $aRequestData = [], array $aRequestSettings = [])
		{
			$aRequestSettings['method'] = 'POST';
			return self::execute($sRequestUrl, $aRequestData, $aRequestSettings);
		}

		// Create a new Resource
		public static function put(string $sRequestUrl, array $aRequestData = [], array $aRequestSettings = [])
		{
			$aRequestSettings['method'] = 'PUT';
			return self::execute($sRequestUrl, $aRequestData, $aRequestSettings);
		}

		public static function getResponseBody(string $sResponse)
		{
			if($aResponse = self::splitResponse($sResponse));
			{
				return $aResponse['body'];
			}

			return '';
		}

		public static function getResponseHeader(string $sResponse)
		{
			if($aResponse = self::splitResponse($sResponse));
			{
				return $aResponse['header'];
			}

			return '';
		}

		// Retrieve headers array
		public static function getResponseHeaders(string $sResponse, bool $bLowercaseKeys = true)
		{
			$sHeader = self::getResponseHeader($sResponse);
			$aLines = explode("\n", $sHeader);

			$aHeaders = array('status' => 200);

			foreach($aLines as $v)
			{
				if(strpos($v, ':'))
				{
					$a = explode(':', $v);
					$k = array_shift($a);

					if($bLowercaseKeys)
					{
						$k = strtolower($k);
					}

					$aHeaders[trim($k)] = trim(implode(':', $a));
				}
				elseif(clsString::startsWith($v, 'HTTP/'))
				{
					$a = explode(' ', $v);
					$aHeaders['status'] = intval($a[1]);
				}
			}

			return $aHeaders;
		}

		public static function getResponseInfo(?string $sKey = null, $xDefault = null)
		{
			if($sKey)
			{
				if(static::$aResponseInfo && is_array(static::$aResponseInfo) && array_key_exists($sKey, static::$aResponseInfo))
				{
					return static::$aResponseInfo[$sKey];
				}
			}
			elseif(static::$aResponseInfo && is_array(static::$aResponseInfo))
			{
				return static::$aResponseInfo;
			}

			return $xDefault;
		}

		// Parse JSON body to array
		public static function getResponseJson(string $sResponse)
		{
			if($aResponse = self::splitResponse($sResponse));
			{
				return json_decode($aResponse['body'], true) ?: [];
			}

			return [];
		}

		public static function getResponseStatus()
		{
			return static::getResponseInfo('http_code');
		}

		// Fetch a file/image and store it
		public static function scrape(string $sRequestUrl, string $sFilePath, array|false $aRequestData = false, array $aRequestSettings = [])
		{
			$sScrapeKey = ((defined('SCRAPE_API_KEY') && SCRAPE_API_KEY) ? SCRAPE_API_KEY : '68c3fc47fa471d09e0e64cfc');
			$sScrapeUrl = 'https://api.scrapingdog.com/scrape?api_key=' . clsString::escapeUrl($sScrapeKey) . '&url=' . clsString::escapeUrl($sRequestUrl) . '&dynamic=false' . (empty($aRequestSettings['stealth']) ? '' : '&stealth_mode=true');

			$aRequestSettings['trim'] = false;
			$aRequestSettings['path'] = $sFilePath;

			return self::execute($sScrapeUrl, $aRequestData, $aRequestSettings);
		}

		// Split response in a header/body part
		public static function splitResponse(string $sResponse)
		{
			$aResponse = [];
			$aHeaders = [];

			preg_match_all('/((?:[^\r\n]+)|(?:(?:[\r]?[\n]){1,}))/', $sResponse, $aResponse);

			while($sLine = array_shift($aResponse[0]))
			{
				$aHeaders[] = $sLine;

				if(($sLine == "\r\n\r\n") || ($sLine == "\n\n"))
				{
					if(substr($aResponse[0][0], 0, 5) != 'HTTP/')
					{
						break;
					}
				}
			}

			$sHeader = trim(implode('', $aHeaders));
			$sBody = trim(implode('', $aResponse[0]));

			return ['header' => $sHeader, 'body' => $sBody];
		}
	}
