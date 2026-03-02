<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Cabinet Dentaire</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-blue-900 text-white flex flex-col fixed h-full z-10 shadow-xl">

        <!-- Logo -->
        <div class="p-5 border-b border-blue-700">
            <div class="flex items-center space-x-3">
                <span class="text-4xl">🦷</span>
                <div>
                    <h1 class="font-bold text-lg leading-tight">Cabinet Dentaire</h1>
                    <p class="text-blue-300 text-xs">Gestion Professionnelle</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">

            <a href="{{ route('dashboard') }}"
               class="flex items-center space-x-3 px-3 py-2 rounded-lg text-sm transition-colors
               {{ request()->routeIs('dashboard') ? 'bg-blue-700 text-white font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>📊</span><span>Tableau de bord</span>
            </a>

            <a href="{{ route('patients.index') }}"
               class="flex items-center space-x-3 px-3 py-2 rounded-lg text-sm transition-colors
               {{ request()->routeIs('patients.*') ? 'bg-blue-700 text-white font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>👥</span><span>Patients</span>
            </a>

            <div class="pt-2">
                <p class="text-blue-400 text-xs uppercase font-semibold px-3 mb-1">Rendez-vous</p>
                <a href="{{ route('rendezvous.index') }}"
                   class="flex items-center space-x-3 px-3 py-2 rounded-lg text-sm transition-colors
                   {{ request()->routeIs('rendezvous.index') ? 'bg-blue-700 text-white font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
                    <span>📋</span><span>Liste des RDV</span>
                </a>
                <a href="{{ route('rendezvous.create') }}"
                   class="flex items-center space-x-3 px-3 py-2 rounded-lg text-sm transition-colors
                   {{ request()->routeIs('rendezvous.create') ? 'bg-blue-700 text-white font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
                    <span>➕</span><span>Nouveau RDV</span>
                </a>
            </div>

            <a href="{{ route('factures.index') }}"
               class="flex items-center space-x-3 px-3 py-2 rounded-lg text-sm transition-colors
               {{ request()->routeIs('factures.*') ? 'bg-blue-700 text-white font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>💰</span><span>Facturation</span>
            </a>

            <a href="{{ route('dentistes.index') }}"
               class="flex items-center space-x-3 px-3 py-2 rounded-lg text-sm transition-colors
               {{ request()->routeIs('dentistes.*') ? 'bg-blue-700 text-white font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>👨‍⚕️</span><span>Dentistes</span>
            </a>

            <a href="{{ route('services.index') }}"
               class="flex items-center space-x-3 px-3 py-2 rounded-lg text-sm transition-colors
               {{ request()->routeIs('services.*') ? 'bg-blue-700 text-white font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>🔧</span><span>Services</span>
            </a>

            @role('admin')
            <div class="pt-2 border-t border-blue-700 mt-2">
                <p class="text-blue-400 text-xs uppercase font-semibold px-3 mb-1">Administration</p>
                <a href="{{ route('admin.utilisateurs') }}"
                   class="flex items-center space-x-3 px-3 py-2 rounded-lg text-sm transition-colors
                   {{ request()->routeIs('admin.*') ? 'bg-blue-700 text-white font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
                    <span>🔑</span><span>Utilisateurs</span>
                </a>
            </div>
            @endrole

        </nav>

        <!-- User info -->
        <div class="p-4 border-t border-blue-700">
            <div class="flex items-center space-x-3">
                <img src="{{ auth()->user()->profile_photo_url }}"
                     class="w-9 h-9 rounded-full border-2 border-blue-500">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                    <p class="text-blue-300 text-xs capitalize">
                        {{ auth()->user()->getRoleNames()->first() ?? 'Utilisateur' }}
                    </p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-blue-300 hover:text-white text-xs transition-colors">
                        ⏻
                    </button>
                </form>
            </div>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 ml-64 flex flex-col min-h-screen">

        <!-- Top bar -->
        <header class="bg-white shadow-sm sticky top-0 z-10 px-8 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm flex items-center space-x-2">
                    <span>✅</span><span>{{ session('success') }}</span>
                </div>
                @endif
                @if(session('error'))
                <div class="bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm flex items-center space-x-2">
                    <span>❌</span><span>{{ session('error') }}</span>
                </div>
                @endif
            </div>
            <div class="flex items-center space-x-4 text-sm text-gray-500">
                <span>📅 {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</span>
                <a href="{{ route('profile.show') }}" class="text-blue-600 hover:underline">Mon profil</a>
            </div>
        </header>

        <!-- Page content -->
        <div class="flex-1 p-8">
            {{ $slot }}
        </div>

    </main>
</div>

@livewireScripts
</body>
</html>