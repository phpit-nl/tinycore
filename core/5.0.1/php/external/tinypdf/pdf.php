<?php

include_once(__DIR__ . '/pdfdocument.php');
include_once(__DIR__ . '/pdffont.php');
include_once(__DIR__ . '/pdfhelper.php');
include_once(__DIR__ . '/pdfimage.php');
include_once(__DIR__ . '/pdfpage.php');

class TinyPDF extends TinyPDF_Document
{
	protected $aDefaultPageStyle = [];
	protected $sDefaultPageSize = 'A4';
	protected $sDefaultPageOrientation = 'P';
	protected $aDefaultPageMargins = null;

	protected $aErrors = [];
	protected $aFonts = [];
	protected $aPages = [];
	protected $aStyle = [];

	public function __construct($aDefaultPageStyle, $sDefaultPageSize = 'A4', $sDefaultPageOrientation = 'P', $aDefaultPageMargins = null)
	{
		$this->aDefaultPageStyle = $aDefaultPageStyle;
		$this->sDefaultPageSize = $sDefaultPageSize;
		$this->sDefaultPageOrientation = $sDefaultPageOrientation;
		$this->aDefaultPageMargins = $aDefaultPageMargins;

		$this->addPage();
	}

	public function addFont($sFontName)
	{
		if($oFont = TinyPDF_Font::loadFont($sFontName))
		{
			if(!array_key_exists($oFont->getCode(), $this->aFonts))
			{
				$this->aFonts[$oFont->getCode()] = $oFont;
			}
		}
		else
		{
			$this->setError('Cannot load font: ' . $sFontName, __FILE__, __LINE__);
		}
	}

	public function addPage($aPageStyle = null, $sPageSize = null, $sPageOrientation = null, $aPageMargins = null)
	{
		if($oPage = new TinyPDF_Page($this, ($sPageSize ?? $this->sDefaultPageSize(, ($sPageOrientation ?? $this->sDefaultPageOrientation), ($aPageMargins ?? $this->aDefaultPageMargins)))
		{
			$oPage->setStyle($aPageStyle ?? $this->aDefaultPageStyle, true);

			$this->aPages[] = $oPage;
			return $oPage;
		}

		return null;
	}

	private function doAutoBreak($x = null, $y = null, $h = null)
	{
		$bAutoBreak = false;

		if(!$this->bDrawHeader && !$this->bDrawFooter)
		{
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
				$this->addPage($this->sPageOrientation, $this->sPageSize, $this->iPageRotation);

				$this->setX($x ?? $this->fPageMarginLeft);
				$this->setY($this->fPageMarginTop);
			}
		}

		return $bAutoBreak;
	}

	// Draw a single cell in a row
	public function drawCell($aCell)
	{
		$this->getPage()?->drawCell($aCell);
	}

	// Draw multiple cells in a row
	public function drawCells($aCells)
	{
		$this->getPage()?->drawCells($aCells);
	}

	// Draw content at the current PageOffset using the current PageStyle
	public function drawContent($aWords, $fMaxLineWidth = null, $sAlign = null)
	{
		$this->getPage()?->drawContent($aCells);
	}

	public function drawImage($sImagePath, $x = null, $y = null, $w = null, $h = null)
	{
		$this->getPage()?->drawLine($x, y, $w, $h);
	}

	public function drawRect($x, $y, $w, $h, $sDrawMethod = 'BF') // Border + Filled
	{
		$this->getPage()?->drawRect($x, y, $w, $h, $sDrawMethod);
	}

	public function getFont($sFontCode = null)
	{
		if(empty($sFontCode))
		{
			$sFontCode = TinyPDF_Helper::getFontCode($this->getPage()?->getStyle());
		}

		if(array_key_exists($sFontCode, $this->aFonts))
		{
			return $this->aFonts[$sFontCode];
		}

		$this->setError('Unknown font: ' . $sFontCode, __FILE__, __LINE__);
	}

	public function getFontCount()
	{
		return count($this->aFonts);
	}

	public function getPage($iPageIndex = null)
	{
		if($iPageIndex === null)
		{
			$iPageIndex = count($this->aPages) - 1;
		}

		if(empty($this->aPages[$iPageIndex]))
		{
			return null;
		}

		return $this->aPages[$iPageIndex];
	}

	public function getPageCount()
	{
		return count($this->aPages);
	}

	public function getX()
	{
		return $this->getPage()?->getX();
	}

	public function getY()
	{
		return $this->getPage()?->getY();
	}

	// Increase the Y offset, check AutoPageBreak.
	public function next($y, $x = null)
	{
		if($oPage = $this->getPage())
		{
			$fAutoBreak = $oPage->getAutoBreak();

			if(($fAutoBreak > 0) && (($oPage->getY() + $y) > $fAutoBreak)) // Detect AutoPageBreak
			{
				$oPage = $this->addPage($oPage->getSize(), $oPage->getOrientation(), $oPage->getMargins());
			}
			else
			{
				$oPage->setX($x ?? $oPage->getMarginLeft());
				$oPage->setY($oPage->getY() + $y);
			}

			return $oPage;
		}

		return null;
	}

	public function output($sFileName)
	{
	}

	public function resetStyle()
	{
		// Reset PDF styling
		$this->aStyle['drawcolor'] = null;
		$this->aStyle['drawsize'] = null;
		$this->aStyle['fillcolor'] = null;
		$this->aStyle['fontcode'] = null;
		$this->aStyle['fontfamily'] = null;
		$this->aStyle['fontsize'] = null;
		$this->aStyle['lineheight'] = null;
		$this->aStyle['textcolor'] = null;

		$this->aStyle['color'] = null; // Track active color (When FillColor and TextColor are different).
	}

	public function save($sFilePath)
	{
	}

	public function setError($sMessage, $sFile = null, $iLine = null)
	{
		$this->aErrors[] = ['message' => $sMessage, 'type' => 'error', 'file' => $sFile, 'line' => $iLine];

		if(class_exists('clsDebug', false))
		{
			clsDebug::quit($sMessage, $sFile, $iLine);
		}
	}

	public function setX($x)
	{
		$this->getPage()?->setX($x);
	}

	public function setY($y)
	{
		$this->getPage()?->setY($y);
	}
}
