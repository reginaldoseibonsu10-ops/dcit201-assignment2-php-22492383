<?php
// Name: Reginald Fiifi Osei-Bonsu | Student ID: 22492383 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(bool $result): string
{
    return $result ? "added" : "rejected";
}

$record = new StudentRecord("12345678", "  Ama Mensah  ");
echo "Record: {$record->studentId}, {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n\n";

echo "DCIT 201, 85: " . show($record->addScore("DCIT 201", 85)) . "\n";
echo "MATH 223, 72.5: " . show($record->addScore("MATH 223", 72.5)) . "\n";
echo "DCIT 203, 64: " . show($record->addScore("DCIT 203", 64)) . "\n";
echo "DCIT 207, 120: " . show($record->addScore("DCIT 207", 120)) . "\n";
echo "DCIT 201 again: " . show($record->addScore("DCIT 201", 90)) . "\n";
echo "dcit211: " . show($record->addScore("dcit211", 70)) . "\n\n";

echo "Score for DCIT 201: {$record->getScore("DCIT 201")}\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
foreach (["DCIT 201", "MATH 223", "DCIT 203", "CBAS 210"] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}
echo "\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    new StudentRecord("123", "Kofi");
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    echo $record->scores["DCIT 201"];
} catch (Error $e) {
    echo "Private access: {$e->getMessage()}\n";
}

try {
    $record->studentId = "87654321";
} catch (Error $e) {
    echo "Readonly change: {$e->getMessage()}\n";
}