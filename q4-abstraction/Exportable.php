<?php
declare(strict_types=1);
// Name: Sogbe Christopher
// ID: 22468561
// Question: 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}