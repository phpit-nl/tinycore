<?php

	require_once(__DIR__ . '/external/bulksms.cls.php');
	require_once('settings/sms.php');

	class clsSMS
	{
		private static function doInstall()
		{
			if(!clsDatabase::isTable('#_sms_logs'))
			{
				$sql = "
CREATE TABLE IF NOT EXISTS `#_sms_logs` (
  `record_id` int(11) NOT NULL AUTO_INCREMENT,
  `record_created` int(11) UNSIGNED DEFAULT NULL,
  `apicode` varchar(6) COLLATE utf8_general_ci DEFAULT NULL,
  `apitext` varchar(255) COLLATE utf8_general_ci DEFAULT NULL,
  `apismsid` varchar(32) COLLATE utf8_general_ci DEFAULT NULL,
  `apimessagescount` tinyint(3) UNSIGNED DEFAULT NULL,
  `from` varchar(20) COLLATE utf8_general_ci DEFAULT NULL,
  `to` varchar(20) COLLATE utf8_general_ci DEFAULT NULL,
  `message` text COLLATE utf8_general_ci DEFAULT NULL,
  PRIMARY KEY (`record_id`)
);";
				clsDatabase::execute($sql);
			}

			if(!defined('SMS_API_USERNAME'))
			{
				clsDebug::quit('SMS_API_USERNAME is not defined.', __FILE__, __LINE__);
			}
			elseif(!defined('SMS_API_PASSWORD'))
			{
				clsDebug::quit('SMS_API_PASSWORD is not defined.', __FILE__, __LINE__);
			}
			elseif(!defined('SMS_API_CUSTOMER_ID'))
			{
				clsDebug::quit('SMS_API_CUSTOMER_ID is not defined.', __FILE__, __LINE__);
			}
			elseif(!defined('SMS_API_SENDER_NAME'))
			{
				clsDebug::quit('SMS_API_SENDER_NAME is not defined.', __FILE__, __LINE__);
			}
		}

		public static function send(string $sPhoneNumber, string $sMessage, string|false $sSenderName = false)
		{
			self::doInstall();

			// TODO: Load from settings
			$sUsername = SMS_API_USERNAME;
			$sPassword = SMS_API_PASSWORD;
			$sCustomerId = SMS_API_CUSTOMER_ID;
			$sSenderName = ($sSenderName ?: substr(SMS_API_SENDER_NAME, 0, 11)); // Upto 11 characters..

			$oSMS = new clsBulkSms($sUsername, $sPassword, $sCustomerId);

			if($oSMS->getCredits() > 5)
			{
				$aData = array(
					'record_created' => TIMESTAMP_NOW,
					'apicode' => null,
					'apismsid' => null,
					'apimessagescount' => null,
					'from' => $sSenderName,
					'to' => $sPhoneNumber,
					'message' => $sMessage,
				);

				if($aResponse = $oSMS->send($sMessage, $sSenderName, $sPhoneNumber))
				{
					$aData['apicode'] = $aResponse['apicode'];
					$aData['apismsid'] = $aResponse['apismsid'];
					$aData['apimessagescount'] = $aResponse['apimessagescount'] ?: 1;

					$sql = "INSERT INTO `#_sms_logs` SET " . clsDatabase::getQueryValues($aData) . ";";
					$iRecordId = clsDatabase::insert($sql);

					if(!empty($aResponse['apicode']) && ($aResponse['apicode'] === '1000'))
					{
						return $iRecordId;
					}
				}
				else
				{
echo "\r\n<br>FILE: " . __FILE__ . ', LINE: ' . __LINE__ . "<br>\r\n";
print_r('SMS ERROR: ' . $oSMS->getError());
exit;
				}
			}

			return false;
		}
	}

