<nav x-data="{ open: false, settingsOpen: false }" class="glass border-b-0 sticky top-0 z-[100] backdrop-blur-xl">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 group">
                        <div class="w-8 h-8 bg-gradient-to-tr from-violet-600 via-indigo-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:scale-110 transition-transform">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-lg font-black tracking-tighter text-white">Route<span class="text-cyan-400">Eye</span></span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-slate-300 hover:text-white border-transparent">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6" style="position:relative;">
                <button onclick="toggleUserMenu()" class="flex items-center gap-2 text-sm font-bold text-slate-300 hover:text-white focus:outline-none transition-all duration-200 px-3 py-2 rounded-xl hover:bg-white/5">
                    <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold text-xs">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span>{{ Auth::user()->name }}</span>
                    <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>

                    <!-- Dropdown Panel -->
                <div id="userDropdown" style="display:none; position:absolute; top:60px; right:0; width:320px; z-index:99999; overflow:hidden;" class="glass rounded-2xl shadow-2xl shadow-black/50 overflow-hidden">
                    
                    <!-- Header -->
                    <div style="padding:20px; border-bottom:1px solid rgba(255,255,255,0.08); display:flex; align-items:center; justify-content:space-between;">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div style="width:44px; height:44px; border-radius:50%; background:linear-gradient(135deg,#6366f1,#8b5cf6); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:800; font-size:18px;">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="color:#fff; font-weight:700; font-size:14px;">{{ Auth::user()->name }}</div>
                                <div style="color:#64748b; font-size:12px;">{{ Auth::user()->email }}</div>
                            </div>
                        </div>
                        <button onclick="toggleUserMenu()" style="background:rgba(255,255,255,0.05); border:none; border-radius:50%; width:28px; height:28px; color:#94a3b8; cursor:pointer; font-size:16px; display:flex; align-items:center; justify-content:center;">×</button>
                    </div>

                    <!-- Settings Items -->
                    <div style="padding:8px 0;">

                        <button onclick="openSettingsModal('display')" class="user-menu-item">
                            <div class="menu-icon" style="background:rgba(139, 92, 246, 0.1);">🗺️</div>
                            <div class="menu-text">
                                <div class="menu-title">App & display</div>
                                <div class="menu-sub">Theme, map controls, accessibility</div>
                            </div>
                            <svg style="color:#475569; flex-shrink:0;" width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        </button>

                        <button onclick="openSettingsModal('navigation')" class="user-menu-item">
                            <div class="menu-icon" style="background:rgba(6, 182, 212, 0.1);">🧭</div>
                            <div class="menu-text">
                                <div class="menu-title">Navigation</div>
                                <div class="menu-sub">Driving, walking, public transport</div>
                            </div>
                            <svg style="color:#475569; flex-shrink:0;" width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        </button>

                        <button onclick="openSettingsModal('vehicles')" class="user-menu-item">
                            <div class="menu-icon" style="background:rgba(245, 158, 11, 0.1);">🚘</div>
                            <div class="menu-text">
                                <div class="menu-title">Your vehicles</div>
                                <div class="menu-sub">Engine type, connected vehicles</div>
                            </div>
                            <svg style="color:#475569; flex-shrink:0;" width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        </button>

                        <button onclick="openSettingsModal('privacy')" class="user-menu-item">
                            <div class="menu-icon" style="background:rgba(239, 68, 68, 0.1);">📍</div>
                            <div class="menu-text">
                                <div class="menu-title">Location & privacy</div>
                                <div class="menu-sub">Timeline, Maps history, profile</div>
                            </div>
                            <svg style="color:#475569; flex-shrink:0;" width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        </button>

                        <button onclick="openSettingsModal('offline')" class="user-menu-item">
                            <div class="menu-icon" style="background:rgba(100, 116, 139, 0.1);">☁️</div>
                            <div class="menu-text">
                                <div class="menu-title">Offline maps</div>
                                <div class="menu-sub">Download options, updates</div>
                            </div>
                            <svg style="color:#475569; flex-shrink:0;" width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        </button>

                        <button onclick="openSettingsModal('notifications')" class="user-menu-item">
                            <div class="menu-icon" style="background:rgba(99, 102, 241, 0.1);">🔔</div>
                            <div class="menu-text">
                                <div class="menu-title">Notifications</div>
                                <div class="menu-sub">Reminders, recommendations</div>
                            </div>
                            <svg style="color:#475569; flex-shrink:0;" width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        </button>

                        <button onclick="openSettingsModal('about')" class="user-menu-item">
                            <div class="menu-icon" style="background:rgba(20, 184, 166, 0.1);">🛡️</div>
                            <div class="menu-text">
                                <div class="menu-title">About & terms</div>
                                <div class="menu-sub">Version info, privacy policy</div>
                            </div>
                            <svg style="color:#475569; flex-shrink:0;" width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        </button>

                    </div>

                    <!-- Sign Out -->
                    <div style="padding:8px 12px 16px; border-top:1px solid rgba(255,255,255,0.08); margin-top:4px;">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" style="width:100%; text-align:left; padding:10px 12px; background:transparent; border:none; color:#ef4444; font-size:14px; font-weight:700; cursor:pointer; border-radius:10px; transition:background 0.15s; display:flex; align-items:center; gap:10px;"
                                onmouseover="this.style.background='rgba(239,68,68,0.1)'"
                                onmouseout="this.style.background='transparent'">
                                <span style="font-size:16px;">🚪</span>
                                Sign out of Route Eye
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-white hover:bg-white/5 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden glass mt-2 border-x-0 border-b-0">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-slate-300 hover:text-white hover:bg-white/5">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-white/10">
            <div class="px-4">
                <div class="font-bold text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-bold text-sm text-slate-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-400 hover:bg-red-500/10">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- Settings Modal -->
