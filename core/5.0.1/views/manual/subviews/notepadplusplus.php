<?php

	$sXmlPath = CORE_PATH . '/temp/notepadplusplus/php.xml';
	$sXmlData = @file_get_contents($sXmlPath);


	$sql = "SELECT `#_manual_functions`.`record_id` AS `function_id`,
`#_manual_functions`.`name` AS `function_name`,
`#_manual_functions`.`params`,
`#_manual_functions`.`static`,
`#_manual_functions`.`return`,
`#_manual_functions`.`class_id`,
`#_manual_classes`.`name` AS `class_name`
FROM `#_manual_functions`
LEFT JOIN `#_manual_classes` ON (`#_manual_functions`.`class_id` = `#_manual_classes`.`record_id`)
ORDER BY `#_manual_classes`.`name` ASC, `#_manual_functions`.`name` ASC, `#_manual_functions`.`record_id` ASC;";
	$aRecords = clsDatabase::getRecords($sql);


	$sXml = '<' . '?xml version="1.0" encoding="Windows-1252" ?' . '>
<!--
	@generated ' . date('Y-m-d, H:i:s') . '
-->
<NotepadPlus>
	<AutoComplete>
		<Environment ignoreCase="yes" startFunc="(" stopFunc=")" paramSeparator="," additionalWordChar=":$#" />';

	foreach($aRecords as $aRecord)
	{
		if(!empty($aRecord['class_name']))
		{
			if($aRecord['static'] > 0)
			{
				$sXml .= '
		<KeyWord name="' . $aRecord['class_name'] . '::' . $aRecord['function_name'] . '" />';
			}
			else
			{
				$sXml .= '
		<KeyWord name="' . $aRecord['function_name'] . '" />';
			}
		}
		else
		{
			$sXml .= '
		<KeyWord name="' . $aRecord['function_name'] . '" />';
		}
	}

	if($sXmlData)
	{
		$iStart = strpos($sXmlData, '<AutoComplete>');
		$iEnd = strpos($sXmlData, '</AutoComplete>');

		if($iStart && $iEnd)
		{
			$iStart += 14;
			$sXml .= '
		' . trim(substr($sXmlData, $iStart, $iEnd - $iStart));
		}
	}

	$sXml .= '
	</AutoComplete>
</NotepadPlus>';

	$sHtml = '<textarea style="height: calc(100vh - 120px); padding: 8px; width: 100%">' . clsString::escapeHtml($sXml) . '</textarea><p>&nbsp; &raquo; <i>Save this data in [notepad++]/autoComplete/php.xml</i></p>';
	return $sHtml;
