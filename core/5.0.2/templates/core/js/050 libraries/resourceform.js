/*

	$aValidationData = [
		'required' => true, // Input required, true|false
		'decimals' => 0, // Max. decimals (0-9)
		'max_count' => null, // Max. number of values
		'max_length' => null,
		'max_value' => null,
		'min_count' => null,
		'min_length' => null,
		'min_value' => null,
		'pattern' => null,
		'input_type' => null, // See list of field types with implicit syntax validation
		'input_validation' => 'myValidationFunction', // Custom callback function(xValue), returns TRUE when value is valid, or FALSE|sError when value is invalid.
	];

	<input validation-data="' . clsString::escapeHtml(json_encode($aValidationData)) . '" type="text" value="">

*/
class JS_RESOURCEFORM
{
	static POST_FILE_COUNT_MAX = <?php echo POST_FILE_COUNT_MAX; ?>;
	static POST_FILE_SIZE_MAX = <?php echo POST_FILE_SIZE_MAX; ?>;
	static POST_DATA_SIZE_MAX = <?php echo POST_DATA_SIZE_MAX; ?>;
	static bSetFocus = false;
	static bDropdownBodyClickRegistered = false;

	static closeDropdowns(bForce)
	{
		if(!bForce && jQuery(event.srcElement).closest('.input').find('.web-dropdown').length)
		{
			// Keep dropdown open
		}
		else
		{
			let aElements = jQuery('.web-dropdown').get();

			for(let oElement of aElements)
			{
				jQuery(oElement).closest('.input').find('select').show();
				jQuery(oElement).remove();
			}
		}
	}

	static createDropdown(oElement)
	{
		event.stopPropagation();

		// Close any open dropdown..
		JS_RESOURCEFORM.closeDropdowns(true);

		// Hide <select>
		jQuery(oElement).hide();

		var bMultiple = jQuery(oElement).prop('multiple');
		var sOptionsHtml = '';
		var sSelectedLabel = 'Search..';

		for(let o of jQuery(oElement).get(0).options)
		{
			let sClass = jQuery(o).attr('class');
			let bDisabled = jQuery(o).prop('disabled');
			let bSelected = jQuery(o).prop('selected');
			let sValue = jQuery(o).attr('value');
			let sLabelText = jQuery(o).text();
			let sSearchText = jQuery(o).text().toLowerCase();

			if(bSelected)
			{
				sSelectedLabel = sLabelText;
			}

			sOptionsHtml += '<div class="dropdown-option' + (sClass ? (' ' + sClass) : '') + (bDisabled ? ' dropdown-disabled' : '') + (bSelected ? ' dropdown-selected' : '') + '" data-search="' + JS_WEBSITE.escapeHtml(sSearchText) + '" data-value="' + JS_WEBSITE.escapeHtml(sValue) + '" onclick="JS_RESOURCEFORM.setDropdown(this, \'' + JS_WEBSITE.escapeJavascript(sValue) + '\')">' + JS_WEBSITE.escapeHtml(sLabelText) + '</div>';
		}

		// Generate fancy dropdown
		var sHtml = '<div class="web-dropdown' + (bMultiple ? ' dropdown-multiple' : '') + '"><div class="dropdown-search"><input data-select-id="' + oElement.id + '" name="' + (oElement.id) + '__search" onkeypress="if(event.keyCode < 32) { event.preventDefault(); }" onkeyup="JS_RESOURCEFORM.searchDropdown(this);" placeholder="' + sSelectedLabel + '" type="text" value=""></div><div class="dropdown-options">' + sOptionsHtml + '</div></div>';
		jQuery(oElement).closest('.input').prepend(sHtml);

		// Focus search field
		jQuery(oElement).closest('.input').find('input[name="' + (oElement.id) + '__search"]').focus();
	}

	static doAutoTranslation(sSourceField, sTargetField)
	{
		let sSourceLanguage = '';
		let sSourceText = '';
		let sTargetLanguage = jQuery(sTargetField).attr('lang');

		if(sSourceField) // Translate from source
		{
			sSourceLanguage = jQuery(sSourceField).attr('lang');
			sSourceText = jQuery(sSourceField).val();
		}
		else
		{
			let aElements = jQuery(sTargetField).closest('.resourcefield-row').find('input, textarea');

			for(let i = 1; i < aElements.length; i++)
			{
				let oElement = jQuery(aElements).get(i);

				if((jQuery(oElement).val() !== '') && (jQuery(oElement).attr('lang') != sTargetLanguage))
				{
					sSourceField = '#' + jQuery(oElement).attr('id');
					sSourceLanguage = jQuery(oElement).attr('lang');
					sSourceText = jQuery(oElement).val();
					break;
				}
			}
		}

		JS_WEBSITE.debug('JS_RESOURCEFORM.doAutoTranslation()', 'Translate ' + sSourceField + ' into ' + sTargetField);

		if(sSourceField && sSourceText)
		{
			let sPostUrl = '../translation.json';
			let oPostData = { source_language: sSourceLanguage, source_text: sSourceText, target_id: sTargetField, target_language: sTargetLanguage };

			JS_WEBSITE.postData(sPostUrl, oPostData);
		}
		else
		{
			alert('No source data!');
		}
	}

	static doAutoUpload(oUploadField, aFiles)
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM.doAutoUpload()', '');
		event.preventDefault();

		if(jQuery(oUploadField).closest('form').hasClass('autoupload-is-uploading'))
		{
			alert(JS_WEBSITE.t('Please wait untill all files are uploaded.', false, 'resourceform'));
			oUploadField.value = '';
			return false;
		}

		let sValidation = jQuery(oUploadField).attr('validation-data');
		let oValidation = JSON.parse(sValidation);


		// Create upload form
		let oUploadForm = new FormData();
		oUploadForm.append('_form', 'autoupload');

		let bUploadError = false;
		let iUploadSize = 1024; // Set marge
		let aFilesToIgnore = [];
		let aFilesToUpload = [];

		this.removeMessages(oUploadField);
		this.setInputError(oUploadField, '');

		for(let i in aFiles)
		{
			if(aFiles[i] && (typeof(aFiles[i]) == 'object') && aFiles[i].name)
			{
				if(this._validateFile(aFiles[i].name, aFiles[i].size, oValidation, oUploadField))
				{
					if(aFilesToUpload.length >= this.POST_FILE_COUNT_MAX)
					{
						JS_WEBSITE.debug('JS_RESOURCEFORM.doAutoUpload()', 'Too many files are being uploaded.');
						this.setInputError(oUploadField, JS_WEBSITE.t('Too many files are being uploaded.', false, 'resourceform'));

						aFilesToIgnore.push(aFiles[i].name);
						bUploadError = true;
					}
					else
					{
						aFilesToUpload.push(aFiles[i].name);
						oUploadForm.append('files[]', aFiles[i]);
						iUploadSize += aFiles[i].size;
					}
				}
				else
				{ 
					JS_WEBSITE.debug('JS_RESOURCEFORM.doAutoUpload()', 'File is invalid: ' + aFiles[i].name);

					aFilesToIgnore.push(aFiles[i].name);
					bUploadError = true;
				}
			}
		}

		if(bUploadError)
		{
			JS_WEBSITE.debug('JS_RESOURCEFORM.doAutoUpload()', 'Not all files could be uploaded:');
			JS_WEBSITE.debug('JS_RESOURCEFORM.doAutoUpload()', aFilesToIgnore);
		}

		if(aFilesToUpload.length < 1)
		{
			JS_WEBSITE.debug('JS_RESOURCEFORM.doAutoUpload()', 'No files to upload (all files were rejected?)');
			oUploadField.value = '';

			JS_RESOURCEFORM.listSelectedFiles(oUploadField);
			return false;
		}


		// console.log('Uploading files:');
		jQuery(oUploadField).closest('form').addClass('autoupload-is-uploading');
		this.setAutoUploadStatus(oUploadField, JS_WEBSITE.t('{0} files are being uploaded.', [aFilesToUpload.length], 'resourceform'));


		// AJAX request
		let oAJAX = new XMLHttpRequest();
		oAJAX.open('POST', '../upload', true);

