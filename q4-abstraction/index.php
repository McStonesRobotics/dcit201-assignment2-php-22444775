<?php
declare(strict_types=1);

// Name: Noble Ekpe Thompson
// Student ID: 22444775
// Question 4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string {
    $folder = 'output';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $filePath = $folder . '/' . $basename . '.'
        . $e->getFileExtension();

    $result = file_put_contents($filePath, $e->export($rows));

    if ($result === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}

$rows = [
    [
        'Student' => 'Noble',
        'Student ID' => '22444775',
        'PHP' => 85,
        'Database' => 90
    ],
    [
        'Student' => 'Mac',
        'Student ID' => '22569633',
        'PHP' => 78,
        'Database' => 82
    ],
    [
        'Student' => 'Mawuli',
        'Student ID' => '22555691',
        'PHP' => 92,
        'Database' => 88
    ]
];

$title = "DCIT 201 Lab Scores";
$date = date('Y-m-d');

$csvExporter = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);

echo "===== CSV REPORT =====\n\n";

$csvReport = $csvExporter->export($rows);
echo $csvReport;


echo "\n===== MARKDOWN REPORT =====\n\n";

$markdownReport = $markdownExporter->export($rows);
echo $markdownReport;

echo "\n===== SAVING REPORTS =====\n";

try {
    $csvPath = saveReport($csvExporter, $rows, 'student_report');
    echo "CSV saved to: " . $csvPath . "\n";

    $markdownPath = saveReport(
        $markdownExporter,
        $rows,
        'student_report'
    );

    echo "Markdown saved to: " . $markdownPath . "\n";

} catch (RuntimeException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    $test = new ReportExporter($title, $date);
} catch (Error $e) {
    echo "Error caught: " . $e->getMessage() . "\n";
}

echo "\n===== END OF TEST =====\n";