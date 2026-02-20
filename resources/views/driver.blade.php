<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver - GPS Tracker</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
    crossorigin=""/>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .driver-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #667eea;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .status-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            text-align: center;
        }

        .status-card .status {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .status-card .info {
            font-size: 14px;
            opacity: 0.9;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            color: #333;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 20px 0;
        }

        .stat-box {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-box .label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }

        .stat-box .value {
            font-size: 20px;
            font-weight: bold;
            color: #667eea;
        }

        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .gps-indicator {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 10px;
            background: #f0f8ff;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .gps-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ccc;
        }

        .gps-dot.active {
            background: #4ade80;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        #map {
            height: 300px;
            border-radius: 10px;
            margin: 20px 0;
            display: none;
        }

        #map.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="driver-container">
        <div class="header">
            <h1>🚗 Driver Mode</h1>
            <p>Real-time GPS Tracking</p>
        </div>

        <div class="status-card">
            <div class="status" id="tripStatus">Ready to Start</div>
            <div class="info" id="tripInfo">Enter trip details below</div>
        </div>

        <div id="setupForm">
            <div class="form-group">
                <label>Driver Name</label>
                <input type="text" id="driverName" placeholder="Your name">
            </div>
            <div class="form-group">
                <label>Phone Number (Optional)</label>
                <input type="tel" id="driverPhone" placeholder="+1234567890">
            </div>
            <div class="form-group">
                <label>Trip ID (From Customer App)</label>
                <input type="text" id="tripId" placeholder="Enter trip ID or leave blank for new trip">
            </div>

            <button class="btn btn-primary" onclick="startTrip()">Start Trip</button>
        </div>

        <div id="trackingPanel" style="display: none;">
            <div class="gps-indicator">
                <div class="gps-dot" id="gpsIndicator"></div>
                <span id="gpsStatus">GPS: Inactive</span>
            </div>

            <div class="stats-grid">
                <div class="stat-box">
                    <div class="label">Updates Sent</div>
                    <div class="value" id="updateCount">0</div>
                </div>
                <div class="stat-box">
                    <div class="label">Speed</div>
                    <div class="value" id="currentSpeed">0 km/h</div>
                </div>
            </div>

            <div id="map"></div>

            <button class="btn btn-danger" onclick="endTrip()">End Trip</button>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin=""></script>

    <script>
        let tripId = null;
        let gpsWatchId = null;
        let updateInterval = null;
        let updateCount = 0;
        let map = null;
        let marker = null;
        let lastPosition = null;
        let lastUpdateTime = null;

        function startTrip() {
            const driverName = document.getElementById('driverName').value.trim();
            const driverPhone = document.getElementById('driverPhone').value.trim();
            const inputTripId = document.getElementById('tripId').value.trim();

            if (!driverName) {
                alert('Please enter your name');
                return;
            }

            // Hide setup form, show tracking panel
            document.getElementById('setupForm').style.display = 'none';
            document.getElementById('trackingPanel').style.display = 'block';
            document.getElementById('tripStatus').textContent = 'Trip Active';
            document.getElementById('tripInfo').textContent = 'GPS tracking in progress...';

            if (inputTripId) {
                tripId = inputTripId;
                startGPSTracking();
            } else {
                // For demo, use a fake trip ID. In production, create via API
                tripId = 'TRIP-' + Date.now();
                startGPSTracking();
            }

            // Initialize map
            initMap();
        }

        function initMap() {
            document.getElementById('map').classList.add('show');
            map = L.map('map').setView([28.6139, 77.2090], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            const carIcon = L.divIcon({
                html: '<div style="font-size: 24px;">🚗</div>',
                className: 'car-icon',
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });

            marker = L.marker([28.6139, 77.2090], {icon: carIcon}).addTo(map);
        }

        function startGPSTracking() {
            if (!"geolocation" in navigator) {
                alert('GPS not supported on this device');
                return;
            }

            document.getElementById('gpsIndicator').classList.add('active');
            document.getElementById('gpsStatus').textContent = 'GPS: Active';

            // Watch position with high accuracy
            gpsWatchId = navigator.geolocation.watchPosition(
                handlePositionUpdate,
                handleGPSError,
                {
                    enableHighAccuracy: true,
                    timeout: 5000,
                    maximumAge: 0
                }
            );

            console.log('GPS tracking started for trip:', tripId);
        }

        function handlePositionUpdate(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            const speed = position.coords.speed ? (position.coords.speed * 3.6).toFixed(1) : 0; // m/s to km/h
            const accuracy = position.coords.accuracy;

            console.log('GPS Update:', {lat, lng, speed, accuracy});

            // Update map
            if (marker && map) {
                marker.setLatLng([lat, lng]);
                map.setView([lat, lng], 15);
            }

            // Calculate speed if not provided
            let calculatedSpeed = 0;
            if (lastPosition && lastUpdateTime) {
                const distance = calculateDistance(lastPosition.lat, lastPosition.lng, lat, lng);
                const timeDiff = (Date.now() - lastUpdateTime) / 1000; // seconds
                calculatedSpeed = (distance / timeDiff) * 3.6; // km/h
            }

            lastPosition = {lat, lng};
            lastUpdateTime = Date.now();

            // Update UI
            document.getElementById('currentSpeed').textContent = (speed || calculatedSpeed.toFixed(1)) + ' km/h';

            // Send to server
            sendLocationUpdate(lat, lng, speed || calculatedSpeed, accuracy);
        }

        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371e3; // Earth radius in meters
            const φ1 = lat1 * Math.PI / 180;
            const φ2 = lat2 * Math.PI / 180;
            const Δφ = (lat2 - lat1) * Math.PI / 180;
            const Δλ = (lon2 - lon1) * Math.PI / 180;

            const a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
                    Math.cos(φ1) * Math.cos(φ2) *
                    Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

            return R * c; // meters
        }

        function sendLocationUpdate(lat, lng, speed, accuracy) {
            fetch(`/api/trips/${tripId}/location`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    latitude: lat,
                    longitude: lng,
                    speed: speed,
                    accuracy: accuracy
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCount++;
                    document.getElementById('updateCount').textContent = updateCount;
                    console.log('Location sent successfully');
                }
            })
            .catch(error => {
                console.error('Error sending location:', error);
            });
        }

        function handleGPSError(error) {
            console.error('GPS Error:', error);
            document.getElementById('gpsStatus').textContent = 'GPS: Error - ' + error.message;
            document.getElementById('gpsIndicator').classList.remove('active');
        }

        function endTrip() {
            if (!confirm('Are you sure you want to end this trip?')) {
                return;
            }

            // Stop GPS tracking
            if (gpsWatchId) {
                navigator.geolocation.clearWatch(gpsWatchId);
            }

            // End trip via API
            fetch(`/api/trips/${tripId}/end`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('tripStatus').textContent = 'Trip Completed';
                document.getElementById('tripInfo').textContent = `Total updates sent: ${updateCount}`;
                document.getElementById('gpsIndicator').classList.remove('active');
                document.getElementById('gpsStatus').textContent = 'GPS: Inactive';
                
                setTimeout(() => {
                    location.reload();
                }, 3000);
            })
            .catch(error => {
                console.error('Error ending trip:', error);
                alert('Error ending trip. Please try again.');
            });
        }
    </script>
</body>
</html>
