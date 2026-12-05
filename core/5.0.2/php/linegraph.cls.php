<?php

	require_once(__DIR__ . '/graph.cls.php');


	class clsLineGraph
	{
		protected $aData = [];
		protected $rImage = null;

		/*
			$iWidth:		Width of the image
			$iHeight:		Height of the image
			$xHeight:		Background color: '#HEXHEX' or array('red' => 123, 'green' => 123, 'blue' => 123) or false (transparent)
		*/
		public function __construct(int $iHeight, $xBackground = false)
		{
			$this->aData['background_color'] = ($xBackground ? clsGraph::getRGBA($xBackground) : false);
			$this->aData['border_color'] = clsGraph::getRGB('#000000');
			$this->aData['border_size'] = 1;
			$this->aData['points'] = [];
			$this->aData['font_size'] = 2;
			$this->aData['font_width'] = imagefontwidth($this->aData['font_size']);
			$this->aData['font_height'] = imagefontheight($this->aData['font_size']);
			$this->aData['image_height'] = intval($iHeight);
			$this->aData['image_width'] = 200;
			$this->aData['legenda'] = 0;
			$this->aData['margin_bottom'] = 5;
			$this->aData['margin_left'] = 5;
			$this->aData['margin_right'] = 5;
			$this->aData['margin_top'] = 5;
			$this->aData['y_decimals'] = false;
			$this->aData['y_max'] = false;
			$this->aData['y_min'] = false;
		}

		public function draw()
		{
			ini_set('memory_limit', '-1');

			$aAxisX = array('column_count' => $this->getColumnCount(), 'column_width' => $this->getColumnWidth(), 'label_height' => $this->getColumnLabelHeight());
			$aAxisY = array('row_count' => $this->getRowCount(), 'row_height' => $this->getRowHeight(), 'label_width' => $this->getRowLabelWidth());


			$fMaxValue = $this->getMaxValue();
			$fMinValue = $this->getMinValue();
			$fRange = $fMaxValue - $fMinValue;
			$fStep = 0.0000001;
			$iDecimals = $this->getMaxDecimals(3);

			$iRowsAvailable = $aAxisY['row_count'] - 2;
			$bUseRowZero = $this->_useRowZero($fMinValue, $fMaxValue, $fRange, $fStep, $aAxisY['row_count']);

			// Calculate step-value
			while(($fRange / $fStep) > ($bUseRowZero ? $aAxisY['row_count'] : $iRowsAvailable))
			{
				if($fStep == 1)
				{
					$fMinValue = floor($fMinValue);
					$fMaxValue = ceil($fMaxValue);
					$fRange = $fMaxValue - $fMinValue;
/*
echo "\r\n<br>DEBUG: " . basename(__FILE__) . ' : ' . __LINE__ . "\r\n<br>";
print_r(array('$fMaxValue' => $fMaxValue, '$fMinValue' => $fMinValue, '$fRange' => $fRange, '$iDecimals' => $iDecimals));
*/
				}

				if(ceil($fRange / ($fStep * 2)) < ($bUseRowZero ? $aAxisY['row_count'] : $iRowsAvailable))
				{
					$fStep *= 2;
				}
				elseif(ceil($fRange / ($fStep * 3)) < ($bUseRowZero ? $aAxisY['row_count'] : $iRowsAvailable))
				{
					$fStep *= 3;
				}
				elseif(ceil($fRange / ($fStep * 4)) < ($bUseRowZero ? $aAxisY['row_count'] : $iRowsAvailable))
				{
					$fStep *= 4;
				}
				elseif(ceil($fRange / ($fStep * 5)) < ($bUseRowZero ? $aAxisY['row_count'] : $iRowsAvailable))
				{
					$fStep *= 5;
				}
				else
				{
					$fStep *= 10;
				}

				$bUseRowZero = $this->_useRowZero($fMinValue, $fMaxValue, $fRange, $fStep, $aAxisY['row_count']);
			}

			$iRowsNeeded = ceil($fRange / $fStep);

			if($bUseRowZero)
			{
				$iRowStart = 0;

				$fAxisStep = $fStep;
				$fAxisFirstStep = $fStep;
				$fAxisLastStep = ($aAxisY['row_count'] * $fAxisStep);
			}
			elseif($fMinValue < 0)
			{
				$iRowStart = 0;

				while(($iRowStart * $fStep) > $fMinValue)
				{
					$iRowStart--;
				}

				$iRowStart -= 1;

				$fAxisStep = $fStep;
				$fAxisFirstStep = $fStep * $iRowStart;
				$fAxisLastStep = $fAxisFirstStep + ($iRowsNeeded * $fAxisStep);
			}
			else
			{
				$iRowStart = 2;

				while(($iRowStart * $fStep) <= $fMinValue)
				{
					$iRowStart++;
				}

				$iRowStart -= 2;

				$fAxisStep = $fStep;
				$fAxisFirstStep = $fStep * $iRowStart;
				$fAxisLastStep = $fAxisFirstStep + ($iRowsNeeded * $fAxisStep);
			}

/*
echo "\r\n<br>DEBUG: " . basename(__FILE__) . ' : ' . __LINE__ . "\r\n<br>";
print_r(array('$bUseRowZero' => $bUseRowZero, '$iRowsNeeded' => $iRowsNeeded, '$iRowsAvailable' => $iRowsAvailable, '$iRowStart' => $iRowStart, '$fAxisStep' => $fAxisStep, '$fAxisFirstStep' => $fAxisFirstStep, '$fAxisLastStep' => $fAxisLastStep, '$fRange' => $fRange));
*/

			// Update label_width
			$aAxisY['label_decimals'] = clsGraph::getDecimals($fStep, true, 3);
			$aAxisY['label_width'] = ($this->aData['font_width'] * max(strlen(number_format($fAxisFirstStep, $aAxisY['label_decimals'], ',', '')), strlen(number_format($fAxisLastStep, $aAxisY['label_decimals'], ',', '')))) + 10;

			// Calculate image width
			$this->aData['image_width'] = $this->aData['margin_left'] + $aAxisY['label_width'] + ($aAxisX['column_width'] * $aAxisX['column_count']) + floor($aAxisX['column_width'] / 2) + $this->aData['margin_right'];

			// Calculate axis drawig coordinates
			$aAxisX['left_x_pixels'] = $this->aData['margin_left'];
			$aAxisX['left_y_pixels'] = $this->aData['image_height'] - $this->aData['margin_top'] - $this->aData['margin_bottom'] - ($aAxisX['label_height'] ?: $aAxisY['label_width']) - 10;
			$aAxisX['right_x_pixels'] = $this->aData['image_width'] - $this->aData['margin_right'] + 1;
			$aAxisX['right_y_pixels'] = $aAxisX['left_y_pixels'];

			$aAxisY['top_x_pixels'] = $this->aData['margin_left'] + $aAxisY['label_width'];
			$aAxisY['top_y_pixels'] = $this->aData['margin_top'];
			$aAxisY['bottom_x_pixels'] = $aAxisY['top_x_pixels'];
			$aAxisY['bottom_y_pixels'] = $aAxisX['left_y_pixels'] + ($aAxisX['label_height'] ? $aAxisY['label_width'] : 21);


			// Create image resource
			$this->rImage = imagecreatetruecolor($this->aData['image_width'] + $this->aData['legenda'], $this->aData['image_height']);
			imageantialias($this->rImage, true);


			// Create image colors
			$iBackgroundColor = clsGraph::setImageBackground($this->rImage, $this->aData['background_color']);
			$iWhiteColor = clsGraph::setImageColor($this->rImage, clsGraph::getRGB('#FFFFFF'));
			$iGrayColor = clsGraph::setImageColor($this->rImage, clsGraph::getRGB('#E8E8E8'));
			$iBlackColor = clsGraph::setImageColor($this->rImage, clsGraph::getRGB('#000000'));

			// Set image background
			imagefill($this->rImage, 0, 0, $iBackgroundColor);


			// Draw x-axis
			imageline($this->rImage, $aAxisX['left_x_pixels'], $aAxisX['left_y_pixels'], $aAxisX['right_x_pixels'], $aAxisX['right_y_pixels'], $iBlackColor);

			$x = $aAxisX['left_x_pixels'] + $aAxisY['label_width'];
			$y = $aAxisX['left_y_pixels'];

			foreach($this->aData['points'] as $iPointIndex => $aPoint)
			{
				$i = $iPointIndex + 1;
				$x += $aAxisX['column_width'];

				imageline($this->rImage, $x, $this->aData['margin_top'], $x, $y, $iGrayColor);
				imageline($this->rImage, $x, ($y - 3), $x, ($y + 3), $iBlackColor);

				if(!empty($aPoint['label']))
				{
					$s = $aPoint['label'];

					if($aAxisX['label_height'])
					{
						imagestringup($this->rImage, $this->aData['font_size'], round($x - ($this->aData['font_height'] / 2)) - 1, $y + 8 + (strlen($s) * $this->aData['font_width']), $s, $iBlackColor);
					}
					else
					{
						imagestring($this->rImage, $this->aData['font_size'], $x - floor((strlen($s) * $this->aData['font_width']) / 2) + 1, $y + 5, $s, $iBlackColor);
					}
				}
			}


			// Draw y-axis
			imageline($this->rImage, $aAxisY['top_x_pixels'], $aAxisY['top_y_pixels'], $aAxisY['bottom_x_pixels'], $aAxisY['bottom_y_pixels'], $iBlackColor);


			// Draw y-axis break
			$bSkipValue = false;

			if(!$bUseRowZero)
			{
				$bSkipValue = true;
				$x = $aAxisY['top_x_pixels'];
				$y = $aAxisX['left_y_pixels'] - 25;

				imageline($this->rImage, $x, $y, $x, ($y + 16), $iBackgroundColor); // Hide y-axis part

				imageline($this->rImage, $x, $y, ($x - 8), ($y + 4), $iBlackColor);
				imageline($this->rImage, ($x - 8), ($y + 4), ($x + 8), ($y + 12), $iBlackColor);
				imageline($this->rImage, ($x + 8), ($y + 12), ($x), ($y + 16), $iBlackColor);
			}


			$x = $aAxisX['left_x_pixels'] + $aAxisY['label_width'];
			$y = $aAxisX['left_y_pixels'];

			$fAxisValue = $fAxisFirstStep;

			while($y > ($this->aData['margin_top'] + 22))
			{
				$y -= 20;

				if(!$bSkipValue)
				{
					imageline($this->rImage, $x, $y, $this->aData['image_width'] - ($this->aData['margin_right'] + 1), $y, $iGrayColor);
					imageline($this->rImage, ($x - 3), $y, ($x + 3), $y, $iBlackColor);

					$s = number_format($fAxisValue, $aAxisY['label_decimals'], ',', '');
					imagestring($this->rImage, $this->aData['font_size'], $x - 8 - (strlen($s) * $this->aData['font_width']), $y - 6, $s, $iBlackColor);
				}

				$bSkipValue = false;
				$fAxisValue += $fAxisStep;
			}



			// Loop through all values
			$iPreviousX = false;
			$iPreviousY = false;

			$iLineColor = $iBlackColor;
			$iLineColor = clsGraph::setImageColor($this->rImage, clsGraph::getRGB('#FF0000'));
			$iPointColor = $iBlackColor;

			foreach($this->aData['points'] as $iPointIndex => $aPoint)
			{
				$iPointHeight = max(round((($aPoint['value'] - $fAxisFirstStep) / $fAxisStep) * 20) + 20 - 1, 1);

				$iImageX = ($this->aData['margin_left'] + $aAxisY['label_width'] + $aAxisX['column_width']) + ($iPointIndex * $aAxisX['column_width']);
				$iImageY = $aAxisX['left_y_pixels'] - $iPointHeight - 1;

				$this->_drawDot($this->rImage, $iImageX, $iImageY, $iPointColor);

				imagefilledrectangle($this->rImage, $iImageX - 1, $iImageY - 1, $iImageX + 1, $iImageY + 1, $iPointColor);

				if($iPreviousX && $iPreviousY)
				{
					imageline($this->rImage, $iPreviousX, $iPreviousY, $iImageX, $iImageY, $iLineColor);
					$this->_drawDot($this->rImage, $iPreviousX, $iPreviousY, $iPointColor);
				}

				$iPreviousX = $iImageX;
				$iPreviousY = $iImageY;
			}
		}

		private function _drawDot($rImage, $x, $y, int $iImageColor)
		{
			imagefilledrectangle($rImage, $x - 1, $y - 1, $x + 1, $y + 1, $iImageColor);
		}

		// Calculate column count
		public function getColumnCount()
		{
			return sizeof($this->aData['points']);
		}

		// Calculate column count
		public function getColumnLabelHeight()
		{
			$iColumnCount = $this->getColumnCount();
			$iLabelHeight = 0;

			foreach($this->aData['points'] as $aPoint)
			{
				if(!empty($aPoint['label']))
				{
					$iLength = strlen($aPoint['label']);

					if(($iLength < 3) || (($iColumnCount < 30) && ($iLength < 4)) || (($iColumnCount < 20) && ($iLength < 5)))
					{
						// No additional label height required
					}
					else
					{
						$iHeight = ((($iLength - 2) * $this->aData['font_width']) + 5);

						if($iLabelHeight < $iHeight)
						{
							$iLabelHeight = $iHeight;
						}

					}
				}
			}

			return $iLabelHeight;
		}

		// See if column labels should be rotated
		public function getColumnLabelRotate()
		{
			$iColumnCount = $this->getColumnCount();

			foreach($this->aData['points'] as $aPoint)
			{
				if(!empty($aPoint['label']))
				{
					$iLength = strlen($aPoint['label']);

					if($iColumnCount < 20)
					{
						if($iLength > 4)
						{
							return true;
						}
					}
					elseif($iColumnCount < 30)
					{
						if($iLength > 3)
						{
							return true;
						}
					}
					else
					{
						if($iLength > 2)
						{
							return true;
						}
					}
				}
			}

			return false;
		}



		// Calculate column width
		public function getColumnWidth()
		{
			$iColumnCount = $this->getColumnCount();

			if($iColumnCount < 20)
			{
				return 40;
			}
			elseif($iColumnCount < 30)
			{
				return 30;
			}

			return 20;
		}



		public function getLegendaHtml()
		{
			$iDecimals = $this->getMaxDecimals(3);

			$sHtml = '<div class="legenda">';

			foreach($this->aData['points'] as $aPoint)
			{
				$fValue = $aPoint['value'];
				$sLabel = str_replace(array('{value}'), array(number_format($fValue, $iDecimals, ',', '')), $aPoint['label_alternative'] ?: $aPoint['label']);

				$sHtml .= '<div class="slice">';
				$sHtml .= '<div class="color" style="background-color: #000000;"></div>';
				$sHtml .= '<div class="label">' . htmlspecialchars($sLabel) . '</div>';
				$sHtml .= '</div>';
			}

			$sHtml .= '</div>';

			return $sHtml;
		}

		public function getMaxValue()
		{
			// Calculate total amount
			$fMaxValue = 0.00;

			if($this->aData['y_max'] === false)
			{
				foreach($this->aData['points'] as $aPoint)
				{
					if($aPoint['value'] > 0)
					{
						if($fMaxValue < $aPoint['value'])
						{
							$fMaxValue = $aPoint['value'];
						}
					}
				}
			}
			else
			{
				$fMaxValue = $this->aData['y_max'];
			}

			return $fMaxValue;
		}

		public function getMaxDecimals(int|false $iMax = false)
		{
			$iMaxDecimals = 0;

			// Autodetect decimals
			if($this->aData['y_decimals'] === false)
			{
				foreach($this->aData['points'] as $aPoint)
				{
					if($aPoint['value'] > 0)
					{
						$iDecimals = clsGraph::getDecimals($aPoint['value'], true, $iMax);

						if($iDecimals > $iMaxDecimals)
						{
							$iMaxDecimals = $iDecimals;
						}
					}
				}
			}
			else
			{
				$iMaxDecimals = $this->aData['y_decimals'];
			}

			if($iMax === false)
			{
				return $iMaxDecimals;
			}
			else
			{
				return (($iMaxDecimals > $iMax) ? $iMax : $iMaxDecimals);
			}
		}

		public function getMinValue()
		{
			// Calculate total amount
			$fMinValue = false;

			if($this->aData['y_min'] === false)
			{
				foreach($this->aData['points'] as $k => $aPoint)
				{
					if($fMinValue === false)
					{
						$fMinValue = $aPoint['value'];
					}
					elseif($fMinValue > $aPoint['value'])
					{
						$fMinValue = $aPoint['value'];
					}
				}

				if($fMinValue === false)
				{
					$fMinValue = 0.00;
				}
			}
			else
			{
				$fMinValue = $this->aData['y_min'];
			}

			return $fMinValue;
		}


		// Calculate number of rows
		public function getRowCount()
		{
			$iPixelHeight = ($this->aData['image_height'] - $this->aData['margin_top'] - $this->aData['margin_bottom'] - max($this->getColumnLabelHeight(), $this->getRowLabelWidth()));
			return floor($iPixelHeight / 20) - 1;
		}


		// Calculate number of rows
		public function getRowHeight()
		{
			return 20;
		}


		// Calculate number of rows
		public function getRowLabelWidth()
		{
			return 30;
		}

		/*
			Value of the part
			Color of the part
			Label of the part
		*/
		public function setPoint(float $fValue, string|false $sLabel = false, string|false $sAlternativeLabel = false)
		{
			$this->aData['points'][] = array('label' => $sLabel, 'label_alternative' => $sAlternativeLabel, 'value' => floatval($fValue));
		}

		public function setBorder(int $iSize, $xColor)
		{
			$this->aData['border_color'] = clsGraph::getRGB($xColor);
			$this->aData['border_size'] = intval($iSize);
		}

		public function setDecimals(int|false $iDecimals = false)
		{
			$this->aData['y_decimals'] = $iDecimals;
		}

		public function setLegenda($xLegenda = true)
		{
			$this->aData['legenda'] = ($xLegenda ? (is_numeric($xLegenda) ? $xLegenda : 200) : 0);
		}

		public function setMaxValue(float|false $fMaxValue = false)
		{
			$this->aData['y_max'] = $fMaxValue;
		}

		public function setMinValue(float|false $fMinValue = false)
		{
			$this->aData['y_min'] = $fMinValue;
		}

		public function setScale($xScale = true)
		{
			$this->aData['scale'] = 1;
		}

		public function setType($xType = false)
		{
			if(in_array($xType, array('days', 'months', 'week', 'weeks')))
			{
				$this->aData['type'] = $xType;
			}
			else
			{
				$this->aData['type'] = false;
			}
		}

		/*
			Offset of the first part
		*/
		public function setOffset($xOffset)
		{
			if(is_numeric($xOffset))
			{
				$this->aData['offset'] = intval($xOffset);
			}
			elseif(strcmp($xOffset, 'top') === 0)
			{
				$this->aData['offset'] = 270;
			}
			elseif(strcmp($xOffset, 'right') === 0)
			{
				$this->aData['offset'] = 0;
			}
			elseif(strcmp($xOffset, 'bottom') === 0)
			{
				$this->aData['offset'] = 90;
			}
			elseif(strcmp($xOffset, 'left') === 0)
			{
				$this->aData['offset'] = 180;
			}
			else
			{
				$this->aData['offset'] = 270;
			}
		}

		/*
			$sFilePath:		A filename to output the image
							A filepath to store the image
		*/
		public function save(string $sFilePath, bool $bDestroy = true)
		{
			if(is_null($this->rImage))
			{
				$this->draw();
			}

			clsGraph::saveImage($this->rImage, $sFilePath);

			if($bDestroy)
			{
				imagedestroy($this->rImage);
			}
		}

		private function _useRowZero(float $fMinValue, float $fMaxValue, float $fRange, float $fStep, int $iRowCount)
		{
			if($fMinValue < 0)
			{
				return false;
			}
			elseif($fMinValue < ($fStep * 2))
			{
				return true;
			}

			$iRowsNeeded = ceil($fRange / $fStep);
			$iRowsAvailable = $iRowCount - 1;

			$fMinRowValue = 0;
			$fMaxRowValue = ($iRowsAvailable * $fStep);

			if(($fMinRowValue < $fMinValue) && ($fMaxRowValue > $fMaxValue))
			{
				return true;
			}

			return false;
		}
	}
