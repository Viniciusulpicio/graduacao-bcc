<?php

namespace App\Veiculo;
use InvalidArgumentException;

class Motocicleta extends Veiculo {
    public function __construct(
        string $id,
        string $modelo,
        float $diaria,
        private int $cilindrada
    ) {
        parent::__construct($id, $modelo, $diaria);
        
        if ($cilindrada <= 0) {
            throw new InvalidArgumentException("A cilindrada deve ser positiva.");
        }
    }

    public function getDescricao(): string {
        return parent::getDescricao() . " | Cilindrada: {$this->cilindrada}cc";
    }

    protected function calcularRegra(int $dias): float {
        $seguroPorDia = 15.00;
        return ($this->getDiaria() + $seguroPorDia) * $dias;
    }
}