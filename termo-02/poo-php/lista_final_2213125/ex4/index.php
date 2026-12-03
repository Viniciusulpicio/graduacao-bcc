<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

// Importe aqui os tipos da sua solução com use.
use App\Armario;
use App\Escritorio;
use App\Gaveta;
use App\Itens\Documento;
use App\Itens\Eletronico;
use App\Itens\Papelaria;

// Escreva aqui a demonstração solicitada no enunciado.
echo 'Exercício 4: autoload carregado. Projeto pronto para começar!' . PHP_EOL;

$escritorio = new Escritorio('Escritório Central');

$armario1 = new Armario(1);
$armario1->adicionarGaveta(new Gaveta(1, 2));
$armario1->adicionarGaveta(new Gaveta(2, 2));

$armario2 = new Armario(2);
$armario2->adicionarGaveta(new Gaveta(1, 1));
$armario2->adicionarGaveta(new Gaveta(2, 2));
$armario2->adicionarGaveta(new Gaveta(3, 2));

$armario3Vazio = new Armario(3);

$escritorio->adicionarArmario($armario1);
$escritorio->adicionarArmario($armario2);
$escritorio->adicionarArmario($armario3Vazio);

$contrato = new Documento(101, 'Contrato de Prestação de Serviços', 'Jurídico', 'Ana Souza');
$relatorio = new Documento(102, 'Balancete Anual 2026', 'Financeiro', 'Carlos Mendes');
$notebook = new Eletronico(201, 'Notebook Corporativo 14"', 987654, 4500.00);
$roteador = new Eletronico(202, 'Roteador Wi-Fi 6', 123456, 650.50);
$grampeador = new Papelaria(301, 'Grampeador Metálico', 'Cis', 28.90);
$resmaPapel = new Papelaria(302, 'Resma de Papel A4 500fls', 'Chamex', 32.00);

echo "--- Guardando itens nas gavetas ---" . PHP_EOL;
$escritorio->guardarItem(1, 1, $contrato);
$escritorio->guardarItem(1, 1, $notebook);
$escritorio->guardarItem(1, 2, $grampeador);
$escritorio->guardarItem(2, 1, $roteador);
$escritorio->guardarItem(2, 2, $relatorio);
$escritorio->guardarItem(2, 2, $resmaPapel);

$escritorio->guardarItem(1, 2, $contrato);
echo PHP_EOL;

$escritorio->localizarPorCodigo(201);
echo PHP_EOL;

$escritorio->transferirItem($notebook, 1, 1, 2, 1);
$escritorio->localizarPorCodigo(201);
echo PHP_EOL;

$escritorio->transferirItem($notebook, 1, 1, 1, 2);
$escritorio->localizarPorCodigo(201);
echo PHP_EOL;

$escritorio->retirarItem(2, 2, $resmaPapel);
$escritorio->localizarPorCodigo(302);
echo PHP_EOL;

echo $escritorio->emitirAuditoria();
