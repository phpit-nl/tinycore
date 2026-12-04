<?php

	$sRedirectUrl = clsUrl::getRedirect() ?: (ROOT_URL . '/resource/list?core[resource]=oResourceBackup');
	$iBackupId = clsGet::getId(['backup', 'id']);
	$sBackupCode = clsGet::getText(['backup', 'code']);

	if($oBackup = oResourceBackup::getResourceById($iBackupId))
	{
		// echo $oBackup->s('record_code') . '<br>' . $sBackupCode;

		if($sBackupCode && clsString::isEqual($sBackupCode, $oBackup->s('record_code'), true))
		{
			if($oResource = $oBackup->getResource())
			{
				if($oResource::allowResourceRestore($oResource))
				{
					if($oBackup->restoreData())
					{
						clsUser::success(t('Backup resource restored for {1}, #{0}.', [$iBackupId, $oBackup->s('resource_class')]), __FILE__, __LINE__);
					}
					else
					{
						clsUser::error(t('Could not restore backup.'), __FILE__, __LINE__);
					}
				}
				elseif(DEBUG_MODE)
				{
					clsDebug::quit('You have no access to restoring backups.', __FILE__, __LINE__);
				}
			}
			elseif(DEBUG_MODE)
			{
				clsDebug::quit(t('Backup is linked to an unknown resource: {1}, #{0}', [$iBackupId, $oBackup->s('resource_class')]), __FILE__, __LINE__);
			}
		}
		elseif(DEBUG_MODE)
		{
			clsDebug::quit(t('No access to backup: #{0}.', [$iBackupId]), __FILE__, __LINE__);
		}
	}
	elseif(DEBUG_MODE)
	{
		clsDebug::quit(t('Unknown backup: #{0}.', [$iBackupId]), __FILE__, __LINE__);
	}

	clsUrl::redirect($sRedirectUrl);
