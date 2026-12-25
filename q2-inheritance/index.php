<?php
// NAME: NAADAAR SAMUEL MAAMENIENO 
// ID: 22439321
// QUESTION 2

declare(strict_types = 1);

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "--- 1. CREATING PRODUCTS ---\n";
$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-15");
$milk = new FoodItem("Evaporated Milk", 18.50, "FD-002", "2026-01-10");
$iron = new ElectronicItem("Electrical Pressing Iron", 350.00, "EL-001", 12);
$phone = new SmartPhone("Samsung Galaxy A15", 2500.00, "EL-002", 24, 128);

echo "--- 2. PRODUCT SUMMARIES ---\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $iron->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "--- 3. CHECKING FOOD EXPIRY DATES ---\n";
$today = "2026-12-23";
echo "Is {$rice->getSku()} expired? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Is {$milk->getSku()} expired? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n\n";

echo "--- 4. APPLYING 10% DISCOUNT TO SMARTPHONE ---\n";
$phone->applyDiscount(10);
echo "After discount: " . $phone->getSummary() . "\n\n";

echo "--- 5. CHECKING INHERITANCE HIERARCHY ---\n";
echo "Is \$phone an instance of SmartPhone? " . ($phone instanceof SmartPhone ? "Yes" : "No") . "\n";
echo "Is \$phone an instance of ElectronicItem? " . ($phone instanceof ElectronicItem ? "Yes" : "No") . "\n";
echo "Is \$phone an instance of Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";

$parent = get_parent_class($phone);
$grandParent = get_parent_class($parent);
echo "Direct parent of SmartPhone: " . $parent . "\n";
echo "Parent of " . $parent . ": " . $grandParent . "\n";


?>