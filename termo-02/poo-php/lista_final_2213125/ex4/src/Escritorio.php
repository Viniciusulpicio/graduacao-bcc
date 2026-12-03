<?php

namespace App;

use App\Itens\Item;
use InvalidArgumentException;

class Escritorio
{
    public function __construct(
        private string $nome = "Escritório Central",
        private array $armarios = [],
    ) {
        if (trim($nome) === "") {
            throw new InvalidArgumentException("Argumento inválido");
        }
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function adicionarArmario(Armario $armario): bool
    {
        foreach ($this->armarios as $existente) {
            if ($existente->getIdArmario() === $armario->getIdArmario()) {
                echo "Recusado: O armário {$armario->getIdArmario()} já existe no escritório." . PHP_EOL;
                return false;
            }
        }
        $this->armarios[] = $armario;
        return true;
    }

    public function buscarArmario(int $idArmario): ?Armario
    {
        foreach ($this->armarios as $armario) {
            if ($armario->getIdArmario() === $idArmario) {
                return $armario;
            }
        }
        return null;
    }

    public function guardarItem(int $idArmario, int $idGaveta, Item $item): bool
    {
        if ($item->estaArmazenado()) {
            echo "Recusado: O item '{$item->getDescricaoItem()}' (código {$item->getIdItem()}) já está guardado em outro local." . PHP_EOL;
            return false;
        }

        if ($this->codigoJaExiste($item->getIdItem())) {
            echo "Recusado: Já existe um item com o código {$item->getIdItem()} guardado no escritório." . PHP_EOL;
            return false;
        }

        $armario = $this->buscarArmario($idArmario);
        $gaveta = $armario?->buscarGaveta($idGaveta);
        if ($gaveta === null) {
            echo "Recusado: Destino ({$this->nome} > Armário {$idArmario} > Gaveta {$idGaveta}) não encontrado." . PHP_EOL;
            return false;
        }

        return $gaveta->adicionarItem($item);
    }

    public function retirarItem(int $idArmario, int $idGaveta, Item $item): bool
    {
        $gaveta = $this->buscarArmario($idArmario)?->buscarGaveta($idGaveta);
        if ($gaveta === null) {
            echo "Recusado: Local ({$this->nome} > Armário {$idArmario} > Gaveta {$idGaveta}) não encontrado." . PHP_EOL;
            return false;
        }
        return $gaveta->removerItem($item);
    }

    public function localizarPorCodigo(int $codigo): ?string
    {
        foreach ($this->armarios as $armario) {
            foreach ($armario->getListaGavetas() as $gaveta) {
                foreach ($gaveta->getListaItens() as $item) {
                    if ($item->getIdItem() === $codigo) {
                        $caminho = "{$this->nome} > Armário {$armario->getIdArmario()} > Gaveta {$gaveta->getIdGaveta()}";
                        echo "Localizado: {$item->detalhes()} | Caminho: {$caminho}" . PHP_EOL;
                        return $caminho;
                    }
                }
            }
        }
        echo "Item de código {$codigo} não localizado no escritório." . PHP_EOL;
        return null;
    }

    public function transferirItem(
        Item $item,
        int $idArmarioOrigem,
        int $idGavetaOrigem,
        int $idArmarioDestino,
        int $idGavetaDestino
    ): bool {
        $origem = $this->buscarArmario($idArmarioOrigem)?->buscarGaveta($idGavetaOrigem);
        $destino = $this->buscarArmario($idArmarioDestino)?->buscarGaveta($idGavetaDestino);

        if ($origem === null || $destino === null) {
            echo "Recusado: Gaveta de origem ou destino inexistente." . PHP_EOL;
            return false;
        }

        if ($destino->getEspacosOculpados() + 1 > $destino->getCapacidadeMax()) {
            echo "Recusado: Destino (Armário {$idArmarioDestino} > Gaveta {$idGavetaDestino}) sem espaço para '{$item->getDescricaoItem()}'. O item continua na origem." . PHP_EOL;
            return false;
        }

        if (!$origem->removerItem($item)) {
            return false;
        }

        return $destino->adicionarItem($item);
    }

    public function emitirAuditoria(): string
    {
        $relatorio = "=== AUDITORIA: {$this->nome} ===" . PHP_EOL;
        $totalItens = 0;
        $contagemPorTipo = [
            "Documento" => 0,
            "Equipamento Eletrônico" => 0,
            "Material de Papelaria" => 0,
        ];
        $somaValores = 0.0;

        if (empty($this->armarios)) {
            $relatorio .= "(Nenhum armário cadastrado)" . PHP_EOL;
        }

        foreach ($this->armarios as $armario) {
            $relatorio .= PHP_EOL . "Armário {$armario->getIdArmario()}:" . PHP_EOL;
            $gavetas = $armario->getListaGavetas();

            if (empty($gavetas)) {
                $relatorio .= "  (armário vazio)" . PHP_EOL;
                continue;
            }

            foreach ($gavetas as $gaveta) {
                $relatorio .= "  Gaveta {$gaveta->getIdGaveta()} (Ocupação: {$gaveta->getEspacosOculpados()}/{$gaveta->getCapacidadeMax()}):" . PHP_EOL;
                $itens = $gaveta->getListaItens();

                if (empty($itens)) {
                    $relatorio .= "    (gaveta vazia)" . PHP_EOL;
                    continue;
                }

                foreach ($itens as $item) {
                    $caminho = "{$this->nome} > Armário {$armario->getIdArmario()} > Gaveta {$gaveta->getIdGaveta()}";
                    $relatorio .= "    - {$item->detalhes()} | Localização: {$caminho}" . PHP_EOL;

                    $totalItens++;
                    $tipo = $item->getTipo();
                    $contagemPorTipo[$tipo] = ($contagemPorTipo[$tipo] ?? 0) + 1;
                    $somaValores += $item->getValor();
                }
            }
        }

        $relatorio .= PHP_EOL . "--- RESUMO DA AUDITORIA ---" . PHP_EOL;
        $relatorio .= "Quantidade total de itens: {$totalItens}" . PHP_EOL;
        foreach ($contagemPorTipo as $tipo => $qtd) {
            $relatorio .= "  - {$tipo}: {$qtd}" . PHP_EOL;
        }
        $relatorio .= "Soma dos valores (Equipamentos + Papelaria): R$ " . number_format($somaValores, 2, ',', '.') . PHP_EOL;

        return $relatorio;
    }

    private function codigoJaExiste(int $codigo): bool
    {
        foreach ($this->armarios as $armario) {
            foreach ($armario->getListaGavetas() as $gaveta) {
                foreach ($gaveta->getListaItens() as $item) {
                    if ($item->getIdItem() === $codigo) {
                        return true;
                    }
                }
            }
        }
        return false;
    }
}
