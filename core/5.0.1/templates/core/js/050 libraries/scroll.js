class JS_SCROLL
{
	static bInitiated = false;
	static SCROLL_OFFSET = 0;
	static SCROLL_OFFSET_LAST = 0;
	static PANEL_BUTTONS = null;

	static getOffset(sCssSelector)
	{
		if(sCssSelector)
		{
			// Get the current vertical position of the first matched element
			if(jQuery(sCssSelector).length)
			{
				return jQuery(sCssSelector).first().offset().top;
			}

			return 0;
		}

		// Get the current vertical position of the scroll bar
		return jQuery(window).scrollTop();
	}

	static getDocumentHeight()
	{
		return window.document.body.clientHeight;
	}

	static getWindowHeight()
	{
		return jQuery(window).height();
	}

	static init()
	{
		JS_WEBSITE.debug('JS_SCROLL.init()', 'Start');
		this._init();
		JS_WEBSITE.debug('JS_SCROLL.init()', 'Done');
	}

	static _init()
	{
		if(!this.bInitiated)
		{
			this.bInitiated = true;

			jQuery(window).on('scroll', this._registerState.bind(this));
			this._registerState();
			this._initPanelButtons();

			this._initScrollTo();
		}
	}

	static _initPanelButtons()
	{
		if(this.PANEL_BUTTONS = document.getElementById('panel-buttons'))
		{
			let aElements = jQuery('.panel-buttons').get();

			for(let oElement of aElements)
			{
				let oForm = jQuery(oElement).closest('form');
				let sForm = '';

				if(oForm && oForm.attr('id'))
				{
					sForm = '#' + oForm.attr('id');
				}
				else if(oForm && oForm.attr('name'))
				{
					sForm = 'form[name="' + oForm.attr('name') + '"]';
				}
				else
				{
					continue;
				}

				let oScrollData = { form: sForm };
				let sHtml = '<div class="web-panel" scroll-data="' + JS_WEBSITE.escapeHtml(JS_WEBSITE.toString(oScrollData)) + '" style="display: none;"><div class="web-justified"><div class="web-centered"><div class="form-buttons">';
				let aButtons = jQuery(oElement).find('button').get();

				for(let oButton of aButtons)
				{
					sHtml += '<button class="' + jQuery(oButton).attr('class') + '" onclick="jQuery(\'' + JS_WEBSITE.escapeHtml(sForm + ' button[name="' + oButton.name + '"]') + '\').trigger(\'click\');">' + jQuery(oButton).text() + '</button>';
				}

				sHtml += '</div></div></div></div>';

				jQuery(this.PANEL_BUTTONS).append(sHtml);
			}
		}
	}

	static _initScrollTo()
	{
		let sScrollTo = JS_WEBSITE.getUrlParam('scroll.to');
		let sScrollOffset = JS_WEBSITE.getUrlParam('scroll.offset');

		if(sScrollTo)
		{
			let iScrollOffset = JS_WEBSITE.toInt(sScrollOffset);
			this.scrollTo(sScrollTo, iScrollOffset);
		}
	}

	static _registerState()
	{
		this._setOffset();
		this._setStates();
	}

	static scrollTo(xScrollTo, iOffsetTop)
	{
		JS_WEBSITE.scrollTo(xScrollTo, iOffsetTop);
	}

	static _setOffset()
	{
		this.SCROLL_OFFSET_LAST = this.SCROLL_OFFSET;
		this.SCROLL_OFFSET = this.getOffset();
	}

	static _setStateBottom()
	{
		var iDocumentHeight = this.getDocumentHeight();
		var iWindowHeight = this.getWindowHeight();
		var iFooterHeight = jQuery('.web-footers').outerHeight();
		var iFooterMarge = 20;

		var iFooterOffset = (iDocumentHeight - iWindowHeight - (iFooterHeight / 2) + iFooterMarge);

		if(this.SCROLL_OFFSET > iFooterOffset)
		{
			jQuery('body').addClass('scroll-footer-visible');
		}
		else
		{
			jQuery('body').removeClass('scroll-footer-visible');
		}
	}

	/*
		oScollData.display = { 0: false, 600: true, 1200: false }
		oScollData.form = 'form[name="form-name"]' or '#form-id'
		oScollData.element = '.css-selector'
	*/
	static _setStateDisplay()
	{
		let aElements = jQuery('[scroll-data]').get();

		for(let oElement of aElements)
		{
			let bShow = false;
			let oScrollData = JSON.parse(jQuery(oElement).attr('scroll-data'));

			if(oScrollData.display)
			{
				let aIndexes = JS_WEBSITE.getIndexes(oScrollData.display, true); // Sort indexes
				bShow = aIndexes[0];

				for(let i of aIndexes)
				{
					if(i <= this.SCROLL_OFFSET)
					{
						bShow = oScrollData.display[i.toString()];
					}
					else
					{
						break;
					}
				}
			}
			else if(oScrollData.element)
			{
				let iDisplayStart = this.getOffset(oScrollData.element) + (oScrollData.start ? oScrollData.start : 0);
				let iDisplayEnd = this.getOffset(oScrollData.element) + jQuery(oScrollData.element).outerHeight() - this.getWindowHeight() + (oScrollData.end ? oScrollData.end : 0);

				if((iDisplayStart <= this.SCROLL_OFFSET) && (iDisplayEnd > this.SCROLL_OFFSET))
				{
					bShow = true;
				}
			}
			else if(oScrollData.form)
			{
				let iDisplayStart = this.getOffset(oScrollData.form) - 100;
				let iDisplayEnd = this.getOffset(oScrollData.form) + jQuery(oScrollData.form).outerHeight() - this.getWindowHeight();

				if((iDisplayStart <= this.SCROLL_OFFSET) && (iDisplayEnd > this.SCROLL_OFFSET))
				{
					bShow = true;
				}
			}

			if(bShow) // Show
			{
				jQuery(oElement).show();
			}
			else // Hide
			{
				jQuery(oElement).hide();
			}
		}
	}

	static _setStateFooter()
	{
		var iDocumentHeight = this.getDocumentHeight();
		var iWindowHeight = this.getWindowHeight();
		var iFooterHeight = jQuery('.web-footers').outerHeight();
		var iFooterMarge = 20;

		var iFooterOffset = (iDocumentHeight - iWindowHeight - (iFooterHeight / 2) + iFooterMarge);

		if(this.SCROLL_OFFSET > iFooterOffset)
		{
			jQuery('body').addClass('scroll-footer-visible');
		}
		else
		{
			jQuery('body').removeClass('scroll-footer-visible');
		}
	}

	static _setStateHeader()
	{
		var iHeaderHeight = jQuery('.web-headers').outerHeight();
		var iHeaderMarge = 20;
		var iHeaderOffset = (iHeaderHeight - iHeaderMarge);

		if(this.SCROLL_OFFSET > iHeaderOffset)
		{
			jQuery('body').removeClass('scroll-header-visible');
		}
		else
		{
			jQuery('body').addClass('scroll-header-visible');
		}
	}

	static _setStates()
	{
		this._setStateUpOrDown();
		this._setStateTop();
		this._setStateBottom();
		this._setStateHeader();
		this._setStateFooter();
		this._setStateDisplay();
	}

	static _setStateUpOrDown()
	{
		if(this.SCROLL_OFFSET_LAST > this.SCROLL_OFFSET)
		{
			jQuery('body').removeClass('scroll-down').addClass('scroll-up');
		}
		else
		{
			jQuery('body').removeClass('scroll-up').addClass('scroll-down');
		}
	}

	static _setStateTop()
	{
		var iTopOffset = 0;

		if(this.SCROLL_OFFSET > iTopOffset)
		{
			jQuery('body').removeClass('scroll-top');
		}
		else
		{
			jQuery('body').addClass('scroll-top');
		}
	}
}