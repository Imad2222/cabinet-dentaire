<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-blue-50 via-white to-blue-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-sm w-full">
            <!-- Logo / Icône dentaire -->
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-blue-600 text-white shadow-lg text-3xl">
                    🦷
                </div>
                <h2 class="mt-4 text-2xl font-bold text-gray-800">Cabinet Dentaire</h2>
                <p class="text-sm text-gray-500">Connectez-vous à votre espace</p>
            </div>

            <!-- Carte blanche -->
            <div class="bg-white rounded-xl shadow-xl p-6">
                <x-validation-errors class="mb-4" />

                @session('status')
                    <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 border border-green-200 rounded-lg p-3">
                        {{ $value }}
                    </div>
                @endsession

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-label for="email" value="{{ __('Email') }}" class="text-gray-600 text-sm font-medium" />
                        <x-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="votre@email.com" />
                    </div>

                    <div>
                        <x-label for="password" value="{{ __('Mot de passe') }}" class="text-gray-600 text-sm font-medium" />
                        <x-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="flex items-center">
                            <x-checkbox id="remember_me" name="remember" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" />
                            <span class="ml-2 text-xs text-gray-600">{{ __('Se souvenir de moi') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-xs text-blue-600 hover:text-blue-800 font-medium" href="{{ route('password.request') }}">
                                {{ __('Mot de passe oublié ?') }}
                            </a>
                        @endif
                    </div>

                    <div>
                        <x-button class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            {{ __('Se connecter') }}
                        </x-button>
                    </div>
                </form>

                @if (Route::has('register'))
                    <p class="mt-6 text-center text-xs text-gray-500">
                        Pas encore de compte ?
                        <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-800">Créer un compte</a>
                    </p>
                @endif
            </div>

            <!-- Footer discret -->
            <p class="mt-4 text-center text-xs text-gray-400">© 2026 Cabinet Dentaire. Tous droits réservés.</p>
        </div>
    </div>
</x-guest-layout>