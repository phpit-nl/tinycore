<?php

	if(!defined('FPDF_FONTPATH'))
	{
		define('FPDF_FONTPATH', __DIR__ . '/fonts');
	}

	class clsPDFFont
	{
		protected static $aFonts = [];
		protected static $iFontIndex = 0;

		protected $sFontCode = null;
		protected $sFontFamily = null;
		protected $sFontFile = null;
		protected $sFontStyle = null;

		protected $aCharWidths = null;
		protected $iIndex = null;
		protected $aMetrics = null;

		public function __construct($sFontFamily, $sFontStyle = '')
		{
			$this->sFontCode = trim(preg_replace('/[^a-z]+/', '-', strtolower($sFontFamily)), '-') . '.' . $sFontStyle;
			$this->sFontFamily = $sFontFamily;
			$this->sFontFile = str_replace(' ', '', $sFontFamily) . '.' . $sFontStyle . '.ttf';
			$this->sFontStyle = $sFontStyle;

			$sFontFolder = static::getFontFolder();
			$sFontFile = $sFontFolder . '/' . $this->sFontFile;
			$aFontMetrics = ['type' => 'TTF', 'name' => '', 'description' => [], 'up' => null, 'ut' => null, 'cw' => null, 'file' => $sFontFile, 'code' => $this->sFontCode, 'subset' => range(0, 57), 'size' => 0];

			if(!is_file($sFontFile))
			{
				$this->setError('Font file is missing: ' . $this->sFontFile, __FILE__, __LINE__);
			}

			$aFileStats = stat($sFontFile);

			// Load metrics from cache
			if(is_file($sFontFile . '.mtx.php'))
			{
				$aFontMetrics = include($sFontFile . '.mtx.php');
			}

			// Collect metrics
			if($aFontMetrics['size'] != $aFileStats['size'])
			{
				require_once($sFontFolder . '/ttfonts.php');

				$oFont = new TTFontFile();
				$oFont->getMetrics($sFontFile);

				$aFontCharWidths = $oFont->charWidths;
				$aFontMetrics['name'] = preg_replace('/[ ()]/', '', $oFont->fullName);

				$aFontMetrics['description'] = [
					'Ascent' => round($oFont->ascent),
					'Descent' => round($oFont->descent),
					'CapHeight' => round($oFont->capHeight),
					'Flags' => $oFont->flags,
					'FontBBox' => '[' . round($oFont->bbox[0]) . " " . round($oFont->bbox[1]) . " " . round($oFont->bbox[2]) . " " . round($oFont->bbox[3]) . ']',
					'ItalicAngle' => $oFont->italicAngle,
					'StemV' => round($oFont->stemV),
					'MissingWidth' => round($oFont->defaultWidth),
				];

				$aFontMetrics['up'] = round($oFont->underlinePosition);
				$aFontMetrics['ut'] = round($oFont->underlineThickness);
				$aFontMetrics['size'] = $aFileStats['size'] + 0;

				// Generate metrics .php file
				$sFileData = '<' . '?php' . "\n\n";
				$sFileData .= "return " . var_export($aFontMetrics, true) . ";";

				if(is_writable(dirname($this->sFontFolder)))
				{
					$oHandle = fopen($sFontFile . '.mtx.php', 'w');
					fwrite($oHandle, $sFileData);
					fclose($oHandle);

					$oHandle = fopen($sFontFile . '.cw.dat', 'wb');
					fwrite($oHandle, $aFontCharWidths);
					fclose($oHandle);

					@unlink($sFontFile . '.cw127.php');
				}
			}
			else
			{
				$aFontCharWidths = @file_get_contents($sFilePath . '.cw.dat');
			}

			$this->aCharWidths = $aFontCharWidths;
			$this->aMetrics = $aFontMetrics;
		}

		public static function loadFont($sFontFamily)
		{
			foreach(['', 'B', 'I', 'BI'] as $sFontStyle)
			{
				$sFontFile = str_replace(' ', '', $sFontFamily) . '.' . $sFontStyle . '.ttf';
				$sFontCode = trim(preg_replace('/[^a-z]+/', '-', strtolower($sFontFamily)), '-') . '.' . $sFontStyle;

				if(!empty(static::aFonts[$sFontCode]))
				{
					continue;
				}

				static::aFonts[$sFontCode] = new clsPDFFont($sFontFamily, $sFontStyle);
			}
		}

		public function getCharWidth($sChar, $fFontSize)
		{
			$sString = strval($sChar);
			$iStringWidth = 0;

			if($aCodePoints = clsPdf::toCodePoints($sString))
			{
				foreach($aCodePoints as $iCodePoint)
				{
					if(isset($this->aCharWidths[2 * $iCodePoint]))
					{
						$iStringWidth += (ord($this->aCharWidths[2 * $iCodePoint]) << 8) + ord($this->aCharWidths[2 * $iCodePoint + 1]);
					}
					elseif(($iCodePoint > 0) && ($iCodePoint < 128) && isset($this->aCharWidths[chr($iCodePoint)]))
					{
						$iStringWidth += $this->aCharWidths[chr($iCodePoint)];
					}
					elseif(isset($aFont['description']['MissingWidth']))
					{
						$iStringWidth += $aFont['description']['MissingWidth'];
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

			return ($iStringWidth * $fFontSize) / 1000;
		}


		public function getIndex()
		{
			if($this->iIndex === null)
			{
				static::$iFontIndex++;
				
				$this->iIndex = static::$iFontIndex;
			}
			
			return $this->iIndex;
		}

		public static function getFontFolder()
		{
			return (defined('FPDF_FONTPATH') ? FPDF_FONTPATH : __DIR__ . '/fonts');
		}
	}