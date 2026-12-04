<?php

	$sForgePaths = '';

	if(strpos(__DIR__, '/home/forge/') === 0)
	{
		if($iOffset = strpos(__DIR__, '/releases/'))
		{
			$sForgePath = substr(__DIR__, 0, $iOffset) . '/current/core/' . basename(__DIR__);
			$sForgePaths = '<br><br>FORGE_PATH (current): ' . $sForgePath . '<br><br>FORGE_PATH (real): ' . realpath($sForgePath);

			$sFolderPath = substr(__DIR__, 0, $iOffset + 9); // 9 is the length of '/releases'
			$aFolders = scandir($sFolderPath);

			foreach($aFolders as $sFolder)
			{
				if(($sFolder !== '.') && ($sFolder !== '..') && is_dir($sFolderPath . '/' . $sFolder))
				{
					$sForgePaths .= '<br><br>FORGE_PATH (' . $sFolder . '): ' . $sFolderPath . '/' . $sFolder;
				}
			}
		}
	}

	die('Access denied (index).<br><br>CORE_PATH: ' . __DIR__ . $sForgePaths);
