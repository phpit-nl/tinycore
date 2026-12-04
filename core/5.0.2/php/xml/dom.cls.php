<?php

namespace XML;

class DOM
{
	protected $aAttributes = array('version' => '1.0', 'encoding' => 'UTF-8');
	protected $aComments = [];
	protected $oRoot = null;

	public function __construct($sXml, $bIgnoreComments = false)
	{
		list($oRoot, $aAttributes) = Helper::parseDomFromXml($sXml, $bIgnoreComments);

		if($oRoot)
		{
			$this->oRoot = $oRoot;
			$this->aAttributes = array_merge($this->aAttributes, $aAttributes);
		}
		else
		{
			throw new \Exception('XML: No RootNode found.');
		}
	}

	// Wrap element as XML\NodeCollection for advanced search & filter options
	public function getCollection()
	{
		return new NodeCollection(array($this->getRoot()));
	}

	public function getRoot()
	{
		if($this->oRoot)
		{
			return $this->oRoot;
		}

		throw new \Exception('XML: No RootNode available.');
	}

	public function getTags()
	{
		if($this->oRoot)
		{
			return $this->oRoot->getTags();
		}

		return [];
	}

	public function hasRoot()
	{
		return empty($this->oRoot);
	}

	public function rebuild($iLayer = true)
	{
		return $this->toString($iLayer, array('lowercase' => true, 'whitespace' => true, 'xml' => true));
	}

	public function toString($iLayer = false, $aOptions = [])
	{
		$aOptions = Helper::getXmlOptions($aOptions);

		$s = '';

		if($aOptions['xml'])
		{
			$s .= Helper::XML_HEADER_START;

			foreach($this->aAttributes as $k => $v)
			{
				$s .= ' ' . $k . (is_null($v) ? '' : '="' . Helper::escapeAttribute($v) . '"');
			}

			$s .= ' ' . Helper::XML_HEADER_END;

			if($aOptions['whitespace'])
			{
				$s .= "\r\n";
			}
		}

		$s .= $this->oRoot->toString($iLayer === false ? false : 0, $aOptions);

		return $s;
	}

	public function __toString()
	{
		$s = '<' . '?' . 'xml';

		foreach($this->aAttributes as $k => $v)
		{
			$s .= ' ' . $k . (is_null($v) ? '' : '="' . Helper::escapeAttribute($v) . '"');
		}

		$s .= ' ' . '?' . '>';

		return $s;
	}

	public function setAttribute($sKey, $sValue = null)
	{
		$this->aAttributes[$sKey] = $sValue;
	}



	/*
		Capture NodeCollection functions
	*/
	public function __call($sFunctionName, $aFunctionArguments)
	{
		if(method_exists('XML\NodeCollection', $sFunctionName))
		{
			return call_user_func_array(array($this->getCollection(), $sFunctionName), $aFunctionArguments);
		}
	}
}
