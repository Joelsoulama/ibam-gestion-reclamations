<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Filiere;
use App\Models\Matiere;
use App\Models\Etudiant;
use App\Models\Enseignant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer les rôles et permissions
        $this->createRolesAndPermissions();
        
        // Créer les filières
        $this->createFilieres();
        
        // Créer les utilisateurs de test
        $this->createUsers();
    }

    private function createRolesAndPermissions()
    {
        // Créer les rôles
        $etudiantRole = Role::create(['name' => 'etudiant']);
        $enseignantRole = Role::create(['name' => 'enseignant']);
        $scolariteRole = Role::create(['name' => 'scolarite']);
        $daRole = Role::create(['name' => 'directeur_academique']);

        // Créer les permissions
        $permissions = [
            'creer_demande',
            'modifier_demande',
            'deposer_demande',
            'voir_demandes',
            'verifier_demande',
            'rejeter_demande',
            'transmettre_demande',
            'imputer_demande',
            'traiter_demande',
            'corriger_note',
            'gerer_utilisateurs',
            'voir_statistiques',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assigner les permissions aux rôles
        $etudiantRole->givePermissionTo(['creer_demande', 'modifier_demande', 'deposer_demande', 'voir_demandes']);
        $enseignantRole->givePermissionTo(['voir_demandes', 'traiter_demande']);
        $scolariteRole->givePermissionTo(['voir_demandes', 'verifier_demande', 'rejeter_demande', 'transmettre_demande', 'corriger_note']);
        $daRole->givePermissionTo(Permission::all());
    }

    private function createFilieres()
    {
        $filieres = [
            ['nom' => 'Informatique', 'code' => 'INFO', 'description' => 'Filière Informatique'],
            ['nom' => 'Mathématiques', 'code' => 'MATH', 'description' => 'Filière Mathématiques'],
            ['nom' => 'Physique', 'code' => 'PHYS', 'description' => 'Filière Physique'],
        ];

        foreach ($filieres as $filiereData) {
            $filiere = Filiere::create($filiereData);
            
            // Créer des matières pour chaque filière
            $this->createMatieres($filiere);
        }
    }

    private function createMatieres($filiere)
    {
        $matieres = [];
        
        switch ($filiere->code) {
            case 'INFO':
                $matieres = [
                    ['nom' => 'Programmation Web', 'code' => 'PROG_WEB', 'coefficient' => 3],
                    ['nom' => 'Base de Données', 'code' => 'BDD', 'coefficient' => 3],
                    ['nom' => 'Algorithmes', 'code' => 'ALGO', 'coefficient' => 4],
                ];
                break;
            case 'MATH':
                $matieres = [
                    ['nom' => 'Analyse', 'code' => 'ANALYSE', 'coefficient' => 4],
                    ['nom' => 'Algèbre', 'code' => 'ALGEBRE', 'coefficient' => 4],
                    ['nom' => 'Probabilités', 'code' => 'PROBA', 'coefficient' => 3],
                ];
                break;
            case 'PHYS':
                $matieres = [
                    ['nom' => 'Mécanique', 'code' => 'MECA', 'coefficient' => 4],
                    ['nom' => 'Thermodynamique', 'code' => 'THERMO', 'coefficient' => 3],
                    ['nom' => 'Électromagnétisme', 'code' => 'ELECTRO', 'coefficient' => 3],
                ];
                break;
        }

        foreach ($matieres as $matiereData) {
            $matiereData['filiere_id'] = $filiere->id;
            Matiere::create($matiereData);
        }
    }

    private function createUsers()
    {
        // Directeur Académique
        $da = User::create([
            'name' => 'Directeur Académique',
            'email' => 'da@ibam.edu',
            'password' => Hash::make('password'),
            'type' => 'directeur_academique',
        ]);
        $da->assignRole('directeur_academique');

        // Scolarité
        $scolarite = User::create([
            'name' => 'Service Scolarité',
            'email' => 'scolarite@ibam.edu',
            'password' => Hash::make('password'),
            'type' => 'scolarite',
        ]);
        $scolarite->assignRole('scolarite');

        // Enseignant
        $enseignantUser = User::create([
            'name' => 'Prof. Martin Dupont',
            'email' => 'enseignant@ibam.edu',
            'password' => Hash::make('password'),
            'type' => 'enseignant',
        ]);
        $enseignantUser->assignRole('enseignant');

        Enseignant::create([
            'user_id' => $enseignantUser->id,
            'numero_enseignant' => 'ENS001',
            'prenom' => 'Martin',
            'nom' => 'Dupont',
            'grade' => 'Professeur',
            'specialite' => 'Informatique',
        ]);

        // Étudiant
        $etudiantUser = User::create([
            'name' => 'Jean Kouassi',
            'email' => 'etudiant@ibam.edu',
            'password' => Hash::make('password'),
            'type' => 'etudiant',
        ]);
        $etudiantUser->assignRole('etudiant');

        $filiere = Filiere::where('code', 'INFO')->first();
        Etudiant::create([
            'user_id' => $etudiantUser->id,
            'numero_etudiant' => 'ETU001',
            'prenom' => 'Jean',
            'nom' => 'Kouassi',
            'niveau' => 'L3',
            'filiere_id' => $filiere->id,
            'annee_academique' => date('Y'),
        ]);
    }
}