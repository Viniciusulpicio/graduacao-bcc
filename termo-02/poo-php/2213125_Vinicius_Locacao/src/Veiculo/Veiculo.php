<?php

namespace App\Veiculo;

use InvalidArgumentException;

abstract class Veiculo{
    public function __construct(
        private string $id,
        private string $modelo,
        private float $diaria,
    )
    {
        if($id == "" || $modelo == "" || $diaria <= 0){
            throw new InvalidArgumentException("Argumentos inválidos");
        }
    }

    public function getId(): string{
        return $this->id;
    }

    public function getModelo(): string{
        return $this->modelo;
    }

    public function getDiaria(): float{
        return $this->diaria;
    }

    public function getDescricao(): string{
        return "Id: " . $this->id . " | Modelo: " . $this->modelo . " | Valor reserva: " . $this->diaria;
    }

    final public function cotar(int $dias): float {
        if ($dias <= 0) {
            throw new InvalidArgumentException("A quantidade de dias deve ser um inteiro positivo.");
        }
        
        return $this->calcularRegra($dias);
    }

    abstract protected function calcularRegra(int $dias): float;

}
?>