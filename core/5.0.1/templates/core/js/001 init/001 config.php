<?php

	$sLanguageCode = (clsGet::getText(['core', 'language']) ?: clsUser::getLanguage() ?: clsBrowser::getLanguage() ?: 'NL');
	clsLanguage::setLanguage($sLanguageCode);

	$sJavascript = "

var DEBUG_IP = " . (defined('DEBUG_IP') ? DEBUG_IP : 0) . ";
var DEBUG_MODE = " . (defined('DEBUG_MODE') ? DEBUG_MODE : 0) . ";
var COUNTRY_CODE = '" . (clsUser::get('country') ?: 'NL') . "';
var CURRENCY_CODE = '" . (clsUser::get('currency') ?: 'EUR') . "';
var FILE_EXTENSIONS = '" . FILE_EXTENSIONS_DOCUMENT . '|' . FILE_EXTENSIONS_FILE . '|' . FILE_EXTENSIONS_IMAGE . "';
var FILE_EXTENSIONS_ARCHIVE = '" . FILE_EXTENSIONS_ARCHIVE . "';
var FILE_EXTENSIONS_AUDIO = '" . FILE_EXTENSIONS_AUDIO . "';
var FILE_EXTENSIONS_DOCUMENT = '" . FILE_EXTENSIONS_DOCUMENT . "';
var FILE_EXTENSIONS_FILE = '" . FILE_EXTENSIONS_FILE . "';
var FILE_EXTENSIONS_GZIP = '" . FILE_EXTENSIONS_GZIP . "';
var FILE_EXTENSIONS_IMAGE = '" . FILE_EXTENSIONS_IMAGE . "';
var FILE_EXTENSIONS_VIDEO = '" . FILE_EXTENSIONS_VIDEO . "';
var FILE_EXTENSIONS_SYSTEM = '" . FILE_EXTENSIONS_SYSTEM . "';
var LANGUAGE_CODE = '" . $sLanguageCode . "';
var POST_FILE_COUNT_MAX = '" . POST_FILE_COUNT_MAX . "';
var POST_FILE_SIZE_MAX = '" . POST_FILE_SIZE_MAX . "';
var POST_DATA_SIZE_MAX = '" . POST_DATA_SIZE_MAX . "';
var ROOT_URL = '" . ROOT_URL . "';
var SIGNATURE_DATE = '" . TIMESTAMP_YMD . "';
var SIGNATURE_PASS = '" . clsString::toHash(TIMESTAMP_YMD) . "';
var SYNTAX_REGEX = " . json_encode(clsSyntax::getRegex(null)) . "

";

	return $sJavascript;
