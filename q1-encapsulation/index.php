<?php
declare(strict_types=1);

// Name: Noble Ekpe Thompson
// Student ID: 22444775
// Question1: Encapsulation

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

$student = new StudentRecord("22455689", "Tom McDonald");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";


echo "Adding valid scores:\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("MATH 220", 76.0));
var_dump($student->addScore("DCIT 203", 68.0));


echo "\nTesting score above 100:\n";
var_dump($student->addScore("MATH 223", 120.0));


echo "\nTesting duplicate course:\n";
var_dump($student->addScore("DCIT 201", 90.0));


echo "\nTesting invalid course code:\n";
var_dump($student->addScore("dcit201", 80.0));


echo "\nCourse Count: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";


echo "\nStudent Grades:\n";
echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 220: " . $student->getGrade("MATH 220") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "MATH 223: " . $student->getGrade("MATH 223") . "\n";


echo "\nTesting empty name:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}


echo "\nTesting private scores:\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Access denied: " . $e->getMessage() . "\n";
}


echo "\nTesting readonly student ID:\n";

try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Change rejected: " . $e->getMessage() . "\n";
}

echo "\nTesting getScore():\n";
echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "\n";

echo "\nTesting name trimming:\n";
$student->setName("  Mabel Carpenter  ");
echo "Updated Name: " . $student->getName() . "\n";

echo "\nTesting invalid student ID:\n";

try {
    $invalidStudent = new StudentRecord("224456", "Mabel Carpenter");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}


echo "\nTesting average with no scores:\n";

$emptyStudent = new StudentRecord("22455689", "Tom McDonald");
echo "Average: " . $emptyStudent->getAverage() . "\n";

echo "\n===== END OF TEST =====\n";