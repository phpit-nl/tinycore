<?php

namespace XML;

class Node
{
	protected $aChildren = [];
	protected $oDOM = null;
	protected $oParent = null;
	protected $sType = 'NODE';

	public function __construct()
	{
	}

	// Make $oNode last child of $this
	public function append(Node $oNode)
	{
		$bResult = false;

		if($this->isElement())
		{
			$bResult = true;
			$aChildren = [];

			foreach($this->aChildren as $oChild)
			{
				if($oChild !== $oNode)
				{
					$aChildren[] = $oChild;
				}
			}

			$aChildren[] = $oNode;
			$this->aChildren = $aChildren;
		}

		return $bResult;
	}

	// Make $this last child of $oNode
	public function appendTo(Node $oNode)
	{
		$bResult = false;

		if($oNode->isElement())
		{
			$bResult = true;
			$aChildren = [];

			foreach($oNode->aChildren as $oChild)
			{
				if($oChild !== $this)
				{
					$aChildren[] = $oChild;
				}
			}

			$aChildren[] = $this;
			$this->aChildren = $aChildren;
		}

		return $bResult;
	}

	public function getChild($iIndex)
	{
		if($iIndex === 'first')
		{
			$iIndex = 0;
		}
		elseif($iIndex === 'last')
		{
			$iIndex = sizeof($this->aChildren) - 1;
		}
		elseif($iIndex < 0)
		{
			$iIndex = sizeof($this->aChildren) + $iIndex;
		}

		if(isset($this->aChildren[$iIndex]))
		{
			return $this->aChildren[$iIndex];
		}

		return null;
	}

	public function getChildren()
	{
		return $this->aChildren;
	}

	// Wrap element as XML\NodeCollection for advanced search & filter options
	public function getCollection()
	{
		return new NodeCollection(array($this));
	}

	public function getDOM()
	{
		if($this->oParent)
		{
			return $this->oParent->getDOM();
		}
		elseif(!empty($this->oDOM))
		{
			return $this->oDOM;
		}

		return null;
	}

	// Get DOM sibling index
	public function getIndex()
	{
		$aSiblings = $this->getSiblings();

		foreach($aSiblings as $iIndex => $oNode)
		{
			if($oNode === $this)
			{
				return $iIndex;
			}
		}

		return null;
	}

	public function getInnerXML()
	{
		return '';
	}

	// Get next DOM sibling element
	public function getNext()
	{
		$iIndex = $this->getIndex();

		if(!is_null($iIndex))
		{
			return $this->getSibling($iIndex + 1);
		}

		return null;
	}

	public function getOuterXML()
	{
		return '';
	}

	public function getParent()
	{
		return $this->oParent;
	}

	// Get previous DOM sibling element
	public function getPrev()
	{
		$iIndex = $this->getIndex();

		if(!is_null($iIndex))
		{
			return $this->getSibling($iIndex - 1);
		}

		return null;
	}

	public function getRoot()
	{
		if($this->oParent)
		{
			return $this->oParent->getRoot();
		}

		return $this;
	}

	public function getSibling($iIndex)
	{
		$aSiblings = $this->getSiblings();

		if($iIndex === 'first')
		{
			$iIndex = 0;
		}
		elseif($iIndex === 'last')
		{
			$iIndex = sizeof($aSiblings) - 1;
		}
		elseif($iIndex < 0)
		{
			$iIndex = sizeof($aSiblings) + $iIndex;
		}

		if(isset($aSiblings[$iIndex]))
		{
			return $aSiblings[$iIndex];
		}

		return null;
	}

	public function getSiblings($bIncludeSelf = true)
	{
		if(!$this->hasParent())
		{
			if($bIncludeSelf)
			{
				return [$this];
			}

			return [];
		}

		$aSiblings = $this->getParent()->getChildren();

		if(!$bIncludeSelf)
		{
			$aNodes = [];

			foreach($aSiblings as $oNode)
			{
				if($oNode !== $this)
				{
					$aNodes[] = $oNode;
				}
			}

			return $aNodes;
		}

		return $aSiblings;
	}

	public function getTags($bFilter = true)
	{
		$aTags = [];

		foreach($this->aChildren as $oChild)
		{
			if($oChild->isElement())
			{
				$aTags[] = $oChild->getName(true);
				$aTags = array_merge($aTags, $oChild->getTags(false));
			}
		}

		if($bFilter)
		{
			$aTags = array_unique($aTags);
			sort($aTags);
		}

		return $aTags;
	}

	public function getText()
	{
		return '';
	}

	public function getType()
	{
		return $this->sType;
	}

