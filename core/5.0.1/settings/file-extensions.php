<?php

	// Set file extensions
	define('FILE_EXTENSIONS_ARCHIVE', 'zip');
	define('FILE_EXTENSIONS_AUDIO', 'mp2|mp2v|mp3|mp4|mpa|qt|ra|ram|rm|wav|wma|wmx');
	define('FILE_EXTENSIONS_DOCUMENT', 'cad|csv|doc|docm|docx|dwg|dxf|rfa|rvt|odb|odf|odg|odp|ods|odt|otf|otg|otp|ots|ott|pdf|ppt|pptm|pptx|rtf|txt|xls|xlsm|xlsx|xml');
	define('FILE_EXTENSIONS_FILE', 'cer|exe|key|msi|rar|zip');
	define('FILE_EXTENSIONS_FLASH', 'fla|flac|flv|swf');
	define('FILE_EXTENSIONS_GZIP', 'css|csv|html|js|json|log|tsv|txt|xml');
	define('FILE_EXTENSIONS_IMAGE', 'gif|ico|jpeg|jpg|png|svg|webp');
	define('FILE_EXTENSIONS_VIDEO', '3gp|3gpp|aac|asf|asx|avi|m1s|m2a|m2s|m2v|mkv|mov|mpe|mpeg|mpg|qt|ra|ram|rm|rmvb|wmv|wmx');
	define('FILE_EXTENSIONS_SYSTEM', 'cache|css|js|htaccess|html|inc|lock|log|php|temp|tmp');

	define('FILE_EXTENSIONS_INLINE', FILE_EXTENSIONS_AUDIO . '|' . FILE_EXTENSIONS_IMAGE . '|' . FILE_EXTENSIONS_VIDEO . '|' . FILE_EXTENSIONS_DOCUMENT . '|css|html|js');
	define('FILE_EXTENSIONS_UPLOAD', FILE_EXTENSIONS_AUDIO . '|' . FILE_EXTENSIONS_DOCUMENT . '|' . FILE_EXTENSIONS_FILE . '|' . FILE_EXTENSIONS_FLASH . '|' . FILE_EXTENSIONS_IMAGE . '|' . FILE_EXTENSIONS_VIDEO);
