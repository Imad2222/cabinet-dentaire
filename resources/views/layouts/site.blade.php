<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cabinet Dentaire — Soins de qualité</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        .hero-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 50%, #0ea5e9 100%);
        }
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .tooth-float {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .nav-scrolled {
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.95);
        }
    </style>
</head>
<body class="bg-white font-sans antialiased">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <a href="{{ route('accueil') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-md">
                        <span class="text-white text-xl">🦷</span>
                    </div>
                    <div>
                        <p class="font-bold text-blue-900 text-lg leading-tight">Cabinet Dentaire</p>
                        <p class="text-blue-400 text-xs font-medium">Soins professionnels</p>
                    </div>
                </a>

                <!-- Menu desktop -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('accueil') }}"
                       class="px-4 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50
                              rounded-lg text-sm font-medium transition-all">
                        🏠 Accueil
                    </a>
                    <a href="#services"
                       class="px-4 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50
                              rounded-lg text-sm font-medium transition-all">
                        🔧 Services
                    </a>
                    <a href="#equipe"
                       class="px-4 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50
                              rounded-lg text-sm font-medium transition-all">
                        👨‍⚕️ Notre équipe
                    </a>
                    <a href="#contact"
                       class="px-4 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50
                              rounded-lg text-sm font-medium transition-all">
                        📞 Contact
                    </a>
                </div>

                <!-- Boutons droite -->
                <div class="flex items-center space-x-3">
                    <a href="tel:+2126XXXXXXXX"
                       class="hidden md:flex items-center space-x-2 text-blue-600
                              border border-blue-200 px-4 py-2 rounded-lg text-sm
                              font-medium hover:bg-blue-50 transition-all">
                        <span>📞</span>
                        <span>+212 6XX XXX XXX</span>
                    </a>
                    <a href="{{ route('demande.rdv') }}"
                       class="bg-blue-600 text-white px-5 py-2.5 rounded-xl
                              hover:bg-blue-700 text-sm font-bold shadow-md
                              hover:shadow-lg transition-all">
                        📅 Prendre RDV
                    </a>
                    <a href="{{ route('login') }}"
                       class="text-gray-400 hover:text-gray-600 text-xs border border-gray-200
                              px-3 py-2 rounded-lg hover:bg-gray-50 transition-all">
                        🔐 Staff
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- CONTENU PAGE -->
    {{ $slot }}

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <!-- Logo + desc -->
                <div class="md:col-span-1">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center">
                            <span class="text-white text-xl">🦷</span>
                        </div>
                        <div>
                            <p class="font-bold text-lg">Cabinet Dentaire</p>
                            <p class="text-gray-400 text-xs">Soins professionnels</p>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Des soins dentaires de qualité, avec une équipe de professionnels
                        dévoués à votre santé bucco-dentaire.
                    </p>
                </div>

                <!-- Services -->
                <div>
                    <h4 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">
                        Nos Services
                    </h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li class="hover:text-white transition-colors cursor-pointer">🦷 Détartrage</li>
                        <li class="hover:text-white transition-colors cursor-pointer">🔧 Extraction</li>
                        <li class="hover:text-white transition-colors cursor-pointer">💎 Blanchiment</li>
                        <li class="hover:text-white transition-colors cursor-pointer">📐 Orthodontie</li>
                        <li class="hover:text-white transition-colors cursor-pointer">🔩 Implants</li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">
                        Contact
                    </h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-center space-x-2">
                            <span class="text-blue-400">📞</span>
                            <span>+212 6XX XXX XXX</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-blue-400">✉️</span>
                            <span>contact@cabinet-dentaire.ma</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-blue-400">📍</span>
                            <span>123 Rue Mohammed V, Casablanca</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-blue-400">🕐</span>
                            <span>Lun-Ven : 8h00 — 18h00</span>
                        </li>
                    </ul>
                </div>

                <!-- Horaires -->
                <div>
                    <h4 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">
                        Horaires
                    </h4>
                    <div class="space-y-2 text-sm">
                        @foreach(['Lundi' => '08:00 - 18:00', 'Mardi' => '08:00 - 18:00',
                                   'Mercredi' => '08:00 - 18:00', 'Jeudi' => '08:00 - 18:00',
                                   'Vendredi' => '08:00 - 18:00', 'Samedi' => '08:00 - 13:00',
                                   'Dimanche' => 'Fermé'] as $jour => $heure)
                        <div class="flex justify-between">
                            <span class="text-gray-400">{{ $jour }}</span>
                            <span class="{{ $heure === 'Fermé' ? 'text-red-400' : 'text-green-400' }} font-medium">
                                {{ $heure }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row
                        items-center justify-between">
                <p class="text-gray-500 text-sm">
                    © {{ date('Y') }} Cabinet Dentaire. Tous droits réservés.
                </p>
                <a href="{{ route('demande.rdv') }}"
                   class="mt-4 md:mt-0 bg-blue-600 text-white px-6 py-2.5 rounded-xl
                          text-sm font-bold hover:bg-blue-700 transition-all">
                    📅 Prendre rendez-vous →
                </a>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>