import os
import subprocess

def estandarizar_carpeta(carpeta_entrada, carpeta_salida):
    print(f"Iniciando estandarización de archivos en: {carpeta_entrada}")
    
    # Crear la carpeta de salida si no existe
    if not os.path.exists(carpeta_salida):
        os.makedirs(carpeta_salida)

    # Recorrer todos los archivos en la carpeta de entrada
    for archivo in os.listdir(carpeta_entrada):
        if archivo.endswith((".mp3", ".wav", ".m4a", ".mp4")):
            ruta_in = os.path.join(carpeta_entrada, archivo)
            # Cambiamos la extensión a .wav para que simpleaudio lo pueda leer directo
            nombre_sin_ext = os.path.splitext(archivo)[0]
            ruta_out = os.path.join(carpeta_salida, f"{nombre_sin_ext}_normalizado.wav")
            
            print(f"\nProcesando: {archivo}...")
            
            # Comando mágico de FFmpeg Normalize (EBU R128 LUFS)
            # -t -14: Nivel objetivo fuerte para vehículos
            # -ext wav: Forzamos salida a WAV de 16 bits
            comando = [
                "ffmpeg-normalize", ruta_in,
                "-o", ruta_out,
                "-nt", "ebu",
                "-t", "-23",
                "-ext", "wav"
            ]
            
            try:
                # Ejecutamos el comando y capturamos la salida en caso de error
                subprocess.run(comando, check=True, capture_output=True, text=True)
                print(f"Éxito -> {ruta_out}")
            except subprocess.CalledProcessError as e:
                print(f"Error al procesar el archivo {archivo}.")
                print(f"Comando: {' '.join(comando)}")
                if e.stdout:
                    print(f"Salida: {e.stdout.strip()}")
                if e.stderr:
                    print(f"Error: {e.stderr.strip()}")

# --- EJECUCIÓN ---
# Crea estas dos carpetas en la misma ruta que tu script
carpeta_origen = "/home/david/audios_crudos"
carpeta_destino = "/home/david/audios_listos"

estandarizar_carpeta(carpeta_origen, carpeta_destino)
print("\n¡Proceso de normalización LUFS finalizado!")