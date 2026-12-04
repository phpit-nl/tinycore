<?php

class TinyPDF_Page
{
	protected static $aPageSizes = ['a3' => [841.89, 1190.55], 'a4' => [595.28, 841.89], 'a5' => [420.94, 595.28], 'letter' => [612, 792], 'legal' => [612, 1008]];

	protected $fAutoBreak = 0;
	protected $fHeight = null;
	protected $iIndex = null;
	protected $aMargins = [30, 30, 30, 30, 5];
	protected $fOffsetX = 30;
	protected $fOffsetY = 30;
	protected $sOrientation = 'P';
	protected $oPdf = null;
	protected $iRotation = 0;
	protected $sSize = 'a4';
	protected $aStyle = ['bold' => 0, 'drawcolor' => '#000000', 'drawsize' => 1, 'fillcolor' => '#FFFFFF', 'fontcode' => null, 'fontfamily' => 'Deja Vu Sans', 'fontsize' => 10, 'italic' => 0, 'lineheight' => 14, 'strikethrough' => 0, 'textcolor' => '#000000', 'underline' => 0];
	protected $fWidth = null;

	protected $aContent = [];

	public function __construct($oPdf, $sPageSize = 'a4', $sPageOrientation = 'P', $aPageMargins = null)
	{
		$this->oPdf = $oPdf;

		$this->setSize($sPageSize);
		$this->setOrientation($sPageOrientation);
		$this->setMargins($aPageMargins);
		$this->setAutoBreak(null);

		$this->iIndex = $this->oPdf->getPageCount() + 1;

		// Set page offset to top left corner
		$this->fOffsetX = $this->aMargins[0];
		$this->fOffsetY = $this->aMargins[1];
	}

	public function drawCell($aCell, $x = null, $y = null)
	{
		$this->aContent[] = ['content' => [$aCell], 'h' => null, 'type' => 'cells', 'w' => null, 'x' => $x, 'y' => $y];
	}

	public function drawCells($aCells, $x = null, $y = null)
	{
		$this->aContent[] = ['content' => $aCell, 'h' => null, 'type' => 'cells', 'w' => null, 'x' => $x, 'y' => $y];
	}

	public function drawImage($sImagePath, $x = null, $y = null, $w = null, $h = null)
	{
		$this->aContent[] = ['content' => $sImagePath, 'h' => $h, 'type' => 'image', 'w' => $w, 'x' => $x, 'y' => $y];
	}

	// Solid, Dashed, Dotted
	public function drawLine($sDrawMethod = 'S', $x = null, $y = null, $w = null, $h = null)
	{
		$this->aContent[] = ['content' => null, 'h' => $h, 'method' => $sDrawMethod, 'type' => 'line', 'w' => $w, 'x' => $x, 'y' => $y];
	}

	// Border, Filled
	public function drawRect($sDrawMethod = 'BF', $x = null, $y = null, $w = null, $h = null)
	{
		$this->aContent[] = ['content' => null, 'h' => $h, 'method' => $sDrawMethod, 'type' => 'rect', 'w' => $w, 'x' => $x, 'y' => $y];
	}

	public function getAutoBreak()
	{
		return ($this->fAutoBreak ?: 0);
	}

	public function getHeight()
	{
		return $this->fHeight;
	}

	public function getIndex()
	{
		return $this->iIndex;
	}

	public function getMarginBottom()
	{
		return ($this->aMargins[2] ?: 0);
	}

	public function getMarginCell()
	{
		return ($this->aMargins[4] ?: 0);
	}

	public function getMarginLeft()
	{
		return ($this->aMargins[3] ?: 0);
	}

	public function getMarginRight()
	{
		return ($this->aMargins[1] ?: 0);
	}

	public function getMargins()
	{
		return $this->aMargins;
	}

	public function getMarginTop()
	{
		return ($this->aMargins[0] ?: 0);
	}

	public function getStyle()
	{
		return $this->aStyle;
	}

	public function getWidth()
	{
		return $this->fWidth;
	}

	public function getX()
	{
		return $this->fOffsetX;
	}

	public function getY()
	{
		return $this->fOffsetY;
	}

	public function setAutoBreak($fAutoBreak = null)
	{
		if(!is_numeric($fAutoBreak))
		{
			$fAutoBreak = ($this->fHeight - $this->aMargins[2]);
		}
		else
		{
			$fAutoBreak = floatval($fAutoBreak);
		}

		if($fAutoBreak < 0)
		{
			$fAutoBreak += $this->fHeight;
		}

		$this->fAutoBreak = $fAutoBreak;
	}

	public function setIndex($iIndex)
	{
		if($this->iIndex === null)
		{
			$this->iIndex = $iIndex;
		}
	}

	public function setMarginBottom($fMargin)
	{
		$this->aMargins[2] = $fMargin;
	}

	public function setMarginCell($fMargin)
	{
		$this->aMargins[4] = $fMargin;
	}

	public function setMarginLeft($fMargin)
	{
		$this->aMargins[3] = $fMargin;
	}

	public function setMarginRight($fMargin)
	{
		$this->aMargins[1] = $fMargin;
	}

