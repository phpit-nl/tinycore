<?php

    global $iRequestId, $aRequestMethod, $aRequestParams, $sRequestResource, $aRequestUri, $aJson;

    /*
        FETCH RESOURCES
    */

    if(empty($aRequestParams['limit']))
    {
        $aRequestParams['limit'] = 100;
    }

    if($aResources = $sRequestResource::getResourcesByParams($aRequestParams))
    {
        $aJson['data']['resources'] = [];

        foreach($aResources as $oResource)
        {
            $aJson['data']['resources'][] = $oResource->getRecordData();
        }
    }

    return $aJson;
