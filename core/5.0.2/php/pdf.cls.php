<?php

require_once('php/external/fpdf-unicode/fpdf.unicode.php');

class clsPDF extends FPDF_UNICODE
{
	protected $aBackgrounds = [
		'even' => null,
		'first' => null,
		'last' => null,
		'page' => null,
		'odd' => null,
	];

	// public function addPage($sPageOrientation = null, $sPageSize = null, $iPageRotation = null)
	// public function drawCell($aCell)
	// public function drawCells($aCells)
	// public function drawImage($sImagePath, $x = null, $y = null, $w = 0, $h = 0)
	// public function drawLine($x, $y, $w, $h)
	// public function drawRect($x, $y, $w, $h, $sDrawMethod = null)
	// public function getPageStyle()
	// public function getX()
	// public function getY()
	// public function next($y, $x = null)
	// public function setPageStyle($aPageStyle)
	// public function setX($x)
	// public function setY($y)
	// public function output($sFileName, $bForceDownload = false)
	// public function save($sFilePath)

	public function drawFooter()
	{
	}

	public function drawHeader()
	{
		if($this->iPageIndex > 0)
		{
			$sBackgroundKey = null;

			if(!empty($this->aBackgrounds['first']) && ($this->iPageIndex === 1))
			{
				$sBackgroundKey = 'first';
			}
			elseif(!empty($this->aBackgrounds['odd']) && (($this->iPageIndex % 2) === 1))
			{
				$sBackgroundKey = 'odd';
			}
			elseif(!empty($this->aBackgrounds['even']) && (($this->iPageIndex % 2) === 0))
			{
				$sBackgroundKey = 'even';
			}
			elseif(!empty($this->aBackgrounds['page']))
			{
				$sBackgroundKey = 'page';
			}

			if($sBackgroundKey && !empty($this->aBackgrounds[$sBackgroundKey]))
			{
				$this->drawImage($this->aBackgrounds[$sBackgroundKey], 0, 0, null, null);
			}
		}
	}

	public function drawQR(string $sData, $x = null, $y = null, $w = null, $h = null, string $sQuality = 'M', int $iSize = 3, int $iMargin = 3)
	{
		if(!in_array($sQuality, ['L', 'M', 'Q', 'H']))
		{
			$sQuality = 'L';
		}

		$sImagePath = TEMP_PATH . '/temp/' . clsString::toHash(['data' => $sData, 'quality' => $sQuality, 'size' => $iSize, 'margin' => $iMargin]) . '.png';

		require_once('php/external/qrcode/qrlib.php');
		QRcode::png($sData, $sImagePath, $sQuality, $iSize, $iMargin);

		$this->drawImage($sImagePath, $x, $y, $w, $h);
	}

	public function setBackground(string $sImagePath, string $sType = 'page')
	{
		$this->aBackgrounds[$sType] = $sImagePath;
	}

	public function setBackgrounds(array $aBackgrounds)
	{
		$this->aBackgrounds = array_merge($this->aBackgrounds, $aBackgrounds);
	}

	public function setMarkups()
	{
		// Default markup
		$this->addMarkup('strong', ['bold' => true, 'italic' => true]);
		$this->addMarkup('b', ['bold' => true]);
		$this->addMarkup('i', ['italic' => true]);
		$this->addMarkup('u', ['underline' => true]);
		$this->addMarkup('s', ['strikethrough' => true]);

		// Default markup for all theme colors
		if($aCssColors = clsCss::getColors())
		{
			foreach($aCssColors as $k => $v)
			{
				$k = 'color:' . substr($k, 6);
				$this->addMarkup($k, ['textcolor' => $v]);
			}
		}

		$this->addMarkup('font:condensed', ['fontfamily' => 'Deja Vu Sans Condensed']);
		$this->addMarkup('font:mono', ['fontfamily' => 'Deja Vu Sans Mono']);
		$this->addMarkup('font:sans', ['fontfamily' => 'Deja Vu Sans']);
		$this->addMarkup('font:serif', ['fontfamily' => 'Deja Vu Serif']);

		for($i = 1; $i < 40; $i++)
		{
			$this->addMarkup('size:' . $i, ['fontsize' => $i]);
		}
	}
}