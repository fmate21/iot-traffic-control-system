# TLS Certificates

This project uses TLS certificates to secure MQTT communication.

For security reasons, the real certificate and key files are not included in this repository.

## Expected Certificate Structure

certificates/
├── ca.crt
├── server.crt
└── server.key

## Description

ca.crt — certificate authority certificate used to verify the broker

server.crt — TLS certificate used by the Mosquitto broker

server.key — private key for the server certificate

These files must be configured locally in the Mosquitto installation.
