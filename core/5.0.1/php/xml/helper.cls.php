<?php

namespace XML;

class Helper
{
	const REGEX_ATTRIBUTE = '([a-zA-Z0-9:_\-]+(?:[=]["](?:[^"]*)["])?)'; // attr or attr="value"
	const REGEX_CDATA = '(<!\[CDATA\[(?:.*?)\]\]>)'; // <![CDATA[ ... ]]>
	const REGEX_COMMENT = '(<!--(?:.*?)-->)'; // <!-- ... -->
	// const REGEX_TAG = '([<][\/]?[a-zA-Z0-9:_]+(?:(?:[\s]+(?:[a-zA-Z0-9:_\-]+(?:(?:[\s]*)[=](?:[\s]*)["](?:[^"]*)["]))){0,})[\s]?[\/]?[>])';
	const REGEX_TAG = '([<][\/]?[a-zA-Z0-9:_]+(?:[^>]*?)[\/]?[>])';
	const REGEX_TAG_OPEN = '([<][a-zA-Z0-9:_]+(?:[^>]*?)[\/]?[>])';
	const REGEX_TAG_EMPTY = '([<][a-zA-Z0-9:_]+(?:[^>]*?)[\/][>])';
	const REGEX_TAG_CLOSE = '([<][\/][a-zA-Z0-9:_]+(?:[^>]*?)[>])';
	const XML_HEADER_START = '<' .'?' . 'xml';
	const XML_HEADER_END = '?' . '>';

	// See if string $a contains $b
	public static function contains($a, $b)
	{
		return (stripos($a, $b) !== false);
	}

	// See if string $a ends with $b
	public static function ends($a, $b)
	{
		return (strcasecmp(substr($a, strlen($a) - strlen($b)), $b) === 0);
	}

	// See if string $a equals $b
	public static function equals($a, $b)
	{
		return (strcasecmp($a, $b) === 0);
	}

	// Escape XML attribute values to avoid syntax errors
	public static function escapeAttribute($sValue)
	{
		if(is_null($sValue))
		{
			$sValue = 'null';
		}
		elseif(is_bool($sValue))
		{
			$sValue = ($sValue ? 'true' : 'false');
		}
		else
		{
			if(!is_string($sValue))
			{
				$sValue = strval($sValue);
			}

			$sValue = str_replace('&', '&amp;', $sValue);
			$sValue = str_replace('<', '&lt;', $sValue);
			$sValue = str_replace('>', '&gt;', $sValue);
			$sValue = str_replace('"', '&quot;', $sValue);
			$sValue = str_replace('\'', '&apos;', $sValue);
		}

		return $sValue;
	}

	// Escape XML comment nodes to avoid syntax errors
	public static function escapeComment($sComment)
	{
		return '<!-- ' . str_replace('-->', '----><!-->', $sComment) . ' -->';
	}

	// Escape XML text nodes to avoid syntax errors (auto detects if CDATA blocks are required)
	public static function escapeText($sText, $bStrict = false)
	{
		if(false) // if($bStrict || (strpos($sText, '<![CDATA[') !== false) || (strpos($sText, ']]>') !== false))
		{
			$sText = '<![CDATA[' . implode(']]]]><![CDATA[>', explode(']]>', $sText)) . ']]>';
		}
		else
		{
			$sText = str_replace('&', '&amp;', $sText);
			$sText = str_replace('<', '&lt;', $sText);
			$sText = str_replace('>', '&gt;', $sText);
			$sText = str_replace('"', '&quot;', $sText);
			$sText = str_replace('\'', '&apos;', $sText);
		}

		return $sText;
	}

	// Get XML parsing $aOptions for rebuilding XML DOM.
	public static function getXmlOptions($aOptions = [])
	{
		return array_merge(array(
			'cdata' => false, // true: Wrap ALL textnodes with <![CDATA[ ... ]]>
			'empty' => false, // true: Use empty tags "<tag></tag>" instead of "<tag />"
			'lowercase' => false, // true: Force tagnames and attributenames to lowercase
			'whitespace' => true, // Add breaks (\r\n) and tabs (\t) to create pretty XML flow
			'xml' => true // Add "<xml version="1.0" encoding="UTF-8">" on top of output
		), $aOptions);
	}

