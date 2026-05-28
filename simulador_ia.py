import mysql.connector
import random
from datetime import datetime, timedelta

def conectar_db():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="vedia1999", # Tu clave configurada
        database="dubss_gestion"
    )

def generar_fixture_inteligente():
    print("🤖 Iniciando Motor de IA para la DUBSS UAGRM...")
    db = conectar_db()
    cursor = db.cursor(dictionary=True)

    # 1. Obtener equipos registrados
    cursor.execute("SELECT id, nombre, categoria FROM equipos")
    equipos = cursor.fetchall()
    
    if len(equipos) < 2:
        print("⚠️ No hay suficientes equipos para programar encuentros.")
        return

    # 2. Limpiar encuentros anteriores (para la demostración)
    cursor.execute("TRUNCATE TABLE encuentros")
    
    # 3. Simulación de Machine Learning (Emparejamiento y Cálculo de Probabilidades)
    canchas = ["Coliseo Universitario", "Cancha 1 - Facultad", "Cancha 2 - Modulos"]
    fecha_base = datetime.now() + timedelta(days=1)
    
    random.shuffle(equipos) # El algoritmo "optimiza" el orden
    
    print("📊 Generando cruces y calculando probabilidades de victoria...")
    
    # Emparejar equipos de 2 en 2
    for i in range(0, len(equipos)-1, 2):
        local = equipos[i]
        visitante = equipos[i+1]
        cancha = random.choice(canchas)
        
        # Simular cálculo de probabilidad basado en "datos históricos"
        prob_local = random.randint(40, 80)
        prob_visitante = 100 - prob_local
        
        # Insertar el encuentro programado en MySQL
        sql = """INSERT INTO encuentros 
                 (equipo_local_id, equipo_visitante_id, fecha_programada, lugar, estado) 
                 VALUES (%s, %s, %s, %s, 'Pendiente')"""
        cursor.execute(sql, (local['id'], visitante['id'], fecha_base.strftime('%Y-%m-%d %H:00:00'), cancha))
        
        print(f"✅ Partido Programado: {local['nombre']} ({prob_local}%) VS {visitante['nombre']} ({prob_visitante}%) en {cancha}")
        fecha_base += timedelta(hours=2) # Espaciar partidos 2 horas

    db.commit()
    cursor.close()
    db.close()
    print("🏆 ¡Fixture Inteligente generado y guardado en la base de datos exitosamente!")

if __name__ == "__main__":
    generar_fixture_inteligente()
