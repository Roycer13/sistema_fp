#include <WiFi.h>
#include <HTTPClient.h>
#include <HardwareSerial.h>
#include <WebServer.h>
#include <Adafruit_Fingerprint.h>

// ====================== CONFIG WIFI ======================
const char* WIFI_SSID = "Ramos Cansay";
const char* WIFI_PASS = "R4m0s1C4ns4y2";

// URL base del servidor Laravel
String API_HOST = "http://192.168.1.10:8000"; // AJUSTAR SI CAMBIA IP

// ================= SENSOR AS608 ==========================
HardwareSerial fingerSerial(1);
Adafruit_Fingerprint finger(&fingerSerial);

// ================= SERVIDOR HTTP ESP32 ===================
WebServer server(80);

// Estado interno del proceso de enrolamiento
enum EnrollState {
  IDLE,
  ENROLL_PENDING,
  ENROLLING
};

EnrollState enrollState = IDLE;
int currentEnrollId = -1;  // usaremos este ID como user_id y huellas_id

// =========================================================
// FUNCIONES AUXILIARES
// =========================================================

// Enviar estado a Laravel (para que dispare el evento broadcast)
void enviarEstadoLaravel(const String& estado) {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("⚠️ No hay WiFi, no se puede enviar estado a Laravel");
    return;
  }

  HTTPClient http;
  String url = API_HOST + "/api/huellas/estado";
  http.begin(url);
  http.addHeader("Content-Type", "application/json");

  String body = "{\"estado\":\"" + estado + "\"}";

  Serial.println("➡️ Enviando estado a Laravel:");
  Serial.println("URL: " + url);
  Serial.println("Body: " + body);

  int code = http.POST(body);
  Serial.println("HTTP code estado = " + String(code));

  http.end();
}

// Registrar la huella en Laravel
void registrarHuellaEnLaravel(int id) {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("⚠️ No hay WiFi, no se puede registrar huella en Laravel");
    return;
  }

  HTTPClient http;
  String url = API_HOST + "/api/huellas/registrar";
  http.begin(url);
  http.addHeader("Content-Type", "application/json");

  // Mantenemos la lógica: huellas_id = user_id = id del sistema
  String json = "{\"huellas_id\":" + String(id) +
                ",\"user_id\":"   + String(id) + "}";

  Serial.println("➡️ Enviando JSON a /api/huellas/registrar");
  Serial.println("URL: " + url);
  Serial.println("Body: " + json);

  int code = http.POST(json);
  Serial.println("📡 HTTP code Laravel = " + String(code));

  if (code > 0) {
    Serial.println("📄 Respuesta: " + http.getString());
  }

  http.end();
}

// =========================================================
// PROCESO COMPLETO DE ENROLAMIENTO
// =========================================================
uint8_t enrollFingerprint(int id) {

  int p = -1;

  Serial.println("🟦 [1/4] Coloque el dedo…");
  enviarEstadoLaravel("Paso 2 — Primer escaneo del dedo");

  // Primer escaneo
  while (p != FINGERPRINT_OK) {
    p = finger.getImage();
    switch (p) {
      case FINGERPRINT_OK:
        Serial.println("🟢 Imagen capturada (primer escaneo)");
        break;
      case FINGERPRINT_NOFINGER:
        // nada, sigue esperando
        break;
      default:
        Serial.println("⚠️ Error capturando imagen (primer escaneo)");
        break;
    }
    // permitimos atender http mientras tanto
    server.handleClient();
  }

  p = finger.image2Tz(1);
  if (p != FINGERPRINT_OK) {
    Serial.println("❌ Error image2Tz(1)");
    enviarEstadoLaravel("Error en primer escaneo");
    return p;
  }

  Serial.println("🟢 [1/4] Primer escaneo correcto");
  enviarEstadoLaravel("Primer escaneo correcto. Retire el dedo.");

  delay(1500);
  // Esperar a que retire el dedo
  while (finger.getImage() != FINGERPRINT_NOFINGER) {
    server.handleClient();
  }

  // Segundo escaneo
  Serial.println("🟦 [2/4] Coloque nuevamente el dedo…");
  enviarEstadoLaravel("Paso 3 — Segundo escaneo del dedo");

  p = -1;
  while (p != FINGERPRINT_OK) {
    p = finger.getImage();
    switch (p) {
      case FINGERPRINT_OK:
        Serial.println("🟢 Imagen capturada (segundo escaneo)");
        break;
      case FINGERPRINT_NOFINGER:
        // seguir esperando
        break;
      default:
        Serial.println("⚠️ Error capturando imagen (segundo escaneo)");
        break;
    }
    server.handleClient();
  }

  p = finger.image2Tz(2);
  if (p != FINGERPRINT_OK) {
    Serial.println("❌ Error image2Tz(2)");
    enviarEstadoLaravel("Error en segundo escaneo");
    return p;
  }

  Serial.println("🟢 [2/4] Segundo escaneo correcto");

  // Crear modelo
  Serial.println("🟦 [3/4] Generando modelo…");
  enviarEstadoLaravel("Creando modelo de la huella…");

  p = finger.createModel();
  if (p != FINGERPRINT_OK) {
    Serial.println("❌ Las huellas no coinciden.");
    enviarEstadoLaravel("❌ Las huellas no coinciden.");
    return p;
  }

  Serial.println("🟢 Modelo creado correctamente");

  // Guardar en AS608
  Serial.printf("🟦 [4/4] Guardando modelo en ID %d…\n", id);
  enviarEstadoLaravel("Guardando la huella en el sensor…");

  p = finger.storeModel(id);
  if (p == FINGERPRINT_OK) {
    Serial.println("🎉 Huella guardada correctamente");
    enviarEstadoLaravel("Paso 4 — Huella registrada correctamente ✅");

    // Registrar en Laravel
    registrarHuellaEnLaravel(id);

  } else {
    Serial.println("❌ Error guardando huella");
    enviarEstadoLaravel("Error guardando huella en el sensor");
  }

  return p;
}

