<?php
// Name: Kingsley Mawuli Torkuebu
// Student ID: 22442654
// Question 4: Abstraction

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['id' => '22442654', 'name' => 'Kingsley Torkuebu', 'lab1' => 85, 'lab2' => 78],
    ['id' => '22441100', 'name' => 'Ama Mensah', 'lab1' => 72, 'lab2' => 90],
    ['id' => '22449876', 'name' => 'Boateng, Kofi', 'lab1' => 64, 'lab2' => 58],
];

$date = '2026-12-22';
$csv = new CsvExporter('DCIT 201 Lab Scores', $date);
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', $date);

echo '--- CSV ---' . PHP_EOL . $csv->export($rows) . PHP_EOL;
echo '--- Markdown ---' . PHP_EOL . $markdown->export($rows) . PHP_EOL;

echo 'Saved: ' . saveReport($csv, $rows, 'lab-scores') . PHP_EOL;
echo 'Saved: ' . saveReport($markdown, $rows, 'lab-scores') . PHP_EOL;

try {
    $report = new ReportExporter('Test', $date);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
