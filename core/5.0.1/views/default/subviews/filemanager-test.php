<?php

	$sHtml = '
<input id="select-file" name="select_file" style="line-height: 30px; padding: 0px 0px 0px 5px; width: 600px;"  type="text" value="test">
<button onclick="javascript: selectDocument(\'#select-file\');">Select document</button>
<button onclick="javascript: selectImage(\'#select-file\');">Select image</button>
<button onclick="javascript: selectFile(\'#select-file\');">Select file</button>';







	$sJavascript = "
function selectDocument(sCssSelector)
{
	console.log('selectDocument()');
	let sValue = jQuery(sCssSelector).val();

	let sRequestUrl = '" . ROOT_URL . "/index.php?core[view]=filemanager&filemanager[element]=' + JS_UTIL.escapeUrl(sCssSelector) + '&filemanager[type]=document&filemanager[value]=' + JS_UTIL.escapeUrl(sValue);
	window.open(sRequestUrl, 'filemanager', 'location=no,menubar=no,status=nu,toolbar=no');
}

function selectImage(sCssSelector)
{
	console.log('selectImage()');
	let sValue = jQuery(sCssSelector).val();

	let sRequestUrl = '" . ROOT_URL . "/index.php?core[view]=filemanager&filemanager[element]=' + JS_UTIL.escapeUrl(sCssSelector) + '&filemanager[type]=image&filemanager[value]=' + JS_UTIL.escapeUrl(sValue);
	window.open(sRequestUrl, 'filemanager', 'location=no,menubar=no,status=nu,toolbar=no');
}

function selectFile(sCssSelector)
{
	console.log('selectFile()');
	let sValue = jQuery(sCssSelector).val();

	let sRequestUrl = '" . ROOT_URL . "/index.php?core[view]=filemanager&filemanager[element]=' + JS_UTIL.escapeUrl(sCssSelector) + '&filemanager[type]=file&filemanager[value]=' + JS_UTIL.escapeUrl(sValue);
	window.open(sRequestUrl, 'filemanager', 'location=no,menubar=no,status=nu,toolbar=no');
}";


	
	$oHtmlBuilder->addJsCode($sJavascript, 'BODY');
	return $sHtml;
