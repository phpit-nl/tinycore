class JS_TABS
{
	static goLeft(oElement)
	{
		jQuery(oElement).parent().children('ul:first-child').children('li:hidden').last().show();
	}

	static goRight(oElement)
	{
		if(jQuery(oElement).parent().children('ul:first-child').children('li:visible').length > 1)
		{
			jQuery(oElement).parent().children('ul:first-child').children('li:visible').first().hide();
		}
	}

	static init(sCssSelector = '.web-tabs', iDelay)
	{
		if(iDelay && !isNaN(iDelay))
		{
			setTimeout('JS_TABS.init(\'' + sCssSelector + '\')', iDelay);
		}
		else
		{
			JS_WEBSITE.debug('JS_TABS.init()', 'Setup tabs for: ' + sCssSelector);

			var aElements = jQuery(sCssSelector).not('.tabs-loaded').get();

			if(aElements.length)
			{
				for(let oElement of aElements)
				{
					jQuery(oElement).addClass('tabs-loaded');
					jQuery(oElement).children('ul:first-child').children('li').each(function(iIndex) { jQuery(this).on('click', function() { JS_TABS.setTab(this, iIndex); }); });
					jQuery(oElement).append('<div class="tabs-left" onclick="javascript: JS_TABS.goLeft(this);"></div><div class="tabs-right" onclick="javascript: JS_TABS.goRight(this);"></div>');
				}
			}

			JS_WEBSITE.debug('JS_TABS.init()', '' + aElements.length + ' tab(s) created.');
		}
	}

	static setTab(oElement, iIndex = 0)
	{
		let sTabName = jQuery(oElement).attr('resourceform-tabname') || '';
		let sTabIndex = jQuery(oElement).attr('resourceform-tabindex') || '';

		JS_WEBSITE.debug('JS_TABS.setTab()', '_tab: ' + iIndex + ', _tabname: ' + sTabName + ', _tabindex: ' + sTabIndex);

		if(!jQuery(oElement).hasClass('active'))
		{
			// Set tab focus
			jQuery(oElement).siblings('.active').removeClass('active');
			jQuery(oElement).addClass('active');

			// Set content focus
			jQuery(oElement).closest('ul').next().children('.active').removeClass('active');
			jQuery(oElement).closest('ul').next().children('li:nth-child(' + (iIndex + 1) + ')').addClass('active');

			// Set <input name="_tab" type="hidden" value="???">
			jQuery(oElement).closest('form').find('input[name="_tab"]').val(iIndex);
			jQuery(oElement).closest('form').find('input[name="_tabindex"]').val(sTabIndex);
			jQuery(oElement).closest('form').find('input[name="_tabname"]').val(sTabName);

			JS_SCROLL._registerState();
		}
	}
}