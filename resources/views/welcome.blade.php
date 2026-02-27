<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Arcayna Project') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
    </head>
    <body class="antialiased bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
        
        @if (session('notification'))
            <div id="alert-box" class="fixed top-5 right-5 z-50 flex items-center p-4 mb-4 text-white rounded-lg shadow-2xl transition-opacity duration-500 {{ session('notification.type') == 'success' ? 'bg-emerald-600' : 'bg-red-600' }}" role="alert">
                <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                </svg>
                <div class="ms-3 text-sm font-medium">
                    {{ session('notification.message') }}
                </div>
                <button type="button" onclick="document.getElementById('alert-box').style.display='none'" class="ms-auto -mx-1.5 -my-1.5 rounded-lg p-1.5 inline-flex items-center justify-center h-8 w-8 hover:bg-white/20">
                    <span class="sr-only">Close</span>
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
        @endif

        <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-indigo-500 selection:text-white">
            
            <nav class="absolute top-0 w-full p-6 flex justify-between items-center px-12">
                <div class="font-bold text-xl tracking-tighter text-indigo-600">ARCAYNA</div>
                <div class="flex items-center gap-6">
                    <a href="{{ url('/second') }}" class="text-sm font-medium hover:text-indigo-600 transition-colors">Second Page</a>
                    
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-semibold hover:text-indigo-600 transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="font-semibold hover:text-indigo-600 transition-colors">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-all shadow-md">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </nav>

            <main class="max-w-4xl px-6 text-center">
                <div class="mb-8 flex justify-center">
                    <div class="rounded-full bg-indigo-100 px-3 py-1 text-sm font-semibold leading-6 text-indigo-600 ring-1 ring-inset ring-indigo-600/10 dark:bg-indigo-900/30 dark:text-indigo-400">
                        @auth
                            Welcome back, {{ Auth::user()->name }}!
                        @else
                            Project Backend Ready
                        @endauth
                    </div>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-6 bg-clip-text text-transparent bg-gradient-to-r from-indigo-500 to-purple-600 leading-tight">
                    Arcayna Project
                </h1>

                <p class="text-lg md:text-xl text-slate-600 dark:text-slate-400 mb-10 leading-relaxed max-w-2xl mx-auto">
                    Your database is connected and your routes are active. Visit the <strong>/second</strong> page or test your <strong>Controller</strong> logic below.
                </p>

                <div class="flex flex-wrap justify-center gap-4 mb-16">
                    <a href="{{ url('/second') }}" class="px-8 py-4 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl font-bold shadow-sm hover:shadow-md transition-all">
                        View Second Page
                    </a>
                    <a href="{{ url('/test-notify') }}" class="px-8 py-4 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-500/30 hover:bg-indigo-700 transition-all">
                        Test Notification Logic
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                    <div class="p-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
                        <div class="w-10 h-10 bg-indigo-500 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Dynamic Routes</h3>
                        <p class="text-sm text-slate-500">The <strong>web.php</strong> file is now correctly routing to multiple views.</p>
                    </div>

                    <div class="p-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
                        <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Controller Power</h3>
                        <p class="text-sm text-slate-500">Using the <strong>notify()</strong> helper from your base Controller.</p>
                    </div>

                    <div class="p-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
                        <div class="w-10 h-10 bg-emerald-500 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h3 class="font-bold text-lg mb-2">User Model</h3>
                        <p class="text-sm text-slate-500">Authenticated users can now see their names dynamically.</p>
                    </div>
                </div>

                <footer class="mt-16 text-sm text-slate-500">
                    &copy; {{ date('Y') }} Wesley Clark Arcayna. All rights reserved.
                </footer>
            </main>
        </div>
        
        <script>
            // Automatically hide the notification after 4 seconds
            setTimeout(() => {
                const alert = document.getElementById('alert-box');
                if(alert) alert.style.display = 'none';
            }, 4000);
        </script>
    </body>
</html>