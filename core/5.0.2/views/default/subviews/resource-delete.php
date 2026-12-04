<?php

	$oResource = null;
	$sResourceClass = clsGet::getText(['core', 'resource']);
	$iResourceId = clsGet::getId(['resource', 'id']);

	$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: ROOT_URL;

	if($sResourceClass && class_exists($sResourceClass, false) && is_callable($sResourceClass . '::loadResourceDelete'))
	{
		$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: (ROOT_URL . '/resource/list?core[resource]=' . $sResourceClass);

		if($sResourceClass::allowResourceDelete())
		{
			if($iResourceId)
			{
				if($oResource = $sResourceClass::getResourceById($iResourceId))
				{
					if(!$sResourceClass::allowResourceDelete($oResource))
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

			if($oResourceForm = $sResourceClass::loadResourceDelete($oResource, ['name' => 'resource-delete', 'cancel_url' => $sRedirectUrl, 'redirect_url' => $sRedirectUrl, 'delete_url' => $sRedirectUrl])) // Show Resource Delete Form
			{
				if($oResourceForm->isPosted())
				{
					if($oResourceForm->doPost())
					{
						if($oDeleted = $sResourceClass::saveResourceDelete($oResourceForm, $oResource))
						{
							clsUser::success(t('The resource was deleted.'), __FILE__, __LINE__);

							if($sUrl = $oResourceForm->get('delete_url'))
							{
								$sRedirectUrl = $sUrl;
							}
							elseif($sUrl = $oResourceForm->get('redirect_url'))
							{
								$sRedirectUrl = $sUrl;
							}
							elseif($sUrl = $sResourceClass::getResourceDeletedUrl($oDeleted))
							{
								$sRedirectUrl = $sUrl;
							}

							clsUrl::redirect($sRedirectUrl);
						}
					}
				}
			}
			else // Delete Resource (soft delete?)
			{
				if($oDeleted = $sResourceClass::saveResourceDelete(null, $oResource))
				{
					clsUser::success(t('The resource was deleted.'), __FILE__, __LINE__);

					if($sUrl = $sResourceClass::getResourceDeletedUrl($oDeleted))
					{
						$sRedirectUrl = $sUrl;
					}
				}

				clsUrl::redirect($sRedirectUrl);
			}

			$sHtml = '
<div class="web-justified margin-top">
	<div class="web-centered">
		<div class="web-block">
			<div class="block-title color-theme text-size-150 text-uppercase">' . h($sResourceClass::getResourceTitle()) . ' / ' . h('Delete') . '</div>
			<div class="block-content margin-top-5">' . $oResourceForm->toHtml() . '</div>
		</div>
	</div>
</div>';

			return $sHtml;
		}
	}
	elseif($sResourceClass && DEBUG_MODE)
	{
		clsDebug::quit(t('Unknown resource class: {0}.', [$sResourceClass]), __FILE__, __LINE__);
	}

	clsUrl::redirect($sRedirectUrl);