	public static function isAttribute($sXml)
	{
		return (preg_match('/^' . Helper::REGEX_ATTRIBUTE . '$/', $sXml) > 0);
	}

	public static function isCDATA($sXml)
	{
		return (preg_match('/^' . Helper::REGEX_CDATA . '$/', $sXml) > 0);
	}

	public static function isCloseTag($sXml)
	{
		return (preg_match('/^' . Helper::REGEX_TAG_CLOSE . '$/', $sXml) > 0);
	}

	public static function isComment($sXml)
	{
		return (preg_match('/^' . Helper::REGEX_COMMENT . '$/', $sXml) > 0);
	}

	public static function isEmptyTag($sXml)
	{
		return (preg_match('/^' . Helper::REGEX_TAG_EMPTY . '$/', $sXml) > 0);
	}

	public static function isOpenTag($sXml)
	{
		return (preg_match('/^' . Helper::REGEX_TAG_OPEN . '$/', $sXml) > 0);
	}

	public static function isTag($sXml)
	{
		return (preg_match('/^' . Helper::REGEX_TAG . '$/', $sXml) > 0);
	}

	public static function isText($sXml)
	{
		return !(self::isTag($sXml) || self::isComment($sXml) || self::isCDATA($sXml));
	}

	public static function parseAttribute($sXml)
	{
		$aAttribute = null;

		if(self::isAttribute($sXml))
		{
			$aAttribute = array('key' => '', 'value' => null);

			if($iOffset = strpos($sXml, '='))
			{
				$aAttribute['key'] = trim(substr($sXml, 0, $iOffset));
				$sXml = substr($sXml, $iOffset + 1);

				if(self::starts($sXml, '"'))
				{
					$aAttribute['value'] = trim(substr($sXml, 1, -1));
				}
				else
				{
					$aAttribute['value'] = trim($sXml);
				}
			}
			else
			{
				$aAttribute['key'] = trim($sXml);
			}
		}

		return $aAttribute;
	}

	public static function parseAttributes($sXml)
	{
		$aResult = [];

		// Find attributes
		$sRegex = '/' . self::REGEX_ATTRIBUTE . '/';
		$aAttrbutes = preg_split($sRegex, $sXml, null, PREG_SPLIT_NO_EMPTY|PREG_SPLIT_DELIM_CAPTURE);

		foreach($aAttrbutes as $sAttribute)
		{
			$aAttribute = self::parseAttribute($sAttribute);

			if(!is_null($aAttribute))
			{
				$aResult[$aAttribute['key']] = $aAttribute['value'];
			}
		}

		return $aResult;
	}

