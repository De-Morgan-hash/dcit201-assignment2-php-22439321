<?php 
// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 4

declare(strict_types = 1);

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$scores = [
    ['Student ID' => '10987654', 'Name' => 'Kwame Mensah', 'Score' => 84.5, 'Grade' => 'A'],
    ['Student ID' => '10987655', 'Name' => 'Ama Serwaa',   'Score' => 76.0, 'Grade' => 'B+'],
    ['Student ID' => '10987656', 'Name' => 'Kofi Boateng', 'Score' => 62.0, 'Grade' => 'C'],
];

$title = "DCIT 201 Lab Scores";
$date = "2026-12-23";

$csvExporter = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);

echo "--- 1. CSV EXPORT OUTPUT ---\n";
echo $csvExporter->export($scores) . "\n\n";

echo "--- 2. MARKDOWN EXPORT OUTPUT ---\n";
echo $markdownExporter->export($scores) . "\n\n";

echo "--- 3. SAVING BOTH REPORTS ---\n";
$csvPath = saveReport($csvExporter, $scores, "lab_scores");
$mdPath = saveReport($markdownExporter, $scores, "lab_scores");
echo "Saved CSV to: {$csvPath}\n";
echo "Saved Markdown to: {$mdPath}\n\n";

echo "--- 4. TESTING ABSTRACT CLASS INSTANTIATION ---\n";
try {
    $abstractTest = new ReportExporter($title, $date);
} catch (Throwable $e) {
    echo "Cannot instantiate abstract class: " . $e->getMessage() . "\n";
}

?>