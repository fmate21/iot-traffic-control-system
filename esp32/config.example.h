#ifndef CONFIG_H
#define CONFIG_H

// WiFi credentials
static const char* WIFI_SSID = "YOUR_WIFI_SSID";
static const char* WIFI_PASSWORD = "YOUR_WIFI_PASSWORD";

// MQTT broker settings
static const char* MQTT_USER = "YOUR_MQTT_USERNAME";
static const char* MQTT_PASSWORD = "YOUR_MQTT_PASSWORD";
static const char* MQTT_SERVER = "your-broker.example.com";
static const int MQTT_PORT = 8883;
static const char* MQTT_CLIENT_ID = "esp32-client";

// MQTT topics
static const char* MQTT_PHASE_TOPIC = "phase/state";
static const char* MQTT_REPLY_TOPIC = "reply";

// Root CA certificate
static const char ROOT_CERT[] = R"EOF(
-----BEGIN CERTIFICATE-----
YOUR_ROOT_CA_CERTIFICATE_HERE
-----END CERTIFICATE-----
)EOF";

#endif
