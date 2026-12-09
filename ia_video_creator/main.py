import os
import google.generativeai as genai
from elevenlabs.client import ElevenLabs
from datetime import datetime

# Configuration des APIs
genai.configure(api_key=os.environ["GOOGLE_API_KEY"])

# Chemins des répertoires
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
SCRIPTS_DIR = os.path.join(BASE_DIR, "outputs", "scripts")
AUDIO_DIR = os.path.join(BASE_DIR, "outputs", "audio")

def generate_script(topic):
    # Utilisation du modèle ultra-récent recommandé par l'API
    model = genai.GenerativeModel('gemini-3.5-flash-lite')
    
    prompt = f"""
    Écris un script ultra-captivant de 30 secondes pour un TikTok/Reels sur le sujet suivant : {topic}.
    Le script doit commencer par un 'hook' (accroche) puissant pour arrêter le scroll.
    Ne dépasse pas 75 mots. Retourne uniquement le texte du script.
    """
    
    response = model.generate_content(prompt)
    script_text = response.text
    
    # Sauvegarde du script
    timestamp = datetime.now().strftime("%Y%m%d_%H%M%S")
    filename = os.path.join(SCRIPTS_DIR, f"script_{timestamp}.txt")
    with open(filename, "w", encoding="utf-8") as f:
        f.write(script_text)
    
    print(f"Script sauvegardé dans {filename}")
    return script_text, filename

def generate_audio(text, script_filename):
    client = ElevenLabs()
    
    # Utilisation d'un ID de voix connu et stable
    audio_generator = client.text_to_speech.convert(
        text=text,
        voice_id="pNInz6obpgDQGcFmaJgB", # Adam (Voix pré-faite, souvent OK pour les comptes gratuits)

        model_id="eleven_multilingual_v2"
    )
    
    # Nom du fichier basé sur le nom du script
    base_name = os.path.basename(script_filename).replace("script_", "").replace(".txt", "")
    output_filename = os.path.join(AUDIO_DIR, f"audio_{base_name}.mp3")
    
    # Sauvegarde du fichier
    with open(output_filename, "wb") as f:
        for chunk in audio_generator:
            f.write(chunk)
    
    print(f"Audio sauvegardé dans {output_filename}")

if __name__ == "__main__":
    sujet = input("Quel est le sujet de votre vidéo ? ")
    print("Génération du script avec Gemini (gemini-pro)...")
    script, script_path = generate_script(sujet)
    print(f"\n--- Script généré ---\n{script}\n---------------------\n")
    
    print("Génération de l'audio avec ElevenLabs...")
    generate_audio(script, script_path)
