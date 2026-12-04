<?php

	$sApplicationUrl = substr(ROOT_URL, strlen('https://'));

	if(clsUrl::isLocalhost(ROOT_URL))
	{
		$sApplicationUrl = substr(ROOT_URL, strlen('http://localhost/github/'));
	}

	$oHtmlBuilder->addBodyClass('view-default');

	$sHtml = '';

	$aDashboardData = [
		'BROWSER_COUNTRY' => clsBrowser::getIpCountry() ?: '-',
		'BROWSER_LANGUAGE' => clsBrowser::getLanguageCode(),
		'BROWSER_IP' => clsBrowser::getIp(),
		'CONTENT_LANGUAGE' => xUser::getContentLanguage(),
		'COOKIES' => [
			'advertising' => clsUser::getCookies('advertising'),
			'analytics' => clsUser::getCookies('analytics'),
			'data' => clsUser::getCookies('data'),
			'functionality' => clsUser::getCookies('functionality'),
			'personalization' => clsUser::getCookies('personalization'),
			'security' => clsUser::getCookies('security'),
		],
		'CORE_PATH' => CORE_PATH,
		'DATA_PATH' => DATA_PATH,
		'DATABASE_NAME' => DATABASE_NAME,
		'DATABASE_PREFIX' => DATABASE_PREFIX,
		'DEBUG_MODE' => DEBUG_MODE,
		'HARDWARE' => clsBrowser::getHardware(),
		'LOCAL_PATH' => LOCAL_PATH,
		'ROOT_PATH' => ROOT_PATH,
		'ROOT_URL' => ROOT_URL,
		'SESSION_ID' => session_id(),
		'SYSTEM_LANGUAGE' => xUser::getSystemLanguage(),
		'TEMP_PATH' => TEMP_PATH,
		'USER_COUNTRY' => xUser::getCountry(),
		'USER_CURRENCY' => xUser::getCurrency(),
		'USER_EMAIL' => xUser::getUser()?->s('email'),
		'USER_ID' => xUser::getId(),
		'USER_IP' => clsBrowser::getIp(),
		'USER_MODEL' => xUser::getModel(),
		'USER_NAME' => xUser::getUser()?->s('name'),
		'USER_ROLE' => xUser::getRoleName(),
	];


	$sHtml .= '
<div class="web-justified margin-top">
	<div class="web-centered web-block">
		<h1 class="block-title color-theme text-size-250">Dashboard</h1>
		<div class="block-intro">&nbsp;<i>Application: ' . clsString::escapeHtml($sApplicationUrl) . '</i></div>
		<div class="block-content">
			' . clsArray::toTable($aDashboardData) . '
		</div>
	</div>
</div>';

	return $sHtml;
