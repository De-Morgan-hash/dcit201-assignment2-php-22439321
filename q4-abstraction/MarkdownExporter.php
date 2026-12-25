<?php 
// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 4

declare(strict_types = 1);

class MarkdownExporter extends ReportExporter {
    public function getFileExtension(): string {
        return 'md';
    }

    protected function formatHeader(array $columns): string {
        $heading = "# {$this->title}\n\n";
        $headerRow = "| " . implode(" | ", $columns) . " |";
        $dashes = array_fill(0, count($columns), "---");
        $separator = "| " . implode(" | ", $dashes) . " |";

        return $heading . $headerRow  . "\n" . $separator;
    }

    protected function formatRow(array $row): string {
        return "| " . implode(" | ", $row) . " |";
    }

    protected function formatFooter(int $count): string {
        return "\n*" . parent::formatFooter($count) . "*";
    }
}

?>