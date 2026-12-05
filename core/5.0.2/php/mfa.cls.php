<?php

	// MFA (TOTP/Authenticator) helper. Wraps the core clsAuthenticator library and
	// provides the per-model on/off switches, per-user encrypted secret storage and
	// the HTML for the login MFA forms (code verification + optional setup).
	class clsMFA
	{
		// 256-bit AES key (as hex) derived from the application encryption secret.
		public static function getHexKey()
		{
			return bin2hex(hash('sha256', ENCRYPTION_PASS, true));
		}

		// Name shown inside the authenticator app.
		public static function getIssuer()
		{
			if(defined('MFA_ISSUER') && MFA_ISSUER)
			{
				return MFA_ISSUER;
			}

			if(defined('APPLICATION_NAME') && APPLICATION_NAME)
			{
				return APPLICATION_NAME;
			}

			return (parse_url(ROOT_URL, PHP_URL_HOST) ?: 'TinyCMS');
		}

		// Validate a plain password against the stored hash without logging in.
		public static function checkPassword(object $oResource, string $sPassword)
		{
			if($oResource && $sPassword)
			{
				return hash_equals($oResource->s('password'), clsString::toHash($sPassword));
			}

			return false;
		}

		// Has the user configured MFA?
		public static function hasSecret(object $oResource)
		{
			return ($oResource && !empty($oResource->s('mfa_secret')));
		}

		// Generate a new Base32 secret for setup.
		public static function generateSecret()
		{
			$sPrefix = (defined('MFA_PREFIX') ? MFA_PREFIX : '');
			return clsAuthenticator::getRandomSecret($sPrefix);
		}

		// Decrypt and return the user's Base32 secret (null when missing/corrupt).
		public static function getSecret(object $oResource)
		{
			if($oResource && ($sEncrypted = $oResource->s('mfa_secret')))
			{
				$sSecret = clsAuthenticator::decryptSecret($sEncrypted, static::getHexKey());

				if($sSecret && ($sSecret != 'NOT_OK'))
				{
					return $sSecret;
				}
			}

			return null;
		}

		// Encrypt and store a Base32 secret on the user record.
		public static function saveSecret(object $oResource, string $sSecret)
		{
			if($oResource && $sSecret)
			{
				$sClass = get_class($oResource);
				$sClass::doInstall(); // Ensure the mfa_secret column exists before writing

				$oResource->mergeData(['mfa_secret' => clsAuthenticator::encryptSecret($sSecret, static::getHexKey())]);
				return true;
			}

			return false;
		}

		// Remove the user's MFA configuration.
		public static function clearSecret(object $oResource)
		{
			if($oResource)
			{
				$oResource->mergeData(['mfa_secret' => null]);
				return true;
			}

			return false;
		}

		// Verify a user-provided code against the stored secret.
		public static function verify(object $oResource, string $sCode)
		{
			if($sSecret = static::getSecret($oResource))
			{
				return clsAuthenticator::verifyCode($sSecret, $sCode);
			}

			return false;
		}

		// HTML block: enter the authenticator code (mandatory step, not yet logged in).
		public static function getCodeFormPage(string $sWarning = '')
		{
			$sButtons = '<button class="web-button background-theme" type="submit">' . h('Verify') . '</button>';
			$sButtons .= '<button class="web-button" onclick="window.location.href=\'' . clsString::escapeJavascript(SELF_URL) . '\'; return false;" type="button">' . h('Cancel') . '</button>';

			return '
<div class="web-justified margin-top" id="account-mfa">
	<div class="web-centered max-width-300 w600-max-width-600 padding-20">
		<div class="web-block">
			<div class="block-title">' . h('Two-step verification') . '</div>
			<div class="block-content">' . ($sWarning ?: h('Enter the code from your authenticator app.')) . '</div>
			<div class="block-content">
				<form action="" class="resourceform" method="post" name="account-mfa">
					<input name="_form" type="hidden" value="account-mfa">
					<div class="resourcefield-row">
						<div class="resourcefield-columns">
							<div class="resourcefield-column">
								<div class="resourcefield-label">
									<div class="label">' . h('Authentication code') . '</div>
								</div>
							</div>
							<div class="resourcefield-column">
								<div class="resourcefield-input resourcefield-textfield-text">
									<div class="input"><input autocomplete="one-time-code" class="textfield textfield-text" inputmode="numeric" maxlength="6" name="code" pattern="[0-9]{6}" placeholder="' . h('123456') . '" required="required" type="text" value=""></div>
								</div>
							</div>
						</div>
					</div>
					<div class="resourceform-buttons">' . $sButtons . '</div>
				</form>
			</div>
		</div>
	</div>
</div>';
		}

		// HTML block: optional MFA setup (QR + manual key + verify), with a skip button.
		// "Skip" submits the same form with a skip flag; both paths complete the login.
		public static function getSetupFormPage(object $oResource, string $sSecret, string $sWarning = '')
		{
			$sQrDataUrl = clsAuthenticator::getQrCodeDataUrl($sSecret, $oResource->s('email'), static::getIssuer());

			$sQrHtml = '';

			if($sQrDataUrl)
			{
				$sQrHtml = '<div class="block-content web-justified"><img alt="' . h('QR code') . '" src="' . $sQrDataUrl . '"></div>';
			}

			$sButtons = '<button class="web-button background-theme" type="submit">' . h('Enable') . '</button>';
			$sButtons .= '<button class="web-button" formnovalidate="formnovalidate" name="skip" type="submit" value="1">' . h('Skip') . '</button>';

			return '
<div class="web-justified margin-top" id="account-mfa-setup">
	<div class="web-centered max-width-300 w600-max-width-600 padding-20">
		<div class="web-block">
			<div class="block-title">' . h('Set up two-step verification') . '</div>
			<div class="block-content">' . ($sWarning ?: h('Scan this QR code with your authenticator app.')) . '</div>
			' . $sQrHtml . '
			<div class="block-content">' . h('Or enter this key manually:') . '<br><strong>' . clsString::escapeHtml($sSecret) . '</strong></div>
			<div class="block-content">
				<form action="" class="resourceform" method="post" name="account-mfa-setup">
					<input name="_form" type="hidden" value="account-mfa-setup">
					<div class="resourcefield-row">
						<div class="resourcefield-columns">
							<div class="resourcefield-column">
								<div class="resourcefield-label">
									<div class="label">' . h('Authentication code') . '</div>
								</div>
							</div>
							<div class="resourcefield-column">
								<div class="resourcefield-input resourcefield-textfield-text">
									<div class="input"><input autocomplete="one-time-code" class="textfield textfield-text" inputmode="numeric" maxlength="6" name="code" pattern="[0-9]{6}" placeholder="' . h('123456') . '" required="required" type="text" value=""></div>
								</div>
							</div>
						</div>
					</div>
					<div class="resourceform-buttons">' . $sButtons . '</div>
				</form>
			</div>
		</div>
	</div>
</div>';
		}
	}
