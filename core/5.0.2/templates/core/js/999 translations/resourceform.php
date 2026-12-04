<?php

	$aTranslations = clsLanguage::getTranslations('resourceform');
	return 'JS_WEBSITE.addTranslations(\'resourceform\', ' . json_encode($aTranslations) . ');';
