<?php

namespace App\Veiculo;
use InvalidArgumentException;

class Bicicleta extends Veiculo {
    public function __construct(
        string $id,
        string $modelo,
        float $diaria,
        private string $tipo
    ) {
        parent::__construct($id, $modelo, $diaria);
        
        if ($tipo !== 'urbana' && $tipo !== 'elétrica') {
            throw new InvalidArgumentException("O tipo da bicicleta deve ser 'urbana' ou 'elétrica'.");
        }
    }

    public function getDescricao(): string {
        return parent::getDescricao() . " | Tipo: {$this->tipo}";
    }

    protected function calcularRegra(int $dias): float {
        $valorTotal = $this->getDiaria() * $dias;
        
        if ($dias >= 7) {
            $desconto = $valorTotal * 0.10;
            $valorTotal -= $desconto;
        }
        
        return $valorTotal;
    }
}