<div id="settingsModal" style="display:none; position:fixed; inset:0; z-index:999999; background:rgba(2,6,23,0.8); backdrop-filter:blur(8px); align-items:center; justify-content:center;">
    <div class="glass w-full max-w-[440px] rounded-[2rem] shadow-3xl overflow-hidden border-white/10 mx-4">
        <div style="padding:20px 24px; border-bottom:1px solid rgba(255,255,255,0.08); display:flex; align-items:center; justify-content:space-between;" class="bg-white/5">
            <h2 id="modalTitle" style="color:#fff; font-size:18px; font-weight:800; margin:0; letter-spacing:-0.025em;"></h2>
            <button onclick="closeSettingsModal()" style="background:rgba(255,255,255,0.05); border:none; border-radius:50%; width:32px; height:32px; color:#94a3b8; cursor:pointer; font-size:18px; display:flex; align-items:center; justify-content:center; line-height:1;">×</button>
        </div>
        <div id="modalContent" style="padding:24px; color:#94a3b8; font-size:14px; line-height:1.7; max-height:70vh; overflow-y:auto;"></div>
        <div style="padding:16px 24px; border-top:1px solid rgba(255,255,255,0.08);">
            <button onclick="closeSettingsModal()" style="width:100%; padding:14px; background:linear-gradient(135deg,#6366f1,#8b5cf6); border:none; border-radius:16px; color:#fff; font-weight:800; cursor:pointer; font-size:14px; text-transform:uppercase; letter-spacing:0.05em; box-shadow:0 10px 20px rgba(99,102,241,0.2);">Done</button>
        </div>
    </div>
</div>

