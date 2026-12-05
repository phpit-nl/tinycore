<?php

    class clsBreadcrumb
    {
        protected $sAfter = null;
        protected $sBefore = null;
        protected $sGlue = ' » ';
        protected $aItems = [];

        public function addItem(mixed $sLabel, ?string $sUrl = null)
        {
            $aItem = [
                'class' => null,
                'html' => false,
                'label' => null,
                'onclick' => null,
                'title' => null,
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

        public function hasItems()
        {
            return !empty($this->aItems);
        } 

        public function setAfter(string $sAfter)
        {
            $this->sAfter = $sAfter;
        }

        public function setBefore(string $sBefore)
        {
            $this->sBefore = $sBefore;
        }

        public function setGlue(mixed $sGlue)
        {                
            if(is_string($sGlue))
            {
                $this->sGlue = $sGlue;
            }
            else
            {
                $this->sGlue = null;
            }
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

        public function setResource(object $oResource)
        {
            $this->setItems($oResource->a('record_breadcrumb'));
        }

        public function toArray()
        {
            return $this->aItems;
        }

        public function toHtml(array $aParams = [])
        {
            $sBreadcrumb = '';
            $bGlue = false;

            if(is_string($this->sBefore))
            {
                $sBreadcrumb .= '<span class="breadcrumb-before">' . $this->sBefore . '</span>';
                $bGlue = true;
            }

            if($this->aItems)
            {
                foreach($this->aItems as $aItem)
                {
                    if(!empty($aItem['label']))
                    {
                        $sAttributes = '';
                        $aClasses = ['breadcrumb-item'];
                        $sElement = 'span';
                        $sLabel = ($aItem['html'] ? $aItem['label'] : clsString::escapeHtml($aItem['label']));
                        $sUrl = (empty($aItem['url']) ? '' : $aItem['url']);

                        if($sUrl)
                        {
                            $aClasses[] = 'breadcrumb-link';
                            $sElement = 'a';

                            $sAttributes .= ' href="' . clsString::escapeHtml($sUrl) . '"';
                        }

                        if(!empty($aItem['onclick']))
                        {
                            $aClasses[] = 'breadcrumb-onclick';
                            $sAttributes .= ' onclick="' . clsString::escapeHtml($aItem['onclick']) . '"';
                        }

                        if(!empty($aItem['title']))
                        {
                            $sAttributes .= ' title="' . clsString::escapeHtml($aItem['title']) . '"';
                        }

                        if(!empty($aItem['class']))
                        {
                            $aClasses[] = $aItem['class'];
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

                        
                        // Add to breadcrumb
                        if($bGlue && is_string($this->sGlue))
                        {
                            $sBreadcrumb .= '<span class="breadcrumb-glue">' . ($bGlue ? $this->sGlue : '') . '</span>';
                        }

                        $sBreadcrumb .= '<' . $sElement . ' class="' . clsString::escapeHtml(implode(' ', $aClasses)) . '"' . $sAttributes . '>' . $sLabel . '</' . $sElement . '>';
                        $bGlue = true;
                    }
                }
            }
            
            if(is_string($this->sAfter))
            {
                if($bGlue && is_string($this->sGlue))
                {
                    $sBreadcrumb .= '<span class="breadcrumb-glue">' . ($bGlue ? $this->sGlue : '') . '</span>';
                }

                $sBreadcrumb .= '<span class="breadcrumb-after">' . $this->sAfter . '</span>';
            }

            return '<div class="web-breadcrumb">' . $sBreadcrumb . '</div>';
        }
    }
