<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Veiculo\Carro;
use App\Veiculo\Motocicleta;
use App\Veiculo\Bicicleta;

$carro = new Carro("C01", "Civic", 100.00, 4);
$moto = new Motocicleta("M01", "Honda CG 160", 60.00, 160);
$bike = new Bicicleta("B01", "Caloi City", 40.00, "urbana");

$frota = [$carro, $moto, $bike];

foreach ($frota as $veiculo) {
    echo $veiculo->getDescricao() . "\n";
    $valorCotacao = $veiculo->cotar(3);
    echo "Cotação para 3 dias: R$ " . number_format($valorCotacao, 2, ',', '.') . "\n\n";
}

$valor6Dias = $bike->cotar(6);
$valor7Dias = $bike->cotar(7);

echo "Bicicleta 6 dias (sem desconto): R$ " . number_format($valor6Dias, 2, ',', '.') . "\n";
echo "Bicicleta 7 dias (com 10% desc): R$ " . number_format($valor7Dias, 2, ',', '.') . "\n\n";

echo "Diária da Bicicleta após cotações: R$ " . number_format($bike->getDiaria(), 2, ',', '.') . "\n\n";

$carro->cotar(0); 

$motoInvalida = new Motocicleta("M02", "Yamaha", -10.00, 250);

