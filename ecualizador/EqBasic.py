from pydub import AudioSegment
import numpy as np

# 1. Cargar el archivo
ruta_archivo = "/home/david/audios_listos/prueba_normalizado.wav"
audio = AudioSegment.from_file(ruta_archivo)

# 2. Convertir a Mono (Crucial para tu sistema)
# Un bus no necesita sonido envolvente o estéreo. Al pasarlo a Mono (1 canal),
# reduces a la mitad la cantidad de números a procesar, ahorrando CPU y RAM.
audio = audio.set_channels(1)

# 3. Obtener la Frecuencia de Muestreo (fs)
# Necesitas este número (ej. 44100) para decirle al ecualizador 
# a qué velocidad van los datos.
fs = audio.frame_rate

# 4. Extraer la onda en forma de Array
# Esto saca los datos en formato entero de 16 bits (-32768 a +32767)
array_crudo = np.array(audio.get_array_of_samples())

# 5. Normalizar para matemáticas (Recomendado)
# A los filtros matemáticos (SciPy) les gustan los decimales entre -1.0 y 1.0.
# Dividimos todo el array entre el valor máximo de 16 bits.
onda_lista = array_crudo.astype(np.float32) / 32768.0

print(f"Frecuencia de Muestreo: {fs} Hz")
print(f"Total de números en la lista: {len(onda_lista)}")
print(f"Los primeros 5 milisegundos de la onda se ven así:\n{onda_lista[:5]}")