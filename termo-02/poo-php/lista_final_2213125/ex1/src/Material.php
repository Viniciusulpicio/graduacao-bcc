<?php

namespace App;
use InvalidArgumentException;

abstract class Material{
    public function __construct(
        private int $codigo,
        private string $titulo,
        private int $ano,
    )
    {
        if($codigo < 0 || $titulo == "" || $ano < 0){
            throw new InvalidArgumentException("Argumentos inválidos");
        }
    }

    public function getCodigo(): int{
        return $this->codigo;
    }

    public function getNome(): string{
        return $this->titulo;
    }

    public function getAno(): int{
        return $this->ano;
    }

    abstract public function getPrazoDias(): int;

    abstract protected function getValorMultaDiaria(): float;

    final public function calcularCobranca(int $diasAtraso): float {
    if ($diasAtraso <= 0) {
        return 0.0;
    }

    return $diasAtraso * $this->getValorMultaDiaria(); }
}


?>