<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-blue-50 via-white to-blue-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-sm w-full">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-blue-600 text-white shadow-lg text-3xl">
                    🦷
                </div>
                <h2 class="mt-4 text-2xl font-bold text-gray-800">Nouveau mot de passe</h2>
                <p class="text-sm text-gray-500">Choisissez un mot de passe sécurisé</p>
            </div>

            <div class="bg-white rounded-xl shadow-xl p-6">
                <x-validation-errors class="mb-4" />

                <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div>
                        <x-label for="email" value="{{ __('Email') }}" class="text-gray-600 text-sm font-medium" />
                        <x-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50" type="email" name="email" :value="old('email', $request->email)" required readonly />
                    </div>

                    <div>
                        <x-label for="password" value="{{ __('Nouveau mot de passe') }}" class="text-gray-600 text-sm font-medium" />
                        <x-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                    </div>

                    <div>
                        <x-label for="password_confirmation" value="{{ __('Confirmer') }}" class="text-gray-600 text-sm font-medium" />
                        <x-input id="password_confirmation" class="block mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                    </div>

                    <div>
                        <x-button class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            {{ __('Réinitialiser') }}
                        </x-button>
                    </div>
                </form>
            </div>
            <p class="mt-4 text-center text-xs text-gray-400">© 2026 Cabinet Dentaire</p>
        </div>
    </div>
</x-guest-layout>