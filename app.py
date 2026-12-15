from flask import Flask, jsonify
import mysql.connector

app = Flask(__name__)

def connexion_db():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="dakelema"
    )

@app.route("/api/status")
def status():
    try:
        db = connexion_db()
        curseur = db.cursor()

        curseur.execute("SELECT COUNT(*) FROM users")
        nombre = curseur.fetchone()[0]

        curseur.close()
        db.close()

        return jsonify({
            "projet": "DAKELEMA.COM",
            "connexion": "Réussie",
            "nombre_utilisateurs": nombre
        })

    except mysql.connector.Error as erreur:
        return jsonify({
            "connexion": "Échec",
            "message": str(erreur)
        }), 500

if __name__ == "__main__":
    app.run(debug=True, port=5000)
