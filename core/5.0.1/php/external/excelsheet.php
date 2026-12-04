<?php

/*
    This program is free software: you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation, either version 3 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program.  If not, see <http://www.gnu.org/licenses/>.
*/

	class Excelsheet
	{
		private $sFileName = '';
		private $aHeaders = [];
		private $aBody = [];
		private $iRowNumber = 0;

		public function __construct($sFileName)
		{ 
			$this->sFileName = $sFileName;
		}

		public function addHeader($aHeader)
		{
			if(is_array($aHeader))
			{
				$this->aHeaders[] = $aHeader;
			}
			else
			{
				$this->aHeaders[][0] = $aHeader;
			}
		}

		public function addRow($aRow)
		{
			if(is_array($aRow))
			{
				$this->aBody[] = $aRow;
			}
			else
			{
				$this->aBody[][0] = $aRow;
			}
		}
		
		public function getSheet()
		{
			return $this->doSheet();
		}

		public function saveFile($sFileName)
		{
			$sData = $this->doSheet();

			file_put_contents($sFileName, $sData);
			@chmod($sFileName, 0777);
		}

		public function sendFile()
		{
			$sData = $this->doSheet();

			header('Pragma: public');
			header('Expires: 0');
			header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
			header('Content-Type: application/force-download');
			header('Content-Type: application/octet-stream');
			header('Content-Type: application/download');
			header('Content-Disposition: attachment; filename=' . $this->sFileName);
			header('Content-Transfer-Encoding: binary');
			echo $sData;
			exit;
		}

		private function doSheet()
		{
			$sData = pack('ssssss', 0x809, 0x8, 0x0, 0x10, 0x0, 0x0);

			if(is_array($this->aHeaders) && sizeof($this->aHeaders))
			{
				$sData .= $this->doData($this->aHeaders);
			}

			if(is_array($this->aBody) && sizeof($this->aBody))
			{
				$sData .= $this->doData($this->aBody);
			}

			$sData .= pack('ss', 0x0A, 0x00);

			return $sData;
		}

		private function doData($aData)
		{
			$sData = '';

			foreach($aData as $aCells)
			{
				$iColumnNumber = 0;

				foreach($aCells as $mCell)
				{
					if(is_array($mCell))
					{
						$sData .= $this->textFormat($this->iRowNumber, $iColumnNumber, json_encode($mCell));
					}
					elseif(is_numeric($mCell))
					{
						$sData .= $this->numberFormat($this->iRowNumber, $iColumnNumber, $mCell);
					}
					else
					{
						$sData .= $this->textFormat($this->iRowNumber, $iColumnNumber, $mCell);
					}

					$iColumnNumber++;
				}

				$this->iRowNumber++;
			}

			return $sData;
		}

		private function textFormat($row, $col, $data)
		{
			$data = utf8_decode($data);
			$length = strlen($data);
			$cell = pack('ssssss', 0x204, 8 + $length, $row, $col, 0x0, $length);
			$cell .= $data;

			return $cell;
		}

		private function numberFormat($row, $col, $data)
		{
			$cell = pack('sssss', 0x203, 14, $row, $col, 0x0);
			$cell .= pack("d", $data);

			return $cell;
		}
	}
