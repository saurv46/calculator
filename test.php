<?php

require 'vendor/autoload.php';

use Saurav46\Calculator\Calculator;

$calculator = new Calculator();

echo $calculator->subtract(10, 20);