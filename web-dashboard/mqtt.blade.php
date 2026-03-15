<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <meta charset="UTF-8" />
  <title>Traffic Control Visualization</title>
  <script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>

  <style>
    #controlPanel {
      position: fixed;
      top: 20px;
      right: 20px;
      background-color: #1e1e2f;
      padding: 15px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      width: 200px;
      z-index: 1000;
    }

    #controlPanel select,
    #controlPanel button {
      width: 100%;
      margin-bottom: 10px;
    }

    @media screen and (max-width: 768px) {
      #controlPanel {
        position: static;
        width: 90vw;
        max-width: 400px;
        margin: 1rem auto;
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
      }
    }
  </style>

  <style>
    body {
      margin: 0;
      background: linear-gradient(135deg, #1e1e2f 0%, #121220 100%);
      color: #eee;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      padding-top: 20px;
    }

    @media (max-width: 768px) {
      body {
        padding: 8px;
        font-size: 14px;
        align-items: stretch;
      }

      h2, h3, h4, h5 {
        font-size: 16px;
        text-align: center;
      }

      .countdown {
        font-size: 1.2rem;
        text-align: center;
      }
    }

    #live-data-container {
      position: fixed;
      top: 100px;
      left: 10px;
      width: 280px;
      background-color: #222;
      padding: 12px;
      border-radius: 8px;
      color: #afa;
      font-family: monospace;
      height: 400px;
      overflow-y: auto;
      box-shadow: 0 0 12px rgba(68,255,68,0.6);
      z-index: 1000;
      margin: 0;
      transform: none;
    }

    @media (max-width: 768px) {
      #live-data-container {
        position: static;
        width: 100%;
        max-height: 40vh;
        overflow-y: auto;
        background-color: rgba(34, 34, 34, 0.9);
        padding: 12px;
        margin-top: 12px;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.5);
        z-index: auto;
      }
    }

    svg {
      width: 70vmin;
      height: 70vmin;
      border-radius: 12px;
      border: 3px solid #555;
      background: radial-gradient(circle at center, #2c2c3c, #1a1a2b);
      filter: drop-shadow(0 0 10px rgba(0,0,0,0.7));
    }

    @media (max-width: 768px) {
      svg {
        width: 100%;
        max-width: 480px;
        height: auto;
        display: block;
        margin: 10px auto;
      }
    }

    .lane {
      fill: #3a3a4a;
      stroke: #1f1f2f;
      stroke-width: 1.5;
      rx: 6;
    }

    .lamp {
      stroke: #111;
      stroke-width: 1.5px;
      filter: drop-shadow(0 0 4px rgba(0,0,0,0.8));
      transition: fill 0.3s ease;
    }

    .lamp.pulse {
      animation: pulseGlow 1.5s infinite ease-in-out;
    }

    @keyframes pulseGlow {
      0%, 100% {
        filter: drop-shadow(0 0 2px rgba(68, 255, 68, 0.6)) drop-shadow(0 0 2px rgba(68, 255, 68, 0.6));
      }
      50% {
        filter: drop-shadow(0 0 4px rgba(102, 255, 102, 0.5)) drop-shadow(0 0 4px rgba(102, 255, 102, 0.5));
      }
    }

    .pedestrian {
      stroke: #111;
      stroke-width: 1.5px;
      filter: drop-shadow(0 0 2px rgba(255,255,255,0.5));
      transition: fill 0.3s ease;
    }

    .pedestrian.pulse {
      animation: pulseGlowPed 1.5s infinite ease-in-out;
    }

    @keyframes pulseGlowPed {
      0%, 100% {
        fill: #44ff44;
        filter: drop-shadow(0 0 2px rgba(68, 255, 68, 0.6));
      }
      50% {
        fill: #66ff66;
        filter: drop-shadow(0 0 3px rgba(102, 255, 102, 0.5));
      }
    }

    h2, h3, h4, h5 {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #eee;
      text-shadow: 0 0 6px rgba(0,255,0,0.6);
      margin: 4px 0;
    }

    .countdown {
      font-size: 1.8rem;
      margin-top: 12px;
      color: #aaffaa;
      font-weight: 700;
      text-shadow: 0 0 10px #44ff44;
    }

    .arrow {
      font-size: 16px;
      fill: #eee;
      pointer-events: none;
      user-select: none;
      dominant-baseline: middle;
      text-anchor: middle;
      font-weight: 700;
      filter: drop-shadow(0 0 1px black);
    }

    #lamp-tram {
      filter: drop-shadow(0 0 12px #1f1f2f);
      transition: fill 0.3s ease;
    }

    #lamp-tram.pulse {
      animation: pulseGlowTram 1.5s infinite ease-in-out;
    }

    @keyframes pulseGlowTram {
      0%, 100% {
        fill: #44ff44;
        filter: drop-shadow(0 0 2px rgba(68, 255, 68, 0.6));
      }
      50% {
        fill: #66ff66;
        filter: drop-shadow(0 0 3px rgba(102, 255, 102, 0.5));
      }
    }
  </style>
