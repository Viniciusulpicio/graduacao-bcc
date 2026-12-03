<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

// Importe aqui os tipos da sua solução com use.
use App\Aventureiro;
use App\Mochila;
use App\Itens\Arma;
use App\Itens\Pocao;
use App\Itens\Reliquia;

// Escreva aqui a demonstração solicitada no enunciado.
echo 'Exercício 3: autoload carregado. Projeto pronto para começar!' . PHP_EOL;

$mochila = new Mochila(10.0);
$aventureiro = new Aventureiro('Arthur', 100, 60, $mochila);

$espada = new Arma(1, 'Espada de Aço', 4.5, 35);
$pocaoPequena = new Pocao(2, 'Poção de Vida Menor', 1.5, 25);
$pocaoGrande = new Pocao(3, 'Poção de Vida Maior', 2.0, 50);
$reliquia = new Reliquia(4, 'Amuleto Solar', 1.0, 'Brilha intensamente na presença de inimigos ocultos.');
$machadoPesado = new Arma(5, 'Machado Gigante', 5.0, 60);

echo "Aventureiro: {$aventureiro->getNome()} | Vida: {$aventureiro->getVida()}/{$aventureiro->getVidaMaxima()}" . PHP_EOL;
echo "Peso na mochila: {$aventureiro->consultarPesoMochila()} / {$mochila->getPesoMaximo()} (Espaço restante: {$aventureiro->consultarEspacoRestante()})" . PHP_EOL . PHP_EOL;

$aventureiro->recolherItem($espada);
$aventureiro->recolherItem($pocaoPequena);
$aventureiro->recolherItem($pocaoGrande);
$aventureiro->recolherItem($reliquia);

echo "Itens na mochila:" . PHP_EOL . $mochila->getMochila();
echo "Peso total: {$aventureiro->consultarPesoMochila()} | Espaço restante: {$aventureiro->consultarEspacoRestante()}" . PHP_EOL . PHP_EOL;

$aventureiro->recolherItem($espada);
$aventureiro->recolherItem($machadoPesado);
echo PHP_EOL;

echo "Usando '{$pocaoPequena->getNome()}' (Vida antes: {$aventureiro->getVida()})..." . PHP_EOL;
$aventureiro->usarItem($pocaoPequena);
echo "Vida após 1ª poção: {$aventureiro->getVida()}/{$aventureiro->getVidaMaxima()} | Peso na mochila: {$aventureiro->consultarPesoMochila()}" . PHP_EOL . PHP_EOL;

echo "Usando '{$pocaoGrande->getNome()}' (cura 50, mas vida atual é {$aventureiro->getVida()}/{$aventureiro->getVidaMaxima()})..." . PHP_EOL;
$aventureiro->usarItem($pocaoGrande);
echo "Vida após 2ª poção (limitada ao máximo): {$aventureiro->getVida()}/{$aventureiro->getVidaMaxima()} | Peso na mochila: {$aventureiro->consultarPesoMochila()}" . PHP_EOL . PHP_EOL;

$pocaoExtra = new Pocao(6, 'Elixir de Cura', 1.0, 30);
$aventureiro->recolherItem($pocaoExtra);
$aventureiro->usarItem($pocaoExtra);
echo "Peso na mochila (Elixir permanece guardado): {$aventureiro->consultarPesoMochila()}" . PHP_EOL . PHP_EOL;

echo "Descartando '{$espada->getNome()}'..." . PHP_EOL;
$aventureiro->descartarItem($espada);
echo "Itens restantes na mochila:" . PHP_EOL . $mochila->getMochila();
echo "Peso total: {$aventureiro->consultarPesoMochila()} | Espaço restante: {$aventureiro->consultarEspacoRestante()}" . PHP_EOL;
