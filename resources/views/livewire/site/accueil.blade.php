<div>
    <!-- ===== HERO ===== -->
    <section style="background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 60%, #0284c7 100%);"
             class="text-white py-20 md:py-28 relative overflow-hidden">

        <!-- Cercles décoratifs -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-white opacity-5 rounded-full
                    transform translate-x-32 -translate-y-32"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-400 opacity-10 rounded-full
                    transform -translate-x-16 translate-y-16"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">

                <!-- Texte gauche -->
                <div>
                    <div class="inline-flex items-center space-x-2 bg-blue-700 bg-opacity-50
                                text-blue-200 text-xs px-4 py-2 rounded-full font-medium mb-6
                                border border-blue-500">
                        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                        <span>Cabinet ouvert — Prenez RDV aujourd'hui</span>
                    </div>

                    <h1 class="text-4xl md:text-6xl font-black leading-tight mb-6">
                        Votre sourire,
                        <span class="text-transparent"
                              style="-webkit-text-stroke: 2px #93c5fd;">
                            notre passion
                        </span>
                        🦷
                    </h1>

                    <p class="text-blue-100 text-lg mb-8 leading-relaxed">
                        Une équipe de <strong class="text-white">{{ $dentistes->count() }} dentistes spécialisés</strong>
                        à votre service. Soins modernes, environnement confortable,
                        tarifs transparents.
                    </p>

                    <!-- Boutons CTA -->
                    <div class="flex flex-wrap gap-4 mb-10">
                        <a href="{{ route('demande.rdv') }}"
                           class="flex items-center space-x-2 bg-white text-blue-700
                                  px-8 py-4 rounded-2xl font-black text-sm
                                  hover:bg-blue-50 transition-all shadow-xl
                                  hover:shadow-2xl hover:-translate-y-1 transform">
                            <span>📅</span>
                            <span>Prendre rendez-vous</span>
                        </a>
                        <a href="tel:+2126XXXXXXXX"
                           class="flex items-center space-x-2 border-2 border-white
                                  border-opacity-40 text-white px-8 py-4 rounded-2xl
                                  font-bold text-sm hover:bg-white hover:bg-opacity-10
                                  transition-all backdrop-blur-sm">
                            <span>📞</span>
                            <span>Nous appeler</span>
                        </a>
                    </div>

                    <!-- Stats inline -->
                    <div class="flex flex-wrap gap-6">
                        <div class="text-center">
                            <p class="text-3xl font-black text-white">{{ $dentistes->count() }}+</p>
                            <p class="text-blue-300 text-xs">Dentistes</p>
                        </div>
                        <div class="w-px bg-blue-600"></div>
                        <div class="text-center">
                            <p class="text-3xl font-black text-white">{{ $services->count() }}+</p>
                            <p class="text-blue-300 text-xs">Services</p>
                        </div>
                        <div class="w-px bg-blue-600"></div>
                        <div class="text-center">
                            <p class="text-3xl font-black text-white">10+</p>
                            <p class="text-blue-300 text-xs">Ans d'expérience</p>
                        </div>
                        <div class="w-px bg-blue-600"></div>
                        <div class="text-center">
                            <p class="text-3xl font-black text-white">98%</p>
                            <p class="text-blue-300 text-xs">Satisfaction</p>
                        </div>
                    </div>
                </div>

                <!-- Visuel droit -->
                <div class="hidden md:flex justify-center items-center">
                    <div class="relative">
                        <!-- Carte principale -->
                        <div class="bg-white bg-opacity-10 backdrop-blur-sm border border-white
                                    border-opacity-20 rounded-3xl p-8 text-center shadow-2xl">
                            <div class="text-8xl mb-4 tooth-float">🦷</div>
                            <p class="text-white font-bold text-xl mb-1">Cabinet Dentaire</p>
                            <p class="text-blue-200 text-sm mb-6">Excellence & Confiance</p>

                            <!-- Mini stats dans la carte -->
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-white bg-opacity-10 rounded-xl p-3">
                                    <p class="text-2xl font-black">✅</p>
                                    <p class="text-white text-xs font-bold">Certifié</p>
                                </div>
                                <div class="bg-white bg-opacity-10 rounded-xl p-3">
                                    <p class="text-2xl font-black">🏆</p>
                                    <p class="text-white text-xs font-bold">Primé</p>
                                </div>
                                <div class="bg-white bg-opacity-10 rounded-xl p-3">
                                    <p class="text-2xl font-black">🛡️</p>
                                    <p class="text-white text-xs font-bold">Mutuelle</p>
                                </div>
                                <div class="bg-white bg-opacity-10 rounded-xl p-3">
                                    <p class="text-2xl font-black">⚡</p>
                                    <p class="text-white text-xs font-bold">RDV Rapide</p>
                                </div>
                            </div>
                        </div>

                        <!-- Badge flottant -->
                        <div class="absolute -top-4 -right-4 bg-green-500 text-white
                                    rounded-2xl px-4 py-2 text-xs font-bold shadow-lg">
                            🟢 Ouvert maintenant
                        </div>
                        <div class="absolute -bottom-4 -left-4 bg-yellow-500 text-white
                                    rounded-2xl px-4 py-2 text-xs font-bold shadow-lg">
                            ⭐ Note 4.9/5
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== BANDEAU CONFIANCE ===== -->
    <section class="bg-blue-600 py-5">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-wrap justify-center md:justify-between items-center gap-6
                        text-white text-sm font-medium">
                <div class="flex items-center space-x-2">
                    <span class="text-xl">✅</span>
                    <span>Membres Ordre National des Dentistes</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-xl">🛡️</span>
                    <span>Acceptation CNSS & CNOPS</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-xl">🏥</span>
                    <span>Équipements dernière génération</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-xl">📅</span>
                    <span>RDV confirmé sous 24h</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-xl">😷</span>
                    <span>Stérilisation certifiée</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== POURQUOI NOUS ===== -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <span class="bg-blue-100 text-blue-600 text-xs font-bold px-4 py-2
                             rounded-full uppercase tracking-wider">
                    Pourquoi nous choisir
                </span>
                <h2 class="text-4xl font-black text-gray-900 mt-4 mb-3">
                    Le meilleur soin pour votre famille
                </h2>
                <p class="text-gray-500 max-w-xl mx-auto">
                    Nous combinons expertise médicale, technologies modernes et accueil chaleureux
                    pour vous offrir la meilleure expérience possible.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['icon' => '🏥', 'titre' => 'Équipement moderne', 'desc' => 'Technologies de pointe : radiographie 3D, laser dentaire, matériaux biocompatibles.', 'color' => 'blue'],
                    ['icon' => '👨‍⚕️', 'titre' => 'Équipe spécialisée', 'desc' => $dentistes->count() . ' dentistes avec des spécialités complémentaires pour tous vos besoins.', 'color' => 'green'],
                    ['icon' => '💰', 'titre' => 'Prix transparents', 'desc' => 'Devis gratuit, tarifs affichés, acceptation CNSS et CNOPS pour réduire votre reste à charge.', 'color' => 'yellow'],
                    ['icon' => '❤️', 'titre' => 'Patients au cœur', 'desc' => 'Écoute, douceur et respect de votre anxiété dentaire. Nous sommes là pour vous.', 'color' => 'red'],
                ] as $item)
                <div class="bg-white rounded-2xl p-7 shadow-sm card-hover border border-gray-100">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-3xl mb-5
                                @if($item['color'] === 'blue') bg-blue-100
                                @elseif($item['color'] === 'green') bg-green-100
                                @elseif($item['color'] === 'yellow') bg-yellow-100
                                @else bg-red-100 @endif">
                        {{ $item['icon'] }}
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">{{ $item['titre'] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ===== SERVICES ===== -->
    <section id="services" class="py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <span class="bg-green-100 text-green-600 text-xs font-bold px-4 py-2
                             rounded-full uppercase tracking-wider">
                    Nos prestations
                </span>
                <h2 class="text-4xl font-black text-gray-900 mt-4 mb-3">
                    Tous les soins sous un même toit
                </h2>
                <p class="text-gray-500 max-w-xl mx-auto">
                    De la simple consultation au traitement complexe,
                    notre équipe couvre l'ensemble des soins dentaires.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($services as $service)
                <div class="group bg-white border border-gray-100 rounded-2xl p-6
                            card-hover cursor-pointer relative overflow-hidden">
                    <!-- Barre colorée gauche -->
                    <div class="absolute left-0 top-0 bottom-0 w-1 rounded-l-2xl"
                         style="background-color: {{ $service->couleur }}"></div>

                    <div class="flex items-start space-x-4 pl-3">
                        <!-- Icône colorée -->
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center
                                    flex-shrink-0 group-hover:scale-110 transition-transform"
                             style="background-color: {{ $service->couleur }}20">
                            <div class="w-5 h-5 rounded-full"
                                 style="background-color: {{ $service->couleur }}"></div>
                        </div>

                        <div class="flex-1">
                            <div class="flex items-start justify-between mb-1">
                                <h3 class="font-bold text-gray-900">{{ $service->nom }}</h3>
                                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5
                                             rounded-full ml-2 flex-shrink-0">
                                    {{ $service->categorie }}
                                </span>
                            </div>
                            @if($service->description)
                            <p class="text-gray-400 text-xs mb-3 leading-relaxed">
                                {{ $service->description }}
                            </p>
                            @endif
                            <div class="flex items-center justify-between">
                                <span class="font-black text-blue-600 text-sm">
                                    À partir de {{ number_format($service->prix, 0) }} MAD
                                </span>
                                <span class="text-xs text-gray-400 flex items-center space-x-1">
                                    <span>⏱</span>
                                    <span>{{ $service->duree_estimee }} min</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('demande.rdv') }}"
                   class="inline-flex items-center space-x-2 bg-blue-600 text-white
                          px-10 py-4 rounded-2xl font-bold hover:bg-blue-700
                          transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 transform">
                    <span>📅</span>
                    <span>Prendre rendez-vous maintenant</span>
                    <span>→</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ===== ÉQUIPE ===== -->
    <section id="equipe" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <span class="bg-purple-100 text-purple-600 text-xs font-bold px-4 py-2
                             rounded-full uppercase tracking-wider">
                    Notre équipe
                </span>
                <h2 class="text-4xl font-black text-gray-900 mt-4 mb-3">
                    Des experts à votre service
                </h2>
                <p class="text-gray-500 max-w-xl mx-auto">
                    Chaque dentiste est spécialisé dans son domaine pour vous garantir
                    les meilleurs soins possibles.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($dentistes as $dentiste)
                <div class="bg-white rounded-2xl shadow-sm card-hover overflow-hidden
                            border border-gray-100">
                    <!-- Header carte dentiste -->
                    <div class="h-24 relative"
                         style="background: linear-gradient(135deg, #1d4ed8, #0284c7)">
                        <div class="absolute inset-0 opacity-10"
                             style="background-image: radial-gradient(circle, white 1px, transparent 1px);
                                    background-size: 20px 20px;"></div>
                    </div>

                    <div class="px-6 pb-6 relative">
                        <!-- Avatar -->
                        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700
                                    flex items-center justify-center text-white font-black text-2xl
                                    shadow-lg border-4 border-white -mt-10 mb-4">
                            {{ strtoupper(substr($dentiste->user->name, 0, 2)) }}
                        </div>

                        <h3 class="font-black text-gray-900 text-xl">
                            Dr. {{ $dentiste->user->name }}
                        </h3>
                        <p class="text-blue-600 font-bold text-sm mb-4">
                            {{ $dentiste->specialite }}
                        </p>

                        <!-- Infos -->
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center space-x-2 text-xs text-gray-500">
                                <span>🕐</span>
                                <span>{{ $dentiste->heure_debut }} — {{ $dentiste->heure_fin }}</span>
                            </div>
                            <div class="flex items-center space-x-2 text-xs text-gray-500">
                                <span>⏱</span>
                                <span>Consultation {{ $dentiste->duree_consultation }} min</span>
                            </div>
                        </div>

                        <!-- Jours de travail -->
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($dentiste->jours_travail ?? [] as $jour)
                            <span class="bg-blue-50 text-blue-600 text-xs px-2.5 py-1
                                         rounded-lg font-medium">
                                {{ ucfirst(substr($jour, 0, 3)) }}
                            </span>
                            @endforeach
                        </div>

                        <!-- Bouton RDV -->
                        <a href="{{ route('demande.rdv') }}"
                           class="mt-5 w-full flex items-center justify-center space-x-2
                                  bg-blue-50 text-blue-600 px-4 py-2.5 rounded-xl
                                  text-sm font-bold hover:bg-blue-600 hover:text-white
                                  transition-all group">
                            <span>📅</span>
                            <span>Prendre RDV avec ce dentiste</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ===== TÉMOIGNAGES ===== -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <span class="bg-yellow-100 text-yellow-600 text-xs font-bold px-4 py-2
                             rounded-full uppercase tracking-wider">
                    Avis patients
                </span>
                <h2 class="text-4xl font-black text-gray-900 mt-4">
                    Ce que disent nos patients ⭐
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    ['nom' => 'Mohammed A.', 'note' => 5, 'avis' => 'Excellent cabinet ! Le Dr. Ahmed est très professionnel. Mon extraction s\'est très bien passée, je recommande vivement.', 'service' => 'Extraction'],
                    ['nom' => 'Fatima B.', 'note' => 5, 'avis' => 'J\'avais très peur du dentiste mais l\'équipe est tellement douce et rassurante. Mon blanchiment est magnifique !', 'service' => 'Blanchiment'],
                    ['nom' => 'Youssef K.', 'note' => 5, 'avis' => 'Prise en charge rapide, cabinet propre et moderne. Le prix est juste et ils acceptent ma mutuelle CNSS.', 'service' => 'Détartrage'],
                ] as $temoignage)
                <div class="bg-gray-50 rounded-2xl p-7 card-hover border border-gray-100">
                    <div class="flex items-center space-x-1 mb-4">
                        @for($i = 0; $i < $temoignage['note']; $i++)
                        <span class="text-yellow-400 text-lg">⭐</span>
                        @endfor
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed mb-5 italic">
                        "{{ $temoignage['avis'] }}"
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center
                                        justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr($temoignage['nom'], 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 text-sm">{{ $temoignage['nom'] }}</p>
                                <p class="text-gray-400 text-xs">Patient vérifié</p>
                            </div>
                        </div>
                        <span class="bg-blue-100 text-blue-600 text-xs px-2.5 py-1 rounded-lg font-medium">
                            {{ $temoignage['service'] }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ===== CONTACT ===== -->
    <section id="contact" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <span class="bg-red-100 text-red-600 text-xs font-bold px-4 py-2
                             rounded-full uppercase tracking-wider">
                    Nous trouver
                </span>
                <h2 class="text-4xl font-black text-gray-900 mt-4 mb-3">
                    Contactez-nous
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <a href="tel:+2126XXXXXXXX"
                   class="bg-white rounded-2xl p-8 text-center card-hover border border-gray-100
                          group hover:border-blue-200">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center
                                text-3xl mx-auto mb-4 group-hover:bg-blue-600 transition-colors">
                        <span class="group-hover:grayscale-0">📞</span>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Téléphone</h3>
                    <p class="text-blue-600 font-black text-xl">+212 6XX XXX XXX</p>
                    <p class="text-gray-400 text-xs mt-2">Lun-Sam : 8h00 - 18h00</p>
                    <span class="inline-block mt-3 bg-blue-50 text-blue-600 text-xs
                                 px-4 py-1.5 rounded-full font-medium">
                        Appeler maintenant →
                    </span>
                </a>

                <a href="mailto:contact@cabinet-dentaire.ma"
                   class="bg-white rounded-2xl p-8 text-center card-hover border border-gray-100
                          group hover:border-green-200">
                    <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center
                                text-3xl mx-auto mb-4">
                        ✉️
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Email</h3>
                    <p class="text-green-600 font-bold">contact@cabinet-dentaire.ma</p>
                    <p class="text-gray-400 text-xs mt-2">Réponse sous 24 heures</p>
                    <span class="inline-block mt-3 bg-green-50 text-green-600 text-xs
                                 px-4 py-1.5 rounded-full font-medium">
                        Envoyer un email →
                    </span>
                </a>

                <div class="bg-white rounded-2xl p-8 text-center card-hover border border-gray-100">
                    <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center
                                text-3xl mx-auto mb-4">
                        📍
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Adresse</h3>
                    <p class="text-purple-600 font-bold">123 Rue Mohammed V</p>
                    <p class="text-gray-500 text-sm">Casablanca, Maroc</p>
                    <p class="text-gray-400 text-xs mt-2">Parking disponible</p>
                    <span class="inline-block mt-3 bg-purple-50 text-purple-600 text-xs
                                 px-4 py-1.5 rounded-full font-medium">
                        Voir sur la carte →
                    </span>
                </div>
            </div>

            <!-- CTA Final -->
            <div class="relative rounded-3xl overflow-hidden text-white text-center py-16 px-6"
                 style="background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 60%, #0284c7 100%)">
                <div class="absolute inset-0 opacity-10"
                     style="background-image: radial-gradient(circle, white 1px, transparent 1px);
                            background-size: 30px 30px;"></div>
                <div class="relative z-10">
                    <span class="text-5xl mb-4 block">🦷</span>
                    <h3 class="text-3xl font-black mb-3">
                        Prêt pour un beau sourire ?
                    </h3>
                    <p class="text-blue-200 mb-8 max-w-lg mx-auto">
                        Prenez rendez-vous en ligne maintenant.
                        Notre secrétaire vous contactera dans les 24h pour confirmer.
                    </p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="{{ route('demande.rdv') }}"
                           class="bg-white text-blue-700 px-10 py-4 rounded-2xl font-black
                                  hover:bg-blue-50 transition-all shadow-xl
                                  hover:-translate-y-1 transform inline-flex items-center space-x-2">
                            <span>📅</span>
                            <span>Demander un rendez-vous</span>
                        </a>
                        <a href="tel:+2126XXXXXXXX"
                           class="border-2 border-white border-opacity-50 text-white
                                  px-10 py-4 rounded-2xl font-bold hover:bg-white
                                  hover:bg-opacity-10 transition-all inline-flex items-center space-x-2">
                            <span>📞</span>
                            <span>+212 6XX XXX XXX</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>