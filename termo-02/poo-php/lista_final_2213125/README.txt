LISTA FINAL - PROGRAMAÇÃO ORIENTADA A OBJETOS
2º BCC 2026 | PHP 8.4

Aluno(a): Vinicius lima Sulpicio
RA: 2213125
Turma: BCC-B

1. COMO COMEÇAR

Baixe o arquivo lista_final.zip fornecido pelo professor e extraia seu conteúdo.
Abra a pasta lista_final no editor de código. Antes de começar a programar,
entre em CADA pasta de exercício pelo terminal e execute composer install.
Cada exercício é um projeto independente e possui sua própria instalação.

É necessário ter PHP 8.4 e Composer instalados. Confira no terminal:

    php --version
    composer --version

2. PREPARAR E EXECUTAR CADA EXERCÍCIO

Partindo da pasta lista_final, execute os comandos abaixo, um por vez.

Exercício 1 - O acervo do clube de cultura pop

    cd ex1
    composer install
    php index.php
    cd ..

Exercício 2 - A maratona de filmes e séries

    cd ex2
    composer install
    php index.php
    cd ..

Exercício 3 - A mochila antes da batalha final

    cd ex3
    composer install
    php index.php
    cd ..

Exercício 4 - A auditoria do escritório

    cd ex4
    composer install
    php index.php
    cd ..

O comando composer install prepara o autoload em vendor/autoload.php.
Os exercícios utilizam os recursos nativos de PHP, por isso não há pacotes
externos obrigatórios. O requisito de PHP já está definido em cada composer.json.
Não é necessário executar composer init nem criar outro composer.json.

Ao executar o index.php inicial, você verá uma mensagem confirmando que o
autoload foi carregado. Depois, substitua essa mensagem por sua demonstração.

3. ONDE ESCREVER O CÓDIGO

Cada exercício já contém:

    composer.json - configuração do projeto e do autoload
    index.php     - ponto de entrada e demonstração da solução
    src/          - local para as classes, interfaces e classes abstratas

O mapeamento PSR-4 em TODOS os projetos é:

    "App\\": "src/"

No JSON, as duas barras representam uma única barra do namespace PHP.
Arquivos diretamente em src/ devem declarar namespace App;.
Se você criar subpastas, o namespace deve acompanhar o caminho delas.
Os nomes dos arquivos devem corresponder aos nomes das classes ou interfaces,
respeitando letras maiúsculas e minúsculas.

Cada index.php já carrega seu próprio vendor/autoload.php. Importe os tipos
necessários com use e escreva nele a demonstração solicitada pelo enunciado.
O autoload deve ser carregado no ponto de entrada; os arquivos de src/ usam
namespace e, quando necessário, use para referenciar outros tipos.

As pastas src/ estão vazias de propósito: a modelagem e a implementação
fazem parte da atividade. Os quatro projetos usam App, mas são executados
separadamente, cada um com seu próprio autoload.

Depois de criar ou editar o código, execute php index.php dentro do exercício.
Se alterar a configuração de autoload do composer.json, execute:

    composer dump-autoload

4. ERROS COMUNS

Se vendor/autoload.php não for encontrado, execute composer install dentro
da pasta do exercício correspondente.

Se uma classe não for encontrada, confira namespace, use, caminho e nome
do arquivo. O nome do tipo e o nome do arquivo devem coincidir.

Se o Composer informar versão de PHP incompatível, confira php --version
no mesmo terminal e selecione PHP 8.4 no ambiente utilizado.

5. REGISTRO DA ATIVIDADE

Para cada exercício, preencha abaixo os requisitos identificados, uma breve
justificativa da modelagem, as suposições adotadas e onde foram aplicados os
conceitos de POO exigidos na lista. Registre também os casos demonstrados.

