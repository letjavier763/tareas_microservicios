from flask import Flask, request, jsonify
import mysql.connector
from mysql.connector import Error

app = Flask(__name__)

# Configuración de la DB
DB_CONFIG = {
    'host': 'localhost',
    'user': 'root',
    'password': '',
    'database': 'gestion_tareas'
}

def get_db_connection():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        return conn
    except Error as e:
        print("Error al conectar a la DB:", e)
        return None

@app.route('/reports', methods=['GET'])
def report_user():
    user_id = request.args.get('user_id', type=int)
    if not user_id:
        return jsonify({"error": "Falta el parámetro user_id"}), 400

    conn = get_db_connection()
    if not conn:
        return jsonify({"error": "No se pudo conectar a la DB"}), 500

    cursor = conn.cursor(dictionary=True)
    cursor.execute("""
        SELECT estado, COUNT(*) as total 
        FROM tareas 
        WHERE user_id = %s 
        GROUP BY estado
    """, (user_id,))
    result = cursor.fetchall()

    resumen = {"pendiente": 0, "en_progreso": 0, "completada": 0}
    for row in result:
        resumen[row['estado']] = row['total']

    cursor.close()
    conn.close()

    return jsonify(resumen)

if __name__ == "__main__":
    app.run(host='0.0.0.0', port=5000, debug=True)
