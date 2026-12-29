<?php
declare(strict_types=1);
// Name: Sogbe Christopher
// ID: 22468561
// Question: 3

require_once "PaymentMethod.php";

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        // show only the last 4 digits
        return "Card ending " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}