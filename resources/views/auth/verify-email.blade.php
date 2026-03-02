<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-blue-50 via-white to-blue-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-sm w-full">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-blue-600 text-white shadow-lg text-3xl">
                    🦷
                </div>
                <h2 class="mt-4 text-2xl font-bold text-gray-800">Vérification requise</h2>
                <p class="text-sm text-gray-500">Validez votre adresse email pour continuer</p>
            </div>

            <div class="bg-white rounded-xl shadow-xl p-6">
                <div class="mb-4 text-sm text-gray-600 text-center">
                    {{ __('Avant de continuer, veuillez vérifier votre email en cliquant sur le lien que nous vous avons envoyé.') }}
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 border border-green-200 rounded-lg p-3 text-center">
                        {{ __('Un nouveau lien de vérification a été envoyé à votre adresse email.') }}
                    </div>
                @endif

                <div class="mt-6 space-y-3">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <x-button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                            {{ __('Renvoyer l\'email') }}
                        </x-button>
                    </form>

                    <div class="flex justify-between text-xs">
                        <a href="{{ route('profile.show') }}" class="font-medium text-blue-600 hover:text-blue-800">
                            {{ __('Modifier le profil') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="font-medium text-gray-500 hover:text-gray-700">
                                {{ __('Déconnexion') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <p class="mt-4 text-center text-xs text-gray-400">© 2026 Cabinet Dentaire</p>
        </div>
    </div>
</x-guest-layout>