	public static function parseCollectionFromXml($sXml, $bIgnoreComments = true)
	{
		$sXml = trim($sXml);

		if(Helper::ends($sXml, '.xml') && is_file($sXml))
		{
			$sXml = trim(file_get_contents($sXml));
		}

		// Fix \r\n
		$sXml = str_replace("\r\n", "\n", $sXml);
		$sXml = str_replace("\r", "\n", $sXml);

		// Ignore XML header (if any)
		if(Helper::starts($sXml, Helper::XML_HEADER_START))
		{
			$iOffset = strpos($sXml, Helper::XML_HEADER_END);

			if($iOffset !== false)
			{
				$sXml = trim(substr($sXml, $iOffset + strlen(Helper::XML_HEADER_END)));
			}
			else
			{
				throw new \Exception('XML: Invalid XML header.');
			}
		}

		$aNodes = Helper::parseXml($sXml);

		$oActiveNode = null;
		$aCollection = [];

		foreach($aNodes as $i => $sNode)
		{
			if(is_null($oActiveNode)) // No RootNode detected (yet)
			{
				if(Helper::isTag($sNode))
				{
					if(Helper::isCloseTag($sNode))
					{
						throw new \Exception('XML: Cannot close </' . $aTag['name'] . '> when no tags are open.');
					}
					elseif(Helper::isEmptyTag($sNode))
					{
						$aCollection[] = new ElementNode($sNode);
					}
					else
					{
						$oActiveNode = new ElementNode($sNode);
						$aCollection[] = $oActiveNode;
					}
				}
				elseif(Helper::isComment($sNode))
				{
					if(!$bIgnoreComments)
					{
						$aCollection[] = new CommentNode($sNode);
					}
				}
				elseif(Helper::isCDATA($sNode))
				{
					$aCollection[] = new TextNode($sNode);
				}
				elseif(trim($sNode) !== '') // if(Helper::isText($sNode))
				{
					$aCollection[] = new TextNode($sNode);
				}
			}
			elseif(Helper::isTag($sNode))
			{
				$aTag = Helper::parseTag($sNode);

				if(Helper::isCloseTag($sNode))
				{
					if(strcasecmp($oActiveNode->getName(), $aTag['name']) === 0)
					{
						$oActiveNode = $oActiveNode->getParent();
					}
					else
					{
						throw new \Exception('XML: Cannot close </' . $aTag['name'] . '> when <' . $oActiveNode->getName() . '> is open.');
					}
				}
				else
				{
					$oChild = new ElementNode($aTag);

					if(Helper::isEmptyTag($sNode))
					{
						$oActiveNode->addChild($oChild);
					}
					else // if(Helper::isOpenTag($sNode))
					{
						$oActiveNode->addChild($oChild);
						$oActiveNode = $oChild;
					}
				}
			}
			elseif(Helper::isComment($sNode))
			{
				if(!$bIgnoreComments)
				{
					$oActiveNode->addChild(new CommentNode($sNode));
				}
			}
			elseif(Helper::isCDATA($sNode))
			{
				$oActiveNode->addChild(new TextNode($sNode));
			}
			elseif(trim($sNode) !== '') // if(Helper::isText($sNode))
			{
				$oActiveNode->addChild(new TextNode($sNode));
			}
		}

		return $aCollection;
	}

	public static function parseDomFromXml($sXml, $bIgnoreComments = true)
	{
		$sXml = trim($sXml);

		if(Helper::ends($sXml, '.xml') && is_file($sXml))
		{
			$sXml = trim(file_get_contents($sXml));
		}

		// Fix \r\n
		$sXml = str_replace("\r\n", "\n", $sXml);
		$sXml = str_replace("\r", "\n", $sXml);

		// Fetch XML version/encoding (if any)
		if(Helper::starts($sXml, Helper::XML_HEADER_START))
		{
			$iOffset = strpos($sXml, Helper::XML_HEADER_END);

			if($iOffset !== false)
			{
				// <xml version="1.0" encoding="UTF-8">;
				$sHeaderAttributes = trim(substr($sXml, strlen(Helper::XML_HEADER_START), $iOffset - strlen(Helper::XML_HEADER_START)));
				$sXml = trim(substr($sXml, $iOffset + strlen(Helper::XML_HEADER_END)));

				// Parse attributes (if any)
				$aAttributes = Helper::parseAttributes($sHeaderAttributes);
			}
			else
			{
				throw new \Exception('XML: Invalid XML header.');
			}
		}
		else
		{
			$aAttributes = [];
		}

		$aNodes = Helper::parseXml($sXml);

		$oActiveNode = null;
		$oRoot = null;

		foreach($aNodes as $i => $sNode)
		{
			if(is_null($oActiveNode)) // No RootNode detected (yet)
			{
				if($oRoot)
				{
					throw new \Exception('XML: Multiple RootNodes are not allowed in XML! Please use Helper::parseCollectionFromXml().');
				}

				if(Helper::isTag($sNode))
				{
					if(Helper::isCloseTag($sNode))
					{
						throw new \Exception('XML: Cannot close </' . $aTag['name'] . '> when no tags are open.');
					}

					$oActiveNode = new ElementNode($sNode);
					$oRoot = $oActiveNode;

					if(Helper::isEmptyTag($sNode))
					{
						break;
					}
				}
				elseif(trim($sNode) !== '')
				{
					throw new \Exception('XML: Invalid Node outside of RootNode: ' . $sNode);
				}
			}
			elseif(Helper::isTag($sNode))
			{
				$aTag = Helper::parseTag($sNode);

				if(Helper::isCloseTag($sNode))
				{
					if(strcasecmp($oActiveNode->getName(), $aTag['name']) === 0)
					{
						$oActiveNode = $oActiveNode->getParent();
					}
					else
					{
						throw new \Exception('XML: Cannot close </' . $aTag['name'] . '> when <' . $oActiveNode->getName() . '> is open.');
					}
				}
				else
				{
					$oChild = new ElementNode($aTag);

					if(Helper::isEmptyTag($sNode))
					{
						$oActiveNode->addChild($oChild);
					}
					else // if(Helper::isOpenTag($sNode))
					{
						$oActiveNode->addChild($oChild);
						$oActiveNode = $oChild;
					}
				}
			}
			elseif(Helper::isComment($sNode))
			{
				if(!$bIgnoreComments)
				{
					$oActiveNode->addChild(new CommentNode($sNode));
				}
			}
			elseif(Helper::isCDATA($sNode))
			{
				$oActiveNode->addChild(new TextNode($sNode));
			}
			elseif(trim($sNode) !== '') // if(Helper::isText($sNode))
			{
				$oActiveNode->addChild(new TextNode($sNode));
			}
		}

		return array($oRoot, $aAttributes);
	}


