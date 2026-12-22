<?php
// Name: Kingsley Mawuli Torkuebu
// Student ID: 22442654
// Question 1: Encapsulation

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

// turns true/false into a readable word
function result(bool $ok): string
{
    return $ok ? 'added' : 'rejected';
}

$record = new StudentRecord('22442654', 'Kingsley Torkuebu');

echo 'DCIT 201, 85: ' . result($record->addScore('DCIT 201', 85)) . PHP_EOL;
echo 'DCIT 203, 72.5: ' . result($record->addScore('DCIT 203', 72.5)) . PHP_EOL;
echo 'MATH 223, 64: ' . result($record->addScore('MATH 223', 64)) . PHP_EOL;
echo 'UGRC 210, 120: ' . result($record->addScore('UGRC 210', 120)) . PHP_EOL;
echo 'DCIT 201 again: ' . result($record->addScore('DCIT 201', 90)) . PHP_EOL;
echo 'dcit201, 50: ' . result($record->addScore('dcit201', 50)) . PHP_EOL;

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo $code . ' grade: ' . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
