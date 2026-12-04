<?php

	return [
		'data' => [
			'code' => (clsPost::getText(['data', 'code']) ?: null),
			'session' => ((defined('SESSION_ENABLED') && SESSION_ENABLED) ? session_id() : null),
			'time' => TIMESTAMP_NOW,
			'token' => (clsBrowser::getToken() ?: clsPost::getText(['data', 'token']) ?: null),
		],
		'status' => [
			'code' => 'PING',
			'description' => '',
			'error' => false,
			'file' => __FILE__,
			'line' => __LINE__,
		],
	];
