<?php

namespace App;
use InvalidArgumentException;
use App\Pessoa;


class Emprestimo{
        private int $diaLimite;
        private ?int $diaDevolucao = null;

    public function __construct(
        private Pessoa $pessoa,
        private Material $material,
        private int $diaEmprestimo,

    )
    {
        if($diaEmprestimo < 0){
            throw new InvalidArgumentException("Argumento inválido");
        }

        $this->diaLimite = $diaEmprestimo + $material->getPrazoDias();
    }

    public function estaAtivo(): bool
    {
        return $this->diaDevolucao === null;
    }

    public function devolver(int $diaDevolucao): float
    {
        if (!$this->estaAtivo()) {
            throw new InvalidArgumentException('Este empréstimo já foi devolvido.');
        }

        if ($diaDevolucao < $this->diaEmprestimo) {
            throw new InvalidArgumentException('O dia de devolução não pode ser anterior ao empréstimo.');
        }

        $this->diaDevolucao = $diaDevolucao;
        $diasAtraso = $diaDevolucao - $this->diaLimite;

        return $this->material->calcularCobranca($diasAtraso);
    }

    public function getPessoa(): Pessoa
    {
        return $this->pessoa;
    }

    public function getMaterial(): Material
    {
        return $this->material;
    }

    public function getDiaEmprestimo(): int
    {
        return $this->diaEmprestimo;
    }

    public function getDiaLimite(): int
    {
        return $this->diaLimite;
    }

    public function getDiaDevolucao(): ?int
    {
        return $this->diaDevolucao;
    }
}

?>