<?php

	/*
		Available payment methods:

		PAYMENT_AFTERPAY
		PAYMENT_BUCKAROO
		PAYMENT_CASH
		PAYMENT_CREDITCARD
		PAYMENT_COD
		PAYMENT_DIRECTEBANKING
		PAYMENT_IDEAL
		PAYMENT_INVOICE
		PAYMENT_MANUAL
		PAYMENT_MISTERCASH
		PAYMENT_PAYPAL
	*/

	class clsPaymentHandler
	{
		protected $aErrors = false;
		protected $aOrderRecord = false;
		protected $aOrderData = [];

		protected $sPaymentMethod = '';
		protected $aPaymentMethods = ['PAYMENT_AFTERPAY', 'PAYMENT_BUCKAROO', 'PAYMENT_CASH', 'PAYMENT_COD', 'PAYMENT_CREDITCARD', 'PAYMENT_DIRECTEBANKING', 'PAYMENT_IDEAL', 'PAYMENT_INVOICE', 'PAYMENT_MANUAL', 'PAYMENT_MISTERCASH', 'PAYMENT_PAYPAL'];
		protected $sPaymentStatus = '';
		protected $aPaymentStatusses = ['PAYMENT_AUTHORIZED', 'PAYMENT_CANCELLED', 'PAYMENT_COMPLETED', 'PAYMENT_EXPIRED', 'PAYMENT_FAILED', 'PAYMENT_PENDING', 'PAYMENT_REFUNDED'];
		protected $aGateways = ['ABNAMRO_PROFESSIONAL_IDEAL', 'FORTIS_PROFESSIONAL_IDEAL', 'FRIESLANDBANK_PROFESSIONAL_IDEAL', 'ING_PROFESSIONAL_IDEAL', 'MOLLIE_AFTERPAY', 'MOLLIE_BANCONTACT', 'MOLLIE_BUCKAROO', 'MOLLIE_CREDITCARD', 'MOLLIE_DIRECTEBANKING', 'MOLLIE_IDEAL', 'MOLLIE_MISTERCASH', 'MOLLIE_PROFESSIONAL_IDEAL', 'PAYPAL_CREDITCARD', 'PAYPAL_PAYPAL', 'RABOBANK_OMNIKASSA_AFTERPAY', 'RABOBANK_OMNIKASSA_BUCKAROO', 'RABOBANK_OMNIKASSA_CREDITCARD', 'RABOBANK_OMNIKASSA_IDEAL', 'RABOBANK_OMNIKASSA_MISTERCASH', 'RABOBANK_OMNIKASSA_PAYPAL', 'RABOBANK_PROFESSIONAL_IDEAL', 'SISOW_AFTERPAY', 'SISOW_BANCONTACT', 'SISOW_BUCKAROO', 'SISOW_CREDITCARD', 'SISOW_DIRECTEBANKING', 'SISOW_IDEAL', 'SISOW_MISTERCASH', 'SISOW_PAYPAL', 'TARGETPAY_AFTERPAY', 'TARGETPAY_BANCONTACT', 'TARGETPAY_BUCKAROO', 'TARGETPAY_CREDITCARD', 'TARGETPAY_DIRECTEBANKING', 'TARGETPAY_IDEAL', 'TARGETPAY_MISTERCASH', 'TARGETPAY_PAYPAL', 'TEST_AFTERPAY', 'TEST_BANCONTACT', 'TEST_BUCKAROO', 'TEST_CREDITCARD', 'TEST_DIRECTEBANKING', 'TEST_IDEAL', 'TEST_MISTERCASH'];
		protected $aGatewaySettings = false;

		protected $aTransactionRecord = false;
		protected $aTransactionData = [];
		protected $aTransactionSettings = [];
		protected $sTransactionStatus = [];

		public function __construct()
		{
		}

		public function getAuthorization()
		{
			if(empty($this->aOrderRecord))
			{
				$this->setError('ORDER_UNKNOWN', 'No order information was found.', __FILE__, __LINE__);
				return false;
			}

			if($this->hasAuthorization())
			{
				if($this->sPaymentMethod == 'PAYMENT_AFTERPAY')
				{
					$this->setError('AUTHORIZATION_FAILED', 'Authorization is not implemented yet for ' . $this->sPaymentMethod, __FILE__, __LINE__);
					return false;
				}
				elseif($this->sPaymentMethod == 'PAYMENT_BUCKAROO')
				{
					$this->setError('AUTHORIZATION_FAILED', 'Authorization is not implemented yet for ' . $this->sPaymentMethod, __FILE__, __LINE__);
					return false;
				}
				elseif($this->sPaymentMethod == 'PAYMENT_CASH')
				{
					// Always allow cash
					$this->sPaymentStatus = 'PAYMENT_PENDING';
					return true;
				}
				elseif($this->sPaymentMethod == 'PAYMENT_COD')
				{
					$fMaxPrice = 200.00;

					// Allow within NL and order price up to EUR 200
					if(is_array($this->aOrderData) && !empty($this->aOrderData['shipment']['country']) && ($this->aOrderData['shipment']['country'] == 'NL'))
					{
						if($this->aOrderRecord['order_price'] <= $fMaxPrice)
						{
							$this->sPaymentStatus = 'PAYMENT_PENDING';
							return true;
						}
						else
						{
							$this->setError('AUTHORIZATION_FAILED', 'Order price cannot exceed ' . number_format($fMaxPrice, 2, '.', '') . ' for ' . $this->sPaymentMethod, __FILE__, __LINE__);
							return false;
						}
					}
					else
					{
						$this->setError('AUTHORIZATION_FAILED', $this->sPaymentMethod . ' is only allowed for NL shipments.', __FILE__, __LINE__);
						return false;
					}
				}
				elseif($this->sPaymentMethod == 'PAYMENT_INVOICE')
				{
					// Allow for companies with VAT number
					if(is_array($this->aOrderData) && !empty($this->aOrderData['invoice']['company']) && !empty($this->aOrderData['invoice']['vat']) && !empty($this->aOrderData['invoice']['country']))
					{
						// Dutch companies MUST enter a "Chamber of Commerce" number.
						if(($this->aOrderData['invoice']['country'] != 'NL') || !empty($this->aOrderData['invoice']['coc']))
						{
							$this->sPaymentStatus = 'PAYMENT_PENDING';
							return true;
						}
						else
						{
							$this->setError('AUTHORIZATION_FAILED', $this->sPaymentMethod . ' requires a valid COC number for companies located in NL.', __FILE__, __LINE__);
							return false;
						}
					}
				}
				elseif($this->sPaymentMethod == 'PAYMENT_MANUAL')
				{
					$this->sPaymentStatus = 'PAYMENT_PENDING';
					return true;
				}
				else
				{
					$this->setError('AUTHORIZATION_FAILED', 'Authorization is not implemented yet for ' . $this->sPaymentMethod, __FILE__, __LINE__);
					return false;
				}
			}

			$this->setError('AUTHORIZATION_FAILED', 'No authorization implemented for ' . $this->sPaymentMethod . '.', __FILE__, __LINE__);
			return false;
		}

		public function getGateway()
		{
			return (empty($this->aTransactionSettings['name']) ? false : $this->aTransactionSettings['name']);
		}

		public function getGateways()
		{
			return $this->aGateways;
		}

		public function getPaymentMethod()
		{
			return $this->sPaymentMethod;
		}

		public function getPaymentMethods()
		{
			return $this->aPaymentMethods;
		}

		public function getPaymentStatus()
		{
			return $this->sPaymentStatus;
		}

		public function getTransactionStatus()
		{
			return $this->sTransactionStatus;
		}

		public function getPaymentStatusses()
		{
			return $this->aPaymentStatusses;
		}

		public function getTransaction($bRedirect = false)
		{
			if(empty($this->aOrderRecord))
			{
				$this->aErrors[] = ['code' => 'ORDER_UNKNOWN', 'message' => 'No order information was found.', 'file' => __FILE__, 'line' => __LINE__];
				return false;
			}

			if($this->hasTransaction())
			{

			}
			else
			{
				$this->aErrors[] = ['code' => 'TRANSACTION_FAILED', 'message' => 'No transaction required for ' . $this->sPaymentMethod . '.', 'file' => __FILE__, 'line' => __LINE__];
			}

			return false;
		}

		public function hasAuthorization($sPaymentMethod = false)
		{
			return in_array($sPaymentMethod ?: $this->sPaymentMethod, ['PAYMENT_AFTERPAY', 'PAYMENT_BUCKAROO', 'PAYMENT_CASH', 'PAYMENT_COD', 'PAYMENT_INVOICE', 'PAYMENT_MANUAL']);
		}

		public function hasTransaction($sPaymentMethod = false)
		{
			return in_array($sPaymentMethod ?: $this->sPaymentMethod, ['PAYMENT_CREDITCARD', 'PAYMENT_DIRECTEBANKING', 'PAYMENT_IDEAL', 'PAYMENT_MISTERCASH', 'PAYMENT_PAYPAL']);
		}

		public function isOrder($sOrderCode)
		{
			$sql = "SELECT `record_id` FROM `#_paymenthandler_orders` WHERE (`code` = '" . clsDatabase::escapeSql($sOrderNumber) . "') ORDER BY `record_id` DESC LIMIT 1";
			return clsDatabase::getValue($sql);
		}

		public function isTransaction($sTransactionCode)
		{
			$sql = "SELECT `record_id` FROM `#_paymenthandler_transactions` WHERE (`code` = '" . clsDatabase::escapeSql($sTransactionNumber) . "') ORDER BY `record_id` DESC LIMIT 1";
			return clsDatabase::getValue($sql);
		}

		public function resetData()
		{
			$this->aOrderRecord = false;
			$this->aOrderData = false;
			$this->sPaymentMethod = '';
			$this->sPaymentStatus = '';
			$this->sPaymentSubscription = '';
			$this->aTransactionRecord = false;
			$this->aTransactionData = false;
			$this->aTransactionSettings = false;
		}

		public function setData($aOrder, $sPaymentMethod = 'IDEAL')
		{
			$this->resetData();

			if(!is_array($aOrder) || !array_key_exists('code', $aOrder) || !array_key_exists('price', $aOrder) || !array_key_exists('data', $aOrder))
			{
				$this->setError('ORDER_INVALID', 'Invalid order: ' . clsArray::toJson($aOrder), __FILE__, __LINE__);
				return false;
			}

			if(empty($aOrder['code']))
			{
				clsDebug::quit('Invalid order ID: ' . $sOrderId, __FILE__, __LINE__);
			}

			if(!is_numeric($aOrder['price']) || ($aOrder['price'] < 1.00))
			{
				clsDebug::quit('Invalid order price: ' . number_format($aOrder['price'], 2, '.', ''), __FILE__, __LINE__);
			}

			if(!in_array($sPaymentMethod, $this->getPaymentMethods()))
			{
				$this->setError('PAYMENT_METHOD_INVALID', 'Unknown payment method ' . $sPaymentMethod, __FILE__, __LINE__);
				return false;
			}
			else
			{
				$sFilePath = '/settings/gateways/' . clsString::toSlug($sPaymentMethod) . '.php';

				if(is_file($sFilePath))
				{
					$this->aTransactionSettings = clsFile::load($sFilePath, ['aOrder' => $aOrder, 'sPaymentMethod' => $sPaymentMethod, 'oPaymentHandler' => $this]);

					// Validate settings
					if(is_array($this->aTransactionSettings))
					{
						if($this->validateGatewaySettings($this->aTransactionSettings))
						{
							// Settings ok
						}
						else
						{
							$this->setError('GATEWAY_INVALID', 'Invalid gateway settings for ' . $sPaymentMethod . ' (' . $sFilePath . ')', __FILE__, __LINE__);
							return false;
						}
					}
					else
					{
						$this->setError('GATEWAY_INVALID', 'Invalid gateway settings for ' . $sPaymentMethod . ' (' . $sFilePath . ')', __FILE__, __LINE__);
						return false;
					}
				}
				else
				{
					$this->setError('ORDER_INVALID', 'No configuration file found for ' . $sPaymentMethod . ' (' . $sFilePath . ')', __FILE__, __LINE__);
					return false;
				}
			}

			$sRecordHash = clsRandom::getCode(64);

			$sql = "INSERT INTO `#_paymenthandler_orders` SET
`record_created` = '" . clsDatabase::escapeSql(time()) . "',
`record_hash` = '" . clsDatabase::escapeSql($sRecordHash) . "',
`code` = '" . clsDatabase::escapeSql($aOrder['code']) . "',
`country_code` = '" . clsDatabase::escapeSql(empty($aOrder['country_code']) ? 'NL' : $aOrder['country_code']) . "',
`currency_code` = '" . clsDatabase::escapeSql(empty($aOrder['currency_code']) ? 'EUR' : $aOrder['currency_code']) . "',
`data` = " . clsDatabase::getQueryValue($aOrder['data'], true) . ",
`description` = '" . clsDatabase::escapeSql(empty($aOrder['description']) ? 'Bestelling ' . $aOrder['code'] : $aOrder['description']) . "',
`hash` = " . clsDatabase::getQueryValue(empty($aOrder['hash']) ? '' : $aOrder['hash'], true) . ",
`language_code` = '" . clsDatabase::escapeSql(empty($aOrder['language_code']) ? 'nl-nl' : $aOrder['language_code']) . "',
`payment_cancelled_code` = " . clsDatabase::getQueryValue($aOrder['payment_cancelled_code'], true) . ",
`payment_cancelled_url` = " . clsDatabase::getQueryValue($aOrder['payment_cancelled_url'], true) . ",
`payment_change_code` = " . clsDatabase::getQueryValue($aOrder['payment_change_code'], true) . ",
`payment_change_url` = " . clsDatabase::getQueryValue($aOrder['payment_change_url'], true) . ",
`payment_failed_code` = " . clsDatabase::getQueryValue($aOrder['payment_failed_code'], true) . ",
`payment_failed_url` = " . clsDatabase::getQueryValue($aOrder['payment_failed_url'], true) . ",
`payment_method` = " . clsDatabase::getQueryValue($aPaymentMethod) . ",
`payment_pending_code` = " . clsDatabase::getQueryValue($aOrder['payment_pending_code'], true) . ",
`payment_pending_url` = " . clsDatabase::getQueryValue($aOrder['payment_pending_url'], true) . ",
`payment_status` = 'PAYMENT_OPEN',
`payment_success_code` = " . clsDatabase::getQueryValue($aOrder['payment_success_code'], true) . ",
`payment_success_url` = " . clsDatabase::getQueryValue($aOrder['payment_success_url'], true) . ",
`price` = '" . clsDatabase::escapeSql($aOrder['price']) . "';";
			$iRecordId = clsDatabase::insert($sql);

			$sql = "SELECT * FROM `#_paymenthandler_orders` WHERE `record_id` = '" . $iRecordId . "' LIMIT 1;";
			$this->aOrderRecord = clsDatabase::getRecord($sql);
			$this->aOrderData = clsString::toArray($this->aOrderRecord['order_data']);
		}

		public function setDataByOrderNumber($sOrderNumber, $sOrderHash = false)
		{
			$this->resetData();

			if($sOrderHash === false)
			{
				$sql = "SELECT * FROM `#_paymenthandler_orders` WHERE (`order_number` = '" . clsDatabase::escapeSql($sOrderNumber) . "') ORDER BY `record_id` DESC LIMIT 1";
				$this->aOrderRecord = clsDatabase::getRecord($sql);
			}
			else
			{
				$sql = "SELECT * FROM `#_paymenthandler_orders` WHERE (`order_number` = '" . clsDatabase::escapeSql($sOrderNumber) . "') AND (`order_hash` = '" . clsDatabase::escapeSql($sOrderHash) . "') ORDER BY `record_id` DESC LIMIT 1";
				$this->aOrderRecord = clsDatabase::getRecord($sql);
			}

			if($this->aOrderRecord)
			{
				$this->aOrderData = clsString::toArray($this->aOrderRecord['order_data']);


				// Lookup payment information
				if(!empty($this->aOrderRecord['payment_method']) && in_array($this->aOrderRecord['payment_method'], $this->getPaymentMethods()))
				{
					$this->sPaymentMethod = $this->aOrderRecord['payment_method'];
					$this->sPaymentStatus = $this->aOrderRecord['payment_status'];
				}
				else
				{
					$this->setError('PAYMENT_METHOD_UNKOWN', 'Unknown payment method for order: #' . $this->aTransactionRecord['order_id'], __FILE__, __LINE__);
					return false;
				}


				// Lookup transaction information (if any?)
				$sql = "SELECT * FROM `#_paymenthandler_transactions` WHERE (`order_id` = '" . clsDatabase::escapeSql($this->aOrderRecord['record_id']) . "') ORDER BY `record_id` DESC LIMIT 1";
				$this->aTransactionRecord = clsDatabase::getRecord($sql);

				if($this->aTransactionRecord)
				{
					$this->aTransactionData = clsString::toArray($this->aTransactionRecord['transaction_data']);
					$this->sTransactionStatus = $this->aTransactionRecord['transaction_status'];
					$this->sTransactionSettings = $this->aTransactionRecord['transaction_settings'];
				}
				else
				{
					// $this->setError('TRANSACTION_UNKOWN', 'No transactions available for order: #' . $this->aOrderRecord['record_id'], __FILE__, __LINE__);
					// return false;
				}

				return true;
			}
			else
			{
				$this->setError('ORDER_UNKOWN', 'Unknown order: ' . $sOrderNumber, __FILE__, __LINE__);
				return false;
			}
		}

		public function setDataByTransactionNumber($sTransactionNumber, $sTransactionHash = false)
		{
			$this->resetData();

			if($sTransactionHash === false)
			{
				$sql = "SELECT * FROM `#_paymenthandler_transactions` WHERE (`transaction_number` = '" . clsDatabase::escapeSql($sTransactionNumber) . "') ORDER BY `record_id` DESC LIMIT 1";
				$this->aTransactionRecord = clsDatabase::getRecord($sql);
			}
			else
			{
				$sql = "SELECT * FROM `#_paymenthandler_transactions` WHERE (`transaction_number` = '" . clsDatabase::escapeSql($sTransactionNumber) . "') AND (`transaction_hash` = '" . clsDatabase::escapeSql($sTransactionHash) . "') ORDER BY `record_id` DESC LIMIT 1";
				$this->aTransactionRecord = clsDatabase::getRecord($sql);
			}

			if($this->aTransactionRecord)
			{
				$this->aTransactionData = clsString::toArray($this->aTransactionRecord['transaction_data']);
				$this->sTransactionStatus = $this->aTransactionRecord['transaction_status'];
				$this->aTransactionSettings = clsString::toArray($this->aTransactionRecord['transaction_settings']);


				// Lookup order information
				$sql = "SELECT * FROM `#_paymenthandler_orders` WHERE (`record_id` = '" . clsDatabase::escapeSql($this->aTransactionRecord['order_id']) . "') ORDER BY `record_id` DESC LIMIT 1";
				$this->aOrderRecord = clsDatabase::getRecord($sql);

				if($this->aOrderRecord)
				{
					$this->aOrderData = clsString::toArray($this->aOrderRecord['order_data']);
				}
				else
				{
					$this->setError('ORDER_UNKOWN', 'Unknown order: #' . $this->aTransactionRecord['order_id'], __FILE__, __LINE__);
					return false;
				}


				// Lookup payment information
				if(!empty($this->aOrderRecord['payment_method']) && in_array($this->aOrderRecord['payment_method'], $this->getPaymentMethods()))
				{
					$this->sPaymentMethod = $this->aOrderRecord['payment_method'];
					$this->sPaymentStatus = $this->aOrderRecord['payment_status'];
				}
				else
				{
					$this->setError('PAYMENT_METHOD_UNKOWN', 'Unknown payment method for order: #' . $this->aTransactionRecord['order_id'], __FILE__, __LINE__);
					return false;
				}
			}
			else
			{
				$this->setError('TRANSACTION_UNKOWN', 'Unknown transaction: ' . $sTransactionNumber . ($sTransactionHash ? ' (Hash: ' . $sTransactionHash . ')' : ''), __FILE__, __LINE__);
				return false;
			}
		}

		public function validateGatewaySettings($aGatewaySettings)
		{
			// Validate payment settings
			if(array_key_exists('subscription', $aGatewaySettings))
			{
				if(!in_array($aGatewaySettings['name'], $this->aGateways))
				{
					$this->setErrors('GATEWAY_INVALID', 'Invalid gateway: ' . $aGatewaySettings['name'], __FILE__, __LINE__);
					return false;
				}

				if(in_array($aGatewaySettings['name'], ['ABNAMRO_PROFESSIONAL_IDEAL', 'FORTIS_PROFESSIONAL_IDEAL', 'FRIESLANDBANK_PROFESSIONAL_IDEAL', 'ING_PROFESSIONAL_IDEAL', 'MOLLIE_PROFESSIONAL_IDEAL', 'RABOBANK_PROFESSIONAL_IDEAL']))
				{
					if(!array_key_exists('merchant_id', $aGatewaySettings) || empty($aGatewaySettings['merchant_id']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"merchant_id" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('sub_id', $aGatewaySettings) || !is_numeric($aGatewaySettings['sub_id']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"sub_id" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('test_mode', $aGatewaySettings) || !is_bool($aGatewaySettings['test_mode']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"test_mode" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('private_key_password', $aGatewaySettings) || empty($aGatewaySettings['private_key_password']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"private_key_password" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('private_key_file', $aGatewaySettings) || empty($aGatewaySettings['private_key_file']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"private_key_file" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('private_certificate_file', $aGatewaySettings) || empty($aGatewaySettings['private_certificate_file']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"private_certificate_file" is invalid.', __FILE__, __LINE__);
						return false;
					}
				}
				elseif(in_array($aGatewaySettings['name'], ['MOLLIE_AFTERPAY', 'MOLLIE_BANCONTACT', 'MOLLIE_BUCKAROO', 'MOLLIE_CREDITCARD', 'MOLLIE_DIRECTEBANKING', 'MOLLIE_IDEAL', 'MOLLIE_MISTERCASH', 'MOLLIE_PAYPAL']))
				{
					// Todo..
					$this->setErrors('GATEWAY_INVALID', 'Mollie API is not implemented yet...', __FILE__, __LINE__);
					return false;

					if(!array_key_exists('test_mode', $aGatewaySettings) || !is_bool($aGatewaySettings['test_mode']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"test_mode" is invalid.', __FILE__, __LINE__);
						return false;
					}
				}
				elseif(in_array($aGatewaySettings['name'], ['PAYPAL_CREDITCARD', 'PAYPAL_PAYPAL']))
				{
					if(!array_key_exists('email', $aGatewaySettings) || empty($aGatewaySettings['email']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"email" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('test_mode', $aGatewaySettings) || !is_bool($aGatewaySettings['test_mode']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"test_mode" is invalid.', __FILE__, __LINE__);
						return false;
					}
				}
				elseif(in_array($aGatewaySettings['name'], ['RABOBANK_OMNIKASSA_AFTERPAY', 'RABOBANK_OMNIKASSA_BANCONTACT', 'RABOBANK_OMNIKASSA_BUCKAROO', 'RABOBANK_OMNIKASSA_CREDITCARD', 'RABOBANK_OMNIKASSA_IDEAL', 'RABOBANK_OMNIKASSA_MISTERCASH', 'RABOBANK_OMNIKASSA_PAYPAL']))
				{
					if(!array_key_exists('refresh_token', $aGatewaySettings) || empty($aGatewaySettings['refresh_token']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"refresh_token" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('signing_key', $aGatewaySettings) || empty($aGatewaySettings['signing_key']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"signing_key" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('test_mode', $aGatewaySettings) || !is_bool($aGatewaySettings['test_mode']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"test_mode" is invalid.', __FILE__, __LINE__);
						return false;
					}
				}
				elseif(in_array($aGatewaySettings['name'], ['SISOW_AFTERPAY', 'SISOW_BANCONTACT', 'SISOW_BUCKAROO', 'SISOW_CREDITCARD', 'SISOW_DIRECTEBANKING', 'SISOW_IDEAL', 'SISOW_MISTERCASH', 'SISOW_PAYPAL']))
				{
					if(!array_key_exists('merchant_id', $aGatewaySettings) || empty($aGatewaySettings['merchant_id']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"merchant_id" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('merchant_key', $aGatewaySettings) || empty($aGatewaySettings['merchant_key']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"merchant_key" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('shop_id', $aGatewaySettings) || empty($aGatewaySettings['shop_id']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"shop_id" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('test_mode', $aGatewaySettings) || !is_bool($aGatewaySettings['test_mode']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"test_mode" is invalid.', __FILE__, __LINE__);
						return false;
					}
				}
				elseif(in_array($aGatewaySettings['name'], ['TARGETPAY_AFTERPAY', 'TARGETPAY_BANCONTACT', 'TARGETPAY_BUCKAROO', 'TARGETPAY_CREDITCARD', 'TARGETPAY_DIRECTEBANKING', 'TARGETPAY_IDEAL', 'TARGETPAY_MISTERCASH', 'TARGETPAY_PAYPAL']))
				{
					if(!array_key_exists('layout_code', $aGatewaySettings) || empty($aGatewaySettings['layout_code']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"layout_code" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('test_mode', $aGatewaySettings) || !is_bool($aGatewaySettings['test_mode']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"test_mode" is invalid.', __FILE__, __LINE__);
						return false;
					}
				}
				elseif(in_array($aGatewaySettings['name'], ['TEST_AFTERPAY', 'TEST_BANCONTACT', 'TEST_BUCKAROO', 'TEST_CREDITCARD', 'TEST_DIRECTEBANKING', 'TEST_IDEAL', 'TEST_MISTERCASH', 'TEST_PAYPAL']))
				{
					if(!array_key_exists('merchant_id', $aGatewaySettings) || empty($aGatewaySettings['merchant_id']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"merchant_id" is invalid.', __FILE__, __LINE__);
						return false;
					}

					if(!array_key_exists('test_mode', $aGatewaySettings) || !is_bool($aGatewaySettings['test_mode']))
					{
						$this->setErrors('PAYMENT_SETTING_INVALID', '"test_mode" is invalid.', __FILE__, __LINE__);
						return false;
					}
				}
				else
				{
					$this->setErrors('PAYMENT_SETTING_INVALID', 'Cannot validate settings for subscription: ' . $aGatewaySettings['name'], __FILE__, __LINE__);
					return false;
				}
			}
			else
			{
				$this->setErrors('GATEWAY_INVALID', 'Invalid gateway settings; No gate3way name found.', __FILE__, __LINE__);
				return false;
			}

			return true;
		}

		public function setError($sCode, $sMessage, $sFile, $iLine)
		{
			if(class_exists('clsDebug', false))
			{
				clsDebug::debug(($sCode ? $sCode . ': ' : '') . $sMessage, $sFile, $iLine);
			}

			$this->aErrors[] = ['code' => $sCode, 'message' => $sMessage . $sPaymentMethod, 'file' => $sFile, 'line' => $iLine];
		}

		public function setReportUrl($sReturnUrl)
		{

		}

		public function setReturnUrl($sReturnUrl)
		{

		}

		public function doTransaction()
		{

		}

		public function doReport()
		{

		}

		public function doReturn()
		{

		}

		public function createTables()
		{
			$sql = "CREATE TABLE IF NOT EXISTS `#_paymenthandler_logs` (
`record_id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
`record_created` VARCHAR(255) DEFAULT NULL,
`transaction_id` INT(11) UNSIGNED DEFAULT NULL,
`log` TEXT DEFAULT NULL,
PRIMARY KEY (`record_id`));";
			clsDatabase::execute($sql);


			$sql = "CREATE TABLE IF NOT EXISTS `#_paymenthandler_orders` (
`record_id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
`record_created` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
`record_hash` VARCHAR(255) DEFAULT NULL,
`code` VARCHAR(64) DEFAULT NULL,
`country_code` VARCHAR(2) DEFAULT 'NL',
`currency_code` VARCHAR(3) DEFAULT 'EUR',
`data` LONGTEXT DEFAULT NULL,
`description` LONGTEXT DEFAULT NULL,
`hash` VARCHAR(255) DEFAULT NULL,
`language_code` VARCHAR(5) DEFAULT 'nl-nl',
`payment_cancelled_code` TEXT DEFAULT NULL,
`payment_cancelled_url` VARCHAR(255) DEFAULT NULL,
`payment_change_code` TEXT DEFAULT NULL,
`payment_change_url` VARCHAR(255) DEFAULT NULL,
`payment_failed_code` TEXT DEFAULT NULL,
`payment_failed_url` VARCHAR(255) DEFAULT NULL,
`payment_method` VARCHAR(64) DEFAULT NULL,
`payment_pending_code` TEXT DEFAULT NULL,
`payment_pending_url` VARCHAR(255) DEFAULT NULL,
`payment_status` VARCHAR(64) DEFAULT NULL,
`payment_success_code` TEXT DEFAULT NULL,
`payment_success_url` VARCHAR(255) DEFAULT NULL,
`price` DECIMAL(10, 2) UNSIGNED DEFAULT NULL,
PRIMARY KEY (`record_id`));";
			clsDatabase::execute($sql);


			$sql = "CREATE TABLE IF NOT EXISTS `#_paymenthandler_transactions` (
`record_id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
`record_created` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
`record_hash` VARCHAR(255) DEFAULT NULL,
`order_id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
`code` VARCHAR(255) DEFAULT NULL,
`data` LONGTEXT DEFAULT NULL,
`date` INT(11) UNSIGNED DEFAULT NULL,
`description` VARCHAR(100) DEFAULT NULL,
`hash` VARCHAR(255) DEFAULT NULL,
`price` DECIMAL(10, 2) UNSIGNED DEFAULT NULL,
`settings` TEXT DEFAULT NULL,
`status` VARCHAR(32) DEFAULT NULL,
`url` VARCHAR(255) DEFAULT NULL,
PRIMARY KEY (`record_id`));";
			clsDatabase::execute($sql);
		}
	}
