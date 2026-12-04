jQuery.fn.getData = function(sKey)
{
	var sData = jQuery(this).attr('data');

    if(!sData)
	{
        return {};
    }

    try
	{
        var oData = JSON.parse(sData);

        if(!sKey)
		{
            return oData;
        }

        if(sKey.indexOf('.') >= 0)
		{
            var aKeys = sKey.split('.');
            var oCurrent = oData;

            for(var i = 0; i < aKeys.length; i++)
			{
                if(oCurrent[aKeys[i]] === undefined)
				{
                    return undefined;
                }

				oCurrent = oCurrent[aKeys[i]];
            }

			return oCurrent;
        }

		if(oData[sKey] === undefined)
		{
            return undefined;
        }

        return oData[sKey];
    }
	catch (e) 
	{
    }

	return undefined;
};

jQuery.fn.hasAttr = function(name)
{
	return jQuery(this)[0].hasAttribute(name);
};

jQuery.fn.hasEvent = function(name)
{
	if(this && jQuery(this).get(0))
	{
		var aEvents = jQuery._data(jQuery(this).get(0), 'events');

		if(aEvents)
		{
			if(name)
			{
				if(aEvents[name])
				{
					return true;
				}
				else if(jQuery(this).attr('on' + name))
				{
					return true;
				}

				return false;
			}

			return (aEvents.length ? true : false);
		}
	}

	return false;
};

jQuery.fn.randomId = function(sPrefix)
{
	do
	{
		var sRandomId = (sPrefix ? sPrefix : 'randomid-') + Math.round(new Date().getTime() * 1000) + '-' + Math.round(Math.random() * 1000000);
	}
	while(document.getElementById(sRandomId));

	return sRandomId;
};

!function($){$.fn.tabsOrAccordion=function(e,i,t){return this.each(function(){function n(e){e.matches?r.is(".ui-accordion")&&(o.active=r.accordion("option","active"),r.accordion("destroy").children("h3").remove(),a.clone().prependTo(r),r.tabs(o)):r.is(".ui-tabs")&&(c.active=r.tabs("option","active"),r.tabs("destroy").children("ul").remove(),r.children().each(function(e){$("<h3>",{text:a.children().eq(e).text()}).insertBefore(this)}),r.accordion(c))}var c=$.extend({},t),o=$.extend({},i),a=$(this).children("ul").clone(),r=$(this).tabs(o);if("matchMedia"in window){var d=matchMedia(e);d.addListener(n),n(d)}})}}(jQuery);
