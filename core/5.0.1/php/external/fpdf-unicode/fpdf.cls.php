<?php

	namespace PDF;

	class Document
	{
		protected $aPages = [];
		protected $bCompression = false;
		protected $aMetaData = [];

		public function __construct()
		{
			$this->setCompression(function_exists('gzcompress'));
			$this->setProducer('TinyFramework');
			$this->setDate(time());
		}

		public function addPage($sSize = 'A4', $bLandscape = false)
		{
			$oPage = new PDF\Page($sSize, $bLandscape, $this, sizeof($this->aPages));

			$this->aPages[] = $oPage;
			return $oPage;
		}

		public function getPage($iIndex = null)
		{
			if($iPageCount = sizeof($this->aPages))
			{
				if(is_null($iIndex))
				{
					$iIndex = $iPageCount;
				}

				while($iIndex < 0)
				{
					$iIndex += $iPageCount;
				}

				if(!empty($this->aPages[$iIndex]))
				{
					return $this->aPages[$iIndex];
				}
			}

			clsDebug::quit('Page index ' . $iIndex . ' not found; Only ' . $iPageCount . ' pages available.', __FILE__, __LINE__);
		}

		public function output($sFileName, $bForceDownload = false)
		{
		}

		public function save($sFilePath)
		{
		}

		public function setAuthor($sAuthor)
		{
			$this->aMetaData['Author'] = $sAuthor;
		}

		protected function setCompression($bCompression)
		{
			$this->bCompression = $bCompression;
		}

		public function setCreator($sCreator)
		{
			$this->aMetaData['Creator'] = $sCreator;
		}

		public function setDate($iTimestamp)
		{
			$this->aMetaData['CreationDate'] = 'D:' . date('YmdHis', $iTimestamp);
		}

		public function setKeywords($sKeywords)
		{
			$this->aMetaData['Keywords'] = $sKeywords;
		}

		public function setProducer($sProducer)
		{
			$this->aMetaData['Producer'] = $sProducer;
		}

		public function setSubject($sSubject)
		{
			$this->aMetaData['Subject'] = $sSubject;
		}

		public function setTitle($sTitle)
		{
			$this->aMetaData['Title'] = $sTitle;
		}
	}

	class Page
	{
		protected $aElements = [];
		protected $bLandscape = false;
		protected $aMargins = [0, 0, 0, 0]; // TRBL
		protected $iOffsetX = 0;
		protected $iOffsetY = 0;
		protected $bPageBreak = true;
		protected $sSize = 'A4';
		protected $sUnit = 'mm';
		protected $iPageIndex = null;
		protected $oDocument = null;

		public function __construct($sSize = 'A4', $bLandscape = false, $oDocument = null, $iPageIndex = 0)
		{
			$this->oDocument = $oDocument;
			$this->bLandscape = ($bLandscape ? true : false);
			$this->iPageIndex = $iPageIndex;

			$sSize = strtoupper($sSize);

			if(in_array($sSize, ['A3', 'A4', 'A5']))
			{
				$this->sSize = $sSize;
			}
			else
			{
				clsDebug::quit('Unknown page size: ' . $sSize, __FILE__, __LINE__);
			}
		}

		public function getOffset()
		{
			return [$this->iOffsetX, $this->iOffsetY];
		}

		public function getOffsetX()
		{
			return $this->iOffsetX;
		}

		public function getOffsetY()
		{
			return $this->iOffsetY;
		}

		public function setDrawColor($aColor)
		{
			if($aColor = \PDF\Document::getRGB($aColor))
			{
				$this->aDrawColor = $aColor;
			}
		}

		public function setMargin(...$aMargins)
		{
			return $this->aMargins = $aMargins;
		}

		public function setPageBreak($bPageBreak = true)
		{
			return $this->bPageBreak = $bPageBreak;
		}

		public static function getRGB($xColor)
		{
			if(is_array($xColor))
			{
				return $xColor;
			}
			elseif(is_string($xColor) && preg_match('/^([#][a-fA-F0-9]{6,6})$/', $xColor))
			{
				return [substr($xColor, 1, 2), substr($xColor, 3, 2), substr($xColor, 5, 2)];
			}

			return null;
		}
	}

	class Element
	{
		protected $iOffsetX = 0;
		protected $iOffsetY = 0;

		public function getOffset()
		{
			return [$this->iOffsetX, $this->iOffsetY];
		}

		public function getOffsetX()
		{
			return $this->iOffsetX;
		}

		public function getOffsetY()
		{
			return $this->iOffsetY;
		}
	}
