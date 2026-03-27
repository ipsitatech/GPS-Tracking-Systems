<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap">

        <!-- Scripts -->
        @vite(['resources/js/app.js'])
        <style>
            body { font-family: 'Outfit', sans-serif; }
            .bg-mesh { 
                background-color: #0f172a;
                background-image: 
                    radial-gradient(at 0% 0%, rgba(139, 92, 246, 0.1) 0, transparent 50%), 
                    radial-gradient(at 100% 100%, rgba(6, 182, 212, 0.1) 0, transparent 50%);
            }
            .glass { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.1); }
        </style>
    </head>
    <body class="bg-mesh text-slate-200 antialiased overflow-x-hidden">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-4 sm:pt-0">
            <div>
                <a href="{{ route('home') }}" class="flex items-center space-x-2 group transition-transform hover:scale-105">
                    <div class="w-8 h-8 bg-gradient-to-tr from-violet-600 via-indigo-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <span class="text-xl font-black tracking-tighter text-white">Route<span class="text-cyan-400 font-medium">Eye</span></span>
                </a>
            </div>

            <div class="w-full sm:max-w-xs mt-6 px-6 py-8 glass shadow-2xl rounded-3xl border border-white/5 relative overflow-hidden">
                <div class="absolute -top-16 -right-16 w-32 h-32 bg-violet-600/10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-16 -left-16 w-32 h-32 bg-cyan-400/10 rounded-full blur-3xl"></div>
                
                <div class="relative z-10">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