<style>
.user-menu-item {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 16px;
    background: transparent;
    border: none;
    cursor: pointer;
    text-align: left;
    transition: background 0.15s;
}
.user-menu-item:hover { background: rgba(255,255,255,0.05); }
.menu-icon {
    width: 40px; height: 40px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.menu-text { flex: 1; }
.menu-title { color: #e5e7eb; font-size: 14px; font-weight: 600; }
.menu-sub { color: #6b7280; font-size: 12px; margin-top: 2px; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── CSRF token (safe to read after DOM is ready) ──────
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

    // ── Toggle user dropdown ──────────────────────────────
    window.toggleUserMenu = function () {
        const d = document.getElementById('userDropdown');
        if (!d) return;
        d.style.display = d.style.display === 'none' ? 'block' : 'none';
    };

    // Close dropdown on outside click
    document.addEventListener('click', function (e) {
        const dropdown = document.getElementById('userDropdown');
        if (!dropdown) return;
        const trigger = document.querySelector('[onclick="toggleUserMenu()"]');
        if (trigger && trigger.contains(e.target)) return;
        if (!dropdown.contains(e.target)) dropdown.style.display = 'none';
    });

    // ── Close modal on backdrop click ─────────────────────
    const modal = document.getElementById('settingsModal');
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === this) closeSettingsModal();
        });
    }

    // ── API helpers ───────────────────────────────────────
    async function loadSettings() {
        try {
            const res = await fetch('/settings', { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return {};
            return await res.json();
        } catch (err) { return {}; }
    }

    async function saveSetting(key, value) {
        try {
            await fetch('/settings', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                body: JSON.stringify({ [key]: value })
            });
        } catch (err) { console.warn('Settings save failed:', err); }
    }

    // ── Apply settings to DOM inputs ──────────────────────
    function applySettings(settings, container) {
        container.querySelectorAll('[data-key]').forEach(el => {
            const key = el.dataset.key;
            if (settings[key] === undefined && settings[key] === null) return;
            const val = settings[key];
            if (el.type === 'checkbox') el.checked = (val == 1 || val === true);
            else if (el.type === 'radio')  el.checked = (el.value === val);
            else el.value = val ?? el.value;
        });
    }

    // ── Wire all inputs to auto-save on change ─────────────
    function wireInputs(container) {
        container.querySelectorAll('[data-key]').forEach(el => {
            el.addEventListener('change', () => {
                const key = el.dataset.key;
                let value;
                if (el.type === 'checkbox') value = el.checked ? 1 : 0;
                else if (el.type === 'radio') value = el.value;
                else value = el.value;
                saveSetting(key, value);
                applyLiveSideEffect(key, value);
            });
        });
    }

    // ── Live side-effects (features that DO something now) ─
    function applyLiveSideEffect(key, value) {
        if (key === 'theme')     applyTheme(value);
        if (key === 'text_size') applyTextSize(Number(value));
    }

    function applyTheme(theme) {
        const root = document.documentElement;
        if (theme === 'dark') {
            root.style.setProperty('--bg', '#0f172a');
            root.style.setProperty('--text', '#f1f5f9');
            document.body.style.background = '#0f172a';
            document.body.style.color = '#f1f5f9';
        } else if (theme === 'light') {
            root.style.setProperty('--bg', '#ffffff');
            root.style.setProperty('--text', '#1e293b');
            document.body.style.background = '#ffffff';
            document.body.style.color = '#1e293b';
        } else { // auto
            document.body.style.background = '';
            document.body.style.color = '';
        }
    }

    function applyTextSize(size) {
        const sizes = { 1: '13px', 2: '15px', 3: '17px' };
        document.body.style.fontSize = sizes[size] || '15px';
    }

    // ── Modal HTML templates (all inputs have data-key) ───
    function getModalConfig(key) {
        const configs = {
            display: {
                title: '🗺️ App & display',
                html: `<div>
                    <p style="color:#9ca3af;font-size:11px;text-transform:uppercase;font-weight:700;margin-bottom:10px;">Theme</p>
                    <div style="display:flex;gap:8px;margin-bottom:20px;">
                        <label style="flex:1;padding:10px;background:rgba(255,255,255,0.05);border:2px solid transparent;border-radius:10px;color:#e5e7eb;cursor:pointer;font-size:13px;text-align:center;" id="theme-light">
                            <input type="radio" name="theme_opt" value="light" data-key="theme" style="display:none;"> ☀️ Light
                        </label>
                        <label style="flex:1;padding:10px;background:rgba(255,255,255,0.05);border:2px solid transparent;border-radius:10px;color:#e5e7eb;cursor:pointer;font-size:13px;text-align:center;" id="theme-dark">
                            <input type="radio" name="theme_opt" value="dark" data-key="theme" style="display:none;"> 🌙 Dark
                        </label>
                        <label style="flex:1;padding:10px;background:rgba(255,255,255,0.05);border:2px solid transparent;border-radius:10px;color:#e5e7eb;cursor:pointer;font-size:13px;text-align:center;" id="theme-auto">
                            <input type="radio" name="theme_opt" value="auto" data-key="theme" style="display:none;"> 🔄 Auto
                        </label>
                    </div>
                    <p style="color:#9ca3af;font-size:11px;text-transform:uppercase;font-weight:700;margin-bottom:10px;">Map Controls</p>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;">
                        <span style="color:#e5e7eb;">Show compass</span>
                        <input type="checkbox" data-key="show_compass" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px solid rgba(255,255,255,0.06);">
                        <span style="color:#e5e7eb;">Show scale bar</span>
                        <input type="checkbox" data-key="show_scale_bar" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px solid rgba(255,255,255,0.06);">
                        <span style="color:#e5e7eb;">Show speed limit</span>
                        <input type="checkbox" data-key="show_speed_limit" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                    <p style="color:#9ca3af;font-size:11px;text-transform:uppercase;font-weight:700;margin:16px 0 10px;">Text Size</p>
                    <input type="range" min="1" max="3" data-key="text_size" style="width:100%;accent-color:#6366f1;">
                    <div style="display:flex;justify-content:space-between;color:#6b7280;font-size:12px;margin-top:4px;"><span>Small</span><span>Medium</span><span>Large</span></div>
                </div>`
            },
            navigation: {
                title: '🧭 Navigation',
                html: `<div>
                    <p style="color:#9ca3af;font-size:11px;text-transform:uppercase;font-weight:700;margin-bottom:10px;">Default Transport Mode</p>
                    <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:20px;">
                        <label style="display:flex;align-items:center;gap:10px;padding:12px;background:rgba(255,255,255,0.05);border-radius:10px;cursor:pointer;color:#e5e7eb;">
                            <input type="radio" name="def_transport" value="car" data-key="default_transport" style="accent-color:#6366f1;"> 🚗 Car / Motorbike
                        </label>
                        <label style="display:flex;align-items:center;gap:10px;padding:12px;background:rgba(255,255,255,0.05);border-radius:10px;cursor:pointer;color:#e5e7eb;">
                            <input type="radio" name="def_transport" value="walk" data-key="default_transport" style="accent-color:#6366f1;"> 🚶 Walking
                        </label>
                        <label style="display:flex;align-items:center;gap:10px;padding:12px;background:rgba(255,255,255,0.05);border-radius:10px;cursor:pointer;color:#e5e7eb;">
                            <input type="radio" name="def_transport" value="bus" data-key="default_transport" style="accent-color:#6366f1;"> 🚌 Public transport
                        </label>
                    </div>
                    <p style="color:#9ca3af;font-size:11px;text-transform:uppercase;font-weight:700;margin-bottom:10px;">Route Preferences</p>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;color:#e5e7eb;">
                        <span>Avoid toll roads</span>
                        <input type="checkbox" data-key="avoid_tolls" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px solid rgba(255,255,255,0.06);color:#e5e7eb;">
                        <span>Avoid highways</span>
                        <input type="checkbox" data-key="avoid_highways" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px solid rgba(255,255,255,0.06);color:#e5e7eb;">
                        <span>Avoid ferries</span>
                        <input type="checkbox" data-key="avoid_ferries" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                </div>`
            },
            vehicles: {
                title: '🚘 Your vehicles',
                html: `<div>
                    <div style="background:rgba(255,255,255,0.05);border-radius:12px;padding:16px;margin-bottom:16px;border:1px solid rgba(99,102,241,0.3);">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
                            <span style="font-size:28px;">🚗</span>
                            <div><div style="color:#fff;font-weight:600;">Primary Vehicle</div><div style="color:#6b7280;font-size:12px;">Select your fuel type</div></div>
                        </div>
                        <select data-key="engine_type" style="width:100%;padding:10px;background:#1f2937;border:1px solid rgba(255,255,255,0.1);border-radius:8px;color:#e5e7eb;font-size:13px;">
                            <option value="petrol">⛽ Petrol / Gasoline</option>
                            <option value="diesel">🛢️ Diesel</option>
                            <option value="electric">⚡ Electric</option>
                            <option value="hybrid">🔋 Hybrid</option>
                            <option value="cng">💨 CNG</option>
                        </select>
                    </div>
                    <div style="background:rgba(99,102,241,0.08);border-radius:10px;padding:12px;color:#a5b4fc;font-size:12px;">
                        💡 Engine type is used for route fuel cost estimates
                    </div>
                </div>`
            },
            privacy: {
                title: '📍 Location & privacy',
                html: `<div>
                    <p style="color:#9ca3af;font-size:11px;text-transform:uppercase;font-weight:700;margin-bottom:10px;">Location Sharing</p>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;color:#e5e7eb;">
                        <div><div>Share real-time location</div><div style="color:#6b7280;font-size:12px;">Allow others to see your live position</div></div>
                        <input type="checkbox" data-key="share_location" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px solid rgba(255,255,255,0.06);color:#e5e7eb;">
                        <div><div>Trip history</div><div style="color:#6b7280;font-size:12px;">Store completed trip data</div></div>
                        <input type="checkbox" data-key="store_trip_history" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px solid rgba(255,255,255,0.06);color:#e5e7eb;">
                        <div><div>Anonymized data</div><div style="color:#6b7280;font-size:12px;">Share anonymous data to improve routing</div></div>
                        <input type="checkbox" data-key="share_anonymous_data" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                    <div style="margin-top:16px;padding:12px;background:rgba(239,68,68,0.1);border-radius:10px;border:1px solid rgba(239,68,68,0.2);">
                        <button onclick="deleteLocationHistory()" style="color:#ef4444;font-size:13px;font-weight:600;background:none;border:none;cursor:pointer;">🗑️ Delete all location history</button>
                    </div>
                </div>`
            },
            offline: {
                title: '☁️ Offline maps',
                html: `<div>
                    <div style="background:rgba(255,255,255,0.05);border-radius:12px;padding:16px;margin-bottom:16px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                            <span style="color:#e5e7eb;font-weight:600;">Storage used</span>
                            <span style="color:#6b7280;font-size:12px;">0 MB / 2 GB</span>
                        </div>
                        <div style="background:rgba(255,255,255,0.1);border-radius:4px;height:6px;">
                            <div style="background:linear-gradient(90deg,#6366f1,#8b5cf6);width:0%;height:100%;border-radius:4px;"></div>
                        </div>
                    </div>
                    <div style="text-align:center;padding:24px;color:#4b5563;">
                        <div style="font-size:40px;margin-bottom:8px;">🗺️</div>
                        <div style="color:#e5e7eb;">No offline maps downloaded</div>
                        <div style="font-size:12px;margin-top:4px;">Download maps to navigate without internet</div>
                    </div>
                    <button style="width:100%;padding:10px;background:rgba(99,102,241,0.2);border:1px solid rgba(99,102,241,0.4);border-radius:10px;color:#a5b4fc;cursor:pointer;font-size:13px;font-weight:600;">+ Download a map area</button>
                </div>`
            },
            notifications: {
                title: '🔔 Notifications',
                html: `<div>
                    <p style="color:#9ca3af;font-size:11px;text-transform:uppercase;font-weight:700;margin-bottom:10px;">Trip Alerts</p>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;color:#e5e7eb;">
                        <div><div>Trip started</div><div style="color:#6b7280;font-size:12px;">When your driver begins the trip</div></div>
                        <input type="checkbox" data-key="notify_trip_started" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px solid rgba(255,255,255,0.06);color:#e5e7eb;">
                        <div><div>Driver nearby</div><div style="color:#6b7280;font-size:12px;">5 minutes away alert</div></div>
                        <input type="checkbox" data-key="notify_driver_nearby" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px solid rgba(255,255,255,0.06);color:#e5e7eb;">
                        <div><div>Trip completed</div><div style="color:#6b7280;font-size:12px;">Arrival confirmation</div></div>
                        <input type="checkbox" data-key="notify_trip_completed" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px solid rgba(255,255,255,0.06);color:#e5e7eb;">
                        <div><div>Route traffic alerts</div><div style="color:#6b7280;font-size:12px;">Heavy traffic on your route</div></div>
                        <input type="checkbox" data-key="notify_traffic_alerts" style="width:18px;height:18px;accent-color:#6366f1;">
                    </label>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px solid rgba(255,255,255,0.06);color:#e5e7eb;">
                        <div><div style="color:#ef4444;font-weight:600;">🚨 SOS alerts</div><div style="color:#6b7280;font-size:12px;">Emergency notifications</div></div>
                        <input type="checkbox" data-key="notify_sos" style="width:18px;height:18px;accent-color:#ef4444;">
                    </label>
                </div>`
            },
            about: {
                title: '🛡️ About & terms',
                html: `<div>
                    <div style="text-align:center;padding:16px 0 24px;">
                        <div style="font-size:48px;margin-bottom:8px;">🗺️</div>
                        <div style="color:#fff;font-size:20px;font-weight:800;">Route Eye</div>
                        <div style="background:rgba(99,102,241,0.2);display:inline-block;padding:4px 12px;border-radius:20px;color:#a5b4fc;font-size:12px;margin-top:6px;">Version 1.0.0</div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:2px;">
                        <a href="#" style="display:flex;align-items:center;gap:10px;padding:12px;color:#a5b4fc;text-decoration:none;border-radius:8px;font-size:14px;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='transparent'">📄 <span>Terms of Service</span></a>
                        <a href="#" style="display:flex;align-items:center;gap:10px;padding:12px;color:#a5b4fc;text-decoration:none;border-radius:8px;font-size:14px;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='transparent'">🔒 <span>Privacy Policy</span></a>
                        <a href="#" style="display:flex;align-items:center;gap:10px;padding:12px;color:#a5b4fc;text-decoration:none;border-radius:8px;font-size:14px;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='transparent'">📝 <span>Open source licenses</span></a>
                        <a href="#" style="display:flex;align-items:center;gap:10px;padding:12px;color:#a5b4fc;text-decoration:none;border-radius:8px;font-size:14px;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='transparent'">🐛 <span>Report a bug</span></a>
                    </div>
                    <div style="margin-top:16px;padding:12px;background:rgba(255,255,255,0.03);border-radius:10px;text-align:center;color:#4b5563;font-size:12px;">
                        Built with ❤️ using Laravel & Leaflet.js
                    </div>
                </div>`
            }
        };
        return configs[key] || null;
    }

    // ── openSettingsModal — public function ───────────────
    window.openSettingsModal = async function (key) {
        document.getElementById('userDropdown').style.display = 'none';
        const m = document.getElementById('settingsModal');
        const config = getModalConfig(key);
        if (!config || !m) return;

        document.getElementById('modalTitle').textContent = config.title;
        document.getElementById('modalContent').innerHTML =
            '<div style="text-align:center;padding:30px;color:#6b7280;">⏳ Loading...</div>';
        m.style.display = 'flex';

        const settings = await loadSettings();
        document.getElementById('modalContent').innerHTML = config.html;
        const content = document.getElementById('modalContent');
        applySettings(settings, content);
        wireInputs(content);
    };

    window.closeSettingsModal = function () {
        const m = document.getElementById('settingsModal');
        if (m) m.style.display = 'none';
    };

    window.deleteLocationHistory = async function () {
        if (!confirm('Delete all location history? This cannot be undone.')) return;
        await fetch('/settings/delete-location', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
        });
        alert('✅ Location history deleted successfully.');
    };

    // ── Apply saved theme/textsize on page load ───────────
    loadSettings().then(s => {
        if (s.theme)     applyTheme(s.theme);
        if (s.text_size) applyTextSize(Number(s.text_size));
    });

});
</script>




