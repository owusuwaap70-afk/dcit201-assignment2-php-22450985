<?php
declare(strict_types=1);

// Name: Nsiah Priscilla Owusuwaa | Student ID: 22450985 | Question 4
require_once __DIR__ . '/ReportExporter.php';

echo "QUESTION 4: ABSTRACTION\n";

$rows = [
    ["Student" => "Ama Mensah", "Course" => "DCIT 201", "Score" => 85],
    ["Student" => "Kojo Asare", "Course" => "MATH 122", "Score" => 78],
    ["Student" => "Abena Owusu", "Course" => "STAT 112", "Score" => 92],
];

$csvExporter = new CsvExporter("Lab Scores Report", "2026-12-27");
$markdownExporter = new MarkdownExporter("Lab Scores Report", "2026-12-27");

echo "\nCSV EXPORT:\n";
echo $csvExporter->export($rows) . "\n";

echo "\nMARKDOWN EXPORT:\n";
echo $markdownExporter->export($rows) . "\n";

echo "\nSaved CSV: " . saveReport($csvExporter, $rows, "lab-scores") . "\n";
echo "Saved Markdown: " . saveReport($markdownExporter, $rows, "lab-scores") . "\n";

try {
    $invalidExporter = new ReportExporter("Test", "2026-12-27");
} catch (Error $error) {
    echo "Abstract class cannot be instantiated: " . $error->getMessage() . "\n";
}