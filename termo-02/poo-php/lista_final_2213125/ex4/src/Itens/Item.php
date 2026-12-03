<?php

namespace App\Itens;

use InvalidArgumentException;

abstract class Item
{
    public function __construct(
        private int $id,
        private string $descricao,
        private bool $armazenado = false,
    ) {
        if ($id < 0 || trim($descricao) == "") {
            throw new InvalidArgumentException("Argumento inválido");
        }
    }

    public function getIdItem(): int
    {
        return $this->id;
    }

    public function getDescricaoItem(): string
    {
        return $this->descricao;
    }

    public function armazenar(): void
    {
        $this->armazenado = true;
    }

    public function desarmasenar(): void
    {
        $this->armazenado = false;
    }

    public function estaArmazenado(): bool
    {
        return $this->armazenado;
    }

    public function getValor(): float
    {
        return 0.0;
    }

    abstract public function getTipo(): string;

    abstract public function detalhes(): string;
}
