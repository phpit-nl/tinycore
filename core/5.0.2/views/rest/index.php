<?php

    global $iRequestId, $aRequestMethod, $aRequestParams, $sRequestResource, $aRequestUri, $aJson;

    // CORS headers
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Authorization, Content-Type');

    if($_SERVER['REQUEST_METHOD'] === 'OPTIONS')
    {
        http_response_code(200);
        exit();
    }

    // REST Methods:
    // - GET: Retrieve resource
    // - POST: Retieve resource (with body)
    // - PUT: Create resource
    // - PATCH: Update resource
    // - DELETE: Delete resource

    // REST endpoints
    // >> /{action}
    // >> /actions
    // >> /{resource}
    // >> /{resource}/{id}
    // >> /{resource}/list
    // >> /resources

    // resource/id
    $iRequestId = null;
    $sRequestMethod = $_SERVER['REQUEST_METHOD'];
    $aRequestParams = $_POST ?: json_decode(file_get_contents('php://input'), true) ?: [];
    $sRequestResource = null; // Remove /rest/ from path
    $sRequestToken = clsBrowser::getToken(); // Remove /rest/ from path
    $sRequestUri = substr(SELF_PATH, 6); // Remove /rest/ from path
    $sRequestView = '';

    $aJson = [
        'data' => [],
        'logs' => [],
        'queries' => [],
        'request' => [
            'id' => $iRequestId,
            'method' => $sRequestMethod,
            'params' => $aRequestParams,
            'resource' => $sRequestResource,
            'token' => $sRequestToken,
            'uri' => $sRequestUri,
            'user' => null,
            'view' => $sRequestView,
        ],
    ];


    // Validate User & Token
    if($sRequestToken)
    {
        if(clsDatabase::isColumn(['#_users', 'rest_token']))
        {
            if($oUser = oUser::getResourceByParams(['filters' => ["`rest_token` = '" . clsDatabase::escapeUrl($sRequestToken) . "'", "`record_status` = '1'", "`role` = '@'"]]))
            {
                // Validate Signature
                $aJson['request']['user'] = $oUser->s('email');
            }
            else
            {
                return clsJson::setError($aJson, 500, 'Invalid Token.', __FILE__, __LINE__);
            }
        }
        else
        {
            return clsJson::setError($aJson, 500, 'Invalid Token.', __FILE__, __LINE__);
        }
    }
    else
    {
        return clsJson::setError($aJson, 500, 'Invalid Token.', __FILE__, __LINE__);
    }


    // Validate Endpoint
    if($aRequestUri = explode('/', trim($sRequestUri, '/')))
    {
        if(class_exists($aRequestUri[0], false)) // ResourceModel Exists?
        {
            if(!in_array($aRequestUri[0], oResource::getResourceClasses()))
            {
                return clsJson::setError($aJson, 403, 'Invalid resource "' . $aRequestUri[0] . '".', __FILE__, __LINE__);
            }

            $sRequestResource = $aRequestUri[0];

            if(($aRequestUri[1] ?? null) == 'list') // List resources
            {
                // List resources
                $sRequestView = $aRequestUri[0] . '.list.php';

                if(!is_file(__DIR__ . '/subviews/' . $sRequestView))
                {
                    $sRequestView = 'oresource.list.php';
                }
            }
            elseif(($sRequestMethod != 'PUT') && (empty($aRequestUri[1]) || !is_numeric($aRequestUri[1]) || ($aRequestUri[1] < 1))) // Resource ID missing
            {
                return clsJson::setError($aJson, 404, 'No resource ID was provided in URL.', __FILE__, __LINE__);
            }
            else
            {
                $iRequestId = intval($aRequestUri[1] ?? 0);

                // List resources
                $sRequestView = $aRequestUri[0] . '.' . strtolower($sRequestMethod) . '.php';

                if(!is_file(__DIR__ . '/subviews/' . $sRequestView))
                {
                    $sRequestView = 'oresource.' . strtolower($sRequestMethod) . '.php';
                }
            }
        }
        else
        {
            $sRequestView = clsString::toSlug($aRequestUri[0], '.') . '.php';
        
            if(!is_file(__DIR__ . '/subviews/' . $sRequestView))
            {
                return clsJson::setError($aJson, 404, 'No valid request URI was provided.', __FILE__, __LINE__);
            }
        }

        if($sRequestView && is_file(__DIR__ . '/subviews/' . $sRequestView))
        {
            $aJson['request']['id'] = $iRequestId;
            $aJson['request']['resource'] = $sRequestResource;
            $aJson['request']['view'] = $sRequestView;

            return clsFile::load(__DIR__ . '/subviews/' . $sRequestView);
        }
        else
        {
            return clsJson::setError($aJson, 404, 'No valid request URI was provided.', __FILE__, __LINE__);
        }
    }
    else
    {
        return clsJson::setError($aJson, 404, 'No valid request URI was provided.', __FILE__, __LINE__);
    }
