<?php

namespace App;
use InvalidArgumentException;
use App\Episodio;
use Override;

class Serie extends Audiovisual{
    public function __construct(
        string $titulo, 
        int $classificacaoIndicativa,
        private array $episodios = [],
        )
    {
        parent::__construct($titulo, $classificacaoIndicativa);
    }

    public function adicionarEpisodios(Episodio $episodio): bool {

        foreach($this->episodios as $item){
            if($item->getNumero() == $episodio->getNumero()){
                echo "Já existe um episódio com o código " . $item->getNumero() . PHP_EOL;
                return false;
            }
        }

        $this->episodios[] = $episodio;
        return true;
    }

    public function getEpisodios(): string{
        $lista = "";
        foreach($this->episodios as $item){
            $lista .= $item->getTitulo() . PHP_EOL;
        }

        return $lista;
    }

    public function getTotalEpisodios(): int{
        $total = 0;
        foreach($this->episodios as $item){
            $total += 1;
        }

        return $total;
    }

    public function tempoTotal(): float{
        $total = 0.0;
        foreach($this->episodios as $item){
            $total += $item->getDuracaoMinuto();
        }

        return $total;
    }
}


?>