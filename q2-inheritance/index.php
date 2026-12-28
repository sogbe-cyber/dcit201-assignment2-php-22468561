<?php
declare(strict_types=1);
// Name: Sogbe Christopher
// ID: 22468561
// Question: 2

require_once "FoodItem.php";
require_once "SmartPhone.php";

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 18.50, "FD-002", "2026-11-15");
$tv = new ElectronicItem("LED Television", 3200, "EL-001", 24);
$phone = new SmartPhone("Galaxy Phone", 2500, "SP-001", 12, 128);

// print each summary
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $tv->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// check the food items
$today = "2026-12-28";
echo "Rice expired: ";
var_dump($rice->isExpired($today));
echo "Milk expired: ";
var_dump($milk->isExpired($today));

// discount on the phone
$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . "\n";

// show that a SmartPhone is a Product
echo "Phone is a Product: ";
var_dump($phone instanceof Product);
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";