		oAJAX.onload = function()
		{
			jQuery(oUploadField).closest('form').removeClass('autoupload-is-uploading');

			if(oAJAX.status >= 200 && oAJAX.status < 400)
			{
				let aUploadStatus = JSON.parse(oAJAX.responseText);
				// console.log(aUploadStatus);

				jQuery(oUploadField).closest('.resourcefield-input').find('.upload-file-area').attr('data-autoupload-status', aUploadStatus.text);
				oUploadField.value = '';

				if(aUploadStatus.files)
				{
					let sUploadFieldId = oUploadField.id;
					let aUploadedFiles = [];
					let sUploadedFiles = jQuery(oUploadField).closest('[upload-data], [upload-files]').attr('upload-files');

					if(sUploadedFiles)
					{
						aUploadedFiles = JSON.parse(sUploadedFiles);
					}

					for(let oFile of aUploadStatus.files)
					{
						aUploadedFiles.push(oFile);
					}

					jQuery(oUploadField).closest('[upload-data], [upload-files]').attr('upload-files', JSON.stringify(aUploadedFiles));
				}

				if(!aUploadStatus.success)
				{
					alert(aUploadStatus.text);
				}

				JS_RESOURCEFORM.listSelectedFiles(oUploadField);
			}
			else
			{
				alert(JS_WEBSITE.t('Files could not be uploaded. Please try again.', false, 'resourceform'));
			}
		};

		oAJAX.onerror = function()
		{
			oUploadField.form.classList.remove('autoupload-is-uploading');
			alert(JS_WEBSITE.t('Files could not be uploaded. Please try again.', false, 'resourceform'));
		};

