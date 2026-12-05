<?php

	class clsResourceList
	{
		protected $iRecordCount = null;
		protected $aRecords = null;
		protected $aSettings = null;

		public function __construct(array $aSettings = [])
		{
			$aDefaultSettings = [
				'add' => false,
				'bulkactions' => [],
				'checkboxes' => false, // Show a checkbox for each record (select many)
				'columns' => null, // What columns to show (in order)
				'content_language' => 'en-us', // Content Language
				'filters' => ["`record_status` IN ('1')"], // Core filters to apply
				'height' => 0, // Max height (creates a vertical scrollbar)
				'limit' => 50,
				'name' => 'resourcelist_' . clsRandom::getCode(32), // Unique name
				'offset' => 0,
				'radioboxes' => false, // Show a radiobox for each record (select one)
				'resource' => null, // Resource Class
				'row_class_callback' => null,
				'search' => 'popup', // Show search inline or use popup
				'search_filters' => ["`record_status` IN ('0', '1', '2')"], // Search filters to apply
				'search_sort' => [], // Search sort to apply
				'search_statuses' => [0, 1, 2],
				'sort' => [],
				'statuses' => clsDatabase::getStatusOptions(['1', '2', '0', '9']), // Show record status
				'system_language' => 'en-us', // System Language
				'title' => null,
				'tree' => false,
				'user' => clsUser::getId(),
			];

			$this->aSettings = array_merge($aDefaultSettings, $aSettings);

			if(empty($this->aSettings['resource']) || !is_string($this->aSettings['resource']))
			{
				clsDebug::quit('No resource was set for list ' . $this->aSettings['name'], __FILE__, __LINE__);
			}
			elseif(!class_exists($this->aSettings['resource'], false))
			{
				clsDebug::quit('Unknown resource "' . $this->aSettings['resource'] . '" for list ' . $this->aSettings['name'], __FILE__, __LINE__);
			}
		}

		public static function formatArray(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return (implode(', ', clsString::toArray($sColumnValue)) ?: '');
			}

			return '';
		}

		public static function formatArrayCount(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				$aValues = clsString::toArray($sColumnValue);
				return sizeof($aValues) . 'x';
			}

			return '0x';
		}

		public static function formatArrayValue(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue && !empty($aColumn['array_key']))
			{
				if($aValue = clsString::toArray($sColumnValue))
				{
					if(array_key_exists($aColumn['array_key'], $aValue))
					{
						return clsString::escapeHtml(strval($aValue[$aColumn['array_key']]));
					}
				}
			}

			return '';
		}

		public static function formatCount(object $oResourceList, array $aRecord, array $aColumn, ?string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if(!is_null($sColumnValue))
			{
				return strval($sColumnValue) . 'x';
			}

			return '';
		}

		public static function formatColor(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if(clsSyntax::isColor($sColumnValue))
				{
					return '<div style="padding: 3px 0px 0px 0px;"><span' . fa('fa-square', 30) . ' style="color: ' . $sColumnValue . ';"></span>' . clsString::escapeHtml($sColumnValue) . '</div>';
				}
			}

			return '';
		}

		public static function formatDate(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return clsDate::format($sColumnValue, 'd-m-Y');
			}

			return '';
		}

		public static function formatDateMonthYear(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return t(clsDate::format($sColumnValue, 'F'), null, 'date') . ' ' . clsDate::format($sColumnValue, 'Y');
			}

			return '';
		}

		public static function formatDateWeekday(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return clsDate::format($sColumnValue, 'd-m-Y') . ' (' . t(clsDate::format($sColumnValue, 'D'), null, 'date') . ')';
			}

			return '';
		}

		public static function formatDateTime(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return clsDateTime::format($sColumnValue, 'd-m-Y, H:i:s');
			}

			return '';
		}

		public static function formatDateTimeDate(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return clsDateTime::format($sColumnValue, 'd-m-Y');
			}

			return '';
		}

		public static function formatDateTimeTime(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return clsDateTime::format($sColumnValue, 'H:i:s');
			}

			return '';
		}

		public static function formatEmail(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return '<a href="mailto:' . clsString::escapeHtml($sColumnValue) . '" target="_blank">' . clsString::escapeHtml($sColumnValue) . '</a>';
			}

			return '';
		}

		public static function formatIcon(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				$sActionIcon = (empty($aColumn['icon']) ? $sColumnValue : $aColumn['icon']);
				$bDisplayIcon = empty($aColumn['icon_display']);

				if(!empty($aColumn['icon_display']) && is_callable($aColumn['icon_display']))
				{
					$bDisplayIcon = call_user_func($aColumn['icon_display'], $oResourceList, $aRecord, $aColumn, $sColumnValue, $iRecordIndex, $iLayer);
				}

				if($bDisplayIcon)
				{
					if(!empty($aColumn['url']))
					{
						$sActionUrl = $aColumn['url'];

						if(substr($sActionUrl, 0, 1) == '/')
						{
							$sActionUrl = VIEW_URL . $sActionUrl;
						}

						if((substr($sColumnValue, 0, 1) == '/') && (($sActionUrl == ROOT_URL) || ($sActionUrl == VIEW_URL))) // Relative URL
						{
							$sActionUrl .= $sColumnValue;
						}
						elseif(stripos($sActionUrl, '{value}') === false)
						{
							$sActionUrl .= clsString::escapeUrl($sColumnValue);
						}
						else
						{
							$sActionUrl = str_ireplace('{value}', clsString::escapeUrl($sColumnValue), $sActionUrl);
						}

						foreach($aRecord as $k => $v)
						{
							$sActionUrl = str_ireplace('{' . $k . '}', clsString::escapeUrl($v), $sActionUrl);
						}

						return '<a' . fa($sActionIcon, 40) . ' href="' . clsString::escapeHtml($sActionUrl) . '"' . (empty($aColumn['icon_title']) ? '' : ' title="' . clsString::escapeHtml($aColumn['icon_title']) . '"') . (empty($aColumn['icon_target']) ? '' : ' target="' . clsString::escapeHtml($aColumn['icon_target']) . '"') . '></a>';
					}
					elseif(!empty($aColumn['onclick']))
					{
						$sActionOnclick = $aColumn['onclick'];
						$sActionOnclick = str_replace('{value}', clsString::escapeJavascript($sColumnValue), $sActionOnclick);

						return '<div' . fa($sActionIcon, 40) . ' onclick="' . clsString::escapeHtml($sActionOnclick) . '"' . (empty($aColumn['icon_title']) ? '' : ' title="' . clsString::escapeHtml($aColumn['icon_title']) . '"') . '></div>';
					}
					elseif(clsString::startsWith($sColumnValue, 'https://') || clsString::startsWith($sColumnValue, 'http://'))
					{
						$sActionUrl = $sColumnValue;
						return '<a' . fa($sActionIcon, 40) . ' href="' . clsString::escapeHtml($sActionUrl) . '"' . (empty($aColumn['icon_title']) ? '' : ' title="' . clsString::escapeHtml($aColumn['icon_title']) . '"') . (empty($aColumn['icon_target']) ? ' target="_blank"' : ' target="' . clsString::escapeHtml($aColumn['icon_target']) . '"') . '></a>';
					}
					elseif(clsString::startsWith($sColumnValue, '/'))
					{
						$sActionUrl = VIEW_URL . $sColumnValue;
						return '<a' . fa($sActionIcon, 40) . ' href="' . clsString::escapeHtml($sActionUrl) . '"' . (empty($aColumn['icon_title']) ? '' : ' title="' . clsString::escapeHtml($aColumn['icon_title']) . '"') . (empty($aColumn['icon_target']) ? ' target="_blank"' : ' target="' . clsString::escapeHtml($aColumn['icon_target']) . '"') . '></a>';
					}
					else
					{
						return '<div' . fa($sActionIcon, 40) . '' . (empty($aColumn['icon_title']) ? '' : ' title="' . clsString::escapeHtml($aColumn['icon_title']) . '"') . '></div>';
					}
				}
			}

			return '';
		}

		public static function formatIconYesNo(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if(is_one($sColumnValue))
			{
				return '<div' . fa('fa-check', 40) . ' title="' . h('Yes') . '"></div>';
			}
			elseif(is_zero($sColumnValue))
			{
				return '<div' . fa('fa-times', 40) . ' title="' . h('No') . '"></div>';
			}
			elseif(is_two($sColumnValue))
			{
				return '<div' . fa('fa-question', 40) . ' title="' . h('Other') . '"></div>';
			}

			return '';
		}

		public static function formatInt(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if(!is_empty($sColumnValue))
			{
				return $sColumnValue;
			}

			return '';
		}

		public static function formatLanguage(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return '<div class="text text-' . $sColumnValue . '" title="' . h($sColumnValue, [], 'languages') . '" style="margin-left: 5px;">' . clsString::escapeHtml($sColumnValue) . '</div>';
			}

			return '';
		}

		public static function formatLanguageName(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if(!is_empty($sColumnValue))
			{
				return t($sColumnValue, [], 'languages');
			}

			return '';
		}

		public static function formatLowercase(object $oResourceList, array $aRecord, array $aColumn, mixed $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue && is_string($sColumnValue))
			{
				return clsString::toLowercase($sColumnValue);
			}

			return $sResult;
		}

		public static function formatMail(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			return static::formatEmail($oResourceList, $aRecord, $aColumn, $sColumnValue, $iRecordIndex, $iLayer);
		}

		public static function formatModerator(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue)
			{
				if($oModerator = oModerator::getResourceById($sColumnValue))
				{
					return $oModerator->s('name') . ' - ' . $oModerator->s('email');
				}
			}

			return $sResult;
		}

		public static function formatModeratorEmail(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue)
			{
				if($oModerator = oModerator::getResourceById($sColumnValue))
				{
					return $oModerator->s('email');
				}
			}

			return $sResult;
		}

		public static function formatModeratorName(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue)
			{
				if($oModerator = oModerator::getResourceById($sColumnValue))
				{
					return $oModerator->s('name');
				}
			}

			return $sResult;
		}

		public static function formatModeratorNameAndId(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue)
			{
				if($oModerator = oModerator::getResourceById($sColumnValue))
				{
					return $oModerator->s('name') . ', #' . $oModerator->getId();
				}
			}

			return $sResult;
		}

		public static function formatModeratorRole(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue)
			{
				if(is_numeric($sColumnValue))
				{
					if($oModerator = oModerator::getResourceById($sColumnValue))
					{
						return t('MODERATOR:' . $oModerator->s('role')) . ' (' . $oModerator->s('role') . ')';
					}
				}
				else
				{
					return t('MODERATOR:' . $sColumnValue) . ' (' . $sColumnValue . ')';
				}
			}

			return $sResult;
		}

		public static function formatPercentage(object $oResourceList, array $aRecord, array $aColumn, ?string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if(!is_null($sColumnValue))
			{
				if(array_key_exists('format_decimals', $aColumn) && is_numeric($aColumn['format_decimals']))
				{
					$sColumnValue = clsFloat::toText($sColumnValue, intval($aColumn['format_decimals']));
				}
				else
				{
					$sColumnValue = clsFloat::toText($sColumnValue);
				}

				return $sColumnValue . '%';
			}

			return '';
		}

		public static function formatPhone(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return '<a href="tel:' . clsString::escapeHtml('00' . clsString::toPhone($sColumnValue)) . '" target="_blank">' . clsString::escapeHtml(clsString::toPhone($sColumnValue, true)) . '</a>';
			}

			return '';
		}

		public static function formatRecordStatus(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			return t('RECORD_STATUS:' . $sColumnValue);
		}

		public static function formatText(object $oResourceList, array $aRecord, array $aColumn, array|string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if(is_strnum($sColumnValue))
			{
				return strval($sColumnValue);
			}
			elseif(is_array($sColumnValue))
			{
				return implode(', ', $sColumnValue);
			}

			return '';
		}

		public static function formatTime(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return clsTime::format($sColumnValue, 'H:i:s');
			}

			return '';
		}

		public static function formatTimestamp(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return clsDateTime::format($sColumnValue, 'd-m-Y, H:i:s');
			}

			return '';
		}

		public static function formatTimestampDate(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return clsDateTime::format($sColumnValue, 'd-m-Y');
			}

			return '';
		}

		public static function formatTimestampTime(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return clsDateTime::format($sColumnValue, 'H:i:s');
			}

			return '';
		}

		public static function formatTranslation(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				return t($sColumnValue);
			}

			return '';
		}

		public static function formatUcfirst(object $oResourceList, array $aRecord, array $aColumn, mixed $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue && is_string($sColumnValue))
			{
				return ucfirst($sColumnValue);
			}

			return $sResult;
		}

		public static function formatUcwords(object $oResourceList, array $aRecord, array $aColumn, mixed $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue && is_string($sColumnValue))
			{
				return ucwords($sColumnValue);
			}

			return $sResult;
		}

		public static function formatUrl(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if(clsString::startsWith($sColumnValue, ROOT_URL))
				{
					return '<a href="' . clsString::escapeHtml($sColumnValue) . '" target="_blank">' . clsString::escapeHtml(substr($sColumnValue, strlen(ROOT_URL))) . '</a>';
				}
				elseif(clsString::startsWith($sColumnValue, '/'))
				{
					return '<a href="' . clsString::escapeHtml(VIEW_URL . $sColumnValue) . '" target="_blank">' . clsString::escapeHtml($sColumnValue) . '</a>';
				}
				else
				{
					return '<a href="' . clsString::escapeHtml($sColumnValue) . '" target="_blank">' . clsString::escapeHtml($sColumnValue) . '</a>';
				}
			}

			return '';
		}

		public static function formatUser(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue)
			{
				if($oUser = oUser::getResourceById($sColumnValue))
				{
					return $oUser->s('name') . ' - ' . $oUser->s('email');
				}
			}

			return $sResult;
		}

		public static function formatUserEmail(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue)
			{
				if($oUser = oUser::getResourceById($sColumnValue))
				{
					return $oUser->s('email');
				}
			}

			return $sResult;
		}

		public static function formatUserName(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue)
			{
				if($oUser = oUser::getResourceById($sColumnValue))
				{
					return $oUser->s('name');
				}
			}

			return $sResult;
		}

		public static function formatUserRole(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue)
			{
				if(is_numeric($sColumnValue))
				{
					if($oUser = oUser::getResourceById($sColumnValue))
					{
						return t('USER:' . $oUser->s('role')) . ' (' . $oUser->s('role') . ')';
					}
				}
				else
				{
					return t('USER:' . $sColumnValue) . ' (' . $sColumnValue . ')';
				}
			}

			return $sResult;
		}

		public static function formatUppercase(object $oResourceList, array $aRecord, array $aColumn, mixed $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue && is_string($sColumnValue))
			{
				return clsString::toUppercase($sColumnValue);
			}

			return $sResult;
		}

		public static function formatUserNameAndId(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			$sResult = '';

			if($sColumnValue)
			{
				if($oUser = oUser::getResourceById($sColumnValue))
				{
					return $oUser->s('name') . ', #' . $oUser->getId();
				}
			}

			return $sResult;
		}

		public static function formatYesNo(object $oResourceList, array $aRecord, array $aColumn, string $sColumnValue, int $iRecordIndex, int $iLayer = 0)
		{
			if($sColumnValue)
			{
				if(in_array(strval($sColumnValue), ['1', 'y', 'Y', 'yes', 'Yes', 'YES']))
				{
					return t('Yes');
				}
				elseif(in_array(strval($sColumnValue), ['2', 'm', 'M', 'maybe', 'Maybe', 'MAYBE']))
				{
					return t('Maybe');
				}
			}
			elseif(is_empty($sColumnValue)) // null or empty string
			{
				return '';
			}

			return t('No');
		}

		public function getAfter(array $aParams = [])
		{
			if(!empty($this->aSettings['after_callback']))
			{
				if(is_callable($this->aSettings['after_callback']))
				{
					if(!empty($this->aSettings['after_params']))
					{
						return call_user_func_array($this->aSettings['after_callback'], $this->aSettings['after_params']);
					}
					else
					{
						return call_user_func($this->aSettings['after_callback']);
					}
				}
				else
				{
					clsDebug::quit('Unknown callback function "' . $this->aSettings['after_callback'] . '"', __FILE__, __LINE__);
				}
			}
			elseif(!empty($this->aSettings['after_html']))
			{
				return $this->aSettings['after_html'];
			}
			elseif(!empty($this->aSettings['after']))
			{
				return $this->aSettings['after'];
			}

			return '';
		}

		public function getAppend(array $aParams = [])
		{
			if(!empty($this->aSettings['append_callback']))
			{
				if(is_callable($this->aSettings['append_callback']))
				{
					if(!empty($this->aSettings['append_params']))
					{
						return call_user_func_array($this->aSettings['append_callback'], $this->aSettings['append_params']);
					}
					else
					{
						return call_user_func($this->aSettings['append_callback']);
					}
				}
				else
				{
					clsDebug::quit('Unknown callback function "' . $this->aSettings['append_callback'] . '"', __FILE__, __LINE__);
				}
			}
			elseif(!empty($this->aSettings['append_html']))
			{
				return $this->aSettings['append_html'];
			}
			elseif(!empty($this->aSettings['append']))
			{
				return $this->aSettings['append'];
			}

			return '';
		}

		public function getBefore(array $aParams = [])
		{
			if(!empty($this->aSettings['before_callback']))
			{
				if(is_callable($this->aSettings['before_callback']))
				{
					if(!empty($this->aSettings['before_params']))
					{
						return call_user_func_array($this->aSettings['before_callback'], $this->aSettings['before_params']);
					}
					else
					{
						return call_user_func($this->aSettings['before_callback']);
					}
				}
				else
				{
					clsDebug::quit('Unknown callback function "' . $this->aSettings['before_callback'] . '"', __FILE__, __LINE__);
				}
			}
			elseif(!empty($this->aSettings['before_html']))
			{
				return $this->aSettings['before_html'];
			}
			elseif(!empty($this->aSettings['before']))
			{
				return $this->aSettings['before'];
			}

			return '';
		}

		protected function _getColumnData(array &$aColumn, array &$aRecord, int $iRecordIndex, ?int $iLayer = null)
		{
			$sColumnData = null;
			$iColumnDecimals = (empty($aColumn['decimals']) ? false : intval($aColumn['decimals']));
			$sColumnName = empty($aColumn['name']) ? '' : $aColumn['name'];
			$sColumnValue = null;

			if(!empty($aColumn['setting']))
			{
				if($oResource = call_user_func($this->aSettings['resource'] . '::getResourceById', $aRecord['record_id']))
				{
					$sColumnValue = $oResource->s($aColumn['setting']);
				}
			}
			elseif(array_key_exists($sColumnName, $aRecord))
			{
				$sColumnValue = $aRecord[$sColumnName];
			}

			if(!empty($aColumn['callback']) && is_callable($aColumn['callback']))
			{
				if($iLayer === null)
				{
					$sColumnData = call_user_func_array($aColumn['callback'], array($this, $aRecord, $aColumn, $sColumnValue, $iRecordIndex));
				}
				else
				{
					$sColumnData = call_user_func_array($aColumn['callback'], array($this, $aRecord, $aColumn, $sColumnValue, $iRecordIndex, $iLayer));
				}

				if(is_strnum($sColumnData))
				{
					return clsHtml::escapeHtml($sColumnData);
				}

				return '&nbsp;';
			}

			if(!is_empty($sColumnValue))
			{
				if(clsSyntax::isInt($sColumnValue))
				{
					// Detect date fields
					if(clsString::contains($sColumnName, 'datetime') && (strlen($sColumnValue) === 14)) // YYYYMMDDHHMMSS
					{
						return static::formatDateTime($this, $aRecord, $aColumn, $sColumnValue, $iRecordIndex);
					}
					elseif(clsString::contains($sColumnName, 'timestamp')) // Unix Timestamp
					{
						return static::formatTimestamp($this, $aRecord, $aColumn, $sColumnValue, $iRecordIndex);
					}
					elseif(clsString::contains($sColumnName, 'date') && (strlen($sColumnValue) === 8)) // YYYYMMDD
					{
						return static::formatDate($this, $aRecord, $aColumn, $sColumnValue, $iRecordIndex);
					}
					elseif(clsString::isEqual($sColumnName, 'phone'))
					{
						return static::formatPhone($this, $aRecord, $aColumn, $sColumnValue, $iRecordIndex);
					}
					elseif(clsString::contains($sColumnName, 'time') && ((strlen($sColumnValue) === 5) || (strlen($sColumnValue) === 6))) // (H)HMMSS
					{
						return static::formatTime($this, $aRecord, $aColumn, $sColumnValue, $iRecordIndex);
					}
					elseif(clsString::endsWith($sColumnName, '_checked') || clsString::endsWith($sColumnName, '_created') || clsString::endsWith($sColumnName, '_deleted') || clsString::endsWith($sColumnName, '_published') || clsString::endsWith($sColumnName, '_pulled') || clsString::endsWith($sColumnName, '_pushed') || clsString::endsWith($sColumnName, '_touched') || clsString::endsWith($sColumnName, '_updated')) // Unix Timestamp
					{
						return static::formatTimestamp($this, $aRecord, $aColumn, $sColumnValue, $iRecordIndex);
					}
					elseif(is_numeric($iColumnDecimals))
					{
						$sColumnData = clsFloat::toText($sColumnValue, $iColumnDecimals);
					}
					else
					{
						$sColumnData = $sColumnValue;
					}
				}
				elseif(clsSyntax::isFloat($sColumnValue))
				{
					$sColumnData = clsFloat::toText($sColumnValue, $iColumnDecimals);
				}
				elseif(clsSyntax::isJson($sColumnValue))
				{
					$sColumnData = clsString::escapeHtml(clsJson::toCsvstring($sColumnValue, ', '));
				}
				else
				{
					// Detect special data types
					if(clsString::isEqual($sColumnName, 'email') || clsString::contains($sColumnName, '_email'))
					{
						return static::formatEmail($this, $aRecord, $aColumn, $sColumnValue, $iRecordIndex);
					}
					elseif(clsString::isEqual($sColumnName, 'phone') || clsString::contains($sColumnName, '_phone'))
					{
						return static::formatPhone($this, $aRecord, $aColumn, $sColumnValue, $iRecordIndex);
					}
					elseif(clsString::isEqual($sColumnName, 'url') || clsString::contains($sColumnName, '_url'))
					{
						return static::formatUrl($this, $aRecord, $aColumn, $sColumnValue, $iRecordIndex);
					}

					$sColumnData = clsString::escapeHtml($sColumnValue);
				}
			}

			if((is_string($sColumnData) || is_numeric($sColumnData)) && not_empty($sColumnData))
			{
				return $sColumnData;
			}

			return '&nbsp;';
		}

		public function getDescription()
		{
			if(!empty($this->aSettings['description']))
			{
				return $this->aSettings['description'];
			}

			return '';
		}

		public function getFormData()
		{
			return ['settings' => $this->aSettings, 'hash' => clsArray::toHash($this->aSettings)];
		}

		public function getLegenda()
		{
			if(!empty($this->aSettings['legenda']))
			{
				return $this->aSettings['legenda'];
			}

			return '';
		}

		public function getPrepend(array $aParams = [])
		{
			if(!empty($this->aSettings['prepend_callback']))
			{
				if(is_callable($this->aSettings['prepend_callback']))
				{
					if(!empty($this->aSettings['prepend_params']))
					{
						return call_user_func_array($this->aSettings['prepend_callback'], $this->aSettings['prepend_params']);
					}
					else
					{
						return call_user_func($this->aSettings['prepend_callback']);
					}
				}
				else
				{
					clsDebug::quit('Unknown callback function "' . $this->aSettings['prepend_callback'] . '"', __FILE__, __LINE__);
				}
			}
			elseif(!empty($this->aSettings['prepend_html']))
			{
				return $this->aSettings['prepend_html'];
			}
			elseif(!empty($this->aSettings['prepend']))
			{
				return $this->aSettings['prepend'];
			}

			return '';
		}

		public function getSettings()
		{
			return $this->aSettings;
		}

		public function getTable()
		{
			if($this->aSettings['search'] == 'inline')
			{
				$sHtml = '<div class="resourcelist-table' . (empty($this->aSettings['height']) ? '' : ' resourcelist-scrollable') . '">' . $this->getTableHeader() . $this->getTableSearch() . $this->getTableBody() . $this->getTableFooter() . $this->getTableDebug() . '</div>' . $this->getTableSearchToggle() . $this->getTableButtonAdd();
			}
			elseif($this->aSettings['search'] == 'popup')
			{
				$sHtml = '<div class="resourcelist-table' . (empty($this->aSettings['height']) ? '' : ' resourcelist-scrollable') . '">' . $this->getTableHeader() . $this->getTableBody() . $this->getTableFooter() . $this->getTableDebug() . '</div>' . $this->getTableSearch() . $this->getTableSearchToggle() . $this->getTableButtonAdd();
			}
			else
			{
				$sHtml = '<div class="resourcelist-table' . (empty($this->aSettings['height']) ? '' : ' resourcelist-scrollable') . '">' . $this->getTableHeader() . $this->getTableBody() . $this->getTableFooter() . $this->getTableDebug() . $this->getTableButtonAdd() . '</div>';
			}

			return $sHtml;
		}

		public function getTableButtonAdd()
		{
			$sHtml = '';

			if(!empty($this->aSettings['add']))
			{
				$sAddUrl = VIEW_URL . '/resource/add?core[resource]=' . clsGet::getSlug(['core', 'resource']);

				if(is_string($this->aSettings['add']))
				{
					if(clsString::startsWith($this->aSettings['add'], '/'))
					{
						$sAddUrl = VIEW_URL . $this->aSettings['add'];
					}
					else
					{
						$sAddUrl = $this->aSettings['add'];
					}
				}

				$sHtml = '<div class="table-button-add" onclick="javascript: JS_WEBSITE.redirect(\'' . clsString::escapeHtml(clsString::escapeJavascript($sAddUrl)) . '\');" title="' . h('Add') . '"></div>';
			}

			return $sHtml;
		}

		public function getTableBody()
		{
			$iHeight = $this->getTableHeight();

			$iQueryLimit = $this->_getQueryLimit();
			$iQueryOffset = $this->_getQueryOffset();
			$iRecordCount = $this->getRecordCount();

			$sRecordLimit = t('Found {0} records.', [$iRecordCount]);

			if($iRecordCount > $iQueryLimit)
			{
				$iRecordStart = $iQueryOffset + 1;
				$iRecordEnd = $iQueryOffset + $iQueryLimit;

				if($iRecordCount < $iRecordEnd)
				{
					$iRecordEnd = $iRecordCount;
				}

				$sRecordLimit = t('Found {0} records. Showing record {1} to {2}.', [$iRecordCount, $iRecordStart, $iRecordEnd]);
			}

			$sHtml = '';
			$sHtml .= '<div class="table-body" data-limit="' . clsString::escapeHtml($sRecordLimit) . '" style="' . ($iHeight ? 'height: ' . $iHeight . 'px; ' : '') . 'min-width: 100%; width: ' . $this->getTableWidth() . 'px;">';

			if(empty($this->aSettings['tree']))
			{
				$sHtml .= $this->_getRecordList();
			}
			else
			{
				$sHtml .= $this->_getRecordTree();
			}

			$sHtml .= '</div>';


			return $sHtml;
		}

		public function getTableDebug()
		{
			$sHtml = '';

			if(DEBUG_MODE)
			{
				$sHtml .= '<div class="table-debug" style="min-width: 100%; width: ' . $this->getTableWidth() . 'px;"><div class="table-row"><div class="query">' . clsDatabase::formatQuery($this->getQuery(), true) . '</div></div></div>';
			}

			return $sHtml;
		}

		public function getTableFooter()
		{
			$sHtml = '<div class="table-footer" style="min-width: 100%; width: ' . $this->getTableWidth() . 'px;"><div class="table-row">';

			// Bulkactions
			$sHtml .= '<div class="resourcelist-bulkactions"><select name="bulkaction_method" onchange="javascript: JS_RESOURCELIST.setBulkactionValue(this);" title="' . h('What would you like to do with the selected records?') . '"><option value="">--- ' . h('Choose a bulkaction') . ' ---</option>';

			if($this->aSettings['bulkactions'])
			{
				foreach($this->aSettings['bulkactions'] as $aOption)
				{
					if(empty($aOption['roles']) || xUser::isRole($aOption['roles']))
					{
						$sInputType = '';

						if(!empty($aOption['type']) && in_array($aOption['type'], ['date', 'integer', 'select', 'text']))
						{
							if(!empty($aOption['options']))
							{
								$sInputType .= ' data-options="' . clsString::escapeHtml(json_encode($aOption['options'], JSON_UNESCAPED_UNICODE)) . '"';
							}

							$sInputType .= ' data-type="' . $aOption['type'] . '"';
						}

						$sHtml .= '<option value="' . clsString::escapeHtml($aOption['value']) . '"' . $sInputType . '>' . clsString::escapeHtml($aOption['label']) . '</option>';
					}
				}
			}

			$sHtml .= '</select>';
			$sHtml .= '<button' . fa('fa-chevron-right', 30) . ' name="bulkaction_button" onclick="javascript: JS_RESOURCELIST.postBulkaction(this);" title="' . h('Execute Bulkaction') . '" type="button"></button></div>';

			// Pagination
			$sHtml .= '<div class="resourcelist-pagination">' . $this->getTablePagination() . '</div>';

			// Debug toggle
			if(DEBUG_MODE)
			{
				$sHtml .= '<div class="resourcelist-debugging"><button' . fa('fa-wrench', 30) . ' onclick="javascript: jQuery(this).closest(\'.resourcelist\').toggleClass(\'resourcelist-debugging-toggled\');" title="' . h('Toggle Debugger') . '" type="button"></button></div>';
			}

			$sHtml .= '</div></div>';

			return $sHtml;
		}

		public function getTablePagination(int|false $iActiveIndex = false, bool $bRecordCount = false)
		{
			$sPaginationHtml = '';

			if($iRecordPerPage = $this->getRecordsPerPage())
			{
				$iRecordCount = $this->getRecordCount();
				$iPageCount = ceil($iRecordCount / $iRecordPerPage);

				if(true) // if($iPageCount > 1)
				{
					$sPaginationHtml = '<select name="pagination_index"><option value="">--- ' . h('Choose a page') . ' ---</option>';

					if($bRecordCount) // Show Record Count
					{
						for($i = 0; $i < $iPageCount; $i++)
						{
							$iRecordStart = ($i * $iRecordPerPage) + 1;
							$iRecordEnd = (($i + 1) * $iRecordPerPage - 1) + 1;
							$bSelected = ($iActiveIndex === false) ? false : ($iActiveIndex == $iPageCount);

							if($iRecordEnd > $iRecordCount)
							{
								$iRecordEnd = $iRecordCount;
							}

							$sPaginationHtml .= '<option' . ($bSelected ? ' selected="selected"' : '') . ' value="' . $i . '">' . h('Record {0} to {1}', [$iRecordStart, $iRecordEnd]) . '</option>';
						}
					}
					else // Show Page Count
					{
						for($i = 0; $i < $iPageCount; $i++)
						{
							$bSelected = ($iActiveIndex === false) ? false : ($iActiveIndex == $iPageCount);
							$sPaginationHtml .= '<option' . ($bSelected ? ' selected="selected"' : '') . ' value="' . $i . '">' . h('Page {0}', [$i + 1]) . '</option>';
						}
					}

					$sPaginationHtml .= '</select><button' . fa('fa-chevron-right', 30) . ' name="pagination_button" onclick="javascript: JS_RESOURCELIST.postPagination(this);" title="' . h('Load Page') . '" type="button"></button>';
				}
			}

			return $sPaginationHtml;
		}

		public function getTableHeader()
		{
			$sHtml = '';
			$sHtml .= '<div class="table-header" style="min-width: 100%; width: ' . $this->getTableWidth() . 'px;"><div class="table-row"><div class="table-columns">';

			if(!empty($this->aSettings['checkboxes']))
			{
				$sCheckboxValue = '';
				$sCheckboxId = clsString::toId($this->aSettings['name']) . '_records__all';

				$sHtml .= '
				<div class="table-column checkbox-column" style="width: 40px;"><div class="input"><input checked="checked" class="checkbox-input" id="' . $sCheckboxId . '" onchange="javascript: JS_RESOURCELIST.selectRows(this);" type="checkbox" value="' . clsString::escapeHtml($sCheckboxValue) . '"></div></div>';
			}
			elseif(!empty($this->aSettings['radioboxes']))
			{
				$sRadioboxValue = '';
				$sRadioboxId = clsString::toId($this->aSettings['name']) . '_record__none';

				$sHtml .= '
				<div class="table-column radiobox-column" style="width: 40px;"><div class="input"><input checked="checked" class="radiobox-input" id="' . $sRadioboxId . '" name="record" onchange="javascript: JS_RESOURCELIST.selectRows(this);" type="radio" value="' . clsString::escapeHtml($sRadioboxValue) . '"></div></div>';
			}
			elseif(!empty($this->aSettings['statuses']))
			{
				$sHtml .= '
				<div class="table-column" style="width: 40px;">&nbsp;</div>';
			}

			if($this->aSettings['columns'])
			{
				foreach($this->aSettings['columns'] as $i => $aColumn)
				{
					$sColumnClass = '';

					if(!empty($aColumn['class']) && is_string($aColumn['class']))
					{
						$sColumnClass .= ' ' . clsString::escapeHtml(trim($aColumn['class']));
					}

					if(array_key_exists('width', $aColumn) && empty($aColumn['width']))
					{
						// Hide column
					}
					elseif(array_key_exists('roles', $aColumn) && !empty($aColumn['roles']) && !in_array(xUser::getRole(), $aColumn['roles']))
					{
						// Hide column
					}
					elseif(!empty($aColumn['label']))
					{
						$sHtml .= '<div class="table-column' . $sColumnClass . '" style="width: ' . (intval($aColumn['width']) ?: 160) . 'px;"><div class="label">' . clsString::escapeHtml($aColumn['label']) . '</div></div>';
					}
					elseif(is_string($aColumn['label']))
					{
						$sHtml .= '<div class="table-column' . $sColumnClass . '" style="width: ' . (intval($aColumn['width']) ?: 160) . 'px;"><div class="label">&nbsp;</div></div>';
					}
					elseif(!empty($aColumn['icon']))
					{
						$sHtml .= '<div class="table-column icon' . $sColumnClass . '"' . fa($aColumn['icon'], 40) . ' style="padding: 0px; width: ' . (intval($aColumn['width']) ?: 160) . 'px;"' . (empty($aColumn['icon_title']) ? '' : ' title="' . clsString::escapeHtml($aColumn['icon_title']) . '"') . '></div>';
					}
					else
					{
						$sHtml .= '<div class="table-column' . $sColumnClass . '" style="width: ' . (intval($aColumn['width']) ?: 160) . 'px;"><div class="label">&nbsp;</div></div>';
					}
				}
			}

			$sHtml .= '</div></div></div>';

			return $sHtml;
		}

		protected function getTableHeight()
		{
			return $this->aSettings['height'] ?: 0;
		}

		protected function getTableSearch()
		{
			$sHtml = '';

/*
			if($this->aSettings['search'] == 'inline')
			{
				$sHtml .= '<div class="table-search table-search-inline" style="min-width: 100%; width: ' . $this->getTableWidth() . 'px;"><div class="table-row"><div class="table-columns">';

				if(!empty($this->aSettings['statuses']))
				{
					if(is_array($this->aSettings['statuses']))
					{
						$aSelectOptions = $this->aSettings['statuses'];
					}
					else
					{
						$aSelectOptions = clsDatabase::getStatusOptions([1, 2, 0, 9]);
					}

					$sFilter = '<div class="filter filter-toggle filter-checkboxes"' . fa('fa-filter', 40) . ' onclick="javascript: jQuery(this).toggleClass(\'filter-toggled\');"><div class="filter-data checkbox-options" onclick="javascript: event.stopPropagation();">';

					foreach($aSelectOptions as $iOptionIndex => $aOption)
					{
						$bChecked = in_array($aOption['value'], $this->aSettings['search_statuses'] ?: [0, 1, 2]);
						$bDisabled = !empty($aOption['disabled']);
						$sCheckboxId = 'filter_record_status__' . $iOptionIndex;

						$sFilter .= '<div class="checkbox-option" title="' . clsString::escapeHtml($aOption['label']) . '">';
						$sFilter .= '<div class="checkbox-input"><input' . ($bChecked ? ' checked="checked"' : '') . ($bDisabled ? ' disabled="disabled"' : '') . ' id="' . clsString::escapeHtml($sCheckboxId) . '" name="_filters[record_status][' . $iOptionIndex . ']" oninput="javascript: JS_RESOURCELIST.setFilter(this);" type="checkbox" value="' . clsString::escapeHtml($aOption['value']) . '"></div>';
						$sFilter .= '<div class="checkbox-text"><label for="' . clsString::escapeHtml($sCheckboxId) . '">' . clsString::escapeHtml($aOption['label']) . '</label></div>';
						$sFilter .= '</div>';
					}

					$sFilter .= '</div></div>';

					$sHtml .= '<div class="table-column" style="width: 40px;">' . $sFilter. '</div>';
				}
				elseif(!empty($this->aSettings['checkboxes']))
				{
					$sHtml .= '<div class="table-column checkbox-column" style="width: 40px;">&nbsp;</div>';
				}
				elseif(!empty($this->aSettings['radioboxes']))
				{
					$sHtml .= '<div class="table-column checkbox-column" style="width: 40px;">&nbsp;</div>';
				}

				if($this->aSettings['columns'])
				{
					foreach($this->aSettings['columns'] as $aColumn)
					{
						$sFilter = '';
						$aValues = ['min' => '', 'max' => '', 'include' => '', 'exclude' => '', 'value' => ''];
						$iColumnWidth = (intval($aColumn['width']) ?: 160);

						if(array_key_exists('roles', $aColumn) && !empty($aColumn['roles']) && !in_array(xUser::getRole(), $aColumn['roles']))
						{
							// Hide column
						}
						elseif(!empty($aColumn['filter']) && !empty($aColumn['name']))
						{
							$bFilterToggle = ($iColumnWidth < 60) || !empty($aColumn['filter_toggle']);

							if($aColumn['filter'] == 'checkboxes')
							{
								$aSelectOptions = [];

								if(!empty($aColumn['filter_options']) && is_array($aColumn['filter_options']))
								{
									$aSelectOptions = $aColumn['filter_options'];
								}

								if($bFilterToggle)
								{
									$sFilter = '<div class="filter filter-toggle filter-checkboxes"' . fa('fa-filter', 40) . ' onclick="javascript: jQuery(this).toggleClass(\'filter-toggled\');"><div class="filter-data checkbox-options" onclick="javascript: event.stopPropagation();">';
								}
								else
								{
									$sFilter = '<div class="filter filter-checkboxes"><div class="filter-data checkbox-options">';
								}

								foreach($aSelectOptions as $iOptionIndex => $aOption)
								{
									$bChecked = !empty($aOption['checked']);
									$bDisabled = !empty($aOption['disabled']);
									$sCheckboxId = 'filter_' . $aColumn['name'] . '__' . $iOptionIndex;

									$sFilter .= '<div class="checkbox-option" title="' . clsString::escapeHtml($aOption['label']) . '">';
									$sFilter .= '<div class="checkbox-input"><input' . ($bChecked ? ' checked="checked"' : '') . ($bDisabled ? ' disabled="disabled"' : '') . ' id="' . clsString::escapeHtml($sCheckboxId) . '" name="_filters[' . $aColumn['name'] . '][' . $iOptionIndex . ']" oninput="javascript: JS_RESOURCELIST.setFilter(this);" type="checkbox" value="' . clsString::escapeHtml($aOption['value']) . '"></div>';
									$sFilter .= '<div class="checkbox-text"><label for="' . clsString::escapeHtml($sCheckboxId) . '">' . (empty($aOption['html']) ? clsString::escapeHtml($aOption['label']) : $aOption['label']) . '</label></div>';
									$sFilter .= '</div>';
								}

								$sFilter .= '</div></div>';
							}
							elseif($aColumn['filter'] == 'date')
							{
								if($bFilterToggle)
								{
									$sFilter = '<div class="filter filter-toggle filter-date"' . fa('fa-filter', 40) . ' onclick="javascript: jQuery(this).toggleClass(\'filter-toggled\');"><div class="filter-data" onclick="javascript: event.stopPropagation();"><input name="_filters[' . $aColumn['name'] . '][min]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Min date') . '" title="' . h('Min') . '" type="date" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" placeholder="' . h('Max') . '" title="' . h('Max date') . '" type="date" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
								}
								else
								{
									$sFilter = '<div class="filter filter-date"><div class="filter-data"><input name="_filters[' . $aColumn['name'] . '][min]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Min date') . '" title="' . h('Min') . '" type="date" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Max') . '" title="' . h('Max date') . '" type="date" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
								}
							}
							elseif($aColumn['filter'] == 'datetime')
							{
								if($bFilterToggle)
								{
									$sFilter = '<div class="filter filter-toggle filter-date"' . fa('fa-filter', 40) . ' onclick="javascript: jQuery(this).toggleClass(\'filter-toggled\');"><div class="filter-data" onclick="javascript: event.stopPropagation();"><input name="_filters[' . $aColumn['name'] . '][min]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Min date') . '" title="' . h('Min') . '" type="date" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" placeholder="' . h('Max') . '" title="' . h('Max date') . '" type="date" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
								}
								else
								{
									$sFilter = '<div class="filter filter-date"><div class="filter-data"><input name="_filters[' . $aColumn['name'] . '][min]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Min date') . '" title="' . h('Min') . '" type="date" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Max') . '" title="' . h('Max date') . '" type="date" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
								}
							}
							elseif(in_array($aColumn['filter'], ['float', 'number']))
							{
								if($bFilterToggle)
								{
									$sFilter = '<div class="filter filter-toggle filter-number"' . fa('fa-filter', 40) . ' onclick="javascript: jQuery(this).toggleClass(\'filter-toggled\');"><div class="filter-data" onclick="javascript: event.stopPropagation();"><input name="_filters[' . $aColumn['name'] . '][min]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Min') . '" title="' . h('Min value') . '" type="text" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Max') . '" title="' . h('Max value') . '" type="text" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
								}
								else
								{
									$sFilter = '<div class="filter filter-number"><div class="filter-data"><input name="_filters[' . $aColumn['name'] . '][min]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Min') . '" title="' . h('Min value') . '" type="text" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Max') . '" title="' . h('Max value') . '" type="text" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
								}
							}
							elseif(in_array($aColumn['filter'], ['int', 'integer']))
							{
								if($bFilterToggle)
								{
									$sFilter = '<div class="filter filter-toggle filter-number"' . fa('fa-filter', 40) . ' onclick="javascript: jQuery(this).toggleClass(\'filter-toggled\');"><div class="filter-data" onclick="javascript: event.stopPropagation();"><input name="_filters[' . $aColumn['name'] . '][min]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Min') . '" title="' . h('Min value') . '" type="number" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Max') . '" title="' . h('Max value') . '" type="number" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
								}
								else
								{
									$sFilter = '<div class="filter filter-number"><div class="filter-data"><input name="_filters[' . $aColumn['name'] . '][min]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Min') . '" title="' . h('Min value') . '" type="number" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Max') . '" title="' . h('Max value') . '" type="number" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
								}
							}
							elseif(in_array($aColumn['filter'], ['select', 'select_any']))
							{
								$aSelectOptions = [];

								if(!empty($aColumn['filter_options']) && is_array($aColumn['filter_options']))
								{
									$aSelectOptions = $aColumn['filter_options'];
								}

								if($bFilterToggle)
								{
									$sFilter = '<div class="filter filter-toggle filter-select"' . fa('fa-filter', 40) . ' onclick="javascript: jQuery(this).toggleClass(\'filter-toggled\');"><div class="filter-data" onclick="javascript: event.stopPropagation();"><select name="_filters[' . $aColumn['name'] . '][value]" title="' . h('Selected values') . '">' . clsResourceField::getSelectOptions($aSelectOptions, $aValues['value']) . '</select></div></div>';
								}
								else
								{
									$sFilter = '<div class="filter filter-select"><div class="filter-data"><select name="_filters[' . $aColumn['name'] . '][value]" title="' . h('Selected values') . '">' . clsResourceField::getSelectOptions($aSelectOptions, $aValues['value']) . '</select></div></div>';
								}
							}
							elseif($aColumn['filter'] == 'text')
							{
								if($bFilterToggle)
								{
									$sFilter = '<div class="filter filter-toggle filter-text"' . fa('fa-filter', 40) . ' onclick="javascript: jQuery(this).toggleClass(\'filter-toggled\');"><div class="filter-data" onclick="javascript: event.stopPropagation();"><input name="_filters[' . $aColumn['name'] . '][include]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Include text') . '" title="' . h('Include text') . '" type="text" value="' . clsString::escapeHtml($aValues['include']) . '"><input name="_filters[' . $aColumn['name'] . '][exclude]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Exclude text') . '" title="' . h('Exclude') . '" type="text" value="' . clsString::escapeHtml($aValues['exclude']) . '"></div></div>';
								}
								else
								{
									$sFilter = '<div class="filter filter-text"><div class="filter-data"><input name="_filters[' . $aColumn['name'] . '][include]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Include text') . '" title="' . h('Include text') . '" type="text" value="' . clsString::escapeHtml($aValues['include']) . '"><input name="_filters[' . $aColumn['name'] . '][exclude]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Exclude text') . '" title="' . h('Exclude') . '" type="text" value="' . clsString::escapeHtml($aValues['exclude']) . '"></div></div>';
								}
							}
							elseif($aColumn['filter'] == 'time')
							{
								$aSelectOptions = [];

								for($i = 0; $i < 25; $i++)
								{
									$aSelectOptions[] = ['label' => (($i < 10) ? '0' : '') . $i . ':00', 'value' => (($i < 10) ? '0' : '') . $i . '00'];
								}

								if($bFilterToggle)
								{
									$sFilter = '<div class="filter filter-toggle filter-select"' . fa('fa-filter', 40) . ' onclick="javascript: jQuery(this).toggleClass(\'filter-toggled\');"><div class="filter-data" onclick="javascript: event.stopPropagation();"><select name="_filters[' . $aColumn['name'] . '][min]" title="' . h('Min time') . '">' . clsResourceField::getSelectOptions(array_unshift($aSelectOptions, ['label' => t('Min'), 'value' => '']), $aValues['min']) . '</select><select name="_filters[' . $aColumn['name'] . '][max]" title="' . h('Max time') . '">' . clsResourceField::getSelectOptions(array_unshift($aSelectOptions, ['label' => t('Max'), 'value' => '']), $aValues['max']) . '</select></div></div>';
								}
								else
								{
									$sFilter = '<div class="filter filter-select"><div class="filter-data"><select name="_filters[' . $aColumn['name'] . '][min]" title="' . h('Min time') . '">' . clsResourceField::getSelectOptions(array_unshift($aSelectOptions, ['label' => t('Min'), 'value' => '']), $aValues['min']) . '</select><select name="_filters[' . $aColumn['name'] . '][max]" title="' . h('Max time') . '">' . clsResourceField::getSelectOptions(array_unshift($aSelectOptions, ['label' => t('Max'), 'value' => '']), $aValues['max']) . '</select></div></div>';
								}
							}
							elseif($aColumn['filter'] == 'timestamp')
							{
								if($bFilterToggle)
								{
									$sFilter = '<div class="filter filter-toggle filter-date"' . fa('fa-filter', 40) . ' onclick="javascript: jQuery(this).toggleClass(\'filter-toggled\');"><div class="filter-data" onclick="javascript: event.stopPropagation();"><input name="_filters[' . $aColumn['name'] . '][min]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Min') . '" title="' . h('Min date') . '" type="date" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Max') . '" title="' . h('Max date') . '" type="date" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
								}
								else
								{
									$sFilter = '<div class="filter filter-date"><div class="filter-data"><input name="_filters[' . $aColumn['name'] . '][min]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Min') . '" title="' . h('Min date') . '" type="date" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" oninput="javascript: JS_RESOURCELIST.setFilter(this);" placeholder="' . h('Max') . '" title="' . h('Max date') . '" type="date" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
								}
							}
							else
							{
								clsDebug::quit('Unknown filter option: ' . $aColumn['filter'], __FILE__, __LINE__);
							}
						}

						if(!empty($aColumn['label']))
						{
							$sHtml .= '<div class="table-column" style="width: ' . $iColumnWidth . 'px;">' . $sFilter . '</div>';
						}
						elseif(is_string($aColumn['label']))
						{
							$sHtml .= '<div class="table-column" style="width: ' . $iColumnWidth . 'px;">&nbsp;</div>';
						}
						elseif(!empty($aColumn['icon']))
						{
							$sHtml .= '<div class="table-column" style="width: ' . $iColumnWidth . 'px;">&nbsp;</div>';
							// $sHtml .= '<div class="table-column"' . fa($aColumn['icon'], 40) . ' style="overflow: hidden; width: ' . $iColumnWidth . 'px;"' . (empty($aColumn['icon_title']) ? '' : ' title="' . clsString::escapeHtml($aColumn['icon_title']) . '"') . '>' . $sFilter . '</div>';
						}
						else
						{
							$sHtml .= '<div class="table-column" style="width: ' . $iColumnWidth . 'px;">' . $sFilter . '</div>';
						}
					}
				}

				$sHtml .= '</div></div></div>';
			}
			else
*/
			if($this->aSettings['search'] == 'popup')
			{
				$sHtml .= '<div class="table-search table-search-popup" onclick="javascript: JS_RESOURCELIST.toggleSearch(this);"><div class="filters" onclick="javascript: event.stopPropagation();">';

				$aGlobalSearchValues = ['min' => '', 'max' => '', 'include' => '', 'exclude' => '', 'value' => ''];

				if(!empty($_SESSION[$this->aSettings['resource']]['resourcelist']['filters']['search']))
				{
					$aGlobalSearchValues = $_SESSION[$this->aSettings['resource']]['resourcelist']['filters']['search'];
				}

				$sHtml .= '<div class="filter-label">' . h('Search') . '</div>';
				$sHtml .= '<div class="table-column"><div class="filter filter-text"><div class="filter-data"><input name="_search[include]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Include text') . '" title="' . h('Include text') . '" type="text" value="' . clsString::escapeHtml($aGlobalSearchValues['include']) . '"><input name="_search[exclude]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Exclude text') . '" title="' . h('Exclude') . '" type="text" value="' . clsString::escapeHtml($aGlobalSearchValues['exclude']) . '"></div></div></div>';
				$sHtml .= '<div class="filter-text" style="font-size: 80%; line-height: 20px; padding-left: 3px;"><i>Zoeken in alle beschikbare tekstvelden.</i></div>';

				if(!empty($this->aSettings['statuses']))
				{
					if(is_array($this->aSettings['statuses']))
					{
						$aSelectOptions = $this->aSettings['statuses'];
					}
					else
					{
						$aSelectOptions = clsDatabase::getStatusOptions([1, 2, 0, 9]);
					}

					$sFilter = '<div class="filter-label">' . h('Status') . '</div><div class="filter filter-checkboxes"><div class="filter-data checkbox-options">';

					foreach($aSelectOptions as $iOptionIndex => $aOption)
					{
						$bChecked = in_array($aOption['value'], $this->aSettings['search_statuses'] ?: [0, 1, 2]);
						$bDisabled = !empty($aOption['disabled']);
						$sCheckboxId = 'filter_record_status__' . $iOptionIndex;

						$sFilter .= '<div class="checkbox-option" title="' . clsString::escapeHtml($aOption['label']) . '">';
						$sFilter .= '<div class="checkbox-input"><input' . ($bChecked ? ' checked="checked"' : '') . ($bDisabled ? ' disabled="disabled"' : '') . ' id="' . clsString::escapeHtml($sCheckboxId) . '" name="_filters[record_status][' . $iOptionIndex . ']" type="checkbox" value="' . clsString::escapeHtml($aOption['value']) . '"></div>';
						$sFilter .= '<div class="checkbox-text"><label for="' . clsString::escapeHtml($sCheckboxId) . '">' . clsString::escapeHtml($aOption['label']) . '</label></div>';
						$sFilter .= '</div>';
					}

					$sFilter .= '</div></div>';

					$sHtml .= $sFilter;
				}

				if($this->aSettings['columns'])
				{
					foreach($this->aSettings['columns'] as $aColumn)
					{
						// FILTER
						$sFilter = '';
						$aValues = ['min' => '', 'max' => '', 'include' => '', 'exclude' => '', 'value' => ''];

						if(array_key_exists('roles', $aColumn) && !empty($aColumn['roles']) && !in_array(xUser::getRole(), $aColumn['roles']))
						{
							// Hide column
						}
						elseif(!empty($aColumn['filter']) && !empty($aColumn['name']))
						{
							$iColumnWidth = (intval($aColumn['width']) ?: 160);

							if(!empty($_SESSION[$this->aSettings['resource']]['resourcelist']['filters'][$aColumn['name']]))
							{
								$aValues = $_SESSION[$this->aSettings['resource']]['resourcelist']['filters'][$aColumn['name']];
							}

							if(in_array($aColumn['filter'], ['checkboxes', 'checkboxes_all', 'checkboxes_any']))
							{
								$aSelectOptions = [];

								if(!empty($aColumn['filter_options']) && is_array($aColumn['filter_options']))
								{
									$aSelectOptions = $aColumn['filter_options'];
								}

								$sFilter = '<div class="filter filter-checkboxes"><div class="filter-data checkbox-options">';

								foreach($aSelectOptions as $iOptionIndex => $aOption)
								{
									$bChecked = !empty($aOption['checked']);
									$bDisabled = !empty($aOption['disabled']);
									$sCheckboxId = 'filter_' . $aColumn['name'] . '__' . $iOptionIndex;

									$sFilter .= '<div class="checkbox-option" title="' . clsString::escapeHtml($aOption['label']) . '">';
									$sFilter .= '<div class="checkbox-input"><input' . ($bChecked ? ' checked="checked"' : '') . ($bDisabled ? ' disabled="disabled"' : '') . ' id="' . clsString::escapeHtml($sCheckboxId) . '" name="_filters[' . $aColumn['name'] . '][' . $iOptionIndex . ']" type="checkbox" value="' . clsString::escapeHtml($aOption['value']) . '"></div>';
									$sFilter .= '<div class="checkbox-text"><label for="' . clsString::escapeHtml($sCheckboxId) . '">' . (empty($aOption['html']) ? clsString::escapeHtml($aOption['label']) : $aOption['label']) . '</label></div>';
									$sFilter .= '</div>';
								}

								$sFilter .= '</div></div>';
							}
							elseif($aColumn['filter'] == 'date')
							{
								$sFilter = '<div class="filter filter-date"><div class="filter-data"><input name="_filters[' . $aColumn['name'] . '][min]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Min date') . '" title="' . h('Min') . '" type="date" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Max') . '" title="' . h('Max date') . '" type="date" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
							}
							elseif($aColumn['filter'] == 'datetime')
							{
								$sFilter = '<div class="filter filter-date"><div class="filter-data"><input name="_filters[' . $aColumn['name'] . '][min]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Min date') . '" title="' . h('Min') . '" type="date" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Max') . '" title="' . h('Max date') . '" type="date" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
							}
							elseif(in_array($aColumn['filter'], ['decimal', 'float', 'number']))
							{
								$sFilter = '<div class="filter filter-number"><div class="filter-data"><input name="_filters[' . $aColumn['name'] . '][min]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Min') . '" title="' . h('Min value') . '" type="text" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Max') . '" title="' . h('Max value') . '" type="text" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
							}
							elseif(in_array($aColumn['filter'], ['int', 'integer']))
							{
								$sFilter = '<div class="filter filter-number"><div class="filter-data"><input name="_filters[' . $aColumn['name'] . '][min]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Min') . '" title="' . h('Min value') . '" type="number" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Max') . '" title="' . h('Max value') . '" type="number" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
							}
							elseif(in_array($aColumn['filter'], ['select', 'select_any']))
							{
								$aSelectOptions = [];

								if(!empty($aColumn['filter_options']) && is_array($aColumn['filter_options']))
								{
									$aSelectOptions = $aColumn['filter_options'];
								}

								$sFilter = '<div class="filter filter-select"><div class="filter-data"><select name="_filters[' . $aColumn['name'] . '][value]" title="' . h('Selected values') . '">' . clsResourceField::getSelectOptions($aSelectOptions, $aValues['value']) . '</select></div></div>';
							}
							elseif($aColumn['filter'] == 'text')
							{
								$sFilter = '<div class="filter filter-text"><div class="filter-data"><input name="_filters[' . $aColumn['name'] . '][include]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Include text') . '" title="' . h('Include text') . '" type="text" value="' . clsString::escapeHtml($aValues['include']) . '"><input name="_filters[' . $aColumn['name'] . '][exclude]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Exclude text') . '" title="' . h('Exclude') . '" type="text" value="' . clsString::escapeHtml($aValues['exclude']) . '"></div></div>';
							}
							elseif($aColumn['filter'] == 'time')
							{
								$aSelectOptions = [];

								for($i = 0; $i < 25; $i++)
								{
									$aSelectOptions[] = ['label' => (($i < 10) ? '0' : '') . $i . ':00', 'value' => (($i < 10) ? '0' : '') . $i . '00'];
								}

								$sFilter = '<div class="filter filter-select"><div class="filter-data"><select name="_filters[' . $aColumn['name'] . '][min]" title="' . h('Min time') . '">' . clsResourceField::getSelectOptions(array_unshift($aSelectOptions, ['label' => t('Min'), 'value' => '']), $aValues['min']) . '</select><select name="_filters[' . $aColumn['name'] . '][max]" title="' . h('Max time') . '">' . clsResourceField::getSelectOptions(array_unshift($aSelectOptions, ['label' => t('Max'), 'value' => '']), $aValues['max']) . '</select></div></div>';
							}
							elseif($aColumn['filter'] == 'timestamp')
							{
								$sFilter = '<div class="filter filter-date"><div class="filter-data"><input name="_filters[' . $aColumn['name'] . '][min]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Min') . '" title="' . h('Min date') . '" type="date" value="' . clsString::escapeHtml($aValues['min']) . '"><input name="_filters[' . $aColumn['name'] . '][max]" onkeyup="javascript: JS_RESOURCELIST.postSearch(this);" placeholder="' . h('Max') . '" title="' . h('Max date') . '" type="date" value="' . clsString::escapeHtml($aValues['max']) . '"></div></div>';
							}
							else
							{
								clsDebug::quit('Unknown filter option: ' . $aColumn['filter'], __FILE__, __LINE__);
							}
						}

						if($sFilter)
						{
							if(!empty($aColumn['filter_label']))
							{
								$sHtml .= '<div class="filter-label">' . clsString::escapeHtml($aColumn['filter_label']) . '</div>';
							}
							elseif(!empty($aColumn['label']))
							{
								$sHtml .= '<div class="filter-label">' . clsString::escapeHtml($aColumn['label']) . '</div>';
							}
							else
							{
								$sHtml .= '<div class="filter-label">&nbsp;</div>';
							}

							$sHtml .= $sFilter;
						}


						// SORT
						if(!empty($aColumn['sort']) && !empty($aColumn['name']))
						{
							$sRadioboxId = clsString::toSlug($this->aSettings['name'] . '-' . $aColumn['name']);
							$bSortedAsc = false;
							$bSortedDesc = false;

							if(!empty($this->aSettings['sort']) && ($this->aSettings['sort'][0] == ($aColumn['name'] . ':ASC')))
							{
								$bSortedAsc = true;
							}
							elseif(!empty($this->aSettings['sort']) && ($this->aSettings['sort'][0] == ($aColumn['name'] . ':DESC')))
							{
								$bSortedDesc = true;
							}

							if(!empty($aColumn['filter']) && in_array($aColumn['filter'], ['date', 'datetime', 'float', 'number', 'int', 'integer', 'time', 'timestamp']))
							{
								$sHtml .= '<div class="sort"><div class="sort-data"><label class="icon"' . fa('fa-arrow-down-1-9', false) . ' for="' . $sRadioboxId . '-asc"></label><div class="input"><input' . ($bSortedAsc ? ' checked="checked"' : '') . ' id="' . $sRadioboxId . '-asc" name="_sort" type="radio" value="' . clsString::escapeHtml($aColumn['name']) . ':ASC"></div><label class="icon"' . fa('fa-arrow-down-9-1', false) . ' for="' . $sRadioboxId . '-desc"></label><div class="input"><input' . ($bSortedDesc ? ' checked="checked"' : '') . ' id="' . $sRadioboxId . '-desc" name="_sort" type="radio" value="' . clsString::escapeHtml($aColumn['name']) . ':DESC"></div></div></div>';
							}
							else
							{
								$sHtml .= '<div class="sort"><div class="sort-data"><label class="icon"' . fa('fa-arrow-down-a-z', false) . ' for="' . $sRadioboxId . '-asc"></label><div class="input"><input' . ($bSortedAsc ? ' checked="checked"' : '') . ' id="' . $sRadioboxId . '-asc" name="_sort" type="radio" value="' . clsString::escapeHtml($aColumn['name']) . ':ASC"></div><label class="icon"' . fa('fa-arrow-down-z-a', false) . ' for="' . $sRadioboxId . '-desc"></label><div class="input"><input' . ($bSortedDesc ? ' checked="checked"' : '') . ' id="' . $sRadioboxId . '-desc" name="_sort" type="radio" value="' . clsString::escapeHtml($aColumn['name']) . ':DESC"></div></div></div>';
							}
						}
					}
				}

				$sHtml .= '<div class="filter-button">';
				$sHtml .= '<button class="web-button background-theme" name="search_button" onclick="javascript: jQuery(this).closest(\'form\').find(\'.table-search-toggle\').addClass(\'background-red\'); JS_RESOURCELIST.postSearch(this);" type="button">' . h('Filter') . '</button>';
				$sHtml .= '<a class="web-button background-gray" href="' . clsString::escapeHtml(SELF_URL . '&core[search]=reset') . '">' . h('Filter Reset') . '</a>';
				$sHtml .= '<button class="web-button background-gray" onclick="javascript: JS_RESOURCELIST.toggleSearch(this);" type="button">' . h('Cancel') . '</button>';
				$sHtml .= '</div>';

				// $sHtml .= '<div class="table-search-close" onclick="javascript: JS_RESOURCELIST.toggleSearch(this);"></div>';
				$sHtml .= '</div></div>';
			}

			return $sHtml;
		}

		public function getTableSearchToggle()
		{
			$sBackgroundColor = '';

			if(!empty($this->aSettings['resource']) && !empty($_SESSION[$this->aSettings['resource']]))
			{
				if(!empty($_SESSION[$this->aSettings['resource']]['resourcelist']['filters']) || !empty($_SESSION[$this->aSettings['resource']]['resourcelist']['sort']))
				{
					$sBackgroundColor = ' background-red';
				}
			}

			$sHtml = '<div class="table-search-toggle' . $sBackgroundColor . '" onclick="javascript: JS_RESOURCELIST.toggleSearch(this);" title="' . h('Search & Filter') . '"></div>';

			return $sHtml;
		}

		protected function getTableWidth()
		{
			$iTableWidth = 32; // 1 pixel for border-left, 1 pixel for border-right, 17 pixels for vertical scrollbar, 10px for padding-right, 3 pixels for rounding errors

			if(!empty($this->aSettings['checkboxes']) || !empty($this->aSettings['radioboxes']) || !empty($this->aSettings['statuses']))
			{
				$iTableWidth += 40; // 40 pixels for checkbox,
			}

			if($this->aSettings['columns'])
			{
				foreach($this->aSettings['columns'] as $i => $aColumn)
				{
					if(!array_key_exists('width', $aColumn))
					{
						$iColumnWidth = 160;
					}
					elseif(array_key_exists('roles', $aColumn) && !empty($aColumn['roles']) && !in_array(xUser::getRole(), $aColumn['roles']))
					{
						$iColumnWidth = 0;
					}
					else
					{
						$iColumnWidth = intval($aColumn['width']) ?: 0;
					}

					$this->aSettings['columns'][$i]['width'] = $iColumnWidth;
					$iTableWidth += $iColumnWidth;
				}
			}

			return $iTableWidth;
		}

		public function getQuery()
		{
			$sResourceTable = $this->aSettings['resource']::getResourceTable();
			$sTranslationTable = $this->aSettings['resource']::getTranslationTable();

			if(empty($this->aSettings['columns']) || !is_array($this->aSettings['columns']))
			{
				clsDebug::quit('No columns defined. [RESOURCELIST:' . $this->aSettings['name'] . ']', __FILE__, __LINE__);
			}

			$sQueryColumns = $this->_getQueryColumns();
			$sQueryFilters = $this->_getQueryFilters();
			$iQueryLimit = $this->_getQueryLimit();
			$iQueryOffset = $this->_getQueryOffset();
			$sQuerySort = $this->_getQuerySort();

			if(!empty($this->aSettings['query']))
			{
				$sql = $this->aSettings['query'];

				// Add limit?
				if((strpos($sql, 'LIMIT') === false) && $iQueryLimit)
				{
					$sql = trim($sql, ';');
					$sql .= ($iQueryLimit ? " LIMIT " . $iQueryLimit . ($iQueryOffset ? " OFFSET " . $iQueryOffset : "") : "") . ";";
				}
			}
			elseif($sTranslationTable)
			{
				$sql = "SELECT " . $sQueryColumns . " FROM `" . clsDatabase::escapeName($sResourceTable) . "` AS `r`, `" . clsDatabase::escapeName($sTranslationTable) . "` AS `t` WHERE (`r`.`record_id` = `t`.`record_id`) AND (`t`.`record_language` = '" . clsDatabase::escapeSql($this->aSettings['content_language']) . "') AND " . $sQueryFilters . " ORDER BY " . $sQuerySort . ($iQueryLimit ? " LIMIT " . $iQueryLimit . ($iQueryOffset ? " OFFSET " . $iQueryOffset : "") : "") . ";";
			}
			else
			{
				$sql = "SELECT " . $sQueryColumns . " FROM `" . clsDatabase::escapeName($sResourceTable) . "` AS `r` WHERE " . $sQueryFilters . " ORDER BY " . ($sQuerySort ?: "`r`.`record_id` ASC") . ($iQueryLimit ? " LIMIT " . $iQueryLimit . ($iQueryOffset ? " OFFSET " . $iQueryOffset : "") : "") . ";";
			}

			return $sql;
		}

		protected function _getQueryColumns()
		{
			$sResourceTable = $this->aSettings['resource']::getResourceTable();
			$sTranslationTable = $this->aSettings['resource']::getTranslationTable();

			$sQueryColumns = "";
			$aColumnNames = [];

			if($this->aSettings['columns'])
			{
				foreach($this->aSettings['columns'] as $aColumn)
				{
					if(!empty($aColumn['name']) && !in_array($aColumn['name'], $aColumnNames))
					{
						$aColumnNames[] = $aColumn['name'];

						if(strpos($aColumn['name'], '.') !== false)
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`" . clsDatabase::escapeName($aColumn['name']) . "`";
						}
						elseif(clsDatabase::isColumn($sResourceTable, $aColumn['name']))
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`" . clsDatabase::escapeName($aColumn['name']) . "`";
						}
						elseif($sTranslationTable && clsDatabase::isColumn($sTranslationTable, $aColumn['name']))
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`t`.`" . clsDatabase::escapeName($aColumn['name']) . "`";
						}
						else
						{
							$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`" . clsDatabase::escapeName($aColumn['name']) . "`";
						}
					}
				}
			}

			if(!in_array('record_id', $aColumnNames))
			{
				$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`record_id`";
			}

			if(!empty($this->aSettings['statuses']) && !in_array('record_status', $aColumnNames))
			{
				$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`record_status`";
			}

			if(!empty($this->aSettings['tree']) && !in_array('record_parent', $aColumnNames))
			{
				$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`record_parent`";
			}

			if(!empty($this->aSettings['tree']) && !in_array('record_index', $aColumnNames))
			{
				$sQueryColumns .= ($sQueryColumns ? ", " : "") . "`r`.`record_index`";
			}

			return $sQueryColumns;
		}

		public function getQueryCount()
		{
			$sResourceTable = $this->aSettings['resource']::getResourceTable();
			$sTranslationTable = $this->aSettings['resource']::getTranslationTable();

			if(empty($this->aSettings['columns']) || !is_array($this->aSettings['columns']))
			{
				clsDebug::quit('No columns defined for list. [RESOURCELIST:' . $this->aSettings['name'] . ']', __FILE__, __LINE__);
			}

			$sQueryFilters = $this->_getQueryFilters();

			if($sTranslationTable)
			{
				$sql = "SELECT COUNT(`r`.`record_id`) AS `count` FROM `" . clsDatabase::escapeName($sResourceTable) . "` AS `r`, `" . clsDatabase::escapeName($sTranslationTable) . "` AS `t` WHERE (`r`.`record_id` = `t`.`record_id`) AND (`t`.`record_language` = '" . clsDatabase::escapeSql($this->aSettings['content_language']) . "') AND " . $sQueryFilters . ";";
			}
			else
			{
				$sql = "SELECT COUNT(`r`.`record_id`) AS `count` FROM `" . clsDatabase::escapeName($sResourceTable) . "` AS `r` WHERE " . $sQueryFilters . ";";
			}

			return $sql;
		}

		protected function _getQueryFilters()
		{
			$sResourceTable = $this->aSettings['resource']::getResourceTable();
			$sTranslationTable = $this->aSettings['resource']::getTranslationTable();

			$aQueryFilters = [];

			if(!empty($this->aSettings['search_filters']))
			{
				foreach($this->aSettings['search_filters'] as $sFilter)
				{
					$aQueryFilters[] = "(" . $sFilter . ")";
				}
			}

			if(!empty($this->aSettings['filters']))
			{
				foreach($this->aSettings['filters'] as $sFilter)
				{
					$aQueryFilters[] = "(" . $sFilter . ")";
				}
			}

			$sQueryFilters = implode(" AND ", $aQueryFilters) ?: "(1)";

			if($sTranslationTable)
			{
				$sQueryFilters = str_replace("`record_id`", "`r`.`record_id`", $sQueryFilters);
				$sQueryFilters = str_replace("`r`.`r`.`record_id`", "`r`.`record_id`", $sQueryFilters);
				$sQueryFilters = str_replace("`t`.`r`.`record_id`", "`t`.`record_id`", $sQueryFilters);
			}

			return $sQueryFilters;
		}

		protected function _getQueryLimit()
		{
			return max(0, intval($this->aSettings['limit']));
		}

		protected function _getQueryOffset()
		{
			return max(0, intval($this->aSettings['offset']));
		}

		protected function _getQuerySort()
		{
			$sResourceTable = $this->aSettings['resource']::getResourceTable();
			$sTranslationTable = $this->aSettings['resource']::getTranslationTable();

			$sQuerySort = "";
			$aColumnNames = [];
			$aSortColumns = [];

			if(!empty($this->aSettings['search_sort']))
			{
				$aSortColumns = array_merge($aSortColumns, $this->aSettings['search_sort']);
			}

			if(!empty($this->aSettings['sort']))
			{
				$aSortColumns = array_merge($aSortColumns, $this->aSettings['sort']);
			}

			foreach($aSortColumns as $sColumn)
			{
				$sColumnName = $sColumn;
				$bSortAscending = true;

				if(strpos($sColumn, ':'))
				{
					list($sColumnName, $sColumnSort) = explode(':', $sColumn);
					$bSortAscending = (strcasecmp(substr($sColumnSort, 0, 1), 'd') !== 0);
				}

				if(strpos($sColumnName, '.') !== false)
				{
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`" . clsDatabase::escapeName($sColumnName) . "`";
				}
				elseif(clsDatabase::isColumn($sResourceTable, $sColumnName))
				{
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`" . clsDatabase::escapeName($sColumnName) . "`";
				}
				elseif($sTranslationTable && clsDatabase::isColumn($sTranslationTable, $sColumnName))
				{
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`t`.`" . clsDatabase::escapeName($sColumnName) . "`";
				}
				else
				{
					$sQuerySort .= ($sQuerySort ? ", " : "") . "`" . clsDatabase::escapeName($sColumnName) . "`";
				}

				$sQuerySort .= " " . ($bSortAscending ? "ASC" : "DESC");
			}

			if(empty($this->aSettings['tree']))
			{
				$sQuerySort .= ($sQuerySort ? ", " : "") . "`r`.`record_id` ASC";
			}
			elseif(clsDatabase::isColumn($sResourceTable, 'record_parent'))
			{
				if(clsDatabase::isColumn($sResourceTable, 'record_index'))
				{
					$sQuerySort = "`r`.`record_parent` ASC, `r`.`record_index` ASC" . ($sQuerySort ? ", " . $sQuerySort : "");
				}
				else
				{
					$sQuerySort = "`r`.`record_parent` ASC" . ($sQuerySort ? ", " . $sQuerySort : "");
				}
			}
			elseif(clsDatabase::isColumn($sResourceTable, 'record_index'))
			{
				$sQuerySort = "`r`.`record_index` ASC" . ($sQuerySort ? ", " . $sQuerySort : "");
			}

			return $sQuerySort;
		}

		protected function _getRecordList()
		{
			$aRecords = $this->getRecords();
			$sHtml = '';

			foreach($aRecords as $iRecordIndex => $aRecord)
			{
				$sRecordStatus = '';

				if(!empty($this->aSettings['statuses']))
				{
					$sRecordStatus = ' record-status-1';

					if(array_key_exists('record_status', $aRecord) && is_numeric($aRecord['record_status']))
					{
						$sRecordStatus = ' record-status-' . $aRecord['record_status'];
					}
				}

				$sRowClass = '';

				if(!empty($this->aSettings['row_class_callback']) && is_callable($this->aSettings['row_class_callback']))
				{
					$sRowClass = call_user_func($this->aSettings['row_class_callback'], $aRecord, $iRecordIndex) ?: '';
				}

				$sHtml .= '
			<div class="table-row' . (empty($aRecord['record_id']) ? '' : ' record-' . $aRecord['record_id']) . (empty($aRecord['record_key']) ? '' : ' record-key-' . $aRecord['record_key']) . (empty($aRecord['row.class']) ? '' : ' ' . $aRecord['row.class']) . (empty($sRowClass) ? '' : ' ' . $sRowClass) . '">
				<div class="table-columns">';

				if(!empty($this->aSettings['checkboxes']))
				{
					$sCheckboxValue = (empty($aRecord['record_id']) ? (empty($aRecord['record_key']) ? '' : $aRecord['record_key']) : $aRecord['record_id']);
					$sCheckboxId = clsString::toId($this->aSettings['name']) . '_records__' . $iRecordIndex;

					$sHtml .= '
					<div class="table-column checkbox-column' . $sRecordStatus . '" style="width: 40px;"><div class="input"><input class="checkbox-input" id="' . $sCheckboxId . '" name="records[' . $iRecordIndex . ']" onchange="javascript: JS_RESOURCELIST.selectRow(this);" type="checkbox" value="' . clsString::escapeHtml($sCheckboxValue) . '"></div></div>';
				}
				elseif(!empty($this->aSettings['radioboxes']))
				{
					$sRadioboxValue = (empty($aRecord['record_id']) ? (empty($aRecord['record_key']) ? '' : $aRecord['record_key']) : $aRecord['record_id']);
					$sRadioboxId = clsString::toId($this->aSettings['name']) . '_record__' . $iRecordIndex;

					$sHtml .= '
					<div class="table-column radiobox-column' . $sRecordStatus . '" style="width: 40px;"><div class="input"><input class="radiobox-input" id="' . $sRadioboxId . '" name="record" onchange="javascript: JS_RESOURCELIST.selectRow(this);" type="radio" value="' . clsString::escapeHtml($sRadioboxValue) . '"></div></div>';
				}
				elseif(!empty($this->aSettings['statuses']))
				{
					$sHtml .= '
					<div class="table-column status-column' . $sRecordStatus . '" style="width: 40px;">&nbsp;</div>';
				}

				if($this->aSettings['columns'])
				{
					foreach($this->aSettings['columns'] as $iColumnIndex => $aColumn)
					{
						if(array_key_exists('width', $aColumn) && empty($aColumn['width']))
						{
							// Dont show column
						}
						elseif(array_key_exists('roles', $aColumn) && !empty($aColumn['roles']) && !in_array(xUser::getRole(), $aColumn['roles']))
						{
							// Dont show column
						}
						else
						{
							$sColumnData = $this->_getColumnData($aColumn, $aRecord, $iRecordIndex);
							$sDefaultClass = 'text';
							$sColumnClass = '';

							if(clsString::startsWith($sColumnData, '<div'))
							{
								$sDefaultClass = '';
							}
							elseif(!empty($aColumn['icon']))
							{
								$sDefaultClass = 'icon';
							}
							
							if(!empty($aColumn['class_callback']) && is_callable($aColumn['class_callback']))
							{
								$sColumnClass = call_user_func($aColumn['class_callback'], $aColumn, $aRecord, $iRecordIndex) ?: '';
							}

							$sHtml .= '
					<div class="table-column' . (empty($aColumn['align']) ? '' : ' text-align-' . $aColumn['align']) . (empty($aColumn['bold']) ? '' : ' text-bold') . (empty($aColumn['italic']) ? '' : ' text-italic') . (empty($aColumn['strike']) ? '' : ' text-strike') . '" style="width: ' . (intval($aColumn['width']) ?: 160) . 'px;"><div class="' . (empty($aColumn['class']) ? $sDefaultClass : $aColumn['class']) . (empty($aColumn['nowrap']) ? '' : ' nowrap') . ($sColumnClass ? ' ' . $sColumnClass : '') . '">' . (is_empty($sColumnData) ? '&nbsp;' : $sColumnData) . '</div></div>';
						}
					}
				}

				$sHtml .= '
				</div>
			</div>';
			}

			return $sHtml;
		}

		public function getRecords()
		{
			if(is_null($this->aRecords))
			{
				if($sql = $this->getQuery())
				{
					$this->aRecords = clsDatabase::getRecords($sql, !DEBUG_MODE);
				}
			}

			return $this->aRecords ?: [];
		}

		public function getRecordCount()
		{
			if(is_null($this->iRecordCount))
			{
				if($sql = $this->getQueryCount())
				{
					$this->iRecordCount = clsDatabase::getValue($sql, false, !DEBUG_MODE);
				}
			}

			return $this->iRecordCount ?: 0;
		}

		public function getRecordsPerPage()
		{
			return $this->_getQueryLimit();
		}

		protected function _getRecordTree(int $iParent = 0, int $iIndent = 0)
		{
			$aRecords = $this->getRecords();
			$sHtml = '';

			foreach($aRecords as $iRecordIndex => $aRecord)
			{
				if($aRecord['record_parent'] != $iParent)
				{
					continue;
				}

				$sRecordStatus = '';

				if(!empty($this->aSettings['statuses']))
				{
					$sRecordStatus = ' record-status-1';

					if(array_key_exists('record_status', $aRecord) && is_numeric($aRecord['record_status']))
					{
						$sRecordStatus = ' record-status-' . $aRecord['record_status'];
					}
				}

				$sRowClass = '';

				if(!empty($this->aSettings['row_class_callback']) && is_callable($this->aSettings['row_class_callback']))
				{
					$sRowClass = call_user_func($this->aSettings['row_class_callback'], $aRecord, $iRecordIndex) ?: '';
				}

				$sHtml .= '
			<div class="table-row' . (empty($aRecord['record_id']) ? '' : ' record-' . $aRecord['record_id']) . (empty($aRecord['record_key']) ? '' : ' record-key-' . $aRecord['record_key']) . (empty($aRecord['row.class']) ? '' : ' ' . $aRecord['row.class']) . (empty($sRowClass) ? '' : ' ' . $sRowClass) . '">
				<div class="table-columns">';

				if(!empty($this->aSettings['checkboxes']))
				{
					$sCheckboxValue = (empty($aRecord['record_id']) ? (empty($aRecord['record_key']) ? '' : $aRecord['record_key']) : $aRecord['record_id']);
					$sCheckboxId = clsString::toId($this->aSettings['name']) . '_records__' . $iRecordIndex;

					$sHtml .= '
					<div class="table-column checkbox-column' . $sRecordStatus . '" style="width: 40px;"><div class="input"><input class="checkbox-input" id="' . $sCheckboxId . '" name="records[' . $iRecordIndex . ']" onchange="javascript: JS_RESOURCELIST.selectRow(this);" type="checkbox" value="' . clsString::escapeHtml($sCheckboxValue) . '"></div></div>';
				}
				elseif(!empty($this->aSettings['radioboxes']))
				{
					$sRadioboxValue = (empty($aRecord['record_id']) ? (empty($aRecord['record_key']) ? '' : $aRecord['record_key']) : $aRecord['record_id']);
					$sRadioboxId = clsString::toId($this->aSettings['name']) . '_record__' . $iRecordIndex;

					$sHtml .= '
					<div class="table-column radiobox-column' . $sRecordStatus . '" style="width: 40px;"><div class="input"><input class="radiobox-input" id="' . $sRadioboxId . '" name="record" onchange="javascript: JS_RESOURCELIST.selectRow(this);" type="radio" value="' . clsString::escapeHtml($sRadioboxValue) . '"></div></div>';
				}
				elseif(!empty($this->aSettings['statuses']))
				{
					$sHtml .= '
					<div class="table-column status-column' . $sRecordStatus . '" style="width: 40px;">&nbsp;</div>';
				}

				if($this->aSettings['columns'])
				{
					foreach($this->aSettings['columns'] as $iColumnIndex => $aColumn)
					{
						if(array_key_exists('width', $aColumn) && empty($aColumn['width']))
						{
							// Dont show column
						}
						elseif(array_key_exists('roles', $aColumn) && !empty($aColumn['roles']) && !in_array(xUser::getRole(), $aColumn['roles']))
						{
							// Dont show column
						}
						else
						{
							$sColumnData = $this->_getColumnData($aColumn, $aRecord, $iRecordIndex);
							$sDefaultClass = 'text';

							if(clsString::startsWith($sColumnData, '<div'))
							{
								$sDefaultClass = '';
							}
							elseif(!empty($aColumn['icon']))
							{
								$sDefaultClass = 'icon';
							}

							$sHtml .= '
					<div class="table-column' . (empty($aColumn['align']) ? '' : ' text-align-' . $aColumn['align']) . (empty($aColumn['bold']) ? '' : ' text-bold') . (empty($aColumn['italic']) ? '' : ' text-italic') . (empty($aColumn['strike']) ? '' : ' text-strike') . '" style="width: ' . (intval($aColumn['width']) ?: 160) . 'px;"><div class="' . (empty($aColumn['class']) ? $sDefaultClass : $aColumn['class']) . (empty($aColumn['nowrap']) ? '' : ' nowrap') . (empty($aColumn['tree']) ? '' : ' indent-' . $iIndent) . '">' . (is_empty($sColumnData) ? '&nbsp;' : $sColumnData) . '</div></div>';
						}
					}
				}

				$sHtml .= '
				</div>
			</div>';

				$sHtml .= $this->_getRecordTree($aRecord['record_id'], $iIndent + 1);
			}

			return $sHtml;
		}

		public function getTitle()
		{
			return $this->aSettings['title'];
		}

		// Return asc, desc or null
		protected function isFilteredByColumn(string $sColumnName)
		{
			foreach($this->aSettings['filters'] as $sFilter)
			{
				if(strpos($sFilter, "`" . $sColumnName . "`") !== false)
				{
					return true;
				}
			}

			return false;
		}

		// Return asc, desc or null
		protected function isSortedByColumn(string $sColumnName)
		{
			$aSortColumns = [];

			if(!empty($this->aSettings['search_sort']))
			{
				$aSortColumns = array_merge($aSortColumns, $this->aSettings['search_sort']);
			}

			if(!empty($this->aSettings['sort']))
			{
				$aSortColumns = array_merge($aSortColumns, $this->aSettings['sort']);
			}

			foreach($aSortColumns as $sColumn)
			{
				if(strpos($sColumn, ':'))
				{
					$aColumn = explode(':', $sColumn);

					if($aColumn[0] == $sColumnName)
					{
						if(strcasecmp(substr($aColumn[1], 0, 1), 'd') === 0) // Sort descending
						{
							return 'desc';
						}
						else
						{
							return 'asc';
						}
					}
				}
				elseif($sColumn == $sColumnName)
				{
					return 'asc';
				}
			}

			return false;
		}

		public function set(string $sKey, $xValue = null)
		{
			echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
			$this->aSettings[$sKey] = $xValue;
		}

		public function setSearchFilter(mixed $aSearchFilter)
		{
			$aGlobalSearchColumns = $this->aSettings['resource']::getResourceSearchColumns();
			$sResourceTable = $this->aSettings['resource']::getResourceTable();
			$sTranslationTable = $this->aSettings['resource']::getTranslationTable();

			if($aSearchFilter && is_array($aSearchFilter))
			{
				$aFilters = [];

				if(!empty($this->aSettings['statuses']))
				{
					if(!empty($aSearchFilter['record_status']) && is_array($aSearchFilter['record_status']))
					{
						$aFilters[] = clsDatabase::getQueryIn($aSearchFilter['record_status'], 'r.record_status', true, true);
					}
				}

				if($aColumns = $this->aSettings['columns'])
				{
					foreach($aColumns as $aColumn)
					{
						if(!empty($aColumn['filter']) && !empty($aColumn['name']))
						{
							$sColumnName = $aColumn['name'];
							$sTableColumn = $sColumnName;

							if(clsDatabase::isColumn($sResourceTable, $aColumn['name']))
							{
								$sTableColumn = 'r.' . $sColumnName;
							}
							elseif(clsDatabase::isColumn($sTranslationTable, $aColumn['name']))
							{
								$sTableColumn = 't.' . $sColumnName;
							}

							if($aColumn['filter'] == 'checkboxes')
							{
								if(!empty($aSearchFilter[$sColumnName]) && is_array($aSearchFilter[$sColumnName]))
								{
									// (`column` = 'value')
									$aFilters[] = clsDatabase::getQueryIn($aSearchFilter[$sColumnName], $sTableColumn, true);
								}
							}
							elseif($aColumn['filter'] == 'checkboxes_all')
							{
								if(!empty($aSearchFilter[$sColumnName]) && is_array($aSearchFilter[$sColumnName]))
								{
									$sFilter = "";

									foreach($aSearchFilter[$sColumnName] as $sFilterValue)
									{
										// (`column` LIKE '%value%') AND (`column` LIKE '%value%')
										$sFilter .= ($sFilter ? " AND " : "") . "(`" . clsDatabase::escapeName($sTableColumn) . "` LIKE '%\"" . clsDatabase::escapeSql($sFilterValue, true) . "\"%')";
									}

									if($sFilter)
									{
										$aFilters[] = $sFilter;
									}
								}
							}
							elseif($aColumn['filter'] == 'checkboxes_any')
							{
								if(!empty($aSearchFilter[$sColumnName]) && is_array($aSearchFilter[$sColumnName]))
								{
									$sFilter = "";

									foreach($aSearchFilter[$sColumnName] as $sFilterValue)
									{
										// (`column` LIKE '%value%') OR (`column` LIKE '%value%')
										$sFilter .= ($sFilter ? " OR " : "") . "(`" . clsDatabase::escapeName($sTableColumn) . "` LIKE '%\"" . clsDatabase::escapeSql($sFilterValue, true) . "\"%')";
									}

									if($sFilter)
									{
										$aFilters[] = $sFilter;
									}
								}
							}
							elseif($aColumn['filter'] == 'date')
							{
								if(!empty($aSearchFilter[$sColumnName]['min']) && clsSyntax::isDate($aSearchFilter[$sColumnName]['min']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` >= '" . clsDatabase::escapeSql(clsDate::toDate($aSearchFilter[$sColumnName]['min'])) . "'";
								}

								if(!empty($aSearchFilter[$sColumnName]['max']) && clsSyntax::isDate($aSearchFilter[$sColumnName]['max']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` <= '" . clsDatabase::escapeSql(clsDate::toDate($aSearchFilter[$sColumnName]['max'])) . "'";
								}
							}
							elseif($aColumn['filter'] == 'datetime')
							{
								if(!empty($aSearchFilter[$sColumnName]['min']) && clsSyntax::isDate($aSearchFilter[$sColumnName]['min']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` >= '" . clsDatabase::escapeSql(clsDate::toDate($aSearchFilter[$sColumnName]['min']) . '000000') . "'";
								}

								if(!empty($aSearchFilter[$sColumnName]['max']) && clsSyntax::isDate($aSearchFilter[$sColumnName]['max']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` < '" . clsDatabase::escapeSql(clsDate::toDate($aSearchFilter[$sColumnName]['max']) . '240000') . "'";
								}
							}
							elseif(in_array($aColumn['filter'], ['float', 'number']))
							{
								if(!empty($aSearchFilter[$sColumnName]['min']) && clsSyntax::isFloat($aSearchFilter[$sColumnName]['min']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` >= '" . clsDatabase::escapeSql(clsString::toFloat($aSearchFilter[$sColumnName]['min'])) . "'";
								}

								if(!empty($aSearchFilter[$sColumnName]['max']) && clsSyntax::isFloat($aSearchFilter[$sColumnName]['max']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` <= '" . clsDatabase::escapeSql(clsString::toFloat($aSearchFilter[$sColumnName]['max'])) . "'";
								}
							}
							elseif(in_array($aColumn['filter'], ['int', 'integer']))
							{
								if(!empty($aSearchFilter[$sColumnName]['min']) && clsSyntax::isInt($aSearchFilter[$sColumnName]['min']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` >= '" . clsDatabase::escapeSql(clsString::toInt($aSearchFilter[$sColumnName]['min'])) . "'";
								}

								if(!empty($aSearchFilter[$sColumnName]['max']) && clsSyntax::isInt($aSearchFilter[$sColumnName]['max']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` <= '" . clsDatabase::escapeSql(clsString::toInt($aSearchFilter[$sColumnName]['max'])) . "'";
								}
							}
							elseif($aColumn['filter'] == 'select')
							{
								if(!empty($aSearchFilter[$sColumnName]['value']) && is_string($aSearchFilter[$sColumnName]['value']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` = '" . clsDatabase::escapeSql($aSearchFilter[$sColumnName]['value']) . "'";
								}
							}
							elseif($aColumn['filter'] == 'select_any')
							{
								if(!empty($aSearchFilter[$sColumnName]['value']) && clsSyntax::isString($aSearchFilter[$sColumnName]['value']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` LIKE '%\"" . clsDatabase::escapeSql($aSearchFilter[$sColumnName]['value'], true) . "\"%'";
								}
							}
							elseif($aColumn['filter'] == 'text')
							{
								$aGlobalSearchColumns[] = $sTableColumn;

								if(!empty($aSearchFilter[$sColumnName]['include']) && is_string($aSearchFilter[$sColumnName]['include']))
								{
									if($aKeywords = clsString::getKeywords($aSearchFilter[$sColumnName]['include'], 1))
									{
										foreach($aKeywords as $sKeyword)
										{
											$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` LIKE '%" . clsDatabase::escapeSql($sKeyword, true) . "%'";
										}
									}
								}

								if(!empty($aSearchFilter[$sColumnName]['exclude']) && is_string($aSearchFilter[$sColumnName]['exclude']))
								{
									if($aKeywords = clsString::getKeywords($aSearchFilter[$sColumnName]['exclude'], 1))
									{
										foreach($aKeywords as $sKeyword)
										{
											$aFilters[] = "NOT `" . clsDatabase::escapeName($sTableColumn) . "` LIKE '%" . clsDatabase::escapeSql($sKeyword, true) . "%'";
										}
									}
								}
							}
							elseif($aColumn['filter'] == 'time')
							{
								if(!empty($aSearchFilter[$sColumnName]['min']) && clsSyntax::isTime($aSearchFilter[$sColumnName]['min']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` >= '" . clsDatabase::escapeSql(clsString::toTime($aSearchFilter[$sColumnName]['min'])) . "'";
								}

								if(!empty($aSearchFilter[$sColumnName]['max']) && clsSyntax::isTime($aSearchFilter[$sColumnName]['max']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` <= '" . clsDatabase::escapeSql(clsString::toTime($aSearchFilter[$sColumnName]['max'])) . "'";
								}
							}
							elseif($aColumn['filter'] == 'timestamp')
							{
								if(!empty($aSearchFilter[$sColumnName]['min']) && clsSyntax::isDate($aSearchFilter[$sColumnName]['min']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` >= '" . clsDatabase::escapeSql(clsDate::toTimestamp($aSearchFilter[$sColumnName]['min'])) . "'";
								}

								if(!empty($aSearchFilter[$sColumnName]['max']) && clsSyntax::isDate($aSearchFilter[$sColumnName]['max']))
								{
									$aFilters[] = "`" . clsDatabase::escapeName($sTableColumn) . "` < '" . clsDatabase::escapeSql(strtotime('+1 Day', clsDate::toTimestamp($aSearchFilter[$sColumnName]['max']))) . "'";
								}
							}
						}
					}
				}

				$aGlobalSearchColumns = array_intersect(array_unique($aGlobalSearchColumns), clsDatabase::getColumns($sResourceTable));
				
				if($aGlobalSearchColumns && !empty($aSearchFilter['search']['include']))
				{
					if($aKeywords = clsString::getKeywords($aSearchFilter['search']['include'], 1))
					{
						$aFilters[] = clsDatabase::getQueryForSearch($aGlobalSearchColumns, $aKeywords);
					}
				}

				if($aGlobalSearchColumns && !empty($aSearchFilter['search']['exclude']))
				{
					if($aKeywords = clsString::getKeywords($aSearchFilter['search']['exclude'], 1))
					{
						$aFilters[] = "NOT " . clsDatabase::getQueryForSearch($aGlobalSearchColumns, $aKeywords);
					}
				}

				$this->aSettings['search_filters'] = $aFilters;
			}
		}

		public function setSearchSort(mixed $aSearchSort)
		{
			$this->aSettings['search_sort'] = [];

			if($aSearchSort && is_array($aSearchSort))
			{
				$this->aSettings['search_sort'] = $aSearchSort;
			}
		}

		public function toHtml(array $aParams = [])
		{
			$sHtml = '';

			if($sBefore = $this->getBefore($aParams))
			{
				$sHtml .= '
<div class="resourcelist-before">
	' . clsHtml::addTabs(trim($sBefore), 1) . '
</div>';
			}

			$sHtml .= '
<form action="" class="resourcelist' . (empty($this->aSettings['class']) ? '' : ' ' . $this->aSettings['class']) . '" data="' . clsString::escapeHtml(clsArray::toJson($this->getFormData())) . '" lang="' . clsString::escapeHtml($this->aSettings['content_language'] ?: clsLanguage::getCode()) . '" method="post" name="' . clsString::escapeHtml($this->aSettings['name']) . '" onsubmit="javascript: return false;">';

			if($sPrepend = $this->getPrepend($aParams))
			{
				$sHtml .= '
	<div class="resourcelist-prepend">' . $sPrepend . '</div>';
			}

			$sHtml .= '
	' . clsHtml::addTabs(trim($this->getTable()), 1);

			if($sAppend = $this->getAppend())
			{
				$sHtml .= '
	<div class="resourcelist-append">' . $sAppend . '</div>';
			}

			$sHtml .= '
</form>';

			if($sAfter = $this->getAfter($aParams))
			{
				$sHtml .= '
<div class="resourcelist-after">
	' . clsHtml::addTabs(trim($sAfter), 1) . '
</div>';
			}

			return $sHtml;
		}

		public function toTable()
		{
			return clsArray::toTable($this->aSettings);
		}
	}
