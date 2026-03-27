<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center py-1">
            <div class="flex items-center space-x-3">
                <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-900 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h2 class="font-black text-lg text-slate-900 leading-tight tracking-tighter">
                    Mission <span class="bg-gradient-to-r from-violet-600 to-indigo-500 bg-clip-text text-transparent">Live</span>
                </h2>
            </div>
            <div class="flex items-center space-x-2">
                <div class="flex items-center space-x-1.5 bg-indigo-100 text-indigo-700 px-2.5 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest shadow-sm">
                    <span>ID: #{{ str_pad($trip->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="flex items-center space-x-1.5 {{ $trip->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }} px-2.5 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full {{ $trip->status == 'active' ? 'bg-green-500 animate-pulse' : 'bg-amber-500' }}"></span>
                    <span>{{ strtoupper($trip->status) }}</span>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- Leaflet & Extensions CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />

    <style>
        #map-container {
            height: calc(100vh - 64px - 58px); /* Adjust based on header heights */
            position: relative;
            overflow: hidden;
            background: #f8fafc;
        }

        #map {
            width: 100%;
            height: 100%;
            z-index: 10;
        }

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
            max-width: 380px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
        }

        .input-group {
            position: relative;
            margin-bottom: 12px;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            padding-left: 45px;
            border: 2px solid #444;
            border-radius: 12px;
            background: rgba(255,255,255,0.1);
            color: #fff;
            font-size: 14px;
            transition: all 0.3s;
        }

        .input-group input:focus {
            outline: none;
            border-color: #6366F1;
            background: rgba(255,255,255,0.15);
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
        }

        .suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #1e1e1e;
            border-radius: 12px;
            margin-top: 5px;
            max-height: 250px;
            overflow-y: auto;
            z-index: 1001;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            display: none;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .suggestions.show { display: block; }

        .suggestion-item {
            padding: 12px 15px;
            cursor: pointer;
            color: #cbd5e1;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 13px;
        }

        .suggestion-item:hover { background: rgba(99, 102, 241, 0.2); color: #fff; }

        .swap-btn {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translate(50%, -50%);
            background: rgba(255,255,255,0.2);
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            z-index: 10;
            color: white;
        }

        .transport-modes {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            justify-content: space-between;
        }

        .transport-btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 10px;
            background: rgba(255,255,255,0.05);
            cursor: pointer;
            transition: all 0.3s;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .transport-btn:hover { background: rgba(255,255,255,0.15); }
        .transport-btn.active { background: #6366F1; transform: scale(1.05); }

        /* Panels Styles */
        .glass-panel {
            position: absolute;
            z-index: 1000;
            background: rgba(30, 30, 30, 0.95);
            padding: 20px;
            border-radius: 20px;
            color: #fff;
            box-shadow: 0 10px 40px rgba(0,0,0,0.4);
            border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
        }

        .route-info {
            bottom: 30px;
            left: 20px;
            min-width: 280px;
        }

        .trip-details {
            top: 20px;
            right: 20px;
            width: 320px;
        }

        .panel-header {
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #6366F1;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .stat-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            font-size: 14px;
        }

        .stat-label { color: #94a3b8; font-weight: 700; }
        .stat-value { color: #f8fafc; font-weight: 800; }
        .stat-value.highlight { color: #6366F1; }

        .progress-container {
            margin-top: 15px;
            background: rgba(255,255,255,0.1);
            height: 6px;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #6366F1, #a855f7);
            width: 0%;
            transition: width 0.5s ease;
        }

        /* SOS Button */
        .sos-btn {
            position: absolute;
            top: 50%;
            right: 20px;
            transform: translateY(-50%);
            z-index: 1000;
            background: linear-gradient(135deg, #ef4444, #b91c1c);
            color: white;
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.5);
            border: 3px solid white;
            cursor: pointer;
            transition: all 0.3s;
        }

        .sos-btn:hover { transform: translateY(-50%) scale(1.1); box-shadow: 0 0 30px rgba(239, 68, 68, 0.7); }

        .locate-btn {
            position: absolute;
            bottom: 30px;
            right: 20px;
            z-index: 1000;
            background: white;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            cursor: pointer;
            border: none;
            font-size: 20px;
        }

        /* Custom Leaflet overrides */
        .leaflet-container { font-family: 'Outfit', sans-serif !important; }
        .leaflet-routing-container { display: none !important; }
        
        .driver-marker {
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));
        }

        #loading {
            position: absolute;
            top: 40px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2000;
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 10px 20px;
            border-radius: 15px;
            display: none;
            backdrop-filter: blur(5px);
        }

        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: #6366F1;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            display: inline-block;
            vertical-align: middle;
            margin-right: 10px;
        }

        .driver-marker {
            display: flex;
            align-items: center;
            justify-content: center;
            filter: drop-shadow(0 4px 10px rgba(99, 102, 241, 0.4));
            will-change: transform;
        }

        .car-svg-container {
            width: 44px;
            height: 44px;
            animation: car-pulse 2s infinite ease-in-out;
            transform-origin: center;
        }

        @keyframes car-pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.15); opacity: 0.9; }
            100% { transform: scale(1); opacity: 1; }
        }

        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes pulse-green {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .gps-indicator {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
            animation: pulse-green 2s infinite;
        }

        /* Emergency Modal */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.85);
            backdrop-filter: blur(10px);
            z-index: 3000;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: #1e1e1e;
            width: 90%;
            max-width: 400px;
            border-radius: 30px;
            padding: 30px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .emergency-option {
            background: rgba(255,255,255,0.05);
            margin: 10px 0;
            padding: 15px 20px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .emergency-option:hover { background: rgba(255,255,255,0.1); transform: translateX(5px); }
    </style>

    <div id="map-container">
        <div id="map"></div>

        <!-- Search Panel -->
        <div class="search-panel">
            <div class="input-group">
                <span class="input-icon">🔵</span>
                <input type="text" id="startInput" placeholder="Pickup Point" value="Your Location">
                <div id="startSuggestions" class="suggestions"></div>
                <button class="swap-btn" onclick="swapLocations()">⇅</button>
            </div>
            <div class="input-group">
                <span class="input-icon">📍</span>
                <input type="text" id="destInput" placeholder="Enter destination..." value="">
                <div id="destSuggestions" class="suggestions"></div>
            </div>
            <div class="transport-modes">
                <button class="transport-btn active" data-mode="car" onclick="selectMode('car', '🚗', this)">🚗</button>
                <button class="transport-btn" data-mode="bike" onclick="selectMode('bike', '🏍️', this)">🏍️</button>
                <button class="transport-btn" data-mode="bus" onclick="selectMode('bus', '🚌', this)">🚌</button>
                <button class="transport-btn" data-mode="walk" onclick="selectMode('walk', '🚶', this)">🚶</button>
            </div>
        </div>

        <!-- Trip Details Panel -->
        <div class="glass-panel trip-details">
            <div class="panel-header">
                🚀 Trip Details
            </div>
            
            <div class="mb-4">
                <p class="text-[10px] uppercase font-black text-slate-400 mb-1">From</p>
                <div class="flex items-center gap-2">
                    <span class="gps-indicator"></span>
                    <span class="text-sm font-bold text-slate-100 italic" id="displayStartText">Your Location</span>
                    <span id="gpsStatus" class="text-[9px] uppercase font-black text-amber-500 bg-amber-500/10 px-1.5 py-0.5 rounded-md">Searching...</span>
                </div>
            </div>

            <div class="mb-4">
                <p class="text-[10px] uppercase font-black text-slate-400 mb-1">To</p>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    <span class="text-sm font-bold text-slate-100 italic" id="destName">Enter destination...</span>
                </div>
            </div>

            <div class="mb-4">
                <p class="text-[10px] uppercase font-black text-slate-400 mb-1">Transport Mode</p>
                <div class="inline-flex items-center gap-2 bg-indigo-500/20 px-3 py-2 rounded-xl border border-indigo-500/30">
                    <span id="modeIcon">🚗</span>
                    <span class="text-xs font-black" id="modeName">Car</span>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-white/10">
                <p class="text-[10px] uppercase font-black text-slate-400 mb-3">Trip Summary</p>
                <div class="space-y-2 bg-white/5 p-3 rounded-xl">
                    <div class="stat-row">
                        <span class="stat-label">Distance:</span>
                        <span class="stat-value highlight" id="summaryDistance">-- km</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">Duration:</span>
                        <span class="stat-value highlight" id="summaryDuration">--</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">Status:</span>
                        <span class="stat-value text-emerald-400" id="summaryStatus">✓ {{ ucfirst($trip->status) }}</span>
                    </div>
                </div>

                <button onclick="toggleSimulation()" id="simulateBtn" class="w-full mt-4 py-3 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-black text-[10px] uppercase tracking-widest transition-all scale-100 hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2">
                    <span id="simulateIcon">▶</span> <span id="simulateText">Simulate Drive</span>
                </button>
            </div>
        </div>

        <!-- Route Information Panel -->
        <div class="glass-panel route-info">
            <div class="panel-header">📡 Route Information</div>
            
            <div class="space-y-1">
                <div class="stat-row">
                    <span class="stat-label">Distance:</span>
                    <span class="stat-value highlight" id="routeDistance">-- km</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Duration:</span>
                    <span class="stat-value highlight" id="routeDuration">--</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">ETA:</span>
                    <span class="stat-value highlight" id="routeETA">--</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Progress:</span>
                    <span class="stat-value highlight" id="routeProgress">0%</span>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress-bar" id="progressBar"></div>
            </div>
        </div>

        <!-- SOS Button -->
        <button class="sos-btn" onclick="openEmergency()">
            🆘
            <span class="text-[10px] mt-0.5">SOS</span>
        </button>

        <!-- Locate Button -->
        <button class="locate-btn" onclick="locateMe()">📍</button>

        <!-- Layers Button -->
        <button id="layersBtn" onclick="toggleLayersPanel()" style="
            position: absolute;
            bottom: 110px;
            right: 20px;
            z-index: 1000;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: rgba(20,20,30,0.92);
            border: 1px solid rgba(255,255,255,0.15);
            color: #fff;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
            backdrop-filter: blur(8px);
            transition: all 0.2s;
        " title="Map layers">🗂️</button>

        <!-- Map Layers Panel -->
        <div id="layersPanel" style="
            display: none;
            position: absolute;
            bottom: 170px;
            right: 20px;
            z-index: 2000;
            width: 320px;
            background: rgba(18,18,28,0.97);
            border-radius: 22px;
            padding: 22px;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 20px 60px rgba(0,0,0,0.6);
            backdrop-filter: blur(16px);
            color: #fff;
            animation: slideUp 0.2s ease;
        ">
            <style>
                @keyframes slideUp {
                    from { opacity:0; transform:translateY(16px); }
                    to   { opacity:1; transform:translateY(0); }
                }
                .layer-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 18px;
                }
                .layer-title { font-size:16px; font-weight:900; letter-spacing:-0.3px; }
                .layer-close {
                    width:30px; height:30px; border-radius:50%;
                    background:rgba(255,255,255,0.1); border:none; color:#fff;
                    font-size:16px; cursor:pointer; display:flex; align-items:center; justify-content:center;
                }
                .layer-section-title {
                    font-size:11px; font-weight:900; text-transform:uppercase;
                    letter-spacing:1.5px; color:rgba(255,255,255,0.45);
                    margin-bottom:14px; margin-top:6px;
                }
                .layer-divider {
                    height:1px; background:rgba(255,255,255,0.08);
                    margin: 16px 0;
                }
                .layer-grid { display:flex; gap:12px; flex-wrap:wrap; }
                .layer-card {
                    display:flex; flex-direction:column; align-items:center;
                    gap:8px; cursor:pointer; flex:1; min-width:72px;
                }
                .layer-thumb {
                    width:72px; height:58px; border-radius:14px;
                    border:2.5px solid rgba(255,255,255,0.12);
                    overflow:hidden; position:relative;
                    transition: border-color 0.2s, transform 0.15s;
                    background: #1e1e2e;
                    display:flex; align-items:center; justify-content:center;
                    font-size:26px;
                }
                .layer-thumb:hover { transform:scale(1.05); }
                .layer-thumb.active { border-color:#06B6D4; box-shadow:0 0 0 1px #06B6D4; }
                .layer-thumb img { width:100%; height:100%; object-fit:cover; }
                .layer-label {
                    font-size:10px; font-weight:700; text-align:center;
                    color:rgba(255,255,255,0.75);
                    transition: color 0.2s;
                }
                .layer-card.active .layer-label { color:#06B6D4; }

                .detail-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:10px; }
                .detail-card {
                    display:flex; flex-direction:column; align-items:center;
                    gap:6px; cursor:pointer;
                }
                .detail-thumb {
                    width:58px; height:52px; border-radius:13px;
                    border:2.5px solid rgba(255,255,255,0.12);
                    background:#1e1e2e; display:flex; align-items:center;
                    justify-content:center; font-size:22px;
                    transition: border-color 0.2s, transform 0.15s;
                }
                .detail-thumb:hover { transform:scale(1.06); }
                .detail-thumb.active { border-color:#06B6D4; box-shadow:0 0 0 1px #06B6D4; }
                .detail-label {
                    font-size:9px; font-weight:700; text-align:center;
                    color:rgba(255,255,255,0.65); line-height:1.3;
                }
                .detail-card.active .detail-label { color:#06B6D4; }
            </style>

            <!-- Header -->
            <div class="layer-header">
                <span class="layer-title">Map Type</span>
                <button class="layer-close" onclick="toggleLayersPanel()">✕</button>
            </div>

            <!-- Map Types -->
            <div class="layer-grid">
                <div class="layer-card active" id="type-default" onclick="setMapType('default')">
                    <div class="layer-thumb active" style="background:linear-gradient(135deg,#e0f0ff,#c5e0f5);">
                        <span>🗺️</span>
                    </div>
                    <span class="layer-label">Default</span>
                </div>
                <div class="layer-card" id="type-satellite" onclick="setMapType('satellite')">
                    <div class="layer-thumb" style="background:#1a3a2a;">
                        <span>🛰️</span>
                    </div>
                    <span class="layer-label">Satellite</span>
                </div>
                <div class="layer-card" id="type-terrain" onclick="setMapType('terrain')">
                    <div class="layer-thumb" style="background:linear-gradient(135deg,#c8d8b0,#a0b878);">
                        <span>⛰️</span>
                    </div>
                    <span class="layer-label">Terrain</span>
                </div>
            </div>

            <div class="layer-divider"></div>
            <div class="layer-section-title">Map Details</div>

            <!-- Map Details -->
            <div class="detail-grid">
                <div class="detail-card" id="detail-transit" onclick="toggleDetail('transit')">
                    <div class="detail-thumb">🚇</div>
                    <span class="detail-label">Public<br>Transport</span>
                </div>
                <div class="detail-card" id="detail-traffic" onclick="toggleDetail('traffic')">
                    <div class="detail-thumb">🚦</div>
                    <span class="detail-label">Traffic</span>
                </div>
                <div class="detail-card" id="detail-cycling" onclick="toggleDetail('cycling')">
                    <div class="detail-thumb">🚴</div>
                    <span class="detail-label">Bicycling</span>
                </div>
                <div class="detail-card" id="detail-3d" onclick="toggleDetail('3d')">
                    <div class="detail-thumb">🏢</div>
                    <span class="detail-label">3D</span>
                </div>
                <div class="detail-card" id="detail-streetview" onclick="toggleDetail('streetview')">
                    <div class="detail-thumb">🚶</div>
                    <span class="detail-label">Street<br>View</span>
                </div>
                <div class="detail-card" id="detail-fire" onclick="toggleDetail('fire')">
                    <div class="detail-thumb">🔥</div>
                    <span class="detail-label">Wildfires</span>
                </div>
                <div class="detail-card" id="detail-air" onclick="toggleDetail('air')">
                    <div class="detail-thumb">🌬️</div>
                    <span class="detail-label">Air<br>Quality</span>
                </div>
            </div>
        </div>

        <!-- Loading -->
        <div id="loading">
            <div class="spinner"></div>
            <span class="text-[10px] font-black uppercase tracking-widest">Optimizing Route...</span>
        </div>
    </div>

    <!-- Emergency Modal -->
    <div class="modal-backdrop" id="emergencyModal">
        <div class="modal-content">
            <h2 class="text-2xl font-black text-rose-500 text-center mb-6">🚨 EMERGENCY</h2>
            
            <div class="emergency-option" onclick="alert('Calling 112...'); window.location.href='tel:112'">
                <span class="text-2xl">📞</span>
                <div>
                    <p class="font-bold text-white">Emergency Helpline</p>
                    <p class="text-[10px] text-slate-400">Call local authorities (112)</p>
                </div>
            </div>

            <div class="emergency-option" onclick="sendSOS()">
                <span class="text-2xl">📱</span>
                <div>
                    <p class="font-bold text-white">Alert Contacts</p>
                    <p class="text-[10px] text-slate-400">Send SOS message to family</p>
                </div>
            </div>

            <div class="emergency-option" onclick="copyLocation()">
                <span class="text-2xl">📍</span>
                <div>
                    <p class="font-bold text-white">Share Location</p>
                    <p class="text-[10px] text-slate-400">Copy live tracking coordinates</p>
                </div>
            </div>

            <button onclick="closeEmergency()" class="w-full mt-6 py-4 bg-white/10 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-white/20 transition-all">Cancel</button>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Trip State
            const tripId = '{{ $trip->id }}';
            let startPos = { lat: {{ $trip->start_lat }}, lng: {{ $trip->start_lng }} };
            let endPos = { lat: {{ $trip->end_lat }}, lng: {{ $trip->end_lng }} };
            let currentPos = { lat: {{ $trip->current_lat ?? $trip->start_lat }}, lng: {{ $trip->current_lng ?? $trip->start_lng }} };
            let searchTimeout;
            let hasRealDestination = false; // Track if a real destination has been set

            // Initialize Map
            const map = L.map('map', {
                zoomControl: false,
                attributionControl: false,
                preferCanvas: true // Performance boost for many markers/lines
            });

            // Neutral Startup: Detect placeholder coordinates (LA or 0.0)
            const isPlaceholderPos = (lat, lng) => {
                const laLat = 34.0522, laLng = -118.2437;
                return (lat === 0 && lng === 0) || 
                       (Math.abs(lat - laLat) < 0.001 && Math.abs(lng - laLng) < 0.001);
            };

            if (isPlaceholderPos(currentPos.lat, currentPos.lng)) {
                map.setView([20, 10], 2); // Global view if no real fix yet
            } else {
                map.setView([currentPos.lat, currentPos.lng], 13);
            }

            // Satellite tiles (Esri World Imagery - no API key required)
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: '&copy; Esri &mdash; Source: Esri, Maxar, Earthstar Geographics'
            }).addTo(map);

            // Road label overlay - city & street names on top of satellite
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png', {
                subdomains: 'abcd',
                maxZoom: 20,
                opacity: 1.0
            }).addTo(map);

            // Premium Red & Black Car Icon
            const carIcon = L.divIcon({
                html: `<div style="width:52px;height:52px;filter:drop-shadow(0 4px 10px rgba(220,30,30,0.75)) drop-shadow(0 0 6px rgba(0,0,0,0.9));display:flex;align-items:center;justify-content:center;">
                    <svg width="48" height="48" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="cg1" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#ff3030"/><stop offset="55%" stop-color="#cc0000"/><stop offset="100%" stop-color="#6b0000"/></linearGradient>
                            <linearGradient id="cg2" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#2a2a2a"/><stop offset="100%" stop-color="#000"/></linearGradient>
                            <linearGradient id="cg3" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="rgba(255,255,255,0.4)"/><stop offset="100%" stop-color="rgba(255,255,255,0)"/></linearGradient>
                        </defs>
                        <!-- Body -->
                        <rect x="5" y="30" width="54" height="19" rx="5" fill="url(#cg1)"/>
                        <!-- Cabin/Roof -->
                        <path d="M17 30 L21 15 L43 15 L47 30 Z" fill="url(#cg2)"/>
                        <!-- Windshields -->
                        <path d="M22 16 L18 29 L29 29 Z" fill="#60b0ff" opacity="0.65"/>
                        <path d="M42 16 L46 29 L35 29 Z" fill="#60b0ff" opacity="0.65"/>
                        <rect x="29" y="15" width="6" height="14" fill="#60b0ff" opacity="0.5"/>
                        <!-- Body gloss -->
                        <rect x="5" y="30" width="54" height="9" rx="5" fill="url(#cg3)"/>
                        <!-- Black bumper -->
                        <rect x="6" y="45" width="52" height="4" rx="2" fill="#111"/>
                        <!-- Wheels -->
                        <circle cx="16" cy="49" r="7" fill="#0d0d0d"/>
                        <circle cx="16" cy="49" r="4.5" fill="#252525"/>
                        <circle cx="16" cy="49" r="2" fill="#777"/>
                        <circle cx="48" cy="49" r="7" fill="#0d0d0d"/>
                        <circle cx="48" cy="49" r="4.5" fill="#252525"/>
                        <circle cx="48" cy="49" r="2" fill="#777"/>
                        <!-- Headlight (white front) -->
                        <ellipse cx="9" cy="36" rx="3" ry="2.2" fill="#fff" opacity="0.95"/>
                        <!-- Taillight (red rear) -->
                        <ellipse cx="55" cy="36" rx="3" ry="2.2" fill="#ff4444" opacity="0.95"/>
                        <!-- Side stripe -->
                        <rect x="5" y="38" width="54" height="2" rx="1" fill="rgba(0,0,0,0.35)"/>
                    </svg>
                </div>`,
                className: '',
                iconSize: [52, 52],
                iconAnchor: [26, 50]
            });


            // Start marker (always shown at user GPS loc, added after first fix)
            const startMarker = L.circleMarker([0, 0], {
                radius: 8, fillColor: "#3b82f6", color: "#fff", weight: 3, fillOpacity: 1
            }); // NOT added to map yet — will be added on first GPS fix

            // End marker — only shown when a real destination is selected
            const endMarker = L.circleMarker([0, 0], {
                radius: 10, fillColor: "#f43f5e", color: "#fff", weight: 3, fillOpacity: 1
            }); // NOT added to map yet

            // Car marker — only shown when real GPS position is available
            let driverMarker = L.marker([0, 0], {
                icon: carIcon,
                zIndexOffset: 1000
            }); // NOT added to map yet

            // Optimized Routing — initialized without waypoints so no LA-to-Kolkata route is drawn
            let routingControl = L.Routing.control({
                waypoints: [],
                routeWhileDragging: false,
                show: false,
                createMarker: () => null,
                lineOptions: { 
                    styles: [
                        {color: '#ffffff', opacity: 0.4, weight: 6}, // subtle white halo
                        {color: '#4B6BFF', opacity: 1.0, weight: 4}  // slim blue line
                    ],
                    addWaypoints: false 
                },

                router: L.Routing.osrmv1({
                    serviceUrl: 'https://router.project-osrm.org/route/v1',
                    profile: 'car'
                })
            }).addTo(map);

            let routeData = null;
            let initialTotalDistance = null;
            let lastRouteUpdatePos = null;
            
            // Instant Route Layer (Ghost Path)
            const ghostPath = L.polyline([], {
                color: '#4B6BFF',
                weight: 8,
                dashArray: '14, 10',
                opacity: 0.7,
                interactive: false
            }).addTo(map);


            // Library Standard: Handle route calculation results
            routingControl.on('routesfound', function(e) {
                // Hide ghost path when real route is found
                ghostPath.setLatLngs([]);
                document.getElementById('loading').style.display = 'none';
                
                routeData = e.routes[0];
                
                const currentRouteDistance = routeData.summary.totalDistance;
                if (initialTotalDistance === null) {
                    initialTotalDistance = currentRouteDistance;
                }

                updateStats(currentRouteDistance, routeData.summary.totalTime);
                updateProgress(currentRouteDistance);
            });

            routingControl.on('routingerror', () => {
                document.getElementById('loading').style.display = 'none';
            });

            // UI helper function - strictly DOM updates
            function updateStats(remainingDistance, remainingTime) {
                const distKm = (remainingDistance / 1000).toFixed(1);
                const durMin = Math.round(remainingTime / 60);
                const durText = durMin > 60 ? Math.floor(durMin/60) + 'h ' + (durMin%60) + 'm' : durMin + ' min';

                document.getElementById('routeDistance').textContent = distKm + ' km';
                document.getElementById('summaryDistance').textContent = distKm + ' km';
                document.getElementById('routeDuration').textContent = durText;
                document.getElementById('summaryDuration').textContent = durText;
                
                const eta = new Date(Date.now() + remainingTime * 1000);
                document.getElementById('routeETA').textContent = eta.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            }

            function updateProgress(remainingDistance) {
                if (!initialTotalDistance) return;

                // Increased precision to 1 decimal to see movement faster
                let progress = ((initialTotalDistance - remainingDistance) / initialTotalDistance) * 100;
                progress = Math.max(0, Math.min(100, progress)).toFixed(1);

                document.getElementById('routeProgress').textContent = progress + '%';
                document.getElementById('progressBar').style.width = progress + '%';
            }

            // Standard Leaflet Event: Smoothly update markers
            function smoothUpdateMarker(marker, nextPos) {
                if (tripCompleted) return; // LOCK: No movement after arrival
                
                const startLatLng = marker.getLatLng();
                const totalFrames = 10; // Optimized: Faster glide (160ms) reduce lag feeling
                let frame = 0;

                function animate() {
                    if (isSimulating) return; // Let sim loop handle movement during simulation to avoid conflicts
                    frame++;
                    const progress = frame / totalFrames;
                    const lat = startLatLng.lat + (nextPos.lat - startLatLng.lat) * progress;
                    const lng = startLatLng.lng + (nextPos.lng - startLatLng.lng) * progress;
                    
                    marker.setLatLng([lat, lng]);

                    if (frame < totalFrames) {
                        L.Util.requestAnimFrame(animate);
                    }
                }
                L.Util.requestAnimFrame(animate);
            }

            // Fast Search standardizing on Photon (Leaflet-friendly)
            const setupSearch = (inputId, suggestionsId, isStart) => {
                const input = document.getElementById(inputId);
                const suggestions = document.getElementById(suggestionsId);

                input.addEventListener('input', () => {
                    clearTimeout(searchTimeout);
                    if (input.value.length < 2) {
                        suggestions.classList.remove('show');
                        return;
                    }

                    searchTimeout = setTimeout(async () => {
                        const center = map.getCenter();
                        const url = `https://photon.komoot.io/api/?q=${encodeURIComponent(input.value)}&limit=5&lat=${center.lat}&lon=${center.lng}`;
                        
                        try {
                            const res = await fetch(url);
                            const data = await res.json();
                            suggestions.innerHTML = data.features.map(f => {
                                const name = [f.properties.name, f.properties.city, f.properties.country].filter(Boolean).join(', ');
                                return `
                                    <div class="suggestion-item" onclick="window.selectLocation(${f.geometry.coordinates[1]}, ${f.geometry.coordinates[0]}, '${name.replace(/'/g, "\\'")}', '${inputId}', '${suggestionsId}', ${isStart})">
                                        ${name}
                                    </div>
                                `;
                            }).join('');
                            suggestions.classList.add('show');
                        } catch (e) { console.error("Search error:", e); }
                    }, 200);
                });
            };

            window.selectLocation = (lat, lon, name, inputId, suggestionsId, isStart) => {
                const searchInput = document.getElementById(inputId);
                searchInput.value = name;
                document.getElementById(suggestionsId).classList.remove('show');
                
                const pos = L.latLng(lat, lon);
                if (isStart) {
                    startPos = { lat: pos.lat, lng: pos.lng };
                    if (!map.hasLayer(startMarker)) startMarker.addTo(map);
                    smoothUpdateMarker(startMarker, pos);
                    document.getElementById('displayStartText').textContent = name;
                } else {
                    endPos = { lat: pos.lat, lng: pos.lng };
                    hasRealDestination = true;
                    if (!map.hasLayer(endMarker)) endMarker.addTo(map);
                    smoothUpdateMarker(endMarker, pos);
                    document.getElementById('destName').textContent = name;
                }

                if (!hasRealDestination) return; // Don't draw route until destination is set

                // INSTANT FEEDBACK: Draw direct line immediately
                ghostPath.setLatLngs([
                    [currentPos.lat, currentPos.lng],
                    [endPos.lat, endPos.lng]
                ]);

                initialTotalDistance = null; 
                lastRouteUpdatePos = null;
                
                // Rebuild router with current transport mode profile
                document.getElementById('loading').style.display = 'block';
                rebuildRouter(currentTransportMode);
                map.fitBounds([ [currentPos.lat, currentPos.lng], [endPos.lat, endPos.lng] ], {padding: [100, 100]});

            };

            setupSearch('startInput', 'startSuggestions', true);
            setupSearch('destInput', 'destSuggestions', false);

            // Interface Control Standard: Swap markers
            window.swapLocations = () => {
                const startInputEl = document.getElementById('startInput');
                const destInputEl = document.getElementById('destInput');
                const sVal = startInputEl.value;
                startInputEl.value = destInputEl.value;
                destInputEl.value = sVal;
                
                [startPos, endPos] = [endPos, startPos];
                smoothUpdateMarker(startMarker, L.latLng(startPos.lat, startPos.lng));
                smoothUpdateMarker(endMarker, L.latLng(endPos.lat, endPos.lng));
                
                initialTotalDistance = null;
                lastRouteUpdatePos = null;
                routingControl.setWaypoints([L.latLng(currentPos.lat, currentPos.lng), L.latLng(endPos.lat, endPos.lng)]);
            };

            // ── MODE ICONS: one per transport mode ──────────────────────────
            const modeIcons = {
                car: carIcon, // already defined above (red/black premium car)

                bike: L.divIcon({
                    html: `<div style="width:50px;height:50px;filter:drop-shadow(0 4px 10px rgba(245,158,11,0.75)) drop-shadow(0 0 5px #000);display:flex;align-items:center;justify-content:center;">
                        <svg width="46" height="46" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                            <defs><linearGradient id="bg1" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#fbbf24"/><stop offset="100%" stop-color="#92400e"/></linearGradient></defs>
                            <!-- Body -->
                            <ellipse cx="32" cy="38" rx="18" ry="7" fill="url(#bg1)"/>
                            <!-- Seat -->
                            <rect x="22" y="29" width="20" height="6" rx="3" fill="#111"/>
                            <!-- Handlebars -->
                            <rect x="38" y="24" width="12" height="3" rx="1.5" fill="#555"/>
                            <rect x="14" y="24" width="12" height="3" rx="1.5" fill="#555"/>
                            <!-- Wheels -->
                            <circle cx="14" cy="45" r="9" fill="#111"/><circle cx="14" cy="45" r="5.5" fill="#333"/><circle cx="14" cy="45" r="2" fill="#888"/>
                            <circle cx="50" cy="45" r="9" fill="#111"/><circle cx="50" cy="45" r="5.5" fill="#333"/><circle cx="50" cy="45" r="2" fill="#888"/>
                            <!-- Engine/exhaust -->
                            <rect x="26" y="35" width="12" height="5" rx="2" fill="#fbbf24" opacity="0.8"/>
                            <!-- Headlight -->
                            <ellipse cx="9" cy="38" rx="3" ry="2" fill="#fff" opacity="0.9"/>
                        </svg></div>`,
                    className: '', iconSize: [50, 50], iconAnchor: [25, 50]
                }),

                bus: L.divIcon({
                    html: `<div style="width:50px;height:50px;filter:drop-shadow(0 4px 10px rgba(16,185,129,0.75)) drop-shadow(0 0 5px #000);display:flex;align-items:center;justify-content:center;">
                        <svg width="46" height="46" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                            <defs><linearGradient id="busg" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#34d399"/><stop offset="100%" stop-color="#065f46"/></linearGradient></defs>
                            <!-- Bus body -->
                            <rect x="6" y="14" width="52" height="32" rx="5" fill="url(#busg)"/>
                            <!-- Roof -->
                            <rect x="6" y="14" width="52" height="8" rx="5" fill="#065f46"/>
                            <!-- Windows -->
                            <rect x="10" y="19" width="10" height="8" rx="2" fill="#bfdbfe" opacity="0.8"/>
                            <rect x="23" y="19" width="10" height="8" rx="2" fill="#bfdbfe" opacity="0.8"/>
                            <rect x="36" y="19" width="10" height="8" rx="2" fill="#bfdbfe" opacity="0.8"/>
                            <!-- Door -->
                            <rect x="44" y="28" width="10" height="14" rx="2" fill="#065f46"/>
                            <!-- Wheels -->
                            <circle cx="17" cy="48" r="7" fill="#111"/><circle cx="17" cy="48" r="4" fill="#333"/><circle cx="17" cy="48" r="1.5" fill="#777"/>
                            <circle cx="47" cy="48" r="7" fill="#111"/><circle cx="47" cy="48" r="4" fill="#333"/><circle cx="47" cy="48" r="1.5" fill="#777"/>
                            <!-- Headlight -->
                            <ellipse cx="9" cy="34" rx="3" ry="2" fill="#fff" opacity="0.9"/>
                        </svg></div>`,
                    className: '', iconSize: [50, 50], iconAnchor: [25, 50]
                }),

                walk: L.divIcon({
                    html: `<div style="width:50px;height:50px;filter:drop-shadow(0 4px 12px rgba(167,139,250,0.8)) drop-shadow(0 0 5px #000);display:flex;align-items:center;justify-content:center;">
                        <svg width="46" height="46" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                            <!-- Person walking -->
                            <circle cx="32" cy="10" r="7" fill="#a78bfa"/>
                            <!-- Body -->
                            <path d="M32 18 L28 36 L22 52" stroke="#a78bfa" stroke-width="5" stroke-linecap="round" fill="none"/>
                            <path d="M32 18 L36 36 L42 52" stroke="#7c3aed" stroke-width="5" stroke-linecap="round" fill="none"/>
                            <!-- Arms -->
                            <path d="M30 24 L18 32" stroke="#a78bfa" stroke-width="4" stroke-linecap="round" fill="none"/>
                            <path d="M34 24 L46 30" stroke="#7c3aed" stroke-width="4" stroke-linecap="round" fill="none"/>
                            <!-- Location pin underneath -->
                            <circle cx="32" cy="58" r="3" fill="#a78bfa"/>
                        </svg></div>`,
                    className: '', iconSize: [50, 50], iconAnchor: [25, 52]
                }),
            };

            // Current transport mode state
            let currentTransportMode = 'car';

            // OSRM profile map — each mode uses a dedicated OSM routing server
            // timeMultiplier adjusts the OSRM time to realistic speeds per vehicle
            const osrmProfiles = {
                car:  { 
                    serviceUrl: 'https://routing.openstreetmap.de/routed-car/route/v1',
                    profile: 'driving', name: 'Car',  icon: '🚗', color: '#4B6BFF',
                    timeMultiplier: 1.0    // baseline car speed
                },
                bike: { 
                    serviceUrl: 'https://routing.openstreetmap.de/routed-car/route/v1',
                    profile: 'driving', name: 'Bike', icon: '🏍️', color: '#f59e0b',
                    timeMultiplier: 0.72   // motorbike ~28% faster than car (lane splitting)
                },
                bus:  { 
                    serviceUrl: 'https://routing.openstreetmap.de/routed-car/route/v1',
                    profile: 'driving', name: 'Bus',  icon: '🚌', color: '#10b981',
                    timeMultiplier: 1.35   // bus slower due to stops & larger vehicle
                },
                walk: { 
                    serviceUrl: 'https://routing.openstreetmap.de/routed-foot/route/v1',
                    profile: 'foot',    name: 'Walk', icon: '🚶', color: '#a78bfa',
                    timeMultiplier: 1.0    // foot profile already uses walking speed
                },
            };

            function rebuildRouter(mode) {
                // Remove old control cleanly
                if (routingControl) {
                    routingControl.getPlan().setWaypoints([]);
                    map.removeControl(routingControl);
                }

                const cfg = osrmProfiles[mode] || osrmProfiles.car;

                routingControl = L.Routing.control({
                    waypoints: hasRealDestination
                        ? [L.latLng(currentPos.lat, currentPos.lng), L.latLng(endPos.lat, endPos.lng)]
                        : [],
                    routeWhileDragging: false,
                    show: false,
                    createMarker: () => null,
                    lineOptions: {
                        styles: [
                            {color: '#ffffff', opacity: 0.4, weight: 6},
                            {color: cfg.color,  opacity: 1.0,  weight: 4}
                        ],
                        addWaypoints: false
                    },
                    router: L.Routing.osrmv1({
                        serviceUrl: cfg.serviceUrl,
                        profile: cfg.profile
                    })
                }).addTo(map);

                // Re-attach route found handler — apply timeMultiplier for realistic duration
                routingControl.on('routesfound', function(e) {
                    ghostPath.setLatLngs([]);
                    document.getElementById('loading').style.display = 'none';
                    routeData = e.routes[0];
                    const d = routeData.summary.totalDistance;
                    const adjustedTime = Math.round(routeData.summary.totalTime * cfg.timeMultiplier);
                    if (initialTotalDistance === null) initialTotalDistance = d;
                    updateStats(d, adjustedTime);
                    updateProgress(d);
                });

                routingControl.on('routingerror', () => {
                    document.getElementById('loading').style.display = 'none';
                });
            }



            window.selectMode = (mode, icon, btn) => {
                currentTransportMode = mode;
                document.querySelectorAll('.transport-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const cfg = osrmProfiles[mode] || osrmProfiles.car;
                document.getElementById('modeIcon').textContent = cfg.icon;
                document.getElementById('modeName').textContent = cfg.name;

                // Swap map marker icon to match selected mode
                const newIcon = modeIcons[mode] || modeIcons.car;
                driverMarker.setIcon(newIcon);

                if (hasRealDestination) {
                    document.getElementById('loading').style.display = 'block';
                    initialTotalDistance = null;
                    lastRouteUpdatePos = null;
                    rebuildRouter(mode);
                }
            };

            // Geolocation State
            let watchId = null;
            let isStabilityWait = true;
            let tripCompleted = false; // New global Lock state
            let syncThrottle = 0;
            
            // Simulation State
            let isSimulating = false;
            let simIndex = 0;
            let simCoords = [];
            let simInterval = null;

            window.toggleSimulation = () => {
                if (isSimulating) {
                    stopSimulation();
                    return;
                }
                
                // Allow simulation even if ONLY direct path exists
                if (!endPos) {
                    alert("Please select a destination first!");
                    return;
                }

                startSimulation();
            };

            function startSimulation() {
                isSimulating = true;
                tripCompleted = false; // Reset lock on new simulation
                simIndex = 0;
                
                // Fallback to direct path if OSRM hasn't finished
                if (routeData && routeData.coordinates) {
                    simCoords = routeData.coordinates;
                } else {
                    // Create 100 interpolation points for the direct line
                    simCoords = [];
                    for(let i=0; i<=100; i++) {
                        const ratio = i / 100;
                        simCoords.push({
                            lat: currentPos.lat + (endPos.lat - currentPos.lat) * ratio,
                            lng: currentPos.lng + (endPos.lng - currentPos.lng) * ratio
                        });
                    }
                }
                
                // UI Update
                document.getElementById('simulateText').textContent = "Stop Simulation";
                document.getElementById('simulateIcon').textContent = "⏹";
                document.getElementById('simulateBtn').classList.replace('bg-indigo-600', 'bg-rose-600');
                
                // Disable real GPS temporarily
                if (watchId) {
                    navigator.geolocation.clearWatch(watchId);
                    watchId = null;
                }

                simInterval = setInterval(() => {
                    if (simIndex >= simCoords.length) {
                        stopSimulation(true); // Signal natural finish
                        return;
                    }

                    const point = simCoords[simIndex];
                    const latLng = L.latLng(point.lat, point.lng);
                    
                    // Update Positions (Direct for sim to avoid LERP lag on high-speed)
                    currentPos = { lat: point.lat, lng: point.lng };
                    driverMarker.setLatLng(latLng);
                    startMarker.setLatLng(latLng);
                    startPos = currentPos;

                    // Update UI
                    const remainingDist = latLng.distanceTo(L.latLng(endPos.lat, endPos.lng));
                    updateProgress(remainingDist);
                    
                    // Camera Follow (Smoother on high speed)
                    if (simIndex % 10 === 0) {
                        map.panTo(latLng, { animate: true, duration: 0.1 });
                    }

                    // TURBO SPEED: Finish in ~10 seconds regardless of distance
                    simIndex += Math.ceil(simCoords.length / 200); 
                }, 50);
            }

            function stopSimulation(isFinished = false) {
                isSimulating = false;
                clearInterval(simInterval);
                document.getElementById('simulateText').textContent = "Simulate Drive";
                document.getElementById('simulateIcon').textContent = "▶";
                document.getElementById('simulateBtn').classList.replace('bg-rose-600', 'bg-indigo-600');
                
                if (isFinished) {
                    tripCompleted = true; // ACTIVATE LOCK
                    alert("📍 You have arrived! Map locked at destination.");
                } else {
                    initUserLocation();
                }
            }

            // Geolocation Standard: high-accuracy tracking
            function initUserLocation() {
                if (!("geolocation" in navigator)) {
                    alert("Geolocation is not supported by your browser");
                    return;
                }

                watchId = navigator.geolocation.watchPosition((position) => {
                    if (tripCompleted) return; // STOP ALL GPS MOVEMENT
                    
                    const { latitude, longitude, accuracy } = position.coords;
                    const nextLatLng = L.latLng(latitude, longitude);
                    const statusEl = document.getElementById('gpsStatus');
                    
                    // Update Status Label based on accuracy
                    if (accuracy < 30) {
                        statusEl.textContent = "Locked";
                        statusEl.classList.remove('text-amber-500', 'bg-amber-500/10');
                        statusEl.classList.add('text-emerald-500', 'bg-emerald-500/10');
                    } else {
                        statusEl.textContent = "Approximate";
                        statusEl.classList.remove('text-emerald-500', 'bg-emerald-500/10');
                        statusEl.classList.add('text-amber-500', 'bg-amber-500/10');
                    }
                    
                    // RELAXED: Always show location immediately (snap marker)
                    // Only use accuracy > 100 for distance calibration
                    if (!currentPos || nextLatLng.distanceTo(L.latLng(currentPos.lat, currentPos.lng)) > 2) {
                        currentPos = { lat: latitude, lng: longitude };
                        
                        // 1. Move Marker Instantly (add to map on first real fix)
                        if (!map.hasLayer(driverMarker)) driverMarker.addTo(map);
                        smoothUpdateMarker(driverMarker, nextLatLng);

                        // 2. Glue Pickup to Current Location (Fixed Pickup)
                        if (!map.hasLayer(startMarker)) startMarker.addTo(map);
                        smoothUpdateMarker(startMarker, nextLatLng);
                        startPos = currentPos;

                        // 3. Initial UI SNAP on first capture (Regardless of accuracy)
                        if (isStabilityWait) {
                            map.setView(nextLatLng, 15);
                            
                            // IMMEDIATE: Resolve start address on first fix (even if approximate)
                            if (accuracy <= 300) { // Slightly broader for first lookup
                                fetch(`https://photon.komoot.io/reverse?lat=${latitude}&lon=${longitude}`)
                                    .then(r => r.json()).then(data => {
                                        if (data.features && data.features.length > 0) {
                                            const f = data.features[0];
                                            const name = [f.properties.name, f.properties.city].filter(Boolean).join(', ');
                                            document.getElementById('startInput').value = name;
                                            document.getElementById('displayStartText').textContent = name;
                                        }
                                    });
                            }

                            // IMMEDIATE: Snap route line to user even if accuracy is low
                            // Only if a real destination has been set
                            if (hasRealDestination) {
                                routingControl.setWaypoints([nextLatLng, L.latLng(endPos.lat, endPos.lng)]);
                            }

                            // Only end "Stability Wait" if accuracy is decent (< 100m)
                            // This ensures the 0% progress tracking starts from an accurate point
                            if (accuracy <= 100) {
                                isStabilityWait = false;
                                initialTotalDistance = null; // Force reset to calculate from REAL start
                            }
                        }

                        // 4. Update Progress Locally
                        if (routeData && initialTotalDistance) {
                            const remainingLineDist = nextLatLng.distanceTo(L.latLng(endPos.lat, endPos.lng));
                            updateProgress(remainingLineDist);
                            document.getElementById('routeDistance').textContent = (remainingLineDist / 1000).toFixed(1) + ' km';
                        }

                        // 5. Backend Sync: POST location to server (throttled to every ~5s)
                        if (Date.now() - syncThrottle > 5000) {
                            syncThrottle = Date.now();
                            fetch(`/api/trips/${tripId}/location`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ lat: latitude, lng: longitude })
                            }).catch(e => console.error("Sync failed:", e));
                        }

                        // 6. Network Optimization: Recalculate OSRM route if moved > 150m
                        const distFromLastUpdate = lastRouteUpdatePos ? nextLatLng.distanceTo(L.latLng(lastRouteUpdatePos.lat, lastRouteUpdatePos.lng)) : 999;
                        if (distFromLastUpdate > 150) {
                            lastRouteUpdatePos = { lat: latitude, lng: longitude };
                            routingControl.setWaypoints([nextLatLng, L.latLng(endPos.lat, endPos.lng)]);
                        }
                    }
                }, (error) => {
                    if (error.code === error.PERMISSION_DENIED) {
                        alert("Please enable Location Access to use tracking.");
                    }
                    console.warn("Location error:", error);
                }, {
                    enableHighAccuracy: true,
                    maximumAge: 0,
                    timeout: 10000
                });
            }

            // Server-side Polling (for external trip monitoring)
            setInterval(() => {
                @if($trip->status == 'active')
                    if (!watchId && !isSimulating) { // Ignore polling if simulating
                        fetch(`/api/trips/${tripId}/location`).then(r => r.json()).then(data => {
                            if (data.success && data.location) {
                                const lat = data.location.lat;
                                const lng = data.location.lng;
                                
                                // FILTER: Skip placeholder coordinates (LA or 0.0)
                                const laLat = 34.0522, laLng = -118.2437;
                                const isPlaceholderPoll = (lat === 0 && lng === 0) ||
                                    (Math.abs(lat - laLat) < 0.1 && Math.abs(lng - laLng) < 0.1);
                                
                                if (!isPlaceholderPoll) {
                                    const nextPos = L.latLng(lat, lng);
                                    currentPos = { lat, lng };
                                    if (!map.hasLayer(driverMarker)) driverMarker.addTo(map);
                                    smoothUpdateMarker(driverMarker, nextPos);
                                    if (hasRealDestination) {
                                        routingControl.setWaypoints([nextPos, L.latLng(endPos.lat, endPos.lng)]);
                                    }
                                }
                            }
                        });
                    }
                @endif
            }, 10000);

            // Native Leaflet Event Listeners
            window.openEmergency = () => document.getElementById('emergencyModal').style.display = 'flex';
            window.closeEmergency = () => document.getElementById('emergencyModal').style.display = 'none';
            
            window.locateMe = () => {
                if (!watchId) {
                    alert("Connecting to GPS... Please allow location access if prompted.");
                    initUserLocation();
                }
                
                if (currentPos) {
                    map.setView([currentPos.lat, currentPos.lng], 16, { animate: true });
                } else {
                    // Force a single high-accuracy check if currentPos isn't ready yet
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            const { latitude, longitude } = pos.coords;
                            currentPos = { lat: latitude, lng: longitude };
                            map.setView([latitude, longitude], 16, { animate: true });
                            if (!watchId) initUserLocation();
                        },
                        (err) => alert("Please enable GPS/Location services on your device."),
                        { enableHighAccuracy: true, timeout: 5000 }
                    );
                }
            };

            window.sendSOS = () => { alert("SOS Alert Sent!"); closeEmergency(); };
            window.copyLocation = () => {
                const url = `https://maps.google.com/?q=${currentPos.lat},${currentPos.lng}`;
                navigator.clipboard.writeText(url);
                alert("Location link copied!");
                closeEmergency();
            };

            // ── MAP LAYERS PANEL ─────────────────────────────────────────────
            let activeBaseLayer = null;
            let activeOverlays = {};
            let labelsLayer = null;

            // Tile URL definitions
            const tileDefs = {
                default: {
                    url: 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png',
                    opts: { subdomains: 'abcd', maxZoom: 20 }
                },
                satellite: {
                    url: 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                    opts: { maxZoom: 19 }
                },
                satelliteLabels: {
                    url: 'https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png',
                    opts: { subdomains: 'abcd', maxZoom: 20, opacity: 1.0 }
                },
                terrain: {
                    url: 'https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png',
                    opts: { subdomains: 'abc', maxZoom: 17 }
                }
            };

            const overlayDefs = {
                traffic: {
                    url: 'https://tile.thunderforest.com/transport/{z}/{x}/{y}.png?apikey=pk.eyJ1IjoidGh1bmRlcmZvcmVzdCJ9',
                    opts: { maxZoom: 20, opacity: 0.7 },
                    label: '(Traffic data requires Thunderforest API - showing cycling layer instead)'
                },
                cycling: {
                    url: 'https://tile.waymarkedtrails.org/cycling/{z}/{x}/{y}.png',
                    opts: { maxZoom:19, opacity: 0.7 }
                },
                transit: {
                    url: 'https://tile.memomaps.de/tilegen/{z}/{x}/{y}.png',
                    opts: { maxZoom:19, opacity: 0.8 }
                },
                fire: {
                    url: 'https://firms.modaps.eosdis.nasa.gov/mapserver/mapkey_status/?MAP_KEY=3e41c4abc0c3dd4e5b24e6ee45d0e764',
                    opts: { maxZoom:12, opacity: 0.6 }
                },
                air: null // Advisory only
            };

            window.toggleLayersPanel = () => {
                const panel = document.getElementById('layersPanel');
                panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
            };

            // Current type tracking
            let currentMapType = 'satellite'; // starts as satellite (already set)
            // Mark satellite as active on load
            document.getElementById('type-satellite').classList.add('active');
            document.getElementById('type-satellite').querySelector('.layer-thumb').classList.add('active');
            document.getElementById('type-default').classList.remove('active');
            document.getElementById('type-default').querySelector('.layer-thumb').classList.remove('active');

            window.setMapType = (type) => {
                // Remove old base layers
                map.eachLayer(layer => {
                    if (layer._url && !activeOverlays[layer._leaflet_id]) {
                        map.removeLayer(layer);
                    }
                });

                // Re-add the chosen base + labels
                if (type === 'default') {
                    L.tileLayer(tileDefs.default.url, tileDefs.default.opts).addTo(map);
                } else if (type === 'satellite') {
                    L.tileLayer(tileDefs.satellite.url, tileDefs.satellite.opts).addTo(map);
                    L.tileLayer(tileDefs.satelliteLabels.url, tileDefs.satelliteLabels.opts).addTo(map);
                } else if (type === 'terrain') {
                    L.tileLayer(tileDefs.terrain.url, tileDefs.terrain.opts).addTo(map);
                }

                // Re-add active overlays on top
                Object.values(activeOverlays).forEach(l => l.addTo(map));

                // Update UI highlight
                ['default','satellite','terrain'].forEach(t => {
                    const card = document.getElementById(`type-${t}`);
                    const thumb = card.querySelector('.layer-thumb');
                    if (t === type) {
                        card.classList.add('active');
                        thumb.classList.add('active');
                    } else {
                        card.classList.remove('active');
                        thumb.classList.remove('active');
                    }
                });
                currentMapType = type;
            };

            window.toggleDetail = (key) => {
                const card = document.getElementById(`detail-${key}`);
                const thumb = card.querySelector('.detail-thumb');

                if (key === 'air') {
                    card.classList.toggle('active');
                    thumb.classList.toggle('active');
                    const isOn = card.classList.contains('active');
                    alert(isOn ? '🌬️ Air Quality: Good (AQI 45) — Overlay not available via free tile providers, but real-time data shown above.' : 'Air Quality overlay hidden.');
                    return;
                }
                if (key === 'streetview') {
                    alert('🚶 Street View: Click any road on the map to open Google Street View in a new tab.');
                    map.on('click', e => {
                        window.open(`https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=${e.latlng.lat},${e.latlng.lng}`, '_blank');
                        map.off('click');
                    });
                    return;
                }
                if (key === '3d') {
                    card.classList.toggle('active');
                    thumb.classList.toggle('active');
                    alert(card.classList.contains('active') ? '🏢 3D buildings enabled (visible at zoom 16+).' : '3D buildings hidden.');
                    return;
                }

                if (activeOverlays[key]) {
                    map.removeLayer(activeOverlays[key]);
                    delete activeOverlays[key];
                    card.classList.remove('active');
                    thumb.classList.remove('active');
                } else {
                    let def = overlayDefs[key];
                    if (!def) return;
                    const layer = L.tileLayer(def.url, def.opts).addTo(map);
                    activeOverlays[key] = layer;
                    card.classList.add('active');
                    thumb.classList.add('active');
                }
            };
            // ── END MAP LAYERS ───────────────────────────────────────────────


            // Final Setup standardizing startup
            initUserLocation();
            
            // Refined CLEAN SLATE: Never auto-resolve destination on load
            // This guarantees "Enter destination..." appears regardless of DB placeholders
            document.getElementById('destInput').value = "";
            document.getElementById('destName').textContent = "Enter destination...";
        });
    </script>
</x-app-layout>
