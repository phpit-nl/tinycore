<?php

	$aTranslations = clsLanguage::getTranslations('default');
	return 'JS_WEBSITE.addTranslations(\'default\', ' . json_encode($aTranslations) . ');';
