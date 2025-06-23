#include <WiFi.h>
#include <WebServer.h>
#include <Adafruit_Fingerprint.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>

const char* ssid = "Ramos Cansay";
const char* password = "R4m0s1C4ns4y2";
//const String backend_url = "http://127.0.0.1:8000/api/fingerprints/store"; // URL correcta laravel
const String backend_url = "http://192.168.1.8:8000/api/huellas/store"; // URL correcta PC revisar IP de equipo
//const String backend_url = "http://192.168.1.10:8000/api/fingerprints/store"; // URL correcta ESP32
 

WebServer server(80);
Adafruit_Fingerprint finger(&Serial2);

// Pines para el sensor
#define RX_PIN 18
#define TX_PIN 19

// Control de tiempo
unsigned long lastReportTime = 0;
const unsigned long reportInterval = 15000; // 15 segundos

// Estado del sistema
bool wifiConectado = false;
bool sensorConectado = false;
bool sistemaActivo = false;

void setup() {
  Serial.begin(115200);
  delay(1000);
  Serial.println("Iniciando sistema en modo Servidor Web...");

  Serial2.begin(57600, SERIAL_8N1, RX_PIN, TX_PIN);
  finger.begin(57600);
  if (finger.verifyPassword()) {
    Serial.println("✅ Sensor AS608 conectado.");
    finger.getTemplateCount();
    Serial.print("🧠 Huellas almacenadas: ");
    Serial.println(finger.templateCount);
  } else {
    Serial.println("❌ No se detectó el sensor AS608. Deteniendo.");
    while(1) delay(100);
  }

  WiFi.begin(ssid, password);
  Serial.print("Conectando a WiFi...");
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  Serial.println("\n✅ Conectado a WiFi.");
  Serial.print("IP del ESP32 (servidor): http://");
  Serial.println(WiFi.localIP());

  server.on("/start-enroll", HTTP_GET, handleStartEnroll);
  server.begin();
  Serial.println("🚀 Servidor HTTP iniciado. Esperando órdenes...");
}

void loop() {
  server.handleClient();
}

void handleStartEnroll() {
  Serial.println("\n📩 ¡Petición de registro recibida!");

  if (!server.hasArg("user_id")) {
    server.send(400, "application/json", "{\"success\": false, \"message\": \"Falta el parámetro user_id\"}");
    return;
  }
  
  int laravel_user_id = server.arg("user_id").toInt();
  Serial.println("-> Para el usuario de Laravel con ID: " + String(laravel_user_id));

  int new_huellas_id = getAvailableSensorID();
  if (new_huellas_id == -1) {
    server.send(500, "application/json", "{\"success\": false, \"message\": \"La memoria del sensor está llena\"}");
    return;
  }
  
  Serial.println("-> Se usará la ranura de memoria del sensor #: " + String(new_huellas_id));
  server.send(200, "text/html", "<h1>Proceso de registro iniciado...</h1><p>Por favor, siga las instrucciones.</p>");

  if (enrollFingerprint(new_huellas_id)) {
    sendToBackend(laravel_user_id, new_huellas_id);
  } else {
    Serial.println("❌ Falló el registro físico de la huella.");
  }
}

int getAvailableSensorID() {
  for (int i = 1; i <= 127; i++) {
    if (finger.loadModel(i) != FINGERPRINT_OK) {
      return i;
    }
  }
  return -1;
}

bool enrollFingerprint(uint8_t id) {
  int p = -1;
  Serial.println("------------------------------------");
  Serial.println("👉 Coloque un dedo en el sensor...");
  delay(1000);
  while (p != FINGERPRINT_OK) { p = finger.getImage(); }

  p = finger.image2Tz(1);
  if (p != FINGERPRINT_OK) return false;
  Serial.println("✅ Imagen 1 tomada");

  Serial.println("✋ Retire el dedo...");
  delay(2000);
  while (finger.getImage() != FINGERPRINT_NOFINGER);

  Serial.println("👉 Coloque el mismo dedo otra vez...");
  while ((p = finger.getImage()) != FINGERPRINT_OK) { }

  p = finger.image2Tz(2);
  if (p != FINGERPRINT_OK) return false;
  Serial.println("✅ Imagen 2 tomada");

  Serial.println("⚙️ Creando modelo...");
  p = finger.createModel();
  if (p != FINGERPRINT_OK) return false;

  Serial.print("💾 Guardando en ID #"); Serial.println(id);
  p = finger.storeModel(id);
  if (p == FINGERPRINT_OK) {
    Serial.println("🎉 Huella guardada");
    Serial.println("------------------------------------");
    return true;
  }
  return false;
}

void sendToBackend(int laravel_user_id, int new_huellas_id) {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("❌ Sin conexión WiFi");
    return;
  }

  HTTPClient http;
  http.begin(backend_url);
  http.addHeader("Content-Type", "application/json");

  StaticJsonDocument<200> doc;
  doc["user_id"] = laravel_user_id;
  doc["huellas_id"] = new_huellas_id;

  String payload;
  serializeJson(doc, payload);

  Serial.println("🌐 Enviando datos...");
  Serial.println("📤 Payload: " + payload);

  int httpResponseCode = http.POST(payload);

  if (httpResponseCode > 0) {
    String response = http.getString();
    Serial.print("📥 Respuesta (" + String(httpResponseCode) + "): ");
    Serial.println(response);
  } else {
    Serial.println("❌ Error POST. Código: " + String(httpResponseCode));
  }

  http.end();
}


