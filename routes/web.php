<?php
use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\Patients\PatientIndex;
use App\Livewire\Patients\PatientForm;
use App\Livewire\Patients\PatientShow;
use App\Livewire\Rendezvous\RendezvousIndex;
use App\Livewire\Rendezvous\RendezvousForm;
use App\Livewire\DossierMedical\DossierForm;
use App\Livewire\Facturation\FactureIndex;
use App\Livewire\Facturation\FactureForm;
use App\Livewire\Dentistes\DentisteIndex;
use App\Livewire\Dentistes\DentisteForm;
use App\Livewire\Services\ServiceIndex;
use App\Livewire\Services\ServiceForm;
use App\Livewire\Admin\UtilisateursIndex;
use App\Livewire\Site\PageAccueil;
use App\Livewire\Site\DemandeRendezvous;

// ============================================
// ROUTES PUBLIQUES — sans connexion requise
// ============================================
Route::get('/', PageAccueil::class)->name('accueil');
Route::get('/accueil', PageAccueil::class)->name('site.accueil');
Route::get('/demande-rdv', DemandeRendezvous::class)->name('demande.rdv');

// ============================================
// ROUTES PRIVÉES — connexion requise
// ============================================
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // Patients
    Route::get('/patients', PatientIndex::class)->name('patients.index');
    Route::get('/patients/creer', PatientForm::class)->name('patients.create');
    Route::get('/patients/{patient}/modifier', PatientForm::class)->name('patients.edit');
    Route::get('/patients/{patient}', PatientShow::class)->name('patients.show');

    // Rendez-vous
    Route::get('/rendezvous', RendezvousIndex::class)->name('rendezvous.index');
    Route::get('/rendezvous/creer', RendezvousForm::class)->name('rendezvous.create');
    Route::get('/rendezvous/{rendezvous}/modifier', RendezvousForm::class)->name('rendezvous.edit');

    // Dossiers
    Route::get('/dossiers/{rendezvous}', DossierForm::class)->name('dossiers.form');

    // Factures
    Route::get('/factures', FactureIndex::class)->name('factures.index');
    Route::get('/factures/{rendezvous}', FactureForm::class)->name('factures.form');

    // Dentistes
    Route::get('/dentistes', DentisteIndex::class)->name('dentistes.index');
    Route::get('/dentistes/creer', DentisteForm::class)->name('dentistes.create');
    Route::get('/dentistes/{dentiste}/modifier', DentisteForm::class)->name('dentistes.edit');

    // Services
    Route::get('/services', ServiceIndex::class)->name('services.index');
    Route::get('/services/creer', ServiceForm::class)->name('services.create');
    Route::get('/services/{service}/modifier', ServiceForm::class)->name('services.edit');

    // Admin
    Route::get('/admin/utilisateurs', UtilisateursIndex::class)
        ->middleware('role:admin')
        ->name('admin.utilisateurs');
});