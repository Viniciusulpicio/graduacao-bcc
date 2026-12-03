<?php
namespace App\Produtos;

use App\Contratos\Preparavel;

class Sanduiche implements Preparavel {
    public function __construct(
        private string $nome,
        private float $preco
    ) {}

    public function getDescricao(): string {
        return "Sanduíche: {$this->nome}";
    }

    public function getPreco(): float {
        return $this->preco;
    }

    public function preparar(): string {
        return "Montando o pão com os ingredientes e esquentando na chapa.";
    }
}