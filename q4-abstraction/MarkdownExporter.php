<?php
// Name: Reginald Fiifi Osei-Bonsu | Student ID: 22492383 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "md";
    }

    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), "---");

        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        $values = [];
        foreach ($row as $value) {
            $values[] = str_replace("|", "\\|", (string) $value);
        }
        return "| " . implode(" | ", $values) . " |";
    }

    protected function formatFooter(int $count): string
    {
        // The blank line ends the table before the footer
        return "\n" . parent::formatFooter($count);
    }
}
