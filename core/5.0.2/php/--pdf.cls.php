<?php

// Load FPDF Libraries
define('FPDF_FONTPATH', CORE_PATH . '/php/external/fpdf/font');
require_once('php/external/fpdf/fpdf.php');

class clsPdf
{
	protected $sDefaultBackgroundImage = false;
	protected $aDefaultPageMargins = [0,0,0,0];
	protected $sDefaultPageSize = 'A4';
	protected $iTableCount = 0;
	protected $aTableSettings = [];

	protected $oFPDF = null;
	protected $sPageSize = 'A4';
	protected $fLineHeight = 5;
	protected $aDefaultCell = [
		'align' => null,
		'border' => null,
		'border-color' => null,
		'background-color' => null,
		'font-color' => null,
		'font-family' => null,
		'font-size' => null,
		'font-style' => null,
		'height' => null,
		'subtext' => null,
		'subtext-align' => null,
		'subtext-font-color' => null,
		'subtext-font-family' => null,
		'subtext-font-size' => null,
		'subtext-font-style' => null,
		'subtext-height' => null,
		'text' => '',
		'valign' => null,
		'width' => null,
	];

	protected $aTableCell = null;
	protected $aTableHeader = [];
	protected $aHtmlFonts = [];
	protected $aActiveStyling = ['align' => 'left', 'B' => 0, 'href' => '', 'I' => 0, 'U' => 0]; // HTML Processor
	protected $aBlocks = [];

	public function __construct($sDefaultPageSize = 'A4', $sDefaultBackgroundImage = false, $aDefaultPageMargins = [0, 0, 0, 0])
	{
		$this->sDefaultPageSize = $sDefaultPageSize;
		$this->sDefaultBackgroundImage = $sDefaultBackgroundImage;
		$this->aDefaultPageMargins = $aDefaultPageMargins;
	}

	public function addFont($sFamily, $sStyle, $sFileName)
	{
		$this->oFPDF->AddFont($sFamily, $sStyle, $sFileName);
	}

	public function addPage($sPageSize = null, $sPageBackgroundImage = true, $aPageMargins = true)
	{
		// if $sBackgroundImage and $sPageMargins is boolean and true then use default background image and margins
		if(is_true($sPageBackgroundImage))
		{
			$sPageBackgroundImage = $this->sDefaultBackgroundImage;
		}

		if(is_true($aPageMargins))
		{
			$aPageMargins = $this->aDefaultPageMargins;
		}

		$this->sPageSize = ($sPageSize ?: $this->sDefaultPageSize);

		// check if FPDF is initiliazed
		if(empty($this->oFPDF))
		{
			$this->oFPDF = new FPDF('P', 'mm', $this->sPageSize);
			$this->oFPDF->SetAutoPageBreak(false);
			$this->oFPDF->addPage('P', $this->sPageSize);
		}
		else
		{
			$this->oFPDF->addPage('P', $this->sPageSize);
		}

		if($sPageBackgroundImage && is_string($sPageBackgroundImage) && is_file($sPageBackgroundImage))
		{
			$this->setBackgroundImage($sPageBackgroundImage);
		}

		$this->setPageMargins($aPageMargins);
	}

	public function autoPageBreak($bPageBreak, $iMarge)
	{
		$this->oFPDF->SetAutoPageBreak($bPageBreak, $iMarge);
	}

	public function closeTag($sHtmlTag)
	{
		$sHtmlTag = strtoupper($sHtmlTag);

		if(($sHtmlTag == 'B') || ($sHtmlTag == 'I') || ($sHtmlTag == 'U'))
		{
			$this->setStyle($sHtmlTag, false);
		}
		elseif($sHtmlTag == 'A')
		{
			$this->aActiveStyling['href'] = '';
		}
		elseif(in_array($sHtmlTag, ['H1', 'H2', 'H3', 'H4']))
		{
			$this->aActiveStyling['align'] = '';
			$this->oFPDF->Ln(5);
		}
		elseif(in_array($sHtmlTag, ['P']))
		{
			$this->aActiveStyling['align'] = '';
		}
	}

	public function drawLine($aLinePoints, $fLineWidth, $sLineColor)
	{
		$this->oFPDF->SetLineWidth($fLineWidth);

		if(is_string($sLineColor) && $aColor = $this->getRGB($sLineColor))
		{
			$this->oFPDF->SetDrawColor($aColor[0], $aColor[1], $aColor[2]);
		}
		if(is_array($aLinePoints))
		{
			 $this->oFPDF->Line($aLinePoints['first-point-x'], $aLinePoints['first-point-y'], $aLinePoints['second-point-x'], $aLinePoints['second-point-y']);
		}
	}

