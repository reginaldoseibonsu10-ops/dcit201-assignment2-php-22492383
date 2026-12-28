<?php
// Name: Reginald Fiifi Osei-Bonsu | Student ID: 22492383 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "csv";
    }

    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $values = [];
        foreach ($row as $value) {
            $text = (string) $value;
            // Quote a value that contains a comma, quote or new line
            if (preg_match('/[",\r\n]/', $text)) {
                $text = '"' . str_replace('"', '""', $text) . '"';
            }
            $values[] = $text;
        }
        return implode(",", $values);
    }
}
