<?php
// Name: Kingsley Mawuli Torkuebu
// Student ID: 22442654
// Question 2: Inheritance

declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        $parsed = DateTime::createFromFormat('Y-m-d', $expiryDate);
        if ($parsed === false || $parsed->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must be in Y-m-d format');
        }
        parent::__construct($name, $price, $sku);
    }

    // Y-m-d dates sort the same way as plain text, so < works here
    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires: ' . $this->expiryDate;
    }
}
