<?php
declare(strict_types=1);
// Name: Sogbe Christopher
// ID: 22468561
// Question: 4

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# " . $this->title . "\n\n";
        $names = "| " . implode(" | ", $columns) . " |\n";
        $line = "|" . str_repeat(" --- |", count($columns));

        return $heading . $names . $line;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}