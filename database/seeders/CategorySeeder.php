<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Conférence',
                'slug' => 'conference',
                'color' => '#b3261e',
                'description' => 'Conférences, keynotes et tables rondes.',
            ],
            [
                'name' => 'Atelier',
                'slug' => 'atelier',
                'color' => '#1e4b9a',
                'description' => 'Ateliers pratiques et travaux dirigés en petits groupes.',
            ],
            [
                'name' => 'Hackathon',
                'slug' => 'hackathon',
                'color' => '#3457a6',
                'description' => 'Compétitions et marathons de programmation.',
            ],
            [
                'name' => 'Carrière',
                'slug' => 'carriere',
                'color' => '#1b7f72',
                'description' => 'Journées carrière, rencontres entreprises et coaching.',
            ],
            [
                'name' => 'Culture',
                'slug' => 'culture',
                'color' => '#b7791f',
                'description' => 'Soirées et activités culturelles de l\'IIT.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
