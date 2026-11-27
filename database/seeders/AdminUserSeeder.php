<?php

namespace Database\Seeders;

use App\Models\Compte;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@iit.tn',
                'name' => 'Administrateur IIT',
                'prenom' => 'Direction',
                'role' => 'administrateur',
                'is_admin' => true,
                'telephone' => '+216 74 000 000',
            ],
            [
                'email' => 'communication@iit.tn',
                'name' => 'Équipe Communication IIT',
                'prenom' => 'Service',
                'role' => 'administrateur',
                'is_admin' => true,
                'telephone' => '+216 74 000 001',
            ],
            [
                'email' => 'organisateur@iit.tn',
                'name' => 'Bureau des événements',
                'prenom' => 'Organisation',
                'role' => 'organisateur',
                'is_admin' => false,
                'telephone' => '+216 74 000 002',
            ],
            [
                'email' => 'participant@iit.tn',
                'name' => 'Étudiant IIT',
                'prenom' => 'Mohamed',
                'role' => 'participant',
                'is_admin' => false,
                'telephone' => '+216 20 000 000',
            ],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'prenom' => $data['prenom'],
                    'password' => 'password',
                    'role' => $data['role'],
                    'is_admin' => $data['is_admin'],
                    'telephone' => $data['telephone'],
                    'is_active' => true,
                ],
            );

            Compte::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'profil' => $user->role_label,
                    'date_creation' => $user->created_at?->toDateString() ?? now()->toDateString(),
                    'etat' => 'actif',
                ],
            );
        }
    }
}
