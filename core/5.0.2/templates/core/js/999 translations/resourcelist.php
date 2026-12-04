<?php

	$aTranslations = clsLanguage::getTranslations('resourcelist');
	return 'JS_WEBSITE.addTranslations(\'resourcelist\', ' . json_encode($aTranslations) . ');';
