<?php

	require_once('php/user.cls.php');

	class clsModerator extends clsUser
	{
		protected static $sUserModel = 'oModerator';
		protected static $sUserSession = 'moderator';
		protected static $sUserTable = '#_moderators';
		protected static $oModerator = null;

		public static function getModerator()
		{
			if($iModeratorId = static::getId())
			{
				if($sModel = static::getModel())
				{
					if(is_null(static::$oModerator))
					{
						if(method_exists($sModel, 'getInstanceById'))
						{
							static::$oModerator = $sModel::getInstanceById($iModeratorId);
						}
						elseif(method_exists($sModel, 'getResourceById'))
						{
							static::$oModerator = $sModel::getResourceById($iModeratorId);
						}
					}

					return static::$oModerator;
				}
			}

			return null;
		}
	}
