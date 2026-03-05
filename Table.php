<?php
require_once "Fruit.php";

class Table
{
    public function __construct(
        public float $height,
        public float $area,
        public array $fruits
    ) {}
}