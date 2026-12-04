<?php

    global $iRequestId, $aRequestMethod, $aRequestParams, $aRequestUri, $aJson;

    $aJson['data'] = [
        'test' => ($aRequestParams['test'] ?? ''),
    ];

    return $aJson;
