<?php

namespace App\Veiculo;
use InvalidArgumentException;

class Carro extends Veiculo {
    public function __construct(
        string $id,
        string $modelo,
        float $diaria,
        private int $portas
    ) {
        parent::__construct($id, $modelo, $diaria);
        
        if ($portas <= 0) {
            throw new InvalidArgumentException("A quantidade de portas deve ser positiva.");
        }
    }

    public function getDescricao(): string {
        return parent::getDescricao() . " | Portas: {$this->portas}";
    }

    protected function calcularRegra(int $dias): float {
        $taxaLimpeza = 50.00;
        return ($this->getDiaria() * $dias) + $taxaLimpeza;
    }
}