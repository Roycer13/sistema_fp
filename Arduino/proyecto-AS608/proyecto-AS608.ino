#include <WiFi.h>
#include <HTTPClient.h>
#include <Adafruit_Fingerprint.h>
#include <HardwareSerial.h>
#include <ArduinoJson.h>

// ======= CONFIGURACIÓN WIFI Y SERVIDOR =======
const char* ssid = "Ramos Cansay";
const char* password = "R4m0s1C4ns4y2";

// Laravel - AccesoController
const String backend_url_verificar = "http://192.168.1.8:8000/api/acceso/verificar";

#define RELE_PIN 23     // Rele para puerta o control
#define RXD2 18         // UART RX (conectado a TX del AS608)
#define TXD2 19         // UART TX (conectado a RX del AS608)

HardwareSerial mySerial(2); // UART2
Adafruit_Fingerprint finger(&mySerial);

void setup() {
  Serial.begin(115200);
  delay(1000);

  pinMode(RELE_PIN, OUTPUT);
  digitalWrite(RELE_PIN, LOW);

  mySerial.begin(57600, SERIAL_8N1, RXD2, TXD2);
  finger.begin(57600);

  // ======= WiFi =======
  WiFi.begin(ssid, password);
  Serial.print("Conectando a WiFi");
  while (WiFi.status() != WL_CONNECTED) {
    delay(1000);
    Serial.print(".");
  }
  Serial.println("\n✅ WiFi conectado. IP: " + WiFi.localIP().toString());

  // ======= Verificación de sensor AS608 =======
  if (finger.verifyPassword()) {
    Serial.println("✅ Sensor AS608 detectado.");
  } else {
    Serial.println("❌ No se detectó el sensor AS608.");
    while (1); // Detener ejecución
  }
}

void loop() {
  verificarAccesoPorHuella();
  delay(2000);
}

void verificarAccesoPorHuella() {
  Serial.println("👉 Coloque el dedo para verificar...");
  int p = finger.getImage();
  if (p != FINGERPRINT_OK) return;

  p = finger.image2Tz();
  if (p != FINGERPRINT_OK) return;

  p = finger.fingerSearch();
  if (p != FINGERPRINT_OK) {
    Serial.println("❌ Huella no reconocida.");
    return;
  }

  int huella_id = finger.fingerID;
  Serial.print("🔑 Huella reconocida, ID: ");
  Serial.println(huella_id);

if (WiFi.status() != WL_CONNECTED) {
  Serial.println("❌ WiFi no conectado.");
  WiFi.reconnect();
  delay(5000);
}


  HTTPClient http;
  http.begin(backend_url_verificar);
  http.addHeader("Content-Type", "application/json");

  StaticJsonDocument<200> doc;
  doc["huellas_id"] = huella_id;

  String payload;
  serializeJson(doc, payload);
  Serial.println("📤 Enviando payload: " + payload);

  int httpCode = http.POST(payload);
  String respuesta = http.getString();
  Serial.print("📥 Código: "); Serial.println(httpCode);
  Serial.println("📄 Respuesta: " + respuesta);
  http.end();

  if (httpCode == 200 && respuesta.indexOf("success") != -1 && respuesta.indexOf("true") != -1) {
    Serial.println("✅ Acceso concedido. Activando relé...");
    digitalWrite(RELE_PIN, HIGH);
    delay(5000);
    digitalWrite(RELE_PIN, LOW);
  } else {
    Serial.println("🚫 Acceso denegado.");
  }
}

