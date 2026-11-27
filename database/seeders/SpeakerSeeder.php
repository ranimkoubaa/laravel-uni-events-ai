<?php

namespace Database\Seeders;

use App\Models\Speaker;
use Illuminate\Database\Seeder;

class SpeakerSeeder extends Seeder
{
    public function run(): void
    {
        $speakers = [
            [
                'name' => 'Dr. Amine Ben Salah',
                'slug' => 'amine-ben-salah',
                'role' => 'Enseignant en IA',
                'organization' => 'IIT - Département Informatique',
                'bio' => 'Docteur en IA, Amine enseigne à l\'IIT. Il travaille sur l\'apprentissage automatique.',
                'photo' => 'assets/img/speakers/speaker-1.jpg',
                'email' => 'amine.bensalah@iit.tn',
                'linkedin' => 'https://www.linkedin.com/in/iit-tn',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Mme Ines Trabelsi',
                'slug' => 'ines-trabelsi',
                'role' => 'Consultante cybersécurité',
                'organization' => 'IIT - Pôle Cybersécurité',
                'bio' => 'Consultante en sécurité, Ines parle des bonnes pratiques et de la protection des données.',
                'photo' => 'assets/img/speakers/speaker-2.jpg',
                'email' => 'ines.trabelsi@iit.tn',
                'linkedin' => 'https://www.linkedin.com/in/iit-tn',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'M. Yassine Gharbi',
                'slug' => 'yassine-gharbi',
                'role' => 'Développeur web & formateur Laravel',
                'organization' => 'IIT - Club Informatique',
                'bio' => 'Yassine anime les ateliers web de l\'IIT et encadre les projets d\'étudiants.',
                'photo' => 'assets/img/speakers/speaker-3.jpg',
                'email' => 'yassine.gharbi@iit.tn',
                'linkedin' => 'https://www.linkedin.com/in/iit-tn',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Dr. Salma Kammoun',
                'slug' => 'salma-kammoun',
                'role' => 'Docteure en Data Science',
                'organization' => 'IIT - Laboratoire de recherche',
                'bio' => 'Salma enseigne la data science et travaille sur des projets de recherche.',
                'photo' => 'assets/img/speakers/speaker-4.jpg',
                'email' => 'salma.kammoun@iit.tn',
                'linkedin' => 'https://www.linkedin.com/in/iit-tn',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'M. Mehdi Jlassi',
                'slug' => 'mehdi-jlassi',
                'role' => 'Ingénieur Cloud & DevOps',
                'organization' => 'Partenaire technologique IIT',
                'bio' => 'Mehdi travaille dans le cloud et explique son expérience aux étudiants de l\'IIT.',
                'photo' => 'assets/img/speakers/speaker-5.jpg',
                'email' => 'mehdi.jlassi@iit.tn',
                'linkedin' => 'https://www.linkedin.com/in/iit-tn',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Mme Rania Bouaziz',
                'slug' => 'rania-bouaziz',
                'role' => 'Responsable communication',
                'organization' => 'Institut International de Technologie',
                'bio' => 'Rania coordonne la communication des événements de l\'IIT.',
                'photo' => 'assets/img/speakers/speaker-6.jpg',
                'email' => 'rania.bouaziz@iit.tn',
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'M. Karim Haddad',
                'slug' => 'karim-haddad',
                'role' => 'Chef de projet digital',
                'organization' => 'IIT Alumni',
                'bio' => 'Diplômé de l\'IIT, Karim travaille sur des projets digitaux et parle de son parcours.',
                'photo' => 'assets/img/team-member/member-7.jpg',
                'email' => 'karim.haddad@iit.tn',
                'linkedin' => 'https://www.linkedin.com/in/iit-tn',
                'is_featured' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Dr. Nour El Houda Cherif',
                'slug' => 'nour-cherif',
                'role' => 'Enseignante en génie logiciel',
                'organization' => 'IIT - Département Informatique',
                'bio' => 'Nour enseigne le génie logiciel et suit les projets Laravel de l\'IIT.',
                'photo' => 'assets/img/team-member/member-2.jpg',
                'email' => 'nour.cherif@iit.tn',
                'is_featured' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'M. Ahmed Feki',
                'slug' => 'ahmed-feki',
                'role' => 'Entrepreneur & mentor',
                'organization' => 'Incubateur IIT',
                'bio' => 'Ahmed accompagne les étudiants qui créent une startup et préparent leur financement.',
                'photo' => 'assets/img/team-member/member-5.jpg',
                'email' => 'ahmed.feki@iit.tn',
                'linkedin' => 'https://www.linkedin.com/in/iit-tn',
                'sort_order' => 9,
            ],
            [
                'name' => 'Mme Sirine Mansour',
                'slug' => 'sirine-mansour',
                'role' => 'Designer UX/UI',
                'organization' => 'Studio partenaire IIT',
                'bio' => 'Sirine conçoit des interfaces et anime les ateliers de design de l\'IIT.',
                'photo' => 'assets/img/team-member/member-9.jpg',
                'email' => 'sirine.mansour@iit.tn',
                'sort_order' => 10,
            ],
        ];

        foreach ($speakers as $speaker) {
            Speaker::updateOrCreate(['slug' => $speaker['slug']], $speaker);
        }
    }
}
