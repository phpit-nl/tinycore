<?php

	$aClasses = oResource::getResourceClasses();

	foreach($aClasses as $sClass)
	{
		if($sClass::allowResourceSearch())
		{
			if($aResources = $sClass::getResourcesByParams(['sort' => ['record_id:ASC']]))
			{
				foreach($aResources as $oResource)
				{
					$oResource->updateSearch();
				}

				clsUser::success(t('{0} - Search was rebuild for {1} resources.', [$sClass, sizeof($aResources)]), __FILE__, __LINE__);
			}
		}
	}

	return '';
