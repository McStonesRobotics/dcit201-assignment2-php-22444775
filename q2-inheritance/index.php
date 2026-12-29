<?php
declare(strict_types=1);

// Name: Noble Ekpe Thompson
// Student ID: 22444775
// Question2: Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD001", "2026-12-20");
$food2 = new FoodItem("Milo 500g", 65.00, "FD002", "2027-06-15");

$laptop = new ElectronicItem( "HP Laptop", 4500.00, "EL001", 12);

$phone = new SmartPhone("Samsung Galaxy", 3000.00, "SP001", 24, 256);

echo "PRODUCT SUMMARIES:\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\nEXPIRY CHECK:\n";

$today = date('Y-m-d');

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired($today));

echo "Milo expired: ";
var_dump($food2->isExpired($today));

echo "\nSMARTPHONE DISCOUNT:\n";

echo "Original price: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

echo "Updated summary:\n";
echo $phone->getSummary() . "\n";


echo "\nINHERITANCE CHECK:\n";

echo "Is SmartPhone a Product? ";

var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "Direct parent of SmartPhone: "
    . get_parent_class($phone) . "\n";

echo "Parent of ElectronicItem: "
    . get_parent_class(ElectronicItem::class) . "\n";

echo "\n===== END OF TEST =====\n";