</head>
<body>

<h2 id="phase">Current Phase: --</h2>
<h4 id="timestamp">Connecting to MQTT...</h4>
<div class="countdown">Phase Change In: <span id="countdown"></span> s</div>

<h3>Best Phase: <span id="bestPhaseValue">--</span></h3>
<h5 id="bestPhaseTimestamp">Updated: --</h5>

<div class="svg-container">
<svg viewBox="0 0 400 400" aria-label="Traffic control intersection" role="img">
  <circle cx="200" cy="200" r="60" fill="#555" stroke="#222" stroke-width="3"/>

  <rect x="185" y="0" width="30" height="150" class="lane" />
  <rect x="215" y="0" width="30" height="150" class="lane" />
  <rect x="155" y="0" width="30" height="150" class="lane" />

  <rect x="185" y="250" width="30" height="150" class="lane" />
  <rect x="155" y="250" width="30" height="150" class="lane" />
  <rect x="215" y="250" width="30" height="150" class="lane" />

  <rect x="250" y="185" width="150" height="30" class="lane" />
  <rect x="250" y="215" width="150" height="30" class="lane" />
  <rect x="250" y="155" width="150" height="30" class="lane" />

  <rect x="0" y="185" width="150" height="30" class="lane" />
  <rect x="0" y="215" width="150" height="30" class="lane" />
  <rect x="0" y="155" width="150" height="30" class="lane" />

  <circle id="lamp-N-straight" class="lamp" cx="200" cy="110" r="10" fill="gray" />
  <text x="200" y="110" class="arrow" fill="white" font-weight="bold">↓</text>
  <circle id="lamp-N-left" class="lamp" cx="170" cy="110" r="10" fill="gray" />
  <text x="170" y="110" class="arrow" fill="white" font-weight="bold">←</text>
  <circle id="lamp-N-right" class="lamp" cx="230" cy="110" r="10" fill="gray" />
  <text x="230" y="110" class="arrow" fill="white" font-weight="bold">→</text>

  <circle id="lamp-S-straight" class="lamp" cx="200" cy="290" r="10" fill="gray" />
  <text x="200" y="290" class="arrow" fill="white" font-weight="bold">↑</text>
  <circle id="lamp-S-left" class="lamp" cx="170" cy="290" r="10" fill="gray" />
  <text x="170" y="290" class="arrow" fill="white" font-weight="bold">←</text>
  <circle id="lamp-S-right" class="lamp" cx="230" cy="290" r="10" fill="gray" />
  <text x="230" y="290" class="arrow" fill="white" font-weight="bold">→</text>

  <circle id="lamp-E-straight" class="lamp" cx="290" cy="200" r="10" fill="gray" />
  <text x="290" y="200" class="arrow" fill="white" font-weight="bold">←</text>
  <circle id="lamp-E-left" class="lamp" cx="290" cy="170" r="10" fill="gray" />
  <text x="290" y="170" class="arrow" fill="white" font-weight="bold">↑</text>
  <circle id="lamp-E-right" class="lamp" cx="290" cy="230" r="10" fill="gray" />
  <text x="290" y="230" class="arrow" fill="white" font-weight="bold">↓</text>

  <circle id="lamp-W-straight" class="lamp" cx="110" cy="200" r="10" fill="gray" />
  <text x="110" y="200" class="arrow" fill="white" font-weight="bold">→</text>
  <circle id="lamp-W-left" class="lamp" cx="110" cy="170" r="10" fill="gray" />
  <text x="110" y="170" class="arrow" fill="white" font-weight="bold">↑</text>
  <circle id="lamp-W-right" class="lamp" cx="110" cy="230" r="10" fill="gray" />
  <text x="110" y="230" class="arrow" fill="white" font-weight="bold">↓</text>

  <rect id="lamp-tram" x="190" y="180" width="20" height="40" fill="gray" rx="4" />
  <text x="200" y="205" fill="white" font-weight="bold" font-size="14px">Tram</text>

  <circle id="ped-N" class="pedestrian" cx="200" cy="140" r="5" fill="gray" />
  <circle id="ped-S" class="pedestrian" cx="200" cy="260" r="5" fill="gray" />
  <circle id="ped-E" class="pedestrian" cx="260" cy="200" r="5" fill="gray" />
  <circle id="ped-W" class="pedestrian" cx="140" cy="200" r="5" fill="gray" />

  <text x="200" y="30" text-anchor="middle" font-size="16" font-weight="bold" fill="white">North</text>
  <text x="200" y="380" text-anchor="middle" font-size="16" font-weight="bold" fill="white">South</text>
  <text x="380" y="200" text-anchor="middle" font-size="16" font-weight="bold" fill="white">East</text>
  <text x="20" y="200" text-anchor="middle" font-size="16" font-weight="bold" fill="white">West</text>
