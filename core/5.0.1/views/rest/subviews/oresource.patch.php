<?php

    global $iRequestId, $aRequestMethod, $aRequestParams, $aRequestUri, $aJson;

    /*
        UPDATE RESOURCE
    */

    if($oResource = $sRequestResource::getResourceById($iRequestId))
    {
        $oResource->mergeData($aRequestParams);

        $aJson['data'] = $oResource->getRecordData();
    }

    return $aJson;
