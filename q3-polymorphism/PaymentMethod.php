<?php
declare(strict_types=1);

// Name: Noble Ekpe Thompson
// Student ID: 22444775
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}