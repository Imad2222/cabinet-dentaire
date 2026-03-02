<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">💰 Facturation</h2>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-gray-400">
            <p class="text-gray-400 text-xs mb-1">Total Facturé</p>
            <p class="text-2xl font-bold">{{ number_format($stats['total'], 2) }} MAD</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-green-500">
            <p class="text-gray-400 text-xs mb-1">Total Encaissé</p>
            <p class="text-2xl font-bold text-green-600">{{ number_format($stats['paye'], 2) }} MAD</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-red-500">
            <p class="text-gray-400 text-xs mb-1">Total Impayé</p>
            <p class="text-2xl font-bold text-red-600">{{ number_format($stats['impaye'], 2) }} MAD</p>
        </div>
    </div>

    <!-- Filtre -->
    <div class="bg-white rounded-xl shadow p-4 mb-5">
        <select wire:model.live="filterStatut"
                class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <option value="">Tous les statuts</option>
            <option value="impaye">Impayé</option>
            <option value="partiel">Partiel</option>
            <option value="paye">Payé</option>
        </select>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr class="text-xs uppercase text-gray-400">
                    <th class="px-6 py-3 text-left">N° Facture</th>
                    <th class="px-6 py-3 text-left">Patient</th>
                    <th class="px-6 py-3 text-left">Service</th>
                    <th class="px-6 py-3 text-left">Montant</th>
                    <th class="px-6 py-3 text-left">Payé</th>
                    <th class="px-6 py-3 text-left">Statut</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($factures as $facture)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-mono text-xs font-medium">{{ $facture->numero }}</td>
                    <td class="px-6 py-4 font-medium">{{ $facture->patient->nom_complet }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $facture->rendezvous->service->nom }}</td>
                    <td class="px-6 py-4 font-bold">{{ number_format($facture->montant_total, 2) }} MAD</td>
                    <td class="px-6 py-4 text-green-600">{{ number_format($facture->montant_paye, 2) }} MAD</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($facture->statut_paiement === 'paye') bg-green-100 text-green-700
                            @elseif($facture->statut_paiement === 'partiel') bg-yellow-100 text-yellow-700
                            @else bg-red-100 text-red-700 @endif">
                            {{ ucfirst($facture->statut_paiement) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('factures.form', $facture->rendezvous_id) }}"
                           class="text-blue-500 hover:text-blue-700 text-xs font-medium">Modifier</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                        <p class="text-3xl mb-2">💳</p><p>Aucune facture</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t bg-gray-50">{{ $factures->links() }}</div>
    </div>
</div>