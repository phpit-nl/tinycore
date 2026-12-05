<?php

	class clsYoutube
	{
		public static function getEmbedUrl(string $sUrl)
		{
			return self::getUrl($sUrl, 'embed');
		}

		public static function getVideoUrl(string $sUrl)
		{
			return self::getUrl($sUrl, 'video');
		}

		public static function getVideoCode(string $sUrl)
		{
			if($iOffset = strpos($sUrl, '?v='))
			{
				$iOffset += 3;

				if($iOffset2 = strpos($sUrl, '&', $iOffset))
				{
					return substr($sUrl, $iOffset, $iOffset2 - $iOffset);
				}
				
				return substr($sUrl, $iOffset);
			}
			
			if($aUrl = explode('/', $sUrl))
			{
				if(!empty($aUrl[4]))
				{
					return $aUrl[4];
				}
			}
			
			return '';
		}

		public static function getUrl(string $sUrl, array|string $sType = 'video')
		{
			$a = parse_url($sUrl);
			$q = [];

			if(empty($a['host']))
			{
				return $sUrl;
			}

			if(isset($a['query']))
			{
				parse_str($a['query'], $q);
			}

			if(strpos($a['host'], 'youtu') !== false)
			{
				if($sType == 'embed')
				{
					$s = 'https://www.youtube.com/embed/';
				}
				else // if($sType == 'video')
				{
					$s = 'https://www.youtube.com/v/';
				}

				if(isset($q['v']))
				{
					$s .= $q['v'];
				}
				elseif(!empty($a['path']))
				{
					$p = explode('/', $a['path']);
					$_p = array_pop($p);
					$s .= $_p;
				}
				else
				{
					return $sUrl;
				}

				// if($sType == 'embed')
				{
					$s .= '?rel=0&wmode=transparent&fs=1&hl=nl_nl';
				}

				return $s;
			}

			return $sUrl;
		}
	}
