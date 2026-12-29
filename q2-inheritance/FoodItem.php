<?php
declare(strict_types=1);

// Name: Noble Ekpe Thompson
// Student ID: 22444775
// Question 2: Inheritance

require_once 'Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price,  string $sku, string $expiryDate ) {
        parent::__construct($name, $price, $sku);

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);

        if ( $date === false || $date->format('Y-m-d') !== $expiryDate ) {
            throw new InvalidArgumentException("Expiry date must be a valid Y-m-d date." );
        }

        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expiry Date: " . $this->expiryDate;
    }

}