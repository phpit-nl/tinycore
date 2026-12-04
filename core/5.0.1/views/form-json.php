<?php

    global $oForm, $aJson;


    $oForm = null;
    $oEntry = null;
    $bSignatureValid = null;
    $bTokenValid = null;


    $aJson = [
        'data' => [
            'alerts' => [],
            'javascripts' => [],
            'logs' => [],
            'styles' => [],
        ],
        'queries' => [],
        'status' => [
            'code' => 'FORM_PROCESSED',
            'error' => false,
            'file' => __FILE__,
            'http' => 200,
            'line' => __LINE__,
            'message' => 'FormEntry created successfully.',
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


    // Validate form
    if($sForm = clsPost::getText('_form') ?: clsPost::getText('form'))
    {
        if(is_numeric($sForm))
        {
            $oForm = oForm::getResourceById(intval($sForm));
        }
        elseif(is_string($sForm))
        {
            $oForm = oForm::getResourceByKey(trim($sForm));
        }
    }


    if(!$oForm)
    {
        return clsJson::setError($aJson, 'UNKNOWN_FORM', 'Unknown form.', __FILE__, __LINE__);
    }


    if($sMethod = clsPost::getUppercase('_method', 'PUT'))
    {
        if(!in_array($sMethod, ['DELETE', 'GET', 'PATCH', 'POST', 'PUT'])) // soft-delete, fetch, update, fetch (with POST data), create
        {
            $sMethod = 'PUT'; // Create New Entry
        }
    }


    // Validate token/signature
    if($oForm->requireToken())
    {
        if($sToken = clsPost::getText('_token') ?: clsPost::getText('token')) // Validate token
        {
            $bTokenValid = $oForm->validateToken($sToken);

            if(!$bTokenValid)
            {
                return clsJson::setError($aJson, 'INVALID_TOKEN', 'Invalid token.', __FILE__, __LINE__);
            }
            elseif(!$oForm->validateIP(true))
            {
                return clsJson::setError($aJson, 'INVALID_IP', 'Invalid IP address.', __FILE__, __LINE__);
            }
        }
        elseif(!$oForm->requireSignature())
        {
            return clsJson::setError($aJson, 'INVALID_TOKEN', 'Invalid token.', __FILE__, __LINE__);
        }
    }

    if($bTokenValid)
    {
        if($oForm->requireSignature())
        {
            if($sSignatureHash = clsPost::getText('_signature_pass')) // Validate Signature
            {
                if($sSignatureDate = clsPost::getDate('_signature_date'))
                {
                    $bSignatureValid = $oForm->validateSignature($sSignatureDate, $sSignatureHash);

                    if(!$bSignatureValid)
                    {
                        return clsJson::setError($aJson, 'INVALID_SIGNATURE', 'Invalid signature date/pass.', __FILE__, __LINE__);
                    }
                }
                else
                {
                    return clsJson::setError($aJson, 'INVALID_SIGNATURE_DATE', 'Missing date for signature validation.', __FILE__, __LINE__);
                }
            }
            else
            {
                return clsJson::setError($aJson, 'INVALID_SIGNATURE_PASS', 'Missing pass for signature validation.', __FILE__, __LINE__);
            }
        }

        if($oForm->requireCaptcha() && !$oForm->validateCaptcha(['_captcha']))
        {
            return clsJson::setError($aJson, 'INVALID_CAPTCHA', 'Captcha failed.', __FILE__, __LINE__);
        }
        elseif($oForm->requireHoneyPot() && !$oForm->validateHoneyPot(['_email']))
        {
            if(DEBUG_MODE)
            {
                return clsJson::setError([], 'TRIGGERED_HONEYPOT', 'Honeypot triggered.', __FILE__, __LINE__);
            }

            return $aJson; // Pretend success on honeypot triggered.
        }
    }


    if(in_array($sMethod, ['PUT'])) // Create FormEntry
    {
        if($oEntry = $oForm->saveEntry($_POST))
        {
            $aJson['status'] = [
                'code' => 'FORM_PROCESSED',
                'error' => false,
                'file' => __FILE__,
                'http' => 200,
                'line' => __LINE__,
                'message' => 'FormEntry created successfully.',
            ];

            $sJson['form'] = $oEntry->getRecordData();
        }
        else
        {
            return clsJson::setError($aJson, 'INVALID_ENTRY', 'Cannot create new entry.', __FILE__, __LINE__);
        }
    }
    elseif($sEntryCode = zForm::getEntryCode())
    {
        if(in_array($sMethod, ['PATCH'])) // Update FormEntry
        {
            if($oEntry = $oForm->updateEntry($_POST))
            {
                $aJson['status'] = [
                    'code' => 'FORM_PROCESSED',
                    'error' => false,
                    'file' => __FILE__,
                    'http' => 200,
                    'line' => __LINE__,
                    'message' => 'FormEntry updated successfully.',
                ];

                $sJson['form'] = $oEntry->getRecordData();
            }
            else
            {
                return clsJson::setError($aJson, 'INVALID_ENTRY', 'Cannot update entry.', __FILE__, __LINE__);
            }
        }
        elseif(in_array($sMethod, ['DELETE'])) // Delete FormEntry
        {
            if($oEntry = $oForm->deleteEntry($_POST))
            {
                $aJson['status'] = [
                    'code' => 'FORM_PROCESSED',
                    'error' => false,
                    'file' => __FILE__,
                    'http' => 200,
                    'line' => __LINE__,
                    'message' => 'FormEntry deleted successfully.',
                ];

                $sJson['form'] = $oEntry->getRecordData();
            }
            else
            {
                return clsJson::setError($aJson, 'INVALID_ENTRY', 'Cannot delete entry.', __FILE__, __LINE__);
            }
        }
        elseif(in_array($sMethod, ['GET', 'POST'])) // Fetch FormEntry
        {
            if($oEntry = $oForm->fetchEntry($_POST))
            {
                $aJson['status'] = [
                    'code' => 'FORM_PROCESSED',
                    'error' => false,
                    'file' => __FILE__,
                    'http' => 200,
                    'line' => __LINE__,
                    'message' => 'FormEntry fetched successfully.',
                ];

                $sJson['form'] = $oEntry->getRecordData();
            }
            else
            {
                return clsJson::setError($aJson, 'INVALID_ENTRY', 'Cannot fetch entry.', __FILE__, __LINE__);
            }
        }
        else
        {
            return clsJson::setError($aJson, 'INVALID_METHOD', 'Invalid method.', __FILE__, __LINE__);
        }
    }
    else
    {
        return clsJson::setError($aJson, 'INVALID_ENTRY', 'Cannot save data as entry.', __FILE__, __LINE__);
    }

    clsJson::output($aJson);
