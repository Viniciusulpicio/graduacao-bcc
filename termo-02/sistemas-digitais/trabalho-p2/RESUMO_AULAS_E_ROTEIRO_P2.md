# Guia de Estudo Completo (Aulas 01 a 13) + Roteiro do Trabalho P2

---

## Parte 1: Resumo das 13 Aulas (Do Zero)

### Aula 01 — Sistemas de Numeração ([Aula01.pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula01.pdf))
- **Base Decimal (base 10):** Usa dígitos de `0` a `9`. Cada casa vale potência de 10 ($10^0=1, 10^1=10, 10^2=100$).
- **Base Binária (base 2):** Usa apenas **`0`** (desligado/0V) e **`1`** (ligado/5V). Cada dígito chama-se **bit**.
- **Pesos do binário (da direita para a esquerda):**
  | Posição | Bit 7 | Bit 6 | Bit 5 | Bit 4 | Bit 3 | Bit 2 | Bit 1 | Bit 0 (LSB) |
  |---|---|---|---|---|---|---|---|---|
  | Potência | $2^7$ | $2^6$ | $2^5$ | $2^4$ | $2^3$ | $2^2$ | $2^1$ | $2^0$ |
  | **Quanto vale** | **128** | **64** | **32** | **16** | **8** | **4** | **2** | **1** |
- **Como converter binário para decimal:** Some os pesos onde o bit vale `1`.
  - Exemplo: `00000101` -> tem `1` no peso `4` e no peso `1` -> `4 + 1 = 5`.
  - Exemplo: `10100101` -> `128 + 32 + 4 + 1 = 165`.
- **Dica rápida de Par ou Ímpar:** Como todos os pesos de `Bit 1` até `Bit 7` são números pares (`2, 4, 8, 16, 32, 64, 128`), **só o `Bit 0` (que vale 1) define se o número é ímpar (`Bit 0 = 1`) ou par (`Bit 0 = 0`)**.
- **Base Hexadecimal (base 16):** Agrupa de 4 em 4 bits (`0` a `9` e `A=10, B=11, C=12, D=13, E=14, F=15`).

---

### Aula 02 — Aritmética Binária e Complemento de 2 ([Aula02.pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula02.pdf))
- **Regras da soma binária (coluna por coluna):**
  - `0 + 0 = 0` (vai `0`)
  - `0 + 1 = 1` (vai `0`)
  - `1 + 0 = 1` (vai `0`)
  - `1 + 1 = 0` e **vai `1`** para a próxima coluna (pois `1 + 1 = 2`, que em binário é `10`).
  - `1 + 1 + 1 = 1` e **vai `1`** (pois `3` em binário é `11`).
- **Como representar números negativos e subtrair (`A - B`) usando Complemento de 2:**
  1. **Complemento de 1:** Inverta todos os bits de `B` (`0` vira `1`, `1` vira `0`).
  2. **Complemento de 2:** Some `+ 1` ao Complemento de 1.
  3. Agora basta somar `A + (Complemento de 2 de B)`.
  - Exemplo (`5 - 3` em 4 bits):
    - `A = 5 = 0101`
    - `B = 3 = 0011` -> Inverte (`1100`) -> Soma `+1` (`1101`).
    - Soma `0101 + 1101 = 10010` -> Descartando o 5º bit (`Carry`), sobra **`0010` = 2**.

---

### Aula 03 — Código BCD ([Aula03.pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula03.pdf))
- **BCD (Binary-Coded Decimal):** Representa cada dígito decimal (`0` a `9`) separadamente usando 4 bits (`0000` = 0 até `1001` = 9). As combinações de `1010` (10) até `1111` (15) não são usadas no BCD puro. É o formato usado para alimentar displays de 7 segmentos.

---

### Aulas 04, 05 e 06 — Álgebra Booleana e Portas Lógicas ([Aula04 (1).pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula04%20(1).pdf), [Aula05 (2).pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula05%20(2).pdf) e [Aula06.pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula06.pdf))

