<?php

    global $iRequestId, $aRequestMethod, $aRequestParams, $aRequestUri, $aJson;

    /*
        CREATE RESOURCE
    */

    if($oResource = $sRequestResource::insertResource($aRequestParams))
    {
        $aJson['data'] = $oResource->getRecordData();
    }

    return $aJson;
