<?php

namespace App;
use InvalidArgumentException;

abstract class Audiovisual{
    public function __construct(
        private string $titulo,
        private int $classificacaoIndicativa,
    )
    {
        if($titulo == "" || $classificacaoIndicativa < 0){
            throw new InvalidArgumentException("Argumentos inválidos");
        }
    }

    public function getTitulo(): string{
        return $this->titulo;
    }

    public function getClassificacao(): int{
        return $this->classificacaoIndicativa;
    }

    abstract public function tempoTotal(): float;
}

?>