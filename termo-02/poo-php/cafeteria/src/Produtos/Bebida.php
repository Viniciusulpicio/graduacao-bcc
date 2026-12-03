<?php
namespace App\Produtos;

use App\Contratos\Preparavel;

abstract class Bebida implements Preparavel {
    public function __construct(
        protected string $nome,
        protected float $preco,
        protected int $volume
    ) {}

    public function getDescricao(): string {
        return "{$this->nome} ({$this->volume}ml)";
    }

    public function getPreco(): float {
        return $this->preco;
    }

    public function preparar(): string {
        return $this->aquecerAgua() . " e " . $this->preparoEspecifico();
    }

    protected function aquecerAgua(): string {
        return "Aquecendo a água";
    }

    abstract protected function preparoEspecifico(): string;
}