<?php 
// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 4

declare(strict_types = 1);

abstract class ReportExporter implements Exportable {
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string {
        return "Total records: {$count} | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string {
        if (empty($rows)) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $lines = [];

        $lines[] = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
}

?>