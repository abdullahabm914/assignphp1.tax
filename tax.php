<?php
// Variables
$phoneModel = "iPhone 15";
$basePrice = 200000;
$isImported = true;

// Check if imported
if ($isImported) {
    $tax = $basePrice * 0.20; // 20% PTA Tax
} else {
    $tax = 0;
}

// Final Price
$finalPrice = $basePrice + $tax;

// Output with HTML styling
echo "<h1>The final price for the $phoneModel is Rs. $finalPrice</h1>";
?>