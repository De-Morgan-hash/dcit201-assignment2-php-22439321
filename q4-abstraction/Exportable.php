<?php 
// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 4

declare(strict_types = 1);

interface Exportable {
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

?>