	public function generate($sFile, $bForceDownload = false)
	{
		if((strpos($sFile, '/') === false) && (strpos($sFile, '\\') === false)) // Output
		{
			$this->output($sFile, $bForceDownload);
		}
		else // Save
		{
			$this->save($sFile);
		}
	}

	public function getFont()
	{
		return [
			'color' => $this->oFPDF->TextColor,
			'family' => $this->oFPDF->FontFamily,
			'style' => $this->oFPDF->FontStyle . ($this->oFPDF->underline ? 'U' : ''),
			'size' => $this->oFPDF->FontSizePt,
		];
	}

	public function getRGB($sColor)
	{
		$aRGB = null;

		// check if color is RGB or Hexcolor then
		if(is_array($sColor) && (sizeof($sColor) == 3)) // RGB
		{
			$aRGB = $sColor;
		}
		elseif($sColor && preg_match('/^[#][0-9A-Fa-f]{6,6}$/', $sColor)) // Hex Color
		{
			$aRGB = [
				hexdec(substr($sColor, 1, 2)),
				hexdec(substr($sColor, 3, 2)),
				hexdec(substr($sColor, 5, 2)),
			];
		}

		return $aRGB;
	}

	public function getX()
	{
		return $this->oFPDF->getX();
	}

	public function getY()
	{
		return $this->oFPDF->getY();
	}

	public function openTag($sHtmlTag,$aProp)
	{
		$sHtmlTag = strtoupper($sHtmlTag);
		$aProp['ALIGN'] = 'left';

		// Opening tag
		if(($sHtmlTag == 'B') || ($sHtmlTag == 'I') || ($sHtmlTag == 'U'))
		{
			$this->setStyle($sHtmlTag, true);
		}
		elseif($sHtmlTag == 'A')
		{
			$this->aActiveStyling['href']=$aProp['HREF'];
		}
		elseif($sHtmlTag == 'BR')
		{
			$this->oFPDF->Ln(0);
		}
		elseif($sHtmlTag == 'HR')
		{
			if(!empty($aProp['WIDTH']))
			{
				$sWidth = $aProp['WIDTH'];
			}
			else
			{
				$sWidth = $this->oFPDF->w - $this->oFPDF->lMargin-$this->oFPDF->rMargin;
			}

			$this->oFPDF->Ln(2);
			$x = $this->GetX();
			$y = $this->GetY();
			$this->oFPDF->SetLineWidth(0.4);
			$this->oFPDF->Line($x,$y,$x+$sWidth,$y);
			$this->oFPDF->SetLineWidth(0.2);
			$this->oFPDF->Ln(2);
		}
		elseif(in_array($sHtmlTag, array('H1', 'H2', 'H3', 'H4', 'P')))
		{
			$this->setHtmlFont($sHtmlTag);
			$this->oFPDF->Ln(0);
		}
	}

	public function output($sFileName, $bForceDownload = false)
	{
		// force a download or send the file inline to the browser
		if($bForceDownload)
		{
			$this->oFPDF->output('D', $sFileName, true);
		}
		else
		{
			$this->oFPDF->output('I', $sFileName, true);
		}

		exit;
	}

	public function putLink($sUrl, $sText) // Put a hyperlink
	{
		$this->SetTextColor(0, 0, 255);
		$this->setStyle('U',true);
		$this->oFPDF->Write(5, $sText, $sUrl);
		$this->setStyle('U', false);
		$this->SetTextColor(0);
	}

	public function save($sFilePath)
	{
		$this->oFPDF->output('F', $sFilePath, true);
	}

	public function setBackgroundColor($sColor)
	{
		// check if colorr is RGB setBackgroundColor
		if($aColor = $this->getRGB($sColor))
		{
			$this->oFPDF->setFillColor($aColor[0], $aColor[1], $aColor[2]);
		}
	}

	public function setBackgroundImage($sFilePath)
	{
		$this->setImage($sFilePath, 0, 0, 210, 297);
	}

