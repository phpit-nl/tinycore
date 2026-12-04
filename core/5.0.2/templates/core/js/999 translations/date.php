<?php

	$aTranslations = clsLanguage::getTranslations('date');
	return 'JS_WEBSITE.addTranslations(\'date\', ' . json_encode($aTranslations) . ');';
