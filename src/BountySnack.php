<?php

namespace Student\Chocolate;

use Tatjana\ChocolateLibrary\Snack;

class BountySnack extends Snack
{
    public function __construct()
    {
        parent::__construct("Bounty", "молочный", ["кокосовая стружка"]);
    }
}