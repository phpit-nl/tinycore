<?php

	class clsXmlParser
	{
		private $sData;
		private $aNodes = null;
		private $iBlockOffset = 0;


		// Constructor
		public function __construct(string $sData = '', ?string $sElement = null)
		{
			$this->sData = preg_replace('/[\s]*[\r\n][\s]*/', CRLF, $sData);
			// $this->sData = $sData;

			// Filter data by root element
			if($sElement = strtolower($sElement ?? ''))
			{
				$iOffset = stripos($this->sData, '<' . $sElement . '>');

				if($iOffset === false)
				{
					$iOffset = stripos($this->sData, '<' . $sElement . ' ');
				}

				if($iOffset !== false)
				{
					$iOffset2 = strpos($this->sData, '>', $iOffset);
					$this->sData = substr($this->sData, $iOffset2 + 1);
				}

				$iOffset = stripos($this->sData, '</' . $sElement . '>');

				if($iOffset !== false)
				{
					$this->sData = substr($this->sData, 0, $iOffset);
				}
			}
		}

		public function getBlock(string $sBlockName, bool $bResetOffset = false)
		{
			if($aBlocks = $this->getBlocks($sBlockName, 1, $bResetOffset))
			{
				return $aBlocks[0];
			}

			return null;
		}

		public function getBlocks(string $sBlockName, int|false $iLimit = false, bool $bResetOffset = false)
		{
			if($bResetOffset)
			{
				$this->iBlockOffset = 0;
			}

			$aBlocks = [];
			$iCount = 0;
			$iLength = strlen($sBlockName);

			while($iOffsetOpen = stripos($this->sData, '<' . $sBlockName, $this->iBlockOffset))
			{
				if(in_array(substr($this->sData, $iOffsetOpen + $iLength + 1, 1), ['>', ' ', '	']))
				{
					if($iOffsetContent = strpos($this->sData, '>', $iOffsetOpen))
					{
						$iOffsetContent += 1;

						if($iOffsetClose = stripos($this->sData, '</' . $sBlockName . '>', $iOffsetContent))
						{
							$sBlockContent = trim(substr($this->sData, $iOffsetContent, $iOffsetClose - $iOffsetContent));

							if(static::isElementNode($sBlockContent))
							{
								$aBlocks[] = new clsXmlParser($sBlockContent);
							}

							$iCount++;
							$this->iBlockOffset = $iOffsetClose + $iLength + 3;
					
							if($iLimit && ($iCount >= $iLimit))
							{
								break;
							}
						}
						else
						{
							break;
						}
					}
					else
					{
						break;
					}
				}
				else
				{
					$this->iBlockOffset = $iOffsetOpen + $iLength + 1;
				}
			}

			return $aBlocks;
		}

		// Get raw data
		public function getData()
		{
			return $this->sData;
		}

		// Fetch first matching ElementNode
		public function getElementNode(string $sNodeName)
		{
			$this->parseNodes();

			foreach($this->aNodes as &$aNode)
			{
				if($aNode['name'] == $sNodeName)
				{
					if(static::isElementNode($aNode['content']))
					{
						return new clsXmlParser($aNode['content']);
					}
				}
			}

			return null;
		}

		// Fetch all matching ElementNode
		public function getElementNodes(string $sNodeName)
		{
			$this->parseNodes();

			$aElementNodes = [];

			foreach($this->aNodes as $i => &$aNode)
			{
				if($aNode['name'] == $sNodeName)
				{
					if(static::isElementNode($aNode['content']))
					{
						$aElementNodes[] = new clsXmlParser($aNode['content']);
					}
				}
			}

			return $aElementNodes;
		}

		public function getKeys()
		{
			$sRegex = '/<([a-zA-Z0-9_\.\-:]+)([^>]*)>(.*?)<\/\\1>/is';
			$aMatches = [];
			$aKeys = [];

			if(preg_match_all($sRegex, $this->sData, $aMatches))
			{
				$aKeys = array_unique(array_map('strtolower', $aMatches[1]));
				sort($aKeys);
			}

			return $aKeys;
		}

		// Fetch all Nodes
		public function getNodes()
		{
			$this->parseNodes();

			return $this->aNodes;
		}

		// Fetch first matching TextNode
		public function getTextNode(string $sNodeName)
		{
			$this->parseNodes();

			foreach($this->aNodes as &$aNode)
			{
				if($aNode['name'] == $sNodeName)
				{
					if(static::isTextNode($aNode['content']))
					{
						return trim(clsString::unescapeXml($aNode['content'], true));
					}
				}
			}

			return null;
		}

		// Fetch all matching TextNodes, if no $sNodeName is given, return all TextNodes as key/value pairs
		public function getTextNodes(string $sNodeName)
		{
			$this->parseNodes();

			$aTextNodes = [];

			foreach($this->aNodes as &$aNode)
			{
				if($aNode['name'] == $sNodeName)
				{
					if(static::isTextNode($aNode['content']))
					{
						$aTextNodes[] = trim(clsString::unescapeXml($aNode['content'], true));
					}
				}
			}

			return $aTextNodes;
		}

		// Fetch all TextNodes as key/value pairs
		// 0 = no capture, 1 = capture as array, 2 = capture as indexed value, 3 = capture as indexed value but ignore empty values
		public function getValues(?string $sNodeName = null, string|int $iCaptureDuplicates = 0, bool $bRecursive = false)
		{
			$this->parseNodes();

			$aKeys = [];
			$aValues = [];

			foreach($this->aNodes as &$aNode)
			{
				if(static::isTextNode($aNode['content']) || ($bRecursive && static::isElementNode($aNode['content'])))
				{
					$sKey = $aNode['name'];

					if($sNodeName && (strcasecmp($sKey, $sNodeName) !== 0))
					{
						continue;
					}

					if(static::isTextNode($aNode['content']) || ($bRecursive && static::isElementNode($aNode['content'])))
					{
						if(static::isTextNode($aNode['content']))
						{
							$xNodeValue = trim(clsString::unescapeXml($aNode['content'], true));
						}
						else
						{
							$oChildParser = new self($aNode['content']);
							$xNodeValue = $oChildParser->getValues(null, $iCaptureDuplicates, true);
						}

						if(is_three($iCaptureDuplicates)) // Add values by adding column:index, but ignore empty values
						{
							if(not_empty($xNodeValue))
							{
								if(array_key_exists($sKey, $aKeys))
								{
									if(is_one($aKeys[$sKey]))
									{
										$aValues[$sKey . ':0'] = $aValues[$sKey];
									}

									$aValues[$sKey . ':' . $aKeys[$sKey]] = $xNodeValue;
									$aKeys[$sKey]++;
								}
								else
								{
									$aKeys[$sKey] = 1;
									$aValues[$sKey] = $xNodeValue;
								}
							}
						}
						elseif(is_two($iCaptureDuplicates)) // Add values by adding column:index
						{
							if(array_key_exists($sKey, $aKeys))
							{
								if(is_one($aKeys[$sKey]))
								{
									$aValues[$sKey . ':0'] = $aValues[$sKey];
								}

								$aValues[$sKey . ':' . $aKeys[$sKey]] = $xNodeValue;
								$aKeys[$sKey]++;
							}
							else
							{
								$aKeys[$sKey] = 1;
								$aValues[$sKey] = $xNodeValue;
							}
						}
						elseif($iCaptureDuplicates)
						{
							if(in_array($sKey, $aKeys))
							{
								if(!is_array($aValues[$sKey]))
								{
									$aValues[$sKey] = [$aValues[$sKey]];
								}

								$aValues[$sKey][] = $xNodeValue;
							}
							else
							{
								$aKeys[] = $sKey;
								$aValues[$sKey] = $xNodeValue;
							}
						}
						elseif(!array_key_exists($sKey, $aValues))
						{
							$aValues[$sKey] = $xNodeValue;
						}
					}
				}
			}

			return $aValues;
		}

		public static function isElementNode(mixed &$sElementContent)
		{
			return is_string($sElementContent) && preg_match('/^<[a-zA-Z]/', $sElementContent);
		}

		public static function isTextNode(mixed &$sElementContent)
		{
			return is_string($sElementContent) && !preg_match('/^<[a-zA-Z]/', $sElementContent);
		}

		// Parse XML data into key/value pairs
		public function parseNodes()
		{
			if(is_null($this->aNodes))
			{
				$this->aNodes = [];

				$sRegex = '/<([a-zA-Z][a-zA-Z0-9_\.\-:]+)(\s[^>]*)?>(.*?)<\/\\1>/is';
				$aMatches = [];
		
				if(preg_match_all($sRegex, $this->sData, $aMatches))
				{
					foreach($aMatches[0] as $i => $v)
					{
						$this->aNodes[] = ['name' => $aMatches[1][$i], 'content' => trim($aMatches[3][$i])];
					}
				}
			}
		}
	}
