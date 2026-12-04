<?php

	if(defined('DATABASE_ENGINE') && (DATABASE_ENGINE == 'postgresql'))
	{
		require_once(__DIR__ . '/db.postgresql.cls.php');

		if(!class_exists('clsDB', false))
		{
			eval('class clsDB extends clsDB_POSTGRESQL { }');
		}
	}
	else
	{
		require_once(__DIR__ . '/db.mysql.cls.php');

		if(!class_exists('clsDB', false))
		{
			eval('class clsDB extends clsDB_MYSQL { }');
		}
	}
