<?php

if(!defined('FPDF_FONTPATH'))
{
	define('FPDF_FONTPATH', __DIR__ . '/fonts');
}

class FPDF_UNICODE
{
	// Default Page Settings
	protected $sDefaultFontFamily = false;
	protected $fDefaultFontSize = 10;
	protected $sDefaultPageOrientation = 'P'; // Landscape or Portrait
	protected $aDefaultPageSize = null;
	protected $sDefaultPageSize = null;
	protected $aDefaultPageSizes = ['a3' => [841.89, 1190.55], 'a4' => [595.28, 841.89], 'a5' => [420.94, 595.28], 'letter' => [612, 792], 'legal' => [612, 1008]];


	// Page Settings
	protected $bPageAutoBreak = false;
	protected $fPageAutoBreakMargin = 0;
	protected $fPageAutoBreakTrigger = null;
	protected $iPageIndex = 0;
	protected $fPageMarginBottom = 0;
	protected $fPageMarginCell = 0;
	protected $fPageMarginLeft = 0;
	protected $fPageMarginRight = 0;
	protected $fPageMarginTop = 0;
	protected $sPageOrientation = 'P';
	protected $iPageRotation = 0; // 0, 90, 180, 270 degrees rotation
	protected $aPageSize = null;
	protected $sPageSize = null;
	protected $iPageState = 0;
	protected $fPageX = 0; // Current Left Offset
	protected $fPageY = 0; // Current Top Offset
	protected $fPageWidth = null;
	protected $fPageHeight = null;

	// Page Styling
	protected $aPageStyle = ['bold' => 0, 'drawcolor' => '0 G', 'drawsize' => 1, 'italic' => 0, 'fontcode' => null, 'fontfamily' => 'Deja Vu Sans', 'fontsize' => 10, 'fillcolor' => '1 g', 'lineheight' => 16, 'strikethrough' => 0, 'textcolor' => '0 g', 'underline' => 0];


	// PDF Resources
	protected $sPdfData = ''; // Buffer holding in-memory PDF
	protected $aPdfFonts = [];
	protected $aPdfFontFiles = [];
	protected $aPdfImages = [];
	protected $aPdfLinks = [];
	protected $aPdfObjects = [];
	protected $aPdfPages = [];

	// PDF Settings
	protected $bPdfCompress = false;
	protected $iPdfCreated = null;
	protected $aPdfEncodings = [];
	protected $sPdfLayoutMode = 'default';
	protected $sPdfVersion = '1.3';
	protected $sPdfZoomMode = 'default';
	protected $aPdfMetaData = [];

	// PDF Styling
	protected $aPdfFont = null; // Active Font
	protected $aPdfStyle = ['color' => '0 g', 'drawcolor' => '0 G', 'drawsize' => null, 'fontcode' => null, 'fontfamily' => null, 'fontsize' => null, 'fillcolor' => '1 g', 'lineheight' => null, 'textcolor' => '0 g'];

	// Special Flags
	protected $bDrawFooter = false; // Footer is being drawn (prevents autobreak)
	protected $bDrawHeader = false; // Header is being drawn (prevents autobreak)
	protected $bTransparancy = false; // Document uses transparency (PNG images)

	// PDF Markup
	protected $aMarkupTags = [];
	protected $aMarkupStack = [];


	protected $sFontFolder = null;
	protected $aAnchorLinks = [];
	protected $aCharacterMaps = [];
	protected $aPageInfo = [];
	protected $iObjectIndex = 2;


	public function __construct($aPageStyle, $sPageSize = 'A4', $sPageOrientation = 'P')
	{
		// Detect Font Path
		$this->sFontFolder = (defined('FPDF_FONTPATH') ? FPDF_FONTPATH : __DIR__ . '/fonts');

		if(is_dir($this->sFontFolder))
		{
			$this->sFontFolder .= '/';
		}
		else
		{
			$this->setError('Unknown font path: ' . $this->sFontFolder, __FILE__, __LINE__);
		}


		// Page sizes
		$this->sPageSize = $sPageSize;
		$this->sDefaultPageSize = $sPageSize;
		$this->setPageStyle($aPageStyle);

		$this->aPageSize = $this->_getPageSize($sPageSize);
		$this->aDefaultPageSize = $this->aPageSize;


		// Page orientation (Portrait or Landscape)
		$sPageOrientation = strtoupper($sPageOrientation)[0];

		if($sPageOrientation == 'P')
		{
			$this->sDefaultPageOrientation = $sPageOrientation;
			$this->sPageOrientation = $sPageOrientation;
			$this->fPageWidth = $this->aPageSize[0];
			$this->fPageHeight = $this->aPageSize[1];
		}
		elseif($sPageOrientation == 'L')
		{
			$this->sDefaultPageOrientation = $sPageOrientation;
			$this->sPageOrientation = $sPageOrientation;
			$this->fPageWidth = $this->aPageSize[1];
			$this->fPageHeight = $this->aPageSize[0];
		}
		else
		{
			$this->setError('Unknown orientation: '. $sPageOrientation, __FILE__, __LINE__);
		}



		// Set page margins (±1 cm)
		$fMargin = static::toSize('1cm');
		$this->setMargins($fMargin, $fMargin, $fMargin, $fMargin);

		// Set cell margins (±3 mm)
		$this->fPageMarginCell = static::toSize('3mm');

		// Automatic page break
		$this->setAutoBreak(true, 2 * $fMargin);

		// Enable compression
		$this->setCompression(true);

		$this->setMarkups();
	}




	// ********************************************************************************
	// PAGE FUNCTION
	// ********************************************************************************

	public function getPageStyle()
	{
		return $this->aPageStyle;
	}

	public function getMarkups()
	{
		return array_keys($this->aMarkupTags);
	}

	public function drawFooter()
	{
		// To be implemented in your own inherited class
	}

	public function drawHeader()
	{
		// To be implemented in your own inherited class
	}

	// Set auto page break mode and triggering margin
	public function setAutoBreak($bAutoBreak, $fMargin = 0)
	{
		$fMargin = static::toSize($fMargin);

		$this->bPageAutoBreak = $bAutoBreak;
		$this->fPageAutoBreakMargin = $fMargin;
		$this->fPageAutoBreakTrigger = ($this->fPageHeight - $fMargin);
	}

	// Set PageDrawColor
	public function setDrawColor($xColor)
	{
		$this->aPageStyle['drawcolor'] = $xColor;
	}

	// Set PageDrawSize
	public function setDrawSize($fSize)
	{
		$this->aPageStyle['drawsize'] = static::toSize($fSize);
	}

	// Set PageFillColor
	public function setFillColor($xColor)
	{
		$this->aPageStyle['fillcolor'] = $xColor;
	}

	// Set PageDrawSize
	public function setLineHeight($fLineHeight)
	{
		$this->aPageStyle['lineheight'] = static::toSize($fLineHeight);
	}

	// Set page margins
	public function setMargins($fPageMarginTop, $fPageMarginRight = null, $fPageMarginBottom = null, $fPageMarginLeft = null)
	{
		$fPageMarginTop = $fPageMarginTop;

		if($fPageMarginRight === null)
		{
			$fPageMarginRight = $fPageMarginTop;
		}

		if($fPageMarginBottom === null)
		{
			$fPageMarginBottom = $fPageMarginTop;
		}

		if($fPageMarginLeft === null)
		{
			$fPageMarginLeft = $fPageMarginRight;
		}

		$this->fPageMarginTop = static::toSize($fPageMarginTop);
		$this->fPageMarginRight = static::toSize($fPageMarginRight);
		$this->fPageMarginBottom = static::toSize($fPageMarginBottom);
		$this->fPageMarginLeft = static::toSize($fPageMarginLeft);

		$this->fPageAutoBreakMargin = $this->fPageMarginBottom;
		$this->fPageAutoBreakTrigger = ($this->fPageHeight - $fPageMarginBottom);
	}

	// Set page margin left
	public function setMarginButton($fMargin, $bUpdateAutoBreak = true)
	{
		$fMargin = static::toSize($fMargin);

		$this->fPageMarginButton = $fMargin;

		if($bUpdateAutoBreak)
		{
			$this->fPageAutoBreakMargin = $fMargin;
			$this->fPageAutoBreakTrigger = ($this->fPageHeight - $fMargin);
		}
	}

	// Set margin cell
	public function setMarginCell($fMargin)
	{
		$fMargin = static::toSize($fMargin);
		$this->fPageMarginCell = $fMargin;
	}

	// Set page margin left
	public function setMarginLeft($fMargin)
	{
		$fMargin = static::toSize($fMargin);
		$this->fPageMarginLeft = $fMargin;

		if(($this->iPageIndex > 0) && ($this->fPageX < $fMargin))
		{
			$this->fPageX = $fMargin;
		}
	}

	// Set page margin right
	public function setMarginRight($fMargin)
	{
		$fMargin = static::toSize($fMargin);
		$this->fPageMarginRight = $fMargin;
	}

	// Set page margin top
	public function setMarginTop($fMargin)
	{
		$fMargin = static::toSize($fMargin);
		$this->fPageMarginTop = $fMargin;
	}

