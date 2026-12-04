<?php

	/*
		Scan views for missing translations
	*/

	clsLanguage::setLanguageCode('nl-nl');

	$aPaths = array(
		// LOCAL_PATH . '/php',
		APPLICATION_PATH . '/views',
		LOCAL_PATH . '/views',
	);

	$sHtml = '';
	$sHashedText = CRLF . CRLF . CRLF . '// Hashed';
	$aTranslations = [];

	foreach($aPaths as $sPath)
	{
		$aFiles = clsFolder::getFiles($sPath, array('php'), true, false);

		foreach($aFiles as $sFile)
		{
			$sFileData = file_get_contents($sPath . $sFile);

			$iOffset = 0;
			while($iOffset = clsString::getOffset($sFileData, 'clsLanguage::getTranslation(', $iOffset))
			{
				$sCode = clsString::getSubstring($sFileData, $iOffset, clsString::getOffset($sFileData, LF, $iOffset) - $iOffset);
				$aTranslations[] = _getTranslation($sCode);
				$iOffset += 20;
			}

			$iOffset = 0;
			while($iOffset = clsString::getOffset($sFileData, 'clsLanguage::getText(', $iOffset))
			{
				$sCode = clsString::getSubstring($sFileData, $iOffset, clsString::getOffset($sFileData, LF, $iOffset) - $iOffset);
				$aTranslations[] = _getTranslation($sCode);
				$iOffset += 20;
			}

			$iOffset = 0;
			while($iOffset = clsString::getOffset($sFileData, 'clsLanguage::getHtml(false, \'', $iOffset))
			{
				$sCode = clsString::getSubstring($sFileData, $iOffset, clsString::getOffset($sFileData, LF, $iOffset) - $iOffset);
				$aTranslations[] = _getTranslation($sCode);
				$iOffset += 20;
			}
			
			$aMatches = [];
			preg_match_all('/(?:([#][a-zA-Z0-9{][^#\r\n\_]*[#]))/', $sFileData, $aMatches);

			if(sizeof($aMatches[1]))
			{
				foreach($aMatches[1] as $k => $v)
				{
					$sHashedText .= CRLF . $v;
				}
			}
		}
	}

// print_r($aTranslations);

	$aData = [];
	$aTranslations = array_filter($aTranslations, '_noTranslation');

	foreach($aTranslations as $aTranslation)
	{
		$sGroup = ($aTranslation['group'] ?: 'default');
		
		if(!array_key_exists($sGroup, $aData))
		{
			$aData[$sGroup] = [];
		}

		$aData[$sGroup][] = $aTranslation['text'];
	}

	ksort($aData);
	
	$sTranslations = '';
	
	foreach($aData as $k => $a)
	{
		$sTranslations .= CRLF . CRLF . CRLF . '// ' . $k;

		sort($a);
		$a = array_unique($a);

		foreach($a as $t)
		{
			$sTranslations .= CRLF . "'" . $t . "' => '',";
		}
	}

	$sHtml .= '<textarea style="height: 100%; width: 100%;">' . clsString::escapeHtml($sTranslations . $sHashedText) . '</textarea>';

	return $sHtml;


	function _getTranslation($sCode)
	{
		$aTranslation = array('group' => null, 'text' => null, 'translation' => null);
		$sSearch = 'clsLanguage::';

		if(clsString::startsWith($sCode, $sSearch))
		{
			$iOffset = clsString::getOffset($sCode, '(') + 1;
			$sCode = clsString::getSubstring($sCode, $iOffset);

			if(clsString::startsWith($sCode, 'false'))
			{
				$aTranslation['group'] = false;
				$sCode = clsString::getSubstring($sCode, clsString::getOffset($sCode, ',') + 1);
				$aTranslation['text'] = clsString::getQuotedString($sCode);
			}
			else
			{
				$aTranslation['group'] = clsString::getQuotedString(trim($sCode));
				$sCode = clsString::getSubstring($sCode, clsString::getOffset($sCode, ',') + 1);
				$aTranslation['text'] = clsString::getQuotedString(trim($sCode));
			}
		}

		if(!empty($aTranslation['text']))
		{
			if($sTranslation = clsLanguage::getTranslation($aTranslation['group'], $aTranslation['text']))
			{
				$sGroup = $aTranslation['group'] ?: 'default';
				$sText = $aTranslation['text'] ?: '';

				if(!array_key_exists($sGroup, clsLanguage::$aTranslations) || !array_key_exists($sText, clsLanguage::$aTranslations[$sGroup]))
				{
					// Translation does not exists!
				}
				else
				{
					$aTranslation['translation'] = $sTranslation;
				}
			}
		}
		
		return $aTranslation;
	}

	function _noTranslation($a)
	{
		return empty($a['translation']);
	}
