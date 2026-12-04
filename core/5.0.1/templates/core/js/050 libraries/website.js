class JS_WEBSITE
{
	static DEBUG_MESSAGE_COUNT = 0;
	static DEBUG_FUNCTION = null;
	static TRANSLATIONS = {};
	static bInitOnce = null;

	// Add translations that can be used with t()
	static addTranslations(sLibrary, aTranslations)
	{
		this.debug('JS_WEBSITE.addTranslations()', 'Library "' + sLibrary + '" was added to translations.');

		if(this.TRANSLATIONS[sLibrary] === undefined)
		{
			this.TRANSLATIONS[sLibrary] = {};
		}

		for(let k in aTranslations)
		{
			this.TRANSLATIONS[sLibrary][k] = aTranslations[k];
		}
	}

	static back(iSteps)
	{
		if(isNaN(iSteps))
		{
			iSteps = 1;
		}

		if(iSteps > 0)
		{
			window.history.go(-iSteps);
		}
		else if(iSteps < 0)
		{
			window.history.go(iSteps);
		}
	}

	// Covert bytes to MBs
	static byteToMB(iValue, iDecimals = 2)
	{
		return this.floatToString(iValue / 1048576, iDecimals, '.', '');
	}

	// Clone an object
	static clone(oObject)
	{
		return Object.assign({}, oObject);
	}

	// Hide all panels - body[class="panel-???-toggled"]
	static closePanels()
	{
		this.togglePanel(false);
	}

	// Parse CSV string to 1D array
	static csvstringToArray(sCsvData)
	{
		if(sCsvData)
		{
			sCsvData = sCsvData.replace(/\\r\\n|\\r|\\n|;|\|/g, ',');
			let aCsvData = sCsvData.split(',');

			for(var i = 0; i < aCsvData.length; i++)
			{
				aCsvData[i] = aCsvData[i].trim();
			}

			return aCsvData;
		}

		return [];
	}

	// Parse CSV string to 2D array
	static csvToArray(sCsvData, iColumnCount = 0)
	{
		if(sCsvData)
		{
			sCsvData = sCsvData.replace(/\\r\\n|\\r|\\n/g, '\\n');
			let aData = sCsvData.split('\\n');
			
			let aCsvData = [];

			for(var i = 0; i < aData.length; i++)
			{
				let sLine = aData[i].trim();

				if(sLine.length)
				{
					sLine = sLine.replace(/;|\|/g, ',');
					let aCsvLine = sLine.split(',');

					for(var j = aCsvLine.length; j < iColumnCount; j++)
					{
						aCsvLine[j] = '';
					}

					aCsvData[aCsvData.length] = aCsvLine;
				}
			}

			return aCsvData;
		}

		return [];
	}


	// Add a debug message to debug-log
	static debug(sFunction, xData, sType = 'DEBUG')
	{
		if(xData === undefined)
		{
			xData = sFunction;
			sFunction = '';
		}

		if(document.getElementById('layout-debug'))
		{
			if(this.isObject(xData, true))
			{
				xData = this.toTable(xData);
			}

			var sHtml = '';

			sHtml += '<tr bgcolor="' + ((this.DEBUG_MESSAGE_COUNT % 2) ? '#F0F0F0' : '#E0E0E0') + '">';
			sHtml += '<td align="left" valign="top">' + sType + '</td>';
			sHtml += '<td align="left" valign="top">' + this.toString(xData) + '</td>';
			sHtml += '<td align="left" valign="top">' + (sFunction ? sFunction : '&nbsp;') + '</td>';
			sHtml += '</tr>';

			jQuery('#layout-debug .dev-messages > table').append(sHtml);

			this.DEBUG_MESSAGE_COUNT++;
		}
		else if(DEBUG_MODE > 0)
		{
			if(sFunction && (this.DEBUG_FUNCTION != sFunction))
			{
				console.log('');
				console.log('----- ' + sFunction + ' -----');
			}

			if(xData !== '')
			{
				console.log(xData);
			}
		}

		this.DEBUG_FUNCTION = sFunction;
	}

	// Match end of string
	static endsWith(sString, sCompare)
	{
		return (sString.substr(0 - sCompare.length) === sCompare);
	}

	// Add an error message to debug-log
	static error(sFunction, xData)
	{
		this.debug(sFunction, xData, 'ERROR');
	}

	// Escape special HTML chars
	static escapeBR(sString, iSpacing = 0)
	{
		if(sString === null)
		{
			return '';
		}
		else if(sString === undefined)
		{
			return '';
		}
		else if(this.isArray(sString))
		{
			sString = sString.join('\n').trim();
		}
		else if(this.isObject(sString, true))
		{
			sString = JSON.stringify(sString);
		}
		else if(this.isNumeric(sString))
		{
			sString = sString.toString();
		}

		if(sString.indexOf('<br>') >= 0 || sString.indexOf('<br/>') >= 0 || sString.indexOf('<br />') >= 0)
		{
			return sString;
		}

		if(this.isString(sString))
		{
			// Normalize linebreaks
			sString = this.replaceAll('&NewLine;', '\n', sString);
			sString = this.replaceAll('&#11;', '\n', sString);
			sString = this.replaceAll('&#13;', '\n', sString);
			sString = this.replaceAll('\r\n', '\n', sString);
			sString = this.replaceAll('\r', '\n', sString);
			sString = this.replaceAll('\n', '<br>', sString);

			// Protect tables and common block elements from linebreaks
			let aTags = ['</table>', '<thead', '</thead>', '<tbody', '</tbody>', '<tfoot', '</tfoot>', '<tr', '</tr>', '<td', '</td>'];

			for(sTag of aTags)
			{
				sString = this.replaceAll('<br>' + sTag, sTag, sString);
			}

			if(iSpacing && is_numeric(iSpacing))
			{
				for(i = 10; i > 1; i--)
				{
					let sSearch = this.repeat('<br>', i);
					let sReplace = this.repeat('&nbsp;<br>', $i - 2) + '&nbsp;';

					sString = this.replaceAll(sSearch, '<div style="line-height: ' + $iSpacing + 'px">' + sReplace + '</div>', $sString);
				}
			}
			else
			{
				sString = this.replaceAll('</table><br>', '</table>', sString);
			}

			return sString;
		}

		return '';
	}

	// Escape special HTML chars
	static escapeHtml(sString)
	{
		if(sString === null)
		{
			return '';
		}
		else if(sString === undefined)
		{
			return '';
		}
		else if(this.isObject(sString, true))
		{
			sString = JSON.stringify(sString);
		}
		else if(this.isNumeric(sString))
		{
			sString = sString.toString();
		}

		if(this.isString(sString))
		{
			sString = this.replaceAll('&', '&amp;', sString);
			sString = this.replaceAll('<', '&lt;', sString);
			sString = this.replaceAll('>', '&gt;', sString);
			sString = this.replaceAll('"', '&quot;', sString);

			return sString;
		}

		return '';
	}

	// Escape special HTML chars
	static escapeHtmlBR(sString)
	{
		if(this.isString(sString))
		{
			// Normalize linebreaks
			sString = this.replaceAll('&NewLine;', '\n', sString);
			sString = this.replaceAll('&#11;', '\n', sString);
			sString = this.replaceAll('&#13;', '\n', sString);
			sString = this.replaceAll('\r\n', '\n', sString);
			sString = this.replaceAll('\r', '\n', sString);

			sString = this.replaceAll('&', '&amp;', sString);
			sString = this.replaceAll('<', '&lt;', sString);
			sString = this.replaceAll('>', '&gt;', sString);
			sString = this.replaceAll('"', '&quot;', sString);

			sString = this.replaceAll('\n', '<br>', sString);
		}

		return sString;
	}

	// Escape special HTML chars
	static escapeHtmlNL(sString)
	{
		if(this.isString(sString))
		{
			sString = this.replaceAll('&NewLine;', '\n', sString);
			sString = this.replaceAll('&', '&amp;', sString);
			sString = this.replaceAll('<', '&gt;', sString);
			sString = this.replaceAll('>', '&lt;', sString);
			sString = this.replaceAll('"', '&quot;', sString);

			sString = this.replaceAll('\r\n', '\n', sString);
			sString = this.replaceAll('\r', '\n', sString);
			sString = this.replaceAll('\n', '&NewLine;', sString);
		}

		return sString;
	}

	static escapeJavascript(sString)
	{
		if(this.isString(sString))
		{
			sString = this.replaceAll('\r\n', '\n', sString);
			sString = this.replaceAll('\r', '\n', sString);
			sString = this.replaceAll('\n', '\\n', sString);

			sString = this.replaceAll('\'', '\\\'', sString);
		}

		return sString;
	}

	// Escape special URL chars
	static escapeUrl(sString)
	{
		if(this.isString(sString))
		{
			sString = encodeURIComponent(sString);
		}

		return sString;
	}

	static execute(sCode)
	{
		if(sCode && sCode.length)
		{
			if(this.isString(sCode))
			{
				try
				{
					if(DEBUG_MODE >= 2)
					{
						this.debug('JS_WEBSITE.execute()', 'Executing code:\n' + sCode);
					}

					eval(sCode);
				}
				catch(e)
				{
					this.error('JS_WEBSITE.execute()', 'Error while executing code:\n' + sCode);
					this.error('JS_WEBSITE.execute()', e);
				}
			}
			else if(this.isArray(sCode))
			{
				for(let s of sCode)
				{
					this.execute(s);
				}
			}
		}
	}

	// Format float
	static floatToString(fFloat, iDecimals, sDecimalSign, sThousandSign)
	{
		let fNumber = this.toFloat(fFloat);

		if(sDecimalSign === undefined)
		{
			sDecimalSign = ',';
		}

		if(isNaN(iDecimals) || (iDecimals <= 0))
		{
			iDecimals = 0;
			fNumber = Math.round(fNumber);
		}
		else
		{
			if(iDecimals > 6)
			{
				iDecimals = 6;
			}

			// Set precision
			fNumber = fNumber.toFixed(iDecimals);
		}

		let aNumber = fNumber.toString().split('.');
		let sNumber = '' + aNumber[0];

		if(sThousandSign && (fNumber >= 1000))
		{
			sNumber = this.splitByLength(sNumber, 3, 'R').join(sThousandSign);
		}

		if(iDecimals > 0)
		{
			sNumber += sDecimalSign + aNumber[1];
		}

		return sNumber;
	}

	// Fetch a local cookie
	static getCookie(sName)
	{
		var sMatch = encodeURIComponent(sName) + '=';
		var aCookies = document.cookie.split(';');

		for(var i = 0; i < aCookies.length; i++)
		{
			var sCookie = aCookies[i];

			while(sCookie.charAt(0) === ' ')
			{
				sCookie = sCookie.substring(1, sCookie.length);
			}

			if(sCookie.indexOf(sMatch) === 0)
			{
				return decodeURIComponent(sCookie.substring(sMatch.length, sCookie.length));
			}
		}

		return null;
	}

	// Fetch all form data as oFormData
	static getFormData(oForm, bProcessData)
	{
		this.debug('JS_WEBSITE.getFormData()', 'Collecting form data:');
		let oFormData = {};

		if(oForm = jQuery(oForm).closest('form').get(0))
		{
			var aElements = jQuery(oForm).find('input[type="checkbox"]:checked, input[type="color"], input[type="date"], input[type="email"], input[type="file"], input[type="hidden"], input[type="month"], input[type="number"], input[type="password"], input[type="radio"]:checked, input[type="range"], input[type="tel"], input[type="text"], input[type="time"], input[type="url"], input[type="week"], select, textarea').get();

			for(let oElement of aElements)
			{
				let sName = jQuery(oElement).attr('name');
				let sValue = jQuery(oElement).val();
				this.debug('JS_WEBSITE.getFormData()', sName + ' = ' + sValue);

				if(sName)
				{
					if(sName.match(/\[\]$/)) // name[]=
					{
						var k = sName.replace(/\[\]/, '');

						if(!oFormData[k])
						{
							oFormData[k] = [];
						}

						oFormData[k].push(sValue);
					}
					else if(sName.match(/\[([a-zA-Z0-9]+)\]$/)) // name[index]=
					{
						var aMatches = sName.replaceAll(']', '').split('[');
						var oCurrent = oFormData;
						var k = sName;

						for(var i = 0; i < aMatches.length - 1; i++)
						{
							k = aMatches[i];
							
							if(!oCurrent[k])
							{
								oCurrent[k] = {};
							}

							oCurrent = oCurrent[k];
						}
						
						k = aMatches[aMatches.length - 1];
						oCurrent[k] = sValue;
					}
					else // name=
					{
						oFormData[sName] = sValue;
					}
				}
			}

			if(bProcessData)
			{
				oFormData._dialog = (oFormData._dialog || jQuery(oForm).closest('.web-dialog, .web-tooltip').attr('id'));
				oFormData._form = (oFormData._form || oForm.name);
				oFormData._id = (oFormData._id || jQuery(oForm).attr('id'));
				oFormData._language = (oFormData._language || jQuery(oForm).attr('lang'));
				oFormData._method = (oFormData._method || jQuery(oForm).attr('method'));
				oFormData._multistep = (oFormData._multistep || null);
				oFormData._redirect = (oFormData._redirect || null);
				oFormData._tab = (oFormData._tab || null);
				oFormData._url = window.location.href;

				oFormData._data = jQuery(oForm).attr('data');
			}

			this.debug('JS_WEBSITE.getFormData()', oFormData);
		}
		else
		{
			this.debug('JS_WEBSITE.getFormData()', 'Form not found.');
		}

		return oFormData;
	}

	static getInputData(oElement)
	{
		let oInputData = {};
		let oScope = jQuery(oElement);
		
		if(oScope.length === 0)
		{
			console.warn('JS_WEBSITE.getInputData(): Unknown element.');
			return oInputData;
		}
		
		// Get all input, select, and textarea elements within the scope
		let aInputElements = oScope.find('input, select, textarea');
		
		aInputElements.each(function() {
			let oElement = jQuery(this);
			let sName = oElement.attr('name');
			let sType = oElement.attr('type');
			
			if(!sName) return; // Skip elements without name
			
			// Skip certain input types that shouldn't be included
			if(sType === 'submit' || sType === 'button' || sType === 'reset' || sType === 'file') return;
			
			let sValue = '';
			
			// Handle different input types
			if(sType === 'checkbox' || sType === 'radio') {
				if(!oElement.is(':checked')) return; // Skip unchecked checkboxes/radios
				sValue = oElement.val();
			} else if(oElement.is('select[multiple]')) {
				sValue = oElement.val(); // Already returns array for multiple select
				if(!sValue) sValue = []; // Ensure array even if no selection
			} else {
				sValue = oElement.val();
			}
			
			// Parse field name for array notation like "configuration[key]" or "filters[status][min]"
			if(sName.includes('[')) {
				JS_WEBSITE._setNestedValue(oInputData, sName, sValue);
			} else {
				// Simple field name
				if(oInputData[sName] !== undefined) {
					// Field already exists, convert to array if not already
					if(!Array.isArray(oInputData[sName])) {
						oInputData[sName] = [oInputData[sName]];
					}
					oInputData[sName].push(sValue);
				} else {
					oInputData[sName] = sValue;
				}
			}
		});

		return oInputData;
	}

	// Get object keys
	static getKeys(oObject, bSort = true)
	{
		let aKeys = [];

		if(this.isObject(oObject))
		{
			let aKeys = Object.keys(oObject);
		}
		else if(this.isArray(oObject))
		{
			for(let i in oObject)
			{
				aKeys.push(i);
			}
		}

		if(aKeys.length && bSort)
		{
			aKeys.sort();
		}

		return aKeys;
	}

	// Get array indexes
	static getIndexes(aArray, bSort = true)
	{
		let aIndexes = [];

		if(this.isObject(aArray))
		{
			let aKeys = Object.keys(aArray);

			for(let v of aKeys)
			{
				if(this.isNumeric(v))
				{
					aIndexes.push(parseInt(v));
				}
			}
		}
		else if(this.isArray(aArray))
		{
			for(let i in aArray)
			{
				aIndexes.push(i);
			}
		}

		if(aIndexes.length && bSort)
		{
			aIndexes.sort(function(a, b){return a - b});
		}

		return aIndexes;
	}

	// MonthName by Date or Month
	static getMonthName(oDate, bShort = false)
	{
		let iMonth = 0;
		let sName = '';

		if(this.isObject(oDate))
		{
			if(oDate instanceof Date)
			{
				iMonth = oDate.getMonth() + 1;
			}
		}
		else if(oDate.toString().match(/^([0-9]{1,2})$/))
		{
			iMonth = parseInt(oDate);
		}
		else if(oDate = this.toDate(oDate))
		{
			iMonth = oDate.getMonth() + 1;
		}

		if(iMonth)
		{
			if(iMonth == 1)
			{
				sName = this.t(bShort ? 'Jan' : 'Januari', [], 'date');
			}
			else if(iMonth == 2)
			{
				sName = this.t(bShort ? 'Feb' : 'February', [], 'date');
			}
			else if(iMonth == 3)
			{
				sName = this.t(bShort ? 'Mar' : 'March', [], 'date');
			}
			else if(iMonth == 4)
			{
				sName = this.t(bShort ? 'Apr' : 'April', [], 'date');
			}
			else if(iMonth == 5)
			{
				sName = this.t(bShort ? 'May' : 'May', [], 'date');
			}
			else if(iMonth == 6)
			{
				sName = this.t(bShort ? 'Jun' : 'June', [], 'date');
			}
			else if(iMonth == 7)
			{
				sName = this.t(bShort ? 'Jul' : 'July', [], 'date');
			}
			else if(iMonth == 8)
			{
				sName = this.t(bShort ? 'Aug' : 'August', [], 'date');
			}
			else if(iMonth == 9)
			{
				sName = this.t(bShort ? 'Sep' : 'September', [], 'date');
			}
			else if(iMonth == 10)
			{
				sName = this.t(bShort ? 'Oct' : 'October', [], 'date');
			}
			else if(iMonth == 11)
			{
				sName = this.t(bShort ? 'Nov' : 'November', [], 'date');
			}
			else
			{
				sName = this.t(bShort ? 'Dec' : 'December', [], 'date');
			}
		}

		return sName;
	}

	// Create a random code with N digits.
	static getRandomCode(iLength = 8, bUserFriendly = false)
	{
		if(bUserFriendly)
		{
			/*
				Some fonts use (almost) the same symbols for 'i', 'l' and 'one', same goes for 'o' and 'zero' and 'b', 'B' and '8'.
				That's why we removed these characters from the characterlist (UPPERCASE + lowercase).
			*/
			var aCharacters = new Array('a', 'c', 'd', 'c', 'd', 'e', 'f', 'g', 'h', 'j', 'k', 'm', 'n', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', 'A', 'C', 'D', 'E', 'F', 'G', 'H', 'J', 'K', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '2', '3', '4', '5', '6', '7', '9');
		}
		else
		{
			var aCharacters = new Array('a', 'b', 'c', 'd', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
		}

		var sCode = '';

		for(var i = 0; i < iLength; i++)
		{
			sCode += aCharacters[Math.round(Math.random() * (aCharacters.length - 1))];
		}

		return sCode;
	}

	// Create a random ID for a HTML tag.
	static getRandomId(sPrefix = '', iLength = 16)
	{
		sPrefix = (sPrefix && this.isString(sPrefix) ? sPrefix : '');
		iLength = (iLength && this.isNumber(iLength) ? iLength : 16);

		var sRandomId = sPrefix + this.getRandomCode(iLength);

		while(document.getElementById(sRandomId))
		{
			sRandomId = sPrefix + this.getRandomCode(iLength);
		}

		return sRandomId;
	}

	// Create a random number, including iMin and iMax.
	static getRandomInt(iMin, iMax)
	{
		return Math.floor(Math.random() * (iMax - iMin + 1)) + iMin;
	}

	// Create a random code with N digits.
	static getRandomPassword(iLength)
	{
		iLength = (iLength && this.isNumber(iLength) ? iLength : 16);

		var aCharacters = new Array('a', 'c', 'd', 'c', 'd', 'e', 'f', 'g', 'h', 'j', 'k', 'm', 'n', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', 'A', 'C', 'D', 'E', 'F', 'G', 'H', 'J', 'K', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '2', '3', '4', '5', '6', '7', '9', '~', '!', '@', '#', '$', '%', '^', '&', '*', '(', ')', '{', '}', '[', ']', ':', ';', '<', '>', '?', '/', '\\', '|', ',', '.');
		var sResult = '';

		for(var i = 0; i < iLength; i++)
		{
			var iRandom = this.getRandomInt(0, aCharacters.length - 1);
			sResult += aCharacters[iRandom];
		}

		return sResult;
	}

	// Find regex
	static getRegex(sType, bObject = true)
	{
		sType = sType.toString().toLowerCase();

		if(SYNTAX_REGEX && SYNTAX_REGEX[sType])
		{
			if(bObject)
			{
				return new RegExp(SYNTAX_REGEX[sType]);
			}

			return SYNTAX_REGEX[sType];
		}

		return null;
	}

	// Fetch current time in format HH:II:SS
	static getTime()
	{
		let oDate = new Date();
		let sHours = (oDate.getHours() < 10 ? '0' : '') + oDate.getHours();
		let sMinutes = (oDate.getMinutes() < 10 ? '0' : '') + oDate.getMinutes();
		let sSeconds = (oDate.getSeconds() < 10 ? '0' : '') + oDate.getSeconds();

		return sHours + ':' + sMinutes + ':' + sSeconds;
	}

	// Fetch a value from the url query string.
	static getUrlParam(xKey, bParseInt = false)
	{
		let oParams = this.getUrlParams(null, true);
		let aKeys = [];

		if(this.isArray(xKey))
		{
			aKeys = xKey;
		}
		else
		{
			aKeys = xKey.split('.');
		}

		for(let i = 0; i < aKeys.length; i++)
		{
			let k = aKeys[i];

			if(this.isObject(oParams, true) && (oParams[k] !== undefined))
			{
				oParams = oParams[k];
			}
			else
			{
				oParams = null;
				break;
			}
		}

		if(bParseInt)
		{
			return this.toInt(oParams);
		}

		return oParams;
	}

	// Fetch all values from the url query string as an object
	static getUrlParams(sUrl, bObject = true)
	{
		var sParams = (sUrl ? sUrl.split('?')[1] : window.location.search.slice(1));

		if(sParams)
		{
			sParams = sParams.split('#')[0];

			if(bObject)
			{
				var oParams = {};
				var aParams = sParams.split('&');

				for(var i = 0; i < aParams.length; i++)
				{
					var a = aParams[i].split('=');

					var sParamName = decodeURIComponent((a[0]).toString().toLowerCase());
					var xParamValue = ((a.length > 1) ? this.parseVar(decodeURIComponent(a[1])) : '');

					if(sParamName.match(/\[\]$/)) // key[]=
					{
						var k = sParamName.replace(/\[\]/, '');

						if(!oParams[k])
						{
							oParams[k] = [];
						}

						oParams[k].push(xParamValue);
					}
					else if(sParamName.match(/\[([a-zA-Z0-9]+)\]$/)) // key[index]=
					{
						var k = sParamName.replace(/\[([a-zA-Z0-9]+)?\]/, '');

						if(!oParams[k])
						{
							oParams[k] = {};
						}

						var index = /\[([a-zA-Z0-9]+)\]/.exec(sParamName)[1];
						oParams[k][index] = xParamValue;
					}
					else // key=
					{
						oParams[sParamName] = xParamValue;
					}
				}

				return oParams;
			}
		}
		else if(bObject)
		{
			return {};
		}

		return sParams;
	};

	// WeekdayName by Date or Weekday
	static getWeekdayName(oDate, bShort = false)
	{
		let iWeekday = 0;
		let sName = '';

		if(this.isObject(oDate))
		{
			if(oDate instanceof Date)
			{
				iWeekday = oDate.getDay();
			}
		}
		else if(oDate.toString().match(/[0-7]{1}/))
		{
			iWeekday = parseInt(oDate);
		}
		else if(oDate = this.toDate(oDate))
		{
			iWeekday = oDate.getDay();
		}

		if(!isNaN(iWeekday))
		{
			if(iWeekday == 1)
			{
				sName = this.t(bShort ? 'Mon' : 'Monday', [], 'date');
			}
			else if(iWeekday == 2)
			{
				sName = this.t(bShort ? 'Tue' : 'Tuesday', [], 'date');
			}
			else if(iWeekday == 3)
			{
				sName = this.t(bShort ? 'Wed' : 'Wednesday', [], 'date');
			}
			else if(iWeekday == 4)
			{
				sName = this.t(bShort ? 'Thu' : 'Thursday', [], 'date');
			}
			else if(iWeekday == 5)
			{
				sName = this.t(bShort ? 'Fri' : 'Friday', [], 'date');
			}
			else if(iWeekday == 6)
			{
				sName = this.t(bShort ? 'Sat' : 'Saturday', [], 'date');
			}
			else
			{
				sName = this.t(bShort ? 'Sun' : 'Sunday', [], 'date');
			}
		}

		return sName;
	}

	// Get Weeknumber by Date
	static getWeekNumber(oDate)
	{
		if(!(this.isObject(oDate) && (oDate instanceof Date)))
		{
			oDate = this.toDate(oDate);
		}

		oDate.setHours(0);
		oDate.setMinutes(0);
		oDate.setSeconds(0);
		oDate.setMilliseconds(0);

		// Set the first day of the week to Monday and adjust the date
		oDate.setDate(oDate.getDate() + 3 - (oDate.getDay() + 6) % 7);

		// Calculate the first Thursday of the year
		let oFirstThursday = new Date(oDate.getFullYear(), 0, 4);

		// Get the difference in days between the date and the first Thursday of the year
		return (1 + Math.round(((oDate.getTime() - oFirstThursday.getTime()) / 86400000 - 3 + (oFirstThursday.getDay() + 6) % 7) / 7));
	}

	static h(sString, aParams = [], sLibrary = 'default')
	{
		let s = this.t(sString, aParams, sLibrary);

		if(!this.isHtml(s))
		{
			s = this.escapeHtml(s);
		}

		return s;
	}

	static inArray(xSearch, xHaystack, bStrict = false, bCaseSensitive = undefined)
	{
		if(this.isObject(xSearch, true))
		{
			if(this.isObject(xHaystack, true))
			{
				return false;
			}
			else
			{
				let a = xSearch;
				xSearch = xHaystack;
				xHaystack = a;
			}
		}
		else if(!this.isObject(xHaystack, true))
		{
			return false;
		}

		xSearch = (bStrict ? xSearch : this.parseVar(xSearch));

		if(!this.isString(xSearch))
		{
			bCaseSensitive = true;
		}
		else if(bCaseSensitive === undefined)
		{
			bCaseSensitive = bStrict;
		}

		if(!bCaseSensitive)
		{
			xSearch = xSearch.toLowerCase();
		}

		// Rebuild array
		let aHaystack = [];

		for(let k in xHaystack)
		{
			let v = xHaystack[k];

			if(!bStrict) // Detect variable types
			{
				v = this.parseVar(v);
			}

			if(!bCaseSensitive && this.isString(v))
			{
				v = v.toLowerCase();
			}

			aHaystack.push(v);
		}

		// Match array
		return (aHaystack.indexOf(xSearch) >= 0);
	}

	static init(aParams = [], iDelay)
	{
		if(iDelay && !isNaN(iDelay))
		{
			setTimeout(JS_WEBSITE.init, iDelay, aParams);
		}
		else
		{
			this.debug('JS_WEBSITE.init()', '');
			this._init(aParams, iDelay);
		}
	}

	static _init(aParams = [], iDelay)
	{
		if(iDelay && !isNaN(iDelay))
		{
			setTimeout(JS_WEBSITE._init, iDelay, aParams);
		}
		else
		{
			this.debug('JS_WEBSITE._init()', '');
			
			if(!this.bInitOnce)
			{
				JS_SCROLL.init();
			}

			JS_RESOURCEFORM.init();
			JS_RESOURCELIST.init();
			JS_TABS.init();
			JS_SLIDER.init();
			JS_OWLSLIDER.init();


			JS_DIALOG.init();
			JS_TOOLTIP.init();

			this.setAutoWidth();
			this.setAutoHeight(true);

			if(!this.bInitOnce)
			{
				this.initLiveSearch();
			}

			this.bInitOnce = true;
		}
	}

	static initLiveSearch()
	{
		// Set focus to livesearch
		jQuery('.web-livesearch input.focus').first().focus();
	}

	static isArray(xValue)
	{
		return (xValue instanceof Array);
		// return Array.isArray(xValue);
	}

	static isBackend(sUrl = window.location.href)
	{
		if(sUrl.indexOf(ROOT_URL + '/admin') >= 0)
		{
			return true;
		}
		else if(sUrl.indexOf('?core[view]=admin-') >= 0)
		{
			return true;
		}
		else if(sUrl.indexOf('&core[view]=admin-') >= 0)
		{
			return true;
		}

		return false;
	}

	static isBool(xValue)
	{
		return (typeof(xValue) === 'boolean');
	}

	static isBoolean(xValue)
	{
		return this.isBool(xValue);
	}

	static isCode(xValue)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}

		return (xValue.match(this.getRegex('code')) ? true : false);
	}

	static isColor(xValue)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}

		return (xValue.match(this.getRegex('color')) ? true : false);
	}

	static isCountryCode(xValue)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}
		else if(xValue.length > 2)
		{
			return false;
		}

		xValue = xValue.toUpperCase();

		var aCountryCodes = ['AD', 'AE', 'AF', 'AG', 'AI', 'AL', 'AM', 'AO', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AW', 'AX', 'AZ', 'BA', 'BB', 'BD', 'BE', 'BF', 'BG', 'BH', 'BI', 'BJ', 'BL', 'BM', 'BN', 'BO', 'BQ', 'BR', 'BS', 'BT', 'BV', 'BW', 'BY', 'BZ', 'CA', 'CC', 'CD', 'CF', 'CG', 'CH', 'CI', 'CK', 'CL', 'CM', 'CN', 'CO', 'CR', 'CU', 'CV', 'CW', 'CX', 'CY', 'CZ', 'DE', 'DJ', 'DK', 'DM', 'DO', 'DZ', 'EC', 'EE', 'EG', 'EH', 'ER', 'ES', 'ET', 'FI', 'FJ', 'FK', 'FM', 'FO', 'FR', 'GA', 'GB', 'GD', 'GE', 'GF', 'GG', 'GH', 'GI', 'GL', 'GM', 'GN', 'GP', 'GQ', 'GR', 'GS', 'GT', 'GU', 'GW', 'GY', 'HK', 'HM', 'HN', 'HR', 'HT', 'HU', 'ID', 'IE', 'IL', 'IM', 'IN', 'IO', 'IQ', 'IR', 'IS', 'IT', 'JE', 'JM', 'JO', 'JP', 'KE', 'KG', 'KH', 'KI', 'KM', 'KN', 'KP', 'KR', 'KW', 'KY', 'KZ', 'LA', 'LB', 'LC', 'LI', 'LK', 'LR', 'LS', 'LT', 'LU', 'LV', 'LY', 'MA', 'MC', 'MD', 'ME', 'MF', 'MG', 'MH', 'MK', 'ML', 'MM', 'MN', 'MO', 'MP', 'MQ', 'MR', 'MS', 'MT', 'MU', 'MV', 'MW', 'MX', 'MY', 'MZ', 'NA', 'NC', 'NE', 'NF', 'NG', 'NI', 'NL', 'NO', 'NP', 'NR', 'NU', 'NZ', 'OM', 'PA', 'PE', 'PF', 'PG', 'PH', 'PK', 'PL', 'PM', 'PN', 'PR', 'PS', 'PT', 'PW', 'PY', 'QA', 'RE', 'RO', 'RS', 'RU', 'RW', 'SA', 'SB', 'SC', 'SD', 'SE', 'SG', 'SH', 'SI', 'SJ', 'SK', 'SL', 'SM', 'SN', 'SO', 'SR', 'SS', 'ST', 'SV', 'SX', 'SY', 'SZ', 'TC', 'TD', 'TF', 'TG', 'TH', 'TJ', 'TK', 'TL', 'TM', 'TN', 'TO', 'TR', 'TT', 'TV', 'TW', 'TZ', 'UA', 'UG', 'UM', 'US', 'UY', 'UZ', 'VA', 'VC', 'VE', 'VG', 'VI', 'VN', 'VU', 'WF', 'WS', 'YE', 'YT', 'ZA', 'ZM', 'ZW'];
		return (aCountryCodes.indexOf(xValue) >= 0);
	}

	static isDate(xValue)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}

		xValue = xValue.replace(/\//g, '-');
		xValue = xValue.replace(/\./g, '-');

		var aValue = xValue.split('-');
		var d = 0;
		var m = 0;
		var y = 0;

		var sDMY = /^([0-9]{1,2}[-][0-9]{1,2}[-][0-9]{4,4})$/;
		var sYMD = /^([0-9]{4,4}[-][0-9]{1,2}[-][0-9]{1,2})$/;

		if(xValue.match(sDMY))
		{
			d = parseInt(aValue[0]);
			m = parseInt(aValue[1]);
			y = parseInt(aValue[2]);
		}
		else if(xValue.match(sYMD))
		{
			d = parseInt(aValue[2]);
			m = parseInt(aValue[1]);
			y = parseInt(aValue[0]);
		}
		else
		{
			return false;
		}

		if((m > 12) || (m < 1))
		{
			return false;
		}
		else if(m === 2)
		{
			if((d === 29) && ((y % 4) === 0) && ((y % 400) !== 0))
			{
				return true;
			}

			return (d < 29);
		}
		else if((m === 1) || (m === 3) || (m === 5) || (m === 7) || (m === 8) || (m === 10) || (m === 12))
		{
			return (d < 32);
		}
		else if((m === 4) || (m === 6) || (m === 9) || (m === 11))
		{
			return (d < 31);
		}

		return false;
	}

	static isEight(xValue)
	{
		return ([8, '8'].indexOf(xValue) >= 0);
	}

	static isEmail(xValue)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}

		return (xValue.match(this.getRegex('email')) ? true : false);
	}

	static isEmpty(xValue)
	{
		return ((xValue === '') || (xValue === null) || (xValue === undefined) || (this.isArray(xValue) && !xValue.length));
	}

	static isFalse(xValue)
	{
		if(xValue === false)
		{
			return true;
		}

		return this.inArray(xValue, ['', '0', 'f', 'false', 'n', 'no', 'off']);
	}

	static isFive(xValue)
	{
		return ([5, '5'].indexOf(xValue) >= 0);
	}

	static isFloat(xValue)
	{
		if(!this.isEmpty(xValue))
		{
			if(this.isString(xValue) || this.isNumber(xValue))
			{
				return (xValue.toString().match(this.getRegex('float')) ? true : false);
			}
		}

		return false;
	}

	static isFour(xValue)
	{
		return ([4, '4'].indexOf(xValue) >= 0);
	}

	static isFrontend(sUrl = window.location.href)
	{
		return !this.isBackend(sUrl);
	}

	static isFunction(xValue)
	{
		return (typeof(xValue) === 'function');
	}

	static isHtml(xValue)
	{
		if(this.isString(xValue))
		{
			if(xValue.match(/^([<][a-zA-Z1-6]+[\s>])(.*)([<][\/][a-zA-Z1-6]+[>])$/))
			{
				return true;
			}
		}

		return false;
	}

	static isIndex(xKey, xArray)
	{
		return this.isKey(this.toInt(xKey), xArray);
	}

	static isInt(xValue)
	{
		if(!this.isEmpty(xValue))
		{
			if(this.isString(xValue) || this.isNumber(xValue))
			{
				return xValue.toString().match(this.getRegex('int'));
			}
		}

		return false;
	}

	static isInteger(xValue)
	{
		return this.isInt(xValue);
	}

	static isIp(xValue)
	{
		return (this.isIp4(xValue) || this.isIp6(xValue));
	}

	static isIp4(xValue)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}

		return (xValue.match(this.getRegex('ip4')) ? true : false);
	}

	static isIp6(xValue)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}

		return (xValue.match(this.getRegex('ip6')) ? true : false);
	}

	static isKey(xKey, xArray)
	{
		if(this.isObject(xArray, true))
		{
			for(let k in xArray)
			{
				if(xKey === k)
				{
					return true;
				}
			}
		}

		return false;
	}

	static isLink(xValue)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}

		return (xValue.match(this.getRegex('link')) ? true : false);
	}

	static isMatch(xValue, xRegex)
	{
		if(this.isEmpty(xValue) || (!this.isString(xValue) && !this.isNumeric(xValue)))
		{
			return false;
		}

		if(xRegex instanceof RegExp)
		{
			return (xValue.toString().match(this.getRegex(sRegex)) ? true : false);
		}
		else if(this.getRegex(xRegex))
		{
			return (xValue.toString().match(this.getRegex(xRegex)) ? true : false);
		}
		else
		{
			return (xValue.toString().match(xRegex) ? true : false);
		}
	}

	static isNine(xValue)
	{
		return ([9, '9'].indexOf(xValue) >= 0);
	}

	static isNull(xValue)
	{
		return ((xValue === null) || (xValue === undefined));
	}

	static isNumber(xValue)
	{
		return (typeof(xValue) === 'number');
	}

	static isNumeric(xValue)
	{
		return (this.isNumber(xValue) || this.isFloat(xValue));
	}

	static isPhone(xValue)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}

		return (xValue.match(this.getRegex('phone')) ? true : false);
	}

	static isPostalCode(xValue)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}

		return (xValue.match(this.getRegex('postalcode')) ? true : false);
	}

	static isObject(xValue, bArrayIsObject = false)
	{
		return (xValue !== null) && (xValue !== undefined) && (typeof(xValue) === 'object') && (bArrayIsObject || !this.isArray(xValue));
	}

	static isOne(xValue)
	{
		return ([1, '1'].indexOf(xValue) >= 0);
	}

	static isSeven(xValue)
	{
		return ([7, '7'].indexOf(xValue) >= 0);
	}

	static isSix(xValue)
	{
		return ([6, '6'].indexOf(xValue) >= 0);
	}

	static isSize(xValue)
	{
		if(this.isEmpty(xValue))
		{
			return false;
		}
		else if(this.isNumber(xValue))
		{
			return true;
		}
		else if(!this.isString(xValue))
		{
			return false;
		}

		var sCALCULATION = /^calc\(.*/;
		var sFLOAT = /^[-]?[0-9]{1,}([.][0-9]{1,})?$/;
		var sPERCENTAGE = /^[-]?[0-9]{1,}([.][0-9]{1,})?%$/;
		var sPIXEL = /^[-]?[0-9]{1,}([.][0-9]{1,})?px$/;

		if(xValue.toString().match(sFLOAT))
		{
			return true;
		}
		else if(xValue.toString().match(sPIXEL))
		{
			return true;
		}
		else if(xValue.toString().match(sPERCENTAGE))
		{
			return true;
		}
		else if(xValue.toString().match(sCALCULATION))
		{
			return true;
		}

		return false;
	}

	static isSlug(xValue)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}

		return (xValue.match(this.getRegex('slug')) ? true : false);
	}

	static isString(xValue)
	{
		return (typeof(xValue) === 'string');
	}

	static isThree(xValue)
	{
		return ([3, '3'].indexOf(xValue) >= 0);
	}

	static isTime(xValue, bSeconds)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}

		xValue = xValue.replace(/\//g, ':');
		xValue = xValue.replace(/\./g, ':');

		var aValue = xValue.split(':');
		var h = 0;
		var i = 0;
		var s = 0;

		var sHI = /^([0-9]{1,2}[:][0-9]{2,2})$/;
		var sHIS = /^([0-9]{1,2}[:][0-9]{2,2}[:][0-9]{2,2})$/;

		if(xValue.match(sHI))
		{
			h = parseInt(aValue[0]);
			i = parseInt(aValue[1]);
		}
		else if(xValue.match(sHIS))
		{
			h = parseInt(aValue[0]);
			i = parseInt(aValue[1]);
			s = parseInt(aValue[2]);
		}
		else
		{
			return false;
		}

		if((h > 23) || (h < 0))
		{
			return false;
		}
		else if((i > 59) || (i < 0))
		{
			return false;
		}
		else if((s > 59) || (s < 0))
		{
			return false;
		}

		return true;
	}

	static isTrue(xValue)
	{
		if(xValue === true)
		{
			return true;
		}

		return this.inArray(xValue, [1, 'on', 't', 'true', 'y', 'yes']);
	}

	static isTwo(xValue)
	{
		return ([2, '2'].indexOf(xValue) >= 0);
	}

	static isUrl(xValue)
	{
		if(this.isEmpty(xValue) || !this.isString(xValue))
		{
			return false;
		}

		return (xValue.match(this.getRegex('url')) ? true : false);
	}

	static isZero(xValue)
	{
		return ([0, '0'].indexOf(xValue) >= 0);
	}

	static loadData(oPostData)
	{
		this.postData('/data.json', oPostData);
		return false;
	}

	static loadYoutubeVideo(oElement, sVideoId)
	{
		let sHtml = '';

		if(sVideoId)
		{
			sHtml = '<iframe width="100%" height="100%" src="https://www.youtube-nocookie.com/embed/' + sVideoId + '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
		}

		jQuery(oElement).html(sHtml);
	}

	// Add a notice message to debug-log
	static notice(sFunction, xData)
	{
		this.debug(sFunction, xData, 'NOTICE');
	}

	// Open url in a new window
	static open(sUrl, sConfirm = false)
	{
		if(event && event.shiftKey && !event.ctrlKey)
		{
			this.redirect(sUrl, sConfirm);
		}
		else if(sConfirm)
		{
			if(confirm(sConfirm))
			{
				return window.open(sUrl, '_blank');
			}
		}
		else
		{
			return window.open(sUrl, '_blank');
		}
	}

	// Open a popup window
	static overlay(sContent, iWidth = 300, bAutoClose = false)
	{
		var sHtml = '<aside class="web-overlay overlay-black-25"' + (bAutoClose ? ' onclick="javascript: if(event.srcElement == this) { jQuery(this).remove(); }"' : '') + ' title="' +  this.t('Close Overlay') + '"><div class="overlay-content max-width-' + iWidth + '" title="">' + sContent + '</div></aside>';
		jQuery('body').append(sHtml);
	}

	static parseFloat(xValue)
	{
		return this.toFloat(xValue);
	}

	static parseInt(xValue)
	{
		return this.toInt(xValue);
	}

	// Parse strings values back to original type
	static parseVar(xValue)
	{
		if(this.isNull(xValue))
		{
			return null;
		}
		else if(this.isBool(xValue))
		{
			return xValue;
		}
		else if(this.isObject(xValue, true))
		{
			for(let k in xValue)
			{
				xValue[k] = this.parseVar(xValue[k]);
			}
		}
		else if(this.isString(xValue))
		{
			if(xValue === '')
			{
				return xValue;
			}
			else if(xValue === 'false')
			{
				return false;
			}
			else if(xValue === 'null')
			{
				return null;
			}
			else if(xValue === 'true')
			{
				return true;
			}
			else if(xValue === 'undefined')
			{
				return null;
			}
			else if(xValue.match(this.getRegex('int')))
			{
				return this.toInt(xValue);
			}
			else if(xValue.match(this.getRegex('float')))
			{
				return this.toFloat(xValue);
			}
		}

		return xValue;
	}

	// Open a popup window
	static popup(sUrl, iWidth, iHeight, sName = false, bMinify = true)
	{
		if(!sName)
		{
			sName = this.getRandomCode(32, false);
		}

		var oWindow = window.open(sUrl, sName, (bMinify ? 'directories=no,height=' + iHeight + ',location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no,width=' + iWidth : 'height=' + iHeight + ',width=' + iWidth));
		oWindow.focus();

		return oWindow;
	}

	// Post custom data to server
	static postData(sPostUrl, oPostData)
	{
		oPostData._signature_date = oPostData._signature_date || SIGNATURE_DATE;
		oPostData._signature_pass = oPostData._signature_pass || SIGNATURE_PASS;

		this.debug('JS_WEBSITE.postData()', {url: sPostUrl, data: oPostData});

		if(sPostUrl.startsWith('/'))
		{
			sPostUrl = '../' + sPostUrl.substr(1);
		}

		jQuery.ajax({
			type: 'POST',
			url: sPostUrl,
			dataType: 'json',
			data: oPostData,

			success: function(oResponse)
			{
				JS_WEBSITE._postData(oResponse);
			},
			error: function()
			{
				JS_WEBSITE.debug('JS_WEBSITE.postData()', 'Error while posting data using AJAX.');
			}
		});

		return false;
	}

	static _postData = function(oResponse)
	{
		this.debug('JS_WEBSITE._postData()', {response: oResponse});

		var sAlerts = '';
		var sStyles = '';

		if(oResponse.status && oResponse.status.error)
		{
			this.debug('JS_WEBSITE._postData()', oResponse.status);
		}
		else if(oResponse.data)
		{
			this.debug('JS_WEBSITE._postData()', 'Processing JSON Response');

			if(oResponse.data.logs)
			{
				for(var k in oResponse.data.logs)
				{
					this.debug('JS_WEBSITE._postData()', oResponse.data.logs[k]);
				}
			}

			if(oResponse.data.styles)
			{
				for(var k in oResponse.data.styles)
				{
					sStyles += oResponse.data.styles[k];
				}
			}

			if(oResponse.data.javascripts)
			{
				for(var k in oResponse.data.javascripts)
				{
					this.debug('JS_WEBSITE._postData()', 'Executing: ' + oResponse.data.javascripts[k]);
					eval(oResponse.data.javascripts[k]);
				}
			}

			if(oResponse.data.alerts)
			{
				for(var k in oResponse.data.alerts)
				{
					sAlerts += (sAlerts ? '\n' : '') + oResponse.data.alerts[k];
				}
			}

			if(sStyles)
			{
				jQuery('head').append('<style type="text/css">' + sStyles + '</style>');
			}

			if(sAlerts)
			{
				alert(sAlerts);
			}
		}
	}

	// Post form data to server
	static postForm(oForm, oCustomData = {}, sUrl = '/form.json')
	{
		this.debug('JS_WEBSITE.postForm()', {'form': oForm});
		oForm = jQuery(oForm).closest('form').get(0);

		if(oForm && oForm.name)
		{
			let oPostData = this.getFormData(oForm, true);

			if(typeof(oCustomData) === 'object')
			{
				for(let k in oCustomData)
				{
					oPostData[k] = oCustomData[k];
				}
			}

			this.debug('JS_WEBSITE.postForm()', {url: sUrl, data: oPostData});
			this.postData(sUrl, oPostData);
		}
		else
		{
			this.debug('JS_WEBSITE.postForm()', 'Form not found.');
		}

		return false;
	}

	// url, [url, width, height], {url: ?, width: ?, height: ?}
	static preloadImages(...aParams)
	{
		var aImages = [];
		var iImageCount = 0;

		if(document.images)
		{
			for(let xImage of aParams)
			{
				if(this.isString(xImage))
				{
					aImages[iImageCount] = new Image();
					aImages[iImageCount].src = xImage;
				}
				else if(this.isArray(xImage))
				{
					aImages[iImageCount] = new Image(xImage[1], xImage[2]);
					aImages[iImageCount].src = xImage[0];
				}
				else if(this.isObject(xImage))
				{
					aImages[iImageCount] = new Image(xImage.width, xImage.height);
					aImages[iImageCount].src = xImage.url;
				}

				iImageCount++;
			}
		}
	}

	// Redirect to URL (SHIFT/CTRL opens in a new window)
	static redirect(sUrl, sConfirm = false)
	{
		this.debug('Redirecting to: ' + sUrl);

		if(event && !event.shiftKey && event.ctrlKey)
		{
			this.open(sUrl, sConfirm);
		}
		else if(sConfirm)
		{
			if(confirm(sConfirm))
			{
				location.href = sUrl;
			}
		}
		else
		{
			location.href = sUrl;
		}
	}

	// Reload window
	static reload(sConfirm = false)
	{
		if(!sConfirm || confirm(sConfirm))
		{
			location.reload();
		}
	}

	static repeat(sString, iRepeat)
	{
		if(this.isString(sString) && (iRepeat > 0))
		{
			return sString.repeat(iRepeat);
		}

		return '';
	}

	static replaceAll(sSearch, sReplace, sString)
	{
		return sString.replaceAll(sSearch, sReplace);
		// return sString.toString().split(sSearch.toString()).join(sReplace.toString());
	}

	// Format seconds to: hh:ii:ss
	static secondsToTime(iSeconds)
	{
		let sTime = '00:00:00';

		if(iSeconds > 0)
		{
			let h = Math.floor(iSeconds / 3600);
			let i = Math.floor((iSeconds - (h * 3600)) / 60);
			let s = iSeconds - (h * 3600) - (i * 60);

			sTime = ((h < 10) ? '0' : '') + h + ':' + ((i < 10) ? '0' : '') + i + ':' + ((s < 10) ? '0' : '') + s;
		}

		return sTime;
	}

	// Calculate height-auto
	static setAutoHeight(bSetResizeEvent)
	{
		this.debug('JS_WEBSITE.setAutoHeight()', 'Start');

		var aGrids = jQuery('.web-grid').get();
		var bMobile = (jQuery(window).width() < 600);

		for(var iGrid in aGrids)
		{
			for(var iIndex = -1; iIndex < 10; iIndex++)
			{
				var iHeightMax = 0;
				var sHeightSelector = '.height-auto' + ((iIndex >= 0) ? ('-' + iIndex) : '');

				var aElements = jQuery(aGrids[iGrid]).find(sHeightSelector).get();

				if(aElements.length > 1)
				{
					// Reset all heights
					for(var iElement in aElements)
					{
						jQuery(aElements[iElement]).css({ height: 'auto' });
					}

					if(!bMobile)
					{
						for(var iElement in aElements)
						{
							var iHeight = jQuery(aElements[iElement]).outerHeight(false);

							if(iHeightMax < iHeight)
							{
								iHeightMax = Math.ceil(iHeight);
							}
						}

						if(iHeightMax > 0)
						{
							// Set heights
							for(var iElement in aElements)
							{
								var iHeight = jQuery(aElements[iElement]).outerHeight(iHeightMax);
							}
						}
					}
				}
			}
		}

		if(bSetResizeEvent)
		{
			jQuery(window).resize(function() { JS_WEBSITE.setAutoHeight(); });
		}

		JS_WEBSITE.debug('JS_WEBSITE.setAutoHeight()', 'Done');
	}

	// Calculate width-auto
	static setAutoWidth()
	{
		this.debug('JS_WEBSITE.setAutoWidth()', 'Start');

		jQuery('.width-auto').each(function(iIndex)
		{
			if(!jQuery(this).hasClass('width-calculated'))
			{
				var aSiblings = jQuery(this).parent().children().get();
				var iReservedWidth = 0;
				var iSizeAutoCount = 0;

				for(var i in aSiblings)
				{
					var iWidth = parseInt(jQuery(aSiblings[i]).outerWidth());

					if((iWidth < 600) && !jQuery(aSiblings[i]).hasClass('width-none')) // Only look for elements that are smaller then 600px
					{
						iReservedWidth += parseInt(jQuery(aSiblings[i]).css('margin-left'));
						iReservedWidth += parseInt(jQuery(aSiblings[i]).css('margin-right'));

						if(jQuery(aSiblings[i]).hasClass('width-auto'))
						{
							iSizeAutoCount++;
						}
						else
						{
							iReservedWidth += iWidth;
						}
					}
				}

				if(iReservedWidth > 0)
				{
					if(iSizeAutoCount > 1)
					{
						var sWidth = 'calc((100% - ' + iReservedWidth + 'px) / ' + iSizeAutoCount + ')';
					}
					else
					{
						var sWidth = 'calc(100% - ' + iReservedWidth + 'px)';
					}
				}
				else if(iSizeAutoCount)
				{
					var sWidth = '' + Math.floor(100 / iSizeAutoCount) + '%';
				}
				else
				{
					var sWidth = '100%';
				}

				jQuery(this).parent().find('.width-auto').addClass('width-calculated').css({ width: sWidth });
			}
		});

		JS_WEBSITE.debug('JS_WEBSITE.setAutoWidth()', 'Done');
	}

	// Set cookies for a limited time (default: 1 week)
	static setCookie(sName, sValue, iHours = 168)
	{
		this.debug('JS_WEBSITE.setCookie()', 'Cookie "' + sName + '" was set to "' + sValue + '".');

		var sExpires = '';

		if(iHours)
		{
			var oDate = new Date();
			oDate.setTime(oDate.getTime() + (iHours * 60 * 60 * 1000));
			sExpires = '; expires=' + oDate.toGMTString();
		}

		document.cookie = encodeURIComponent(sName) + '=' + encodeURIComponent(sValue) + sExpires + '; path=/';
	}

	// Set cookie preferences to url
	static setCookiePreferences(xPreferences)
	{
		var sCookies = '';

		if(this.isArray(xPreferences))
		{
			sCookies = xPreferences.join('|');
		}
		else if(this.inArray(xPreferences, [1, true, 'on', 'yes']))
		{
			sCookies = 'advertising=true|analytics=true|data=true|functionality=true|personalization=true|security=true';
		}
		else if(this.inArray(xPreferences, [0, false, 'no', 'off']))
		{
			sCookies = 'advertising=false|analytics=false|data=false|functionality=false|personalization=false|security=false';
		}
		else if(this.inArray(xPreferences, [null]))
		{
			sCookies = 'advertising=null|analytics=null|data=null|functionality=null|personalization=null|security=null';
		}
		else if(this.isString(xPreferences))
		{
			sCookies = xPreferences;
		}

		var sRedirectUrl = (window.location.href).toString().split('#')[0];
		sRedirectUrl += ((sRedirectUrl.indexOf('?') >= 0) ? '&' : '?') + 'core[cookies]=' + this.escapeUrl(sCookies);

		window.location.href = sRedirectUrl;
	}

	// Set country preferences to url
	static setCountry(sCountry)
	{
		var sRedirectUrl = (window.location.href).toString().split('#')[0];
		sRedirectUrl += ((sRedirectUrl.indexOf('?') >= 0) ? '&' : '?') + 'core[country]=' + sCountry;

		window.location.href = sRedirectUrl;
	}

	// Set currency preferences to url
	static setCurrency(sCurrency)
	{
		var sRedirectUrl = (window.location.href).toString().split('#')[0];
		sRedirectUrl += ((sRedirectUrl.indexOf('?') >= 0) ? '&' : '?') + 'core[currency]=' + sCurrency;

		window.location.href = sRedirectUrl;
	}

	// Set language preferences to url
	static setFavorite(sUrl)
	{
		let sPostUrl = '../user-favorite.json';
		let oPostData = { method: 'toggle', url: sUrl };

		this.postData(sPostUrl, oPostData);
	}

	// Set language preferences to url
	static setLanguage(sLanguage)
	{
		var sRedirectUrl = (window.location.href).toString().split('#')[0];
		sRedirectUrl += ((sRedirectUrl.indexOf('?') >= 0) ? '&' : '?') + 'core[language]=' + sLanguage;

		window.location.href = sRedirectUrl;
	}

	// Toggle elements that support [livesearch]
	static setLiveSearch(oElement, oEvent = null)
	{
		if(oEvent && oEvent.keyCode)
		{
			if((oEvent.keyCode != 11) && (oEvent.keyCode != 13))
			{
				return;
			}
		}

		this.debug('JS_WEBSITE.setLiveSearch()', 'Start');

		var sKeywords = jQuery(oElement).val();
		var aKeywords = sKeywords.toString().toLowerCase().split(' ');

		this.debug('JS_WEBSITE.setLiveSearch()', 'Keywords: ' + aKeywords.join('; '));

		jQuery('[livesearch]').each(function() {
			var sHaystack = (jQuery(this).attr('livesearch')).trim().toLowerCase();
			var bMatch = true;

			for(let sKeyword of aKeywords)
			{
				var sNeedle = sKeyword.trim().toLowerCase();

				if(sNeedle.length)
				{
					if(sHaystack.indexOf(sNeedle) < 0)
					{
						bMatch = false;
						break;
					}
				}
			}

			if(bMatch)
			{
				jQuery(this).show();
			}
			else
			{
				jQuery(this).hide();
			}
		});
	}

	// Helper function to set nested values in object based on field name notation
	static _setNestedValue(oObject, sFieldName, sValue)
	{
		// Parse field name like "configuration[key]" or "filters[status][min]"
		let aMatches = sFieldName.match(/^([^\[]+)(\[.+\])$/);
		
		if(!aMatches) {
			oObject[sFieldName] = sValue;
			return;
		}
		
		let sBaseName = aMatches[1];
		let sBrackets = aMatches[2];
		
		// Initialize base object if it doesn't exist
		if(oObject[sBaseName] === undefined) {
			oObject[sBaseName] = {};
		}
		
		// Parse brackets like "[key]" or "[status][min]"
		let aBracketMatches = sBrackets.match(/\[([^\]]*)\]/g);
		let oCurrent = oObject[sBaseName];
		
		for(let i = 0; i < aBracketMatches.length; i++) {
			let sKey = aBracketMatches[i].slice(1, -1); // Remove [ and ]
			
			if(i === aBracketMatches.length - 1) {
				// Last key, set the value
				if(sKey === '') {
					// Empty brackets like "name[]" - treat as array
					if(!Array.isArray(oCurrent)) {
						oCurrent = oObject[sBaseName] = [];
					}
					oCurrent.push(sValue);
				} else {
					// Handle multiple values for same key (like multiple checkboxes)
					if(oCurrent[sKey] !== undefined) {
						if(!Array.isArray(oCurrent[sKey])) {
							oCurrent[sKey] = [oCurrent[sKey]];
						}
						oCurrent[sKey].push(sValue);
					} else {
						oCurrent[sKey] = sValue;
					}
				}
			} else {
				// Intermediate key, create nested object if it doesn't exist
				if(oCurrent[sKey] === undefined) {
					oCurrent[sKey] = {};
				}
				oCurrent = oCurrent[sKey];
			}
		}
	}

	static setPanelClose(oElement)
	{
		jQuery(oElement).each(function() {
			jQuery(this).css({ pointerEvents: 'auto' });
			jQuery(this).on('click', function() { JS_WEBSITE.closePanels(); });
			jQuery(this).children('div').on('click', function() { event.stopPropagation(); });
		});
	}

	// Scroll within the page
	static scrollTo(xScrollTo, iOffsetTop)
	{
		this.debug('JS_WEBSITE.scrollTo()', {'scroll': xScrollTo, offset: iOffsetTop});
		var iScrollTo = 0;

		if(isNaN(xScrollTo))
		{
			this.debug('JS_WEBSITE.scrollTo()', 'Scroll to: ' + xScrollTo);

			var oElement = jQuery(xScrollTo);

			while(oElement && jQuery(oElement).is(':hidden'))
			{
				oElement = jQuery(oElement).parent();
			}

			if(oElement)
			{
				var oElementOffset = jQuery(oElement).offset();

				if(oElementOffset)
				{
					iScrollTo = parseInt(oElementOffset.top);
				}
				else
				{
					return;
				}
			}
		}
		else
		{
			iScrollTo = parseInt(xScrollTo);
		}

		if(!isNaN(iOffsetTop))
		{
			iScrollTo += iOffsetTop;
		}

		this.debug('JS_WEBSITE.scrollTo()', 'Scroll to: ' + iScrollTo + 'px');
		window.scrollTo(0, iScrollTo);
	}

	// Set vat preferences to url
	static setVat(sVat)
	{
		var sRedirectUrl = (window.location.href).toString().split('#')[0];
		sRedirectUrl += ((sRedirectUrl.indexOf('?') >= 0) ? '&' : '?') + 'core[vat]=' + sVat;

		window.location.href = sRedirectUrl;
	}

	// Split into chunks of iSplit characters
	static splitByLength(sString, iSplit = 1, sAlign = 'L')
	{
		let a = [];
		let iStart = 0;

		if(sAlign.toString().substr(0, 1).toUpperCase() != 'L')
		{
			iStart = (sString.length % iSplit);
			a.push(sString.slice(0, iStart));
		}

		for(var i = iStart; i < sString.length; i += iSplit)
		{
			a.push(sString.slice(i, i + iSplit));
		}

		return a;
	}

	// Split by sSplit devider
	static splitByString(sString, sSplit = '')
	{
		return sString.split(sSplit);
	}

	// Match start of string
	static startsWith(sString, sCompare)
	{
		return (sString.substr(0, sCompare.length) === sCompare);
	}

	// Parse value to a float (default: 0.0)
	static stringToFloat(sString, iDecimals)
	{
		return this.toFloat(sString, iDecimals);
	}

    static submit(oElement, oParams)
    {
        if(!oElement)
        {
            oElement = jQuery('.layout-content form').get(0);
        }
        else if(!oElement.form)
        {
            oElement = jQuery(oElement).closest('form').get(0);
        }

        // JS_WEBSITE.postForm(oElement, oParams);
        jQuery(oElement).trigger('submit');
    }

	// Fetch a translation (en-us > language)
	static t(sString, aParams = [], sLibrary = 'default')
	{
		if(this.isString(sString))
		{
			if(this.isString(aParams))
			{
				sLibrary = aParams;
				aParams = [];
			}
			else if(!this.isArray(aParams))
			{
				aParams = [];
			}

			if(this.TRANSLATIONS && this.TRANSLATIONS[sLibrary] && this.TRANSLATIONS[sLibrary][sString])
			{
				sString = this.TRANSLATIONS[sLibrary][sString];
			}
			else if(sLibrary === 'default')
			{
				this.debug('JS_WEBSITE.t()', 'No translation found for "' + sString + '".');
			}
			else
			{
				this.debug('JS_WEBSITE.t()', 'No translation found for "' + sString + '" in library "' + sLibrary + '".');
			}

			for(let k in aParams)
			{
				sString = this.replaceAll('{' + k + '}', aParams[k].toString(), sString.toString());
			}

			return sString;
		}

		return '';
	}

	// Parse value to an array (default: [])
	static toArray(xValue)
	{
		if(this.isEmpty(xValue))
		{
			return [];
		}
		else if(this.isObject(xValue, true)) // Object or Array
		{
			return xValue;
		}
		else if(this.isString(xValue))
		{
			if(this.startsWith(xValue, '{') && this.endsWith(xValue, '}')) // JSON Object
			{
				return JSON.parse(xValue);
			}
			else if(this.startsWith(xValue, '[') && this.endsWith(xValue, ']')) // JSON Array
			{
				return JSON.parse(xValue);
			}
			else if(this.startsWith(xValue, '"') && this.endsWith(xValue, '"')) // CSV String
			{
				return JSON.parse('[' + xValue + ']');
			}
			else if(xValue.indexOf('|') >= 0) // Pipe seperator
			{
				return xValue.split('|');
			}
			else if(xValue.indexOf(';') >= 0) // Semicolon seperator
			{
				return xValue.split(';');
			}
			else if(xValue.indexOf(',') >= 0) // Comma seperator
			{
				return xValue.split(',');
			}
		}

		return [xValue];
	}

	// Parse any int|string to a date
	static toDate(xDateTime, sFormat = false)
	{
		let oDate = null;

		if(this.isObject(xDateTime))
		{
			if(xDateTime instanceof Date)
			{
				oDate = xDateTime;
			}
			else
			{
				oDate = new Date();
			}
		}
		else
		{
			let sDateTime = xDateTime.toString();

			let y = 2000;
			let m = 1;
			let d = 1;
			let h = 0;
			let i = 0;
			let s = 0;

			if(sDateTime.match(/^([0-9]{1,2}[\-][0-9]{1,2}[\-][0-9]{4,4})$/)) // dd-mm-yyyy
			{
				let aDate = sDateTime.split('-');
				d = parseInt(aDate[0]);
				m = parseInt(aDate[1]);
				y = parseInt(aDate[2]);
			}
			else if(sDateTime.match(/^([0-9]{4,4}[\-][0-9]{1,2}[\-][0-9]{1,2})$/)) // yyyy-mm-dd
			{
				let aDate = sDateTime.split('-');
				y = parseInt(aDate[0]);
				m = parseInt(aDate[1]);
				d = parseInt(aDate[2]);
			}
			else if(sDateTime.match(/^([0-9]{1,2}[:][0-9]{1,2}[:][0-9]{1,2})$/)) // hh:ii:ss
			{
				let aTime = sDateTime.split(':');
				h = parseInt(aTime[0]);
				i = parseInt(aTime[1]);
				s = parseInt(aTime[2]);
			}
			else if(sDateTime.match(/^(([0-9]{1,2}[\-][0-9]{1,2}[\-][0-9]{4,4})([^0-9\-:]{1,2})([0-9]{1,2}[:][0-9]{1,2}[:][0-9]{1,2}))$/)) // dd-mm-yyyy, hh:ii:ss
			{
				let aDateTime = sDateTime.split(/[^0-9\-:]+/);

				let aDate = aDateTime[0].split('-');
				d = parseInt(aDate[0]);
				m = parseInt(aDate[1]);
				y = parseInt(aDate[2]);

				let aTime = aDateTime[1].split(':');
				h = parseInt(aTime[0]);
				i = parseInt(aTime[1]);
				s = parseInt(aTime[2]);
			}
			else if(sDateTime.match(/^(([0-9]{4,4}[\-][0-9]{1,2}[\-][0-9]{1,2})([^0-9\-:]{1,2})([0-9]{1,2}[:][0-9]{1,2}[:][0-9]{1,2}))$/)) // yyyy-mm-dd, hh:ii:ss
			{
				let aDateTime = sDateTime.split(/[^0-9\-:]+/);

				let aDate = aDateTime[0].split('-');
				y = parseInt(aDate[0]);
				m = parseInt(aDate[1]);
				d = parseInt(aDate[2]);

				let aTime = aDateTime[1].split(':');
				h = parseInt(aTime[0]);
				i = parseInt(aTime[1]);
				s = parseInt(aTime[2]);
			}
			else if(sDateTime.match(/^([0-9]{6,6})$/)) // hhiiss
			{
				h = parseInt(sDateTime.substring(0, 2));
				i = parseInt(sDateTime.substring(2, 4));
				s = parseInt(sDateTime.substring(4));
			}
			else if(sDateTime.match(/^([0-9]{8,8})$/)) // yyyymmdd
			{
				y = parseInt(sDateTime.substring(0, 4));
				m = parseInt(sDateTime.substring(4, 6));
				d = parseInt(sDateTime.substring(6));
			}
			else if(sDateTime.match(/^([0-9]{14,14})$/)) // yyyymmddhhiiss
			{
				y = parseInt(sDateTime.substring(0, 4));
				m = parseInt(sDateTime.substring(4, 6));
				d = parseInt(sDateTime.substring(6, 8));
				h = parseInt(sDateTime.substring(8, 10));
				i = parseInt(sDateTime.substring(10, 12));
				s = parseInt(sDateTime.substring(12));
			}
			else if(sDateTime.match(/^([0-9]{9,})$/)) // Unix Timestamp
			{
				oDate = new Date(parseInt(sDateTime) * 1000); // Note: Required miliseconds instead of seconds!
			}
			else
			{
				oDate = new Date();
			}

			if(!oDate)
			{
				// console.log({ 'y': y, 'm': m, 'd': d, 'h': h, 'i': i, 's': s });
				oDate = new Date(y, (m - 1), d, h, i, s, 0); // Note: January = 0, December = 11
			}
		}

		if(sFormat)
		{
			let sDate = '';
			let aFormat = sFormat.toString().split('');
			let bEscaped = false;

			for(let c of aFormat)
			{
				if(bEscaped) // Escaped Character
				{
					sDate += c;
					bIgnore = false;
				}
				else if(c == 'd') // 01-31 (Days)
				{
					sDate += ((oDate.getDate() < 10) ? '0' : '') + oDate.getDate();
				}
				else if(c == 'D') // Mon - Sun
				{
					sDate += this.getWeekdayName(oDate, true);
				}
				else if(c == 'F') // Januari - December
				{
					sDate += this.getMonthName(oDate);
				}
				else if(c == 'G') // 1-24 (Hours)
				{
					sDate += oDate.getHours();
				}
				else if(c == 'H') // 01-24 (Hours)
				{
					sDate += ((oDate.getHours() < 10) ? '0' : '') + oDate.getHours();
				}
				else if(c == 'i') // 01-59 (Minutes)
				{
					sDate += ((oDate.getMinutes() < 10) ? '0' : '') + oDate.getMinutes();
				}
				else if(c == 'j') // 1 - 31 (Days)
				{
					sDate += oDate.getDate();
				}
				else if(c == 'l') // Monday - Sunday
				{
					sDate += this.getWeekdayName(oDate);
				}
				else if(c == 'L') // 1 = Leap year, 0 = No leap year
				{
					if((oDate.getFullYear() % 400) === 0)
					{
						sDate += '0';
					}
					else if((oDate.getFullYear() % 4) === 0)
					{
						sDate += '1';
					}
					else
					{
						sDate += '0';
					}
				}
				else if(c == 'm') // 01 - 12 (Months)
				{
					sDate += ((oDate.getMonth() < 9) ? '0' : '') + (oDate.getMonth() + 1);
				}
				else if(c == 'M') // Jan - Dec
				{
					sDate += this.getMonthName(oDate, true);
				}
				else if(c == 'n') // 1 - 12 (Months)
				{
					sDate += (oDate.getMonth() + 1);
				}
				else if(c == 'N') // 1 (Monday) - 7 (Sunday)
				{
					sDate += ((oDate.getDay() < 1) ? 7 : oDate.getDay());
				}
				else if(c == 's') // 01-59 (Seconds)
				{
					sDate += ((oDate.getSeconds() < 10) ? '0' : '') + oDate.getSeconds();
				}
				else if(c == 't') // 28 - 31 (Days in given month)
				{
					let iMonth = oDate.getMonth() + 1;

					if([1, 3, 5, 7, 8, 10, 12].indexOf(iMonth) >= 0)
					{
						sDate += '31';
					}
					else if([4, 6, 9, 11].indexOf(iMonth) >= 0)
					{
						sDate += '30';
					}
					else if((oDate.getFullYear() % 400) === 0)
					{
						sDate += '28';
					}
					else if((oDate.getFullYear() % 4) === 0)
					{
						sDate += '29';
					}
					else
					{
						sDate += '28';
					}
				}
				else if(c == 'U') // Unix Timestamp
				{
					sDate += oDate.getTime();
				}
				else if(c == 'w') // 0 (Sunday) - 6 (Saturday)
				{
					sDate += oDate.getDay();
				}
				else if(c == 'W') // Weeknumber
				{
					sDate += this.getWeekNumber(oDate);
				}
				else if(c == 'y') // 70 - 38 (Year)
				{
					sDate += '' + (oDate.getFullYear() % 100);
				}
				else if(c == 'Y') // 1970 - 2038 (Full Year)
				{
					sDate += oDate.getFullYear();
				}
				else if(c == '\\') // Escape Character
				{
					bEscaped = true;
				}
				else
				{
					sDate += c;
				}
			}

			return sDate;
		}

		return oDate;
	}

	// Parse value to a float (default: 0.0)
	static toFloat(sString, iDecimals)
	{
		if(this.isEmpty(sString))
		{
			return 0.0;
		}

		let fNumber = parseFloat(sString.toString().replace(',', '.'));

		if(isNaN(fNumber))
		{
			return 0.0;
		}

		if(!isNaN(iDecimals) && (iDecimals >= 0))
		{
			let aNumber = fNumber.toString().split('.');
			let sNumber = '' + aNumber[0] + '.';

			if(aNumber.length > 1)
			{
				sNumber += Math.round(aNumber[1] * Math.pow(10, iDecimals));
			}
			else
			{
				sNumber += '0';
			}

			fNumber = parseFloat(sNumber);
		}

		return fNumber;
	}

	// Manage body[class="panel-???-toggled"]
	static togglePanel(sPanelName)
	{
		var sPanelClass = '';
		var bToggle = false;

		if(sPanelName)
		{
			sPanelClass = 'panel-' + sPanelName + '-toggled';
			bToggle = !jQuery('body').hasClass(sPanelClass);
		}

		// Close all panels
		var aBodyClasses = document.body.classList;

		for(let sClass of aBodyClasses)
		{
			if(sClass.substr(0, 6) == 'panel-')
			{
				jQuery('body').removeClass(sClass);
			}
		}

		if(bToggle)
		{
			jQuery('body').addClass(sPanelClass);
		}

		return bToggle;
	}

	// Parse value to an integer (default: 0)
	static toInt(sString)
	{
		if(this.isEmpty(sString))
		{
			return 0;
		}

		let iNumber = parseInt(sString.toString());

		if(isNaN(iNumber))
		{
			return 0;
		}

		return iNumber;
	}

	// Parse to a JSON string (default: null)
	static toJson(xValue)
	{
		if(this.isEmpty(xValue))
		{
			return null;
		}

		return JSON.stringify(xValue);
	}

	static toObject(xValue)
	{
		return this.toArray(xValue);
	}

	// Parse to a slug (default: '')
	static toSlug(sString, aExtraChars)
	{
		if(this.isEmpty(sString))
		{
			return '';
		}

		sString = sString.toString();
		sString = sString.replace(/([àáâãäåÀÁÂÃÄÅ])/g, 'a');
		sString = sString.replace(/([æÆ])/g, 'ae');
		sString = sString.replace(/([çÇ©])/g, 'c');
		sString = sString.replace(/([èéêëÈÉÊË€])/g, 'e');
		sString = sString.replace(/([ìíîïÌÍÎÏ])/g, 'i');
		sString = sString.replace(/([ñÑ])/g, 'n');
		sString = sString.replace(/([òóôõöøÒÓÔÕÖØ])/g, 'o');
		sString = sString.replace(/([œ])/g, 'oe');
		sString = sString.replace(/([ùúûüÙÚÛÜ])/g, 'u');
		sString = sString.replace(/([ýÿÝŸ])/g, 'y');
		sString = sString.replace(/([™])/g, 'tm');

		let oRegex = new RegExp('([^a-zA-Z0-9]+)', 'g');

		if(aExtraChars)
		{
			let sChars = aExtraChars.join('');

			// Escape special chars
			sChars = this.replaceAll('\\', '\\\\', sChars);
			sChars = this.replaceAll('.', '\\.', sChars);
			sChars = this.replaceAll('-', '\\-', sChars);
			sChars = this.replaceAll(']', '\\]', sChars);

			oRegex = new RegExp('([^a-zA-Z0-9' + sChars + ']+)', 'g');
		}

		sString = sString.toLowerCase().replace(oRegex, '-');

		while(sString && (sString.charAt(0) == '-'))
		{
			sString = sString.substr(1);
		}

		while(sString && (sString.charAt(sString.length - 1) == '-'))
		{
			sString = sString.substr(0, sString.length - 1);
		}

		return sString;
	}

	// Convert to a string
	static toString(xValue)
	{
		var sString = '';

		if(this.isObject(xValue, true)) // Object or Array
		{
			sString = JSON.stringify(xValue);
		}
		else if(this.isFunction(xValue))
		{
			let sFunction = xValue.toString();

			if(sFunction.startsWith('function '))
			{
				sFunction = sFunction.substr(9);
			}

			let iOffset = sFunction.indexOf('(');

			if(iOffset > 0)
			{
				sString = sFunction.substr(0, iOffset) + '()';
			}
			else
			{
				sString = 'function()';
			}
		}
		else if(xValue === false)
		{
			sString = 'FALSE';
		}
		else if(xValue === null)
		{
			sString = 'NULL';
		}
		else if(xValue === true)
		{
			sString = 'TRUE';
		}
		else if(xValue === undefined)
		{
			sString = 'UNDEFINED';
		}
		else
		{
			sString = '' + xValue;
		}

		return sString;
	}

	// Format data as a HTML table (for debuggin purposes)
	static toTable(oData)
	{
		let sHtml = '';

		if(this.isObject(oData, true))
		{
			sHtml += '<table border="1" cellpadding="3" cellspacing="0" noshadow width="100%">';

			for(let k in oData)
			{
				sHtml += '<tr>';
				sHtml += '<td align="left" valign="top" width="100"><b>' + this.escapeHtml(k) + '</b></td>';
				sHtml += '<td align="left" valign="top">' + this.toTable(oData[k]) + '</td>';
				sHtml += '</tr>';
			}

			sHtml += '</table>';
		}
		else
		{
			sHtml = this.escapeHtml(this.toString(oData));
		}

		return sHtml;
	}

	// Trim whitespace, or a given list of character
	static trim(sString, aChars = [' ', '\n', '\r', '\t'])
	{
		while(aChars.indexOf(sString.substr(0, 1)) >= 0)
		{
			sString = sString.substr(1);
		}

		while(aChars.indexOf(sString.substr(sString.length - 1, 1)) >= 0)
		{
			sString = sString.substr(0, sString.length - 1);
		}

		return sString;
	}

	// Remove a local cookie
	static unsetCookie(sName)
	{
		this.setCookie(sName, '', -24);
	}

	// Add a warning message to debug-log
	static warning(sFunction, xData)
	{
		this.debug(sFunction, xData, 'WARNING');
	}
}
