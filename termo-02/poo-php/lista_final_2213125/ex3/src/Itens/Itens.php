<?php

namespace App\Itens;

use InvalidArgumentException;

abstract class Itens
{
    public function __construct(
        private int $codigo,
        private string $nome,
        private float $peso,
    ) {
        if ($codigo < 0 || trim($nome) === "" || $peso <= 0) {
            throw new InvalidArgumentException("Argumentos inválidos");
        }
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getCodigo(): int
    {
        return $this->codigo;
    }

    public function getPeso(): float
    {
        return $this->peso;
    }

    abstract public function descricao(): string;
}
