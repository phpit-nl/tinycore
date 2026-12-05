<?php

	class clsHistory
	{
		public static function addUrl(string $sUrl, ?string $sCode = null)
		{
			if(empty($_SESSION['history']))
			{
				$_SESSION['history'] = [];
			}

			$_SESSION['history'][] = ['code' => $sCode, 'url' => $sUrl];
		}

		public static function getUrl(string|int $sCode = 0)
		{
			$aUrl = null;

			if(!empty($_SESSION['history']))
			{
				if(is_numeric($sCode))
				{
					$iCount = count($_SESSION['history']);

					if($iCount > $sCode)
					{
						return $_SESSION['history'][$iCount - $sCode - 1]['url'];
					}
				}
				else
				{
					foreach($_SESSION['history'] as $v)
					{
						if($v['code'] == $sCode)
						{
							$aUrl = $v;
						}
					}
				}
			}

			if($aUrl)
			{
				return $aUrl['url'];
			}

			return null;
		}
	}
