<?php

namespace Database\Seeders;

use App\Models\Salle;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        $salles = [
            ['nom' => 'Amphithéâtre IIT', 'capacite' => 300, 'batiment' => 'Bâtiment A'],
            ['nom' => 'Laboratoire informatique', 'capacite' => 40, 'batiment' => 'Bâtiment B'],
            ['nom' => 'Laboratoire réseau', 'capacite' => 35, 'batiment' => 'Bâtiment B'],
            ['nom' => 'Salle de formation IIT', 'capacite' => 60, 'batiment' => 'Bâtiment A'],
            ['nom' => 'Hall principal IIT', 'capacite' => 500, 'batiment' => 'Bâtiment A'],
            ['nom' => 'Théâtre IIT', 'capacite' => 200, 'batiment' => 'Campus'],
            ['nom' => 'Espace Innovation IIT', 'capacite' => 120, 'batiment' => 'Bâtiment C'],
            ['nom' => 'Campus IIT', 'capacite' => 600, 'batiment' => 'Campus'],
        ];

        foreach ($salles as $salle) {
            Salle::updateOrCreate(['nom' => $salle['nom']], $salle);
        }
    }
}
