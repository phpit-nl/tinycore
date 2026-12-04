<?php

	$oResource = null;
	$sResourceClass = clsGet::getText(['core', 'resource']);
	$iResourceId = clsGet::getId(['resource', 'id']) ?: clsGet::getId('record_id');

	$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: ROOT_URL;
	$sHtml = '';

	if($sResourceClass && class_exists($sResourceClass, false) && is_callable($sResourceClass . '::loadResourceAdd'))
	{
		$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: (ROOT_URL . '/resource/list?core[resource]=' . $sResourceClass);

		if($sResourceClass::allowResourceAdd())
		{
			if($iResourceId)
			{
				if($oResource = $sResourceClass::getResourceById($iResourceId))
				{
					if(!$sResourceClass::allowResourceAdd($oResource))
					{
						$oResource = null;
					}
				}
			}

			if($oResourceForm = $sResourceClass::loadResourceAdd($oResource, ['name' => 'resource-add', 'cancel_url' => $sRedirectUrl, 'redirect_url' => $sRedirectUrl, 'save_url' => $sRedirectUrl]))
			{
				if($oResourceForm->isPosted())
				{
					if($oResourceForm->doPost())
					{
						if($oInsert = $sResourceClass::saveResourceAdd($oResourceForm, $oResource))
						{
							clsUser::success(t('The resource was added.'), __FILE__, __LINE__);

							if(clsPost::isButton('button_continue'))
							{
								$sRedirectUrl = ROOT_URL . '/resource/edit?core[resource]=' . $sResourceClass . '&resource[id]=' . $oInsert->getId();

								if($sUrl = $oResourceForm->get('continue_url'))
								{
									$sRedirectUrl = $sUrl;
								}

								$sRedirectUrl = clsUrl::addRedirect($sRedirectUrl, $oResourceForm->getName());
							}
							elseif(clsPost::isButton('button_next'))
							{
								$sRedirectUrl = ROOT_URL . '/resource/edit?core[resource]=' . $sResourceClass . '&resource[id]=' . $oInsert->getId();

								if($sUrl = $oResourceForm->get('next_url'))
								{
									$sRedirectUrl = $sUrl;
								}

								$sRedirectUrl = clsUrl::addRedirect($sRedirectUrl, $oResourceForm->getName());
							}
							elseif(clsPost::isButton('button_update'))
							{
								$sRedirectUrl = ROOT_URL . '/resource/edit?core[resource]=' . $sResourceClass . '&resource[id]=' . $oInsert->getId();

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
							elseif($sUrl = $sResourceClass::getResourceAddedUrl($oResource))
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
				}
			}
			else
			{
				clsDebug::quit(t('Cannot load form for resource: {0}.', [$sResourceClass]), __FILE__, __LINE__);
			}

			$sHtml = '
<div class="web-justified margin-top">
	<div class="web-centered">
		<div class="web-block">
		<div class="block-title color-theme text-size-150 text-uppercase">' . h($sResourceClass::getResourceTitle()) . ' / ' . h('Add') . '</div>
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
