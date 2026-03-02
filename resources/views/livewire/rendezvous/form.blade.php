<div class="max-w-2xl mx-auto">
    <div class="flex items-center space-x-3 mb-6">
        <a href="{{ route('rendezvous.index') }}" class="text-gray-400 hover:text-gray-600 text-sm">← Retour</a>
        <h2 class="text-2xl font-bold text-gray-800">
            {{ $isEdit ? '✏️ Modifier RDV' : '📅 Nouveau Rendez-vous' }}
        </h2>
    </div>

    <form wire:submit.prevent="save">
        <div class="bg-white rounded-xl shadow p-6 space-y-5">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient *</label>
                <select wire:model="patient_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">-- Sélectionner un patient --</option>
                    @foreach($patients as $p)
                    <option value="{{ $p->id }}">{{ $p->nom_complet }} — {{ $p->telephone }}</option>
                    @endforeach
                </select>
                @error('patient_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dentiste *</label>
                <select wire:model.live="dentiste_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">-- Sélectionner un dentiste --</option>
                    @foreach($dentistes as $d)
                    <option value="{{ $d->id }}">{{ $d->user->name }} — {{ $d->specialite }}</option>
                    @endforeach
                </select>
                @error('dentiste_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Service *</label>
                <select wire:model="service_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">-- Sélectionner un service --</option>
                    @foreach($services as $s)
                    <option value="{{ $s->id }}">{{ $s->nom }} — {{ $s->prix }} MAD ({{ $s->duree_estimee }} min)</option>
                    @endforeach
                </select>
                @error('service_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
                    <input wire:model.live="date_selectionnee" type="date"
                           min="{{ today()->format('Y-m-d') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Heure *</label>
                    @if(!empty($creneaux))
                    <select wire:model="heure_selectionnee"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">-- Choisir --</option>
                        @foreach($creneaux as $c)
                        <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                    @elseif($dentiste_id && $date_selectionnee)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg px-3 py-2 text-yellow-700 text-xs">
                        ⚠️ Aucun créneau disponible
                    </div>
                    @else
                    <div class="bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-gray-400 text-xs">
                        Choisir dentiste + date
                    </div>
                    @endif
                    @error('heure_selectionnee')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes / Motif</label>
                <textarea wire:model="notes" rows="3"
                          placeholder="Symptômes, demandes particulières..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
            </div>

            @if($isEdit)
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select wire:model="statut"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="en_attente">En attente</option>
                    <option value="confirme">Confirmé</option>
                    <option value="en_cours">En cours</option>
                    <option value="termine">Terminé</option>
                    <option value="annule">Annulé</option>
                    <option value="absent">Absent</option>
                </select>
            </div>
            @endif
        </div>

        <div class="flex justify-end space-x-3 mt-5">
            <a href="{{ route('rendezvous.index') }}"
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 text-sm">
                Annuler
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-sm">
                <span wire:loading.remove>{{ $isEdit ? '✅ Modifier' : '➕ Créer le RDV' }}</span>
                <span wire:loading>⏳ Enregistrement...</span>
            </button>
        </div>
    </form>
</div>