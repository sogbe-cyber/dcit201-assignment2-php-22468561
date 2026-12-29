<?php
declare(strict_types=1);
// Name: Sogbe Christopher
// ID: 22468561
// Question: 4

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";

function saveReport(Exportable $e, array $rows, string $basename): string
{
    // create the folder if it is not there
    if (!is_dir("output")) {
        mkdir("output");
    }

    $path = "output/" . $basename . "." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}

$rows = [
    ["student_id" => "10000001", "name" => "Ama Mensah", "score" => 85],
    ["student_id" => "10000002", "name" => "Kofi Boateng", "score" => 72],
    ["student_id" => "10000003", "name" => "Esi Owusu", "score" => 64],
];

$csv = new CsvExporter("Lab Scores", "2026-12-28");
$markdown = new MarkdownExporter("Lab Scores", "2026-12-28");

echo $csv->export($rows) . "\n";
echo $markdown->export($rows) . "\n";

echo "Saved: " . saveReport($csv, $rows, "lab-scores") . "\n";
echo "Saved: " . saveReport($markdown, $rows, "lab-scores") . "\n";

// an abstract class cannot be created
try {
    new ReportExporter("Test", "2026-12-28");
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}