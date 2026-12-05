<?php

	class clsRandom
	{
		// Create a random code with N digits.
		public static function getCode(int $iLength = 64, bool $bUserFriendly = false, bool $bHex = false)
		{
			if($bHex)
			{
				$aCharacters = array('a', 'b', 'c', 'd', 'e', 'f', 'A', 'B', 'C', 'D', 'E', 'F', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
			}
			elseif($bUserFriendly)
			{
				/*
					Some fonts use (almost) the same symbols for 'i', 'l' and 'one', same goes for 'o' and 'zero' and some other characters.
					That's why we removed these characters from the characterlist (UPPERCASE + lowercase).

					Removed: 0, o, O, 1, i, I, l, L, B, 8, g, 9, G, 6
				*/
				$aCharacters = array('a', 'b', 'c', 'd', 'e', 'f', 'h', 'j', 'k', 'm', 'n', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', 'A', 'C', 'D', 'E', 'F', 'H', 'J', 'K', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '2', '3', '4', '5', '7');
			}
			else
			{
				$aCharacters = array('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
			}

			$sResult = '';

			for($i = 0; $i < $iLength; $i++) // (62 ^ [$digits] mogelijke codes)
			{
				$sResult .= $aCharacters[rand(0, sizeof($aCharacters) - 1)];
			}

			return $sResult;
		}

		public static function getColor()
		{
			$r = rand(0, 255);
			$g = rand(0, 255);
			$b = rand(0, 255);

			return '#' . (($r < 16) ? '0' : '') . dechex($r) . (($g < 16) ? '0' : '') . dechex($g) . (($b < 16) ? '0' : '') . dechex($b);
		}

		public static function getContent(string|false|null $sType = false, string|false $sSyntax = false, int $iCount = 1)
		{
			if(is_numeric($sSyntax))
			{
				$iCount = intval($sSyntax);
				$sSyntax = false;
			}

			$aHeaders = [];
			$aHeaders[] = 'Lorem ipsum dolor sit amet';
			$aHeaders[] = 'Sed quis risus vel lorem tristique aliquam non ut sem';
			$aHeaders[] = 'Curabitur convallis est non lorem mollis accumsan ac sed nunc';
			$aHeaders[] = 'Lorem dui malesuada risus';
			$aHeaders[] = 'A faucibus mauris lorem ac metus';
			$aHeaders[] = 'Maecenas id lorem turpis';
			$aHeaders[] = 'Nam nunc elit, hendrerit in lorem et';
			$aHeaders[] = 'Etiam in lorem in ipsum lobortis vestibulum eget id nisi';
			$aHeaders[] = 'In vel quam quis lorem commodo rhoncus eget eget ante';

			$aParagraphs = [];
			$aParagraphs[] = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam auctor tortor quis massa luctus sagittis. Etiam vel tortor ut erat pellentesque porta. Cras interdum vestibulum libero, vel lacinia lacus porttitor sed. Nulla ac sollicitudin massa. Donec ultrices pellentesque quam ac tristique. In suscipit magna quis tellus congue, id tristique justo dapibus. Morbi risus leo, viverra sit amet tortor vel, tincidunt ornare magna. Nullam vitae purus ac elit faucibus ornare eu vel eros. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Duis luctus magna et diam blandit, non mattis risus euismod. Donec justo ex, venenatis eget augue non, tempus sagittis nunc. Pellentesque lectus urna, faucibus vulputate tempus eu, congue at sapien.';
			$aParagraphs[] = 'Donec nec arcu pulvinar, lobortis arcu sed, interdum mi. Suspendisse potenti. Donec mollis posuere felis vel dignissim. Vestibulum in posuere purus. Quisque in vulputate orci, nec facilisis nisi. Vivamus vel velit urna. Vestibulum facilisis magna vel elit euismod, a vulputate nibh volutpat. Vestibulum eu varius quam. Morbi eget dui ut massa gravida eleifend non vel ipsum. Integer non magna nec nisl fermentum consectetur ac quis tortor. Mauris vitae lacus mauris. Aenean euismod nisl ut ipsum pellentesque, vitae vulputate metus malesuada. Fusce sed tortor massa. Donec in urna felis.';
			$aParagraphs[] = 'Cras id ornare est. Integer bibendum tortor vel ante semper condimentum. Etiam porta turpis lectus, a porttitor arcu aliquet at. Interdum et malesuada fames ac ante ipsum primis in faucibus. Sed quis risus vel lorem tristique aliquam non ut sem. Nam et felis ac arcu scelerisque dapibus in pharetra nibh. Integer in ante volutpat, finibus odio in, condimentum neque. Fusce at tincidunt mi. Sed sed scelerisque lectus, sit amet dictum odio. Sed quis pretium nibh. Donec sollicitudin vulputate diam, eget molestie libero. Maecenas tempus, mi in interdum egestas, arcu justo egestas tellus, sed pellentesque turpis tellus sit amet metus. Ut maximus sit amet justo sed ornare. Vivamus sodales congue tempus.';
			$aParagraphs[] = 'Suspendisse commodo suscipit felis, vitae sagittis elit egestas sed. Ut eu auctor eros, vitae sodales augue. Cras egestas dictum sagittis. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent egestas eros eget nulla rhoncus fermentum ultrices a lacus. Phasellus at venenatis enim. Etiam aliquet quam volutpat, molestie purus ut, sodales lacus. Mauris hendrerit, nisl venenatis faucibus elementum, justo felis sagittis mauris, sit amet consequat augue augue nec massa. Mauris porttitor lobortis sagittis. Quisque vitae purus eget quam dignissim blandit. Phasellus rhoncus fermentum erat, ut ullamcorper augue molestie vel. Cras tempus sollicitudin mi a lobortis. Fusce imperdiet metus sed sem mattis porttitor. Donec eget velit efficitur, vulputate justo at, posuere tortor. Vivamus convallis, dolor ac accumsan tincidunt, leo dolor hendrerit risus, ut vulputate tellus nulla vitae mauris.';
			$aParagraphs[] = 'Proin cursus lobortis mi id efficitur. Curabitur convallis est non lorem mollis accumsan ac sed nunc. Suspendisse sit amet rhoncus nibh, sed varius tortor. Nulla fringilla condimentum pretium. Cras magna tellus, elementum sit amet bibendum sit amet, varius ac mauris. Ut imperdiet ligula et nunc finibus, et accumsan justo ultrices. Donec sollicitudin nunc nec ligula blandit condimentum. Vestibulum rutrum vitae eros ut hendrerit. Donec id feugiat ipsum. Pellentesque et libero ligula. Phasellus augue eros, condimentum at ante nec, posuere feugiat justo. Nam sit amet fringilla eros. Vivamus orci mi, sagittis semper sodales vel, sagittis at est. Integer viverra scelerisque ante eu suscipit. Etiam cursus mauris nec velit sagittis venenatis. Mauris vulputate est in ornare lobortis.';
			$aParagraphs[] = 'Vivamus iaculis, tellus ut pharetra imperdiet, lorem dui malesuada risus, a faucibus mauris lorem ac metus. Aenean ipsum elit, malesuada et libero sed, aliquam vulputate tellus. Nulla fringilla augue ex. Nulla nisi nibh, mollis vel erat ut, imperdiet fringilla nisi. Aliquam in dui felis. Quisque lobortis, leo eget consectetur volutpat, mi urna consectetur sapien, imperdiet laoreet nulla dui sed massa. Donec at libero rhoncus, scelerisque lectus in, venenatis diam. Praesent sed feugiat est. Nunc magna nunc, sollicitudin ut imperdiet id, commodo cursus massa.';
			$aParagraphs[] = 'Nulla sit amet eros venenatis, porta nibh a, sodales odio. Phasellus volutpat interdum fermentum. Suspendisse luctus tempor arcu, sed tristique massa feugiat egestas. Donec placerat ornare diam non volutpat. Donec ultricies eleifend lectus eget scelerisque. Curabitur fermentum consequat turpis, non lacinia augue blandit ut. Nam vel sagittis velit, maximus porta erat.';
			$aParagraphs[] = 'Mauris nec ante tellus. Nam mattis blandit scelerisque. Nulla venenatis turpis vitae eleifend convallis. Pellentesque a facilisis metus. Pellentesque ac neque luctus, mollis augue fermentum, finibus justo. Maecenas id lorem turpis. Maecenas rhoncus tellus non urna vehicula feugiat. Aenean vel nibh dolor. Maecenas auctor tincidunt elementum. Morbi varius, tellus aliquam maximus maximus, massa orci volutpat est, a elementum eros magna nec sem. Cras ornare nunc diam, sit amet auctor velit gravida non.';
			$aParagraphs[] = 'Nullam iaculis tincidunt dui, vitae sodales orci laoreet id. Suspendisse sollicitudin, leo luctus euismod pulvinar, neque mauris condimentum augue, ut mattis erat enim in tortor. Interdum et malesuada fames ac ante ipsum primis in faucibus. Nullam neque purus, pulvinar nec iaculis vitae, aliquam et arcu. Phasellus elementum vehicula sapien in fringilla. Suspendisse luctus felis velit, sed sagittis leo bibendum ac. Nunc luctus sit amet sapien et dapibus. Aenean maximus odio quis enim semper maximus. Praesent ultrices imperdiet magna tincidunt lobortis. Nam vitae tellus at ligula porttitor elementum. Maecenas pellentesque urna lectus, quis placerat magna dapibus sit amet. Aliquam tellus lacus, volutpat a ante sed, vulputate vestibulum urna. Proin vitae sollicitudin eros, sit amet euismod arcu.';
			$aParagraphs[] = 'In aliquet molestie dapibus. Maecenas accumsan magna a viverra eleifend. Maecenas tincidunt diam nisl, a vulputate tellus faucibus eget. Pellentesque a sollicitudin turpis. Integer posuere urna sit amet ex maximus sodales. Vivamus egestas ligula nisl, sit amet euismod arcu vehicula in. Mauris vel quam nibh. Fusce lobortis porta urna, scelerisque ultrices dolor interdum ut. Curabitur nec quam pulvinar, elementum felis at, posuere quam. Donec id sem metus. Pellentesque ut diam erat. Suspendisse malesuada pulvinar quam, quis porta lacus lacinia a. Praesent tempor lectus eget urna tempus imperdiet. Pellentesque porttitor ex ac dolor viverra, nec fringilla neque iaculis. Quisque ligula felis, aliquam ut ipsum ac, pretium pellentesque justo. Aliquam rhoncus hendrerit lacus nec tempor.';
			$aParagraphs[] = 'Quisque vehicula nunc non mi rhoncus ullamcorper. Nam nunc elit, hendrerit in lorem et, finibus posuere neque. Nam mollis condimentum risus sit amet semper. Morbi fermentum erat in velit elementum blandit. Quisque nec urna ultricies, accumsan nulla eget, porta purus. Etiam in lorem in ipsum lobortis vestibulum eget id nisi. Aliquam quis metus eu massa pharetra euismod. Vestibulum imperdiet justo vitae vulputate posuere. Pellentesque quis posuere ipsum. Morbi sit amet metus molestie, mattis lacus a, rhoncus neque. In aliquet ultricies felis eu sodales. Proin vitae massa ac leo tristique ultricies.';
			$aParagraphs[] = 'Sed id arcu vitae nulla euismod facilisis ac id magna. Nulla luctus lectus at urna hendrerit, et hendrerit eros posuere. Donec gravida nec nunc convallis cursus. Nullam accumsan, tortor at finibus rhoncus, turpis felis viverra elit, a porttitor justo nulla ut metus. Integer porta pellentesque metus, sit amet tincidunt nisi fringilla id. Vestibulum aliquam quam sapien. Sed sem lectus, aliquam nec nulla ultrices, mollis viverra turpis.';
			$aParagraphs[] = 'Nullam id dapibus est. Donec tincidunt viverra nulla id tempus. Sed ultricies non est non sagittis. Morbi augue enim, scelerisque nec varius non, maximus at lacus. Duis consectetur ante at turpis semper, nec mattis turpis tristique. Duis et efficitur mi. Sed tristique libero diam, ac lobortis erat luctus vitae. Donec sit amet sapien non odio egestas luctus.';
			$aParagraphs[] = 'Curabitur quis massa at enim lobortis accumsan. Aenean fermentum interdum orci, in faucibus diam interdum vel. Curabitur rhoncus viverra libero sed malesuada. Morbi ullamcorper mauris ultricies, auctor ligula a, elementum tellus. Curabitur ullamcorper fermentum viverra. Integer in tortor ullamcorper nunc tincidunt dapibus non a mauris. Praesent semper sodales neque eget accumsan.';
			$aParagraphs[] = 'Donec at ex imperdiet, dictum eros in, tincidunt nisl. Vestibulum eu turpis id velit semper blandit. Morbi urna eros, iaculis tempor diam ac, hendrerit venenatis turpis. Sed ac tortor tincidunt, consectetur ex sit amet, auctor ante. Nunc ac tempor metus. Morbi lobortis nulla vel enim hendrerit pretium. Donec non nisi ut nunc vehicula bibendum. Vivamus faucibus massa massa, mattis dictum enim mattis eu. Cras nec gravida eros. In vel quam quis lorem commodo rhoncus eget eget ante. Nullam a sapien at velit egestas egestas id suscipit libero. Curabitur ultrices lectus id ante ornare suscipit. Nunc sit amet imperdiet neque. Phasellus ac diam cursus, venenatis nibh vel, ornare nisl. Nulla in mi ut nisi sodales accumsan.';

			shuffle($aHeaders);
			shuffle($aParagraphs);

			$iHeaderCount = sizeof($aHeaders);
			$iParagraphCount = sizeof($aParagraphs);

			$sResult = '';

			do
			{
				if(empty($sType) || in_array($sType, array('paragraph')))
				{
					$bParagraph = 1;
				}
				elseif(in_array($sType, array('header')))
				{
					$bParagraph = 0;
				}
				else
				{
					$bParagraph = rand(0, 2); // Header or Paragraph
				}

				if($bParagraph) // Add Paragraph
				{
					$iParagraphType = rand(1, 3);

					if(clsString::isEqual($sSyntax, 'ubb'))
					{
						$sResult .= '[p' . $iParagraphType . ']' . $aParagraphs[$iCount % $iParagraphCount] . '[/p' . $iParagraphType . ']' . CRLF . CRLF;
					}
					elseif(clsString::isEqual($sSyntax, 'html'))
					{
						$sResult .= '<p class="p' . $iParagraphType . '">' . $aParagraphs[$iCount % $iParagraphCount] . '</p>' . CRLF;
					}
					else // if(clsString::isEqual($sSyntax, 'text'))
					{
						$sResult .= $aParagraphs[$iCount % $iParagraphCount] . CRLF . CRLF;
					}
				}
				else // Add Header
				{
					$iHeaderType = rand(1, 3);

					if(clsString::isEqual($sSyntax, 'ubb'))
					{
						$sResult .= '[h' . $iHeaderType . ']' . $aHeaders[$iCount % $iHeaderCount] . '[/h' . $iHeaderType . ']' . CRLF;
					}
					elseif(clsString::isEqual($sSyntax, 'html'))
					{
						$sResult .= '<h' . $iHeaderType . ' class="h' . $iHeaderType . '">' . $aHeaders[$iCount % $iHeaderCount] . '</h' . $iHeaderType . '>' . CRLF;
					}
					else // if(clsString::isEqual($sSyntax, 'text'))
					{
						$sResult .= $aHeaders[$iCount % $iHeaderCount] . CRLF;
					}
				}

				$iCount--;
			}
			while($iCount > 0);

			return trim($sResult);
		}

		// Create a random code with N digits.
		public static function getHex(int $iLength = 64)
		{
			return self::getCode($iLength, false, true);
		}

		// Create a random code with N digits.
		public static function getInt(array|string|int $iLength = 64, bool $bUserFriendly = false)
		{
			if($bUserFriendly)
			{
				$aCharacters = array('2', '3', '4', '5', '7');
			}
			else
			{
				$aCharacters = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
			}

			$sResult = '';

			for($i = 0; $i < $iLength; $i++) // (62 ^ [$digits] mogelijke codes)
			{
				$sResult .= $aCharacters[rand(0, sizeof($aCharacters) - 1)];
			}

			return $sResult;
		}

		// Create a random code with N digits.
		public static function getText(array|string|int $iLength = 64, bool $bUserFriendly = false)
		{
			if($bUserFriendly)
			{
				$aCharacters = array('a', 'b', 'c', 'd', 'e', 'f', 'h', 'j', 'k', 'm', 'n', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', 'A', 'B', 'C', 'D', 'E', 'F', 'H', 'J', 'K', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');
			}
			else
			{
				$aCharacters = array('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');
			}

			$sResult = '';

			for($i = 0; $i < $iLength; $i++) // (62 ^ [$digits] mogelijke codes)
			{
				$sResult .= $aCharacters[rand(0, sizeof($aCharacters) - 1)];
			}

			return $sResult;
		}

		// Create a random code with N digits.
		public static function getUppercase(string|int $iLength = 64, bool $bUserFriendly = false)
		{
			if($bUserFriendly)
			{
				$aCharacters = array('A', 'B', 'C', 'D', 'E', 'F', 'H', 'J', 'K', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');
			}
			else
			{
				$aCharacters = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');
			}

			$sResult = '';

			for($i = 0; $i < $iLength; $i++) // (62 ^ [$digits] mogelijke codes)
			{
				$sResult .= $aCharacters[rand(0, sizeof($aCharacters) - 1)];
			}

			return $sResult;
		}

		// Create a random code with N digits.
		public static function getLowercase(array|string|int $iLength = 64, bool $bUserFriendly = false)
		{
			if($bUserFriendly)
			{
				$aCharacters = array('a', 'b', 'c', 'd', 'e', 'f', 'h', 'j', 'k', 'm', 'n', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z');
			}
			else
			{
				$aCharacters = array('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z');
			}

			$sResult = '';

			for($i = 0; $i < $iLength; $i++) // (62 ^ [$digits] mogelijke codes)
			{
				$sResult .= $aCharacters[rand(0, sizeof($aCharacters) - 1)];
			}

			return $sResult;
		}

		public static function getPassword(int $iLength)
		{
			$aSpecialCharacters = array('~', '@', '!', '#', '$', '%', '^', '&', '*', '(', ')', '-', '_', '+', '=');
			$aNumericCharacters = array('2', '3', '4', '5', '6', '7', '9');
			$aLowercaseCharacters = array('a', 'c', 'd', 'e', 'f', 'g', 'h', 'j', 'k', 'm', 'n', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z');
			$aUppercaseCharacters = array('A', 'C', 'D', 'E', 'F', 'G', 'H', 'J', 'K', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');
			$aMixedCharacters = array('a', 'c', 'd', 'e', 'f', 'g', 'h', 'j', 'k', 'm', 'n', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', 'A', 'C', 'D', 'E', 'F', 'G', 'H', 'J', 'K', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');
			$aAlfanumericCharacters = array('2', '3', '4', '5', '6', '7', '9', 'a', 'c', 'd', 'e', 'f', 'g', 'h', 'j', 'k', 'm', 'n', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', 'A', 'C', 'D', 'E', 'F', 'G', 'H', 'J', 'K', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');

			$aPassword = [];

			// Select a number
			$aPassword[] = $aNumericCharacters[rand(0, sizeof($aNumericCharacters) - 1)];

			// Select a lowercase char
			$aPassword[] = $aLowercaseCharacters[rand(0, sizeof($aLowercaseCharacters) - 1)];

			// Select a uppercase char
			$aPassword[] = $aUppercaseCharacters[rand(0, sizeof($aUppercaseCharacters) - 1)];

			// Select a special char
			$aPassword[] = $aSpecialCharacters[rand(0, sizeof($aSpecialCharacters) - 1)];

			for($i = 0; $i < ($iLength - 6); $i++)
			{
				$aPassword[] = $aAlfanumericCharacters[rand(0, sizeof($aAlfanumericCharacters) - 1)];
			}

			// Shuffle characters
			shuffle($aPassword);

			// Parse to string
			$sPassword = $aMixedCharacters[rand(0, sizeof($aMixedCharacters) - 1)];
			$sPassword .= implode('', $aPassword);
			$sPassword .= $aMixedCharacters[rand(0, sizeof($aMixedCharacters) - 1)];

			return $sPassword;
		}


		// Generate random serial key
		public static function getSerial(int $iBlockCount, int $iBlockLength, bool $bNumeric = false)
		{
			if($bNumeric)
			{
				$aCharacters = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
			}
			else
			{
				$aCharacters = array('A', 'C', 'D', 'E', 'F', 'H', 'J', 'K', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '2', '3', '4', '5', '7');
			}

			$sResult = '';

			for($i = 0; $i < $iBlockCount; $i++)
			{
				if($sResult)
				{
					$sResult .= '-';
				}

				for($j = 0; $j < $iBlockLength; $j++)
				{
					$sResult .= $aCharacters[rand(0, sizeof($aCharacters) - 1)];
				}
			}

			return $sResult;
		}

		// Find a random code based on a specific format, like: ABC-###-DEF-***-GHI-???-JKL
		// # = Random number
		// ? = Random char
		// * = Random number or char
		public static function getFormat(string $sFormat)
		{
			$aFormat = clsString::splitToChars($sFormat);
			$sResult = '';

			foreach($aFormat as $sChar)
			{
				if($sChar == '*')
				{
					if(rand(0, 1))
					{
						// Random number
						$sResult .= self::getInt(1, true);
					}
					else
					{
						// Random character
						$sResult .= self::getUppercase(1, true);
					}
				}
				elseif($sChar == '#')
				{
					// Random number
					$sResult .= self::getInt(1, true);
				}
				elseif($sChar == '?')
				{
					// Random character
					$sResult .= self::getUppercase(1, true);
				}
				else
				{
					$sResult .= $sChar;
				}
			}

			return $sResult;
		}
	}
