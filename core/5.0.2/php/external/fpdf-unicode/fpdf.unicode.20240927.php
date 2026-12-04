<?php

if(!defined('FPDF_FONTPATH'))
{
	define('FPDF_FONTPATH', __DIR__ . '/fonts');
}

class FPDF
{
	protected $aAnchorLinks = [];              // array of internal links
	protected $aAvailableFonts = [];              // array of used fonts
	protected $aCharacterMaps;              // array of ToUnicode CMaps
	protected $aCurrentFont = [];        // current font info
	protected $aDefaultPageSize = [];
	protected $aDefaultPageSizes = ['a3' => [841.89, 1190.55], 'a4' => [595.28, 841.89], 'a5' => [420.94, 595.28], 'letter' => [612, 792], 'legal' => [612, 1008]]; // standard page sizes in points
	protected $aEncodings = [];          // array of encodings
	protected $aFontFiles = [];          // array of font files
	protected $aMarkup = [];
	protected $aMarkupStack = [];
	protected $aMetaData = [];           // document properties
	protected $aPageInfo = [];           // page-related data
	protected $aPageLinks = [];          // array of links in pages
	protected $aPages = [];              // array containing pages
	protected $aPageSize = [];        // current page size
	protected $aPdfImages = [];             // array of used images
	protected $bAutoPageBreak;      // automatic page breaking
	protected $bCompress = false;           // compression flag
	protected $bFooter = false;           // flag set when processing footer
	protected $bHeader = false;           // flag set when processing header
	protected $bTransparancy = false;          // indicates whether alpha channel is used
	protected $bUnderline = false;          // underlining flag
	protected $fFontSizeInPoints = 10;         // current font size in points
	protected $fFontSizeInUnits = 10;           // current font size in user unit
	protected $fScaleFactor = 1;                  // scale factor (number of points in user unit)
	protected $iDocumentCreated = null;       // document creation date
	protected $iDrawSize = 1;          // stroke size for drawing lines in user unit
	protected $iMarginCell = 50;            // cell margin
	protected $iMarginLeft = 0;            // left margin
	protected $iMarginRight = 0;            // right margin
	protected $iMarginTop = 0;            // top margin
	protected $iObjectIndex = 2;                  // current object number
	protected $iPageBreakMargin = 0;            // page break margin
	protected $iPageBreakTrigger = null;   // threshold used to trigger page breaks
	protected $iPageIndex = 0;               // current page number
	protected $iPageRotation = 0;        // current page rotation
	protected $iPageState = 0;              // current document state
	protected $iPageWidthInPoints, $iPageHeightInPoints;          // dimensions of current page in points
	protected $iPageWidthInUnits, $iPageHeightInUnits;              // dimensions of current page in user unit
	protected $iPreviousCellHeight = 0;              // height of previous printed cell
	protected $iWordSpacing = 0;                 // word spacing
	protected $aObjects;            // array of object offsets
	protected $sBuffer = '';             // buffer holding in-memory PDF
	protected $sDefaultFontFamily = false;     // default orientation, Landscape or Portrait
	protected $sDefaultPageOrientation = 'P';     // default orientation, Landscape or Portrait
	protected $sDrawColor = '0 G';          // commands for drawing color
	protected $sFillColor = '0 g';          // commands for filling color
	protected $sFontFamily = false;         // current font family
	protected $sFontFolder = '';           // path containing fonts
	protected $sFontStyle = '';          // current font style
	protected $sLayoutMode = 'default';         // layout display mode
	protected $sPageOrientation = 'P';     // current orientation
	protected $sPdfVersion = '1.3';         // PDF version number
	protected $sPdfZoomMode = 'default';           // zoom display mode
	protected $sCurrentDrawColor = '0 g';          // commands for text color
	protected $sCurrentTextColor = '0 g';          // commands for text color
	protected $sTextColor = '0 g';          // commands for text color
	protected $x;
	protected $y;              // current position in user unit


	public function __construct($sPageOrientation = 'P', $sPageSize = 'A4', $sPageUnits = 'pt')
	{
		// Detect Font Path
		$this->sFontFolder = (defined('FPDF_FONTPATH') ? FPDF_FONTPATH : dirname(__FILE__) . '/font');

		if(is_dir($this->sFontFolder))
		{
			$this->sFontFolder .= '/';
		}
		else
		{
			$this->setError('Unknown font path: ' . $this->sFontFolder, __FILE__, __LINE__);
		}


		// Scale Factor
		if($sPageUnits == 'cm')
		{
			$this->fScaleFactor = (72 / 2.54);
		}
		elseif($sPageUnits == 'in')
		{
			$this->fScaleFactor = 72;
		}
		elseif($sPageUnits == 'mm')
		{
			$this->fScaleFactor = (72 / 25.4);
		}
		elseif($sPageUnits == 'pt')
		{
			$this->fScaleFactor = 1;
		}
		elseif($sPageUnits == 'px')
		{
			$this->fScaleFactor = 1;
		}
		else
		{
			$this->setError('Incorrect unit: '. $sPageUnits, __FILE__, __LINE__);
		}


		// Page sizes
		$aPageSize = $this->_getPageSize($sPageSize);
		$this->aDefaultPageSize = $aPageSize;
		$this->aPageSize = $aPageSize;



		// Page orientation
		$sPageOrientation = strtoupper($sPageOrientation)[0];

		if($sPageOrientation == 'P')
		{
			$this->sDefaultPageOrientation = $sPageOrientation;
			$this->iPageWidthInUnits = $aPageSize[0];
			$this->iPageHeightInUnits = $aPageSize[1];
		}
		elseif($sPageOrientation == 'L')
		{
			$this->sDefaultPageOrientation = $sPageOrientation;
			$this->iPageWidthInUnits = $aPageSize[1];
			$this->iPageHeightInUnits = $aPageSize[0];
		}
		else
		{
			$this->setError('Unknown orientation: '. $sPageOrientation, __FILE__, __LINE__);
		}

		$this->sPageOrientation = $this->sDefaultPageOrientation;
		$this->iPageWidthInPoints = $this->iPageWidthInUnits * $this->fScaleFactor;
		$this->iPageHeightInPoints = $this->iPageHeightInUnits * $this->fScaleFactor;

		// Set Default Page Margins (1 cm)
		$iMargin = (28.35 / $this->fScaleFactor);
		$this->setMargins($iMargin, $iMargin);

		// Interior cell margin (3 mm)
		$this->iMarginCell = (($iMargin / 10) * 3);

		// Line width (0.2 mm)
		// $this->iDrawSize = (($iMargin / 10) * 2);

		// Automatic page break
		$this->setAutoPageBreak(true, 2 * $iMargin);

		// Enable compression
		// $this->setCompression(true);

		// Set default PDF version number
		$this->sPdfVersion = '1.3';
	}

	public function setMargins($iMarginLeft, $iMarginTop, $iMarginRight = null)
	{
		if($iMarginRight === null)
		{
			$iMarginRight = $iMarginLeft;
		}

		$this->iMarginLeft = $iMarginLeft;
		$this->iMarginTop = $iMarginTop;
		$this->iMarginRight = $iMarginRight;
	}

	// Set left margin
	public function setLeftMargin($iMargin)
	{
		$this->iMarginLeft = $iMargin;

		if(($this->iPageIndex > 0) && ($this->x < $iMargin))
		{
			$this->x = $iMargin;
		}
	}

	// Set top margin
	public function setTopMargin($iMargin)
	{
		$this->iMarginTop = $iMargin;
	}

	// Set right margin
	public function setRightMargin($iMargin)
	{
		$this->iMarginRight = $iMargin;
	}

	// Set auto page break mode and triggering margin
	public function setAutoPageBreak($bAutoPageBreak, $iMargin = 0)
	{
		$this->bAutoPageBreak = $bAutoPageBreak;
		$this->iPageBreakMargin = $iMargin;
		$this->iPageBreakTrigger = $this->iPageHeightInUnits - $iMargin;
	}

	public function setDisplayMode($sZoomMode, $sLayout = 'default')
	{
		// Set display mode in viewer
		if(!is_string($sZoomMode) || in_array($sZoomMode, ['fullpage', 'fullwidth', 'real', 'default']))
		{
			$this->sPdfZoomMode = $sZoomMode;
		}
		else
		{
			$this->setError('Incorrect zoom display mode: '. $sZoomMode, __FILE__, __LINE__);
		}

		if(in_array($sLayout, ['single', 'continuous', 'two', 'default']))
		{
			$this->sLayoutMode = $sLayout;
		}
		else
		{
			$this->setError('Incorrect layout display mode: '. $sLayout, __FILE__, __LINE__);
		}
	}

	public function setCompression($bCompress = true)
	{
		if(function_exists('gzcompress'))
		{
			$this->bCompress = $bCompress;
		}
		else
		{
			$this->bCompress = false;
		}
	}

	public function setTitle($sTitle)
	{
		// Title of document
		$this->aMetaData['Title'] = $sTitle;
	}

	public function setAuthor($sAuthor)
	{
		// Author of document
		$this->aMetaData['Author'] = $sAuthor;
	}

	public function setSubject($sSubject)
	{
		// Subject of document
		$this->aMetaData['Subject'] = $sSubject;
	}

	public function setKeywords($sKeywords)
	{
		// Keywords of document
		$this->aMetaData['Keywords'] = $sKeywords;
	}

	public function setCreator($sCreator)
	{
		// Creator of document
		$this->aMetaData['Creator'] = $sCreator;
	}

	public function closeDocument()
	{
		// Terminate document
		if($this->iPageState == 3)
		{
			return;
		}
		elseif($this->iPageIndex == 0)
		{
			$this->AddPage();
		}

		// Page footer
		$this->bFooter = true;
		$this->loadFooter();
		$this->bFooter = false;

		// Close page
		$this->_closePage();

		// Close document
		$this->_closeDocument();
	}

	public function addMarkup($sTag, $sFontStyle = null, $iFontSize = null, $sTextColor = null)
	{
		$sTag = strtolower($sTag);
		$this->aMarkup[$sTag] = ['color' => $sTextColor, 'size' => $iFontSize, 'style' => $sFontStyle];
	}

	protected function _doMarkup($sString)
	{
		$iResult = 0;

		if(preg_match('/^([<][a-zA-Z0-9]+[>])/', $sString)) // Markup start (example: '<markup>')
		{
			$sTag = strtolower(substr($sString, 1, strpos($sString, '>')));
			$iResult = strlen($sTag) + 2;

			$this->aMarkupStack[] = ['tag' => $sTag, 'pdfstyle' => $this->getPdfStyle()];
		}
		elseif(preg_match('/^([<][\\/][a-zA-Z0-9]+[>])/', $sString)) // Markup end (example: '</markup>')
		{
			$sTag = strtolower(substr($sString, 2, strpos($sString, '>')));
			$iResult = strlen($sTag) + 3;

			$iMatch = null;

			foreach($this->aMarkupStack as $i => $a)
			{
				if($a['tag'] == $sTag)
				{
					$iMatch = $i;
				}
			}

			if(!is_null($iMatch))
			{
				$this->setPdfStyle($this->aMarkupStack[$i]['pdfstyle']);

				while(!empty($this->aMarkupStack[$i]))
				{
					array_pop($this->aMarkupStack);
				}
			}
		}

		return $iResult;
	}

	protected function getPdfStyle()
	{
		return [
			'drawcolor' => $this->sDrawColor,
			'drawsize' => $this->iDrawSize,
			'fillcolor' => $this->sFillColor,
			'fontfamily' => $this->sFontFamily,
			'fontsize' => $this->fFontSizeInPoints,
			'fontstyle' => $this->sFontStyle,
			'textcolor' => $this->sTextColor,
			'underline' => $this->bUnderline,
		];
	}

