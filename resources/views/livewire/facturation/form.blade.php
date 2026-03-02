<div class="max-w-xl mx-auto">

    <div class="flex items-center space-x-3 mb-6">
        <a href="{{ route('factures.index') }}" class="text-gray-400 hover:text-gray-600 text-sm">← Retour</a>
        <h2 class="text-2xl font-bold text-gray-800">💰 Facture</h2>
    </div>

    <!-- Info RDV -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-5 text-sm">
        <p class="font-semibold text-blue-800">
            {{ $rendezvous->patient->nom_complet }}
        </p>
        <p class="text-blue-600">
            {{ $rendezvous->service->nom }}
            — {{ $rendezvous->date_heure->format('d/m/Y H:i') }}
        </p>
        <p class="text-blue-500 text-xs">
            Dr. {{ $rendezvous->dentiste->user->name }}
        </p>
    </div>

    <form wire:submit.prevent="save">

        <div class="bg-white rounded-xl shadow p-6 space-y-4">

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label class="text-sm font-medium">Montant total</label>
                    <input wire:model.live="montant_total" type="number" step="0.01"
                           class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="text-sm font-medium">Remise (%)</label>
                    <input wire:model.live="remise" type="number" step="0.01"
                           class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="text-sm font-medium">Mutuelle</label>
                    <input wire:model.live="montant_mutuelle" type="number" step="0.01"
                           class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="text-sm font-medium">Montant payé</label>
                    <input wire:model.live="montant_paye" type="number" step="0.01"
                           class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="text-sm font-medium">Mode paiement</label>
                    <select wire:model="mode_paiement"
                            class="w-full border rounded-lg px-3 py-2 text-sm">
                        <option value="especes">Espèces</option>
                        <option value="carte">Carte</option>
                        <option value="cheque">Chèque</option>
                        <option value="virement">Virement</option>
                    </select>
                </div>

                <div class="col-span-2">
                    <label class="text-sm font-medium">Notes</label>
                    <textarea wire:model="notes"
                              class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
                </div>

            </div>

            <!-- RÉCAP -->
            <div class="bg-gray-50 rounded-lg p-4 border text-sm">

                <div class="flex justify-between">
                    <span>Montant brut</span>
                    <span>{{ number_format($montant_total, 2) }} MAD</span>
                </div>

                <div class="flex justify-between text-red-500">
                    <span>Remise</span>
                    <span>- {{ number_format($montant_total * $remise / 100, 2) }} MAD</span>
                </div>

                <div class="flex justify-between text-blue-500">
                    <span>Mutuelle</span>
                    <span>- {{ number_format($montant_mutuelle, 2) }} MAD</span>
                </div>

                <div class="flex justify-between text-green-600">
                    <span>Payé</span>
                    <span>- {{ number_format($montant_paye, 2) }} MAD</span>
                </div>

                <div class="flex justify-between font-bold border-t pt-2 mt-2">
                    <span>Restant dû</span>
                    <span class="{{ $this->montant_restant <= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ number_format($this->montant_restant, 2) }} MAD
                    </span>
                </div>

                <div class="mt-2 text-center">
                    <span class="px-3 py-1 rounded-full text-xs font-medium
                        @if($this->statut_paiement === 'paye') bg-green-100 text-green-700
                        @elseif($this->statut_paiement === 'partiel') bg-yellow-100 text-yellow-700
                        @else bg-red-100 text-red-700 @endif">
                        Statut : {{ ucfirst($this->statut_paiement) }}
                    </span>
                </div>

            </div>

        </div>

        <div class="flex justify-end mt-5">
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                💾 Enregistrer
            </button>
        </div>

    </form>

</div>