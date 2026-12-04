<?php

	class clsBulkSms
	{
		var $sHost = 'api.ek-media.nl';
		var $iPort = 80; // 443 for ssl
		var $sVersion = '2';
		var $sUsername;
		var $sPassword;
		var $sCustomerId;
		var $iCredits = null;
		var $iMaxLength = 160;
		var $sErrorMessage = null;

		public function __construct($sUsername, $sPassword, $sCustomerId, $bSSL = false)
		{
			$this->sUsername = $sUsername;
			$this->sPassword = $sPassword;
			$this->sCustomerId = $sCustomerId;
			$this->iPort = ($bSSL ? 443 : 80);
		}

		protected function doRequest($aParams)
		{
			$sParams = '';

			foreach($aParams as $k => $v)
			{
				$sParams .= ($sParams ? '&' : '') . $k . '=' . urlencode($v);
			}

			$iErrorCode = null;
			$sErrorMessage = null;

			$sHost = (($this->iPort == 443) ? 'ssl://' : '') . $this->sHost;
			$oSocket = @fsockopen($sHost, $this->iPort, $iErrorCode, $sErrorMessage, 2);

			$sRequest = "GET ?" . $sParams . " HTTP/1.1\r\nHost: " . $this->sHost . "\r\nConnection: Close\r\n\r\n";

			if(!$oSocket)
			{
				$aResponse = [
					'apicode' => '0000',
					'apitext' => 'Cannot connect to ' . $sHost . ':' . $this->iPort,
				];
			}
			else
			{
				fputs($oSocket, $sRequest);

				$sResponse = '';

				while($s = fread($oSocket, 2048))
				{
					$sResponse .= $s;
				}

				fclose($oSocket);

				$aResponse = $this->_responseToArray($sResponse);
			}


			// Detect API errors
			if(array_key_exists('apicode', $aResponse) && array_key_exists('apitext', $aResponse))
			{
				if($aResponse['apicode'] !== '1000')
				{
					$this->setError($aResponse['apicode'] . ': ' . $aResponse['apitext']);
					return false;
				}
			}
			else
			{
				if(class_exists('clsDebug', false))
				{
					clsDebug::error('Invalid SMS API Response:', __FILE__, __LINE__);
					clsDebug::error($sResponse, __FILE__, __LINE__);
				}

				$this->setError('0000: Invalid SMS API response');
				return false;
			}

			return $aResponse;
		}

		public function getCredits($bReload = false)
		{
			if($bReload || is_null($this->iCredits))
			{
				$aParams = [
					'command' => 'sms_get_credits',
					'username' => $this->sUsername,
					'password' => $this->sPassword,
					'customer_id' => $this->sCustomerId,
					'version' => $this->sVersion,
				];

				if($aResponse = $this->doRequest($aParams))
				{
					if(array_key_exists('apicredits', $aResponse))
					{
						$this->iCredits = intval($aResponse['apicredits']);
					}
					else
					{
						$this->iCredits = 0;
					}
				}
			}

			return $this->iCredits;
		}

		private function _getEncoding($sString)
		{
			return mb_detect_encoding($sString, 'ASCII,UTF-8,ISO-8859-15');
		}

		public function getError()
		{
			return $this->sErrorMessage ?: '';
		}

		public function getStatus($sMessageId)
		{
			$aStatusses = [
				'000' => 'Message submitted to mobile provider.',
				'100' => 'Message is DELIVERED to destination.',
				'200' => 'Message is UNDELIVERABLE.',
				'300' => 'Message is EXPIRED.',
				'400' => 'Unknown subscriber.',
				'500' => 'Message is BUFFERED by provider.',
				'600' => 'Message is REJECTED by provider.',
				'999' => 'Message is in UNKNOWN STATE.',
			];

			$aParams = [
				'command' => 'sms_get_dlr',
				'username' => $this->sUsername,
				'password' => $this->sPassword,
				'customer_id' => $this->sCustomerId,
				'smsid' => $sMessageId,
				'version' => $this->sVersion,
			];

			if($aResponse = $this->doRequest($aParams))
			{
				// Add apistatustext to the response
				if(!empty($aResponse['apistatus']) && array_key_exists($aResponse['apistatus'], $aStatusses))
				{
					$aResponse['apistatustext'] = $aStatusses[$aResponse['apistatus']];
				}
			}

			return $aResponse;
		}

		public function hasError()
		{
			return !empty($this->sErrorMessage);
		}

		public function isValidSender($sSender, $bSetError = false)
		{
			$sEncoding = $this->_getEncoding($sSender);

			if($sEncoding != 'ASCII')
			{
				if($bSetError)
				{
					$this->setError('Invalid SMS sender; The sender information should be in ASCII' . ($sEncoding ? ', but is in ' . $sEncoding : '') . '.');
				}

				return false;
			}

			// Allowed ASCII characters
			$aASCII = [' ', '-', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '_', 'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z'];
			$aCharacters = str_split($sSender, 1);

			foreach($aCharacters as $sChar)
			{
				if(!in_array($sChar, $aASCII))
				{
					if($bSetError)
					{
						$this->setError('Invalid SMS sender; The sender information contains an illigal character: ' . $sChar);
					}

					return false;
				}
			}

			$iLength = strlen($sSender);

			if($iLength > 11)
			{
				if($bSetError)
				{
					$this->setError('Invalid SMS sender;  The sender information has ' . $iLength . ' characters, but the maximum is 11 characters.');
				}

				return false;
			}

			return true;
		}

		public function isValidMessage($sText, $bSetError = false)
		{
			$sEncoding = $this->_getEncoding($sText);

			if($sEncoding != 'ASCII')
			{
				if($bSetError)
				{
					$this->setError('Invalid SMS message; The message should be in ASCII' . ($sEncoding ? ', but is in ' . $sEncoding : '') . '.');
				}

				return false;
			}

			// Allowed ASCII characters
			$aASCII = ["\n", ' ', '!', '"', '#', '$', '%', '&', '\'', '(', ')', '*', '+', ',', '-', '.', '/', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', ':', ';', '<', '=', '>', '?', '@', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '[', '\\', ']', '^', '_', '`', 'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', '{', '|', '}', '~'];
			$aCharacters = str_split($sText, 1);

			foreach($aCharacters as $sChar)
			{
				if(!in_array($sChar, $aASCII))
				{
					if($bSetError)
					{
						$this->setError('Invalid SMS message; The message contains an illigal character: ' . $sChar);
					}

					return false;
				}
			}

			$iLength = strlen($sText);

			if($iLength > $this->iMaxLength)
			{
				if($bSetError)
				{
					$this->setError('Invalid SMS message; It has ' . $iLength . ' characters, but the maximum is ' . $this->iMaxLength . ' characters.');
				}

				return false;
			}

			return true;
		}

		public function isValidReciever($sReciever, $bSetError = false)
		{
			if(preg_match('/([1-9][0-9]{10,15})/', $sReciever))
			{
				return true;
			}

			if($bSetError)
			{
				$this->setError('Invalid SMS message; The phonenumber of the reciever is invalid and should be formatted 31612345678.');
			}

			return false;
		}

		public function next($iCallsLeft = 5)
		{
			if(is_null($this->iCredits))
			{
				$this->getCredits();
			}

			if($this->iCredits >= $iCallsLeft)
			{
				return true;
			}

			return false;
		}

		private function _responseToArray($sResponse)
		{
			$aLines = explode("\n", trim($sResponse));
			$aResponse = [];

			foreach($aLines as $sLine)
			{
				if(trim($sLine))
				{
					$aLine = explode('=', $sLine);

					if(sizeof($aLine) > 1)
					{
						$sKey = strtolower(trim($aLine[0]));
						$sValue = trim($aLine[1]);

						$aResponse[$sKey] = $sValue;
					}
				}
			}

			return $aResponse;
		}

		public function send($sMessage, $sSender, $sReciever)
		{
			$sMessage = str_replace(["\r\n", "\r"], "\n", trim($sMessage));
			$sSender = trim($sSender);
			$sReciever = trim($sReciever);

			if(!$this->isValidMessage($sMessage, true)) // Validate message
			{
				return false;
			}
			elseif(!$this->isValidSender($sSender, true)) // Validate sender (name or number, upto 11 characters)
			{
				return false;
			}
			elseif(!$this->isValidReciever($sReciever, true)) // Validate reciever (number, 11-16 characters)
			{
				return false;
			}
			else
			{
				$aParams = [
					'command' => 'sms_send_sms',
					'username' => $this->sUsername,
					'password' => $this->sPassword,
					'customer_id' => $this->sCustomerId,
					'to' => $sReciever,
					'from' => $sSender,
					'message' => $sMessage,
					'version' => $this->sVersion,
				];

				if($aResponse = $this->doRequest($aParams))
				{
					if(!is_null($this->iCredits) && !empty($aResponse['apimessagecount']))
					{
						$this->iCredits -= intval($aResponse['apimessagecount']);
					}
				}

				return $aResponse;
			}

			return false;
		}

		public function setError($sMessage)
		{
			$this->sErrorMessage = $sMessage;
		}

		public function setMaxLength($iMaxLength)
		{
			if($iMaxLength < 2)
			{
				// Use 1 message/credit
				$iMaxLength = 160;
			}
			elseif($iMaxLength < 5)
			{
				// Use upto 4 messages/credits (Note: Allow upto 153 characters per message, 7 bytes are reserved for concatenation)
				$iMaxLength = ($iMaxLength * 153);
			}

			$this->iMaxLength = $iMaxLength;
		}
	}