	public function setBlock($sName, $sFamily = null, $sStyle = null, $fSize = null, $sColor = null)
	{
		if($sFamily || $sStyle || $fSize || $sColor)
		{
			$this->aBlocks[$sName] = [
				'color' => $sColor,
				'family' => $sFamily,
				'style' => $sStyle,
				'size' => $fSize,
			];
		}

		if(array_key_exists($sName, $this->aBlocks))
		{
			$this->setFont($this->aBlocks[$sName]['family'], $this->aBlocks[$sName]['style'], $this->aBlocks[$sName]['size'], $this->aBlocks[$sName]['color']);
		}
		else
		{
			clsDebug::quit(t('PDF: Unknown block "{0}"', [$sName]), __FILE__, __LINE__);
		}
	}

	public function setDefaultBackground($sDefaultImage, $aDefaultMargins = [0, 0, 0, 0])
	{
		$this->sDefaultBackgroundImage = $sDefaultImage;
		$this->aDefaultPageMargins = $aDefaultMargins;
	}

	public function setDrawColor($sColor)
	{
		// if RGB color then use the color to draw color

		if($aColor = $this->getRGB($sColor))
		{
			$this->oFPDF->setDrawColor($aColor[0], $aColor[1], $aColor[2]);
		}
	}

	public function setFont($sFamily, $sStyle = null, $fSize = null, $sColor = null)
	{
		if(is_string($sFamily))
		{
			$this->setTextFamily($sFamily);
		}

		if(is_string($sStyle) || is_false($sStyle))
		{
			$this->setTextStyle($sStyle);
		}

		if(is_numeric($fSize))
		{
			$this->setTextSize($fSize);
		}

		if(is_array($sColor) || is_string($sColor))
		{
			$this->setTextColor($sColor);
		}
	}

	// Use callback($oPDF, $oFPDF, $aParams))
	public function setFooter($sCallback, $aParams = [])
	{
		if($this->oFPDF)
		{
			$this->oFPDF->sFooterFunction = $sCallback;
			$this->oFPDF->aFooterParams = $aParams;
			$this->oFPDF->oPdf = $this;
		}
		else
		{
			clsDebug::quit('First add a page before adding a footer.', __FILE__, __LINE__);
		}
	}

	// Use callback($oPDF, $oFPDF, $aParams))
	public function setHeader($sCallback, $aParams = [])
	{
		if($this->oFPDF)
		{
			$this->oFPDF->sHeaderFunction = $sCallback;
			$this->oFPDF->aHeaderParams = $aParams;
			$this->oFPDF->oPdf = $this;
		}
		else
		{
			clsDebug::quit('First add a page before adding a header.', __FILE__, __LINE__);
		}
	}

	public function setImage($sFilePath, $iOffsetX, $iOffsetY, $iWidth, $iHeight)
	{
		// check if file exists
		if(is_file($sFilePath))
		{
			$this->oFPDF->Image($sFilePath, $iOffsetX, $iOffsetY, $iWidth, $iHeight);
		}
		elseif(DEBUG_MODE)
		{
			clsDebug::warning('File not found: ' . $sFilePath, __FILE__, __LINE__);
		}
	}

	public function setLineHeight($fLineHeight)
	{
		if(is_numeric($fLineHeight) && ($fLineHeight >= 6) && ($fLineHeight <= 100))
		{
			$this->fLineHeight;
		}
	}

	public function setPageMargins($aMargins)
	{
		$this->oFPDF->setPageMargins($aMargins);
	}

	public function setStyle($sStyleTag, $bEnable = true) // B, I, U
	{
		$aStyleTags = ['B', 'I', 'U'];

		if(in_array($sStyleTag, $aStyleTags))
		{
			$this->aActiveStyling[$sStyleTag] += ($bEnable ? 1 : -1);

			if($this->aActiveStyling[$sStyleTag] < 0)
			{
				$this->aActiveStyling[$sStyleTag] = 0;
			}
		}

		$sActiveStyle = '';

		foreach(['B', 'I', 'U'] as $s)
		{
			if($this->aActiveStyling[$s] > 0)
			{
				$sActiveStyle .= $s;
			}
		}

		$this->SetFont('', $sActiveStyle);
	}

	public function setTable($aRows, $iOffsetX = 0, $iOffsetY = 0, $bMultiCell = false)
	{
		$this->iTableCount++;
		$this->aTableSettings[$this->iTableCount] = [
			'cell' => null,
			'default_cell' => $this->aDefaultCell,
			'header' => null,
		];

		// if $bMulticell is set to true then use MultiCell else use Cell function from FPDF
		if($bMultiCell)
		{
			$this->_setTableMultiCell($aRows, $iOffsetX, $iOffsetY);
		}
		else
		{
			$this->_setTableCell($aRows, $iOffsetX, $iOffsetY);
		}

		$this->iTableCount--;
	}

