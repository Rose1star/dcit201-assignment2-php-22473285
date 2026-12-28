<?php
//Q2. Adzika Rose Afi
declare(strict_types=1);
require_once __DIR__.'/Product.php';
require_once __DIR__. '/FoodItem.php';
require_once __DIR__.'/ElectronicItem.php';
require_once __DIR__. '/SmartPhone.php';

$product = new Product("Royal Aroma 25kg", 230.00, "EW-224");
echo $product->getSummary(). PHP_EOL;


$product->applyDiscount(10);
echo "After Discount: " . $product->getSummary() . PHP_EOL ;


$food1 = new FoodItem("Chicken Brooth", 25.00, "FD-050", "2030-12-28");
echo $food1 -> getSummary() .PHP_EOL;
var_dump($food1->isExpired("2026-12-28"));

$food2 = new FoodItem("Tomato Sauce", 245, "TS-007", "2025-12-05");
echo $food2 -> getSummary(). PHP_EOL;
var_dump($food2->isExpired("2026-12-28"));


$phone = new SmartPhone("Tecno Carmon 15", 23000, "Spark 10", 12, 85);
echo $phone ->getSummary(). PHP_EOL;

$electronic = new ElectronicItem("Fujitsu LifeBook", 35000, "EI-005", 8);
echo $electronic->getSummary().PHP_EOL;


if($phone instanceof Product){
    echo "SmartPhone is an instance of Product". PHP_EOL;
} else {
    echo "SmartPhone is not an instance of Product." . PHP_EOL;
}

echo "What is the direct parent of Smartphone?  ANS: " ;
echo get_parent_class($phone);

