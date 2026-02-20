<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>App</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Leaflet CSS -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""/>
        
        <!-- Leaflet Routing Machine CSS -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
        <!-- Leaflet Control Geocoder CSS -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />

        <!-- Styles -->
        <style>
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */html{line-height:1.15;-webkit-text-size-adjust:100%}body{margin:0}a{background-color:transparent}[hidden]{display:none}html{font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;line-height:1.5}*,:after,:before{box-sizing:border-box;border:0 solid #e2e8f0}a{color:inherit;text-decoration:inherit}svg,video{display:block;vertical-align:middle}video{max-width:100%;height:auto}.bg-white{--bg-opacity:1;background-color:#fff;background-color:rgba(255,255,255,var(--bg-opacity))}.bg-gray-100{--bg-opacity:1;background-color:#f7fafc;background-color:rgba(247,250,252,var(--bg-opacity))}.border-gray-200{--border-opacity:1;border-color:#edf2f7;border-color:rgba(237,242,247,var(--border-opacity))}.border-t{border-top-width:1px}.flex{display:flex}.grid{display:grid}.hidden{display:none}.items-center{align-items:center}.justify-center{justify-content:center}.font-semibold{font-weight:600}.h-5{height:1.25rem}.h-8{height:2rem}.h-16{height:4rem}.text-sm{font-size:.875rem}.text-lg{font-size:1.125rem}.leading-7{line-height:1.75rem}.mx-auto{margin-left:auto;margin-right:auto}.ml-1{margin-left:.25rem}.mt-2{margin-top:.5rem}.mr-2{margin-right:.5rem}.ml-2{margin-left:.5rem}.mt-4{margin-top:1rem}.ml-4{margin-left:1rem}.mt-8{margin-top:2rem}.ml-12{margin-left:3rem}.-mt-px{margin-top:-1px}.max-w-6xl{max-width:72rem}.min-h-screen{min-height:100vh}.overflow-hidden{overflow:hidden}.p-6{padding:1.5rem}.py-4{padding-top:1rem;padding-bottom:1rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.pt-8{padding-top:2rem}.fixed{position:fixed}.relative{position:relative}.top-0{top:0}.right-0{right:0}.shadow{box-shadow:0 1px 3px 0 rgba(0,0,0,.1),0 1px 2px 0 rgba(0,0,0,.06)}.text-center{text-align:center}.text-gray-200{--text-opacity:1;color:#edf2f7;color:rgba(237,242,247,var(--text-opacity))}.text-gray-300{--text-opacity:1;color:#e2e8f0;color:rgba(226,232,240,var(--text-opacity))}.text-gray-400{--text-opacity:1;color:#cbd5e0;color:rgba(203,213,224,var(--text-opacity))}.text-gray-500{--text-opacity:1;color:#a0aec0;color:rgba(160,174,192,var(--text-opacity))}.text-gray-600{--text-opacity:1;color:#718096;color:rgba(113,128,150,var(--text-opacity))}.text-gray-700{--text-opacity:1;color:#4a5568;color:rgba(74,85,104,var(--text-opacity))}.text-gray-900{--text-opacity:1;color:#1a202c;color:rgba(26,32,44,var(--text-opacity))}.underline{text-decoration:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.w-5{width:1.25rem}.w-8{width:2rem}.w-auto{width:auto}.grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}@media (min-width:640px){.sm\:rounded-lg{border-radius:.5rem}.sm\:block{display:block}.sm\:items-center{align-items:center}.sm\:justify-start{justify-content:flex-start}.sm\:justify-between{justify-content:space-between}.sm\:h-20{height:5rem}.sm\:ml-0{margin-left:0}.sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}.sm\:pt-0{padding-top:0}.sm\:text-left{text-align:left}.sm\:text-right{text-align:right}}@media (min-width:768px){.md\:border-t-0{border-top-width:0}.md\:border-l{border-left-width:1px}.md\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (min-width:1024px){.lg\:px-8{padding-left:2rem;padding-right:2rem}}@media (prefers-color-scheme:dark){.dark\:bg-gray-800{--bg-opacity:1;background-color:#2d3748;background-color:rgba(45,55,72,var(--bg-opacity))}.dark\:bg-gray-900{--bg-opacity:1;background-color:#1a202c;background-color:rgba(26,32,44,var(--bg-opacity))}.dark\:border-gray-700{--border-opacity:1;border-color:#4a5568;border-color:rgba(74,85,104,var(--border-opacity))}.dark\:text-white{--text-opacity:1;color:#fff;color:rgba(255,255,255,var(--text-opacity))}.dark\:text-gray-400{--text-opacity:1;color:#cbd5e0;color:rgba(203,213,224,var(--text-opacity))}.dark\:text-gray-500{--tw-text-opacity:1;color:#6b7280;color:rgba(107,114,128,var(--tw-text-opacity))}}
        </style>

        <style>
            #map {
                height: 100%;
            }
            html,
            body {
                height: 100%;
                margin: 0;
                padding: 0;
            }
        </style>
        <style>
            /* Locate Me Button */
            .locate-btn {
                position: absolute;
                bottom: 20px;
                right: 20px;
                z-index: 1000;
                background: white;
                padding: 10px;
                border-radius: 50%;
                box-shadow: 0 2px 5px rgba(0,0,0,0.3);
                cursor: pointer;
                border: none;
                width: 50px;
                height: 50px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
            }
            .locate-btn:hover {
                background: #f0f0f0;
            }

            /* Hide Routing Instructions (Too bulky for tracking app) */
            .leaflet-routing-container {
                display: none !important;
            }

            /* Mobile Adjustments */
            @media (max-width: 600px) {
                .leaflet-control-geocoder {
                    max-width: 250px !important;
                }
            }
        </style>
        <style>
            /* Loading Spinner */
            #loading {
                display: none;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                z-index: 2000;
                background: rgba(255, 255, 255, 0.9);
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 0 10px rgba(0,0,0,0.2);
                text-align: center;
                font-weight: bold;
            }
            .spinner {
                border: 4px solid #f3f3f3;
                border-top: 4px solid #3498db;
                border-radius: 50%;
                width: 30px;
                height: 30px;
                animation: spin 1s linear infinite;
                margin: 0 auto 10px;
            }
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        </style>
        <style>
            /* Modern Search Panel */
            .search-panel {
                position: absolute;
                top: 20px;
                left: 20px;
                z-index: 1000;
                background: rgba(30, 30, 30, 0.95);
                padding: 20px;
                border-radius: 15px;
                width: 90%;
                max-width: 400px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            }

            .input-group {
                position: relative;
                margin-bottom: 15px;
            }

            .input-group input {
                width: 100%;
                padding: 15px;
                padding-left: 50px;
                border: 2px solid #444;
                border-radius: 12px;
                background: rgba(255,255,255,0.1);
                color: #fff;
                font-size: 16px;
                transition: all 0.3s;
            }

            .input-group input::placeholder {
                color: #aaa;
            }

            .input-group input:focus {
                outline: none;
                border-color: #4a9eff;
                background: rgba(255,255,255,0.15);
            }

            .input-icon {
                position: absolute;
                left: 15px;
                top: 50%;
                transform: translateY(-50%);
                font-size: 24px;
            }

            .swap-btn {
                position: absolute;
                right: -15px;
                top: 50%;
                transform: translate(50%, -50%);
                background: rgba(255,255,255,0.2);
                border: none;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                cursor: pointer;
                font-size: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s;
                z-index: 10;
            }

            .swap-btn:hover {
                background: rgba(255,255,255,0.3);
                transform: translate(50%, -50%) rotate(180deg);
            }

            .transport-modes {
                display: flex;
                gap: 15px;
                margin-top: 20px;
                justify-content: space-between;
            }

            .transport-btn {
                flex: 1;
                padding: 12px;
                border: none;
                border-radius: 10px;
                background: rgba(255,255,255,0.1);
                cursor: pointer;
                transition: all 0.3s;
                font-size: 24px;
            }

            .transport-btn:hover {
                background: rgba(255,255,255,0.2);
            }

            .transport-btn.active {
                background: #1a7a8a;
                transform: scale(1.05);
            }

            /* Hide default geocoder */
            .leaflet-control-geocoder {
                display: none !important;
            }

            /* Suggestions dropdown */
            .suggestions {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: rgba(20, 20, 20, 0.98);
                border-radius: 10px;
                margin-top: 5px;
                max-height: 200px;
                overflow-y: auto;
                z-index: 1001;
                display: none;
            }

            .suggestions.show {
                display: block;
            }

            .suggestion-item {
                padding: 12px 15px;
                cursor: pointer;
                color: #fff;
                border-bottom: 1px solid #333;
                transition: background 0.2s;
            }

            .suggestion-item:hover {
                background: rgba(74, 158, 255, 0.3);
            }

            .suggestion-item:last-child {
                border-bottom: none;
            }

            /* Mobile responsive */
            @media (max-width: 600px) {
                .search-panel {
                    width: calc(100% - 40px);
                }
            }

            /* Route Info Panel */
            .route-info {
                position: absolute;
                bottom: 20px;
                left: 20px;
                z-index: 1000;
                background: rgba(30, 30, 30, 0.95);
                padding: 15px 20px;
                border-radius: 12px;
                color: #fff;
                min-width: 300px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.3);
                display: none;
            }

            .route-info.show {
                display: block;
            }

            .route-info-header {
                font-size: 14px;
                color: #aaa;
                margin-bottom: 10px;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .route-stat {
                display: flex;
                justify-content: space-between;
                margin: 8px 0;
                font-size: 16px;
            }

            .route-stat .label {
                color: #aaa;
            }

            .route-stat .value {
                font-weight: bold;
                color: #4a9eff;
            }

            .progress-bar {
                width: 100%;
                height: 6px;
                background: rgba(255,255,255,0.2);
                border-radius: 3px;
                margin-top: 12px;
                overflow: hidden;
            }

            .progress-fill {
                height: 100%;
                background: linear-gradient(90deg, #4a9eff, #1a7a8a);
                width: 0%;
                transition: width 0.3s;
            }

            /* Trip Details Panel */
            .trip-details {
                position: absolute;
                top: 20px;
                right: 20px;
                z-index: 1000;
                background: rgba(30, 30, 30, 0.95);
                padding: 20px;
                border-radius: 15px;
                color: #fff;
                width: 320px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.3);
                display: none;
            }

            .trip-details.show {
                display: block;
            }

            .trip-header {
                font-size: 18px;
                font-weight: bold;
                margin-bottom: 15px;
                color: #4a9eff;
                border-bottom: 2px solid #444;
                padding-bottom: 10px;
            }

            .trip-section {
                margin: 15px 0;
            }

            .trip-label {
                font-size: 12px;
                color: #888;
                text-transform: uppercase;
                letter-spacing: 1px;
                margin-bottom: 5px;
            }

            .trip-value {
                font-size: 15px;
                color: #fff;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .trip-icon {
                font-size: 20px;
            }

            .transport-mode-display {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: rgba(74, 158, 255, 0.2);
                padding: 8px 15px;
                border-radius: 8px;
                margin-top: 5px;
            }

            @media (max-width: 600px) {
                .trip-details {
                    width: calc(100% - 40px);
                    top: auto;
                    bottom: 80px;
                    right: 20px;
                }
            }

            /* SOS Emergency Button */
            .sos-btn {
                position: absolute;
                top: 50%;
                right: 20px;
                transform: translateY(-50%);
                z-index: 1000;
                background: linear-gradient(135deg, #ff0000, #cc0000);
                color: white;
                padding: 15px;
                border-radius: 50%;
                box-shadow: 0 4px 15px rgba(255,0,0,0.4);
                cursor: pointer;
                border: 3px solid white;
                width: 70px;
                height: 70px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                font-weight: bold;
                transition: all 0.3s;
            }

            .sos-btn:hover {
                transform: translateY(-50%) scale(1.1);
                box-shadow: 0 6px 20px rgba(255,0,0,0.6);
            }

            .sos-btn-text {
                font-size: 12px;
                margin-top: 3px;
            }

            @keyframes pulse {
                0%, 100% {
                    box-shadow: 0 4px 15px rgba(255,0,0,0.4);
                }
                50% {
                    box-shadow: 0 4px 25px rgba(255,0,0,0.8);
                }
            }

            /* Emergency Modal */
            .emergency-modal {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.9);
                z-index: 2000;
                display: none;
                align-items: center;
                justify-content: center;
            }

            .emergency-modal.show {
                display: flex;
            }

            .emergency-content {
                background: rgba(30, 30, 30, 0.98);
                padding: 30px;
                border-radius: 15px;
                max-width: 400px;
                width: 90%;
                color: white;
            }

            .emergency-header {
                font-size: 24px;
                font-weight: bold;
                color: #ff4444;
                margin-bottom: 20px;
                text-align: center;
            }

            .emergency-option {
                background: rgba(255,255,255,0.1);
                padding: 15px;
                margin: 10px 0;
                border-radius: 10px;
                cursor: pointer;
                transition: all 0.3s;
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .emergency-option:hover {
                background: rgba(255,255,255,0.2);
                transform: translateX(5px);
            }

            .emergency-icon {
                font-size: 30px;
            }

            .close-emergency {
                background: #666;
                color: white;
                padding: 12px;
                border: none;
                border-radius: 8px;
                width: 100%;
                margin-top: 20px;
                cursor: pointer;
                font-size: 16px;
            }

            /* Route deviation warning */
            .deviation-warning {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: rgba(255, 0, 0, 0.95);
                color: white;
                padding: 20px 30px;
                border-radius: 12px;
                font-size: 18px;
                font-weight: bold;
                z-index: 2500;
                display: none;
                box-shadow: 0 0 30px rgba(255,0,0,0.8);
                animation: shake 0.5s;
            }

            .deviation-warning.show {
                display: block;
            }

            @keyframes shake {
                0%, 100% { transform: translate(-50%, -50%); }
                25% { transform: translate(-52%, -50%); }
                75% { transform: translate(-48%, -50%); }
            }
        </style>
    </head>
    <body class="antialiased">
    
        <div id="map"></div>
        
        <!-- Modern Search Panel -->
        <div class="search-panel">
            <div class="input-group">
                <span class="input-icon">🔵</span>
                <input type="text" id="startInput" placeholder="Your location" readonly>
                <button class="swap-btn" onclick="swapLocations()">⇅</button>
            </div>
            <div class="input-group">
                <span class="input-icon">📍</span>
                <input type="text" id="destInput" placeholder="Choose destination" autocomplete="off">
                <div class="suggestions" id="suggestions"></div>
            </div>
            <div class="transport-modes">
                <button class="transport-btn active" data-mode="car" onclick="selectTransport(this, 'car')">🚗</button>
                <button class="transport-btn" data-mode="bike" onclick="selectTransport(this, 'bike')">🏍️</button>
                <button class="transport-btn" data-mode="bus" onclick="selectTransport(this, 'bus')">🚌</button>
                <button class="transport-btn" data-mode="walk" onclick="selectTransport(this, 'walk')">🚶</button>
            </div>
        </div>

        <div id="loading">
            <div class="spinner"></div>
            <div>Calculating Route...</div>
        </div>
        
        <button class="locate-btn" onclick="locateUser()" title="Locate Me">📍</button>

        <!-- Route Information Panel -->
        <div class="route-info" id="routeInfo">
            <div class="route-info-header">Route Information</div>
            <div class="route-stat">
                <span class="label">Distance:</span>
                <span class="value" id="routeDistance">--</span>
            </div>
            <div class="route-stat">
                <span class="label">Duration:</span>
                <span class="value" id="routeDuration">--</span>
            </div>
            <div class="route-stat">
                <span class="label">ETA:</span>
                <span class="value" id="routeETA">--</span>
            </div>
            <div class="route-stat">
                <span class="label">Progress:</span>
                <span class="value" id="routeProgress">0%</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill"></div>
            </div>
        </div>

        <!-- Trip Details Panel -->
        <div class="trip-details" id="tripDetails">
            <div class="trip-header">🚗 Trip Details</div>
            
            <div class="trip-section">
                <div class="trip-label">From</div>
                <div class="trip-value">
                    <span class="trip-icon">🔵</span>
                    <span id="tripStart">--</span>
                </div>
            </div>

            <div class="trip-section">
                <div class="trip-label">To</div>
                <div class="trip-value">
                    <span class="trip-icon">📍</span>
                    <span id="tripEnd">--</span>
                </div>
            </div>

            <div class="trip-section">
                <div class="trip-label">Transport Mode</div>
                <div class="transport-mode-display">
                    <span id="tripModeIcon">🚗</span>
                    <span id="tripModeName">Car</span>
                </div>
            </div>

            <div class="trip-section">
                <div class="trip-label">Trip Summary</div>
                <div style="background: rgba(255,255,255,0.05); padding: 12px; border-radius: 8px; margin-top: 8px;">
                    <div style="display: flex; justify-content: space-between; margin: 5px 0;">
                        <span style="color: #aaa;">Distance:</span>
                        <span style="color: #4a9eff; font-weight: bold;" id="tripSummaryDist">-- km</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin: 5px 0;">
                        <span style="color: #aaa;">Duration:</span>
                        <span style="color: #4a9eff; font-weight: bold;" id="tripSummaryTime">-- min</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin: 5px 0;">
                        <span style="color: #aaa;">Status:</span>
                        <span style="color: #4a9eff; font-weight: bold;" id="tripStatus">Ready</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- SOS Emergency Button -->
        <button class="sos-btn" onclick="showEmergency()" title="Emergency SOS">
            🆘
            <div class="sos-btn-text">SOS</div>
        </button>

        <!-- Deviation Warning -->
        <div class="deviation-warning" id="deviationWarning">
            ⚠️ WARNING: You are off-route!
        </div>

        <!-- Emergency Modal -->
        <div class="emergency-modal" id="emergencyModal">
            <div class="emergency-content">
                <div class="emergency-header">🚨 EMERGENCY</div>
                <div class="emergency-option" onclick="callEmergency('112')">
                    <span class="emergency-icon">📞</span>
                    <div>
                        <div style="font-weight: bold;">Emergency Helpline</div>
                        <div style="font-size: 14px; color: #aaa;">Call 112</div>
                    </div>
                </div>
                <div class="emergency-option" onclick="sendSOS()">
                    <span class="emergency-icon">📱</span>
                    <div>
                        <div style="font-weight: bold;">Alert Emergency Contact</div>
                        <div style="font-size: 14px; color: #aaa;">Send location via SMS</div>
                    </div>
                </div>
                <div class="emergency-option" onclick="shareLocation()">
                    <span class="emergency-icon">📍</span>
                    <div>
                        <div style="font-weight: bold;">Share Live Location</div>
                        <div style="font-size: 14px; color: #aaa;">Copy location link</div>
                    </div>
                </div>
                <button class="close-emergency" onclick="closeEmergency()">Cancel</button>
            </div>
        </div>

        <script src="{{ asset('js/app.js') }}"></script>
        
        <!-- Leaflet JS -->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>

        <!-- Leaflet Routing Machine -->
        <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
        <!-- Leaflet Control Geocoder -->
        <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
        
        <script>
            let map;
            let marker;
            let routingControl;
            let carIcon;
            let animationFrameId;
            let isAnimating = false;
            let transportMode = 'car';
            let startLocation = null;
            let destLocation = null;
            let searchTimeout = null;
            let routeCoordinates = [];
            let routeLine = null;
            let isOffRoute = false;
            let notificationShown = false;
            let activeTripId = null;
            let liveTrackingInterval = null;
            let isLiveTracking = false;

            function initMap() {
                const startCoords = [28.6139, 77.2090]; // Default to Delhi, India

                map = L.map('map').setView(startCoords, 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap'
                }).addTo(map);

                // Custom Car Icon
                carIcon = L.icon({
                    iconUrl: 'https://cdn-icons-png.flaticon.com/512/741/741407.png',
                    iconSize: [40, 40],
                    iconAnchor: [20, 20],
                });

                marker = L.marker(startCoords, {icon: carIcon}).addTo(map);

                // Set initial start location
                startLocation = {lat: startCoords[0], lng: startCoords[1], name: "Current Location"};
                document.getElementById('startInput').value = "Current Location";

                // Routing Control (hidden)
                routingControl = L.Routing.control({
                    waypoints: [L.latLng(startCoords)],
                    routeWhileDragging: false,
                    show: false,
                    createMarker: function() { return null; },
                    addWaypoints: false,
                    router: L.Routing.osrmv1({
                        serviceUrl: 'https://router.project-osrm.org/route/v1'
                    })
                }).addTo(map);

                routingControl.on('routesfound', function(e) {
                    hideLoading();
                    const routes = e.routes;
                    const route = routes[0];
                    const coordinates = route.coordinates;
                    
                    // Store route coordinates for deviation detection
                    routeCoordinates = coordinates;
                    
                    // Remove old route line if exists
                    if (routeLine) {
                        map.removeLayer(routeLine);
                    }
                    
                    // Draw green route line
                    const latlngs = coordinates.map(coord => [coord.lat, coord.lng]);
                    routeLine = L.polyline(latlngs, {
                        color: '#00ff00',
                        weight: 5,
                        opacity: 0.7
                    }).addTo(map);
                    
                    // Display route information
                    const distanceKm = (route.summary.totalDistance / 1000).toFixed(1);
                    const durationMin = Math.round(route.summary.totalTime / 60);
                    const hours = Math.floor(durationMin / 60);
                    const mins = durationMin % 60;
                    const durationText = hours > 0 ? `${hours}h ${mins}m` : `${mins} min`;
                    
                    const eta = new Date(Date.now() + route.summary.totalTime * 1000);
                    const etaText = eta.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
                    
                    document.getElementById('routeDistance').textContent = `${distanceKm} km`;
                    document.getElementById('routeDuration').textContent = durationText;
                    document.getElementById('routeETA').textContent = etaText;
                    document.getElementById('routeProgress').textContent = '0%';
                    document.getElementById('progressFill').style.width = '0%';
                    document.getElementById('routeInfo').classList.add('show');
                    
                    // Update trip summary
                    document.getElementById('tripSummaryDist').textContent = `${distanceKm} km`;
                    document.getElementById('tripSummaryTime').textContent = durationText;
                    document.getElementById('tripStatus').textContent = 'In Progress';
                    
                    // Reset deviation state
                    isOffRoute = false;
                    notificationShown = false;
                    
                    simulateRide(coordinates);
                });

                routingControl.on('routingerror', function(e) {
                    hideLoading();
                    console.error('Routing Error:', e);
                    alert('Routing failed. Please try again.');
                });

                // Setup destination autocomplete
                setupAutocomplete();
            }

            function setupAutocomplete() {
                const destInput = document.getElementById('destInput');
                const suggestions = document.getElementById('suggestions');

                destInput.addEventListener('input', function() {
                    const query = this.value.trim();
                    
                    clearTimeout(searchTimeout);
                    
                    if (query.length < 2) {
                        suggestions.classList.remove('show');
                        return;
                    }

                    searchTimeout = setTimeout(() => {
                        searchLocation(query);
                    }, 300);
                });

                destInput.addEventListener('focus', function() {
                    if (this.value.trim().length >= 2) {
                        suggestions.classList.add('show');
                    }
                });

                document.addEventListener('click', function(e) {
                    if (!e.target.closest('.input-group')) {
                        suggestions.classList.remove('show');
                    }
                });
            }

            async function searchLocation(query) {
                const suggestions = document.getElementById('suggestions');
                
                try {
                    const bounds = map.getBounds();
                    const sw = bounds.getSouthWest();
                    const ne = bounds.getNorthEast();
                    const viewbox = `${sw.lng},${sw.lat},${ne.lng},${ne.lat}`;
                    
                    const url = `https://nominatim.openstreetmap.org/search?` +
                        `format=json&q=${encodeURIComponent(query)}&` +
                        `limit=10&addressdetails=1&viewbox=${viewbox}&bounded=0`;

                    const response = await fetch(url);
                    const results = await response.json();

                    if (results.length === 0) {
                        suggestions.innerHTML = '<div class="suggestion-item">No results found</div>';
                    } else {
                        suggestions.innerHTML = results.map(result => 
                            `<div class="suggestion-item" onclick="selectDestination(${result.lat}, ${result.lon}, '${result.display_name.replace(/'/g, "\\'")}')">${result.display_name}</div>`
                        ).join('');
                    }
                    
                    suggestions.classList.add('show');
                } catch (error) {
                    console.error('Search error:', error);
                    suggestions.innerHTML = '<div class="suggestion-item">Search failed. Try again.</div>';
                }
            }

            function selectDestination(lat, lon, name) {
                destLocation = {lat, lng: lon, name};
                document.getElementById('destInput').value = name;
                document.getElementById('suggestions').classList.remove('show');
                
                // Calculate route
                calculateRoute();
            }

            function calculateRoute() {
                if (!startLocation || !destLocation) {
                    alert('Please select both start and destination locations');
                    return;
                }

                showLoading();

                // Update trip details
                document.getElementById('tripStart').textContent = startLocation.name;
                document.getElementById('tripEnd').textContent = destLocation.name;
                document.getElementById('tripStatus').textContent = 'Calculating...';
                document.getElementById('tripDetails').classList.add('show');

                // Stop previous animation
                cancelAnimationFrame(animationFrameId);
                isAnimating = false;

                routingControl.setWaypoints([
                    L.latLng(startLocation.lat, startLocation.lng),
                    L.latLng(destLocation.lat, destLocation.lng)
                ]);

                map.fitBounds([
                    [startLocation.lat, startLocation.lng],
                    [destLocation.lat, destLocation.lng]
                ]);
            }

            function swapLocations() {
                if (!destLocation) return;

                const temp = startLocation;
                startLocation = destLocation;
                destLocation = temp;

                document.getElementById('startInput').value = startLocation.name;
                document.getElementById('destInput').value = destLocation ? destLocation.name : '';

                calculateRoute();
            }

            function selectTransport(btn, mode) {
                // Remove active class from all buttons
                document.querySelectorAll('.transport-btn').forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');
                transportMode = mode;
                
                // Update trip details
                const modeIcons = {car: '🚗', bike: '🏍️', bus: '🚌', walk: '🚶'};
                const modeNames = {car: 'Car', bike: 'Motorcycle', bus: 'Bus', walk: 'Walking'};
                document.getElementById('tripModeIcon').textContent = modeIcons[mode];
                document.getElementById('tripModeName').textContent = modeNames[mode];
                
                // Recalculate if route exists
                if (startLocation && destLocation) {
                    calculateRoute();
                }
            }

            function updatePosition(lat, lng) {
                const newLatLng = [lat, lng];
                if (marker) {
                    marker.setLatLng(newLatLng);
                }
            }

            function simulateRide(coordinates) {
                let i = 0;
                isAnimating = true;
                const totalSteps = coordinates.length;

                // Request notification permission
                if ("Notification" in window && Notification.permission === "default") {
                    Notification.requestPermission();
                }

                function animate() {
                    if (!isAnimating) return;

                    if (i < coordinates.length) {
                        const coord = coordinates[i];
                        updatePosition(coord.lat, coord.lng);
                        
                        // Check for route deviation (disabled - enable only for real GPS tracking)
                        // if (i % 10 === 0 && i > 0) {
                        //     checkRouteDeviation(coord);
                        // }
                        
                        i++;
                        
                        // Update progress
                        const progress = Math.round((i / totalSteps) * 100);
                        document.getElementById('routeProgress').textContent = `${progress}%`;
                        document.getElementById('progressFill').style.width = `${progress}%`;
                        
                        animationFrameId = requestAnimationFrame(animate);
                    } else {
                        isAnimating = false;
                        document.getElementById('routeProgress').textContent = '100%';
                        document.getElementById('progressFill').style.width = '100%';
                        document.getElementById('tripStatus').textContent = '✓ Completed';
                        document.getElementById('tripStatus').style.color = '#4ade80';
                        console.log("Arrived!");
                    }
                }
                
                animate();
            }

            function checkRouteDeviation(currentCoord) {
                // Calculate if current position deviates from route
                // In a real app, this would check actual GPS against planned route
                // For demo, we'll simulate occasional deviations
                
                const deviation = Math.random() < 0.1; // 10% chance of "deviation" for demo
                
                if (deviation && !isOffRoute) {
                    isOffRoute = true;
                    
                    // Change route line to red
                    if (routeLine) {
                        routeLine.setStyle({color: '#ff0000', weight: 5, opacity: 0.7});
                    }
                    
                    // Show warning
                    showDeviationWarning();
                    
                    // Send notification
                    if ("Notification" in window && Notification.permission === "granted" && !notificationShown) {
                        new Notification("⚠️ Route Deviation Alert", {
                            body: "You are off the planned route! Please check directions.",
                            icon: "https://cdn-icons-png.flaticon.com/512/3577/3577892.png"
                        });
                        notificationShown = true;
                    }
                } else if (!deviation && isOffRoute) {
                    // Back on route
                    isOffRoute = false;
                    notificationShown = false;
                    
                    // Change route line back to green
                    if (routeLine) {
                        routeLine.setStyle({color: '#00ff00', weight: 5, opacity: 0.7});
                    }
                    
                    hideDeviationWarning();
                }
            }

            function showDeviationWarning() {
                const warning = document.getElementById('deviationWarning');
                warning.classList.add('show');
                setTimeout(() => {
                    warning.classList.remove('show');
                }, 3000);
            }

            function hideDeviationWarning() {
                document.getElementById('deviationWarning').classList.remove('show');
            }

            // Emergency functions
            function showEmergency() {
                document.getElementById('emergencyModal').classList.add('show');
            }

            function closeEmergency() {
                document.getElementById('emergencyModal').classList.remove('show');
            }

            function callEmergency(number) {
                alert(`Calling emergency helpline: ${number}\n\nIn a real app, this would initiate a call.`);
                window.location.href = `tel:${number}`;
            }

            function sendSOS() {
                const pos = marker.getLatLng();
                const message = `EMERGENCY! I need help. My location: https://www.google.com/maps?q=${pos.lat},${pos.lng}`;
                
                alert(`SOS Message:\n${message}\n\nIn a real app, this would send SMS to your emergency contacts.`);
                
                // In real app, would integrate with SMS API or use Web Share API
                if (navigator.share) {
                    navigator.share({
                        title: 'Emergency Alert',
                        text: message
                    });
                }
                
                closeEmergency();
            }

            function shareLocation() {
                const pos = marker.getLatLng();
                const locationUrl = `https://www.google.com/maps?q=${pos.lat},${pos.lng}`;
                
                navigator.clipboard.writeText(locationUrl).then(() => {
                    alert(`✓ Location link copied to clipboard!\n\n${locationUrl}\n\nShare this link with someone to show your live location.`);
                });
                
                closeEmergency();
            }

            function showLoading() {
                document.getElementById('loading').style.display = 'block';
            }

            function hideLoading() {
                document.getElementById('loading').style.display = 'none';
            }

            function locateUser() {
                map.locate({setView: true, maxZoom: 16});
            }

            // Initialize map
            initMap();

            // Handle location found
            map.on('locationfound', function(e) {
                const radius = e.accuracy;
                L.circle(e.latlng, radius).addTo(map);
                
                startLocation = {lat: e.latlng.lat, lng: e.latlng.lng, name: "Your Location"};
                document.getElementById('startInput').value = "Your Location";
                updatePosition(e.latlng.lat, e.latlng.lng);
            });

            // Handle location error
            map.on('locationerror', function(e) {
                alert(e.message);
            });

            // Live GPS Tracking Functions
            function startLiveTracking(tripId) {
                if (isLiveTracking) {
                    stopLiveTracking();
                }

                activeTripId = tripId;
                isLiveTracking = true;
                
                console.log('Starting live tracking for trip:', tripId);
                
                // Poll every 3 seconds
                liveTrackingInterval = setInterval(() => {
                    fetchDriverLocation(tripId);
                }, 3000);
                
                // Initial fetch
                fetchDriverLocation(tripId);
            }

            function fetchDriverLocation(tripId) {
                fetch(`/api/trips/${tripId}/location`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.location) {
                            const {lat, lng} = data.location;
                            
                            if (lat && lng) {
                                console.log('Received driver location:', lat, lng);
                                updatePosition(lat, lng);
                                
                                // Auto-follow driver
                                map.setView([lat, lng], map.getZoom());
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching driver location:', error);
                    });
            }

            function stopLiveTracking() {
                if (liveTrackingInterval) {
                    clearInterval(liveTrackingInterval);
                    liveTrackingInterval = null;
                }
                isLiveTracking = false;
                activeTripId = null;
                console.log('Stopped live tracking');
            }

            // Example: Uncomment to test live tracking with a trip ID
            // setTimeout(() => startLiveTracking('TRIP-1708199123456'), 2000);
        </script>
    </body>
</html>
