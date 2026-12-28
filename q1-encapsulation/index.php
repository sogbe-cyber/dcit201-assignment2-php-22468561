<?php
declare(strict_types=1);
// Name: Sogbe Christopher | ID: 22468561 | Question 1

require "StudentRecord.php";

$student = new StudentRecord("22468561", "  Sogbe Christopher  ");
echo "Student: " . $student->getName() . " (" . $student->studentId . ")\n";
echo "Average with no scores: " . $student->getAverage() . "\n";

// valid scores
var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("MATH 121", 72.5));
var_dump($student->addScore("UGRC 110", 64));

// these should all be false
echo "Score above 100: ";
var_dump($student->addScore("DCIT 203", 105));
echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 50));
echo "Bad course code: ";
var_dump($student->addScore("dcit201", 60));

echo "Score for DCIT 201: " . $student->getScore("DCIT 201") . "\n";
echo "Courses: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";
echo "DCIT 201 grade: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 121 grade: " . $student->getGrade("MATH 121") . "\n";
echo "STAT 111 grade: " . $student->getGrade("STAT 111") . "\n";

// empty name
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// wrong ID
try {
    new StudentRecord("123", "Kofi");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// private property
try {
    print_r($student->scores);
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// readonly property
try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}