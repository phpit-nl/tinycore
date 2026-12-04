<?php

namespace XML;

class NodeCollection
{
	protected $aNodes = null;

	public function __construct($aNodes = [], $bIgnoreComments = false)
	{
		if(is_string($aNodes))
		{
			$aNodes = Helper::parseCollectionFromXml($aNodes, $bIgnoreComments);
		}

		$this->aNodes = $aNodes;
	}

	// Get first matching child node for every node in the collection
	public function child($sSelector = null)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			$aChildren = $oNode->getChildren();

			foreach($aChildren as $oChild)
			{
				if(!in_array($oChild, $aNodes, true) && $oChild->isMatch($sSelector))
				{
					$aNodes[] = $oChild;
					break;
				}
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get all matching child nodes for every node in the collection
	public function children($sSelector = null)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			$aChildren = $oNode->getChildren();

			foreach($aChildren as $oChild)
			{
				if(!in_array($oChild, $aNodes, true) && $oChild->isMatch($sSelector))
				{
					$aNodes[] = $oChild;
				}
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get first matching ancestor for every node in the collection
	public function closest($sSelector = null)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			$oParent = $oNode->getParent();

			while(!is_null($oParent))
			{
				if(!in_array($oParent, $aNodes, true) && $oParent->isMatch($sSelector))
				{
					$aNodes[] = $oParent;
					break;
				}

				$oParent = $oParent->getParent();
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get every other node from the collection, starting at index 0
	public function even()
	{
		return $this->pickIncrement(2, 0);
	}

	// Get every matching node for every node in the collection
	public function filter($sSelector = null)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			if(!in_array($oNode, $aNodes, true) && $oNode->isMatch($sSelector))
			{
				$aNodes[] = $oNode;
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get every matching decendant node for every node in the collection
	public function find($sSelector = null)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			$this->_find($oNode, $sSelector, $aNodes);
		}

		return new NodeCollection($aNodes);
	}

	private function _find($oNode, $sSelector, &$aNodes)
	{
		$aChildren = $oNode->getChildren();

		foreach($aChildren as $oChild)
		{
			if(!in_array($oChild, $aNodes, true) && $oChild->isMatch($sSelector))
			{
				$aNodes[] = $oChild;
			}

			$this->_find($oChild, $sSelector, $aNodes);
		}
	}

	// Get first matching node in the collection
	public function first($sSelector = null)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			if(!in_array($oNode, $aNodes, true) && $oNode->isMatch($sSelector))
			{
				$aNodes[] = $oNode;
				break;
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get nodes from collection
	public function get($iStart = null, $iLength = null)
	{
		if(is_null($iStart))
		{
			return $this->aNodes;
		}

		if(!is_int($iLength))
		{
			$iLength = sizeof($this->aNodes) - $iStart;
		}

		return array_slice($this->aNodes, $iStart, $iLength, false);
	}

	// Get all nodes from collection
	public function getAll()
	{
		return $this->aNodes;
	}

	// Get the number of node in the collection
	public function getCount()
	{
		return count($this->aNodes);
	}

	// Get first node in the collection
	public function getFirst()
	{
		return $this->getOne(0);
	}

	// Get last node in the collection
	public function getLast()
	{
		return $this->getOne(-1);
	}

	// Get one node from the collection
	public function getOne($iIndex = 0)
	{
		if($iIndex === 'first')
		{
			$iIndex = 0;
		}
		elseif($iIndex === 'last')
		{
			$iIndex = sizeof($this->aNodes) - 1;
		}
		elseif($iIndex < 0)
		{
			$iIndex = sizeof($this->aNodes) + $iIndex;
		}

		if(isset($this->aNodes[$iIndex]))
		{
			return $this->aNodes[$iIndex];
		}

		return null;
	}

	// Get the number of nodes in the collection
	public function getSize()
	{
		return sizeof($this->aNodes);
	}

	// Get some nodes from the collection
	public function getSome($aIndexes)
	{
		$aNodes = [];

		foreach($aIndexes as $iIndex)
		{
			$oNode = $this->getOne($iIndex);

			if($oNode && !in_array($oNode, $aNodes, true))
			{
				$aNodes[] = $oNode;
			}
		}

		return $aNodes;
	}

	// Get last matching node in the collection
	public function last($sSelector = null)
	{
		$aNodes = [];

		foreach(array_reverse($this->aNodes) as $oNode)
		{
			if(!in_array($oNode, $aNodes, true) && $oNode->isMatch($sSelector))
			{
				$aNodes[] = $oNode;
				break;
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get subset of nodes
	public function limit($iLimit = 1)
	{
		if($iLimit < 0)
		{
			return $this->slice($iLimit, null);
		}

		return $this->slice(0, $iLimit);
	}

	// Merge a sets of nodes with the collection ($aNodes can be another NodeCollection, an array of Nodes or a single Node)
	public function merge($aNodes)
	{
		$aNodeTypes = array('XML\Node', 'XML\CommentNode', 'XML\ElementNode', 'XML\TextNode');

		if(!is_array($aNodes))
		{
			if(is_object($aNodes))
			{
				$sType = get_class($aNodes);

				if(in_array($sType, $aNodeTypes))
				{
					$aNodes = array($aNodes);
				}
				elseif($sType === 'XML\NodeCollection')
				{
					$aNodes = $aNodes->getAll();
				}
				else
				{
					$aNodes = [];
				}
			}
			else
			{
				$aNodes = [];
			}
		}

		foreach($aNodes as $oNode)
		{
			if(is_object($oNode) && in_array(get_class($oNode), $aNodeTypes) && !in_array($oNode, $this->aNodes, true))
			{
				$this->aNodes[] = $oNode;
			}
		}

		return $this;
	}

	// Get all matching next node for every node in the collection
	public function next($sSelector = null)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			$oNext = $oNode->getNext();

			if(!is_null($oNext) && !in_array($oNext, $aNodes, true) && !$oNext->isMatch($sSelector))
			{
				$aNodes[] = $oNext;
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get every not-matching node in the collection
	public function not($sSelector = null)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			if(!in_array($oNode, $aNodes, true) && !$oNode->isMatch($sSelector))
			{
				$aNodes[] = $oNode;
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get every other node from the collection, starting at index 1
	public function odd()
	{
		return $this->pickIncrement(2, 1);
	}

	// Get matching parent node for every node in the collection
	public function parent($sSelector = null)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			$oParent = $oNode->getParent();

			if(!is_null($oParent) && !in_array($oParent, $aNodes, true) && $oParent->isMatch($sSelector))
			{
				$aNodes[] = $oParent;
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get all matching ancestor nodes for every node in the collection
	public function parents($sSelector = null)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			$oParent = $oNode->getParent();

			while(!is_null($oParent))
			{
				if(!in_array($oParent, $aNodes, true) && $oParent->isMatch($sSelector))
				{
					$aNodes[] = $oParent;
				}

				$oParent = $oParent->getParent();
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get subset of nodes - Get nodes on given $aIndexes
	public function pick($aIndexes)
	{
		$aNodes = [];

		foreach($this->aNodes as $i => $oNode)
		{
			if(in_array($i, $aIndexes) && !in_array($oNode, $aNodes, true))
			{
				$aNodes[] = $oNode;
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get subset of nodes - Get every {increment}th node, starting from {start}.
	public function pickIncrement($iIncrement, $iStart = 0)
	{
		$aNodes = [];

		foreach($this->aNodes as $i => $oNode)
		{
			if(($i >= $iStart) && (($i - $iStart) % $iIncrement === 0) && !in_array($oNode, $aNodes, true))
			{
				$aNodes[] = $oNode;
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get all matching previous node for every node in the collection
	public function prev($sSelector = null)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			$oParent = $oNode->getPrev();

			if(!is_null($oParent) && !in_array($oParent, $aNodes, true) && !$oParent->isMatch($sSelector))
			{
				$aNodes[] = $oParent;
			}
		}

		return new NodeCollection($aNodes);
	}

	// Rebuild nodes to XML output
	public function rebuild($iLayer = true)
	{
		return $this->toString($iLayer, array('lowercase' => true, 'whitespace' => true, 'xml' => false));
	}

	// Get first matching sibling node for every node in the collection
	public function sibling($sSelector = null, $self = true)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			$aSiblings = $oNode->getSiblings();

			foreach($aSiblings as $oSibling)
			{
				if(!is_null($oSibling) && ($self || ($this !== $oSibling)) && !in_array($oSibling, $aNodes, true) && $oSibling->isMatch($sSelector))
				{
					$aNodes[] = $oSibling;
					break;
				}
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get all matching sibling nodes for every node in the collection
	public function siblings($sSelector = null, $self = true)
	{
		$aNodes = [];

		foreach($this->aNodes as $oNode)
		{
			$aSiblings = $oNode->getSiblings();

			foreach($aSiblings as $oSibling)
			{
				if(!is_null($oSibling) && ($self || ($this !== $oSibling)) && !in_array($oSibling, $aNodes, true) && $oSibling->isMatch($sSelector))
				{
					$aNodes[] = $oSibling;
				}
			}
		}

		return new NodeCollection($aNodes);
	}

	// Get subset of nodes
	public function slice($iStart, $iLength = null)
	{
		if(!is_int($iLength))
		{
			$iLength = sizeof($this->aNodes) - $iStart;
		}

		return new NodeCollection(array_slice($this->aNodes, $iStart, $iLength, false));
	}

	// Parse nodes to XML output
	public function toString($iLayer = false, $aOptions = [])
	{
		$aOptions = Helper::getXmlOptions($aOptions);

		$s = '';

		if($aOptions['xml'])
		{
			$s .= Helper::XML_HEADER_START . ' version="1.0" encoding="UTF-8" ' . Helper::XML_HEADER_END;

			if($aOptions['whitespace'])
			{
				$s .= "\r\n";
			}
		}

		foreach($this->aNodes as $iIndex => $oNode)
		{
			if($aOptions['whitespace'] && $iIndex)
			{
				$s .= "\r\n";
			}

			$s .= $oNode->toString($iLayer === false ? false : 0, $aOptions);
		}

		return $s;
	}
}