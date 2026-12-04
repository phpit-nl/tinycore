<?php

namespace XML;

class CommentNode extends Node
{
	protected $sComment = '';

	public function __construct($sComment)
	{
		$this->sType = 'COMMENT_NODE';

		if(Helper::starts($sComment, '<!--'))
		{
			$sComment = str_replace('--><!--', '', trim(substr($sComment, 4, -3)));
		}

		$this->sComment = $sComment;
	}

	public function isEmpty()
	{
		return ($this->sComment === '');
	}

	public function getComment()
	{
		return $this->sComment;
	}

	public function toString($iLayer = false, $aOptions = [])
	{
		$s = ($iLayer ? str_repeat("\t", $iLayer) : '');
		$s .= Helper::escapeComment($this->sComment);

		return $s;
	}
}
