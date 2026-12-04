<?php

	if(defined('TIMESTAMP_NOW') == false)
	{
		// Set default timezone
		if(function_exists('date_default_timezone_set'))
		{
			date_default_timezone_set('Europe/Amsterdam');
		}

		define('TIMESTAMP_NOW', time());
	}

	define('TIMESTAMP_STRICT', false);

	if(TIMESTAMP_STRICT)
	{
		define('TIMESTAMP_MIN', 0); // 1970-01-01, 00:00:00 UTC
		define('TIMESTAMP_MAX', 2147483647); // 2038-01-19, 04:14:07 UTC
	}
	else
	{
		define('TIMESTAMP_MIN', -693306259200); // -20000-01-01, 00:00:00 UTC
		define('TIMESTAMP_MAX', 568971820800); // +20000-01-01, 00:00:00 UTC
	}

	define('TIMESTAMP_YMDHIS', date('YmdHis', TIMESTAMP_NOW)); // 20000101000000

	define('TIMESTAMP_Y2K', 946681200); // 2000-01-01, 00:00:00 UTC
	define('TIMESTAMP_YMD', date('Ymd', TIMESTAMP_NOW)); // Current YMD
	define('TIMESTAMP_YYYY', date('Y', TIMESTAMP_NOW)); // Current Year
	define('TIMESTAMP_YY', substr(TIMESTAMP_YYYY, -2, 2)); // Current Year
	define('TIMESTAMP_MM', date('m', TIMESTAMP_NOW)); // Current Month
	define('TIMESTAMP_DD', date('d', TIMESTAMP_NOW)); // Current Day
	define('TIMESTAMP_Y', date('Y', TIMESTAMP_NOW)); // Current Year
	define('TIMESTAMP_M', date('n', TIMESTAMP_NOW)); // Current Month
	define('TIMESTAMP_D', date('j', TIMESTAMP_NOW)); // Current Day

	define('TIMESTAMP_HIS', date('His', TIMESTAMP_NOW)); // Current His
	define('TIMESTAMP_HI', date('Hi', TIMESTAMP_NOW)); // Current Hi
	define('TIMESTAMP_H', intval(date('H', TIMESTAMP_NOW))); // Current Hour
	define('TIMESTAMP_HH', date('H', TIMESTAMP_NOW)); // Current Hour
	define('TIMESTAMP_I', intval(date('i', TIMESTAMP_NOW))); // Current Minute
	define('TIMESTAMP_II', date('i', TIMESTAMP_NOW)); // Current Minute
	define('TIMESTAMP_S', intval(date('s', TIMESTAMP_NOW))); // Current Second
	define('TIMESTAMP_SS', date('s', TIMESTAMP_NOW)); // Current Second

	define('TIMESTAMP_P1I', TIMESTAMP_NOW + 60); // +1 Minute
	define('TIMESTAMP_P5I', TIMESTAMP_NOW + 300); // +5 Minute
	define('TIMESTAMP_P1H', TIMESTAMP_NOW + 3600); // +1 Hour
	define('TIMESTAMP_P1D', TIMESTAMP_NOW + 86400); // +1 Day
	define('TIMESTAMP_P1W', TIMESTAMP_NOW + 604800); // +1 Week
	define('TIMESTAMP_P1M', strtotime('+1 Month', TIMESTAMP_NOW)); // +1 Month
	define('TIMESTAMP_P1Y', strtotime('+1 Year', TIMESTAMP_NOW)); // +1 Year
	define('TIMESTAMP_P2Y', strtotime('+2 Year', TIMESTAMP_NOW)); // +2 Year
	define('TIMESTAMP_P5Y', strtotime('+5 Year', TIMESTAMP_NOW)); // +5 Year

	define('TIMESTAMP_M1I', TIMESTAMP_NOW - 60); // -1 Minute
	define('TIMESTAMP_M5I', TIMESTAMP_NOW - 300); // -5 Minutes
	define('TIMESTAMP_M1H', TIMESTAMP_NOW - 3600); // -1 Hour
	define('TIMESTAMP_M1D', TIMESTAMP_NOW - 86400); // -1 Day
	define('TIMESTAMP_M1W', TIMESTAMP_NOW - 604800); // -1 Week
	define('TIMESTAMP_M1M', strtotime('-1 Month', TIMESTAMP_NOW)); // -1 Month
	define('TIMESTAMP_M1Y', strtotime('-1 Year', TIMESTAMP_NOW)); // -1 Year
	define('TIMESTAMP_M2Y', strtotime('-3 Year', TIMESTAMP_NOW)); // -2 Year
	define('TIMESTAMP_M5Y', strtotime('-5 Year', TIMESTAMP_NOW)); // -5 Year

	define('TIMESTAMP_BOH', mktime(TIMESTAMP_H, 0, 0, TIMESTAMP_M, TIMESTAMP_D, TIMESTAMP_Y)); // Begin of hour
	define('TIMESTAMP_BOD', mktime(0, 0, 0, TIMESTAMP_M, TIMESTAMP_D, TIMESTAMP_Y)); // Begin of day
	define('TIMESTAMP_BOW', mktime(0, 0, 0, TIMESTAMP_M, TIMESTAMP_D - date('N', TIMESTAMP_NOW) + 1, TIMESTAMP_Y)); // Begin of week
	define('TIMESTAMP_BOM', mktime(0, 0, 0, TIMESTAMP_M, 1, TIMESTAMP_Y)); // Begin of month
	define('TIMESTAMP_BOY', mktime(0, 0, 0, 1, 1, TIMESTAMP_Y)); // Begin of year

	define('TIMESTAMP_EOH', mktime(TIMESTAMP_H, 59, 59, TIMESTAMP_M, TIMESTAMP_D, TIMESTAMP_Y)); // End of hour
	define('TIMESTAMP_EOD', mktime(23, 59, 59, TIMESTAMP_M, TIMESTAMP_D, TIMESTAMP_Y)); // End of day
	define('TIMESTAMP_EOW', TIMESTAMP_BOW + 604799); // End of week
	define('TIMESTAMP_EOM', mktime(23, 59, 59, TIMESTAMP_M, date('t', TIMESTAMP_NOW), TIMESTAMP_Y)); // End of month
	define('TIMESTAMP_EOY', mktime(23, 59, 59, 12, 31, TIMESTAMP_Y)); // End of year

	define('TIMESTAMP_UTC', (TIMESTAMP_NOW - date('Z', TIMESTAMP_NOW))); // Current UTC timestamp expressed in local timezone
