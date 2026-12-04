<?php

	if(class_exists('oModerator', false) && clsModerator::getId() && clsModerator::isRole('S'))
	{
		phpinfo();
		exit;
	}
	elseif(class_exists('oUser', false) && clsUser::getId() && clsUser::isRole('S'))
	{
		phpinfo();
		exit;
	}
	else
	{
		clsUrl::redirect(ROOT_URL);
	}
