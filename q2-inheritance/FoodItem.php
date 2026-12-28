<?php
declare(strict_types=1);
// Name: Sogbe Christopher
// ID: 22468561
// Question: 2

require_once "Product.php";

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        // dates written as Y-m-d can be compared directly
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Expires: " . $this->expiryDate;
    }

}