<?php

namespace App;

use App\Itens\Consumivel;
use App\Itens\Itens;
use InvalidArgumentException;

class Aventureiro
{
    public function __construct(
        private string $nome,
        private float $vidaMaxima,
        private float $vidaAtual,
        private Mochila $mochila,
    ) {
        if (trim($nome) === "" || $vidaMaxima <= 0 || $vidaAtual < 0 || $vidaAtual > $vidaMaxima) {
            throw new InvalidArgumentException("Argumentos inválidos");
        }
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getVida(): float
    {
        return $this->vidaAtual;
    }

    public function getVidaMaxima(): float
    {
        return $this->vidaMaxima;
    }

    public function getMochila(): Mochila
    {
        return $this->mochila;
    }

    public function recolherItem(Itens $item): bool
    {
        return $this->mochila->adicionarItem($item);
    }

    public function descartarItem(Itens $item): bool
    {
        return $this->mochila->removerItem($item);
    }

    public function removerItem(Itens $item): bool
    {
        return $this->descartarItem($item);
    }

    public function usarItem(Consumivel $item): bool
    {
        if (!($item instanceof Itens) || !$this->mochila->contemItem($item)) {
            echo "Recusado: O item não está na mochila de {$this->nome}." . PHP_EOL;
            return false;
        }

        if ($item->usar($this)) {
            $this->mochila->removerItem($item);
            return true;
        }

        return false;
    }

    public function atacado(float $dano): bool
    {
        if ($dano <= 0) {
            throw new InvalidArgumentException("O dano deve ser positivo");
        }

        if ($this->vidaAtual - $dano <= 0) {
            $this->vidaAtual = 0;
            return true;
        }

        $this->vidaAtual -= $dano;
        return true;
    }

    public function curado(float $cura): bool
    {
        if ($cura <= 0) {
            throw new InvalidArgumentException("A cura deve ser positiva");
        }

        if ($this->vidaAtual >= $this->vidaMaxima) {
            echo "Recusado: A vida de {$this->nome} já está completa ({$this->vidaAtual}/{$this->vidaMaxima})." . PHP_EOL;
            return false;
        }

        if ($this->vidaAtual + $cura > $this->vidaMaxima) {
            $this->vidaAtual = $this->vidaMaxima;
        } else {
            $this->vidaAtual += $cura;
        }

        return true;
    }

    public function consultarPesoMochila(): float
    {
        return $this->mochila->consultarPeso();
    }

    public function consultarEspacoRestante(): float
    {
        return $this->mochila->consultarEspaco();
    }
}
