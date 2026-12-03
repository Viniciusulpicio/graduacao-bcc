<?php

namespace App\Itens;

use InvalidArgumentException;
use Override;

class Eletronico extends Item
{
    public function __construct(
        int $id,
        string $descricao,
        private int $numeroSerie,
        private float $valorPatrimonial,
        bool $armazenado = false,
    ) {
        parent::__construct($id, $descricao, $armazenado);

        if ($numeroSerie < 0 || $valorPatrimonial < 0) {
            throw new InvalidArgumentException("Argumento inválido");
        }
    }

    public function getNumeroSerie(): int
    {
        return $this->numeroSerie;
    }

    public function getValorPatrimonial(): float
    {
        return $this->valorPatrimonial;
    }

    #[Override]
    public function getTipo(): string
    {
        return "Equipamento Eletrônico";
    }

    #[Override]
    public function getValor(): float
    {
        return $this->valorPatrimonial;
    }

    #[Override]
    public function detalhes(): string
    {
        $valor = number_format($this->valorPatrimonial, 2, ',', '.');
        return "[Eletrônico] Código: {$this->getIdItem()} | Descrição: {$this->getDescricaoItem()} | Nº Série: {$this->numeroSerie} | Valor Patrimonial: R$ {$valor}";
    }
}
