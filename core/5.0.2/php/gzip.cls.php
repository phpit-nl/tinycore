<?php

	class clsGzip
	{
		public static function compress(string $sData, ?bool $bGzip = null)
		{
			if($bGzip === null)
			{
				$bGzip = clsBrowser::getGzip();
			}

			$sOutput = '';
			$aHeaders = [];

			$iSize = strlen($sData);
			$iCrc = crc32($sData);

			if(($iSize < 2048) || headers_sent() || ob_get_length() || (isset($_SERVER['HTTP_ACCEPT_ENCODING']) == false) || (strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') === false))
			{
				clsDebug::notice('GZIP COMPRESSION CHECK' . LF . 'Headers sent: ' . (headers_sent() ? 'TRUE - ERR' : 'FALSE - OK') . LF . 'Output send: ' . (ob_get_length() ? ob_get_length() . ' bytes TRUE - ERR' : 'FALSE - OK') . LF . 'Data size: ' . $iSize . (($iSize < 2048) ? ' - ERR' : ' - OK') . LF . 'Accept encoding: ' . ((empty($_SERVER['HTTP_ACCEPT_ENCODING']) || (strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') === false)) ? 'NO GZIP - ERR' : 'GZIP - OK'), __FILE__, __LINE__);
				$sOutput = $sData;
			}
			elseif($bGzip) // Use GZIP
			{
				clsDebug::notice('Compressing output with GZIP', __FILE__, __LINE__);
				$sOutput = gzencode($sData, 9, FORCE_GZIP);

				$aHeaders[] = 'Vary: Accept-Encoding';
				$aHeaders[] = 'Content-Encoding: gzip';
			}
			else // Don't use GZIP
			{
				clsDebug::notice('Browser "' . $sBrowserCode . '" doesn\'t allow GZIP compression.', __FILE__, __LINE__);
				$sOutput = $sData;
			}

			return [$aHeaders, $sOutput];
		}

		protected static function __compress($mValue)
		{
			$s = '';

			for($i = 0; $i < 4; $i++)
			{
				$s .= chr($mValue % 256);
				$mValue = floor($mValue / 256);
			}

			return $s;
		}
	}
