# MQTT Topics

This document describes the MQTT topics used in the IoT traffic control system.

The MQTT broker acts as the central communication layer between:

- ESP32 intersection controller
- Node-RED traffic simulation
- PHP web dashboard

---

## phase/state

This topic is used to send the currently selected traffic phase and operating mode to the ESP32 controller.

Example payload:

```json
{
  "intersection_id": "intersection-01",
  "phase": 2,
  "mode": "normal"
}
