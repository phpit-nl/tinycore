<?php

	$oResource = null;
	$sResourceClass = clsGet::getText(['core', 'resource']);
	$iResourceId = clsGet::getId(['resource', 'id']);
	$sResourceView = 'resource-' . (clsGet::getSlug(['resource', 'view']) ?: 'view');

	$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: ROOT_URL;
	$sHtml = '';

	if($sResourceClass && class_exists($sResourceClass, false) && is_callable($sResourceClass . '::loadResourceView'))
	{
		$sRedirectUrl = clsUrl::getRedirect() ?: clsUrl::getReferer() ?: (ROOT_URL . '/resource/list?core[resource]=' . $sResourceClass);

		if($sResourceClass::allowResourceView())
		{
			if($iResourceId)
			{
				if($oResource = $sResourceClass::getResourceById($iResourceId))
				{
					if(!$sResourceClass::allowResourceView($oResource))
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

			if($sContent = $sResourceClass::loadResourceView($oResource, ['view' => $sResourceView, 'cancel_url' => $sRedirectUrl, 'redirect_url' => $sRedirectUrl, 'save_url' => $sRedirectUrl]))
			{
                // Content found
			}
			else
			{
				clsDebug::quit(t('Cannot load view/form for resource: {0}.', [$sResourceClass]), __FILE__, __LINE__);
			}

			if($sInlineMenu = $sResourceClass::getInlineMenu($oResource, ['view' => $sResourceView]))
			{
				$sHtml .= '
<div class="web-justified margin-top">
	<div class="web-centered">' . $sInlineMenu . '</div>
</div>';
			}

			$sHtml .= $sContent;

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
