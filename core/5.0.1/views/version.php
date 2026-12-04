<?php

	global $oHtmlBuilder;

	$oHtmlBuilder = new clsHtmlBuilder();
	$oHtmlBuilder->setTitle('404 Pagina niet gevonden');
	$oHtmlBuilder->addComments('Realisatie: PHP it Meppel');
	// $oHtmlBuilder->addCssFile(ROOT_URL . '/templates/default/default.css');
	// $oHtmlBuilder->addCssFile('https://use.fontawesome.com/releases/v5.6.3/css/all.css');
	// $oHtmlBuilder->addJsFile(ROOT_URL . '/templates/default/default.js');

	$oHtmlBuilder->setMeta('system:controller', 'core');
	$oHtmlBuilder->setMeta('system:controller-view', 'default');

	$sHtml = '';

	if(DEBUG_MODE)
	{
		$oHtmlBuilder->setTitle('Version Debugger');

		$aLibraries = [
			['label' => 'PHP Libraries', 'value' => '/php'],
			['label' => 'PHP Views', 'value' => '/views'],
		];


		// Libraries
		$aLibraries = [];
		$aLibraries = [''];

		if($aFiles = scandir(CORE_PATH . '/php'))
		{
			$aLibraries = $aFiles;
		}

		// Views



		$sApplicationViews = APPLICATION_PATH . '/views';
		$sLocalViews = LOCAL_PATH . '/views';

		$aViewFiles = array_merge(clsFolder::getFiles($sApplicationViews, array('php'), true, false), clsFolder::getFiles($sLocalViews, array('php'), true, false));
		$aViewFiles = array_unique($aViewFiles);
		sort($aViewFiles);
		
		$sViewList = '
			<p>Er zijn geen views beschikbaar in /views/.</p>';

		if(sizeof($aViewFiles))
		{
			$sViewList = '
			<ul>';

			foreach($aViewFiles as $sFile)
			{
				if(strpos($sFile, '/index.php') === false)
				{
					$aFile = explode('.', substr($sFile, 1));
			
					$sViewName = clsString::toSlug($aFile[0]);
					$sViewName = str_replace('-subviews-', '-', $sViewName);

					$sViewUrl = ROOT_URL . '/index.php?core[view]=' . clsString::escapeUrl($sViewName);

					$sViewList .= '
				<li><a href="' . clsString::escapeHtml($sViewUrl) . '">' . clsString::escapeHtml($sViewName) . '</a></li>';
				}
			}

			$sViewList .= '
			</ul>';
		}


		$sHtml .= '
		<main class="body">
			<h1>Framework Debugger</h1>
			<ul>
				<li><a href="#views">Framework views</a></li>
				<li><a href="#browser">Browser informatie</a></li>
				<li><a href="#constants">Framework constanten</a></li>
				<li><a href="#functions">Framework functies</a></li>
				<li><a href="#libraries">Framework bibliotheken</a></li>
				<li><a href="#objects">Framework objecten</a></li>
			</ul>

			<p id="views">&nbsp;</p>
			<h2>Framework views</h2>' . $sViewList . '

			<p id="browser">&nbsp;</p>
			<h2>Browser informatie</h2>' . clsArray::toTable(clsBrowser::toArray(), true) . '

			<p id="constants">&nbsp;</p>
			<h2>Framework constanten</h2>' . clsDebug::getConstants() . '

			<p id="functions">&nbsp;</p>
			<h2>Framework functies</h2>' . clsDebug::getFunctions() . '

			<p id="libraries">&nbsp;</p>
			<h2>Framework bibliotheken</h2>' . clsDebug::getStaticLibraries() . '

			<p id="objects">&nbsp;</p>
			<h2>Framework objects</h2>' . clsDebug::getObjectLibraries() . '
		</main>';
	}
	else
	{
		$sHtml .= '
		<main class="body">
			<h1>404 Pagina niet gevonden</h1>
			<p>De gevraagde pagina is helaas niet bekend in ons systeem.</p>

			<p><b>IP:</b> ' . clsBrowser::getIp() . '<br><b>HARDWARE:</b> ' . clsBrowser::getHardware() . '</p>
		</main>';
	}


	$oHtmlBuilder->addBody($sHtml);

	$sHtml = $oHtmlBuilder->output();

	return $sHtml;