| Porta | Símbolo na equação | Regra prática | Onde você usa na P2 |
|---|---|---|---|
| **NOT** (Inversora) | $\overline{A}$ ou $A'$ | Inverte: entra `0` sai `1`, entra `1` sai `0`. | Na paridade ímpar e nos bits `0` da senha. |
| **AND** (E) | $A \cdot B$ | Só sai `1` se **TODAS** as entradas forem `1`. | Para validar todos os 8 bits da Senha e da Igualdade, e no vai-um do somador. |
| **OR** (OU) | $A + B$ | Sai `1` se **QUALQUER** entrada for `1`. | No `Cout` do somador e nos segmentos do display de 7 segmentos. |
| **XOR** (OU-Exclusivo) | $A \oplus B$ | Sai `1` se as entradas forem **DIFERENTES**. | Soma de bits, árvore de paridade, inversor controlado do subtrator e par/ímpar. |
| **XNOR** (Coincidência) | $\overline{A \oplus B}$ | Sai `1` se as entradas forem **IGUAIS**. | Comparar bit a bit se `A` e `B` são iguais no Tema 8. |

---

### Aula 07 — Somadores e Subtratores ([Aula07.pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula07.pdf))
- **Meio-Somador (Half Adder):** Soma 2 bits (`A` e `B`), sem entrada de vai-um anterior.
  - Soma: $S = A \oplus B$ (1 porta XOR)
  - Vai-um: $Cout = A \cdot B$ (1 porta AND)
- **Somador Completo (Full Adder):** Soma 3 bits (`A`, `B` e `Cin` que veio do estágio anterior).
  - Soma: $S = (A \oplus B) \oplus Cin$ (2 portas XOR)
  - Vai-um: $Cout = (A \cdot B) + ((A \oplus B) \cdot Cin)$ (2 portas AND + 1 porta OR)
- **Somador-Subtrator com sinal de controle `Modo_Sub`:**
  - Coloca-se uma porta XOR na entrada `B` de cada bit, ligada ao pino `Modo_Sub`, e liga-se `Modo_Sub` também no primeiro `Cin`:
    - `Modo_Sub = 0`: $B \oplus 0 = B$ e $Cin_0 = 0 \implies A + B$.
    - `Modo_Sub = 1`: $B \oplus 1 = \overline{B}$ e $Cin_0 = 1 \implies A + \overline{B} + 1 = A - B$.

---

### Aula 08 — Decodificadores e Display de 7 Segmentos ([Aula08.pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula08.pdf))
- **Decodificador ($n \times 2^n$):** Recebe um número binário de $n$ bits e ativa apenas a linha correspondente àquele número. Exemplo: um Decodificador de 4 bits tem 16 saídas (`0` a `15`); se entrar `0101` (5), somente o pino `5` fica em `1`.
- **Display de 7 Segmentos:** Tem 7 LEDs em formato de traços chamados **`a, b, c, d, e, f, g`**:
  - `a` = topo | `b` = direita-cima | `c` = direita-baixo | `d` = base | `e` = esquerda-baixo | `f` = esquerda-cima | `g` = meio.
  - Para acender um segmento (por exemplo, o segmento `a` do topo), colocamos uma **porta OR** que junta todos os números que usam o traço do topo (`0, 2, 3, 5, 6, 7, 8, 9`).

---

### Aulas 09, 10, 11 e 12 — Latches, Flip-Flops, Registradores e Contadores ([Aula09.pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula09.pdf) a [Aula12.pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula12.pdf))
- **Diferença entre Combinacional e Sequencial:**
  - **Combinacional (Aulas 04 a 08):** Não tem memória. Mudou a entrada, a saída muda na mesma hora (ex.: Somador-Subtrator).
  - **Sequencial (Aulas 09 a 12):** Tem **memória** (guarda bits) e é controlado por um pulso de relógio (**`Clock` / `CLK`**).
- **Flip-Flop tipo D (Data):**
  - Guarda **1 bit**.
  - Enquanto o `Clock` está parado, você pode mudar a entrada `D` que a saída `Q` **não muda** (mantém o bit antigo guardado).
  - Quando o `Clock` dá um pulso subindo de `0` para `1` (**borda de subida**), o Flip-Flop copia o que está em `D` para a saída `Q`.
