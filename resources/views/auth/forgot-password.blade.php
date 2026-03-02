<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-blue-50 via-white to-blue-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-sm w-full">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-blue-600 text-white shadow-lg text-3xl">
                    🦷
                </div>
                <h2 class="mt-4 text-2xl font-bold text-gray-800">Mot de passe oublié ?</h2>
                <p class="text-sm text-gray-500">Saisissez votre email pour recevoir un lien de réinitialisation</p>
            </div>

            <div class="bg-white rounded-xl shadow-xl p-6">
                @session('status')
                    <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 border border-green-200 rounded-lg p-3">
                        {{ $value }}
                    </div>
                @endsession

                <x-validation-errors class="mb-4" />

                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-label for="email" value="{{ __('Email') }}" class="text-gray-600 text-sm font-medium" />
                        <x-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="votre@email.com" />
                    </div>

                    <div>
                        <x-button class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            {{ __('Envoyer le lien') }}
                        </x-button>
                    </div>
                </form>

                <p class="mt-4 text-center text-xs text-gray-500">
                    <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800">Retour à la connexion</a>
                </p>
            </div>
            <p class="mt-4 text-center text-xs text-gray-400">© 2026 Cabinet Dentaire</p>
        </div>
    </div>
</x-guest-layout>