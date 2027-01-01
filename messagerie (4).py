import os

import psycopg2
from psycopg2.extras import RealDictCursor
from flask import Flask, jsonify, request

app = Flask(__name__)
DATABASE_URL = os.environ.get("https://dashboard.render.com/d/dpg-dcq5fhd9el5s73ft99tg-a#:~:text=postgresql%3A//vapvap_user%3AXCvUp1iOPaOCWJhvf6hgdWee3Nq7J5go%40dpg%2Ddcq5fhd9el5s73ft99tg%2Da/vapvap")


def get_connection():
    if not DATABASE_URL:
        raise RuntimeError("La variable DATABASE_URL n'est pas configuree sur Render.")
    return psycopg2.connect(https://dashboard.render.com/d/dpg-dcq5fhd9el5s73ft99tg-a#:~:text=postgresql%3A//vapvap_user%3AXCvUp1iOPaOCWJhvf6hgdWee3Nq7J5go%40dpg%2Ddcq5fhd9el5s73ft99tg%2Da/vapvap, sslmode="require")


@app.route("/", methods=["GET"])
def accueil():
    return jsonify({
        "service": "Vapvap messagerie",
        "etat": "en ligne",
        "routes": ["/utilisateurs?q=nom", "/envoyer", "/messages"]
    })


@app.route("/utilisateurs", methods=["GET"])
def rechercher_utilisateurs():
    """Recherche dans la table utilisateur par nom ou email."""
    recherche = request.args.get("q", "").strip()

    if not recherche:
        return jsonify({"erreur": "Ajoute un terme de recherche avec ?q=nom"}), 400

    try:
        with get_connection() as conn:
            with conn.cursor(cursor_factory=RealDictCursor) as cur:
                cur.execute(
                    """
                    SELECT id, nom, email
                    FROM utilisateur
                    WHERE nom ILIKE %s OR email ILIKE %s
                    ORDER BY nom ASC
                    LIMIT 30;
                    """,
                    (f"%{recherche}%", f"%{recherche}%")
                )
                utilisateurs = cur.fetchall()

        return jsonify([dict(utilisateur) for utilisateur in utilisateurs])

    except Exception as erreur:
        app.logger.exception("Erreur pendant la recherche des utilisateurs")
        return jsonify({"erreur": str(erreur)}), 500


@app.route("/envoyer", methods=["POST"])
def envoyer_message():
    donnees = request.get_json(silent=True) or {}

    expediteur = donnees.get("expediteur")
    destinataire = donnees.get("destinataire")
    message = donnees.get("message")

    if not all(
        isinstance(valeur, str) and valeur.strip()
        for valeur in (expediteur, destinataire, message)
    ):
        return jsonify({
            "erreur": "expediteur, destinataire et message sont obligatoires."
        }), 400

    try:
        with get_connection() as conn:
            with conn.cursor(cursor_factory=RealDictCursor) as cur:
                # Verifie que les deux comptes existent. Les emails servent
                # ici d'identifiants dans la table messages.
                cur.execute(
                    """
                    SELECT COUNT(*) AS total
                    FROM utilisateur
                    WHERE email IN (%s, %s);
                    """,
                    (expediteur.strip(), destinataire.strip())
                )
                if cur.fetchone()["total"] != 2:
                    return jsonify({
                        "erreur": "Expediteur ou destinataire introuvable."
                    }), 404

                cur.execute(
                    """
                    INSERT INTO messages (expediteur, destinataire, message)
                    VALUES (%s, %s, %s)
                    RETURNING id, expediteur, destinataire, message, date;
                    """,
                    (expediteur.strip(), destinataire.strip(), message.strip())
                )
                nouveau_message = cur.fetchone()

        return jsonify(dict(nouveau_message)), 201

    except Exception as erreur:
        app.logger.exception("Erreur lors de l'enregistrement du message")
        return jsonify({"erreur": str(erreur)}), 500


@app.route("/messages", methods=["GET"])
def lire_messages():
    expediteur = request.args.get("expediteur", "").strip()
    destinataire = request.args.get("destinataire", "").strip()

    if not expediteur or not destinataire:
        return jsonify({
            "erreur": "Indique expediteur et destinataire dans l'URL."
        }), 400

    try:
        with get_connection() as conn:
            with conn.cursor(cursor_factory=RealDictCursor) as cur:
                cur.execute(
                    """
                    SELECT id, expediteur, destinataire, message, date
                    FROM messages
                    WHERE (expediteur = %s AND destinataire = %s)
                       OR (expediteur = %s AND destinataire = %s)
                    ORDER BY date ASC, id ASC;
                    """,
                    (expediteur, destinataire, destinataire, expediteur)
                )
                messages = cur.fetchall()

        return jsonify([dict(message) for message in messages])

    except Exception as erreur:
        app.logger.exception("Erreur lors de la lecture des messages")
        return jsonify({"erreur": str(erreur)}), 500


@app.route("/health", methods=["GET"])
def health():
    try:
        with get_connection() as conn:
            with conn.cursor() as cur:
                cur.execute("SELECT 1;")
                cur.fetchone()
        return jsonify({"etat": "ok", "base_de_donnees": "connectee"})
    except Exception as erreur:
        app.logger.exception("Connexion SQL impossible")
        return jsonify({"etat": "erreur", "erreur": str(erreur)}), 500


if __name__ == "__main__":
    app.run(
        host="0.0.0.0",
        port=int(os.environ.get("PORT", "5000"))
    )
