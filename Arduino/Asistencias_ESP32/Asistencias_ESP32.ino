#include <WiFi.h>
#include <HTTPClient.h>
#include <HardwareSerial.h>
#include "DFRobotDFPlayerMini.h"
#include <Adafruit_Fingerprint.h>

// ====================== CONFIG WIFI & API ======================
const char* WIFI_SSID = "Ramos Cansay";
const char* WIFI_PASS = "R4m0s1C4ns4y2";

String API_HOST  = "http://192.168.1.10:8000";
String DEVICE_ID = "ESP32-ACCESO-1";

// ================= DFPLAYER =================
HardwareSerial dfSerial(2);      // UART2
DFRobotDFPlayerMini dfplayer;

// Mapear pistas según tus audios
const int AUDIO_ERROR          = 1;
const int AUDIO_NO_AUTORIZADO  = 2;
const int AUDIO_INGRESO        = 3;
const int AUDIO_SALIDA         = 4;
const int AUDIO_COMPLETO       = 5;

// ================= AS608 ====================
HardwareSerial fingerSerial(1);  // UART1
Adafruit_Fingerprint finger(&fingerSerial);

// =========================================================
// FUNCIONES AUXILIARES
// =========================================================

void reproducirAudio(int pista) {
  dfplayer.play(pista);
}

// Pequeña ayuda para reconectar WiFi si se cae
void asegurarWiFi() {
  if (WiFi.status() == WL_CONNECTED) return;

  Serial.println("🔄 Reconectando WiFi...");
  WiFi.disconnect();
  WiFi.begin(WIFI_SSID, WIFI_PASS);
  while (WiFi.status() != WL_CONNECTED) {
    delay(300);
    Serial.print(".");
  }
  Serial.println("\n🟢 WiFi reconectado: " + WiFi.localIP().toString());
}

// Extraer un entero de un JSON muy simple: "key":123
int extraerEntero(String json, String key) {
  String pattern = "\"" + key + "\":";
  int idx = json.indexOf(pattern);
  if (idx < 0) return -1;

  idx = json.indexOf(":", idx);
  if (idx < 0) return -1;
  idx++; // posición después de ':'

  // saltar espacios
  while (idx < (int)json.length() && json[idx] == ' ') idx++;

  // leer dígitos
  String numStr = "";
  while (idx < (int)json.length() && isDigit(json[idx])) {
    numStr += json[idx];
    idx++;
  }

  if (numStr.length() == 0) return -1;
  return numStr.toInt();
}

// ======================= HTTP =======================

// 1) Verificar si huella está autorizada
//    Devuelve true si access=true y rellena userId
bool checkHuellaAutorizada(int huellasId, int &userId) {
  asegurarWiFi();

  HTTPClient http;
  String url = API_HOST + "/api/huellas/check-enrollment?huellas_id=" + String(huellasId);
  Serial.println("➡️ GET " + url);
  http.begin(url);

  int code = http.GET();
  Serial.println("HTTP code (check-enrollment): " + String(code));

  if (code != 200) {
    String body = http.getString();
    Serial.println("Respuesta: " + body);
    http.end();
    return false;
  }

  String body = http.getString();
  Serial.println("Respuesta: " + body);

  if (body.indexOf("\"access\":true") == -1) {
    http.end();
    return false;
  }

  // Extraer user_id
  int uid = extraerEntero(body, "user_id");
  if (uid <= 0) {
    http.end();
    return false;
  }

  userId = uid;
  http.end();
  return true;
}

