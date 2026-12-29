<?php
declare(strict_types=1);
// Name: Sogbe Christopher
// ID: 22468561
// Question: 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}