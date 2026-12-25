<?php 

// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 1

declare(strict_types = 1);

require_once 'StudentRecord.php';

echo "--- 1. CREATING A VALID STUDENT RECORD ---\n";
$student = new StudentRecord("10987654", " Kwame Mensah ");
echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

echo "--- 2. ADDING VALID SCORES ---\n";
var_dump($student->addScore("DCIT 201", 84.5));
var_dump($student->addScore("DCIT 203", 76.0));
var_dump($student->addScore("MATH 223", 62.0));
echo "\n";

echo "--- 3. REJECTING INVALID SCORES ---\n";
echo "Score above 100: ";
var_dump($student->addScore("STAT 201", 105.0));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90.0));

echo "Badly formatted course code: ";
var_dump($student->addScore("dcit201", 75.0));
echo "\n";

echo "--- 4. AVERAGE AND GRADES ---\n";
echo "Course Count: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";
echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "MATH 223 Grade: " . $student->getGrade("MATH 223") . "\n";
echo "Unregistered Course Grade: " . $student->getGrade("ECON 101") . "\n\n";

echo "--- 5 TESTING EXCEPTIONS & ACCESS RESTRICTIONS ---\n";

try { 
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name error: " . $e->getMessage() . "\n";
}

try {
    print_r($student->scores);
} catch (Throwable $e) {
    echo "Private property error: " . $e->getMessage() . "\n";
}

try {
    $student->studentId = "99999999";
} catch (Throwable $e) {
    echo "Readonly property error: " . $e->getMessage() . "\n";
}

?>