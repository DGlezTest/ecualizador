import numpy as np
from pydub import AudioSegment
import matplotlib.pyplot as plt

def cargar_audio_como_array(ruta_archivo):
    print(f"Cargando {ruta_archivo}...")
    # 1. Cargar y forzar a Mono (1 canal)
    audio = AudioSegment.from_file(ruta_archivo).set_channels(1)
    
    # 2. Extraer datos
    fs = audio.frame_rate
    datos_crudos = np.array(audio.get_array_of_samples())
    
    # 3. Normalizar a formato matemático (-1.0 a 1.0)
    # 32768.0 es el valor máximo para audio de 16 bits
    onda = datos_crudos.astype(np.float32) / 32768.0 
    
    return onda, fs, audio

# --- EJECUCIÓN ---
ruta = "/home/david/audios_listos/cancion1.wav" # <--- Cambia esto por el nombre de tu archivo
onda, fs, audio_original = cargar_audio_como_array(ruta)

print(f"¡Audio cargado con éxito!")
print(f"Frecuencia de muestreo: {fs} Hz")
print(f"Duración: {len(onda) / fs:.2f} segundos")

# --- VISUALIZACIÓN ---
# Vamos a "hacer zoom" y ver solo los primeros 50 milisegundos
# (0.05 segundos * frecuencia de muestreo = cantidad de muestras)
segundo_inicio = 5 # Cambia esto para ver otra parte del audio (en segundos)
indice_inicio = int(segundo_inicio * fs)
muestras_a_ver = int(0.05 * fs) 
porcion_onda = onda[indice_inicio:indice_inicio + muestras_a_ver]

# Crear un eje de tiempo real en milisegundos para la gráfica
tiempo_ms = np.linspace(1, 50, num=muestras_a_ver)

plt.figure(figsize=(10, 4))
plt.plot(tiempo_ms, porcion_onda, color='blue')
plt.title("Muestras de audio")
plt.xlabel("Tiempo (milisegundos)")
plt.ylabel("Amplitud (-1.0 a 1.0)")
plt.grid(True)
plt.axhline(0, color='black', linewidth=1) # Línea central del silencio
plt.show()