	protected function setPdfStyle($aPdfStyle, $bNewPage = false)
	{
		$this->sDrawColor = $aPdfStyle['drawcolor'];
		$this->iDrawSize = $aPdfStyle['drawsize'];
		$this->sFillColor = $aPdfStyle['fillcolor'];
		$this->sFontFamily = $aPdfStyle['fontfamily'];
		$this->fFontSizeInPoints = $aPdfStyle['fontsize'];
		$this->fFontSizeInUnits = ($aPdfStyle['fontsize'] / $this->fScaleFactor);
		$this->sFontStyle = $aPdfStyle['fontstyle'];
		$this->sTextColor = $aPdfStyle['textcolor'];
		$this->bUnderline = $aPdfStyle['underline'];
	}



	public function addPage($sPageOrientation = null, $sPageSize = null, $iRotation=0)
	{
		// Start a new page
		if($this->iPageState == 3)
		{
			$this->setError('The document is closed', __FILE__, __LINE__);
		}

		$aPdfStyle = $this->getPdfStyle();

		$sFontFamily = $this->sFontFamily;
		$sFontStyle = $this->sFontStyle . ($this->bUnderline ? 'U' : '');
		$iFontSize = $this->fFontSizeInPoints;

		// Cache values before loading header/footer
		$iDrawSize = $this->iDrawSize;
		$sDrawColor = $this->sDrawColor;
		$sFillColor = $this->sFillColor;
		$sTextColor = $this->sTextColor;
		$sCurrentDrawColor = $this->sCurrentDrawColor;
		$sCurrentTextColor = $this->sCurrentTextColor;

		if($this->iPageIndex > 0)
		{
			// Page footer
			$this->bFooter = true;
			$this->loadFooter();
			$this->bFooter = false;

			// Close page
			$this->_closePage();
		}

		// Start new page
		$this->_beginpage($sPageOrientation, $sPageSize, $iRotation);

		// Set line cap style to square
		$this->_out('2 J');


		// Set line width
		$this->iDrawSize = $iDrawSize;
		$this->_out(sprintf('%.2F w', $iDrawSize * $this->fScaleFactor));

		// Set font
		if($sFontFamily)
		{
			$this->setFont($sFontFamily, $sFontStyle, $iFontSize);
		}

		// Set colors
		$this->sDrawColor = $sDrawColor;
		if($sDrawColor != '0 G')
		{
			$this->_out($sDrawColor);
		}

		$this->sFillColor = $sFillColor;
		if($sFillColor != '0 G')
		{
			$this->_out($sFillColor);
		}

		$this->sTextColor = $sTextColor;
		$this->sCurrentDrawColor = $sCurrentDrawColor;
		$this->sCurrentTextColor = $sCurrentTextColor;

		// Page header
		$this->bHeader = true;
		$this->loadHeader();
		$this->bHeader = false;

		// Restore line width
		if($this->iDrawSize != $iDrawSize)
		{
			$this->iDrawSize = $iDrawSize;
			$this->_out(sprintf('%.2F w', $iDrawSize * $this->fScaleFactor));
		}

		// Restore font
		if($sFontFamily)
		{
			$this->setFont($sFontFamily, $sFontStyle, $iFontSize);
		}

		// Restore colors
		if($this->sDrawColor != $sDrawColor)
		{
			$this->sDrawColor = $sDrawColor;
			$this->_out($sDrawColor);
		}

		if($this->sFillColor != $sFillColor)
		{
			$this->sFillColor = $sFillColor;
			$this->_out($sFillColor);
		}

		$this->sTextColor = $sTextColor;
		$this->sCurrentDrawColor = $sCurrentDrawColor;
		$this->sCurrentTextColor = $sCurrentTextColor;
	}

	public function loadHeader()
	{
		// To be implemented in your own inherited class
	}

	public function loadFooter()
	{
		// To be implemented in your own inherited class
	}

	// Get current page number
	public function getPageIndex()
	{
		return $this->iPageIndex;
	}

	// Set color for all stroking operations
	public function setDrawColor($xColor)
	{
		$this->sDrawColor = $this->_formatColor($xColor, 'D');

		if($this->iPageIndex > 0)
		{
			$this->_out($this->sDrawColor);
		}
	}

	protected function _setDrawColor($sColor = null)
	{
		if(is_null($sColor))
		{
			$sColor = $this->sDrawColor;
		}

		if($sColor != $this->sCurrentDrawColor)
		{
			$this->sCurrentDrawColor = $sColor;
			$this->_out($sColor);
		}
	}

	// Set color for all filling operations
	public function setFillColor($xColor)
	{
		$this->sFillColor = $this->_formatColor($xColor, 'F');
	}

	protected function _setFillColor($sColor = null)
	{
		if(is_null($sColor))
		{
			$sColor = $this->sFillColor;
		}

		if($sColor != $this->sCurrentTextColor)
		{
			$this->sCurrentTextColor = $sColor;
			$this->_out($sColor);
		}
	}

	// Set color for text
	public function setTextColor($xColor)
	{
		$this->sTextColor = $this->_formatColor($xColor, 'T');
	}

	protected function _setTextColor($sColor = null)
	{
		if(is_null($sColor))
		{
			$sColor = $this->sTextColor;
		}

		if($sColor != $this->sCurrentTextColor)
		{
			$this->sCurrentTextColor = $sColor;
			$this->_out($sColor);
		}
	}

	function getStringWidth($sString)
	{
		// Get width of a string in the current font
		$sString = strval($sString);
		$aCharWidths = $this->aCurrentFont['cw'];
		$iStringWidth = 0;

		if($aCodePoints = $this->toCodePoints($sString))
		{
			foreach($aCodePoints as $iCodePoint)
			{
				if(isset($aCharWidths[2 * $iCodePoint]))
				{
					$iStringWidth += (ord($aCharWidths[2 * $iCodePoint]) << 8) + ord($aCharWidths[2 * $iCodePoint + 1]);
				}
				elseif(($iCodePoint > 0) && ($iCodePoint < 128) && isset($aCharWidths[chr($iCodePoint)]))
				{
					$iStringWidth += $aCharWidths[chr($iCodePoint)];
				}
				elseif(isset($this->aCurrentFont['desc']['MissingWidth']))
				{
					$iStringWidth += $this->aCurrentFont['desc']['MissingWidth'];
				}
				elseif(isset($this->aCurrentFont['MissingWidth']))
				{
					$iStringWidth += $this->aCurrentFont['MissingWidth'];
				}
				else
				{
					$iStringWidth += 500;
				}
			}
		}

		return $iStringWidth * $this->fFontSizeInUnits / 1000;
	}

	// Set line width
	public function setDrawSize($iSize)
	{
		$this->iDrawSize = $iSize;

		if($this->iPageIndex > 0)
		{
			$this->_out(sprintf('%.2F w', $iSize * $this->fScaleFactor));
		}
	}

	// Draw a line
	public function drawLine($x1, $y1, $x2, $y2)
	{
		$this->_setDrawColor();

		$s = sprintf('%.2F %.2F m %.2F %.2F l S', $x1 * $this->fScaleFactor, ($this->iPageHeightInUnits - $y1) * $this->fScaleFactor, $x2 * $this->fScaleFactor, ($this->iPageHeightInUnits - $y2) * $this->fScaleFactor);
		$this->_out($s);
	}

	// Draw a rect
	public function drawRect($x, $y, $w, $h, $sStyle = '')
	{
		$sBorderColor = $this->sDrawColor;

		// Draw a rectangle
		if($sStyle == 'B') // Border
		{
			$sDrawStyle = 'S';
		}
		elseif($sStyle == 'F') // Border + Filled (BorderColor = FillColor)
		{
			// $sPdfStyle = 'F';
			$sDrawStyle = 'B';

			$sBorderColor = strtoupper($this->sFillColor);
		}
		else // Border & Filled (BorderColor = DrawColor)
		{
			$sDrawStyle = 'B';
		}

		$this->_setDrawColor($sBorderColor);
		$this->_setFillColor();

		$s = sprintf('%.2F %.2F %.2F %.2F re %s', $x * $this->fScaleFactor, ($this->iPageHeightInUnits - $y) * $this->fScaleFactor, $w * $this->fScaleFactor, -$h * $this->fScaleFactor, $sDrawStyle);
		$this->_out($s);
	}

	public function addFont($sFontFamily, $bDefault = false)
	{
		foreach(['', 'B', 'I', 'BI'] as $sFontStyle)
		{
			$sFontFile = str_replace(' ', '', $sFontFamily) . '.' . $sFontStyle . '.ttf';
			$sFontCode = trim(preg_replace('/[^a-z]+/', '-', strtolower($sFontFamily)), '-') . '.' . $sFontStyle;

			if(!empty($this->aFonts[$sFontCode]))
			{
				return;
			}

			$sFilePath = $this->sFontFolder . $sFontFile;

			$sName = '';
			$sType = 'TTF';
			$iOriginalSize = 0;

			if(!is_file($sFilePath))
			{
				$this->setError('Font file is missing: ' . $sFontFile, __FILE__, __LINE__);
			}

			$aFileStats = stat($sFilePath);

			if(is_file($sFilePath . '.mtx.php'))
			{
				include($sFilePath . '.mtx.php');
			}

			if($iOriginalSize != $aFileStats['size'])
			{
				require_once($this->sFontFolder . 'ttfonts.php');

				$oFont = new TTFontFile();
				$oFont->getMetrics($sFilePath);

				$sCharWidths = $oFont->charWidths;
				$sName = preg_replace('/[ ()]/', '', $oFont->fullName);

				$aDescription = [
					'Ascent' => round($oFont->ascent),
					'Descent' => round($oFont->descent),
					'CapHeight' => round($oFont->capHeight),
					'Flags' => $oFont->flags,
					'FontBBox' => '[' . round($oFont->bbox[0]) . " " . round($oFont->bbox[1]) . " " . round($oFont->bbox[2]) . " " . round($oFont->bbox[3]) . ']',
					'ItalicAngle' => $oFont->italicAngle,
					'StemV' => round($oFont->stemV),
					'MissingWidth' => round($oFont->defaultWidth),
				];

				$up = round($oFont->underlinePosition);
				$ut = round($oFont->underlineThickness);
				$iOriginalSize = $aFileStats['size'] + 0;

				// Generate metrics .php file
				$sFileData = '<' . '?php' . "\n";
				$sFileData .= "\$sName = '$sName';\n";
				$sFileData .= "\$sType = '$sType';\n";
				$sFileData .= "\$aDescription = " . var_export($aDescription, true) . ";\n";
				$sFileData .= "\$up = $up;\n";
				$sFileData .= "\$ut = $ut;\n";
				$sFileData .= "\$sFilePath = '$sFilePath';\n";
				$sFileData .= "\$iOriginalSize = $iOriginalSize;\n";
				$sFileData .= "\$sFontCode = '$sFontCode';\n";

				if(is_writable(dirname($this->sFontFolder)))
				{
					$oHandle = fopen($sFilePath . '.mtx.php', 'w');
					fwrite($oHandle, $sFileData, strlen($sFileData));
					fclose($oHandle);

					$oHandle = fopen($sFilePath . '.cw.dat', 'wb');
					fwrite($oHandle, $sCharWidths, strlen($sCharWidths));
					fclose($oHandle);

					@unlink($sFilePath . '.cw127.php');
				}
			}
			else
			{
				$sCharWidths = @file_get_contents($sFilePath . '.cw.dat');
			}

			$i = count($this->aAvailableFonts) + 1;
			$aSubset = range(0, 57);

			$this->aAvailableFonts[$sFontCode] = ['i' => $i, 'type' => $sType, 'name' => $sName, 'desc' => $aDescription, 'up' => $up, 'ut' => $ut, 'cw' => $sCharWidths, 'ttffile' => $sFilePath, 'fontcode' => $sFontCode, 'subset' => $aSubset];
			$this->aFontFiles[$sFontCode] = ['length1' => $iOriginalSize, 'type' => $sType, 'ttffile' => $sFilePath];

			unset($sCharWidths);

			if($bDefault)
			{
				$this->sDefaultFontFamily = $sFontFamily;
				$bDefault = false;
			}
			elseif(empty($this->sDefaultFontFamily))
			{
				$this->sDefaultFontFamily = $sFontFamily;
			}

			if(empty($this->sFontFamily))
			{
				$this->setFont($sFontFamily);
			}
		}
	}

