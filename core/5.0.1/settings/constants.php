<?php

	// Define constants
	define('BACKSLASH', '\\'); // Backslash
	define('BACKSPACE', chr(8)); // Backspace
	define('BACKTICK', chr(96)); // Backtick '`'
	define('BR', '<br>'); // HTML Break
	define('COMPARE_EO', '≈'); // Equivalent of
	define('COMPARE_NEO', '≉'); // No Equivalent of
	define('COMPARE_ET', '='); // Equal To
	define('COMPARE_GT', '>'); // Greater Then
	define('COMPARE_GTE', '≥'); // Greater Then Or Equal To
	define('COMPARE_GTET', '≥'); // Greater Then Or Equal To
	define('COMPARE_LT', '<'); // Less Then
	define('COMPARE_LTE', '≤'); // Less Then Or Equal To
	define('COMPARE_LTET', '≤'); // Less Then Or Equal To
	define('COMPARE_NET', '≠'); // No Equal To
	define('CR', chr(13)); // Carriage return '\r'
	define('HYPHEN', '-'); // Single Hyphen
	define('HYPHEN_1', '-'); // Single Hyphen
	define('HYPHEN_1S', ' - '); // Single Hyphen + Spaces
	define('HYPHEN_2', '–'); // Double Hyphen
	define('HYPHEN_2S', ' – '); // Double Hyphen + Spaces
	define('HYPHEN_3', '—'); // Triple Hyphen
	define('HYPHEN_3S', ' — '); // Triple Hyphen + Spaces
	define('DQUOTE', '"'); // Double quote
	define('DS', '/'); // Directory seperator
	define('EMPTY', ''); // Empty string
	define('FORESLASH', '/'); // Foreslash
	define('LF', chr(10)); // Line feed '\n'
	define('NBSP', ' '); // None Break Space (U+00A0)
	define('SPACE', ' '); // Space (U+0020)
	define('SQUOTE', '\''); // Single quote
	define('TAB', chr(9)); // Tab '\t'

	define('BRLF', BR . CR . LF); // HTML Break + Line feed
	define('CRLF', CR . LF); // Carriage return + Line feed

	// Currency symbols
	define('CURRENCY_EURO', '€'); // €
	define('CURRENCY_POUND', '£'); // £
	define('CURRENCY_DOLLAR', '$'); // $


	// Special symbols
	define('ARROW_LEFT', '«'); // « (Arrow to the left)
	define('ARROW_RIGHT', '»'); // » (Arrow to the right)
	define('ARROW_UP', '▲'); // ▲ (Arrow up)
	define('ARROW_DOWN', '▼'); // ▼ (Arrow down)
	define('BULLET', '●'); // Bullet
	define('CUBIC', '³'); // ³ (Cubic sign: m³)
	define('DEGREE', 'º'); // º (Degree)
	define('DEGREE_CELSIUS', DEGREE . 'C'); // ºC
	define('DEGREE_KELVIN', DEGREE . 'K'); // ºK
	define('DEGREE_FAHRENHEIT', DEGREE . 'F'); // ºF
	define('DOTS', '…'); // … (3 small dots)
	define('MICRO', 'µ'); // µ (Micro)
	define('PLUSMIN', '±'); // ±
	define('SQUARE', '²'); // ² (Square sign: m²)
	define('TIMES', '×'); // × (Multiplication sign)


	// Boxes
	define('BOX_BLACK_EMPTY', '⬛');
	define('BOX_BLUE_EMPTY', '🟦');
	define('BOX_GREEN_EMPTY', '🟩');
	define('BOX_ORANGE_EMPTY', '🟧');
	define('BOX_PURPLE_EMPTY', '🟪');
	define('BOX_RED_EMPTY', '🟥');
	define('BOX_WHITE_EMPTY', '󠁛⬜');
	define('BOX_YELLOW_EMPTY', '🟨');

	define('BOX_CHECKED', '☑'); // 
	define('BOX_CROSSED', '☒'); // 
	define('BOX_EMPTY', '☐'); // 

	define('BOX_GREEN_CHECKED', '✅');
	define('BOX_GREEN_CROSSED', '❎');
	define('BOX_GREEN_STAR', '✳️');
	
	define('BOX_YES', '✅');
	define('BOX_NO', '⛔');


	if(defined('HASH_METHOD') == false)
	{
		define('HASH_METHOD', 'SHA512');
	}

	if(defined('HASH_SALT') == false)
	{
		define('HASH_SALT', '');
	}

	if(defined('ENCRYPTION_PASS') == false)
	{
		define('ENCRYPTION_PASS', 'GMU_5FP7@3aMvyWRy/qcbaWyFeuaY*w5pMKRPYVvY#dfjrvGA3Zpkm.RzpVjTjw3P4dZ');
	}

	define('INT_MIN', defined('PHP_INT_MIN') ? PHP_INT_MIN : -2147483648);
	define('INT_MAX', defined('PHP_INT_MAX') ? PHP_INT_MAX : 2147483647);
	define('INT_MIN_32B', -2147483648);
	define('INT_MAX_32B', 2147483647);
	define('INT_MIN_64B', -9223372036854775808);
	define('INT_MAX_64B', 9223372036854775807);