EXERCÍCIO 1
Requisitos: Emprestar livros (código, título, ano, autoria, páginas, prazo de 7 dias e multa de R$ 1,00/dia) e jogos de tabuleiro (código, título, ano, mínimo e máximo de participantes, prazo de 3 dias e multa de R$ 3,00/dia) para pessoas identificadas por matrícula e nome. Proibir material sem modalidade definida, limitar cada pessoa a 2 empréstimos ativos simultâneos e impedir que o mesmo exemplar seja emprestado a duas pessoas ao mesmo tempo. Consultar itens disponíveis, empréstimos pendentes por pessoa e valor devido na devolução.
Modelagem e conceitos utilizados: Criei a classe abstrata Material com os dados comuns (código, título e ano), os métodos abstratos getPrazoDias() e getValorMultaDiaria() e o método calcularCobranca(). Livro e Tabuleiro herdam de Material e definem seus próprios prazos e valores de multa por polimorfismo, evitando if/switch de tipo na hora de calcular o atraso. A classe Emprestimo compõe Pessoa e Material para controlar o dia limite e a devolução, enquanto Clube gerencia as listas de materiais e empréstimos com atributos privados (encapsulamento).
Suposições: Códigos, matrículas, anos e dias não podem ser negativos. Quando um empréstimo é recusado, o sistema avisa no terminal e retorna null sem registrar o empréstimo.
Casos demonstrados: Empréstimo de um livro ('Clean Code') e de um jogo ('Catan') para Ana no dia 10; listagem de itens disponíveis no acervo e pendentes de Ana; recusa ao tentar emprestar 'Clean Code' já emprestado para Bruno; recusa ao tentar fazer o 3º empréstimo simultâneo para Ana; devolução dos dois itens no dia 15 (livro no prazo com R$ 0,00 e jogo atrasado em 2 dias com multa de R$ 6,00).

EXERCÍCIO 2
Requisitos: Montar maratonas (nome, idade mínima e limite de minutos) contendo filmes completos (título, classificação e duração) e séries completas (título, classificação e episódios com número único na série, título e duração). Impedir produção sem modalidade definida e recusar séries sem episódios, produções com classificação acima da idade mínima da maratona ou que ultrapassem o tempo disponível. Permitir incluir e remover produções e emitir a programação com duração de cada item, tempo total e minutos restantes.
Modelagem e conceitos utilizados: Criei a classe abstrata Audiovisual com título, classificação indicativa e o método abstrato tempoTotal(). Filme e Serie estendem Audiovisual e implementam tempoTotal() com polimorfismo (Filme retorna sua duração e Serie soma a duração da sua lista de objetos Episodio, aplicando composição). A classe Maratona compõe a lista de Audiovisual, valida classificação, tempo disponível e séries vazias antes de incluir, e calcula a duração total chamando tempoTotal() de forma uniforme. Todos os atributos são privados (encapsulamento).
Suposições: A classificação indicativa aceita 0 (livre) ou inteiros positivos, e durações devem ser maiores que zero. Tentativas inválidas de adicionar episódio repetido ou produção incompatível exibem mensagem no terminal e retornam false.
Casos demonstrados: Criação da maratona 'Noite Sci-Fi' (14 anos, 300 min); inclusão do filme 'Interestelar' (169 min) e da série 'Black Mirror' com 2 episódios (120 min) e tentativa recusada de episódio com número repetido; recusas de inclusão na maratona por classificação ('Deadpool', 18 anos), por falta de tempo ('Duna', 155 min) e de série sem episódios; retirada de 'Interestelar' para liberar espaço, inclusão de 'Duna' e emissão da programação atualizada.

