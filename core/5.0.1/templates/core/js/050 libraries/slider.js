/*
	See documentation: https://owlcarousel2.github.io/OwlCarousel2/docs/api-options.html


	$aOwlData = [
		'autoplay' => true, // TRUE|FALSE
		'autoplayTimeout' => 5000, // Milliseconds
		'autoplayHoverPause' => true,
		'autoWidth' => false,
		'center' => false,
		'dots' => false,
		'lazyLoad' => false,
		'loop' => false,
		'margin' => 0,
		'mouseDrag' => true,
		'nav' => false,
		'navText' => [t('Next'), t('Previous')],
		'responsive' => null,
		'stagePadding' => 0,
		'touchDrag' => true,
	];

	$sHtml = '
<div class="web-slider w300-slides-1 w600-slides-2 w900-slides-3 w1200-slides-4" owl-data="' . clsString::escapeHtml(json_encode($aOwlData)) . '">
	<div class="web-slide">[SLIDE CONTENT]</div>
	<div class="web-slide">[SLIDE CONTENT]</div>
	<div class="web-slide">[SLIDE CONTENT]</div>
	<div class="web-slide">[SLIDE CONTENT]</div>
	<div class="web-slide">[SLIDE CONTENT]</div>
	<div class="web-slide">[SLIDE CONTENT]</div>
	<div class="web-slide">[SLIDE CONTENT]</div>
	<div class="web-slide">[SLIDE CONTENT]</div>
	<div class="web-slide">[SLIDE CONTENT]</div>
</div>';

*/
class JS_SLIDER
{
	static init(sCssSelector = '[owl-data]')
	{
		JS_WEBSITE.debug('JS_SLIDER.init()', 'Setup slider for: ' + sCssSelector);
		var aElements = jQuery(sCssSelector).not('.owl-loaded').get();

		if(aElements.length)
		{
			for(let oElement of aElements)
			{
				let iTotalSlideCount = oElement.children.length;
				let oOptions = JS_WEBSITE.toObject(jQuery(oElement).attr('owl-data'));

				if(!oOptions.responsive || (typeof(oOptions.responsive) !== 'object'))
				{
					let oResponsive = {};

					for(let iScreenWidth of [0, 300, 400, 600, 900, 1200, 1500])
					{
						let oRegex = new RegExp('w' + iScreenWidth + '-slides-(\\d*)($| +)');

						if(oElement.className.match(oRegex))
						{
							let iVisibleSlideCount = parseInt((oElement.className.match(oRegex) || {1 : 0})[1]);
							oResponsive[iScreenWidth] = JS_SLIDER._getResponsiveSettings(iVisibleSlideCount, iTotalSlideCount, oOptions.nav, oOptions.stagePadding);

							if(oResponsive[0] === undefined)
							{
								oResponsive[0] = oResponsive[iScreenWidth];
							}
						}
					}

					oOptions.responsive = oResponsive;
				}

				JS_WEBSITE.debug('JS_SLIDER.init()', 'Slider options:');
				JS_WEBSITE.debug('JS_SLIDER.init()', oOptions);

				jQuery(oElement).owlCarousel(oOptions);
			}
		}

		JS_WEBSITE.debug('JS_SLIDER.init()', '' + aElements.length + ' slider(s) created.');
	}

	static _getResponsiveSettings = function(iVisibleSlideCount, iTotalSlideCount, bSlideBy, iStagePadding)
	{
		let oSettings = { items: iVisibleSlideCount, slideBy: (bSlideBy ? ((iTotalSlideCount / 2 < iVisibleSlideCount) ? Math.floor(iTotalSlideCount / 2) : iTotalSlideCount) : 1 ) };

		if(typeof(iStagePadding) === 'number')
		{
			oSettings.stagePadding = iStagePadding;
		}
		else if(typeof(iStagePadding) === 'string')
		{
			oSettings.stagePadding = parseInt(iStagePadding);
		}

		return oSettings;
	}
}