	public function setFont($sFontFamily = null, $sFontStyle = null, $iFontSize = null)
	{
		if($sFontFamily === null)
		{
			$sFontFamily = $this->sFontFamily;
		}
		elseif($sFontFamily === true)
		{
			$sFontFamily = $this->sDefaultFontFamily;
		}

		if($sFontStyle === null)
		{
			$sFontStyle = $this->sFontStyle;
		}

		$sFontStyle = strtoupper($sFontStyle);

		if(strpos($sFontStyle, 'U') !== false)
		{
			$this->bUnderline = true;
			$sFontStyle = str_replace('U', '', $sFontStyle);
		}
		else
		{
			$this->bUnderline = false;
		}

		if($sFontStyle == 'IB')
		{
			$sFontStyle = 'BI';
		}

		if(($iFontSize === null) || ($iFontSize < 1))
		{
			$iFontSize = $this->fFontSizeInPoints;
		}

		// Test if font is already selected
		if(($this->sFontFamily == $sFontFamily) && ($this->sFontStyle == $sFontStyle) && ($this->fFontSizeInPoints == $iFontSize))
		{
			return;
		}

		// Test if font is already loaded
		$sFontCode = trim(preg_replace('/[^a-z]+/', '-', strtolower($sFontFamily)), '-') . '.' . $sFontStyle;

		if(empty($this->aAvailableFonts[$sFontCode]))
		{
			$this->setError('Undefined font: '. $sFontFamily, __FILE__, __LINE__);
		}

		$this->sFontFamily = $sFontFamily;
		$this->sFontStyle = $sFontStyle;
		$this->fFontSizeInPoints = $iFontSize;
		$this->fFontSizeInUnits = ($iFontSize / $this->fScaleFactor);
		$this->aCurrentFont = &$this->aAvailableFonts[$sFontCode];

		if($this->iPageIndex > 0)
		{
			$this->_out(sprintf('BT /F%d %.2F Tf ET', $this->aCurrentFont['i'], $this->fFontSizeInPoints));
		}
	}

	// Set font size
	public function setFontSize($iFontSize, $sFontStyle = null)
	{
		$this->setFont(null, $sFontStyle, $iFontSize);
	}

	// Set font style
	public function setFontStyle($sFontStyle, $iFontSize = null)
	{
		$this->setFont(null, $sFontStyle, $iFontSize);
	}

	// Create an anchor (ID is returned)
	public function setAnchor($y = null, $iPageIndex = null)
	{
		if($y === null)
		{
			$y = $this->y;
		}
		elseif($y < 0)
		{
			$y = $this->y + $y;
		}

		if($iPageIndex === null)
		{
			$iPageIndex = $this->iPageIndex;
		}

		$n = count($this->aAnchorLinks) + 1;
		$this->aAnchorLinks[$n] = [$iPageIndex, $y];
		return $n;
	}

	// Put a link on the page
	public function drawLink($x, $y, $w, $h, $iAnchorId)
	{
		$this->aPageLinks[$this->iPageIndex][] = [$x * $this->fScaleFactor, $this->iPageHeightInPoints - ($y * $this->fScaleFactor), $w * $this->fScaleFactor, $h * $this->fScaleFactor, $iAnchorId];
	}

	// Output a string
	public function drawText($x, $y, $sString)
	{
		$sString = strval($sString);

		if(empty($this->aCurrentFont))
		{
			$this->setError('No font has been set.', __FILE__, __LINE__);
		}

		$t = '(' . $this->_escape($this->toUtf16($sString)) . ')';

		foreach($this->toCodePoints($sString) as $iCodePoint)
		{
			$this->aCurrentFont['subset'][$iCodePoint] = $iCodePoint;
		}

		$s = sprintf('BT %.2F %.2F Td %s Tj ET', $x * $this->fScaleFactor, (($this->iPageHeightInUnits - $y) * $this->fScaleFactor) - $this->fFontSizeInUnits, $t);

		if($this->bUnderline && $sString != '')
		{
			$s .= ' ' . $this->_doUnderline($x, $y, $sString);
		}

		if($this->sCurrentTextColor != $this->sTextColor)
		{
			$s = 'q ' . $this->sTextColor . ' ' . $s . ' Q';
		}

		$this->_out($s);
	}

	public function getAutoPageBreak()
	{
		// Accept automatic page break or not
		return $this->bAutoPageBreak;
	}

	// Output a cell (Doesn't create new lines)
	// $iRepositionMethod:
	// 0: $x = $x + $w
	// 1: $x = $iMarginLeft
	//    $y = $y + $h
	// 2: $y = $y + $h
	public function drawSingleCell($w, $h = 0, $sString = '', $sBorder = false, $iRepositionMethod = 0, $sTextAlign = '', $bFillCell = false, $iAnchorId = null)
	{
		$sString = strval($sString);
		$fScaleFactor = $this->fScaleFactor;

		// Detect automatic page break
		if((($this->y + $h) > $this->iPageBreakTrigger) && !$this->bHeader && !$this->bFooter && $this->getAutoPageBreak())
		{
			$x = $this->x;
			$iWordSpacing = $this->iWordSpacing;

			if($iWordSpacing > 0)
			{
				$this->iWordSpacing = 0;
				$this->_out('0 Tw');
			}

			$this->addPage($this->sPageOrientation, $this->aPageSize, $this->iPageRotation);
			$this->x = $x;

			if($iWordSpacing > 0)
			{
				$this->iWordSpacing = $iWordSpacing;
				$this->_out(sprintf('%.3F Tw',$iWordSpacing*$fScaleFactor));
			}
		}

		// Get auto width
		if($w == 0)
		{
			$w = $this->iPageWidthInUnits - $this->iMarginRight - $this->x;
		}

		$s = '';

		if($bFillCell || ($sBorder === true))
		{
			$sDrawStyle = 'S';

			if($bFillCell)
			{
				$this->_setFillColor();
				$sDrawMode = ($sBorder === true) ? 'B' : 'F';
			}

			if($sBorder === true)
			{
				$this->_setDrawColor();
			}

			$s .= sprintf('%.2F %.2F %.2F %.2F re %s ', $this->x * $fScaleFactor, ($this->iPageHeightInUnits-$this->y) * $fScaleFactor, $w * $fScaleFactor, -$h * $fScaleFactor, $sDrawMode);
		}

		if($sBorder && is_string($sBorder)) // TRBL
		{
			$this->_setDrawColor();

			$x = $this->x;
			$y = $this->y;

			if(strpos($sBorder, 'L') !== false)
			{
				$s .= sprintf('%.2F %.2F m %.2F %.2F l S ', $x * $fScaleFactor, ($this->iPageHeightInUnits - $y) * $fScaleFactor, $x * $fScaleFactor, ($this->iPageHeightInUnits - ($y + $h)) * $fScaleFactor);
			}

			if(strpos($sBorder, 'T') !== false)
			{
				$s .= sprintf('%.2F %.2F m %.2F %.2F l S ', $x * $fScaleFactor, ($this->iPageHeightInUnits - $y) * $fScaleFactor, ($x + $w) * $fScaleFactor, ($this->iPageHeightInUnits - $y) * $fScaleFactor);
			}

			if(strpos($sBorder, 'R') !== false)
			{
				$s .= sprintf('%.2F %.2F m %.2F %.2F l S ', ($x + $w) * $fScaleFactor, ($this->iPageHeightInUnits - $y) * $fScaleFactor, ($x + $w) * $fScaleFactor, ($this->iPageHeightInUnits - ($y + $h)) * $fScaleFactor);
			}

			if(strpos($sBorder, 'B') !== false)
			{
				$s .= sprintf('%.2F %.2F m %.2F %.2F l S ', $x * $fScaleFactor, ($this->iPageHeightInUnits - ($y + $h)) * $fScaleFactor, ($x + $w) * $fScaleFactor, ($this->iPageHeightInUnits - ($y + $h)) * $fScaleFactor);
			}
		}

		if($sString !== '')
		{
			if(!isset($this->aCurrentFont))
			{
				$this->setError('No font has been set', __FILE__, __LINE__);
			}

			if($sTextAlign == 'R')
			{
				$dx = $w - $this->iMarginCell - $this->getStringWidth($sString);
			}
			elseif($sTextAlign == 'C')
			{
				$dx = ($w - $this->getStringWidth($sString)) / 2;
			}
			else
			{
				$dx = $this->iMarginCell;
			}

			if($this->sTextColor != $this->sDrawColor)
			{
				$s .= 'q ' . $this->sTextColor . ' ';
			}
			else
			{
				$this->_setTextColor();
			}

			// If multibyte, Tw has no effect - do word spacing using an adjustment before each space
			if($this->iWordSpacing)
			{
				foreach($this->toCodePoints($sString) as $iCodePoint)
				{
					$this->aCurrentFont['subset'][$iCodePoint] = $iCodePoint;
				}

				$sSpaceChar = $this->_escape($this->toUtf16(' '));

				$s .= sprintf('BT 0 Tw %.2F %.2F Td [', ($this->x + $dx) * $fScaleFactor, ($this->iPageHeightInUnits - ($this->y + 0.5 * $h + 0.3 * $this->fFontSizeInUnits)) * $fScaleFactor);
				$aWords = explode(' ', $sString);
				$iWordCount = count($aWords);

				for($i = 0; $i < $iWordCount; $i++)
				{
					$sWord = '(' . $this->_escape($this->toUtf16($aWords[$i])) . ')';
					$s .= sprintf('%s ', $sWord);

					if(($i+1)<$iWordCount)
					{
						$iWordSpace = -($this->iWordSpacing * $this->fScaleFactor) * 1000 / $this->fFontSizeInPoints;
						$s .= sprintf('%d(%s) ', $iWordSpace, $sSpaceChar);
					}
				}

				$s .= '] TJ';
				$s .= ' ET';
			}
			else
			{
				$sWord = '(' . $this->_escape($this->toUtf16($sString)) . ')';

				foreach($this->toCodePoints($sString) as $iCodePoint)
				{
					$this->aCurrentFont['subset'][$iCodePoint] = $iCodePoint;
				}

				$s .= sprintf('BT %.2F %.2F Td %s Tj ET', ($this->x + $dx) * $fScaleFactor, ($this->iPageHeightInUnits - ($this->y + 0.5 * $h + 0.3 * $this->fFontSizeInUnits)) * $fScaleFactor, $sWord);
			}

			if($this->bUnderline)
			{
				$s .= ' '.$this->_doUnderline($this->x + $dx, $this->y + 0.5 * $h + 0.3 * $this->fFontSizeInUnits, $sString);
			}

			if($this->sTextColor != $this->sDrawColor)
			{
				$s .= ' Q';
			}

			if($iAnchorId !== null)
			{
				$this->drawLink($this->x + $dx, $this->y + 0.5 * $h - 0.5 * $this->fFontSizeInUnits, $this->getStringWidth($sString), $this->fFontSizeInUnits, $iAnchorId);
			}
		}

		if($s)
		{
			$this->_out($s);
		}

		$this->iPreviousCellHeight = $h;

		if($iRepositionMethod > 0)
		{
			// Go to next line
			$this->y += $h;

			if($iRepositionMethod == 1)
			{
				$this->x = $this->iMarginLeft;
			}
		}
		else
		{
			$this->x += $w;
		}
	}

