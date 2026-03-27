<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Trip — {{ $trip->driver_name }} · Route Eye</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #0f172a; color: #e2e8f0; height: 100vh; display: flex; flex-direction: column; }

        /* Top bar */
        .topbar {
            display: flex; align-items: center; gap: 14px;
            padding: 12px 20px;
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            box-shadow: 0 4px 24px rgba(99,102,241,.4);
            z-index: 10; flex-shrink: 0;
        }
        .topbar .logo { font-size: 22px; }
        .topbar h1 { font-size: 15px; font-weight: 800; letter-spacing: -.3px; }
        .topbar p  { font-size: 11px; color: #c7d2fe; }
        .topbar .badge {
            margin-left: auto;
            display: flex; align-items: center; gap: 6px;
            background: rgba(255,255,255,.15); padding: 6px 14px; border-radius: 999px;
            font-size: 10px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase;
        }
        .dot { width: 8px; height: 8px; border-radius: 50%; background: #34d399; animation: pulse 1.2s infinite; }
        @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.6;transform:scale(.85)} }

        /* Map */
        #share-map { flex: 1; width: 100%; }

        /* Bottom info card */
        .info-card {
            position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
            background: rgba(15,23,42,.9); backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,.1); border-radius: 20px;
            padding: 16px 24px; display: flex; gap: 24px; align-items: center;
            box-shadow: 0 8px 32px rgba(0,0,0,.5); z-index: 1000;
            min-width: 300px; max-width: 90vw;
        }
        .info-item { display: flex; flex-direction: column; gap: 2px; }
        .info-label { font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: .8px; color: #64748b; }
        .info-value { font-size: 14px; font-weight: 800; color: #f1f5f9; }
        .status-badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 12px; border-radius: 999px; font-size: 10px;
            font-weight: 800; text-transform: uppercase; letter-spacing: .5px;
        }
        .status-active   { background: rgba(16,185,129,.15); color: #34d399; }
        .status-standby  { background: rgba(245,158,11,.15);  color: #fbbf24; }
        .status-completed{ background: rgba(99,102,241,.15);  color: #a5b4fc; }

        /* Geofence alert toast */
        #geo-alert {
            position: fixed; top: 80px; left: 50%; transform: translateX(-50%);
            background: #ef4444; color: #fff; border-radius: 12px;
            padding: 10px 24px; font-size: 13px; font-weight: 800;
            z-index: 2000; display: none; animation: shake .3s;
            box-shadow: 0 4px 16px rgba(239,68,68,.5);
        }
        @keyframes shake { 0%,100%{transform:translateX(-50%)} 25%{transform:translateX(calc(-50%-6px))} 75%{transform:translateX(calc(-50%+6px))} }
    </style>
</head>
<body>

<!-- Top bar -->
<div class="topbar">
    <span class="logo">🗺️</span>
    <div>
        <h1>{{ $trip->driver_name }}'s Trip</h1>
        <p>Route Eye · Live Tracking</p>
    </div>
    <div class="badge">
        <span class="dot"></span>
        {{ $trip->status === 'active' ? 'Live' : ucfirst($trip->status) }}
    </div>
</div>

<!-- Geofence alert -->
<div id="geo-alert">⚠️ Geofence alert: <span id="geo-alert-name"></span></div>

<!-- Map -->
<div id="share-map"></div>

<!-- Info card -->
<div class="info-card">
    <div class="info-item">
        <span class="info-label">Driver</span>
        <span class="info-value">{{ $trip->driver_name }}</span>
    </div>
    @if($trip->customer_name)
    <div class="info-item">
        <span class="info-label">Customer</span>
        <span class="info-value">{{ $trip->customer_name }}</span>
    </div>
    @endif
    <div class="info-item">
        <span class="info-label">Status</span>
        <span class="status-badge status-{{ $trip->status }}">
            {{ ucfirst($trip->status) }}
        </span>
    </div>
    @if($trip->started_at)
    <div class="info-item">
        <span class="info-label">Started</span>
        <span class="info-value">{{ $trip->started_at->format('H:i') }}</span>
    </div>
    @endif
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const tripId  = {{ $trip->id }};
const initLat = {{ $trip->current_lat ?? $trip->start_lat }};
const initLng = {{ $trip->current_lng ?? $trip->start_lng }};
const endLat  = {{ $trip->end_lat }};
const endLng  = {{ $trip->end_lng }};

// Build map
const map = L.map('share-map', { zoomControl: true }).setView([initLat, initLng], 14);
L.tileLayer('https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

// Driver marker (custom icon)
const driverIcon = L.divIcon({
    html: '<div style="width:36px;height:36px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border:3px solid #fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 4px 12px rgba(99,102,241,.5)">🚗</div>',
    className: '', iconSize: [36,36], iconAnchor: [18,18]
});
const destIcon = L.divIcon({
    html: '<div style="width:30px;height:30px;background:#ef4444;border:3px solid #fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;box-shadow:0 4px 12px rgba(239,68,68,.4)">📍</div>',
    className: '', iconSize: [30,30], iconAnchor: [15,15]
});

let driverMarker = L.marker([initLat, initLng], { icon: driverIcon })
    .bindPopup('Driver: {{ $trip->driver_name }}').addTo(map);

if (endLat !== 0 || endLng !== 0) {
    L.marker([endLat, endLng], { icon: destIcon })
        .bindPopup('Destination').addTo(map);
}

// Route polyline
let routeLine = null;

// Poll for live position every 3 seconds
let lastLat = initLat, lastLng = initLng;
const trailPoints = [[initLat, initLng]];
const trail = L.polyline(trailPoints, { color: '#6366f1', weight: 3, opacity: .8, dashArray: '6 4' }).addTo(map);

function poll() {
    fetch(`/api/trips/${tripId}/location`)
        .then(r => r.ok ? r.json() : null)
        .then(data => {
            if (!data) return;
            const lat = parseFloat(data.current_lat);
            const lng = parseFloat(data.current_lng);
            if (lat === 0 && lng === 0) return;
            if (lat !== lastLat || lng !== lastLng) {
                driverMarker.setLatLng([lat, lng]);
                trailPoints.push([lat, lng]);
                trail.setLatLngs(trailPoints);
                map.panTo([lat, lng], { animate: true, duration: 1 });
                lastLat = lat; lastLng = lng;
            }
        })
        .catch(() => {});
}

if ({{ $trip->status === 'active' ? 'true' : 'false' }}) {
    setInterval(poll, 3000);
}
</script>
</body>
</html>
