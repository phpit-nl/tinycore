<?php

    class clsMenu
    {
        protected $aItems = [];
        protected $aKeys = [];

        public function addBreadcrumb($xBreadcrumb, array $aParams = [])
        {
            $sRootUrl = (empty($aParams['root_url']) ? VIEW_URL : $aParams['root_url']);
            $sUrl = (empty($aParams['url']) ? null : $aParams['url']);
            $sRecordIcon = null;

            if(is_object($xBreadcrumb) && empty($sUrl))
            {
                $sViewUrl = $sRootUrl . '/resource/view?core[resource]=' . $xBreadcrumb::getResourceClass() . '&resource[id]=' . ($xBreadcrumb?->getId() ?: 0);
                $sUrl = $xBreadcrumb->getRecordUrl(true) ?: $sViewUrl;
            }

            if(is_string($sUrl))
            {
                if(is_object($xBreadcrumb))
                {
                    $aSearch = ['{id}', '{key}', '{label}', '{url}', '{record_icon}', '{record_id}', '{record_key}', '{record_url}', '{record_breadcrumb}'];
                    $aReplace = [
                        $xBreadcrumb->s('record_id', ''), 
                        $xBreadcrumb->s('record_key', ''), 
                        clsString::toSlug($xBreadcrumb->getLabel()), 
                        $xBreadcrumb->s('record_url', ''), 
                        $xBreadcrumb->s('record_icon', ''), 
                        $xBreadcrumb->s('record_id', ''), 
                        $xBreadcrumb->s('record_key', ''), 
                        $xBreadcrumb->s('record_url', ''),
                        clsString::toSlug($xBreadcrumb->s('record_breadcrumb', '')),
                    ];

                    $sUrl = str_replace($aSearch, $aReplace, $sUrl);
                }
                elseif(is_string($xBreadcrumb))
                {
                    $aSearch = ['{record_breadcrumb}'];
                    $aReplace = [
                        clsString::toSlug($xBreadcrumb),
                    ];

                    $sUrl = str_replace($aSearch, $aReplace, $sUrl);
                }
            }

            if(is_object($xBreadcrumb))
            {
                $sRecordIcon = $xBreadcrumb->s('record_icon', '');
                $xBreadcrumb = $xBreadcrumb->a('record_breadcrumb');
            }

            if(is_string($xBreadcrumb))
            {
                $xBreadcrumb = clsString::toArray($xBreadcrumb);
            }

            if(is_array($xBreadcrumb))
            {
                $iUrlIndex = count($xBreadcrumb) - 1;

                // Add URL to the last item
                $sParent = (empty($aParams['parent']) ? '' : $aParams['parent']);

                foreach($xBreadcrumb as $i => $sLabel)
                {
                    $sKey = (($sParent ? $sParent . '.' : '') . clsString::toSlug($sLabel));

                    if(!in_array($sKey, $this->aKeys))
                    {
                        $aItem = [
                            'label' => $sLabel,
                            'record_icon' => (($i === $iUrlIndex) ? $sRecordIcon : null),
                            'record_key' => $sKey,
                            'record_parent' => $sParent,
                            'type' => 'item',
                            'url' => (($i === $iUrlIndex) ? $sUrl : null),
                        ];

                        $this->aKeys[] = $sKey;

                        $this->addItem($aItem);
                    }

                    $sParent = $sKey;
                }
            }
        }

        public function addItem(mixed $sLabel, ?string $sUrl = null)
        {
            $aItem = [
                'class' => null,
                'html' => false,
                'icon' => false,
                'label' => null,
                'onclick' => null,
                'record_breadcrumb' => null,
                'record_icon' => null,
                'record_id' => null,
                'record_index' => null,
                'record_key' => null,
                'record_parent' => null,
                'record_url' => null,
                'title' => null,
                'type' => 'item',
                'url' => null,
            ];

            if(is_array($sLabel))
            {
                $this->aItems[] = array_merge($aItem, $sLabel);
            }
            elseif(is_string($sLabel) && !empty($sLabel))
            {
                $this->aItems[] = array_merge($aItem, ['label' => trim($sLabel), 'url' => $sUrl]);
            }
        }

        public function addResource(?object $oResource, array $aParams = [])
        {
            $sRootUrl = (empty($aParams['root_url']) ? VIEW_URL : $aParams['root_url']);
			$sViewUrl = $sRootUrl . '/resource/view?core[resource]=' . $oResource::getResourceClass() . '&resource[id]=' . ($oResource?->getId() ?: 0);

            if(!empty($aParams['url']) && is_string($aParams['url']))
            {
                $aSearch = ['{id}', '{key}', '{url}', '{record_id}', '{record_key}', '{record_url}'];
                $aReplace = [$oResource->s('record_id', ''), $oResource->s('record_key', ''), $oResource->s('record_url', ''), $oResource->s('record_id', ''), $oResource->s('record_key', ''), $oResource->s('record_url', '')];
                $aParams['url'] = str_replace($aSearch, $aReplace, $aParams['url']);
            }

            $aItem = array_merge([
                'class' => $oResource->s('record_class', null),
                'icon' => $oResource->s('icon', null),
                'label' => $oResource->getLabel(),
                'record_breadcrumb' => $oResource->s('record_breadcrumb', null),
                'record_icon' => $oResource->s('record_icon', null),
                'record_id' => $oResource->s('record_id', null),
                'record_index' => $oResource->s('record_index', null),
                'record_key' => $oResource->s('record_key', null),
                'record_parent' => $oResource->s('record_parent', null),
                'record_url' => $oResource->getRecordUrl(true),
                'title' => null,
                'type' => 'item',
                'url' => $sViewUrl,
            ], $aParams);

            $this->addItem($aItem);
        }

        public function addSeperator(array $aParams = [])
        {
            $this->addItem([
                'type' => 'separator',
            ], $aParams);
        }

        public function addSpacer(array $aParams = [])
        {
            $this->addItem([
                'type' => 'spacer',
            ], $aParams);
        }

        public function getItems()
        {
            return $this->aItems;
        } 

        public function hasItems()
        {
            return !empty($this->aItems);
        } 

        public function setItems(mixed $aItems)
        {
            if(is_string($aItems))
            {
                $aItems = clsString::toArray($aItems);
            }

            if(is_array($aItems))
            {
                $this->aItems = [];

                foreach($aItems as $aItem)
                {
                    $this->addItem($aItem);
                }
            }
        }

        public function sortItemsByLabel()
        {
            usort($this->aItems, function($a, $b) {
                return strcasecmp($a['label'], $b['label']);
            });

            return $this->aItems;
        }

        public function toArray()
        {
            return $this->aItems;
        }

        public function toHtml(array $aParams = [])
        {
            if($sSubmenu = $this->toUL($aParams))
            {
                return '<div class="web-menu' . (empty($aParams['class']) ? '' : ' ' . $aParams['class']) . '">' . $sSubmenu . '</div>';
            }

            return '';
        }

        public function toLI(array $aParams = [])
        {
            $aParams = array_merge([
                'class' => '',
                'indent' => false,
                'layer' => 0,
                'parent' => '',
            ], $aParams);

            $sHtml = '';

            if($this->aItems)
            {
                $sParent = empty($aParams['parent']) ? '' : $aParams['parent'];

                foreach($this->aItems as $iIndex => $aItem)
                {
                    if($aItem['record_parent'] == $sParent)
                    {
                        if($aItem['type'] === 'item')
                        {
                            $sAttributes = '';
                            $aClasses = ['menu-item'];
                            $sElement = 'div';
                            $sLabel = ($aItem['html'] ? $aItem['label'] : clsString::escapeHtml($aItem['label']));
                            $sSubmenu = '';
                            $sUrl = (empty($aItem['url']) ? '' : $aItem['url']);

                            if(is_true($aParams['indent']))
                            {
                                $aClasses[] = 'indent-0';
                                $aParams['indent'] = 1;
                            }  
                            elseif(is_numeric($aParams['indent']))
                            {
                                $aClasses[] = 'indent-' . $aParams['indent'];
                                $aParams['indent']++;
                            }

                            if($sUrl)
                            {
                                $aClasses[] = 'menu-link';
                                $sElement = 'a';

                                $sAttributes .= ' href="' . clsString::escapeHtml($sUrl) . '"';
                            }

                            if(!empty($aItem['icon']))
                            {
                                $sAttributes .= fa($aItem['icon']);
                            }
                            elseif(!empty($aItem['record_icon']))
                            {
                                $sAttributes .= fa($aItem['record_icon']);
                            }

                            if(!empty($aItem['onclick']))
                            {
                                $aClasses[] = 'menu-onclick';
                                $sAttributes .= ' onclick="' . clsString::escapeHtml($aItem['onclick']) . '"';
                            }

                            if(!empty($aItem['title']))
                            {
                                $sAttributes .= ' title="' . clsString::escapeHtml($aItem['title']) . '"';
                            }

                            if(!empty($aItem['class']))
                            {
                                if(is_array($aItem['class']))
                                {
                                    foreach($aItem['class'] as $sClass)
                                    {
                                        $aClasses[] = $sClass;
                                    }
                                }
                                elseif(is_string($aItem['class']))
                                {
                                    $aClasses[] = $aItem['class'];
                                }
                            }

                            if(!empty($aItem['record_key']))
                            {
                                if($sSubmenu = $this->toUL(['parent' => $aItem['record_key'], 'indent' => $aParams['indent'], 'layer' => ($aParams['layer'] + 1)]))
                                {
                                    $aClasses[] = 'has-submenu';
                                }
                            }

                            $sHtml .= '<li><' . $sElement . ' class="' . clsString::escapeHtml(implode(' ', $aClasses)) . '"' . $sAttributes . '>' . $sLabel . '</' . $sElement . '>';

                            if($sSubmenu)
                            {
                                if(is_false($aParams['indent']))
                                {
                                    $sHtml .= $sSubmenu . '</li>';
                                }
                                else
                                {
                                    $sHtml .= '</li>' . $sSubmenu;
                                }
                            }
                            else
                            {
                                $sHtml .= '</li>';
                            }
                        }
                        elseif($aItem['type'] === 'separator')
                        {
                            $sHtml .= '<li><div class="menu-separator"></div></li>';
                        }
                        elseif($aItem['type'] === 'spacer')
                        {
                            $sHtml .= '<li><div class="menu-spacer"></div></li>';
                        }
                    }
                }
            }

            return $sHtml;
        }

        public function toUL(array $aParams = [])
        {
            if($sSubmenu = $this->toLI($aParams))
            {
                return '<ul>' . $sSubmenu . '</ul>';
            }

            return '';
        }
    }
