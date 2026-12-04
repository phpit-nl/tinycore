<?php

	if(!defined('SESSION_ENABLED'))
	{
		if(defined('NO_SESSION') && NO_SESSION)
		{
			define('SESSION_ENABLED', false);
		}
		else
		{
			define('SESSION_ENABLED', true);
		}
	}

	if(!defined('SESSION_EXPIRE'))
	{
		define('SESSION_EXPIRE', 12); // Expire in 12 hours
	}

	if(!defined('SESSION_SUBDOMAIN_PROTECTION'))
	{
		define('SESSION_SUBDOMAIN_PROTECTION', true); // Do not share sessions between subdomains
	}
