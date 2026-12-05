<?php

	require_once(__DIR__ . '/graph.cls.php');


	class clsPieGraph
	{
		protected $aData = [];
		protected $rImage = null;

		/*
			$iWidth:		Width of the image
			$iHeight:		Height of the image
			$xHeight:		Background color: '#HEXHEX' or array('red' => 123, 'green' => 123, 'blue' => 123) or false (transparent)
		*/
		public function __construct(int $iWidth, int $iHeight, $xBackground = false)
		{
			$this->aData['background_color'] = ($xBackground ? clsGraph::getRGBA($xBackground) : false);
			$this->aData['border_color'] = clsGraph::getRGB('#000000');
			$this->aData['border_size'] = 1;
			$this->aData['height'] = intval($iHeight);
			$this->aData['offset'] = 270;
			$this->aData['slices'] = [];
			$this->aData['width'] = intval($iWidth);

			$this->aData['scale'] = 1;
			$this->aData['legenda'] = 0;

			$this->aData['margin_bottom'] = 5;
			$this->aData['margin_left'] = 5;
			$this->aData['margin_right'] = 20;
			$this->aData['margin_top'] = 5;

			$this->aData['decimals'] = false;
		}

		public function draw()
		{
			ini_set('memory_limit', '-1');


			// Create image resource
			$this->rImage = imagecreatetruecolor(($this->aData['width'] + $this->aData['legenda']) * $this->aData['scale'], $this->aData['height'] * $this->aData['scale']);
			imageantialias($this->rImage, true);


			// Create image colors
			$iBackgroundColor = clsGraph::setImageBackground($this->rImage, $this->aData['background_color']);
			$iWhiteColor = clsGraph::setImageColor($this->rImage, clsGraph::getRGB('#FFFFFF'));
			$iBlackColor = clsGraph::setImageColor($this->rImage, clsGraph::getRGB('#000000'));


			// Set image background
			imagefill($this->rImage, 0, 0, $iBackgroundColor);


			// Calculate PIE position
			$iPieTop = ($this->aData['margin_top'] * $this->aData['scale']);
			$iPieLeft = ($this->aData['margin_left'] * $this->aData['scale']);
			$iPieWidth = (($this->aData['height'] - $this->aData['margin_left'] - $this->aData['margin_left']) * $this->aData['scale']);
			$iPieHeight = (($this->aData['height'] - $this->aData['margin_top'] - $this->aData['margin_top']) * $this->aData['scale']);


			// Calculate PIE center
			$iPieCenterX = ($iPieLeft + floor($iPieWidth / 2));
			$iPieCenterY = ($iPieTop + floor($iPieHeight / 2));
			$iPieOffset = $this->aData['offset']; // Pie offset (starting point)
			$iPieBorderColor = $iBlackColor;
			$iPieBorderSize = max($this->aData['scale'] - 1, 1);


			// Calculate total amount
			$fPieTotal = $this->getPieTotal();


			// Draw slices
			$fSlicesTotal = 0;
			$iSliceStart = $iPieOffset;
			$iSliceEnd = $iPieOffset;

			foreach($this->aData['slices'] as $aSlice)
			{
				if($aSlice['value'] > 0)
				{
					$fSlicesTotal += $aSlice['value'];

					if($fSlicesTotal >= $fPieTotal)
					{
						$iSliceEnd = (360 + $iPieOffset);
					}
					else
					{
						$iSliceSize = round((360.00 * $aSlice['value']) / $fPieTotal);
						$iSliceEnd = ($iSliceStart + $iSliceSize);
					}


					// Draw piece
					if(!empty($aSlice['color']))
					{
						$iSliceColor = clsGraph::setImageColor($this->rImage, $aSlice['color']);

						imagesetthickness($this->rImage, 0);
						imagefilledarc($this->rImage, $iPieCenterX, $iPieCenterY, $iPieWidth, $iPieHeight, $iSliceStart, $iSliceEnd, $iSliceColor, IMG_ARC_PIE);
					}


					// Draw piece border
					if($iPieBorderSize > 0)
					{
						imagesetthickness($this->rImage, $iPieBorderSize);
						// imagefilledarc($this->rImage, $iPieCenterX, $iPieCenterY, (($this->aData['scale'] > 1) ? $iPieWidth : $iPieWidth + 1), (($this->aData['scale'] > 1) ? $iPieHeight : $iPieHeight + 1), $iSliceStart, $iSliceEnd, $iPieBorderColor, IMG_ARC_PIE|IMG_ARC_NOFILL|IMG_ARC_EDGED);
						imagefilledarc($this->rImage, $iPieCenterX, $iPieCenterY, $iPieWidth, $iPieHeight, $iSliceStart, $iSliceEnd, $iPieBorderColor, IMG_ARC_PIE|IMG_ARC_NOFILL|IMG_ARC_EDGED);
					}


					$iSliceStart = $iSliceEnd;
				}
			}


			// Redraw pie border for extra smoothness
			if($iPieBorderSize > 0)
			{
				imagesetthickness($this->rImage, $iPieBorderSize);
				imageellipse($this->rImage, $iPieCenterX, $iPieCenterY, $iPieWidth, $iPieHeight, $iPieBorderColor);
			}


			// Resize to proper size (and create antialias)
			if($this->aData['scale'] > 1)
			{
				// Create scaled image
				$rImageScaled = imagecreatetruecolor($this->aData['width'] + $this->aData['legenda'], $this->aData['height']);

				$iBackgroundColor = clsGraph::setImageBackground($rImageScaled, $this->aData['background_color']);
				$iWhiteColor = clsGraph::setImageColor($rImageScaled, clsGraph::getRGB('#FFFFFF'));
				$iBlackColor = clsGraph::setImageColor($rImageScaled, clsGraph::getRGB('#000000'));


				// Set image background
				imagefill($this->rImage, 0, 0, $iBackgroundColor);


				imagecopyresampled($rImageScaled, $this->rImage, 0, 0, 0, 0, $this->aData['width'] + $this->aData['legenda'], $this->aData['height'], ($this->aData['width'] + $this->aData['legenda']) * $this->aData['scale'], $this->aData['height'] * $this->aData['scale']);

				if($this->aData['background_color'] === false) // Background is transparent
				{
					$iTransparentColor = imagecolorat($rImageScaled, 0, 0);
					imagecolortransparent($rImageScaled, $iTransparentColor);
				}

				imagedestroy($this->rImage);
				$this->rImage = $rImageScaled;
			}


			// Draw legenda
			if(!empty($this->aData['legenda']))
			{
				if($this->aData['decimals'] === false)
				{
					$this->setDecimals(false);
				}

				$iLegendaTop = $this->aData['margin_top'];
				$iLegendaLeft = ($this->aData['margin_left'] + $this->aData['width'] + $this->aData['margin_right']);

				$sLegendaIconPosition = 'left'; // LEFT|RIGHT
				$iLegendaIconWidth = 16;
				$iLegendaIconHeight = 16;
				$iLegendaIconBorderSize = 1;
				$iLegendaIconBorderColor = $iBlackColor;
				$iLegendaIconMarginHorizontal = 8;
				$iLegendaIconMarginVertical = 6;

				$iLegendaFontSize = 2;
				$iLegendaFontColor = $iBlackColor;

				$iLegendaX = $iLegendaLeft;
				$iLegendaY = $iLegendaTop;

				foreach($this->aData['slices'] as $aSlice)
				{
					// Draw legenda box
					if(!empty($aSlice['color']))
					{
						$iSliceColor = clsGraph::setImageColor($this->rImage, $aSlice['color']);

						imagesetthickness($this->rImage, 0);
						imagefilledrectangle($this->rImage, $iLegendaX, $iLegendaY, $iLegendaX + $iLegendaIconWidth, $iLegendaY + $iLegendaIconHeight, $iSliceColor);
					}


					// Draw legenda box border
					if($iPieBorderSize > 0)
					{
						imagesetthickness($this->rImage, $iLegendaIconBorderSize);
						imagerectangle($this->rImage, $iLegendaX, $iLegendaY, $iLegendaX + $iLegendaIconWidth, $iLegendaY + $iLegendaIconHeight, $iLegendaIconBorderColor);
					}


					$fValue = $aSlice['value'];

					if($fPieTotal > 0)
					{
						$fPercentage = (100.00 * $fValue / $fPieTotal);
						$iDecimals = $this->getMaxDecimals(3);
					}
					else
					{
						$fPercentage = 0;
						$iDecimals = 0;
					}


					$sLabel = str_replace(array('{value}', '{percentage}'), array(number_format($fValue, $iDecimals, ',', ''), number_format($fPercentage, 2, ',', '')), $aSlice['label']);

					// Draw legenda label
					imagestring($this->rImage, $iLegendaFontSize, $iLegendaX + $iLegendaIconWidth + $iLegendaIconMarginHorizontal, $iLegendaY + floor(($iLegendaIconHeight - clsGraph::getStringHeight($iLegendaFontSize, $sLabel)) / 2), $sLabel, $iLegendaFontColor);

					$iLegendaY += $iLegendaIconHeight + $iLegendaIconMarginVertical;
				}
			}
		}

		public function getLegendaHtml()
		{
			$iDecimals = $this->getMaxDecimals(3);
			$fPieTotal = $this->getPieTotal();

			$sHtml = '<div class="legenda">';

			foreach($this->aData['slices'] as $aSlice)
			{
				$fValue = $aSlice['value'];

				if($fPieTotal > 0)
				{
					$fPercentage = (100.00 * $fValue / $fPieTotal);
				}
				else
				{
					$fPercentage = 0;
				}

				$sLabel = str_replace(array('{value}', '{percentage}'), array(number_format($fValue, $iDecimals, ',', ''), number_format($fPercentage, 2, ',', '')), $aSlice['label']);

				$sHtml .= '<div class="slice">';
				$sHtml .= '<div class="color" style="background-color: ' . clsGraph::getCssColor($aSlice['color']) . ';"></div>';
				$sHtml .= '<div class="label">' . htmlspecialchars($sLabel) . '</div>';
				$sHtml .= '</div>';
			}

			$sHtml .= '</div>';

			return $sHtml;
		}

		public function getMaxDecimals(int|false $iMax = false)
		{
			$iMaxDecimals = 0;

			// Autodetect decimals
			if($this->aData['decimals'] === false)
			{
				foreach($this->aData['slices'] as $aSlice)
				{
					if($aSlice['value'] > 0)
					{
						$iOffset = strpos($aSlice['value'], '.');

						if($iOffset !== false)
						{
							$iDecimals = strlen(substr($aSlice['value'], $iOffset + 1));

							if($iDecimals > $iMaxDecimals)
							{
								$iMaxDecimals = $iDecimals;
							}
						}
					}
				}
			}
			else
			{
				$iMaxDecimals = $this->aData['decimals'];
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

		public function getPieTotal()
		{
			// Calculate total amount
			$fPieTotal = 0.00;

			foreach($this->aData['slices'] as $aSlice)
			{
				if($aSlice['value'] > 0)
				{
					$fPieTotal += $aSlice['value'];
				}
			}

			return $fPieTotal;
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

		/*
			Value of the part
			Color of the part
			Label of the part
		*/
		public function setBorder(int $iSize, $xColor)
		{
			$this->aData['border_color'] = clsGraph::getRGB($xColor);
			$this->aData['border_size'] = intval($iSize);
		}

		public function setDecimals(int|false $iDecimals = false)
		{
			$this->aData['decimals'] = $iDecimals;
		}

		public function setLegenda($xLegenda = true)
		{
			$this->aData['legenda'] = ($xLegenda ? (is_numeric($xLegenda) ? $xLegenda : 200) : 0);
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

		public function setScale($xScale = true)
		{
			$this->aData['scale'] = ($xScale ? (is_numeric($xScale) ? $xScale : 8) : 1);
		}

		/*
			Value of the part
			Color of the part
			Label of the part
		*/
		public function setSlice(float $fValue, $xColor, string|false $sLabel = false)
		{
			$this->aData['slices'][] = array('label' => $sLabel, 'value' => floatval($fValue), 'color' => clsGraph::getRGBA($xColor));
		}
	}
