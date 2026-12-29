<?php
declare(strict_types=1);
// Name: Sogbe Christopher
// ID: 22468561
// Question: 4

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . " - " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = array_keys($rows[0] ?? []);
        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        // blank line so the footer is not part of a table
        return $output . "\n" . $this->formatFooter(count($rows)) . "\n";
    }
}