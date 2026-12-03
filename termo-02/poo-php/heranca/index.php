<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Personagens\Guerreiro;
use App\Personagens\Mago;

$guerreiro = new Guerreiro("Thor", "Martelo");

echo $guerreiro->apresentar() . PHP_EOL;
echo $guerreiro->atacar() . PHP_EOL;

echo "Energia do thor: " . $guerreiro->getEnergia() . PHP_EOL;

echo PHP_EOL . PHP_EOL;


$mago = new Mago("LeBlanc", "Ilusao");

echo $mago->apresentar() . PHP_EOL;
echo $mago->atacar() . PHP_EOL;

echo "Energia do thor: " . $mago->getEnergia() . PHP_EOL;