<?php

namespace Student\Chocolate;

use Tatjana\ChocolateLibrary\Snack;

class MilkyWaySnack extends Snack
{
    public function __construct()
    {
        parent::__construct("Milky Way", "молочный", ["нуга"]);
    }
}