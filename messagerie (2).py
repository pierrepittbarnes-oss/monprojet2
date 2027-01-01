import os
from datetime import datetime, timezone

import psycopg2
from psycopg2.extras import RealDictCursor
from flask import Flask, jsonify, request

app = Flask(__name__)

# Render: ajoute DATABASE_URL dans Environment.
DATABASE_URL = os.environ.get("DATABASE_URL")


def get_connection():
    if not DATABASE_URL:
        raise RuntimeError("La variable DATABASE_URL n'est pas configuree.")
    return psycopg2.connect(DATABASE_URL, sslmode="require")


def creer_table():
    """Cree la table messages si elle n'existe pas encore."""
    with get_connection() as conn:
        with conn.cursor() as cur:
            cur.execute(
                """
                CREATE TABLE IF NOT EXISTS messages (
                    id BIGSERIAL PRIMARY KEY,
                    expediteur TEXT NOT NULL,
                    destinataire TEXT NOT NULL,
                    message TEXT NOT NULL,
                    date TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
                );
                """
            )


@app.route("/", methods=["GET"])
def accueil():
    return jsonify({
        "service": "Vapvap messagerie",
        "etat": "en ligne"
    })


@app.route("/envoyer", methods=["POST"])
def envoyer_message():
    donnees = request.get_json(silent=True) or {}

    expediteur = donnees.get("expediteur")
    destinataire = donnees.get("destinataire")
    message = donnees.get("message")

    if not all(isinstance(x, str) and x.strip()
               for x in (expediteur, destinataire, message)):
        return jsonify({
            "erreur": "expediteur, destinataire et message sont obligatoires."
        }), 400

    try:
        with get_connection() as conn:
            with conn.cursor(cursor_factory=RealDictCursor) as cur:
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
    expediteur = request.args.get("expediteur")
    destinataire = request.args.get("destinataire")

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
                resultats = cur.fetchall()

        return jsonify([dict(ligne) for ligne in resultats])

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
        app.logger.exception("Verification de la base impossible")
        return jsonify({
            "etat": "erreur",
            "base_de_donnees": "non connectee",
            "erreur": str(erreur)
        }), 500


if __name__ == "__main__":
    # En production, Render lance l'application avec gunicorn.
    app.run(host="0.0.0.0", port=int(os.environ.get("PORT", "5000")))
