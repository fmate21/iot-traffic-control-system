<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>MQTT Raw Messages</title>
<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
<style>
  body { background: #1e1e2f; color: white; font-family: monospace; padding: 20px; }
  pre { background: #2c2c3c; padding: 15px; border-radius: 5px; max-height: 80vh; overflow-y: scroll; }
</style>
</head>
<body>

<h1>MQTT Raw Messages (phase/state)</h1>
<pre id="rawMessages"></pre>

<script>
  const MQTT_CONFIG = {
    url: 'wss://your-broker.example.com:8083',
    username: 'YOUR_MQTT_USERNAME',
    password: 'YOUR_MQTT_PASSWORD'
  };

  const rawMessages = document.getElementById('rawMessages');

  const client = mqtt.connect(MQTT_CONFIG.url, {
    username: MQTT_CONFIG.username,
    password: MQTT_CONFIG.password
  });

  client.on('connect', () => {
    rawMessages.textContent += 'Connected to the MQTT server...\n';
    client.subscribe('phase/state');
  });

  client.on('message', (topic, message) => {
    if (topic === 'phase/state') {
      const msgStr = message.toString();
      rawMessages.textContent += msgStr + '\n\n';
      rawMessages.scrollTop = rawMessages.scrollHeight;
    }
  });

  client.on('error', err => {
    rawMessages.textContent += 'Error: ' + err.message + '\n';
  });
</script>

</body>
</html>