	private function _setTableCell($aRows, $iOffsetX = null, $iOffsetY = null)
	{
		$aDefaultCell = $this->aTableSettings[$this->iTableCount]['default_cell'];
		$aMargins = $this->oFPDF->getPageMargins();

		// set the margins for table base on getPageMargins()
		if(is_numeric($iOffsetX))
		{
			$this->oFPDF->setX($iOffsetX);
		}
		else
		{
			$this->oFPDF->setX($aMargins[3]);
		}

		if(is_numeric($iOffsetY))
		{
			$this->oFPDF->setY($iOffsetY);
		}

		if(is_array($aRows))
		{
			foreach ($aRows as $aRow)
			{
				$iMaxLineHeight = 0;

				if(is_array($aRow))
				{
					foreach ($aRow as $aCell)
					{
						// set the $iMaxLineHeight and use the default cell properties if nothing is set
						if(is_array($aCell))
						{
							$aCell = array_merge($aDefaultCell, $aCell);
							$iLineHeight =  $aCell['height'] ?: $this->oFPDF->FontSize;
							$this->setFont($aCell['font-family'], $aCell['font-style'], $aCell['font-size']);

							if($iLineHeight > $iMaxLineHeight)
							{
								$iMaxLineHeight = $iLineHeight;
							}

							$aDefaultCell = array_merge($aCell, ['text' => '']);
						}
					}

					foreach ($aRow as $aCell)
					{
						if(is_array($aCell))
						{
							$aCell = array_merge($aDefaultCell, $aCell);

							$this->setTextColor($aCell['font-color']);
							$this->setBackgroundColor($aCell['background-color']);
							$this->setDrawColor($aCell['border-color']);
							$this->setFont($aCell['font-family'], $aCell['font-style'], $aCell['font-size']);

							$this->oFPDF->Cell(
								$aCell['width'] ?: 100,
								$aCell['height'] ?: $iMaxLineHeight,
								$aCell['text'],
								($aCell['border'] ? str_replace(['B', '1'], ['', 'LRT'], strval($aCell['border'])) : 0),
								0,
								$aCell['align'] ?: 'L',
								$aCell['background-color'] ? 1 : 0
							);

							$aDefaultCell = array_merge($aCell, ['text' => '']);
						}
					}
				}


				// go the next line if another row exists
			   if($iMaxLineHeight > 0)
			   {
					$this->oFPDF->Ln($iMaxLineHeight);

					if(is_numeric($iOffsetX))
					{
						$this->oFPDF->setX($iOffsetX);
					}
					else
					{
						$this->oFPDF->setX($aMargins[3]);
					}
			   }
			}
		}
	}

	private function _setTableMultiCell($aRows, $iOffsetX = null, $iOffsetY = null)
	{
		foreach($aRows as $aRow)
		{
			if(is_array($aRow))
			{
				if(!$this->_setTableRow($aRow, $iOffsetX, $iOffsetY))
				{
					$this->addPage();

					if(!is_numeric($iOffsetX))
					{
						$iOffsetX = $this->getX();
					}

					$iOffsetY = $this->getY();

					if(!empty($this->aTableSettings[$this->iTableCount]['header']))
					{
						$this->_setTableRow($this->aTableSettings[$this->iTableCount]['header'], $iOffsetX, $iOffsetY);

						if(!is_numeric($iOffsetX))
						{
							$iOffsetX = $this->getX();
						}

						$iOffsetY = $this->oFPDF->getY();
					}

					$this->_setTableRow($aRow, $iOffsetX, $iOffsetY);
				}

				if(!is_numeric($iOffsetX))
				{
					$iOffsetX = $this->getX();
				}

				$iOffsetY = $this->oFPDF->getY();
			}
		}
	}

