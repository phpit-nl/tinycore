<?php

	define('STRING_ENCODING', 'UTF-8');
	define('STRING_ENCODINGS', 'ASCII|UTF-8|ISO-8859-15');
	define('STRING_ENCODINGS_CSV', implode(',', explode('|', STRING_ENCODINGS)));

	// Set default detect order
	mb_detect_order(STRING_ENCODINGS_CSV);

	// Set internal encoding
	setlocale(LC_CTYPE, '.' . STRING_ENCODING);
	//iconv_set_encoding('internal_encoding', STRING_ENCODING);
	ini_set('default_charset', STRING_ENCODING);
	mb_internal_encoding(STRING_ENCODING);

	if(is_callable('mb_regex_encoding')){
		mb_regex_encoding(STRING_ENCODING);
	}
