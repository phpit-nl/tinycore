<?php

namespace XML;

class TextNode extends Node
{
	protected $sText = '';

	public function __construct($sText)
	{
		$this->sType = 'TEXT_NODE';
		$this->sText = Helper::unescapeText($sText);
	}

	public function isEmpty()
	{
		return ($this->sText === '');
	}

	public function getText()
	{
		return $this->sText;
	}

	public function toString($iLayer = false, $aOptions = [])
	{
		$s = ($iLayer ? str_repeat("\t", $iLayer) : '');
		$s .= Helper::escapeText($this->sText, !empty($aOptions['cdata']));

		return $s;
	}
}