	private function _setTableRow($aRow, $iOffsetX, $iOffsetY)
	{
		$iMaxLineCount = 1;
		$iMaxLineHeight = 0;

		$aMargins = $this->oFPDF->getPageMargins();

		// set custom or default margins
		if(is_numeric($iOffsetX))
		{
			$this->oFPDF->setX($iOffsetX);
			$iLeft = $iOffsetX;
		}
		else
		{
			$this->oFPDF->setX($aMargins[3]);
			$iLeft = $aMargins[3];
		}

		if(is_numeric($iOffsetY))
		{
			$this->oFPDF->setY($iOffsetY);
			$iTop = $iOffsetY;
		}
		else
		{
			$iTop = $this->oFPDF->getY();
		}

		if(is_array($aRow))
		{
			$aDefaultCell = $this->aTableSettings[$this->iTableCount]['cell'] ?: $this->aTableSettings[$this->iTableCount]['default_cell'];

			foreach($aRow as $aCell)
			{
				// draw the cells and cell properties
				if(is_array($aCell))
				{
					$aCell = array_merge($aDefaultCell, $aCell);

					//print_r(clsArray::toTable($aCell));
					$this->setFont($aCell['font-family'], $aCell['font-style'], $aCell['font-size']);
					$iTextLineCount = $this->oFPDF->NbLines($aCell['width'] ?: 100, $aCell['text'] ?: '');
					$iTextLineHeight = $aCell['height'] ?: $this->oFPDF->FontSize;
					$iSubtextLineCount = 0;
					$iSubtextLineHeight = 0;

					if(!empty($aCell['subtext']))
					{
						// Calculate the subtext line height and count
						$this->setFont($aCell['subtext-font-family'], $aCell['subtext-font-style'], $aCell['subtext-font-size']);

						$iSubtextLineCount = $this->oFPDF->NbLines($aCell['width'] ?: 100, $aCell['subtext'] ?: '');
						$iSubtextLineHeight = $aCell['subtext-height'] ?: $aCell['height'] ?: $this->oFPDF->FontSize;
						$this->setFont($aCell['font-family'], $aCell['font-style'], $aCell['font-size']);
					}

					$iLineCount = $iTextLineCount + $iSubtextLineCount;
					$iLineHeight = (($iTextLineHeight > $iSubtextLineHeight) ? $iTextLineHeight : $iSubtextLineHeight);

					if($iLineCount > $iMaxLineCount)
					{
						$iMaxLineCount = $iLineCount;
					}

					if($iLineHeight > $iMaxLineHeight)
					{
						$iMaxLineHeight = $iLineHeight;
					}

					$aDefaultCell = array_merge($aCell, ['text' => '', 'subtext' => '']);
				}
			}

			$aDefaultCell = $this->aTableSettings[$this->iTableCount]['cell'] ?: $this->aTableSettings[$this->iTableCount]['default_cell'];

			foreach($aRow as $aCell)
			{
				if(is_array($aCell))
				{
					if(!empty($aCell['header']))
					{
						$this->aTableSettings[$this->iTableCount]['header'] = $aRow;
						unset($aCell['header']);
					}

					$aCell = array_merge($aDefaultCell, $aCell);

					$this->setTextColor($aCell['font-color']);
					$this->setBackgroundColor($aCell['background-color']);
					$this->setDrawColor($aCell['border-color']);
					$this->setFont($aCell['font-family'], $aCell['font-style'], $aCell['font-size']);

					 // Check if row fits on current page; on overflow: create a new page with default background and default marges, and continue on the new page
					$iPageOverflow = $iTop + ($iMaxLineCount * $iMaxLineHeight) + $this->oFPDF->getMarginBottom();

					if($iPageOverflow >= $this->oFPDF->GetPageHeight())
					{
						return false;
					}

					// Draw empty cell
					$this->oFPDF->setXY($iLeft, $iTop);
					$this->oFPDF->MultiCell(
						$aCell['width'] ?: 100,
						$aCell['height'] ?: $iMaxLineHeight,
						str_repeat("\n", $iMaxLineCount),
						$aCell['border'] ?: 0,
						$aCell['align'] ?: 'L',
						$aCell['background-color'] ? 1 : 0
					);

					// check if text should aligned at middle of cell
					$iPaddingTop = 0;
					$iCellMaxHeight = ($iMaxLineCount * $iMaxLineHeight);
					$iCellHeight = $this->oFPDF->NbLines($aCell['width'] ?: 100, $aCell['text'] ?: '') * $iMaxLineHeight;
					$sCellBorder = $aCell['border'];

					if($aCell['valign'] == 'C') // VAlign center
					{
						$iPaddingTop = ($iCellMaxHeight - $iCellHeight) / 2;
						$sCellBorder = str_replace(['T', 'B', '1'], ['', '', 'LR'], $sCellBorder);
					}
					elseif($aCell['valign'] == 'B') // VAlign bottom
					{
						$iPaddingTop = ($iCellMaxHeight - $iCellHeight);
						$sCellBorder = str_replace(['T', '1'], ['', 'BLR'], $sCellBorder);
					}

					$this->oFPDF->setXY($iLeft, $iTop + $iPaddingTop);

					// Draw text cell
					$this->oFPDF->MultiCell(
						$aCell['width'] ?: 100,
						$aCell['height'] ?: $iMaxLineHeight,
						$aCell['text']?: '',
						($sCellBorder ? str_replace(['B', '1'], ['', 'LRT'], strval($sCellBorder)) : 0),
						$aCell['align'] ?: 'L',
						$aCell['background-color'] ? 1 : 0
					);

					if(!empty($aCell['subtext']))
					{
						$iSubtextLineCount = $this->oFPDF->NbLines($aCell['width'] ?: 100, $aCell['subtext'] ?: '');
						$this->setFont($aCell['subtext-font-family'], $aCell['subtext-font-style'], $aCell['subtext-font-size'], $aCell['subtext-font-color']);

						$this->oFPDF->MultiCell(
							$aCell['width'] ?: 100,
							$aCell['subtext-height'] ?: $aCell['height'] ?: ($iSubtextLineCount * $iSubtextLineHeight),
							$aCell['subtext'] ?: '',
							($sCellBorder ? str_replace(['B', '1'], ['', 'LR'], strval($sCellBorder)) : 0),
							$aCell['subtext-align'] ?: $aCell['align'] ?: 'L',
							$aCell['background-color'] ? 1 : 0
						);

						$this->setFont($aCell['font-family'], $aCell['font-style'], $aCell['font-size'], $aCell['font-color']);
					}

					$iLeft += $aCell['width'];
					$this->aTableSettings[$this->iTableCount]['cell'] = $aDefaultCell = array_merge($aCell, ['text' => '', 'subtext' => '']);
				}
			}

			// set XY
			$this->oFPDF->setX($iOffsetX);
			$this->oFPDF->setY($iTop + ($iMaxLineCount * $iMaxLineHeight));
		}

		return true;
	}

