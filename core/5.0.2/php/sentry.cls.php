<?php

class clsSentry {
    private static $sEnvironment = 'production';
    
    /**
     * Parse DSN to get endpoint details
     */
    public static function getDSN() {
        $sDsn = defined('SENTRY_DSN') ? SENTRY_DSN : getenv('SENTRY_DSN');

        if (empty($sDsn)) {
            clsDebug::quit('Sentry DSN not configured', __FILE__, __LINE__);
        }

        return $sDsn;
    }

    public static function getParsedDSN() {
        $sDsn = self::getDSN();
        
        if ($sDsn) {
            // DSN format: https://<key>@<host>/<project-id>
            $sPattern = '/^(https?):\/\/([^@]+)@([^\/]+)\/(.+)$/';
            if (preg_match($sPattern, $sDsn, $aMatches)) {
                return [
                    'scheme' => $aMatches[1],
                    'public_key' => $aMatches[2],
                    'host' => $aMatches[3],
                    'project_id' => $aMatches[4],
                    'store_endpoint' => $aMatches[1] . '://' . $aMatches[3] . '/api/' . $aMatches[4] . '/store/'
                ];
            }
        }
        
        return null;
    }

    public static function debug(string $sMessage, ?string $sFile = null, ?int $iLine = null, array $aContext = []) {

        if(self::getDebugMode())
        {
            $aPayload = self::buildPayload('info', $sMessage, $sFile, $iLine, $aContext);
            self::sendToSentry($aPayload);

            clsDebug::debug($sMessage, $sFile, $iLine);
        }
    }
    
    /**
     * Send error to Sentry
     */
    public static function error(string $sMessage, ?string $sFile = null, ?int $iLine = null, array $aContext = []) {
        $aPayload = self::buildPayload('error', $sMessage, $sFile, $iLine, $aContext);
        self::sendToSentry($aPayload);

        clsDebug::error($sMessage, $sFile, $iLine);
    }
     
    /**
     * Alias for error() to support exception objects
     */
    public static function exception(object $oException, array $aContext = []) {
        return self::error($oException, $oException->getFile(), $oException->getLine(), $aContext);
    }
    
    /**
     * Send notice to Sentry
     */
    public static function notice(string $sMessage, ?string $sFile = null, ?int $iLine = null, array $aContext = []) {
        $aPayload = self::buildPayload('info', $sMessage, $sFile, $iLine, $aContext);
        self::sendToSentry($aPayload);

        clsDebug::notice($sMessage, $sFile, $iLine);
    }
    
    /**
     * Send quit message to Sentry
     */
    public static function quit(array|string $sMessage, ?string $sFile = null, string|int|null $iLine = null, array|false $aContext = []) {
        $aPayload = self::buildPayload('fatal', $sMessage, $sFile, $iLine, $aContext);
        self::sendToSentry($aPayload);

        clsDebug::quit($sMessage, $sFile, $iLine);
    }
    
    /**
     * Send success message to Sentry
     */
    public static function success(string $sMessage, ?string $sFile = null, ?int $iLine = null, array $aContext = []) {
        $aPayload = self::buildPayload('info', $sMessage, $sFile, $iLine, $aContext);
        self::sendToSentry($aPayload);

        clsDebug::success($sMessage, $sFile, $iLine);
    }
    
    /**
     * Send warning to Sentry
     */

    public static function warning(string $sMessage, ?string $sFile = null, ?int $iLine = null, array $aContext = []) {
        $aPayload = self::buildPayload('warning', $sMessage, $sFile, $iLine, $aContext);
        self::sendToSentry($aPayload);

        clsDebug::warning($sMessage, $sFile, $iLine);
    }
    
