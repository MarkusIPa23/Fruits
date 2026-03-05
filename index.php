<?php
require_once "Table.php";
require_once "Apple.php";
require_once "Tangerine.php";
require_once "Lemon.php";

$apple = new Apple("Red", 5.5, 10);
$tangerine = new Tangerine("Orange", 9.9, 6);
$lemon = new Lemon("Yellow", 5.5, 3);

$table = new Table(5.5, 5.5, [$apple, $tangerine, $lemon]);

foreach ($table->fruits as $fruit) {
    echo $fruit->ripen();
}

echo Fruit::becomeHealthy();