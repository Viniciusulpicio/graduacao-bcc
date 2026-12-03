<?php

namespace App;
use InvalidArgumentException;
use App\Audiovisual;
use App\Serie;
use App\Filme;

class Maratona{
    public function __construct(
        private string $nome,
        private int $idadeMinima,
        private float $limiteMinutos,
        private array $audiovisuais = [],
    )
    {
        if($nome == "" || $idadeMinima <= 0 || $limiteMinutos <= 0){
            throw new InvalidArgumentException("Argumentos invalidos");
        }
    }

    public function duracaoTotal():float{
        $total = 0;
        foreach($this->audiovisuais as $item){
            $total += $item->tempoTotal();
        }
        return $total;
    }

    public function incluirAudiovisual(Audiovisual $audiovisual): bool{

        if($audiovisual->getClassificacao() > $this->idadeMinima){
            echo "Classificação do audio visual maior do que a idade minima" . PHP_EOL;
            return false;
        }

        if($this->duracaoTotal() + $audiovisual->tempoTotal() > $this->limiteMinutos){
            echo "Tempo limite excedido" . PHP_EOL;
            return false;
        }

        if($audiovisual->tempoTotal() == 0){
            echo "Audiovisual vazio" . PHP_EOL;
            return false;
        }

        $this->audiovisuais[] = $audiovisual;
        return true;
    }

    public function removerAudiovisual(Audiovisual $audiovisual): bool{
        foreach($this->audiovisuais as $key => $item){
           if($item === $audiovisual){
                unset($this->audiovisuais[$key]);
                $this->audiovisuais = array_values($this->audiovisuais);
                return true;
           }
        }

        echo "Produção não encontrada na maratona" . PHP_EOL;
        return false;
    }

    public function resumo(): string{
        $resumo = "";
        foreach($this->audiovisuais as $item){
            $resumo .= "Titulo: " . $item->getTitulo() . " | " . "Classificacao: ". $item->getClassificacao() . " | " . "Tempo total: " . $item->tempoTotal() . " | " . PHP_EOL;
        }
        return $resumo;
    }

    public function minutosRestantes(): float{
        return $this->limiteMinutos - $this->duracaoTotal();
    }

    public function emitirPrograma(): string{
        $resumo = "Maratona: " . $this->nome . PHP_EOL . "Produções: " . PHP_EOL . $this->resumo() . "Tempo total: " . $this->duracaoTotal() . " min | Minutos restantes: " . $this->minutosRestantes() . " min" . PHP_EOL;
        return $resumo;
    }
}

?>