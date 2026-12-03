<?php
require_once 'src/Contratos/Preparavel.php';
require_once 'src/Produtos/Bebida.php';
require_once 'src/Produtos/Cafe.php';
require_once 'src/Produtos/Cha.php';
require_once 'src/Produtos/Sanduiche.php';
require_once 'src/Pedido.php';

use App\Produtos\Cafe;
use App\Produtos\Cha;
use App\Produtos\Sanduiche;
use App\Pedido;

$pedido = new Pedido();

$cafe = new Cafe('Café Expresso', 6.50, 50);
$cha = new Cha('Chá de Hortelã', 4.00, 200);
$sanduiche = new Sanduiche('Misto Quente', 12.00);

$pedido->adicionarProduto($cafe);
$pedido->adicionarProduto($cha);
$pedido->adicionarProduto($sanduiche);

$pedido->processarPedido();