	public function getXML()
	{
		return $this->getInnerXML();
	}

	public function hasChildren()
	{
		return sizeof($this->aChildren);
	}

	public function hasComments()
	{
		$iCount = 0;

		foreach($this->aChildren as $oChild)
		{
			if($oChild->isComment())
			{
				$iCount++;
			}
		}

		return $iCount;
	}

	public function hasElements()
	{
		$iCount = 0;

		foreach($this->aChildren as $oChild)
		{
			if($oChild->isElement())
			{
				$iCount++;
			}
		}

		return $iCount;
	}

	public function hasParent()
	{
		return ($this->oParent ? 1 : 0);
	}

	public function hasSiblings()
	{
		if(!$this->hasParent())
		{
			return 0;
		}

		return $this->getParent()->hasChildren() - 1;
	}

	public function hasTexts()
	{
		$iCount = 0;

		foreach($this->aChildren as $oChild)
		{
			if($oChild->isText())
			{
				$iCount++;
			}
		}

		return $iCount;
	}

	public function isComment()
	{
		return $this->sType === 'COMMENT_NODE';
	}

	public function isElement()
	{
		return $this->sType === 'ELEMENT_NODE';
	}

	public function isEmpty()
	{
		return ($this->hasChildren() < 1);
	}

	// See if node matches filter/selector
	public function isMatch($sFilter)
	{
		/*
			Parse jquery-style selectors to an array
			tagname					->		array('type' => 'tag', 'name' => 'tagname')
			[attr*="value"]			->		array('type' => 'attribute', 'name' => 'attr', 'method' => '*', 'value' => 'match')
			:pseudo-filter(n)		->		array('type' => 'pseudo', 'name' => 'pseudo-filter', 'value' => 'n')
		*/
		$aFilter = Helper::parseFilter($sFilter);

// echo "\r\n\r\n" . '<br><br>DEBUG_MESSAGE | File: ' . basename(__FILE__) . ', Line: ' . __LINE__ . '<br>' . "\r\n";
// print_r($aFilter);

		if(!empty($aFilter['type']))
		{
			if($aFilter['type'] === 'tag') // Filter by tagname
			{
				if($this->isElement())
				{
					return (strcasecmp($this->getName(), $aFilter['name']) === 0);
				}

				return false;
			}
			elseif($aFilter['type'] === 'attribute') // Filter by attribute
			{
				if($this->isElement())
				{
					if($this->isAttribute($aFilter['name']))
					{
						$sAttributeValue = $this->getAttribute($aFilter['name']);
						$sFilterValue = $aFilter['value'];

						if(is_null($sFilterValue))
						{
							return true; // Any $sAttributeValue will do
						}
						elseif($sFilterValue === '')
						{
							if(empty($aFilter['method'])) // Selects elements that have the specified attribute with a value exactly equal to a certain value.
							{
								return is_null($sAttributeValue) || ($sAttributeValue === '');
							}
							elseif($aFilter['method'] === '!') // Select elements that either don't have the specified attribute, or do have the specified attribute but not with a certain value.
							{
								return !is_null($sAttributeValue) && ($sAttributeValue !== '');
							}

							return false;
						}
						elseif(is_null($sAttributeValue) || ($sAttributeValue === ''))
						{
							return false;
						}
						elseif(empty($aFilter['method'])) // Selects elements that have the specified attribute with a value exactly equal to a certain value.
						{
							return Helper::equals($sAttributeValue, $sFilterValue);
						}
						elseif($aFilter['method'] === '|') // Selects elements that have the specified attribute with a value either equal to a given string or starting with that string followed by a hyphen (-).
						{
							if(Helper::equals($sAttributeValue, $sFilterValue))
							{
								return true;
							}

							return Helper::starts($sAttributeValue, $sFilterValue . '-');
						}
						elseif($aFilter['method'] === '*') // Selects elements that have the specified attribute with a value containing a given substring.
						{
							return Helper::contains($sAttributeValue, $sFilterValue);
						}
						elseif($aFilter['method'] === '~') // Selects elements that have the specified attribute with a value containing a given word, delimited by spaces.
						{
							if(Helper::equals($sAttributeValue, $sFilterValue))
							{
								return true;
							}
							elseif(Helper::starts($sAttributeValue, $sFilterValue . ' '))
							{
								return true;
							}
							elseif(Helper::contains($sAttributeValue, ' ' . $sFilterValue . ' '))
							{
								return true;
							}
							elseif(Helper::ends($sAttributeValue, ' ' . $sFilterValue))
							{
								return true;
							}

							return false;
						}
						elseif($aFilter['method'] === '$') // Selects elements that have the specified attribute with a value ending exactly with a given string.
						{
							return Helper::ends($sAttributeValue, $sFilterValue);
						}
						elseif($aFilter['method'] === '!') // Select elements that either don't have the specified attribute, or do have the specified attribute but not with a certain value.
						{
							return !Helper::equals($sAttributeValue, $sFilterValue);
						}
						elseif($aFilter['method'] === '^') // Selects elements that have the specified attribute with a value beginning exactly with a given string.
						{
							return Helper::starts($sAttributeValue, $sFilterValue);
						}
						else
						{
							return false;
						}
					}
					elseif($aFilter['method'] === '!') // Select elements that either don't have the specified attribute, or do have the specified attribute but not with a certain value.
					{
						return true;
					}
				}

				return false;
			}
			elseif($aFilter['type'] === 'pseudo') // Filter by pseudo filter
			{
				if($aFilter['name'] === 'comment') // Only select CommentNodes
				{
					return $this->isComment();
				}
				elseif($aFilter['name'] === 'element') // Only select ElementNodes
				{
					return $this->isElement();
				}
				elseif($aFilter['name'] === 'empty') // Select all elements that have no children (including text nodes and comment nodes).
				{
					return ($this->isElement() && $this->isEmpty());
				}
				elseif($aFilter['name'] === 'even') // Selects even nodes, zero-indexed.
				{
					return ($this->getIndex() % 2 === 0);
				}
				elseif($aFilter['name'] === 'first-child') // Selects all elements that are the first child of their parent.
				{
					return ($this->getIndex() === 0);
				}
				elseif($aFilter['name'] === 'first-of-type') // Selects all elements that are the first among siblings of the same element name.
				{
					if($this->isElement())
					{
						$aSiblings = $this->getSiblings();

						foreach($aSiblings as $oNode)
						{
							if($oNode === $this)
							{
								return true;
							}
							elseif($oNode->isElement())
							{
								if(strcasecmp($oNode->getName(), $this->getName()) === 0)
								{
									return false;
								}
							}
						}

						return true;
					}
					elseif($this->isText())
					{
						$aSiblings = array_reverse($this->getSiblings());

						foreach($aSiblings as $oNode)
						{
							if($oNode === $this)
							{
								return true;
							}
							elseif($oNode->isText())
							{
								return false;
							}
						}

						return true;
					}
					elseif($this->isComment())
					{
						$aSiblings = array_reverse($this->getSiblings());

						foreach($aSiblings as $oNode)
						{
							if($oNode === $this)
							{
								return true;
							}
							elseif($oNode->isComment())
							{
								return false;
							}
						}

						return true;
					}

					return false;
				}
				elseif($aFilter['name'] === 'last-child') // Selects all elements that are the last child of their parent.
				{
					return ($this->getSibling('last') === $this);
				}
				elseif($aFilter['name'] === 'last-of-type') // Selects all elements that are the last among siblings of the same element name.
				{
					if($this->isElement())
					{
						$aSiblings = array_reverse($this->getSiblings());

						foreach($aSiblings as $oNode)
						{
							if($oNode === $this)
							{
								return true;
							}
							elseif($oNode->isElement())
							{
								if(strcasecmp($oNode->getName(), $this->getName()) === 0)
								{
									return false;
								}
							}
						}

						return true;
					}
					elseif($this->isText())
					{
						$aSiblings = array_reverse($this->getSiblings());

						foreach($aSiblings as $oNode)
						{
							if($oNode === $this)
							{
								return true;
							}
							elseif($oNode->isText())
							{
								return false;
							}
						}

						return true;
					}
					elseif($this->isComment())
					{
						$aSiblings = array_reverse($this->getSiblings());

						foreach($aSiblings as $oNode)
						{
							if($oNode === $this)
							{
								return true;
							}
							elseif($oNode->isComment())
							{
								return false;
							}
						}

						return true;
					}

					return false;
				}
				elseif($aFilter['name'] === 'not-empty') // Select all elements that have children or text.
				{
					return !$this->isEmpty();
				}
				elseif($aFilter['name'] === 'nth-child') // Selects all elements that are the nth-child of their parent.
				{
					return ($this->getIndex() === intval($aFilter['value']));
				}
				elseif($aFilter['name'] === 'nth-last-child') // Selects all elements that are the nth-child of their parent, counting from the last element to the first.
				{
					die(':nth-last-child is not implemented.');
				}
				elseif($aFilter['name'] === 'nth-last-of-type') // Selects all the elements that are the nth-child of their parent in relation to siblings with the same element name, counting from the last element to the first.
				{
					die(':nth-last-of-type is not implemented.');
				}
				elseif($aFilter['name'] === 'nth-of-type') // Selects all elements that are the nth child of their parent in relation to siblings with the same element name.
				{
					die(':nth-of-type is not implemented.');
				}
				elseif($aFilter['name'] === 'odd') // Selects odd nodes, zero-indexed.
				{
					return ($this->getIndex() % 2 === 1);
				}
				elseif($aFilter['name'] === 'only-child') // Selects all elements that are the only child of their parent.
				{
					return !$this->hasSiblings();
				}
				elseif($aFilter['name'] === 'only-of-type') // Selects all elements that have no siblings with the same element name.
				{
					if($this->isElement())
					{
						$aSiblings = array_reverse($this->getSiblings());

						foreach($aSiblings as $oNode)
						{
							if(($oNode !== $this) && $oNode->isElement())
							{
								if(strcasecmp($oNode->getName(), $this->getName()) === 0)
								{
									return false;
								}
							}
						}

						return true;
					}
					elseif($this->isText())
					{
						$aSiblings = array_reverse($this->getSiblings());

						foreach($aSiblings as $oNode)
						{
							if(($oNode !== $this) && $oNode->isText())
							{
								return false;
							}
						}

						return true;
					}
					elseif($this->isComment())
					{
						$aSiblings = array_reverse($this->getSiblings());

						foreach($aSiblings as $oNode)
						{
							if(($oNode !== $this) && $oNode->isComment())
							{
								return false;
							}
						}

						return true;
					}

					return false;
				}
				elseif($aFilter['name'] === 'parent') // Select all elements that have at least one child node.
				{
					return $this->isParent();
				}
				elseif($aFilter['name'] === 'root') // Selects the element that is the root of the document.
				{
					return $this->isRoot();
				}
				elseif($aFilter['name'] === 'text') // Only select TextNodes
				{
					return $this->isText();
				}

				return true;
			}
		}

		return true;
	}

