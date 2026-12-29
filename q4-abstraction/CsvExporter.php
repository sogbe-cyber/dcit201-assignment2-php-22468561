<?php
declare(strict_types=1);
// Name: Sogbe Christopher
// ID: 22468561
// Question: 4

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}