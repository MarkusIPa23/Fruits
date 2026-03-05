<?php
require_once "Fruit.php";

class Apple extends Fruit
{
    public function ripen(): string
    {
        return "I'm ready to kill Snow White";
    }
}