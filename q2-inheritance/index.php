<?php
// Name: Reginald Fiifi Osei-Bonsu | Student ID: 22492383 | Question 2

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 18.50, "FD-002", "2026-01-15");
$kettle = new ElectronicItem("Electric Kettle", 150, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 2000, "PH-001", 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = date("Y-m-d");
foreach (["Rice" => $rice, "Milk" => $milk] as $label => $food) {
    echo "$label expired? " . ($food->isExpired($today) ? "Yes" : "No") . "\n";
}

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . "\n";
echo "New phone price: " . number_format($phone->getPrice(), 2) . "\n";
echo "Phone SKU: " . $phone->getSku() . "\n";

echo "SmartPhone instanceof Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
$class = get_class($phone);
while ($parent = get_parent_class($class)) {
    echo "Parent of $class is $parent\n";
    $class = $parent;
}
