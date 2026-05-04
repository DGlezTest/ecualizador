from pydub import AudioSegment

def probar_volumen(ruta_archivo):
    print(f"Cargando {ruta_archivo}...")
    
    # 1. Cargar el audio original
    audio_original = AudioSegment.from_file(ruta_archivo)
    
    # 2. DISMINUIR EL AUDIO (-15 dB)
    # Esto hará que suene como un susurro o música de fondo muy lejana.
    audio_bajo = audio_original - 15
    audio_bajo.export("resultado_bajo.wav", format="wav")
    print("Éxito -> Guardado 'resultado_bajo.wav' (Volumen disminuido)")
    
    # 3. AUMENTAR EL AUDIO (+8 dB)
    # Esto le dará un empuje muy agresivo al volumen.
    audio_fuerte = audio_original + 8
    audio_fuerte.export("resultado_fuerte.wav", format="wav")
    print("Éxito -> Guardado 'resultado_fuerte.wav' (Volumen aumentado)")

# --- EJECUCIÓN ---
# Cambia esto por el nombre de tu archivo de prueba
mi_archivo = "/home/david/audios_listos/prueba_normalizado.wav" 
probar_volumen(mi_archivo)
print("¡Pruebas terminadas! Revisa tu carpeta y escucha los dos archivos .wav")