	public function setHtmlFont($sHtmlTag)
	{
		if(!empty($this->aHtmlFonts[$sHtmlTag]))
		{
			$this->setFont($this->aHtmlFonts[$sHtmlTag]['family'], $this->aHtmlFonts[$sHtmlTag]['style'], $this->aHtmlFonts[$sHtmlTag]['size'], $this->aHtmlFonts[$sHtmlTag]['color']);
			return true;
		}

		return false;
	}

	public function setHtmlFonts($aHtmlFonts)
	{
		foreach($aHtmlFonts as $aHtmlFont)
		{
			if(!empty($aHtmlFont['tag']))
			{
				$this->aHtmlFonts[strtoupper($aHtmlFont['tag'])] = array_merge(['color' => '', 'family' => '', 'size' => '', 'style' => ''], $aHtmlFont);
			}
		}
	}

	public function setText($sText, $iOffsetX = null, $iOffsetY = null, $iWidth = null)
	{
		// set custom or default text margin
		if(!is_numeric($iOffsetX))
		{
			$iOffsetX = $this->oFPDF->getX();
		}

		if(!is_numeric($iOffsetY))
		{
			$iOffsetY = $this->oFPDF->getY();
		}

		if(!is_numeric($iWidth))
		{
			$aMargins = $this->oFPDF->getPageMargins();
			$iWidth = $this->oFPDF->getPageWidth() - $iOffsetX - $aMargins[1];
		}

		$aText = explode(LF, clsString::fixLF(strval($sText)));

		$aRows = [];

		foreach($aText as $sLine)
		{
			$aRows[] = [[
				'align' => 'L',
				'border' => 0,
				'border-color' => null,
				'background-color' => null,
				'font-color' => null,
				'font-family' => null,
				'font-size' => null,
				'font-style' => null,
				'height' => null,
				'text' => $sLine,
				'width' => $iWidth,
			]];
		}

		$this->setTable($aRows, $iOffsetX, $iOffsetY, true);

		return $this->getY();
	}

	public function setTextColor($sColor = null)
	{
		if($aColor = $this->getRGB($sColor))
		{
			$this->oFPDF->setTextColor($aColor[0], $aColor[1], $aColor[2]);
		}
	}

