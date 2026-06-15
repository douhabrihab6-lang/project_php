<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categorie;
use App\Models\Reclamation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un Admin
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Créer un Agent
        $agent = User::updateOrCreate(
            ['email' => 'agent@example.com'],
            [
                'name' => 'Agent Test',
                'password' => Hash::make('password'),
                'role' => 'agent',
            ]
        );

        // Créer un Client
        $client = User::updateOrCreate(
            ['email' => 'client@example.com'],
            [
                'name' => 'Client Test',
                'password' => Hash::make('password'),
                'role' => 'client',
            ]
        );

        // Créer des Catégories
        $cat1 = Categorie::updateOrCreate(['nom' => 'Technique'], ['description' => 'Problèmes techniques', 'couleur' => '#6366f1']);
        $cat2 = Categorie::updateOrCreate(['nom' => 'Facturation'], ['description' => 'Questions sur les factures', 'couleur' => '#10b981']);
        $cat3 = Categorie::updateOrCreate(['nom' => 'Commercial'], ['description' => 'Offres et contrats', 'couleur' => '#f59e0b']);

        // Créer des Réclamations
        Reclamation::create([
            'titre' => 'Problème de connexion internet',
            'description' => 'Ma connexion est très lente depuis hier soir.',
            'statut' => 'nouvelle',
            'priorite' => 'haute',
            'categorie_id' => $cat1->id,
            'client_id' => $client->id,
        ]);

        Reclamation::create([
            'titre' => 'Erreur sur ma dernière facture',
            'description' => 'On m\'a prélevé deux fois le montant de l\'abonnement.',
            'statut' => 'en_cours',
            'priorite' => 'urgente',
            'categorie_id' => $cat2->id,
            'client_id' => $client->id,
            'agent_id' => $agent->id,
        ]);

        Reclamation::create([
            'titre' => 'Demande d\'information forfait',
            'description' => 'Je souhaite connaître les détails du forfait Premium.',
            'statut' => 'resolue',
            'priorite' => 'basse',
            'categorie_id' => $cat3->id,
            'client_id' => $client->id,
            'agent_id' => $agent->id,
            'date_resolution' => now(),
            'note_resolution' => 'Informations envoyées par email.',
        ]);
    }
}
