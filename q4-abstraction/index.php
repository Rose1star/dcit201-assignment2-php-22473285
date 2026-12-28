<?php
//Q4. Adzika Rose Afi
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/saveReport.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
$scores = [
    ['Name' => 'Kugbeadzor Richard', 'Lab1'=> 87, 'Lab2'=> 78,'Lab3'=> 90],
    ['Name'=> 'Tey Princess', 'Lab1' => 88, 'Lab2'=> 90, 'Lab3' => 89],
    ['Name'=> 'Yoboh Danquah','Lab1'=> 89, 'Lab2'=> 70, 'Lab3'=> 87],
    ['Name'=> 'Joe Kelvins', 'Lab1' =>90, 'Lab2' => 93, 'Lab3'=> 95],

];
$date = date('Y-m-d');

$csv= new CsvExporter('LAB SCORES', $date);
$md= new MarkdownExporter('LAB SCORES', $date);

echo "MARKDOWN EXPORT \n";
echo $md->export($scores);
echo "\n";
echo "CSV EXPORT \n";
echo $csv->export($scores);
echo "\n";

$csvPath = saveReport($csv, $scores, 'lab_scores');
$mdPath = saveReport($md, $scores, 'lab_scores');


echo "Saved: $csvPath\n";
echo "Saved: $mdPath\n";

try {
    $abstract = new ReportExporter('Test', $date);
} catch (Error $e) {
    echo "Caught expected error: " . $e->getMessage() . "\n";
}
