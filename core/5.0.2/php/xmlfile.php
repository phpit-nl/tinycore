<?php

class clsXmlFile
{
    protected $oFile = null;
    protected $iFileCursor = 0;
    protected $sFilePath = null;
    protected $iFileSize = null;

    public function __construct(string $sFilePath, int $iFileCursor = 0)
    {
        $this->sFilePath = $sFilePath;
        $this->iFileCursor = $iFileCursor;

        if(is_file($sFilePath))
        {
            $this->iFileSize = filesize($this->sFilePath);
            $this->oFile = fopen($sFilePath, 'r');

            if($this->iFileCursor > 0)
            {
                fseek($this->oFile, $this->iFileCursor);
            }
        }
    }

    public function __destruct()
    {
        if($this->oFile)
        {
            fclose($this->oFile);
        }
    }

    public function getBlock(string $sTagName, int $iMaxSize = 5)
    {
        $sBuffer = '';
        $sSearch = '</' . $sTagName . '>';
        $iMaxBytes = ($iMaxSize * 1024 * 1024);

        if($this->oFile)
        {
            while($s = fread($this->oFile, 8192))
            {
                if($iOffset = stripos($s, $sSearch))
                {
                    $sBuffer .= substr($s, 0, $iOffset + strlen($sSearch));
                    break;
                }

                $sBuffer .= $s;

                // Exeed the maximum allowed size for a single block
                if(strlen($sBuffer) >= $iMaxBytes)
                {
                    return null;
                }
            }

            // Save the current file cursor position for the next read
            $this->iFileCursor += strlen($sBuffer);

            // Set cursor to the end of the last read block
            fseek($this->oFile, $this->iFileCursor);

            // Cleanup buffer
            $iOffset = stripos($sBuffer, '<' . $sTagName . '>');

            if($iOffset === false)
            {
                $iOffset = stripos($sBuffer, '<' . $sTagName . ' ');
            }

            if($iOffset !== false)
            {
                $sBuffer = substr($sBuffer, $iOffset);

                // Remove start tag
                if($iOffset = stripos($sBuffer, '>'))
                {
                    $sBuffer = substr($sBuffer, $iOffset + 1);
                }

                // Remove end tag
                if($iOffset = stripos($sBuffer, $sSearch))
                {
                    $sBuffer = substr($sBuffer, 0, $iOffset);
                }

                return $sBuffer;
            }
        }

        return null;
    }

    public function getCursor()
    {
        return $this->iFileCursor;
    }

    public function getSize()
    {
        return $this->iFileSize;
    }

    public function getParser(string $sTagName, int $iMaxSize = 5)
    {
        if($sBlock = $this->getBlock($sTagName, $iMaxSize))
        {
            return new clsXmlParser($sBlock);
        }

        return null;
    }

    public function getStream(string $sTagName, int $iMaxSize = 5)
    {
        if($sBlock = $this->getBlock($sTagName, $iMaxSize))
        {
            return new clsXmlStream($sBlock);
        }

        return null;
    }
}
