<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

// Importe aqui os tipos da sua solução com use.
use App\Clube;
use App\Livro;
use App\Pessoa;
use App\Tabuleiro;

// Escreva aqui a demonstração solicitada no enunciado.
echo 'Exercício 1: autoload carregado. Projeto pronto para começar!' . PHP_EOL;

$clube = new Clube();
$ana = new Pessoa(202601, 'Ana Silva');
$bruno = new Pessoa(202602, 'Bruno Costa');

$livro1 = new Livro(1, 'Clean Code', 2008, 'Robert C. Martin', 464);
$jogo1 = new Tabuleiro(2, 'Catan', 1995, 3, 4);
$livro2 = new Livro(3, 'Domain-Driven Design', 2003, 'Eric Evans', 560);

$clube->adicionarMaterial($livro1);
$clube->adicionarMaterial($jogo1);
$clube->adicionarMaterial($livro2);

echo "=== 1. Empréstimos das duas modalidades (dia 10) ===" . PHP_EOL;
$empLivro = $clube->emprestar($ana, $livro1, 10);
$empJogo = $clube->emprestar($ana, $jogo1, 10);

echo PHP_EOL . "=== 2. Consulta de disponíveis e pendentes de Ana ===" . PHP_EOL;
echo "Disponíveis no acervo:" . PHP_EOL;
foreach ($clube->listarDisponiveis() as $item) {
    echo " - [{$item->getCodigo()}] {$item->getNome()} ({$item->getAno()})" . PHP_EOL;
}

echo "Pendentes de devolução por {$ana->getNome()}:" . PHP_EOL;
foreach ($clube->listarPendentesPorPessoa($ana) as $emp) {
    echo " - {$emp->getMaterial()->getNome()} (limite: dia {$emp->getDiaLimite()})" . PHP_EOL;
}

echo PHP_EOL . "=== 3. Tentativas recusadas ===" . PHP_EOL;
$clube->emprestar($bruno, $livro1, 11);
$clube->emprestar($ana, $livro2, 11);

echo PHP_EOL . "=== 4. Devoluções (dia 15) ===" . PHP_EOL;
$clube->devolver($empLivro, 15);
$clube->devolver($empJogo, 15);

echo PHP_EOL . "=== 5. Estado final do acervo ===" . PHP_EOL;
echo "Disponíveis no acervo: " . count($clube->listarDisponiveis()) . " itens" . PHP_EOL;
echo "Pendentes de {$ana->getNome()}: " . count($clube->listarPendentesPorPessoa($ana)) . " itens" . PHP_EOL;
