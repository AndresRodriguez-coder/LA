<?php

class SimplePDF {
    private $objects = [];
    private $dictionary = [];
    private $buffer = '';
    private $objectCount = 0;
    private $pages = [];
    private $rootObject;
    private $pagesObject;
    private $pageWidth = 595.28; // A4 width in points
    private $pageHeight = 841.89; // A4 height in points

    public function __construct() {
        $this->addStandardFonts();
    }

    private function addStandardFonts() {
        // Basic font setup (Helvetica)
        $this->addObject("<< /Type /Font /Subtype /Type1 /Name /F1 /BaseFont /Helvetica >>");
    }

    private function addObject($content) {
        $this->objectCount++;
        $this->objects[$this->objectCount] = strlen($this->buffer);
        $this->buffer .= "$this->objectCount 0 obj\n$content\nendobj\n";
        return $this->objectCount;
    }

    public function addPage($content) {
        // Content stream
        $contentStream = "BT /F1 12 Tf 50 750 Td 15 TL\n" . $content . " ET";
        $length = strlen($contentStream);
        $streamObj = $this->addObject("<< /Length $length >>\nstream\n$contentStream\nendstream");
        
        // Page object
        $this->pages[] = $this->addObject("<< /Type /Page /Parent {pages_ref} /MediaBox [0 0 $this->pageWidth $this->pageHeight] /Contents $streamObj >>");
    }

    public function save($filename) {
        // Pages root
        $pagesRef = implode(' 0 R ', $this->pages) . ' 0 R';
        $this->pagesObject = $this->addObject("<< /Type /Pages /Kids [$pagesRef] /Count " . count($this->pages) . " >>");
        
        // Root catalog
        $this->rootObject = $this->addObject("<< /Type /Catalog /Pages $this->pagesObject 0 R >>");

        // Fix placeholder in pages
        $this->buffer = str_replace('{pages_ref}', "$this->pagesObject 0 R", $this->buffer);

        // Xref
        $xrefOffset = strlen($this->buffer);
        $this->buffer .= "xref\n0 " . ($this->objectCount + 1) . "\n0000000000 65535 f \n";
        foreach ($this->objects as $offset) {
            $this->buffer .= sprintf("%010d 00000 n \n", $offset);
        }

        // Trailer
        $this->buffer .= "trailer\n<< /Size " . ($this->objectCount + 1) . " /Root $this->rootObject 0 R >>\n";
        $this->buffer .= "startxref\n$xrefOffset\n%%EOF";

        file_put_contents($filename, $this->buffer);
    }
    
    // Helper to format text for PDF (escape parens, newlines)
    public static function formatText($text) {
        // Simple word wrap and newline handling
        $lines = explode("\n", wordwrap($text, 90, "\n"));
        $pdfText = "";
        foreach ($lines as $line) {
            $escaped = str_replace(['(', ')', '\\'], ['\\(', '\\)', '\\\\'], $line);
            $pdfText .= "($escaped) Tj T* ";
        }
        return $pdfText;
    }
}
