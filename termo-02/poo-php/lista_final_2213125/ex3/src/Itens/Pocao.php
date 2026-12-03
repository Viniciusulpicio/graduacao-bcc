<?php

namespace App\Itens;

use App\Aventureiro;
use InvalidArgumentException;
use Override;

class Pocao extends Itens implements Consumivel
{
    public function __construct(
        int $codigo,
        string $nome,
        float $peso,
        private float $valorCura,
    ) {
        parent::__construct($codigo, $nome, $peso);

        if ($valorCura <= 0) {
            throw new InvalidArgumentException("Argumento inválido");
        }
    }

    public function getValorCura(): float
    {
        return $this->valorCura;
    }

    #[Override]
    public function descricao(): string
    {
        return "[Poção] Código: {$this->getCodigo()} | Nome: {$this->getNome()} | Peso: {$this->getPeso()} | Recuperação: +{$this->valorCura} vida";
    }

    #[Override]
    public function usar(Aventureiro $aventureiro): bool
    {
        return $aventureiro->curado($this->valorCura);
    }
}