    /**
     * Build Sentry payload
     */
    private static function buildPayload(string $sLevel, mixed $sMessage, array|string|null $sFile = null, ?int $iLine = null, array $aContext = []) {

        if(is_array($sFile)) {
            $aContext = $sFile;
            $sFile = null;
        }

        if($sFile && $iLine) {
            $aContext['file'] = $sFile;
            $aContext['line'] = $iLine;
        }

        $aPayload = [
            'event_id' => self::generateEventId(),
            'timestamp' => time(),
            'level' => $sLevel, // Error, Warning, Info
            'platform' => 'php',
            'sdk' => [
                'name' => 'TinyCMS',
                'version' => (defined('CORE_VERSION') ? CORE_VERSION : '-')
            ],
            'server_name' => gethostname(),
            'environment' => self::$sEnvironment,
            'extra' => $aContext
        ];
        
        // Handle exception objects
        if ($sMessage instanceof Exception || $sMessage instanceof Throwable) {
            $aPayload['exception'] = [
                'values' => [
                    [
                        'type' => get_class($sMessage),
                        'value' => $sMessage->getMessage(),
                        'stacktrace' => [
                            'frames' => self::getStacktraceFrames($sMessage)
                        ]
                    ]
                ]
            ];
            $aPayload['message'] = $sMessage->getMessage();
        } else {
            // Handle string messages
            $aPayload['message'] = is_string($sMessage) ? $sMessage : json_encode($sMessage);
            
            // Add stacktrace for non-exception messages using debug_backtrace
            $aPayload['stacktrace'] = [
                'frames' => self::getBacktraceFrames()
            ];
        }
        
        // Add request context if available
        if (!empty($_SERVER)) {
            $aPayload['request'] = [
                'url' => self::getCurrentUrl(),
                'method' => $_SERVER['REQUEST_METHOD'] ?? 'CLI',
                'headers' => self::getHeaders(),
                'env' => [
                    'REMOTE_ADDR' => $_SERVER['REMOTE_ADDR'] ?? null,
                    'SERVER_NAME' => $_SERVER['SERVER_NAME'] ?? null,
                    'SERVER_PORT' => $_SERVER['SERVER_PORT'] ?? null,
                    'ROOT_URL' => ROOT_URL,
                    'ROOT_PATH' => ROOT_PATH,
                    'CORE_PATH' => CORE_PATH,
                    'CORE_VERSION' => CORE_VERSION
                ]
            ];
        }
        
        // Add user context if available
        if (class_exists('clsUser')) {
            if (clsUser::getId()) {
                $aPayload['user'] = [
                    'id' => clsUser::getId(),
                    'email' => clsUser::getEmail(),
                    'language' => clsUser::getLanguage(),
                    'name' => clsUser::getName(),
                    'role' => clsUser::getRole()
                ];
            }
        }
        
        // Add moderator context if available
        if (class_exists('clsModerator')) {
            if (clsModerator::getId()) {
                $aPayload['moderator'] = [
                    'id' => clsModerator::getId(),
                    'email' => clsModerator::getEmail(),
                    'language' => clsModerator::getLanguage(),
                    'name' => clsModerator::getName(),
                    'role' => clsModerator::getRole()
                ];
            }
        }
        
        return $aPayload;
    }
    
