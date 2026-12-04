class JS_DIALOG
{
	static oElement = null;
	static oTimeout = null;
	static bEscapeListener = false;

    static close(bDelay = false)
	{
		if(bDelay)
		{
			if(this.oTimeout)
			{
				clearTimeout(this.oTimeout);
				this.oTimeout = null;
			}

			this.oTimeout = setTimeout(function() { JS_DIALOG.close(); }, 300);
		}
		else
		{
			jQuery('.web-dialog').remove();
			jQuery('.dialog-active').removeClass('dialog-active');

			this.oElement = null;
			this.oTimeout = null;
		}
	}

	static init(sCssSelector = '[data-dialog], [dialog]')
	{
		JS_WEBSITE.debug('JS_DIALOG.init()', 'Setup DIALOG for: ' + sCssSelector);
		jQuery(sCssSelector).on('click', function() { JS_DIALOG.load(this); });
	}

    static list(oElement, oParams)
    {
        oParams = oParams || {};
        oParams.buttons = oParams.buttons || ['BUTTON_CLOSE'];
        oParams.type = 'list';
        oParams.javascripts = oParams.javascripts || [];
        oParams.javascripts[oParams.javascripts.length] = 'JS_WEBSITE.init()';

        this._load(oElement, oParams);
    }

    static load(oElement, oParams)
    {
		console.log('JS_DIALOG.load()');

        if(!oParams)
        {
            if(jQuery(oElement).attr('data-dialog'))
            {
                oParams = JSON.parse(jQuery(oElement).attr('data-dialog'));
            }
            else if(jQuery(oElement).attr('dialog'))
            {
                oParams = JSON.parse(jQuery(oElement).attr('dialog'));
            }
            else
            {
                oParams = {};
            }
        }

        this._load(oElement, oParams);
    }

    static _load(oElement, oParams)
    {
		let bActive = jQuery(oElement).hasClass('dialog-active');

		if(!bActive)
		{
			this.close();

			jQuery(oElement).addClass('dialog-active');
			this.oElement = oElement;

			oParams = oParams || {};

            let sButtons = '';
            let sButtonsClass = oParams.buttons_class || '';
            let sButtonsStyle = oParams.buttons_style || '';
            let sContainerClass = oParams.container_class || '';
            let sContainerStyle = oParams.container_style || '';
            let sContent = oParams.content || '';
            let sContentClass = oParams.content_class || '';
            let sContentStyle = oParams.content_style || '';
			let sMenu = oParams.menu || '';
			let sMenuClass = oParams.menu_class || '';
			let sMenuStyle = oParams.menu_style || '';
            let sTitle = oParams.title || '';
            let sTitleClass = oParams.title_class || '';
            let sTitleStyle = oParams.title_style || '';
            let sType = oParams.type || 'dialog';

            let bClose = (oParams.close === undefined) ? true : oParams.close;
            let bReplace = (oParams.replace === undefined) ? true : oParams.replace;
            let sElementId = JS_WEBSITE.getRandomId('dialog-');

            if(sButtonsStyle)
            {
                sButtonsStyle = JS_WEBSITE.replaceAll(';;', ';', sButtonsStyle.trim() + ';').trim();
            }

            if(sContainerStyle)
            {
                sContainerStyle = JS_WEBSITE.replaceAll(';;', ';', sContainerStyle.trim() + ';').trim();
            }

            if(sContentStyle)
            {
                sContentStyle = JS_WEBSITE.replaceAll(';;', ';', sContentStyle.trim() + ';').trim();
            }

            if(sTitleStyle)
            {
                sTitleStyle = JS_WEBSITE.replaceAll(';;', ';', sTitleStyle.trim() + ';').trim();
            }

            if(oParams.buttons)
            {
                if(JS_WEBSITE.isString(oParams.buttons))
                {
                    sButtons = JS_DIALOG._loadButton(oParams.buttons);
                }
                else if(JS_WEBSITE.isArray(oParams.buttons))
                {
                    for(let i = 0; i < oParams.buttons.length; i++)
                    {
                        sButtons += JS_DIALOG._loadButton(oParams.buttons[i], i);
                    }
                }
            }

            if(oParams.height)
            {
                if(isNaN(oParams.height))
                {
                    sContentStyle += ' max-height: ' + oParams.height + '; overflow-y: auto;';
                }
                else if(parseInt(oParams.height) > 0)
                {
                    sContentStyle += ' max-height: ' + oParams.height + 'px; overflow-y: auto;';
                }
            }

            if(oParams.width)
            {
                if(isNaN(oParams.width))
                {
                    sContainerStyle += ' max-width: ' + oParams.width + ';';
                }
                else if(parseInt(oParams.width) > 0)
                {
                    sContainerStyle += ' max-width: ' + oParams.width + 'px;';
                }
            }

            if(!sContent)
            {
                if(oParams.content_html)
                {
                    sContent = oParams.content_html;
                }
                else if(oParams.content_text)
                {
                    sContent = JS_WEBSITE.escapeHtmlBR(oParams.content_text);
                }
                else if(oParams.content_url)
                {
                    if(DEBUG_MODE > 2)
                    {
                        sContent = '<i>' + JS_WEBSITE.t('Loading data from {0}', [oParams.content_url]) + '</i>';
                    }
                    else
                    {
                        sContent = '<i>' + JS_WEBSITE.t('Loading data') + '..</i>';
                    }
                }
            }

            let sHtml = '<div class="web-dialog dialog-type-' + sType + (bClose ? ' dialog-closable' : '') + '" id="' + sElementId + '">';
            sHtml += '<div class="dialog-container' + (sContainerClass ? ' ' + sContainerClass : '') + '"' + (sContainerStyle ? ' style="' + sContainerStyle + '"' : '') + '>';

            if(sTitle)
            {
                sHtml += '<div class="dialog-title' + (sTitleClass ? ' ' + sTitleClass : '') + '"' + (sTitleStyle ? ' style="' + sTitleStyle + '"' : '') + '>' + sTitle + '&nbsp;</div>';
            }
            
			if(sMenu)
			{
				sHtml += '<div class="dialog-menu' + (sMenuClass ? ' ' + sMenuClass : '') + '"' + (sMenuStyle ? ' style="' + sMenuStyle + '"' : '') + '>' + (sMenu ? sMenu : '&nbsp;') + '</div>';
			}
			else
			{
                sHtml += '<div class="dialog-content' + (sContentClass ? ' ' + sContentClass : '') + '"' + (sContentStyle ? ' style="' + sContentStyle + '"' : '') + '>' + (sContent ? sContent : '&nbsp;') + '</div>';
            }

            if(sButtons)
            {
                sHtml += '<div class="dialog-buttons dialog-border-top' + (sButtonsClass ? ' ' + sButtonsClass : '') + '"' + (sButtonsStyle ? ' style="' + sButtonsStyle + '"' : '') + '>' + sButtons + '</div>';
            }

            if(bClose)
            {
                sHtml += '<div class="dialog-close" fas-icon="" fa-size="30" onclick="JS_DIALOG.close(true);" title="' + JS_WEBSITE.t('Close') + '"></div>';
            }

            sHtml += '</div>';
            sHtml += '</div>';

            if(bReplace)
            {
                jQuery('.web-dialog').remove();	
            }

            jQuery('body').append(sHtml);
            JS_DIALOG._initEscape();

            if(oParams.javascripts)
            {
                JS_WEBSITE.execute(oParams.javascripts);
            }

            if(oParams.content_url)
            {
                let oPostData = oParams.post || {};
                oPostData._dialog = sElementId;
                JS_WEBSITE.postData(oParams.content_url, oPostData);

                JS_WEBSITE.init(1000);
            }
            else
            {
                JS_WEBSITE.init();
            }
        }
    }

    // Close the top-most dialog on ESC, but only when it may be closed (option close: false demands an answer)
    static _initEscape()
    {
        if(this.bEscapeListener)
        {
            return;
        }

        this.bEscapeListener = true;

        jQuery(document).on('keydown.dialog', function(e)
        {
            if((e.key === 'Escape') || (e.key === 'Esc'))
            {
                let oDialog = jQuery('.web-dialog').last();

                if(oDialog.length && oDialog.hasClass('dialog-closable'))
                {
                    e.preventDefault();
                    JS_DIALOG.close();
                }
            }
        });
    }

    static _loadButton(xButton, iButtonIndex = 0)
    {
        let sHtml = '';

        if(JS_WEBSITE.isObject(xButton)) // { label: 'Submit', onclick: 'myFunction()', name: 'button_name', url: 'https://example.com', class: 'my-class' }
        {
            let sButtonClass = xButton.class || '';
            let sButtonClick = xButton.onclick || 'JS_DIALOG.submit(this);';
            let sButtonName = xButton.name || 'button_' + iIndex;
            let sButtonIcon = xButton.icon || '';
            let sButtonLabel = xButton.label || '';
            let sButtonType = xButton.type || 'button';
            let sButtonTitle = xButton.title || '';

            if(xButton.url)
            {
                sButtonClick = 'JS_WEBSITE.redirect(\'' + xButton.url + '\');';

                if(!sButtonTitle)
                {
                    sButtonTitle = xButton.url;
                }
            }

            if(xButton.confirm)
            {
                sButtonClick = 'if(confirm(\'' + JS_WEBSITE.escapeJavascript(xButton.confirm) + '\')) { ' + sButtonClick + ' }';
            }

            if(sButtonIcon && !sButtonLabel)
            {
                sButtonClass += ' button-icon';
            }

           sHtml = '<button class="web-button button-index-' + iButtonIndex + (sButtonClass ? ' ' + JS_WEBSITE.escapeHtml(sButtonClass) : '') + '"' + (sButtonIcon ? ' fas-icon="' + sButtonIcon + '"' : '') + (sButtonClick ? (' onclick="' + JS_WEBSITE.escapeHtml(sButtonClick) + '"') : '') + ' name="' + JS_WEBSITE.escapeHtml(sButtonName) + '"' + (sButtonTitle ? (' title="' + JS_WEBSITE.escapeHtmlNL(sButtonTitle) + '"') : '') + ' type="' + JS_WEBSITE.escapeHtml(sButtonType) + '">' + JS_WEBSITE.escapeHtml(sButtonLabel) + '</button>';
        }
        else if(JS_WEBSITE.isString(xButton))
        {
            let sButtonClick = false;
            let sButtonName = '';

            if(xButton.indexOf(';') >= 0)
            {
                let aButtonParts = xButton.split(';');
                sButtonName = xButton[0].toUpperCase().replace('BUTTON_', '').trim();
                sButtonClick = xButton[1].trim();

                if(sButtonClick.startsWith('https://')) // URL instead of JavaScript code
                {
                    sButtonClick = 'JS_WEBSITE.redirect(\'' + sButtonClick + '\');';
                }
            }
            else
            {
                sButtonName = xButton.toUpperCase().replace('BUTTON_', '').trim();
            }

            if(sButtonName == 'ADD')
            {
                sHtml += '<button class="web-button button-add button-index-' + iButtonIndex + '" name="button_add" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Add') + '</button>';
            }
            else if(sButtonName == 'AGREE')
            {
                sHtml += '<button class="web-button button-agree button-index-' + iButtonIndex + '" name="button_agree" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Agree') + '</button>';
            }
            else if(sButtonName == 'BACK')
            {
                sHtml += '<button class="web-button button-back button-index-' + iButtonIndex + '" name="button_back" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_WEBSITE.back();') + '" type="button">' + JS_WEBSITE.t('Back') + '</button>';
            }
            else if(sButtonName == 'CANCEL')
            {
                sHtml += '<button class="web-button button-cancel button-index-' + iButtonIndex + '" name="button_cancel" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.close(true);') + '" type="button">' + JS_WEBSITE.t('Cancel') + '</button>';
            }
            else if(sButtonName == 'CLOSE')
            {
                sHtml += '<button class="web-button button-close button-index-' + iButtonIndex + '" name="button_close" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.close(true);') + '" type="button">' + JS_WEBSITE.t('Close') + '</button>';
            }
            else if(sButtonName == 'CONFIRM')
            {
                sHtml += '<button class="web-button button-confirm button-index-' + iButtonIndex + '" name="button_confirm" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Confirm') + '</button>';
            }
            else if(sButtonName == 'CONTINUE')
            {
                sHtml += '<button class="web-button button-continue button-index-' + iButtonIndex + '" name="button_continue" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Continue') + '</button>';
            }
            else if(sButtonName == 'COPY')
            {
                sHtml += '<button class="web-button button-copy button-index-' + iButtonIndex + '" name="button_copy" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Copy') + '</button>';
            }
            else if(sButtonName == 'DELETE')
            {
                sHtml += '<button class="web-button button-delete button-index-' + iButtonIndex + '" name="button_delete" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Delete') + '</button>';
            }
            else if(sButtonName == 'DETAIL')
            {
                sHtml += '<button class="web-button button-detail button-index-' + iButtonIndex + '" name="button_detail" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Detail') + '</button>';
            }
            else if(sButtonName == 'EDIT')
            {
                sHtml += '<button class="web-button button-edit button-index-' + iButtonIndex + '" name="button_edit" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Edit') + '</button>';
            }
            else if(sButtonName == 'MORE')
            {
                sHtml += '<button class="web-button button-more button-index-' + iButtonIndex + '" name="button_more" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('More') + '</button>';
            }
            else if(sButtonName == 'NEXT')
            {
                sHtml += '<button class="web-button button-next button-index-' + iButtonIndex + '" name="button_next" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Next') + '</button>';
            }
            else if(sButtonName == 'NO')
            {
                sHtml += '<button class="web-button button-no button-index-' + iButtonIndex + '" name="button_no" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.close(true);') + '" type="button">' + JS_WEBSITE.t('No') + '</button>';
            }
            else if(sButtonName == 'SAVE')
            {
                sHtml += '<button class="web-button button-save button-index-' + iButtonIndex + '" name="button_save" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Save') + '</button>';
            }
            else if(sButtonName == 'SUBMIT')
            {
                sHtml += '<button class="web-button button-submit button-index-' + iButtonIndex + '" name="button_submit" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Submit') + '</button>';
            }
            else if(sButtonName == 'UPDATE')
            {
                sHtml += '<button class="web-button button-update button-index-' + iButtonIndex + '" name="button_update" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Update') + '</button>';
            }
            else if(sButtonName == 'VIEW')
            {
                sHtml += '<button class="web-button button-view button-index-' + iButtonIndex + '" name="button_view" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('View') + '</button>';
            }
            else if(sButtonName == 'YES')
            {
                sHtml += '<button class="web-button button-yes button-index-' + iButtonIndex + '" name="button_yes" onclick="' + JS_WEBSITE.escapeHtml(sButtonClick ? sButtonClick : 'JS_DIALOG.submit(this);') + '" type="button">' + JS_WEBSITE.t('Yes') + '</button>';
            }
            else
            {
                sHtml += xButton;
            }
        }

        return sHtml;
    }

    static submit(oElement, oParams = {})
    {
        if(oElement)
        {
            oElement = jQuery(oElement).closest('.web-dialog').find('form').get(0);
		}
		else
		{
            oElement = jQuery('.web-dialog').find('form').get(0);
        }

		if(oElement)
		{
        	// JS_WEBSITE.postForm(oElement, oParams);
	        jQuery(oElement).trigger('submit');
		}
		else
		{
			this.close(true);
		}
    }
}