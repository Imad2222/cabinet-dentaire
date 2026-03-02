<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">👥 Patients</h2>
        <a href="{{ route('patients.create') }}"
           class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-medium text-sm">
            + Nouveau Patient
        </a>
    </div>

    <!-- Recherche -->
    <div class="bg-white rounded-xl shadow p-4 mb-5">
        <input wire:model.live="search" type="text"
               placeholder="🔍 Rechercher par nom, prénom, téléphone, CIN..."
               class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr class="text-xs uppercase text-gray-400">
                    <th class="px-6 py-3 text-left">Patient</th>
                    <th class="px-6 py-3 text-left">Téléphone</th>
                    <th class="px-6 py-3 text-left">CIN</th>
                    <th class="px-6 py-3 text-left">Âge</th>
                    <th class="px-6 py-3 text-left">Sexe</th>
                    <th class="px-6 py-3 text-left">Mutuelle</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($patients as $patient)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center
                                        text-blue-600 font-bold text-sm flex-shrink-0">
                                {{ strtoupper(substr($patient->prenom, 0, 1) . substr($patient->nom, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $patient->nom_complet }}</p>
                                <p class="text-gray-400 text-xs">{{ $patient->email ?? 'Pas d\'email' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $patient->telephone }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $patient->cin ?? '—' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $patient->age }} ans</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs
                            {{ $patient->sexe === 'homme' ? 'bg-blue-100 text-blue-600' : 'bg-pink-100 text-pink-600' }}">
                            {{ ucfirst($patient->sexe) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $patient->mutuelle ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('patients.show', $patient) }}"
                               class="text-blue-500 hover:text-blue-700 text-xs font-medium">Voir</a>
                            <a href="{{ route('patients.edit', $patient) }}"
                               class="text-yellow-500 hover:text-yellow-700 text-xs font-medium">Modifier</a>
                            <button wire:click="confirmDelete({{ $patient->id }})"
                                    class="text-red-400 hover:text-red-600 text-xs font-medium">Supprimer</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                        <p class="text-3xl mb-2">👤</p>
                        <p>Aucun patient trouvé</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t bg-gray-50">
            {{ $patients->links() }}
        </div>
    </div>

    <!-- Modal suppression -->
    @if($showDeleteModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 max-w-sm w-full mx-4 shadow-2xl">
            <div class="text-center mb-4">
                <span class="text-4xl">⚠️</span>
                <h3 class="text-lg font-semibold text-gray-800 mt-2">Confirmer la suppression</h3>
                <p class="text-gray-500 text-sm mt-1">Cette action est irréversible.</p>
            </div>
            <div class="flex space-x-3">
                <button wire:click="$set('showDeleteModal', false)"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 text-sm">
                    Annuler
                </button>
                <button wire:click="delete"
                        class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium">
                    Supprimer
                </button>
            </div>
        </div>
    </div>
    @endif
</div>