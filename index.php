<?php

require_once 'vendor/autoload.php';

use Tatjana\ChocolateLibrary\ChocolateFactory;

$factory = new ChocolateFactory();
$factory->orderSnack('snickers');
echo "---\n";
$factory->orderSnack('bounty');

$premiumFactory = new \Student\Chocolate\PremiumChocolateFactory();
$premiumFactory->orderSnack('milky_way');