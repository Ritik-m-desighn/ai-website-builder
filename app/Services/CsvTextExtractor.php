<?php

namespace App\Services;

use RuntimeException;

class CsvTextExtractor
{
    public function extract(string $filePath): string
    {
        if (!is_file($filePath)) {
            throw new RuntimeException('CSV file not found.');
        }

        $handle = fopen($filePath, 'r');

        if ($handle === false) {
            throw new RuntimeException('Unable to open CSV file.');
        }

        try {
            $rows = [];
            $rowNumber = 0;

            while (($row = fgetcsv($handle)) !== false) {
                $rowNumber++;

                if ($rowNumber === 1 && isset($row[0])) {
                    $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
                }

                $values = array_map(
                    fn ($value) => trim((string) $value),
                    $row
                );

                if (count(array_filter($values, fn ($v) => $v !== '')) === 0) {
                    continue;
                }

                $rows[] = implode(' | ', $values);
            }

            if (empty($rows)) {
                throw new RuntimeException('CSV file contains no readable data.');
            }

            return implode("\n", $rows);

        } finally {
            fclose($handle);
        }
    }
}