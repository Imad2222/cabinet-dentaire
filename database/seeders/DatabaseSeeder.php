<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Dentiste;
use App\Models\Service;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer les rôles
        $roles = ['admin', 'dentiste', 'secretaire', 'patient'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Permissions
        $permissions = [
            'voir-patients', 'creer-patients', 'modifier-patients', 'supprimer-patients',
            'voir-rdv', 'creer-rdv', 'modifier-rdv', 'annuler-rdv',
            'voir-dossiers', 'creer-dossiers', 'modifier-dossiers',
            'voir-factures', 'creer-factures', 'modifier-factures',
            'voir-dentistes', 'creer-dentistes', 'modifier-dentistes',
            'voir-services', 'creer-services', 'modifier-services',
            'voir-rapports', 'gerer-utilisateurs',
        ];
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Admin a toutes les permissions
        Role::findByName('admin')->givePermissionTo(Permission::all());

        // Dentiste permissions
        Role::findByName('dentiste')->givePermissionTo([
            'voir-patients', 'voir-rdv', 'modifier-rdv',
            'voir-dossiers', 'creer-dossiers', 'modifier-dossiers',
            'voir-factures',
        ]);

        // Secrétaire permissions
        Role::findByName('secretaire')->givePermissionTo([
            'voir-patients', 'creer-patients', 'modifier-patients',
            'voir-rdv', 'creer-rdv', 'modifier-rdv', 'annuler-rdv',
            'voir-factures', 'creer-factures', 'modifier-factures',
            'voir-dentistes',
        ]);

        // Créer Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@cabinet.ma'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('Admin@1234!'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        // Créer 5 Dentistes
        $dentistesData = [
            ['name' => 'Dr. Ahmed Benali',   'email' => 'ahmed@cabinet.ma',   'specialite' => 'Orthodontie'],
            ['name' => 'Dr. Fatima Zahra',   'email' => 'fatima@cabinet.ma',  'specialite' => 'Chirurgie Orale'],
            ['name' => 'Dr. Youssef Idrissi','email' => 'youssef@cabinet.ma', 'specialite' => 'Pédodontie'],
            ['name' => 'Dr. Sara Alami',     'email' => 'sara@cabinet.ma',    'specialite' => 'Endodontie'],
            ['name' => 'Dr. Karim Tazi',     'email' => 'karim@cabinet.ma',   'specialite' => 'Implantologie'],
        ];

        foreach ($dentistesData as $i => $d) {
            $user = User::firstOrCreate(
                ['email' => $d['email']],
                [
                    'name'               => $d['name'],
                    'password'           => Hash::make('Dentiste@1234!'),
                    'email_verified_at'  => now(),
                ]
            );
            $user->assignRole('dentiste');

            Dentiste::firstOrCreate(['user_id' => $user->id], [
                'specialite'               => $d['specialite'],
                'telephone_professionnel'  => '0600' . rand(100000, 999999),
                'numero_ordre'             => 'OR' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'jours_travail'            => json_encode(['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi']),
                'heure_debut'              => '08:00',
                'heure_fin'                => '18:00',
                'duree_consultation'       => 30,
            ]);
        }

        // Créer Secrétaire
        $sec = User::firstOrCreate(
            ['email' => 'secretaire@cabinet.ma'],
            [
                'name'              => 'Marie Secrétaire',
                'password'          => Hash::make('Secretaire@1234!'),
                'email_verified_at' => now(),
            ]
        );
        $sec->assignRole('secretaire');

        // Services dentaires
        $services = [
            ['nom' => 'Détartrage',           'prix' => 300,   'duree_estimee' => 45,  'categorie' => 'prevention',   'couleur' => '#10B981'],
            ['nom' => 'Extraction simple',    'prix' => 400,   'duree_estimee' => 30,  'categorie' => 'chirurgie',    'couleur' => '#EF4444'],
            ['nom' => 'Extraction complexe',  'prix' => 800,   'duree_estimee' => 60,  'categorie' => 'chirurgie',    'couleur' => '#DC2626'],
            ['nom' => 'Plombage',             'prix' => 350,   'duree_estimee' => 45,  'categorie' => 'soin',         'couleur' => '#3B82F6'],
            ['nom' => 'Dévitalisation',       'prix' => 1200,  'duree_estimee' => 90,  'categorie' => 'soin',         'couleur' => '#8B5CF6'],
            ['nom' => 'Couronne céramique',   'prix' => 3500,  'duree_estimee' => 60,  'categorie' => 'prothese',     'couleur' => '#F59E0B'],
            ['nom' => 'Blanchiment dentaire', 'prix' => 2000,  'duree_estimee' => 90,  'categorie' => 'esthetique',   'couleur' => '#EC4899'],
            ['nom' => 'Appareil orthodontique','prix' => 8000, 'duree_estimee' => 60,  'categorie' => 'ortho',        'couleur' => '#6366F1'],
            ['nom' => 'Implant dentaire',     'prix' => 12000, 'duree_estimee' => 120, 'categorie' => 'chirurgie',    'couleur' => '#14B8A6'],
            ['nom' => 'Consultation initiale','prix' => 150,   'duree_estimee' => 30,  'categorie' => 'consultation', 'couleur' => '#64748B'],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['nom' => $service['nom']], $service);
        }
    }
}