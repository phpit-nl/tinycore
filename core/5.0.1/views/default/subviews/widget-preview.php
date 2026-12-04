<?php

	$oResource = null;
	$sResourceClass = 'oWidget';
	$iResourceId = clsGet::getId(['resource', 'id']);
	$sWidgetOutput = '';

	if($sResourceClass && class_exists($sResourceClass, false))
	{
		if($sResourceClass::allowWidgetPreview())
		{
			if($iResourceId)
			{
				if($oResource = $sResourceClass::getResourceById($iResourceId))
				{
					if(!$sResourceClass::allowWidgetPreview($oResource))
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

			if($sFilePath = $oResource->getPreviewFile())
			{
				$sWidgetOutput = clsFile::load($sFilePath, ['oWidget' => $oResource, 'aParams' => []]);
			}

			$sHtml = '
<div class="web-justified margin-top">
	<div class="web-centered">
		<div class="web-block">
			<div class="block-content">' . ($sWidgetOutput ?: '<i>No output found.</i>') . '</div>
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
