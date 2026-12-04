<?php

	$sContent = '';
	$sIntro = '';

	$iTotalCount = 0;

	$aSearch = xUser::getSearch();

	if(!empty($aSearch['keywords']))
	{
		$aClasses = oResource::getResourceClasses();

		foreach($aClasses as $sClass)
		{
			if($sClass::allowResourceSearch())
			{
				$iTileCount = 0;
				$sTiles = '';

				if($aResources = $sClass::getResourcesBySearch($aSearch['keywords'], ['filters' => ["`record_status` < '9'"]]))
				{
					foreach($aResources as $i => $oResource)
					{
						if($sTile = $oResource->toSearch(['iIndex' => $iTileCount]))
						{
							$iTileCount++;
							$iTotalCount++;

							$sTiles .= $sTile;
						}
					}

					if($iTileCount)
					{
						$sContent .= '
<div class="web-justified margin-top">
	<div class="web-centered">
		<div class="web-grid w600-grid-2 w900-grid-3 w1200-grid-4 w1500-grid-5 w1800-grid-6">' . $sTiles . '
		</div>
	</div>
</div>';
					}
				}
			}
		}

		if($iTotalCount > 0)
		{
			$sIntro .= '<i>' . h('Found {0} resources found for query "{1}".', [$iTotalCount, clsString::escapeHtml($aSearch['query'])]). '</i>';
		}
		else
		{
			$sIntro .= '<i>' . h('No resources found for query "{0}".', [clsString::escapeHtml($aSearch['query'])]) . '</i>';
		}
	}
	else
	{
		$sIntro .= '<i>' . h('Please use the search bar to find resources.') . '</i>';
	}

	$sHtml = '
<div class="web-justified margin-top">
	<div class="web-centered">
		<div class="web-block">
			<div class="block-title color-theme text-size-250">' . h('Search Results') . '</div>
			<div class="block-content">' . $sIntro . '</div>';

	if(DEBUG_MODE >= 5)
	{
		$sHtml .= '
			<div class="block-content margin-top">' . clsArray::toTable($aSearch) . '</div>';
	}

	$sHtml .= '
		</div>
	</div>
</div>' . $sContent;

	return $sHtml;
