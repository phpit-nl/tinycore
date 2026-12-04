<?php

	$bBackground = (array_key_exists('background', $_GET) && is_zero($_GET['background'])) ? false : true;
	return '<link href="' . ROOT_URL . '/templates/default/default.css" media="screen" rel="stylesheet" type="text/css">' . clsFontAwesome::toTable($bBackground);
