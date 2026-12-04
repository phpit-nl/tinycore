
class JS_RESOURCELIST
{
	static init(iDelay)
	{
		if(iDelay && !isNaN(iDelay))
		{
			setTimeout('JS_RESOURCELIST.init()', iDelay);
		}
		else
		{
			JS_WEBSITE.debug('JS_RESOURCELIST.init()', 'Start');
			JS_WEBSITE.debug('JS_RESOURCELIST.init()', 'Done');
		}
	}

	static setBulkactionValue(oElement)
	{
		JS_WEBSITE.debug('JS_RESOURCELIST.setBulkactionValue()', 'Start');
		jQuery(oElement.form).find('[name="bulkaction_value"]').remove();

		let sType = jQuery(oElement.options[oElement.selectedIndex]).data('type');
		JS_WEBSITE.debug('JS_RESOURCELIST.setBulkactionValue()', 'Bulkaction input: ' + (sType ? sType : 'none'));

		if(sType)
		{
			let sBulkactionInput = '';

			if((sType == 'date'))
			{
				sBulkactionInput = '<input name="bulkaction_value" onkeydown="javascript: JS_RESOURCELIST.postBulkaction(this);" required="required" type="date" value="">';
			}
			else if((sType == 'int') || (sType == 'integer'))
			{
				sBulkactionInput = '<input name="bulkaction_value" onkeydown="javascript: JS_RESOURCELIST.postBulkaction(this);" placeholder="1" required="required" type="number" value="">';
			}
			else if((sType == 'float') || (sType == 'number'))
			{
				sBulkactionInput = '<input name="bulkaction_value" onkeydown="javascript: JS_RESOURCELIST.postBulkaction(this);" placeholder="1" required="required" type="text" value="">';
			}
			else if((sType == 'string') || (sType == 'text'))
			{
				sBulkactionInput = '<input name="bulkaction_value" onkeydown="javascript: JS_RESOURCELIST.postBulkaction(this);" placeholder="Text" required="required" type="text" value="">';
			}
			else if((sType == 'select') || (sType == 'select_any'))
			{
				let aOptions = jQuery(oElement.options[oElement.selectedIndex]).data('options');
				let sOptions = '';

				for(let oOption of aOptions)
				{
					sOptions += '<option value="' + JS_WEBSITE.escapeHtml(oOption.value) + '">' + JS_WEBSITE.escapeHtml(oOption.label) + '</option>';
				}

				if(sOptions == '')
				{
					sOptions += '<option value="">-</option>';
				}

				sBulkactionInput = '<select name="bulkaction_value" required="required">' + sOptions + '</select>';
			}

			jQuery(oElement).after(sBulkactionInput);
		}

		JS_WEBSITE.debug('JS_RESOURCELIST.setBulkactionValue()', 'Done');
	}

	static postBulkaction(oElement)
	{
		JS_WEBSITE.debug('JS_RESOURCELIST.postBulkaction()', 'Start');

		if(oElement && (oElement.name == 'bulkaction_value'))
		{
			if((event.keyCode == 11) || (event.keyCode == 13))
			{
				// Process
			}
			else
			{
				return false;
			}
		}

		let oForm = jQuery(oElement).closest('form').get(0);
		let sPostUrl = '../resourcelist-bulkaction.json';
		let oPostData = {};

		if(oForm)
		{
			jQuery(oForm).addClass('resourcelist-loading');

			oPostData._form = oForm.name;
			oPostData._id = jQuery(oForm).attr('id');
			oPostData._language = jQuery(oForm).attr('lang');
			oPostData._method = jQuery(oForm).attr('method');
			oPostData._url = window.location.href;
			oPostData._data = jQuery(oForm).attr('data');

			let sMethod = jQuery(oElement).closest('.resourcelist').find('select[name="bulkaction_method"]').val();
			let sValue = jQuery(oElement).closest('.resourcelist').find('[name="bulkaction_value"]').val();
			let aRecordIds = [];
			let sResource = JS_WEBSITE.getUrlParam('core.resource');
			let aElements = jQuery(oForm).find('.table-body input[type="checkbox"]:checked');

			for(let oInput of aElements)
			{
				aRecordIds.push(oInput.value);
			}

			oPostData.bulkaction = { method: sMethod, record_ids: aRecordIds, resource: sResource, value: sValue };

			JS_WEBSITE.postData(sPostUrl, oPostData);
		}

		JS_WEBSITE.debug('JS_RESOURCELIST.postBulkaction()', 'Done');
	}

