import numpy as np
from pydub import AudioSegment
import matplotlib.pyplot as plt

def comparar_audios(archivo_original, archivo_normalizado, segundo_a_ver):
    print("Cargando audios para comparación...")
    
    # 1. Cargar ambos audios
    audio_orig = AudioSegment.from_file(archivo_original).set_channels(1)
    audio_norm = AudioSegment.from_file(archivo_normalizado).set_channels(1)
    
    fs = audio_orig.frame_rate
    
    # 2. Convertir a arrays normalizados matemáticamente (-1.0 a 1.0)
    arr_orig = np.array(audio_orig.get_array_of_samples()).astype(np.float32) / 32768.0
    arr_norm = np.array(audio_norm.get_array_of_samples()).astype(np.float32) / 32768.0

    # 3. Ubicar el instante de tiempo exacto
    indice_inicio = int(segundo_a_ver * fs)
    muestras_a_ver = int(0.05 * fs) # Veremos solo 50 milisegundos
    indice_fin = indice_inicio + muestras_a_ver
    
    # Extraer los pedacitos
    porcion_orig = arr_orig[indice_inicio : indice_fin]
    porcion_norm = arr_norm[indice_inicio : indice_fin]
    
    # Crear eje de tiempo en milisegundos
    tiempo_ms = np.linspace(0, 50, num=muestras_a_ver)

    # 4. Dibujar la superposición
    plt.figure(figsize=(10, 5))
    
    # Dibujamos el original (azul transparente)
    plt.plot(tiempo_ms, porcion_orig, color='blue', alpha=0.4, linewidth=2, label='Original')
    
    # Dibujamos el normalizado (rojo sólido)
    plt.plot(tiempo_ms, porcion_norm, color='red', alpha=0.8, linewidth=1.5, label='Normalizado')
    
    plt.title(f"Comparación a los {segundo_a_ver} segundos (Ventana de 50ms)")
    plt.xlabel("Tiempo (milisegundos)")
    plt.ylabel("Amplitud (-1.0 a 1.0)")
    plt.axhline(0, color='black', linewidth=1)
    plt.legend()
    plt.grid(True)
    
    # Fijamos los límites para no perder la perspectiva del volumen máximo
    plt.ylim(-1.1, 1.1)
    plt.show()

# --- EJECUCIÓN ---
# Asegúrate de tener los dos archivos en la misma carpeta
archivo_1 = "/home/david/audios_crudos/prueba9.mp4"
archivo_2 = "/home/david/audios_listos/prueba9_normalizado.wav"

# Cambia este número para inspeccionar distintas partes de la canción (ej. un coro fuerte o una intro suave)
instante_en_segundos = 3.0 

comparar_audios(archivo_1, archivo_2, instante_en_segundos)