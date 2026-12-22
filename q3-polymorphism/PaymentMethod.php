<?php
// Name: Kingsley Mawuli Torkuebu
// Student ID: 22442654
// Question 3: Polymorphism

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