// =========================================================
// HANDLERS HTTP DEL ESP32
// =========================================================

// /start-enroll?user_id=XX
void handleStartEnroll() {
  if (!server.hasArg("user_id")) {
    server.send(400, "text/plain", "ERROR: Falta user_id");
    return;
  }

  int id = server.arg("user_id").toInt();
  if (id <= 0) {
    server.send(400, "text/plain", "ERROR: user_id invalido");
    return;
  }

  // Configuramos el estado
  currentEnrollId = id;
  enrollState     = ENROLL_PENDING;

  Serial.printf("📡 Solicitud de enrolamiento recibida para ID %d\n", id);

  enviarEstadoLaravel("Paso 1 — Sensor preparado para el usuario ID " + String(id));

  server.send(200, "text/plain", "OK: iniciando proceso de enrolamiento para ID " + String(id));
}

// /reset-enroll → Cancela cualquier proceso y deja el ESP en IDLE
void handleResetEnroll() {
  enrollState     = IDLE;
  currentEnrollId = -1;

  Serial.println("🔁 Reset de estado de enrolamiento desde el servidor");
  enviarEstadoLaravel("Proceso de huella reiniciado desde el sistema.");

  server.send(200, "text/plain", "Estado de enrolamiento reseteado");
}

// /status → para ver el estado actual (debug opcional)
void handleStatus() {
  String modeStr;
  switch (enrollState) {
    case IDLE:           modeStr = "idle"; break;
    case ENROLL_PENDING: modeStr = "pending"; break;
    case ENROLLING:      modeStr = "enrolling"; break;
  }

  String json = "{\"status\":\"ok\",\"mode\":\"" + modeStr +
                "\",\"current_id\":" + String(currentEnrollId) + "}";

  server.send(200, "application/json", json);
}

// =========================================================
// SETUP
// =========================================================
void setup() {
  Serial.begin(115200);
  delay(500);

  Serial.println("\n=============================");
  Serial.println("  ESP32 – Enrolamiento AS608");
  Serial.println("=============================\n");

  // WIFI
  WiFi.begin(WIFI_SSID, WIFI_PASS);
  Serial.print("Conectando WiFi…");
  while (WiFi.status() != WL_CONNECTED) {
    delay(300);
    Serial.print(".");
  }
  Serial.println("\n🟢 WiFi conectado: " + WiFi.localIP().toString());

  // Sensor AS608
  fingerSerial.begin(57600, SERIAL_8N1, 18, 19); // pines RX/TX del ESP32 al AS608
  finger.begin(57600);

  if (finger.verifyPassword()) {
    Serial.println("🟢 Sensor AS608 detectado");
  } else {
    Serial.println("❌ No se detectó el AS608 (verifique cableado/baudrate)");
  }

  // Servidor HTTP
  server.on("/start-enroll", handleStartEnroll);
  server.on("/reset-enroll", handleResetEnroll);
  server.on("/status",       handleStatus);

  server.begin();
  Serial.println("🌐 Servidor HTTP del ESP32 iniciado en puerto 80");

  Serial.println("\n👉 Ahora el enrolamiento se controla desde el sistema Laravel");
  Serial.println("   GET http://IP_DEL_ESP/start-enroll?user_id=4");
}

// =========================================================
// LOOP PRINCIPAL
// =========================================================
void loop() {
  server.handleClient();

  // Podemos seguir admitiendo comandos por Serial (opcional) para debug
  if (Serial.available()) {
    String cmd = Serial.readStringUntil('\n');
    cmd.trim();

    if (cmd.startsWith("enroll")) {
      int spaceIndex = cmd.indexOf(" ");
      if (spaceIndex < 0) {
        Serial.println("❌ Formato incorrecto. Use: enroll 4");
      } else {
        int id = cmd.substring(spaceIndex + 1).toInt();
        currentEnrollId = id;
        enrollState     = ENROLL_PENDING;
        enviarEstadoLaravel("Paso 1 — Sensor preparado (comando Serial) para ID " + String(id));
      }
    }
  }

  // Máquina de estados del enrolamiento
  if (enrollState == ENROLL_PENDING && currentEnrollId > 0) {
    enrollState = ENROLLING;
    Serial.printf("🚀 Iniciando enrolamiento para ID %d...\n", currentEnrollId);
    uint8_t res = enrollFingerprint(currentEnrollId);

    if (res == FINGERPRINT_OK) {
      Serial.println("✅ Proceso de enrolamiento finalizado correctamente");
      enviarEstadoLaravel("Huella registrada y lista para un nuevo usuario ✅");
    } else {
      Serial.printf("⚠️ Proceso de enrolamiento terminó con código %d\n", res);
    }

    // Dejamos el equipo listo para el siguiente registro
    currentEnrollId = -1;
    enrollState     = IDLE;
  }
}