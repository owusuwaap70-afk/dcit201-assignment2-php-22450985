<?php
declare(strict_types=1);

// Name: Nsiah Priscilla Owusuwaa | Student ID: 22450985 | Question 1
require_once __DIR__ . '/StudentRecord.php';

echo "QUESTION 1: ENCAPSULATION\n";

$record = new StudentRecord("12345678", "  Ama Mensah  ");
echo "Student: " . $record->getName() . " (" . $record->studentId . ")\n";

echo "Add DCIT 201: " . ($record->addScore("DCIT 201", 85.0) ? "Accepted" : "Rejected") . "\n";
echo "Add MATH 122: " . ($record->addScore("MATH 122", 78.0) ? "Accepted" : "Rejected") . "\n";
echo "Score above 100: " . ($record->addScore("STAT 112", 105.0) ? "Accepted" : "Rejected") . "\n";
echo "Duplicate course: " . ($record->addScore("DCIT 201", 90.0) ? "Accepted" : "Rejected") . "\n";
echo "Bad course code: " . ($record->addScore("dcit201", 60.0) ? "Accepted" : "Rejected") . "\n";
echo "Course count: " . $record->getCourseCount() . "\n";
echo "Average: " . number_format($record->getAverage(), 2) . "\n";
echo "DCIT 201 grade: " . $record->getGrade("DCIT 201") . "\n";
echo "MATH 122 grade: " . $record->getGrade("MATH 122") . "\n";
echo "Missing course grade: " . $record->getGrade("UGRC 150") . "\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $error) {
    echo "Empty name rejected: " . $error->getMessage() . "\n";
}

try {
    echo $record->scores;
} catch (Error $error) {
    echo "Private scores protected: " . $error->getMessage() . "\n";
}

try {
    $record->studentId = "87654321";
} catch (Error $error) {
    echo "Readonly student ID protected: " . $error->getMessage() . "\n";
}