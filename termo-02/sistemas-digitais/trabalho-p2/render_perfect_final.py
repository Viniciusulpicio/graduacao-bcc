import os, subprocess
from PIL import Image, ImageDraw, ImageFont

WORK = '/tmp/p2_work'
os.makedirs(WORK, exist_ok=True)

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
VID_DIR = os.path.join(BASE_DIR, 'trabalho_p2_vinicius_sulpicio', 'videos') if os.path.exists(os.path.join(BASE_DIR, 'trabalho_p2_vinicius_sulpicio', 'videos')) else os.path.join(BASE_DIR, 'videos')
OUT_WITH_SUBS = os.path.join(BASE_DIR, 'trabalho_p2_final.mp4')
OUT_NO_SUBS = os.path.join(BASE_DIR, 'trabalho_p2_sem_legendas.mp4')

W, H = 1280, 720
font_badge = ImageFont.truetype('/usr/share/fonts/liberation/LiberationSans-Bold.ttf', 20)
font_title = ImageFont.truetype('/usr/share/fonts/liberation/LiberationSans-Bold.ttf', 40)
font_sub = ImageFont.truetype('/usr/share/fonts/liberation/LiberationSans-Regular.ttf', 24)
font_info = ImageFont.truetype('/usr/share/fonts/liberation/LiberationSans-Bold.ttf', 24)
font_prof = ImageFont.truetype('/usr/share/fonts/liberation/LiberationSans-Regular.ttf', 22)
font_tag = ImageFont.truetype('/usr/share/fonts/liberation/LiberationSans-Bold.ttf', 18)

