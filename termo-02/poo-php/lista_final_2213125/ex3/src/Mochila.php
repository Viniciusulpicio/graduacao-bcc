<?php

namespace App;

use App\Itens\Itens;
use InvalidArgumentException;

class Mochila
{
    private float $pesoAtual = 0.0;
    private array $itens = [];

    public function __construct(
        private float $pesoMaximo,
    ) {
        if ($pesoMaximo <= 0) {
            throw new InvalidArgumentException("Argumento inválido");
        }
    }

    public function adicionarItem(Itens $item): bool
    {
        foreach ($this->itens as $guardado) {
            if ($guardado->getCodigo() === $item->getCodigo()) {
                echo "Recusado: O item '{$item->getNome()}' (código {$item->getCodigo()}) já está na mochila." . PHP_EOL;
                return false;
            }
        }

        if ($this->pesoAtual + $item->getPeso() > $this->pesoMaximo) {
            echo "Recusado: '{$item->getNome()}' (peso {$item->getPeso()}) excede a capacidade disponível ({$this->consultarEspaco()})." . PHP_EOL;
            return false;
        }

        $this->itens[] = $item;
        $this->pesoAtual += $item->getPeso();
        return true;
    }

    public function removerItem(Itens $item): bool
    {
        foreach ($this->itens as $indice => $guardado) {
            if ($guardado->getCodigo() === $item->getCodigo()) {
                $this->pesoAtual -= $guardado->getPeso();
                unset($this->itens[$indice]);
                $this->itens = array_values($this->itens);
                return true;
            }
        }
        echo "Item '{$item->getNome()}' não encontrado na mochila." . PHP_EOL;
        return false;
    }

    public function contemItem(Itens $item): bool
    {
        foreach ($this->itens as $guardado) {
            if ($guardado->getCodigo() === $item->getCodigo()) {
                return true;
            }
        }
        return false;
    }

    public function getMochila(): string
    {
        if (empty($this->itens)) {
            return "  (mochila vazia)" . PHP_EOL;
        }

        $retorno = "";
        foreach ($this->itens as $item) {
            $retorno .= "  - " . $item->descricao() . PHP_EOL;
        }
        return $retorno;
    }

    public function consultarEspaco(): float
    {
        return $this->pesoMaximo - $this->pesoAtual;
    }

    public function consultarPeso(): float
    {
        return $this->pesoAtual;
    }

    public function getPesoMaximo(): float
    {
        return $this->pesoMaximo;
    }
}
