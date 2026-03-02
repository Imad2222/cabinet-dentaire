<div wire:poll.60s>
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📊 Tableau de bord</h2>
        <p class="text-gray-500 text-sm">
            Bienvenue, {{ auth()->user()->name }} —
            <span class="text-blue-500">
                {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </span>
        </p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-blue-500">
            <p class="text-gray-400 text-xs mb-1">Total Patients</p>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_patients'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-green-500 cursor-pointer
                    {{ $filtreDate === 'aujourd_hui' ? 'ring-2 ring-green-400' : '' }}"
             wire:click="$set('filtreDate', 'aujourd_hui')">
            <p class="text-gray-400 text-xs mb-1">RDV Aujourd'hui</p>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['rdv_today'] }}</p>
            <p class="text-green-500 text-xs mt-1">↑ cliquer pour filtrer</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-yellow-500 cursor-pointer
                    {{ $filtreDate === 'semaine' ? 'ring-2 ring-yellow-400' : '' }}"
             wire:click="$set('filtreDate', 'semaine')">
            <p class="text-gray-400 text-xs mb-1">RDV Semaine</p>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['rdv_semaine'] }}</p>
            <p class="text-yellow-500 text-xs mt-1">↑ cliquer pour filtrer</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-purple-500">
            <p class="text-gray-400 text-xs mb-1">CA Mois (MAD)</p>
            <p class="text-3xl font-bold text-gray-800">
                {{ number_format($stats['chiffre_affaires'], 0) }}
            </p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-indigo-500">
            <p class="text-gray-400 text-xs mb-1">Dentistes Actifs</p>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_dentistes'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-red-500">
            <p class="text-gray-400 text-xs mb-1">Factures Impayées</p>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['factures_impayees'] }}</p>
        </div>
    </div>

    <!-- Section RDV avec filtre -->
    <div class="bg-white rounded-xl shadow p-6">

        <!-- Barre filtre + bouton -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">

            <div>
                <h3 class="text-lg font-semibold text-gray-800">📅 Rendez-vous</h3>
                <p class="text-xs text-gray-400 mt-0.5">
                    {{ $labelFiltre }} —
                    <span class="font-semibold text-blue-600">
                        {{ $rdv_filtres->count() }} RDV
                    </span>
                </p>
            </div>

            <!-- Filtres rapides -->
            <div class="flex flex-wrap items-center gap-2">

                <!-- Boutons rapides -->
                <div class="flex bg-gray-100 rounded-lg p-1 gap-1">
                    <button wire:click="$set('filtreDate', 'aujourd_hui')"
                            class="px-3 py-1.5 rounded-md text-xs font-medium transition-all
                            {{ $filtreDate === 'aujourd_hui'
                                ? 'bg-white text-blue-700 shadow font-bold'
                                : 'text-gray-500 hover:text-gray-700' }}">
                        Aujourd'hui
                    </button>
                    <button wire:click="$set('filtreDate', 'demain')"
                            class="px-3 py-1.5 rounded-md text-xs font-medium transition-all
                            {{ $filtreDate === 'demain'
                                ? 'bg-white text-blue-700 shadow font-bold'
                                : 'text-gray-500 hover:text-gray-700' }}">
                        Demain
                    </button>
                    <button wire:click="$set('filtreDate', 'apres_demain')"
                            class="px-3 py-1.5 rounded-md text-xs font-medium transition-all
                            {{ $filtreDate === 'apres_demain'
                                ? 'bg-white text-blue-700 shadow font-bold'
                                : 'text-gray-500 hover:text-gray-700' }}">
                        Après-demain
                    </button>
                    <button wire:click="$set('filtreDate', 'semaine')"
                            class="px-3 py-1.5 rounded-md text-xs font-medium transition-all
                            {{ $filtreDate === 'semaine'
                                ? 'bg-white text-blue-700 shadow font-bold'
                                : 'text-gray-500 hover:text-gray-700' }}">
                        Cette semaine
                    </button>
                    <button wire:click="$set('filtreDate', 'personnalise')"
                            class="px-3 py-1.5 rounded-md text-xs font-medium transition-all
                            {{ $filtreDate === 'personnalise'
                                ? 'bg-white text-blue-700 shadow font-bold'
                                : 'text-gray-500 hover:text-gray-700' }}">
                        📆 Choisir date
                    </button>
                </div>

                <!-- Input date personnalisée -->
                @if($filtreDate === 'personnalise')
                <input wire:model.live="datePersonnalisee"
                       type="date"
                       class="border border-blue-300 rounded-lg px-3 py-1.5 text-xs
                              focus:ring-2 focus:ring-blue-500 focus:outline-none">
                @endif

                <!-- Bouton nouveau RDV -->
                <a href="{{ route('rendezvous.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg text-xs
                          hover:bg-blue-700 font-medium whitespace-nowrap">
                    + Nouveau RDV
                </a>
            </div>
        </div>

        <!-- Tableau RDV -->
        @if($rdv_filtres->isEmpty())
        <div class="text-center py-12 text-gray-400">
            <p class="text-4xl mb-2">📭</p>
            <p class="font-medium">Aucun rendez-vous pour cette période</p>
            <p class="text-xs mt-1 text-gray-300">{{ $labelFiltre }}</p>
            <a href="{{ route('rendezvous.create') }}"
               class="mt-3 inline-block text-blue-500 hover:underline text-sm">
                Créer un rendez-vous →
            </a>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-gray-400 text-left text-xs uppercase">
                        @if($filtreDate === 'semaine')
                        <th class="pb-3 pr-4">Date</th>
                        @endif
                        <th class="pb-3 pr-4">Heure</th>
                        <th class="pb-3 pr-4">Patient</th>
                        <th class="pb-3 pr-4">Dentiste</th>
                        <th class="pb-3 pr-4">Service</th>
                        <th class="pb-3 pr-4">Statut</th>
                        <th class="pb-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($rdv_filtres as $rdv)
                    <tr class="hover:bg-gray-50">

                        @if($filtreDate === 'semaine')
                        <td class="py-3 pr-4 text-xs text-gray-500">
                            <p class="font-medium">
                                {{ $rdv->date_heure->locale('fr')->isoFormat('ddd') }}
                            </p>
                            <p class="text-gray-400">
                                {{ $rdv->date_heure->format('d/m') }}
                            </p>
                        </td>
                        @endif

                        <td class="py-3 pr-4 font-bold text-blue-600 text-sm">
                            {{ $rdv->date_heure->format('H:i') }}
                        </td>

                        <td class="py-3 pr-4">
                            <div class="flex items-center space-x-2">
                                <div class="w-7 h-7 rounded-full bg-blue-100 flex items-center
                                            justify-center text-blue-600 font-bold text-xs flex-shrink-0">
                                    {{ strtoupper(
                                        substr($rdv->patient->prenom, 0, 1) .
                                        substr($rdv->patient->nom, 0, 1)
                                    ) }}
                                </div>
                                <span class="font-medium text-gray-800">
                                    {{ $rdv->patient->nom_complet }}
                                </span>
                            </div>
                        </td>

                        <td class="py-3 pr-4 text-gray-500 text-xs">
                            Dr. {{ $rdv->dentiste->user->name }}
                            <p class="text-gray-300">{{ $rdv->dentiste->specialite }}</p>
                        </td>

                        <td class="py-3 pr-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium"
                                  style="background-color:{{ $rdv->service->couleur }}22;
                                         color:{{ $rdv->service->couleur }}">
                                {{ $rdv->service->nom }}
                            </span>
                            <p class="text-gray-300 text-xs mt-0.5">{{ $rdv->duree }} min</p>
                        </td>

                        <td class="py-3 pr-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($rdv->statut === 'confirme')    bg-blue-100   text-blue-700
                                @elseif($rdv->statut === 'termine') bg-green-100  text-green-700
                                @elseif($rdv->statut === 'annule')  bg-red-100    text-red-700
                                @elseif($rdv->statut === 'en_cours')bg-purple-100 text-purple-700
                                @elseif($rdv->statut === 'absent')  bg-gray-100   text-gray-500
                                @else                               bg-yellow-100 text-yellow-700
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $rdv->statut)) }}
                            </span>
                        </td>

                        <td class="py-3">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('rendezvous.edit', $rdv) }}"
                                   class="text-blue-500 hover:text-blue-700 text-xs font-medium">
                                    ✏️
                                </a>
                                @if(!$rdv->dossier)
                                <a href="{{ route('dossiers.form', $rdv) }}"
                                   class="text-green-500 hover:text-green-700 text-xs font-medium">
                                    📋
                                </a>
                                @endif
                                @if(!$rdv->facture && $rdv->statut === 'termine')
                                <a href="{{ route('factures.form', $rdv) }}"
                                   class="text-purple-500 hover:text-purple-700 text-xs font-medium">
                                    💰
                                </a>
                                @endif
                                <a href="{{ route('patients.show', $rdv->patient) }}"
                                   class="text-gray-400 hover:text-gray-600 text-xs font-medium">
                                    👤
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer résumé -->
        <div class="mt-4 pt-3 border-t flex items-center justify-between text-xs text-gray-400">
            <span>
                Total : {{ $rdv_filtres->count() }} RDV |
                ✅ {{ $rdv_filtres->where('statut', 'confirme')->count() }} confirmés |
                ✔️ {{ $rdv_filtres->where('statut', 'termine')->count() }} terminés |
                ❌ {{ $rdv_filtres->where('statut', 'annule')->count() }} annulés
            </span>
            <a href="{{ route('rendezvous.index') }}" class="text-blue-500 hover:underline">
                Voir tous les RDV →
            </a>
        </div>
        @endif
    </div>
</div>