	/*
		Parse jquery-style selectors to an array
		tagname					->		array('type' => 'tag', 'name' => 'tagname')
		[attr*="value"]			->		array('type' => 'attribute', 'name' => 'attr', 'method' => '*', 'value' => 'match')
		:pseudo-filter(n)		->		array('type' => 'pseudo', 'name' => 'pseudo-filter', 'value' => 'n')
	*/
	public static function parseFilter($sSelector)
	{
		if(is_string($sSelector) && !empty($sSelector))
		{
			$aMatches = [];

			$sRegex = '/^([a-zA-Z0-9_]+(?:[:][a-zA-Z0-9_]+)?)$/';
			if(preg_match($sRegex, $sSelector, $aMatches)) // tag, namespace:tag
			{
				return ['selector' => $sSelector, 'type' => 'tag', 'name' => $aMatches[1]];
			}

			$sRegex = '/^(?:[\[]([a-zA-Z0-9_:\-]+)(?:([^a-zA-Z0-9_:\-])?="([^"]*)")?[\]])$/';
			if(preg_match($sRegex, $sSelector, $aMatches)) // [attribute], [attribute="value"], [attribute*="value"]
			{
				return ['selector' => $sSelector, 'type' => 'attribute', 'name' => $aMatches[1], 'method' => isset($aMatches[2]) ? $aMatches[2] : '', 'value' => isset($aMatches[3]) ? $aMatches[3] : null];
			}

			$sRegex = '/^([:]([a-zA-Z0-9\-]+)(?:([(])([^)]*)([)]))?)$/';
			if(preg_match($sRegex, $sSelector, $aMatches)) // :pseudo-filter(5)
			{
				return ['selector' => $sSelector, 'type' => 'pseudo', 'name' => $aMatches[2], 'value' => isset($aMatches[4]) ? $aMatches[4] : null];
			}

			echo "\r\nError while parsing invalid filter.";

			if(!defined('DEBUG_MODE') || DEBUG_MODE)
			{
				echo "\r\n\r\nFilter: {$sSelector}\r\n\r\n";
				echo 'Filter is not a valid "tag", "[attribute]" or ":pseudo"';

				echo "\r\n\r\n\r\n\r\nBACKTRACE:\r\n";
				foreach(debug_backtrace() as $debug_index => $debug_error) { if($debug_index < 1) { echo "\r\n---\t\tBacktrace starts at: " . basename(__FILE__) . ':' . __LINE__; } echo "\r\n#" . (($debug_index < 10) ? '0' : '') . $debug_index . "\t\t" . (empty($debug_error['class']) ? '' : $debug_error['class'] . '::') . (empty($debug_error['function']) ? 'Executing' : $debug_error['function'] . '() | Executed at') . ': ' . (empty($debug_error['file']) ? '???' : basename($debug_error['file']) . ':' . $debug_error['line']); } exit;
			}

			exit;
		}

		return null;
	}

