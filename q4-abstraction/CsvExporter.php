<?php 
// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 4

declare(strict_types = 1);

class CsvExporter extends ReportExporter {
    public function getFileExtension(): string {
        return 'csv';
    }

    protected function formatHeader(array $columns): string {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string {
        return implode(',', $row);
    }
}

?>