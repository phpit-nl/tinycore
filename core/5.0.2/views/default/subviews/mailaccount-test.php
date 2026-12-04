<?php

	oModule::access(__FILE__);	

	$sRedirectUrl = ROOT_URL . '/resource/list?core[resource]=oMailAccount';

	$iRecordId = clsGet::getInt(['resource', 'id']);
	$aRecord = false;
	$bSoftDelete = true;

	if(!empty($iRecordId))
	{
		$sql = "SELECT * FROM `#_mailaccounts` WHERE (`record_id` = '" . $iRecordId . "') LIMIT 1;";
		if($aAccount = clsDatabase::getRecord($sql))
		{
			$sRedirectUrl = ROOT_URL . '/resource/edit?core[resource]=oMailAccount&resource[id]=' . $iRecordId;

			if(clsSyntax::isEncrypted($aAccount['pass']))
			{
				$aAccount['pass'] = clsString::decrypt($aAccount['pass']);

				if(is_one(clsUser::getId()))
				{
					xUser::success(t('Found email: {0}, user {1}, password {2}.', [$aAccount['email'], $aAccount['user'], $aAccount['pass']]), __FILE__, __LINE__);
				}
			}

			clsMail::setAccount($aAccount['email'], $aAccount['user'], $aAccount['pass'], $aAccount['host'], $aAccount['port'], $aAccount['protocol']);

			// Find mail settings
			$sMailName = $aAccount['email'];
			$sMailFrom = $aAccount['email'];
			$sMailTo = clsUser::getEmail();
			$sMailSubject = 'Test Mail';
			$sMailBody = 'Bij deze ontvangt u een mail om de configuratie van uw uitgaande mails te testen.<br>Bij het verzenden van deze mail zijn de volgende instellingen gebruikt:<br>&nbsp;
<table border="1" bordercolor="#CCCCCC" cellpadding="10" cellspacing="0" width="400">
	<tr>
		<td align="left" valign="top" width="150">Afzender</td>
		<td align="left" valign="top">' . clsString::escapeHtml($aAccount['email']) . ' (#' . $iRecordId . ')</td>
	</tr>
	<tr>
		<td align="left" valign="top">Host</td>
		<td align="left" valign="top">' . clsString::escapeHtml($aAccount['host']) . '</td>
	</tr>
	<tr>
		<td align="left" valign="top">Poort</td>
		<td align="left" valign="top">' . clsString::escapeHtml($aAccount['port']) . '</td>
	</tr>
	<tr>
		<td align="left" valign="top">Protocol</td>
		<td align="left" valign="top">' . clsString::escapeHtml($aAccount['protocol']) . '</td>
	</tr>
	<tr>
		<td align="left" valign="top">Gebruikersnaam</td>
		<td align="left" valign="top">' . clsString::escapeHtml($aAccount['user']) . '</td>
	</tr>
	<tr>
		<td align="left" valign="top">Wachtwoord</td>
		<td align="left" valign="top">' . clsString::escapeHtml(clsString::toPassword($aAccount['pass'], true)) . '</td>
	</tr>
</table>
<br>
Deze mail is verzonden vanaf<br>' . ROOT_URL . '/admin';
			$aMailAttachments = false;

			if(clsMail::sendHtml($sMailName, $sMailFrom, $sMailTo, $sMailSubject, $sMailBody, $aMailAttachments))
			{
				xUser::success(t('A test email was sent to {0}.', [$sMailTo]), __FILE__, __LINE__);
			}
			else
			{
				xUser::error(t('Cannot send email to {0}. Please verify your configuration.', [$sMailTo]), __FILE__, __LINE__);
			}
		}
	}

	clsUrl::redirect($sRedirectUrl);
