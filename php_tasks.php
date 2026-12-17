<?php
// Часть 1. Типы данных и операции

// Задание 1
$a = 25;
$b = "25";
$c = 25.5;
$d = true;
$e = null;
$f = [1, 2];

echo gettype($a) . "\n";
var_dump($a);
echo gettype($b) . "\n";
var_dump($b);
echo gettype($c) . "\n";
var_dump($c);
echo gettype($d) . "\n";
var_dump($d);
echo gettype($e) . "\n";
var_dump($e);
echo gettype($f) . "\n";
var_dump($f);

// Задание 2
$quantity = "4";
$price = "125.5";

if (is_numeric($quantity) && is_numeric($price)) {
    $quantity = (int)$quantity;
    $price = (float)$price;
    $cost = $quantity * $price;
    echo "Стоимость: $cost\n";
} else {
    echo "Ошибка: данные должны быть числовыми\n";
}

$price = "дорого";

if (is_numeric($quantity) && is_numeric($price)) {
    $quantity = (int)$quantity;
    $price = (float)$price;
    $cost = $quantity * $price;
    echo "Стоимость: $cost\n";
} else {
    echo "Ошибка: данные должны быть числовыми\n";
}

// Задание 3
var_dump((int)"кот");
var_dump((int)"12abc");
var_dump((int)10.9);
var_dump((bool)"false");
var_dump("10" + 5);
var_dump(10 == "10");
var_dump(10 === "10");

// Задание 4
$values = ["100", "ошибка", 250, "75.5", null, -10];
$sum = 0;

foreach ($values as $value) {
    if (is_numeric($value)) {
        $sum += (float)$value;
    }
}

echo "Сумма: $sum\n";

// Задание 5
$values = ["100", "ошибка", 250, "75.5", null, -10];
$sum = 0;

foreach ($values as $value) {
    if (is_numeric($value) && (float)$value > 0) {
        $sum += (float)$value;
    }
}

echo "Сумма: $sum\n";

// Часть 2. Массивы

// Задание 1
$languages = ["PHP", "JavaScript", "Python", "Java"];
echo count($languages) . "\n";
unset($languages[1]);
echo count($languages) . "\n";

foreach ($languages as $key => $value) {
    echo "$key => $value\n";
}

// Задание 2
$prices = [450, 100, 700, 250, 50];

$asc = $prices;
sort($asc);

$desc = $prices;
rsort($desc);

print_r($asc);
print_r($desc);
print_r($prices);

// Задание 3
$products = ["Хлеб" => 50, "Сок" => 120, "Молоко" => 90];
arsort($products);

foreach ($products as $name => $price) {
    echo "$name – $price\n";
}

// Задание 4
$scores = ["Tom" => 4, "Alice" => 5, "Bob" => 3];

$byName = $scores;
ksort($byName);

$byScore = $scores;
arsort($byScore);

print_r($byName);
print_r($byScore);

// Задание 5
$names = ["Анна", "Борис", "Вера", "Глеб", "Дина"];
print_r($names);

$shuffled = $names;
shuffle($shuffled);
print_r($shuffled);

echo "Количество участников: " . count($shuffled) . "\n";

// Задание 6
$prices = ["Хлеб" => "50", "Сок" => "ошибка", "Молоко" => "90.5", "Чай" => 120];
$validPrices = [];

foreach ($prices as $name => $price) {
    if (is_numeric($price) && (float)$price > 0) {
        $validPrices[$name] = (float)$price;
    }
}

asort($validPrices);
echo "Подходящих товаров: " . count($validPrices) . "\n";

foreach ($validPrices as $name => $price) {
    echo "$name – $price\n";
}
