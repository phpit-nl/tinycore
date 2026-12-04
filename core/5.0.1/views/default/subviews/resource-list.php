<?php

	$sResourceClass = clsGet::getText(['core', 'resource']);

	$sHtml = '';

	if($sResourceClass && class_exists($sResourceClass, false) && is_callable($sResourceClass . '::loadResourceList'))
	{
// echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
// echo $sResourceClass;
// echo clsArray::toTable($sResourceClass::getResourceInfo());

		if($sResourceClass::allowResourceList())
		{
			if(method_exists($sResourceClass, 'doInstall'))
			{
				$sResourceClass::doInstall();
			}

			if($oResourceList = $sResourceClass::loadResourceList())
			{
				$bFilterActive = false;
				$bFilterReset = (clsGet::getText(['core', 'search']) === 'reset');

				if(!empty($_SESSION[$sResourceClass]['resourcelist']['filters']))
				{
					if($bFilterReset)
					{
						$_SESSION[$sResourceClass]['resourcelist']['filters'] = [];
					}
					else
					{
						$bFilterActive = true;
						$oResourceList->setSearchFilter($_SESSION[$sResourceClass]['resourcelist']['filters']);
					}
				}

				if(!empty($_SESSION[$sResourceClass]['resourcelist']['sort']))
				{
					if($bFilterReset)
					{
						$_SESSION[$sResourceClass]['resourcelist']['sort'] = [];
					}
					else
					{
						$bFilterActive = true;
						$oResourceList->setSearchSort($_SESSION[$sResourceClass]['resourcelist']['sort']);
					}
				}

				if($bFilterActive)
				{
					// $sResetUrl = SELF_URL . '&core[search]=reset';
					// clsUser::message('message', t('This list is filtered based on your search query.') . '<br><br><button class="web-button" onclick="JS_WEBSITE.redirect(\'' . clsString::escapeHtml($sResetUrl) . '\');">' . h('Reset search') . '</button>', __FILE__, __LINE__);
				}
				elseif($bFilterReset)
				{
					$sRedirectUrl = clsUrl::removeParam(SELF_URL, 'core[search]');
					clsUrl::redirect($sRedirectUrl);
				}

				if(DEBUG_MODE > 3)
				{
					clsUser::query($oResourceList->getQuery(), __FILE__, __LINE__);
				}

				if($sInlineMenu = $sResourceClass::getInlineMenu())
				{
					$sHtml .= '
<div class="web-justified margin-top">
	<div class="web-centered">' . $sInlineMenu . '</div>
</div>';
				}

				$sHtml .= '
<div class="web-justified margin-top">
	<div class="web-centered">
		<div class="web-block">
			<div class="block-title color-theme text-size-150 text-uppercase">' . ($oResourceList->getTitle() ?? h($sResourceClass::getResourceTitle(null, true))) . '</div>
			<div class="block-content margin-top-5">
				' . clsHtml::addTabs($oResourceList->toHtml(), 4) . '
			</div>
		</div>
	</div>
</div>';
			}
			else
			{
				clsDebug::quit(t('Cannot load list settings for resource: {0}.', [$sResourceClass]), __FILE__, __LINE__);
			}
		}
		else
		{
			clsDebug::quit(t('No access to resource: {0}.', [$sResourceClass]), __FILE__, __LINE__);
		}
	}
	elseif($sResourceClass && DEBUG_MODE)
	{
		clsDebug::quit(t('Unknown resource class: {0}.', [$sResourceClass]), __FILE__, __LINE__);
	}
	else
	{
		clsUrl::redirect(ROOT_URL);
	}

	return $sHtml;
