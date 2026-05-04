# Ecualizador

Este proyecto agrupa los scripts de procesamiento de audio en una carpeta llamada `ecualizador`.

## Contenido

- `EqBasic.py` - carga un audio normalizado y convierte a mono.
- `Impot_Audio.py` - convierte archivos de audio a arrays NumPy y los normaliza.
- `normalizador_masivo.py` - normaliza múltiples archivos a WAV usando `ffmpeg-normalize`.
- `filtro.py` - procesa audio en dos fases: filtro y normalización LUFS.
- `onda_completa.py` - grafica la forma de onda completa de un audio.
- `prueba_volumen.py` - prueba cambios de volumen y guarda resultados.
- `comparador.py` - compara visualmente audio original y normalizado.

## Requisitos

```bash
pip install -r ecualizador/requirements.txt
```

Además necesitas `ffmpeg` instalado en el sistema:

```bash
sudo apt update
sudo apt install ffmpeg
```

## Inicializar Git

```bash
cd /home/david
git init
git add .
git commit -m "Init ecualizador project"
```

## Subir a GitHub

1. Crea un repositorio en GitHub.
2. Añade el remoto:
   
   ```bash
git remote add origin git@github.com:TU_USUARIO/TU_REPO.git
```

3. Empuja el branch principal:

   ```bash
git push -u origin main
```
