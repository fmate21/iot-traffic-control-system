# Web Dashboard

This folder contains the PHP/Blade templates used for the web visualization layer of the IoT traffic control system.

## Purpose

The dashboard is responsible for:

- visualizing the current traffic light phase
- showing the best calculated phase
- displaying live traffic counts
- sending manual service-mode commands
- showing raw MQTT messages for debugging

## Included Files

- `mqtt.blade.php` — main traffic control visualization dashboard
- `raw.blade.php` — raw MQTT message monitor

## Notes

The dashboard connects to the MQTT broker through secure WebSocket communication.

Sensitive local configuration values such as broker URLs, usernames, passwords, and private deployment details have been replaced with placeholders in this public version.
