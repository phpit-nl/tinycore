<?php

    global $iRequestId, $aRequestMethod, $aRequestParams, $aRequestUri, $aJson;

    /*
        DELETE RESOURCE
    */

    if($oResource = $sRequestResource::getResourceById($iRequestId, $aRequestParams))
    {
        $bHardDelete = !$sRequestResource::isColumn('record_status');
        $oResource->deleteData($bHardDelete);

        $aJson['data'] = $oResource->getRecordData();
    }

    return $aJson;