- **Registrador Paralelo ([Aula11.pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula11.pdf)):**
  - Conjunto de Flip-Flops D ligados no mesmo `Clock`. Quando o `Clock` pulsa, todos os bits (`4 bits` ou `8 bits`) são gravados ao mesmo tempo.
- **Contador ([Aula11.pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula11.pdf) / [Aula12.pdf](file:///home/vinicius/BCC/Sistemas%20digitais/Aula12.pdf)):**
  - Circuito sequencial feito com Flip-Flops que soma `+1` na saída a cada pulso do `Clock` (`0, 1, 2, 3...`).

---

## Parte 2: Seus Arquivos Prontos na Pasta do Trabalho

Todos os arquivos estão em `/home/vinicius/temp/sistemas-digitais/trabalho-p2/`:

1. [0_Tema1_ContadorRA_7Segmentos.circ](file:///home/vinicius/temp/sistemas-digitais/trabalho-p2/0_Tema1_ContadorRA_7Segmentos.circ) — **Tema 1 (Obrigatório):** Contador de RA com 7 Contadores, 7 Decodificadores (`Decod_7Seg`) e 7 Displays de 7 Segmentos.
2. [1_GeradorParidade4Bits.circ](file:///home/vinicius/temp/sistemas-digitais/trabalho-p2/1_GeradorParidade4Bits.circ) — **Tema 3:** Gerador de Paridade de 4 bits com Flip-Flops D e árvore XOR.
3. [2_SistemaSenhaBinaria8Bits.circ](file:///home/vinicius/temp/sistemas-digitais/trabalho-p2/2_SistemaSenhaBinaria8Bits.circ) — **Tema 4:** Sistema de Senha Binária de 8 bits (`10100101`) com Flip-Flops D, portas NOT e porta AND de 8 entradas.
4. [3_SomadorSubtrator4Bits.circ](file:///home/vinicius/temp/sistemas-digitais/trabalho-p2/3_SomadorSubtrator4Bits.circ) — **Tema 7:** Somador-Subtrator de 4 bits com controle `Modo_Sub` e portas XOR para Complemento de 2.
5. [4_DetetorIgualdade8Bits.circ](file:///home/vinicius/temp/sistemas-digitais/trabalho-p2/4_DetetorIgualdade8Bits.circ) — **Tema 8:** Detetor de Igualdade de 8 bits com 16 Flip-Flops D, 8 portas XNOR e porta AND de 8 entradas.
6. [5_DetetorParesImpares8Bits.circ](file:///home/vinicius/temp/sistemas-digitais/trabalho-p2/5_DetetorParesImpares8Bits.circ) — **Tema 10 (Extra):** Detetor de Pares e Ímpares de 8 bits com Flip-Flops D e portas XOR.

---

## Parte 3: Roteiro Completo para Ler/Falar no Vídeo

### Como interagir no Logisim durante a gravação
- Abra cada circuito no Logisim e aperte **`Ctrl + 1`** (ícone da **Mãozinha** no topo esquerdo).
- Clique nos quadradinhos de entrada para mudar entre `0` e `1`.
- Nos circuitos com `CLK`, clique no `CLK` para ele subir de `0` para `1` e gravar os valores nos Flip-Flops/Contadores.

---

### 0. Tema 1 (Obrigatório) — Contador de RA `2 2 1 3 1 2 5` (`0_Tema1_ContadorRA_7Segmentos.circ`)
- **Comando para abrir:**
  `java -jar ~/.local/share/logisim/logisim.jar /home/vinicius/temp/sistemas-digitais/trabalho-p2/0_Tema1_ContadorRA_7Segmentos.circ`
- **O que falar:**
  > "Este é o Tema 1 obrigatório: Contador do meu RA `2 2 1 3 1 2 5` com 7 displays de 7 segmentos, decodificadores e contadores. Temos um Clock único e um pino de Reset ligados em 7 contadores de 4 bits (`Cont_1` a `Cont_7`). Cada contador está configurado no modo 'Stay at Value' (permanecer no valor máximo) com o limite ajustado para o respectivo dígito do meu RA: `2, 2, 1, 3, 1, 2 e 5`. A saída de 4 bits de cada contador entra no subcircuito `Decod_7Seg`: clicando duas vezes em `Decod_7Seg` na lateral esquerda, vemos que ele usa um Decodificador de 4 para 16 saídas ligado a 7 portas OR, uma para cada segmento de `a` até `g`. Voltando ao circuito principal, conforme damos pulsos no Clock, os 7 displays contam a partir de `0 0 0 0 0 0 0`: no 1º pulso os dígitos `1` já travam, no 2º pulso os dígitos `2` travam, no 3º pulso o `3` trava e no 5º pulso o último dígito chega em `5`, formando `2 2 1 3 1 2 5`. Clicando no Reset, tudo zera novamente."

---

### 1. Tema 3 — Gerador de Paridade de 4 Bits (`1_GeradorParidade4Bits.circ`)
- **Comando para abrir:**
  `java -jar ~/.local/share/logisim/logisim.jar /home/vinicius/temp/sistemas-digitais/trabalho-p2/1_GeradorParidade4Bits.circ`
- **O que falar:**
  > "Este é o Tema 3: Gerador de Paridade de 4 bits usando Flip-Flops D. À esquerda temos o Clock e as 4 entradas `D0, D1, D2 e D3`, ligadas em 4 Flip-Flops D (`FF0` a `FF3`) que registram a palavra binária no pulso de subida do Clock. Nas saídas `Q` dos Flip-Flops temos uma árvore com 3 portas XOR. A saída da última XOR é o bit de Paridade Par (que vai a `1` quando o número de bits `1` na entrada é ímpar), e passando por uma porta inversora NOT temos o bit de Paridade Ímpar."
- **Demonstração rápida:**
  1. Tudo `0000` -> `LED_Paridade_Par = 0` e `LED_Paridade_Impar = 1`.
  2. Ligue `D0 = 1` (`0001`, um bit `1`) e clique no `CLK` -> `LED_Paridade_Par` acende (`1`).
  3. Ligue `D1 = 1` (`0011`, dois bits `1`) e clique no `CLK` -> `LED_Paridade_Par` vai a `0` e `LED_Paridade_Impar` acende (`1`).

---

### 2. Tema 4 — Sistema de Senha Binária de 8 Bits (`2_SistemaSenhaBinaria8Bits.circ`)
- **Comando para abrir:**
  `java -jar ~/.local/share/logisim/logisim.jar /home/vinicius/temp/sistemas-digitais/trabalho-p2/2_SistemaSenhaBinaria8Bits.circ`
- **O que falar:**
  > "Este é o Tema 4: Sistema de Senha Binária de 8 bits com Flip-Flops D. A senha predefinida no circuito é `1 0 1 0 0 1 0 1` (de `S0` até `S7`). Os 8 bits digitados passam pelos 8 Flip-Flops D quando o Clock pulsa. Na saída, usamos uma porta AND de 8 entradas para acender o `LED_ACESSO`. Nos bits da senha que valem `1` (`S0, S2, S5 e S7`), a saída do Flip-Flop entra direto na porta AND; nos bits que valem `0` (`S1, S3, S4 e S6`), usamos portas inversoras NOT para que o valor `0` vire `1` na entrada da porta AND. Assim, a porta AND só recebe `1` nas 8 entradas quando a senha exata `10100101` é carregada."
- **Demonstração rápida:**
  1. Ligue `S0 = 1`, `S2 = 1`, `S5 = 1` e `S7 = 1` (deixando os demais em `0`).
  2. Clique no `CLK` -> `LED_ACESSO` acende (`1`).
  3. Desligue `S0 = 0` e clique no `CLK` -> `LED_ACESSO` apaga (`0`).

---

### 3. Tema 7 — Somador-Subtrator de 4 Bits (`3_SomadorSubtrator4Bits.circ`)
- **Comando para abrir:**
  `java -jar ~/.local/share/logisim/logisim.jar /home/vinicius/temp/sistemas-digitais/trabalho-p2/3_SomadorSubtrator4Bits.circ`
- **O que falar:**
  > "Este é o Tema 7: Somador-Subtrator de 4 bits. Ele opera sobre as entradas `A0..A3` e `B0..B3` usando 4 estágios de Somador Completo em cascata, onde o vai-um (`Cout`) de cada estágio desce para o `Cin` do próximo. O pino `Modo_Sub` no topo controla a operação através das portas XOR colocadas nas entradas `B`: quando `Modo_Sub = 0`, as portas XOR mantêm o `B` original e o circuito soma `A + B`. Quando `Modo_Sub = 1`, as portas XOR invertem todos os bits de `B` (Complemento de 1) e o mesmo sinal `1` entra no `Cin` do primeiro estágio somando `+1`, formando o Complemento de 2 para calcular `A - B`."
- **Demonstração rápida:**
  1. **Soma (`5 + 3 = 8`):** Com `Modo_Sub = 0`, ligue `A0=1, A2=1` (5) e `B0=1, B1=1` (3). Mostre que sai `S3=1` e o resto `0` (`1000` = **8**).
  2. **Subtração (`5 - 3 = 2`):** Mude `Modo_Sub = 1`. Mostre que sai `S1=1` e o resto `0` (`0010` = **2**).

---

### 4. Tema 8 — Detetor de Igualdade de 8 Bits (`4_DetetorIgualdade8Bits.circ`)
- **Comando para abrir:**
  `java -jar ~/.local/share/logisim/logisim.jar /home/vinicius/temp/sistemas-digitais/trabalho-p2/4_DetetorIgualdade8Bits.circ`
- **O que falar:**
  > "Este é o Tema 8: Detetor de Igualdade de 8 bits com Flip-Flops D. Ele compara a palavra `A0..A7` com a palavra `B0..B7`. Cada bit é armazenado em um Flip-Flop D (`FFA` e `FFB`) quando o Clock pulsa. As saídas de cada par `A` e `B` entram em 8 portas XNOR, que retornam `1` somente quando os dois bits comparados são iguais. As 8 portas XNOR vão para uma porta AND de 8 entradas: se todos os 8 bits forem iguais entre `A` e `B`, o `LED_IGUAIS` acende."
- **Demonstração rápida:**
  1. Com tudo `0` (`A = 0` e `B = 0`), `LED_IGUAIS` está aceso (`1`).
  2. Ligue `A0 = 1` (com `B0 = 0`) e clique no `CLK` -> `LED_IGUAIS` apaga (`0`).
  3. Ligue `B0 = 1` também e clique no `CLK` -> `LED_IGUAIS` volta a acender (`1`).

---

### 5. Tema 10 (Extra) — Detetor de Pares e Ímpares de 8 Bits (`5_DetetorParesImpares8Bits.circ`)
- **Comando para abrir:**
  `java -jar ~/.local/share/logisim/logisim.jar /home/vinicius/temp/sistemas-digitais/trabalho-p2/5_DetetorParesImpares8Bits.circ`
- **O que falar:**
  > "Este é o Tema 10: Detetor de Pares e Ímpares de 8 bits com Flip-Flops D. Os 8 bits `N0..N7` entram em 8 Flip-Flops D acionados pelo Clock. Em binário, todos os bits de `N1` a `N7` têm pesos pares (`2, 4, 8, 16, 32, 64, 128`), então apenas o bit menos significativo `N0` (que vale `1`) define se o número inteiro é par ou ímpar. A saída `Q0` do primeiro Flip-Flop passa por duas portas XOR: uma com `0` que acende o `LED_IMPAR` quando `Q0 = 1`, e outra com `1` que inverte o sinal e acende o `LED_PAR` quando `Q0 = 0`."
- **Demonstração rápida:**
  1. Ligue `N2 = 1` (número `4`, par, pois `N0 = 0`) e clique no `CLK` -> `LED_PAR` fica aceso (`1`).
  2. Ligue `N0 = 1` também (número `5`, ímpar) e clique no `CLK` -> `LED_IMPAR` acende (`1`) e `LED_PAR` apaga (`0`).