	public function setMargins($aMargins)
	{
		if(is_numeric($aMargins))
		{
			$aMargins = floatval($aMargins);

			$this->aMargins[0] = $aMargins; // Top
			$this->aMargins[1] = $aMargins; // Right
			$this->aMargins[2] = $aMargins; // Bottom
			$this->aMargins[3] = $aMargins; // Left
			// $this->aMargins[4] = $aMargins; // Cell
		}
		elseif(is_array($aMargins))
		{
			foreach($aMargins as $k => $v)
			{
				if(($k === 'top') || ($k === 0))
				{
					$this->aMargins[0] = floatval($v);
				}
				elseif(($k === 'right') || ($k === 1))
				{
					$this->aMargins[1] = floatval($v);
				}
				elseif(($k === 'bottom') || ($k === 2))
				{
					$this->aMargins[2] = floatval($v);
				}
				elseif(($k === 'left') || ($k === 3))
				{
					$this->aMargins[3] = floatval($v);
				}
				elseif(($k === 'cell') || ($k === 4))
				{
					$this->aMargins[4] = floatval($v);
				}
			}
		}
	}

	public function setMarginTop($fMargin)
	{
		$this->aMargins[0] = $fMargin;
	}

	public function setOrientation($sOrientation = null)
	{
		if(is_string($sOrientation))
		{
			if(strtoupper(substr(strval($sOrientation), 0, 1)) == 'L')
			{
				$this->sOrientation = 'L'; // Landscape Orientation
			}
			else
			{
				$this->sOrientation = 'P'; // Portrait Orientation
			}
		}

		if(($this->sOrientation === 'L') && ($this->fHeight > $this->fWidth))
		{
			$fSwap = $this->fHeight;
			$this->fHeight = $this->fWidth;
			$this->fWidth = $fSwap;
		}
		elseif(($this->sOrientation === 'P') && ($this->fHeight < $this->fWidth))
		{
			$fSwap = $this->fHeight;
			$this->fHeight = $this->fWidth;
			$this->fWidth = $fSwap;
		}
	}

	public function setRotation($iRotation = 0)
	{
		if(in_array($iRotation, [0, 90, 180, 270]))
		{
			$this->iRotation = $iRotation;
		}
		else
		{
			$this->oPdf->setError('Invalid page rotation: ' . $iRotation, __FILE__, __LINE__);
		}
	}

	public function setSize($sPageSize = 'a4')
	{
		$sPageSize = strtolower($sPageSize);

		if(array_key_exists($sPageSize, static::$aPageSizes))
		{
			$this->sSize = $sPageSize;
			$this->fHeight = static::$aPageSizes[$sPageSize][1];
			$this->fWidth = static::$aPageSizes[$sPageSize][0];

			// Swap width/height for current orientation
			$this->setOrientation();
		}
		else
		{
			$this->oPdf->setError('Invalid page size: ' . $sPageSize, __FILE__, __LINE__);
		}
	}

	public function setStyle($aStyle, $bResetPdfStyle = false)
	{
		// Set page styling
		$this->aStyle['bold'] = ($aStyle['bold'] ?? $this->aStyle['bold']);
		$this->aStyle['drawcolor'] = ($aStyle['drawcolor'] ?? $this->aStyle['drawcolor']);
		$this->aStyle['drawsize'] = ($aStyle['drawsize'] ?? $this->aStyle['drawsize']);
		$this->aStyle['fillcolor'] = ($aStyle['fillcolor'] ?? $this->aStyle['fillcolor']);
		$this->aStyle['fontcode'] = null;
		$this->aStyle['fontfamily'] = ($aStyle['fontfamily'] ?? $this->aStyle['fontfamily']);
		$this->aStyle['fontsize'] = ($aStyle['fontsize'] ?? $this->aStyle['fontsize']);
		$this->aStyle['italic'] = ($aStyle['italic'] ?? $this->aStyle['italic']);
		$this->aStyle['lineheight'] = ($aStyle['lineheight'] ?? $this->aStyle['lineheight']);
		$this->aStyle['strikethrough'] = ($aStyle['strikethrough'] ?? $this->aStyle['strikethrough']);
		$this->aStyle['textcolor'] = ($aStyle['textcolor'] ?? $this->aStyle['textcolor']);
		$this->aStyle['underline'] = ($aStyle['underline'] ?? $this->aStyle['underline']);

		if(!is_numeric($this->aStyle['bold']))
		{
			$this->aStyle['bold'] = ($this->aStyle['bold'] ? 1 : 0);
		}

		if(!is_numeric($this->aStyle['italic']))
		{
			$this->aStyle['italic'] = ($this->aStyle['italic'] ? 1 : 0);
		}

		if(!is_numeric($this->aStyle['underline']))
		{
			$this->aStyle['underline'] = ($this->aStyle['underline'] ? 1 : 0);
		}

		if(!is_numeric($this->aStyle['strikethrough']))
		{
			$this->aStyle['strikethrough'] = ($this->aStyle['strikethrough'] ? 1 : 0);
		}

		$this->aStyle['fontcode'] = TinyPDF_Helper::getFontCode($this->aStyle);

		if($bResetPdfStyle)
		{
			$this->oPdf->resetStyle();
		}
	}

	public function setX($x)
	{
		if($x < 0)
		{
			$x += $this->fOffsetX;
		}

		$this->fOffsetX = $x;
	}

	public function setY($y)
	{
		if($y < 0)
		{
			$y += $this->fOffsetY;
		}

		$this->fOffsetY = $y;
	}
}
