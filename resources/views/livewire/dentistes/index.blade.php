<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">👨‍⚕️ Dentistes</h2>
        <a href="{{ route('dentistes.create') }}"
           class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-medium text-sm">
            + Nouveau Dentiste
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($dentistes as $dentiste)
        <div class="bg-white rounded-xl shadow p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center space-x-4 mb-4">
                <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center
                            text-blue-600 font-bold text-xl">
                    {{ strtoupper(substr($dentiste->user->name, 0, 2)) }}
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Dr. {{ $dentiste->user->name }}</h3>
                    <p class="text-blue-600 text-sm">{{ $dentiste->specialite }}</p>
                </div>
                <div class="ml-auto">
                    <span class="px-2 py-1 rounded-full text-xs
                        {{ $dentiste->actif ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $dentiste->actif ? 'Actif' : 'Inactif' }}
                    </span>
                </div>
            </div>
            <div class="space-y-2 text-sm text-gray-500 mb-4">
                <p>📞 {{ $dentiste->telephone_professionnel }}</p>
                <p>🪪 N° {{ $dentiste->numero_ordre }}</p>
                <p>⏱️ {{ $dentiste->duree_consultation }} min/consultation</p>
                <p>🕐 {{ $dentiste->heure_debut }} — {{ $dentiste->heure_fin }}</p>
                <p>📅 {{ implode(', ', $dentiste->jours_travail ?? []) }}</p>
            </div>
            <div class="flex space-x-2 pt-3 border-t">
                <a href="{{ route('dentistes.edit', $dentiste) }}"
                   class="flex-1 text-center px-3 py-1.5 bg-yellow-50 text-yellow-700 rounded-lg text-xs font-medium hover:bg-yellow-100">
                    ✏️ Modifier
                </a>
                <a href="{{ route('rendezvous.index') }}?dentiste={{ $dentiste->id }}"
                   class="flex-1 text-center px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg text-xs font-medium hover:bg-blue-100">
                    📅 RDV
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>