<?php

	class clsXmlStream
	{
		private $sData;
		private $iOffset;

		// Constructor
		public function __construct($sData = '', $iOffset = 0)
		{
			$this->sData = $sData;
			$this->iOffset = $iOffset;
		}

		// Get raw data
		public function hasAttribute()
		{
			return $this->sData;
		}

		// Get raw data
		public function getData()
		{
			return $this->sData;
		}

		// Get current offset
		public function getOffset()
		{
			return $this->iOffset;
		}

		// Get node-value by tagname
		public function getValue($sTagname, $bUpdateOffset = false, $sAttributes = '')
		{
			$sTagOpen = '<' . $sTagname;
			$sTagClose = '</' . $sTagname . '>';

			$iStart = clsString::getOffset($this->sData, $sTagOpen, $this->iOffset, false);
			$iClose = false;

			if($iStart === false)
			{
				return '';
			}
			else
			{
				$iClose = clsString::getOffset($this->sData, '>', $iStart + clsString::getLength($sTagOpen), false) + 1;
				$sTagOpen = clsString::getSubstring($this->sData, $iStart, $iClose - $iStart);

				$iStart += clsString::getLength($sTagOpen);
			}

			$iEnd = clsString::getOffset($this->sData, $sTagClose, $iStart, false);

			if($iEnd === false)
			{
				if($bUpdateOffset == true)
				{
					$this->iOffset = $iStart;
				}

				return '';
			}

			if($bUpdateOffset == true)
			{
				$this->iOffset = $iEnd + clsString::getLength($sTagClose);
			}

			return clsString::getSubstring($this->sData, $iStart, $iEnd - $iStart);
		}

		// Get inner XML data as XmlStream
		public function getStream($sTagname, $bUpdateOffset = false, $sAttributes = '')
		{
			$sData = $this->getValue($sTagname, $bUpdateOffset, $sAttributes);

			if(!empty($sData))
			{
				return new clsXmlStream($sData);
			}

			return false;
		}

		// Get value of a substream
		public function getStreamValue($sStreamTagname, $sValueTagname, $bUpdateOffset = false, $sStreamAttributes = '', $sValueAttributes = '')
		{
			$oStream = $this->getStream($sStreamTagname, $bUpdateOffset, $sStreamAttributes);

			if($oStream)
			{
				return $oStream->getValue($sValueTagname, false, $sValueAttributes);
			}

			return false;
		}

		public function getTag($sTagname, $bUpdateOffset = false)
		{
			$sTagOpen = '<' . $sTagname;

			$iStart = clsString::getOffset($this->sData, $sTagOpen, $this->iOffset, false);
			$iClose = false;

			if($iStart === false)
			{
				return '';
			}
			else
			{
				$iClose = clsString::getOffset($this->sData, '>', $iStart + clsString::getLength($sTagOpen), false) + 1;
				$sTagOpen = clsString::getSubstring($this->sData, $iStart, $iClose - $iStart);
				$iStart += clsString::getLength($sTagOpen);
			}

			if($bUpdateOffset == true)
			{
				$this->iOffset = $iStart;
			}

			return $sTagOpen;
		}

		// Set offset to given position, or to a given XML-tag.
		public function setOffset($iOffset = 0)
		{
			if(is_int($iOffset))
			{
				$this->iOffset = intval($iOffset);
			}
			else
			{
				$sTagOpen = '<' . $iOffset . '>';

				$iOffset = clsString::getOffset($this->sData, $sTagOpen, $this->iOffset, false);

				if($iOffset === false)
				{
					return false;
				}
				else
				{
					$this->iOffset = $iOffset + clsString::getLength($sTagOpen);
				}
			}

			return true;
		}
	}
