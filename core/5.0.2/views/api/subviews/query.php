<?php

	global $aTokenData, $aTokenRecord;
	// URL: /api/query


	// Detect request INPUT
	if($sInput = file_get_contents('php://input'))
	{
		if(in_array(substr($sInput, 0, 1), ['{', '['])) // JSON
		{
			$aInput = json_decode($sInput, true) ?: [];
		}
		else // POST
		{
			parse_str($sInput, $aInput);
		}
	}
	else
	{
		$aInput = $_POST;
	}



	// Detect queries
	$sQuery = '';

	if(!empty($aInput['data']['query']))
	{
		$sQuery = $aInput['data']['query'];
	}


	// Push debug information
	$aResponse = [
		'data' => [],
		'debug' => [
			'queries' => [],
		],
		'token_data' => $aTokenData,
	];

	if($sQuery)
	{
		if(clsString::startsWith($sQuery, 'SELECT '))
		{
			$aResponse['queries'][] = $sQuery;
			$aResponse['data'] = clsDatabase::getRecords($sQuery, true);
		}
		else
		{
			$aResponse['queries'][] = $sQuery;
			$aResponse['data']['count'] = clsDatabase::execute($sQuery, true);
		}
	}
	else
	{
		return clsJson::setError($aResponse, 'NO_QUERY', 'No query found in request.', __FILE__, __LINE__);
	}

	return $aResponse;
	