<?php

	$aJson = [
		'data' => [
			'ping' => (clsPost::getText('ping') ?: clsGet::getText('ping') ?: ''),
		],
	];

	if(clsGet::getInt(['core', 'debug']) || clsGet::getInt('debug') || clsPost::getInt('debug'))
	{
		$aJson['data']['debug'] = [
			'get' => $_GET,
			'headers' => getallheaders(),
			'post' => $_POST,
		];
	}

	return $aJson;
