<?php

class oResourceBackup extends oResource
{
	protected static $sResourceLabelColumn = 'resource_date';
	protected static $aResourceSearchColumns = ['resource_class', 'resource_date'];
	protected static $sResourceTable = '#_resource_backups';

	public static function doInstall()
	{
		if(!clsDatabase::isTable(static::getResourceTable()))
		{
			$sql = "CREATE TABLE IF NOT EXISTS `" . clsDatabase::escapeName(static::getResourceTable()) . "` (
	`record_id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`record_created` INT(11) UNSIGNED DEFAULT NULL,
	`record_code` VARCHAR(50) DEFAULT NULL,
	`record_status` TINYINT UNSIGNED NOT NULL DEFAULT '1',
	`record_settings` LONGTEXT DEFAULT NULL,
	`resource_class` VARCHAR(50) DEFAULT NULL,
	`resource_date` INT(11) DEFAULT NULL,
	`resource_id` INT(11) DEFAULT NULL,
	PRIMARY KEY (`record_id`)
);";
			clsDatabase::execute($sql);
		}
	}

	public function getResource(array $aParams = [])
	{
		if($aRecordData = $this->a('record_settings'))
		{
			$sResourceClass = $this->s('resource_class');

			if(class_exists($sResourceClass, false))
			{
				return new $sResourceClass($aRecordData);
			}
		}

		return null;
	}

	// Create a clsResourceList object
	public static function loadResourceList(array $aParams = [])
	{
		$sBefore = '';

		if($iResourceId = clsGet::getId(['resourcebackup', 'id']))
		{
			// Filter by backup ID
		}

		if($sResourceType = clsGet::getText(['resourcebackup', 'type']))
		{
			// Filter by backup type
		}

		$aSettings = [
			'add' => false,
			'before' => $sBefore,
			'bulkactions' => [
				// ['label' => t('Bulkaction A'), 'value' => 'BULKACTION_A', 'callback' => static::getResourceClass() . '::doBulkactionA'],
				['label' => t('Update record status'), 'type' => 'select', 'value' => 'BULKACTION_RESOURCE_UPDATE_STATUS', 'options' => [['label' => '--- ' . t('Choose a status') . ' ---', 'value' => ''], ['label' => t('Enable'), 'value' => '1'], ['label' => t('Hide'), 'value' => '2'], ['label' => t('Disable'), 'value' => '0'], ['label' => t('Delete'), 'value' => '9']], 'callback' => static::getResourceClass() . '::bulkResourceUpdateStatus'],
				// ['label' => t('Copy record'), 'value' => 'BULKACTION_RESOURCE_COPY', 'url' => '/resource/add'],
				// ['label' => t('Delete record'), 'value' => 'BULKACTION_RESOURCE_DELETE', 'callback' => static::getResourceClass() . '::bulkResourceDelete'],
			],
			'checkboxes' => true,
			'columns' => [
				['label' => false, 'name' => 'record_id', 'callback' => 'clsResourceList::formatIcon', 'icon' => 'fa-edit', 'icon_title' => t('Edit'), 'url' => '/resource/edit?core[resource]=' . static::getResourceClass() . '&resource[id]={value}', 'width' => 40],
				['label' => false, 'name' => 'record_code', 'callback' => 'clsResourceList::formatIcon', 'icon' => 'fa-sync', 'icon_title' => t('Restore'), 'url' => '/resource/restore?backup[id]={record_id}&backup[code]={value}', 'width' => 40],
				['label' => '#', 'name' => 'record_id', 'width' => 60],
				['label' => t('Date'), 'name' => 'resource_date', 'width' => 160, 'callback' => 'oResource::formatDate'],
				['label' => t('Resource Title'), 'name' => 'record_id', 'callback' => 'oResourceBackup::formatTitle', 'width' => 320],
				['label' => t('Resource Type'), 'name' => 'resource_class', 'width' => 180],
				['label' => t('Resource ID'), 'name' => 'resource_id', 'width' => 120],
			],
			'height' => 1000,
			'limit' => 100,
			'resource' => static::getResourceClass(),
			'search' => false,
			'search_filters' => ["`r`.`record_status` IN ('0', '1', '2')"], // Optional search filters
			'sort' => ['resource_date:DESC', 'record_id:DESC'],
		];

		if($iResourceId)
		{
			$aSettings['filters'][] = "`r`.`resource_id` = '" . clsDatabase::escapeSql($iResourceId) . "'";
		}

		if($sResourceType)
		{
			$aSettings['filters'][] = "`r`.`resource_class` = '" . clsDatabase::escapeSql($sResourceType) . "'";
		}

		return parent::loadResourceList(array_merge($aSettings, $aParams));
	}

	public function restoreData()
	{
		if($oResource = $this->getResource())
		{
			if($oResource::allowResourceRestore($oResource))
			{
				if($aRecordData = $this->a('record_settings'))
				{
					$sResourceClass = $this->s('resource_class');
					$iResourceId = $this->i('resource_id');

					if(class_exists($sResourceClass, false))
					{
						// Fetch the current resource
						if($oUpdate = $sResourceClass::getResourceById($iResourceId))
						{
							// Update with old data
							return $oUpdate->updateData($aRecordData);
						}
						else // Resource was removed?
						{
							// Insert with old data
							return $sResourceClass::insertData($aRecordData, false);
						}
					}
				}
			}
		}

		return false;
	}

	protected static function _setResourceFields(object $oForm, ?object $oResource = null, array $aParams = [], bool $bEdit = false)
	{
		$oForm->addTab(['label' => t('General'), 'value' => 'general']);

		$oForm->addField([
			'disabled' => true,
			'label' => t('Date'),
			'max_length' => 50,
			'name' => 'resource_date',
			'tab' => 'general',
			'type' => 'textfield_date',
		]);

		$oForm->addField([
			'disabled' => true,
			'label' => t('Resource Type'),
			'max_length' => 50,
			'name' => 'resource_class',
			'placeholder' => 'oResourceClass',
			'required' => false,
			'tab' => 'general',
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'disabled' => true,
			'label' => t('Resource ID'),
			'max_length' => 50,
			'name' => 'resource_id',
			'placeholder' => '1',
			'required' => false,
			'tab' => 'general',
			'type' => 'textfield_integer',
		]);

		$oForm->addField([
			'disabled' => true,
			'label' => t('Status'),
			'name' => 'record_status',
			'options' => static::getRecordStatusOptions(),
			'tab' => 'general',
			'type' => 'select',
		]);

		if($oResource)
		{
			if($aData = $oResource->a('record_settings'))
			{
				$sData = clsArray::toTable(clsArray::maskData($aData), true, 150);

				$oForm->addTab(['label' => t('Resource Data'), 'value' => 'data']);
				$oForm->addHtml($sData, ['label' => false, 'tab' => 'data']);
			}

			if($aBackups = static::getResourcesByParams(['filters' => ["`resource_class` = '" . $oResource->s('resource_class') . "'", "`resource_id` = '" . $oResource->i('resource_id') . "'"], 'sort' => ['resource_date:DESC'], 'limit' => 100]))
			{
				$sHistory = '<ol>';

				foreach($aBackups as $oBackup)
				{
					$sUrl = ROOT_URL . '/resource/edit?core[resource]=oResourceBackup&resource[id]=' . $oBackup->i('record_id');

					$sHistory .= '<li><a class="color-theme text-underline" href="' . clsString::escapeHtml($sUrl) . '">' . $oBackup->d('resource_date', 'd-m-Y') . '</a></li>';
				}

				$sHistory .= '</ol>';

				$oForm->addTab(['label' => t('History'), 'value' => 'history']);
				$oForm->addHtml($sHistory, ['label' => false, 'tab' => 'history']);
			}

			$oForm->addButton([
				'class' => 'web-button background-orange',
				'confirm' => t('Are you sure you want to restore this resource? This action cannot be undone!'),
				'label' => t('Restore backup'),
				'name' => 'button_restore',
				'url' => ROOT_URL . '/resource/restore?backup[id]=' . $oResource->getId() . '&backup[code]=' . $oResource->s('record_code'),
				'tab' => 'general',
				'type' => 'button',
			]);
		}
	}
}
