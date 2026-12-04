<?php

    global $iRequestId, $aRequestMethod, $aRequestParams, $sRequestResource, $aRequestUri, $aJson;

    /*
        FETCH RESOURCE
    */

    if($oResource = $sRequestResource::getResourceById($iRequestId, $aRequestParams))
    {
        $aJson['data'] = $oResource->getRecordData();
    }

    return $aJson;
