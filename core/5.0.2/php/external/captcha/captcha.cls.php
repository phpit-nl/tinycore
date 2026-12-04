<?php

	/*
		Draw a random captcha with a given number of characters.

		Based on a script posted on phphulp.nl (http://www.phphulp.nl/php/scripts/9/835/) by Erik.

		Author: Martijn Wieringa
		Email:  info@php-solutions.nl

	*/

	class Captcha
	{
		// Font path
		public $fontpath;
		public $fonts;
		public $font_size;
		public $chars;
		public $char_width;
		public $border_size;
		public $bad_words = ['fck', 'gay', 'god', 'jew', 'jwh', 'kut', 'lul', 'sex'];

		// Init settings
		public function __construct()
		{
			// Set path to font folder
			$this->fontpath = dirname(__FILE__) . '/';

			// Set available fonts
			$this->fonts = ['arialbd.ttf'];

			// Set available characters
			$this->chars = ['a', 'b', 'c', 'd', 'c', 'd', 'e', 'f', 'g', 'h', 'j', 'k', 'm', 'n', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'J', 'K', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '2', '3', '4', '5', '6', '7', '8', '9'];

			// Set font size
			$this->font_size = 22;

			// Set average character width
			$this->char_width = 28;

			// Set border size
			$this->border_size = 1;
		}

		// Output captcha image
		public function draw($size = 5, $sCaptchaKey = 'default', $add_noise = true) 
		{
			$number_of_chars = sizeof($this->chars);
			$code = '';

			do
			{
				for($i = 0; $i < $size; $i++) 
				{
					$code .= $this->chars[rand(0, $number_of_chars - 1)];
				}
			}
			while(in_array(strtolower($code), $this->bad_words));

			// Output file
			$image_width = ($size * $this->char_width) + 10;
			$image_height = 60;
			
			// Create image
			$image = imagecreatetruecolor($image_width, $image_height);

			$bg_color = imagecolorallocate($image, 255, 255, 255);
			$fg_color = imagecolorallocate($image, 0, 0, 0);
			$colors = [0, 51, 102, 153, 204];
			
			// Draw background
			imagefill($image, 0, 0, $bg_color);

			// Draw borders
			imageline($image, 0, 0, 0, $image_height, $fg_color);
			imageline($image, 1, 0, $image_width, 0, $fg_color);
			imageline($image, $image_width - 1, 0, $image_width - 1, $image_height, $fg_color);
			imageline($image, 1, $image_height - 1, $image_width-1, $image_height - 1, $fg_color);

			if($add_noise)
			{
				// Draw random dots in random colors
				for($i = 0; $i < ($image_width * $image_height) / 4; $i++)
				{
					$color = imagecolorallocate($image, $colors[array_rand($colors)], $colors[array_rand($colors)], $colors[array_rand($colors)]);
					imagefilledellipse($image, rand(($this->border_size * 2), $image_width - ($this->border_size * 2)), rand(($this->border_size * 2), $image_height - ($this->border_size * 2)), 1, 1, $color);
				}

				// Draw random lines in random colors
				for($i = 0; $i < ($image_width * $image_height) / 400; $i++)
				{
					$color = imagecolorallocate($image, $colors[array_rand($colors)], $colors[array_rand($colors)], $colors[array_rand($colors)]);
					imageline($image, rand(($this->border_size * 2), $image_width - ($this->border_size * 2)), rand(($this->border_size * 2), $image_height - ($this->border_size * 2)), rand(($this->border_size * 2), $image_width - ($this->border_size * 2)), rand(($this->border_size * 2), $image_height - ($this->border_size * 2)), $color);
				}
			}

			// Draw code
			for($i = 0; $i < strlen($code); $i++) 
			{
				// Get random font
				$font =	$this->fontpath . $this->fonts[array_rand($this->fonts)];

				// Draw char
				$color = imagecolorallocate($image, $colors[array_rand($colors)], $colors[array_rand($colors)], $colors[array_rand($colors)]);
				imagettftext($image, $this->font_size, rand(-20, 20), ($i * $this->char_width) + 10, rand(25, $image_height - 10), $color, $font, substr($code, $i, 1));
			}

			// Setup session
			$sCookieHost = clsUrl::getHost(ROOT_URL);
			$bCookieHttps = clsUrl::isHttps(ROOT_URL);
			$sCookiePath = '/';



			if($aRootUrl = parse_url(ROOT_URL))
			{
				if(!empty($aRootUrl['path']))
				{
					$sCookiePath .= trim($aRootUrl['path'], '/') . '/';
				}
			}


			if(!session_id())
			{
				die('Unknown session.');
			}

/*
			if(SESSION_ENABLED)
			{
				$iSessionExpire = SESSION_EXPIRE; // Expiration Hours
				ini_set('session.gc_maxlifetime', 3600 * $iSessionExpire);
				ini_set('session.cookie_lifetime', 3600 * $iSessionExpire);

				session_cache_expire(60 * $iSessionExpire);
				session_set_cookie_params(3600 * $iSessionExpire, $sCookiePath, $sCookieHost, $bCookieHttps, true);
				session_start();

				if(!empty($_GET['core']['session']) && is_string($_GET['core']['session']) && (strcasecmp($_GET['core']['session'], 'reset') === 0))
				{
					$_SESSION = [];
				}
			}
			else
			{
				$_SESSION = [];
			}
*/

			// Store captcha code in session array
			$_SESSION['captcha'][$sCaptchaKey] = $code;

			// Output captcha
			header('Content-type: image/png');
			imagepng($image);
			imagedestroy($image);
		}
	}
