<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📅 Rendez-vous</h2>
        <a href="{{ route('rendezvous.create') }}"
           class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-medium text-sm">
            + Nouveau RDV
        </a>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-xl shadow p-4 mb-5 grid grid-cols-1 md:grid-cols-4 gap-3">
        <input wire:model.live="search" type="text"
               placeholder="🔍 Nom du patient..."
               class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
        <select wire:model.live="filterStatut"
                class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <option value="">Tous les statuts</option>
            <option value="en_attente">En attente</option>
            <option value="confirme">Confirmé</option>
            <option value="en_cours">En cours</option>
            <option value="termine">Terminé</option>
            <option value="annule">Annulé</option>
        </select>
        <select wire:model.live="filterDentiste"
                class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <option value="">Tous les dentistes</option>
            @foreach($dentistes as $d)
            <option value="{{ $d->id }}">{{ $d->user->name }}</option>
            @endforeach
        </select>
        <input wire:model.live="filterDate" type="date"
               class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr class="text-xs uppercase text-gray-400">
                    <th class="px-6 py-3 text-left">Date / Heure</th>
                    <th class="px-6 py-3 text-left">Patient</th>
                    <th class="px-6 py-3 text-left">Dentiste</th>
                    <th class="px-6 py-3 text-left">Service</th>
                    <th class="px-6 py-3 text-left">Durée</th>
                    <th class="px-6 py-3 text-left">Statut</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rendezvous as $rdv)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <p class="font-bold text-blue-600">{{ $rdv->date_heure->format('H:i') }}</p>
                        <p class="text-gray-400 text-xs">{{ $rdv->date_heure->format('d/m/Y') }}</p>
                    </td>
                    <td class="px-6 py-4 font-medium">{{ $rdv->patient->nom_complet }}</td>
                    <td class="px-6 py-4 text-gray-500">Dr. {{ $rdv->dentiste->user->name }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium"
                              style="background:{{ $rdv->service->couleur }}22; color:{{ $rdv->service->couleur }}">
                            {{ $rdv->service->nom }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $rdv->duree }} min</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($rdv->statut === 'confirme') bg-blue-100 text-blue-700
                            @elseif($rdv->statut === 'termine') bg-green-100 text-green-700
                            @elseif($rdv->statut === 'annule') bg-red-100 text-red-700
                            @elseif($rdv->statut === 'en_cours') bg-purple-100 text-purple-700
                            @elseif($rdv->statut === 'absent') bg-gray-100 text-gray-600
                            @else bg-yellow-100 text-yellow-700 @endif">
                            {{ ucfirst(str_replace('_',' ',$rdv->statut)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('rendezvous.edit', $rdv) }}"
                               class="text-blue-500 hover:text-blue-700 text-xs font-medium">Modifier</a>
                            @if(!$rdv->dossier)
                            <a href="{{ route('dossiers.form', $rdv) }}"
                               class="text-green-500 hover:text-green-700 text-xs font-medium">Dossier</a>
                            @endif
                            @if(!$rdv->facture && $rdv->statut === 'termine')
                            <a href="{{ route('factures.form', $rdv) }}"
                               class="text-purple-500 hover:text-purple-700 text-xs font-medium">Facture</a>
                            @endif
                            @if(!in_array($rdv->statut, ['annule','termine']))
                            <button wire:click="confirmerAnnuler({{ $rdv->id }})"
                                    class="text-red-400 hover:text-red-600 text-xs font-medium">Annuler</button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                        <p class="text-3xl mb-2">📭</p><p>Aucun rendez-vous</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t bg-gray-50">{{ $rendezvous->links() }}</div>
    </div>

    @if($showAnnulerModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 max-w-sm w-full mx-4 shadow-2xl">
            <div class="text-center mb-4">
                <span class="text-4xl">🚫</span>
                <h3 class="text-lg font-semibold text-gray-800 mt-2">Annuler ce rendez-vous ?</h3>
            </div>
            <div class="flex space-x-3">
                <button wire:click="$set('showAnnulerModal', false)"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-600 text-sm">
                    Non
                </button>
                <button wire:click="annuler"
                        class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium">
                    Oui, annuler
                </button>
            </div>
        </div>
    </div>
    @endif
</div>