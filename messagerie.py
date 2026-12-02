from flask import Flask, request
import json
import os
from pathlib import Path
from datetime import datetime

FICHIER = "/var/data/messages.json"

def enregistrer_message(message):
    messages = []
    
    if os.path.exits(FICHIER):
    with open(FICHIER, "r", encoding="utf-8") as f:
        messages = json.load(f)

    messages.append(message)

    with open(FICHIER, "w" encoding="utf-8") as f:
        json.dump(messages, f, ensure_ascii=False, indent=4)
app = Flask(__name__) 
dossier = Path(__file__).parent

@app.route("/", methods=["GET", "POST"])
def messagerie():
    expediteur = request.args.get("email", "")
    
    with open(dossier / "utilisateurs.json", encoding="utf-8") as f:
        utilisateurs = json.load(f)
        
    if request.method == "POST":
        destinataire = request.form["destinataire"]
        message = request.form["message"]
        
        fichier = dossier / "messages.json"
        if fichier.exists():
            with open(fichier, encoding="utf-8") as f:
                messages = json.load(f)
        else:
            messages = []
            
        messages = messages + [{
            "expediteur": expediteur,
            "destinataire": destinataire,
            "message": message, 
            "date": datetime.now().strftime("%d-%m-%Y %H:%M:%S")
        }]
        
        with open(fichier, "w", encoding="utf-8") as f:
            json.dump(messages, f, indent=4, ensure_ascii=False)
        print("Message enregistre :", expediteur, "_>", destinataire, "|", message, "|", messages[-1]["date"])
        return "Message enregistre"
    fichier = dossier / "messages.json"
    
    if fichier.exists():
        with open(fichier, "r", encoding="utf-8") as f:
            messages = json.load(f)
            
    else:
        messages = []
        
    conversation = [
        n for m in messages
        if m["expediteur"] == expediteur
        or m["destinataire"] == expediteur
    ]
    
    affichage = ""
    
    for m in conversation:
        affichage += f'<p><b>{m["expediteur"]}</b> a {m["destinataire"]} : {m["message"]} <small>{m.get("date", "")}</small></p>'
    choix = "".join(
        f'<option value="{u["email"]}">{u["email"]}</option>'
        for u in utilisateurs if u["email"] != expediteur
        
    )
    
    return f"""
    <h3>Vapvap</h3>
    <a href=https://monprojet2-2.onrender.com/home.php class="maison">H</a>
    <h2>Messagerie</h2>
    
       <div>
    {affichage}
    </div>
    <form method="post">
        <select name="destinataire">{choix}</select>
        <br><br>
        <textarea name="message" required></textarea>
        <br><br>
        <button type="submit">Envoyer</button>
    </form>
    {affichage}
    </div>
    """
import os  
from supabase import create_client

url = os.getenv ("SUPABASE_URL")
key = os.getenv ("SUPABASE_KEY")
supabase = create_client(url ,key)
test = supabase.table("messages").select("*").limit(1) .execute()
print("Connexion Supabase OK")
print(test.data)

app.run(host="0.0.0.0", port=int(os.environ.get("PORT", 5001)))