	public static function parseTag($sXml)
	{
		$aTag = null;

		if(self::isTag($sXml))
		{
			$aTag = array('name' => '', 'close' => false, 'empty' => false, 'attributes' => []);
			$sXml = trim(substr($sXml, 1, -1)); // Strip "<" and ">"

			// Find close/empty
			if(self::starts($sXml, '/'))
			{
				$aTag['close'] = true;
				$sXml = trim(substr($sXml, 1));
			}
			elseif(self::ends($sXml, '/'))
			{
				$aTag['empty'] = true;
				$sXml = trim(substr($sXml, 0, -1));
			}

			// Find tag
			$iOffset = strpos($sXml, ' ');

			if($iOffset !== false)
			{
				$aTag['name'] = substr($sXml, 0, $iOffset);
				$sXml = trim(substr($sXml, $iOffset));

				// Find attributes
				$aTag['attributes'] = Helper::parseAttributes($sXml);
			}
			else
			{
				$aTag['name'] = trim($sXml);
			}
		}

		return $aTag;
	}

	public static function parseXml(&$sXml)
	{
		$sRegex = '/' . Helper::REGEX_COMMENT . '|' . Helper::REGEX_CDATA . '|' . Helper::REGEX_TAG . '/';
		$aMatches = preg_split($sRegex, $sXml, null, PREG_SPLIT_NO_EMPTY|PREG_SPLIT_DELIM_CAPTURE);

		return $aMatches;
	}

	// See if string $a starts with $b
	public static function starts($a, $b)
	{
		return (strcasecmp(substr($a, 0, strlen($b)), $b) === 0);
	}

	// Escape XML attribute values to avoid syntax errors
	public static function unescapeAttribute($sValue)
	{
		if(is_string($sValue))
		{
			if($sValue === 'null')
			{
				$sValue = null;
			}
			elseif($sValue === 'true')
			{
				$sValue = true;
			}
			elseif($sValue === 'false')
			{
				$sValue = false;
			}
			elseif(is_numeric($sValue))
			{
				$sValue = floatval($sValue);
			}
			else
			{
				$sValue = str_replace('&lt;', '<', $sValue);
				$sValue = str_replace('&gt;', '>', $sValue);
				$sValue = str_replace('&quot;', '"', $sValue);
				$sValue = str_replace('&apos;', '\'', $sValue);
				$sValue = str_replace('&amp;', '&', $sValue);
			}
		}

		return $sValue;
	}

	// Escape XML comment nodes to avoid syntax errors
	public static function unescapeComment($sComment)
	{
		if(is_string($sComment))
		{
			if(Helper::starts($sComment, '<!--'))
			{
				if(Helper::ends($sComment, '-->'))
				{
					$sComment = trim(substr($sComment, 4, -3));
				}
				else
				{
					$sComment = trim(substr($sComment, 4));
				}
			}

			$sComment = str_replace('--><!--', '', $sComment);
		}

		return $sComment;
	}

	// Escape XML text nodes to avoid syntax errors (auto detects if CDATA blocks are required)
	public static function unescapeText($sText)
	{
		if(is_string($sText))
		{
			if(Helper::starts($sText, '<![CDATA['))
			{
				if(Helper::ends($sText, ']]>'))
				{
					$sText = trim(substr($sText, 9, -3));
				}
				else
				{
					$sText = trim(substr($sText, 9));
				}

				$sText = str_replace(']]><![CDATA[', '', $sText);
			}
			else
			{
				$sText = str_replace('&lt;', '<', $sText);
				$sText = str_replace('&gt;', '>', $sText);
				$sText = str_replace('&quot;', '"', $sText);
				$sText = str_replace('&apos;', '\'', $sText);
				$sText = str_replace('&amp;', '&', $sText);
			}
		}

		return $sText;
	}
}
