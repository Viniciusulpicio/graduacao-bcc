<?php

namespace App\Itens;

use InvalidArgumentException;
use Override;

class Reliquia extends Itens
{
    public function __construct(
        int $codigo,
        string $nome,
        float $peso,
        private string $descricaoEfeito,
    ) {
        parent::__construct($codigo, $nome, $peso);

        if (trim($descricaoEfeito) === "") {
            throw new InvalidArgumentException("Argumento inválido");
        }
    }

    public function getDescricaoEfeito(): string
    {
        return $this->descricaoEfeito;
    }

    #[Override]
    public function descricao(): string
    {
        return "[Relíquia] Código: {$this->getCodigo()} | Nome: {$this->getNome()} | Peso: {$this->getPeso()} | Efeito: {$this->descricaoEfeito}";
    }
}
