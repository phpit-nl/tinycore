<?php

	/*
		Connect to the API using the credentials of an API account
	*/

	$sApiUrl = 'https://salescore.gmu.online/projects/salescore-ceres';
	$sApiUser = 'api@ceresrecruitment.nl';
	$sApiPass = 'MCPkd}:.e9tx';
	$sApiToken = null;



	// Fetch token
	$aRequestUrl = $sApiUrl . '/api/login';
	$aRequestData = ['email' => $sApiUser, 'password' => $sApiPass];
	if($aResponse = clsJson::post($aRequestUrl, $aRequestData))
	{
		if($aResponse['status']['error'])
		{
			echo "\r\n<br><br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
			echo $aResponse['status']['description'];
			exit;
		}

		echo "\r\n<br><br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
		echo 'TOKEN: ' . $aResponse['data']['token'];

		$sApiToken = $aResponse['data']['token'];
	}



	// Fetch resources
	if($sApiToken)
	{
		$aRequestUrl = $sApiUrl . '/api/form_entries'; // Resourcename = Tablename (without prefix)
		$aRequestData = ['limit' => 10, 'sort' => "record_id:DESC", 'token' => $sApiToken];
		if($aResponse = clsJson::post($aRequestUrl, $aRequestData))
		{
			echo "\r\n<br><br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
			echo clsArray::toTable($aResponse);

			if($aResponse['status']['error'])
			{
				echo "\r\n<br><br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
				echo $aResponse['status']['description'];
				exit;
			}

			// echo "\r\n<br><br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
			// echo clsArray::toTable($aResponse['data']);
		}
	}
