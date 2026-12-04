<?php

	$aTranslations = clsLanguage::getTranslations('units');
	return 'JS_WEBSITE.addTranslations(\'units\', ' . json_encode($aTranslations) . ');';
