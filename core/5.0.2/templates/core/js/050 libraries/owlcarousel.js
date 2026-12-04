
class JS_OWLSLIDER
{
	static init()
	{
		console.log('JS_OWLSLIDER.init()');

		/* Classes for the owl slider:
			* owl-size-1, owl-size-2, owl-size-3, owl-size-#INT -> Standard sizes or INT for desktop
			* owl-size-#INT-mobile -> INT size for mobile (0 > 320)
			* owl-size-#INT-tablet -> INT size for tablet (320 > 1220)
			* owl-size-#INT-desktop -> INT size for desktop (1220 >)
			* owl-nav -> add left and right buttons for navigation through the owl slider
			* owl-dots -> add dots for navigation through the owl slider
			* owl-no-loop -> to stop the owl slider from looping
			* owl-no-autoplay -> to prevent it from playing on load
			* owl-no-pause-on-hover -> when autoplay is enabled, to prevent pausing when hovering the owl slider
			* owl-autoplay-time-#INT -> the INT amount of miliseconds the owl slider pauses on the slides
			* owl-margin-#INT -> the INT amount of spacing between the slides
			* owl-no-drag -> to prevent mouse/touch dragging of the owl slider
		*/

		jQuery('.owl-carousel:not(.owl-loaded)').each(function(){
			// Get slider length and get slider size from owl-size class
			let iSliderLength = this.children.length;
			let iOwlSize = parseInt((this.className.match(/owl-size-(\d*)($| +)/) || {1 : 1})[1]);

			// Set owlslider options
			let bAutoplay = !jQuery(this).hasClass('owl-no-autoplay');
			let iAutoplayTimeout = parseInt((this.className.match(/owl-autoplay-time-(\d*)($| +)/) || {1 : 5000})[1]);
			let bAutoplayHoverPause = !jQuery(this).hasClass('owl-no-pause-on-hover');
			let bAutoWidth = jQuery(this).hasClass('owl-fixed-width');
			let bCenter = jQuery(this).hasClass('owl-center');
			let bDots = jQuery(this).hasClass('owl-dots');
			let bLoop = !jQuery(this).hasClass('owl-no-loop');
			let bNav = jQuery(this).hasClass('owl-nav');
			let bLazyLoad = jQuery(this).hasClass('owl-lazy-load');
			let iMargin = parseInt((this.className.match(/owl-margin-(\d*)($| +)/) || {1 : 30})[1]);
			let sNavText = '';
			let bNoDrag = !jQuery(this).hasClass('owl-no-drag');
			let iStagePadding = parseInt((this.className.match(/owl-stage-padding-(\d*)($| +)/) || {1 : 0})[1]);
			let oResponsiveSizes = {};

			// Create array of sizes for responsiveness
			for(let i = 1; i <= iOwlSize; i++)
			{
				switch(i)
				{
					case 1:
						oResponsiveSizes[0] = JS_OWLSLIDER.createSize(i, iSliderLength, bNav);
						break;
					case 2:
						break;
						oResponsiveSizes[920] = JS_OWLSLIDER.createSize(i, iSliderLength, bNav);
					case 3:
						oResponsiveSizes[620] = JS_OWLSLIDER.createSize(2, iSliderLength, bNav);
						oResponsiveSizes[920] = JS_OWLSLIDER.createSize(i, iSliderLength, bNav);
						break;
					default:
						i = iOwlSize;
						oResponsiveSizes[1220] = JS_OWLSLIDER.createSize(i, iSliderLength, bNav);
						break;
				}
			}

			// Check for special sizes for different devices
			let iOwlSizeMobile = parseInt((this.className.match(/owl-size-(\d*)-mobile($| +)/) || {1 : 0})[1]);
			let iOwlSizeTablet = parseInt((this.className.match(/owl-size-(\d*)-tablet($| +)/) || {1 : 0})[1]);
			let iOwlSizeDesktop = parseInt((this.className.match(/owl-size-(\d*)-desktop($| +)/) || {1 : 0})[1]);

			if(iOwlSizeMobile > 0)
			{
				oResponsiveSizes[0] = JS_OWLSLIDER.createSize(iOwlSizeMobile, iSliderLength, bNav);
			}

			if(iOwlSizeTablet > 0)
			{
				oResponsiveSizes[620] = JS_OWLSLIDER.createSize(iOwlSizeTablet, iSliderLength, bNav);
				oResponsiveSizes[920] = JS_OWLSLIDER.createSize(iOwlSizeTablet, iSliderLength, bNav);
			}

			if(iOwlSizeDesktop > 0)
			{
				oResponsiveSizes[1220] = JS_OWLSLIDER.createSize(iOwlSizeDesktop, iSliderLength, bNav);
			}

			// Check for custom class to customize owl entirely, create a case with any of the owl variables and overwrite (responsive can be set however you want it)
			if(jQuery(this).hasClass('owl-custom'))
			{
				switch(true)
				{
					case jQuery(this).hasClass('owl-custom-class-here'):
						// Reset variables here
						// bAutoplay || iAutoplayTimeout || bAutoplayHoverPause || bAutoWidth || bCenter || bDots || bLoop || bNav || bLazyLoad || iMargin || sNavText || bNoDrag || iStagePadding
						// oResponsiveSizes = {
							// 0: JS_OWLSLIDER.createSize(1, iSliderLength, true),
							// 420: JS_OWLSLIDER.createSize(1, iSliderLength, true, 100),
							// 620: JS_OWLSLIDER.createSize(2, iSliderLength, true, 100),
							// 920: JS_OWLSLIDER.createSize(3, iSliderLength, true, 100),
							// 1220: JS_OWLSLIDER.createSize(4, iSliderLength, true, 100)
						// };
						break;
				}
			}

			console.log('owlSlider', this, oResponsiveSizes);

			// Activate owl
			jQuery(this).owlCarousel({
				autoplay: bAutoplay,
				autoplayTimeout: iAutoplayTimeout,
				autoplayHoverPause: bAutoplayHoverPause,
				autoWidth: bAutoWidth,
				center: bCenter,
				dots: bDots,
				lazyLoad : bLazyLoad,
				loop: bLoop,
				margin: iMargin,
				mouseDrag: bNoDrag,
				nav: bNav,
				navText: sNavText,
				responsive: oResponsiveSizes,
				stagePadding: iStagePadding,
				touchDrag: bNoDrag,
			});
		});
	}

	// Function to create an array for one size for reponsiveness
	static createSize(iSize, iSlides, bSlideBy, iStagePadding)
	{
		if(typeof(bSlideBy) !== 'boolean')
		{
			bSlideBy = false;
		}

		if(typeof(iStagePadding) !== 'number')
		{
			iStagePadding = false;
		}

		let oReturn = { items: iSize, slideBy: (bSlideBy ? ((iSlides / 2 < iSize) ? Math.floor(iSlides / 2) : iSlides) : 1 ) };

		if(iStagePadding)
		{
			oReturn.stagePadding = iStagePadding;
		}

		return oReturn;
	}
}