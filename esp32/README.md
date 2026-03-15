### ESP32 Configuration

The ESP32 firmware requires a local `config.h` file containing:

- WiFi SSID and password
- MQTT broker address and credentials
- Root CA certificate for TLS

A sample configuration file is provided as `config.example.h`.

Rename it to `config.h` and fill in your local values before uploading the firmware.
