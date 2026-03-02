<div class="max-w-xl mx-auto">
    <div class="flex items-center space-x-3 mb-6">
        <a href="{{ route('services.index') }}" class="text-gray-400 hover:text-gray-600 text-sm">← Retour</a>
        <h2 class="text-2xl font-bold text-gray-800">
            {{ $isEdit ? '✏️ Modifier Service' : '➕ Nouveau Service' }}
        </h2>
    </div>

    <form wire:submit.prevent="save">
        <div class="bg-white rounded-xl shadow p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom du service *</label>
                <input wire:model="nom" type="text"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                @error('nom')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea wire:model="description" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prix (MAD) *</label>
                    <input wire:model="prix" type="number" step="0.01" min="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('prix')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Durée (min) *</label>
                    <input wire:model="duree_estimee" type="number" min="5" step="5"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie *</label>
                    <select wire:model="categorie"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="consultation">Consultation</option>
                        <option value="prevention">Prévention</option>
                        <option value="soin">Soin</option>
                        <option value="chirurgie">Chirurgie</option>
                        <option value="prothese">Prothèse</option>
                        <option value="esthetique">Esthétique</option>
                        <option value="ortho">Orthodontie</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Couleur</label>
                    <input wire:model="couleur" type="color"
                           class="w-full h-10 border border-gray-300 rounded-lg px-1 py-1 cursor-pointer">
                </div>
            </div>
            <div>
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input wire:model="actif" type="checkbox" class="rounded">
                    <span class="text-sm font-medium text-gray-700">Service actif</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end space-x-3 mt-5">
            <a href="{{ route('services.index') }}"
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 text-sm">Annuler</a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-sm">
                <span wire:loading.remove>{{ $isEdit ? '✅ Modifier' : '➕ Créer' }}</span>
                <span wire:loading>⏳...</span>
            </button>
        </div>
    </form>
</div>