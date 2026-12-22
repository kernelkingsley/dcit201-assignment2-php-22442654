<?php
// Name: Kingsley Mawuli Torkuebu
// Student ID: 22442654
// Question 4: Abstraction

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $separator = array_fill(0, count($columns), '---');
        return '# ' . $this->title . PHP_EOL . PHP_EOL
            . '| ' . implode(' | ', $columns) . ' |' . PHP_EOL
            . '| ' . implode(' | ', $separator) . ' |';
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(fn ($v) => str_replace('|', '\|', (string) $v), $row);
        return '| ' . implode(' | ', $cells) . ' |';
    }

    // a blank line first, so GitHub does not read the footer as another table row
    protected function formatFooter(int $count): string
    {
        return PHP_EOL . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
