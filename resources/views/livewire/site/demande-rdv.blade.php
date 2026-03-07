<!-- resources/views/livewire/site/demande-rdv.blade.php -->
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-2xl mx-auto px-6">

        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center
                        text-3xl mx-auto mb-4 shadow-lg">
                📅
            </div>
            <h1 class="text-3xl font-black text-gray-900">Demande de Rendez-vous</h1>
            <p class="text-gray-500 mt-2">
                Remplissez ce formulaire ou contactez-nous directement ci-dessous.
            </p>
        </div>

        <!-- Boutons contact rapide -->
        <div class="grid grid-cols-3 gap-3 mb-8">
            <a href="tel:0627420826"
               class="flex flex-col items-center bg-blue-600 text-white
                      py-4 rounded-2xl font-bold text-sm hover:bg-blue-700
                      transition-all shadow-md hover:shadow-lg hover:-translate-y-1 transform">
                <span class="text-2xl mb-1">📞</span>
                <span>Appeler</span>
                <span class="text-blue-200 text-xs font-normal mt-0.5">06 27 42 08 26</span>
            </a>

            <a href="https://wa.me/212627420826?text=Bonjour%2C%20je%20souhaite%20prendre%20un%20rendez-vous%20au%20cabinet%20dentaire."
               target="_blank"
               class="flex flex-col items-center bg-green-500 text-white
                      py-4 rounded-2xl font-bold text-sm hover:bg-green-600
                      transition-all shadow-md hover:shadow-lg hover:-translate-y-1 transform">
                <span class="text-2xl mb-1">💬</span>
                <span>WhatsApp</span>
                <span class="text-green-100 text-xs font-normal mt-0.5">Message rapide</span>
            </a>

            <a href="mailto:zouibi28@gmail.com?subject=Demande de rendez-vous"
               class="flex flex-col items-center bg-gray-700 text-white
                      py-4 rounded-2xl font-bold text-sm hover:bg-gray-800
                      transition-all shadow-md hover:shadow-lg hover:-translate-y-1 transform">
                <span class="text-2xl mb-1">✉️</span>
                <span>Email</span>
                <span class="text-gray-300 text-xs font-normal mt-0.5">zouibi28@gmail.com</span>
            </a>
        </div>

        <!-- Séparateur -->
        <div class="flex items-center space-x-4 mb-8">
            <div class="flex-1 h-px bg-gray-200"></div>
            <span class="text-gray-400 text-sm font-medium">ou remplissez le formulaire</span>
            <div class="flex-1 h-px bg-gray-200"></div>
        </div>

        @if($envoye)
        <!-- ===== SUCCÈS ===== -->
        <div class="bg-white rounded-2xl shadow-sm border border-green-100 p-10 text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center
                        text-4xl mx-auto mb-5">
                ✅
            </div>
            <h2 class="text-2xl font-black text-gray-900 mb-2">Demande envoyée !</h2>

            @if(!$erreur_mail)
            <p class="text-gray-500 mb-2">
                Votre demande a été enregistrée et un email a été envoyé au cabinet.
            </p>
            @else
            <p class="text-gray-500 mb-2">
                Votre demande a été enregistrée. Le cabinet vous contactera bientôt.
            </p>
            @endif

            <div class="bg-blue-50 rounded-xl p-5 mb-6 text-left">
                <p class="text-blue-700 text-sm font-bold mb-3">📋 Récapitulatif de votre demande :</p>
                <div class="space-y-1 text-sm text-blue-600">
                    <p>👤 <strong>{{ $prenom ?: 'Votre demande' }}</strong> a été enregistrée</p>
                    <p>📞 Nous vous appellerons au numéro que vous avez fourni</p>
                    <p>⏱ Délai de réponse : <strong>moins de 24h</strong></p>
                </div>
            </div>

            <p class="text-gray-400 text-sm mb-6">
                Besoin d'une réponse urgente ?
            </p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="tel:0627420826"
                   class="flex items-center space-x-2 bg-blue-600 text-white
                          px-6 py-3 rounded-xl text-sm font-bold hover:bg-blue-700">
                    <span>📞</span><span>Appeler maintenant</span>
                </a>
                <a href="https://wa.me/212627420826" target="_blank"
                   class="flex items-center space-x-2 bg-green-500 text-white
                          px-6 py-3 rounded-xl text-sm font-bold hover:bg-green-600">
                    <span>💬</span><span>WhatsApp</span>
                </a>
            </div>
            <div class="mt-6 pt-5 border-t flex justify-center gap-3">
                <a href="{{ route('accueil') }}"
                   class="text-gray-400 hover:text-gray-600 text-sm">
                    ← Retour à l'accueil
                </a>
                <span class="text-gray-200">|</span>
                <button wire:click="$set('envoye', false)"
                        class="text-blue-500 hover:text-blue-700 text-sm">
                    Nouvelle demande
                </button>
            </div>
        </div>

        @else
        <!-- ===== FORMULAIRE ===== -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

            <form wire:submit.prevent="envoyer" class="space-y-5">

                <!-- Nom / Prénom -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">
                            Prénom *
                        </label>
                        <input wire:model="prenom" type="text"
                               placeholder="Votre prénom"
                               class="w-full border-2 rounded-xl px-4 py-3 text-sm
                                      focus:ring-0 focus:outline-none transition-colors
                                      @error('prenom')
                                          border-red-300 bg-red-50 focus:border-red-400
                                      @else
                                          border-gray-200 focus:border-blue-400
                                      @enderror">
                        @error('prenom')
                        <p class="text-red-500 text-xs mt-1 flex items-center space-x-1">
                            <span>⚠️</span><span>{{ $message }}</span>
                        </p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">
                            Nom *
                        </label>
                        <input wire:model="nom" type="text"
                               placeholder="Votre nom"
                               class="w-full border-2 rounded-xl px-4 py-3 text-sm
                                      focus:ring-0 focus:outline-none transition-colors
                                      @error('nom')
                                          border-red-300 bg-red-50 focus:border-red-400
                                      @else
                                          border-gray-200 focus:border-blue-400
                                      @enderror">
                        @error('nom')
                        <p class="text-red-500 text-xs mt-1 flex items-center space-x-1">
                            <span>⚠️</span><span>{{ $message }}</span>
                        </p>
                        @enderror
                    </div>
                </div>

                <!-- Téléphone / Email -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">
                            📞 Téléphone *
                        </label>
                        <input wire:model="telephone" type="tel"
                               placeholder="06XX XXX XXX"
                               class="w-full border-2 rounded-xl px-4 py-3 text-sm
                                      focus:ring-0 focus:outline-none transition-colors
                                      @error('telephone')
                                          border-red-300 bg-red-50
                                      @else
                                          border-gray-200 focus:border-blue-400
                                      @enderror">
                        @error('telephone')
                        <p class="text-red-500 text-xs mt-1">⚠️ {{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">
                            ✉️ Email
                            <span class="text-gray-400 font-normal">(optionnel)</span>
                        </label>
                        <input wire:model="email" type="email"
                               placeholder="votre@email.com"
                               class="w-full border-2 border-gray-200 rounded-xl px-4 py-3
                                      text-sm focus:border-blue-400 focus:ring-0
                                      focus:outline-none transition-colors">
                    </div>
                </div>

                <!-- Service / Dentiste -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">
                            🔧 Service souhaité
                        </label>
                        <select wire:model="service_souhaite"
                                class="w-full border-2 border-gray-200 rounded-xl px-4 py-3
                                       text-sm focus:border-blue-400 focus:ring-0
                                       focus:outline-none transition-colors bg-white">
                            <option value="">-- Choisir --</option>
                            @foreach($services as $service)
                            <option value="{{ $service->nom }}">{{ $service->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">
                            👨‍⚕️ Dentiste souhaité
                        </label>
                        <select wire:model="dentiste_souhaite"
                                class="w-full border-2 border-gray-200 rounded-xl px-4 py-3
                                       text-sm focus:border-blue-400 focus:ring-0
                                       focus:outline-none transition-colors bg-white">
                            <option value="">-- Pas de préférence --</option>
                            @foreach($dentistes as $d)
                            <option value="{{ $d->user->name }}">
                                Dr. {{ $d->user->name }} — {{ $d->specialite }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Date -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">
                        📅 Date souhaitée
                        <span class="text-gray-400 font-normal">(optionnel)</span>
                    </label>
                    <input wire:model="date_souhaitee" type="date"
                           min="{{ today()->addDay()->format('Y-m-d') }}"
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-3
                                  text-sm focus:border-blue-400 focus:ring-0
                                  focus:outline-none transition-colors">
                    @error('date_souhaitee')
                    <p class="text-red-500 text-xs mt-1">⚠️ {{ $message }}</p>
                    @enderror
                </div>

                <!-- Message -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">
                        💬 Message / Symptômes
                        <span class="text-gray-400 font-normal">(optionnel)</span>
                    </label>
                    <textarea wire:model="message" rows="3"
                              placeholder="Décrivez votre problème dentaire, douleur, ou toute information utile..."
                              class="w-full border-2 border-gray-200 rounded-xl px-4 py-3
                                     text-sm focus:border-blue-400 focus:ring-0
                                     focus:outline-none transition-colors resize-none"></textarea>
                    <p class="text-gray-400 text-xs mt-1">
                        {{-- {{ strlen($message) }}/500 caractères --}}
                        {{ mb_strlen($message ?? '') }}/500 caractères
                    </p>
                </div>

                <!-- Info box -->
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4
                            flex items-start space-x-3">
                    <span class="text-xl flex-shrink-0">ℹ️</span>
                    <div class="text-sm text-blue-700">
                        <p class="font-bold mb-0.5">Comment ça marche ?</p>
                        <p>Votre demande sera envoyée à notre secrétaire par email.
                           Elle vous contactera au <strong>{{ $telephone ?: 'numéro fourni' }}</strong>
                           dans les <strong>24 heures</strong> pour confirmer la date et l'heure.</p>
                    </div>
                </div>

                <!-- Bouton submit -->
                <button type="submit"
                        class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black
                               text-sm hover:bg-blue-700 transition-all shadow-lg
                               hover:shadow-xl hover:-translate-y-0.5 transform">
                    <span wire:loading.remove wire:target="envoyer">
                        📅 Envoyer ma demande de rendez-vous
                    </span>
                    <span wire:loading wire:target="envoyer"
                          class="flex items-center justify-center space-x-2">
                        <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                  d="M4 12a8 8 0 018-8V0C5.373 0 12 0 12 0v4a8 8 0 00-8 8H4z">
                            </path>
                        </svg>
                        <span>Envoi en cours...</span>
                    </span>
                </button>

            </form>
        </div>
        @endif

    </div>
</div>