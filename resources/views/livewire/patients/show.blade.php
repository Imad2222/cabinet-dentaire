<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center space-x-3">
            <a href="{{ route('patients.index') }}" class="text-gray-400 hover:text-gray-600 text-sm">← Retour</a>
            <h2 class="text-2xl font-bold text-gray-800">
                👤 {{ $patient->nom_complet }}
            </h2>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('patients.edit', $patient) }}"
               class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-600">
                ✏️ Modifier
            </a>
            <a href="{{ route('rendezvous.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                📅 Nouveau RDV
            </a>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <!-- Infos patient -->
        <div class="col-span-1 space-y-4">
            <div class="bg-white rounded-xl shadow p-5">
                <div class="text-center mb-4">
                    <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center
                                text-blue-600 font-bold text-2xl mx-auto mb-2">
                        {{ strtoupper(substr($patient->prenom,0,1).substr($patient->nom,0,1)) }}
                    </div>
                    <h3 class="font-bold text-gray-800">{{ $patient->nom_complet }}</h3>
                    <p class="text-gray-400 text-sm">{{ $patient->age }} ans — {{ ucfirst($patient->sexe) }}</p>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">📞 Tél</span>
                        <span class="font-medium">{{ $patient->telephone }}</span>
                    </div>
                    @if($patient->email)
                    <div class="flex justify-between">
                        <span class="text-gray-400">✉️ Email</span>
                        <span class="font-medium text-xs">{{ $patient->email }}</span>
                    </div>
                    @endif
                    @if($patient->cin)
                    <div class="flex justify-between">
                        <span class="text-gray-400">🪪 CIN</span>
                        <span class="font-medium">{{ $patient->cin }}</span>
                    </div>
                    @endif
                    @if($patient->groupe_sanguin)
                    <div class="flex justify-between">
                        <span class="text-gray-400">🩸 Sang</span>
                        <span class="font-bold text-red-600">{{ $patient->groupe_sanguin }}</span>
                    </div>
                    @endif
                    @if($patient->mutuelle)
                    <div class="flex justify-between">
                        <span class="text-gray-400">🛡️ Mutuelle</span>
                        <span class="font-medium">{{ $patient->mutuelle }}</span>
                    </div>
                    @endif
                </div>
            </div>

            @if($patient->allergies)
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <h4 class="font-semibold text-red-700 text-sm mb-1">⚠️ Allergies</h4>
                <p class="text-red-600 text-xs">{{ $patient->allergies }}</p>
            </div>
            @endif

            @if($patient->antecedents_medicaux)
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                <h4 class="font-semibold text-yellow-700 text-sm mb-1">📋 Antécédents</h4>
                <p class="text-yellow-600 text-xs">{{ $patient->antecedents_medicaux }}</p>
            </div>
            @endif
        </div>

        <!-- Historique -->
        <div class="col-span-2 space-y-5">
            <!-- RDV -->
            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="font-semibold text-gray-800 mb-3">📅 Rendez-vous ({{ $patient->rendezvous->count() }})</h3>
                @forelse($patient->rendezvous->sortByDesc('date_heure')->take(5) as $rdv)
                <div class="flex items-center justify-between py-2 border-b last:border-0">
                    <div>
                        <p class="font-medium text-sm">{{ $rdv->service->nom }}</p>
                        <p class="text-gray-400 text-xs">
                            {{ $rdv->date_heure->format('d/m/Y H:i') }} —
                            {{ $rdv->dentiste->user->name }}
                        </p>
                    </div>
                    <span class="px-2 py-1 rounded-full text-xs
                        @if($rdv->statut === 'termine') bg-green-100 text-green-700
                        @elseif($rdv->statut === 'annule') bg-red-100 text-red-700
                        @else bg-blue-100 text-blue-700 @endif">
                        {{ ucfirst(str_replace('_',' ',$rdv->statut)) }}
                    </span>
                </div>
                @empty
                <p class="text-gray-400 text-sm">Aucun rendez-vous</p>
                @endforelse
            </div>

            <!-- Dossiers -->
            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="font-semibold text-gray-800 mb-3">🦷 Dossiers médicaux ({{ $patient->dossiersMedicaux->count() }})</h3>
                @forelse($patient->dossiersMedicaux->sortByDesc('created_at')->take(3) as $dossier)
                <div class="py-3 border-b last:border-0">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-medium text-sm">{{ $dossier->diagnostic }}</p>
                            <p class="text-gray-400 text-xs mt-1">
                                {{ $dossier->created_at->format('d/m/Y') }} —
                                Dr. {{ $dossier->dentiste->user->name }}
                            </p>
                            @if($dossier->dents_traitees)
                            <p class="text-blue-600 text-xs mt-1">
                                Dents : {{ implode(', ', $dossier->dents_traitees) }}
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-gray-400 text-sm">Aucun dossier médical</p>
                @endforelse
            </div>

            <!-- Factures -->
            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="font-semibold text-gray-800 mb-3">💰 Factures ({{ $patient->factures->count() }})</h3>
                @forelse($patient->factures->sortByDesc('created_at') as $facture)
                <div class="flex justify-between items-center py-2 border-b last:border-0">
                    <div>
                        <p class="font-medium text-sm">{{ $facture->numero }}</p>
                        <p class="text-gray-400 text-xs">{{ $facture->created_at->format('d/m/Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-sm">{{ number_format($facture->montant_total, 2) }} MAD</p>
                        <span class="px-2 py-0.5 rounded-full text-xs
                            @if($facture->statut_paiement === 'paye') bg-green-100 text-green-700
                            @elseif($facture->statut_paiement === 'partiel') bg-yellow-100 text-yellow-700
                            @else bg-red-100 text-red-700 @endif">
                            {{ ucfirst($facture->statut_paiement) }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-gray-400 text-sm">Aucune facture</p>
                @endforelse
            </div>
        </div>
    </div>
</div>