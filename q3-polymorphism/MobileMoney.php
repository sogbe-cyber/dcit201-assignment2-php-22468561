<?php
declare(strict_types=1);
// Name: Sogbe Christopher
// ID: 22468561
// Question: 3

require_once "Network.php";
require_once "PaymentMethod.php";

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        // must start with 0 and be 10 digits
        if (!preg_match('/^0[0-9]{9}$/D', $phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0");
        }
    }

    public function getName(): string
    {
        return "Mobile Money (" . $this->network->value . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}