	static postPagination(oElement)
	{
		JS_WEBSITE.debug('JS_RESOURCELIST.postPagination()', 'Start');

		let oForm = jQuery(oElement).closest('form').get(0);
		let sPostUrl = '../resourcelist-pagination.json';
		let oPostData = {};

		if(oForm)
		{
			jQuery(oForm).addClass('resourcelist-loading');

			oPostData._form = oForm.name;
			oPostData._id = jQuery(oForm).attr('id');
			oPostData._language = jQuery(oForm).attr('lang');
			oPostData._method = jQuery(oForm).attr('method');
			oPostData._url = window.location.href;
			oPostData._data = jQuery(oForm).attr('data');

			let sIndex = jQuery(oElement).closest('.resourcelist').find('select[name="pagination_index"]').val();
			oPostData.pagination = { index: sIndex };

			JS_WEBSITE.postData(sPostUrl, oPostData);
		}

		JS_WEBSITE.debug('JS_RESOURCELIST.postPagination()', 'Start');
	}

	static postSearch(oElement)
	{
		JS_WEBSITE.debug('JS_RESOURCELIST.postSearch()', 'Start');

		if(oElement.name != 'search_button')
		{
			if((event.keyCode == 11) || (event.keyCode == 13))
			{
				// Process
			}
			else
			{
				return false;
			}
		}

		let oForm = oElement.form; // jQuery(oElement).closest('form').get(0);
		let sFormName = oForm.name;
		let sPostUrl = '../resourcelist-search.json';
		let oPostData = {};

		if(oForm)
		{
			jQuery(oForm).addClass('resourcelist-loading');

			oPostData._form = oForm.name;
			oPostData._id = jQuery(oForm).attr('id');
			oPostData._language = jQuery(oForm).attr('lang');
			oPostData._method = jQuery(oForm).attr('method');
			oPostData._url = window.location.href;
			oPostData._data = jQuery(oForm).attr('data');

			oPostData.sort = [jQuery(oForm).find('input[name="_sort"]:checked').val()];
			oPostData.filters = {};

			// Global Search
			oPostData.filters['search'] = { include: jQuery(oForm).find('input[name="_search[include]"]').val(), exclude: jQuery(oForm).find('input[name="_search[exclude]"]').val() };

			let oData = JSON.parse(oPostData._data);

			if(oData && oData.settings)
			{
				// Filter by record_status
				if(oData.settings.statusses)
				{
					let sFilterName = '_filters[record_status]';
					oPostData.filters['record_status'] = [];

					for(let i = 0; i < 10; i++)
					{
						if(jQuery(oForm).find('input[name="' + sFilterName + '[' + i + ']"]').prop('checked'))
						{
							let sValue = jQuery(oForm).find('input[name="' + sFilterName + '[' + i + ']"]').val();
							oPostData.filters['record_status'].push(sValue);
						}
					}
				}


				// Filter by columns
				for(let oColumn of oData.settings.columns)
				{
					if(oColumn.name && oColumn.filter)
					{
						let sFilterName = '_filters[' + oColumn.name + ']';

						if((oColumn.filter == 'checkboxes') || (oColumn.filter == 'checkboxes_any') || (oColumn.filter == 'checkboxes_all'))
						{
							oPostData.filters[oColumn.name] = [];

							for(let i in oColumn.filter_options)
							{
								if(jQuery(oForm).find('input[name="' + sFilterName + '[' + i + ']"]').prop('checked'))
								{
									oPostData.filters[oColumn.name].push(oColumn.filter_options[i].value);
								}
							}
						}
						else if(oColumn.filter == 'date')
						{
							oPostData.filters[oColumn.name] = { min: jQuery(oForm).find('input[name="' + sFilterName + '[min]"]').val(), max: jQuery(oForm).find('input[name="' + sFilterName + '[max]"]').val() };
						}
						else if(oColumn.filter == 'datetime')
						{
							oPostData.filters[oColumn.name] = { min: jQuery(oForm).find('input[name="' + sFilterName + '[min]"]').val(), max: jQuery(oForm).find('input[name="' + sFilterName + '[max]"]').val() };
						}
						else if((oColumn.filter == 'float') || (oColumn.filter == 'number'))
						{
							oPostData.filters[oColumn.name] = { min: jQuery(oForm).find('input[name="' + sFilterName + '[min]"]').val(), max: jQuery(oForm).find('input[name="' + sFilterName + '[max]"]').val() };
						}
						else if((oColumn.filter == 'int') || (oColumn.filter == 'integer'))
						{
							oPostData.filters[oColumn.name] = { min: jQuery(oForm).find('input[name="' + sFilterName + '[min]"]').val(), max: jQuery(oForm).find('input[name="' + sFilterName + '[max]"]').val() };
						}
						else if((oColumn.filter == 'select') || (oColumn.filter == 'select_any'))
						{
							oPostData.filters[oColumn.name] = { value: jQuery(oForm).find('select[name="' + sFilterName + '[value]"]').val() };
						}
						else if(oColumn.filter == 'text')
						{
							oPostData.filters[oColumn.name] = { include: jQuery(oForm).find('input[name="' + sFilterName + '[include]"]').val(), exclude: jQuery(oForm).find('input[name="' + sFilterName + '[exclude]"]').val() };
						}
						else if(oColumn.filter == 'time')
						{
							oPostData.filters[oColumn.name] = { min: jQuery(oForm).find('input[name="' + sFilterName + '[min]"]').val(), max: jQuery(oForm).find('input[name="' + sFilterName + '[max]"]').val() };
						}
						else if(oColumn.filter == 'timestamp')
						{
							oPostData.filters[oColumn.name] = { min: jQuery(oForm).find('input[name="' + sFilterName + '[min]"]').val(), max: jQuery(oForm).find('input[name="' + sFilterName + '[max]"]').val() };
						}
					}
				}

				JS_WEBSITE.postData(sPostUrl, oPostData);
			}
		}

		JS_WEBSITE.debug('JS_RESOURCELIST.postSearch()', 'Done');
	}