	public function setTextFamily($sFamily)
	{
		if(in_array($sFamily, ['Arial', 'Courier', 'Helvetica', 'Times', 'Symbol', 'ZapfDingbats', 'SourceSansPro-bold', 'SourceSansPro-regular', 'SourceSansPro-semibold']))
		{
			$this->oFPDF->setFont($sFamily, $this->oFPDF->FontStyle, $this->oFPDF->FontSizePt);
		}
	}

	public function setTextList($aTextList, $iOffsetX = null, $iOffsetY = null, $iWidth = null, $bMultiCell = true)
	{
		// set default or custom margins
		if(!is_numeric($iWidth))
		{
			if(!is_numeric($iOffsetX))
			{
				$iOffsetX = $this->oFPDF->getX();
			}

			$aMargins = $this->oFPDF->getPageMargins();
			$iWidth = $this->oFPDF->getPageWidth() - $iOffsetX - $aMargins[1];
		}

		$aTable = [];

		foreach($aTextList as $aCell)
		{
			if(empty($aCell['width']))
			{
				$aCell['width'] = $iWidth;
			}


			$aTable[] = [$aCell];
		}

		$this->setTable($aTable, $iOffsetX, $iOffsetY, $bMultiCell);
	}

	public function setTextSize($fSize)
	{
		if(is_numeric($fSize) && ($fSize >= 6) && ($fSize <= 100))
		{
			$this->oFPDF->setFont($this->oFPDF->FontFamily, $this->oFPDF->FontStyle, $fSize);
			$this->fLineHeight = ($fSize / 2.8);
		}
	}

	public function setTextStyle($sStyle = '')
	{
		if(!in_array($sStyle, ['B', 'BI', 'BU', 'BIU', 'I', 'IU', 'U']))
		{
			$sStyle = '';
		}

		$this->oFPDF->setFont($this->oFPDF->FontFamily, $sStyle, $this->oFPDF->FontSizePt);
	}

	public function setX($x)
	{
		return $this->oFPDF->setX($x);
	}

	public function setY($y)
	{
		return $this->oFPDF->setY($y);
	}

	public function showCanvas()
	{
		$aMargins = $this->oFPDF->getPageMargins();
		$iHeight = $this->oFPDF->getPageHeight();
		$iWidth = $this->oFPDF->getPageWidth();

		$x = $aMargins[3];
		$y = $aMargins[0];
		$w = $iWidth - $aMargins[3] - $aMargins[1];
		$h = $iHeight - $aMargins[0] - $aMargins[2];

		return $this->oFPDF->rect($x, $y, $w, $h, 'D');
	}

	public function writeHTML($sHtml, $iLineHeight, $y = null)
	{
		// HTML parser
		$sHtml = str_replace("\n",' ',$sHtml);
		$a = preg_split('/<(.*)>/U', $sHtml, -1, PREG_SPLIT_DELIM_CAPTURE);

		if(is_numeric($y))
		{
			$this->setY($y);
		}

		$iMaxY = $this->getY();

		// Set default font
		$this->setHtmlFont('P');

		foreach($a as $i => $e)
		{
			if(($i % 2) == 0)
			{
				// Text
				if($this->aActiveStyling['href'])
				{
					$this->PutLink($this->aActiveStyling['href'], $e);
				}
				elseif($this->aActiveStyling['align'] == 'center')
				{
					$this->oFPDF->Cell(0, $iLineHeight, $e, 0, 1, 'C');
				}
				else
				{
					$this->oFPDF->Write($iLineHeight, $e);
				}

				$iMaxY = max($iMaxY, $this->getY());
			}
			else
			{
				// Tag
				if($e[0] == '/')
				{
					$this->closeTag(strtoupper(substr($e, 1)));
				}
				else
				{
					// Extract properties
					$a2 = explode(' ',$e);
					$sHtmlTag = strtoupper(array_shift($a2));
					$aProp = [];
					foreach($a2 as $v)
					{
						if(preg_match('/([^=]*)=["\']?([^"\']*)/', $v, $a3))
						{
							$aProp[strtoupper($a3[1])] = $a3[2];
						}
					}

					$this->openTag($sHtmlTag,$aProp);
				}
			}
		}

		// Update Y
		$this->setY($iMaxY + $iLineHeight);

		return ($iMaxY + $iLineHeight);
	}
}
