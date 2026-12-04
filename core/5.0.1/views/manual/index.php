<?php

	require_once('php/manual.cls.php');
	clsUser::setLanguage('en-us');

	$sSystemView = clsGet::getSlug(['core', 'view']);
	$sControlerName = basename(__DIR__);
	$sControlerView = clsString::getSubstring($sSystemView, clsString::getLength($sControlerName) + 1);

	$sSubviewFile = clsFile::getAbsolutePath('/views/' . $sControlerName . '/subviews/' . $sControlerView . '.php');

	global $oHtmlBuilder, $oMenuBuilder;

	$oHtmlBuilder = new clsHtmlBuilder();
	$oHtmlBuilder->setTitle('TinyCore | Framework Library');
	$oHtmlBuilder->addCssFile(ROOT_URL . '/templates/manual/default.css');
	$oHtmlBuilder->addCssFile('https://use.fontawesome.com/releases/v5.6.3/css/all.css');
	$oHtmlBuilder->addJsFile(ROOT_URL . '/templates/manual/default.js');
	$oHtmlBuilder->setBodyClass($sControlerName . '-controller');
	$oHtmlBuilder->addBodyClass($sSystemView);


	if(is_file($sSubviewFile))
	{
		$oHtmlBuilder->setMeta('system:controller', $sControlerName);
		$oHtmlBuilder->setMeta('system:view', $sSystemView);

		$xOutput = require_once($sSubviewFile);
	}
	else
	{
		$oHtmlBuilder->setMeta('system:controller', $sControlerName);
		$oHtmlBuilder->setMeta('system:view', 'default');

		$sSubviewFile = clsFile::getAbsolutePath('/views/' . $sControlerName . '/subviews/default.php');
		$xOutput = require_once($sSubviewFile);
	}

	if(is_array($xOutput))
	{
		return $xOutput;
	}
	elseif(!is_string($xOutput))
	{
		clsDebug::quit('No output found for view "/' . $sSystemView . '".' . (DEBUG_MODE ? ' You probably forgot to return the generated HTML/JSON' : ''), __FILE__, __LINE__);
	}


	$sSystemMessages = clsUser::getMessagesHtml(true);
	$sMenuHtml = '';

	$sql = "SELECT * FROM `#_manual_classes` ORDER BY `name` ASC;";
	$aRecords = clsDatabase::getRecords($sql);

	if(sizeof($aRecords))
	{
		$sMenuHtml .= '
<ul>';

		foreach($aRecords as $aRecord)
		{
			$sUrl = clsUrl::format('/manual/function/list', ['class' => ['id' => $aRecord['record_id']]]);
			$bActive = ($sSystemView === 'manual-function-list') && (clsGet::getInt(['class', 'id']) == $aRecord['record_id']);

			$sMenuHtml .= '
	<li' . ($bActive ? ' class="active"' : '') . '><a href="' . clsString::escapeHtml($sUrl) . '">' . clsString::escapeHtml($aRecord['name']) . '</a></li>';
		}

		$sMenuHtml .= '
</ul>';
	}

	$sHeaderHtml = '
<div class="application-title">TinyCore | Framework Library</div>
<div class="application-search"><form action="' . clsUrl::format('/manual/search') . '" method="post" name="manual-search"><input name="form" type="hidden" value="manual-search"><input class="search-query" name="query" placeholder="Functienaam" type="text" value="' . clsString::escapeHtml(empty($_SESSION['manual-search']['query']) ? '' : $_SESSION['manual-search']['query']) . '"><button class="search-button" name="submit" type="submit">&raquo;</button></form></div>';


	$sHtml = '
		<div class="web-layout sidebar-content" id="top">
			<header class="layout-header" id="layout-header">' . clsHtml::addTabs($sHeaderHtml, 4) . '
			</header>
			<div class="layout-body" id="layout-body">
				<div class="layout-sidebar web-contents" id="layout-sidebar"><div class="navigation">' . clsHtml::addTabs($sMenuHtml, 6) . '</div>
				</div>
				<div class="layout-content web-contents" id="layout-content">
' . $xOutput . '

				</div>
			</div>
		</div>';


	$oHtmlBuilder->addBody($sHtml);

	$sJavascript = "JS_WEBSITE.init();";
	$oHtmlBuilder->addJsCode($sJavascript, 'READY');

	$oHtmlBuilder->output();