	protected function setPageStyle($aPageStyle, $bNewPage = false)
	{
		// Set page styling
		if(is_array($aPageStyle))
		{
			$this->aPageStyle['bold'] = ($aPageStyle['bold'] ?? $this->aPageStyle['bold']);
			$this->aPageStyle['drawcolor'] = ($aPageStyle['drawcolor'] ?? $this->aPageStyle['drawcolor']);
			$this->aPageStyle['drawsize'] = static::toSize($aPageStyle['drawsize'] ?? $this->aPageStyle['drawsize']);
			$this->aPageStyle['fillcolor'] = ($aPageStyle['fillcolor'] ?? $this->aPageStyle['fillcolor']);
			$this->aPageStyle['fontcode'] = null;
			$this->aPageStyle['fontfamily'] = ($aPageStyle['fontfamily'] ?? $this->aPageStyle['fontfamily']);
			$this->aPageStyle['fontsize'] = static::toSize($aPageStyle['fontsize'] ?? $this->aPageStyle['fontsize']);
			$this->aPageStyle['italic'] = ($aPageStyle['italic'] ?? $this->aPageStyle['italic']);
			$this->aPageStyle['lineheight'] = static::toSize($aPageStyle['lineheight'] ?? $this->aPageStyle['lineheight']);
			$this->aPageStyle['strikethrough'] = ($aPageStyle['strikethrough'] ?? $this->aPageStyle['strikethrough']);
			$this->aPageStyle['textcolor'] = ($aPageStyle['textcolor'] ?? $this->aPageStyle['textcolor']);
			$this->aPageStyle['underline'] = ($aPageStyle['underline'] ?? $this->aPageStyle['underline']);

			if(!is_numeric($this->aPageStyle['bold']))
			{
				$this->aPageStyle['bold'] = ($this->aPageStyle['bold'] ? 1 : 0);
			}

			if(!is_numeric($this->aPageStyle['italic']))
			{
				$this->aPageStyle['italic'] = ($this->aPageStyle['italic'] ? 1 : 0);
			}

			if(!is_numeric($this->aPageStyle['underline']))
			{
				$this->aPageStyle['underline'] = ($this->aPageStyle['underline'] ? 1 : 0);
			}

			if(!is_numeric($this->aPageStyle['strikethrough']))
			{
				$this->aPageStyle['strikethrough'] = ($this->aPageStyle['strikethrough'] ? 1 : 0);
			}

			$this->aPageStyle['fontcode'] = static::getFontCode($this->aPageStyle);

			if(empty($this->aPdfFonts[$this->aPageStyle['fontcode']]))
			{
				$this->addFont($this->aPageStyle['fontfamily'], empty($this->aPdfFonts));
			}
		}

		if($bNewPage)
		{
			// Reset PDF styling
			$this->aPdfStyle['drawcolor'] = null;
			$this->aPdfStyle['drawsize'] = null;
			$this->aPdfStyle['fillcolor'] = null;
			$this->aPdfStyle['fontcode'] = null;
			$this->aPdfStyle['fontfamily'] = null;
			$this->aPdfStyle['fontsize'] = null;
			$this->aPdfStyle['lineheight'] = null;
			$this->aPdfStyle['textcolor'] = null;

			$this->aPdfStyle['color'] = null; // Track active color (When FillColor and TextColor are different).
		}
	}

	// Set PageTextColor
	public function setTextColor($xColor)
	{
		$this->aPageStyle['textcolor'] = $xColor;
	}

	// ********************************************************************************
	// PDF FUNCTION
	// ********************************************************************************

	public function addPage($sPageSize = null, $sPageOrientation = null, $iPageRotation = 0)
	{
		// Start a new page
		if($this->iPageState === 3)
		{
			$this->setError('The document is closed', __FILE__, __LINE__);
		}

		// Store page styling
		$aPageStyle = $this->getPageStyle();

		if($this->iPageIndex > 0)
		{
			// Page footer
			$this->bDrawFooter = true;
			$this->drawFooter();
			$this->bDrawFooter = false;

			// Close page
			$this->_closePage();
		}

		// Start new page
		$this->_beginpage($sPageOrientation, $sPageSize, $iPageRotation);

		// Set line cap style to square
		$this->_out('2 J');

		// Restore page styling after creaeting a new page
		$this->setPageStyle($aPageStyle, true);

		// Page header
		$this->bDrawHeader = true;
		$this->drawHeader();
		$this->bDrawHeader = false;

		// Restore page styling after creating header
		$this->setPageStyle($aPageStyle);
	}

	// Define styling tag (<b></b>, <i></i>, <u></u>, <s></s>, etc)
	public function addMarkup($sMarkupName, $aPageStyle = [])
	{
		$sMarkupName = preg_replace('/([^a-z0-9:\\-\\.]+)/', '', strtolower($sMarkupName));

		$this->aMarkupTags[$sMarkupName] = ['name' => $sMarkupName, 'style' => array_merge([
			'bold' => null,
			'drawcolor' => null,
			'drawsize' => null,
			'fillcolor' => null,
			'fontcode' => null,
			'fontfamily' => null,
			'fontsize' => null,
			'italic' => null,
			'lineheight' => null,
			'strikethrough' => null,
			'textcolor' => null,
			'underline' => null,
		], $aPageStyle)];
	}

	// Get current page number
	public function getPageIndex()
	{
		return $this->iPageIndex;
	}

	// Set PDF document author
	public function setAuthor($sAuthor)
	{
		$this->aPdfMetaData['Author'] = $sAuthor;
	}

	// Set PDF compression
	public function setCompression($bCompress = true)
	{
		if(function_exists('gzcompress'))
		{
			$this->bPdfCompress = $bCompress;
		}
		else
		{
			$this->bPdfCompress = false;
		}
	}

	// Set PDF document creator
	public function setCreator($sCreator)
	{
		$this->aPdfMetaData['Creator'] = $sCreator;
	}

