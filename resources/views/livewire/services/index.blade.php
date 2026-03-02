<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">🔧 Services Dentaires</h2>
        <a href="{{ route('services.create') }}"
           class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-medium text-sm">
            + Nouveau Service
        </a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr class="text-xs uppercase text-gray-400">
                    <th class="px-6 py-3 text-left">Service</th>
                    <th class="px-6 py-3 text-left">Catégorie</th>
                    <th class="px-6 py-3 text-left">Prix</th>
                    <th class="px-6 py-3 text-left">Durée</th>
                    <th class="px-6 py-3 text-left">Statut</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($services as $service)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-4 h-4 rounded-full flex-shrink-0"
                                 style="background-color: {{ $service->couleur }}"></div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $service->nom }}</p>
                                @if($service->description)
                                <p class="text-gray-400 text-xs">{{ Str::limit($service->description, 50) }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-600 capitalize">
                            {{ $service->categorie }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-bold text-gray-800">{{ number_format($service->prix, 0) }} MAD</td>
                    <td class="px-6 py-4 text-gray-500">{{ $service->duree_estimee }} min</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs
                            {{ $service->actif ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $service->actif ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('services.edit', $service) }}"
                               class="text-yellow-500 hover:text-yellow-700 text-xs font-medium">Modifier</a>
                            <button wire:click="confirmDelete({{ $service->id }})"
                                    class="text-red-400 hover:text-red-600 text-xs font-medium">Supprimer</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($showDeleteModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 max-w-sm w-full mx-4 shadow-2xl text-center">
            <span class="text-4xl">⚠️</span>
            <h3 class="text-lg font-semibold text-gray-800 mt-2 mb-4">Supprimer ce service ?</h3>
            <div class="flex space-x-3">
                <button wire:click="$set('showDeleteModal', false)"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-600 text-sm">Annuler</button>
                <button wire:click="delete"
                        class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium">Supprimer</button>
            </div>
        </div>
    </div>
    @endif
</div>