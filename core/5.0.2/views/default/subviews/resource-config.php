<?php

	$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: (ROOT_URL . '/resource/list?core[resource]=oModule');
	$sResourceClass = clsGet::getText(['core', 'resource']);

	if($sResourceClass && class_exists($sResourceClass, false) && is_callable($sResourceClass . '::loadResourceConfig'))
	{
		if($sResourceClass::allowResourceConfig())
		{
			if($oResourceForm = $sResourceClass::loadResourceConfig(['name' => 'resource-config', 'cancel_url' => $sRedirectUrl, 'redirect_url' => $sRedirectUrl, 'save_url' => $sRedirectUrl]))
			{
				if($oResourceForm->isPosted(true))
				{
					if($oUpdated = $sResourceClass::saveResourceConfig($oResourceForm))
					{
						clsUser::success(t('The resource configuration was updated.'), __FILE__, __LINE__);

						if(clsPost::isButton('button_continue'))
						{
							$sRedirectUrl = SELF_URL;

							if($sUrl = $oResourceForm->get('continue_url'))
							{
								$sRedirectUrl = $sUrl;
							}

							$sRedirectUrl = clsUrl::addRedirect($sRedirectUrl, $oResourceForm->getName());
						}
						elseif(clsPost::isButton('button_next'))
						{
							$sRedirectUrl = SELF_URL;

							if($sUrl = $oResourceForm->get('next_url'))
							{
								$sRedirectUrl = $sUrl;
							}

							$sRedirectUrl = clsUrl::addRedirect($sRedirectUrl, $oResourceForm->getName());
						}
						elseif(clsPost::isButton('button_update'))
						{
							$sRedirectUrl = SELF_URL;

							if($sUrl = $oResourceForm->get('update_url'))
							{
								$sRedirectUrl = $sUrl;
							}

							$sRedirectUrl = clsUrl::addRedirect($sRedirectUrl, $oResourceForm->getName());
						}
						elseif($sUrl = $oResourceForm->get('save_url'))
						{
							$sRedirectUrl = $sUrl;
						}
						elseif($sUrl = $oResourceForm->get('redirect_url'))
						{
							$sRedirectUrl = $sUrl;
						}
						elseif($sUrl = $sResourceClass::getResourceConfiguratedUrl($oUpdated))
						{
							$sRedirectUrl = $sUrl;
						}

						if($sActiveTab = clsPost::getText('_tabname') ?: clsPost::getText('_tabindex') ?: clsPost::getText('_tab'))
						{
							$sRedirectUrl = clsUrl::setParam($sRedirectUrl, 'resourceform[tab]', $sActiveTab);
						}

						clsUrl::redirect($sRedirectUrl);
					}
				}

				return '
<div class="web-justified margin-top">
	<div class="web-centered">
		<div class="web-block">
			<div class="block-title color-theme text-size-150 text-uppercase">' . h($sResourceClass::getResourceTitle()) . ' / ' . h('Configuration') . '</div>
			<div class="block-content margin-top-5">' . $oResourceForm->toHtml() . '</div>
		</div>
	</div>
</div>';
			}
			else
			{
				clsDebug::quit(t('Cannot load configuration for resource: {0}.', [$sResourceClass]), __FILE__, __LINE__);
			}
		}
		else
		{
			clsDebug::quit('You have no access to resource configuration.', __FILE__, __LINE__);
		}
	}
	elseif($sResourceClass && DEBUG_MODE)
	{
		clsDebug::quit(t('Unknown resource class: {0}.', [$sResourceClass]), __FILE__, __LINE__);
	}

	clsUrl::redirect($sRedirectUrl);
