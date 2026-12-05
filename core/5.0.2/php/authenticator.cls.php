<?php

require_once(CORE_PATH . '/php/external/qrcode/qrlib.php');

// HelperFunctions for MFA 
class clsAuthenticator
{
    /**
     * Decode a Base32 encoded secret to binary format
     * 
     * Converts a Base32 encoded MFA secret (as used by authenticator apps)
     * into its binary representation for further processing.
     * 
     * @param string $sSecret Base32 encoded secret string
     * @return string Binary decoded secret
     */
    public static function decodeSecret(string $sSecret): string
    {
        $sAlphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $sSecret = strtoupper(preg_replace('/[^A-Z2-7]/i', '', $sSecret));
        $sBits = '';
        
        foreach (str_split($sSecret) as $sChar) {
            $iVal = strpos($sAlphabet, $sChar);
            if ($iVal !== false) {
                $sBits .= str_pad(decbin($iVal), 5, '0', STR_PAD_LEFT);
            }
        }

        $sResult = '';
        for ($i = 0; $i + 8 <= strlen($sBits); $i += 8) {
            $sResult .= chr(bindec(substr($sBits, $i, 8)));
        }

        return $sResult;
    }

    /**
     * Decrypt an encrypted MFA secret from the database
     * 
     * Uses AES-256-GCM to decrypt a previously encrypted secret.
     * Returns 'NOT_OK' on failure.
     * 
     * @param string $sSecretEncrypted Encrypted secret in format: iv:ciphertext:tag (all base64)
     * @param string $sHexKey          Encryption key in hexadecimal format
     * @return string Decrypted secret or 'NOT_OK' on failure
     */
    public static function decryptSecret(string $sSecretEncrypted, string $sHexKey): string 
    {
        $aParts = explode(':', $sSecretEncrypted);
        if (count($aParts) !== 3) {
            return 'NOT_OK';
        }

        [$sIvB64, $sCiphertextB64, $sTagB64] = $aParts;
        $sIv = base64_decode($sIvB64);
        $sCiphertextRaw = base64_decode($sCiphertextB64);
        $sTag = base64_decode($sTagB64);
        $sBinaryKey = hex2bin($sHexKey);

        $sPlaintext = openssl_decrypt(
            $sCiphertextRaw,
            'aes-256-gcm',
            $sBinaryKey,
            OPENSSL_RAW_DATA,
            $sIv,
            $sTag,
            ''
        );

        return ($sPlaintext !== false) ? $sPlaintext : 'NOT_OK';
    }

    /**
     * Encrypt an MFA secret for secure storage in the database
     * 
     * Uses AES-256-GCM encryption to securely store the MFA secret.
     * Returns encrypted data in format: iv:ciphertext:tag (all base64).
     * 
     * @param string $sSecret MFA secret to encrypt
     * @param string $sHexKey Encryption key in hexadecimal format
     * @return string Encrypted secret or 'NOT_OK' on failure
     */
    public static function encryptSecret(string $sSecret, string $sHexKey): string
    {
        $sIv = random_bytes(12); // Recommended IV length for GCM
        $sTag = '';
        $sBinaryKey = hex2bin($sHexKey);

        $sCiphertextRaw = openssl_encrypt(
            $sSecret,
            'aes-256-gcm',
            $sBinaryKey,
            OPENSSL_RAW_DATA,
            $sIv,
            $sTag,
            '',
            16
        );

        if ($sCiphertextRaw === false) {
            return 'NOT_OK';
        }

        return base64_encode($sIv) . ':' . base64_encode($sCiphertextRaw) . ':' . base64_encode($sTag);
    }

