<?php
declare(strict_types=1);

// Name: Noble Ekpe Thompson
// Student ID: 22444775
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}