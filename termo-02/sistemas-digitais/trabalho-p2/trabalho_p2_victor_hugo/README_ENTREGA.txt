UNIVERSIDADE DE MARÍLIA - UNIMAR
CURSO: CIÊNCIA DA COMPUTAÇÃO
DISCIPLINA: SISTEMAS DIGITAIS
PROFESSOR: CESAR GIACOMINI PENTEADO

ALUNO: VICTOR HUGO OLIVEIRA
RA: 2220279

================================================================================
TRABALHO FINAL (P2) - SISTEMAS DIGITAIS (LOGISIM E CONSTRUCTOR DE CIRCUITOS)
PADRÃO RIGOROSO BASEADO EXCLUSIVAMENTE NOS SLIDES DO PROFESSOR (AULAS 01 A 13)
================================================================================

LINK DO VÍDEO EXPLICATIVO NO YOUTUBE (NÃO LISTADO):
[INSERIR SEU LINK DO YOUTUBE AQUI]

================================================================================
RELAÇÃO DOS CIRCUITOS DESENVOLVIDOS:

1. Tema 1 (Obrigatório em Ambos Simuladores): Contador Digital de RA (2 2 2 0 2 7 9)
   - Arquivo Logisim: 0_Tema1_ContadorRA_7Segmentos.circ
   - Arquivo Constructor Virtual: RA_BASE_2220279.txt (e RA_BASE.txt)
   - Fundamentação (Aulas 08 e 11/12): Implementado com subcircuitos próprios CONT_7490_VH
     (Contador de década com 4 Flip-Flops J-K) e DECOD_7447_VH (Decodificador BCD para
     display de 7 segmentos de catodo comum). O corte de contagem para cada dígito
     do RA (RA[1]=2, RA[2]=2, RA[3]=2, RA[4]=0, RA[5]=2, RA[6]=7, RA[7]=9) é realizado
     por portas lógicas NAND de 4 entradas e inversores NOT ligados às saídas QA..QD,
     bloqueando o pulso do clock (CLOCK_AUTO_1HZ / PULSO_MANUAL) via porta AND.

2. Tema 3: Gerador de Paridade de 4 Bits com Registrador Síncrono
   - Arquivo: 1_Tema3_GeradorParidade4Bits.circ
   - Fundamentação (Aulas 04/06 e 09/11): Banco registrador paralelo com 4 Flip-Flops
     tipo D acionados por borda de subida do Clock. Árvore balanceada de portas XOR
     para cálculo da paridade dos dados (Q0 a Q3) e porta XOR com a chave seletora
     SELECAO_IMPAR(1)_PAR(0). Sinalização visual via LEDs de estado e bit BIT_PARIDADE_P.

3. Tema 7: Somador / Subtrator de 4 Bits Modular em Complemento de 2
   - Arquivo: 2_Tema7_SomadorSubtrator4Bits.circ
   - Fundamentação (Aulas 02 e 07): Projeto hierárquico baseado no subcircuito SOMADOR_1BIT_VH
     (Full Adder de 1 bit composto por 2 portas XOR, 2 portas AND e 1 porta OR). Operação de
     subtração realizada por Complemento de 2 através de portas XOR nos bits do operando B e
     Cin_0 = OP_SUB. Saídas RES_0 a RES_3 e VAI_UM_COUT monitoradas por pinos e LEDs.

4. Tema 8: Detetor de Igualdade de 8 Bits com Registradores Síncronos
   - Arquivo: 3_Tema8_DetetorIgualdade8Bits.circ
   - Fundamentação (Aulas 05, 06 e 11): 16 Flip-Flops tipo D organizados em dois
     registradores paralelos de 8 bits (Palavra A e Palavra B). Comparação bit a bit
     utilizando 8 portas XNOR (Coincidência) com LEDs de monitoramento individual EQ_BIT_0 a 7,
     e agregação de equivalência total através de porta AND de 8 entradas (PALAVRAS_IDENTICAS e DIVERGENCIA).

5. Tema 9: Cronômetro com Contagem Regressiva de 9 a 0
   - Arquivo: 4_Tema9_CronometroContagemRegressiva.circ
   - Fundamentação (Aulas 04/05, 08 e 11/12): Contador síncrono CONT_7490_VH associado a um
     módulo combinacional Complementador BCD de 9 em portas lógicas discretas (R0=~QA, R1=QB,
     R2=QB^QC, R3=~(QB+QC+QD)), convertendo a contagem 0..9 em contagem regressiva 9..0 para
     o decodificador DECOD_7447_VH e display de 7 segmentos. Ao atingir 0, a porta NAND detecta
     o estado final, trava o clock automaticamente e aciona o LED vermelho ALARME_ZERO. O pino
     RECARREGAR_9 reinicia a contagem em 9.

6. Tema 10: Detetor de Pares e Ímpares de 8 Bits
   - Arquivo: 5_Tema10_DetetorParesImpares8Bits.circ
   - Fundamentação (Aulas 01, 04/06 e 11): Registrador de 8 Flip-Flops D amostrado por clock.
     Dupla análise de paridade:
     a) Paridade Aritmética Numérica: Verificação do bit menos significativo (Q0) indicando
        se o valor é PAR (LED Verde) ou ÍMPAR (LED Amarelo).
     b) Paridade de Hamming de Transmissão: Árvore em cascata de portas XOR indicando se a
        quantidade total de bits '1' é PAR (LED Azul) ou ÍMPAR (LED Laranja).
================================================================================