    /**
     * Generate HMAC-based One-Time Password (HOTP)
     * 
     * Creates a time-based one-time password using HMAC-SHA1 algorithm.
     * This is the core algorithm used by authenticator apps like Google Authenticator.
     * 
     * @param string $sKey      The decoded secret key (binary)
     * @param int    $iCounter  Time-based counter (typically current time / 30 seconds)
     * @param int    $iDigits   Number of digits in the generated code (default: 6)
     * @return string           The generated OTP code, zero-padded to specified length
     */
    public static function getHOTP(string $sKey, int $iCounter, int $iDigits = 6): string
    {
        $sBinCounter = pack('J', $iCounter); // 8 bytes (big-endian)
        $sHmac = hash_hmac('sha1', $sBinCounter, $sKey, true);
        $iOffset = ord($sHmac[19]) & 0x0F;
        $iCode = unpack('N', substr($sHmac, $iOffset, 4))[1] & 0x7FFFFFFF;
        $iOtp = $iCode % (10 ** $iDigits);
        
        return str_pad((string)$iOtp, $iDigits, '0', STR_PAD_LEFT);
    }

    /**
     * Generate a random 160-bit Base32 encoded secret for MFA
     * 
     * Creates a cryptographically secure random secret suitable for use with
     * authenticator apps like Google Authenticator, Microsoft Authenticator, etc.
     * 
     * @return string Base32 encoded 160-bit secret
     */
    public static function getRandomSecret(?string $sPrefix = null): string
    {
        $sRandomBytes = random_bytes(20); // 20 bytes = 160-bit sufficient for common authenticator apps

        $sAlphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $sBits = '';
        $sResult = '';

        for ($i = 0; $i < strlen($sRandomBytes); $i++) {
            $sBits .= str_pad(decbin(ord($sRandomBytes[$i])), 8, '0', STR_PAD_LEFT);
        }

        for ($i = 0; $i < strlen($sBits); $i += 5) {
            $sChunk = substr($sBits, $i, 5);
            if (strlen($sChunk) < 5) {
                $sChunk = str_pad($sChunk, 5, '0', STR_PAD_RIGHT);
            }
            $sResult .= $sAlphabet[bindec($sChunk)];
        }

        if(!empty($sPrefix) && is_string($sPrefix))
        {
            $sPrefix = preg_replace('/[^' . $sAlphabet . ']+/', '', strtoupper($sPrefix));
            $sResult = substr($sPrefix . $sResult, 0, strlen($sResult));
        }

        return $sResult;
    }

    /**
     * Generate a cryptographically secure random string
     * 
     * Creates a random string using alphanumeric characters (excluding 0, 1, O, I for clarity).
     * Useful for generating tokens, session IDs, or other random identifiers.
     * 
     * @param int $iLength Length of the string to generate (default: 16)
     * @return string Random alphanumeric string
     */
    public static function getRandomString(int $iLength = 16): string
    {
        $sCharacters = 'abcdefghijkmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ23456789';
        $iMaxIndex = strlen($sCharacters) - 1;
        $sResult = '';

        for ($i = 0; $i < $iLength; $i++) {
            $sResult .= $sCharacters[random_int(0, $iMaxIndex)];
        }

        return $sResult;
    }

    /**
     * Generate OTP Auth URL for authenticator apps
     * 
     * Creates the otpauth:// URL that can be encoded in a QR code for easy
     * setup with authenticator apps like Google Authenticator or Microsoft Authenticator.
     * 
     * @param string $sSecret      Base32 encoded MFA secret
     * @param string $sAccountName Account identifier (e.g., email or username)
     * @param string $sIssuer      Application/service name
     * @param int    $iDigits      Number of digits for OTP (default: 6)
     * @param int    $iPeriod      Time period in seconds (default: 30)
     * @return string OTP Auth URL
     */
    public static function getOtpAuthUrl(string $sSecret, string $sAccountName, string $sIssuer = '', int $iDigits = 6, int $iPeriod = 30): string
    {
        $sUrl = 'otpauth://totp/';

        if (!empty($sIssuer)) {
            $sUrl .= urlencode($sIssuer) . ':';
        }

        $sUrl .= urlencode($sAccountName);
        $sUrl .= '?secret=' . urlencode($sSecret);

        if (!empty($sIssuer)) {
            $sUrl .= '&issuer=' . urlencode($sIssuer);
        }

        if ($iDigits !== 6) {
            $sUrl .= '&digits=' . $iDigits;
        }

        if ($iPeriod !== 30) {
            $sUrl .= '&period=' . $iPeriod;
        }

        return $sUrl;
    }

