<?php
// Name: Reginald Fiifi Osei-Bonsu | Student ID: 22492383 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ["Student ID" => "10000001", "Name" => "Ama Mensah", "Score" => 85],
    ["Student ID" => "10000002", "Name" => "Kofi Boateng", "Score" => 72],
    ["Student ID" => "10000003", "Name" => "Efua Owusu", "Score" => 64],
];

$date = date("Y-m-d");
$exporters = [
    new CsvExporter("Lab Scores", $date),
    new MarkdownExporter("Lab Scores", $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo "Saved to: " . saveReport($exporter, $rows, "lab-scores") . "\n\n";
}

try {
    new ReportExporter("Lab Scores", $date);
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}