	static reload(oElement, sMessage)
	{
		let oForm = jQuery('form.resourcelist').first();

		if(oElement)
		{
			if(oElement.form)
			{
				oForm = oElement.form;
			}
			else
			{
				oForm = jQuery(oElement).first();
			}
		}

		if(oForm && jQuery(oForm).find('button[name="pagination_button"]').length)
		{
			jQuery(oForm).find('button[name="pagination_button"]').trigger('click');
		}
		else
		{
			window.location.reload();
		}
		
		if(sMessage && sMessage.length)
		{
			alert(sMessage);
			console.log(sMessage);
		}
	}

	static selectRow(oElement)
	{
		if(oElement.checked)
		{
			if(oElement.type == 'radio')
			{
				jQuery(oElement.form).find('.table-body > .row-selected').removeClass('row-selected');
			}

			jQuery(oElement).closest('.table-row').addClass('row-selected');
		}
		else
		{
			jQuery(oElement).closest('.table-row').removeClass('row-selected');
		}
	}

	static selectRows(oElement)
	{
		jQuery(oElement.form).find('.table-column:first-child input[type="checkbox"]').prop('checked', oElement.checked);

		if(oElement.checked)
		{
			if(oElement.type == 'radio')
			{
				jQuery(oElement.form).find('.table-body > .row-selected').removeClass('row-selected');
			}
			else
			{
				jQuery(oElement.form).find('.table-body > .table-row').addClass('row-selected');
			}
		}
		else
		{
			jQuery(oElement.form).find('.table-body > .table-row').removeClass('row-selected');
		}
	}

	static toggleSearch(oElement)
	{
		jQuery(oElement).closest('.resourcelist').find('.table-search').toggle();
	}

	static triggerSearch(oElement)
	{
		console.log('JS_RESOURCELIST.triggerSearch()');
		console.log([event]);
	}
}