    /**
     * Output QR code as PNG image
     * 
     * Generates and outputs a QR code containing the OTP Auth URL.
     * This function sends headers and image data directly to the browser.
     * Requires the phpqrcode library to be loaded.
     * 
     * @param string $sSecret      Base32 encoded MFA secret
     * @param string $sUserName    User identifier (e.g., email or username)
     * @param string $sAppName     Application/service name (default: 'MFA')
     * @param int    $iSize        QR code size (default: 6)
     * @param int    $iMargin      Margin around QR code (default: 2)
     * @return void
     */
    public static function outputQrCode(string $sSecret, string $sUserName, string $sAppName = 'MFA', int $iSize = 6, int $iMargin = 2): void
    {
        if (!class_exists('QRcode')) {
            die('QRcode library not loaded. Include qrlib.php first.');
        }
        
        $sOtpAuthUrl = self::getOtpAuthUrl($sSecret, $sUserName, $sAppName);
        
        header('Content-Type: image/png');
        QRcode::png($sOtpAuthUrl, false, QR_ECLEVEL_L, $iSize, $iMargin);
        exit;
    }

    /**
     * Generate QR code as base64 encoded data URL
     * 
     * Creates a QR code and returns it as a base64 data URL that can be
     * embedded directly in HTML img tags.
     * Requires the phpqrcode library to be loaded.
     * 
     * @param string $sSecret      Base32 encoded MFA secret
     * @param string $sUserName    User identifier (e.g., email or username)
     * @param string $sAppName     Application/service name (default: 'MFA')
     * @param int    $iSize        QR code size (default: 6)
     * @param int    $iMargin      Margin around QR code (default: 2)
     * @return string Base64 encoded data URL
     */
    public static function getQrCodeDataUrl(string $sSecret, string $sUserName, string $sAppName = 'MFA', int $iSize = 6, int $iMargin = 2): string 
    {
        if (!class_exists('QRcode')) {
            return '';
        }
        
        $sOtpAuthUrl = self::getOtpAuthUrl($sSecret, $sUserName, $sAppName);
        
        ob_start();
        QRcode::png($sOtpAuthUrl, false, QR_ECLEVEL_L, $iSize, $iMargin);
        $sImageData = ob_get_clean();
        
        return 'data:image/png;base64,' . base64_encode($sImageData);
    }

    /**
     * Verify a user-provided MFA code against the secret
     * 
     * Validates a time-based one-time password (TOTP) with configurable time window.
     * Allows for clock drift by checking adjacent time slots.
     * 
     * @param string $sSecret   Base32 encoded MFA secret
     * @param string $sUserCode Code provided by the user (6 digits)
     * @param int    $iWindow   Time window tolerance (0=strict, 1=±30s, 2=±60s)
     * @return bool True if code is valid, false otherwise
     */
    public static function verifyCode(string $sSecret, string $sUserCode, int $iWindow = 1): bool
    {
        // $iWindow indicates the time margin:
        // 0 = only current 30 sec time slot is valid
        // 1 = accepts previous, current and next time step (default)
        // 2 = accepts 5 slots (2 in past, 2 in future + current) - less secure
        
        $sKey = self::decodeSecret($sSecret);
        $iTimeStep = 30;
        $iDigits = 6;
        $iNowCounter = (int)floor(time() / $iTimeStep);
        $sUserCode = preg_replace('/\s+/', '', $sUserCode);

        for ($i = -$iWindow; $i <= $iWindow; $i++) {
            $sCalculated = self::getHOTP($sKey, $iNowCounter + $i, $iDigits);
            if (hash_equals($sCalculated, $sUserCode)) {
                return true;
            }
        }

        return false;
    }
}