// 2) Marcar asistencia y devolver la acción ("ingreso", "salida", "completo" o "error")
String marcarAsistencia(int userId) {
  asegurarWiFi();

  HTTPClient http;
  String url = API_HOST + "/api/asistencias/marcar";
  http.begin(url);
  http.addHeader("Content-Type", "application/json");

  String json = "{\"user_id\":" + String(userId) +
                ",\"device_id\":\"" + DEVICE_ID + "\"}";

  Serial.println("➡️ POST " + url);
  Serial.println("Body: " + json);

  int code = http.POST(json);
  Serial.println("HTTP code (marcar): " + String(code));

  if (code <= 0) {
    http.end();
    return "error";
  }

  String body = http.getString();
  Serial.println("Respuesta: " + body);

  if (body.indexOf("\"accion\":\"ingreso\"") != -1) {
    http.end();
    return "ingreso";
  }
  if (body.indexOf("\"accion\":\"salida\"") != -1) {
    http.end();
    return "salida";
  }
  if (body.indexOf("\"accion\":\"completo\"") != -1) {
    http.end();
    return "completo";
  }

  http.end();
  return "error";
}


// =========================================================
// SETUP
// =========================================================
void setup() {
  Serial.begin(115200);
  delay(500);

  Serial.println("\n======================================");
  Serial.println("   ESP32 – MODO ASISTENCIAS (AS608)   ");
  Serial.println("======================================\n");

  // WIFI
  WiFi.begin(WIFI_SSID, WIFI_PASS);
  Serial.print("Conectando WiFi…");
  while (WiFi.status() != WL_CONNECTED) {
    delay(300);
    Serial.print(".");
  }
  Serial.println("\n🟢 WiFi conectado: " + WiFi.localIP().toString());

  // DFPLAYER
  dfSerial.begin(9600, SERIAL_8N1, 16, 17); // RX=16, TX=17 (ajusta a tu cableado)
  if (!dfplayer.begin(dfSerial)) {
    Serial.println("❌ DFPlayer no encontrado");
  } else {
    Serial.println("🟢 DFPlayer listo");
    dfplayer.volume(20); // ajusta el volumen 0–30
  }

  // AS608
  fingerSerial.begin(57600, SERIAL_8N1, 18, 19); // RX=18, TX=19
  finger.begin(57600);

  if (finger.verifyPassword()) {
    Serial.println("🟢 Sensor AS608 detectado");
  } else {
    Serial.println("❌ No se detectó el AS608");
  }

  Serial.println("✅ Sistema listo. Coloque un dedo para marcar asistencia.");
}

// =========================================================
// LOOP PRINCIPAL
// =========================================================
void loop() {
  // Leer huella continuamente
  int p = finger.getImage();
  if (p != FINGERPRINT_OK) {
    // No hay dedo o error → no saturamos CPU
    delay(50);
    return;
  }

  p = finger.image2Tz();
  if (p != FINGERPRINT_OK) {
    Serial.println("⚠️ Error image2Tz");
    reproducirAudio(AUDIO_ERROR);
    delay(500);
    return;
  }

  p = finger.fingerFastSearch();
  if (p != FINGERPRINT_OK) {
    Serial.println("❌ Huella no encontrada en el sensor");
    reproducirAudio(AUDIO_NO_AUTORIZADO);
    delay(1000);
    return;
  }

  int huellasId = finger.fingerID;
  Serial.print("🆔 Huella detectada con ID (sensor) = ");
  Serial.println(huellasId);

  // 1) Verificar contra Laravel si esa huella está autorizada
  int userId = -1;
  bool autorizada = checkHuellaAutorizada(huellasId, userId);

  if (!autorizada) {
    Serial.println("⛔ Huella NO autorizada / no encontrada en Laravel");
    reproducirAudio(AUDIO_NO_AUTORIZADO);
    delay(1500);
    return;
  }

  Serial.print("✅ Huella autorizada para user_id = ");
  Serial.println(userId);

  // 2) Marcar asistencia
  String accion = marcarAsistencia(userId);
  Serial.println("Acción devuelta por Laravel: " + accion);

  if (accion == "ingreso") {
    reproducirAudio(AUDIO_INGRESO);
  } else if (accion == "salida") {
    reproducirAudio(AUDIO_SALIDA);
  } else if (accion == "completo") {
    reproducirAudio(AUDIO_COMPLETO);
  } else {
    reproducirAudio(AUDIO_ERROR);
  }

  // Pequeño delay para que no se marque dos veces seguidas
  delay(2000);
}