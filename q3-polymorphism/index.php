<?php
declare(strict_types=1);

// Name: Noble Ekpe Thompson
// Student ID: 22444775
// Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . "\n"
        . "Amount: GHS " . number_format($amount, 2) . "\n"
        . "Fee: GHS " . number_format($fee, 2) . "\n"
        . "Total: GHS " . number_format($total, 2) . "\n";
}

$payments = [
    new MobileMoney(Network::MTN, "0244434567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.0;

echo "===== ONLINE CHECKOUT SYSTEM =====\n\n";

foreach ($payments as $payment) {
    echo checkout($payment, $amount);
    echo "-----------------------------\n";

    $totalFees += $payment->getFee($amount);
}

echo "\nTotal Fees Collected: GHS "
    . number_format($totalFees, 2) . "\n";


echo "\n===== INVALID PHONE NUMBER TEST =====\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
    echo checkout($invalidPayment, $amount);
} catch (InvalidArgumentException $e) {
    echo "Error caught: " . $e->getMessage() . "\n";
}

echo "\n===== END OF TEST =====\n";