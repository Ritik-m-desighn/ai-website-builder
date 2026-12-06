<?php

namespace App\Services;

use Smalot\PdfParser\Parser;
use RuntimeException;

class PdfTextExtractor
{
    public function extract(string $filePath): string
    {
        if (!is_file($filePath)) {
            throw new RuntimeException('PDF file not found.');
        }

        try {
            $parser = new Parser();
            $pdf = $parser->parseFile($filePath);

            $text = trim($pdf->getText());

            if ($text === '') {
                throw new RuntimeException(
                    'No readable text found. This PDF may be scanned.'
                );
            }

            return $text;

        } catch (\Throwable $e) {
            throw new RuntimeException(
                'PDF extraction failed: ' . $e->getMessage(),
                0,
                $e
            );
        }
    }
}