<?php

	require_once(CORE_PATH . '/php/external/phpmailer/Exception.php');
	require_once(CORE_PATH . '/php/external/phpmailer/PHPMailer.php');
	// require_once(CORE_PATH . '/php/external/phpmailer/POP3.php');
	require_once(CORE_PATH . '/php/external/phpmailer/SMTP.php');

	class clsMail
	{
		protected static $aAccounts = null;
		protected static $sError = null;

		// Send HTML mail
		public static function debug(string $sFromName, string $sFromMail, string $sToMail, string $sSubject, string $sMessage, array|false $aFiles = false, int $iPriority = 3, string $sBounceMail = '', array $aCC = [], array $aBCC = [], bool $bReturnOutput = true)
		{
			$aData = [];
			$aData['MailFromName'] = $sFromName;
			$aData['MailFromAddress'] = $sFromMail;
			$aData['MailToAddress'] = $sToMail;
			$aData['MailSubject'] = $sSubject;
			$aData['MailMessage'] = $sMessage;
			$aData['MailAttachments'] = $aFiles;
			$aData['MailPriority'] = $iPriority;
			$aData['MailBounceAddress'] = $sBounceMail;
			$aData['MailCC'] = $aCC;
			$aData['MailBCC'] = $aBCC;

			if($bReturnOutput)
			{
				return clsArray::toTable($aData, true);
			}
			else
			{
				echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
				echo clsArray::toTable($aData, true);
			}

			return true;
		}

		public static function escapeHtml(string $sString, bool $bStrict = false)
		{
			return clsString::escapeHtml($sString, $bStrict);
		}

		public static function getAccount(string $sEmail)
		{
			static::loadAccounts();

			if(!empty(static::$aAccounts[$sEmail]))
			{
				return static::$aAccounts[$sEmail];
			}

			return false;
		}

		public static function getAccounts()
		{
			static::loadAccounts();
			return array_keys(static::$aAccounts ?: []);
		}

		public static function getAccountOptions(?string $sDomain = null, array $aParams = [])
		{
			$aOptions = [];

			if($aAccounts = static::getAccounts())
			{
				foreach($aAccounts as $sEmail)
				{
					if($sDomain && !clsString::endsWith($sEmail, '@' . $sDomain))
					{
						continue;
					}

					$aOptions[] = ['label' => $sEmail, 'value' => $sEmail];
				}
			}

			return clsArray::toOptions($aOptions, $aParams);
		}

		public static function getError()
		{
			return static::$sError;
		}

		// Check if a string contains common mail headers
		public static function hasMailHeaders(string $sString)
		{
			if(preg_match('/cc:|bcc:|to:|from:|content-disposition:|content-style:|content-type:/i', $sString))
			{
				return true;
			}

			return false;
		}

		public static function loadAccounts(bool $bRefresh = false)
		{
			if(is_null(static::$aAccounts) || $bRefresh)
			{
				static::$aAccounts = [];

				if(clsDatabase::isTable('#_mailaccounts'))
				{
					$sql = "SELECT * FROM `#_mailaccounts` WHERE (`record_status` = '1') ORDER BY `email` ASC, `record_id` ASC;";
					if($aAccounts = clsDatabase::getRecords($sql))
					{
						foreach($aAccounts as $k => $aAccount)
						{
							if(clsSyntax::isEncrypted($aAccount['pass']))
							{
								$aAccount['pass'] = clsString::decrypt($aAccount['pass']);
							}

							static::setAccount($aAccount['email'], $aAccount['user'], $aAccount['pass'], $aAccount['host'], $aAccount['port'], $aAccount['protocol']);
						}
					}
				}
			}
		}

		public static function saveLog(string $sStatus, string $sToMail, string $sFromMail, string $sSubject, string $sMessage, bool $bHtml = false)
		{
			$sLogFile = false;

			if(is_dir(ROOT_PATH . '/temp/mails'))
			{
				$sLogFile = ROOT_PATH . '/temp/mails/' . strtolower($sToMail) . '.' . TIMESTAMP_YMD . '.' . clsRandom::getCode(16) . '.' . ($bHtml ? 'html' : 'txt');
			}
			elseif(is_dir(ROOT_PATH . '/temp/logs'))
			{
				$sLogFile = ROOT_PATH . '/temp/logs/mail.' . strtolower($sToMail) . '.' . TIMESTAMP_YMD . '.' . clsRandom::getCode(16) . '.' . ($bHtml ? 'html' : 'txt');
			}

			if($sLogFile)
			{
				$sLogData = 'PHP MAILER LOG


Status:         ' . $sStatus . ($bHtml ? '<br>' : '') . '
To:             ' . $sToMail . ($bHtml ? '<br>' : '') . '
From:           ' . $sFromMail . ($bHtml ? '<br>' : '') . '
Date:           ' . date('d-m-Y, H:i:s', TIMESTAMP_NOW) . ($bHtml ? '<br>' : '') . '
Subject:        ' . $sSubject . ($bHtml ? '<br><br><br>' : '') . '


' . $sMessage . ($bHtml ? '<br><br><br>' : '') . '


--------------------------------------------------------------------------------' . ($bHtml ? '<br>' : '') . '
CLIENT IP:      ' . (empty($_SERVER['REMOTE_ADDR']) ? '???' : $_SERVER['REMOTE_ADDR']) . ($bHtml ? '<br>' : '') . '
REQUEST_URL:    ' . (empty($_SERVER['REQUEST_URI']) ? '???' : $_SERVER['REQUEST_URI']) . ($bHtml ? '<br>' : '') . '
SELF_URL:       ' . (defined('SELF_URL') ? SELF_URL : '???');

				if($aAccount = static::getAccount($sFromMail))
				{
					$sLogData .= '

SMTP USER:      ' . $aAccount['user'] . '
SMTP PASS:      ' . str_repeat('*', strlen($aAccount['pass'])) . '
SMTP HOST:      ' . $aAccount['host'] . '
SMTP PORT:      ' . $aAccount['port'] . '
SMTP SECURITY:  ' . $aAccount['protocol'];
				}

				clsFile::append($sLogFile, $sLogData);
			}
		}

		// Send HTML mail
		public static function sendHtml(string $sFromName, string $sFromMail, string $sToMail, string $sSubject, string $sMessage, array|false $aFiles = false, int $iPriority = 3, string $sBounceMail = '', mixed $aCC = [], mixed $aBCC = [])
		{
			static::$sError = null;
			$bDebugMessages = class_exists('clsDebug');

			if($aAccount = static::getAccount($sFromMail))
			{
				$oPhpMailer = new \PHPMailer\PHPMailer\PHPMailer();

				$oPhpMailer->isSMTP();
				$oPhpMailer->Host = $aAccount['host'];
				$oPhpMailer->Port = $aAccount['port'];

				if(!empty($aAccount['user']) && !empty($aAccount['pass']))
				{
					$oPhpMailer->SMTPAuth = true;
					$oPhpMailer->SMTPSecure = $aAccount['protocol'];

					$oPhpMailer->Username = $aAccount['user'];
					$oPhpMailer->Password = $aAccount['pass'];
				}

				// $oPhpMailer->Encoding = '7bit';
				// $oPhpMailer->LE = LF;

				$oPhpMailer->CharSet = 'UTF-8';

				$oPhpMailer->AddAddress($sToMail);
				$oPhpMailer->Sender = $sFromMail;
				$oPhpMailer->From = $sFromMail;
				$oPhpMailer->FromName = $sFromName;

				$oPhpMailer->Priority = $iPriority;
				$oPhpMailer->Subject = $sSubject;
				// $oPhpMailer->Body = $sMessage;
				$oPhpMailer->AltBody = 'Please use a HTML compatible email viewer!';
				$oPhpMailer->MsgHTML($sMessage);

				if($aFiles)
				{
					foreach($aFiles as $aFile)
					{
						if(is_array($aFile) && isset($aFile['path']) && isset($aFile['name']))
						{
							$sFileName = $aFile['name'];
							$sFilePath = $aFile['path'];
						}
						elseif(is_string($aFile) && !empty($aFile))
						{
							$sFileName = clsFile::getName($aFile, false, true);
							$sFilePath = $aFile;
						}

						$oPhpMailer->AddAttachment($sFilePath, $sFileName);
					}
				}

				if($aCC && is_array($aCC))
				{
					foreach($aCC as $sEmail)
					{
						$oPhpMailer->AddCC($sEmail);
					}
				}

				if($aBCC && is_array($aBCC))
				{
					foreach($aBCC as $sEmail)
					{
						$oPhpMailer->AddBCC($sEmail);
					}
				}

				if($oPhpMailer->Send())
				{
					if($bDebugMessages)
					{
						clsDebug::notice('PHPMailer:  SUCCESS' . LF . 'To:         ' . $sToMail . LF . 'Subject:    ' . $sSubject, __FILE__, __LINE__);
					}

					static::saveLog('SUCCESS', $sToMail, $sFromMail, $sSubject, $sMessage, true);
				}
				else
				{
					static::$sError = $oPhpMailer->ErrorInfo;

					if($bDebugMessages)
					{
						clsDebug::warning('PHPMailer:  FAILURE' . LF . 'Error:      ' . $oPhpMailer->ErrorInfo . LF . 'To:         ' . $sToMail . LF . 'Subject:    ' . $sSubject, __FILE__, __LINE__);
					}

					static::saveLog('FAILURE<br>Error:          ' . $oPhpMailer->ErrorInfo, $sToMail, $sFromMail, $sSubject, $sMessage, true);
					return false;
				}
			}
			elseif(!defined('ROOT_URL') || clsUrl::isLocalhost(ROOT_URL))
			{
				static::saveLog('TEST MAIL ON LOCALHOST', $sToMail, $sFromMail, $sSubject, $sMessage, true);
			}
			else
			{
				static::saveLog('FAILURE<br>Error:          Unknown SMTP account "' . $sFromMail . '".', $sToMail, $sFromMail, $sSubject, $sMessage, true);
				return false;
			}

			return true;
		}

		// Send TEXT mail
		public static function sendText(string $sFromName, string $sFromMail, string $sToMail, string $sSubject, string $sMessage, array|false $aFiles = false, int $iPriority = 3, string $sBounceMail = '', mixed $aCC = [], mixed $aBCC = [])
		{
			static::$sError = null;
			$bDebugMessages = class_exists('clsDebug');

			if($aAccount = static::getAccount($sFromMail))
			{
				$oPhpMailer = new \PHPMailer\PHPMailer\PHPMailer();

				$oPhpMailer->isSMTP();
				$oPhpMailer->Host = $aAccount['host'];
				$oPhpMailer->Port = $aAccount['port'];

				if(!empty($aAccount['user']) && !empty($aAccount['pass']))
				{
					$oPhpMailer->SMTPAuth = true;
					$oPhpMailer->SMTPSecure = $aAccount['protocol'];

					$oPhpMailer->Username = $aAccount['user'];
					$oPhpMailer->Password = $aAccount['pass'];
				}

				// $oPhpMailer->Encoding = '7bit';
				// $oPhpMailer->LE = LF;

				$oPhpMailer->CharSet = 'UTF-8';

				$oPhpMailer->AddAddress($sToMail);
				$oPhpMailer->Sender = $sFromMail;
				$oPhpMailer->From = $sFromMail;
				$oPhpMailer->FromName = $sFromName;

				$oPhpMailer->Priority = $iPriority;
				$oPhpMailer->Subject = $sSubject;
				$oPhpMailer->Body = $sMessage;

				if($aFiles)
				{
					foreach($aFiles as $aFile)
					{
						if(is_array($aFile) && isset($aFile['path']) && isset($aFile['name']))
						{
							$sFileName = $aFile['name'];
							$sFilePath = $aFile['path'];
						}
						elseif(is_string($aFile) && !empty($aFile))
						{
							$sFileName = clsFile::getName($aFile, false, true);
							$sFilePath = $aFile;
						}

						$oPhpMailer->AddAttachment($sFilePath, $sFileName);
					}
				}

				if($aCC && is_array($aCC))
				{
					foreach($aCC as $sEmail)
					{
						$oPhpMailer->AddCC($sEmail);
					}
				}

				if($aBCC && is_array($aBCC))
				{
					foreach($aBCC as $sEmail)
					{
						$oPhpMailer->AddBCC($sEmail);
					}
				}

				if($oPhpMailer->Send())
				{
					if($bDebugMessages)
					{
						clsDebug::notice('PHPMailer:  SUCCESS' . LF . 'To:         ' . $sToMail . LF . 'Subject:    ' . $sSubject, __FILE__, __LINE__);
					}

					static::saveLog('SUCCESS', $sToMail, $sFromMail, $sSubject, $sMessage, true);
				}
				else
				{
					static::$sError = $oPhpMailer->ErrorInfo;

					if($bDebugMessages)
					{
						clsDebug::warning('PHPMailer:  FAILURE' . LF . 'Error:      ' . $oPhpMailer->ErrorInfo . LF . 'To:         ' . $sToMail . LF . 'Subject:    ' . $sSubject, __FILE__, __LINE__);
					}

					static::saveLog('FAILURE<br>Error:          ' . $oPhpMailer->ErrorInfo, $sToMail, $sFromMail, $sSubject, $sMessage, true);
					return false;
				}
			}
			elseif(!defined('ROOT_URL') || clsUrl::isLocalhost(ROOT_URL))
			{
				static::saveLog('TEST MAIL ON LOCALHOST', $sToMail, $sFromMail, $sSubject, $sMessage, true);
			}
			else
			{
				static::saveLog('FAILURE<br>Error:          Unknown SMTP account "' . $sFromMail . '".', $sToMail, $sFromMail, $sSubject, $sMessage, true);
				return false;
			}

			return true;
		}

		public static function setAccount(string $sEmail, string $sUser, string $sPass, string $sHost = 'smtp.gmail.com', int $iPort = 587, string $sProtocol = 'tls')
		{
			static::loadAccounts();

			static::$aAccounts[$sEmail] = [
				'email' => $sEmail,
				'host' => $sHost,
				'pass' => $sPass,
				'port' => $iPort,
				'protocol' => (($sProtocol == 'tls') ? 'tls' : ''),
				'user' => $sUser,
			];
		}
	}
