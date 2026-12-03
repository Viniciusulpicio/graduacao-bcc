<?php

namespace App\Itens;

use InvalidArgumentException;
use Override;

class Arma extends Itens
{
    public function __construct(
        int $codigo,
        string $nome,
        float $peso,
        private float $valorAtaque,
    ) {
        parent::__construct($codigo, $nome, $peso);

        if ($valorAtaque <= 0) {
            throw new InvalidArgumentException("Argumento inválido");
        }
    }

    public function getValorAtaque(): float
    {
        return $this->valorAtaque;
    }

    #[Override]
    public function descricao(): string
    {
        return "[Arma] Código: {$this->getCodigo()} | Nome: {$this->getNome()} | Peso: {$this->getPeso()} | Ataque: {$this->valorAtaque}";
    }
}
