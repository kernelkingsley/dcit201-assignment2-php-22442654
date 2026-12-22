<?php
// Name: Kingsley Mawuli Torkuebu
// Student ID: 22442654
// Question 3: Polymorphism

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

// no if, switch or instanceof here: the object supplies its own name and fee
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    return sprintf(
        'Amount: GHS %.2f | %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}
