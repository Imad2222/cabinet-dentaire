<div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">🔑 Gestion des Utilisateurs</h2>
            <p class="text-gray-400 text-sm mt-1">Gérer les comptes, rôles et accès</p>
        </div>
        <button wire:click="creer"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-medium text-sm">
            + Nouvel Utilisateur
        </button>
    </div>

    <!-- Alertes -->
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4 text-sm">
        ✅ {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
        ❌ {{ session('error') }}
    </div>
    @endif

    <!-- Recherche -->
    <div class="bg-white rounded-xl shadow p-4 mb-5">
        <input wire:model.live="search" type="text"
               placeholder="🔍 Rechercher par nom ou email..."
               class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm
                      focus:ring-2 focus:ring-blue-500 focus:outline-none">
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr class="text-xs uppercase text-gray-400">
                    <th class="px-6 py-3 text-left">Utilisateur</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Rôle</th>
                    <th class="px-6 py-3 text-left">Spécialité</th>
                    <th class="px-6 py-3 text-left">Créé le</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($utilisateurs as $user)
                <tr class="hover:bg-gray-50
                    {{ $user->id === auth()->id() ? 'bg-blue-50' : '' }}">
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <img src="{{ $user->profile_photo_url }}"
                                 class="w-9 h-9 rounded-full border-2
                                 {{ $user->id === auth()->id() ? 'border-blue-400' : 'border-gray-200' }}">
                            <div>
                                <p class="font-medium text-gray-800">
                                    {{ $user->name }}
                                    @if($user->id === auth()->id())
                                    <span class="text-xs text-blue-500 ml-1">(vous)</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        @foreach($user->roles as $role)
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($role->name === 'admin')      bg-red-100    text-red-700
                            @elseif($role->name === 'dentiste') bg-blue-100 text-blue-700
                            @elseif($role->name === 'secretaire') bg-green-100 text-green-700
                            @else bg-gray-100 text-gray-600 @endif">
                            {{ ucfirst($role->name) }}
                        </span>
                        @endforeach
                    </td>
                    <td class="px-6 py-4 text-gray-500 text-xs">
                        {{ $user->dentiste?->specialite ?? '—' }}
                    </td>
                    <td class="px-6 py-4 text-gray-400 text-xs">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <button wire:click="modifier({{ $user->id }})"
                                    class="text-yellow-500 hover:text-yellow-700 text-xs font-medium">
                                ✏️ Modifier
                            </button>
                            @if($user->id !== auth()->id())
                            <button wire:click="confirmDelete({{ $user->id }})"
                                    class="text-red-400 hover:text-red-600 text-xs font-medium">
                                🗑️ Supprimer
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        <p class="text-3xl mb-2">👤</p>
                        <p>Aucun utilisateur trouvé</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ===================== MODAL CRÉER / MODIFIER ===================== -->
    @if($showModal)
    <div class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-screen overflow-y-auto">

            <!-- Header modal -->
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-lg font-bold text-gray-800">
                    {{ $isEdit ? '✏️ Modifier Utilisateur' : '➕ Nouvel Utilisateur' }}
                </h3>
                <button wire:click="$set('showModal', false)"
                        class="text-gray-400 hover:text-gray-600 text-2xl leading-none">×</button>
            </div>

            <!-- Body modal -->
            <form wire:submit.prevent="save" class="p-6 space-y-5">

                <!-- Infos de base -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
                        <input wire:model="name" type="text"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                      focus:ring-2 focus:ring-blue-500 focus:outline-none
                                      @error('name') border-red-400 @enderror">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                        <input wire:model="email" type="email"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                      focus:ring-2 focus:ring-blue-500 focus:outline-none
                                      @error('email') border-red-400 @enderror">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Mot de passe {{ $isEdit ? '(vide = inchangé)' : '*' }}
                        </label>
                        <input wire:model="password" type="password"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                      focus:ring-2 focus:ring-blue-500 focus:outline-none
                                      @error('password') border-red-400 @enderror">
                        @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rôle *</label>
                        <select wire:model.live="role"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                       focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="admin">👑 Admin</option>
                            <option value="dentiste">🦷 Dentiste</option>
                            <option value="secretaire">📋 Secrétaire</option>
                            <option value="patient">👤 Patient</option>
                        </select>
                        @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <!-- Section Dentiste (si rôle = dentiste) -->
                @if($role === 'dentiste')
                <div class="border-t pt-5">
                    <h4 class="font-semibold text-gray-700 mb-4 flex items-center space-x-2">
                        <span>🦷</span><span>Informations Dentiste</span>
                    </h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Spécialité *</label>
                            <input wire:model="specialite" type="text"
                                   placeholder="Orthodontie, Chirurgie..."
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                          focus:ring-2 focus:ring-blue-500 focus:outline-none
                                          @error('specialite') border-red-400 @enderror">
                            @error('specialite')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">N° Ordre *</label>
                            <input wire:model="numero_ordre" type="text"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                          focus:ring-2 focus:ring-blue-500 focus:outline-none
                                          @error('numero_ordre') border-red-400 @enderror">
                            @error('numero_ordre')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone pro *</label>
                            <input wire:model="telephone_professionnel" type="text"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                          focus:ring-2 focus:ring-blue-500 focus:outline-none
                                          @error('telephone_professionnel') border-red-400 @enderror">
                            @error('telephone_professionnel')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Durée consultation (min)</label>
                            <input wire:model="duree_consultation" type="number" min="10" step="5"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                          focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Heure début</label>
                            <input wire:model="heure_debut" type="time"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                          focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Heure fin</label>
                            <input wire:model="heure_fin" type="time"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                          focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jours de travail</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($joursDisponibles as $jour)
                                <button type="button" wire:click="toggleJour('{{ $jour }}')"
                                        class="px-3 py-1.5 rounded-lg text-xs font-medium border transition-colors
                                        {{ in_array($jour, $jours_travail)
                                            ? 'bg-blue-600 text-white border-blue-600'
                                            : 'bg-white text-gray-600 border-gray-300 hover:border-blue-400' }}">
                                    {{ ucfirst($jour) }}
                                </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Footer modal -->
                <div class="flex justify-end space-x-3 pt-3 border-t">
                    <button type="button"
                            wire:click="$set('showModal', false)"
                            class="px-5 py-2 border border-gray-300 rounded-lg text-gray-600
                                   hover:bg-gray-50 text-sm">
                        Annuler
                    </button>
                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 text-white rounded-lg
                                   hover:bg-blue-700 font-medium text-sm">
                        <span wire:loading.remove>
                            {{ $isEdit ? '✅ Mettre à jour' : '➕ Créer' }}
                        </span>
                        <span wire:loading>⏳ Enregistrement...</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
    @endif

    <!-- ===================== MODAL SUPPRESSION ===================== -->
    @if($showDeleteModal)
    <div class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-6 max-w-sm w-full mx-4 shadow-2xl text-center">
            <span class="text-5xl">⚠️</span>
            <h3 class="text-lg font-bold text-gray-800 mt-3 mb-1">Supprimer cet utilisateur ?</h3>
            <p class="text-gray-500 text-sm mb-5">
                Cette action supprimera aussi le profil dentiste associé si existant.
            </p>
            <div class="flex space-x-3">
                <button wire:click="$set('showDeleteModal', false)"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-600
                               hover:bg-gray-50 text-sm">
                    Annuler
                </button>
                <button wire:click="delete"
                        class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg
                               hover:bg-red-700 text-sm font-medium">
                    🗑️ Supprimer
                </button>
            </div>
        </div>
    </div>
    @endif

</div>