<?php

namespace App;
use InvalidArgumentException;

use Override;

class Filme extends Audiovisual{
    public function __construct(
        string $titulo, 
        int $classificacaoIndicativa,
        private float $duracaoMinutos,
        )
    {
        parent::__construct($titulo, $classificacaoIndicativa);
        if($duracaoMinutos < 0){
            throw new InvalidArgumentException("Argumento inválido");
        }
    }

    #[Override]
    public function tempoTotal(): float{
        return $this->duracaoMinutos;
    }
}

?>