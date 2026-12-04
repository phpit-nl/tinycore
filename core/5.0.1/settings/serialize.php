<?php

	/*
		Detect multibyte serializing support
	*/

	$a = implode('', array('à', 'á', 'â', 'ã', 'ä', 'å', 'æ', 'ç', 'è', 'é', 'ê', 'ë', 'ð', 'ì', 'í', 'î', 'ï', 'ñ', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø', '§', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ', 'À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Æ', 'Ç', 'È', 'É', 'Ê', 'Ë', '€', 'Ð', 'Ì', 'Í', 'Î', 'Ï', 'Ñ', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ø', '§', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'Ÿ', chr(96), chr(132), chr(133), chr(145), chr(146), chr(147), chr(148), chr(150), chr(151)));
	$b = @serialize($a);

	if($b === false)
	{
		define('SERIALIZE_ERROR', true);
		echo 'SERIALIZE_ERROR DETECTED IN FILE ' . __FILE__;
	}
	else
	{
		$c = @unserialize($b);

		if($a != $c)
		{
			define('SERIALIZE_ERROR', true);
			echo 'SERIALIZE_ERROR DETECTED IN FILE ' . __FILE__;
		}
		else
		{
			define('SERIALIZE_ERROR', false);
		}
	}
