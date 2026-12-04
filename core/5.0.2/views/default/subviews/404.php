<?php

	header('HTTP/2.0 404 Not Found');
	return include(__DIR__ . '/dashboard.php');
