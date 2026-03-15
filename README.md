# IoT-Based Real-Time Traffic Control System

Embedded Systems • IoT • Real-Time Communication • Smart City Simulation

Final-year Electrical Engineering project demonstrating a real-time IoT traffic control system using ESP32, MQTT, Node-RED, and Laravel.

The system simulates a complex urban intersection with vehicles, pedestrians, and trams, exchanges traffic data via MQTT, and visualizes traffic phase changes through a live web dashboard. The project demonstrates embedded communication, modular system design, and real-time monitoring concepts for smart-city applications.

--------------------------------------------------
FEATURES
--------------------------------------------------

- Real-time communication between system components using MQTT
- ESP32-based embedded controller for traffic phase handling
- Node-RED traffic simulation and control logic
- Live Laravel dashboard for traffic signal visualization
- Support for normal, dynamic, and manual/service control modes
- Modular design for future sensor and intersection expansion

--------------------------------------------------
SYSTEM ARCHITECTURE
--------------------------------------------------

ESP32 (Embedded Controller)
        ↓
MQTT Broker (Mosquitto)
        ↓
Node-RED (Traffic Simulation & Control Logic)
        ↓
Laravel Web Dashboard (Visualization)

All components communicate through MQTT topics to enable real-time traffic control and state monitoring.

--------------------------------------------------
TECH STACK
--------------------------------------------------

- ESP32 / Arduino
- MQTT / Mosquitto
- Node-RED
- Laravel / PHP
- JSON messaging
- Arduino IDE or PlatformIO

--------------------------------------------------
HOW IT WORKS
--------------------------------------------------

1. Traffic Simulation
Node-RED simulates traffic events such as vehicle arrivals, pedestrian requests, and tram priority events. Based on these inputs, it determines the active traffic phase.

2. MQTT Communication
All system components exchange data through the Mosquitto MQTT broker. Topics are used for traffic events, control commands, and system state updates.

3. Embedded Control
The ESP32 acts as the intersection controller. It subscribes to MQTT topics, processes the incoming commands, and publishes status updates back to the system.

4. Web Visualization
The Laravel dashboard displays the current traffic state in real time and visualizes the active phases and signals.

--------------------------------------------------
MY ROLE / WHAT I IMPLEMENTED
--------------------------------------------------

- Designed the overall system architecture
- Implemented ESP32 communication and control logic
- Built the MQTT-based data exchange workflow
- Developed the Node-RED traffic simulation flow
- Integrated real-time monitoring with the Laravel dashboard
- Structured the project as a modular embedded and web-connected system

--------------------------------------------------
SETUP
--------------------------------------------------

1. Install Requirements

- Mosquitto MQTT Broker
- Node-RED
- PHP / Composer
- Laravel
- Arduino IDE or PlatformIO

2. Start MQTT Broker

mosquitto -v

3. Start Node-RED

node-red

Open:
http://localhost:1880

Import:
node-red/flows.json

4. Setup Laravel Dashboard

cd laravel-app
composer install
cp .env.example .env
php artisan key:generate
php artisan serve

Open:
http://localhost:8000

5. Flash the ESP32

Update the firmware configuration with:
- Wi-Fi credentials
- MQTT broker address
- MQTT username/password

Then upload the firmware to the ESP32.

--------------------------------------------------
PROJECT STRUCTURE
--------------------------------------------------

- esp32/         -> embedded controller source code
- node-red/      -> traffic simulation flow files
- web-dashboard/   -> web dashboard application
- docs/          -> diagrams, screenshots, and documentation

--------------------------------------------------
FUTURE IMPROVEMENTS
--------------------------------------------------

- Integration with real traffic sensors
- Multi-intersection support
- Emergency vehicle priority handling
- Traffic data logging and analytics
- AI-based traffic optimization
- Dockerized deployment
- Mobile monitoring interface
