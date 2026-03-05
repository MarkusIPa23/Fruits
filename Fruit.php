<?php
require_once "Seed.php";

abstract class Fruit
{
    private array $seeds;

    public function __construct(
        public string $color,
        protected float $weight,
        public int $seedCount
    ) {
        $this->seeds = [];

        for ($i = 0; $i < $seedCount; $i++) {
            $this->seeds[] = new Seed(3.3, 9.3, "brown");
        }
    }

    abstract public function ripen(): string;

    public static function becomeHealthy(): string
    {
        return "Eat fruit every day!";
    }
}