<?php
declare(strict_types=1);
// Name: Sogbe Christopher
// ID: 22468561
// Question: 3

require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Amount: GHS " . number_format($amount, 2)
        . " | Method: " . $method->getName()
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($total, 2);
}

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$totalFees = 0;

foreach ($payments as $payment) {
    echo checkout($payment, 200) . "\n";
    $totalFees = $totalFees + $payment->getFee(200);
}

echo "Total of all fees: GHS " . number_format($totalFees, 2) . "\n";

// invalid phone number
try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}