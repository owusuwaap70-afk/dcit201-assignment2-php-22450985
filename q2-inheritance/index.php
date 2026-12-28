<?php
declare(strict_types=1);

// Name: Nsiah Priscilla Owusuwaa | Student ID: 22450985 | Question 2
require_once __DIR__ . '/Product.php';

echo "QUESTION 2: INHERITANCE\n";

$expiredFood = new FoodItem("Yoghurt", 18.50, "FD-101", "2026-12-20");
$freshFood = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-30");
$electronics = new ElectronicItem("Wireless Headphones", 250.00, "EL-201", 12);
$phone = new SmartPhone("Android Smartphone", 1800.00, "PH-001", 24, 256);

echo $expiredFood->getSummary() . "\n";
echo $freshFood->getSummary() . "\n";
echo $electronics->getSummary() . "\n";
echo $phone->getSummary() . "\n";

$today = "2026-12-27";
echo "Yoghurt expired? " . ($expiredFood->isExpired($today) ? "Yes" : "No") . "\n";
echo "Rice expired? " . ($freshFood->isExpired($today) ? "Yes" : "No") . "\n";

$phone->applyDiscount(10);
echo "Phone after 10% discount: " . $phone->getSummary() . "\n";

echo "SmartPhone is a Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";