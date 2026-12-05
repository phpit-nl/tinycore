<?php

/*
	FIELD OPTIONS:
	- attributes
	- autocapitalize
	- autocomplete
	- autocorrect
	- class
	- decimals
	- default
	- disabled
	- display
	- filemanager_breakpoints
	- filemanager_responsive
	- filemanager_seo
	- group
	- height
	- hidden
	- hint
	- icon (font awesome icon \f001)
	- icon_onclick
	- icon_title
	- id
	- input_class
	- input_id
	- input_label
	- input_name
	- input_source
	- input_step
	- input_validation
	- label
	- language (true = Apply form language)
	- languages 	array with available languagecodes for multi-language support
	- max
	- maxlength
	- min
	- minlength
	- onblur
	- onchange
	- onclick
	- onfocus
	- oninput
	- onkeyup
	- onkeydown
	- onmouseover
	- onmouseout
	- onselect
	- options
	- options_sort
	- pattern
	- placeholder
	- readonly
	- required
	- row_class
	- row_id
	- seconds
	- seo 					Add SEO options
	- size (icon=40px, small=130, medium=270, large=550, auto)
	- spellcheck
	- style
	- tab
	- type
	- units
	- units_sort
	- upload_extensions		(what extensions are valid)
	- upload_resize			(resize settings for uploaded images)
	- upload_path			(were to store the file)
	- upload_preview		(thumbnails for images) true|false
	- value
	- value_lowercase
	- value_uppercase
	- values
	- values_filter
	- values_lowercase
	- values_map
	- values_sort
	- values_unique
	- values_uppercase
	- values_validate


	FIELD TYPES:
	- checkbox
	- checkboxes_horizontal
	- checkboxes_vertical
	- filemanager_document
	- filemanager_file
	- filemanager_image
	- hidden
	- html
	- password
	- radioboxes_horizontal
	- radioboxes_vertical
	- select, select_single
	- select_search
	- select_multiple
	- select_sort, select_sorted
	- select_sort_search, select_sorted_search
	- seperator
	- spacer
	- text
	- textarea_code
	- textarea_csv
	- textarea_html
	- textarea_json
	- textarea_psv
	- textarea_ssv
	- textarea_text
	- textarea_ubb
	- textarea_wysiwyg
	- textfield_2d (width, height)
	- textfield_3d (width, height, depth)
	- textfield_address (street, number, extension)
	- textfield_alpha
	- textfield_alphanumeric
	- textfield_city
	- textfield_coc
	- textfield_code
	- textfield_color
	- textfield_country
	- textfield_csvstring
	- textfield_date
	- textfield_date_period
	- textfield_datetime
	- textfield_document
	- textfield_email
	- textfield_file
	- textfield_files
	- textfield_float
	- textfield_hash
	- textfield_hidden
	- textfield_html
	- textfield_iban
	- textfield_image
	- textfield_integer
	- textfield_ip
	- textfield_ip4
	- textfield_ip6
	- textfield_json
	- textfield_latlng
	- textfield_link (mailto|tel|call|skype|http|javascript)
	- textfield_list
	- textfield_margin (top, right, bottom, left)
	- textfield_multiple
	- textfield_name
	- textfield_numeric
	- textfield_padding (top, right, bottom, left)
	- textfield_password
	- textfield_percentage
	- textfield_period (Start Date, End Date)
	- textfield_phone
	- textfield_pixel
	- textfield_position (top, left, width, height)
	- textfield_postalcode
	- textfield_ranges
	- textfield_ratio
	- textfield_serial
	- textfield_size
	- textfield_slider
	- textfield_slug
	- textfield_text
	- textfield_time
	- textfield_timestamp
	- textfield_ubb
	- textfield_unit, textfield_units
	- textfield_url
	- textfield_vat
	- textfield_video
	- textfield_youtube
	- textfield_wysiwyg
	- toggle
	- ubb
	- upload_bulk
	- upload_document
	- upload_documents
	- upload_file
	- upload_files
	- upload_image
	- upload_images
*/

	class clsResourceField
	{
		protected $aBreakpoints = [300, 400, 600, 900, 1200, 1600];
		protected $oForm = null;
		protected $aMessages = [];
		protected $aSettings = [
			'_array' => null, // Field has multiple values
			'_class' => null,
			'_files' => [], // Uploaded files
			'_index_options' => null,
			'_input_index' => null,
			'_style' => null,
			'_value' => null,
			'_values' => null,
			'_value_count' => null,

			'attributes' => null, // Custom attributes
			'autocapitalize' => null,
			'autocomplete' => null,
			'autocorrect' => null,
			'checkboxes_bulk' => false,
			'class' => null, // Custom class
			'decimals' => null, // Max. number of decimals for float-values
			'default' => null, // Default value
			'disabled' => false,
			'display' => true,
			'em' => false,
			'filemanager_breakpoints' => null,
			'filemanager_responsive' => null,
			'filemanager_seo' => null,
			'format' => '',
			'group' => '',
			'height' => null, // Min-height for textareas and select_multiple
			'helper' => null,
			'helper_decimals' => null,
			'helper_factor' => null,
			'hidden' => false,
			'hint' => null,
			'icon' => null,
			'icon_onclick' => null,
			'icon_random' => null,
			'icon_title' => null,
			'information' => null,
			'information_class' => null,
			'information_html' => null,
			'information_id' => null,
			'information_text' => null,
			'instruction' => null,
			'input_class' => null,
			'input_examples' => null,
			'input_format' => null,
			'input_id' => null,
			'input_label' => null,
			'input_name' => null,
			'input_source' => null,
			'input_step' => null,
			'input_style' => null, // Custom CSS style
			'input_type' => null,
			'input_validation' => null, // Custom callback function to validate input
			'label' => null,
			'language' => false,
			'languages' => null,
			'lowercase' => null, // Force value(s) to lowercase
			'max_count' => null, // Max sizeof() for array values
			'max_length' => null, // Max str_length() for value
			'max_results' => 50, // Max number of results for searchable fields
			'max_size' => null, // Max filesize for value
			'max_value' => null, // Max for numeric value
			'min_count' => null, // Min sizeof() for array values
			'min_length' => null, // Min str_length() for value
			'min_size' => null, // Min filesize for value
			'min_value' => null, // Min for numeric values
			'multiple' => false, // Allow multiple values comma* seperated (use , or ; to seperate each value)
			'onblur' => null,
			'onchange' => null,
			'onclick' => null,
			'onfocus' => null,
			'oninput' => null,
			'onkeyup' => null,
			'onkeydown' => null,
			'onmouseover' => null,
			'onmouseout' => null,
			'onselect' => null,
			'options' => [],
			'options_search' => null,
			'options_search_params' => [],
			'options_default' => null,
			'options_sort' => null,
			'pattern' => null, // Regex pattern for simple input validation
			'placeholder' => null,
			'query' => true, // Save value to query
			'range_colors' => null,
			'readonly' => false,
			'required' => true,
			'row_class' => null,
			'row_id' => null,
			'scroll' => false,
			'search' => false,
			'seconds' => null,
			'select2' => null,
			'size' => null, // Field width: auto, icon, small, medium, large
			'spellcheck' => null,
			'tab' => null,
			'title' => null,
			'units' => null,
			'units_default' => null,
			'units_sort' => null,
			'upload_extensions' => null, // FILE_EXTENSIONS_UPLOAD,
			'upload_path' => null,
			'upload_preview' => false,
			'upload_preview_height' => 75,
			'upload_preview_width' => 100,
			'upload_random_name' => false,
			'upload_resize' => false, // Resize images
			'uppercase' => null, // Force value(s) to uppercase
			'values_filter' => null, // Callback filter function
			'values_filter_empty' => null, // Filter empty values
			'values_map' => null, // Callback mapping function
			'values_sort' => null, // Sort values in order
			'values_unique' => null, // Filter unique values
		];
		protected $bInputValid = null;

		public function __construct(object $oForm, array $aOptions = [], $xValue = null)
		{
			$this->oForm = $oForm;

			foreach($this->aSettings as $k => $v)
			{
				if(!clsString::isHidden($k) && array_key_exists($k, $aOptions))
				{
					$this->aSettings[$k] = $aOptions[$k];
				}
			}

			// Some tweaking and repairing
			if(!empty($aOptions['id']) && empty($this->aSettings['input_id']))
			{
				$this->aSettings['input_id'] = $aOptions['id'];
			}

			if(!empty($aOptions['language']) && ($aOptions['language'] === true))
			{
				$this->aSettings['language'] = $this->oForm->getLanguage();
			}

			if(!empty($aOptions['name']) && empty($this->aSettings['input_name']))
			{
				$this->aSettings['input_name'] = $aOptions['name'];
			}

			if(!empty($aOptions['style']) && empty($this->aSettings['input_style']))
			{
				$this->aSettings['input_style'] = $aOptions['style'];
			}

			if(!empty($aOptions['type']) && empty($this->aSettings['input_type']))
			{
				$this->aSettings['input_type'] = $aOptions['type'];
			}

			if(empty($this->aSettings['input_id']))
			{
				if($this->aSettings['input_name'])
				{
					$this->aSettings['input_id'] = clsString::toId($this->aSettings['input_name']);
				}
			}

			if($this->aSettings['input_type'] == 'toggle')
			{
				if(empty($this->aSettings['options']))
				{
					if(empty($this->aSettings['required']))
					{
						$this->aSettings['options'] = [['label' => 'Yes', 'value' => '1'], ['label' => 'No', 'value' => '0'], ['label' => 'Empty', 'value' => '']];
					}
					else
					{
						$this->aSettings['options'] = [['label' => 'Yes', 'value' => '1'], ['label' => 'No', 'value' => '0']];
					}
				}
			}

			if(!empty($aOptions['upload_extensions']))
			{
				$this->aSettings['upload_extensions'] = clsString::toArray($aOptions['upload_extensions']);
			}
			elseif(in_array($this->aSettings['input_type'], ['upload_document', 'upload_documents']))
			{
				$this->aSettings['upload_extensions'] = explode('|', FILE_EXTENSIONS_DOCUMENT);
			}
			elseif(in_array($this->aSettings['input_type'], ['upload_image', 'upload_images']))
			{
				$this->aSettings['upload_extensions'] = explode('|', FILE_EXTENSIONS_IMAGE);
			}
			else
			{
				$this->aSettings['upload_extensions'] = explode('|', FILE_EXTENSIONS_UPLOAD);
			}


			// Search Options
			if($this->aSettings['options_search'])
			{
				if(is_callable($this->aSettings['options_search']))
				{
					$aSearchParams = (empty($this->aSettings['options_search_params']) ? [] : $this->aSettings['options_search_params']);
					$aSearchValues = [];

					if(!is_null($xValue))
					{
						$aSearchValues = clsString::toArray($xValue);
					}
					elseif(!is_null($this->aSettings['default']))
					{
						$aSearchValues = clsString::toArray($this->aSettings['default']);
					}

					$this->aSettings['options'] = call_user_func($this->aSettings['options_search'], $aSearchParams, $aSearchValues);

					if(in_array($this->aSettings['input_type'], ['select', 'select-single']))
					{
						if(!empty($this->aSettings['options'][0]['value']))
						{
							array_unshift($this->aSettings['options'], ['label' => '-', 'value' => '']);
						}
					}
				}
				else
				{
					$this->aSettings['options_search'] = null;
				}
			}

			// Sort options
			if($this->aSettings['options_sort'] && is_array($this->aSettings['options']))
			{
				if(is_callable($this->aSettings['options_sort']))
				{
					usort($this->aSettings['options'], $this->aSettings['options_sort']);
				}
			}

			if(!is_null($this->aSettings['select2']))
			{
				if(empty($this->aSettings['select2']) || !is_array($this->aSettings['select2']))
				{
					$this->aSettings['select2'] = ['select2' => $this->aSettings['select2']];
				}
			}


			// Set common units
			if(is_string($this->aSettings['units']))
			{
				$sUnitType = strtolower($this->aSettings['units']);

				$this->aSettings['units'] = clsResourceField::getUnits($sUnitType);

				if(is_null($this->aSettings['units_default']))
				{
					$this->aSettings['units_default'] = clsResourceField::getUnitsDefault($sUnitType);
				}
			}


			// Sort units
			if($this->aSettings['units_sort'] && is_array($this->aSettings['units']))
			{
				if(is_callable($this->aSettings['units_sort']))
				{
					usort($this->aSettings['units'], $this->aSettings['units_sort']);
				}
			}

			if(empty($this->aSettings['input_name']) || in_array($this->aSettings['input_type'], ['html', 'input-sample', 'seperator', 'spacer', 'text', 'ubb']))
			{
				$this->aSettings['query'] = false;
			}

			$this->_fixOptions();

			if(!is_null($xValue))
			{
				$this->_setValue($xValue);
			}
			elseif(!array_key_exists($this->aSettings['input_name'] ?? '', $this->oForm->getData()) && !is_null($this->aSettings['default']))
			{
				$this->_setValue($this->aSettings['default']);
			}

			if(empty($this->aSettings['_files']) && !empty($this->aSettings['_values']) && in_array($this->aSettings['input_type'], ['upload_bulk', 'upload_documents', 'upload_files', 'upload_images']))
			{
				$this->aSettings['_files'] = [];

				foreach($this->aSettings['_values'] as $sFile)
				{
					if($aInfo = clsMedia::getFileInfo($sFile))
					{
						$this->aSettings['_files'][] = $aInfo;
					}
				}
			}
			elseif(empty($this->aSettings['_files']) && !empty($this->aSettings['_value']) && in_array($this->aSettings['input_type'], ['upload_document', 'upload_file', 'upload_image']))
			{
				$this->aSettings['_files'] = [];

				if($aInfo = clsMedia::getFileInfo($this->aSettings['_value']))
				{
					$this->aSettings['_files'][] = $aInfo;
				}
			}

			ksort($this->aSettings);
		}

		public function addMessage(string $sType, string $sMessage, string|false $sFile = false, int|false $iLine = false)
		{
			$this->aMessages[] = ['type' => $sType, 'text' => $sMessage, 'file' => $sFile, 'line' => $iLine];
		}

		public function doPost()
		{
			if($this->isNameless() || $this->isHidden() || $this->isReadonly() || $this->isDisabled() || in_array($this->aSettings['input_type'], ['html', 'input-sample', 'seperator', 'spacer', 'text', 'ubb']))
			{
				return null;
			}

			if(in_array($this->aSettings['input_type'], ['upload_bulk', 'upload_documents', 'upload_files', 'upload_images']))
			{
				// $this->_setValue($this->_doPostFiles());

				$this->_doPostFiles();
				return $this->isValid();
			}
			elseif(in_array($this->aSettings['input_type'], ['upload_document', 'upload_file', 'upload_image']))
			{
				// $this->_setValue($this->_doPostFile());
				$this->_doPostFile();
				return $this->isValid();
			}
			elseif(in_array($this->aSettings['input_type'], ['textarea_multilanguage', 'textfield_multilanguage']))
			{
				$this->_setValue($this->_doPostMultiLanguage());
				return $this->isValid();
			}
			elseif($this->aSettings['input_type'] == 'checkbox')
			{
				if(array_key_exists($this->aSettings['input_name'], $_POST))
				{
					$this->_setValue($_POST[$this->aSettings['input_name']]);
				}
				else
				{
					$this->_setValue('');
				}

				return $this->isValid();
			}
			elseif(array_key_exists($this->aSettings['input_name'], $_POST))
			{
				$this->_setValue($_POST[$this->aSettings['input_name']]);
				return $this->isValid();
			}
			elseif(($this->aSettings['input_type'] == 'checkboxes_horizontal') || ($this->aSettings['input_type'] == 'checkboxes_vertical'))
			{
				$this->_setValue([]);
				return $this->isValid();
			}

			return null;
		}

		private function _doPostFile()
		{
			$aFiles = [];
			$sValue = '';

			// Fetch existing file
			if(!empty($_POST[$this->aSettings['input_name']][0]) && is_string($_POST[$this->aSettings['input_name']][0]) && !is_numeric($_POST[$this->aSettings['input_name']][0]) && clsMedia::isFile($_POST[$this->aSettings['input_name']][0]))
			{
				if($aInfo = clsMedia::getFileInfo($_POST[$this->aSettings['input_name']][0]))
				{
					$aFiles[] = $aInfo;
					$sValue = $aInfo['name'];
				}
			}

			// See if a new file was uploaded
			if(!$aFiles && empty($_POST[$this->aSettings['input_name']][0]) && !empty($_POST[$this->aSettings['input_name'] . '__upload']) && is_array($_POST[$this->aSettings['input_name'] . '__upload']))
			{
				$aUploadedFile = $_POST[$this->aSettings['input_name'] . '__upload'];

				if(!empty($aUploadedFile) && is_array($aUploadedFile) && !empty($aUploadedFile['tmp_name']) && empty($aUploadedFile['error']) && clsMedia::isUpload($aUploadedFile['tmp_name']))
				{
					if($aInfo = clsMedia::getUploadInfo($aUploadedFile['tmp_name']))
					{
						// $aFiles[] = $aInfo;
						$aFiles = [$aInfo]; // Allow only 1 file
						$sValue = $aInfo['name'];
					}
				}
			}

			// Store file info
			$this->aSettings['_files'] = $aFiles;
			$this->aSettings['_value'] = $sValue;
		}

		private function _doPostFiles()
		{
			$aFiles = [];
			$aValues = [];

			if(!empty($_POST[$this->aSettings['input_name']]) && is_array($_POST[$this->aSettings['input_name']]))
			{
				// Fetch existing files
				foreach($_POST[$this->aSettings['input_name']] as $sFilePath)
				{
					if(!empty($sFilePath) && is_string($sFilePath) && clsMedia::isFile($sFilePath))
					{
						if($aInfo = clsMedia::getFileInfo($sFilePath))
						{
							$aFiles[] = $aInfo;
							$aValues[] = $aInfo['name'];
						}
					}
				}

				// Fetch uploaded files
				if(!empty($_POST[$this->aSettings['input_name'] . '__upload']) && is_array($_POST[$this->aSettings['input_name'] . '__upload']))
				{
					foreach($_POST[$this->aSettings['input_name'] . '__upload'] as $aUploadedFile)
					{
						if(!empty($aUploadedFile) && is_array($aUploadedFile) && !empty($aUploadedFile['name']) && !empty($aUploadedFile['tmp_name']) && empty($aUploadedFile['error']) && clsMedia::isUpload($aUploadedFile['tmp_name']))
						{
							if($aInfo = clsMedia::getUploadInfo($aUploadedFile['tmp_name']))
							{
								$aFiles[] = $aInfo;
								$aValues[] = $aInfo['name'];
							}
						}
					}
				}
			}

			// Store file info
			$this->aSettings['_files'] = $aFiles;
			$this->aSettings['_values'] = $aValues;
		}

		private function _doPostMultiLanguage()
		{
			$aValues = [];

			foreach($this->oForm->getLanguages() as $sLanguage)
			{
				$aValues[$sLanguage] = clsPost::getText($this->aSettings['input_name'] . '__' . $sLanguage);
			}

			return $aValues;
		}

		public function doStoreFiles()
		{
			if(!in_array($this->aSettings['input_type'], ['upload_bulk', 'upload_document', 'upload_documents', 'upload_file', 'upload_files', 'upload_image', 'upload_images']))
			{
				return true;
			}

			$sUploadPath = $this->aSettings['upload_path'];

			if($sUploadPath && is_dir($sUploadPath) && is_writable($sUploadPath))
			{
				$aFiles = [];
				$aValues = [];

				foreach($this->aSettings['_files'] as $aInfo)
				{
					if(empty($aInfo['upload']))
					{
						$aFiles[] = $aInfo;
						$aValues[] = $aInfo['relative_path'];
					}
					else
					{
						$sName = clsFile::getName($aInfo['name'], true, true);
						$sExtension = clsFile::getExtension($aInfo['name']);

						if($sExtension == 'jpeg')
						{
							$sExtension = 'jpg';
						}

						do
						{
							if(empty($this->aSettings['upload_random_name']))
							{
								$sFileName = clsString::toSlug($sName) . '.' . clsRandom::getCode(32) . '.' . $sExtension;
							}
							else
							{
								$sFileName = clsRandom::getCode(16) . '.' . $sExtension;
							}

							$sFilePath = $sUploadPath . '/' . $sFileName;
						}
						while(is_file($sFilePath));

						if(rename($aInfo['data_path'], $sFilePath))
						{
							@chmod($sFilePath, 0777);
							@unlink($aInfo['info_path']);

							$aFiles[] = clsMedia::getFileInfo($sFilePath, false);
							$aValues[] = clsMedia::getFilePath($sFilePath, false, false);


							// Resize images
							if(!empty($this->aSettings['upload_resize']) && in_array($sExtension, ['gif', 'jpg', 'jpeg', 'png', 'webp']))
							{
								$iMax = 800;

								if(is_numeric($this->aSettings['upload_resize']))
								{
									$iMax = intval($this->aSettings['upload_resize']);
								}

								clsImage::getResizeByMax($sFilePath, $sFilePath, $iMax, $iMax, 90);
							}
						}
					}
				}

				$this->aSettings['_files'] = $aFiles;

				if(empty($aValues))
				{
					$this->aSettings['_value'] = null;
					$this->aSettings['_values'] = null;
				}
				elseif(in_array($this->aSettings['input_type'], ['upload_document', 'upload_file', 'upload_image']))
				{
					$this->aSettings['_value'] = trim(strval($aValues[0]));
				}
				else
				{
					$this->aSettings['_values'] = $aValues;
				}
			}
			else
			{
				clsDebug::quit('Cannot upload files to: ' . $sUploadPath, __FILE__, __LINE__);
			}
		}

		private function _getInputLabel()
		{
			$sHtml = '';

			if(!empty($this->aSettings['input_label']))
			{
				$sHtml .= '<div class="input-labels"><div class="input-label">' . clsHtml::escapeHtml($this->aSettings['input_label']) . '</div></div>';
			}

			return $sHtml;
		}

		public function getBreakpoints()
		{
			if(!empty($this->aSettings['filemanager_breakpoints']) && is_array($this->aSettings['filemanager_breakpoints']))
			{
				return $this->aSettings['filemanager_breakpoints'];
			}

			return $this->aBreakpoints;
		}

		public function getImageAlignOptions(string|false $sEmptyLabel = false)
		{
			$aImageAlignOptions = [
				['label' => t('Top / Left'), 'value' => 'left top'],
				['label' => t('Top / Center'), 'value' => 'center top'],
				['label' => t('Top / Right'), 'value' => 'right top'],
				['label' => t('Middle / Left'), 'value' => 'left center'],
				['label' => t('Middle / Center'), 'value' => 'center center'],
				['label' => t('Middle / Right'), 'value' => 'right center'],
				['label' => t('Bottom / Left'), 'value' => 'left bottom'],
				['label' => t('Bottom / Center'), 'value' => 'center bottom'],
				['label' => t('Bottom / Right'), 'value' => 'right bottom'],
			];

			if($sEmptyLabel)
			{
				return array_merge([['label' => $sEmptyLabel, 'value' => '']], $aImageAlignOptions);
			}

			return $aImageAlignOptions;
		}

		public function getImageRatioOptions(string|false $sEmptyLabel = false)
		{
			$aImageRatioOptions = [
				['label' => '1:1', 'value' => '1x1', 'group' => 'Ratio (w:h)'],
				['label' => '1:2', 'value' => '1x2', 'group' => 'Ratio (w:h)'],
				['label' => '1:3', 'value' => '1x3', 'group' => 'Ratio (w:h)'],
				['label' => '1:4', 'value' => '1x4', 'group' => 'Ratio (w:h)'],
				['label' => '1:5', 'value' => '1x5', 'group' => 'Ratio (w:h)'],
				['label' => '2:1', 'value' => '2x1', 'group' => 'Ratio (w:h)'],
				['label' => '2:2', 'value' => '2x2', 'group' => 'Ratio (w:h)'],
				['label' => '2:3', 'value' => '2x3', 'group' => 'Ratio (w:h)'],
				['label' => '2:4', 'value' => '2x4', 'group' => 'Ratio (w:h)'],
				['label' => '2:5', 'value' => '2x5', 'group' => 'Ratio (w:h)'],
				['label' => '3:1', 'value' => '3x1', 'group' => 'Ratio (w:h)'],
				['label' => '3:2', 'value' => '3x2', 'group' => 'Ratio (w:h)'],
				['label' => '3:3', 'value' => '3x3', 'group' => 'Ratio (w:h)'],
				['label' => '3:4', 'value' => '3x4', 'group' => 'Ratio (w:h)'],
				['label' => '3:5', 'value' => '2x5', 'group' => 'Ratio (w:h)'],
				['label' => '4:1', 'value' => '4x1', 'group' => 'Ratio (w:h)'],
				['label' => '4:2', 'value' => '4x2', 'group' => 'Ratio (w:h)'],
				['label' => '4:3', 'value' => '4x3', 'group' => 'Ratio (w:h)'],
				['label' => '4:4', 'value' => '4x4', 'group' => 'Ratio (w:h)'],
				['label' => '4:5', 'value' => '4x5', 'group' => 'Ratio (w:h)'],
				['label' => '5:1', 'value' => '5x1', 'group' => 'Ratio (w:h)'],
				['label' => '5:2', 'value' => '5x2', 'group' => 'Ratio (w:h)'],
				['label' => '5:3', 'value' => '5x3', 'group' => 'Ratio (w:h)'],
				['label' => '5:4', 'value' => '5x4', 'group' => 'Ratio (w:h)'],
				['label' => '5:5', 'value' => '5x5', 'group' => 'Ratio (w:h)'],
				['label' => '9:16', 'value' => '16x9', 'group' => 'Ratio (w:h)'],
				['label' => '16:9', 'value' => '16x9', 'group' => 'Ratio (w:h)'],
				['label' => '100', 'value' => '100', 'group' => 'Height (pixels)'],
				['label' => '150', 'value' => '150', 'group' => 'Height (pixels)'],
				['label' => '200', 'value' => '200', 'group' => 'Height (pixels)'],
				['label' => '250', 'value' => '250', 'group' => 'Height (pixels)'],
				['label' => '300', 'value' => '300', 'group' => 'Height (pixels)'],
				['label' => '350', 'value' => '350', 'group' => 'Height (pixels)'],
				['label' => '400', 'value' => '400', 'group' => 'Height (pixels)'],
				['label' => '450', 'value' => '450', 'group' => 'Height (pixels)'],
				['label' => '500', 'value' => '500', 'group' => 'Height (pixels)'],
				['label' => '550', 'value' => '550', 'group' => 'Height (pixels)'],
				['label' => '600', 'value' => '600', 'group' => 'Height (pixels)'],
			];

			if($sEmptyLabel)
			{
				return array_merge([['label' => $sEmptyLabel, 'value' => '']], $aImageRatioOptions);
			}

			return $aImageRatioOptions;
		}

		public function getImageSizeOptions(string|false $sEmptyLabel = false)
		{
			$aImageSizeOptions = [
				// ['label' => 'Auto', 'value' => 'auto'],
				['label' => 'Cover', 'value' => 'cover'],
				['label' => 'Contain', 'value' => 'contain'],
				['label' => 'Stretch', 'value' => 'stretch'],
			];

			if($sEmptyLabel)
			{
				return array_merge([['label' => $sEmptyLabel, 'value' => '']], $aImageSizeOptions);
			}

			return $aImageSizeOptions;
		}

		public function getSetting(string $sKey, $xDefault = null)
		{
			if(array_key_exists($sKey, $this->aSettings))
			{
				return $this->aSettings[$sKey];
			}

			return $xDefault;
		}

		public function getSettings()
		{
			return $this->aSettings;
		}

		public function getTab()
		{
			return empty($this->aSettings['tab']) ? null : $this->aSettings['tab'];
		}

		public function hasTranslations()
		{
			return in_array($this->aSettings['input_type'], ['textarea_multilanguage', 'textfield_multilanguage']);
		}

		public function isDisplay()
		{
			return !empty($this->aSettings['display']);
		}

		public function isGroup(mixed $sGroupName)
		{
			if(is_string($sGroupName))
			{
				return clsString::isEqual($this->aSettings['group'], $sGroupName);
			}
			elseif(is_array($sGroupName))
			{
				return in_array($this->aSettings['group'], $sGroupName);
			}
			elseif(is_bool($sGroupName))
			{
				if($sGroupName === false)
				{
					return empty($this->aSettings['group']);
				}
				elseif($sGroupName === true)
				{
					return !empty($this->aSettings['group']);
				}
			}

			return false;
		}

		public function isLanguage(mixed $sLanguageCode)
		{
			if($this->hasTranslationValue($sLanguageCode))
			{
				return ($sLanguageCode !== false);
			}
			elseif(empty($this->aSettings['language']))
			{
				return ($sLanguageCode === false);
			}
			elseif($sLanguageCode === true)
			{
				return ($this->aSettings['language'] === $this->oForm->getLanguage());
			}
			elseif(is_string($sLanguageCode))
			{
				return ($this->aSettings['language'] === $sLanguageCode);
			}
			elseif(is_array($sLanguageCode))
			{
				return in_array($this->aSettings['language'], $sLanguageCode);
			}

			return false;
		}

		public function isTab(string $sTabValue)
		{
			return !empty($this->aSettings['tab']) && ($this->aSettings['tab'] == $sTabValue);
		}

		public function isTranslation(?string $sLanguageCode)
		{
			if(empty($sLanguageCode))
			{
				return !in_array($this->aSettings['input_type'], ['textarea_multilanguage', 'textfield_multilanguage']);
			}

			return in_array($this->aSettings['input_type'], ['textarea_multilanguage', 'textfield_multilanguage']);
		}

		public function isValid(bool $bRevalidate = false)
		{
			if($bRevalidate || is_null($this->bInputValid))
			{
				if($this->aSettings['_array'])
				{
					$this->bInputValid = false;

					if($this->aSettings['multiple'])
					{
						foreach($this->aSettings['_values'] as $sValue)
						{
							if(!$this->_isValid($sValue, $this->aSettings))
							{
								return false;
							}
						}
					}
					else
					{
						foreach($this->aSettings['_values'] as $iInputIndex => $sValue)
						{
							if(empty($this->aSettings['_index_options'][$iInputIndex]))
							{
								if(!$this->_isValid($sValue, $this->aSettings))
								{
									return false;
								}
							}
							elseif(!$this->_isValid($sValue, array_merge($this->aSettings, $this->aSettings['_index_options'][$iInputIndex])))
							{
								return false;
							}
						}
					}

					if(is_numeric($this->aSettings['max_count']))
					{
						if(sizeof($this->aSettings['_values']) > $this->aSettings['max_count'])
						{
							$this->addMessage('error', clsLanguage::getText('resourceform', 'Too many values.'), __FILE__, __LINE__);
							return false;
						}
					}

					if(is_numeric($this->aSettings['min_count']))
					{
						if(sizeof($this->aSettings['_values']) < $this->aSettings['min_count'])
						{
							$this->addMessage('error', clsLanguage::getText('resourceform', 'Too few values.'), __FILE__, __LINE__);
							return false;
						}
					}

					$this->bInputValid = true;
				}
				else
				{
					$this->bInputValid = $this->_isValid($this->aSettings['_value'], $this->aSettings);
				}
			}

			return $this->bInputValid;
		}

		protected function _isValid(string $sValue, array $aOptions)
		{
			if(is_empty($sValue))
			{
				if(!empty($aOptions['required']))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value cannot be empty.'), __FILE__, __LINE__);
					return false;
				}

				return true;
			}

			if(is_numeric($aOptions['max_length']))
			{
				if(strlen($sValue) > $aOptions['max_length'])
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is too long.'), __FILE__, __LINE__);
					return false;
				}
			}

			if(is_numeric($aOptions['min_length']))
			{
				if(strlen($sValue) < $aOptions['min_length'])
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is too short.'), __FILE__, __LINE__);
					return false;
				}
			}

			if(is_numeric($aOptions['max_value']))
			{
				if(clsString::toFloat($sValue) > $aOptions['max_value'])
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is too high.'), __FILE__, __LINE__);
					return false;
				}
			}

			if(is_numeric($aOptions['min_value']))
			{
				if(clsString::toFloat($sValue) < $aOptions['min_value'])
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is too low.'), __FILE__, __LINE__);
					return false;
				}
			}

			if($aOptions['pattern'])
			{
				if($aOptions['pattern'] == '#OPTION#')
				{
					if(!empty($aOptions['options_search']))
					{
						$aSearchParams = (empty($this->aSettings['options_search_params']) ? [] : $this->aSettings['options_search_params']);
						$aAvailableOptions = call_user_func($this->aSettings['options_search'], $aSearchParams, [$sValue]) ?: [];

						if(!in_array($sValue, clsResourceField::getSelectValues($aAvailableOptions ?: [])))
						{
							$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is not a valid option.'), __FILE__, __LINE__);
							return false;
						}
					}
					elseif(!in_array($sValue, clsResourceField::getSelectValues($aOptions['options'] ?: [])))
					{
						$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is not a valid option.'), __FILE__, __LINE__);
						return false;
					}
				}
				elseif($aOptions['pattern'] == '#UNIT#')
				{
					if(!in_array($sValue, clsResourceField::getSelectValues($aOptions['units'] ?: [])))
					{
						$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is not a valid unit.'), __FILE__, __LINE__);
						return false;
					}
				}
				elseif(preg_match('/' . str_replace('/', '\/', $aOptions['pattern']) . '/', $sValue) === false)
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
			}

			// Custom validation function
			if($aOptions['input_type'] == 'textfield_date')
			{
				if(!clsSyntax::isDate($sValue))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
			}
			elseif($aOptions['input_type'] == 'textfield_datetime')
			{
				if(($aOptions['_class'] == 'textfield-datetime-date') && !clsSyntax::isDate($sValue))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
				elseif(($aOptions['_class'] == 'textfield-datetime-time') && !clsSyntax::isTime($sValue))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
			}
			elseif($aOptions['input_type'] == 'textfield_iban')
			{
				if(!clsSyntax::isIban($sValue))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
			}
			elseif($aOptions['input_type'] == 'textfield_period')
			{
				if(($aOptions['_class'] == 'textfield-period-start') && !clsSyntax::isDate($sValue))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
				elseif(($aOptions['_class'] == 'textfield-period-stop') && !clsSyntax::isDate($sValue))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
			}
			elseif($aOptions['input_type'] == 'textfield_phone')
			{
				if(!clsSyntax::isPhone($sValue))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
			}
			elseif($aOptions['input_type'] == 'textfield_range')
			{
				if(!clsSyntax::isFloat($sValue))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
			}
			elseif($aOptions['input_type'] == 'textfield_time')
			{
				if(!clsSyntax::isTime($sValue))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
			}
			elseif($aOptions['input_type'] == 'textfield_timestamp')
			{
				if(($aOptions['_class'] == 'textfield-timestamp-date') && !clsSyntax::isDate($sValue))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
				elseif(($aOptions['_class'] == 'textfield-timestamp-time') && !clsSyntax::isTime($sValue))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
			}
			elseif(in_array($aOptions['input_type'], ['upload_document', 'upload_file', 'upload_image']))
			{
				$sFileExtension = clsFile::getExtension($sValue);
				$aFileExtensions = explode('|', FILE_EXTENSIONS_UPLOAD);

				if(!empty($aOptions['upload_extensions']))
				{
					$aFileExtensions = clsString::toArray($aOptions['upload_extensions']);
				}
				elseif(in_array($aOptions['input_type'], ['upload_document', 'upload_documents']))
				{
					$aFileExtensions = explode('|', FILE_EXTENSIONS_DOCUMENT);
				}
				elseif(in_array($aOptions['input_type'], ['upload_image', 'upload_images']))
				{
					$aFileExtensions = explode('|', FILE_EXTENSIONS_IMAGE);
				}

				if(!in_array($sFileExtension, $aFileExtensions))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'File has an invalid extension (.{0}).', [$sFileExtension]), __FILE__, __LINE__);
					return false;
				}
			}
			elseif(in_array($aOptions['input_type'], ['upload_bulk', 'upload_documents', 'upload_files', 'upload_images']))
			{
				$sFileExtension = clsFile::getExtension($sValue);
				$aFileExtensions = explode('|', FILE_EXTENSIONS_UPLOAD);

				if(!empty($aOptions['upload_extensions']))
				{
					$aFileExtensions = clsString::toArray($aOptions['upload_extensions']);
				}
				elseif(in_array($aOptions['input_type'], ['upload_document', 'upload_documents']))
				{
					$aFileExtensions = explode('|', FILE_EXTENSIONS_DOCUMENT);
				}
				elseif(in_array($aOptions['input_type'], ['upload_image', 'upload_images']))
				{
					$aFileExtensions = explode('|', FILE_EXTENSIONS_IMAGE);
				}

				if(!in_array($sFileExtension, $aFileExtensions))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'File has an invalid extension (.{0}).', [$sFileExtension]), __FILE__, __LINE__);
					return false;
				}
			}

			if(!empty($aOptions['input_validation']) && is_callable($aOptions['input_validation']))
			{
				if(!call_user_func_array($aOptions['input_validation'], [$this, $aOptions, $sValue]))
				{
					$this->addMessage('error', clsLanguage::getText('resourceform', 'Value is invalid.'), __FILE__, __LINE__);
					return false;
				}
			}

			return true;
		}

		public function isArray()
		{
			return $this->aSettings['_array'];
		}

		public function isDisabled()
		{
			return !empty($this->aSettings['disabled']) || !empty($this->oForm->isDisabled());
		}

		public function isEmpty()
		{
			if($this->aSettings['_array'])
			{
				if(sizeof($this->aSettings['_values']))
				{
					foreach($this->aSettings['_values'] as $v)
					{
						if(!is_empty($v))
						{
							return true;
						}
					}
				}
			}
			elseif(!is_empty($this->aSettings['_value']))
			{
				return true;
			}

			return false;
		}

		public function isHidden()
		{
			return !empty($this->aSettings['hidden']);
		}

		public function isTextfieldHidden()
		{
			return ($this->aSettings['input_type'] == 'textfield_hidden');
		}

		public function isNameless()
		{
			return empty($this->aSettings['input_name']);
		}

		public function isReadonly()
		{
			return !empty($this->aSettings['readonly']);
		}

		public function isQueryValue()
		{
			return !empty($this->aSettings['query']);
		}

		public function getFieldAttributes()
		{
			return ' class="resourcefield-input resourcefield-' . clsString::toSlug($this->aSettings['input_type']) . (empty($this->aSettings['scroll']) ? '' : ' ' . clsString::toSlug($this->aSettings['input_type']) . '-scroll') . '"';
		}

		public function getFiles()
		{
			return ($this->aSettings['_files'] ?: []);
		}

		public function getInputValue($xKey = null, $xDefault = '')
		{
			if($this->aSettings['_array'])
			{
				if(is_null($xKey))
				{
					return $this->aSettings['_values'];
				}
				elseif(array_key_exists($xKey, $this->aSettings['_values']))
				{
					return $this->aSettings['_values'][$xKey];
				}
			}
			elseif(!is_null($this->aSettings['_value']))
			{
				return $this->aSettings['_value'];
			}

			return $xDefault;
		}

		public function getLabel(array|bool $bRequired = false)
		{
			$sLabel = '';

			if(!empty($this->aSettings['label']))
			{
				$sLabel = $this->aSettings['label'];

				if($bRequired && !$this->isDisabled())
				{
					$sLabel .= ' *';
				}
			}

			return $sLabel;
		}

		public function getId()
		{
			return ($this->aSettings['input_id'] ?: '');
		}

		public function getMessages()
		{
			return $this->aMessages;
		}

		public function getName()
		{
			return ($this->aSettings['input_name'] ?: '');
		}

		public function getPattern()
		{
			return '';
		}

		public function getPlaceholder()
		{
			return '';
		}

		public function getQueryValue()
		{
			if($this->isQueryValue())
			{
				if($this->aSettings['_array'])
				{
					if(is_empty($this->aSettings['_values']))
					{
						if($this->hasTranslations())
						{
							return $this->aSettings['_values'];
						}

						return null;
					}
					elseif($this->aSettings['input_type'] == 'textfield_datetime') // Parse to "YYYYMMDD","HHIISS"
					{
						if(clsSyntax::isDate($this->aSettings['_values'][0]))
						{
							$this->aSettings['_values'][0] = clsDate::toInt($this->aSettings['_values'][0]);

							if(clsSyntax::isTime($this->aSettings['_values'][1]))
							{
								$this->aSettings['_values'][1] = clsTime::toInt($this->aSettings['_values'][1]);
							}
							else
							{
								return null;
							}
						}
						else
						{
							return null;
						}
					}
					elseif($this->aSettings['input_type'] == 'textfield_float') // Replace "," for "."
					{
						if(clsSyntax::isFloat($this->aSettings['_values'][0]))
						{
							$this->aSettings['_values'][0] = clsString::toFloat($this->aSettings['_values'][0], $this->aSettings['decimals']);
						}
						else
						{
							return null;
						}
					}
					elseif($this->aSettings['input_type'] == 'textfield_date_minmax') // Replace "," for "."
					{
						if(clsSyntax::isDate($this->aSettings['_values'][0]))
						{
							$this->aSettings['_values'][0] = clsDate::toInt($this->aSettings['_values'][0]);
						}

						if(clsSyntax::isDate($this->aSettings['_values'][1]))
						{
							$this->aSettings['_values'][1] = clsDate::toInt($this->aSettings['_values'][1]);
						}
					}
					elseif($this->aSettings['input_type'] == 'textfield_minmax') // Replace "," for "."
					{
						if(clsSyntax::isFloat($this->aSettings['_values'][0]))
						{
							$this->aSettings['_values'][0] = clsString::toFloat($this->aSettings['_values'][0], $this->aSettings['decimals']);
						}

						if(clsSyntax::isFloat($this->aSettings['_values'][1]))
						{
							$this->aSettings['_values'][1] = clsString::toFloat($this->aSettings['_values'][1], $this->aSettings['decimals']);
						}
					}
					elseif($this->aSettings['input_type'] == 'textfield_period') // Parse to "YYYYMMDD","YYYYMMDD"
					{
						if(clsSyntax::isDate($this->aSettings['_values'][0]))
						{
							$this->aSettings['_values'][0] = clsDate::toInt($this->aSettings['_values'][0]);

							if(clsSyntax::isDate($this->aSettings['_values'][1]))
							{
								$this->aSettings['_values'][1] = clsDate::toInt($this->aSettings['_values'][1]);
							}
							else
							{
								return null;
							}
						}
						else
						{
							return null;
						}
					}
					elseif($this->aSettings['input_type'] == 'textfield_timestamp') // Parse to unix-timestamp
					{
						if(clsSyntax::isDate($this->aSettings['_values'][0]))
						{
							$this->aSettings['_values'][0] = clsDate::toInt($this->aSettings['_values'][0]);

							if(clsSyntax::isTime($this->aSettings['_values'][1]))
							{
								$this->aSettings['_values'][1] = clsTime::toInt($this->aSettings['_values'][1]);

								$aDate = clsDate::toArray($this->aSettings['_values'][0]);
								$aTime = clsTime::toArray($this->aSettings['_values'][1]);

								return mktime($aTime['hour'], $aTime['minute'], $aTime['second'], $aDate['month'], $aDate['day'], $aDate['year']);
							}
							else
							{
								$aDate = clsDate::toArray($this->aSettings['_values'][0]);
								return mktime(0, 0, 0, $aDate['month'], $aDate['day'], $aDate['year']);
							}
						}
						else
						{
							return null;
						}
					}

					return $this->aSettings['_values'];
				}
				else
				{
					if(is_empty($this->aSettings['_value']))
					{
						return null;
					}
					elseif($this->aSettings['input_type'] == 'textfield_date')
					{
						if(clsSyntax::isDate($this->aSettings['_value']))
						{
							return clsDate::toInt($this->aSettings['_value']);
						}

						return null;
					}
					elseif($this->aSettings['input_type'] == 'textfield_float') // Replace "," for "."
					{
						if(clsSyntax::isFloat($this->aSettings['_value']))
						{
							$this->aSettings['_value'] = clsString::toFloat($this->aSettings['_value'], $this->aSettings['decimals']);
						}
						else
						{
							return null;
						}
					}
					elseif($this->aSettings['input_type'] == 'textfield_phone')
					{
						if(clsSyntax::isPhone($this->aSettings['_value']))
						{
							return clsString::toPhone($this->aSettings['_value'], false);
						}

						return null;
					}
					elseif($this->aSettings['input_type'] == 'textfield_range') // Replace "," for "."
					{
						if(clsSyntax::isFloat($this->aSettings['_value']))
						{
							$this->aSettings['_value'] = clsString::toFloat($this->aSettings['_value'], $this->aSettings['decimals']);
						}
						else
						{
							return null;
						}
					}
					elseif($this->aSettings['input_type'] == 'textfield_time')
					{
						if(clsSyntax::isTime($this->aSettings['_value']))
						{
							return clsTime::toInt($this->aSettings['_value']);
						}

						return null;
					}
					elseif($this->aSettings['input_type'] == 'textfield_timestamp')
					{
						if(clsSyntax::isInt($this->aSettings['_value']))
						{
							return intval($this->aSettings['_value']);
						}

						return null;
					}

					return $this->aSettings['_value'];
				}
			}

			return null;
		}

		public function getTitle()
		{
			return '';
		}

		private function _getUnitsHtml(int $iInputIndex = 1)
		{
			$sInputUnits = '';

			if(is_array($this->aSettings['units']) && sizeof($this->aSettings['units']))
			{
				// Find selected value
				$sUnitValue = $this->getInputValue($iInputIndex, $this->aSettings['units_default']);

				$sInputUnits .= '<select class="select select-units"' . ($this->isDisabled() ? ' disabled="disabled"' : '') . ' id="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iInputIndex . '" name="' . clsString::escapeHtml($this->aSettings['input_name']) . '[' . $iInputIndex . ']"' . ($this->aSettings['readonly'] ? ' readonly="readonly"' : '') . '>';
				$sInputUnits .= clsResourceField::getSelectOptions($this->aSettings['units'] ?: [], $sUnitValue);
				$sInputUnits .= '</select>';
			}

			return $sInputUnits;
		}

		public function getValue()
		{
			if($this->aSettings['_array'])
			{
				return $this->aSettings['_values'];
			}
			else
			{
				return $this->aSettings['_value'];
			}
		}

		public function getInputAttributes(string|int|null $iOptionIndex = null, array $aCustomOptions = [])
		{
			if(is_numeric($iOptionIndex) && !empty($this->aSettings['_index_options'][$iOptionIndex]))
			{
				$aOptions = array_merge($this->aSettings, $this->aSettings['_index_options'][$iOptionIndex]);
			}
			else
			{
				$aOptions = $this->aSettings;
			}

			$aOptions = array_merge($aOptions, $aCustomOptions);

			$sAttributes = '';

			$sInputPattern = (is_null($aOptions['pattern']) ? $this->getPattern() : $aOptions['pattern']);
			$sInputType = clsString::toSlug($aOptions['input_type']);
			$aInputType = explode('-', $sInputType);

			$aValidation = [];
			$aValidation['input_type'] = $aOptions['input_type'];
			$aValidation['input_validation'] = $aOptions['input_validation'];
			$aValidation['required'] = !empty($aOptions['required']);

			// Autocapitalize
			if(is_false($aOptions['autocapitalize']))
			{
				$sAttributes .= ' autocapitalize="off"';
			}

			// Autocomplete
			if(is_false($aOptions['autocomplete']))
			{
				$sAttributes .= ' autocomplete="off"';
			}

			// Autocorrect
			if(is_false($aOptions['autocorrect']))
			{
				$sAttributes .= ' autocorrect="off"';
			}

			$sLanguage = '';

			if(!empty($aOptions['language']))
			{
				if(is_true($aOptions['language'], true))
				{
					$sLanguage = 'language language-' . $this->oForm->getLanguage();
				}
				elseif(clsSyntax::isLanguageCode($aOptions['language']))
				{
					$sLanguage = 'language language-' . $aOptions['language'];
				}
			}

			$sInputSubmit = ((array_key_exists('submit', $aOptions) && is_false($aOptions['submit'])) ? 'no-submit' : '') . (array_key_exists('submit', $aOptions) && (($aOptions['submit'] === 'btn') ? 'btn-submit' : ''));

			// Class
			$sAttributes .= ' class="' . trim(implode(' ', array_filter([$aInputType[0], $sInputType, $aOptions['input_class'], $aOptions['_class'], $sInputSubmit, ('width-' . ($aOptions['size'] ?: 'auto')), $sLanguage, 'not_empty', $sInputSubmit]))) . '"';

			// Data-Helper
			if(!empty($aOptions['helper']))
			{
				$sAttributes .= ' data-resourcefield-helper="' . clsString::escapeHtml($aOptions['helper']) . '"';
				$sAttributes .= ' data-helper-decimals="' . clsString::escapeHtml($aOptions['helper_decimals']) . '"';
				$sAttributes .= ' data-helper-factor="' . clsString::escapeHtml($aOptions['helper_factor']) . '"';

				$aValidation['helper'] = $aOptions['helper'];
			}

			// Data-Pattern
			if($sInputPattern)
			{
				// $sAttributes .= ' pattern="' . clsString::escapeHtml($sInputPattern) . '"';
				$aValidation['pattern'] = $aOptions['pattern'];
			}

			// Decimals allowed?
			$aValidation['decimals'] = (is_numeric($aOptions['decimals']) ? intval($aOptions['decimals']) : null);

			// Input disabled?
			if($aOptions['disabled'] || $this->isDisabled())
			{
				$sAttributes .= ' disabled="disabled"';
			}

			// Custom field height
			if($aOptions['height'] && in_array($aOptions['input_type'], ['textarea_code', 'textarea_csv', 'textarea_html', 'textarea_json', 'textarea_psv', 'textarea_ssv', 'textarea_multilanguage', 'textarea_text', 'textarea_ubb', 'textarea_wysiwyg']))
			{
				$sInputHeight = 'height: ' . intval($aOptions['height']) . 'px;';

				if(empty($aOptions['input_style']))
				{
					$aOptions['input_style'] = $sInputHeight;
				}
				else
				{
					$aOptions['input_style'] .= $sInputHeight;
				}
			}

			// ID
			if($aOptions['input_id'])
			{
				$sAttributes .= ' id="' . clsString::escapeHtml($aOptions['input_id']) . (is_empty($iOptionIndex) ? '' : '__' . $iOptionIndex) . '"';
			}

			if(!empty($this->aSettings['input_format']))
			{
				$aValidation['input_format'] = $this->aSettings['input_format'];
			}
			elseif(!empty($this->aSettings['format']))
			{
				$aValidation['input_format'] = $this->aSettings['format'];
			}

			if(!empty($aOptions['language']))
			{
				if(is_true($aOptions['language'], true))
				{
					$sAttributes .= ' lang="' . $this->oForm->getLanguage() . '"';
				}
				elseif(clsSyntax::isLanguageCode($aOptions['language']))
				{
					$sAttributes .= ' lang="' . $aOptions['language'] . '"';
				}
			}

			// Max count
			if(!is_empty($aOptions['max_count']) && !is_false($aOptions['max_count']))
			{
				$aValidation['max_count'] = $aOptions['max_count'];
			}

			// Max length
			if(!is_empty($aOptions['max_length']) && !is_false($aOptions['max_length']))
			{
				$sAttributes .= ' maxlength="' . intval($aOptions['max_length']) . '"';
				$aValidation['max_length'] = $aOptions['max_length'];
			}

			// Max size
			if(!is_empty($aOptions['max_size']) && !is_false($aOptions['max_size']))
			{
				$aValidation['max_size'] = $aOptions['max_size'];
			}

			// Max value
			if(!is_empty($aOptions['max_value']) && !is_false($aOptions['max_value']))
			{
				$sAttributes .= ' max="' . intval($aOptions['max_value']) . '"';
				$aValidation['max_value'] = $aOptions['max_value'];
			}

			// Min count
			if(!is_empty($aOptions['min_count']) && !is_false($aOptions['min_count']))
			{
				$aValidation['min_count'] = $aOptions['min_count'];
			}

			// Min length
			if(!is_empty($aOptions['min_length']) && !is_false($aOptions['min_length']))
			{
				$sAttributes .= ' minlength="' . intval($aOptions['min_length']) . '"';
				$aValidation['min_length'] = $aOptions['min_length'];
			}

			// Min size
			if(!is_empty($aOptions['min_size']) && !is_false($aOptions['min_size']))
			{
				$aValidation['min_size'] = $aOptions['min_size'];
			}

			// Min value
			if(!is_empty($aOptions['min_value']) && !is_false($aOptions['min_value']))
			{
				$sAttributes .= ' min="' . intval($aOptions['min_value']) . '"';
				$aValidation['min_value'] = $aOptions['min_value'];
			}

			// Name
			if($aOptions['input_name'])
			{
				$sAttributes .= ' name="' . clsString::escapeHtml($aOptions['input_name']) . (is_empty($iOptionIndex) ? '' : '[' . $iOptionIndex . ']') . '"';
			}

			// Events
			if($sEvents = $this->getInputEvents())
			{
				$sAttributes .= ' ' . $sEvents;
			}

			// Placeholder
			if(array_key_exists('placeholder', $aOptions) && !is_empty($aOptions['placeholder']))
			{
				$sAttributes .= ' placeholder="' . clsString::escapeHtmlNL($aOptions['placeholder']) . '"';
			}

			// Input readonly?
			if($aOptions['readonly'])
			{
				$sAttributes .= ' readonly="readonly"';
			}

			// Input required?
			if($aOptions['required'] === 2)
			{
				$sAttributes .= ' required="required"';
			}

			// Spellcheck
			if(is_false($aOptions['spellcheck']))
			{
				$sAttributes .= ' spellcheck="false"';
			}

			if(!empty($aOptions['input_style']))
			{
				$sAttributes .= ' style="' . clsString::escapeHtml($aOptions['input_style']) . '"';
			}
			elseif(!empty($aOptions['lowercase']))
			{
				$sAttributes .= ' style="text-transform: lowercase;"';
			}
			elseif(!empty($aOptions['uppercase']))
			{
				$sAttributes .= ' style="text-transform: uppercase;"';
			}

			if($aOptions['title'])
			{
				$sAttributes .= ' title="' . clsString::escapeHtml($aOptions['title']) . '"';
			}
			elseif(!empty($aOptions['input_examples']) && is_array($aOptions['input_examples']))
			{
				$sTranslation = 'Example: ';
				$aExamples = [];
				$iExampleCount = 0;

				foreach($aOptions['input_examples'] as $k => $v)
				{
					if(is_strnum($v))
					{
						$aExamples[] = strval($v);
						$sTranslation .= ($iExampleCount ? ', ' : '') . '{' . $k . '}';
						$iExampleCount++;
					}
				}

				if($iExampleCount)
				{
					$sAttributes .= ' title="' . clsLanguage::getHtml('resourceform', $sTranslation, $aExamples) . '"';
					$aValidation['examples'] = clsLanguage::getText('resourceform', $sTranslation, $aExamples);
				}
			}

			$sAttributes .= ' validation-data="' . clsString::escapeHtml(clsArray::toJson($aValidation)) . '"';

			return $sAttributes;
		}

		public function getInputEvents()
		{
			$sEvents = '';

			// Events
			if(!empty($this->aSettings['onblur']))
			{
				$sEvents .= ' onblur="' . clsString::escapeHtml($this->aSettings['onblur']) . '"';
			}

			if(!empty($this->aSettings['onchange']))
			{
				$sEvents .= ' onchange="' . clsString::escapeHtml(clsHtml::addJavascript($this->aSettings['onchange']), false) . '"';
			}

			if(!empty($this->aSettings['onclick']))
			{
				$sEvents .= ' onclick="' . clsString::escapeHtml(clsHtml::addJavascript($this->aSettings['onclick']), false) . '"';
			}

			if(!empty($this->aSettings['onfocus']))
			{
				$sEvents .= ' onfocus="' . clsString::escapeHtml(clsHtml::addJavascript($this->aSettings['onfocus']), false) . '"';
			}

			if(!empty($this->aSettings['oninput']))
			{
				$sEvents .= ' oninput="' . clsString::escapeHtml(clsHtml::addJavascript($this->aSettings['oninput']), false) . '"';
			}

			if(!empty($this->aSettings['oninput']))
			{
				$sEvents .= ' oninput="javascript: ' . clsString::escapeHtml($this->aSettings['oninput'], false) . '"';
			}

			if(!empty($this->aSettings['onkeydown']))
			{
				$sEvents .= ' onkeydown="' . clsString::escapeHtml(clsHtml::addJavascript($this->aSettings['onkeydown']), false) . '"';
			}

			if(!empty($this->aSettings['onkeyup']))
			{
				$sEvents .= ' onkeyup="' . clsString::escapeHtml(clsHtml::addJavascript($this->aSettings['onkeyup']), false) . '"';
			}

			if(!empty($this->aSettings['onmouseout']))
			{
				$sEvents .= ' onmouseout="' . clsString::escapeHtml(clsHtml::addJavascript($this->aSettings['onmouseout']), false) . '"';
			}

			if(!empty($this->aSettings['onmouseover']))
			{
				$sEvents .= ' onmouseover="' . clsString::escapeHtml(clsHtml::addJavascript($this->aSettings['onmouseover']), false) . '"';
			}

			if(!empty($this->aSettings['onselect']))
			{
				$sEvents .= ' onselect="' . clsString::escapeHtml(clsHtml::addJavascript($this->aSettings['onselect']), false) . '"';
			}

			return trim($sEvents);
		}

		public function _getInputHtml()
		{
			$sInputHtml = '';

			$bInputDisabled = $this->isDisabled();
			$bInputReadonly = $this->aSettings['readonly'];
			$bInputRequired = $this->aSettings['required'];

			if(in_array($this->aSettings['input_type'], ['checkbox']))
			{
				$sInputOptions = '';

				foreach($this->aSettings['options'] as $iOptionIndex => $aOption)
				{
					$bDisabled = $bInputDisabled || !empty($aOption['disabled']);
					$bDisplay = (array_key_exists('display', $aOption) ? $aOption['display'] : true);
					$sOnchange = (empty($aOption['onchange']) ? '' : $aOption['onchange']);
					$bSelected = ($aOption['value'] == $this->aSettings['_value']);

					if(!$bDisplay)
					{
						continue;
					}

					$sInputOptions .= '<div class="checkbox-row' . (empty($aOption['class']) ? '' : ' ' . $aOption['class']) . '">';
					$sInputOptions .= '<div class="checkbox-columns">';
					$sInputOptions .= '<div class="checkbox-column"><div class="input"><input' . ($bSelected ? ' checked="checked"' : '') . ' class="checkbox-input"' . ($bDisabled ? ' disabled="disabled"' : '') . ' id="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '" name="' . clsString::escapeHtml($this->aSettings['input_name']) . '"' . ($sOnchange ? ' onchange="' . clsString::escapeHtml($sOnchange) . '"' : '') . ($bInputReadonly ? ' readonly="readonly"' : '') . ' type="checkbox" value="' . clsString::escapeHtml($aOption['value']) . '" validation-data="' . clsString::escapeHtml(clsArray::toJson(array('required' => $bInputRequired))) . '"><label class="checkbox-label" for="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '"></label></div></div>';
					$sInputOptions .= '<div class="checkbox-column"><label class="text" for="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '">' . clsString::escapeHtml($aOption['label']) . '</label></div>';
					$sInputOptions .= '</div>';
					$sInputOptions .= '</div>';

					break;
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>' . $sInputOptions . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['checkboxes_horizontal']))
			{
				$sInputOptions = '';
				$sInputOptions .= '<div class="checkbox-row">';
				$sInputOptions .= '<div class="checkbox-columns">';

				foreach($this->aSettings['options'] as $iOptionIndex => $aOption)
				{
					$bDisabled = $bInputDisabled || !empty($aOption['disabled']);
					$bDisplay = (array_key_exists('display', $aOption) ? $aOption['display'] : true);
					$sOnchange = (empty($aOption['onchange']) ? '' : $aOption['onchange']);
					$bSelected = $this->aSettings['_values'] && not_empty($aOption['value']) && in_array($aOption['value'], $this->aSettings['_values']);

					if(!$bDisplay)
					{
						continue;
					}

					if($iOptionIndex)
					{
						$sInputOptions .= '<div class="checkbox-column checkbox-spacer">&nbsp;</div>';
					}

					$sInputOptions .= '<div class="checkbox-column' . (empty($aOption['class']) ? '' : ' ' . $aOption['class']) . '"><div class="input"><input' . ($bSelected ? ' checked="checked"' : '') . ' class="checkbox-input"' . ($bDisabled ? ' disabled="disabled"' : '') . ' id="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '" name="' . clsString::escapeHtml($this->aSettings['input_name']) . '[' . $iOptionIndex . ']"' . ($sOnchange ? ' onchange="' . clsString::escapeHtml($sOnchange) . '"' : '') . ($bInputReadonly ? ' readonly="readonly"' : '') . '' . ($bInputRequired ? ' required="required"' : '') . ' type="checkbox" value="' . clsString::escapeHtml($aOption['value']) . '"><label class="checkbox-label" for="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '"></label></div></div>';
					$sInputOptions .= '<div class="checkbox-column' . (empty($aOption['class']) ? '' : ' ' . $aOption['class']) . '"><label class="text" for="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '">' . (empty($aOption['html']) ? clsString::escapeHtml($aOption['label']) : $aOption['label']) . '</label></div>';
				}

				$sInputOptions .= '</div>';
				$sInputOptions .= '</div>';

				$sInputHtml .= '<div' . $this->getFieldAttributes() . (is_numeric($this->aSettings['scroll']) ? ' style="max-width: ' . $this->aSettings['scroll'] . 'px;"' : '') . '>' . $sInputOptions . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['checkboxes_vertical']))
			{
				$sInputOptions = '';

				if(!empty($this->aSettings['search']))
				{
					$sInputHtml .= '<div class="checkbox-search"><div class="input"><input onkeyup="JS_RESOURCEFORM.filterCheckboxes(this, event);" placeholder="' . h('Search') . '.." type="text" value=""></div></div>';
				}

				if(!empty($this->aSettings['checkboxes_bulk']))
				{
					$sOnchange = "jQuery(this).closest('.recordfield-column').find('input[type=\"checkbox\"]:enabled').prop('checked', this.checked)";

					$sInputOptions .= '<div class="checkbox-row">';
					$sInputOptions .= '<div class="checkbox-columns">';
					$sInputOptions .= '<div class="checkbox-column"><div class="input"><input class="checkbox-input" id="' . clsString::escapeHtml($this->aSettings['input_id']) . '__bulk" onchange="' . clsString::escapeHtml($sOnchange) . '" type="checkbox" value=""><label class="checkbox-label" for="' . clsString::escapeHtml($this->aSettings['input_id']) . '__bulk"></label></div></div>';
					$sInputOptions .= '<div class="checkbox-column"><label class="text" for="' . clsString::escapeHtml($this->aSettings['input_id']) . '__bulk"><i><b>' . clsLanguage::getHtml('resourceform', 'Check all/none.') . '</b></i></label></div>';
					$sInputOptions .= '</div>';
					$sInputOptions .= '</div>';
				}

				foreach($this->aSettings['options'] as $iOptionIndex => $aOption)
				{
					$bDisabled = $bInputDisabled || !empty($aOption['disabled']);
					$bDisplay = (array_key_exists('display', $aOption) ? $aOption['display'] : true);
					$sOnchange = (empty($aOption['onchange']) ? '' : $aOption['onchange']);
					$bSelected = $this->aSettings['_values'] && not_empty($aOption['value']) && in_array($aOption['value'], $this->aSettings['_values']);
					$sRowClass = '';

					if(!$bDisplay)
					{
						continue;
					}

					if(array_key_exists('indent', $aOption))
					{
						$sRowClass .= ' indent-' . $aOption['indent'];
					}

					if(array_key_exists('layer', $aOption))
					{
						$sRowClass .= ' layer-' . $aOption['layer'];
					}

					$sInputOptions .= '<div class="checkbox-row' . $sRowClass . (empty($aOption['class']) ? '' : ' ' . $aOption['class']) . '">';
					$sInputOptions .= '<div class="checkbox-columns">';
					$sInputOptions .= '<div class="checkbox-column"><div class="input"><input' . ($bSelected ? ' checked="checked"' : '') . ' class="checkbox-input"' . ($bDisabled ? ' disabled="disabled"' : '') . ' id="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '" name="' . clsString::escapeHtml($this->aSettings['input_name']) . '[' . $iOptionIndex . ']"' . ($sOnchange ? ' onchange="' . clsString::escapeHtml($sOnchange) . '"' : '') . ($bInputReadonly ? ' readonly="readonly"' : '') . '' . ($bInputRequired ? ' required="required"' : '') . ' type="checkbox" value="' . clsString::escapeHtml($aOption['value']) . '"><label class="checkbox-label" for="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '"></label></div></div>';
					$sInputOptions .= '<div class="checkbox-column"><label class="text" for="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '">' . (empty($aOption['html']) ? clsString::escapeHtml($aOption['label']) : $aOption['label']) . '</label></div>';
					$sInputOptions .= '</div>';
					$sInputOptions .= '</div>';
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . (is_numeric($this->aSettings['scroll']) ? ' style="max-height: ' . $this->aSettings['scroll'] . 'px;"' : '') . '>' . $sInputOptions . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['hidden']))
			{
				return '';
			}
			elseif(in_array($this->aSettings['input_type'], ['html']))
			{
				$sValue = ($this->aSettings['_value'] ?: $this->aSettings['default']);
				$sHeight = ($this->aSettings['height'] ? ' style="border: #888888 solid 1px; max-height: ' . $this->aSettings['height'] . 'px; overflow: auto;"' : '');

				if(substr($sValue ?? '', 0, 4) == '<div')
				{
					$sInputHtml .= '<div' . $this->getFieldAttributes() . $sHeight . '>' . ($sValue ?? '') . '</div>';
				}
				else
				{
					$sInputHtml .= '<div' . $this->getFieldAttributes() . $sHeight . '><div class="text html">' . ($sValue ?? '') . '</div></div>';
				}
			}
			elseif(in_array($this->aSettings['input_type'], ['input-sample']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="input-sample' . (empty($this->aSettings['input_class']) ? '' : ' ' . $this->aSettings['input_class']) . '"' . (empty($this->aSettings['input_id']) ? '' : ' id="' . clsString::escapeHtml($this->aSettings['input_id']) . '"') . '>' . ($this->aSettings['_value'] ?: $this->aSettings['default']) . '</div></div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['filemanager_document']))
			{
				if(empty($this->aSettings['filemanager_seo']))
				{
					$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
					$sInputHtml .= '<input name="' . $this->aSettings['input_name'] . '[1]" type="hidden" value="">';
					$sInputHtml .= '<input name="' . $this->aSettings['input_name'] . '[2]" type="hidden" value="">';
					$sInputHtml .= '<div class="input">';
					$sInputHtml .= '<input' . $this->getInputAttributes(0, ['size' => 'auto']) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '">';
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa('fa-file-import', 30) . ' title="' . clsLanguage::getHtml('resourceform', 'Open FileManager') . '" type="button" onclick="' . clsString::escapeHtml('javascript: JS_RESOURCEFORM.selectDocument(\'#' . (empty($this->aSettings['input_id']) ? $this->aSettings['input_name'] : $this->aSettings['input_id']) . '\');') . '"></button>';
					$sInputHtml .= '</div>';
					$sInputHtml .= '<div class="input-labels">';
					$sInputHtml .= '<div class="width-auto"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Source') . '</div></div>';
					$sInputHtml .= '<div class="width-icon">&nbsp;</div>';
					$sInputHtml .= '</div>';
					$sInputHtml .= '</div>';
				}
				else
				{
					$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
					$sInputHtml .= '<div class="input web-grid-areas">';
					$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
					$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Source') . '</div></div>';
					$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' onblur="javascript: this.value = JS_WEBSITE.toSlug(this.value, [\'.\']);" type="text" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>';
					$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Filename') . '</div></div>';
					$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(2) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(2)) . '"></div>';
					$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Title') . '</div></div>';
					$sInputHtml .= '<div class="cell"><button class="resourceform-icon width-icon"' . fa('fa-file-import', 30) . ' title="' . clsLanguage::getHtml('resourceform', 'Open FileManager') . '" type="button" onclick="' . clsString::escapeHtml('javascript: JS_RESOURCEFORM.selectDocument(\'#' . (empty($this->aSettings['input_id']) ? $this->aSettings['input_name'] : $this->aSettings['input_id']) . '\');') . '"></button></div>';
					$sInputHtml .= '<div class="cell"></div>';
					$sInputHtml .= '</div>';
					$sInputHtml .= '</div>';
				}
			}
			elseif(in_array($this->aSettings['input_type'], ['filemanager_file']))
			{
				if(empty($this->aSettings['filemanager_seo']))
				{
					$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
					$sInputHtml .= '<input name="' . $this->aSettings['input_name'] . '[1]" type="hidden" value="">';
					$sInputHtml .= '<input name="' . $this->aSettings['input_name'] . '[2]" type="hidden" value="">';
					$sInputHtml .= '<div class="input">';
					$sInputHtml .= '<input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '">';
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa('fa-file-import', 30) . ' title="' . clsLanguage::getHtml('resourceform', 'Open FileManager') . '" type="button" onclick="' . clsString::escapeHtml('javascript: JS_RESOURCEFORM.selectFile(\'#' . (empty($this->aSettings['input_id']) ? $this->aSettings['input_name'] : $this->aSettings['input_id']) . '\');') . '"></button>';
					$sInputHtml .= '</div>';
					$sInputHtml .= '<div class="input-labels">';
					$sInputHtml .= '<div class="width-auto"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Source') . '</div></div>';
					$sInputHtml .= '<div class="width-icon">&nbsp;</div>';
					$sInputHtml .= '</div>';
					$sInputHtml .= '</div>';
				}
				else
				{
					$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
					$sInputHtml .= '<div class="input web-grid-areas">';
					$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
					$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Source') . '</div></div>';
					$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' onblur="javascript: this.value = JS_WEBSITE.toSlug(this.value, [\'.\']);" type="text" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>';
					$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Filename') . '</div></div>';
					$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(2) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(2)) . '"></div>';
					$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Title') . '</div></div>';
					$sInputHtml .= '<div class="cell"><button class="resourceform-icon width-icon"' . fa('fa-file-import', 30) . ' title="' . clsLanguage::getHtml('resourceform', 'Open FileManager') . '" type="button" onclick="' . clsString::escapeHtml('javascript: JS_RESOURCEFORM.selectFile(\'#' . (empty($this->aSettings['input_id']) ? $this->aSettings['input_name'] : $this->aSettings['input_id']) . '\');') . '"></button></div>';
					$sInputHtml .= '<div class="cell"></div>';
					$sInputHtml .= '</div>';
					$sInputHtml .= '</div>';
				}
			}
			elseif(in_array($this->aSettings['input_type'], ['filemanager_image']))
			{
				$sResponsiveImages = '';

				if(!empty($this->aSettings['filemanager_responsive']))
				{
					foreach($this->getBreakpoints() as $i => $iBreakpoint)
					{
						$sResponsiveImages .= '<div class="input filemanager-breakpoints web-grid-areas"' . ($i ? '' : ' style="margin-top: 5px;"') . '>';
						// $sResponsiveImages .= '<div class="cell"><span class="text-bold" style="line-height: 30px;">' . $iBreakpoint . ':</span></div>';
						$sResponsiveImages .= '<div class="cell"><input class="textfield-text width-auto" id="' . (empty($this->aSettings['input_id']) ? $this->aSettings['input_name'] : $this->aSettings['input_id']) . '-breakpoint-' . $iBreakpoint . '" name="' . $this->aSettings['input_name'] . '_breakpoint[' . $iBreakpoint . '][source]" placeholder="' . h('Alternative source for screens wider than {0} pixels.', [$iBreakpoint]) . '" type="text" value=""></div>';
						$sResponsiveImages .= '<div class="cell"><select class="select width-auto" name="' . $this->aSettings['input_name'] . '_breakpoint[' . $iBreakpoint . '][ratio]">' . clsResourceField::getSelectOptions($this->getImageRatioOptions('-- Ratio / Height --'), '') . '</select></div>';
						$sResponsiveImages .= '<div class="cell"><select class="select width-auto" name="' . $this->aSettings['input_name'] . '_breakpoint[' . $iBreakpoint . '][align]">' . clsResourceField::getSelectOptions($this->getImageAlignOptions('-- Alignment --'), '') . '</select></div>';
						$sResponsiveImages .= '<div class="cell"><select class="select width-auto" name="' . $this->aSettings['input_name'] . '_breakpoint[' . $iBreakpoint . '][size]">' . clsResourceField::getSelectOptions($this->getImageSizeOptions('-- Size --'), '') . '</select></div>';
						$sResponsiveImages .= '<div class="cell"><button class="resourceform-icon width-icon"' . fa('fa-file-import', 30) . ' title="' . clsLanguage::getHtml('resourceform', 'Open FileManager') . '" type="button" onclick="' . clsString::escapeHtml('javascript: JS_RESOURCEFORM.selectImage(\'#' . (empty($this->aSettings['input_id']) ? $this->aSettings['input_name'] : $this->aSettings['input_id']) . '-breakpoint-' . $iBreakpoint . '\');') . '"></button></div>';
						$sResponsiveImages .= '</div>';
					}

					// $sResponsiveImages .= '<div class="input-labels">';
					// $sResponsiveImages .= '<div class="width-auto"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Alternative') . '</div></div>';
					// $sResponsiveImages .= '<div class="width-auto"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Ratio / Height') . '</div></div>';
					// $sResponsiveImages .= '<div class="width-auto"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Alignment') . '</div></div>';
					// $sResponsiveImages .= '<div class="width-auto"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Size') . '</div></div>';
					// $sResponsiveImages .= '<div class="width-icon">&nbsp;</div>';
					// $sResponsiveImages .= '</div>';
				}

				if(empty($this->aSettings['filemanager_seo']))
				{
					$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
					$sInputHtml .= '<input name="' . $this->aSettings['input_name'] . '[1]" type="hidden" value="">';
					$sInputHtml .= '<input name="' . $this->aSettings['input_name'] . '[2]" type="hidden" value="">';
					$sInputHtml .= '<input name="' . $this->aSettings['input_name'] . '[3]" type="hidden" value="">';
					$sInputHtml .= '<div class="input">';
					$sInputHtml .= '<input' . $this->getInputAttributes(0) . ' onchange="javascript: JS_RESOURCEFORM.setImagePreview(this);" onfocus="javascript: JS_RESOURCEFORM.setImagePreview(this);" oninput="javascript: JS_RESOURCEFORM.setImagePreview(this);" type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '">';
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa('fa-file-import', 30) . ' title="' . clsLanguage::getHtml('resourceform', 'Open FileManager') . '" type="button" onclick="' . clsString::escapeHtml('javascript: JS_RESOURCEFORM.selectImage(\'#' . (empty($this->aSettings['input_id']) ? $this->aSettings['input_name'] : $this->aSettings['input_id']) . '\');') . '"></button>';
					$sInputHtml .= '</div>';
					$sInputHtml .= $sResponsiveImages;
					$sInputHtml .= '</div>';
				}
				else
				{
					$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
					$sInputHtml .= '<div class="input web-grid-areas">';
					$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' onchange="javascript: JS_RESOURCEFORM.setImagePreview(this);" onfocus="javascript: JS_RESOURCEFORM.setImagePreview(this);" oninput="javascript: JS_RESOURCEFORM.setImagePreview(this);" type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
					$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Source') . '</div></div>';
					$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' onblur="javascript: this.value = JS_WEBSITE.toSlug(this.value, [\'.\']);" type="text" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>';
					$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Filename') . '</div></div>';
					$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(2) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(2)) . '"></div>';
					$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Title') . '</div></div>';
					$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(3) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(3)) . '"></div>';
					$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Alt Description') . '</div></div>';
					$sInputHtml .= '<div class="cell"><button class="resourceform-icon width-icon"' . fa('fa-file-import', 30) . ' title="' . clsLanguage::getHtml('resourceform', 'Open FileManager') . '" type="button" onclick="' . clsString::escapeHtml('javascript: JS_RESOURCEFORM.selectImage(\'#' . (empty($this->aSettings['input_id']) ? $this->aSettings['input_name'] : $this->aSettings['input_id']) . '\');') . '"></button></div>';
					$sInputHtml .= '<div class="cell"></div>';
					$sInputHtml .= '</div>';
					$sInputHtml .= $sResponsiveImages;
					$sInputHtml .= '</div>';
				}
			}
			elseif(in_array($this->aSettings['input_type'], ['password']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="password" value="' . clsString::escapeHtml($this->getInputValue(0)) . '">';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['radioboxes_horizontal']))
			{
				$sInputOptions = '';
				$sInputOptions .= '<div class="radiobox-row">';
				$sInputOptions .= '<div class="radiobox-columns">';

				foreach($this->aSettings['options'] as $iOptionIndex => $aOption)
				{
					$bDisabled = $bInputDisabled || !empty($aOption['disabled']);
					$sOnchange = (empty($aOption['onchange']) ? '' : $aOption['onchange']);
					$bSelected = ($aOption['value'] == $this->aSettings['_value']);
					$bHtml = !empty($aOption['html']);

					if($iOptionIndex)
					{
						$sInputOptions .= '<div class="radiobox-column radiobox-spacer">&nbsp;</div>';
					}

					$sInputOptions .= '<div class="radiobox-column' . (empty($aOption['class']) ? '' : ' ' . $aOption['class']) . '"><div class="input"><input' . ($bSelected ? ' checked="checked"' : '') . ' class="radiobox-input"' . ($bDisabled ? ' disabled="disabled"' : '') . ' id="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '" name="' . clsString::escapeHtml($this->aSettings['input_name']) . '"' . ($sOnchange ? ' onchange="' . clsString::escapeHtml($sOnchange) . '"' : '') . ($bInputReadonly ? ' readonly="readonly"' : '') . '' . ($bInputRequired ? ' required="required"' : '') . ' type="radio" value="' . clsString::escapeHtml($aOption['value']) . '"><label class="radiobox-label" for="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '"></label></div></div>';
					$sInputOptions .= '<div class="radiobox-column' . (empty($aOption['class']) ? '' : ' ' . $aOption['class']) . '"><label class="text" for="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '">' . ($bHtml ? $aOption['label'] : clsString::escapeHtml($aOption['label'])) . '</label></div>';
				}

				$sInputOptions .= '</div>';
				$sInputOptions .= '</div>';

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>' . $sInputOptions . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['radioboxes_vertical']))
			{
				$sInputOptions = '';

				foreach($this->aSettings['options'] as $iOptionIndex => $aOption)
				{
					$bDisabled = $bInputDisabled || !empty($aOption['disabled']);
					$sOnchange = (empty($aOption['onchange']) ? '' : $aOption['onchange']);
					$bSelected = ($aOption['value'] == $this->aSettings['_value']);
					$bHtml = !empty($aOption['html']);

					$sInputOptions .= '<div class="radiobox-row' . (empty($aOption['class']) ? '' : ' ' . $aOption['class']) . '">';
					$sInputOptions .= '<div class="radiobox-columns">';
					$sInputOptions .= '<div class="radiobox-column"><div class="input"><input' . ($bSelected ? ' checked="checked"' : '') . ' class="radiobox-input"' . ($bDisabled ? ' disabled="disabled"' : '') . ' id="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '" name="' . clsString::escapeHtml($this->aSettings['input_name']) . '"' . ($sOnchange ? ' onchange="' . clsString::escapeHtml($sOnchange) . '"' : '') . ($bInputReadonly ? ' readonly="readonly"' : '') . '' . ($bInputRequired ? ' required="required"' : '') . ' type="radio" value="' . clsString::escapeHtml($aOption['value']) . '"><label class="radiobox-label" for="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '"></label></div></div>';
					$sInputOptions .= '<div class="radiobox-column"><label class="text" for="' . clsString::escapeHtml($this->aSettings['input_id']) . '__' . $iOptionIndex . '">' . ($bHtml ? $aOption['label'] : clsString::escapeHtml($aOption['label'])) . '</label></div>';
					$sInputOptions .= '</div>';
					$sInputOptions .= '</div>';
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>' . $sInputOptions . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['select', 'select_single']))
			{
				$sInputId = (empty($this->aSettings['input_id']) ? $this->aSettings['input_name'] : $this->aSettings['input_id']);
				$iQueryLimit = (empty($this->aSettings['max_results']) ? 50 : $this->aSettings['max_results']);
				$iHeight = intval($this->aSettings['height'] ?: 0);

				// Find units (if any)
				$sInputUnits = $this->_getUnitsHtml();

				// Find selected value
				$sInputValue = $this->getInputValue(0, $this->aSettings['options_default']);

				if($sInputEvents = $this->getInputEvents())
				{
					$sInputEvents = ' ' . $sInputEvents;
				}

				$sInputSize = ' width-auto';

				if(!empty($this->aSettings['size']))
				{
					$sInputSize = ' width-' . $this->aSettings['size'];
				}
				elseif($sInputUnits)
				{
					$sInputSize = ' width-medium';
				}

				$sInputOptions = '';
				$sInputOptions .= '<select class="select ' . clsString::toSlug($this->aSettings['input_type']) . (is_null($this->aSettings['select2']) ? '' : ' jquery-select2') . (empty($this->aSettings['class']) ? '' : (' ' . $this->aSettings['class'])) . ($bInputRequired ? ' chosen-select-required' : ' chosen-select') . $sInputSize . '"' . (is_null($this->aSettings['select2']) ? '' : ' jquery-select2="' . clsArray::toJson($this->aSettings['select2'], true) . '"') . ($bInputDisabled ? ' disabled="disabled"' : '') . ' id="' . clsString::escapeHtml($sInputId) . ($sInputUnits ? '__0' : '') . '"' . ($iHeight > 50 ? ' multiple="multiple" style="height: ' . $iHeight . 'px;"' : '') . ' name="' . clsString::escapeHtml($this->aSettings['input_name']) . ($sInputUnits ? '[0]' : '') . '"' . $sInputEvents . ($bInputReadonly ? ' readonly="readonly"' : '') . ($bInputRequired ? ' required="required"' : '') . '>';
				$sInputOptions .= clsResourceField::getSelectOptions($this->aSettings['options'] ?: [], $sInputValue);
				$sInputOptions .= '</select>';
				$sInputOptions .= $sInputUnits;
				$sInputOptions .= $this->getInputInformation();

				if(!empty($this->aSettings['icon_random']))
				{
					$sInputOptions .= '<button class="resourceform-icon width-icon"' . fa('fa-calculator', 30) . ' title="' . h('Pick a random value from the list.') . '" type="button" onclick="javascript: JS_RESOURCEFORM.setRandomValue(document.getElementById(\'' . clsString::escapeHtml($sInputId) . '\'));"></button>';
				}
				elseif(!empty($this->aSettings['icon']))
				{
					$sInputOptions .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}


				$sOptionSearch = '';

				if(!empty($this->aSettings['options_search']))
				{
					$aSearchParams = (empty($this->aSettings['options_search_params']) ? [] : $this->aSettings['options_search_params']);

					$sOptionSearch .= '<div class="input select-search">';
					$sOptionSearch .= '<input class="width-auto" id="' . clsString::escapeHtml($sInputId, false) . '__search" onkeydown="' . clsString::escapeHtml('javascript: JS_RESOURCEFORM.doSelectSearch(\'#' . $sInputId . '\', \'' . $this->aSettings['options_search'] . '\', ' . json_encode($aSearchParams, JSON_UNESCAPED_UNICODE) . ', ' . $iQueryLimit . ');') . '" placeholder="' . h('Use this searchbar to find more options for the list below.') . '" type="text">';
					$sOptionSearch .= '<button class="resourceform-icon width-icon"' . fa('fa-search', 30) . ' title="' . h('Search') . '" type="button" onclick="' . clsString::escapeHtml('javascript: JS_RESOURCEFORM.doSelectSearch(\'#' . $sInputId . '\', \'' . $this->aSettings['options_search'] . '\', ' . json_encode($aSearchParams, JSON_UNESCAPED_UNICODE) . ', ' . $iQueryLimit . ');') . '"></button>';
					$sOptionSearch .= '</div>';
				}

				$sInputHtml .= '<div class="resourcefield-input">' . $sOptionSearch . '<div class="input">' . $sInputOptions . '</div>' . $this->_getInputLabel() . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['select_sort', 'select_sorted']))
			{
				$sInputId = (empty($this->aSettings['input_id']) ? $this->aSettings['input_name'] : $this->aSettings['input_id']);
				$iQueryLimit = (empty($this->aSettings['max_results']) ? 50 : $this->aSettings['max_results']);

				$aSelectedOptions = [];
				$aAvailableOptions = [];
				$sSelectedValues = '';
				$sAvailableValues = '';


				// Split Selected & Available options
				foreach($this->aSettings['options'] as $aOption)
				{
					if(in_array($aOption['value'], $this->aSettings['_values']))
					{
						$aSelectedOptions[] = $aOption;
					}
					else
					{
						$aAvailableOptions[] = $aOption;
					}
				}


				// Sort selected options
				$aSelectedOptions = clsResourceField::getOptionsByValues($aSelectedOptions, $this->aSettings['_values']);

				foreach($aSelectedOptions as $aOption)
				{
					$sSelectedValues .= '<li class="text-nowrap' . (empty($aOption['class']) ? '' : ' ' . $aOption['class'])  . '" data-value="' . clsString::escapeHtml($aOption['value'], false) . '"' . (empty($aOption['html']) ? ' title="' . clsString::escapeHtml($aOption['label'], false) . '"' : '') . '>' . (empty($aOption['html']) ? clsString::escapeHtml($aOption['label'], false) : $aOption['label']) . ' <button class="select-sortable-button" onclick="javascript: JS_RESOURCEFORM.doSelectSortableClick(this);" type="button"></button></li>';
				}


				// Sort available options
				foreach($aAvailableOptions as $aOption)
				{
					$sAvailableValues .= '<li class="text-nowrap' . (empty($aOption['class']) ? '' : ' ' . $aOption['class'])  . '" data-value="' . clsString::escapeHtml($aOption['value'], false) . '"' . (empty($aOption['html']) ? ' title="' . clsString::escapeHtml($aOption['label'], false) . '"' : '') . '>' . (empty($aOption['html']) ? clsString::escapeHtml($aOption['label'], false) : $aOption['label']) . ' <button class="select-sortable-button" onclick="javascript: JS_RESOURCEFORM.doSelectSortableClick(this);" type="button"></button></li>';
				}


				$sOptionSearch = '';

				if(!empty($this->aSettings['options_search']))
				{
					$aSearchParams = (empty($this->aSettings['options_search_params']) ? [] : $this->aSettings['options_search_params']);

					$sOptionSearch .= '<div class="input select-sortable-search">';
					$sOptionSearch .= '<input class="width-auto" id="' . clsString::escapeHtml($sInputId, false) . '__search" onkeydown="' . clsString::escapeHtml('javascript: JS_RESOURCEFORM.doSelectSortableSearch(\'#' . $sInputId . '\', \'' . $this->aSettings['options_search'] . '\', ' . json_encode($aSearchParams, JSON_UNESCAPED_UNICODE) . ', ' . $iQueryLimit . ');') . '" placeholder="' . h('Use this searchbar to find more options for the list below.') . '" type="text">';
					$sOptionSearch .= '<button class="resourceform-icon width-icon"' . fa('fa-search', 30) . ' title="' . h('Search') . '" type="button" onclick="' . clsString::escapeHtml('javascript: JS_RESOURCEFORM.doSelectSortableSearch(\'#' . $sInputId . '\', \'' . $this->aSettings['options_search'] . '\', ' . json_encode($aSearchParams, JSON_UNESCAPED_UNICODE) . ', ' . $iQueryLimit . ');') . '"></button>';
					$sOptionSearch .= '</div>';
				}


				// Buildup input
				$iInputHeight = intval($this->aSettings['height']);
				$sInputHtml .= '<div class="resourcefield-input"><input id="' . clsString::escapeHtml($this->aSettings['input_id'], false) . '" name="' . clsString::escapeHtml($this->aSettings['input_name'], false) . '" type="hidden" value="' . clsString::escapeHtml(clsArray::toJson($this->aSettings['_values']), false) . '">' . $sOptionSearch . '<div class="input select-sortable"><div class="left"' . ($iInputHeight ? ' style="height: ' . $iInputHeight . 'px;"' : '') . '><ul class="select-sortable-connected">' . $sSelectedValues . '</ul></div><div class="right"' . ($iInputHeight ? ' style="height: ' . $iInputHeight . 'px;"' : '') . '><ul class="select-sortable-connected"' . ($iQueryLimit ? ' data-limited="' . h('Limited to a maximum of {0} results.', [$iQueryLimit]) . '"' : '') . '>' . $sAvailableValues . '</ul></div></div></div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['seperator']))
			{
				$sInputHtml .= '<div class="resourcefield-seperator"><hr class="seperator" noshadow="noshadow" size="1"></div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['spacer']))
			{
				$sInputHtml .= '<div class="resourcefield-spacer"></div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['text']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="text ubb">' . clsString::escapeHtml($this->aSettings['_value'] ?: $this->aSettings['default']) . '</div>' . $this->_getInputLabel() . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textarea_code']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="input"><textarea' . $this->getInputAttributes() . '>' . clsString::escapeHtmlNL($this->getInputValue()) . '</textarea></div>' . $this->_getInputLabel() . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textarea_csv']))
			{
				$sValue = $this->getInputValue();

				if(is_array($sValue))
				{
					$sValue = clsArray::toCsv($sValue);
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="input"><textarea' . $this->getInputAttributes() . '>' . clsString::escapeHtmlNL($sValue) . '</textarea></div>' . $this->_getInputLabel() . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textarea_html', 'textarea_wysiwyg']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="input"><textarea' . $this->getInputAttributes() . '>' . clsString::escapeHtmlNL($this->getInputValue()) . '</textarea></div>' . $this->_getInputLabel() . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textarea_json']))
			{
				$sValue = $this->getInputValue();

				if(is_array($sValue))
				{
					$sValue = clsArray::toJson($sValue);
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="input"><textarea' . $this->getInputAttributes() . '>' . clsString::escapeHtmlNL($sValue) . '</textarea></div>' . $this->_getInputLabel() . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textarea_multilanguage']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';

				$aLanguages = $this->oForm->getLanguages();

				$sSourceLanguage = $aLanguages[0];
				$sSourceId = $this->aSettings['input_id'] . '_' . $sSourceLanguage;

				foreach($aLanguages as $sLanguageCode)
				{
					$sInputId = $this->aSettings['input_id'] . '_' . $sLanguageCode;
					$sInputName = $this->aSettings['input_name'] . '__' . $sLanguageCode;
					$aInputOptions = ['input_id' => $sInputId, 'input_name' => $sInputName, 'language' => $sLanguageCode, 'required' => $this->aSettings['required'] && ($sLanguageCode == $sSourceLanguage)];
					$sInputValue = '';

					if(is_array($this->aSettings['_values']) && array_key_exists($sLanguageCode, $this->aSettings['_values']))
					{
						$sInputValue = $this->aSettings['_values'][$sLanguageCode];
					}

					$sInputHtml .= '<div class="input">';
					$sInputHtml .= '<textarea' . $this->getInputAttributes(null, $aInputOptions) . ' data-language="' . $sLanguageCode . '">' . clsString::escapeHtmlNL($sInputValue) . '</textarea>';

					if($sLanguageCode != $sSourceLanguage)
					{
						$sInputHtml .= '<button class="resourceform-icon textarea-translation width-icon" title="' . clsLanguage::getHtml('resourceform', 'Translate from source ({0}).', [$sSourceLanguage]) . '" type="button" onclick="javascript: JS_RESOURCEFORM.doAutoTranslation(\'#' . $sSourceId . '\', \'#' . $sInputId . '\');"></button>';
					}
					else
					{
						$sInputHtml .= '<button class="resourceform-icon textarea-translation textarea-translation-source width-icon" title="' . clsLanguage::getHtml('resourceform', 'Translate to source ({0}).', [$sSourceLanguage]) . '" type="button" onclick="javascript: JS_RESOURCEFORM.doAutoTranslation(null, \'#' . $sSourceId . '\');"></button>';
					}

					$sInputHtml .= '</div>';
				}

				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textarea_psv'])) // Pipeline Separated Values (PSV) - similar to CSV but using | as separator
			{
				$sValue = $this->getInputValue();

				if(is_array($sValue))
				{
					$sValue = clsArray::toCsv($sValue, '|');
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="input"><textarea' . $this->getInputAttributes() . '>' . clsString::escapeHtmlNL($sValue) . '</textarea></div>' . $this->_getInputLabel() . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textarea_ssv'])) // Semicolon Separated Values (SSV) - similar to CSV but using ; as separator
			{
				$sValue = $this->getInputValue();

				if(is_array($sValue))
				{
					$sValue = clsArray::toCsv($sValue, ';');
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="input"><textarea' . $this->getInputAttributes() . '>' . clsString::escapeHtmlNL($sValue) . '</textarea></div>' . $this->_getInputLabel() . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textarea_text']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="input"><textarea' . $this->getInputAttributes() . '>' . clsString::escapeHtmlNL($this->getInputValue()) . '</textarea></div>' . $this->_getInputLabel() . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textarea_ubb']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="input"><textarea' . $this->getInputAttributes() . '>' . clsString::escapeHtmlNL($this->getInputValue()) . '</textarea></div>' . $this->_getInputLabel() . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_2d']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Width') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Height') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_3d']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Width') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Height') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(2) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(2)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Depth') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_address']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Streetname') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' type="number" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Number') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(2) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(2)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Unit') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_alpha']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_alphanumeric']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_city']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_coc']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_code']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_color']))
			{
				$bDisabled = $this->isDisabled();

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= '<div class="width-icon"><div class="input"><input data-resourcefield-helper="#' . $this->aSettings['input_id'] . '"' . ($bDisabled ? ' disabled="disabled"' : '') . ' id="' . $this->aSettings['input_id'] . '__helper" type="color"' . ($this->getInputValue() ? ' value="' . clsString::escapeHtml($this->getInputValue()) . '"' : '') . '></div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_country']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_csvstring']))
			{
				$aValues = $this->getInputValue();
				$sValues = clsCsvstring::toText($aValues);

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($sValues) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_date']))
			{
				$sDateValue = $this->getInputValue();

				if(!is_empty($sDateValue))
				{
					$sDateValue = clsDate::format($sDateValue, 'Y-m-d');
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="date" value="' . clsString::escapeHtml($sDateValue) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_datetime']))
			{
				$sDateValue = $this->getInputValue(0);

				if(!is_empty($sDateValue))
				{
					$sDateValue = clsDate::format($sDateValue, 'Y-m-d');
				}

				$sTimeValue = $this->getInputValue(1);

				if(!is_empty($sTimeValue))
				{
					if(!is_false($this->aSettings['seconds']))
					{
						$sTimeValue = clsTime::format($sTimeValue, 'H:i:s');
					}
					else
					{
						$sTimeValue = clsTime::format($sTimeValue, 'H:i');
					}
				}

				$iInputStep = $this->aSettings['input_step'];

				if(empty($iInputStep))
				{
					if(is_false($this->aSettings['seconds']))
					{
						$iInputStep = 60;
					}
					else
					{
						$iInputStep = 1;
					}
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="date" value="' . clsString::escapeHtml($sDateValue) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Date') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' step="' . $iInputStep . '" type="time" value="' . clsString::escapeHtml($sTimeValue) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Time') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_document']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_email']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_file']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_float']))
			{
				// Find units (if any)
				$sInputUnits = $this->_getUnitsHtml();
				$sInputValue = $this->getInputValue($sInputUnits ? 0 : null);

				if(!is_empty($sInputValue))
				{
					$sInputValue = clsFloat::toString($sInputValue, $this->aSettings['decimals'], ',');
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes($sInputUnits ? 0 : null) . ' type="text" value="' . clsString::escapeHtml($sInputValue) . '">';
				$sInputHtml .= $sInputUnits;
				$sInputHtml .= $this->getInputInformation();

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_hash']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_hidden']))
			{
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="hidden" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_html', 'textfield_wysiwyg']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_iban']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_image']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_integer']))
			{
				// Find units (if any)
				$sInputUnits = $this->_getUnitsHtml();

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes($sInputUnits ? 0 : null) . ' type="number" value="' . clsString::escapeHtml($this->getInputValue(0)) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= $sInputUnits;
				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_ip']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_ip4']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_ip6']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_json']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_latlng']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Latitude') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Longitude') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_link']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_list']))
			{
				$iFieldCount = ($this->aSettings['max_count'] ? intval($this->aSettings['max_count']) : 5);

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';

				for($i = 0; $i < $iFieldCount; $i++)
				{
					$sInputHtml .= '<div class="input">';
					$sInputHtml .= '<input' . $this->getInputAttributes($i) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue($i)) . '">';
					$sInputHtml .= '</div>';
				}

				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_margin']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Top') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Right') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(2) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(2)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Bottom') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(3) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(3)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Left') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_date_minmax']))
			{
				$sDateValue0 = $this->getInputValue(0);

				if(!is_empty($sDateValue0))
				{
					$sDateValue0 = clsDate::toString($sDateValue0, false);
				}

				$sDateValue1 = $this->getInputValue(1);

				if(!is_empty($sDateValue1))
				{
					$sDateValue1 = clsDate::toString($sDateValue1, false);
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="date" value="' . clsString::escapeHtml($sDateValue0) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Min') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' type="date" value="' . clsString::escapeHtml($sDateValue1) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Max') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_minmax']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Min') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Max') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_multilanguage']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';

				$aLanguages = $this->oForm->getLanguages();

				$sSourceLanguage = $aLanguages[0];
				$sSourceId = $this->aSettings['input_id'] . '_' . $sSourceLanguage;

				foreach($aLanguages as $sLanguageCode)
				{
					$sInputId = $this->aSettings['input_id'] . '_' . $sLanguageCode;
					$sInputName = $this->aSettings['input_name'] . '__' . $sLanguageCode;
					$aInputOptions = ['input_id' => $sInputId, 'input_name' => $sInputName, 'language' => $sLanguageCode, 'required' => $this->aSettings['required'] && ($sLanguageCode == $sSourceLanguage)];
					$sInputValue = '';

					if(is_array($this->aSettings['_values']) && array_key_exists($sLanguageCode, $this->aSettings['_values']))
					{
						$sInputValue = $this->aSettings['_values'][$sLanguageCode];
					}

					$sInputHtml .= '<div class="input">';
					$sInputHtml .= '<input' . $this->getInputAttributes(null, $aInputOptions) . ' data-language="' . $sLanguageCode . '" type="text" value="' . clsString::escapeHtml($sInputValue) . '">';

					if($sLanguageCode != $sSourceLanguage)
					{
						$sInputHtml .= '<button class="resourceform-icon textfield-translation width-icon" title="' . clsLanguage::getHtml('resourceform', 'Translate from source ({0}).', array($sSourceLanguage)) . '" type="button" onclick="javascript: JS_RESOURCEFORM.doAutoTranslation(\'#' . $sSourceId . '\', \'#' . $sInputId . '\');"></button>';
					}
					else
					{
						$sInputHtml .= '<button class="resourceform-icon textfield-translation textfield-translation-source width-icon" title="' . clsLanguage::getHtml('resourceform', 'Translate to source ({0}).', array($sSourceLanguage)) . '" type="button" onclick="javascript: JS_RESOURCEFORM.doAutoTranslation(null, \'#' . $sSourceId . '\');"></button>';
					}

					$sInputHtml .= '</div>';
				}

				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_name']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Firstname') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Prefix') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(2) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(2)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Lastname') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_numeric']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_padding']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Top') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Right') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(2) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(2)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Bottom') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(3) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(3)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Left') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_password']))
			{
				$bHashed = false;
				$sPassword = $this->getInputValue();

				if(clsSyntax::isHash($sPassword) || clsSyntax::isEncrypted($sPassword))
				{
					$bHashed = true;
					$sPassword = '';
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input autocomplete="off" ' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($sPassword) . '">';
				$sInputHtml .= $this->getInputInformation();

				$sInputHtml .= '<button class="resourceform-icon textfield-password-random width-icon" ' . fa('fa-calculator', 30) . ' title="' . clsLanguage::getHtml('resourceform', 'Generate a ramdom password.') . '" type="button" onclick="javascript: jQuery(\'#' . $this->aSettings['input_id'] . '\').val(JS_WEBSITE.getRandomPassword(12));"></button>';
				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();

				if($bHashed)
				{
					$sInputHtml .= '<div class="input-message input-message-notice">' . clsLanguage::getHtml('resourceform', 'This password is stored encrypted and cannot be viewed.') . '<div class="close" onclick="javascript: jQuery(this).parent().remove();"></div></div>';
				}

				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_percentage']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_phone']))
			{
				$sValue = $this->getInputValue();

				if(!is_empty($sValue))
				{
					// $sValue = clsString::toPhone($sValue, '+');
					$sValue = clsString::toPhone($sValue, true);
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($sValue) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_pixel']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_position']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Left') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Top') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(2) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(2)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Width') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(3) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(3)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Height') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_postalcode']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_range']))
			{
				$iDecimals = $this->aSettings['decimals'] ?: 0;
				$bDisabled = $this->isDisabled();
				$iFactor = pow(10, $iDecimals) ?: 1;

				if($sValue = $this->getInputValue())
				{
					$sValue = round(clsString::toFloat($sValue) * $iFactor);
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= '<div class="width-auto"><input data-resourcefield-helper="#' . $this->aSettings['input_id'] . '" data-range-colors="' . clsString::escapeHtml(empty($this->aSettings['range_colors']) ? '' : clsArray::toJson($this->aSettings['range_colors'])) . '" data-helper-decimals="' . $iDecimals . '" data-helper-factor="' . (1 / $iFactor) . '"' . ($bDisabled ? ' disabled="disabled"' : '') . ' id="' . $this->aSettings['input_id'] . '__helper" max="' . (($this->aSettings['max_value'] ?: 100) * $iFactor) . '" min="' . (($this->aSettings['min_value'] ?: 0) * $iFactor) . '" style="width: 100%;" type="range" value="' . clsString::escapeHtml($sValue) . '"></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_ranges']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' oninput="JS_RESOURCEFORM.setRangePreview(this);" type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>'; // Red start
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Red start') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' oninput="JS_RESOURCEFORM.setRangePreview(this);" type="text" value="' . clsString::escapeHtml($this->getInputValue(1)) . '"></div>'; // Orange start
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Orange start') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(2) . ' oninput="JS_RESOURCEFORM.setRangePreview(this);" type="text" value="' . clsString::escapeHtml($this->getInputValue(2)) . '"></div>'; // Green start
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Green start') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(3) . ' oninput="JS_RESOURCEFORM.setRangePreview(this);" type="text" value="' . clsString::escapeHtml($this->getInputValue(3)) . '"></div>'; // Green end
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Green end') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(4) . ' oninput="JS_RESOURCEFORM.setRangePreview(this);" type="text" value="' . clsString::escapeHtml($this->getInputValue(4)) . '"></div>'; // Orange end
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Orange end') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(5) . ' oninput="JS_RESOURCEFORM.setRangePreview(this);" type="text" value="' . clsString::escapeHtml($this->getInputValue(5)) . '"></div>'; // Red end
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Red end') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '<div class="input range-preview"></div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_ratio']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_serial']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_size']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_slug']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_text']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_time']))
			{
				$sTimeValue = $this->getInputValue();

				if(!is_empty($sTimeValue))
				{
					if(!is_false($this->aSettings['seconds']))
					{
						$sTimeValue = clsTime::format($sTimeValue, 'H:i:s');
					}
					else
					{
						$sTimeValue = clsTime::format($sTimeValue, 'H:i');
					}
				}

				$iInputStep = $this->aSettings['input_step'];

				if(empty($iInputStep))
				{
					if(is_false($this->aSettings['seconds']))
					{
						$iInputStep = 60;
					}
					else
					{
						$iInputStep = 1;
					}
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' step="' . $iInputStep . '" type="time" value="' . clsString::escapeHtml($sTimeValue) . '">';
				$sInputHtml .= $this->getInputInformation();

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_timestamp']))
			{
				$sDateValue = $this->getInputValue(0);

				if(!is_empty($sDateValue))
				{
					$sDateValue = clsDate::toString($sDateValue, false);
				}

				$sTimeValue = $this->getInputValue(1);

				if(!is_empty($sTimeValue))
				{
					$sTimeValue = clsTime::toString($sTimeValue, !is_false($this->aSettings['seconds']));
				}

				$iInputStep = $this->aSettings['input_step'];

				if(empty($iInputStep))
				{
					if(is_false($this->aSettings['seconds']))
					{
						$iInputStep = 60;
					}
					else
					{
						$iInputStep = 1;
					}
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="date" value="' . clsString::escapeHtml($sDateValue) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Date') . '</div></div>';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(1) . ' step="' . $iInputStep . '" type="time" value="' . clsString::escapeHtml($sTimeValue) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Time') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_ubb']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_unit', 'textfield_units']))
			{
				// Find units (if any)
				$sInputUnits = $this->_getUnitsHtml();

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input web-grid-areas">';
				$sInputHtml .= '<div class="cell"><input' . $this->getInputAttributes(0) . ' type="text" value="' . clsString::escapeHtml($this->getInputValue(0)) . '"></div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Value') . '</div></div>';
				$sInputHtml .= '<div class="cell">' . $sInputUnits . '</div>';
				$sInputHtml .= '<div class="cell"><div class="input-label">' . clsLanguage::getHtml('resourceform', 'Measuring Unit') . '</div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_url']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_vat']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_video']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['textfield_youtube']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input">';
				$sInputHtml .= '<input' . $this->getInputAttributes() . ' type="text" value="' . clsString::escapeHtml($this->getInputValue()) . '">';
				$sInputHtml .= $this->getInputInformation();

				if(!empty($this->aSettings['icon']))
				{
					$sInputHtml .= '<button class="resourceform-icon width-icon"' . fa($this->aSettings['icon'], 30) . ' title="' . clsString::escapeHtml(empty($this->aSettings['icon_title']) ? '' : $this->aSettings['icon_title']) . '" type="button" onclick="' . clsString::escapeHtml(empty($this->aSettings['icon_onclick']) ? 'javascript: alert(\'No ONCLICK-event found.\')' : $this->aSettings['icon_onclick']) . '"></button>';
				}

				$sInputHtml .= '</div>';
				$sInputHtml .= $this->_getInputLabel();
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['toggle']))
			{
				$aOptions = $this->aSettings['options'];
				$sLabelText = clsOptions::getLabelByValue($aOptions, $this->getInputValue());

				$sInputHtml .= '<div' . $this->getFieldAttributes() . '>';
				$sInputHtml .= '<div class="input"><input' . $this->getInputAttributes() . ' type="hidden" value="' . clsString::escapeHtml($this->getInputValue()) . '"><label class="toggle-' . clsString::toSlug(implode('-', clsOptions::getLabels($aOptions))) . '" onclick="JS_RESOURCEFORM.setInputToggle(this, ' . clsString::escapeHtml($aOptions) . ');" toggle="' . clsString::escapeHtml($this->getInputValue()) . '">' . clsString::escapeHtml($sLabelText) . '</label></div>';
				$sInputHtml .= '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['ubb']))
			{
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="text ubb">' . clsUbb::toHtml($this->aSettings['_value'] ?: $this->aSettings['default']) . '</div>' . $this->_getInputLabel() . '</div>';
			}
			elseif(in_array($this->aSettings['input_type'], ['upload_bulk', 'upload_document', 'upload_documents', 'upload_file', 'upload_files', 'upload_image', 'upload_images']))
			{
				$bBulkFiles = in_array($this->aSettings['input_type'], array('upload_bulk'));
				$bMultipleFiles = in_array($this->aSettings['input_type'], array('upload_bulk', 'upload_documents', 'upload_files', 'upload_images'));

				$aFiles = $this->getFiles();
				$sFileOptions = '';
				$sPreviewHtml = '';

				if(!$bMultipleFiles && $aFiles)
				{
					$sFileOptions .= '<div class="checkbox-column" title="' . h('Remove this file.', [], 'resourceform') . '">';
					$sFileOptions .= '<div class="input">';
					$sFileOptions .= '<input checked="checked" class="radiobox-input" id="' . $this->aSettings['input_name'] . '__none" name="' . $this->aSettings['input_name'] . '[0]" type="radio" value="2">';
					$sFileOptions .= '<label class="radiobox-label" for="' . $this->aSettings['input_name'] . '__none"></label>';
					$sFileOptions .= '</div>';
					$sFileOptions .= '</div>';
					$sFileOptions .= '<div class="checkbox-column">';
					$sFileOptions .= '<div class="text nowrap" title="' . h('Remove this file.', [], 'resourceform') . '">-</div>';
					$sFileOptions .= '</div>';
				}

				foreach($aFiles as $i => $aFile)
				{
					$sRelativePath = (empty($aFile['upload']) ? clsMedia::getFilePath($aFile['path'], false, false) : $aFile['upload']);
					// $sFileOptions .= ($sFileOptions ? '<div class="checkbox-column checkbox-spacer">&nbsp;</div>' : '');

					$sFileLabel = clsString::escapeHtml($aFile['mask'] ?: $aFile['name']);

					if(!empty($aFile['url']))
					{
						$sFileLabel = '<a class="text-underline" href="' . clsString::escapeHtml($aFile['url']) . '" target="_blank">' . $sFileLabel . '</a> (' . clsInt::toFileSize($aFile['size'], 'mb', 2) . ' MB)';

						if(clsSyntax::isImageFile($aFile['url']) && !empty($this->aSettings['upload_preview']))
						{
							$sFileLabel = '<table border="0" cellpadding="0" cellspacing="0"><tr><td align="left" valign="top" width="110"><a class="background-image background-image-contain" href="' . clsString::escapeHtml($aFile['url']) . '" style="--background-image: url(\'' . clsString::escapeHtml($aFile['url']) . '\'); background-color: #F0F0F0; border: #888888 solid 1px; display: block; height: ' . $this->aSettings['upload_preview_height'] . 'px; width: ' . $this->aSettings['upload_preview_width'] . 'px;" target="_blank"></a></td><td align="left" valign="top">(' . clsInt::toFileSize($aFile['size'], 'mb', 2) . ' MB)</td></tr></table>';
						}
					}

					$sFileOptions .= '<div class="checkbox-column" title="' . h('Keep this file.', [], 'resourceform') . '">';
					$sFileOptions .= '<div class="input">';
					$sFileOptions .= '<input checked="checked" class="' . ($bMultipleFiles ? 'checkbox-input' : 'radiobox-input') . '" id="' . $this->aSettings['input_name'] . '__' . $i . '" name="' . $this->aSettings['input_name'] . '[' . $i . ']" type="' . ($bMultipleFiles ? 'checkbox' : 'radio') . '" value="' . clsString::escapeHtml($sRelativePath) . '">';
					$sFileOptions .= '<label class="' . ($bMultipleFiles ? 'checkbox-label' : 'radiobox-label') . '" for="' . $this->aSettings['input_name'] . '__' . $i . '"></label>';
					$sFileOptions .= '</div>';
					$sFileOptions .= '</div>';
					$sFileOptions .= '<div class="checkbox-column">';
					// $sFileOptions .= '<label class="text nowrap" for="' . $this->aSettings['input_name'] . '__' . $i . '">' . $sFileLabel . '</label>';
					$sFileOptions .= '<div class="text nowrap" title="' . h('View this file.', [], 'resourceform') . '">' . $sFileLabel . '</div>';
					$sFileOptions .= '</div>';

					if(!$bMultipleFiles)
					{
						break;
					}
				}

				// Custom resourcefield validation
				$aValidation = [];
				$aValidation['input_type'] = $this->aSettings['input_type'];
				$aValidation['required'] = !empty($this->aSettings['required']);


				// Max count
				if(!is_empty($this->aSettings['max_count']) && !is_false($this->aSettings['max_count']))
				{
					$aValidation['max_count'] = $this->aSettings['max_count'];
				}

				// Max size
				if(!is_empty($this->aSettings['max_size']) && !is_false($this->aSettings['max_size']))
				{
					$aValidation['max_size'] = $this->aSettings['max_size'];
				}

				// Min count
				if(!is_empty($this->aSettings['min_count']) && !is_false($this->aSettings['min_count']))
				{
					$aValidation['min_count'] = $this->aSettings['min_count'];
				}

				// Min size
				if(!is_empty($this->aSettings['min_size']) && !is_false($this->aSettings['min_size']))
				{
					$aValidation['min_size'] = $this->aSettings['min_size'];
				}

				// File extensions
				if(!empty($this->aSettings['upload_extensions']))
				{
					$aValidation['extensions'] = clsString::toArray($this->aSettings['upload_extensions']);
				}

				$sInputHtml .= '<div' . $this->getFieldAttributes() . ' upload-data="' . clsString::escapeHtml(clsArray::toJson($aFiles)) . '" upload-preview="' . (empty($this->aSettings['upload_preview']) ? '0' : '1') . '"><div class="input">';
				$sInputHtml .= '<input class="upload-file-input" id="' . $this->aSettings['input_id'] . '__upload" name="' . $this->aSettings['input_name'] . '__upload' . ($bMultipleFiles ? '[]' : '') . '"' . ($bMultipleFiles ? ' multiple="multiple"' : '') . ' onchange="javascript: JS_RESOURCEFORM.listSelectedFiles(this);"' . (is_two($this->aSettings['required']) ? ' required="required"' : '') . ' type="file" validation-data="' . clsString::escapeHtml(clsArray::toJson($aValidation)) . '">';
				$sInputHtml .= '<label class="upload-file-button width-icon" for="' . $this->aSettings['input_id'] . '__upload"></label>';
				$sInputHtml .= '<div class="upload-file-selected width-auto" id="' . $this->aSettings['input_id'] . '__selected"><div class="resourcefield-checkboxes-vertical"><div class="checkbox-row"><div class="checkbox-columns">' . $sFileOptions . '</div></div></div></div>';
				$sInputHtml .= '</div>';
				$sInputHtml .= '</div>';
			}
			elseif(DEBUG_MODE)
			{
				// $sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="input">' . clsArray::toTable($this->aSettings) . '</div></div>';
				$sInputHtml .= '<div' . $this->getFieldAttributes() . '><div class="input">[' . strtoupper($this->aSettings['input_type'] . ':' . $this->aSettings['input_name']) . ']</div></div>';
			}
			else
			{
				clsDebug::quit('Field type "' . $this->aSettings['input_type'] . '" is not implemented yet.', __FILE__, __LINE__);
			}

			return $sInputHtml;
		}

		public function getInputInformation()
		{
			$sInputOptions = '';

			if(is_string($this->aSettings['information_html']))
			{
				$sInputOptions .= '<div class="input-information-html width-auto' . ($this->aSettings['information_class'] ? ' ' . $this->aSettings['information_class'] : '')  . '"' . ($this->aSettings['information_id'] ? ' id="' . $this->aSettings['information_id'] . '"' : '')  . '>' . ($this->aSettings['information_html']) . '</div>';
			}
			elseif(is_string($this->aSettings['information_text']))
			{
				$sInputOptions .= '<div class="input-information-text width-auto' . ($this->aSettings['information_class'] ? ' ' . $this->aSettings['information_class'] : '')  . '"' . ($this->aSettings['information_id'] ? ' id="' . $this->aSettings['information_id'] . '"' : '')  . '>' . clsString::escapeHtmlBR($this->aSettings['information_text']) . '</div>';
			}
			elseif(is_string($this->aSettings['information']))
			{
				$sInputOptions .= '<div class="input-information width-auto' . ($this->aSettings['information_class'] ? ' ' . $this->aSettings['information_class'] : '')  . '"' . ($this->aSettings['information_id'] ? ' id="' . $this->aSettings['information_id'] . '"' : '')  . '>' . ($this->aSettings['information']) . '</div>';
			}

			return $sInputOptions;
		}

		public function getInputType()
		{
			return $this->aSettings['input_type'];
		}

		protected function _fixOptions()
		{
			$aOptions = [];
			$aSuggestions = [];

			if($this->aSettings['input_type'] == 'checkbox')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
					'pattern' => '#OPTION#',
				);

				$aSuggestions = array(
					'options' => array(array('label' => '', 'value' => '1')),
				);
			}
			elseif($this->aSettings['input_type'] == 'checkboxes_horizontal')
			{
				$aOptions = array(
					'_array' => true,
					'_value_count' => sizeof($this->aSettings['options']),
					'multiple' => true,
					'pattern' => '#OPTION#',
					'required' => false,
				);
			}
			elseif($this->aSettings['input_type'] == 'checkboxes_vertical')
			{
				$aOptions = array(
					'_array' => true,
					'_value_count' => sizeof($this->aSettings['options']),
					'multiple' => true,
					'pattern' => '#OPTION#',
					'required' => false,
				);
			}
			elseif($this->aSettings['input_type'] == 'hidden')
			{
				if(is_array($this->aSettings['default']))
				{
					$aOptions = array(
						'_array' => true,
						'_value_count' => sizeof($this->aSettings['default']),
					);
				}
				elseif(is_strnum($this->aSettings['default']))
				{
					$aOptions = array(
						'_array' => false,
						'_value_count' => 1,
					);
				}
			}
			elseif($this->aSettings['input_type'] == 'html')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 0,
				);
			}
			elseif($this->aSettings['input_type'] == 'input-sample')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 0,
				);
			}
			elseif($this->aSettings['input_type'] == 'filemanager_document')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'placeholder' => t('Source', [], 'resourceform'),
							'pattern' => clsResourceField::getRegex('document'),
							'size' => 'auto',
						),
						array(
							'placeholder' => t('Filename', [], 'resourceform'),
							'size' => 'auto',
						),
						array(
							'placeholder' => t('Title', [], 'resourceform'),
							'size' => 'auto',
						),
					),
					'_value_count' => 3,
				);
			}
			elseif($this->aSettings['input_type'] == 'filemanager_file')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'pattern' => clsResourceField::getRegex('file'),
							'placeholder' => t('Source', [], 'resourceform'),
							'size' => 'auto',
						),
						array(
							'placeholder' => t('Filename', [], 'resourceform'),
							'size' => 'auto',
						),
						array(
							'placeholder' => t('Title', [], 'resourceform'),
							'size' => 'auto',
						),
					),
					'_value_count' => 3,
				);
			}
			elseif($this->aSettings['input_type'] == 'filemanager_image')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'pattern' => clsResourceField::getRegex('image'),
							'placeholder' => t('Source', [], 'resourceform'),
							'size' => 'auto',
						),
						array(
							'placeholder' => t('Filename', [], 'resourceform'),
							'size' => 'auto',
						),
						array(
							'placeholder' => t('Title', [], 'resourceform'),
							'size' => 'auto',
						),
						array(
							'placeholder' => t('Alt Description', [], 'resourceform'),
							'size' => 'auto',
						),
					),
					'_value_count' => 4,
				);
			}
			elseif($this->aSettings['input_type'] == 'password')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 30,
					'min_length' => 4,
					'pattern' => clsResourceField::getRegex('password'),
					'size' => 'auto',
				);
			}
			elseif($this->aSettings['input_type'] == 'radioboxes_horizontal')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
					'pattern' => '#OPTION#',
				);
			}
			elseif($this->aSettings['input_type'] == 'radioboxes_vertical')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
					'pattern' => '#OPTION#',
				);
			}
			elseif(($this->aSettings['input_type'] == 'select') || ($this->aSettings['input_type'] == 'select_search') || ($this->aSettings['input_type'] == 'select_single'))
			{
				if($this->aSettings['units'])
				{
					$aOptions = array(
						'_array' => true,
						'_index_options' => array(
							array(
								'pattern' => '#OPTION#',
								'size' => 'medium',
							),
							array(
								'pattern' => '#UNIT#',
								'size' => 'auto',
							),
						),
						'_value_count' => 2,
					);
				}
				else
				{
					$aOptions = array(
						'_array' => false,
						'_value_count' => 1,
						'pattern' => '#OPTION#',
					);
				}
			}
			elseif(($this->aSettings['input_type'] == 'select_sort') || ($this->aSettings['input_type'] == 'select_sorted') || ($this->aSettings['input_type'] == 'select_sort_search') || ($this->aSettings['input_type'] == 'select_sorted_search'))
			{
				$aOptions = array(
					'_array' => true,
					'_value_count' => false, // Dynamic
					'multiple' => true,
				);
			}
			elseif($this->aSettings['input_type'] == 'seperator')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 0,
				);
			}
			elseif($this->aSettings['input_type'] == 'spacer')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 0,
				);
			}
			elseif($this->aSettings['input_type'] == 'text')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 0,
				);
			}
			elseif($this->aSettings['input_type'] == 'textarea_code')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textarea_csv')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textarea_html')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textarea_json')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textarea_multilanguage')
			{
				$aOptions = array(
					'_array' => true,
					'_value_count' => sizeof($this->oForm->getLanguages()),
				);
			}
			elseif($this->aSettings['input_type'] == 'textarea_psv')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textarea_ssv')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textarea_text')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textarea_ubb')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textarea_wysiwyg')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_2d')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-2d-width',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-2d-height',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
					),
					'_value_count' => 2,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_3d')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-3d-width',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-3d-height',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-3d-depth',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
					),
					'_value_count' => 3,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_address')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-address-street',
							'max_length' => 180,
							'placeholder' => t('Street'),
							'pattern' => false,
							'size' => 'auto',
						),
						array(
							'_class' => 'textfield-address-number',
							'min_value' => 1,
							'max_length' => 10,
							'pattern' => clsResourceField::getRegex('absinteger'),
							'placeholder' => t('123'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-address-unit',
							'input_examples' => array('a'),
							'max_length' => 30,
							'pattern' => false,
							'placeholder' => 'a',
							'required' => false,
							'size' => 'small',
						),
					),
					'_value_count' => 3,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_alpha')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('alpha'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 100,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_alphanumeric')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('alphanumeric'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 100,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_city')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => false,
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 100,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_coc')
			{
				$aOptions = array(
					'_array' => false,
					'format' => 'JS_RESOURCEFORM.formatUppercase',
					'pattern' => clsResourceField::getRegex('coc'),
					'uppercase' => true,
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 20,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_code')
			{
				$aOptions = array(
					'_array' => false,
					'format' => 'JS_RESOURCEFORM.formatUppercase',
					'pattern' => clsResourceField::getRegex('code'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 30,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_color')
			{
				$aOptions = array(
					'_array' => false,
					'format' => 'JS_RESOURCEFORM.formatUppercase',
					'helper' => '#' . $this->aSettings['input_id'] . '__helper',
					'pattern' => clsResourceField::getRegex('color'),
					'size' => 'small',
					'uppercase' => true,
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 7,
					'input_examples' => array('#000000'),
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_country')
			{
				$aOptions = array(
					'_array' => false,
					'format' => 'JS_RESOURCEFORM.formatUppercase',
					'max_length' => 2,
					'pattern' => clsResourceField::getRegex('country'),
					'size' => 'small',
					'uppercase' => true,
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'input_examples' => array('BE', 'DE', 'ES', 'FR', 'IT', 'NL', 'UK'),
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_csvstring')
			{
				$aOptions = array(
					'_array' => true,
					'_value_count' => false, // Dynamic
					'multiple' => true,
				);

				$aSuggestions = array(
					'max_length' => 100,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_date')
			{
				$aOptions = array(
					'_array' => false,
					'max_length' => 10,
					'pattern' => clsResourceField::getRegex('date'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'input_examples' => array(date('d-m-Y', TIMESTAMP_NOW)),
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_datetime')
			{
				if(is_null($this->aSettings['seconds']))
				{
					$sTimeFormat = 'H:i(:s)';
					$sTimePattern = 'time';
					$iMaxLength = 8;
				}
				elseif($this->aSettings['seconds'])
				{
					$sTimeFormat = 'H:i:s';
					$sTimePattern = 'time.his';
					$iMaxLength = 8;
				}
				else
				{
					$sTimeFormat = 'H:i';
					$sTimePattern = 'time.hi';
					$iMaxLength = 5;
				}

				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-datetime-date',
							'max_length' => 10,
							'pattern' => clsResourceField::getRegex('date'),
						),
						array(
							'_class' => 'textfield-datetime-time',
							'max_length' => $iMaxLength,
							'pattern' => clsResourceField::getRegex($sTimePattern),
						),
					),
					'_value_count' => 2,
				);

				$aSuggestions = array(
					'input_examples' => array(date('d-m-Y, ' . $sTimeFormat, TIMESTAMP_NOW)),
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_document')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('document'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 255,
					'placeholder' => 'https://wwww.example.com/document.doc',
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_email')
			{
				$aOptions = array(
					'_array' => false,
					'format' => 'JS_RESOURCEFORM.formatLowercase',
					'lowercase' => true,
					'pattern' => clsResourceField::getRegex('email'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 100,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_file')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('file'),
					'placeholder' => 'https://wwww.example.com/file.pdf',
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 255,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_files')
			{
				$aOptions = array(
					'_array' => true,
					'_value_count' => false, // Dynamic
					'multiple' => true,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_float')
			{
				if($this->aSettings['units'])
				{
					$aOptions = array(
						'_array' => true,
						'_index_options' => array(
							array(
								'max_length' => 10,
								'pattern' => clsResourceField::getRegex('float'),
								'size' => 'medium',
							),
							array(
								'pattern' => '#UNIT#',
								'size' => 'auto',
							),
						),
						'_value_count' => 2,
					);
				}
				else
				{
					$aOptions = array(
						'_array' => false,
						'max_length' => 10,
						'pattern' => clsResourceField::getRegex('float'),
						'_value_count' => 1,
					);
				}
			}
			elseif($this->aSettings['input_type'] == 'textfield_hash')
			{
				$aOptions = array(
					'_array' => false,
					'lowercase' => true,
					'pattern' => clsResourceField::getRegex('hash'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'min_length' => 32,
					'max_length' => 128,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_hidden')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('text'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 100,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_html')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('html'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 100,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_iban')
			{
				$aOptions = array(
					'_array' => false,
					'format' => 'JS_RESOURCEFORM.formatUppercase',
					'max_length' => 30,
					'min_length' => 14,
					'pattern' => clsResourceField::getRegex('iban'),
					'uppercase' => true,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_image')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('image'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 255,
					'placeholder' => 'https://wwww.example.com/image.jpg',
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_integer')
			{
				if($this->aSettings['units'])
				{
					$aOptions = array(
						'_array' => true,
						'_index_options' => array(
							array(
								'max_length' => 8,
								'pattern' => clsResourceField::getRegex('integer'),
								'size' => 'medium',
							),
							array(
								'pattern' => '#UNIT#',
								'size' => 'auto',
							),
						),
						'_value_count' => 2,
					);
				}
				else
				{
					$aOptions = array(
						'_array' => false,
						'max_length' => 8,
						'pattern' => clsResourceField::getRegex('integer'),
						'_value_count' => 1,
					);
				}
			}
			elseif($this->aSettings['input_type'] == 'textfield_ip')
			{
				$aOptions = array(
					'_array' => false,
					'lowercase' => true,
					'max_length' => 39,
					'pattern' => clsResourceField::getRegex('ip'),
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_ip4')
			{
				$aOptions = array(
					'_array' => false,
					'format' => 'JS_RESOURCEFORM.formatLowercase',
					'lowercase' => true,
					'max_length' => 15,
					'pattern' => clsResourceField::getRegex('ip4'),
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_ip6')
			{
				$aOptions = array(
					'_array' => false,
					'lowercase' => true,
					'max_length' => 39,
					'pattern' => clsResourceField::getRegex('ip6'),
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_json')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('json'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 200,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_link')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('link'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 200,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_latlng')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-latlng-lat',
							'input_examples' => array('52.692123'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('float'),
							'placeholder' => '52.692123',
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-latlng-lng',
							'input_examples' => array('6.193719'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('float'),
							'placeholder' => '6.193719',
							'size' => 'small',
						),
					),
					'_value_count' => 2,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_list')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-text',
							'max_length' => 100,
							'pattern' => false,
							'size' => 'auto',
						),
						array(
							'_class' => 'textfield-text',
							'max_length' => 100,
							'pattern' => false,
							'size' => 'auto',
						),
						array(
							'_class' => 'textfield-text',
							'max_length' => 100,
							'pattern' => false,
							'size' => 'auto',
						),
						array(
							'_class' => 'textfield-text',
							'max_length' => 100,
							'pattern' => false,
							'size' => 'auto',
						),
						array(
							'_class' => 'textfield-text',
							'max_length' => 100,
							'pattern' => false,
							'size' => 'auto',
						),
						array(
							'_class' => 'textfield-text',
							'max_length' => 100,
							'pattern' => false,
							'size' => 'auto',
						),
						array(
							'_class' => 'textfield-text',
							'max_length' => 100,
							'pattern' => false,
							'size' => 'auto',
						),
						array(
							'_class' => 'textfield-text',
							'max_length' => 100,
							'pattern' => false,
							'size' => 'auto',
						),
						array(
							'_class' => 'textfield-text',
							'max_length' => 100,
							'pattern' => false,
							'size' => 'auto',
						),
						array(
							'_class' => 'textfield-text',
							'max_length' => 100,
							'pattern' => false,
							'size' => 'auto',
						),
					),
					'_value_count' => ($this->aSettings['max_count'] ? $this->aSettings['max_count'] : 5),
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_margin')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-margin-top',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-margin-right',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-margin-bottom',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-margin-left',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
					),
					'_value_count' => 4,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_date_minmax')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-minmax-min',
							'pattern' => clsResourceField::getRegex('date'),
							'size' => 'auto',
						),
						array(
							'_class' => 'textfield-minmax-max',
							'pattern' => clsResourceField::getRegex('date'),
							'size' => 'auto',
						),
					),
					'_value_count' => 2,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_minmax')
			{
				$iDecimals = empty($this->aSettings['decimals']) ? 0 : intval($this->aSettings['decimals']);

				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-minmax-min',
							'input_examples' => array('0'),
							'max_length' => 16,
							'pattern' => clsResourceField::getRegex('float'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-minmax-max',
							'input_examples' => array('100'),
							'max_length' => 16,
							'pattern' => clsResourceField::getRegex('float'),
							'size' => 'small',
						),
					),
					'_value_count' => 2,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_multilanguage')
			{
				$aOptions = array(
					'_array' => true,
					'pattern' => clsResourceField::getRegex('text'),
					'_value_count' => sizeof($this->oForm->getLanguages()),
				);

				$aSuggestions = array(
					'max_length' => 255,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_name')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-name-firstname',
							'placeholder' => (empty($this->aSettings['placeholder'][0]) ? t('Firstname') : $this->aSettings['placeholder'][0]),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('name'),
						),
						array(
							'_class' => 'textfield-name-middlename',
							'placeholder' => (empty($this->aSettings['placeholder'][1]) ? t('van') : $this->aSettings['placeholder'][1]),
							'max_length' => 20,
							'pattern' => clsResourceField::getRegex('text'),
							'required' => false,
						),
						array(
							'_class' => 'textfield-name-lastname',
							'placeholder' => (empty($this->aSettings['placeholder'][2]) ? t('Lastname') : $this->aSettings['placeholder'][2]),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('name'),
						),
					),
					'_value_count' => 3,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_numeric')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('numeric'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 100,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_padding')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-padding-top',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-padding-right',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-padding-bottom',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-padding-left',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
					),
					'_value_count' => 4,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_password')
			{
				$aOptions = array(
					'_array' => false,
					'max_length' => 30,
					'pattern' => clsResourceField::getRegex('password'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'min_length' => 4,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_percentage')
			{
				$aOptions = array(
					'_array' => false,
					'max_length' => 10,
					'pattern' => clsResourceField::getRegex('percentage'),
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_period')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-period-start',
							'max_length' => 10,
							'pattern' => clsResourceField::getRegex('date'),
							'size' => 'medium',
						),
						array(
							'_class' => 'textfield-period-stop',
							'max_length' => 10,
							'pattern' => clsResourceField::getRegex('date'),
							'size' => 'medium',
						),
					),
					'_value_count' => 2,
				);

				$aSuggestions = array(
					'input_examples' => array(date('d-m-Y', TIMESTAMP_NOW)),
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_phone')
			{
				$aOptions = array(
					'_array' => false,
					'format' => 'JS_RESOURCEFORM.formatPhone',
					'max_length' => 16,
					'pattern' => clsResourceField::getRegex('phone'),
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_pixel')
			{
				$aOptions = array(
					'_array' => false,
					'max_length' => 10,
					'pattern' => clsResourceField::getRegex('pixel'),
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_position')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-position-left',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-position-top',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-position-width',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-position-height',
							'input_examples' => array('50', '50px', '50%', 'auto'),
							'max_length' => 50,
							'pattern' => clsResourceField::getRegex('size'),
							'size' => 'small',
						),
					),
					'_value_count' => 4,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_postalcode')
			{
				$aOptions = array(
					'_array' => false,
					'format' => 'JS_RESOURCEFORM.formatUppercase',
					'max_length' => 10,
					'pattern' => clsResourceField::getRegex('postalcode'),
					'uppercase' => true,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_range')
			{
				$bInteger = is_false($this->aSettings['decimals'], false);

				$aOptions = array(
					'_array' => false,
					'helper' => '#' . $this->aSettings['input_id'] . '__helper',
					'helper_decimals' => 0,
					'helper_factor' => (pow(10, $this->aSettings['decimals']) ?: 1),
					'max_length' => 10,
					'pattern' => clsResourceField::getRegex($bInteger ? 'integer' : 'float'),
					'size' => 'small',
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_ranges')
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-ranges-min',
							'max_length' => 10,
							'pattern' => clsResourceField::getRegex('float'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-ranges-red-orange',
							'max_length' => 10,
							'pattern' => clsResourceField::getRegex('float'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-ranges-orange-green',
							'max_length' => 10,
							'pattern' => clsResourceField::getRegex('float'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-ranges-green-orange',
							'max_length' => 10,
							'pattern' => clsResourceField::getRegex('float'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-ranges-orange-red',
							'max_length' => 10,
							'pattern' => clsResourceField::getRegex('float'),
							'size' => 'small',
						),
						array(
							'_class' => 'textfield-ranges-max',
							'max_length' => 10,
							'pattern' => clsResourceField::getRegex('float'),
							'size' => 'small',
						),
					),
					'_value_count' => 6,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_ratio')
			{
				$aOptions = array(
					'_array' => false,
					'lowercase' => true,
					'max_length' => 15,
					'pattern' => clsResourceField::getRegex('ratio'),
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_serial')
			{
				$aOptions = array(
					'_array' => false,
					'max_length' => 30,
					'pattern' => clsResourceField::getRegex('serial'),
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_size')
			{
				$aOptions = array(
					'_array' => false,
					'max_length' => 30,
					'pattern' => clsResourceField::getRegex('size'),
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_slider')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_slug')
			{
				$aOptions = array(
					'_array' => false,
					'lowercase' => true,
					'pattern' => clsResourceField::getRegex('slug'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 100,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_text')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('text'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 255,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_time')
			{
				if(is_null($this->aSettings['seconds']))
				{
					$sTimeFormat = 'H:i(:s)';
					$sTimePattern = 'time';
					$iMaxLength = 8;
				}
				elseif($this->aSettings['seconds'])
				{
					$sTimeFormat = 'H:i:s';
					$sTimePattern = 'time.his';
					$iMaxLength = 8;
				}
				else
				{
					$sTimeFormat = 'H:i';
					$sTimePattern = 'time.hi';
					$iMaxLength = 5;
				}

				$aOptions = array(
					'_array' => false,
					'max_length' => $iMaxLength,
					'pattern' => clsResourceField::getRegex($sTimePattern),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'input_examples' => array(date($sTimeFormat, TIMESTAMP_NOW)),
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_timestamp')
			{
				if(is_null($this->aSettings['seconds']))
				{
					$sTimeFormat = 'H:i(:s)';
					$sTimePattern = 'time';
					$iMaxLength = 8;
				}
				elseif($this->aSettings['seconds'])
				{
					$sTimeFormat = 'H:i:s';
					$sTimePattern = 'time.his';
					$iMaxLength = 8;
				}
				else
				{
					$sTimeFormat = 'H:i';
					$sTimePattern = 'time.hi';
					$iMaxLength = 5;
				}

				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'_class' => 'textfield-timestamp-date',
							'max_length' => 10,
							'pattern' => clsResourceField::getRegex('date'),
						),
						array(
							'_class' => 'textfield-timestamp-time',
							'max_length' => $iMaxLength,
							'pattern' => clsResourceField::getRegex($sTimePattern),
						),
					),
					'_value_count' => 2,
				);

				$aSuggestions = array(
					'input_examples' => array(date('d-m-Y, ' . $sTimeFormat, TIMESTAMP_NOW)),
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_ubb')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('ubb'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 255,
				);
			}
			elseif(($this->aSettings['input_type'] == 'textfield_unit') || ($this->aSettings['input_type'] == 'textfield_units'))
			{
				$aOptions = array(
					'_array' => true,
					'_index_options' => array(
						array(
							'max_length' => 100,
							'size' => 'auto',
						),
						array(
							'pattern' => '#UNIT#',
							'size' => 'auto',
						),
					),
					'_value_count' => 2,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_url')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('url'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 255,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_vat')
			{
				$aOptions = array(
					'_array' => false,
					'format' => 'JS_RESOURCEFORM.formatUppercase',
					'max_length' => 20,
					'pattern' => clsResourceField::getRegex('vat'),
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_video')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('url'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 255,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_wysiwyg')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('html'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 1000,
				);
			}
			elseif($this->aSettings['input_type'] == 'textfield_youtube')
			{
				$aOptions = array(
					'_array' => false,
					'pattern' => clsResourceField::getRegex('youtube'),
					'_value_count' => 1,
				);

				$aSuggestions = array(
					'max_length' => 255,
				);
			}
			elseif($this->aSettings['input_type'] == 'toggle')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
					'pattern' => '#OPTION#',
					'required' => false,
				);
			}
			elseif($this->aSettings['input_type'] == 'upload_bulk')
			{
				$aOptions = array(
					'_array' => true,
					'_value_count' => false, // Dynamic
					'multiple' => true,
				);

				$aSuggestions = array(
					'max_count' => 12,
				);
			}
			elseif($this->aSettings['input_type'] == 'upload_file')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'upload_files')
			{
				$aOptions = array(
					'_array' => true,
					'_value_count' => false, // Dynamic
					'multiple' => true,
				);

				$aSuggestions = array(
					'max_count' => 12,
				);
			}
			elseif($this->aSettings['input_type'] == 'upload_document')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'upload_documents')
			{
				$aOptions = array(
					'_array' => true,
					'_value_count' => false, // Dynamic
					'multiple' => true,
				);

				$aSuggestions = array(
					'max_count' => 12,
				);
			}
			elseif($this->aSettings['input_type'] == 'upload_image')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 1,
				);
			}
			elseif($this->aSettings['input_type'] == 'upload_images')
			{
				$aOptions = array(
					'_array' => true,
					'_value_count' => false, // Dynamic
					'multiple' => true,
				);

				$aSuggestions = array(
					'max_count' => 12,
				);
			}
			elseif($this->aSettings['input_type'] == 'ubb')
			{
				$aOptions = array(
					'_array' => false,
					'_value_count' => 0,
				);
			}
			else
			{
				if(DEBUG_MODE)
				{
					echo clsArray::toTable($this->aSettings);
				}

				clsDebug::quit('Unknown FormField type "' . $this->aSettings['input_type'] . '"', __FILE__, __LINE__);
			}

if(!isset($aOptions['_array']))
{
	echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
	print_r($aOptions);
	exit;
}


			if(in_array($this->aSettings['input_type'], array('upload_bulk', 'upload_document', 'upload_documents', 'upload_file', 'upload_files', 'upload_image', 'upload_images')))
			{
				$sUploadPath = false;

				if(empty($this->aSettings['upload_path']))
				{
					$sUploadPath = DATA_PATH . '/uploads';
				}
				else
				{
					// Only allow files to be uploaded in /data/.. or /temp/..
					if(clsString::startsWith($this->aSettings['upload_path'], DATA_PATH . '/'))
					{
						$sUploadPath = $this->aSettings['upload_path'];
					}
					elseif(clsString::startsWith($this->aSettings['upload_path'], '/data/'))
					{
						$sUploadPath = DATA_PATH . substr($this->aSettings['upload_path'], 5);
					}
					elseif(clsString::startsWith($this->aSettings['upload_path'], TEMP_PATH . '/'))
					{
						$sUploadPath = $this->aSettings['upload_path'];
					}
					elseif(clsString::startsWith($this->aSettings['upload_path'], '/temp/'))
					{
						$sUploadPath = TEMP_PATH . substr($this->aSettings['upload_path'], 5);
					}
					else
					{
						clsDebug::quit('Invalid upload path: ' . $this->aSettings['upload_path'] . '. Upload path should be located in /data/ or /temp/', __FILE__, __LINE__);
					}

					// Remove any trailing slash
					$sUploadPath = clsString::setRightSlash($sUploadPath, false);
				}

				if($sUploadPath)
				{
					clsFolder::create($sUploadPath);
				}

				if($sUploadPath && is_dir($sUploadPath) && is_readable($sUploadPath) && is_writable($sUploadPath))
				{
					$this->aSettings['upload_path'] = $sUploadPath;
				}
				else
				{
					clsDebug::quit('Invalid upload path: ' . $this->aSettings['upload_path'] . '. Upload path is not readable/writable.', __FILE__, __LINE__);
				}
			}



			if($aOptions['_array'])
			{
				if($aOptions['_value_count'] === false)
				{
					$aOptions['_values'] = [];
				}
				elseif($aOptions['_value_count'] > 1)
				{
					$aOptions['_values'] = array_fill(0, $aOptions['_value_count'], '');
				}
			}
			else
			{
				$aOptions['_value'] = '';
			}

			$this->_setOptions($aOptions, true);
			$this->_setOptions($aSuggestions, false);
		}

		protected function _setOption(string $sKey, $xValue = null, bool $bForce = true)
		{
			if(array_key_exists($sKey, $this->aSettings))
			{
				if($bForce || is_null($this->aSettings[$sKey]))
				{
					$this->aSettings[$sKey] = $xValue;
				}
			}
			else
			{
				clsDebug::quit('Unknown FormField option "' . $sKey . '"', __FILE__, __LINE__);
			}
		}

		protected function _setOptions(array $aKeyValues, bool $bForce = true)
		{
			foreach($aKeyValues as $k => $v)
			{
				$this->_setOption($k, $v, $bForce);
			}
		}

		protected function _setValue($xValue)
		{
			if($this->aSettings['_array'])
			{
				if(is_string($xValue) || is_numeric($xValue))
				{
					if(in_array($this->aSettings['input_type'], array('textfield_timestamp')))
					{
						$xValue = array(date('d-m-Y', $xValue), date('H:i:s', $xValue));
					}
					else
					{
						$xValue = clsString::toArray($xValue);
					}
				}

				if(is_array($xValue))
				{
					$this->aSettings['_values'] = [];

					if($this->aSettings['multiple'])
					{
						foreach($xValue as $k => $v)
						{
							if(is_numeric($k) && is_strnum($v))
							{
								$this->aSettings['_values'][] = strval($v);
							}
							elseif(is_string($k) && is_strnum($v))
							{
								$this->aSettings['_values'][$k] = strval($v);
							}
						}

						if(!empty($this->aSettings['values_map']) && is_callable($this->aSettings['values_map']))
						{
							// Parse value
							$this->aSettings['_values'] = array_map($this->aSettings['values_map'], $this->aSettings['_values']);
						}

						if(!empty($this->aSettings['values_filter_empty']))
						{
							// Remove empty values
							$this->aSettings['_values'] = array_filter($this->aSettings['_values'], 'not_empty');
						}

						if(!empty($this->aSettings['values_filter']) && is_callable($this->aSettings['values_filter']))
						{
							// Filter values
							$this->aSettings['_values'] = array_filter($this->aSettings['_values'], $this->aSettings['values_filter']);
						}

						if(!empty($this->aSettings['values_unique']))
						{
							// Make values unique
							$this->aSettings['_values'] = array_unique($this->aSettings['_values']);
						}

						if(!empty($this->aSettings['values_sort']))
						{
							// Sort values ascending
							usort($this->aSettings['_values'], 'strcasecmp');
						}
					}
					else
					{
						foreach($xValue as $k => $v)
						{
							if(is_numeric($k))
							{
								$this->aSettings['_values'][intval($k)] = strval($v);
							}
							elseif(is_string($k))
							{
								$this->aSettings['_values'][$k] = strval($v);
							}
						}
					}

					if(!empty($this->aSettings['lowercase']))
					{
						$this->aSettings['_values'] = array_map('strtolower', $this->aSettings['_values']);
					}
					elseif(!empty($this->aSettings['uppercase']))
					{
						$this->aSettings['_values'] = array_map('strtoupper', $this->aSettings['_values']);
					}
				}
			}
			elseif(is_strnum($xValue))
			{
				$this->aSettings['_value'] = trim(strval($xValue));

				if(!empty($this->aSettings['lowercase']))
				{
					$this->aSettings['_value'] = strtolower($this->aSettings['_value']);
				}
				elseif(!empty($this->aSettings['uppercase']))
				{
					$this->aSettings['_value'] = strtoupper($this->aSettings['_value']);
				}
			}
		}

		public function toHtml()
		{
			if(!$this->isDisplay())
			{
				return '';
			}

			$sInputHtml = $this->_getInputHtml();

			if(($this->aSettings['label'] !== false) && !$this->oForm->hideLabels())
			{
				$sHtml = '
<div class="resourcefield-row' . (empty($this->aSettings['row_class']) ? '' : ' ' . $this->aSettings['row_class']) . '' . (empty($this->aSettings['row_id']) ? '' : ' id="' . ($this->aSettings['row_id']) . '"') . '">
	<div class="resourcefield-columns">
		<div class="resourcefield-column">
			<div class="resourcefield-label"><div class="label' . ($this->aSettings['label'] ? '' : '-empty') . '">' . clsString::escapeHtml($this->aSettings['label']) . (($this->aSettings['label'] && ($this->aSettings['required'] || !empty($this->aSettings['em']))) ? ' <em>*</em>' : '') . '</div></div>
		</div>
		<div class="resourcefield-column">' . $sInputHtml;

				foreach($this->aMessages as $aMessage)
				{
					$sHtml .= '
			<div class="input-message input-message-' . $aMessage['type'] . '">' . clsHtml::escapeHtml($aMessage['text']) . '<div class="close" onclick="javascript: jQuery(this).parent().remove();"></div></div>';
				}

				if(!empty($this->aSettings['instruction']))
				{
					$sHtml .= '
	<div class="resourcefield-instruction">' . clsHtml::escapeHtml($this->aSettings['instruction']) . '</div>';
				}

				if(!empty($this->aSettings['hint']))
				{
					$sHtml .= '
	<div class="resourcefield-hint">' . clsHtml::escapeHtml($this->aSettings['hint']) . '</div>';
				}

				$sHtml .= '
		</div>
	</div>
</div>';
			}
			else
			{
				$sHtml = '
<div class="resourcefield-row' . (empty($this->aSettings['row_class']) ? '' : ' ' . $this->aSettings['row_class']) . '">';

				if(!$this->oForm->hideLabels())
				{
					$sHtml .= '
	<div class="resourcefield-label">' . clsString::escapeHtml($this->aSettings['label']) . (($this->aSettings['label'] && ($this->aSettings['required'] || !empty($this->aSettings['em']))) ? ' <em>^*</em>' : '') . '</div>';
				}

				$sHtml .= '
	<div class="resourcefield-input">' . $this->_getInputHtml() . '</div>';

				foreach($this->aMessages as $aMessage)
				{
					$sHtml .= '
	<div class="resourcefield-' . $aMessage['type'] . '">' . clsHtml::escapeHtml($aMessage['text']) . '</div>';
				}

				if(!empty($this->aSettings['instruction']))
				{
					$sHtml .= '
	<div class="resourcefield-instruction">' . clsHtml::escapeHtml($this->aSettings['instruction']) . '</div>';
				}

				if(!empty($this->aSettings['hint']))
				{
					$sHtml .= '
	<div class="resourcefield-hint">' . clsHtml::escapeHtml($this->aSettings['hint']) . '</div>';
				}

				$sHtml .= '
</div>';
			}

			return $sHtml;
		}

		public static function getSelectOptions(array $aOptions, $xSelected = null)
		{
			$sHtml = '';
			$sLastGroup = '';

			foreach($aOptions as $aOption)
			{
				$bSelected = in_array(strval($aOption['value']), (is_array($xSelected) ? $xSelected : array($xSelected)));
				$bDisabled = !empty($aOption['disabled']);
				$bDisplay = (array_key_exists('display', $aOption) ? $aOption['display'] : true);
				$iIndent = (empty($aOption['indent']) ? 0 : $aOption['indent']);
				$bHtml = !empty($aOption['html']);
				$sOptionClass = (empty($aOption['class']) ? '' : $aOption['class']);
				$sOptionAttributes = (empty($aOption['attributes']) ? '' : ' ' . trim($aOption['attributes']));
				$iGroupRepeat = 0;

				if(!$bDisplay)
				{
					continue;
				}

				if(empty($aOption['group']))
				{
					if(!empty($sLastGroup))
					{
						$sHtml .= '</optgroup>';
					}

					$sLastGroup = '';
				}
				elseif($sLastGroup != $aOption['group'])
				{
					if(!empty($sLastGroup))
					{
						$sHtml .= '</optgroup>';
					}

					$sHtml .= '<optgroup label="' . clsString::escapeHtml($aOption['group']) . '">';
					$sLastGroup = $aOption['group'];
				}

				if(!empty($aOption['layer']) && is_numeric($aOption['layer']))
				{
					$iGroupRepeat = intval($aOption['layer']);
					$sOptionClass .= ($sOptionClass ? ' ' : '') . 'layer-' . intval($aOption['layer']);
				}

				if(!empty($aOption['indent']) && is_numeric($aOption['indent']))
				{
					$iGroupRepeat = intval($aOption['indent']);
					$sOptionClass .= ($sOptionClass ? ' ' : '') . 'indent-' . intval($aOption['indent']);
				}

				if($bHtml)
				{
					$sHtml .= '<option' . ($sOptionClass ? ' class="' . $sOptionClass . '"' : '') . ($bDisabled ? ' disabled="disabled"' : '') . ($bSelected ? ' selected="selected"' : '') . ' value="' . clsString::escapeHtml(strval($aOption['value'])) . '"' . (empty($aOption['title']) ? '' : ' title="' . clsString::escapeHtml($aOption['title']) . '"') . $sOptionAttributes . '><b>' . ($iIndent ? (str_repeat('----', $iIndent) . ' ') : '') . ($aOption['label']) . '</b></option>';
				}
				else
				{
					$sHtml .= '<option' . ($sOptionClass ? ' class="' . $sOptionClass . '"' : '') . ($bDisabled ? ' disabled="disabled"' : '') . ($bSelected ? ' selected="selected"' : '') . ' value="' . clsString::escapeHtml(strval($aOption['value'])) . '" title="' . clsString::escapeHtml(empty($aOption['title']) ? $aOption['label'] : $aOption['title']) . '"' . $sOptionAttributes . '>' . ($iIndent ? (str_repeat('----', $iIndent) . ' ') : '') . clsString::escapeHtml($aOption['label']) . '</option>';
				}
			}

			if(!empty($sLastGroup))
			{
				$sHtml .= '</optgroup>';
			}

			// $sHtml .= '</select>';

			return $sHtml;
		}

		public static function getSelectValues(array $aOptions, bool $bSort = false, bool $bUnique = false, bool $bEmpty = true)
		{
			$aValues = [];

			foreach($aOptions as $aOption)
			{
				$bDisabled = !empty($aOption['disabled']);

				if(!$bDisabled)
				{
					if(array_key_exists('value', $aOption))
					{
						$aValues[] = strval($aOption['value']);
					}
				}
			}

			if($bUnique)
			{
				$aValues = array_unique($aValues);
			}

			if(!$bEmpty)
			{
				$aValues = array_filter($aValues, 'not_empty');
			}

			if($bSort)
			{
				sort($aValues);
			}

			return $aValues;
		}

		public static function getUploadFilePath()
		{
			return TEMP_PATH . '/uploads';
		}





/*
		Commen REGEX for input validation
*/
		public static function getRegex(string $sType)
		{
			return clsSyntax::getRegex($sType);
		}


/*
		Common units for date, time, distance, volume and weight
*/
		public static function getUnits(string $sUnitType)
		{
			$aUnits = [];

			if(in_array($sUnitType, array('contents', 'contents:text')))
			{
				$aUnits = clsResourceField::getContentsUnits('default');
			}
			elseif(in_array($sUnitType, array('contents:unit', 'contents:units')))
			{
				$aUnits = clsResourceField::getContentsUnits('units');
			}
			elseif(in_array($sUnitType, array('date', 'date:text')))
			{
				$aUnits = clsResourceField::getDateUnits('default');
			}
			elseif(in_array($sUnitType, array('date:unit', 'date:units')))
			{
				$aUnits = clsResourceField::getDateUnits('units');
			}
			elseif(in_array($sUnitType, array('distance', 'distance:text')))
			{
				$aUnits = clsResourceField::getDistanceUnits('default');
			}
			elseif(in_array($sUnitType, array('distance:unit', 'distance:units')))
			{
				$aUnits = clsResourceField::getDistanceUnits('units');
			}
			elseif(in_array($sUnitType, array('surface', 'surface:text')))
			{
				$aUnits = clsResourceField::getSurfaceUnits('default');
			}
			elseif(in_array($sUnitType, array('surface:unit', 'surface:units')))
			{
				$aUnits = clsResourceField::getSurfaceUnits('units');
			}
			elseif(in_array($sUnitType, array('time', 'time:text')))
			{
				$aUnits = clsResourceField::getTimeUnits('default');
			}
			elseif(in_array($sUnitType, array('time:unit', 'time:units')))
			{
				$aUnits = clsResourceField::getTimeUnits('units');
			}
			elseif(in_array($sUnitType, array('volume', 'volume:text')))
			{
				$aUnits = clsResourceField::getVolumeUnits('default');
			}
			elseif(in_array($sUnitType, array('volume:unit', 'volume:units')))
			{
				$aUnits = clsResourceField::getVolumeUnits('units');
			}
			elseif(in_array($sUnitType, array('weight', 'weight:text')))
			{
				$aUnits = clsResourceField::getWeightUnits('default');
			}
			elseif(in_array($sUnitType, array('weight:unit', 'weight:units')))
			{
				$aUnits = clsResourceField::getWeightUnits('units');
			}

			return $aUnits;
		}

		public static function getUnitsDefault(string $sUnitType)
		{
			$aUnitType = explode(':', $sUnitType);

			if($aUnitType[0] == 'contents')
			{
				return 'CONTENTS:m3';
			}
			elseif($aUnitType[0] == 'date')
			{
				return 'DATE:days';
			}
			elseif($aUnitType[0] == 'distance')
			{
				return 'DISTANCE:m';
			}
			elseif($aUnitType[0] == 'surface')
			{
				return 'SURFACE:m2';
			}
			elseif($aUnitType[0] == 'time')
			{
				return 'TIME:minutes';
			}
			elseif($aUnitType[0] == 'volume')
			{
				return 'VOLUME:l';
			}
			elseif($aUnitType[0] == 'weight')
			{
				return 'WEIGHT:kg';
			}

			return $aUnits;
		}

		public static function getContentsUnits(string $sGroup = 'units')
		{
			return array(
				// array('label' => clsLanguage::getText($sGroup, 'CONTENTS:µm3'), 'value' => 'CONTENTS:µm3'),
				array('label' => clsLanguage::getText($sGroup, 'CONTENTS:mm3'), 'value' => 'CONTENTS:mm3'),
				array('label' => clsLanguage::getText($sGroup, 'CONTENTS:cm3'), 'value' => 'CONTENTS:cm3'),
				array('label' => clsLanguage::getText($sGroup, 'CONTENTS:dm3'), 'value' => 'CONTENTS:dm3'),
				array('label' => clsLanguage::getText($sGroup, 'CONTENTS:m3'), 'value' => 'CONTENTS:m3'),
				// array('label' => clsLanguage::getText($sGroup, 'CONTENTS:dam3'), 'value' => 'CONTENTS:dam3'),
				// array('label' => clsLanguage::getText($sGroup, 'CONTENTS:hm3'), 'value' => 'CONTENTS:hm3'),
				// array('label' => clsLanguage::getText($sGroup, 'CONTENTS:km3'), 'value' => 'CONTENTS:km3'),
			);
		}

		public static function getDateUnits(string $sGroup = 'units')
		{
			return array(
				array('label' => clsLanguage::getText($sGroup, 'DATE:days'), 'value' => 'DATE:days'),
				array('label' => clsLanguage::getText($sGroup, 'DATE:weeks'), 'value' => 'DATE:weeks'),
				array('label' => clsLanguage::getText($sGroup, 'DATE:months'), 'value' => 'DATE:months'),
				array('label' => clsLanguage::getText($sGroup, 'DATE:years'), 'value' => 'DATE:years'),
			);
		}

		public static function getDistanceUnits(string $sGroup = 'units')
		{
			return array(
				array('label' => clsLanguage::getText($sGroup, 'DISTANCE:µm'), 'value' => 'DISTANCE:µm'), // 0.000001 M
				array('label' => clsLanguage::getText($sGroup, 'DISTANCE:mm'), 'value' => 'DISTANCE:mm'), // 0.001 M
				array('label' => clsLanguage::getText($sGroup, 'DISTANCE:cm'), 'value' => 'DISTANCE:cm'), // 0.01 M
				array('label' => clsLanguage::getText($sGroup, 'DISTANCE:dm'), 'value' => 'DISTANCE:dm'), // 0.1 M
				array('label' => clsLanguage::getText($sGroup, 'DISTANCE:m'), 'value' => 'DISTANCE:m'), // 1 M
				// array('label' => clsLanguage::getText($sGroup, 'DISTANCE:dam'), 'value' => 'DISTANCE:dam'), // 10 M
				// array('label' => clsLanguage::getText($sGroup, 'DISTANCE:hm'), 'value' => 'DISTANCE:hm'), // 100 M
				array('label' => clsLanguage::getText($sGroup, 'DISTANCE:km'), 'value' => 'DISTANCE:km'), // 1000 M
			);
		}

		public static function getSurfaceUnits(string $sGroup = 'units')
		{
			return array(
				// array('label' => clsLanguage::getText($sGroup, 'SURFACE:µm2'), 'value' => 'SURFACE:µm2'),
				array('label' => clsLanguage::getText($sGroup, 'SURFACE:mm2'), 'value' => 'SURFACE:mm2'),
				array('label' => clsLanguage::getText($sGroup, 'SURFACE:cm2'), 'value' => 'SURFACE:cm2'),
				array('label' => clsLanguage::getText($sGroup, 'SURFACE:dm2'), 'value' => 'SURFACE:dm2'),
				array('label' => clsLanguage::getText($sGroup, 'SURFACE:m2'), 'value' => 'SURFACE:m2'),
				// array('label' => clsLanguage::getText($sGroup, 'SURFACE:dam2'), 'value' => 'SURFACE:dam2'),
				// array('label' => clsLanguage::getText($sGroup, 'SURFACE:hm2'), 'value' => 'SURFACE:hm2'),
				// array('label' => clsLanguage::getText($sGroup, 'SURFACE:km2'), 'value' => 'SURFACE:km2'),
			);
		}

		public static function getTimeUnits(string $sGroup = 'units')
		{
			return array(
				array('label' => clsLanguage::getText($sGroup, 'TIME:seconds'), 'value' => 'TIME:seconds'),
				array('label' => clsLanguage::getText($sGroup, 'TIME:minutes'), 'value' => 'TIME:minutes'),
				array('label' => clsLanguage::getText($sGroup, 'TIME:hours'), 'value' => 'TIME:hours'),
			);
		}

		public static function getVolumeUnits(string $sGroup = 'units')
		{
			return array(
				array('label' => clsLanguage::getText($sGroup, 'VOLUME:µl'), 'value' => 'VOLUME:µl'), // 0.000001 L
				array('label' => clsLanguage::getText($sGroup, 'VOLUME:ml'), 'value' => 'VOLUME:ml'), // 0.001 L
				array('label' => clsLanguage::getText($sGroup, 'VOLUME:cl'), 'value' => 'VOLUME:cl'), // 0.01 L
				array('label' => clsLanguage::getText($sGroup, 'VOLUME:dl'), 'value' => 'VOLUME:dl'), // 0.1 L
				array('label' => clsLanguage::getText($sGroup, 'VOLUME:l'), 'value' => 'VOLUME:l'), // 1 L
			);
		}

		public static function getWeightUnits(string $sGroup = 'units')
		{
			return array(
				array('label' => clsLanguage::getText($sGroup, 'WEIGHT:µg'), 'value' => 'WEIGHT:µg'), // 0.000001 KG
				array('label' => clsLanguage::getText($sGroup, 'WEIGHT:mg'), 'value' => 'WEIGHT:mg'), // 0.001 KG
				array('label' => clsLanguage::getText($sGroup, 'WEIGHT:gr'), 'value' => 'WEIGHT:gr'), // 0.01 KG
				array('label' => clsLanguage::getText($sGroup, 'WEIGHT:ounce'), 'value' => 'WEIGHT:ounce'), // 0.1 KG
				array('label' => clsLanguage::getText($sGroup, 'WEIGHT:pound'), 'value' => 'WEIGHT:pound'), // 0.5 KG
				array('label' => clsLanguage::getText($sGroup, 'WEIGHT:kg'), 'value' => 'WEIGHT:kg'), // 1 KG
			);
		}



/*
		Common sort functions
*/
		public static function sortByLabelAsc($a, $b)
		{
			if(array_key_exists('label', $a))
			{
				if(array_key_exists('label', $b))
				{
					if(strcasecmp($a['label'], $b['label']) > 0)
					{
						return 1;
					}
				}
				elseif(not_empty($a['label']))
				{
					return 1;
				}
			}

			return -1;
		}

		public function setValue($xValue)
		{
			$this->_setValue($xValue);
		}

		public function setValues(array $aValues)
		{
			$this->_setValue($aValues);
		}

		public static function sortByLabelDesc($a, $b)
		{
			return self::sortByLabelAsc($a, $b) * -1;
		}

		public static function sortByValueAsc($a, $b)
		{
			if(array_key_exists('value', $a))
			{
				if(array_key_exists('value', $b))
				{
					if(strcasecmp($a['value'], $b['value']) > 0)
					{
						return 1;
					}
				}
				elseif(not_empty($a['value']))
				{
					return 1;
				}
			}

			return -1;
		}

		public static function sortByValueDesc($a, $b)
		{
			return self::sortByValueAsc($a, $b) * -1;
		}

		public static function getOptionsByValues(array $aOptions, array $aValues)
		{
			$aFilteredOptions = [];

			foreach($aValues as $sValue)
			{
				foreach($aOptions as $aOption)
				{
					if($aOption['value'] == $sValue)
					{
						$aFilteredOptions[] = $aOption;
						break;
					}
				}
			}

			return $aFilteredOptions;
		}
	}
