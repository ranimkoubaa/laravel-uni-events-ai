<?php

namespace Database\Seeders;

use App\Models\TicketType;
use Illuminate\Database\Seeder;

class TicketTypeSeeder extends Seeder
{
    public function run(): void
    {
        $tickets = [
            [
                'name' => 'Étudiant',
                'slug' => 'etudiant',
                'price' => 0,
                'description' => 'Gratuit pour les étudiants de l\'IIT et des universités partenaires.',
                'features' => [
                    'Événements gratuits',
                    'Inscription en ligne',
                    'Conférences',
                    'Ateliers',
                    'Alertes événements',
                ],
                'max_people' => 1,
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Participation complète',
                'slug' => 'participation-complete',
                'price' => 50,
                'description' => 'Accès à tout le programme de l\'événement.',
                'features' => [
                    'Toutes les conférences',
                    'Ateliers pratiques',
                    'Pause-café incluse',
                    'Support de formation',
                    'Certificat',
                    'Échanges avec les intervenants',
                ],
                'max_people' => 3,
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Groupe',
                'slug' => 'groupe',
                'price' => 30,
                'description' => 'Tarif réduit par personne dès 3 participants.',
                'features' => [
                    'Inscription en groupe',
                    'Conférences',
                    'Ateliers',
                    'Pause-café incluse',
                    'Certificat',
                ],
                'max_people' => 10,
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($tickets as $ticket) {
            TicketType::updateOrCreate(['slug' => $ticket['slug']], $ticket);
        }
    }
}