	// Output text with automatic or explicit line breaks
	public function drawMultiCell($w, $h, $sString, $sBorder = false, $sTextAlign = 'J', $bFillCell = false)
	{
		if(!isset($this->aCurrentFont))
		{
			$this->setError('No font has been set', __FILE__, __LINE__);
		}

		$aCharWidths = $this->aCurrentFont['cw'];

		// Get auto width
		if($w == 0)
		{
			$w = $this->iPageWidthInUnits - $this->iMarginRight - $this->x;
		}

		$iMaxLineWidth = $w - (2 * $this->iMarginCell);
		$sString = str_replace("\r", '', strval($sString));

		$iStringLength = mb_strlen($sString, 'utf-8');

		// Correction for new lines
		while(($iStringLength > 0) && mb_substr($sString, $iStringLength - 1, 1, 'utf-8') == "\n")
		{
			$iStringLength--;
		};


		$sBorderCurrentRow = '';
		$sBorderDefaultRow = '';

		if($sBorder)
		{
			if($sBorder === true)
			{
				$sBorder = 'TRBL';
			}

			if(strpos($sBorder, 'R') !== false)
			{
				$sBorderDefaultRow .= 'R';
			}

			if(strpos($sBorder, 'L') !== false)
			{
				$sBorderDefaultRow .= 'L';
			}

			$sBorderCurrentRow = ((strpos($sBorder, 'T') !== false) ? 'T' : '') . $sBorderDefaultRow;
		}

		$iBreakPoint = -1;
		$iStringIndex = 0;
		$iStringStart = 0;
		$iLineWidth = 0;
		$iSpaceCount = 0;
		$iLineCount = 1;
		$iMarginTop = $this->iMarginCell;

		if($h > $this->fFontSizeInPoints)
		{
			$iMarginTop += ($this->fFontSizeInPoints - $h);
		}

		$this->drawSingleCell($w, $iMarginTop, '', $sBorderCurrentRow, 2, false, $bFillCell);
		$sBorderCurrentRow = $sBorderDefaultRow;

		while($iStringIndex < $iStringLength)
		{
			// Get next character
			$sChar = mb_substr($sString, $iStringIndex, 1, 'utf-8');

			if($sChar == "\n") // Explicit line break
			{
				if($this->iWordSpacing > 0)
				{
					$this->iWordSpacing = 0;
					$this->_out('0 Tw');
				}

				$this->drawSingleCell($w, $h, mb_substr($sString, $iStringStart, $iStringIndex - $iStringStart, 'utf-8'), $sBorderCurrentRow, 2, $sTextAlign, $bFillCell);

				$iStringIndex++;
				$iBreakPoint = -1;
				$iStringStart = $iStringIndex;
				$iLineWidth = 0;
				$iSpaceCount = 0;
				$iLineCount++;

				continue;
			}

			if($sChar == ' ')
			{
				$iBreakPoint = $iStringIndex;
				$ls = $iLineWidth;
				$iSpaceCount++;
			}

			$iLineWidth += $this->getStringWidth($sChar);

			// Automatic line break
			if($iLineWidth > $iMaxLineWidth)
			{
				if($iBreakPoint == -1)
				{
					if($iStringIndex == $iStringStart)
					{
						$iStringIndex++;
					}

					if($this->iWordSpacing>0)
					{
						$this->iWordSpacing = 0;
						$this->_out('0 Tw');
					}

					$this->drawSingleCell($w, $h, mb_substr($sString, $iStringStart, $iStringIndex - $iStringStart, 'utf-8'), $sBorderCurrentRow, 2, $sTextAlign, $bFillCell);
				}
				else
				{
					if($sTextAlign == 'J')
					{
						$this->iWordSpacing = ($iSpaceCount > 1) ? ($iMaxLineWidth - $ls) / ($iSpaceCount - 1) : 0;
						$this->_out(sprintf('%.3F Tw', $this->iWordSpacing * $this->fScaleFactor));
					}

					$this->drawSingleCell($w, $h, mb_substr($sString, $iStringStart, $iBreakPoint - $iStringStart, 'utf-8'), $sBorderCurrentRow, 2, $sTextAlign, $bFillCell);
					$iStringIndex = $iBreakPoint + 1;
				}

				$iBreakPoint = -1;
				$iStringStart = $iStringIndex;
				$iLineWidth = 0;
				$iSpaceCount = 0;
				$iLineCount++;
			}
			else
			{
				$iStringIndex++;
			}
		}

		// Last chunk
		if($this->iWordSpacing > 0)
		{
			$this->iWordSpacing = 0;
			$this->_out('0 Tw');
		}

		if($s = mb_substr($sString, $iStringStart, $iStringIndex - $iStringStart, 'utf-8'))
		{
			$this->drawSingleCell($w, $h, $s, $sBorderCurrentRow, 2, $sTextAlign, $bFillCell);
		}

		if($sBorder && (strpos($sBorder, 'B') !== false))
		{
			$sBorderCurrentRow .= 'B';
		}

		$this->drawSingleCell($w, $iMarginTop, '', $sBorderCurrentRow, 2, false, $bFillCell);
		$this->x = $this->iMarginLeft;
	}

	function write($h, $sString, $iAnchorId = null)
	{
		// Output text in flowing mode
		if(!isset($this->aCurrentFont))
		{
			$this->setError('No font has been set', __FILE__, __LINE__);
		}

		$this->_setTextColor();

		$aCharWidths = $this->aCurrentFont['cw'];

		$iLineWidth = ($this->iPageWidthInUnits - $this->iMarginRight - $this->x);
		$iMaxLineWidth = ($iLineWidth - 2 * $this->iMarginCell);
		$sString = str_replace("\r", '', strval($sString));

		$iStringLength = mb_strlen($sString, 'utf-8');

		if(($iStringLength == 1) && ($sString == ' '))
		{
			$this->x += $this->getStringWidth($sString);
			return;
		}

		$iBreakPoint = -1;
		$iStringIndex = 0;
		$iStringStart = 0;
		$iLineWidth = 0;
		$iLineCount = 1;

		while($iStringIndex < $iStringLength)
		{
			// Get next character
			$sChar = mb_substr($sString, $iStringIndex, 1, 'utf-8');

			if($sChar == "\n")
			{
				// Explicit line break
				$this->drawSingleCell($iLineWidth, $h, mb_substr($sString, $iStringStart, $iStringIndex - $iStringStart, 'utf-8'), 0, 2, '', false, $iAnchorId);

				$iStringIndex++;
				$iBreakPoint = -1;
				$iStringStart = $iStringIndex;
				$iLineWidth = 0;

				if($iLineCount == 1)
				{
					$this->x = $this->iMarginLeft;
					$iLineWidth = $this->iPageWidthInUnits - $this->iMarginRight - $this->x;
					$iMaxLineWidth = ($iLineWidth - (2 * $this->iMarginCell));
				}

				$iLineCount++;
				continue;
			}

			if($sChar == ' ')
			{
				$iBreakPoint = $iStringIndex;
			}

			$iLineWidth += $this->getStringWidth($sChar);

			if($iLineWidth > $iMaxLineWidth)
			{
				// Automatic line break
				if($iBreakPoint == -1)
				{
					if($this->x > $this->iMarginLeft)
					{
						// Move to next line
						$this->x = $this->iMarginLeft;
						$this->y += $h;

						$iLineWidth = $this->iPageWidthInUnits - $this->iMarginRight - $this->x;
						$iMaxLineWidth = ($iLineWidth - (2 * $this->iMarginCell));
						$iStringIndex++;
						$iLineCount++;
						continue;
					}

					if($iStringIndex == $iStringStart)
					{
						$iStringIndex++;
					}

					$this->drawSingleCell($iLineWidth, $h, mb_substr($sString, $iStringStart, $iStringIndex - $iStringStart, 'utf-8'), 0, 2, '', false, $iAnchorId);
				}
				else
				{
					$this->drawSingleCell($iLineWidth, $h, mb_substr($sString, $iStringStart, $iBreakPoint - $iStringStart, 'utf-8'), 0, 2, '', false, $iAnchorId);
					$iStringIndex = $iBreakPoint+1;
				}

				$iBreakPoint = -1;
				$iStringStart = $iStringIndex;
				$iLineWidth = 0;

				if($iLineCount == 1)
				{
					$this->x = $this->iMarginLeft;
					$iLineWidth = $this->iPageWidthInUnits - $this->iMarginRight - $this->x;
					$iMaxLineWidth = ($iLineWidth - (2 * $this->iMarginCell));
				}

				$iLineCount++;
			}
			else
			{
				$iStringIndex++;
			}
		}

		// Last chunk
		if($iStringIndex != $iStringStart)
		{
			$this->drawSingleCell($iLineWidth, $h, mb_substr($sString, $iStringStart, $iStringIndex - $iStringStart, 'utf-8'), 0, 0, '', false, $iAnchorId);
		}
	}

	// Go to next line
	public function next($h = null)
	{
		$this->x = $this->iMarginLeft;

		if($h === null)
		{
			$this->y += $this->iPreviousCellHeight;
		}
		else
		{
			$this->y += $h;
		}
	}

	function Image($file, $x=null, $y=null, $w=0, $h=0, $type='', $iAnchorId=null)
	{
		// Put an image on the page
		if($file == '')
			$this->setError('Image file name is empty', __FILE__, __LINE__);
		if(!isset($this->aPdfImages[$file]))
		{
			// First use of this image, get info
			if($type == '')
			{
				$pos = strrpos($file,'.');
				if(!$pos)
					$this->setError('Image file has no extension and no type was specified: '.$file, __FILE__, __LINE__);
				$type = substr($file,$pos+1);
			}
			$type = strtolower($type);
			if($type == 'jpeg')
				$type = 'jpg';
			$mtd = '_parse'.$type;
			if(!method_exists($this,$mtd))
				$this->setError('Unsupported image type: '.$type, __FILE__, __LINE__);
			$info = $this->$mtd($file);
			$info['i'] = count($this->aPdfImages)+1;
			$this->aPdfImages[$file] = $info;
		}
		else
			$info = $this->aPdfImages[$file];

		// Automatic width and height calculation if needed
		if($w == 0 && $h == 0)
		{
			// Put image at 96 dpi
			$w = -96;
			$h = -96;
		}
		if($w<0)
			$w = -$info['w']*72/$w/$this->fScaleFactor;
		if($h<0)
			$h = -$info['h']*72/$h/$this->fScaleFactor;
		if($w == 0)
			$w = $h*$info['w']/$info['h'];
		if($h == 0)
			$h = $w*$info['h']/$info['w'];

		// Flowing mode
		if($y === null)
		{
			if($this->y+$h>$this->iPageBreakTrigger && !$this->bHeader && !$this->bFooter && $this->getAutoPageBreak())
			{
				// Automatic page break
				$x2 = $this->x;
				$this->AddPage($this->sPageOrientation,$this->aPageSize,$this->iPageRotation);
				$this->x = $x2;
			}
			$y = $this->y;
			$this->y += $h;
		}

		if($x === null)
		{
			$x = $this->x;
		}

		$this->_out(sprintf('q %.2F 0 0 %.2F %.2F %.2F cm /I%d Do Q',$w*$this->fScaleFactor,$h*$this->fScaleFactor,$x*$this->fScaleFactor,($this->iPageHeightInUnits-($y+$h))*$this->fScaleFactor,$info['i']));

		if($iAnchorId !== null)
		{
			$this->drawLink($x,$y,$w,$h,$iAnchorId);
		}
	}