	public function isParent()
	{
		return $this->hasChildren();
	}

	public function isRoot()
	{
		return is_null($this->oParent);
	}

	public function isText()
	{
		return $this->sType === 'TEXT_NODE';
	}

	// Make $oNode first child of $this
	public function prepend(Node $oNode)
	{
		$bResult = false;

		if($this->isElement())
		{
			$bResult = true;
			$aChildren = [];
			$aChildren[] = $oNode;

			foreach($this->aChildren as $oChild)
			{
				if($oChild !== $oNode)
				{
					$aChildren[] = $oChild;
				}
			}

			$this->aChildren = $aChildren;
		}

		return $bResult;
	}

	// Make $this first child of $oNode
	public function prependTo(Node $oNode)
	{
		$bResult = false;

		if($oNode->isElement())
		{
			$bResult = true;
			$aChildren = [];
			$aChildren[] = $this;

			foreach($oNode->aChildren as $oChild)
			{
				if($oChild !== $this)
				{
					$aChildren[] = $oChild;
				}
			}

			$this->aChildren = $aChildren;
		}

		return $bResult;
	}

	// Remove $this
	public function remove()
	{
		if($this->getParent())
		{
			return $this->getParent()->removeChild($this);
		}

		return false;
	}

	public function removeChild(Node $oNode)
	{
		$aChildren = [];
		$bResult = false;

		foreach($this->aChildren as $oChild)
		{
			if($oChild === $oNode)
			{
				$bResult = true;
			}
			else
			{
				$aChildren[] = $oChild;
			}
		}

		$this->aChildren = $aChildren;
		return $bResult;
	}

	public function removeSibling(Node $oNode)
	{
		if($this->getParent())
		{
			return $this->getParent()->removeChild($oNode);
		}

		return false;
	}

	public function setParent(?Node $oNode = null)
	{
		$this->oParent = $oNode;
	}

	// This function ignores attributes and CommentNodes
	public function toKeyValue($bStrict = false, $bRecursive = false)
	{
		$aArray = [];

		foreach($this->aChildren as $oNode)
		{
			if($oNode->isElement())
			{
				$sKey = $oNode->getName(true);

				if(!array_key_exists($sKey, $aArray))
				{
					if($bRecursive && $oNode->hasElements())
					{
						$aArray[$sKey] = $oNode->toKeyValue($bStrict, $bRecursive);
					}
					else
					{
						$sValue = $oNode->getText($bStrict);

						if(!is_null($sValue))
						{
							$aArray[$sKey] = $sValue;
						}
					}
				}
			}
		}

		return $aArray;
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