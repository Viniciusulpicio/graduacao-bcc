<?php

namespace App\Itens;

use InvalidArgumentException;
use Override;

class Documento extends Item
{
    public function __construct(
        int $id,
        string $descricao,
        private string $assunto,
        private string $resposavel,
        bool $armazenado = false,
    ) {
        parent::__construct($id, $descricao, $armazenado);

        if (trim($assunto) == "" || trim($resposavel) == "") {
            throw new InvalidArgumentException("Argumento inválido");
        }
    }

    public function getAssuntoDocumento(): string
    {
        return $this->assunto;
    }

    public function getResponsavelDocumento(): string
    {
        return $this->resposavel;
    }

    #[Override]
    public function getTipo(): string
    {
        return "Documento";
    }

    #[Override]
    public function detalhes(): string
    {
        return "[Documento] Código: {$this->getIdItem()} | Descrição: {$this->getDescricaoItem()} | Assunto: {$this->assunto} | Responsável: {$this->resposavel}";
    }
}
