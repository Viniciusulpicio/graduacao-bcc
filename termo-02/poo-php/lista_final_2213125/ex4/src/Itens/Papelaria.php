<?php

namespace App\Itens;

use InvalidArgumentException;
use Override;

class Papelaria extends Item
{
    public function __construct(
        int $id,
        string $descricao,
        private string $marca,
        private float $valorUnitario,
        bool $armazenado = false,
    ) {
        parent::__construct($id, $descricao, $armazenado);

        if (trim($marca) == "" || $valorUnitario < 0) {
            throw new InvalidArgumentException("Argumento inválido");
        }
    }

    public function getMarca(): string
    {
        return $this->marca;
    }

    public function getValorUnitario(): float
    {
        return $this->valorUnitario;
    }

    #[Override]
    public function getTipo(): string
    {
        return "Material de Papelaria";
    }

    #[Override]
    public function getValor(): float
    {
        return $this->valorUnitario;
    }

    #[Override]
    public function detalhes(): string
    {
        $valor = number_format($this->valorUnitario, 2, ',', '.');
        return "[Papelaria] Código: {$this->getIdItem()} | Descrição: {$this->getDescricaoItem()} | Marca: {$this->marca} | Valor Unitário: R$ {$valor}";
    }
}
