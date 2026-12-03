# GUIA COMPLETO E ROTEIRO DE APRESENTAÇÃO EM VÍDEO (P2)
**Universidade de Marília (UNIMAR) — Ciência da Computação**  
**Disciplina:** Sistemas Digitais | **Professor:** Cesar Giacomini Penteado  
**Aluno:** Victor Hugo Oliveira | **RA:** 2220279  

---

## 1. Conformidade Estrita com os Slides e Aulas (Aulas 01 a 13)
Todos os circuitos foram construídos utilizando exclusivamente os blocos e conceitos ensinados em sala de aula, sem nenhuma biblioteca ou componente externo de alto nível:
1. **Tema 1 (Contador do RA):** Utiliza os CIs clássicos ensinados na matéria: **CI 7490** (Contador BCD feito com 4 Flip-Flops J-K) e **CI 7447** (Decodificador BCD para 7 Segmentos), com corte de clock por portas NAND de 4 entradas, NOT e AND ajustados para o RA **2220279**.
2. **Displays e Sinalização:** Displays de 7 segmentos de catodo comum e LEDs padrão para visualização dos bits e flags.
3. **Flip-Flops e Memória:** Apenas Flip-Flops tipo D e tipo J-K com Clock síncrono.
4. **Portas Lógicas:** Apenas portas básicas (NOT, AND, OR, NAND, NOR, XOR, XNOR).

---

## 2. Roteiro de Gravação do Vídeo (Tema por Tema)

### Abertura (15 a 30 segundos)
- **O que falar:**
  > "Olá, professor Cesar! Meu nome é Victor Hugo Oliveira, meu RA é 2220279, do curso de Ciência da Computação da UNIMAR. Este é o meu trabalho prático da P2 de Sistemas Digitais. Vou demonstrar a simulação e os conceitos de cada um dos 6 projetos solicitados, todos desenvolvidos com base nos conceitos das nossas aulas."

---

### Tema 1: Contador Digital do RA (2 2 2 0 2 7 9)
- **Arquivo:** `0_Tema1_ContadorRA_7Segmentos.circ` e `RA_BASE_2220279.txt`
- **O que mostrar:**
  1. No Logisim, aponte para os 7 blocos formados pelo contador **CI 7490**, pelo decodificador **CI 7447** e pelos displays de 7 segmentos.
  2. Explique que o corte de clock é feito por portas NAND e NOT ligadas às saídas QA, QB, QC, QD: ao atingir o dígito do RA (2, 2, 2, 0, 2, 7, 9), a porta NAND vai a 0 e desativa a porta AND que entrega o clock para o CI 7490.
  3. Destaque que o 4º dígito é 0: ele já inicializa em zero e a lógica mantém travado em 0.
  4. Clique no pino `CLK_MANUAL` (ou ligue o `CLK_AUTO`): mostre a contagem subindo de `0 0 0 0 0 0 0` até travar em **`2 2 2 0 2 7 9`**.
  5. Pressione `RESET` para mostrar que todos voltam para zero.
  6. Mostre o arquivo correspondente rodando no **Constructor Virtual de Circuitos** (`RA_BASE_2220279.txt`).

---

### Tema 3: Gerador de Paridade de 4 Bits com Flip-Flops D
- **Arquivo:** `1_Tema3_GeradorParidade4Bits.circ`
- **O que mostrar:**
  1. Mostre os 4 Flip-Flops D que armazenam a palavra de entrada no pulso de Clock.
  2. Mostre a árvore balanceada de portas XOR e a chave seletora `SELECAO_IMPAR(1)_PAR(0)`.
  3. Demonstre:
     - No modo Paridade Par (0): dado `0001` (1 bit '1') -> LED de Paridade acende em 1.
     - Dado `0011` (2 bits '1') -> LED de Paridade apaga (0).
     - Alterne a chave para modo Ímpar (1) e mostre a inversão da saída.

---