		oAJAX.send(oUploadForm);
	}

	static doSelectSearch(oElement, sSearchFunction, oSearchParams, iSearchLimit)
	{
		if((event.keyCode == 11) || (event.keyCode == 13) || (event.srcElement.nodeName == 'BUTTON'))
		{
			event.preventDefault();
			event.stopPropagation();

			let sElementId = jQuery(oElement).attr('id');
			let sSelectedValue = jQuery(oElement).val();
			let sSearchText = jQuery('#' + sElementId + '__search').val();

			JS_WEBSITE.debug('JS_RESOURCEFORM.doSelectSearch()', sSearchText);

			let sPostUrl = '../select-search.json';
			let oPostData = { callback: sSearchFunction, id: sElementId, limit: iSearchLimit, params: oSearchParams, search: sSearchText, value: sSelectedValue };

			JS_WEBSITE.postData(sPostUrl, oPostData);
		}
	}

	static doSelectSortableClick(oElement)
	{
		if(jQuery(oElement).closest('ul').parent().hasClass('left'))
		{
			JS_WEBSITE.debug('JS_RESOURCEFORM.doSelectSortableClick()', 'Move right..');

			jQuery(oElement).closest('li').appendTo(jQuery(oElement).closest('.resourcefield-input').find('.right > ul'));
			JS_RESOURCEFORM.doSelectSortableUpdate(oElement);
		}
		else if(jQuery(oElement).closest('ul').parent().hasClass('right'))
		{
			JS_WEBSITE.debug('JS_RESOURCEFORM.doSelectSortableClick()', 'Move left..');

			jQuery(oElement).closest('li').appendTo(jQuery(oElement).closest('.resourcefield-input').find('.left > ul'));
			JS_RESOURCEFORM.doSelectSortableUpdate(oElement);
		}
		else
		{
			JS_WEBSITE.debug('JS_RESOURCEFORM.doSelectSortableClick()', 'No movement..');
		}
	}

	static doSelectSortableUpdate(oElement)
	{
		let aElements = jQuery(oElement).closest('.resourcefield-input').find('.left li').get();
		let sValues = '';

		for(let i in aElements)
		{
			sValues += (sValues ? ',' : '') + '\"' + jQuery(aElements[i]).attr('data-value') + '\"';
		}

		sValues = '[' + sValues + ']';
		JS_WEBSITE.debug('JS_RESOURCEFORM.doSelectSortableClick()', 'Selected values: ' + sValues);

		jQuery(oElement).closest('.resourcefield-input').find('input').first().val(sValues);
	}

	static doSelectSortableSearch(oElement, sSearchFunction, oSearchParams, iSearchLimit)
	{
		if((event.keyCode == 11) || (event.keyCode == 13) || (event.srcElement.nodeName == 'BUTTON'))
		{
			event.preventDefault();
			event.stopPropagation();

			let sElementId = jQuery(oElement).attr('id');
			let sSelectedValues = jQuery(oElement).val();
			let sSearchText = jQuery('#' + sElementId + '__search').val();

			JS_WEBSITE.debug('JS_RESOURCEFORM.doSelectSortableSearch()', sSearchText);

			let sPostUrl = '../select-sortable-search.json';
			let oPostData = { callback: sSearchFunction, id: sElementId, limit: iSearchLimit, params: oSearchParams, search: sSearchText, values: sSelectedValues };

			JS_WEBSITE.postData(sPostUrl, oPostData);
		}
	}

	static filterCheckboxes(oElement, oEvent)
	{
		// if((oEvent.keyCode == 11) || (oEvent.keyCode == 13))
		if(oEvent && (oEvent.keyCode < 32))
		{
			oEvent.preventDefault();
		}

		let sSearch = jQuery(oElement).val().toLowerCase();

		jQuery(oElement).closest('.recordfield-column').find('.checkbox-row .checkbox-input').each(function()
		{
			// Show when checked
			if(jQuery(this).prop('checked'))
			{
				jQuery(this).closest('.checkbox-row').show();
			}
			else
			{
				// Show when label matches
				let sLabel = jQuery(this).closest('.checkbox-row').find('label.text').text().toLowerCase();

				if(sLabel.indexOf(sSearch) !== -1)
				{
					jQuery(this).closest('.checkbox-row').show();
				}
				else
				{
					jQuery(this).closest('.checkbox-row').hide();
				}
			}
		});
	}

	static formatLowercase(oElement)
	{
		let sValue = jQuery(oElement).val();

		if(sValue !== '')
		{
			jQuery(oElement).val(sValue.toLowerCase());
		}
	}

	static formatPhone(oElement)
	{
		let sValue = jQuery(oElement).val();

		if(sValue !== '')
		{
			if(sValue.substr(0, 2) == '00')
			{
				sValue = '+' + sValue.substr(2).replace(/([^0-9]+)/, '');
			}
			else if((sValue.substr(0, 1) == '0') && (sValue.length >= 10))
			{
				sValue = '+31' + sValue.substr(1).replace(/([^0-9]+)/, '');
			}
			else if(sValue.substr(0, 1) == '+')
			{
				sValue = '+' + sValue.substr(1).replace(/([^0-9]+)/, '');
			}
			else
			{
				sValue = sValue.replace(/([^0-9]+)/, '');
			}

			jQuery(oElement).val(sValue);
		}
	}

	static formatUppercase(oElement)
	{
		let sValue = jQuery(oElement).val();

		if(sValue !== '')
		{
			jQuery(oElement).val(sValue.toUpperCase());
		}
	}

	static _hasAutoUploadSupport()
	{
		let div = document.createElement('div');
		return (('draggable' in div) || ('ondragstart' in div && 'ondrop' in div)) && ('FormData' in window) && ('FileReader' in window);
	}

	static hasMessages(oField)
	{
		return jQuery(oField).closest('.resourcefield-input').find('.input-message-debug, .input-message-error, .input-message-notice, .input-message-success, .input-message-warning').length;
	}

	static init(iDelay)
	{
		if(iDelay && !isNaN(iDelay))
		{
			setTimeout('JS_RESOURCEFORM.init()', iDelay);
		}
		else
		{
			JS_WEBSITE.debug('JS_RESOURCEFORM.init()', 'Start');

			this.initValidation('body form.resourceform');
			this.initHelpers('form.resourceform');
			this.initSelectboxes('form.resourceform');
			this.initAutoUpload();
			this.initDropdowns();
			this.initMultiselect();
			this.initToggles();

			jQuery('form .no-submit').on('keydown', function(e) {
				if((e.keyCode == 11) || (e.keyCode == 13) || (e.key === 'Enter'))
				{
					e.preventDefault();
				}
			});

			jQuery('form .btn-submit').on('keydown', function(e) {
				if((e.keyCode == 11) || (e.keyCode == 13) || (e.key === 'Enter'))
				{
					e.preventDefault();
					jQuery(this).parent().find('.web-button, button').trigger('click');
				}
			});

			JS_WEBSITE.debug('JS_RESOURCEFORM.init()', 'Done');
		}
	}

	static initAutoUpload()
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM.initAutoUpload()', 'Start');

		if(this._hasAutoUploadSupport())
		{
			JS_WEBSITE.debug('JS_RESOURCEFORM.initAutoUpload()', 'Automatic File Upload Enabled!');
			JS_WEBSITE.debug('JS_RESOURCEFORM.initAutoUpload()', 'POST_FILE_COUNT_MAX: ' + this.POST_FILE_COUNT_MAX);
			JS_WEBSITE.debug('JS_RESOURCEFORM.initAutoUpload()', 'POST_FILE_SIZE_MAX: ' + this.POST_FILE_SIZE_MAX);
			JS_WEBSITE.debug('JS_RESOURCEFORM.initAutoUpload()', 'POST_DATA_SIZE_MAX: ' + this.POST_DATA_SIZE_MAX);

			jQuery('.resourcefield-upload-bulk input[type="file"]').each(function(iIndex) {

				let oForm = jQuery(this).closest('form').get(0);
				jQuery(oForm).addClass('autoupload-enabled');
				jQuery(oForm).on('drag dragstart dragend dragover dragenter dragleave drop', function() { event.preventDefault(); event.stopImmediatePropagation(); });
				// jQuery(oForm).on('submit', function() { if(jQuery(this).hasClass('autoupload-is-uploading')) { alert(JS_WEBSITE.t('You cannot submit this form until all files are uploaded.', false, 'resourceform')); return false; } });

				let oDropArea = jQuery(this).closest('.resourcefield-upload-bulk').find('.upload-file-button');
				jQuery(oDropArea).attr('data-autoupload-status', JS_WEBSITE.t('Select a file or drag files into this area.', false, 'resourceform'));
				jQuery(oDropArea).addClass('upload-file-area').removeClass('upload-file-button width-icon');
				jQuery(oDropArea).on('dragover dragenter', function() { jQuery(this).addClass('autoupload-is-dragover'); });
				jQuery(oDropArea).on('dragleave dragend drop', function() { jQuery(this).removeClass('autoupload-is-dragover'); });
				jQuery(oDropArea).on('drop', function() { let aDroppedFiles = event.dataTransfer.files; JS_RESOURCEFORM.doAutoUpload(jQuery(this).closest('.resourcefield-input').find('input[type="file"]').get(0), aDroppedFiles); });

				jQuery(this).on('change', function() { let aDroppedFiles = this.files; JS_RESOURCEFORM.doAutoUpload(this, aDroppedFiles); });
			});

			jQuery('.resourcefield-upload-document input[type="file"], .resourcefield-upload-documents input[type="file"], .resourcefield-upload-file input[type="file"], .resourcefield-upload-files input[type="file"], .resourcefield-upload-image input[type="file"], .resourcefield-upload-images input[type="file"]').each(function(iIndex) {

				let oForm = jQuery(this).closest('form').get(0);
				jQuery(oForm).addClass('autoupload-enabled');

				jQuery(this).on('change', function() { let aDroppedFiles = this.files; JS_RESOURCEFORM.doAutoUpload(this, aDroppedFiles); });
			});
		}
		else
		{
			JS_WEBSITE.debug('JS_RESOURCEFORM.initAutoUpload()', 'AutoUploader is not supported!');
		}

		return false;
	}

	static initDropdowns(sCssSelector = 'body .select-dropdown')
	{
		jQuery(sCssSelector).not('.dropdown-loaded').on('focus', function() { JS_RESOURCEFORM.createDropdown(this); });
		jQuery(sCssSelector).not('.dropdown-loaded').addClass('dropdown-loaded');

		if(!this.bDropdownBodyClickRegistered)
		{
			this.bDropdownBodyClickRegistered = true;
			jQuery('body').on('click', function() { JS_RESOURCEFORM.closeDropdowns(false); });
		}
	}

	static initHelpers(sCssSelector = 'body form')
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM.initHelpers()', 'Start');

		jQuery(sCssSelector).find('[data-resourcefield-helper]').on('blur change select', function() {
			let fFactor = (jQuery(this).attr('data-helper-factor') ? parseFloat(jQuery(this).attr('data-helper-factor')) : false);
			let iDecimals = (jQuery(this).attr('data-helper-decimals') ? parseFloat(jQuery(this).attr('data-helper-decimals')) : 0);
			let sInput = jQuery(this).val();

			if(fFactor && sInput)
			{
				let fValue = (JS_WEBSITE.stringToFloat(sInput) * fFactor);
				let sValue = JS_WEBSITE.floatToString(fValue, iDecimals);

				JS_WEBSITE.debug('JS_RESOURCEFORM.initHelpers()', 'SET HELPER VALUE: ' + sValue);
				jQuery(jQuery(this).attr('data-resourcefield-helper')).val(sValue);
			}
			else
			{
				JS_WEBSITE.debug('JS_RESOURCEFORM.initHelpers()', 'SET HELPER VALUE: ' + sInput);
				jQuery(jQuery(this).attr('data-resourcefield-helper')).val(sInput);
			}
		});

		jQuery(sCssSelector).find('[data-range-colors]').each(function() { JS_RESOURCEFORM.setRangeColors(this); });

		JS_WEBSITE.debug('JS_RESOURCEFORM.initHelpers()', 'Done');
	}

	static initMultiselect()
	{
		// https://springstubbe.us/projects/jquery-multiselect/

		jQuery('body .select-multisearch').multiselect({
			maxHeight: 300,
			search: true,
			searchText: (JS_WEBSITE.t('Search', false, 'resourceform') + '..'),
			texts:
			{
				search: (JS_WEBSITE.t('Search', false, 'resourceform') + '..'),
			}
		});

		jQuery('body .select-multiselect').multiselect({
			maxHeight: 300,
			search: false
		});
	}

	static initToggles()
	{
		jQuery('body .web-toggle:not(.toggle-loaded)').each(function() {
			jQuery(this).addClass('toggle-loaded');
			
			// Wrap all child elements in a toggle-container
			jQuery(this).children().wrapAll('<div class="toggle-container"></div>');
			
			// Add toggle button
			jQuery(this).append('&nbsp;<div class="toggle-button" onclick="jQuery(this).parent().toggleClass(\'toggled\');"></div>');
		});
	}

	static initSelectboxes()
	{
		jQuery(document).ready(function() {
			jQuery('.select-sortable ul').sortable({ connectWith: '.select-sortable-connected', update: function(event, ui) { JS_RESOURCEFORM.doSelectSortableUpdate(event.target); } }).disableSelection();
		});
	}

	static initValidation(sCssSelector = 'body form')
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM.initValidation()', 'Start');

		let aForms = jQuery(sCssSelector).closest('form').not('.validation-loaded').get();

		for(let oForm of aForms)
		{
			jQuery(oForm).addClass('validation-loaded');

			if(!jQuery(oForm).attr('onsubmit'))
			{
				jQuery(oForm).on('submit', function() { JS_RESOURCEFORM._validateForm(this); });
			}

			let aElements = jQuery(oForm).find('input[validation-data], select[validation-data], textarea[validation-data]').not('.validation-loaded').get();

			for(let oElement of aElements)
			{
				let sElement = oElement.tagName;

				if(sElement = sElement.toString().toLowerCase())
				{
					jQuery(oElement).addClass('validation-loaded');

					if(sElement == 'input')
					{
						jQuery(oElement).on('blur', function() { JS_RESOURCEFORM._validateField(this); });
					}
					else if(sElement == 'select')
					{
						// No validation required
						jQuery(oElement).on('change', function() { JS_RESOURCEFORM._validateField(this); });
					}
					else if(sElement == 'textarea')
					{
						jQuery(oElement).on('blur', function() { JS_RESOURCEFORM._validateField(this); });
					}
				}
			}
		}

		JS_WEBSITE.debug('JS_RESOURCEFORM.initValidation()', 'Done');
	}

	static listSelectedFiles(oElement)
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM.listSelectedFiles()', oElement.files);

		let sHtml = '';
		let sElementName = '' + oElement.name;
		let iFileCount = 0;
		let bMultiple = (oElement.multiple == true);
		let bPreview = (jQuery(oElement).closest('[upload-data], [upload-preview]').attr('upload-preview') === '1');
		let i = 0;

		if(sElementName.endsWith('__upload[]'))
		{
			sElementName = sElementName.substr(0, sElementName.length - 10); // Remove: '__upload[]' from name
		}
		else if(sElementName.endsWith('__upload'))
		{
			sElementName = sElementName.substr(0, sElementName.length - 8); // Remove: '__upload' from name
		}

		if(bMultiple) // Allow multiple files
		{
			let sUploadData = jQuery(oElement).closest('[upload-data]').attr('upload-data');

			if(sUploadData)
			{
				let aFiles = JSON.parse(sUploadData);

				for(let [k, v] of Object.entries(aFiles))
				{
					let bChecked = !document.getElementById(sElementName + '__' + k) || document.getElementById(sElementName + '__' + k).checked;

					sHtml += '<div class="checkbox-column" title="' + JS_WEBSITE.h('Keep this file.', false, 'resourceform') + '"><div class="input"><input class="checkbox-input"' + (bChecked ? ' checked="checked"' : '') + ' id="' + sElementName + '__' + i + '" name="' + sElementName + '[' + i + ']" type="checkbox" value="' + JS_WEBSITE.escapeHtml(v.relative_path) + '"><label class="checkbox-label" for="' + sElementName + '__' + i + '"></label></div></div>';

					if(bPreview && JS_WEBSITE.isMatch(v.url, 'image'))
					{
						sHtml += '<div class="checkbox-column"><div class="text nowrap"><table border="0" cellpadding="0" cellspacing="0"><tr><td align="left" valign="top" width="110"><a class="background-image background-image-contain" href="' + JS_WEBSITE.escapeHtml(v.url) + '" style="--background-image: url(\'' + JS_WEBSITE.escapeHtml(v.url) + '\'); background-color: #F0F0F0; border: #888888 solid 1px; display: block; height: 75px; width: 100px;" target="_blank"></a></td><td align="left" valign="top">(' + JS_WEBSITE.byteToMB(v.size) + ' MB)</td></tr></table></div></div>';
					}
					else
					{
						sHtml += '<div class="checkbox-column"><div class="text nowrap"><a class="text-underline" href="' + JS_WEBSITE.escapeHtml(v.url) + '" target="_blank">' + JS_WEBSITE.escapeHtml(v.mask) + '</a> (' + JS_WEBSITE.byteToMB(v.size) + ' MB)</div></div>';
					}

					i++;
				}
			}

			let sUploadFiles = jQuery(oElement).closest('[upload-files]').attr('upload-files');

			if(sUploadFiles)
			{
				let aFiles = JSON.parse(sUploadFiles);

				for(let [k, v] of Object.entries(aFiles))
				{
					let bChecked = !document.getElementById(sElementName + '__' + i) || document.getElementById(sElementName + '__' + i).checked;

					sHtml += '<div class="checkbox-column" title="' + JS_WEBSITE.h('Keep this file.', false, 'resourceform') + '"><div class="input"><input class="checkbox-input"' + (bChecked ? ' checked="checked"' : '') + ' id="' + sElementName + '__' + i + '" name="' + sElementName + '[' + i + ']" type="checkbox" value="' + JS_WEBSITE.escapeHtml(v.upload) + '"><label class="checkbox-label" for="' + sElementName + '__' + i + '"></label></div></div>';

					if(bPreview && JS_WEBSITE.isMatch(v.mask, 'image'))
					{
						sHtml += '<div class="checkbox-column"><div class="text nowrap"><table border="0" cellpadding="0" cellspacing="0"><tr><td align="left" valign="top" width="110"><a class="background-image background-image-contain" href="' + JS_WEBSITE.escapeHtml(v.url) + '" style="--background-image: url(\'' + JS_WEBSITE.escapeHtml(v.url) + '\'); background-color: #F0F0F0; border: #888888 solid 1px; display: block; height: 75px; width: 100px;" target="_blank"></a></td><td align="left" valign="top">(' + JS_WEBSITE.byteToMB(v.size) + ' MB)</td></tr></table></div></div>';
					}
					else
					{
						sHtml += '<div class="checkbox-column"><div class="text nowrap"><a class="text-underline" href="' + JS_WEBSITE.escapeHtml(v.url) + '" target="_blank">' + JS_WEBSITE.escapeHtml(v.mask) + '</a> (' + JS_WEBSITE.byteToMB(v.size) + ' MB)</div></div>';
					}

					i++;
				}
			}

			if(oElement.files && oElement.files.length)
			{
				for(let [k, v] of Object.entries(oElement.files))
				{
					let bChecked = true;
					let bDisabled = false;
					let bSizeError = false;

					if(this.POST_FILE_SIZE_MAX < v.size)
					{
						bSizeError = true;
						bChecked = false;
						bDisabled = true;
					}

					sHtml += '<div class="checkbox-column" title="' + JS_WEBSITE.h('Keep this file.', false, 'resourceform') + '"><div class="input"><input class="checkbox-input"' + (bChecked ? ' checked="checked"' : '') + (bDisabled ? ' disabled="disabled"' : '') + ' id="' + sElementName + '__' + i + '" name="' + sElementName + '[' + i + ']" type="checkbox" value="1"><label class="checkbox-label" for="' + sElementName + '__' + i + '"></label></div></div>';
					sHtml += '<div class="checkbox-column"><div class="text nowrap">' + JS_WEBSITE.escapeHtml(v.name) + ' (<span' + (bSizeError ? (' class="color-red" title="' + JS_WEBSITE.h('File is too big.', false, 'resourceform') + '"') : ' class="color-green"') + '>' + JS_WEBSITE.byteToMB(v.size) + ' MB</span>)</div></div>';

					i++;
				}
			}
		}
		else
		{
			let sUploadData = jQuery(oElement).closest('[upload-data]').attr('upload-data');

			sHtml += '<div class="checkbox-column" title="' + JS_WEBSITE.h('Remove this file.', false, 'resourceform') + '"><div class="input"><input class="radiobox-input" id="' + sElementName + '__none" name="' + sElementName + '[0]" type="radio" value="2"><label class="radiobox-label" for="' + sElementName + '__none"></label></div></div>';
			sHtml += '<div class="checkbox-column"><div class="text nowrap">-</div></div>';

			if(sUploadData)
			{
				let aFiles = JSON.parse(sUploadData);

				for(let [k, v] of Object.entries(aFiles))
				{
					let bChecked = false; // !document.getElementById(sElementName + '__' + k) || document.getElementById(sElementName + '__' + k).checked;

					sHtml += '<div class="checkbox-column" title="' + JS_WEBSITE.h('Keep this file.', false, 'resourceform') + '"><div class="input"><input class="radiobox-input"' + (bChecked ? ' checked="checked"' : '') + ' id="' + sElementName + '__' + k + '" name="' + sElementName + '[0]" type="radio" value="' + JS_WEBSITE.escapeHtml(v.relative_path) + '"><label class="radiobox-label" for="' + sElementName + '__' + k + '"></label></div></div>';

					if(bPreview && JS_WEBSITE.isMatch(v.url, 'image'))
					{
						sHtml += '<div class="checkbox-column"><div class="text nowrap"><table border="0" cellpadding="0" cellspacing="0"><tr><td align="left" valign="top" width="110"><a class="background-image background-image-contain" href="' + JS_WEBSITE.escapeHtml(v.url) + '" style="--background-image: url(\'' + JS_WEBSITE.escapeHtml(v.url) + '\'); background-color: #F0F0F0; border: #888888 solid 1px; display: block; height: 75px; width: 100px;" target="_blank"></a></td><td align="left" valign="top">(' + JS_WEBSITE.byteToMB(v.size) + ' MB)</td></tr></table></div></div>';
					}
					else
					{
						sHtml += '<div class="checkbox-column"><div class="text nowrap"><a class="text-underline" href="' + JS_WEBSITE.escapeHtml(v.url) + '" target="_blank">' + JS_WEBSITE.escapeHtml(v.mask) + '</a> (' + JS_WEBSITE.byteToMB(v.size) + ' MB)</div></div>';
					}

					i++;
				}
			}

			let sUploadFiles = jQuery(oElement).closest('[upload-files]').attr('upload-files');

			if(sUploadFiles)
			{
				let aFiles = JSON.parse(sUploadFiles);

				for(let [k, v] of Object.entries(aFiles))
				{
					let bChecked = !document.getElementById(sElementName + '__' + i) || document.getElementById(sElementName + '__' + i).checked;

					sHtml += '<div class="checkbox-column" title="' + JS_WEBSITE.h('Keep this file.', false, 'resourceform') + '"><div class="input"><input class="radiobox-input"' + (bChecked ? ' checked="checked"' : '') + ' id="' + sElementName + '__' + k + '" name="' + sElementName + '[0]" type="radio" value="' + JS_WEBSITE.escapeHtml(v.upload) + '"><label class="radiobox-label" for="' + sElementName + '__' + k + '"></label></div></div>';

					if(bPreview && JS_WEBSITE.isMatch(v.mask, 'image'))
					{
						sHtml += '<div class="checkbox-column"><div class="text nowrap"><table border="0" cellpadding="0" cellspacing="0"><tr><td align="left" valign="top" width="110"><a class="background-image background-image-contain" href="' + JS_WEBSITE.escapeHtml(v.url) + '" style="--background-image: url(\'' + JS_WEBSITE.escapeHtml(v.url) + '\'); background-color: #F0F0F0; border: #888888 solid 1px; display: block; height: 75px; width: 100px;" target="_blank"></a></td><td align="left" valign="top">(' + JS_WEBSITE.byteToMB(v.size) + ' MB)</td></tr></table></div></div>';
					}
					else
					{
						sHtml += '<div class="checkbox-column"><div class="text nowrap"><a class="text-underline" href="' + JS_WEBSITE.escapeHtml(v.url) + '" target="_blank">' + JS_WEBSITE.escapeHtml(v.mask) + '</a> (' + JS_WEBSITE.byteToMB(v.size) + ' MB)</div></div>';
					}

					i++;
				}
			}

			if(oElement.files && oElement.files.length)
			{
				for(let [k, v] of Object.entries(oElement.files))
				{
					let bChecked = true;
					let bDisabled = false;
					let bSizeError = false;

					if(this.POST_FILE_SIZE_MAX < v.size)
					{
						bSizeError = true;
						bChecked = false;
						bDisabled = true;
					}

					sHtml += '<div class="checkbox-column" title="' + JS_WEBSITE.t('Keep this file.', false, 'resourceform') + '"><div class="input"><input class="radiobox-input"' + (bChecked ? ' checked="checked"' : '') + (bDisabled ? ' disabled="disabled"' : '') + ' id="' + sElementName + '__' + i + '" name="' + sElementName + '[0]" type="radio" value="0"><label class="radiobox-label" for="' + sElementName + '__' + i + '"></label></div></div>';
					sHtml += '<div class="checkbox-column"><div class="text nowrap">' + JS_WEBSITE.escapeHtml(v.name) + ' (<span' + (bSizeError ? (' class="color-red" title="' + JS_WEBSITE.h('File is too big.', false, 'resourceform') + '"') : ' class="color-green"') + '>' + JS_WEBSITE.byteToMB(v.size) + ' MB</span>)</div></div>';

					i++;
				}
			}
		}

		jQuery(oElement).closest('.input').find('.checkbox-columns').html(sHtml);
	}

	static postForm(oForm, sUrl = '/form.json')
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM.postForm()', 'Start');
		let bFormValid = false;

		if(bFormValid = this._validateForm(oForm))
		{
			if(bFormValid && jQuery(oForm).closest('form').hasClass('autoupload-is-uploading'))
			{
				alert(JS_WEBSITE.t('Please wait untill all files are uploaded.', false, 'resourceform'));
				return false;
			}

			if(DEBUG_MODE > 2)
			{
				bFormValid = confirm(JS_WEBSITE.t('No errors found, submit form?', false, 'resourceform'));
			}

			if(bFormValid)
			{
				JS_WEBSITE.postForm(oForm, {}, sUrl);
			}
		}
		else
		{
			JS_WEBSITE.debug('JS_RESOURCEFORM.postForm()', JS_WEBSITE.t('Errors found, please check your form.', false, 'resourceform'));
		}

		return false;
	}

	static removeMessages(oField)
	{
		jQuery(oField).closest('.resourcefield-input').find('.input-message-debug, .input-message-error, .input-message-notice, .input-message-success, .input-message-warning').remove();
	}

	static searchDropdown(oElement)
	{
		event.stopPropagation();
		event.preventDefault();

		var sKeywords = oElement.value;
		var aKeywords = sKeywords.toLowerCase().split(' ');
		var aOptions = jQuery(oElement).closest('.web-dropdown').find('.dropdown-option').get();
		var sFirstMatch = null;

		for(let oOption of aOptions)
		{
			var sSearch = jQuery(oOption).data('search');
			var bMatch = true;

			for(let sKeyword of aKeywords)
			{
				if(sKeyword != '')
				{
					if(sSearch.indexOf(sKeyword) < 0)
					{
						bMatch = false;
						break;
					}
				}
			}

			if(bMatch)
			{
				if(sFirstMatch == null)
				{
					sFirstMatch = jQuery(oOption).data('value');
				}

				jQuery(oOption).show();
			}
			else
			{
				jQuery(oOption).hide();
			}
		}

		if((event.keyCode == 11) || (event.keyCode == 13)) // \n \r
		{
			JS_RESOURCEFORM.setDropdown(oElement, sFirstMatch);
		}
		else if(event.keyCode == 27) // ESC
		{
			JS_RESOURCEFORM.closeDropdowns(true);
		}
	}

	static selectDocument(sCssSelector)
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM.selectDocument()');
		let sValue = jQuery(sCssSelector).val();

		if(sValue == undefined)
		{
			sValue = jQuery(sCssSelector + '__0').val();
		}

		let sRequestUrl = '../' + (JS_WEBSITE.isBackend() ? 'admin-' : '') + 'filemanager?filemanager[element]=' + JS_WEBSITE.escapeUrl(sCssSelector) + '&filemanager[type]=document&filemanager[value]=' + JS_WEBSITE.escapeUrl(sValue);
		window.open(sRequestUrl, 'filemanager', 'location=no,menubar=no,status=nu,toolbar=no');
	}

	static selectFile(sCssSelector)
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM.selectFile()');
		let sValue = jQuery(sCssSelector).val();

		if(sValue == undefined)
		{
			sValue = jQuery(sCssSelector + '__0').val();
		}

		let sRequestUrl = '../' + (JS_WEBSITE.isBackend() ? 'admin-' : '') + 'filemanager?filemanager[element]=' + JS_WEBSITE.escapeUrl(sCssSelector) + '&filemanager[type]=file&filemanager[value]=' + JS_WEBSITE.escapeUrl(sValue);
		window.open(sRequestUrl, 'filemanager', 'location=no,menubar=no,status=nu,toolbar=no');
	}

	static selectImage(sCssSelector)
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM.selectImage()');
		let sValue = jQuery(sCssSelector).val();

		if(sValue == undefined)
		{
			sValue = jQuery(sCssSelector + '__0').val();
		}

		let sRequestUrl = '../' + (JS_WEBSITE.isBackend() ? 'admin-' : '') + 'filemanager?filemanager[element]=' + JS_WEBSITE.escapeUrl(sCssSelector) + '&filemanager[type]=image&filemanager[value]=' + JS_WEBSITE.escapeUrl(sValue);
		window.open(sRequestUrl, 'filemanager', 'location=no,menubar=no,status=nu,toolbar=no');
	}

	static setAutoUploadStatus(oField, sStatus)
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM.setAutoUploadStatus()');
		jQuery(oField).closest('.resourcefield-input').find('.upload-file-area').attr('data-autoupload-status', sStatus);
	}

	static setDropdown(oElement, sValue)
	{
		event.stopPropagation();

		let oSelect = jQuery(oElement).closest('.input').find('select').get();
		jQuery(oSelect).val(sValue);
		jQuery(oElement).closest('.web-dropdown').remove();
		jQuery(oSelect).show();
	}

	static setFocus(oField)
	{
		if(oField === false)
		{
			this.bSetFocus = true;
		}
		else if(this.bSetFocus && oField)
		{
			this.bSetFocus = false;
			jQuery(oField).focus();
		}
	}

	static setInputError(oField, sError = '')
	{
		let oElement = jQuery(oField).closest('input, select, textarea').get(0);

		if(oElement)
		{
			oElement.setCustomValidity(sError ? sError : '');
			oElement.reportValidity();
		}
	}

	static setInputToggle(oElement, aOptions)
	{
		let oNewValue = null;
		let sOldValue = jQuery(oElement).prev().val();
		let bFound = false;

		for(let o of aOptions)
		{
			let v = (o.value).toString();

			if(oNewValue === null)
			{
				oNewValue = o;
			}

			if(bFound)
			{
				oNewValue = o;
				break;
			}
			else if(sOldValue === v)
			{
				bFound = true;
			}
		}

		let oPrev = jQuery(oElement).prev();

		if(oPrev)
		{
			jQuery(oElement).attr('toggle', oNewValue.value);
			jQuery(oElement).html(oNewValue.label);
			jQuery(oPrev).val(oNewValue.value);
		}
	}

	static setMessage(oField, sType, sText, bFocus)
	{
		if(sType && sText)
		{
			let sHtml = '<div class="input-message input-message-' + sType + '">' + sText + '<div class="close" onclick="javascript: jQuery(this).parent().remove();"></div></div>';
			jQuery(oField).closest('.resourcefield-input').append(sHtml);

			if(bFocus)
			{
				jQuery(oField).focus();
			}
		}
	}

	static setMetaUrl(aSections)
	{
		let sMetaUrl = '';
		let sSection = '';

		for(let v of aSections)
		{
			if(v)
			{
				if(v.substr(0, 1) == '#')
				{
					if(sSection = jQuery(v).val())
					{
						sMetaUrl += '/' + JS_WEBSITE.toSlug(sSection);
					}
				}
				else
				{
					sMetaUrl += '/' + JS_WEBSITE.toSlug(v);
				}
			}
		}

		jQuery('#meta_url').val(sMetaUrl);
	}

	static setRandomValue(oElement)
	{
		if(oElement.tagName == 'SELECT')
		{
			let oOptions = jQuery(oElement).find('option');
			let iRandomIndex = Math.floor(Math.random() * oOptions.length);

			if(oOptions[0].value == '')
			{
				iRandomIndex = Math.floor(Math.random() * (oOptions.length - 1)) + 1;
			}

			jQuery(oElement).val(jQuery(oOptions[iRandomIndex]).val()).trigger('change');
		}
	}

	static setRangeColor(oElement)
	{
		let aColors = jQuery(oElement).data('range-colors');
		let fValue = jQuery(oElement).val();

		JS_WEBSITE.debug('JS_RESOURCEFORM.setRangeColor()', aColors);
		JS_WEBSITE.debug('JS_RESOURCEFORM.setRangeColor()', fValue);

		if(isNaN(fValue))
		{
			jQuery(oElement).parent().css({ backgroundColor: 'transparent' });
		}
		else
		{
			fValue = parseFloat(fValue);

			if((aColors[1] !== null) && (aColors[1] > fValue))
			{
				jQuery(oElement).parent().css({ backgroundColor: 'var(--color-red)' });
			}
			else if((aColors[2] !== null) && (aColors[2] > fValue))
			{
				jQuery(oElement).parent().css({ backgroundColor: 'var(--color-orange)' });
			}
			else if((aColors[4] !== null) && (aColors[4] < fValue))
			{
				jQuery(oElement).parent().css({ backgroundColor: 'var(--color-red)' });
			}
			else if((aColors[3] !== null) && (aColors[3] < fValue))
			{
				jQuery(oElement).parent().css({ backgroundColor: 'var(--color-orange)' });
			}
			else
			{
				jQuery(oElement).parent().css({ backgroundColor: 'var(--color-green)' });
			}
		}
	}

	static setRangeColors(oElement)
	{
		let aColors = jQuery(oElement).data('range-colors');

		let fGradientMin = parseFloat(aColors[0]);
		let fGradientMax = parseFloat(aColors[5]);

		JS_WEBSITE.debug('JS_RESOURCEFORM.setRangeColors()', aColors);
		JS_WEBSITE.debug('JS_RESOURCEFORM.setRangeColors()', fGradientMin);
		JS_WEBSITE.debug('JS_RESOURCEFORM.setRangeColors()', fGradientMax);

		if(isNaN(fGradientMin) || isNaN(fGradientMax) || (fGradientMin > fGradientMax))
		{
			return;
		}

		let fGradientWidth = (fGradientMax - fGradientMin);

		let sHtml = '<div class="range-colors">';
		// sHtml += '<div class="yellow-low" style="width: 0%;"></div>';
		// sHtml += '<div class="yellow-high" style="width: 0%;"></div>';

		if((aColors[2] !== null) && (aColors[2] !== ''))
		{
			let fWidth = (((parseFloat(aColors[2]) - parseFloat(aColors[0])) / fGradientWidth) * 100);
			sHtml += '<div class="orange-low" style="width: ' + fWidth + '%;"></div>';

			JS_WEBSITE.debug('JS_RESOURCEFORM.setRangeColors()', ['orange-low', parseFloat(aColors[2]) - parseFloat(aColors[0]), fGradientWidth, fWidth]);
		}

		if((aColors[3] !== null) && (aColors[3] !== ''))
		{
			let fWidth = (((parseFloat(aColors[5]) - parseFloat(aColors[3])) / fGradientWidth) * 100);
			sHtml += '<div class="orange-high" style="width: ' + fWidth + '%;"></div>';

			JS_WEBSITE.debug('JS_RESOURCEFORM.setRangeColors()', ['orange-high', parseFloat(aColors[5]) - parseFloat(aColors[3]), fGradientWidth, fWidth]);
		}

		if((aColors[1] !== null) && (aColors[1] !== ''))
		{
			let fWidth = (((parseFloat(aColors[1]) - parseFloat(aColors[0])) / fGradientWidth) * 100);
			sHtml += '<div class="red-low" style="width: ' + fWidth + '%;"></div>';

			JS_WEBSITE.debug('JS_RESOURCEFORM.setRangeColors()', ['red-low', parseFloat(aColors[1]) - parseFloat(aColors[0]), fGradientWidth, fWidth]);
		}

		if((aColors[4] !== null) && (aColors[4] !== ''))
		{
			let fWidth = (((parseFloat(aColors[5]) - parseFloat(aColors[4])) / fGradientWidth) * 100);
			sHtml += '<div class="red-high" style="width: ' + fWidth + '%;"></div>';

			JS_WEBSITE.debug('JS_RESOURCEFORM.setRangeColors()', ['red-high', parseFloat(aColors[5]) - parseFloat(aColors[4]), fGradientWidth, fWidth]);
		}

		sHtml += '</div>';
		sHtml += '<div class="range-input"></div>';

		jQuery(oElement).parent().prepend(sHtml);
		jQuery(oElement).appendTo(jQuery(oElement).parent().find('.range-input'));
	}

	static setRangePreview(oElement)
	{
		let sElementId = oElement.id;
		sElementId = sElementId.substr(0, sElementId.length - 3); // Strip __0

		let aColors = [
			jQuery('#' + sElementId + '__0').val(),
			jQuery('#' + sElementId + '__1').val(),
			jQuery('#' + sElementId + '__2').val(),
			jQuery('#' + sElementId + '__3').val(),
			jQuery('#' + sElementId + '__4').val(),
			jQuery('#' + sElementId + '__5').val(),
		];

		let fGradientMin = parseFloat(aColors[0]);
		let fGradientMax = parseFloat(aColors[5]);

		JS_WEBSITE.debug('JS_RESOURCEFORM.setRangePreview()', ['setRangeColors()', aColors, fGradientMin, fGradientMax]);

		if(isNaN(fGradientMin) || isNaN(fGradientMax) || (fGradientMin > fGradientMax))
		{
			return;
		}

		let fGradientWidth = (fGradientMax - fGradientMin);

		let sHtml = '<div class="range-colors">';
		// sHtml += '<div class="yellow-low" style="width: 0%;"></div>';
		// sHtml += '<div class="yellow-high" style="width: 0%;"></div>';

		if((aColors[2] !== null) && (aColors[2] !== ''))
		{
			let fWidth = (((parseFloat(aColors[2]) - parseFloat(aColors[0])) / fGradientWidth) * 100);
			sHtml += '<div class="orange-low" style="width: ' + fWidth + '%;"></div>';

			JS_WEBSITE.debug('JS_RESOURCEFORM.setRangePreview()', ['orange-low', parseFloat(aColors[2]) - parseFloat(aColors[0]), fGradientWidth, fWidth]);
		}

		if((aColors[3] !== null) && (aColors[3] !== ''))
		{
			let fWidth = (((parseFloat(aColors[5]) - parseFloat(aColors[3])) / fGradientWidth) * 100);
			sHtml += '<div class="orange-high" style="width: ' + fWidth + '%;"></div>';

			JS_WEBSITE.debug('JS_RESOURCEFORM.setRangePreview()', ['orange-high', parseFloat(aColors[5]) - parseFloat(aColors[3]), fGradientWidth, fWidth]);
		}

		if((aColors[1] !== null) && (aColors[1] !== ''))
		{
			let fWidth = (((parseFloat(aColors[1]) - parseFloat(aColors[0])) / fGradientWidth) * 100);
			sHtml += '<div class="red-low" style="width: ' + fWidth + '%;"></div>';

			JS_WEBSITE.debug('JS_RESOURCEFORM.setRangePreview()', ['red-low', parseFloat(aColors[1]) - parseFloat(aColors[0]), fGradientWidth, fWidth]);
		}

		if((aColors[4] !== null) && (aColors[4] !== ''))
		{
			let fWidth = (((parseFloat(aColors[5]) - parseFloat(aColors[4])) / fGradientWidth) * 100);
			sHtml += '<div class="red-high" style="width: ' + fWidth + '%;"></div>';

			JS_WEBSITE.debug('JS_RESOURCEFORM.setRangePreview()', ['red-high', parseFloat(aColors[5]) - parseFloat(aColors[4]), fGradientWidth, fWidth]);
		}

		sHtml += '</div>';

		jQuery(oElement).closest('.resourcefield-textfield-ranges').find('.range-preview').html(sHtml);
	}

	static setRecordBreadcrumb(oElement, bForce = false)
	{
		let sRecordBreadcrumb = jQuery('#record_breadcrumb').val().trim();

		if(bForce || (sRecordBreadcrumb.length === 0))
		{
			if(oElement.name == 'record_url')
			{
				let sRecordUrl = jQuery(oElement).val().trim();
				let aRecordUrl = sRecordUrl.split('/');
				let sBreadcrumb = '';

				for(let i = 0; i < aRecordUrl.length; i++)
				{
					let s = aRecordUrl[i].trim();

					if(s.length)
					{
						if(sBreadcrumb.length)
						{
							sBreadcrumb += ', ';
						}

						sBreadcrumb += s.charAt(0).toUpperCase() + s.slice(1);
					}
				}

				if(sBreadcrumb && (sBreadcrumb != sRecordBreadcrumb))
				{
					jQuery('#record_breadcrumb').val(sBreadcrumb);
				}
			}
		}
	}

	static setRecordUrl(oElement, bForce = false)
	{
		let sRecordUrl = jQuery('#record_url').val().trim();

		if(bForce || (sRecordUrl.length === 0))
		{
			if(oElement.name == 'record_breadcrumb')
			{
				let sRecordBreadcrumb = jQuery(oElement).val().trim();
				let aRecordBreadcrumb = sRecordBreadcrumb.replace(/\'/g, '').replace(/;/g, ',').split(',');
				let sUrl = '';

				for(let i = 0; i < aRecordBreadcrumb.length; i++)
				{
					let s = aRecordBreadcrumb[i].trim();

					if(s.length)
					{
						s = JS_WEBSITE.toSlug(s);	
						
						if(s.length)
						{
							sUrl += '/';
						}

						sUrl += s;
					}
				}

				if(sUrl && (sUrl != sRecordUrl))
				{
					jQuery('#record_url').val(sUrl);
				}
			}
		}
	}

	static setDataBySelect(oElement, aOptions)
	{
		let iValue = jQuery(oElement).val();

		for(let oOption of aOptions)
		{
			if((oOption.value == iValue) && oOption.data)
			{
				for(let [k, v] of Object.entries(oOption.data))
				{
					console.log('Set ' + k + ' = ' + v);
					jQuery(k).val(v);
				}

				break;
			}
		}
	}

	static setStarHover(oElement, iValue, bHover)
	{
		if(bHover)
		{
			jQuery(oElement).closest('.input-stars').attr('data-hover', iValue);
		}
		else
		{
			jQuery(oElement).closest('.input-stars').attr('data-hover', '-1');
		}
	}

	static setStarValue(oElement, iValue)
	{
		jQuery(oElement).closest('.input-stars').attr('data-value', iValue);
	}

	static submitForm(oForm)
	{
		let bFormValid = false;

		if(bFormValid = this._validateForm(oForm))
		{
			if(DEBUG_MODE > 2)
			{
				bFormValid = confirm(JS_WEBSITE.t('No errors found, submit form?', false, 'resourceform'));
			}
		}
		else
		{
			JS_WEBSITE.debug('JS_RESOURCEFORM.submitForm()', JS_WEBSITE.t('Errors found, please check your form.', false, 'resourceform'));
		}

		if(bFormValid && jQuery(oForm).closest('form').hasClass('autoupload-is-uploading'))
		{
			alert(JS_WEBSITE.t('Please wait untill all files are uploaded.', false, 'resourceform'));
			bFormValid = false;
		}

		return bFormValid;
	}

	static _validateField(oElement)
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM._validateField()', oElement);

		let sTag = (oElement.tagName).toString().toLowerCase();
		let sType = (oElement.type).toString().toLowerCase();
		let sValue = jQuery(oElement).val();
		let sError = '';

		let sValidation = jQuery(oElement).attr('validation-data');
		let oValidation = (sValidation ? JSON.parse(sValidation) : {});

		if(oValidation && (sType !== 'file'))
		{
			if(!sValue.length)
			{
				if(oValidation.required)
				{
					sError = JS_WEBSITE.t('Value is required.', {}, 'resourceform');
				}
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.decimals) && (oValidation.decimals > 0) && !sValue.match(new RegExp('^([\-]?[0-9]+([\.,][0-9]{1,' + oValidation.decimals + '})?)$')))
			{
				sError = JS_WEBSITE.t('Value has too many decimals.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.max) && JS_WEBSITE.isFloat(sValue) && (JS_WEBSITE.toFloat(sValue) > oValidation.max))
			{
				sError = JS_WEBSITE.t('Value is too high.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.max_count) && (sValue.length > oValidation.max_count))
			{
				sError = JS_WEBSITE.t('Too many values.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.max_length) && (sValue.length > oValidation.max_length))
			{
				sError = JS_WEBSITE.t('Value is too long.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.max_value) && JS_WEBSITE.isFloat(sValue) && (JS_WEBSITE.toFloat(sValue) > oValidation.max_value))
			{
				sError = JS_WEBSITE.t('Value is too high.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.min) && JS_WEBSITE.isFloat(sValue) && (JS_WEBSITE.toFloat(sValue) < oValidation.min))
			{
				sError = JS_WEBSITE.t('Value is too low.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.min_count) && (sValue.length < oValidation.min_count))
			{
				sError = JS_WEBSITE.t('Too few values.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.min_length) && (sValue.length < oValidation.min_length))
			{
				sError = JS_WEBSITE.t('Value is too short.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.min_value) && JS_WEBSITE.isFloat(sValue) && (JS_WEBSITE.toFloat(sValue) < oValidation.min_value))
			{
				sError = JS_WEBSITE.t('Value is too low.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.pattern) && !sValue.match(new RegExp(oValidation.pattern)))
			{
				sError = JS_WEBSITE.t('Invalid value.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && JS_WEBSITE.inArray(oValidation.input_type, ['password', 'textfield_password']) && !JS_WEBSITE.isMatch(sValue, 'password'))
			{
				sError = JS_WEBSITE.t('Invalid password.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_2d') && !JS_WEBSITE.isMatch(sValue, 'size'))
			{
				sError = JS_WEBSITE.t('Invalid size.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_3d') && !JS_WEBSITE.isMatch(sValue, 'size'))
			{
				sError = JS_WEBSITE.t('Invalid size.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_alpha') && !JS_WEBSITE.isMatch(sValue, 'alpha'))
			{
				sError = JS_WEBSITE.t('Invalid value.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_coc') && !JS_WEBSITE.isMatch(sValue, 'coc'))
			{
				sError = JS_WEBSITE.t('Invalid COC number.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_code') && !JS_WEBSITE.isMatch(sValue, 'code'))
			{
				sError = JS_WEBSITE.t('Invalid code.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_color') && !JS_WEBSITE.isMatch(sValue, 'color'))
			{
				sError = JS_WEBSITE.t('Invalid color code.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_country') && !JS_WEBSITE.isCountryCode(sValue))
			{
				sError = JS_WEBSITE.t('Invalid country code.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_date') && !JS_WEBSITE.isMatch(sValue, 'date'))
			{
				sError = JS_WEBSITE.t('Invalid date.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_datetime') && !JS_WEBSITE.isMatch(sValue, 'date') && !JS_WEBSITE.isMatch(sValue, 'time'))
			{
				sError = JS_WEBSITE.t('Invalid date or time.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_document') && !JS_WEBSITE.isMatch(sValue, 'document'))
			{
				sError = JS_WEBSITE.t('Invalid document url.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_email') && !JS_WEBSITE.isMatch(sValue, 'email'))
			{
				sError = JS_WEBSITE.t('Invalid email.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_file') && !JS_WEBSITE.isMatch(sValue, 'file'))
			{
				sError = JS_WEBSITE.t('Invalid file url.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_float') && !JS_WEBSITE.isMatch(sValue, 'float'))
			{
				sError = JS_WEBSITE.t('Invalid number.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_hash') && !JS_WEBSITE.isMatch(sValue, 'hash'))
			{
				sError = JS_WEBSITE.t('Invalid hash.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_iban') && !JS_WEBSITE.isMatch(sValue, 'iban'))
			{
				sError = JS_WEBSITE.t('Invalid IBAN number.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_image') && !JS_WEBSITE.isMatch(sValue, 'image'))
			{
				sError = JS_WEBSITE.t('Invalid image url.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_integer') && !JS_WEBSITE.isMatch(sValue, 'integer'))
			{
				sError = JS_WEBSITE.t('Invalid number.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_ip') && !JS_WEBSITE.isMatch(sValue, 'ip'))
			{
				sError = JS_WEBSITE.t('Invalid IP address.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_ip4') && !JS_WEBSITE.isMatch(sValue, 'ip4'))
			{
				sError = JS_WEBSITE.t('Invalid IPv4 address.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_ip6') && !JS_WEBSITE.isMatch(sValue, 'ip6'))
			{
				sError = JS_WEBSITE.t('Invalid IPv6 address.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_json') && !JS_WEBSITE.isMatch(sValue, 'json'))
			{
				sError = JS_WEBSITE.t('Invalid JSON value.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_link') && !JS_WEBSITE.isMatch(sValue, 'link'))
			{
				sError = JS_WEBSITE.t('Invalid link.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_margin') && !JS_WEBSITE.isMatch(sValue, 'size'))
			{
				sError = JS_WEBSITE.t('Invalid size.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_numeric') && !JS_WEBSITE.isMatch(sValue, 'float'))
			{
				sError = JS_WEBSITE.t('Invalid number.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_padding') && !JS_WEBSITE.isMatch(sValue, 'size'))
			{
				sError = JS_WEBSITE.t('Invalid size.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_password') && !JS_WEBSITE.isMatch(sValue, 'password'))
			{
				sError = JS_WEBSITE.t('Invalid password.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_percentage') && !JS_WEBSITE.isMatch(sValue, 'percentage'))
			{
				sError = JS_WEBSITE.t('Invalid percentage.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_period') && !JS_WEBSITE.isMatch(sValue, 'date'))
			{
				sError = JS_WEBSITE.t('Invalid date.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_phone') && !JS_WEBSITE.isMatch(sValue, 'phone'))
			{
				sError = JS_WEBSITE.t('Invalid phone number.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_pixel') && !JS_WEBSITE.isMatch(sValue, 'pixel'))
			{
				sError = JS_WEBSITE.t('Invalid size.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_position') && !JS_WEBSITE.isMatch(sValue, 'size'))
			{
				sError = JS_WEBSITE.t('Invalid size.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_postalcode') && !JS_WEBSITE.isMatch(sValue, 'postalcode'))
			{
				sError = JS_WEBSITE.t('Invalid postalcode.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_ranges') && !JS_WEBSITE.isMatch(sValue, 'float'))
			{
				sError = JS_WEBSITE.t('Invalid number.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_ratio') && !JS_WEBSITE.isMatch(sValue, 'ratio'))
			{
				sError = JS_WEBSITE.t('Invalid number.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_serial') && !JS_WEBSITE.isMatch(sValue, 'serial'))
			{
				sError = JS_WEBSITE.t('Invalid serial code.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_size') && !JS_WEBSITE.isMatch(sValue, 'size'))
			{
				sError = JS_WEBSITE.t('Invalid size.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_slider') && !JS_WEBSITE.isMatch(sValue, 'float'))
			{
				sError = JS_WEBSITE.t('Invalid number.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_slug') && !JS_WEBSITE.isMatch(sValue, 'slug'))
			{
				sError = JS_WEBSITE.t('Invalid slug.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_time') && !JS_WEBSITE.isMatch(sValue, 'time'))
			{
				sError = JS_WEBSITE.t('Invalid time.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_timestamp') && !JS_WEBSITE.isMatch(sValue, 'date') && !JS_WEBSITE.isMatch(sValue, 'time'))
			{
				sError = JS_WEBSITE.t('Invalid timestamp.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_unit') && !JS_WEBSITE.isMatch(sValue, 'float'))
			{
				sError = JS_WEBSITE.t('Invalid number.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_units') && !JS_WEBSITE.isMatch(sValue, 'float'))
			{
				sError = JS_WEBSITE.t('Invalid number.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_url') && !JS_WEBSITE.isMatch(sValue, 'url'))
			{
				sError = JS_WEBSITE.t('Invalid url.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_vat') && !JS_WEBSITE.isMatch(sValue, 'float'))
			{
				sError = JS_WEBSITE.t('Invalid number.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_video') && !JS_WEBSITE.isMatch(sValue, 'video'))
			{
				sError = JS_WEBSITE.t('Invalid video url.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_type) && (oValidation.input_type === 'textfield_youtube') && !JS_WEBSITE.isMatch(sValue, 'video'))
			{
				sError = JS_WEBSITE.t('Invalid video url.', {}, 'resourceform');
			}
			else if(!JS_WEBSITE.isEmpty(oValidation.input_validation) && JS_WEBSITE.isString(oValidation.input_validation)) // Custom validation function
			{
				let sCommand = '';

				if(oValidation.input_validation.indexOf('{value}'))
				{
					sCommand = '' + oValidation.input_validation.split('{value}').join('\'' + JS_WEBSITE.escapeJavascript(sValue) + '\'');
				}
				else
				{
					sCommand = '' + oValidation.input_validation + '(\'' + JS_WEBSITE.escapeJavascript(sValue) + '\')';
				}

				if(sCommand)
				{
					eval('let xResult = ' + sCommand);

					if(xResult === false) // Invalid
					{
						sError = JS_WEBSITE.t('Invalid value.', {}, 'resourceform');
					}
					else if(typeof(xResult) === 'string')
					{
						sError = xResult;
					}
				}
			}

			if(!sError && !JS_WEBSITE.isEmpty(oValidation.input_format) && JS_WEBSITE.isString(oValidation.input_format))
			{
				JS_WEBSITE.debug('JS_RESOURCEFORM._validateField()', 'Executing: ' + oValidation.input_format + '(oElement)');
				eval('' + oValidation.input_format + '(oElement)');
			}
		}

		if(DEBUG_MODE > 2)
		{
			JS_WEBSITE.debug('JS_RESOURCEFORM._validateField()', [oValidation, sValue, sError]);
		}

		oElement.setCustomValidity(sError);
		oElement.reportValidity();

		return (sError ? false : true);
	}

	static _validateFile(sFileName, iFileSize, oValidation, oField)
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM._validateFile()');

		if(!sFileName)
		{
			JS_WEBSITE.debug('JS_RESOURCEFORM._validateFile()', 'Filename has no filename: ' + sFileName);
			return false;
		}

		if(iFileSize !== undefined)
		{
			if(iFileSize > this.POST_FILE_SIZE_MAX)
			{
				JS_WEBSITE.debug('JS_RESOURCEFORM._validateFile()', 'File is too big: ' + JS_WEBSITE.byteToMB(iFileSize) + ' MB');

				if(oField)
				{
					this.setInputError(oField, JS_WEBSITE.t('File "{0}" is too big ({1} MB).', [sFileName, JS_WEBSITE.byteToMB(iFileSize)], 'resourceform'));
				}
			}
			else if(oValidation.max_size !== undefined)
			{
				if(iFileSize > oValidation.max_size)
				{
					if(oField)
					{
						this.setInputError(oField, JS_WEBSITE.t('File "{0}" is too big ({0} MB).', [sFileName, JS_WEBSITE.byteToMB(iFileSize)], 'resourceform'));
					}

					return false;
				}
			}

			if(oValidation.min_size !== undefined)
			{
				if(iFileSize < oValidation.min_size)
				{
					if(oField)
					{
						this.setInputError(oField, JS_WEBSITE.t('File "{0}" is too small ({0} MB).', [sFileName, JS_WEBSITE.byteToMB(iFileSize)], 'resourceform'));
					}

					return false;
				}
			}
		}

		if(oValidation.extensions && oValidation.extensions.length)
		{
			let aFile = sFileName.split('.');
			let sExtension = ((aFile.length > 1) ? aFile[aFile.length - 1] : '');

			if(sExtension)
			{
				if(oValidation.extensions.indexOf(sExtension) < 0)
				{
					if(oField)
					{
						this.setInputError(oField, JS_WEBSITE.t('Invalid file type ".{0}".', [sExtension.toUpperCase()], 'resourceform'));
					}

					return false;
				}
			}
			else
			{
				if(oField)
				{
					this.setInputError(oField, JS_WEBSITE.t('Invalid file type.', false, 'resourceform'));
				}

				return false;
			}
		}

		return true;
	}

	static _validateForm(oForm)
	{
		JS_WEBSITE.debug('JS_RESOURCEFORM._validateForm()');

		let bFormValid = true;
		JS_RESOURCEFORM.setFocus(false);

		jQuery(oForm).find('.input input, .input select, .input textarea').each(function(index) { if(!JS_RESOURCEFORM._validateField(this)) { bFormValid = false; return false; } });

		if(bFormValid)
		{
			// jQuery(oForm).find('.input input[type="file"]').each(function(index) { if(!JS_RESOURCEFORM._validateFile(this)) { bFormValid = false; } });
		}

		if(bFormValid && jQuery(oForm).hasClass('autoupload-is-uploading'))
		{
			bFormValid = false;
			alert(JS_WEBSITE.t('You cannot submit this form until all files are uploaded.', false, 'resourceform'));
		}

		return bFormValid;
	}
}
