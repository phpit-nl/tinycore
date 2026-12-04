<?php

    global $iRequestId, $aRequestMethod, $aRequestParams, $aRequestUri, $aJson;

    $aJson['data']['resources'] = oResource::getResourceClasses();

    return $aJson;