# 1. Create Intro Card
img_intro = Image.new('RGB', (W, H), color='#0B132B')
draw = ImageDraw.Draw(img_intro)
draw.rectangle([30, 30, W-30, H-30], outline='#1C2541', width=3)
draw.rectangle([36, 36, W-36, H-36], outline='#3A506B', width=1)
draw.rectangle([W//2 - 220, 70, W//2 + 220, 110], fill='#1C2541', outline='#00B4D8', width=2)
draw.text((W//2, 90), 'UNIMAR — CIÊNCIA DA COMPUTAÇÃO', fill='#00B4D8', font=font_badge, anchor='mm')
draw.text((W//2, 210), 'SISTEMAS DIGITAIS', fill='#FFFFFF', font=font_title, anchor='mm')
draw.text((W//2, 270), 'Trabalho Final (P2) — Circuitos e Simulação Logisim', fill='#90E0EF', font=font_sub, anchor='mm')
draw.rounded_rectangle([W//2 - 380, 350, W//2 + 380, 520], radius=15, fill='#1C2541', outline='#48CAE4', width=2)
draw.text((W//2, 395), 'Aluno: Vinicius Lima Sulpicio', fill='#FFFFFF', font=font_info, anchor='mm')
draw.text((W//2, 435), 'RA: 2213125  |  Turma: B', fill='#48CAE4', font=font_info, anchor='mm')
draw.text((W//2, 475), 'Professor: Cesar Giacomini Penteado', fill='#CAF0F8', font=font_prof, anchor='mm')
draw.text((W//2, 630), 'Apresentação dos 6 Circuitos Desenvolvidos', fill='#6C757D', font=font_prof, anchor='mm')
img_intro.save(f'{WORK}/card_intro.png')

# 2. Create Transition Cards
cards = [
    ('card_tema1.png', 'TEMA 1 (OBRIGATÓRIO)', 'Contador de RA com Displays de 7 Segmentos', 'RA: 2213125 | 7 Contadores CI 7490 (FF J-K) + Decodificadores CI 7447'),
    ('card_tema3.png', 'TEMA 3', 'Gerador de Paridade de 4 Bits', '4 Flip-Flops D + Árvore de Portas XOR + Inversor NOT'),
    ('card_tema4.png', 'TEMA 4', 'Sistema de Senha Binária de 8 Bits', 'Senha: 10100101 | 8 Flip-Flops D + Porta AND de 8 Entradas'),
    ('card_tema7.png', 'TEMA 7', 'Somador-Subtrator de 4 Bits', '4 Somadores Completos em Cascata + Controle por Complemento de 2'),
    ('card_tema8.png', 'TEMA 8', 'Detetor de Igualdade de 8 Bits', 'Comparação A0..A7 com B0..B7 | 8 Portas XNOR + Porta AND'),
    ('card_tema10.png', 'TEMA 10 (EXTRA)', 'Detetor de Pares e Ímpares de 8 Bits', '8 Flip-Flops D + Verificação do LSB (N0) com Portas XOR'),
    ('card_outro.png', 'CONCLUSÃO DO TRABALHO', 'Sistemas Digitais — Trabalho Final P2', 'Aluno: Vinicius Lima Sulpicio | RA: 2213125 | UNIMAR'),
]

for filename, tag, title, desc in cards:
    img = Image.new('RGB', (W, H), color='#0B132B')
    d = ImageDraw.Draw(img)
    d.rectangle([30, 30, W-30, H-30], outline='#1C2541', width=3)
    d.rectangle([36, 36, W-36, H-36], outline='#3A506B', width=1)
    d.rounded_rectangle([W//2 - 200, 160, W//2 + 200, 205], radius=10, fill='#1C2541', outline='#00B4D8', width=2)
    d.text((W//2, 182), tag, fill='#00B4D8', font=font_tag, anchor='mm')
    d.text((W//2, 310), title, fill='#FFFFFF', font=font_title, anchor='mm')
    d.rounded_rectangle([W//2 - 420, 390, W//2 + 420, 480], radius=12, fill='#1C2541', outline='#48CAE4', width=2)
    d.text((W//2, 435), desc, fill='#CAF0F8', font=font_sub, anchor='mm')
    d.text((W//2, 620), 'Logisim Circuit Simulation | Ciência da Computação - UNIMAR', fill='#5C677D', font=font_badge, anchor='mm')
    img.save(f'{WORK}/{filename}')

# 3. Create Accurate Subtitles
ASS_HEADER = """[Script Info]
ScriptType: v4.00+
PlayResX: 1280
PlayResY: 720
ScaledBorderAndShadow: yes

[V4+ Styles]
Format: Name, Fontname, Fontsize, PrimaryColour, SecondaryColour, OutlineColour, BackColour, Bold, Italic, Underline, StrikeOut, ScaleX, ScaleY, Spacing, Angle, BorderStyle, Outline, Shadow, Alignment, MarginL, MarginR, MarginV, Encoding
Style: Default,Liberation Sans,21,&H00FFFFFF,&H000000FF,&H000B132B,&H90000000,-1,0,0,0,100,100,0,0,1,2.2,1.2,2,40,40,30,1

[Events]
Format: Layer, Start, End, Style, Name, MarginL, MarginR, MarginV, Effect, Text
"""

SUBS = {
    "2026-11-25_20-50-37.mp4": [
        ("0:00:01.20", "0:00:07.50", "Olá professor Cesar, meu nome é Vinicius Lima Sulpicio,\\Nmeu RA é 2213125, da turma B de Ciência da Computação."),
        ("0:00:07.80", "0:00:14.80", "Apresentando o Tema 1 da P2 de Sistemas Digitais:\\No contador digital que exibe meu RA em 7 displays."),
        ("0:00:15.10", "0:00:19.00", "Seguindo os slides de aula,\\No circuito foi montado sem blocos prontos."),
        ("0:00:19.10", "0:00:28.80", "Cada um dos 7 blocos tem, primeiro, o contador CI 7490\\N(o bloco de baixo, com 4 Flip-Flops J-K)..."),
        ("0:00:28.90", "0:00:34.50", "...divididos em mod-2 e mod-5,\\Ngerando a contagem binária BCD."),
        ("0:00:34.60", "0:00:41.50", "E o segundo é o decodificador CI 7447,\\Nimplementado com as equações canônicas..."),
        ("0:00:41.60", "0:00:48.00", "...de portas AND, OR e NOT dos slides da Aula 8,\\Nconvertendo BCD para os segmentos de A até G."),
        ("0:00:48.10", "0:00:54.00", "Para travar em cada display o número do meu RA,\\Nusei as portas inversoras do CI 7404..."),
        ("0:00:54.10", "0:00:58.50", "...e as portas NAND de 4 entradas do CI 7420."),
        ("0:00:58.60", "0:01:04.50", "Quando o contador atinge o valor alvo,\\Na saída vai para o nível lógico 0."),
        ("0:01:04.60", "0:01:09.50", "Coloquei o limite em cada um e, quando ele atinge,\\Nele vai para 0 e bloqueia a passagem do clock."),
        ("0:01:09.60", "0:01:16.20", "Mesmo que continuem os pulsos,\\Nao atingir o limite nada mais acontece."),
        ("0:01:16.30", "0:01:22.40", "Demonstrando aqui: no primeiro pulso ele vai para 1,\\N(nenhum dígito meu é 1), depois 2..."),
        ("0:01:22.50", "0:01:29.00", "...e assim ele vai travando sucessivamente,\\Naté formar meu RA: 2, 2, 1, 3, 1, 2, 5."),
        ("0:01:29.10", "0:01:33.80", "Quando formou, posso continuar dando pulsos infinitos\\Nque o circuito permanece travado."),
    ],
    "tema2.mp4": [
        ("0:00:00.00", "0:00:03.50", "Este é o Tema 3: Gerador de Paridade de 4 bits\\nutilizando Flip-Flops."),
        ("0:00:04.00", "0:00:08.50", "Temos o Clock e as 4 entradas:\\nD0, D1, D2 e D3."),
        ("0:00:09.00", "0:00:14.00", "Elas estão ligadas a 4 Flip-Flops D que\\nregistram a palavra no pulso de Clock."),
        ("0:00:14.50", "0:00:20.00", "Na saída dos Flip-Flops temos 3 portas XOR\\nque calculam o bit de paridade."),
        ("0:00:20.50", "0:00:25.50", "A última porta XOR define se é par ou ímpar."),
        ("0:00:26.00", "0:00:31.00", "Com tudo zero (0000):\\nLED_Paridade_Par apaga e Ímpar acende."),
        ("0:00:31.50", "0:00:38.00", "Ligando D0=1 e pulsando o Clock:\\nLED_Paridade_Par acende."),
        ("0:00:38.50", "0:00:46.00", "Ligando mais um bit e pulsando o Clock:\\nele inverte novamente, acendendo o Ímpar."),
        ("0:00:46.50", "0:00:52.00", "Demonstrando a alternância correta da paridade."),
    ],
    "tema3.mp4": [
        ("0:00:00.50", "0:00:04.00", "Este é o Tema 4: Sistema de Senha Binária\\nde 8 bits."),
        ("0:00:04.50", "0:00:10.00", "A senha predefinida no circuito é\\n1 0 1 0 0 1 0 1 (S0 a S7)."),
        ("0:00:10.50", "0:00:15.50", "Os 8 bits passam pelos 8 Flip-Flops D\\nno pulso do Clock."),
        ("0:00:16.00", "0:00:21.00", "Na saída usamos uma porta AND de 8 entradas\\npara validar a senha."),
        ("0:00:21.50", "0:00:27.50", "O LED de acesso só acende dependendo\\ndo que for colocado na entrada."),
        ("0:00:28.00", "0:00:34.00", "Digitando a senha correta:\\n1 0 1 0 0 1 0 1."),
        ("0:00:34.50", "0:00:40.00", "Dando o pulso no Clock:\\no LED_ACESSO acende com sucesso!"),
        ("0:00:40.50", "0:00:47.50", "Nos bits que valem 0 usamos portas NOT,\\npara que chegue nível 1 na porta AND."),
        ("0:00:48.00", "0:00:55.00", "Se qualquer bit for alterado,\\na porta AND bloqueia e o LED apaga."),
        ("0:00:55.50", "0:01:02.00", "Somente a combinação exata da senha\\npermite o acesso."),
    ],
    "tema4.mp4": [
        ("0:00:00.50", "0:00:04.50", "Este é o Tema 7: Somador-Subtrator\\nde 4 bits."),
        ("0:00:05.00", "0:00:10.50", "Opera sobre as entradas A0..A3 e B0..B3\\ncom 4 somadores completos em cascata."),
        ("0:00:11.00", "0:00:16.50", "O vai-um (Cout) desce para o Cin do próximo estágio\\nem forma de cascata."),
        ("0:00:17.00", "0:00:23.00", "O pino Modo_Sub no topo controla a operação:\\n0 para soma e 1 para subtração."),
        ("0:00:23.50", "0:00:29.50", "Com Modo_Sub=1, as portas XOR invertem os bits de B\\ne o Cin recebe 1 (Complemento de 2)."),
        ("0:00:30.00", "0:00:34.00", "Assim o circuito calcula A - B."),
        ("0:00:34.50", "0:00:41.00", "Teste de soma (5 + 3):\\nLigando A=5 (0101) e B=3 (0011)."),
        ("0:00:41.50", "0:00:49.00", "Resultado: S = 1000 em binário, que vale 8.\\nSoma correta!"),
        ("0:00:49.50", "0:00:56.00", "Agora subtração (5 - 3):\\nAtivando o pino Modo_Sub."),
        ("0:00:56.50", "0:01:03.00", "Resultado muda para 0010 em binário, que vale 2.\\nSubtração calculada com sucesso!"),
    ],
    "tema5.mp4": [
        ("0:00:00.50", "0:00:04.50", "Este é o Tema 8: Detetor de Igualdade\\nde 8 bits."),
        ("0:00:05.00", "0:00:10.50", "Compara palavra A (A0..A7) com palavra B (B0..B7)\\nusando Flip-Flops D."),
        ("0:00:11.00", "0:00:16.50", "No pulso do Clock, cada par entra em portas XNOR\\nque retornam 1 se os bits forem iguais."),
        ("0:00:17.00", "0:00:22.50", "As 8 saídas vão para uma porta AND de 8 entradas."),
        ("0:00:23.00", "0:00:28.00", "Se qualquer par for diferente,\\na porta AND bloqueia e o LED apaga."),
        ("0:00:28.50", "0:00:35.00", "Com todos iguais (A=0 e B=0), o LED acende.\\nSe mudarmos A0=1, o LED apaga."),
        ("0:00:35.50", "0:00:43.00", "Ao igualar B0=1 no Clock, o LED volta a acender."),
        ("0:00:43.50", "0:00:50.00", "Testando com todas as entradas ligadas:\\no LED_IGUAIS permanece aceso."),
        ("0:00:50.50", "0:00:56.00", "Ao desativar qualquer bit, o LED apaga na hora."),
    ],
    "tema6.mp4": [
        ("0:00:00.50", "0:00:04.50", "Este é o Tema 10: Detetor de Pares e Ímpares\\nde 8 bits."),
        ("0:00:05.00", "0:00:10.50", "Os 8 bits N0..N7 entram em 8 Flip-Flops D\\nacionados pelo Clock."),
        ("0:00:11.00", "0:00:18.00", "Em binário, os pesos de N1 a N7\\nsão todos números pares: 2, 4, 8, 16, 32, 64, 128."),
        ("0:00:18.50", "0:00:24.00", "Portanto, apenas o bit menos significativo (N0, peso 1)\\ndefine se o número é par ou ímpar."),
        ("0:00:24.50", "0:00:31.00", "A saída de N0 passa por portas XOR\\npara acionar o LED_PAR ou o LED_IMPAR."),
        ("0:00:31.50", "0:00:38.00", "Testando N2=1 (número 4):\\nLED_PAR acende verde."),
        ("0:00:38.50", "0:00:46.00", "Ligando N0=1 (4 + 1 = 5, ímpar):\\no LED_IMPAR acende vermelho."),
        ("0:00:46.50", "0:00:52.00", "Demonstrando o funcionamento correto do circuito."),
    ]
}

for fname, events in SUBS.items():
    dialogues = [f"Dialogue: 0,{st},{et},Default,,0,0,0,,{text}" for st, et, text in events]
    with open(f"{WORK}/{fname}.ass", "w", encoding="utf-8") as f:
        f.write(ASS_HEADER + "\n".join(dialogues) + "\n")

# 4. Render Segments
def make_card_clip(img_name, duration, out_name):
    out_path = f"{WORK}/{out_name}"
    cmd = [
        "ffmpeg", "-y",
        "-loop", "1", "-i", f"{WORK}/{img_name}",
        "-f", "lavfi", "-i", "anullsrc=r=48000:cl=stereo",
        "-t", str(duration),
        "-vf", f"fade=t=in:st=0:d=0.4,fade=t=out:st={duration-0.4}:d=0.4,format=yuv420p",
        "-c:v", "libx264", "-preset", "veryfast", "-b:v", "5M", "-r", "30",
        "-c:a", "aac", "-b:a", "160k",
        out_path
    ]
    subprocess.check_call(cmd)

make_card_clip("card_intro.png", 4.0, "seg_00_intro.mp4")
make_card_clip("card_tema1.png", 3.0, "seg_01_card.mp4")
make_card_clip("card_tema3.png", 3.0, "seg_03_card.mp4")
make_card_clip("card_tema4.png", 3.0, "seg_05_card.mp4")
make_card_clip("card_tema7.png", 3.0, "seg_07_card.mp4")
make_card_clip("card_tema8.png", 3.0, "seg_09_card.mp4")
make_card_clip("card_tema10.png", 3.0, "seg_11_card.mp4")
make_card_clip("card_outro.png", 3.5, "seg_13_outro.mp4")

clips = [
    ("2026-11-25_20-50-37.mp4", 0.0, 94.2, "sub_02_video.mp4", "clean_02_video.mp4"),
    ("tema2.mp4", 1.5, 69.2, "sub_04_video.mp4", "clean_04_video.mp4"),
    ("tema3.mp4", 0.0, 78.5, "sub_06_video.mp4", "clean_06_video.mp4"),
    ("tema4.mp4", 0.0, 100.2, "sub_08_video.mp4", "clean_08_video.mp4"),
    ("tema5.mp4", 0.0, 72.0, "sub_10_video.mp4", "clean_10_video.mp4"),
    ("tema6.mp4", 0.0, 70.0, "sub_12_video.mp4", "clean_12_video.mp4"),
]

for fname, start, end, sub_out, clean_out in clips:
    ass_file = f"{WORK}/{fname}.ass"
    # version with accurate subtitles
    cmd_sub = [
        "ffmpeg", "-y",
        "-ss", str(start), "-to", str(end),
        "-i", f"{VID_DIR}/{fname}",
        "-vf", f"ass={ass_file},format=yuv420p",
        "-af", "loudnorm=I=-16:TP=-1.5:LRA=11,aformat=sample_rates=48000:channel_layouts=stereo",
        "-c:v", "libx264", "-preset", "veryfast", "-b:v", "5M", "-r", "30",
        "-c:a", "aac", "-b:a", "160k",
        f"{WORK}/{sub_out}"
    ]
    subprocess.check_call(cmd_sub)

    # version without subtitles (clean screen)
    cmd_clean = [
        "ffmpeg", "-y",
        "-ss", str(start), "-to", str(end),
        "-i", f"{VID_DIR}/{fname}",
        "-vf", "format=yuv420p",
        "-af", "loudnorm=I=-16:TP=-1.5:LRA=11,aformat=sample_rates=48000:channel_layouts=stereo",
        "-c:v", "libx264", "-preset", "veryfast", "-b:v", "5M", "-r", "30",
        "-c:a", "aac", "-b:a", "160k",
        f"{WORK}/{clean_out}"
    ]
    subprocess.check_call(cmd_clean)

# Concat function
def concat_all(video_files, out_path):
    inputs = []
    for s in video_files:
        inputs.extend(["-i", f"{WORK}/{s}"])
    filter_str = "".join([f"[{i}:v][{i}:a]" for i in range(len(video_files))]) + f"concat=n={len(video_files)}:v=1:a=1[v][a]"
    cmd = [
        "ffmpeg", "-y",
        *inputs,
        "-filter_complex", filter_str,
        "-map", "[v]", "-map", "[a]",
        "-c:v", "libx264", "-preset", "veryfast", "-b:v", "5M", "-r", "30",
        "-c:a", "aac", "-b:a", "160k",
        out_path
    ]
    subprocess.check_call(cmd)

segs_sub = [
    "seg_00_intro.mp4", "seg_01_card.mp4", "sub_02_video.mp4",
    "seg_03_card.mp4", "sub_04_video.mp4", "seg_05_card.mp4", "sub_06_video.mp4",
    "seg_07_card.mp4", "sub_08_video.mp4", "seg_09_card.mp4", "sub_10_video.mp4",
    "seg_11_card.mp4", "sub_12_video.mp4", "seg_13_outro.mp4"
]

segs_clean = [
    "seg_00_intro.mp4", "seg_01_card.mp4", "clean_02_video.mp4",
    "seg_03_card.mp4", "clean_04_video.mp4", "seg_05_card.mp4", "clean_06_video.mp4",
    "seg_07_card.mp4", "clean_08_video.mp4", "seg_09_card.mp4", "clean_10_video.mp4",
    "seg_11_card.mp4", "clean_12_video.mp4", "seg_13_outro.mp4"
]

print("Rendering final video WITH 100% CORRECTED subtitles...")
concat_all(segs_sub, OUT_WITH_SUBS)

print("Rendering final video CLEAN (without subtitles)...")
concat_all(segs_clean, OUT_NO_SUBS)

print("ALL RENDERS COMPLETE!")
