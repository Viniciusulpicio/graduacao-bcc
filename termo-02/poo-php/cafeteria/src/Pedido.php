<?php
namespace App;

use App\Contratos\Preparavel;

class Pedido {
    private array $produtos = [];

    public function adicionarProduto(Preparavel $produto): void {
        $this->produtos[] = $produto;
    }

    public function calcularTotal(): float {
        $total = 0;
        foreach ($this->produtos as $produto) {
            $total += $produto->getPreco();
        }
        return $total;
    }

    public function processarPedido(): void {
        foreach ($this->produtos as $produto) {
            echo "- " . $produto->getDescricao() . " | R$ " . number_format($produto->getPreco(), 2, ',', '.') . "\n";
            echo "  [Ação]: " . $produto->preparar() . "\n\n";
        }
        echo "Total do Pedido: R$ " . number_format($this->calcularTotal(), 2, ',', '.') . "\n";
    }
}