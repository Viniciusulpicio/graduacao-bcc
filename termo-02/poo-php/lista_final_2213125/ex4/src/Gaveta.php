<?php

namespace App;

use App\Itens\Item;
use InvalidArgumentException;

class Gaveta
{
    public function __construct(
        private int $id,
        private int $capacidadeMax,
        private array $itens = [],
        private int $espacosOculpados = 0,
    ) {
        if ($id < 0 || $capacidadeMax < 0) {
            throw new InvalidArgumentException("Argumento inválido");
        }
    }

    public function getIdGaveta(): int
    {
        return $this->id;
    }

    public function getCapacidadeMax(): int
    {
        return $this->capacidadeMax;
    }

    public function getEspacosOculpados(): int
    {
        return $this->espacosOculpados;
    }

    public function getListaItens(): array
    {
        return $this->itens;
    }

    public function getItensGaveta(): string
    {
        $retorno = "";
        foreach ($this->itens as $item) {
            $retorno .= "    - " . $item->detalhes() . PHP_EOL;
        }
        return $retorno;
    }

    public function adicionarItem(Item $item): bool
    {
        if ($item->estaArmazenado()) {
            echo "Recusado: O item '{$item->getDescricaoItem()}' (código {$item->getIdItem()}) já está guardado em uma gaveta." . PHP_EOL;
            return false;
        }

        foreach ($this->itens as $guardado) {
            if ($guardado->getIdItem() === $item->getIdItem()) {
                echo "Recusado: Já existe um item com o código {$item->getIdItem()} nesta gaveta." . PHP_EOL;
                return false;
            }
        }

        if ($this->espacosOculpados + 1 > $this->capacidadeMax) {
            echo "Recusado: '{$item->getDescricaoItem()}' excede a capacidade disponível (" . ($this->capacidadeMax - $this->espacosOculpados) . ")." . PHP_EOL;
            return false;
        }

        $this->itens[] = $item;
        $this->espacosOculpados += 1;
        $item->armazenar();
        return true;
    }

    public function removerItem(Item $item): bool
    {
        foreach ($this->itens as $indice => $guardado) {
            if ($guardado->getIdItem() === $item->getIdItem()) {
                $this->espacosOculpados -= 1;
                $item->desarmasenar();
                unset($this->itens[$indice]);
                $this->itens = array_values($this->itens);
                return true;
            }
        }
        echo "Item '{$item->getDescricaoItem()}' não encontrado na gaveta {$this->id}." . PHP_EOL;
        return false;
    }

    public function localizarItem(Item $item): bool
    {
        foreach ($this->itens as $guardado) {
            if ($guardado->getIdItem() === $item->getIdItem()) {
                echo "Item '{$item->getDescricaoItem()}' (código {$item->getIdItem()}) localizado na gaveta {$this->id}";
                return true;
            }
        }
        return false;
    }
}
