<?php

	$sForm = clsGet::getSlug('form') ?: 'captcha';
	$bNoise = clsGet::getBoolean('noise');
	$iLength = clsGet::getInt('length') ?: 3;

	clsImage::doCaptcha($sForm, $iLength, $bNoise);
