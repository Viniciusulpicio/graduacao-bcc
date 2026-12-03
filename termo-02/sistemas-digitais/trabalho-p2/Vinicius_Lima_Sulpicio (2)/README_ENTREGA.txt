UNIVERSIDADE DE MARÍLIA - UNIMAR
CURSO: CIÊNCIA DA COMPUTAÇÃO - TURMA B
DISCIPLINA: SISTEMAS DIGITAIS
PROFESSOR: CESAR GIACOMINI PENTEADO

ALUNO: VINICIUS LIMA SULPICIO
RA: 2213125

================================================================================
TRABALHO FINAL (P2) - CIRCUITOS DIGITAIS (LOGISIM E CONSTRUCTOR VIRTUAL)
================================================================================

LINK DO VÍDEO COMPLETO NO YOUTUBE (NÃO LISTADO):
https://youtu.be/VvamRPO7n0E

================================================================================
RELAÇÃO DOS CIRCUITOS DESENVOLVIDOS:

1. Tema 1 (Obrigatório em Ambos Simuladores): Contador do RA (2 2 1 3 1 2 5)
   - Arquivo Logisim: 0_Tema1_ContadorRA_7Segmentos.circ
   - Arquivo Constructor Virtual: RA_BASE_2213125.txt
   - Descrição: Implementado com contadores BCD CI 7490 (4 Flip-Flops J-K) e decodificadores
     CI 7447 para displays de 7 segmentos. No Logisim, possui portas NAND e NOT travando
     a contagem nos 7 dígitos do RA (2 2 1 3 1 2 5). No Constructor Virtual, utiliza 4
     protoboards com 7x CI 7490, 7x CI 7447 e travas de clock com CIs 7404, 7420 e 7408.

2. Tema 3: Gerador de Paridade de 4 Bits
   - Arquivo: 1_GeradorParidade4Bits.circ
   - Descrição: 4 Flip-Flops D para sincronização da palavra, árvore de 3 portas XOR
     para cálculo da paridade par e porta NOT para paridade ímpar.

3. Tema 4: Sistema de Senha Binária de 8 Bits
   - Arquivo: 2_SistemaSenhaBinaria8Bits.circ
   - Descrição: 8 Flip-Flops D com senha predefinida (10100101), portas NOT nos bits 0
     e porta AND de 8 entradas que acende o LED de acesso apenas na senha correta.

4. Tema 7: Somador-Subtrator de 4 Bits
   - Arquivo: 3_SomadorSubtrator4Bits.circ
   - Descrição: 4 somadores completos em cascata com sinal de controle Modo_Sub,
     portas XOR e Cin inicial para cálculo via Complemento de 2.

5. Tema 8: Detetor de Igualdade de 8 Bits
   - Arquivo: 4_DetetorIgualdade8Bits.circ
   - Descrição: 16 Flip-Flops D comparando as palavras A e B bit a bit através de
     8 portas XNOR ligadas em uma porta AND de 8 entradas.

6. Tema 10 (Extra): Detetor de Pares e Ímpares de 8 Bits
   - Arquivo: 5_DetetorParesImpares8Bits.circ
   - Descrição: 8 Flip-Flops D analisando o bit menos significativo (N0) através de
     portas XOR para determinar paridade do número inteiro.
================================================================================
