<?php
// Name: Kingsley Mawuli Torkuebu
// Student ID: 22442654
// Question 4: Abstraction

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map([$this, 'cell'], $columns));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map([$this, 'cell'], $row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    // wraps a value in quotes when it holds a comma, a quote or a line break
    private function cell(mixed $value): string
    {
        $text = (string) $value;
        if (preg_match('/[",\n]/', $text)) {
            return '"' . str_replace('"', '""', $text) . '"';
        }
        return $text;
    }
}
