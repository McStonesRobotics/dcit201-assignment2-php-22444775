<?php
declare(strict_types=1);

// Name: Noble Ekpe Thompson
// Student ID: 22444775
// Question 4: abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}