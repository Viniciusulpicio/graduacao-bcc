<?php

namespace App;
use InvalidArgumentException;
use App\Material;
use Override;

class Livro extends Material{

    public function __construct(
        int $codigo, 
        string $titulo, 
        int $ano,
        private string $autora,
        private int $paginas,
        )
    {
        parent::__construct($codigo, $titulo, $ano);
        if($autora == "" || $paginas < 0){
            throw new InvalidArgumentException("Argumentos inválidos");
        }
    }

    #[Override]
    public function getPrazoDias(): int
    {
        return 7;
    }

    #[Override]
    protected function getValorMultaDiaria(): float
    {
        return 1;
    }
    
    public function getAutora(): string {
        return $this->autora;
    }

    public function getPagina(): int {
        return $this->paginas;
    }
}


?>