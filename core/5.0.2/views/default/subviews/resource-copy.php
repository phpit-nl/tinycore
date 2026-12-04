<?php

	$oResource = null;
	$sResourceClass = clsGet::getText(['core', 'resource']);
	$iResourceId = clsGet::getId(['resource', 'id']);

	$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: ROOT_URL;
	$sHtml = '';

	if($sResourceClass && class_exists($sResourceClass, false) && is_callable($sResourceClass . '::loadResourceCopy'))
	{
		$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: (ROOT_URL . '/resource/list?core[resource]=' . $sResourceClass);

		if($sResourceClass::allowResourceCopy())
		{
			if($iResourceId)
			{
				if($oResource = $sResourceClass::getResourceById($iResourceId))
				{
					if(!$sResourceClass::allowResourceCopy($oResource))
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

			if($oResourceForm = $sResourceClass::loadResourceCopy($oResource, ['name' => 'resource-copy', 'cancel_url' => $sRedirectUrl, 'redirect_url' => $sRedirectUrl, 'save_url' => $sRedirectUrl]))
			{
				if($oResourceForm->isPosted())
				{
					if($oResourceForm->doPost())
					{
						if($oCopy = $sResourceClass::saveResourceCopy($oResourceForm, $oResource))
						{
							clsUser::success(t('The resource was copied.'), __FILE__, __LINE__);

							if(is_object($oCopy) && clsPost::isButton('button_continue'))
							{
								$sRedirectUrl = ROOT_URL . '/resource/edit?core[resource]=' . $sResourceClass . '&resource[id]=' . $oCopy->getId();

								if($sUrl = $oResourceForm->get('continue_url'))
								{
									$sRedirectUrl = $sUrl;
								}

								$sRedirectUrl = clsUrl::addRedirect($sRedirectUrl, $oResourceForm->getName());
							}
							elseif(is_object($oCopy) && clsPost::isButton('button_next'))
							{
								$sRedirectUrl = ROOT_URL . '/resource/edit?core[resource]=' . $sResourceClass . '&resource[id]=' . $oCopy->getId();

								if($sUrl = $oResourceForm->get('next_url'))
								{
									$sRedirectUrl = $sUrl;
								}

								$sRedirectUrl = clsUrl::addRedirect($sRedirectUrl, $oResourceForm->getName());
							}
							elseif(is_object($oCopy) && clsPost::isButton('button_update'))
							{
								$sRedirectUrl = ROOT_URL . '/resource/edit?core[resource]=' . $sResourceClass . '&resource[id]=' . $oCopy->getId();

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
							elseif($sUrl = $sResourceClass::getResourceCopiedUrl($oResource))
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
				clsDebug::quit(t('Cannot load form for resource: {0}.', [$sResourceClass]), __FILE__, __LINE__);
			}

			$sHtml = '
<div class="web-justified margin-top">
	<div class="web-centered">
		<div class="web-block">
			<div class="block-title color-theme text-size-150 text-uppercase">' . h($sResourceClass::getResourceTitle()) . ' / ' . h('Copy') . '</div>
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