	// Set PDF display/layout mode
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
			$this->sPdfLayoutMode = $sLayout;
		}
		else
		{
			$this->setError('Incorrect layout display mode: '. $sLayout, __FILE__, __LINE__);
		}
	}

	// Set PDF document keywords
	public function setKeywords($sKeywords)
	{
		$this->aPdfMetaData['Keywords'] = $sKeywords;
	}

	// Set PDF document subject
	public function setSubject($sSubject)
	{
		$this->aPdfMetaData['Subject'] = $sSubject;
	}

	// Set PDF document title
	public function setTitle($sTitle)
	{
		$this->aPdfMetaData['Title'] = $sTitle;
	}


	public static function isSize($fSize)
	{
		if(is_numeric($fSize))
		{
			return true;
		}
		elseif(is_string($fSize))
		{
			$sSize = strtolower(strval($fSize));
			$sUnit = trim(substr($sSize, -2, 2));
			$sValue = trim(substr($sSize, 0, -2));

			return is_numeric($sValue) && in_array($sUnit, ['cm', 'in', 'mm', 'pt', 'px']);
		}

		return false;
	}

	// Calculate size to PDF points (72pt/inch)
	public static function toSize($fSize, $sUnit = null)
	{
		$fValue = null;

		if(is_numeric($fSize))
		{
			$fValue = $fSize;
		}
		elseif(is_string($fSize))
		{
			$sSize = strtolower(trim(str_replace(',', '.', $fSize)));
			$sSizeUnit = trim(substr($sSize, -2, 2));
			$sSizeValue = trim(substr($sSize, 0, -2));

			if(is_numeric($sSizeValue))
			{
				if($sSizeUnit == 'cm')
				{
					$fValue = floatval($sSizeValue) * (72 / 2.54);
				}
				elseif($sSizeUnit == 'in')
				{
					$fValue = floatval($sSizeValue) * 72;
				}
				elseif($sSizeUnit == 'mm')
				{
					$fValue = floatval($sSizeValue) * (72 / 25.4);
				}
				elseif($sSizeUnit == 'pt')
				{
					$fValue = floatval($sSizeValue);
				}
				elseif($sSizeUnit == 'px')
				{
					$fValue = floatval($sSizeValue);
				}
			}
		}
		else
		{
			return $fSize;
		}

		if($fValue === null)
		{
			$this->setError('Incorrect size: ' . strval($fSize), __FILE__, __LINE__);
		}
		elseif($sUnit && in_array($sUnit, ['cm', 'in', 'mm', 'pt', 'px']))
		{
			if($sUnit == 'cm')
			{
				return number_format($fValue / (72 / 2.54), 3, '.', '') . 'cm';
			}
			elseif($sUnit == 'in')
			{
				return number_format($fValue / 72, 3, '.', '') . 'in';
			}
			elseif($sUnit == 'mm')
			{
				return number_format($fValue / (72 / 25.4), 3, '.', '') . 'mm';
			}
			elseif($sUnit == 'pt')
			{
				return number_format($fValue, 3, '.', '') . 'pt';
			}
			elseif($sUnit == 'px')
			{
				return number_format($fValue, 3, '.', '') . 'px';
			}
		}

		return $fValue;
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
	public static function toCodePoints($sString)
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
	public static function toUtf16($sString, $bSetBOM = false)
	{
		return ($bSetBOM ? "\xFE\xFF" : '') . mb_convert_encoding($sString, 'UTF-16BE', 'utf-8');
	}
















	protected function closeDocument()
	{
		// Terminate document
		if($this->iPageState == 3)
		{
			return;
		}
		elseif($this->iPageIndex == 0)
		{
			$this->addPage();
		}

		// Page footer
		$this->bDrawFooter = true;
		$this->drawFooter();
		$this->bDrawFooter = false;

		// Close page
		$this->_closePage();

		// Close document
		$this->_closeDocument();
	}




	// Apply PageDrawColor to PDF
	protected function _setDrawColor($sColor = null)
	{
		if(is_null($sColor))
		{
			$sColor = $this->aPageStyle['drawcolor'];
		}

		if($sColor != $this->aPdfStyle['drawcolor'])
		{
			$this->aPdfStyle['drawcolor'] = $sColor;
			$this->_out($this->_formatColor($sColor, 'D'));
		}
	}

	// Apply PageDrawSize to PDF
	protected function _setDrawSize($fSize = null)
	{
		if(is_null($fSize))
		{
			$fSize = $this->aPageStyle['drawcolor'];
		}

		if($fSize != $this->aPdfStyle['drawsize'])
		{
			$this->aPdfStyle['drawsize'] = $fSize;
			$this->_out(sprintf('%.2F w', $fSize));
		}
	}

	// Apply PageFillColor to PDF
	protected function _setFillColor($sColor = null)
	{
		if(is_null($sColor))
		{
			$sColor = $this->aPageStyle['fillcolor'];
		}

		if($sColor != $this->aPdfStyle['color'])
		{
			$this->aPdfStyle['color'] = $sColor;
			$this->aPdfStyle['fillcolor'] = $sColor;
			$this->_out($this->_formatColor($sColor, 'F'));
		}
	}

	// Apply PageFontFamily to PDF
	protected function _setFontFamily($sFontFamily = null)
	{
		if($sFontFamily === null)
		{
			$sFontFamily = $this->aPageStyle['fontfamily'] ?? $this->sDefaultFontFamily;
		}
		elseif($sFontFamily === true)
		{
			$sFontFamily = $this->sDefaultFontFamily;
		}

		$sFontCode = static::getFontCode($this->aPageStyle);

		if($sFontCode != $this->aPdfStyle['fontcode'])
		{
			if(empty($this->aPdfFonts[$sFontCode]))
			{
				$this->setError('Undefined font: '. $sFontFamily, __FILE__, __LINE__);
			}

			$this->aPdfStyle['fontcode'] = $sFontCode;
			$this->aPdfStyle['fontfamily'] = $sFontFamily;
			$this->aPdfStyle['fontsize'] = null;
			$this->aPdfStyle['lineheight'] = null;
			$this->aPdfFont = &$this->aPdfFonts[$sFontCode];

			$this->_setFontSize();
		}
	}

	public static function getFontCode($aPageStyle)
	{
		$sFontFamily = (empty($aPageStyle['fontfamily']) ? '' : $aPageStyle['fontfamily']);
		$sFontStyle = (empty($aPageStyle['bold']) ? '' : 'b') . (empty($aPageStyle['italic']) ? '' : 'i');
		$sFontCode = trim(preg_replace('/[^a-z]+/', '-', strtolower($sFontFamily)), '-') . '.' . $sFontStyle;

		return $sFontCode;
	}

	// Apply PageFontSize to PDF
	protected function _setFontSize($fFontSize = null)
	{
		if(is_null($fFontSize))
		{
			$fFontSize = $this->aPageStyle['fontsize'];
		}

		if($fFontSize != $this->aPdfStyle['fontsize'])
		{
			if(empty($this->aPdfFont))
			{
				$this->setError('No font has been set.', __FILE__, __LINE__);
			}

			$this->aPdfStyle['fontsize'] = $fFontSize;
			$this->_out(sprintf('BT /F%d %.2F Tf ET', $this->aPdfFont['i'], $this->aPdfStyle['fontsize']));
		}
	}

	// Apply PageFontSize to PDF
	protected function _setLineHeight($fLineHeight = null)
	{
		if(is_null($fLineHeight))
		{
			$fLineHeight = $this->aPageStyle['lineheight'];
		}

		if($fLineHeight != $this->aPdfStyle['lineheight'])
		{
			$this->aPdfStyle['lineheight'] = $fLineHeight;
		}
	}

	// Apply PageTextColor to PDF
	protected function _setTextColor($sColor = null)
	{
		if(is_null($sColor))
		{
			$sColor = $this->aPageStyle['textcolor'];
		}

		if($sColor != $this->aPdfStyle['color'])
		{
			$this->aPdfStyle['color'] = $sColor;
			$this->aPdfStyle['textcolor'] = $sColor;
			$this->_out($this->_formatColor($sColor, 'T'));
		}
	}

	// Calculate string width for current font family/style/size
	public function getStringWidth($sString, $aStyle = [])
	{
		$this->_setFontFamily();

		$aStyle = array_merge($this->aPageStyle, $aStyle ?: []);
		$sFontCode = static::getFontCode($aStyle);

		if(empty($this->aPdfFonts[$sFontCode]))
		{
			$this->setError('Unknown font: ' . $sFontCode, __FILE__, __LINE__);
		}

		$aFont = $this->aPdfFonts[$sFontCode];

		// Get width of a string in the current font
		$sString = strval($sString);
		$aCharWidths = $aFont['cw'];
		$iStringWidth = 0;

		if($aCodePoints = static::toCodePoints($sString))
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
				elseif(isset($aFont['desc']['MissingWidth']))
				{
					$iStringWidth += $aFont['desc']['MissingWidth'];
				}
				elseif(isset($aFont['MissingWidth']))
				{
					$iStringWidth += $aFont['MissingWidth'];
				}
				else
				{
					$iStringWidth += 500;
				}
			}
		}

		return ($iStringWidth * $aStyle['fontsize']) / 1000;
	}

	// Draw a line
	public function drawLine($x = null, $y = null, $w = null, $h = 0)
	{
		$this->_doAutoPage();
		$this->_setDrawSize();
		$this->_setDrawColor();

		$bUsePageFlow = ($y === null);

		$x = static::toSize($x ?? $this->fPageX);
		$y = static::toSize($y ?? $this->fPageY);
		$w = static::toSize($w ?? ($this->fPageWidth - $this->fPageX - $this->fPageMarginRight));
		$h = static::toSize($h ?: 0);

		$s = sprintf('%.2F %.2F m %.2F %.2F l S', $x, ($this->fPageHeight - $y), $x + $w, ($this->fPageHeight - $y - $h));
		$this->_out($s);

		if($bUsePageFlow)
		{
			$this->next($h ?: 1);
		}
	}

	// Draw a rect
	public function drawRect($x = null, $y = null, $w = null, $h = 0, $sStyle = null)
	{
		$this->_doAutoPage();

		$sBorderColor = $this->aPageStyle['drawcolor'];

		// Draw a rectangle
		if($sStyle == 'B') // Border Only
		{
			$sDrawStyle = 'S';
		}
		elseif($sStyle == 'F') // Border + Filled (BorderColor = FillColor)
		{
			// $sPdfStyle = 'F';
			$sDrawStyle = 'B';

			$sBorderColor = strtoupper($this->aPageStyle['fillcolor']);
		}
		else // Border & Filled (BorderColor = DrawColor)
		{
			$sDrawStyle = 'B';
		}

		$bUsePageFlow = ($y === null);

		$this->_setDrawColor($sBorderColor);
		$this->_setDrawSize($sBorderColor);

		$x = static::toSize($x ?? $this->fPageX);
		$y = static::toSize($y ?? $this->fPageY);
		$w = static::toSize($w ?: ($this->fPageWidth - $this->fPageX - $this->fPageMarginRight));
		$h = static::toSize($h ?: 10);

		if($sStyle != 'B')
		{
			$this->_setFillColor();
		}

		$s = sprintf('%.2F %.2F %.2F %.2F re %s', $x, ($this->fPageHeight - $y), $w, -$h, $sDrawStyle);
		$this->_out($s);

		if($bUsePageFlow)
		{
			$this->next($h + 1);
		}
	}

	public function addFont($sFontFamily, $bDefault = false)
	{
		foreach(['', 'B', 'I', 'BI'] as $sFontStyle)
		{
			$sFontFile = str_replace(' ', '', $sFontFamily) . '.' . $sFontStyle . '.ttf';
			$sFontCode = trim(preg_replace('/[^a-z]+/', '-', strtolower($sFontFamily)), '-') . '.' . strtolower($sFontStyle);

			if(!empty($this->aFonts[$sFontCode]))
			{
				continue;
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

			$i = count($this->aPdfFonts) + 1;
			$aSubset = range(0, 57);

			$this->aPdfFonts[$sFontCode] = ['i' => $i, 'type' => $sType, 'name' => $sName, 'desc' => $aDescription, 'up' => $up, 'ut' => $ut, 'cw' => $sCharWidths, 'ttffile' => $sFilePath, 'fontcode' => $sFontCode, 'subset' => $aSubset];
			$this->aPdfFontFiles[$sFontCode] = ['length1' => $iOriginalSize, 'type' => $sType, 'ttffile' => $sFilePath];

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

			if(empty($this->aPageStyle['fontfamily']))
			{
				$this->setFont($sFontFamily);
			}
		}
	}

	public function setFont($sFontFamily = null, $fFontSize = null, $sFontStyle = null)
	{
		if($fFontSize !== null)
		{
			$this->setFontSize($fFontSize);
		}

		if($sFontStyle !== null)
		{
			$this->setFontStyle($sFontStyle);
		}

		if($sFontFamily === null)
		{
			$sFontFamily = $this->aPageStyle['fontfamily'] ?? $this->sDefaultFontFamily;
		}
		elseif($sFontFamily === true)
		{
			$sFontFamily = $this->sDefaultFontFamily;
		}

		if($sFontFamily)
		{
			// Test if font is already loaded
			$sFontStyle = ($this->aPageStyle['bold'] ? 'B' : '') . ($this->aPageStyle['italic'] ? 'I' : '');
			$sFontCode = trim(preg_replace('/[^a-z]+/', '-', strtolower($sFontFamily)), '-') . '.' . $sFontStyle;

			if(empty($this->aPdfFonts[$sFontCode]))
			{
				$this->setError('Undefined font: ' . $sFontFamily, __FILE__, __LINE__);
			}

			$this->aPageStyle['fontfamily'] = $sFontFamily;
			$this->aPdfFont = &$this->aPdfFonts[$sFontCode];
		}
	}

	// Set font size
	public function setFontSize($fFontSize, $sFontStyle = null)
	{
		$fFontSize = static::toSize($fFontSize);

		if(($fFontSize === null) || ($fFontSize < 1))
		{
			$fFontSize = $this->aPageStyle['fontsize'] ?? $this->fDefaultFontSize;
		}
		elseif($fFontSize === true)
		{
			$fFontSize = $this->fDefaultFontSize;
		}

		if($fFontSize)
		{
			$this->aPageStyle['fontsize'] = $fFontSize;
		}

		if($sFontStyle !== null)
		{
			$this->setFontStyle($sFontStyle);
		}
	}

	// Set font style
	public function setFontStyle($sFontStyle = '', $fFontSize = null)
	{
		if(is_string($sFontStyle))
		{
			$sFontStyle = '-' . strtoupper($sFontStyle);

			$this->aPageStyle['bold'] = (strpos($sFontStyle, 'B') ? 1 : 0);
			$this->aPageStyle['italic'] = (strpos($sFontStyle, 'I') ? 1 : 0);
			$this->aPageStyle['strikethrough'] = (strpos($sFontStyle, 'S') ? 1 : 0);
			$this->aPageStyle['underline'] = (strpos($sFontStyle, 'U') ? 1 : 0);
		}

		if($fFontSize !== null)
		{
			$this->setFontSize($fFontSize);
		}
	}

	// Create an anchor (ID is returned)
	public function setAnchor($y = null, $iPageIndex = null)
	{
		if($y === null)
		{
			$y = $this->fPageY;
		}
		elseif($y < 0)
		{
			$y = $this->fPageY + $y;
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
	public function drawLink($x = null, $y = null, $w = null, $h = 0, $iAnchorId = null)
	{
		$this->_doAutoPage();

		$x = static::toSize($x ?? $this->fPageX);
		$y = static::toSize($y ?? $this->fPageY);
		$w = static::toSize($w ?? ($this->fPageWidth - $this->fPageX - $this->fPageMarginRight));
		$h = static::toSize($h ?: 0);

		$this->aPdfLinks[$this->iPageIndex][] = [$x, $this->fPageHeight - $y, $w, $h, $iAnchorId];
	}


	public function getPageAutoBreak()
	{
		// Accept automatic page break or not
		return $this->bPageAutoBreak;
	}

	// Go to next line
	public function next($h, $x = null)
	{
		$h = static::toSize($h);
		$x = static::toSize($x);

		if(is_numeric($h))
		{
			if($x !== false) // Update PageX?
			{
				$this->fPageX = (is_numeric($x) ? $x : $this->fPageMarginLeft);
			}

			$this->fPageY += $h;
		}
	}

	private function _detectMarkupStyle($sStringWithTag)
	{
		$iMarkupLength = 0;

		if(preg_match('/^([<][a-zA-Z0-9:\\-\\.]+[>])/', $sStringWithTag)) // Styling start (example: '<tag>')
		{
			$sMarkupTag = strtolower(substr($sStringWithTag, 0, strpos($sStringWithTag, '>') + 1));
			$sMarkupName = substr($sMarkupTag, 1, -1);
			$iMarkupLength = strlen($sMarkupTag);

			// Cache current $aPageStyle
			$aPageStyle = $this->aPageStyle;
			$this->aMarkupStack[] = ['name' => $sMarkupName, 'style' => $aPageStyle];

			// Add styling to $aPageStyle
			if(!empty($this->aMarkupTags[$sMarkupName]))
			{
				$aMarkupStyle = $this->aMarkupTags[$sMarkupName]['style'];

				// Ignore null values
				$aPageStyle['drawcolor'] = ($aMarkupStyle['drawcolor'] ?? $aPageStyle['drawcolor']);
				$aPageStyle['drawsize'] = ($aMarkupStyle['drawsize'] ?? $aPageStyle['drawsize']);
				$aPageStyle['fillcolor'] = ($aMarkupStyle['fillcolor'] ?? $aPageStyle['fillcolor']);
				$aPageStyle['fontfamily'] = ($aMarkupStyle['fontfamily'] ?? $aPageStyle['fontfamily']);
				$aPageStyle['fontsize'] = ($aMarkupStyle['fontsize'] ?? $aPageStyle['fontsize']);
				$aPageStyle['lineheight'] = ($aMarkupStyle['lineheight'] ?? $aPageStyle['lineheight']);
				$aPageStyle['textcolor'] = ($aMarkupStyle['textcolor'] ?? $aPageStyle['drawcolor']);

				// Increase BIUS when activated
				$aPageStyle['bold'] += (($aMarkupStyle['bold'] === true) ? 1 : 0);
				$aPageStyle['italic'] += (($aMarkupStyle['italic'] === true) ? 1 : 0);
				$aPageStyle['underline'] += (($aMarkupStyle['underline'] === true) ? 1 : 0);
				$aPageStyle['strikethrough'] += (($aMarkupStyle['strikethrough'] === true) ? 1 : 0);
			}
		}
		elseif(preg_match('/^([<][\\/][a-zA-Z0-9:\\-\\.]+[>])/', $sStringWithTag)) // Styling end (example: '</tag>')
		{
			$sMarkupTag = strtolower(substr($sStringWithTag, 0, strpos($sStringWithTag, '>') + 1));
			$sMarkupName = substr($sMarkupTag, 2, -1);
			$iMarkupLength = strlen($sMarkupTag);

			// Restore styling to previous $aPageStyle
			$iMatch = null;

			// Find last match in $aMarkupStack
			foreach($this->aMarkupStack as $i => $a)
			{
				if($a['name'] === $sMarkupName)
				{
					$iMatch = $i;
				}
			}

			// Apply previous styling
			if(!is_null($iMatch) && !empty($this->aMarkupStack[$i]))
			{
				$aPageStyle = $this->aMarkupStack[$i]['style'];

				while(!empty($this->aMarkupStack[$i]))
				{
					array_pop($this->aMarkupStack);
				}
			}
		}

		if($iMarkupLength)
		{
			return [
				'length' => $iMarkupLength, // String length of the tag
				'name' => $sMarkupName, // tag
				'style' => $aPageStyle, // PageStyle after MarkupStyle was applied
				'tag' => $sMarkupTag, // <tag> or </tag>
			];
		}

		return false;
	}


	public function getImageData($sFilePath)
	{
		$aImageData = null;

		if(is_file($sFilePath))
		{
			$aFilePath = explode('.', $sFilePath);
			$sType = strtolower(array_pop($aFilePath));

			if(in_array($sType, ['gif', 'jpg', 'jpeg', 'png', 'webp']))
			{
				$sParseFunction = '_parse' . $sType;

				if($sType === 'jpeg')
				{
					$sParseFunction = '_parsejpg';
				}

				$aImageData = $this->$sParseFunction($sFilePath);
			}
		}

		return $aImageData;
	}

	public function drawImage($sFilePath, $x = null, $y = null, $w = null, $h = null, $iAnchorId = null)
	{
		$this->_doAutoPage();
		$bUsePageFlow = ($y === null);

		$x = static::toSize($x);
		$y = static::toSize($y);
		$w = static::toSize($w);
		$h = static::toSize($h);

		if(empty($this->aPdfImages[$sFilePath]))
		{
			if($aImageData = $this->getImageData($sFilePath))
			{
				$aImageData['i'] = count($this->aPdfImages) + 1;
				$this->aPdfImages[$sFilePath] = $aImageData;
			}
			else
			{
				$this->setError('Cannot load image: ' . $sFilePath, __FILE__, __LINE__);
			}
		}
		else
		{
			$aImageData = $this->aPdfImages[$sFilePath];
		}


		// Automatic width and height calculation if needed
		if(($w === null) && ($h === null))
		{
			$w = $aImageData['w'];
			$h = $aImageData['h'];
		}
		elseif($w === null)
		{
			$w = $h * $aImageData['w'] / $aImageData['h'];
		}
		elseif($h === null)
		{
			$h = $w * $aImageData['h'] / $aImageData['w'];
		}

		// Flowing mode
		if($y === null)
		{
			$this->_doAutoBreak($this->getX(), $this->getY() + $h);
			$y = $this->getY();
		}

		if($x === null)
		{
			$x = $this->fPageX;
		}

		$this->_out(sprintf('q %.2F 0 0 %.2F %.2F %.2F cm /I%d Do Q',$w,$h,$x,($this->fPageHeight-($y+$h)),$aImageData['i']));

		if($iAnchorId !== null)
		{
			$this->drawLink($x,$y,$w,$h,$iAnchorId);
		}

		if($bUsePageFlow)
		{
			$this->setY($y + $h);
		}
	}

	// Get current page width
	public function getPageWidth()
	{
		return $this->fPageWidth;
	}

	// Get current page height
	public function getPageHeight()
	{
		return $this->fPageHeight;
	}

	// Get x position
	public function getX()
	{
		return $this->fPageX;
	}

	// Set x position
	public function setX($x)
	{
		$x = static::toSize($x);

		if(is_numeric($x))
		{
			if($x >= 0)
			{
				$this->fPageX = $x;
			}
			else
			{
				$this->fPageX = $this->fPageWidth + $x;
			}
		}
	}

	// Get y position
	public function getY()
	{
		return $this->fPageY;
	}

	// Set y position and optionally reset x
	public function setY($y)
	{
		$y = static::toSize($y);

		if(is_numeric($y))
		{
			if($y >= 0)
			{
				$this->fPageY = $y;
			}
			else
			{
				$this->fPageY = $this->fPageHeight + $y;
			}
		}
	}

	// Set x and y positions
	public function setXY($x, $y)
	{
		$this->setX($x);
		$this->setY($y);
	}





	private function _applyMarkup($sMarkupTag)
	{
		$sMarkupName = preg_replace('/[^a-z0-9:\\-\\.]/', '', strtolower($sMarkupTag));

		if(substr($sMarkupTag, 0, 2) === '</') // End Markup
		{
			// Restore styling to previous $aPageStyle
			$iMarkupIndex = null;

			// Find last match in $aMarkupStack
			foreach($this->aMarkupStack as $i => $a)
			{
				if($a['name'] == $sMarkupName)
				{
					$iMarkupIndex = $i;
				}
			}

			// Apply previous styling
			if($iMarkupIndex !== null)
			{
				$aPageStyle = $this->aMarkupStack[$iMarkupIndex]['style'];

				while(!empty($this->aMarkupStack[$iMarkupIndex]))
				{
					array_pop($this->aMarkupStack);
				}

				$this->setPageStyle($aPageStyle);
			}
		}
		else // Start Markup
		{
			$this->aMarkupStack[] = ['name' => $sMarkupName, 'style' => $this->getPageStyle()];

			if(!empty($this->aMarkupTags[$sMarkupName]))
			{
				$this->setPageStyle($this->aMarkupTags[$sMarkupName]['style']);
			}
		}
	}

	private function _calculateAlignment($sAlign, $fMaxLineWidth, $aWords, $iWordIndex = 0)
	{
		if($sAlign == 'L')
		{
			return 0.0;
		}

		$fLineWidth = 0.0;
		$aSpace = null;

		while(!empty($aWords[$iWordIndex]))
		{
			if($aWords[$iWordIndex]['type'] === 'linefeed')
			{
				break;
			}
			elseif($aWords[$iWordIndex]['type'] === 'space')
			{
				$aSpace = $aWords[$iWordIndex];
			}
			elseif($aWords[$iWordIndex]['type'] === 'text')
			{
				if(($fLineWidth + ($aSpace ? $aSpace['width'] : 0) + $aWords[$iWordIndex]['width']) < $fMaxLineWidth)
				{
					$fLineWidth += ($aSpace ? $aSpace['width'] : 0) + $aWords[$iWordIndex]['width'];
					$aSpace = null;
				}
				else
				{
					break;
				}
			}

			$iWordIndex++;
		}

		if($sAlign == 'C')
		{
			return ($fMaxLineWidth - $fLineWidth) / 2;
		}
		elseif($sAlign == 'R')
		{
			return ($fMaxLineWidth - $fLineWidth);
		}
	}

	public function drawCell($aCell, $x = null, $y = null)
	{
		return $this->drawCells([$aCell], $x, $y);
	}

	public function drawTable($aRows, $x = null, $y = null)
	{
		$bResult = false;
		$bUsePageFlow = ($y === null);

		foreach($aRows as $aCells)
		{
			if(!$bUsePageFlow && $bResult)
			{
				$y += $aCells[0]['outerheight'];
			}

			$bResult = $this->drawCells($aCells, $x, $y);
		}

		return $bResult;
	}

	public function drawCells($aCells, $x = null, $y = null)
	{
		$x = static::toSize($x);
		$y = static::toSize($y);

		$this->_doAutoPage();
		$bResult = false;

		$bUsePageFlow = ($y === null);

		// Cache page/style settings
		$fPageX = $this->getX();
		$fPageY = $this->getY();
		$aPageStyle = $this->getPageStyle();

		if(is_numeric($x))
		{
			$this->setX($x);
		}

		if(is_numeric($y))
		{
			$this->setY($y);
		}

		if($aCells = $this->_parseCells($aCells))
		{
			// Check for AutoPageBreak
			if($bUsePageFlow)
			{
				$this->_doAutoBreak($this->getX(), $this->getY() + $aCells[0]['outerheight']);
				$fPageY = $this->getY();

				if(is_numeric($x))
				{
					$this->setX($x);
				}
			}

			$bResult = $this->_drawCells($aCells);

			// Restore page/style settings
			$this->setX($fPageX);
			$this->setY($fPageY + ($bUsePageFlow ? $aCells[0]['outerheight'] : 0));
			$this->setPageStyle($aPageStyle);
		}

		return $bResult;
	}

	private function _drawCells($aCells)
	{
		$bResult = false;
		$fLeft = $this->getX();
		$fTop = $this->getY();

		// Draw borders & backgrounds..
		foreach($aCells as $aCell)
		{
			if($aCell['background'] || $aCell['border'])
			{
				// Cache PageStyle
				$aPageStyle = $this->getPageStyle();

				// Set CellStyle
				$this->setPageStyle($aCell);

				if($aCell['background'])
				{
					$bResult = true;
					$this->drawRect($fLeft, $fTop, $aCell['outerwidth'], $aCell['outerheight'], 'F');
				}

				if($aCell['border'])
				{
					if(strpos($aCell['border'], 'L') !== false)
					{
						$bResult = true;
						$this->drawLine($fLeft, $fTop, 0, $aCell['outerheight']);
					}

					if(strpos($aCell['border'], 'R') !== false)
					{
						$bResult = true;
						$this->drawLine($fLeft + $aCell['outerwidth'], $fTop, 0, $aCell['outerheight']);
					}

					if(strpos($aCell['border'], 'T') !== false)
					{
						$bResult = true;
						$this->drawLine($fLeft, $fTop, $aCell['outerwidth'], 0);
					}

					if(strpos($aCell['border'], 'B') !== false)
					{
						$bResult = true;
						$this->drawLine($fLeft, $fTop + $aCell['outerheight'], $aCell['outerwidth'], 0);
					}
				}

				// Restore PageStyle
				$this->setPageStyle($aPageStyle);
			}

			$fLeft += $aCell['width'];
		}

		// Draw content..
		$fLeft = $this->getX();

		foreach($aCells as $aCell)
		{
			if($aCell['content'])
			{
				$bResult = true;

				// Cache PageStyle
				$aPageStyle = $this->getPageStyle();

				// Set CellStyle
				$this->setPageStyle($aCell);

				$this->setXY($fLeft + $aCell['padding'], $fTop + $aCell['padding']);
				$this->drawContent($aCell['content'], $aCell['innerwidth'], $aCell['align']);
				$fLeft += $aCell['outerwidth'];

				// Restore PageStyle
				$this->setPageStyle($aPageStyle);
			}
		}

		// Set XY
		$this->fPageY += $aCells[0]['height'];

		return $bResult;
	}

	// Draw content at the current PageOffset using the current PageStyle
	public function drawContent($aWords, $fMaxLineWidth = null, $sAlign = null)
	{
		$fMaxLineWidth = static::toSize($fMaxLineWidth);

		$this->_doAutoPage();

		// Get cell width
		if($aWords)
		{
			if(is_array($aWords))
			{
				$aWords = $aWords;
			}
			elseif(is_string($aWords))
			{
				$aWords = $this->_splitWords($aWords);
			}
			elseif(is_numeric($aWords))
			{
				$aWords = $this->_splitWords(strval($aWords));
			}
			else
			{
				return false;
			}

			$sAlign = (is_string($sAlign) ? strtoupper(substr(strval($sAlign), 0, 1)) : 'L');
			$sAlign = (in_array($sAlign, ['L', 'C', 'R']) ? $sAlign : 'L');

// echo "\r\n<br>'" . $sAlign . "' | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
// print_r($aWords);

			$fMaxLineWidth = ($fMaxLineWidth ?: ($this->fPageWidth - $this->fPageX - $this->fPageMarginRight));
			$fLineWidth = 0.00;
			$aSpace = null;

			$fLeft = $this->getX();
			$fTop = $this->getY();

			$this->fPageX += static::_calculateAlignment($sAlign, $fMaxLineWidth, $aWords);

			foreach($aWords as $iWordIndex => $aWord)
			{
				if($aWord)
				{
					if($aWord['type'] == 'markup')
					{
						$this->_applyMarkup($aWord['value']);
					}
					elseif($aWord['type'] == 'linefeed')
					{
						$fLineWidth = 0.00;
						$aSpace = null;

						$this->fPageX = $fLeft + static::_calculateAlignment($sAlign, $fMaxLineWidth, $aWords, $iWordIndex + 1);
						$this->fPageY += $this->aPageStyle['lineheight'];
					}
					elseif($aWord['type'] == 'space')
					{
						$aSpace = $aWord;
					}
					elseif($aWord['type'] == 'text')
					{
						if(($fLineWidth == 0) || (($fLineWidth + ($aSpace ? $aSpace['width'] : 0) + $aWord['width']) < $fMaxLineWidth))
						{
							if($fLineWidth <= 0)
							{
								$this->fPageX = $fLeft + static::_calculateAlignment($sAlign, $fMaxLineWidth, $aWords, $iWordIndex);
							}
							elseif($aSpace) // Add space
							{
								$fLineWidth += $aSpace['width'];
								$this->fPageX += $aSpace['width'];
							}

							// Draw text
							$this->_drawContent($aWord['value']);

							$fLineWidth += $aWord['width'];
							$this->fPageX += $aWord['width'];
						}
						else
						{
							$this->fPageX = $fLeft + static::_calculateAlignment($sAlign, $fMaxLineWidth, $aWords, $iWordIndex);
							$this->fPageY += $this->aPageStyle['lineheight'];

							// Check for AutoPageBreak
							$this->_doAutoBreak($this->fPageX, $this->fPageY);

							$this->_drawContent($aWord['value']);

							$fLineWidth = $aWord['width'];
							$this->fPageX += $aWord['width'];
						}

						$aSpace = null;
					}
				}
			}

			$this->fPageX = $fLeft;
			$this->fPageY += $this->aPageStyle['lineheight'];
		}

		$this->_resetMarkup();
	}

	private function _doAutoBreak($x = null, $y = null, $h = null)
	{
		$bAutoBreak = false;

		if(!$this->bDrawHeader && !$this->bDrawFooter)
		{
			if($x === null)
			{
				$x = $this->fPageMarginLeft;
			}
			elseif($x === false)
			{
				$x = $this->getX();
			}

			if($y === null)
			{
				$y = $this->getY();
			}

			if($h === null)
			{
				$bAutoBreak = ($y > $this->fPageAutoBreakTrigger);
			}
			else
			{
				$bAutoBreak = (($y + $h) > $this->fPageAutoBreakTrigger);
			}

			if($bAutoBreak)
			{
				$this->addPage($this->sPageSize, $this->sPageOrientation, $this->iPageRotation);

				$this->setX($x);
				$this->setY($this->fPageMarginTop);
			}
		}

		return $bAutoBreak;
	}

	private function _doAutoPage()
	{
		if($this->iPageState === 0) // No page was created
		{
			$this->addPage();
		}
	}

	private function _drawContent($sString)
	{
		if($sString !== '')
		{
			$this->_setFontFamily();
			$this->_setFontSize();
			$this->_setLineHeight();
			$this->_setTextColor();

			$s = '';

			if($this->aPdfStyle['color'] && ($this->aPageStyle['textcolor'] != $this->aPdfStyle['color']))
			{
				$s .= 'q ' . $this->aPageStyle['textcolor'] . ' ';
			}
			else
			{
				$this->_setTextColor();
			}

			// If multibyte, Tw has no effect - do word spacing using an adjustment before each space
			$sWord = '(' . $this->_escape(static::toUtf16($sString)) . ')';

			foreach(static::toCodePoints($sString) as $iCodePoint)
			{
				$this->aPdfFont['subset'][$iCodePoint] = $iCodePoint;
			}

			$s .= sprintf('BT %.2F %.2F Td %s Tj ET', $this->fPageX, ($this->fPageHeight - ($this->fPageY + (0.5 * $this->aPdfStyle['lineheight']) + (0.3 * $this->aPdfStyle['fontsize']))), $sWord);

			if($this->aPageStyle['underline'] > 0)
			{
				$s .= ' ' . $this->_doUnderline($this->fPageX, $this->fPageY + (0.5 * $this->aPdfStyle['lineheight']) + (0.3 * $this->aPdfStyle['fontsize']), $sString);
			}

			if($this->aPageStyle['strikethrough'] > 0)
			{
				$s .= ' ' . $this->_doUnderline($this->fPageX, $this->fPageY + (0.5 * $this->aPdfStyle['lineheight']) - 1, $sString);
			}

			if($this->aPageStyle['textcolor'] != $this->aPdfStyle['color'])
			{
				$s .= ' Q';
			}

			// if($iAnchorId !== null)
			// {
				// $this->drawLink($this->fPageX + $dx, $this->fPageY + 0.5 * $h - 0.5 * $this->aPdfStyle['fontsize'], $this->getStringWidth($sString), $this->aPdfStyle['fontsize'], $iAnchorId);
			// }
		}

		if($s)
		{
			$this->_out($s);
		}
	}

	public function getLineCount($aWords, $fCellInnerWidth)
	{
		$iLineCount = 1;
		$fLineWidth = 0.0;
		$aSpace = null;

		if(!is_array($aWords))
		{
			$aWords = $this->_splitWords($aWords);
		}

		foreach($aWords as $aWord)
		{
			if($aWord['type'] === 'linefeed')
			{
				$fLineWidth = 0.0;
				$iLineCount++;
			}
			elseif($aWord['type'] === 'space')
			{
				$aSpace = $aWord;
			}
			elseif($aWord['type'] === 'text')
			{
				if(($fLineWidth == 0) || (($fLineWidth + ($aSpace ? $aSpace['width'] : 0) + $aWord['width']) < $fCellInnerWidth))
				{
					if($aSpace)
					{
						$fLineWidth += $aSpace['width'];
					}

					$fLineWidth += $aWord['width'];
				}
				else
				{
					$fLineWidth = $aWord['width'];
					$iLineCount++;
				}

				$aSpace = null;
			}
		}

		return $iLineCount;
	}

	private function _parseCells($aCells)
	{
		$fAvailablePageWidth = $this->fPageWidth - $this->fPageX - $this->fPageMarginRight;
		$fAutoHeight = 0;
		$iAutoWidthCount = 0;
		$fAutoWidth = 10;
		$aPageStyle = $this->getPageStyle();
		$fUsedWidth = 0;

		// Detect cell background/border/height/padding/text/width
		foreach($aCells as &$aCell)
		{
			$aCell = array_merge([
				'align' => null,
				'bold' => null,
				'drawcolor' => null,
				'drawsize' => null,
				'fillcolor' => null,
				'fontcode' => null,
				'fontfamily' => null,
				'fontsize' => null,
				'italic' => null,
				'lineheight' => null,
				'strikethrough' => null,
				'textcolor' => null,
				'underline' => null,
			], $aCell);

			// Patch CellStyle
			if(empty($aCell['drawcolor']) || !preg_match('/^[#][a-zA-Z0-9]{6,6}$/', $aCell['drawcolor']))
			{
				$aCell['drawcolor'] = null;
			}
			elseif(!array_key_exists('border', $aCell) || is_null($aCell['border'])) // Enable border when drawcolor was set
			{
				$aCell['border'] = 'TRBL';
			}

			if(empty($aCell['drawsize']) || !static::isSize($aCell['drawsize']))
			{
				$aCell['drawsize'] = null;
			}
			else
			{
				$aCell['drawsize'] = static::toSize($aCell['drawsize']);
			}

			if(empty($aCell['fillcolor']) || !preg_match('/^[#][a-zA-Z0-9]{6,6}$/', $aCell['fillcolor']))
			{
				$aCell['fillcolor'] = null;
			}
			elseif(!array_key_exists('background', $aCell) || is_null($aCell['background'])) // Enable background when fillcolor was set
			{
				$aCell['background'] = true;
			}

			if(!array_key_exists('height', $aCell) || !static::isSize($aCell['height']) || (static::toSize($aCell['height']) < 1))
			{
				$aCell['height'] = 0;
			}
			else
			{
				$aCell['height'] = static::toSize($aCell['height']);
			}

			if(!array_key_exists('linecount', $aCell) || !is_numeric($aCell['linecount']) || ($aCell['linecount'] < 1))
			{
				$aCell['linecount'] = 0;
			}

			if(!array_key_exists('lineheight', $aCell) || !static::isSize($aCell['lineheight']) || (static::toSize($aCell['lineheight']) < 5))
			{
				$aCell['lineheight'] = null;
			}
			else
			{
				$aCell['lineheight'] = static::toSize($aCell['lineheight']);
			}

			if(!array_key_exists('padding', $aCell) || !static::isSize($aCell['padding']) || (static::toSize($aCell['padding']) < 0))
			{
				$aCell['padding'] = $this->fPageMarginCell;
			}
			else
			{
				$aCell['padding'] = static::toSize($aCell['padding']);
			}

			if(empty($aCell['background']))
			{
				$aCell['background'] = false;
			}

			if(empty($aCell['border']))
			{
				$aCell['border'] = '';
			}
			elseif(!is_string($aCell['border']))
			{
				$aCell['border'] = 'TRBL'; // Top Right Bottom Left
			}

			if($aCell['border'] && $aCell['padding'])
			{
				$aCell['padding'] -= ($aCell['drawsize'] ?? $this->aPageStyle['drawsize']);
			}

			if(empty($aCell['textcolor']) || !preg_match('/^[#][a-zA-Z0-9]{6,6}$/', $aCell['textcolor']))
			{
				$aCell['textcolor'] = null;
			}

			if(!array_key_exists('bold', $aCell))
			{
				$aCell['bold'] = null;
			}

			if(!array_key_exists('italic', $aCell))
			{
				$aCell['italic'] = null;
			}

			if(!array_key_exists('underline', $aCell))
			{
				$aCell['underline'] = null;
			}

			if(!array_key_exists('strikethrough', $aCell))
			{
				$aCell['strikethrough'] = null;
			}

			if(!array_key_exists('content', $aCell))
			{
				$aCell['content'] = [];
			}
			elseif(is_numeric($aCell['content']))
			{
				$this->setPageStyle($aCell);
				$aCell['content'] = $this->_splitWords(strval($aCell['content']));
				$this->setPageStyle($aPageStyle);
			}
			elseif(is_string($aCell['content']))
			{
				$this->setPageStyle($aCell);
				$aCell['content'] = $this->_splitWords($aCell['content']);
				$this->setPageStyle($aPageStyle);
			}
			elseif(is_array($aCell['content']))
			{
				// $aCell['content'] = $aCell['content'];
			}
			else
			{
				$aCell['content'] = [];
			}
		}

		// Find AutoCellWidth
		foreach($aCells as &$aCell)
		{
			if(empty($aCell['width']) || !static::isSize($aCell['width']) || (static::toSize($aCell['width']) < 5))
			{
				$aCell['width'] = 0;
				$iAutoWidthCount++;
			}
			else
			{
				$aCell['width'] = static::toSize($aCell['width']);
				$fUsedWidth += $aCell['width'];
			}
		}

		// Calculate AutoCellWidth
		if($iAutoWidthCount)
		{
			$fAutoWidth = (($fAvailablePageWidth - $fUsedWidth) / $iAutoWidthCount);

			if($fAutoWidth < 5)
			{
				$fAutoWidth = 5;
			}
		}

		// Set AutoCellWidth
		foreach($aCells as &$aCell)
		{
			if($aCell['width'] === 0)
			{
				$aCell['width'] = $fAutoWidth;
			}

			$aCell['innerwidth'] = $aCell['width'] - $aCell['padding'] - $aCell['padding'];
			$aCell['outerwidth'] = $aCell['width'];
		}

		// Find AutoCellHeight
		foreach($aCells as &$aCell)
		{
			if(empty($aCell['linecount']))
			{
				$aCell['linecount'] = $this->getLineCount($aCell['content'], $aCell['innerwidth']);
			}

			if($aCell['linecount'])
			{
				$fHeight = $aCell['linecount'] * ($aCell['lineheight'] ?: $this->aPageStyle['lineheight']);

				if($aCell['height'] < $fHeight)
				{
					$aCell['height'] = $fHeight;
				}
			}

			if($aCell['height'] > $fAutoHeight)
			{
				$fAutoHeight = $aCell['height'];
			}
		}

		// Update all cells to AutoCellHeight
		foreach($aCells as &$aCell)
		{
			$aCell['innerheight'] = $fAutoHeight;
			$aCell['outerheight'] = $fAutoHeight + $aCell['padding'] + $aCell['padding'];
			$aCell['height'] = $aCell['outerheight'];

			ksort($aCell);
		}

		$this->setPageStyle($aPageStyle);
		return $aCells;
	}

	private function _resetMarkup()
	{
		if($this->aMarkupStack)
		{
			$this->setPageStyle($this->aMarkupStack[0]['style']);
			$this->aMarkupStack = [];
		}
	}

	private function _splitWords($sText)
	{
		if(is_array($sText))
		{
			return $sText;
		}

		$sString = str_replace(["\r", "\t", '<br />', '<br/>', '</br>'], ['', ' ', '<br>', '<br>', '<br>'], trim($sText));

		if(strpos($sString, '<br>') !== false)
		{
			$sString = str_replace("\n", ' ', $sString);
			$sString = str_replace('<br>', "\n", $sString);
			$sString = html_entity_decode($sString);
			$sString = trim($sString);
		}

		$iStringLength = mb_strlen($sString, 'utf-8');

		$aWords = [];
		$sWord = '';
		$fWordWidth = 0;
		$fSpaceWidth = $this->getStringWidth(' ');

		for($i = 0; $i < $iStringLength; $i++)
		{
			$sChar = mb_substr($sString, $i, 1, 'utf-8');

			if(($sChar === "\n") || ($sChar === " "))
			{
				if($fWordWidth > 0)
				{
					$aWords[] = ['type' => 'text', 'value' => $sWord, 'width' => $fWordWidth];

					$sWord = '';
					$fWordWidth = 0.00;
				}

				$aWords[] = ['type' => (($sChar === "\n") ? 'linefeed' : 'space'), 'value' => $sChar, 'width' => ($sChar === "\n") ? 0 : $fSpaceWidth];
				continue;
			}
			elseif($sChar === "<")
			{
				$sStringWithTag = mb_substr($sString, $i, 20, 'utf-8');

				if($a = $this->_detectMarkupStyle($sStringWithTag))
				{
					if($fWordWidth > 0)
					{
						$aWords[] = ['type' => 'text', 'value' => $sWord, 'width' => $fWordWidth];

						$sWord = '';
						$fWordWidth = 0.00;
					}

					$aWords[] = ['type' => 'markup', 'value' => $a['tag'], 'width' => 0];

					$i += $a['length'] - 1;

					$this->setPageStyle($a['style']);

					$fSpaceWidth = $this->getStringWidth(' ');
					continue;
				}
			}

			$fWordWidth += $this->getStringWidth($sChar);
			$sWord .= $sChar;
		}

		if($fWordWidth > 0)
		{
			$aWords[] = ['type' => 'text', 'value' => $sWord, 'width' => $fWordWidth];
		}

		$this->_resetMarkup();

		return $aWords;
	}








	function _output($dest='', $name='', $isUTF8=false)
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
				echo $this->sPdfData;
				break;
			case 'D':
				// Download file
				$this->_checkoutput();
				header('Content-Type: application/pdf');
				header('Content-Disposition: attachment; filename=' . $name);
				header('Cache-Control: private, max-age=0, must-revalidate');
				header('Pragma: public');
				echo $this->sPdfData;
				break;
			case 'F':
				// Save to local file
				if(!file_put_contents($name,$this->sPdfData))
					$this->setError('Unable to create output file: '.$name, __FILE__, __LINE__);
				break;
			case 'S':
				// Return as a string
				return $this->sPdfData;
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

	protected function _beginpage($sPageOrientation, $sPageSize, $iPageRotation)
	{
		$this->iPageIndex++;
		$this->aPdfPages[$this->iPageIndex] = '';
		$this->aPdfLinks[$this->iPageIndex] = [];
		$this->iPageState = 2;
		$this->fPageX = $this->fPageMarginLeft;
		$this->fPageY = $this->fPageMarginTop;

		if(!$sPageOrientation)
		{
			$sPageOrientation = $this->sDefaultPageOrientation;
		}
		else
		{
			$sPageOrientation = strtoupper($sPageOrientation[0]);
		}

		$this->sPageSize = ($sPageSize ?: $this->sDefaultPageSize);
		$aPageSize = $this->_getPageSize($this->sPageSize);

		// New size or orientation
		if(($sPageOrientation != $this->sPageOrientation) || ($aPageSize[0] != $this->fPageWidth) || ($aPageSize[1] != $this->fPageHeight))
		{
			if($sPageOrientation == 'P')
			{
				$this->sPageOrientation = 'P';
				$this->fPageWidth = $aPageSize[0];
				$this->fPageHeight = $aPageSize[1];
			}
			else
			{
				$this->sPageOrientation = 'L';
				$this->fPageWidth = $aPageSize[1];
				$this->fPageHeight = $aPageSize[0];
			}

			$this->fPageAutoBreakTrigger = $this->fPageHeight - $this->fPageAutoBreakMargin;
		}

// echo "\r\n<br>DEBUG | FILE: " . basename(__FILE__) . ", LINE: " . __LINE__ . "<br>\r\n";
// print_r([$this->fPageWidth, $this->fPageHeight, $this->fPageWidth, $this->fPageHeight]);
// exit;

		// if(($sPageOrientation != $this->sDefaultPageOrientation) || ($aPageSize[0] != $this->aDefaultPageSize[0]) || ($aPageSize[1] != $this->aDefaultPageSize[1]))
		{
			$this->aPageInfo[$this->iPageIndex]['size'] = [$this->fPageWidth, $this->fPageHeight];
		}

		if($iPageRotation != 0)
		{
			if(($iPageRotation % 90) !== 0)
			{
				$this->setError('Incorrect rotation value: '. $iPageRotation, __FILE__, __LINE__);
			}

			$this->aPageInfo[$this->iPageIndex]['rotation'] = $iPageRotation;
		}

		$this->iPageRotation = $iPageRotation;
	}

	protected function _loadfont($sFontFile)
	{
		// Load a font definition file from the font directory
		if((strpos($sFontFile, '/') !== false) || (strpos($sFontFile, '\\') !== false))
		{
			$this->setError('Incorrect font definition file name: '. $sFontFile, __FILE__, __LINE__);
		}

		include($this->sFontFolder . $sFontFile);

		if(!isset($name))
		{
			$this->setError('Could not include font definition file', __FILE__, __LINE__);
		}

		if(isset($enc))
		{
			$enc = strtolower($enc);
		}

		if(!isset($subsetted))
		{
			$subsetted = false;
		}

		return get_defined_vars();
	}

	protected function _escape($sString)
	{
		return str_replace(['\\', '(',')', "\r"], ['\\\\', '\\(', '\\)', '\\r'], $sString);
	}

	protected function _textstring($sString)
	{
		// Format a text string
		if(!$this->_isAscii($sString))
		{
			$sString = static::toUtf16($sString, true);
		}

		return '(' . $this->_escape($sString) . ')';
	}

	protected function _doUnderline($x, $y, $sString)
	{
		// Underline text
		$up = $this->aPdfFont['up'];
		$ut = $this->aPdfFont['ut'];
		$fStringWidth = $this->getStringWidth($sString);

		return sprintf('%.2F %.2F %.2F %.2F re f', $x, ($this->fPageHeight - ($y - $up / 1000 * $this->aPageStyle['fontsize'])), $fStringWidth, -$ut / 1000 * $this->aPageStyle['fontsize']);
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
		return strlen($this->sPdfData);
	}

	protected function _newobj($n = null)
	{
		// Begin a new object
		if($n === null)
		{
			$n = ++$this->iObjectIndex;
		}

		$this->aPdfObjects[$n] = $this->_getOffset();
		$this->_put($n . ' 0 obj');
	}

	protected function _putstream($data)
	{
		$this->_put('stream');
		$this->_put($data);
		$this->_put('endstream');
	}

	protected function _putstreamobject($sData)
	{
		$sEntries = '';

		if($this->bPdfCompress)
		{
			$sEntries .= '/Filter /FlateDecode ';
			$sData = gzcompress($sData);
		}

		$sEntries .= '/Length ' . strlen($sData);
		$this->_newobj();
		$this->_put('<<' . $sEntries . '>>');
		$this->_putstream($sData);
		$this->_put('endobj');
	}

	protected function _putlinks($n)
	{
		foreach($this->aPdfLinks[$n] as $pl)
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
					$h = ($this->sDefaultPageOrientation == 'P') ? $this->aDefaultPageSize[1] : $this->aDefaultPageSize[0];
				$s .= sprintf('/Dest [%d 0 R /XYZ 0 %.2F null]>>',$this->aPageInfo[$l[0]]['n'],$h-$l[1]);
			}
			$this->_put($s);
			$this->_put('endobj');
		}
	}

	protected function _putpage($iPageIndex)
	{
		$this->_newobj();

		$this->_put('<</Type /Page', false);
		$this->_put('/Parent 1 0 R', false);

		if(isset($this->aPageInfo[$iPageIndex]['size']))
		{
			$this->_put(sprintf('/MediaBox [0 0 %.2F %.2F]', $this->aPageInfo[$iPageIndex]['size'][0], $this->aPageInfo[$iPageIndex]['size'][1]), false);
		}

		if(isset($this->aPageInfo[$iPageIndex]['rotation']))
		{
			$this->_put('/Rotate '.$this->aPageInfo[$iPageIndex]['rotation'], false);
		}

		$this->_put('/Resources 2 0 R', false);

		if(!empty($this->aPdfLinks[$iPageIndex]))
		{
			$s = '/Annots [';

			foreach($this->aPdfLinks[$iPageIndex] as $pl)
			{
				$s .= $pl[5].' 0 R ';
			}

			$s .= ']';
			$this->_put($s, false);
		}

		if($this->bTransparancy)
		{
			$this->_put('/Group <</Type /Group /S /Transparency /CS /DeviceRGB>>', false);
		}

		$this->_put('/Contents '.($this->iObjectIndex+1).' 0 R>>');
		$this->_put('endobj');


		// Search/Replace page numbers
		$this->aPdfPages[$iPageIndex] = str_replace([static::toUtf16('{pdf.page}'), static::toUtf16('{pdf.pages}')], [static::toUtf16($iPageIndex), sizeof($this->aPdfPages)], $this->aPdfPages[$iPageIndex]);

		$this->_putstreamobject($this->aPdfPages[$iPageIndex]);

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
			foreach($this->aPdfLinks[$i] as &$pl)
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
		$this->_put(sprintf('/MediaBox [0 0 %.2F %.2F]',$w,$h));
		$this->_put('>>');
		$this->_put('endobj');
	}

	protected function _putfonts()
	{
		foreach($this->aPdfFontFiles as $file=>$info)
		{
			if (!isset($info['type']) || $info['type']!='TTF') {
				// Font file embedding
				$this->_newobj();
				$this->aPdfFontFiles[$file]['n'] = $this->iObjectIndex;
				$font = file_get_contents($this->sFontFolder.$file,true);
				if(!$font)
					$this->setError('Font file not found: '.$file, __FILE__, __LINE__);
				$bCompressed = (substr($file,-2) == '.z');
				if(!$bCompressed && isset($info['length2']))
					$font = substr($font,6,$info['length1']).substr($font,6+$info['length1']+6,$info['length2']);
				$this->_put('<</Length '.strlen($font), false);
				if($bCompressed)
					$this->_put('/Filter /FlateDecode', false);
				$this->_put('/Length1 '.$info['length1'], false);
				if(isset($info['length2']))
					$this->_put('/Length2 '.$info['length2'].' /Length3 0', false);
				$this->_put('>>');
				$this->_putstream($font);
				$this->_put('endobj');
			}
		}
		foreach($this->aPdfFonts as $k=>$font)
		{
			// Encoding
			if(isset($font['diff']))
			{
				if(!isset($this->aPdfEncodings[$font['enc']]))
				{
					$this->_newobj();
					$this->_put('<</Type /Encoding /BaseEncoding /WinAnsiEncoding /Differences ['.$font['diff'].']>>');
					$this->_put('endobj');
					$this->aPdfEncodings[$font['enc']] = $this->iObjectIndex;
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
				$this->aPdfFonts[$k]['n'] = $this->iObjectIndex+1;
				$this->_newobj();
				$this->_put('<</Type /Font', false);
				$this->_put('/BaseFont /'.$name, false);
				$this->_put('/Subtype /Type1', false);
				if($name!='Symbol' && $name!='ZapfDingbats')
					$this->_put('/Encoding /WinAnsiEncoding', false);
				if(isset($font['uv']))
					$this->_put('/ToUnicode '.$this->aCharacterMaps[$cmapkey].' 0 R', false);
				$this->_put('>>');
				$this->_put('endobj');
			}
			elseif($type == 'Type1' || $type == 'TrueType')
			{
				// Additional Type1 or TrueType/OpenType font
				if(isset($font['subsetted']) && $font['subsetted'])
					$name = 'AAAAAA+'.$name;
				$this->aPdfFonts[$k]['n'] = $this->iObjectIndex+1;
				$this->_newobj();
				$this->_put('<</Type /Font', false);
				$this->_put('/BaseFont /'.$name, false);
				$this->_put('/Subtype /'.$type, false);
				$this->_put('/FirstChar 32 /LastChar 255', false);
				$this->_put('/Widths '.($this->iObjectIndex+1).' 0 R', false);
				$this->_put('/FontDescriptor '.($this->iObjectIndex+2).' 0 R', false);

				if($font['enc'])
				{
					if(isset($font['diff']))
						$this->_put('/Encoding '.$this->aPdfEncodings[$font['enc']].' 0 R', false);
					else
						$this->_put('/Encoding /WinAnsiEncoding', false);
				}

				if(isset($font['uv']))
					$this->_put('/ToUnicode '.$this->aCharacterMaps[$cmapkey].' 0 R', false);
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
					$s .= ' /FontFile'.($type == 'Type1' ? '' : '2').' '.$this->aPdfFontFiles[$font['file']]['n'].' 0 R';
				$this->_put($s.'>>');
				$this->_put('endobj');
			}
			// TrueType embedded SUBSETS or FULL


			else if ($type == 'TTF') {

				$this->aPdfFonts[$k]['n']=$this->iObjectIndex+1;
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
				$this->_put('<</Type /Font', false);
				$this->_put('/Subtype /Type0', false);
				$this->_put('/BaseFont /'.$fontname.'', false);
				$this->_put('/Encoding /Identity-H', false);
				$this->_put('/DescendantFonts ['.($this->iObjectIndex + 1).' 0 R]', false);
				$this->_put('/ToUnicode '.($this->iObjectIndex + 2).' 0 R', false);
				$this->_put('>>');
				$this->_put('endobj');

				// CIDFontType2
				// A CIDFont whose glyph descriptions are based on TrueType font technology
				$this->_newobj();
				$this->_put('<</Type /Font', false);
				$this->_put('/Subtype /CIDFontType2', false);
				$this->_put('/BaseFont /'.$fontname.'', false);
				$this->_put('/CIDSystemInfo '.($this->iObjectIndex + 2).' 0 R', false);
				$this->_put('/FontDescriptor '.($this->iObjectIndex + 3).' 0 R', false);
				if (isset($font['desc']['MissingWidth'])){
					$this->_out('/DW '.$font['desc']['MissingWidth'].'');
				}

				$this->_putTTfontwidths($font, $ttf->maxUni);

				$this->_put('/CIDToGIDMap '.($this->iObjectIndex + 4).' 0 R', false);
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
				$this->_put('<</Length ' . (strlen($toUni)) . '>>');
				$this->_putstream($toUni);
				$this->_put('endobj');

				// CIDSystemInfo dictionary
				$this->_newobj();
				$this->_put('<</Registry (Adobe)', false);
				$this->_put('/Ordering (UCS)', false);
				$this->_put('/Supplement 0', false);
				$this->_put('>>');
				$this->_put('endobj');

				// Font descriptor
				$this->_newobj();
				$this->_put('<</Type /FontDescriptor', false);
				$this->_put('/FontName /'.$fontname, false);
				foreach($font['desc'] as $kd=>$v) {
					if ($kd == 'Flags') { $v = $v | 4; $v = $v & ~32; }	// SYMBOLIC font flag
					$this->_out(' /'.$kd.' '.$v);
				}
				$this->_put('/FontFile2 '.($this->iObjectIndex + 2).' 0 R', false);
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
				$this->_put('<</Length '.strlen($cidtogidmap).'', false);
				$this->_put('/Filter /FlateDecode', false);
				$this->_put('>>');
				$this->_putstream($cidtogidmap);
				$this->_put('endobj');

				//Font file
				$this->_newobj();
				$this->_put('<</Length '.strlen($fontstream), false);
				$this->_put('/Filter /FlateDecode', false);
				$this->_put('/Length1 '.$ttfontsize, false);
				$this->_put('>>');
				$this->_putstream($fontstream);
				$this->_put('endobj');
				unset($ttf);
			}
			else
			{
				// Allow for additional types
				$this->aPdfFonts[$k]['n'] = $this->iObjectIndex+1;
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
		$this->_put('<</Type /XObject', false);
		$this->_put('/Subtype /Image', false);
		$this->_put('/Width '.$info['w'], false);
		$this->_put('/Height '.$info['h'], false);
		if($info['cs'] == 'Indexed')
			$this->_put('/ColorSpace [/Indexed /DeviceRGB '.(strlen($info['pal'])/3-1).' '.($this->iObjectIndex+1).' 0 R]', false);
		else
		{
			$this->_put('/ColorSpace /'.$info['cs'], false);
			if($info['cs'] == 'DeviceCMYK')
				$this->_put('/Decode [1 0 1 0 1 0 1 0]', false);
		}
		$this->_put('/BitsPerComponent '.$info['bpc'], false);
		if(isset($info['f']))
			$this->_put('/Filter /'.$info['f'], false);
		if(isset($info['dp']))
			$this->_put('/DecodeParms <<'.$info['dp'].'>>', false);
		if(isset($info['trns']) && is_array($info['trns']))
		{
			$trns = '';
			for($i=0;$i<count($info['trns']);$i++)
				$trns .= $info['trns'][$i].' '.$info['trns'][$i].' ';
			$this->_put('/Mask ['.$trns.']', false);
		}
		if(isset($info['smask']))
			$this->_put('/SMask '.($this->iObjectIndex+1).' 0 R', false);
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
			$this->_put('/I'.$image['i'].' '.$image['n'].' 0 R', false);
	}

	protected function _putresourcedict()
	{
		$this->_put('/ProcSet [/PDF /Text /ImageB /ImageC /ImageI]');
		$this->_put('/Font <<', false);
		foreach($this->aPdfFonts as $aFont)
			$this->_put('/F'.$aFont['i'].' '.$aFont['n'].' 0 R', false);
		$this->_put('>>', false);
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
		$date = date('YmdHisO', $this->iPdfCreated);
		$this->aPdfMetaData['CreationDate'] = 'D:' . substr($date, 0, -2) . "'" . substr($date, -2) . "'";

		foreach($this->aPdfMetaData as $k => $v)
		{
			$this->_put('/'. $k . ' ' . $this->_textstring($v));
		}
	}

	protected function _putcatalog()
	{
		$n = $this->aPageInfo[1]['n'];
		$this->_put('/Type /Catalog', false);
		$this->_put('/Pages 1 0 R', false);

		if($this->sPdfZoomMode == 'fullpage')
		{
			$this->_put('/OpenAction ['. $n .' 0 R /Fit]', false);
		}
		elseif($this->sPdfZoomMode == 'fullwidth')
		{
			$this->_put('/OpenAction ['. $n .' 0 R /FitH null]', false);
		}
		elseif($this->sPdfZoomMode == 'real')
		{
			$this->_put('/OpenAction ['. $n .' 0 R /XYZ null null 1]', false);
		}
		elseif(!is_string($this->sPdfZoomMode))
		{
			$this->_put('/OpenAction ['. $n .' 0 R /XYZ null null ' . sprintf('%.2F', $this->sPdfZoomMode/100) . ']', false);
		}

		if($this->sPdfLayoutMode == 'single')
		{
			$this->_put('/PageLayout /SinglePage', false);
		}
		elseif($this->sPdfLayoutMode == 'continuous')
		{
			$this->_put('/PageLayout /OneColumn', false);
		}
		elseif($this->sPdfLayoutMode == 'two')
		{
			$this->_put('/PageLayout /TwoColumnLeft', false);
		}
	}

	protected function _putheader()
	{
		$this->_put('%PDF-' . $this->sPdfVersion);
	}

	protected function _puttrailer()
	{
		$this->_put('/Size ' . ($this->iObjectIndex + 1), false);
		$this->_put('/Root ' . $this->iObjectIndex . ' 0 R', false);
		$this->_put('/Info ' . ($this->iObjectIndex - 1) . ' 0 R', false);
	}

	protected function _formatColor($xColor, $sType = 'T')
	{
		$sType = strtoupper(substr($sType, 0, 1));

		if($xColor)
		{
			$aColor = [0, 0, 0];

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

			if(($aColor[0] === $aColor[1]) && ($aColor[0] === $aColor[2]))
			{
				$sColorMode = 'g'; // TextColor or FillColor

				if($sType == 'D')
				{
					$sColorMode = 'G'; // DrawColor
				}

				return sprintf('%.3F ' . $sColorMode, $aColor[0] / 255);
			}

			$sColorMode = 'rg'; // TextColor or FillColor

			if($sType == 'D')
			{
				$sColorMode = 'RG'; // DrawColor
			}

			return sprintf('%.3F %.3F %.3F ' . $sColorMode, $aColor[0] / 255, $aColor[1] / 255, $aColor[2] / 255);
		}
		elseif($sType == 'D')
		{
			return '0 G';
		}

		return '0 g';
	}

	protected function _closeDocument()
	{
		$this->iPdfCreated = time();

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
			$this->_put(sprintf('%010d 00000 n ', $this->aPdfObjects[$i]));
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
			$this->aPdfPages[$this->iPageIndex] .= $s . "\n";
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

	protected function _put($sString, $bNewLine = true)
	{
		$this->sPdfData .= $sString . ($bNewLine ? "\n" : ' ');
	}


	// Set default markups
	public function setMarkups()
	{
		$this->addMarkup('strong', ['bold' => true, 'italic' => true]);
		$this->addMarkup('b', ['bold' => true]);
		$this->addMarkup('i', ['italic' => true]);
		$this->addMarkup('u', ['underline' => true]);
		$this->addMarkup('s', ['strikethrough' => true]);
	}

	public function output($sFileName, $bForceDownload = false)
	{
		$this->_output(($bForceDownload ? 'D' : 'I'), $sFileName);
	}

	public function save($sFilePath)
	{
		$this->_output('F', $sFileName);
	}

}
