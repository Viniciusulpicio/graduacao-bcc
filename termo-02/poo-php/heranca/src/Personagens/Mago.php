<?php

namespace App\Personagens;

use Override;

class Mago extends Personagem{
    private string $magia;
    
    public function __construct(string $nome, string $magia, int $energia = 100){
        parent::__construct($nome, $energia);
        $this->magia = $magia;
    }

    #[Override]
    public function apresentar(): string{
        return parent::apresentar() . "Sou um mago e uso " . $this->magia . ".";
    }

    #[Override]
    public function custoAtaque(): int
    {
        return 30;
    }

    #[Override]
    protected function executarAtaque(): string
    {
        return $this->getNome() . " lancou feitico 
         com " . $this->magia . "!";
    }

}


?>