EXERCÍCIO 3
Requisitos: Controlar um aventureiro (nome, vida atual entre 0 e vida máxima e mochila com limite de peso) e três tipos de itens com código, nome e peso positivo: poções (recuperam vida), armas (valor de ataque) e relíquias (efeito narrativo). Só guardar itens se houver peso disponível na mochila e sem repetir código. Permitir usar apenas poções, curando até o limite da vida máxima e removendo a poção da mochila após o uso (se a vida já estiver cheia, recusar o uso e manter a poção). Permitir descartar itens e consultar peso ocupado e espaço livre.
Modelagem e conceitos utilizados: Criei a classe abstrata Itens na pasta src/Itens com código, nome, peso e o método abstrato descricao(), que Arma, Pocao e Reliquia sobrescrevem por herança e polimorfismo para mostrar seus atributos específicos. Para garantir que apenas poções possam ser consumidas, criei a interface Consumivel (com o método usar), implementada somente por Pocao, e tipada no método Aventureiro::usarItem(Consumivel $item). Aventureiro é composto por Mochila, que encapsula o array de itens e o controle de peso.
Suposições: Dano, cura, ataque e peso precisam ser maiores que zero. Quando uma ação é recusada (item repetido, excesso de peso ou vida já completa), o método exibe o motivo no terminal e retorna false sem alterar a mochila.
Casos demonstrados: Recolhimento de uma arma, duas poções e uma relíquia; exibição das descrições de cada item, peso total (9) e espaço restante (1); recusa de item repetido e de arma que ultrapassa a capacidade ('Machado Gigante'); uso de duas poções recuperando a vida de 60 para 85 e depois para 100/100 (com remoção da mochila); tentativa recusada de usar uma terceira poção com a vida cheia mantendo o item guardado; descarte da espada.

EXERCÍCIO 4
Requisitos: Organizar um escritório com armários identificados, gavetas identificadas dentro de cada armário (com capacidade máxima de itens) e itens com código único no escritório e descrição, divididos em documentos (assunto e responsável), equipamentos eletrônicos (número de série e valor patrimonial >= 0) e materiais de papelaria (marca e valor unitário >= 0). Guardar, retirar, localizar por código e transferir itens entre gavetas (mantendo na origem se o destino não tiver espaço e impedindo que um item ocupe dois lugares). Emitir auditoria percorrendo o escritório, mostrando armários e gavetas (inclusive vazios), dados e caminho completo de cada item, contagem total e por tipo, e soma dos valores de eletrônicos e papelaria.
Modelagem e conceitos utilizados: Criei a classe abstrata Item com id, descrição, flag de armazenado, getValor() retornando 0.0 por padrão e os métodos abstratos getTipo() e detalhes(). Documento, Eletronico e Papelaria herdam de Item; Eletronico e Papelaria sobrescrevem getValor() com seus valores, permitindo somar tudo na auditoria por polimorfismo sem testar o tipo para excluir documentos da soma. Usei composição em cadeia (Escritorio contém Armario, que contém Gaveta, que guarda Item) e encapsulamento nos atributos privados. A auditoria percorre diretamente os armários e gavetas do escritório.
Suposições: IDs de armários, gavetas, códigos de itens e números de série são inteiros não negativos. Um item marca armazenado = true ao entrar numa gaveta e false ao sair, impedindo que seja guardado em dois lugares ao mesmo tempo.
Casos demonstrados: Montagem do escritório com 3 armários (Armário 1 com 2 gavetas, Armário 2 com 3 gavetas sendo uma vazia, e Armário 3 sem gavetas) e 6 itens dos três tipos; recusa ao tentar guardar um documento que já estava em outra gaveta; localização de item por código; tentativa de transferência recusada por falta de espaço na gaveta de destino (com o notebook permanecendo na gaveta de origem); transferência válida do notebook para outra gaveta; retirada da resma de papel; emissão do relatório final de auditoria.

6. ENTREGA

Mantenha os quatro exercícios em suas respectivas pastas e preencha seus
dados neste README.txt. Confira a execução de cada index.php.
Compacte a pasta lista_final em ZIP conforme as orientações da atividade.
Inclua os arquivos composer.json, os composer.lock gerados, os index.php,
o código de src/ e este README.txt preenchido.
As pastas vendor/ são recriadas com compos
22:00
literal
22er install e podem ser excluídas
da cópia destinada ao ZIP de entrega.
