<?php

namespace App;
use InvalidArgumentException;
use App\Material;
use Override;

class Tabuleiro extends Material{

    public function __construct(
        int $codigo, 
        string $titulo, 
        int $ano,
        private int $minParticipantes,
        private int $maxParticipantes,

        )
    {
        parent::__construct($codigo, $titulo, $ano);
        if($minParticipantes <= 0 || $maxParticipantes <= 0 || $maxParticipantes < $minParticipantes){
            throw new InvalidArgumentException("Argumentos inválidos");
        }
    }

    #[Override]
    public function getPrazoDias(): int
    {
        return 3;
    }

    #[Override]
    protected function getValorMultaDiaria(): float
    {
        return 3;
    }
    
    public function getMinParticipantes(): int {
        return $this->minParticipantes;
    }

    public function getMaxParticipantes(): int {
        return $this->maxParticipantes;
    }
}


?>