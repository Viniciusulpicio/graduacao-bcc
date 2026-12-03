<?php

namespace App;
use InvalidArgumentException;

class Pessoa{
    public function __construct(
        private int $matricula,
        private string $nome,
    )
    {
        if($matricula < 0 || $nome == ""){
            throw new InvalidArgumentException("Argumento Invalido");
        }
    }

    public function getNome(): string{
        return $this->nome;
    }

    public function getMatricula(): int{
        return $this->matricula;
    }
}




?>