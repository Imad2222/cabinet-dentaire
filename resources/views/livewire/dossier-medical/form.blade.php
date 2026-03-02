<div class="max-w-4xl mx-auto">
    <div class="flex items-center space-x-3 mb-6">
        <a href="{{ route('rendezvous.index') }}" class="text-gray-400 hover:text-gray-600 text-sm">← Retour</a>
        <h2 class="text-2xl font-bold text-gray-800">🦷 Dossier Médical</h2>
    </div>

    <!-- Info Patient -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-5 text-sm">
        <p class="font-semibold text-blue-800">{{ $rendezvous->patient->nom_complet }}</p>
        <p class="text-blue-600">{{ $rendezvous->service->nom }} — {{ $rendezvous->date_heure->format('d/m/Y H:i') }}</p>
        <p class="text-blue-500 text-xs">Dr. {{ $rendezvous->dentiste->user->name }}</p>
    </div>

    <form wire:submit.prevent="save" class="space-y-5">

        <!-- Schéma dentaire -->
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-semibold text-gray-700 mb-4 pb-2 border-b">🦷 Sélectionner les dents traitées</h3>

            @foreach($schema_dentaire as $zone => $dents)
            <div class="mb-3">
                <p class="text-xs text-gray-400 uppercase mb-2">
                    {{ str_replace('_', ' ', $zone) }}
                </p>
                <div class="flex flex-wrap gap-2">
                    @foreach($dents as $num)
                    <button type="button" wire:click="toggleDent({{ $num }})"
                            class="w-10 h-10 rounded-lg text-xs font-bold border-2 transition-all
                            {{ in_array($num, $dents_traitees)
                                ? 'bg-blue-600 text-white border-blue-600 shadow-md'
                                : 'bg-white text-gray-500 border-gray-300 hover:border-blue-400' }}">
                        {{ $num }}
                    </button>
                    @endforeach
                </div>
            </div>
            @endforeach

            @if(!empty($dents_traitees))
            <div class="mt-3 bg-blue-50 rounded-lg p-2 text-sm text-blue-700">
                ✅ Dents sélectionnées : <strong>{{ implode(', ', $dents_traitees) }}</strong>
            </div>
            @endif
        </div>

        <!-- Diagnostic -->
        <div class="bg-white rounded-xl shadow p-6 space-y-4">
            <h3 class="font-semibold text-gray-700 mb-2 pb-2 border-b">📋 Diagnostic & Traitement</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Diagnostic *</label>
                <textarea wire:model="diagnostic" rows="3"
                          placeholder="Description du diagnostic..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none @error('diagnostic') border-red-400 @enderror"></textarea>
                @error('diagnostic')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Traitement effectué *</label>
                <textarea wire:model="traitement_effectue" rows="3"
                          placeholder="Ce qui a été fait aujourd'hui..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none @error('traitement_effectue') border-red-400 @enderror"></textarea>
                @error('traitement_effectue')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Traitement recommandé</label>
                <textarea wire:model="traitement_recommande" rows="2"
                          placeholder="Prochaine étape recommandée..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Observations</label>
                <textarea wire:model="observations" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prochain RDV recommandé</label>
                    <input wire:model="prochain_rdv_recommande" type="date"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Radio / Document</label>
                    <input wire:model="radio" type="file" accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @error('radio')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('rendezvous.index') }}"
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 text-sm">Annuler</a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-sm">
                <span wire:loading.remove>💾 Enregistrer le dossier</span>
                <span wire:loading>⏳ Enregistrement...</span>
            </button>
        </div>
    </form>
</div>