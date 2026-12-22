<?php
// Name: Kingsley Mawuli Torkuebu
// Student ID: 22442654
// Question 2: Inheritance

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-22';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-15');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-12-01');
$charger = new ElectronicItem('USB-C Charger', 85.00, 'EL-010', 12);
$phone = new SmartPhone('Tecno Spark 20', 3500.00, 'EL-101', 24, 128);

foreach ([$rice, $milk, $charger, $phone] as $item) {
    echo $item->getSummary() . PHP_EOL;
}

echo PHP_EOL;
echo 'Rice expired on ' . $today . '? ' . ($rice->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo 'Milk expired on ' . $today . '? ' . ($milk->isExpired($today) ? 'yes' : 'no') . PHP_EOL;

echo PHP_EOL . 'Applying a 10% discount to the phone' . PHP_EOL;
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL;
echo 'Phone is a Product? ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'Phone is an ElectronicItem? ' . ($phone instanceof ElectronicItem ? 'yes' : 'no') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class('ElectronicItem') . PHP_EOL;

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
