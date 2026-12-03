<?php

namespace App\Personagens;

use Override;

class Guerreiro extends Personagem{
    private string $arma;
    
    public function __construct(string $nome, string $arma, int $energia = 100){
        parent::__construct($nome, $energia);
        $this->arma = $arma;
    }

    #[Override]
    public function apresentar(): string{
        return parent::apresentar() . "Sou um guerreiro e uso " . $this->arma . ".";
    }

    #[Override]
    public function custoAtaque(): int
    {
        return 20;
    }

    #[Override]
    protected function executarAtaque(): string
    {
        return $this->getNome() . " atacou com " . $this->arma . "!";
    }

}


?>