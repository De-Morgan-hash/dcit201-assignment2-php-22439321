<?php 
// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 4

declare(strict_types = 1);

function saveReport(Exportable $e, array $rows, string $basename): string {
    $dir = 'output';

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $extension = $e->getFileExtension();
    $filePath = "{$dir}/{$basename}.{$extension}";
    $content = $e->export($rows);

    file_put_contents($filePath, $content);

    return $filePath;
}

?>