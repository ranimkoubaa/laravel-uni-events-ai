<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::where('email', 'communication@iit.tn')->value('id');

        $posts = [
            [
                'slug' => 'retour-tech-summit-2026',
                'title' => 'Retour sur le Tech Summit 2025',
                'excerpt' => 'Plus de 280 participants, 12 intervenants et des projets étudiants.',
                'category' => 'Conférence',
                'image' => 'assets/img/blog/blog-1.jpg',
                'days_ago' => 2,
                'event_slug' => 'iit-tech-summit-2026',
                'content' => "Le Tech Summit 2025 a réuni plus de 280 participants autour de l'IA et de la cybersécurité.\n\n12 intervenants ont parlé et les ateliers étaient complets. Les projets étudiants ont clos la journée.",
            ],
            [
                'slug' => 'atelier-laravel-inscriptions-ouvertes',
                'title' => 'Atelier Laravel & MySQL : inscriptions ouvertes',
                'excerpt' => 'Quarante places pour apprendre Laravel et MySQL.',
                'category' => 'Atelier',
                'image' => 'assets/img/blog/blog-2.jpg',
                'days_ago' => 5,
                'event_slug' => 'atelier-laravel-mysql',
                'content' => "L'atelier dure quatre heures et couvre Laravel et MySQL.\n\nAu programme : MVC, migrations et Eloquent. Inscription en ligne sur la page de l'événement.",
            ],
            [
                'slug' => 'hackathon-24h-innover',
                'title' => 'Hackathon 24h : un projet pour le campus',
                'excerpt' => '24 heures pour créer un service numérique utile au campus.',
                'category' => 'Hackathon',
                'image' => 'assets/img/blog/blog-3.jpg',
                'days_ago' => 9,
                'event_slug' => 'hackathon-iit-innovation',
                'content' => "Le Hackathon IIT Innovation dure 24 heures.\n\nLe défi : créer un service numérique pour le campus avec l'aide de mentors. Inscriptions par équipe de deux à cinq personnes, avec trois prix à gagner.",
            ],
            [
                'slug' => 'journee-carriere-conseils',
                'title' => 'Journée Carrière : cinq conseils pour l\'entretien',
                'excerpt' => 'Les recruteurs donnent leurs conseils avant la Journée Carrière.',
                'category' => 'Carrière',
                'image' => 'assets/img/blog/blog-4.jpg',
                'days_ago' => 14,
                'event_slug' => 'journee-carriere-iit',
                'content' => "Avant la Journée Carrière, les entreprises donnent leurs conseils.\n\nPréparez un CV clair, renseignez-vous sur les entreprises et préparez vos questions. Arrivez en avance et envoyez un message de remerciement après.",
            ],
            [
                'slug' => 'conference-ia-societe-programme',
                'title' => 'IA & Société : le programme de la conférence',
                'excerpt' => 'Trois sessions sur les usages de l\'IA et ses enjeux éthiques.',
                'category' => 'Actualité',
                'image' => 'assets/img/blog/blog-5.jpg',
                'days_ago' => 20,
                'event_slug' => 'conference-ia-societe',
                'content' => "La conférence est ouverte à tous.\n\nTrois sessions : usages de l'IA, biais et protection des données, puis débat avec le public. Entrée gratuite à l'amphithéâtre.",
            ],
            [
                'slug' => 'clubs-etudiants-saison-2026',
                'title' => 'Les clubs étudiants en 2026',
                'excerpt' => 'Informatique, robotique, culture, sport : les activités des clubs de l\'IIT.',
                'category' => 'Vie étudiante',
                'image' => 'assets/img/blog/blog-6.jpg',
                'days_ago' => 27,
                'event_slug' => null,
                'content' => "Les clubs ont présenté leur programme pour 2026.\n\nAu menu : ateliers, compétitions, sorties et actions solidaires. Les inscriptions sont ouvertes à tous les étudiants.",
            ],
        ];

        foreach ($posts as $data) {
            $eventId = $data['event_slug']
                ? Event::where('slug', $data['event_slug'])->value('id')
                : null;

            Post::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => $data['content'],
                    'category' => $data['category'],
                    'image' => $data['image'],
                    'event_id' => $eventId,
                    'user_id' => $authorId,
                    'is_published' => true,
                    'published_at' => now()->subDays($data['days_ago'])->setTime(10, 0),
                ],
            );
        }
    }
}
