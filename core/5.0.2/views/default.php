<?php

	$sHtml = 'No view selected.';

	if(DEBUG_MODE > 1)
	{
		$sHtml .= BRLF . BRLF . '<b>File</b>: ' . __FILE__ . BRLF . '<b>Line</b>: ' . __LINE__;
	}

	return $sHtml;
