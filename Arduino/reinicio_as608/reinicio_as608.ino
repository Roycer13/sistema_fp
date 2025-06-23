#include <Adafruit_Fingerprint.h>

#define RX_PIN 18
#define TX_PIN 19

Adafruit_Fingerprint finger = Adafruit_Fingerprint(&Serial2);

void setup() {
  Serial.begin(115200);
  Serial2.begin(57600, SERIAL_8N1, RX_PIN, TX_PIN);
  finger.begin(57600);

  Serial.println("Conectando con el sensor AS608...");
  if (finger.verifyPassword()) {
    Serial.println("✅ Sensor conectado correctamente.");
  } else {
    Serial.println("❌ Error: no se pudo conectar con el sensor.");
    while (1);
  }

  // Borrar todas las huellas
  Serial.println("🧹 Borrando todas las huellas...");
  if (finger.emptyDatabase() == FINGERPRINT_OK) {
    Serial.println("✅ Memoria del sensor borrada exitosamente.");
  } else {
    Serial.println("❌ Error al intentar borrar la memoria del sensor.");
  }
}

void loop() {
  // No se necesita hacer nada en el loop
}
