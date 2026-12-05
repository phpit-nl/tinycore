<?php

	/*
		SEE: https://www.php.net/manual/en/function.imap-open.php

		GMAIL INSTRUCTIONS
		$sMailServer = 'imap.gmail.com:993/imap/ssl';
		https://jeffreifman.com/filtered-open-source-imap-mail-filtering-software-for-php/configuring-gmail/
	*/

	class clsMailbox
	{
		protected $oConnection = null;

		// For IMAP, use hostname: mail.server.com:143
		// For POP3, use hostname: mail.server.com:110/pop3 or mail.server.com:587/pop3 or
		public function __construct(string $sHostname, string $sUsername, string $sPassword)
		{
			// $this->connect('{' . $sHostname . '}INBOX', $sUsername, $sPassword, OP_READONLY);
			$this->connect('{' . $sHostname . '}', $sUsername, $sPassword);

			if(!$this->isConnected())
			{
				clsDebug::error('Cannot connect to: ' . $sHostname, __FILE__, __LINE__);
			}
		}

		public function connect(string $sHostname, string $sUsername, string $sPassword)
		{
			if(!$this->oConnection)
			{
				$this->oConnection = imap_open($sHostname, $sUsername, $sPassword, OP_READONLY, 1, array('DISABLE_AUTHENTICATOR' => 'GSSAPI')) or die('Cannot connect to mailbox: ' . $sHostname);

				if(empty($this->oConnection))
				{
echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
print_r(imap_errors());
echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
print_r(imap_last_error());
echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
print_r(imap_alerts());
echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
exit;
				}
				else
				{
echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
				}
			}

			return !empty($this->oConnection);
		}

		public function disconnect()
		{
			if($this->oConnection)
			{
				imap_close($this->oConnection);
				$this->oConnection = null;
			}

			return true;
		}

		// Get email count
		public function getCount()
		{
			$iCount = imap_num_msg($this->oConnection);
			return $iCount;
		}

		public function getEmail(int $iEmailIndex)
		{
			$oMailHeader = imap_header($this->oConnection, $iEmailIndex);
			$oMailBody = imap_fetchstructure($this->oConnection, $iEmailIndex);

			$aEmailData = array(
				'attachments' => [],
				'html' => '',
				'text' => '',
				'charset' => false,
				'message_id' => false,
				'sender_email' => false,
				'sender_name' => false,
				'subject' => false,
				'timestamp' => false,
			);

			if(!$oMailBody->parts) // Simple body
			{
				$this->_getEmailData($aEmailData, $iEmailIndex, $oMailBody, 0);
			}
			else // Multipart body
			{
				foreach($oMailBody->parts as $k => $v)
				{
					$this->_getEmailData($aEmailData, $iEmailIndex, $v, $k + 1);
				}
			}

			return $aEmailData;
		}

		public function _getEmailData(array &$aEmailData, int $iEmailIndex, object $oPart, string $sPartNumber)
		{
			// DECODE DATA
			$sData = ($sPartNumber ? imap_fetchbody($this->oConnection, $iEmailIndex, $sPartNumber) : imap_body($this->oConnection, $iEmailIndex));

			// Any part may be encoded, even plain text messages, so check everything.
			if($oPart->encoding == 4)
			{
				$sData = quoted_printable_decode($sData);
			}
			elseif($oPart->encoding == 3)
			{
				$sData = base64_decode($sData);
			}

			$aParams = [];

			if($oPart->parameters)
			{
				foreach($oPart->parameters as $oParam)
				{
					$aParams[strtolower($oParam->attribute)] = $oParam->value;
				}
			}

			if($oPart->dparameters)
			{
				foreach($oPart->dparameters as $oParam)
				{
					$aParams[strtolower($oParam->attribute)] = $oParam->value;
				}
			}

			$sFile = false;

			// filename may be encoded, so see imap_mime_header_decode()
			if(!empty($aParams['filename']))
			{
				$sFile = $aParams['filename'];
			}
			elseif(!empty($aParams['name']))
			{
				$sFile = $aParams['name'];
			}

			if($sFile)
			{
				$aEmailData['attachments'][] = array('name' => $sFile, 'data' => $sData);
			}
			elseif(($oPart->type == 0) && !empty($sData))
			{
				// Messages may be split in different parts because of inline attachments, so append parts together with blank row.
				if(strtolower($oPart->subtype) == 'plain')
				{
					$aEmailData['text'] .= trim($sData) . "\n\n";
				}
				else
				{
					$aEmailData['html'] .= $sData . "<br><br>";
				}

				if(!empty($aParams['charset']))
				{
					$aEmailData['charset'] = $aParams['charset'];
				}
			}
			elseif(($oPart->type == 2) && !empty($sData))
			{
				$aEmailData['text'] .= $data."\n\n";
			}

			if($oPart->parts)
			{
				foreach($oPart->parts as $iSubPartNumber => $oSubPart)
				{
					$this->_getEmailData($aEmailData, $iEmailIndex, $oSubPart, $sPartNumber . '.' . ($iSubPartNumber + 1));
				}
			}
		}

		public function getList()
		{
			$aList = imap_headers($this->oConnection);
			return $aList;
		}

		public function isConnected()
		{
			return !empty($this->oConnection);
		}
	}
