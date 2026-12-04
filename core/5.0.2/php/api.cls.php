<?php

class clsApi
{
    protected $sHost;
    protected $sUser;
    protected $sPass;
    protected $aResponse;
    protected $sToken;

    public function __construct($sHost, $sUser, $sPass, $bLogin = false)
    {
        $this->sHost = $sHost;
        $this->sUser = $sUser;
        $this->sPass = $sPass;

        if($bLogin && !$this->login())
        {
            clsDebug::quit('API ERROR: ' . $this->getError(), __FILE__, __LINE__);
        }
    }

    public function create($sResourceName, $aResourceData = [], $aParams = [])
    {
        $sRequestUrl = $this->sHost . '/api/' . $sResourceName;
        $aRequestData = [
            'data' => $aResourceData,
            'token' => $this->sToken,
        ];

        if($this->aResponse = clsJson::put($sRequestUrl, $aRequestData, $aParams))
        {
            if(empty($this->aResponse['status']) || !empty($this->aResponse['status']['error']))
            {
                return false;
            }
            else
            {
                return $this->aResponse['data'];
            }
        }

        return false;
    }

    // Delete a resource
    public function delete($sResourceName, $sResourceId, $aParams = [])
    {
        $sRequestUrl = $this->sHost . '/api/' . $sResourceName . '/' . $sResourceId;
        $aRequestData = [
            'token' => $this->sToken,
        ];

        if($this->aResponse = clsJson::gdeleteet($sRequestUrl, $aRequestData, $aParams))
        {
            if(empty($this->aResponse['status']) || !empty($this->aResponse['status']['error']))
            {
                return false;
            }
            else
            {
                return $this->aResponse['data'];
            }
        }

        return false;
    }

    public function getError()
    {
        if(!empty($this->aResponse['status']['error']))
        {
            return $this->aResponse['status']['description'];
        }

        return false;
    }

    public function getResponse()
    {
        if(!empty($this->aResponse))
        {
            return $this->aResponse;
        }

        return [];
    }

    public function getStatus()
    {
        if(!empty($this->aResponse['status']))
        {
            return $this->aResponse['status'];
        }

        return false;
    }

    // Get a list of resources
    public function list($sResourceName, $aParams = [])
    {
        $sRequestUrl = $this->sHost . '/api/' . $sResourceName;
        $aRequestData = [
            'filters' => (empty($aParams['filters']) ? null : '(' . implode(') AND (', $aParams['filters']) . ')'),
            'keys' => (empty($aParams['columns']) ? null : implode(';', $aParams['columns'])),
            'limit' => (empty($aParams['limit']) ? '10' : $aParams['limit']) . ';' . (empty($aParams['offset']) ? '0' : $aParams['offset']),
            'sort' => (empty($aParams['sort']) ? null : implode(';', $aParams['sort'])),
            'token' => $this->sToken,
        ];

        if($this->aResponse = clsJson::post($sRequestUrl, $aRequestData, $aParams))
        {
            if(empty($this->aResponse['status']) || !empty($this->aResponse['status']['error']))
            {
                return [];
            }
            else
            {
                return $this->aResponse['data'];
            }
        }

        return [];
    }

    // Login to the API and retrieve a token
    public function login($aParams = [])
    {
        $sRequestUrl = $this->sHost . '/api/login';
        $aRequestData = [
            'email' => $this->sUser,
            'password' => $this->sPass,
        ];

        if($this->aResponse = clsJson::post($sRequestUrl, $aRequestData, $aParams))
        {
            if(empty($this->aResponse['status']) || !empty($this->aResponse['status']['error']))
            {
                return false;
            }
            else
            {
                $this->sToken = $this->aResponse['data']['token'];
                return true;
            }
        }

        return false;
    }

    // Execute a query
    public function query($sQuery, $aParams = [])
    {
        $sRequestUrl = $this->sHost . '/api/query';
        $aRequestData = [
            'data' => [
                'query' => $sQuery,
            ],
            'token' => $this->sToken,
        ];

        if($this->aResponse = clsJson::get($sRequestUrl, $aRequestData, $aParams))
        {
            if(empty($this->aResponse['status']) || !empty($this->aResponse['status']['error']))
            {
                return false;
            }
            else
            {
                return $this->aResponse['data'];
            }
        }

        return false;
    }

    public function read($sResourceName, $sResourceId, $aParams = [])
    {
        $sRequestUrl = $this->sHost . '/api/' . $sResourceName . '/' . $sResourceId;
        $aRequestData = [
            'token' => $this->sToken,
        ];

        if($this->aResponse = clsJson::get($sRequestUrl, $aRequestData, $aParams))
        {
            if(empty($this->aResponse['status']) || !empty($this->aResponse['status']['error']))
            {
                return false;
            }
            else
            {
                return $this->aResponse['data'];
            }
        }

        return false;
    }

    public function update($sResourceName, $sResourceId, $aResourceData = [], $aParams = [])
    {
        $sRequestUrl = $this->sHost . '/api/' . $sResourceName . '/' . $sResourceId;
        $aRequestData = [
            'data' => $aResourceData,
            'token' => $this->sToken,
        ];

        if($this->aResponse = clsJson::patch($sRequestUrl, $aRequestData, $aParams))
        {
            if(empty($this->aResponse['status']) || !empty($this->aResponse['status']['error']))
            {
                return false;
            }
            else
            {
                return $this->aResponse['data'];
            }
        }

        return false;
    }
}