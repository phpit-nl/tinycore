<?php

    $aFolders = [
        ROOT_PATH . '/data/temp',

        ROOT_PATH . '/temp/cache',
        ROOT_PATH . '/temp/debug',
        ROOT_PATH . '/temp/logs',
        // ROOT_PATH . '/temp/mails',
        ROOT_PATH . '/temp/temp',
        ROOT_PATH . '/temp/translations',
        ROOT_PATH . '/temp/translations-backend',
        ROOT_PATH . '/temp/translations-frontend',
        ROOT_PATH . '/temp/uploads',
    ];

    $iCount = 0;

    foreach($aFolders as $sFolder)
    {
        if(is_dir($sFolder))
        {
            $aFiles = scandir($sFolder);
            $aFiles = array_diff($aFiles, ['.', '..', '.gitignore']);

            foreach($aFiles as $sFile)
            {
                if(is_file($sFolder . '/' . $sFile))
                {
                    $iCount++;
                    unlink($sFolder . '/' . $sFile);
                }
            }
        }
    }

    clsUser::notice(t('{0} files were deleted.', [$iCount]), __FILE__, __LINE__);
    clsUrl::redirect(ROOT_URL);
