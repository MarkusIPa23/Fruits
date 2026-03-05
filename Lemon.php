<?php
require_once "Citrus.php";

class Lemon extends Citrus
{
    public function ripen(): string
    {
        return "Sour";
    }
}