<?php

	$oResource = null;
	$sResourceClass = clsGet::getText(['core', 'resource']);
	$iResourceId = clsGet::getId(['resource', 'id']);

	$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: ROOT_URL;
	$sHtml = '';

	if($sResourceClass && class_exists($sResourceClass, false) && is_callable($sResourceClass . '::loadResourceEdit'))
	{
		$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: (ROOT_URL . '/resource/list?core[resource]=' . $sResourceClass);

		if($sResourceClass::allowResourceEdit())
		{
			if($iResourceId)
			{
				if($oResource = $sResourceClass::getResourceById($iResourceId))
				{
					if(!$sResourceClass::allowResourceEdit($oResource))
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

			if($oResourceForm = $sResourceClass::loadResourceEdit($oResource, ['name' => 'resource-edit', 'cancel_url' => $sRedirectUrl, 'redirect_url' => $sRedirectUrl, 'save_url' => $sRedirectUrl]))
			{
				if($oResourceForm->isPosted())
				{
					if($oResourceForm->doPost())
					{
						if(clsPost::isButton('button_copy'))
						{
							$oUpdated = $sResourceClass::saveResourceCopy($oResourceForm, $oResource);
						}
						else
						{
							$oUpdated = $sResourceClass::saveResourceEdit($oResourceForm, $oResource);
						}

						if($oUpdated)
						{
							if(clsPost::isButton('button_continue'))
							{
								clsUser::success(t('The resource was updated.'), __FILE__, __LINE__);
								$sRedirectUrl = SELF_URL;

								if($sUrl = $oResourceForm->get('continue_url'))
								{
									$sRedirectUrl = $sUrl;
								}

								$sRedirectUrl = clsUrl::addRedirect($sRedirectUrl, $oResourceForm->getName());
							}
							elseif(clsPost::isButton('button_next'))
							{
								clsUser::success(t('The resource was updated.'), __FILE__, __LINE__);
								$sRedirectUrl = SELF_URL;

								if($sUrl = $oResourceForm->get('next_url'))
								{
									$sRedirectUrl = $sUrl;
								}

								$sRedirectUrl = clsUrl::addRedirect($sRedirectUrl, $oResourceForm->getName());
							}
							elseif(clsPost::isButton('button_copy'))
							{
								clsUser::success(t('The resource was copied.'), __FILE__, __LINE__);

								$sRedirectUrl = clsUrl::setParam(SELF_URL, 'resource[id]', $oUpdated->getId());

								if($sUrl = $oResourceForm->get('copy_url'))
								{
									$sRedirectUrl = $sUrl;
								}

								$sRedirectUrl = clsUrl::addRedirect($sRedirectUrl, $oResourceForm->getName());
							}
							elseif(clsPost::isButton('button_update'))
							{
								clsUser::success(t('The resource was updated.'), __FILE__, __LINE__);
								$sRedirectUrl = SELF_URL;

								if($sUrl = $oResourceForm->get('update_url'))
								{
									$sRedirectUrl = $sUrl;
								}

								$sRedirectUrl = clsUrl::addRedirect($sRedirectUrl, $oResourceForm->getName());
							}
							elseif($sUrl = $oResourceForm->get('save_url'))
							{
								clsUser::success(t('The resource was updated.'), __FILE__, __LINE__);
								$sRedirectUrl = $sUrl;
							}
							elseif($sUrl = $oResourceForm->get('redirect_url'))
							{
								clsUser::success(t('The resource was updated.'), __FILE__, __LINE__);
								$sRedirectUrl = $sUrl;
							}
							elseif($sUrl = $sResourceClass::getResourceUpdatedUrl($oResource))
							{
								clsUser::success(t('The resource was updated.'), __FILE__, __LINE__);
								$sRedirectUrl = $sUrl;
							}

							if($sActiveTab = clsPost::getText('_tabname') ?: clsPost::getText('_tabindex') ?: clsPost::getText('_tab'))
							{
								$sRedirectUrl = clsUrl::setParam($sRedirectUrl, 'resourceform[tab]', $sActiveTab);
							}

							clsUrl::redirect($sRedirectUrl);
						}
					}
				}
			}
			else
			{
				clsDebug::quit(t('Cannot load form for resource: {0}.', [$sResourceClass]), __FILE__, __LINE__);
			}

			if($sInlineMenu = $sResourceClass::getInlineMenu($oResource, ['view' => 'resource-edit']))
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
			<div class="block-title color-theme text-size-150 text-uppercase">' . h($sResourceClass::getResourceTitle()) . ' / ' . h('Update') . ($oResource->h('title') ? ' / ' . $oResource->h('title') : '') . '</div>
			<div class="block-content margin-top-5">' . $oResourceForm->toHtml() . '</div>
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
	elseif($sResourceClass && DEBUG_MODE)
	{
		clsDebug::quit(t('Unknown resource class: {0}.', [$sResourceClass]), __FILE__, __LINE__);
	}
	else
	{
		clsUrl::redirect(ROOT_URL);
	}
