<?php

/*
	UBB Tags:

	- [h1], [h2], [h3], [h4], [h5], [h6] (Headers)
	- [p], [p1], [p2], [p3], [p4], [p5], [p6] (Paragraphs)
	- [ul], [ol], [li] (List)
	- [php], [javascript], [css], [code] (Code fragments)

	- [b], [i], [u], [s], [sub], [sup],
	- [m1], [m2], [m3], [m4], [m5], [m6], [c1], [c2], [c3], [c4], [c5], [c6] (Markings and colors)

	- [hr] (!no closing)

	- [image="URL"]Description[/image]
	- [video="URL"]Description[/video]
	- [url="URL"]LABEL[/url]

	- [left], [right], [center], [justify] (Alignment)


	Do not use:
	[font], [color], [size], [table], [tr], [td]
*/

	class clsUbb
	{
		public static $_UBB_ALL_ELEMENTS = array('b', 'c1', 'c2', 'c3', 'c4', 'c5', 'c6', 'center', 'code', 'css', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'hr', 'i', 'image', 'javascript', 'justify', 'left', 'li', 'm1', 'm2', 'm3', 'm4', 'm5', 'm6', 'ol', 'p', 'p1', 'p2', 'p3', 'p4', 'p5', 'p6', 'php', 'right', 's', 'sub', 'sup', 'ul', 'u', 'url', 'video');
		public static $_UBB_WRAPPER_ELEMENTS = array('left', 'right', 'center', 'justify'); // Cannot be nested
		public static $_UBB_BLOCK_ELEMENTS = array('h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'p1', 'p2', 'p3', 'p4', 'p5', 'p6', 'ul', 'ol', 'php', 'javascript', 'css', 'code'); // Can only benested in wrapping elements
		public static $_UBB_STYLED_ELEMENTS = array('m1', 'm2', 'm3', 'm4', 'm5', 'm6', 'c1', 'c2', 'c3', 'c4', 'c5', 'c6');
		public static $_UBB_LINK_ELEMENTS = array('url');
		public static $_UBB_LIST_ELEMENTS = array('li');
		public static $_UBB_NATIVE_ELEMENTS = array('b', 'i', 'u', 's', 'sub', 'sup');
		public static $_UBB_MEDIA_ELEMENTS = array('image', 'video');
		public static $_UBB_UNCLOSED_ELEMENTS = array('hr'); // No closing tag
		public static $_UBB_REMOVE_ELEMENTS = array('font', 'color', 'size', 'table', 'tr', 'td');
		public static $_UBB_MERGE_ELEMENTS = array('left', 'right', 'center', 'justify', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'p1', 'p2', 'p3', 'p4', 'p5', 'p6', 'ul', 'ol', 'b', 'i', 'u', 's', 'sub', 'sup', 'm1', 'm2', 'm3', 'm4', 'm5', 'm6', 'c1', 'c2', 'c3', 'c4', 'c5', 'c6'); // Elements that can be merged

		public static function repairUbb(string $sUbb)
		{
			// Replace deprecated tags
			$sUbb = self::replaceUbb($sUbb, '[p]', '[p1]');
			$sUbb = self::replaceUbb($sUbb, '[/p]', '[/p1]');
			$sUbb = self::replaceUbb($sUbb, '[mark]', '[m1]');
			$sUbb = self::replaceUbb($sUbb, '[/mark]', '[/m1]');

			$aUbb = self::splitUbb($sUbb);
			$aStack = [];
			$iOpenWrapper = 0;
			$iOpenBlock = 0;
			$sLinkStyle = '';

			$sUbb = '';

			for($i = 0; $i < sizeof($aUbb); $i++)
			{
				if(empty($aUbb[$i]))
				{
					// Skip element
				}
				elseif($aUbb[$i]['tag'])
				{
					if($aUbb[$i]['open'])
					{
						// Opening element
						if(in_array($aUbb[$i]['tag'], self::$_UBB_WRAPPER_ELEMENTS)) // left|center|Right|justified
						{
							// Close everything
							while(sizeof($aStack) > 0)
							{
								$sTag = array_pop($aStack);
								$sUbb .= '[/' . $sTag . ']';
							}

							$iOpenWrapper = 1;
							$iOpenBlock = 0;

							array_push($aStack, $aUbb[$i]['tag']);
							$sUbb .= '[' . $aUbb[$i]['tag'] . ']';
						}
						else if(in_array($aUbb[$i]['tag'], self::$_UBB_BLOCK_ELEMENTS)) // h1|h2|h3|p1|p2|p3|php|js|css
						{
							// Close everything but WrapperElement (if any)
							while(sizeof($aStack) > $iOpenWrapper)
							{
								$sTag = array_pop($aStack);
								$sUbb .= '[/' . $sTag . ']';
							}

							$iOpenBlock = 1;

							array_push($aStack, $aUbb[$i]['tag']);
							$sUbb .= '[' . $aUbb[$i]['tag'] . ']';
						}
						else if(in_array($aUbb[$i]['tag'], self::$_UBB_STYLED_ELEMENTS)) // m1|m2|c1|c2
						{
							$bIgnoreElement = false;

							// See if any StyledElement is open
							foreach(self::$_UBB_STYLED_ELEMENTS as $sTag)
							{
								if(in_array($sTag, $aStack))
								{
									$bIgnoreElement = true;
									break;
								}
							}

							if(!$bIgnoreElement)
							{
								array_push($aStack, $aUbb[$i]['tag']);
								$sUbb .= '[' . $aUbb[$i]['tag'] . ']';
							}
						}
						else if(in_array($aUbb[$i]['tag'], self::$_UBB_LIST_ELEMENTS)) // li
						{
							$bIgnoreElement = false;

							if(in_array('li', $aStack))
							{
								$bIgnoreElement = true;
							}
							elseif(!in_array('ul', $aStack) && !in_array('ol', $aStack))
							{
								$bIgnoreElement = true;
							}

							if(!$bIgnoreElement)
							{
								array_push($aStack, $aUbb[$i]['tag']);
								$sUbb .= '[' . $aUbb[$i]['tag'] . ']';
							}
						}
						else if(in_array($aUbb[$i]['tag'], self::$_UBB_LINK_ELEMENTS)) // url
						{
							$bIgnoreElement = false;

							if(in_array('url', $aStack)) // LinkElement is already open
							{
								$bIgnoreElement = true;
							}

							$sLinkUbb = '[' . $aUbb[$i]['tag'] . ($aUbb[$i]['attribute'] ? '="' . $aUbb[$i]['attribute'] . '"' : '="#"') . ']';
							$sLinkStyle = '';

/*
							for($j = ($i + 1); $j < sizeof($aUbb); $j++)
							{
								if($aUbb[$j]['tag'])
								{
									if(in_array($aUbb[$j]['tag'], self::$_UBB_LINK_ELEMENTS))
									{
										break;
									}
									elseif(in_array($aUbb[$j]['tag'], self::$_UBB_STYLED_ELEMENTS))
									{
										$sLinkStyle = $aUbb[$j]['tag'];
										$aUbb[$j] = false;
									}
								}
							}

							if($sLinkStyle)
							{
								$sUbb .= '[' . $sLinkStyle . ']';
							}
*/

							if(!$bIgnoreElement)
							{
								array_push($aStack, $aUbb[$i]['tag']);
								$sUbb .= '[' . $aUbb[$i]['tag'] . ($aUbb[$i]['attribute'] ? '="' . $aUbb[$i]['attribute'] . '"' : '="#"') . ']';
							}
						}
						else if(in_array($aUbb[$i]['tag'], self::$_UBB_UNCLOSED_ELEMENTS)) // hr
						{
							$sUbb .= '[' . $aUbb[$i]['tag'] . ($aUbb[$i]['attribute'] ? '="' . $aUbb[$i]['attribute'] . '"' : '') . ']';
						}
						else if(in_array($aUbb[$i]['tag'], self::$_UBB_MEDIA_ELEMENTS)) // image|video
						{
							$sUbb .= '[' . $aUbb[$i]['tag'] . ($aUbb[$i]['attribute'] ? '="' . $aUbb[$i]['attribute'] . '"' : '="#"') . ']';

							if(!empty($aUbb[$i + 1]) && !empty($aUbb[$i + 1]['tag']) && empty($aUbb[$i + 1]['open']) && (strcasecmp($aUbb[$i + 1]['tag'], $aUbb[$i]['tag']) === 0))
							{
								// Found closing tag
								$sUbb .= '[/' . $aUbb[$i]['tag'] . ']';
								$aUbb[$i + 1] = false;
							}
							elseif(!empty($aUbb[$i + 1]) && empty($aUbb[$i + 1]['tag']) && !empty($aUbb[$i + 2]) && !empty($aUbb[$i + 2]['tag']) && empty($aUbb[$i + 2]['open']) && (strcasecmp($aUbb[$i + 2]['tag'], $aUbb[$i]['tag']) === 0))
							{
								// Found description and closing tag
								$sUbb .= $aUbb[$i + 1]['text'];
								$sUbb .= '[/' . $aUbb[$i]['tag'] . ']';
								$aUbb[$i + 1] = false;
								$aUbb[$i + 2] = false;
							}
							else
							{
								// Cannot find closing tag
								$sUbb .= '[/' . $aUbb[$i]['tag'] . ']';
							}
						}
						else if(in_array($aUbb[$i]['tag'], self::$_UBB_NATIVE_ELEMENTS)) // b|i|u|s|sub|sup
						{
							$bIgnoreElement = false;

							if(in_array($aUbb[$i]['tag'], $aStack)) // NativeElement is already in stack, ignore element
							{
								$bIgnoreElement = true;
							}

							if(!$bIgnoreElement)
							{
								array_push($aStack, $aUbb[$i]['tag']);
								$sUbb .= '[' . $aUbb[$i]['tag'] . ']';
							}
						}
					}
					else
					{
						// Closing element
						if(in_array($aUbb[$i]['tag'], $aStack))
						{
							if(in_array($aUbb[$i]['tag'], self::$_UBB_WRAPPER_ELEMENTS)) // left|center|right|justified
							{
								// Close everything
								while(sizeof($aStack))
								{
									$sTag = array_pop($aStack);
									$sUbb .= '[/' . $sTag . ']';
								}

								$iOpenWrapper = 0;
								$iOpenBlock = 0;
							}
							else if(in_array($aUbb[$i]['tag'], self::$_UBB_BLOCK_ELEMENTS)) // h1|h2|h3|p1|p2|p3|php|js|css
							{
								// Close everything
								while(sizeof($aStack) > $iOpenWrapper)
								{
									$sTag = array_pop($aStack);
									$sUbb .= '[/' . $sTag . ']';
								}

								$iOpenBlock = 0;
							}
							else
							{
								if(!in_array($aUbb[$i]['tag'], self::$_UBB_UNCLOSED_ELEMENTS))
								{
									while(in_array($aUbb[$i]['tag'], $aStack))
									{
										$sTag = array_pop($aStack);
										$sUbb .= '[/' . $sTag . ']';

										if(strcasecmp($aUbb[$i]['tag'], 'url') === 0) // LinkElement is already open
										{
											if($sLinkStyle)
											{
												$sUbb .= '[/' . $sLinkStyle . ']';
												$sLinkStyle = '';
											}
										}
									}
								}
							}
						}
					}
				}
				else
				{
					// TextNode
					if(isset($aUbb[$i]['text']))
					{
						$sUbb .= $aUbb[$i]['text'];
					}
				}
			}

			// Close everything
			while(sizeof($aStack))
			{
				$sTag = array_pop($aStack);
				$sUbb .= '[/' . $sTag . ']';
			}

			foreach(self::$_UBB_MERGE_ELEMENTS as $sTag)
			{
				$sUbb = self::replaceUbb($sUbb, '[' . $sTag . '][/' . $sTag . ']', '');
				$sUbb = self::replaceUbb($sUbb, '[/' . $sTag . '][' . $sTag . ']', '');
			}

			return $sUbb;
		}

		public static function replaceUbb(string $sUbb, string $sSearch, string $sReplace)
		{
			while(strpos($sUbb, $sSearch) !== false)
			{
				$sUbb = str_replace($sSearch, $sReplace, $sUbb);
			}

			return $sUbb;
		}

		public static function splitUbb(string $sUbb)
		{
			$aStack = [];
			$iOffset1 = strpos($sUbb, '[');

			while($iOffset1 !== false)
			{
				if($iOffset1 > 0)
				{
					$aStack[] = array('tag' => null, 'text' => substr($sUbb, 0, $iOffset1));
				}

				$iOffset2 = strpos($sUbb, ']', $iOffset1 + 1);
				$iOffset3 = strpos($sUbb, '=', $iOffset1 + 1);
				$iOffset4 = strpos($sUbb, '"', $iOffset1 + 1);

				if($iOffset2 !== false)
				{
					$sTagName = null;
					$bOpen = true;

					if($iOffset3 !== false)
					{
						if($iOffset3 < $iOffset2)
						{
							$sTagName = substr($sUbb, $iOffset1 + 1, $iOffset3 - ($iOffset1 + 1));

							if(substr($sTagName, 0, 1) == '/')
							{
								$sTagName = substr($sTagName, 1);
								$bOpen = false;
							}

							if(substr($sUbb, $iOffset3 + 1, 1) == '"')
							{
								$iOffset4 = strpos($sUbb, '"', $iOffset3 + 2);

								if($iOffset4 !== false)
								{
									$iOffset2 = strpos($sUbb, ']', $iOffset4 + 1);
									$aStack[] = array('tag' => $sTagName, 'attribute' => substr($sUbb, $iOffset3 + 2, $iOffset4 - ($iOffset3 + 2)), 'open' => $bOpen);
								}
								else
								{
									$aStack[] = array('tag' => $sTagName, 'attribute' => substr($sUbb, $iOffset3 + 1, $iOffset2 - ($iOffset3 + 1)), 'open' => $bOpen);
								}
							}
							else
							{
								$aStack[] = array('tag' => $sTagName, 'attribute' => substr($sUbb, $iOffset3 + 1, $iOffset2 - ($iOffset3 + 1)), 'open' => $bOpen);
							}
						}
						else
						{
							$sTagName = substr($sUbb, $iOffset1 + 1, $iOffset2 - ($iOffset1 + 1));

							if(substr($sTagName, 0, 1) == '/')
							{
								$sTagName = substr($sTagName, 1);
								$bOpen = false;
							}

							$aStack[] = array('tag' => $sTagName, 'attribute' => null, 'open' => $bOpen);
						}
					}
					else
					{
						$sTagName = substr($sUbb, $iOffset1 + 1, $iOffset2 - ($iOffset1 + 1));

						if(substr($sTagName, 0, 1) == '/')
						{
							$sTagName = substr($sTagName, 1);
							$bOpen = false;
						}

						$aStack[] = array('tag' => $sTagName, 'attribute' => null, 'open' => $bOpen);
					}

					$sUbb = substr($sUbb, $iOffset2 + 1);
				}
				else
				{
					$aStack[] = array('tag' => null, 'text' => substr($sUbb, $iOffset1));
					$sUbb = '';
				}

				$iOffset1 = strpos($sUbb, '[');
			}

			if(strlen($sUbb))
			{
				$aStack[] = array('tag' => null, 'text' => $sUbb);
			}

			return $aStack;
		}

		public static function parseBlock(mixed $sUbb, ?bool $bSeo = false, array|string|false $aAllowedTags = false, bool $bNoAutoParagraph = false)
		{
			$bDebug = false;
			$bSeo = !empty($bSeo);
			$bAutoParagraph = false;

			if(!is_string($sUbb) || (strlen($sUbb) < 1))
			{
				return '';
			}

			if(!is_array($aAllowedTags))
			{
				if(is_string($aAllowedTags))
				{
					$aAllowedTags = array('b', 'c1', 'c2', 'c3', 'c4', 'c5', 'c6', 'center', 'code', 'css', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'hr', 'i', 'image', 'javascript', 'justify', 'left', 'li', 'm1', 'm2', 'm3', 'm4', 'm5', 'm6', 'ol', 'p', 'p1', 'p2', 'p3', 'p4', 'p5', 'p6', 'php', 'right', 's', 'sub', 'sup', 'ul', 'u', 'url', 'video');
				}
				else
				{
					$aAllowedTags = false;
				}
			}

			$sString = self::repairUbb($sUbb);

			$sString = trim($sString);
			$sString = str_replace("\r\n", "\n", $sString);
			$sString = str_replace("\r", "\n", $sString);

			// $sString = str_replace("\n[ul]", "[ul]", $sString);
			$sString = str_replace("\n[li]", "[li]", $sString);
			$sString = str_replace("[/li]\n", "[/li]", $sString);
			$sString = str_replace("[/ul]\n", "[/ul]", $sString);
			$sString = str_replace("[/ol]\n", "[/ol]", $sString);

			if($bDebug)
			{
echo "\n\n\n<br>" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n\n\n";
print_r($sString);
echo "\n\n\n<br>" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n\n\n";
			}

			$aUbb = self::splitUbb($sString);


			$aUbbStack = [];
			$sUbbBuffer = '';

			$aHtmlStack = [];
			$sHtmlBuffer = '';

			$iWrapperElement = 0;
			$iBlockElement = 0;

			for($i = 0; $i < sizeof($aUbb); $i++)
			{
				if(empty($aUbb[$i]))
				{
					// Skip
				}
				elseif(is_array($aAllowedTags) && !empty($aUbb[$i]['tag']) && !in_array($aUbb[$i]['tag'], $aAllowedTags))
				{
					// Skip
				}
				elseif($aUbb[$i]['tag'])
				{
					if($aUbb[$i]['open'])
					{
						// Opening element
						if(in_array($aUbb[$i]['tag'], self::$_UBB_WRAPPER_ELEMENTS)) // left|center|right|justify
						{
							if($bAutoParagraph)
							{
								$bAutoParagraph = false;

								if($bSeo)
								{
									$sHtmlBuffer .= '</p>';
								}
								else
								{
									$sHtmlBuffer .= '</span>';
								}
							}

							$iWrapperElement++;

							array_push($aUbbStack, $aUbb[$i]['tag']);
							$sUbbBuffer .= '[' . $aUbb[$i]['tag'] . ']';

							array_push($aHtmlStack, 'div');
							$sHtmlBuffer .= '<div class="text-align-' . $aUbb[$i]['tag'] . '">';
						}
						else if(in_array($aUbb[$i]['tag'], self::$_UBB_BLOCK_ELEMENTS)) // h1|h2|h3|p1|p2|p3|php|js|css
						{
							$iBlockElement++;

							if($bAutoParagraph)
							{
								$bAutoParagraph = false;

								if($bSeo)
								{
									$sHtmlBuffer .= '</p>';
								}
								else
								{
									$sHtmlBuffer .= '</span>';
								}
							}

							array_push($aUbbStack, $aUbb[$i]['tag']);
							$sUbbBuffer .= '[' . $aUbb[$i]['tag'] . ']';

							if(in_array($aUbb[$i]['tag'], array('ol', 'ul')))
							{
								array_push($aHtmlStack, $aUbb[$i]['tag']);
								$sHtmlBuffer .= '<' . $aUbb[$i]['tag'] . '>';
							}
							elseif($bSeo)
							{
								if(in_array($aUbb[$i]['tag'], array('h1', 'h2', 'h3', 'h4', 'h5', 'h6')))
								{
									array_push($aHtmlStack, $aUbb[$i]['tag']);
									$sHtmlBuffer .= '<' . $aUbb[$i]['tag'] . ' class="' . $aUbb[$i]['tag'] . '">';
								}
								elseif(in_array($aUbb[$i]['tag'], array('p1', 'p2', 'p3', 'p4', 'p5', 'p6')))
								{
									array_push($aHtmlStack, 'p');
									$sHtmlBuffer .= '<p class="' . $aUbb[$i]['tag'] . '">';
								}
								elseif(in_array($aUbb[$i]['tag'], array('code', 'css', 'javascript', 'php')))
								{
									array_push($aHtmlStack, 'code');
									$sHtmlBuffer .= '<code class="' . $aUbb[$i]['tag'] . '">';
								}
								else
								{
									array_push($aHtmlStack, 'span');
									$sHtmlBuffer .= '<span class="' . $aUbb[$i]['tag'] . '">';
								}
							}
							else
							{
								array_push($aHtmlStack, 'span');
								$sHtmlBuffer .= '<span class="' . $aUbb[$i]['tag'] . '">';
							}
						}
						else
						{
							if(!$iBlockElement && !$bNoAutoParagraph && !$bAutoParagraph)
							{
								$bAutoParagraph = true;

								if($bSeo)
								{
									$sHtmlBuffer .= '<p class="p1">';
								}
								else
								{
									$sHtmlBuffer .= '<span class="p1">';
								}
							}

							if(in_array($aUbb[$i]['tag'], self::$_UBB_STYLED_ELEMENTS)) // m1|m2|c1|c2
							{
								array_push($aUbbStack, $aUbb[$i]['tag']);
								$sUbbBuffer .= '[' . $aUbb[$i]['tag'] . ']';

								array_push($aHtmlStack, 'span');
								$sHtmlBuffer .= '<span class="' . $aUbb[$i]['tag'] . '">';
							}
							else if(in_array($aUbb[$i]['tag'], self::$_UBB_LIST_ELEMENTS)) // li
							{
								array_push($aUbbStack, $aUbb[$i]['tag']);
								$sUbbBuffer .= '[' . $aUbb[$i]['tag'] . ']';

								array_push($aHtmlStack, $aUbb[$i]['tag']);
								$sHtmlBuffer .= '<' . $aUbb[$i]['tag'] . '>';
							}
							else if(in_array($aUbb[$i]['tag'], self::$_UBB_LINK_ELEMENTS)) // url
							{
								array_push($aUbbStack, $aUbb[$i]['tag']);
								$sUbbBuffer .= '[' . $aUbb[$i]['tag'] . '="' . ($aUbb[$i]['attribute'] ?: '#') . '"]';

								if($aUbb[$i]['attribute'])
								{
									if(strcasecmp(substr($aUbb[$i]['attribute'], 0, 11), 'javascript:') === 0)
									{
										array_push($aHtmlStack, 'span');
										$sHtmlBuffer .= '<span class="a" onclick="' . clsString::escapeHtml($aUbb[$i]['attribute']) . '">';
									}
									else
									{
										$bTargetBlank = clsUrl::isTargetBlank($aUbb[$i]['attribute']);

										array_push($aHtmlStack, 'a');
										$sHtmlBuffer .= '<a href="' . clsString::escapeHtml($aUbb[$i]['attribute']) . '"' . ($bTargetBlank ? ' target="_blank"' : '') . '>';
									}
								}
								else
								{
									array_push($aHtmlStack, 'a');
									$sHtmlBuffer .= '<a href="#">';
								}
							}
							else if(in_array($aUbb[$i]['tag'], self::$_UBB_UNCLOSED_ELEMENTS)) // hr
							{
								$sUbbBuffer .= '[' . $aUbb[$i]['tag'] . ']';
								$sHtmlBuffer .= '<hr size="1" noshadow="noshadow">';
							}
							else if(in_array($aUbb[$i]['tag'], self::$_UBB_MEDIA_ELEMENTS)) // image|video
							{
								if(!empty($aUbb[$i + 1]) && !empty($aUbb[$i + 1]['tag']) && empty($aUbb[$i + 1]['open']) && (strcasecmp($aUbb[$i + 1]['tag'], $aUbb[$i]['tag']) === 0))
								{
									// Found closing tag
									$sUbbBuffer .= '[' . $aUbb[$i]['tag'] . '="' . ($aUbb[$i]['attribute'] ?: '#') . '"][/' . $aUbb[$i]['tag'] . ']';

									if($aUbb[$i]['tag'] == 'video')
									{
										$sHtmlBuffer .= '<div class="ubb-video">' . clsHtml::getVideoCode($aUbb[$i]['attribute']) . '</div>';
									}
									else
									{
										$sHtmlBuffer .= '<div class="ubb-image"><img alt="" border="0" class="ubb-image" src="' . clsString::escapeHtml($aUbb[$i]['attribute'], false) . '"></div>';
									}

									$aUbb[$i + 1] = false;
								}
								elseif(!empty($aUbb[$i + 1]) && empty($aUbb[$i + 1]['tag']) && !empty($aUbb[$i + 2]) && !empty($aUbb[$i + 2]['tag']) && empty($aUbb[$i + 2]['open']) && (strcasecmp($aUbb[$i + 2]['tag'], $aUbb[$i]['tag']) === 0))
								{
									// Found description and closing tag
									$sDescription = $aUbb[$i + 1]['text'];
									$sUbbBuffer .= '[' . $aUbb[$i]['tag'] . '="' . ($aUbb[$i]['attribute'] ?: '#') . '"]' . $sDescription . '[/' . $aUbb[$i]['tag'] . ']';

									if($aUbb[$i]['tag'] == 'video')
									{
										$sHtmlBuffer .= '<div class="ubb-video">' . clsHtml::getVideoCode($aUbb[$i]['attribute']) . '</div>';
									}
									else
									{
										$sHtmlBuffer .= '<div class="ubb-image"><img alt="' . clsString::escapeHtml($sDescription) . '" border="0" class="ubb-image" src="' . clsString::escapeHtml($aUbb[$i]['attribute'], false) . '"></div>';
									}

									$aUbb[$i + 1] = false;
									$aUbb[$i + 2] = false;
								}
								else
								{
									// Cannot find closing tag
									$sUbbBuffer .= '[' . $aUbb[$i]['tag'] . '="' . ($aUbb[$i]['attribute'] ?: '#') . '"][/' . $aUbb[$i]['tag'] . ']';

									if($aUbb[$i]['tag'] == 'video')
									{
										$sHtmlBuffer .= '<div class="ubb-video">' . clsHtml::getVideoCode($aUbb[$i]['attribute']) . '</div>';
									}
									else
									{
										$sHtmlBuffer .= '<div class="ubb-image"><img alt="" border="0" class="ubb-image" src="' . clsString::escapeHtml($aUbb[$i]['attribute'], false) . '"></div>';
									}
								}
							}
							else if(in_array($aUbb[$i]['tag'], self::$_UBB_NATIVE_ELEMENTS)) // b|i|u|s|sub|sup
							{
								array_push($aUbbStack, $aUbb[$i]['tag']);
								$sUbbBuffer .= '[' . $aUbb[$i]['tag'] . ']';

								if($bSeo)
								{
									array_push($aHtmlStack, $aUbb[$i]['tag']);
									$sHtmlBuffer .= '<' . $aUbb[$i]['tag'] . '>';
								}
								else
								{
									array_push($aHtmlStack, 'span');
									$sHtmlBuffer .= '<span class="' . $aUbb[$i]['tag'] . '">';
								}
							}
						}
					}
					else
					{
						// Closing element
						while(in_array($aUbb[$i]['tag'], $aUbbStack))
						{
							$sUbbTag = array_pop($aUbbStack);

							if(in_array($sUbbTag, self::$_UBB_WRAPPER_ELEMENTS)) // left|center|right|justify
							{
								$iWrapperElement = 0;
								$iBlockElement = 0;

								if($bAutoParagraph)
								{
									$bAutoParagraph = false;

									if($bSeo)
									{
										$sHtmlBuffer .= '</p>';
									}
									else
									{
										$sHtmlBuffer .= '</span>';
									}
								}
							}
							else if(in_array($sUbbTag, self::$_UBB_BLOCK_ELEMENTS)) // h1|h2|h3|p1|p2|p3|php|js|css
							{
								$iBlockElement = 0;
							}

							$sUbbBuffer .= '[/' . $sUbbTag . ']';

							$sHtmlTag = array_pop($aHtmlStack);
							$sHtmlBuffer .= '</' . $sHtmlTag . '>';
						}
					}
				}
				else
				{
					if(!$iBlockElement && !$bNoAutoParagraph && !$bAutoParagraph)
					{
						$bAutoParagraph = true;

						if($bSeo)
						{
							$sHtmlBuffer .= '<p class="p1">';
						}
						else
						{
							$sHtmlBuffer .= '<span class="p1">';
						}
					}


					// TextNode
					$sUbbBuffer .= $aUbb[$i]['text'];
					$sHtmlBuffer .= self::_escapeHtml($aUbb[$i]['text'], false);
				}
			}

			// Close everything
			while(sizeof($aUbbStack))
			{
				$sUbbTag = array_pop($aUbbStack);
				$sUbbBuffer .= '[/' . $sUbbTag . ']';

				$sHtmlTag = array_pop($aHtmlStack);
				$sHtmlBuffer .= '</' . $sHtmlTag . '>';
			}

			if($bAutoParagraph)
			{
				$bAutoParagraph = false;

				if($bSeo)
				{
					$sHtmlBuffer .= '</p>';
				}
				else
				{
					$sHtmlBuffer .= '</span>';
				}
			}

if($bDebug)
{
	 echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
	 echo '<b>UBB INPUT:</b><br>' . $sUbbBuffer;
	 echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
	 echo '<b>HTML OUTPUT:</b><br>' . $sHtmlBuffer;
	 echo "<br>\n" . 'DEBUG: ' . __FILE__ . ' : ' . __LINE__ . "<br>\n";
}

			return $sHtmlBuffer;
		}

		public static function parseLine(string $sUbb, bool $bSeo = false, array|false $aAllowedTags = false)
		{
			$sUbb = str_replace("\r\n", "\n", $sUbb);
			$sUbb = str_replace("\r", "\n", $sUbb);
			$sUbb = str_replace("\n", " ", $sUbb);

			// Remove all double spaces that might appear after removing \n
			do
			{
				$sUbb = str_replace('  ', ' ', $sUbb);
			}
			while(strpos($sUbb, '  ') !== false);

			if($aAllowedTags === false)
			{
				$aAllowedTags = array('b', 'c1', 'c2', 'c3', 'c4', 'c5', 'c6', 'i', 'm1', 'm2', 'm3', 'm4', 'm5', 'm6', 'u', 'url', 's', 'sub', 'sup');
			}

			$sHtml = self::parseBlock($sUbb, $bSeo, $aAllowedTags, true);

			do
			{
				$sHtml = str_replace('  ', ' ', $sHtml);
			}
			while(strpos($sHtml, '  ') !== false);

			return $sHtml;
		}

		public static function toDiv(string $sUbb, bool $bSeo = false, array|false $aAllowedTags = false, bool $bNoAutoParagraph = false)
		{
			$sHtml = self::parseBlock($sUbb, $bSeo, $aAllowedTags, $bNoAutoParagraph);

			if($sHtml)
			{
				$sHtml = '<div class="ubb">' . $sHtml . '</div>';
			}

			return $sHtml;
		}

		public static function toHtml(string $sUbb, bool $bSeo = false, array|false $aAllowedTags = false, bool $bNoAutoParagraph = false)
		{
			return self::parseBlock($sUbb, $bSeo, $aAllowedTags, $bNoAutoParagraph);
		}


		public static function toLabel(string $sUbb, bool $bSeo = false, array|false $aAllowedTags = false)
		{
			if($aAllowedTags === false)
			{
				$aAllowedTags = array('b', 'c1', 'c2', 'c3', 'c4', 'c5', 'c6', 'i', 'm1', 'm2', 'm3', 'm4', 'm5', 'm6', 'u', 's', 'sub', 'sup');
			}

			$sHtml = self::parseLine($sUbb, $bSeo, $aAllowedTags);

			if($sHtml)
			{
				$sHtml = '<span class="ubb">' . trim($sHtml) . '</span>';
			}

			return $sHtml;
		}

		public static function toSpan(string $sUbb, bool $bSeo = false, array|false $aAllowedTags = false, bool $bNoAutoParagraph = false)
		{
			$sHtml = self::parseBlock($sUbb, $bSeo, $aAllowedTags, $bNoAutoParagraph);

			if($sHtml)
			{
				$sHtml = '<span class="ubb">' . $sHtml . '</span>';
			}

			return $sHtml;
		}

		public static function toTitle(string $sUbb, bool $bSeo = false, array|false $aAllowedTags = false, string $sTag = 'title')
		{
			$sHtml = self::parseLine($sUbb, $bSeo, $aAllowedTags);

			if($sHtml)
			{
				$sHtml = '<span class="ubb">' . trim($sHtml) . '</span>';
			}

			if(in_array($sTag, array('h1', 'h2', 'h3', 'h4', 'h5', 'h6')))
			{
				if($bSeo)
				{
					$sHtml = '<' . $sTag . ' class="' . $sTag . '">' . $sHtml . '</' . $sTag . '>';
				}
				else
				{
					$sHtml = '<div class="' . $sTag . '">' . $sHtml . '</div>';
				}
			}
			elseif(in_array($sTag, array('p', 'p1', 'p2', 'p3', 'p4', 'p5', 'p6')))
			{
				if($sTag == 'p')
				{
					$sTag = 'p1';
				}

				if($bSeo)
				{
					$sHtml = '<p class="' . $sTag . '">' . $sHtml . '</p>';
				}
				else
				{
					$sHtml = '<div class="' . $sTag . '">' . $sHtml . '</div>';
				}
			}
			else
			{
				$sHtml = '<div class="title">' . $sHtml . '</div>';
			}

			return $sHtml;
		}

		public static function _escapeHtml(string $sString, bool $bLinks = true)
		{
			$sString = str_replace(array('&', '"', '<', '>'), array('&amp;', '&quot;', '&lt;', '&gt;'), $sString);

			if($bLinks)
			{
				$sString = self::_doAutoLinks($sString);
			}

			// Fix new lines
			$sString = str_replace("\r", '', $sString);
			$sString = str_replace("\n", "<br>\r\n", $sString);

			// Fix Tabs
			$sString = str_replace("\t", ' &nbsp;&nbsp;&nbsp;', $sString);
			$sString = str_replace("    ", " &nbsp;&nbsp;&nbsp;", $sString);
			$sString = str_replace("   ", " &nbsp;&nbsp;", $sString);
			$sString = str_replace("  ", " &nbsp;", $sString);

			return $sString;
		}
	}
