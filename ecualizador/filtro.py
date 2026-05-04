import os
import subprocess

def procesar_audio_flota(ruta_entrada, ruta_salida_final):
    """
    Procesamiento de audio extremo por hardware (FFmpeg puro).
    Usa mínima RAM y evita fugas de memoria en la Raspberry Pi.
    """
    print(f"\n--- Procesando: {os.path.basename(ruta_entrada)} ---")
    
    # Archivo temporal en la misma carpeta de salida para evitar cruces de directorios
    ruta_temp = os.path.join(os.path.dirname(ruta_salida_final), "temp_procesado.wav")
    
    try:
        # ==========================================
        # FASE 1: MONO + EQ (80Hz) + COMPRESOR 
        # ==========================================
        print("1/2 Preparando: Mono, Filtro 80Hz y Compresión...")
        
        filtros_audio = "highpass=f=80,acompressor=threshold=-15dB:ratio=10:attack=5:release=50"
        
        comando_fase1 = [
            "ffmpeg", "-y", "-i", ruta_entrada,
            "-ac", "1", 
            "-af", filtros_audio,
            ruta_temp
        ]
        
        resultado_fase1 = subprocess.run(comando_fase1, check=True, capture_output=True, text=True)
        
        # ==========================================
        # FASE 2: NORMALIZACIÓN LUFS
        # ==========================================
        print("2/2 Estandarizando: Llevando a -14 LUFS...")
        
        comando_fase2 = [
            "ffmpeg-normalize", ruta_temp,
            "-o", ruta_salida_final,
            "-nt", "ebu",
            "-t", "-23",
            "-ext", "wav",
            "-f" # Fuerza sobreescritura
        ]
        
        resultado_fase2 = subprocess.run(comando_fase2, check=True, capture_output=True, text=True)
        
        # ==========================================
        # LIMPIEZA
        # ==========================================
        print("Limpieza de temporales...")
        if os.path.exists(ruta_temp):
            os.remove(ruta_temp)
            
        print(f"¡ÉXITO! -> {os.path.basename(ruta_salida_final)}")
        
    except subprocess.CalledProcessError as e:
        print(f"ERROR procesando {ruta_entrada}: Fallo en el motor FFmpeg.")
        print(f"Comando: {' '.join(e.cmd)}")
        if e.stdout:
            print(f"Salida: {e.stdout.strip()}")
        if e.stderr:
            print(f"Error: {e.stderr.strip()}")
        if os.path.exists(ruta_temp):
            os.remove(ruta_temp)
    except Exception as e:
        print(f"ERROR inesperado en {ruta_entrada}: {e}")
        if os.path.exists(ruta_temp):
            os.remove(ruta_temp)

# ==========================================
# RUTINA DE EJECUCIÓN POR LOTES
# ==========================================
if __name__ == "__main__":
    # Tus rutas absolutas perfectas para el entorno Linux
    carpeta_descargas = "/home/david/audios_crudos"
    carpeta_reproductor = "/home/david/audios_listos"

    print("Verificando directorios...")
    if not os.path.exists(carpeta_descargas):
        os.makedirs(carpeta_descargas)
        print(f"-> Se creó la carpeta '{carpeta_descargas}'. Mete ahí tus audios de prueba.")
        
    if not os.path.exists(carpeta_reproductor):
        os.makedirs(carpeta_reproductor)

    archivos_procesados = 0

    for archivo in os.listdir(carpeta_descargas):
        if archivo.lower().endswith((".mp3", ".wav", ".m4a", ".mp4")):
            ruta_in = os.path.join(carpeta_descargas, archivo)
            nombre_sin_ext = os.path.splitext(archivo)[0]
            ruta_out = os.path.join(carpeta_reproductor, f"{nombre_sin_ext}.wav")
            
            procesar_audio_flota(ruta_in, ruta_out)
            archivos_procesados += 1

    if archivos_procesados == 0:
        print(f"No se encontraron audios nuevos en la carpeta '{carpeta_descargas}'.")
    else:
        print(f"\nProceso finalizado. Se prepararon {archivos_procesados} archivos para el reproductor sin gastar RAM extra.")