    /**
     * Generate unique event ID
     */
    private static function generateEventId() {
        return str_replace('-', '', sprintf('%04x%04x%04x%04x%04x%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        ));
    }
    
    /**
     * Get stacktrace frames from exception
     */
    private static function getStacktraceFrames(object $oException) {
        $aFrames = [];
        $aTrace = $oException->getTrace();
        
        // Add the exception origin as first frame
        $aFrames[] = [
            'filename' => $oException->getFile(),
            'lineno' => $oException->getLine(),
            'function' => '{main}',
        ];
        
        // Add trace frames
        foreach ($aTrace as $aFrame) {
            $aFrames[] = [
                'filename' => $aFrame['file'] ?? '[internal]',
                'lineno' => $aFrame['line'] ?? 0,
                'function' => ($aFrame['class'] ?? '') . ($aFrame['type'] ?? '') . ($aFrame['function'] ?? ''),
            ];
        }
        
        return array_reverse($aFrames); // Sentry expects oldest first
    }
    
    /**
     * Get stacktrace frames from debug_backtrace for non-exception messages
     */
    private static function getBacktraceFrames() {
        $aFrames = [];
        $aBacktrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
        
        // Skip the first few frames (this function, buildPayload, and the calling function like error/warning/notice)
        $iSkipFrames = 0;
        foreach ($aBacktrace as $iIndex => $aFrame) {
            // Skip internal clsSentry methods
            if (isset($aFrame['class']) && $aFrame['class'] === 'clsSentry') {
                $iSkipFrames = $iIndex;
            } else {
                break;
            }
        }
        
        // Add backtrace frames
        for ($i = $iSkipFrames; $i < count($aBacktrace); $i++) {
            $aFrame = $aBacktrace[$i];
            
            $aFrames[] = [
                'filename' => $aFrame['file'] ?? '[internal]',
                'lineno' => $aFrame['line'] ?? 0,
                'function' => ($aFrame['class'] ?? '') . ($aFrame['type'] ?? '') . ($aFrame['function'] ?? ''),
            ];
        }
        
        return array_reverse($aFrames); // Sentry expects oldest first
    }
    
    /**
     * Get current URL
     */
    private static function getCurrentUrl() {
        if (php_sapi_name() === 'cli') {
            return 'cli';
        }
        
        $sProtocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $sHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
        $sUri = $_SERVER['REQUEST_URI'] ?? '/';
        
        return $sProtocol . '://' . $sHost . $sUri;
    }
    
    /**
     * Get request headers
     */
    private static function getHeaders() {
        $aHeaders = [];
        
        if (function_exists('getallheaders')) {
            $aHeaders = getallheaders();
        } else {
            foreach ($_SERVER as $sKey => $sValue) {
                if (strpos($sKey, 'HTTP_') === 0) {
                    $sHeader = str_replace(' ', '-', ucwords(str_replace('_', ' ', strtolower(substr($sKey, 5)))));
                    $aHeaders[$sHeader] = $sValue;
                }
            }
        }
        
        // Remove sensitive headers
        unset($aHeaders['Authorization'], $aHeaders['Cookie'], $aHeaders['X-Api-Key']);
        
        return $aHeaders;
    }
    
    /**
     * Send data to Sentry using clsHttp
     */
    private static function sendToSentry(array $aPayload) {

        $aDsn = self::getParsedDSN();

        try {
            $sEndpoint = $aDsn['store_endpoint'];
            
            // Build auth header (Sentry v7 format)
            $sAuthHeader = sprintf(
                'Sentry sentry_version=7, sentry_client=tinycms-sentry/1.0.0, sentry_key=%s, sentry_timestamp=%d',
                $aDsn['public_key'],
                time()
            );
            
            // Prepare JSON payload
            $sJsonPayload = json_encode($aPayload);
            
            // Send via clsHttp::post()
            // Note: clsHttp expects headers as array of strings in 'Name: Value' format
            $oResponse = clsHttp::post($sEndpoint, $sJsonPayload, [
                'headers' => [
                    'X-Sentry-Auth: ' . $sAuthHeader
                ]
            ]);
            
            // Parse response
            $aHeaders = clsHttp::getResponseHeaders($oResponse);
            $sBody = clsHttp::getResponseBody($oResponse);
            $iStatus = $aHeaders['status'] ?? 0;
            
            // Check response status
            if ($iStatus >= 200 && $iStatus < 300) {
                return true;
            } else {
                clsDebug::quit('Sentry API error (Status ' . $iStatus . '): ' . $sBody, __FILE__, __LINE__);
                return false;
            }
            
        } catch (Exception $oException) {
            clsDebug::quit('Failed to send to Sentry: ' . $oException->getMessage(), $oException->getFile(), $oException->getLine());
            return false;
        }
    }
    
    /**
     * Set environment name
     */
    public static function setEnvironment(string $sEnvironment) {
        self::$sEnvironment = $sEnvironment;
    }
}
