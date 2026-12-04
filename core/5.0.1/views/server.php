<?php

	$aResponse = clsJson::get('https://php-it.nl/tools/ip');

	return '<h1>Server Information (local)</h1>' . clsArray::toTable($_SERVER, true) . '<h1>Server Information (external)</h1>' . clsArray::toTable($aResponse, true);
