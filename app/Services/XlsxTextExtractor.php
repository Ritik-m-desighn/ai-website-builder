<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;

class XlsxTextExtractor
{
    public function extract(string $filePath): string
    {
        if (!is_file($filePath)) {
            throw new RuntimeException('Excel file not found.');
        }

        $spreadsheet = IOFactory::load($filePath);

        try {
            $output = [];

            foreach ($spreadsheet->getWorksheetIterator() as $sheet) {
                $output[] = 'Sheet: ' . $sheet->getTitle();

                foreach ($sheet->toArray(null, true, true, false) as $row) {
                    $values = array_map(
                        fn ($value) => trim((string) ($value ?? '')),
                        $row
                    );

                    if (count(array_filter($values, fn ($v) => $v !== '')) === 0) {
                        continue;
                    }

                    $output[] = implode(' | ', $values);
                }
            }

            if (empty($output)) {
                throw new RuntimeException('Excel file contains no readable data.');
            }

            return implode("\n", $output);

        } finally {
            $spreadsheet->disconnectWorksheets();
        }
    }
}