	// Get current page width
	public function getPageWidth()
	{
		return $this->iPageWidthInUnits;
	}

	// Get current page height
	public function getPageHeight()
	{
		return $this->iPageHeightInUnits;
	}

	// Get x position
	public function getX()
	{
		return $this->x;
	}

	// Set x position
	public function setX($x)
	{
		if($x >= 0)
		{
			$this->x = $x;
		}
		else
		{
			$this->x = $this->iPageWidthInUnits + $x;
		}
	}

	// Get y position
	public function getY()
	{
		return $this->y;
	}

	// Set y position and optionally reset x
	public function setY($y, $bResetX = true)
	{
		if($y >= 0)
		{
			$this->y = $y;
		}
		else
		{
			$this->y = $this->iPageHeightInUnits + $y;
		}

		if($bResetX)
		{
			$this->x = $this->iMarginLeft;
		}
	}

	// Set x and y positions
	public function setXY($x, $y)
	{
		$this->setX($x);
		$this->setY($y, false);
	}




	function output($dest='', $name='', $isUTF8=false)
	{
		// Output PDF to some destination
		$this->closeDocument();
		if(strlen($name) == 1 && strlen($dest)!=1)
		{
			// Fix parameter order
			$tmp = $dest;
			$dest = $name;
			$name = $tmp;
		}
		if($dest == '')
			$dest = 'I';
		if($name == '')
			$name = 'doc.pdf';
		switch(strtoupper($dest))
		{
			case 'I':
				// Send to standard output
				$this->_checkoutput();
				if(PHP_SAPI!='cli')
				{
					// We send to a browser
					header('Content-Type: application/pdf');
					header('Content-Disposition: inline; filename=' . $name);
					header('Cache-Control: private, max-age=0, must-revalidate');
					header('Pragma: public');
				}
				echo $this->sBuffer;
				break;
			case 'D':
				// Download file
				$this->_checkoutput();
				header('Content-Type: application/pdf');
				header('Content-Disposition: attachment; filename=' . $name);
				header('Cache-Control: private, max-age=0, must-revalidate');
				header('Pragma: public');
				echo $this->sBuffer;
				break;
			case 'F':
				// Save to local file
				if(!file_put_contents($name,$this->sBuffer))
					$this->setError('Unable to create output file: '.$name, __FILE__, __LINE__);
				break;
			case 'S':
				// Return as a string
				return $this->sBuffer;
			default:
				$this->setError('Incorrect output destination: '.$dest, __FILE__, __LINE__);
		}
		return '';
	}











	protected function _checkoutput()
	{
		if(PHP_SAPI != 'cli')
		{
			if(headers_sent($file, $line))
			{
				$this->setError("Some data has already been output, can't send PDF file (output started at $file:$line)", __FILE__, __LINE__);
			}
		}

		if(ob_get_length())
		{
			// The output buffer is not empty
			if(preg_match('/^(\xEF\xBB\xBF)?\s*$/', ob_get_contents()))
			{
				// It contains only a UTF-8 BOM and/or whitespace, let's clean it
				ob_clean();
			}
			else
			{
				$this->setError('Some data has already been output, can\'t send PDF file', __FILE__, __LINE__);
			}
		}
	}

	protected function _getPageSize($sPageSize = 'a4')
	{
		if(is_array($sPageSize) && !empty($sPageSize[0]) && !empty($sPageSize[1]) && is_numeric($sPageSize[0]) && is_numeric($sPageSize[1]) && ($sPageSize[0] > 0) && ($sPageSize[1] > 0)) // [w, h]
		{
			if($sPageSize[0] > $sPageSize[1]) // Force portrait mode
			{
				return [$sPageSize[1], $sPageSize[0]];
			}

			return [$sPageSize[0], $sPageSize[1]];
		}
		elseif(is_string($sPageSize))
		{
			$sPageSize = strtolower($sPageSize);

			if(!empty($this->aDefaultPageSizes[$sPageSize]))
			{
				return $this->aDefaultPageSizes[$sPageSize];
			}
		}

		$this->setError('Unknown page size: '. strval($sPageSize), __FILE__, __LINE__);
	}

	protected function _beginpage($sPageOrientation, $sPageSize, $iRotation)
	{
		$this->iPageIndex++;
		$this->aPages[$this->iPageIndex] = '';
		$this->aPageLinks[$this->iPageIndex] = [];
		$this->iPageState = 2;
		$this->x = $this->iMarginLeft;
		$this->y = $this->iMarginTop;
		$this->sFontFamily = '';

		if(!$sPageOrientation)
		{
			$sPageOrientation = $this->sDefaultPageOrientation;
		}
		else
		{
			$sPageOrientation = strtoupper($sPageOrientation[0]);
		}

		if(!$sPageSize)
		{
			$aPageSize = $this->aDefaultPageSize;
		}
		else
		{
			$aPageSize = $this->_getPageSize($sPageSize);
		}

		if(($sPageOrientation != $this->sPageOrientation) || ($aPageSize[0] != $this->aPageSize[0]) || ($aPageSize[1] != $this->aPageSize[1]))
		{
			// New size or orientation
			if($sPageOrientation == 'P')
			{
				$this->iPageWidthInUnits = $aPageSize[0];
				$this->iPageHeightInUnits = $aPageSize[1];
			}
			else
			{
				$this->iPageWidthInUnits = $aPageSize[1];
				$this->iPageHeightInUnits = $aPageSize[0];
			}

			$this->iPageWidthInPoints = $this->iPageWidthInUnits * $this->fScaleFactor;
			$this->iPageHeightInPoints = $this->iPageHeightInUnits * $this->fScaleFactor;
			$this->iPageBreakTrigger = $this->iPageHeightInUnits - $this->iPageBreakMargin;
			$this->sPageOrientation = $sPageOrientation;
			$this->aPageSize = $aPageSize;
		}

		if(($sPageOrientation != $this->sDefaultPageOrientation) || ($aPageSize[0] != $this->aDefaultPageSize[0]) || ($aPageSize[1] != $this->aDefaultPageSize[1]))
		{
			$this->aPageInfo[$this->iPageIndex]['size'] = array($this->iPageWidthInPoints, $this->iPageHeightInPoints);
		}

		if($iRotation != 0)
		{
			if(($iRotation % 90) !== 0)
			{
				$this->setError('Incorrect rotation value: '. $iRotation, __FILE__, __LINE__);
			}

			$this->aPageInfo[$this->iPageIndex]['rotation'] = $iRotation;
		}

		$this->iPageRotation = $iRotation;
	}

	protected function _loadfont($font)
	{
		// Load a font definition file from the font directory
		if(strpos($font,'/')!==false || strpos($font,"\\")!==false)
			$this->setError('Incorrect font definition file name: '.$font, __FILE__, __LINE__);
		include($this->sFontFolder.$font);
		if(!isset($name))
			$this->setError('Could not include font definition file', __FILE__, __LINE__);
		if(isset($enc))
			$enc = strtolower($enc);
		if(!isset($subsetted))
			$subsetted = false;
		return get_defined_vars();
	}

	protected function _escape($s)
	{
		return str_replace(array('\\', '(',')', "\r"), array('\\\\', '\\(', '\\)', '\\r'), $s);
	}

	protected function _textstring($s)
	{
		// Format a text string
		if(!$this->_isAscii($s))
		{
			$s = $this->toUtf16($s, true);
		}

		return '(' . $this->_escape($s) . ')';
	}

	protected function _doUnderline($x, $y, $sString)
	{
		// Underline text
		$up = $this->aCurrentFont['up'];
		$ut = $this->aCurrentFont['ut'];
		$w = $this->getStringWidth($sString) + $this->iWordSpacing * substr_count($sString, ' ');

		return sprintf('%.2F %.2F %.2F %.2F re f', $x * $this->fScaleFactor, ($this->iPageHeightInUnits - ($y - $up / 1000 * $this->fFontSizeInUnits)) * $this->fScaleFactor, $w * $this->fScaleFactor, -$ut / 1000 * $this->fFontSizeInPoints);
	}

	protected function _parsejpg($file)
	{
		// Extract info from a JPEG file
		$a = getimagesize($file);
		if(!$a)
			$this->setError('Missing or incorrect image file: '.$file, __FILE__, __LINE__);
		if($a[2]!=2)
			$this->setError('Not a JPEG file: '.$file, __FILE__, __LINE__);
		if(!isset($a['channels']) || $a['channels'] == 3)
			$colspace = 'DeviceRGB';
		elseif($a['channels'] == 4)
			$colspace = 'DeviceCMYK';
		else
			$colspace = 'DeviceGray';
		$bpc = isset($a['bits']) ? $a['bits'] : 8;
		$data = file_get_contents($file);
		return array('w'=>$a[0], 'h'=>$a[1], 'cs'=>$colspace, 'bpc'=>$bpc, 'f'=>'DCTDecode', 'data'=>$data);
	}

	protected function _parsepng($file)
	{
		// Extract info from a PNG file
		$f = fopen($file,'rb');
		if(!$f)
			$this->setError('Can\'t open image file: '.$file, __FILE__, __LINE__);
		$info = $this->_parsepngstream($f,$file);
		fclose($f);
		return $info;
	}

