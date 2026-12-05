<?php

	class clsJavascript
	{
		public static function getDialog(array $aDialogOptions, bool $bEscapeHtml = false)
		{
			$sDialogOptions = json_encode($aDialogOptions, JSON_UNESCAPED_UNICODE);

			if($bEscapeHtml)
			{
				$sDialogOptions = clsString::escapeHtml($sDialogOptions);
			}

			return 'JS_DIALOG.add(' . $sDialogOptions . ');';
		}

		public static function optimize(string $sData)
		{
			if($sData)
			{
				if(defined('DEBUG_MODE') && DEBUG_MODE)
				{
					$sRandomCode = clsRandom::getCode(16);
					$sData = str_replace('/*****', '[COMMENTSTART:' . $sRandomCode . ']', $sData);
					$sData = str_replace('*****/', '[/COMMENTEND:' . $sRandomCode . ']', $sData);
				}

				// Remove empty lines & tabs
				$sData = preg_replace('/(\\r?\\n)+\\s/', LF, $sData);
				$sData = preg_replace('/(\\r?\\n)/', LF, $sData);
				$sData = preg_replace('/\\n\\t+/', LF, $sData);

				// Remove comments
				while(($iOffset1 = strpos($sData, LF . "/" . "*")) !== false)
				{
					if(($iOffset2 = strpos($sData, "*" . "/", $iOffset1)) === false)
					{
						$sData = substr($sData, 0, $iOffset1);
					}
					else
					{
						$sData = substr($sData, 0, $iOffset1) . substr($sData, $iOffset2 + 2);
					}
				}

				// $sData = preg_replace('/\/\*((.|\s)*?)\*\//', '', $sData);
				$sData = preg_replace('/\\n\/\/(.*)/', '', $sData);
				$sData = preg_replace('/[ ]\/\/(.*)/', '', $sData);

				if(defined('DEBUG_MODE') && DEBUG_MODE)
				{
					$sData = str_replace('[COMMENTSTART:' . $sRandomCode . ']', CRLF . CRLF . '/*', $sData);
					$sData = str_replace('[/COMMENTEND:' . $sRandomCode . ']', '*/', $sData);
				}

				// Fix new lines
				$sData = clsString::fixCRLF($sData);
			}

			return trim($sData);
		}

		public static function toLine(array|string $sData)
		{
			if(is_array($sData))
			{
				$sData = implode(LF, $sData);
			}

			$aScriptLines = explode(LF, str_replace(CR, '', $sData));

			$sScript = '';
			$bComment = false;

			foreach($aScriptLines as $sLine)
			{
				$sLine = trim($sLine);

				if(clsString::start($sLine, '//'))
				{
					// Comment
				}
				elseif(clsString::start($sLine, '/*'))
				{
					if(clsString::end($sLine, '*/'))
					{
						// Comment closed on same line
					}
					else
					{
						$bComment = true;
					}
				}
				elseif(clsString::end($sLine, '*/'))
				{
					// Comment closed
					$bComment = false;
				}
				elseif(!is_empty($sLine))
				{
					$sScript .= ($sScript ? ' ' : '') . $sLine;
				}
			}

			return $sScript;
		}

		public static function loadFile(string $sPath, bool $bDebugInfo = false)
		{
			$sData = '';

			if($bDebugInfo)
			{
				$sData = CRLF . CRLF . '/***** FILE: ' . $sPath . ' *****/';
			}

			$sData .= CRLF . trim(clsFile::load($sPath));

			return $sData;
		}
	}
