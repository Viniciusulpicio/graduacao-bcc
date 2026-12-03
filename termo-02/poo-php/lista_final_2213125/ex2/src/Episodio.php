<?php

namespace App;
use InvalidArgumentException;

class Episodio{
    public function __construct(
        private int $numero,
        private string $titulo,
        private float $duracaoMinuto
    )
    {
        if($numero <= 0 || $titulo == "" || $duracaoMinuto <= 0){
            throw new InvalidArgumentException("Argumento Inválido");
        }
    }

    public function getNumero(): int{
        return $this->numero;
    }

    public function getTitulo(): string{
        return $this->titulo;
    }

    public function getDuracaoMinuto(): float{
        return $this->duracaoMinuto;
    }
}


?>