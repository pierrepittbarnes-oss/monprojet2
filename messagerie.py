from flask import Flask, request
import psycopg2
import json
import os

DATABASE_URL = os.environ.get("postgresql://vapvap_user:XCvUp1iOPaOCWJhvf6hgdWee3Nq7J5go@dpg-dcq5fhd9el5s73ft99tg-a/vapvap")
conn = psycopg2.connect("postgresql://vapvap_user:XCvUp1iOPaOCWJhvf6hgdWee3Nq7J5go@dpg-dcq5fhd9el5s73ft99tg-a/vapvap")
print("vapvap connecté à PostgreSQL")
      
from pathlib import Path
from datetime import datetime

def enregistrer_message(message):
    with conn.cursor() as cur:
        cur.execute("""
            INSERT INTO messages
            (expediteur, destinataire, message)

            VALUES (%s, %s, %s)
        """, (
            message["expediteur"],
            message["destinataire"],
            message["message"]
        ))

      
    conn.commit()
    return "Message enregistré"

        if os.path.exists(FICHIER):
                with open(FICHIER, "r", encoding="utf-8") as f:
                    messages = json.load(f)

        messages.append(message)
        with open(FICHIER, "w", encoding="utf-8") as f:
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
        
        fichier = dossier / "message.json"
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
enregistrer_message(messages[-1])
        
        with open(fichier, "w", encoding="utf-8") as f:
            json.dump(messages, f, indent=4, ensure_ascii=False)
        print("Message enregistre :", expediteur, "_>", destinataire, "|", message, "|", messages[-1]["date"])
        return "Message enregistre"
    fichier = dossier / "message.json"
    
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

app.run(host="0.0.0.0", port=int(os.environ.get("PORT", 5000)))
