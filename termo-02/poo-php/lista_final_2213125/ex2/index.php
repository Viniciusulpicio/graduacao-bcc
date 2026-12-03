<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

// Importe aqui os tipos da sua solução com use.
use App\Maratona;
use App\Filme;
use App\Serie;
use App\Episodio;

// Escreva aqui a demonstração solicitada no enunciado.
echo 'Exercício 2: autoload carregado. Projeto pronto para começar!' . PHP_EOL;

$maratona = new Maratona('Noite Sci-Fi', 14, 300);

$filme1 = new Filme('Interestelar', 10, 169);
$filme2 = new Filme('Duna', 14, 155);
$filmeProibido = new Filme('Deadpool', 18, 108);

$serie = new Serie('Black Mirror', 14);
$ep1 = new Episodio(1, 'Queda Livre', 63);
$ep2 = new Episodio(2, 'Playtest', 57);

$serie->adicionarEpisodios($ep1);
$serie->adicionarEpisodios($ep2);

$serie->adicionarEpisodios(new Episodio(1, 'Episódio Repetido', 45));

$maratona->incluirAudiovisual($filme1);
$maratona->incluirAudiovisual($serie);

echo $maratona->emitirPrograma() . PHP_EOL;

$maratona->incluirAudiovisual($filmeProibido);
$maratona->incluirAudiovisual($filme2);

$serieVazia = new Serie('Série Sem Episódios', 12);
$maratona->incluirAudiovisual($serieVazia);

echo PHP_EOL . "Removendo 'Interestelar' para liberar tempo..." . PHP_EOL;
$maratona->removerAudiovisual($filme1);
$maratona->incluirAudiovisual($filme2);

echo PHP_EOL . $maratona->emitirPrograma();
