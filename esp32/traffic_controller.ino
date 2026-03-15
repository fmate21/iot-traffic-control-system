#include <WiFi.h>
#include <WiFiClientSecure.h>
#include <PubSubClient.h>
#include <time.h>
#include <ArduinoJson.h>
#include "config.h"

// Secure WiFi/TLS client and MQTT client
WiFiClientSecure secureClient;
PubSubClient mqttClient(secureClient);

void setupTime() {
  // Central European Time with daylight saving offset
  configTime(3600, 3600, "pool.ntp.org", "time.nist.gov");

  Serial.print("Waiting for NTP time");
  time_t now = time(nullptr);

  while (now < 8 * 3600 * 2) {
    delay(500);
    Serial.print(".");
    now = time(nullptr);
  }

  Serial.println(" time set.");
}

void connectWiFi() {
  Serial.print("Connecting to WiFi: ");
  Serial.println(WIFI_SSID);

  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);

  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println("\nWiFi connected.");
  Serial.print("IP address: ");
  Serial.println(WiFi.localIP());
}

void reconnectMQTT() {
  while (!mqttClient.connected()) {
    Serial.print("Attempting MQTT connection...");

    if (mqttClient.connect(MQTT_CLIENT_ID, MQTT_USER, MQTT_PASSWORD)) {
      Serial.println("connected");
      mqttClient.subscribe(MQTT_PHASE_TOPIC);
    } else {
      Serial.print("failed, rc=");
      Serial.print(mqttClient.state());
      Serial.println(" - retrying in 5 seconds");
      delay(5000);
    }
  }
}

void mqttCallback(char* topic, byte* payload, unsigned int length) {
  Serial.print("Message received on topic: ");
  Serial.println(topic);

  if (strcmp(topic, MQTT_PHASE_TOPIC) == 0) {
    char json[length + 1];
    memcpy(json, payload, length);
    json[length] = '\0';

    Serial.print("JSON payload: ");
    Serial.println(json);

    DynamicJsonDocument doc(2048);
    DeserializationError error = deserializeJson(doc, json);

    if (error) {
      Serial.print("deserializeJson error: ");
      Serial.println(error.c_str());
      return;
    }

    const char* intersectionId = doc["intersection_id"] | "unknown";
    int phase = doc["phase"] | -1;
    const char* mode = doc["mode"] | "unknown";

    Serial.print("Intersection ID: ");
    Serial.println(intersectionId);
    Serial.print("Phase: ");
    Serial.println(phase);
    Serial.print("Mode: ");
    Serial.println(mode);

    DynamicJsonDocument replyDoc(256);
    replyDoc["intersection_id"] = intersectionId;
    replyDoc["phase"] = phase;
    replyDoc["mode"] = mode;
    replyDoc["status"] = "OK";

    char replyBuffer[256];
    size_t len = serializeJson(replyDoc, replyBuffer, sizeof(replyBuffer));

    if (mqttClient.publish(MQTT_REPLY_TOPIC, replyBuffer, len)) {
      Serial.println("Reply sent successfully.");
    } else {
      Serial.println("Failed to send reply.");
    }
  }
}

void setup() {
  Serial.begin(115200);

  connectWiFi();
  setupTime();

  time_t now = time(nullptr);
  Serial.print("Current time: ");
  Serial.println(ctime(&now));

  secureClient.setCACert(ROOT_CERT);

  mqttClient.setServer(MQTT_SERVER, MQTT_PORT);
  mqttClient.setBufferSize(2048);
  mqttClient.setCallback(mqttCallback);
}

void loop() {
  if (!mqttClient.connected()) {
    reconnectMQTT();
  }

  mqttClient.loop();
}
