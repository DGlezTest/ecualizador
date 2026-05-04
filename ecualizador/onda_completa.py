import numpy as np
from pydub import AudioSegment
import matplotlib.pyplot as plt

def graficar_onda_completa(ruta_archivo):
    print(f"Cargando el archivo completo: {ruta_archivo}...")
    
    # 1. Cargar el audio
    audio = AudioSegment.from_file(ruta_archivo).set_channels(1)
    fs = audio.frame_rate
    datos_crudos = np.array(audio.get_array_of_samples())
    
    # Normalizar a la escala de -1.0 a 1.0
    onda = datos_crudos.astype(np.float32) / 32768.0 
    
    total_muestras = len(onda)
    duracion_segundos = total_muestras / fs
    duracion_minutos = duracion_segundos / 60.0
    
    print(f"Duración: {duracion_minutos:.2f} minutos ({total_muestras} muestras totales)")

    # 2. El Truco de Rendimiento (Reducción de puntos)
    # Calculamos un "salto" para graficar un máximo de 50,000 puntos.
    # Esto mantiene la gráfica súper fluida.
    puntos_maximos = 50000
    salto = max(1, total_muestras // puntos_maximos) 
    
    # Extraemos 1 muestra por cada 'salto'
    onda_visual = onda[::salto]
    
    # 3. Crear el eje de tiempo correcto
    # linspace crea los puntos de tiempo equitativos desde 0 hasta el final
    tiempo_minutos_eje = np.linspace(0, duracion_minutos, num=len(onda_visual))

    print("Generando la gráfica...")
    
    # 4. Dibujar
    plt.figure(figsize=(12, 4))
    
    # Usamos un color púrpura con algo de transparencia (alpha) para que se vea bien
    plt.plot(tiempo_minutos_eje, onda_visual, color='purple', alpha=0.8)
    
    plt.title(f"Forma de onda completa: {ruta_archivo}")
    plt.xlabel("Tiempo (Minutos)")
    plt.ylabel("Amplitud (-1.0 a 1.0)")
    plt.grid(True)
    plt.axhline(0, color='black', linewidth=1) # Línea central de silencio
    
    # Forzamos los límites del eje Y para que siempre muestre la escala completa
    plt.ylim(-1.1, 1.1) 
    
    # Esto ajusta los márgenes automáticamente para que no se corte el texto
    plt.tight_layout() 
    plt.show()

# --- EJECUCIÓN ---
mi_archivo_antes= "/home/david/audios_crudos/prueba.mp4" # Cambia esto por el nombre de tu archivo original
mi_archivo = "/home/david/audios_listos/prueba_normalizado.wav" # Asegúrate de poner el nombre de un archivo que tengas
graficar_onda_completa(mi_archivo)
graficar_onda_completa(mi_archivo_antes)