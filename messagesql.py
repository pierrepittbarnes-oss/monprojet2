import os
import psycopg2
from psycopg2.extras import RealDictCursor


def connexion():
    return psycopg2.connect(
        os.environ["DATABASE_URL"],
        sslmode="require"
    )


def creer_table():
    with connexion() as conn:
        with conn.cursor() as cur:
            cur.execute("""
                CREATE TABLE IF NOT EXISTS messages (
                    id BIGSERIAL PRIMARY KEY,
                    expediteur TEXT NOT NULL,
                    destinataire TEXT NOT NULL,
                    message TEXT NOT NULL,
                    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            """)


def envoyer_message(expediteur, destinataire, message):
    with connexion() as conn:
        with conn.cursor() as cur:
            cur.execute("""
                INSERT INTO messages
                (expediteur, destinataire, message)
                VALUES (%s, %s, %s)
                RETURNING id
            """, (expediteur, destinataire, message))

            return cur.fetchone()[0]


def lire_messages(expediteur, destinataire):
    with connexion() as conn:
        with conn.cursor(cursor_factory=RealDictCursor) as cur:
            cur.execute("""
                SELECT * FROM messages
                WHERE (expediteur = %s AND destinataire = %s)
                   OR (expediteur = %s AND destinataire = %s)
                ORDER BY date ASC
            """, (expediteur, destinataire,
                  destinataire, expediteur))

            return cur.fetchall()