	protected function _parsepngstream($f, $file)
	{
		// Check signature
		if($this->_readstream($f,8)!=chr(137).'PNG'.chr(13).chr(10).chr(26).chr(10))
			$this->setError('Not a PNG file: '.$file, __FILE__, __LINE__);

		// Read header chunk
		$this->_readstream($f,4);
		if($this->_readstream($f,4)!='IHDR')
			$this->setError('Incorrect PNG file: '.$file, __FILE__, __LINE__);
		$w = $this->_readint($f);
		$h = $this->_readint($f);
		$bpc = ord($this->_readstream($f,1));
		if($bpc>8)
			$this->setError('16-bit depth not supported: '.$file, __FILE__, __LINE__);
		$ct = ord($this->_readstream($f,1));
		if($ct == 0 || $ct == 4)
			$colspace = 'DeviceGray';
		elseif($ct == 2 || $ct == 6)
			$colspace = 'DeviceRGB';
		elseif($ct == 3)
			$colspace = 'Indexed';
		else
			$this->setError('Unknown color type: '.$file, __FILE__, __LINE__);
		if(ord($this->_readstream($f,1))!=0)
			$this->setError('Unknown compression method: '.$file, __FILE__, __LINE__);
		if(ord($this->_readstream($f,1))!=0)
			$this->setError('Unknown filter method: '.$file, __FILE__, __LINE__);
		if(ord($this->_readstream($f,1))!=0)
			$this->setError('Interlacing not supported: '.$file, __FILE__, __LINE__);
		$this->_readstream($f,4);
		$dp = '/Predictor 15 /Colors '.($colspace == 'DeviceRGB' ? 3 : 1).' /BitsPerComponent '.$bpc.' /Columns '.$w;

		// Scan chunks looking for palette, transparency and image data
		$pal = '';
		$trns = '';
		$data = '';
		do
		{
			$n = $this->_readint($f);
			$type = $this->_readstream($f,4);
			if($type == 'PLTE')
			{
				// Read palette
				$pal = $this->_readstream($f,$n);
				$this->_readstream($f,4);
			}
			elseif($type == 'tRNS')
			{
				// Read transparency info
				$t = $this->_readstream($f,$n);
				if($ct == 0)
					$trns = array(ord(substr($t,1,1)));
				elseif($ct == 2)
					$trns = array(ord(substr($t,1,1)), ord(substr($t,3,1)), ord(substr($t,5,1)));
				else
				{
					$pos = strpos($t,chr(0));
					if($pos!==false)
						$trns = array($pos);
				}
				$this->_readstream($f,4);
			}
			elseif($type == 'IDAT')
			{
				// Read image data block
				$data .= $this->_readstream($f,$n);
				$this->_readstream($f,4);
			}
			elseif($type == 'IEND')
				break;
			else
				$this->_readstream($f,$n+4);
		}
		while($n);

		if($colspace == 'Indexed' && empty($pal))
			$this->setError('Missing palette in '.$file, __FILE__, __LINE__);
		$info = array('w'=>$w, 'h'=>$h, 'cs'=>$colspace, 'bpc'=>$bpc, 'f'=>'FlateDecode', 'dp'=>$dp, 'pal'=>$pal, 'trns'=>$trns);
		if($ct>=4)
		{
			// Extract alpha channel
			if(!function_exists('gzuncompress'))
				$this->setError('Zlib not available, can\'t handle alpha channel: '.$file, __FILE__, __LINE__);
			$data = gzuncompress($data);
			$color = '';
			$alpha = '';
			if($ct == 4)
			{
				// Gray image
				$len = 2*$w;
				for($i=0;$i<$h;$i++)
				{
					$pos = (1+$len)*$i;
					$color .= $data[$pos];
					$alpha .= $data[$pos];
					$line = substr($data,$pos+1,$len);
					$color .= preg_replace('/(.)./s','$1',$line);
					$alpha .= preg_replace('/.(.)/s','$1',$line);
				}
			}
			else
			{
				// RGB image
				$len = 4*$w;
				for($i=0;$i<$h;$i++)
				{
					$pos = (1+$len)*$i;
					$color .= $data[$pos];
					$alpha .= $data[$pos];
					$line = substr($data,$pos+1,$len);
					$color .= preg_replace('/(.{3})./s','$1',$line);
					$alpha .= preg_replace('/.{3}(.)/s','$1',$line);
				}
			}
			unset($data);
			$data = gzcompress($color);
			$info['smask'] = gzcompress($alpha);
			$this->bTransparancy = true;
			if($this->sPdfVersion<'1.4')
				$this->sPdfVersion = '1.4';
		}
		$info['data'] = $data;
		return $info;
	}

	protected function _readstream($f, $n)
	{
		// Read n bytes from stream
		$res = '';
		while($n>0 && !feof($f))
		{
			$s = fread($f,$n);
			if($s ===false)
				$this->setError('Error while reading stream', __FILE__, __LINE__);
			$n -= strlen($s);
			$res .= $s;
		}
		if($n>0)
			$this->setError('Unexpected end of stream', __FILE__, __LINE__);
		return $res;
	}

	protected function _readint($f)
	{
		// Read a 4-byte integer from stream
		$a = unpack('Ni', $this->_readstream($f, 4));
		return $a['i'];
	}

	protected function _parsegif($file)
	{
		// Extract info from a GIF file (via PNG conversion)
		if(!function_exists('imagepng'))
		{
			$this->setError('GD extension is required for GIF support', __FILE__, __LINE__);
		}

		if(!function_exists('imagecreatefromgif'))
		{
			$this->setError('GD has no GIF read support', __FILE__, __LINE__);
		}

		$im = imagecreatefromgif($file);

		if(!$im)
		{
			$this->setError('Missing or incorrect image file: '.$file, __FILE__, __LINE__);
		}

		imageinterlace($im,0);
		ob_start();
		imagepng($im);
		$data = ob_get_clean();
		imagedestroy($im);

		$f = fopen('php://temp','rb+');
		if(!$f)
		{
			$this->setError('Unable to create memory stream', __FILE__, __LINE__);
		}

		fwrite($f,$data);
		rewind($f);
		$info = $this->_parsepngstream($f,$file);
		fclose($f);
		return $info;
	}

	protected function _getOffset()
	{
		return strlen($this->sBuffer);
	}

	protected function _newobj($n = null)
	{
		// Begin a new object
		if($n === null)
		{
			$n = ++$this->iObjectIndex;
		}

		$this->aObjects[$n] = $this->_getOffset();
		$this->_put($n . ' 0 obj');
	}

	protected function _putstream($data)
	{
		$this->_put('stream');
		$this->_put($data);
		$this->_put('endstream');
	}

	protected function _putstreamobject($data)
	{
		if($this->bCompress)
		{
			$entries = '/Filter /FlateDecode ';
			$data = gzcompress($data);
		}
		else
			$entries = '';
		$entries .= '/Length '.strlen($data);
		$this->_newobj();
		$this->_put('<<'.$entries.'>>');
		$this->_putstream($data);
		$this->_put('endobj');
	}

	protected function _putlinks($n)
	{
		foreach($this->aPageLinks[$n] as $pl)
		{
			$this->_newobj();
			$rect = sprintf('%.2F %.2F %.2F %.2F',$pl[0],$pl[1],$pl[0]+$pl[2],$pl[1]-$pl[3]);
			$s = '<</Type /Annot /Subtype /Link /Rect ['.$rect.'] /Border [0 0 0] ';
			if(is_string($pl[4]))
				$s .= '/A <</S /URI /URI '.$this->_textstring($pl[4]).'>>>>';
			else
			{
				$l = $this->aAnchorLinks[$pl[4]];
				if(isset($this->aPageInfo[$l[0]]['size']))
					$h = $this->aPageInfo[$l[0]]['size'][1];
				else
					$h = ($this->sDefaultPageOrientation == 'P') ? $this->aDefaultPageSize[1]*$this->fScaleFactor : $this->aDefaultPageSize[0]*$this->fScaleFactor;
				$s .= sprintf('/Dest [%d 0 R /XYZ 0 %.2F null]>>',$this->aPageInfo[$l[0]]['n'],$h-$l[1]*$this->fScaleFactor);
			}
			$this->_put($s);
			$this->_put('endobj');
		}
	}

	protected function _putpage($iPageIndex)
	{
		$this->_newobj();

		$this->_put('<</Type /Page');
		$this->_put('/Parent 1 0 R');

		if(isset($this->aPageInfo[$iPageIndex]['size']))
		{
			$this->_put(sprintf('/MediaBox [0 0 %.2F %.2F]',$this->aPageInfo[$iPageIndex]['size'][0],$this->aPageInfo[$iPageIndex]['size'][1]));
		}

		if(isset($this->aPageInfo[$iPageIndex]['rotation']))
		{
			$this->_put('/Rotate '.$this->aPageInfo[$iPageIndex]['rotation']);
		}

		$this->_put('/Resources 2 0 R');

		if(!empty($this->aPageLinks[$iPageIndex]))
		{
			$s = '/Annots [';

			foreach($this->aPageLinks[$iPageIndex] as $pl)
			{
				$s .= $pl[5].' 0 R ';
			}

			$s .= ']';
			$this->_put($s);
		}

		if($this->bTransparancy)
		{
			$this->_put('/Group <</Type /Group /S /Transparency /CS /DeviceRGB>>');
		}

		$this->_put('/Contents '.($this->iObjectIndex+1).' 0 R>>');
		$this->_put('endobj');


		// Search/Replace page numbers
		$this->aPages[$iPageIndex] = str_replace([$this->toUtf16('{pdf.page}'), $this->toUtf16('{pdf.pages}')], [$this->toUtf16($iPageIndex), sizeof($this->aPages)], $this->aPages[$iPageIndex]);

		$this->_putstreamobject($this->aPages[$iPageIndex]);

		// Link annotations
		$this->_putlinks($iPageIndex);
	}

	protected function _putpages()
	{
		$nb = $this->iPageIndex;
		$n = $this->iObjectIndex;
		for($i=1;$i<=$nb;$i++)
		{
			$this->aPageInfo[$i]['n'] = ++$n;
			$n++;
			foreach($this->aPageLinks[$i] as &$pl)
				$pl[5] = ++$n;
			unset($pl);
		}
		for($i=1;$i<=$nb;$i++)
			$this->_putpage($i);
		// Pages root
		$this->_newobj(1);
		$this->_put('<</Type /Pages');
		$kids = '/Kids [';
		for($i=1;$i<=$nb;$i++)
			$kids .= $this->aPageInfo[$i]['n'].' 0 R ';
		$kids .= ']';
		$this->_put($kids);
		$this->_put('/Count '.$nb);
		if($this->sDefaultPageOrientation == 'P')
		{
			$w = $this->aDefaultPageSize[0];
			$h = $this->aDefaultPageSize[1];
		}
		else
		{
			$w = $this->aDefaultPageSize[1];
			$h = $this->aDefaultPageSize[0];
		}
		$this->_put(sprintf('/MediaBox [0 0 %.2F %.2F]',$w*$this->fScaleFactor,$h*$this->fScaleFactor));
		$this->_put('>>');
		$this->_put('endobj');
	}

