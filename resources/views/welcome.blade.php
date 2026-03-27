<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Route Eye | Real-time GPS Tracking</title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap">
        @vite(['resources/js/app.js'])
        <style>
            body { font-family: 'Outfit', sans-serif; }
            .glass { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.1); }
            .vibrant-gradient { background: linear-gradient(135deg, #8B5CF6 0%, #3B82F6 25%, #06B6D4 50%, #10B981 75%, #F59E0B 100%); }
            .text-vibrant { background: linear-gradient(to right, #C084FC, #6366F1, #22D3EE); -webkit-background-clip: text; color: transparent; }
            .bg-mesh { 
                background-color: #0f172a;
                background-image: 
                    radial-gradient(at 0% 0%, rgba(139, 92, 246, 0.15) 0, transparent 50%), 
                    radial-gradient(at 50% 0%, rgba(6, 182, 212, 0.15) 0, transparent 50%), 
                    radial-gradient(at 100% 0%, rgba(245, 158, 11, 0.1) 0, transparent 50%);
            }
        </style>
    </head>
    <body class="bg-mesh text-slate-200 antialiased selection:bg-violet-500 selection:text-white">
        <div class="relative min-h-screen">
            <!-- Navigation -->
            <nav class="fixed w-full z-50 px-4 py-2">
                <div class="max-w-5xl mx-auto flex justify-between items-center glass rounded-xl px-5 py-2">
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 bg-gradient-to-tr from-violet-600 via-indigo-500 to-cyan-400 rounded-md flex items-center justify-center shadow-lg shadow-indigo-500/20">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-lg font-black tracking-tighter text-white">Route<span class="text-cyan-400 font-medium">Eye</span></span>
                    </div>

                    <div class="hidden lg:flex items-center space-x-6 text-[10px] font-bold uppercase tracking-wider">
                        <a href="#" class="hover:text-violet-400 transition-colors">Solutions</a>
                        <a href="#" class="hover:text-cyan-400 transition-colors">Global</a>
                        <a href="#" class="hover:text-amber-400 transition-colors">Pricing</a>
                    </div>

                    <div class="flex items-center space-x-3">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-4 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-[10px] font-bold transition-all">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-[10px] font-bold hover:text-cyan-400 mr-1">Sign In</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="vibrant-gradient text-white px-4 py-2 rounded-lg text-[10px] font-black transition-all shadow-lg shadow-indigo-600/20 hover:scale-105 active:scale-95 uppercase tracking-widest">Join</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </nav>

            <!-- Hero Section -->
            <main class="relative pt-24 pb-12 px-4 overflow-hidden">
                <div class="max-w-5xl mx-auto grid lg:grid-cols-2 gap-8 items-center">
                    <div class="relative z-10 space-y-6">
                        <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-lg bg-violet-500/10 border border-violet-500/20 text-violet-400 text-[9px] font-black tracking-widest uppercase">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-violet-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-violet-500"></span>
                            </span>
                            <span>Live Precision</span>
                        </div>
                        
                        <h1 class="text-3xl md:text-4xl font-black text-white leading-[0.95] tracking-tight">
                            The Future is <br>
                            <span class="text-vibrant">Trackable.</span>
                        </h1>
                        
                        <p class="text-xs text-slate-400 max-w-md leading-relaxed font-medium">
                            Experience the most vibrant, user-friendly GPS tracking platform. Monitor movement with <span class="text-white">vivid accuracy</span>.
                        </p>
                        
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('register') }}" class="group bg-white text-slate-950 px-6 py-3 rounded-xl font-black text-sm flex items-center justify-center hover:bg-cyan-400 transition-all shadow-xl shadow-cyan-400/10 active:scale-95">
                                Start Mission
                                <svg class="ml-2 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        </div>
                        
                        <!-- Trust badges -->
                        <div class="pt-4 flex items-center space-x-4 border-t border-slate-800">
                           <div class="flex -space-x-2">
                               <img class="w-8 h-8 rounded-full border-2 border-slate-950 bg-violet-600" src="https://ui-avatars.com/api/?name=F&background=8B5CF6&color=fff" alt="">
                               <img class="w-8 h-8 rounded-full border-2 border-slate-950 bg-cyan-500" src="https://ui-avatars.com/api/?name=L&background=06B6D4&color=fff" alt="">
                               <img class="w-8 h-8 rounded-full border-2 border-slate-950 bg-amber-500" src="https://ui-avatars.com/api/?name=G&background=F59E0B&color=fff" alt="">
                           </div>
                           <p class="text-[9px] font-bold text-slate-500">Vibrant Tracking for <span class="text-white">Teams</span></p>
                        </div>
                    </div>

                    <div class="relative lg:-mr-4">
                        <div class="glass p-3 rounded-[2rem] shadow-2xl transform hover:rotate-1 transition-transform duration-700">
                            <div class="bg-slate-900 rounded-[1.5rem] h-[300px] w-full overflow-hidden relative border border-white/5">
                                <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=2069&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-60 mix-blend-overlay" alt="Fleet tracking center">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
                                
                                <div class="absolute top-6 left-6 glass p-3 rounded-xl animate-bounce-slow">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-6 h-6 rounded-md bg-violet-500 flex items-center justify-center">
                                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-[8px] font-black text-violet-400 uppercase leading-none">Signal</p>
                                            <p class="text-[10px] font-bold text-white">98% Stable</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="absolute bottom-6 right-6 glass p-4 rounded-2xl w-44 translate-x-4 hover:translate-x-0 transition-transform">
                                    <div class="space-y-2">
                                        <div class="h-1 w-full bg-slate-800 rounded-full overflow-hidden">
                                            <div class="h-full bg-cyan-400 w-3/4 animate-pulse"></div>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-[8px] font-bold text-slate-400">Total Reach</span>
                                            <span class="text-[10px] font-black text-cyan-400">24,500 km</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Center Point -->
                                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                                    <div class="relative grid place-items-center">
                                        <div class="absolute w-24 h-24 bg-violet-600/30 rounded-full animate-ping"></div>
                                        <div class="absolute w-14 h-14 bg-cyan-400/40 rounded-full animate-ping duration-1000"></div>
                                        <div class="relative w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-lg">
                                            <div class="w-6 h-6 bg-gradient-to-tr from-violet-600 to-cyan-400 rounded-full shadow-inner flex items-center justify-center">
                                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Colorful Features Section -->
            <section class="max-w-5xl mx-auto px-4 py-12 relative">
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="group relative p-6 rounded-[2rem] bg-slate-900 border border-slate-800 hover:border-violet-500/50 transition-all duration-500">
                        <div class="w-10 h-10 bg-violet-500/10 rounded-xl flex items-center justify-center text-violet-400 mb-4 group-hover:scale-110 group-hover:bg-violet-500 group-hover:text-white transition-all shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A2 2 0 013 15.382V7.416a2 2 0 011.082-1.789L9 3m0 17l9.918-4.959a2 2 0 011.082 1.79V15.38a2 2 0 01-1.082 1.789L9 20m0-17l9.918 4.959a2 2 0 011.082 1.79V7.416a2 2 0 01-1.082-1.789L9 3m0 0v17"/></svg>
                        </div>
                        <h3 class="text-base font-black text-white mb-2">Vivid Mapping</h3>
                        <p class="text-[10px] text-slate-400 font-medium leading-relaxed">High-definition maps with colorful routes.</p>
                    </div>

                    <div class="group relative p-6 rounded-[2rem] bg-slate-900 border border-slate-800 hover:border-cyan-500/50 transition-all duration-500">
                        <div class="w-10 h-10 bg-cyan-500/10 rounded-xl flex items-center justify-center text-cyan-400 mb-4 group-hover:scale-110 group-hover:bg-cyan-500 group-hover:text-white transition-all shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h3 class="text-base font-black text-white mb-2">Pulse Analytics</h3>
                        <p class="text-[10px] text-slate-400 font-medium leading-relaxed">Real-time data pulsing through your dashboard.</p>
                    </div>

                    <div class="group relative p-6 rounded-[2rem] bg-slate-900 border border-slate-800 hover:border-amber-500/50 transition-all duration-500">
                        <div class="w-10 h-10 bg-amber-500/10 rounded-xl flex items-center justify-center text-amber-400 mb-4 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-white transition-all shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <h3 class="text-base font-black text-white mb-2">Secure Vault</h3>
                        <p class="text-[10px] text-slate-400 font-medium leading-relaxed">Protected in our high-security colorful cloud.</p>
                    </div>
                </div>
            </section>
        </div>
    </body>
</html>
