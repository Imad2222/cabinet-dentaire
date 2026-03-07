<?php
// app/Livewire/Site/DemandeRendezvous.php
namespace App\Livewire\Site;

use Livewire\Component;
use App\Models\DemandeRdv;
use App\Models\Service;
use App\Models\Dentiste;
use App\Mail\DemandeRdvMail;
use Illuminate\Support\Facades\Mail;

class DemandeRendezvous extends Component
{
    public string $nom               = '';
    public string $prenom            = '';
    public string $telephone         = '';
    public string $email             = '';
    public string $service_souhaite  = '';
    public string $dentiste_souhaite = '';
    public string $date_souhaitee    = '';
    public string $message           = '';
    public bool   $envoye            = false;
    public bool   $erreur_mail       = false;

    protected function rules(): array
    {
        return [
            'nom'              => 'required|string|max:100',
            'prenom'           => 'required|string|max:100',
            'telephone'        => 'required|string|max:20',
            'email'            => 'nullable|email|max:100',
            'service_souhaite' => 'nullable|string',
            'date_souhaitee'   => 'nullable|date|after:today',
            'message'          => 'nullable|string|max:500',
        ];
    }

    public function envoyer(): void
    {
        $this->validate();
        $this->erreur_mail = false;

        // Sauvegarder dans la base
        $demande = DemandeRdv::create([
            'nom'               => $this->nom,
            'prenom'            => $this->prenom,
            'telephone'         => $this->telephone,
            'email'             => $this->email,
            'service_souhaite'  => $this->service_souhaite,
            'dentiste_souhaite' => $this->dentiste_souhaite,
            'date_souhaitee'    => $this->date_souhaitee ?: null,
            'message'           => $this->message,
            'statut'            => 'nouvelle',
        ]);

        // Envoyer email à l'admin du cabinet
        try {
            Mail::to('zouibi28@gmail.com')
                ->send(new DemandeRdvMail($demande));
        } catch (\Exception $e) {
            // L'email a échoué mais la demande est sauvegardée
            $this->erreur_mail = true;
        }

        $this->envoye = true;
        $this->reset(['nom','prenom','telephone','email',
                      'service_souhaite','dentiste_souhaite',
                      'date_souhaitee','message']);
    }

    public function render()
    {
        $services  = Service::where('actif', true)->get();
        $dentistes = Dentiste::with('user')->where('actif', true)->get();

        return view('livewire.site.demande-rdv', compact('services', 'dentistes'))
            ->layout('layouts.site');
    }
}