	protected function _putfonts()
	{
		foreach($this->aFontFiles as $file=>$info)
		{
			if (!isset($info['type']) || $info['type']!='TTF') {
				// Font file embedding
				$this->_newobj();
				$this->aFontFiles[$file]['n'] = $this->iObjectIndex;
				$font = file_get_contents($this->sFontFolder.$file,true);
				if(!$font)
					$this->setError('Font file not found: '.$file, __FILE__, __LINE__);
				$bCompressed = (substr($file,-2) == '.z');
				if(!$bCompressed && isset($info['length2']))
					$font = substr($font,6,$info['length1']).substr($font,6+$info['length1']+6,$info['length2']);
				$this->_put('<</Length '.strlen($font));
				if($bCompressed)
					$this->_put('/Filter /FlateDecode');
				$this->_put('/Length1 '.$info['length1']);
				if(isset($info['length2']))
					$this->_put('/Length2 '.$info['length2'].' /Length3 0');
				$this->_put('>>');
				$this->_putstream($font);
				$this->_put('endobj');
			}
		}
		foreach($this->aAvailableFonts as $k=>$font)
		{
			// Encoding
			if(isset($font['diff']))
			{
				if(!isset($this->aEncodings[$font['enc']]))
				{
					$this->_newobj();
					$this->_put('<</Type /Encoding /BaseEncoding /WinAnsiEncoding /Differences ['.$font['diff'].']>>');
					$this->_put('endobj');
					$this->aEncodings[$font['enc']] = $this->iObjectIndex;
				}
			}
			// ToUnicode CMap
			if(isset($font['uv']))
			{
				if(isset($font['enc']))
					$cmapkey = $font['enc'];
				else
					$cmapkey = $font['name'];
				if(!isset($this->aCharacterMaps[$cmapkey]))
				{
					$cmap = $this->_tounicodecmap($font['uv']);
					$this->_putstreamobject($cmap);
					$this->aCharacterMaps[$cmapkey] = $this->iObjectIndex;
				}
			}
			// Font object
			$type = $font['type'];
			$name = $font['name'];
			if($type == 'Core')
			{
				// Core font
				$this->aAvailableFonts[$k]['n'] = $this->iObjectIndex+1;
				$this->_newobj();
				$this->_put('<</Type /Font');
				$this->_put('/BaseFont /'.$name);
				$this->_put('/Subtype /Type1');
				if($name!='Symbol' && $name!='ZapfDingbats')
					$this->_put('/Encoding /WinAnsiEncoding');
				if(isset($font['uv']))
					$this->_put('/ToUnicode '.$this->aCharacterMaps[$cmapkey].' 0 R');
				$this->_put('>>');
				$this->_put('endobj');
			}
			elseif($type == 'Type1' || $type == 'TrueType')
			{
				// Additional Type1 or TrueType/OpenType font
				if(isset($font['subsetted']) && $font['subsetted'])
					$name = 'AAAAAA+'.$name;
				$this->aAvailableFonts[$k]['n'] = $this->iObjectIndex+1;
				$this->_newobj();
				$this->_put('<</Type /Font');
				$this->_put('/BaseFont /'.$name);
				$this->_put('/Subtype /'.$type);
				$this->_put('/FirstChar 32 /LastChar 255');
				$this->_put('/Widths '.($this->iObjectIndex+1).' 0 R');
				$this->_put('/FontDescriptor '.($this->iObjectIndex+2).' 0 R');

				if($font['enc'])
				{
					if(isset($font['diff']))
						$this->_put('/Encoding '.$this->aEncodings[$font['enc']].' 0 R');
					else
						$this->_put('/Encoding /WinAnsiEncoding');
				}

				if(isset($font['uv']))
					$this->_put('/ToUnicode '.$this->aCharacterMaps[$cmapkey].' 0 R');
				$this->_put('>>');
				$this->_put('endobj');
				// Widths
				$this->_newobj();
				$aCharWidths = $font['cw'];
				$s = '[';
				for($i=32;$i<=255;$i++)
					$s .= $aCharWidths[chr($i)].' ';
				$this->_put($s.']');
				$this->_put('endobj');
				// Descriptor
				$this->_newobj();
				$s = '<</Type /FontDescriptor /FontName /'.$name;
				foreach($font['desc'] as $k=>$v)
					$s .= ' /'.$k.' '.$v;

				if(!empty($font['file']))
					$s .= ' /FontFile'.($type == 'Type1' ? '' : '2').' '.$this->aFontFiles[$font['file']]['n'].' 0 R';
				$this->_put($s.'>>');
				$this->_put('endobj');
			}
			// TrueType embedded SUBSETS or FULL


			else if ($type == 'TTF') {

				$this->aAvailableFonts[$k]['n']=$this->iObjectIndex+1;
				require_once($this->sFontFolder.'ttfonts.php');
				$ttf = new TTFontFile();
				$fontname = 'MPDFAA'.'+'.$font['name'];
				$subset = $font['subset'];
				unset($subset[0]);
				$ttfontstream = $ttf->makeSubset($font['ttffile'], $subset);
				$ttfontsize = strlen($ttfontstream);
				$fontstream = gzcompress($ttfontstream);
				$codeToGlyph = $ttf->codeToGlyph;
				unset($codeToGlyph[0]);

				// Type0 Font
				// A composite font - a font composed of other fonts, organized hierarchically
				$this->_newobj();
				$this->_put('<</Type /Font');
				$this->_put('/Subtype /Type0');
				$this->_put('/BaseFont /'.$fontname.'');
				$this->_put('/Encoding /Identity-H');
				$this->_put('/DescendantFonts ['.($this->iObjectIndex + 1).' 0 R]');
				$this->_put('/ToUnicode '.($this->iObjectIndex + 2).' 0 R');
				$this->_put('>>');
				$this->_put('endobj');

				// CIDFontType2
				// A CIDFont whose glyph descriptions are based on TrueType font technology
				$this->_newobj();
				$this->_put('<</Type /Font');
				$this->_put('/Subtype /CIDFontType2');
				$this->_put('/BaseFont /'.$fontname.'');
				$this->_put('/CIDSystemInfo '.($this->iObjectIndex + 2).' 0 R');
				$this->_put('/FontDescriptor '.($this->iObjectIndex + 3).' 0 R');
				if (isset($font['desc']['MissingWidth'])){
					$this->_out('/DW '.$font['desc']['MissingWidth'].'');
				}

				$this->_putTTfontwidths($font, $ttf->maxUni);

				$this->_put('/CIDToGIDMap '.($this->iObjectIndex + 4).' 0 R');
				$this->_put('>>');
				$this->_put('endobj');

				// ToUnicode
				$this->_newobj();
				$toUni = "/CIDInit /ProcSet findresource begin\n";
				$toUni .= "12 dict begin\n";
				$toUni .= "begincmap\n";
				$toUni .= "/CIDSystemInfo\n";
				$toUni .= "<</Registry (Adobe)\n";
				$toUni .= "/Ordering (UCS)\n";
				$toUni .= "/Supplement 0\n";
				$toUni .= ">> def\n";
				$toUni .= "/CMapName /Adobe-Identity-UCS def\n";
				$toUni .= "/CMapType 2 def\n";
				$toUni .= "1 begincodespacerange\n";
				$toUni .= "<0000> <FFFF>\n";
				$toUni .= "endcodespacerange\n";
				$toUni .= "1 beginbfrange\n";
				$toUni .= "<0000> <FFFF> <0000>\n";
				$toUni .= "endbfrange\n";
				$toUni .= "endcmap\n";
				$toUni .= "CMapName currentdict /CMap defineresource pop\n";
				$toUni .= "end\n";
				$toUni .= "end";
				$this->_put('<</Length '.(strlen($toUni)).'>>');
				$this->_putstream($toUni);
				$this->_put('endobj');

				// CIDSystemInfo dictionary
				$this->_newobj();
				$this->_put('<</Registry (Adobe)');
				$this->_put('/Ordering (UCS)');
				$this->_put('/Supplement 0');
				$this->_put('>>');
				$this->_put('endobj');

				// Font descriptor
				$this->_newobj();
				$this->_put('<</Type /FontDescriptor');
				$this->_put('/FontName /'.$fontname);
				foreach($font['desc'] as $kd=>$v) {
					if ($kd == 'Flags') { $v = $v | 4; $v = $v & ~32; }	// SYMBOLIC font flag
					$this->_out(' /'.$kd.' '.$v);
				}
				$this->_put('/FontFile2 '.($this->iObjectIndex + 2).' 0 R');
				$this->_put('>>');
				$this->_put('endobj');

				// Embed CIDToGIDMap
				// A specification of the mapping from CIDs to glyph indices
				$cidtogidmap = '';
				$cidtogidmap = str_pad('', 256*256*2, "\x00");
				foreach($codeToGlyph as $cc=>$glyph) {
					$cidtogidmap[$cc*2] = chr($glyph >> 8);
					$cidtogidmap[$cc*2 + 1] = chr($glyph & 0xFF);
				}
				$cidtogidmap = gzcompress($cidtogidmap);
				$this->_newobj();
				$this->_put('<</Length '.strlen($cidtogidmap).'');
				$this->_put('/Filter /FlateDecode');
				$this->_put('>>');
				$this->_putstream($cidtogidmap);
				$this->_put('endobj');

				//Font file
				$this->_newobj();
				$this->_put('<</Length '.strlen($fontstream));
				$this->_put('/Filter /FlateDecode');
				$this->_put('/Length1 '.$ttfontsize);
				$this->_put('>>');
				$this->_putstream($fontstream);
				$this->_put('endobj');
				unset($ttf);
			}
			else
			{
				// Allow for additional types
				$this->aAvailableFonts[$k]['n'] = $this->iObjectIndex+1;
				$mtd = '_put'.strtolower($type);
				if(!method_exists($this,$mtd))
					$this->setError('Unsupported font type: '.$type, __FILE__, __LINE__);
				$this->$mtd($font);
			}
		}
	}

	protected function _putTTfontwidths($font, $maxUni) {
		if (is_file($font['ttffile'].'.cw127.php')) {
			include($font['ttffile'].'.cw127.php') ;
			$startcid = 128;
		}
		else {
			$rangeid = 0;
			$range = [];
			$prevcid = -2;
			$prevwidth = -1;
			$interval = false;
			$startcid = 1;
		}
		$cwlen = $maxUni + 1;

		// for each character
		for ($cid=$startcid; $cid<$cwlen; $cid++) {
			if ($cid == 128 && (!is_file($font['ttffile'].'.cw127.php'))) {
				if (is_writable(dirname($this->sFontFolder.'x'))) {
					$fh = fopen($font['ttffile'].'.cw127.php',"wb");
					$cw127='<?php'."\n";
					$cw127.='$rangeid='.$rangeid.";\n";
					$cw127.='$prevcid='.$prevcid.";\n";
					$cw127.='$prevwidth='.$prevwidth.";\n";
					if ($interval) { $cw127.='$interval=true'.";\n"; }
					else { $cw127.='$interval=false'.";\n"; }
					$cw127.='$range='.var_export($range,true).";\n";
					$cw127.="?>";
					fwrite($fh,$cw127,strlen($cw127));
					fclose($fh);
				}
			}
			if ((!isset($font['cw'][$cid*2]) || !isset($font['cw'][$cid*2+1])) ||
						($font['cw'][$cid*2] == "\00" && $font['cw'][$cid*2+1] == "\00")) { continue; }

			$width = (ord($font['cw'][$cid*2]) << 8) + ord($font['cw'][$cid*2+1]);
			if ($width == 65535) { $width = 0; }
			if ($cid > 255 && (!isset($font['subset'][$cid]) || !$font['subset'][$cid])) { continue; }
			if (!isset($font['dw']) || (isset($font['dw']) && $width != $font['dw'])) {
				if ($cid == ($prevcid + 1)) {
					if ($width == $prevwidth) {
						if ($width == $range[$rangeid][0]) {
							$range[$rangeid][] = $width;
						}
						else {
							array_pop($range[$rangeid]);
							// new range
							$rangeid = $prevcid;
							$range[$rangeid] = [];
							$range[$rangeid][] = $prevwidth;
							$range[$rangeid][] = $width;
						}
						$interval = true;
						$range[$rangeid]['interval'] = true;
					} else {
						if ($interval) {
							// new range
							$rangeid = $cid;
							$range[$rangeid] = [];
							$range[$rangeid][] = $width;
						}
						else { $range[$rangeid][] = $width; }
						$interval = false;
					}
				} else {
					$rangeid = $cid;
					$range[$rangeid] = [];
					$range[$rangeid][] = $width;
					$interval = false;
				}
				$prevcid = $cid;
				$prevwidth = $width;
			}
		}
		$prevk = -1;
		$nextk = -1;
		$prevint = false;
		foreach ($range as $k => $ws) {
			$cws = count($ws);
			if (($k == $nextk) AND (!$prevint) AND ((!isset($ws['interval'])) OR ($cws < 4))) {
				if (isset($range[$k]['interval'])) { unset($range[$k]['interval']); }
				$range[$prevk] = array_merge($range[$prevk], $range[$k]);
				unset($range[$k]);
			}
			else { $prevk = $k; }
			$nextk = $k + $cws;
			if (isset($ws['interval'])) {
				if ($cws > 3) { $prevint = true; }
				else { $prevint = false; }
				unset($range[$k]['interval']);
				--$nextk;
			}
			else { $prevint = false; }
		}
		$w = '';
		foreach ($range as $k => $ws) {
			if (count(array_count_values($ws)) == 1) { $w .= ' '.$k.' '.($k + count($ws) - 1).' '.$ws[0]; }
			else { $w .= ' '.$k.' [ '.implode(' ', $ws).' ]' . "\n"; }
		}
		$this->_out('/W ['.$w.' ]');
	}