### Tema 7: Somador-Subtrator de 4 Bits Modular
- **Arquivo:** `2_Tema7_SomadorSubtrator4Bits.circ`
- **O que mostrar:**
  1. Abra o subcircuito `SOMADOR_1BIT_VH` (`FA-1BIT`) e mostre as portas XOR, AND e OR que calculam a soma ($S$) e o vai-um ($Cout$), conforme a Aula 07.
  2. Volte ao `main` e mostre o encadeamento dos 4 blocos `SOMADOR_1BIT_VH`.
  3. Explique a subtração por **Complemento de 2** (Aula 02): quando a chave `OP_SUB` está em 1, as portas XOR invertem os bits de B e o carry-in inicial recebe 1.
  4. Demonstre uma soma ($5 + 3 = 8$) e uma subtração ($7 - 2 = 5$) nos pinos `RES_0` a `RES_3` e `VAI_UM_COUT`.

---

### Tema 8: Detetor de Igualdade de 8 Bits com Flip-Flops D
- **Arquivo:** `3_Tema8_DetetorIgualdade8Bits.circ`
- **O que mostrar:**
  1. Apresente os dois bancos de 8 Flip-Flops D registrando as palavras A e B no pulso de `CLOCK_AMOSTRAGEM`.
  2. Mostre as 8 portas XNOR fazendo a comparação de coincidência bit a bit ($A_i \odot B_i$).
  3. Mostre os LEDs `EQ_BIT_0` a `EQ_BIT_7` indicando a igualdade de cada par.
  4. Mostre a porta AND de 8 entradas acionando o LED Verde `LED_IGUAIS` (`PALAVRAS_IDENTICAS`).
  5. Altere um bit de B e pulse o Clock: o LED Verde apaga e o LED Vermelho `LED_DIFERENTES` (`DIVERGENCIA`) acende.

---

### Tema 9: Cronômetro Regressivo de 9 a 0 com CONT_7490_VH e DECOD_7447_VH
- **Arquivo:** `4_Tema9_CronometroContagemRegressiva.circ`
- **O que mostrar:**
  1. Mostre o contador `CONT_7490_VH` (4 Flip-Flops J-K) acoplado ao módulo **Complementador BCD de 9** em portas discretas ($R_0 = \overline{Q_A}$, $R_1 = Q_B$, $R_2 = Q_B \oplus Q_C$, $R_3 = \overline{Q_B + Q_C + Q_D}$).
  2. Mostre o decodificador `DECOD_7447_VH` acionando o display de 7 segmentos.
  3. Dê pulsos em `CLK_MANUAL` (ou ative `CLK_AUTO` com `Ctrl+K`) e mostre a contagem decrescendo: **9, 8, 7, 6, 5, 4, 3, 2, 1, 0**.
  4. Ao chegar em 0, a porta NAND trava o clock automaticamente e aciona o LED vermelho `ALARME_ZERO`.
  5. Pulse `RECARREGAR_9` (1 e depois 0) para recarregar o valor inicial 9.

---

### Tema 10: Detetor de Pares e Ímpares de 8 Bits
- **Arquivo:** `5_Tema10_DetetorParesImpares8Bits.circ`
- **O que mostrar:**
  1. Mostre os 8 Flip-Flops D armazenando o byte no Clock.
  2. Explique os dois conceitos ensinados nas aulas:
     - **Paridade Aritmética:** O bit menos significativo ($Q_0$) define se o número é PAR (LED Verde se $Q_0=0$) ou ÍMPAR (LED Amarelo se $Q_0=1$).
     - **Paridade de Hamming:** Árvore XOR dos 8 bits indicando se a quantidade de bits '1' é par (LED Azul) ou ímpar (LED Laranja).
  3. Demonstre com exemplos numéricos práticos.

---

### Encerramento (10 a 20 segundos)
- **O que falar:**
  > "Todos os 6 circuitos estão testados e funcionando no Logisim e no Constructor. Muito obrigado pela atenção!"
