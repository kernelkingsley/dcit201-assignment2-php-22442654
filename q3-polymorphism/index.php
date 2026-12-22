<?php
// Name: Kingsley Mawuli Torkuebu
// Student ID: 22442654
// Question 3: Polymorphism

declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4539148803436467'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
}

$totalFees = array_sum(array_map(fn (PaymentMethod $m) => $m->getFee($amount), $methods));
echo PHP_EOL . sprintf('Total fees: GHS %.2f', $totalFees) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
