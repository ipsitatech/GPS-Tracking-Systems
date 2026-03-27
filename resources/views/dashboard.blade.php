<x-app-layout>
    <div x-data="{ showAddModal: false, showGeofenceModal: false }">
        <x-slot name="header">
            <div class="flex justify-between items-center py-1">
                <h2 class="font-black text-lg text-slate-900 leading-tight tracking-tighter">
                    Operations <span class="bg-gradient-to-r from-violet-600 to-indigo-500 bg-clip-text text-transparent">Hub</span>
                </h2>
                <div class="flex items-center space-x-2">
                    @if(session('success'))
                        <div class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest shadow-sm animate-bounce">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="flex items-center space-x-1.5 bg-green-100 text-green-700 px-2.5 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                        <span>Live</span>
                    </div>
                </div>
            </div>
        </x-slot>

        <div class="py-4 min-h-[calc(100vh-64px)] relative overflow-hidden">
            <!-- Animated Background Mesh -->
            <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
                <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-violet-600/20 rounded-full blur-[120px] animate-blob"></div>
                <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-cyan-400/20 rounded-full blur-[120px] animate-blob animation-delay-2000"></div>
                <div class="absolute top-[20%] right-[10%] w-[40%] h-[40%] bg-indigo-600/20 rounded-full blur-[120px] animate-blob animation-delay-4000"></div>
                <div class="absolute bottom-[20%] left-[10%] w-[35%] h-[35%] bg-fuchsia-400/20 rounded-full blur-[120px] animate-blob"></div>
            </div>

            <div class="max-w-5xl mx-auto sm:px-4 lg:px-6 relative z-10">

                <!-- ── Stats Overview ─────────────────────────────── -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div class="glass p-4 rounded-2xl border-white/5 group transition-all hover:bg-white/5">
                        <div class="w-8 h-8 bg-violet-500/10 rounded-lg flex items-center justify-center text-violet-400 mb-2 group-hover:bg-violet-600 group-hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <p class="text-[8px] font-black text-slate-500 uppercase tracking-widest mb-0.5">Active</p>
                        <p class="text-xl font-black text-white tracking-tight">{{ $trips->where('status', 'active')->count() }}</p>
                    </div>

                    <div class="glass p-4 rounded-2xl border-white/5 group transition-all hover:bg-white/5">
                        <div class="w-8 h-8 bg-cyan-500/10 rounded-lg flex items-center justify-center text-cyan-400 mb-2 group-hover:bg-cyan-600 group-hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <p class="text-[8px] font-black text-slate-500 uppercase tracking-widest mb-0.5">Total</p>
                        <p class="text-xl font-black text-white tracking-tight">{{ $trips->count() }}</p>
                    </div>

                    <div class="glass p-4 rounded-2xl border-white/5 group transition-all hover:bg-white/5">
                        <div class="w-8 h-8 bg-amber-500/10 rounded-lg flex items-center justify-center text-amber-500 mb-2 group-hover:bg-amber-600 group-hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        </div>
                        <p class="text-[8px] font-black text-slate-500 uppercase tracking-widest mb-0.5">Geofences</p>
                        <p class="text-xl font-black text-amber-500 tracking-tight" id="geofence-count">–</p>
                    </div>

                    <div class="glass p-4 rounded-2xl border-white/5 group transition-all hover:bg-white/5">
                        <div class="w-8 h-8 bg-emerald-500/10 rounded-lg flex items-center justify-center text-emerald-500 mb-2 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <p class="text-[8px] font-black text-slate-500 uppercase tracking-widest mb-0.5">Status</p>
                        <p class="text-xl font-black text-emerald-500 tracking-tight">Ready</p>
                    </div>
                </div>

                <!-- ── FEATURE 1: Analytics Charts ─────────────────── -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <!-- 7-day bar chart -->
                    <div class="md:col-span-2 glass rounded-2xl border-white/5 p-5">
                        <h3 class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-4">Trips This Week</h3>
                        <div style="height:140px;position:relative;">
                            <canvas id="tripsBarChart"></canvas>
                        </div>
                    </div>
                    <!-- Status donut -->
                    <div class="glass rounded-2xl border-white/5 p-5">
                        <h3 class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-4">Status Breakdown</h3>
                        <div style="height:140px;position:relative;">
                            <canvas id="statusDonut"></canvas>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Fleet List -->
                    <div class="lg:col-span-2">
                        <div class="glass rounded-3xl overflow-hidden border-white/5">
                            <div class="p-6 border-b border-white/5 flex justify-between items-center bg-white/5">
                                <div>
                                    <h3 class="text-sm font-black text-white tracking-tight uppercase">Fleet Management</h3>
                                </div>
                                <button @click="showAddModal = true" class="bg-indigo-600 text-white px-4 py-1.5 rounded-lg font-black text-[9px] hover:bg-indigo-500 transition-all shadow-md active:scale-95 uppercase">Add Carrier</button>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead class="bg-white/5 text-slate-500 text-[8px] uppercase tracking-widest font-black">
                                        <tr>
                                            <th class="px-6 py-4">Driver & Info</th>
                                            <th class="px-4 py-4">Status</th>
                                            <th class="px-4 py-4 text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/5">
                                        @forelse($trips as $trip)
                                        <tr class="hover:bg-white/5 transition-all group">
                                            <td class="px-6 py-4">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr {{ $trip->status == 'active' ? 'from-violet-600 to-indigo-500' : 'from-slate-600 to-slate-700' }} flex items-center justify-center font-black text-xs text-white shadow-lg">
                                                        {{ substr($trip->driver_name, 0, 2) }}
                                                    </div>
                                                    <div>
                                                        <p class="font-black text-white text-sm tracking-tight">{{ $trip->driver_name }}</p>
                                                        <p class="text-[10px] font-bold text-slate-500">{{ $trip->driver_phone }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-4">
                                                <div class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl {{ $trip->status == 'active' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-amber-500/10 text-amber-400' }} text-[8px] font-black uppercase tracking-widest">
                                                    <span class="w-1 h-1 rounded-full {{ $trip->status == 'active' ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500' }}"></span>
                                                    <span>{{ $trip->status }}</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 text-right">
                                                <div class="flex items-center justify-end space-x-2">
                                                    @if($trip->status == 'standby')
                                                        <form action="{{ route('trips.initialize', $trip) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="bg-indigo-600/20 text-indigo-400 border border-indigo-400/30 px-3 py-1.5 rounded-lg text-[8px] font-black uppercase hover:bg-indigo-600 hover:text-white transition-all">Start</button>
                                                        </form>
                                                    @endif
                                                    <!-- 📤 FEATURE 2: Share button -->
                                                    <button
                                                        onclick="shareTrip({{ $trip->id }}, this)"
                                                        class="w-8 h-8 rounded-lg bg-white/5 text-slate-300 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all border border-white/5"
                                                        title="{{ $trip->share_token ? 'Copy share link' : 'Generate share link' }}">
                                                        @if($trip->share_token)
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                        @else
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                                                        @endif
                                                    </button>
                                                    <a href="{{ route('trips.show', $trip) }}" class="w-8 h-8 rounded-lg bg-white/5 text-slate-300 flex items-center justify-center hover:bg-cyan-500 hover:text-white transition-all border border-white/5">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="3" class="px-8 py-10 text-center text-slate-500 font-bold text-xs italic">No carriers in fleet. Add one to begin.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Right Panel -->
                    <div class="space-y-4">
                        <!-- Mission Control -->
                        <div class="vibrant-gradient rounded-[2.5rem] p-6 text-white shadow-2xl shadow-indigo-600/30 relative overflow-hidden group">
                            <div class="absolute -top-16 -right-16 w-40 h-40 bg-white/20 rounded-full blur-3xl group-hover:scale-125 transition-transform duration-1000"></div>
                            <h4 class="text-xl font-black mb-2 relative z-10 tracking-tight leading-none">Mission Control</h4>
                            <p class="text-indigo-50/80 text-xs mb-6 relative z-10 font-bold leading-relaxed italic">Dispatch a new tracking carrier.</p>
                            <button @click="showAddModal = true" class="bg-white text-indigo-600 w-full py-3 rounded-2xl font-black text-xs shadow-2xl hover:bg-cyan-50 transition-all active:scale-95 relative z-10 uppercase tracking-widest">
                                Quick Dispatch
                            </button>
                        </div>

                        <!-- FEATURE 3: Geofence panel -->
                        <div class="glass rounded-3xl border-white/5 overflow-hidden">
                            <div class="p-5 border-b border-white/5 flex justify-between items-center bg-white/5">
                                <h3 class="text-[9px] font-black text-slate-500 uppercase tracking-widest">🔴 Geofence Zones</h3>
                                <button @click="showGeofenceModal = true" x-on:click="setTimeout(()=>initGeoMap(),350)" class="bg-red-500/90 text-white px-3 py-1 rounded-lg font-black text-[8px] hover:bg-red-500 transition-all uppercase">+ Add Zone</button>
                            </div>
                            <div id="geofence-list" class="divide-y divide-white/5 max-h-40 overflow-y-auto">
                                <div class="px-5 py-3 text-center text-slate-500 text-[10px]">Loading zones...</div>
                            </div>
                        </div>

                        <!-- Map Preview -->
                        <div class="glass rounded-[2.5rem] p-3 border-white/5 overflow-hidden relative group">
                            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                            <div id="dashboard-map" class="h-48 w-full rounded-[2rem] relative overflow-hidden z-10 shadow-inner opacity-80 group-hover:opacity-100 transition-opacity"></div>
                            <div class="p-4">
                                <h4 class="text-base font-black text-white tracking-tight">Active Coverage</h4>
                                <p class="text-[9px] font-black text-indigo-400 uppercase tracking-widest mt-0.5">Live Global Satellite</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Carrier Modal -->
        <div x-show="showAddModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-md"
             style="display: none;">
            <div @click.away="showAddModal = false" class="glass w-full max-w-md rounded-[2.5rem] shadow-3xl overflow-hidden border-white/10 relative">
                <div class="vibrant-gradient p-8 text-white">
                    <h3 class="text-2xl font-black tracking-tight leading-none mb-2">New Carrier</h3>
                    <p class="text-indigo-50/80 text-xs font-bold italic">Register a driver to the tracking network.</p>
                </div>
                <form action="{{ route('trips.store') }}" method="POST" class="p-8 space-y-6">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Driver Name</label>
                        <input type="text" name="driver_name" required class="w-full bg-white/5 border border-white/5 rounded-xl px-5 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-violet-500 transition-all placeholder:text-slate-600" placeholder="e.g. John Doe">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Phone Number</label>
                        <input type="text" name="driver_phone" class="w-full bg-white/5 border border-white/5 rounded-xl px-5 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-cyan-400 transition-all placeholder:text-slate-600" placeholder="+1 (555) 000-0000">
                    </div>
                    <div class="flex space-x-3 pt-2">
                        <button type="button" @click="showAddModal = false" class="flex-1 px-6 py-4 rounded-2xl font-black text-xs text-slate-500 hover:bg-white/5 transition-all uppercase tracking-widest">Cancel</button>
                        <button type="submit" class="flex-2 vibrant-gradient text-white px-8 py-4 rounded-2xl font-black text-xs shadow-xl shadow-indigo-600/20 hover:scale-105 active:scale-95 transition-all uppercase tracking-widest">Register</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- FEATURE 3: Add Geofence Modal -->
        <div x-show="showGeofenceModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-md"
             style="display: none;">
            <div @click.away="showGeofenceModal = false" class="glass w-full max-w-lg rounded-[2.5rem] shadow-3xl overflow-hidden border-white/10">
                <div style="background:linear-gradient(135deg,#ef4444,#dc2626)" class="p-6 text-white">
                    <h3 class="text-xl font-black tracking-tight leading-none mb-1">🔴 Add Geofence Zone</h3>
                    <p class="text-red-100 text-xs font-bold">Click on the map to place the centre of the zone.</p>
                </div>
                <div class="p-6 space-y-4">
                    <div id="geo-pick-map" style="height:220px;border-radius:1rem;overflow:hidden;border:2px solid #fecaca;"></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[9px] font-black uppercase tracking-widest text-slate-500 mb-1">Zone Name</label>
                            <input id="geoName" type="text" class="w-full bg-white/5 border border-white/5 rounded-xl px-4 py-3 text-sm font-bold text-white focus:ring-2 focus:ring-red-400 placeholder:text-slate-600" placeholder="e.g. Warehouse A">
                        </div>
                        <div>
                            <label class="block text-[9px] font-black uppercase tracking-widest text-slate-500 mb-1">Alert Color</label>
                            <input id="geoColor" type="color" value="#ef4444" class="w-full h-[46px] rounded-xl border-none bg-white/5 cursor-pointer">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[9px] font-black uppercase tracking-widest text-slate-500 mb-1">Radius: <span id="geoRadiusLabel">500</span> m</label>
                        <input id="geoRadius" type="range" min="100" max="10000" step="100" value="500" class="w-full accent-red-500"
                               oninput="document.getElementById('geoRadiusLabel').textContent=this.value; updateGeoCircle();">
                    </div>
                    <div class="flex space-x-3">
                        <button @click="showGeofenceModal = false" class="flex-1 px-4 py-3 rounded-2xl font-black text-xs text-slate-500 hover:bg-white/5 transition-all uppercase">Cancel</button>
                        <button onclick="saveGeofence()" class="flex-1 bg-red-500 text-white px-4 py-3 rounded-2xl font-black text-xs hover:bg-red-600 active:scale-95 transition-all uppercase">Save Zone</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .vibrant-gradient { background: linear-gradient(135deg, #8B5CF6 0%, #6366F1 50%, #06B6D4 100%); }
    </style>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <!-- Leaflet -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

    // ── FEATURE 1: Analytics Charts ──────────────────────────────────────
    const barLabels  = @json($last7->pluck('date'));
    const barData    = @json($last7->pluck('count'));
    const statusData = @json($statusBreakdown);

    document.addEventListener('DOMContentLoaded', function () {
        // 7-day bar chart
        new Chart(document.getElementById('tripsBarChart'), {
            type: 'bar',
            data: {
                labels: barLabels,
                datasets: [{
                    label: 'Trips',
                    data: barData,
                    backgroundColor: 'rgba(99,102,241,0.7)',
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 9, weight: 'bold' }, color: '#64748b' } },
                    y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { font: { size: 9 }, color: '#64748b', stepSize: 1 } }
                }
            }
        });

        // Status donut
        new Chart(document.getElementById('statusDonut'), {
            type: 'doughnut',
            data: {
                labels: ['Active', 'Completed', 'Standby', 'Cancelled'],
                datasets: [{
                    data: [statusData.active, statusData.completed, statusData.standby, statusData.cancelled],
                    backgroundColor: ['#10b981','#6366f1','#f59e0b','#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: true, position: 'right', labels: { font: { size: 9, weight: 'bold' }, color: '#64748b', boxWidth: 10, padding: 8 } }
                }
            }
        });

        // Dashboard mini-map
        const map = L.map('dashboard-map', { zoomControl: false, attributionControl: false }).setView([20, 0], 2);
        L.tileLayer('https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
        @foreach($trips as $trip)
            L.circleMarker([{{ $trip->current_lat ?? $trip->start_lat }}, {{ $trip->current_lng ?? $trip->start_lng }}], {
                radius: 4, fillColor: '#6366F1', color: '#fff', weight: 2, opacity: 1, fillOpacity: 0.8
            }).addTo(map);
        @endforeach

        // Load geofences list + count
        loadGeofences();
    });

    // ── FEATURE 2: Share Live Trip Link ─────────────────────────────────
    function shareTrip(tripId, btn) {
        fetch(`/trips/${tripId}/share`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            navigator.clipboard.writeText(data.url).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
                btn.classList.add('bg-emerald-500','text-white');
                setTimeout(() => { btn.innerHTML = orig; btn.classList.remove('bg-emerald-500','text-white'); }, 2500);
            });
        })
        .catch(() => alert('Could not generate share link.'));
    }

    // ── FEATURE 3: Geofences ─────────────────────────────────────────────
    let geoMap, geoMarker, geoCircle;
    let geoPicked = null;

    // initGeoMap is called from the button's x-on:click directly


    function initGeoMap() {
        if (geoMap) { geoMap.invalidateSize(); return; }
        geoMap = L.map('geo-pick-map', { zoomControl: true }).setView([20, 0], 2);
        L.tileLayer('https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png').addTo(geoMap);
        geoMap.on('click', function (e) {
            geoPicked = e.latlng;
            const r = parseInt(document.getElementById('geoRadius').value);
            const color = document.getElementById('geoColor').value;
            if (geoMarker) geoMap.removeLayer(geoMarker);
            if (geoCircle)  geoMap.removeLayer(geoCircle);
            geoMarker = L.marker(geoPicked).addTo(geoMap);
            geoCircle = L.circle(geoPicked, { radius: r, color: color, fillOpacity: 0.15 }).addTo(geoMap);
        });
    }

    function updateGeoCircle() {
        if (!geoPicked || !geoCircle) return;
        const r = parseInt(document.getElementById('geoRadius').value);
        geoCircle.setRadius(r);
    }

    function saveGeofence() {
        if (!geoPicked) { alert('Please click the map to pick a location first.'); return; }
        const name = document.getElementById('geoName').value.trim();
        if (!name)  { alert('Please enter a zone name.'); return; }
        fetch('/geofences', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify({
                name, center_lat: geoPicked.lat, center_lng: geoPicked.lng,
                radius_meters: parseInt(document.getElementById('geoRadius').value),
                color: document.getElementById('geoColor').value,
            })
        })
        .then(r => r.json())
        .then(() => {
            // reset
            geoPicked = null; if (geoMarker) geoMap.removeLayer(geoMarker); if (geoCircle) geoMap.removeLayer(geoCircle);
            document.getElementById('geoName').value = '';
            // Close modal via Alpine
            document.querySelector('[x-data]').__x.$data.showGeofenceModal = false;
            loadGeofences();
        });
    }

    function loadGeofences() {
        fetch('/geofences', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(zones => {
            document.getElementById('geofence-count').textContent = zones.length;
            const list = document.getElementById('geofence-list');
            if (!zones.length) { list.innerHTML = '<div class="px-5 py-3 text-center text-slate-300 text-[10px]">No zones yet. Add one!</div>'; return; }
            list.innerHTML = zones.map(z => `
                <div class="flex items-center justify-between px-5 py-3 hover:bg-white/5 transition-all">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full" style="background:${z.color}"></span>
                        <div>
                            <p class="text-xs font-black text-white">${z.name}</p>
                            <p class="text-[9px] text-slate-500">${z.radius_meters}m radius</p>
                        </div>
                    </div>
                    <button onclick="deleteGeofence(${z.id}, this)" class="text-red-400 hover:text-red-600 transition-all text-[10px] font-black">✕</button>
                </div>
            `).join('');
        });
    }

    function deleteGeofence(id, btn) {
        if (!confirm('Delete this geofence zone?')) return;
        fetch(`/geofences/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF } })
        .then(() => loadGeofences());
    }
    </script>
</x-app-layout>

