<?php

namespace XML;

class ElementNode extends Node
{
	protected $aAttributes = [];
	protected $sName = null;

	public function __construct($sNode)
	{
		$this->sType = 'ELEMENT_NODE';

		$aTag = null;

		if(is_array($sNode))
		{
			$aTag = $sNode;
		}
		elseif(is_string($sNode))
		{
			$aTag = Helper::parseTag($sNode);
		}

		if(!is_null($aTag))
		{
			$this->aAttributes = $aTag['attributes'];
			$this->sName = $aTag['name'];
		}
	}

	public function addChild(Node $oNode)
	{
		$this->aChildren[] = $oNode;
		$oNode->setParent($this);
	}

	public function getAttribute($sKey)
	{
		if(array_key_exists($sKey, $this->aAttributes))
		{
			return $this->aAttributes[$sKey];
		}

		return null;
	}

	public function getInnerXML()
	{
		$aOptions = array(
			'cdata' => false, // true: Wrap ALL textnodes with <![CDATA[ ... ]]>
			'empty' => false, // true: Use empty tags "<tag></tag>" instead of "<tag />"
			'lowercase' => false, // true: Force tagnames and attributenames to lowercase
			'whitespace' => false, // Add breaks (\r\n) and tabs (\t) to create pretty XML flow
			'xml' => false // Add "<xml version="1.0" encoding="UTF-8">" on top of output
		);

		$s = '';

		foreach($this->aChildren as $c)
		{
			$s .= $c->toString(null, $aOptions);
		}

		return $s;
	}

	public function getName($bLowercase = false, $bNamespace = true)
	{
		if($bNamespace || !$this->hasNamespace())
		{
			return ($bLowercase ? strtolower($this->sName) : $this->sName);
		}
		else
		{
			$aName = explode(':', $this->sName);
			return ($bLowercase ? strtolower($aName[1]) : $aName[1]);
		}
	}

	public function getNamespace($bLowercase = false)
	{
		if($this->hasNamespace())
		{
			$aName = explode(':', $this->sName);
			return ($bLowercase ? strtolower($aName[0]) : $aName[0]);
		}

		return null;
	}

	public function getOuterXML()
	{
		$aOptions = array(
			'cdata' => false, // true: Wrap ALL textnodes with <![CDATA[ ... ]]>
			'empty' => false, // true: Use empty tags "<tag></tag>" instead of "<tag />"
			'lowercase' => false, // true: Force tagnames and attributenames to lowercase
			'whitespace' => false, // Add breaks (\r\n) and tabs (\t) to create pretty XML flow
			'xml' => false // Add "<xml version="1.0" encoding="UTF-8">" on top of output
		);

		return $this->toString(false, $aOptions);
	}

	// $bStrict=true: Element must contain exactly 1 textnode
	// $bStrict=false: Fetch first textnode
	public function getText($bStrict = false)
	{
		if($bStrict)
		{
			$sText = null;

			foreach($this->aChildren as $oChild)
			{
				if($oChild->isElement())
				{
					// ElementNode found
					return null;
				}
				elseif($oChild->isText())
				{
					if(is_null($sText))
					{
						$sText = $oChild->getText();
					}
					else
					{
						// Multiple TextNodes detected
						return null;
					}
				}
			}

			return $sText;
		}
		else
		{
			foreach($this->aChildren as $oChild)
			{
				if($oChild->isElement())
				{
					return $oChild->getText();
				}
				elseif($oChild->isText())
				{
					return $oChild->getText();
				}
			}

			return null;
		}
	}

	public function getValue($sNodeName, $sDefault = null)
	{
		$oNode = $this->find($sNodeName)->getFirst();

		if($oNode)
		{
			return $oNode->getText();
		}

		return $sDefault;
	}

	public function getFloat($sNodeName, $iDecimals = 2, $fDefault = null)
	{
		$sValue = $this->getValue($sNodeName, $fDefault);

		if(\clsSyntax::isFloat($sValue))
		{
			return \clsString::toFloat($sValue, $iDecimals);
		}

		return $fDefault;
	}

	public function hasNamespace()
	{
		return ((strpos($this->sName, ':') !== false) ? 1 : 0);
	}

	public function isAttribute($sKey)
	{
		return array_key_exists($sKey, $this->aAttributes);
	}

	public function setAttribute($sKey, $sValue = null)
	{
		$this->aAttributes[$sKey] = $sValue;
	}

	public function toString($iLayer = false, $aOptions = [])
	{
		$aOptions = Helper::getXmlOptions($aOptions);

		$s = '';

		if(is_int($iLayer) && $aOptions['whitespace'])
		{
			$s .= str_repeat("\t", $iLayer);
		}

		$s .= '<' . $this->getName($aOptions['lowercase']);

		foreach($this->aAttributes as $k => $v)
		{
			$s .= ' ' . ($aOptions['lowercase'] ? strtolower($k) : $k) . (is_null($v) ? '' : '="' . Helper::escapeAttribute($v) . '"');
		}

		if($iSize = sizeof($this->aChildren))
		{
			$s .= '>';

			if(($iSize === 1) && $this->aChildren[0]->isText())
			{
				$s .= $this->aChildren[0]->toString(null, $aOptions);
			}
			else
			{
				foreach($this->aChildren as $c)
				{
					if(is_int($iLayer))
					{
						$s .= ($aOptions['whitespace'] ? "\r\n" : '') . $c->toString($iLayer + 1, $aOptions);
					}
					else
					{
						$s .= $c->toString(null, $aOptions);
					}
				}

				if(is_int($iLayer) && $aOptions['whitespace'])
				{
					$s .= "\r\n" . str_repeat("\t", $iLayer);
				}
			}
		}
		elseif(!$aOptions['empty'])
		{
			return $s . ' />';
		}

		$s .= '</' . $this->getName($aOptions['lowercase']) . '>';
		return $s;
	}

	public function __toString()
	{
		$s = '<' . $this->getName(true);

		foreach($this->aAttributes as $k => $v)
		{
			$s .= ' ' . strtolower($k) . (is_null($v) ? '' : '="' . Helper::escapeAttribute($v) . '"');
		}

		if(sizeof($this->aChildren))
		{
			$s .= '>';
		}
		else
		{
			$s .= ' />';
		}

		return $s;
	}
}