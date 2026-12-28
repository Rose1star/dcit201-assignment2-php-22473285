<?php
//Q1. Adzika Rose Afi, 22473285
require_once "StudentRecord.php";
$student = new StudentRecord("22473285", "Adzika Rose Afi");
echo "Student ID: ". $student->studentId . PHP_EOL;
echo "Student Name: ". $student->getName(). PHP_EOL;

var_dump($student->addScore("DCIT 201", 86));
var_dump($student->addScore("DCIT 203", 80));
var_dump($student->addScore("STAT 221", 76));
var_dump($student->addScore("MATH 223", 79));

var_dump($student->addScore("MATH 223", 760));

var_dump($student->addScore("STAT 221", 76));

var_dump($student->addScore("stat221", 76));


echo "Average: " . $student->getAverage();
echo " DCIT 201: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "Average: " . $student->getAverage();
echo " DCIT 203: " . $student->getGrade("DCIT 203") . PHP_EOL;
echo "Average: " . $student->getAverage();
echo " STAT 221: " . $student->getGrade("STAT 221") . PHP_EOL;
echo "Average: " . $student->getAverage();
echo " MATH 223: " . $student->getGrade("MATH 223") . PHP_EOL;

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage();
}
