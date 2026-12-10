<?php

namespace Student\Chocolate;

use Tatjana\ChocolateLibrary\Snack;

class SnickersSnack extends Snack
{
    public function __construct()
    {
        parent::__construct("Snickers", "молочный", ["нуга", "арахис", "карамель"]);
    }
}
