<?php

namespace App\Itens;

use App\Aventureiro;

interface Consumivel
{
    public function usar(Aventureiro $aventureiro): bool;
}
