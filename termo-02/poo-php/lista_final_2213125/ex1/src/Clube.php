<?php

namespace App;

class Clube{
    public function __construct(
        private array $materiais = [],
        private array $emprestimos = [],
    )
    {

    }

    public function adicionarMaterial(Material $material): bool
    {
        foreach ($this->materiais as $item) {
            if ($item->getCodigo() === $material->getCodigo()) {
                echo "Erro: Já existe um material com o código " . $material->getCodigo() . "." . PHP_EOL;
                return false;
            }
        }

        $this->materiais[] = $material;
        return true;
    }

    public function estaDisponivel(Material $material): bool
    {
        foreach ($this->emprestimos as $emprestimo) {
            if ($emprestimo->estaAtivo() && $emprestimo->getMaterial() === $material) {
                return false;
            }
        }

        return true;
    }

    public function listarDisponiveis(): array
    {
        $disponiveis = [];
        foreach ($this->materiais as $material) {
            if ($this->estaDisponivel($material)) {
                $disponiveis[] = $material;
            }
        }

        return $disponiveis;
    }

    public function listarPendentesPorPessoa(Pessoa $pessoa): array
    {
        $pendentes = [];
        foreach ($this->emprestimos as $emprestimo) {
            if ($emprestimo->estaAtivo() && $emprestimo->getPessoa() === $pessoa) {
                $pendentes[] = $emprestimo;
            }
        }

        return $pendentes;
    }

    public function emprestar(Pessoa $pessoa, Material $material, int $diaEmprestimo): ?Emprestimo {
        $existe = false;
        foreach ($this->materiais as $item) {
            if ($item === $material) {
                $existe = true;
                break;
            }
        }

        if (!$existe) {
            echo "Erro: Material não cadastrado no clube." . PHP_EOL;
            return null;
        }

        $ativosDaPessoa = 0;

        foreach ($this->emprestimos as $emprestimo) {
            if ($emprestimo->estaAtivo()) {
                if ($emprestimo->getMaterial() === $material) {
                    echo "Erro: Este material ('{$material->getNome()}') já está emprestado." . PHP_EOL;
                    return null;
                }

                if ($emprestimo->getPessoa() === $pessoa) {
                    $ativosDaPessoa++;
                }
            }
        }

        if ($ativosDaPessoa >= 2) {
            echo "Erro: {$pessoa->getNome()} já atingiu o limite de 2 empréstimos." . PHP_EOL;
            return null;
        }

        $novoEmprestimo = new Emprestimo($pessoa, $material, $diaEmprestimo);
        $this->emprestimos[] = $novoEmprestimo;

        echo "Empréstimo de '{$material->getNome()}' para {$pessoa->getNome()} realizado com sucesso!" . PHP_EOL;

        return $novoEmprestimo;
    }

    public function devolver(Emprestimo $emprestimo, int $diaDevolucao): float {
        $multa = $emprestimo->devolver($diaDevolucao);

        echo "Devolução de '{$emprestimo->getMaterial()->getNome()}' registrada. Multa: R$ " . number_format($multa, 2, ',', '.') . PHP_EOL;

        return $multa;
    }
}

?>
