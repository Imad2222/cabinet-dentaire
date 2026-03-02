<div class="max-w-3xl mx-auto">
    <div class="flex items-center space-x-3 mb-6">
        <a href="{{ route('dentistes.index') }}" class="text-gray-400 hover:text-gray-600 text-sm">← Retour</a>
        <h2 class="text-2xl font-bold text-gray-800">
            {{ $isEdit ? '✏️ Modifier Dentiste' : '➕ Nouveau Dentiste' }}
        </h2>
    </div>

    <form wire:submit.prevent="save" class="space-y-5">
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-semibold text-gray-700 mb-4 pb-2 border-b">👤 Compte utilisateur</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
                    <input wire:model="name" type="text"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                    <input wire:model="email" type="email"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Mot de passe {{ $isEdit ? '(laisser vide = inchangé)' : '*' }}
                    </label>
                    <input wire:model="password" type="password"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-semibold text-gray-700 mb-4 pb-2 border-b">🦷 Informations professionnelles</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Spécialité *</label>
                    <input wire:model="specialite" type="text"
                           placeholder="Orthodontie, Chirurgie..."
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('specialite')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">N° Ordre *</label>
                    <input wire:model="numero_ordre" type="text"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('numero_ordre')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone pro *</label>
                    <input wire:model="telephone_professionnel" type="text"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('telephone_professionnel')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Durée consultation (min)</label>
                    <input wire:model="duree_consultation" type="number" min="10" step="5"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Heure début</label>
                    <input wire:model="heure_debut" type="time"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Heure fin</label>
                    <input wire:model="heure_fin" type="time"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jours de travail *</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($joursDisponibles as $jour)
                        <button type="button" wire:click="toggleJour('{{ $jour }}')"
                                class="px-3 py-1.5 rounded-lg text-sm font-medium border transition-colors
                                {{ in_array($jour, $jours_travail)
                                    ? 'bg-blue-600 text-white border-blue-600'
                                    : 'bg-white text-gray-600 border-gray-300 hover:border-blue-400' }}">
                            {{ ucfirst($jour) }}
                        </button>
                        @endforeach
                    </div>
                    @error('jours_travail')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="col-span-2">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input wire:model="actif" type="checkbox" class="rounded">
                        <span class="text-sm font-medium text-gray-700">Dentiste actif</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('dentistes.index') }}"
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 text-sm">
                Annuler
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-sm">
                <span wire:loading.remove>{{ $isEdit ? '✅ Modifier' : '➕ Créer' }}</span>
                <span wire:loading>⏳ Enregistrement...</span>
            </button>
        </div>
    </form>
</div>