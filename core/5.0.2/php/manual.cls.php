<?php

	class clsManual
	{
		public static function getFunctionHtml(array $aFunction, ?array $aClass = null)
		{
			$sHtml = '';

			if(!empty($aClass['name']))
			{
				$sHtml .= '<span class="manual-class">' . clsString::escapeHtml($aClass['name']) . '</span>';
			}
			elseif(!empty($aFunction['class_name']))
			{
				$sHtml .= '<span class="manual-class">' . clsString::escapeHtml($aFunction['class_name']) . '</span>';
			}

			if(empty($aFunction['static']))
			{
				$sHtml .= '<span class="manual-colons">-&gt;</span>';
			}
			else
			{
				$sHtml .= '<span class="manual-colons">::</span>';
			}

			if(!empty($aFunction['name']))
			{
				$sHtml .= '<span class="manual-function">' . clsString::escapeHtml($aFunction['name']) . '</span>';
			}
			elseif(!empty($aFunction['function_name']))
			{
				$sHtml .= '<span class="manual-function">' . clsString::escapeHtml($aFunction['function_name']) . '</span>';
			}
			else
			{
				$sHtml .= '<span class="manual-function"><i>anonymous</i></span>';
			}

			$sHtml .= '<span class="manual-parenthesis">(</span>';

			if(!empty($aFunction['params']))
			{
				$aParams = explode(', $', $aFunction['params']);

				foreach($aParams as $k => $v)
				{
					if($k)
					{
						$iOffset = strpos($v, ' = ');

						if($iOffset === false)
						{
							$sHtml .= ', <span class="manual-params">$' . clsString::escapeHtml($v) . '</span>';
						}
						else
						{
							$sHtml .= ', <span class="manual-params">$' . clsString::escapeHtml(trim(substr($v, 0, $iOffset))) . '</span> = <span class="manual-value">' . clsString::escapeHtml(trim(substr($v, $iOffset + 3))) . '</span>';
						}
					}
					else
					{
						$iOffset = strpos($v, ' = ');

						if($iOffset === false)
						{
							$sHtml .= '<span class="manual-params">' . clsString::escapeHtml($v) . '</span>';
						}
						else
						{
							$sHtml .= '<span class="manual-params">' . clsString::escapeHtml(trim(substr($v, 0, $iOffset))) . '</span> = <span class="manual-value">' . clsString::escapeHtml(trim(substr($v, $iOffset + 3))) . '</span>';
						}
					}
				}
			}

			$sHtml .= '<span class="manual-parenthesis">)</span>';

			if(!empty($aFunction['return']))
			{
				$aReturnTypes = clsString::toArray($aFunction['return']);
				$sHtml .= '<span class="manual-parenthesis">:</span>';

				foreach($aReturnTypes as $sType)
				{
					$sHtml .= '<span class="manual-type">' . clsString::escapeHtml($sType) . '</span>';
				}
			}

			return $sHtml;
		}
	}