	protected function _tounicodecmap($uv)
	{
		$ranges = '';
		$nbr = 0;
		$chars = '';
		$nbc = 0;
		foreach($uv as $c=>$v)
		{
			if(is_array($v))
			{
				$ranges .= sprintf("<%02X> <%02X> <%04X>\n",$c,$c+$v[1]-1,$v[0]);
				$nbr++;
			}
			else
			{
				$chars .= sprintf("<%02X> <%04X>\n",$c,$v);
				$nbc++;
			}
		}
		$s = "/CIDInit /ProcSet findresource begin\n";
		$s .= "12 dict begin\n";
		$s .= "begincmap\n";
		$s .= "/CIDSystemInfo\n";
		$s .= "<</Registry (Adobe)\n";
		$s .= "/Ordering (UCS)\n";
		$s .= "/Supplement 0\n";
		$s .= ">> def\n";
		$s .= "/CMapName /Adobe-Identity-UCS def\n";
		$s .= "/CMapType 2 def\n";
		$s .= "1 begincodespacerange\n";
		$s .= "<00> <FF>\n";
		$s .= "endcodespacerange\n";
		if($nbr>0)
		{
			$s .= "$nbr beginbfrange\n";
			$s .= $ranges;
			$s .= "endbfrange\n";
		}
		if($nbc>0)
		{
			$s .= "$nbc beginbfchar\n";
			$s .= $chars;
			$s .= "endbfchar\n";
		}
		$s .= "endcmap\n";
		$s .= "CMapName currentdict /CMap defineresource pop\n";
		$s .= "end\n";
		$s .= "end";
		return $s;
	}

	protected function _putimages()
	{
		foreach(array_keys($this->aPdfImages) as $file)
		{
			$this->_putimage($this->aPdfImages[$file]);
			unset($this->aPdfImages[$file]['data']);
			unset($this->aPdfImages[$file]['smask']);
		}
	}

	protected function _putimage(&$info)
	{
		$this->_newobj();
		$info['n'] = $this->iObjectIndex;
		$this->_put('<</Type /XObject');
		$this->_put('/Subtype /Image');
		$this->_put('/Width '.$info['w']);
		$this->_put('/Height '.$info['h']);
		if($info['cs'] == 'Indexed')
			$this->_put('/ColorSpace [/Indexed /DeviceRGB '.(strlen($info['pal'])/3-1).' '.($this->iObjectIndex+1).' 0 R]');
		else
		{
			$this->_put('/ColorSpace /'.$info['cs']);
			if($info['cs'] == 'DeviceCMYK')
				$this->_put('/Decode [1 0 1 0 1 0 1 0]');
		}
		$this->_put('/BitsPerComponent '.$info['bpc']);
		if(isset($info['f']))
			$this->_put('/Filter /'.$info['f']);
		if(isset($info['dp']))
			$this->_put('/DecodeParms <<'.$info['dp'].'>>');
		if(isset($info['trns']) && is_array($info['trns']))
		{
			$trns = '';
			for($i=0;$i<count($info['trns']);$i++)
				$trns .= $info['trns'][$i].' '.$info['trns'][$i].' ';
			$this->_put('/Mask ['.$trns.']');
		}
		if(isset($info['smask']))
			$this->_put('/SMask '.($this->iObjectIndex+1).' 0 R');
		$this->_put('/Length '.strlen($info['data']).'>>');
		$this->_putstream($info['data']);
		$this->_put('endobj');
		// Soft mask
		if(isset($info['smask']))
		{
			$dp = '/Predictor 15 /Colors 1 /BitsPerComponent 8 /Columns '.$info['w'];
			$smask = array('w'=>$info['w'], 'h'=>$info['h'], 'cs'=>'DeviceGray', 'bpc'=>8, 'f'=>$info['f'], 'dp'=>$dp, 'data'=>$info['smask']);
			$this->_putimage($smask);
		}
		// Palette
		if($info['cs'] == 'Indexed')
			$this->_putstreamobject($info['pal']);
	}

	protected function _putxobjectdict()
	{
		foreach($this->aPdfImages as $image)
			$this->_put('/I'.$image['i'].' '.$image['n'].' 0 R');
	}

	protected function _putresourcedict()
	{
		$this->_put('/ProcSet [/PDF /Text /ImageB /ImageC /ImageI]');
		$this->_put('/Font <<');
		foreach($this->aAvailableFonts as $aFont)
			$this->_put('/F'.$aFont['i'].' '.$aFont['n'].' 0 R');
		$this->_put('>>');
		$this->_put('/XObject <<');
		$this->_putxobjectdict();
		$this->_put('>>');
	}

	protected function _putresources()
	{
		$this->_putfonts();
		$this->_putimages();
		// Resource dictionary
		$this->_newobj(2);
		$this->_put('<<');
		$this->_putresourcedict();
		$this->_put('>>');
		$this->_put('endobj');
	}

	protected function _putinfo()
	{
		$date = date('YmdHisO', $this->iDocumentCreated);
		$this->aMetaData['CreationDate'] = 'D:' . substr($date, 0, -2) . "'" . substr($date, -2) . "'";

		foreach($this->aMetaData as $k => $v)
		{
			$this->_put('/'. $k . ' ' . $this->_textstring($v));
		}
	}

	protected function _putcatalog()
	{
		$n = $this->aPageInfo[1]['n'];
		$this->_put('/Type /Catalog');
		$this->_put('/Pages 1 0 R');

		if($this->sPdfZoomMode == 'fullpage')
		{
			$this->_put('/OpenAction ['.$n.' 0 R /Fit]');
		}
		elseif($this->sPdfZoomMode == 'fullwidth')
		{
			$this->_put('/OpenAction ['.$n.' 0 R /FitH null]');
		}
		elseif($this->sPdfZoomMode == 'real')
		{
			$this->_put('/OpenAction ['.$n.' 0 R /XYZ null null 1]');
		}
		elseif(!is_string($this->sPdfZoomMode))
		{
			$this->_put('/OpenAction ['.$n.' 0 R /XYZ null null '.sprintf('%.2F',$this->sPdfZoomMode/100).']');
		}

		if($this->sLayoutMode == 'single')
		{
			$this->_put('/PageLayout /SinglePage');
		}
		elseif($this->sLayoutMode == 'continuous')
		{
			$this->_put('/PageLayout /OneColumn');
		}
		elseif($this->sLayoutMode == 'two')
		{
			$this->_put('/PageLayout /TwoColumnLeft');
		}
	}

	protected function _putheader()
	{
		$this->_put('%PDF-'.$this->sPdfVersion);
	}

	protected function _puttrailer()
	{
		$this->_put('/Size '.($this->iObjectIndex+1));
		$this->_put('/Root '.$this->iObjectIndex.' 0 R');
		$this->_put('/Info '.($this->iObjectIndex-1).' 0 R');
	}













	protected function _formatColor($xColor, $sType = 'T')
	{
		$aColor = [0, 0, 0];
		$sType = strtoupper(substr($sType, 0, 1));

		if($xColor)
		{
			if(is_array($xColor) && (sizeof($xColor) == 3))
			{
				foreach($xColor as $k => $v)
				{
					if(is_numeric($v) && ($v >= 0) && ($v <= 255))
					{
						$aColor[$k] = $v;
					}
				}
			}
			elseif(is_string($xColor) && preg_match('/^[#][a-zA-Z0-9]{6,6}$/', $xColor))
			{
				$aColor[0] = hexdec(substr($xColor, 1, 2));
				$aColor[1] = hexdec(substr($xColor, 3, 2));
				$aColor[2] = hexdec(substr($xColor, 5, 2));
			}
		}

		$sColorMode = 'rg'; // TextColor or FillColor

		if($sType == 'D')
		{
			$sColorMode = 'RG'; // DrawColor
		}

		return sprintf('%.3F %.3F %.3F ' . $sColorMode, $aColor[0] / 255, $aColor[1] / 255, $aColor[2] / 255);
	}


	protected function _closeDocument()
	{
		$this->iDocumentCreated = time();

		$this->_putheader();
		$this->_putpages();
		$this->_putresources();

		// Info
		$this->_newobj();
		$this->_put('<<');
		$this->_putinfo();
		$this->_put('>>');
		$this->_put('endobj');

		// Catalog
		$this->_newobj();
		$this->_put('<<');
		$this->_putcatalog();
		$this->_put('>>');
		$this->_put('endobj');

		// Cross-ref
		$iOffset = $this->_getOffset();
		$this->_put('xref');
		$this->_put('0 '. ($this->iObjectIndex + 1));
		$this->_put('0000000000 65535 f ');

		for($i = 1; $i <= $this->iObjectIndex; $i++)
		{
			$this->_put(sprintf('%010d 00000 n ', $this->aObjects[$i]));
		}

		// Trailer
		$this->_put('trailer');
		$this->_put('<<');
		$this->_puttrailer();
		$this->_put('>>');
		$this->_put('startxref');
		$this->_put($iOffset);
		$this->_put('%%EOF');

		$this->iPageState = 3;
	}

	protected function _closePage()
	{
		$this->iPageState = 1;
	}

	// Test if string is ASCII
	protected function _isAscii($sString)
	{
		$iStringLength = strlen($sString);

		for($i = 0; $i < $iStringLength; $i++)
		{
			if(ord($sString[$i]) > 127)
			{
				return false;
			}
		}

		return true;
	}

	protected function _out($s)
	{
		if($this->iPageState == 2)
		{
			$this->aPages[$this->iPageIndex] .= $s . "\n";
		}
		elseif($this->iPageState == 1)
		{
			$this->_put($s);
		}
		elseif($this->iPageState == 0)
		{
			$this->setError('No page has been added yet', __FILE__, __LINE__);
		}
		elseif($this->iPageState == 3)
		{
			$this->setError('The document is closed', __FILE__, __LINE__);
		}
	}

	protected function _put($sString)
	{
		$this->sBuffer .= $sString . "\n";
	}






	protected function setError($sError, $sFile = null, $iLine = null)
	{
		if(class_exists('clsDebug', false))
		{
			clsDebug::quit($sError, $sFile, $iLine);
		}

		throw new Exception('FPDF error: ' . $sError, 0, E_ERROR, $sFile, $iLine);
	}

	// Converts UTF-8 strings to codepoints array
	protected function toCodePoints($sString)
	{
		$aCodePoints = [];
		$iStringLength = strlen($sString);

		for($i = 0; $i < $iStringLength; $i++)
		{
			$iCodePoint = -1;
			$iUnicode = ord($sString[$i]);

			if($iUnicode <= 0x7F)
			{
				$iCodePoint = $iUnicode;
			}
			elseif($iUnicode >= 0xC2)
			{
				if(($iUnicode <= 0xDF) && ($i < $iStringLength -1))
				{
					$iCodePoint = ($iUnicode & 0x1F) << 6 | (ord($sString[++$i]) & 0x3F);
				}
				elseif(($iUnicode <= 0xEF) && ($i < $iStringLength -2))
				{
					$iCodePoint = ($iUnicode & 0x0F) << 12 | (ord($sString[++$i]) & 0x3F) << 6 | (ord($sString[++$i]) & 0x3F);
				}
				elseif(($iUnicode <= 0xF4) && ($i < $iStringLength -3))
				{
					$iCodePoint = ($iUnicode & 0x0F) << 18 | (ord($sString[++$i]) & 0x3F) << 12 | (ord($sString[++$i]) & 0x3F) << 6 | (ord($sString[++$i]) & 0x3F);
				}
			}

			if($iCodePoint >= 0)
			{
				$aCodePoints[] = $iCodePoint;
			}
		}

		return $aCodePoints;
	}

	// Converts UTF-8 strings to UTF16-BE.
	protected function toUtf16($sString, $bSetBOM = false)
	{
		return ($bSetBOM ? "\xFE\xFF" : '') . mb_convert_encoding($sString, 'UTF-16BE', 'utf-8');
	}
}
