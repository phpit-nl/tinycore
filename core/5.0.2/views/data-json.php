<?php

    global $aJson;

    $aJson = [
        'data' => [
            'alerts' => [],
            'javascripts' => [],
            'logs' => [],
            'styles' => [],
        ],
        'queries' => [],
        'status' => [
            'code' => 'DATA_PROCESSED',
            'error' => false,
            'file' => __FILE__,
            'http' => 200,
            'line' => __LINE__,
            'message' => 'Data processed.',
        ],
    ];


    // Populate $_POST
    if(empty($_POST))
    {
        $_POST = json_decode(file_get_contents('php://input'), true);
    }


    // Validate language
    if($sLanguage = clsPost::getText('_language') ?: clsGet::getText(['core', 'language']))
    {
        clsLanguage::setLanguage($sLanguage);
    }


    // Validate signature
    $sSignatureDate = clsPost::getText('_signature_date');
    $sSignaturePass = clsPost::getText('_signature_pass');

    if($sSignatureDate && $sSignaturePass)
    {
        if($sSignatureDate >= date('Ymd', strtotime('-2 Hours')))
        {
            if($sSignaturePass === clsString::toHash($sSignatureDate))
            {
                // Valid signature date and pass provided
            }
            else
            {
                return clsJson::setError($aJson, 'INVALID_SIGNATURE', 'The request signature is invalid. Found: ' . $sSignaturePass . ', Expecting: ' . clsString::toHash($sSignatureDate), __FILE__, __LINE__);
            }
        }
        else
        {
            return clsJson::setError($aJson, 'EXPIRED_SIGNATURE', 'The request signature has expired. Found: ' . $sSignatureDate . ', Expecting: ' . date('Ymd', strtotime('-2 Hours')), __FILE__, __LINE__);
        }
    }
    else
    {
        return clsJson::setError($aJson, 'UNKNOWN_SIGNATURE', 'No signature date/pass found.', __FILE__, __LINE__);
    }


    $xOutput = null;
    $sViewPath = null;


    // Validate view
    if($sUrl = clsPost::getText('_view') ?: clsPost::getText('view') ?: clsGet::getText(['core', 'view']))
    {
        if($sViewPath = clsUrl::getViewPath($sUrl, true))
        {
            $xOutput = include($sViewPath);

            if(is_array($xOutput)) // Treat as JSON output
            {
                clsJson::output($xOutput, false, false, DEBUG_MODE > 1);

                // header('Content-Type: application/json; charset=UTF-8');
                // echo clsArray::toJson($xOutput);
                // exit;
            }
            elseif(is_string($xOutput)) // Treat as HTML output
            {
                clsFile::output($xOutput, '.html');
            }
            elseif(headers_sent() || ob_get_length())
            {
                // Do nothing
                exit;
            }
            else
            {
                $aJson = clsJson::setError($aJson, 'INVALID_OUTPUT', 'No output found from view: ' . clsFile::getRelativePath($sViewPath, false, true), __FILE__, __LINE__);
            }
        }
        else
        {
            $aJson = clsJson::setError($aJson, 'UNKNOWN_VIEW', 'Unknown view: ' . $sUrl, __FILE__, __LINE__);
        }
    }
    else
    {
        $aJson = clsJson::setError($aJson, 'INVALID_VIEW', 'No view specified', __FILE__, __LINE__);
    }

    clsJson::output($aJson, false, false, DEBUG_MODE > 1);
