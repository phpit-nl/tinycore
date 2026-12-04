<?php

	$oResource = null;
	$sResourceClass = 'oWidget'; // clsGet::getText(['core', 'resource']);
	$iResourceId = clsGet::getId(['resource', 'id']);

	$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: ROOT_URL;
	$sHtml = '';

	if($sResourceClass && class_exists($sResourceClass, false) && is_callable($sResourceClass . '::loadWidgetConfig'))
	{
		$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: (ROOT_URL . '/resource/list?core[resource]=' . $sResourceClass);

		if($sResourceClass::allowWidgetConfig())
		{
			if($iResourceId)
			{
				if($oResource = $sResourceClass::getResourceById($iResourceId))
				{
					if(!$sResourceClass::allowWidgetConfig($oResource))
					{
						$oResource = null;
					}
				}
			}

			if(!$oResource)
			{
				clsUser::debug(t('Unknown resource id: #{0}', [$iResourceId]), __FILE__, __LINE__);
				clsUrl::redirect($sRedirectUrl);
			}

			if($oResourceForm = $sResourceClass::loadWidgetConfig($oResource, ['name' => 'resource-edit', 'cancel_url' => $sRedirectUrl, 'redirect_url' => $sRedirectUrl, 'save_url' => $sRedirectUrl]))
			{
				if($oResourceForm->isPosted())
				{
					if($oResourceForm->doPost())
					{
						if($oUpdated = $sResourceClass::saveWidgetConfig($oResourceForm, $oResource))
						{
							clsUser::success(t('The resource was updated.'), __FILE__, __LINE__);

							if(clsPost::isButton('button_continue'))
							{
								$sRedirectUrl = SELF_URL;

								if($sUrl = $oResourceForm->get('continue_url'))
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
							elseif($sUrl = $sResourceClass::getResourceUpdatedUrl($oResource))
							{
								$sRedirectUrl = $sUrl;
							}

							clsUrl::redirect($sRedirectUrl);
						}
					}
				}
			}
			else
			{
				clsDebug::quit(t('Cannot load form for widget: {0}.', [$oResource->s('record_type')]), __FILE__, __LINE__);
			}

			if($sInlineMenu = $sResourceClass::getInlineMenu($oResource))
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
			<div class="block-title color-theme font-size-250 text-uppercase">' . h($sResourceClass::getResourceTitle()) . ' / ' . h('Configuration') . '</div>
			<div class="block-content">' . $oResourceForm->toHtml() . '</div>
		</div>
	</div>
</div>';

			return $sHtml;
		}
		else
		{
			clsDebug::quit(t('No access to resource: {0}.', [$sResourceClass]), __FILE__, __LINE__);
		}
	}
	else
	{
		clsDebug::quit(t('Unknown resource class: {0}.', [$sResourceClass]), __FILE__, __LINE__);
	}