</svg>
</div>

<div id="phaseSelector" style="margin-top:20px; padding:10px; background:#222; color:#ddd; border-radius:8px;">
  <h3>Send Phases</h3>
</div>

<div class="live-data">
  <div id="live-data-container">
    <h3>Live Data:</h3>
    <pre id="countDisplay"></pre>
  </div>
</div>

<div id="controlPanel">
  <h3>Control</h3>
  <label for="modeSelect">Mode:</label>
  <select id="modeSelect">
    <option value="service">Service</option>
    <option value="normal">Normal</option>
    <option value="dynamic">Dynamic</option>
  </select>

  <div id="esp-reply" style="padding: 1rem; border-radius: 10px; background-color: #222; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin: 1rem 0;">
    <h3 style="margin-bottom: 0.5rem;">ESP32 Response</h3>
    <p><strong>Intersection:</strong> <span id="esp-inter">-</span></p>
    <p><strong>Mode:</strong> <span id="esp-mode">-</span></p>
    <p><strong>Phase:</strong> <span id="esp-phase">-</span></p>
    <p><strong>Status:</strong> <span id="esp-status">-</span></p>
  </div>
</div>

<script>
  const MQTT_CONFIG = {
    url: 'wss://your-broker.example.com:8083',
    username: 'YOUR_MQTT_USERNAME',
    password: 'YOUR_MQTT_PASSWORD',
    intersectionId: 'intersection-01'
  };

  const colorMap = {
    red: '#ff4444',
    green: '#44ff44',
    green_arrow: '#44ff44',
    gray: '#888'
  };

  const phases = {
    1: {
      name: "North-South Straight and Right Turn",
      North: { straight: "green", left: "red", right: "green_arrow" },
      South: { straight: "green", left: "red", right: "green_arrow" },
      East: { straight: "red", left: "red", right: "red" },
      West: { straight: "red", left: "red", right: "red" },
      tram: "red",
      pedestrian: { North: "red", South: "red", East: "green", West: "green" },
      duration: 15
    },
    2: {
      name: "North-South Left Turn",
      North: { straight: "red", left: "green_arrow", right: "red" },
      South: { straight: "red", left: "green_arrow", right: "red" },
      East: { straight: "red", left: "red", right: "red" },
      West: { straight: "red", left: "red", right: "red" },
      tram: "red",
      pedestrian: { North: "red", South: "red", East: "red", West: "red" },
      duration: 8
    },
    3: {
      name: "All Red",
      North: { straight: "red", left: "red", right: "red" },
      South: { straight: "red", left: "red", right: "red" },
      East: { straight: "red", left: "red", right: "red" },
      West: { straight: "red", left: "red", right: "red" },
      tram: "red",
      pedestrian: { North: "red", South: "red", East: "red", West: "red" },
      duration: 3
    },
    4: {
      name: "East-West Straight and Right Turn",
      North: { straight: "red", left: "red", right: "red" },
      South: { straight: "red", left: "red", right: "red" },
      East: { straight: "green", left: "red", right: "green_arrow" },
      West: { straight: "green", left: "red", right: "green_arrow" },
      tram: "red",
      pedestrian: { North: "green", South: "green", East: "red", West: "red" },
      duration: 15
    },
    5: {
      name: "East-West Left Turn",
      North: { straight: "red", left: "red", right: "red" },
      South: { straight: "red", left: "red", right: "red" },
      East: { straight: "red", left: "green_arrow", right: "red" },
      West: { straight: "red", left: "green_arrow", right: "red" },
      tram: "red",
      pedestrian: { North: "red", South: "red", East: "red", West: "red" },
      duration: 8
    },
    6: {
      name: "Tram Crossing",
      North: { straight: "red", left: "red", right: "red" },
      South: { straight: "red", left: "red", right: "red" },
      East: { straight: "red", left: "red", right: "red" },
      West: { straight: "red", left: "red", right: "red" },
      tram: "green",
      pedestrian: { North: "red", South: "red", East: "green", West: "green" },
      duration: 12
    },
    7: {
      name: "Pedestrian Crossing in All Directions",
      North: { straight: "red", left: "red", right: "red" },
      South: { straight: "red", left: "red", right: "red" },
      East: { straight: "red", left: "red", right: "red" },
      West: { straight: "red", left: "red", right: "red" },
      tram: "red",
      pedestrian: { North: "green", South: "green", East: "green", West: "green" },
      duration: 10
    }
  };

  const container = document.getElementById("phaseSelector");
  Object.entries(phases).forEach(([num, phase]) => {
    const btn = document.createElement("button");
    btn.textContent = `${num}: ${phase.name}`;
    btn.style.margin = "5px";
    btn.onclick = () => sendPhaseCommand(num);
    container.appendChild(btn);
  });

  function sendPhaseCommand(phaseNum) {
    if (!client || !client.connected) {
      alert("No MQTT connection");
      return;
    }

    const phase = phases[phaseNum];
    if (!phase) {
      alert("Unknown phase: " + phaseNum);
      return;
    }

    const now = new Date().toISOString();
    const selectedValue = document.getElementById("modeSelect").value;

    const msg = {
      intersection_id: MQTT_CONFIG.intersectionId,
      timestamp: now,
      phase_start: now,
      mode: selectedValue,
      phase: phaseNum,
      bestPhase: phaseNum,
      North: {
        straight: phase.North.straight,
        left: phase.North.left,
        right: phase.North.right,
      },
      South: {
        straight: phase.South.straight,
        left: phase.South.left,
        right: phase.South.right,
      },
      East: {
        straight: phase.East.straight,
        left: phase.East.left,
        right: phase.East.right,
      },
      West: {
        straight: phase.West.straight,
        left: phase.West.left,
        right: phase.West.right,
      },
      tram: phase.tram,
      pedestrian: {
        North: phase.pedestrian.North,
        South: phase.pedestrian.South,
        East: phase.pedestrian.East,
        West: phase.pedestrian.West,
      },
      duration: phase.duration,
      phase_duration: phase.duration,
    };

    const jsonMsg = JSON.stringify(msg);
    client.publish("command", jsonMsg, {}, (err) => {
      if (err) {
        alert("Publish error: " + err.message);
      } else {
        console.log("Command sent:", jsonMsg);
      }
    });
  }

  const lampMap = {
    'lamp-N-left':     { dir: 'North', turn: 'right' },
    'lamp-N-straight': { dir: 'North', turn: 'straight' },
    'lamp-N-right':    { dir: 'North', turn: 'left' },

    'lamp-S-left':     { dir: 'South', turn: 'left' },
    'lamp-S-straight': { dir: 'South', turn: 'straight' },
    'lamp-S-right':    { dir: 'South', turn: 'right' },

    'lamp-E-left':     { dir: 'East', turn: 'right' },
    'lamp-E-straight': { dir: 'East', turn: 'straight' },
    'lamp-E-right':    { dir: 'East', turn: 'left' },

    'lamp-W-left':     { dir: 'West', turn: 'left' },
    'lamp-W-straight': { dir: 'West', turn: 'straight' },
    'lamp-W-right':    { dir: 'West', turn: 'right' }
  };

  let lastPhase = null;
  const countdownEl = document.getElementById('countdown');
  let countdownTimer = null;

  function startCountdown(duration) {
    if (countdownTimer !== null) return;
    if (countdownTimer) clearInterval(countdownTimer);
    let countdown = duration;
    countdownEl.textContent = countdown;
    countdownTimer = setInterval(() => {
      countdown--;
      countdownEl.textContent = countdown;
      if (countdown <= 0) {
        clearInterval(countdownTimer);
        countdownTimer = null;
      }
    }, 1000);
  }

  function setPulse(id, on) {
    const el = document.getElementById(id);
    if (!el) return;
    if (on) el.classList.add('pulse');
    else el.classList.remove('pulse');
  }

  function updateState(data) {
    document.getElementById('phase').textContent = `Phase: ${data.phase}`;
    document.getElementById('timestamp').textContent = `Updated: ${new Date(data.timestamp).toLocaleTimeString()}`;

    Object.keys(lampMap).forEach(lampId => {
      const { dir, turn } = lampMap[lampId];
      const lamp = document.getElementById(lampId);
      if (!lamp) return;

      const stateColor = data[dir][turn];
      lamp.setAttribute('fill', colorMap[stateColor] || '#888');
      setPulse(lampId, stateColor === 'green' || stateColor === 'green_arrow');
    });

    const tramLamp = document.getElementById('lamp-tram');
    tramLamp.setAttribute('fill', colorMap[data.tram] || '#888');
    setPulse('lamp-tram', data.tram === 'green');

    ['North', 'South', 'East', 'West'].forEach(dir => {
      const pedId = 'ped-' + dir.charAt(0);
      const ped = document.getElementById(pedId);
      if (!ped) return;
      const state = data.pedestrian ? data.pedestrian[dir] : undefined;
      ped.setAttribute('fill', colorMap[state] || '#888');
      setPulse(pedId, state === 'green');
    });
  }

  function updateBestPhase(data) {
    document.getElementById('bestPhaseValue').textContent = data.bestPhase;
    const date = new Date(data.timestamp);
    document.getElementById('bestPhaseTimestamp').textContent = "Updated: " + date.toLocaleTimeString();
  }

  function updateCountDisplay(data) {
    const countDisplay = document.getElementById('countDisplay');
    if (!countDisplay) return;

    if (data.counts && typeof data.counts === 'object') {
      let text = '';
      for (const direction in data.counts) {
        text += `${direction}:\n`;
        const lanes = data.counts[direction];
        for (const lane in lanes) {
          text += `  ${lane}: ${lanes[lane]}\n`;
        }
      }
      countDisplay.textContent = text;
    } else {
      countDisplay.textContent = "Invalid JSON format received on the count topic.";
    }
  }

  const client = mqtt.connect(MQTT_CONFIG.url, {
    username: MQTT_CONFIG.username,
    password: MQTT_CONFIG.password
  });

  client.on('connect', () => {
    console.log('MQTT connection established.');
    client.subscribe('phase/state');
    client.subscribe('phase/best');
    client.subscribe('count');
    client.subscribe('reply');
  });

  client.on('message', (topic, message) => {
    try {
      const data = JSON.parse(message.toString());

      if (topic === 'phase/best') {
        updateBestPhase(data);
      } else if (topic === 'count') {
        updateCountDisplay(data);
      } else if (topic === 'phase/state') {
        const selectedValue = document.getElementById("modeSelect").value;
        if (selectedValue === "service") {
          updateState(data);
          lastPhase = data.phase;
        } else if (selectedValue === "dynamic" || selectedValue === "normal") {
          if (data.phase !== lastPhase) {
            updateState(data);
            startCountdown(data.phase_duration || 15);
            lastPhase = data.phase;
          }
        }
      } else if (topic === 'reply') {
        document.getElementById('esp-inter').textContent = data.intersection_id || '-';
        document.getElementById('esp-mode').textContent = data.mode || '-';
        document.getElementById('esp-phase').textContent = data.phase !== undefined ? data.phase : '-';
        document.getElementById('esp-status').textContent = data.status || '-';
      }
    } catch(e) {
      console.error('Invalid MQTT message:', e);
    }
  });

  client.on('error', err => {
    console.error('MQTT error:', err);
  });
</script>

</body>
</html>
