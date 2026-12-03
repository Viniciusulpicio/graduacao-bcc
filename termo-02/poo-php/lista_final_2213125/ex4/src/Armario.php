<?php

namespace App;

use App\Itens\Item;
use InvalidArgumentException;

class Armario
{
    public function __construct(
        private int $id,
        private array $gavetas = [],
    ) {
        if ($id < 0) {
            throw new InvalidArgumentException("Argumento inválido");
        }
    }

    public function getIdArmario(): int
    {
        return $this->id;
    }

    public function getListaGavetas(): array
    {
        return $this->gavetas;
    }

    public function adicionarGaveta(Gaveta $gaveta): bool
    {
        foreach ($this->gavetas as $existente) {
            if ($existente->getIdGaveta() === $gaveta->getIdGaveta()) {
                echo "Recusado: A gaveta {$gaveta->getIdGaveta()} já existe no armário {$this->id}." . PHP_EOL;
                return false;
            }
        }

        $this->gavetas[] = $gaveta;
        return true;
    }

    public function buscarGaveta(int $idGaveta): ?Gaveta
    {
        foreach ($this->gavetas as $gaveta) {
            if ($gaveta->getIdGaveta() === $idGaveta) {
                return $gaveta;
            }
        }
        return null;
    }

    public function getGavetas(): string
    {
        if (empty($this->gavetas)) {
            return "  (armário sem gavetas)" . PHP_EOL;
        }

        $retorno = "";
        foreach ($this->gavetas as $gaveta) {
            $retorno .= "  Gaveta {$gaveta->getIdGaveta()} ({$gaveta->getEspacosOculpados()}/{$gaveta->getCapacidadeMax()}):" . PHP_EOL;
            $itens = $gaveta->getItensGaveta();
            $retorno .= $itens !== "" ? $itens : "    (gaveta vazia)" . PHP_EOL;
        }
        return $retorno;
    }

    public function localizarItemArmario(Item $item): bool
    {
        foreach ($this->gavetas as $gaveta) {
            if ($gaveta->localizarItem($item)) {
                echo " no armário {$this->id}." . PHP_EOL;
                return true;
            }
        }
        return false;
    }

    public function transferirGaveta(Item $item, Gaveta $origem, Gaveta $destino): bool
    {
        if (
            $this->buscarGaveta($origem->getIdGaveta()) === null ||
            $this->buscarGaveta($destino->getIdGaveta()) === null
        ) {
            echo "Recusado: Gaveta de origem ou destino não pertence ao armário {$this->id}." . PHP_EOL;
            return false;
        }

        if ($destino->getEspacosOculpados() + 1 > $destino->getCapacidadeMax()) {
            echo "Recusado: Gaveta {$destino->getIdGaveta()} sem espaço para transferir '{$item->getDescricaoItem()}'." . PHP_EOL;
            return false;
        }

        if (!$origem->removerItem($item)) {
            return false;
        }

        $destino->adicionarItem($item);
        return true;
    }
}
