<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Speaker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $base = now()->startOfDay();

        $at = fn (int $dayOffset, string $time) => $base->copy()->addDays($dayOffset)->setTimeFromTimeString($time);

        $events = [
            [
                'slug' => 'iit-tech-summit-2026',
                'title' => 'IIT Tech Summit 2026',
                'category' => 'conference',
                'excerpt' => 'Deux jours de conférences et d\'ateliers sur l\'IA, le cloud et la cybersécurité.',
                'description' => "Deux jours de conférences et d'ateliers sur l'IA, le cloud et la cybersécurité.\n\nOuvert aux étudiants de l'IIT et aux universités partenaires. Attestation de participation à la fin.",
                'image' => 'assets/img/blog/latest-b/latest-1.jpg',
                'start_date' => $at(1, '09:00'),
                'end_date' => $at(2, '17:00'),
                'location' => 'Amphithéâtre IIT',
                'address' => 'Route Mharza',
                'city' => 'Sfax',
                'capacity' => 300,
                'price' => 0,
                'is_free' => true,
                'status' => 'published',
                'is_featured' => true,
                'registration_open' => true,
                'organizer' => 'Direction de la vie estudiantine IIT',
                'speakers' => ['rania-bouaziz', 'amine-ben-salah', 'salma-kammoun', 'yassine-gharbi', 'ines-trabelsi', 'mehdi-jlassi'],
                'sessions' => [
                    [1, '09:00', '11:00', 'Cérémonie d\'ouverture', 'Accueil et présentation du programme.', 'Amphithéâtre IIT', 'rania-bouaziz'],
                    [1, '10:00', '11:00', 'Keynote : l\'IA dans l\'industrie', 'Exemples d\'usage de l\'IA dans l\'industrie tunisienne.', 'Amphithéâtre IIT', 'amine-ben-salah'],
                    [1, '11:30', '12:30', 'Table ronde : innover en Tunisie', 'Discussion avec des entrepreneurs et des chercheurs.', 'Amphithéâtre IIT', 'salma-kammoun'],
                    [1, '14:00', '16:00', 'Atelier : prototyper une application IA', 'Créer un prototype avec Python.', 'Laboratoire informatique', 'yassine-gharbi'],
                    [2, '09:00', '10:30', 'Cybersécurité : tendances 2027', 'Menaces actuelles et bonnes pratiques.', 'Amphithéâtre IIT', 'ines-trabelsi'],
                    [2, '11:00', '12:30', 'Cloud & DevOps : les fondamentaux', 'Bases du cloud et du déploiement automatique.', 'Amphithéâtre IIT', 'mehdi-jlassi'],
                    [2, '14:00', '16:00', 'Présentation des projets étudiants', 'Projets de fin d\'année et remise des attestations.', 'Amphithéâtre IIT', 'amine-ben-salah'],
                ],
            ],
            [
                'slug' => 'atelier-laravel-mysql',
                'title' => 'Atelier Laravel & MySQL',
                'category' => 'atelier',
                'excerpt' => 'Apprendre Laravel, les migrations et les relations MySQL en pratique.',
                'description' => "Atelier de quatre heures sur Laravel et MySQL : MVC, migrations et Eloquent.\n\nApportez un ordinateur ; bases en PHP et SQL requises.",
                'image' => 'assets/img/schedule/schedule-2.jpg',
                'start_date' => $at(3, '09:00'),
                'end_date' => $at(3, '13:00'),
                'location' => 'Laboratoire informatique',
                'address' => 'Bâtiment B, 2e étage',
                'city' => 'Sfax',
                'capacity' => 40,
                'price' => 20,
                'is_free' => false,
                'status' => 'published',
                'is_featured' => true,
                'registration_open' => true,
                'organizer' => 'Club Informatique IIT',
                'speakers' => ['yassine-gharbi', 'nour-cherif'],
                'sessions' => [
                    [3, '09:00', '10:15', 'Bases de Laravel', 'Routes, contrôleurs et vues Blade.', 'Laboratoire informatique', 'yassine-gharbi'],
                    [3, '10:30', '11:30', 'MySQL et relations Eloquent', 'Créer un schéma et l\'utiliser avec Eloquent.', 'Laboratoire informatique', 'nour-cherif'],
                    [3, '11:30', '13:00', 'Projet pratique', 'Créer une application de gestion d\'événements.', 'Laboratoire informatique', 'yassine-gharbi'],
                ],
            ],
            [
                'slug' => 'hackathon-iit-innovation',
                'title' => 'Hackathon IIT Innovation 24h',
                'category' => 'hackathon',
                'excerpt' => '24 heures pour créer une solution numérique pour le campus.',
                'description' => "24 heures en équipe pour créer une solution numérique utile au campus.\n\nInscriptions par équipe de 2 à 5 personnes ; repas et boissons offerts.",
                'image' => 'assets/img/blog/latest-b/latest-3.jpg',
                'start_date' => $at(10, '09:00'),
                'end_date' => $at(11, '12:00'),
                'location' => 'Espace Innovation IIT',
                'address' => 'Bâtiment C',
                'city' => 'Sfax',
                'capacity' => 120,
                'price' => 0,
                'is_free' => true,
                'status' => 'published',
                'is_featured' => true,
                'registration_open' => true,
                'organizer' => 'Incubateur IIT',
                'speakers' => ['ahmed-feki', 'yassine-gharbi', 'salma-kammoun', 'rania-bouaziz'],
                'sessions' => [
                    [10, '09:00', '10:00', 'Briefing et équipes', 'Présentation du défi et des règles du hackathon.', 'Espace Innovation IIT', 'ahmed-feki'],
                    [10, '10:00', '23:00', 'Développement en équipe', 'Les équipes créent leur solution avec les mentors.', 'Espace Innovation IIT', 'yassine-gharbi'],
                    [11, '09:00', '10:30', 'Finalisation des projets', 'Finir les projets et préparer les démos.', 'Espace Innovation IIT', 'salma-kammoun'],
                    [11, '10:30', '11:30', 'Pitch devant le jury', 'Chaque équipe présente sa solution en cinq minutes.', 'Espace Innovation IIT', 'ahmed-feki'],
                    [11, '11:30', '12:00', 'Remise des prix', 'Annonce des résultats et remise des prix.', 'Espace Innovation IIT', 'rania-bouaziz'],
                ],
            ],
            [
                'slug' => 'journee-carriere-iit',
                'title' => 'Journée Carrière IIT',
                'category' => 'carriere',
                'excerpt' => 'Rencontrez les entreprises, travaillez votre CV et trouvez un stage.',
                'description' => "Plus de trente entreprises, ateliers CV et entretiens express.\n\nApportez votre CV et déposez votre candidature sur les stands.",
                'image' => 'assets/img/blog/blog-4.jpg',
                'start_date' => $at(18, '09:00'),
                'end_date' => $at(18, '16:00'),
                'location' => 'Hall principal IIT',
                'address' => 'Bâtiment A',
                'city' => 'Sfax',
                'capacity' => 500,
                'price' => 0,
                'is_free' => true,
                'status' => 'published',
                'is_featured' => false,
                'registration_open' => true,
                'organizer' => 'Bureau des stages IIT',
                'speakers' => ['sirine-mansour', 'karim-haddad', 'rania-bouaziz'],
                'sessions' => [
                    [18, '09:00', '09:30', 'Ouverture officielle', 'Accueil de la direction et présentation des entreprises.', 'Hall principal IIT', 'rania-bouaziz'],
                    [18, '10:00', '11:30', 'Atelier CV & LinkedIn', 'Améliorer son CV et son profil LinkedIn.', 'Salle de formation IIT', 'sirine-mansour'],
                    [18, '11:30', '13:00', 'Rencontres entreprises', 'Discussion avec les recruteurs sur les stands.', 'Hall principal IIT', 'karim-haddad'],
                    [18, '14:00', '16:00', 'Entretiens express', 'Simuler un entretien et recevoir des conseils.', 'Salle de formation IIT', 'rania-bouaziz'],
                ],
            ],
            [
                'slug' => 'conference-ia-societe',
                'title' => 'Conférence IA & Société',
                'category' => 'conference',
                'excerpt' => 'Comment l\'IA change les métiers, l\'école et la vie privée.',
                'description' => "Conférence sur l'IA : métiers, éthique et protection des données.\n\nTable ronde ouverte au public, entrée gratuite.",
                'image' => 'assets/img/blog/latest-b/latest-2.jpg',
                'start_date' => $at(25, '09:30'),
                'end_date' => $at(25, '12:30'),
                'location' => 'Amphithéâtre IIT',
                'address' => 'Route Mharza',
                'city' => 'Sfax',
                'capacity' => 250,
                'price' => 0,
                'is_free' => true,
                'status' => 'published',
                'is_featured' => false,
                'registration_open' => true,
                'organizer' => 'Département Informatique IIT',
                'speakers' => ['amine-ben-salah', 'salma-kammoun', 'nour-cherif'],
                'sessions' => [
                    [25, '09:30', '10:45', 'IA générative : usages et limites', 'Usages et limites des modèles génératifs.', 'Amphithéâtre IIT', 'amine-ben-salah'],
                    [25, '11:00', '11:45', 'Éthique, données et société', 'Biais, transparence et protection des données.', 'Amphithéâtre IIT', 'salma-kammoun'],
                    [25, '11:45', '12:30', 'Débat avec le public', 'Questions du public avec les enseignants.', 'Amphithéâtre IIT', 'nour-cherif'],
                ],
            ],
            [
                'slug' => 'atelier-cybersecurite',
                'title' => 'Atelier Cybersécurité',
                'category' => 'atelier',
                'excerpt' => 'Bases de la sécurité informatique et bons réflexes au quotidien.',
                'description' => "Atelier sur les mots de passe, le chiffrement et la sécurité web.\n\nExercices sur un environnement isolé ; 35 places.",
                'image' => 'assets/img/schedule/schedule-3.jpg',
                'start_date' => $at(30, '09:00'),
                'end_date' => $at(30, '12:00'),
                'location' => 'Laboratoire réseau',
                'address' => 'Bâtiment B, 1er étage',
                'city' => 'Sfax',
                'capacity' => 35,
                'price' => 15,
                'is_free' => false,
                'status' => 'published',
                'is_featured' => false,
                'registration_open' => true,
                'organizer' => 'Pôle Cybersécurité IIT',
                'speakers' => ['ines-trabelsi', 'mehdi-jlassi'],
                'sessions' => [
                    [30, '09:00', '10:15', 'Bases de la cybersécurité', 'Menaces courantes et gestion des accès.', 'Laboratoire réseau', 'ines-trabelsi'],
                    [30, '10:30', '12:00', 'Atelier : sécuriser une application web', 'Voir les failles fréquentes et comment les corriger.', 'Laboratoire réseau', 'mehdi-jlassi'],
                ],
            ],
            [
                'slug' => 'soiree-culturelle-iit',
                'title' => 'Soirée Culturelle IIT',
                'category' => 'culture',
                'excerpt' => 'Musique, théâtre, danse et arts visuels par les étudiants de l\'IIT.',
                'description' => "Spectacles, expositions et prix du concours culturel.\n\nEntrée libre sur réservation ; collation offerte.",
                'image' => 'assets/img/blog/blog-7.jpg',
                'start_date' => $at(35, '18:00'),
                'end_date' => $at(35, '20:30'),
                'location' => 'Théâtre IIT',
                'address' => 'Campus IIT',
                'city' => 'Sfax',
                'capacity' => 200,
                'price' => 0,
                'is_free' => true,
                'status' => 'published',
                'is_featured' => false,
                'registration_open' => true,
                'organizer' => 'Club Culturel IIT',
                'speakers' => ['rania-bouaziz', 'karim-haddad'],
                'sessions' => [
                    [35, '18:00', '19:30', 'Spectacle des clubs', 'Musique, théâtre et danse par les étudiants.', 'Théâtre IIT', 'rania-bouaziz'],
                    [35, '19:30', '20:30', 'Remise des prix culturels', 'Fin de soirée et remise des prix.', 'Théâtre IIT', 'karim-haddad'],
                ],
            ],
            [
                'slug' => 'iit-open-day-2026',
                'title' => 'IIT Open Day 2026',
                'category' => 'conference',
                'excerpt' => 'Portes ouvertes : formations, laboratoires et vie étudiante à l\'IIT.',
                'description' => "L'IIT Open Day a accueilli plus de six cents visiteurs.\n\nDécouverte des formations, des laboratoires et des clubs.",
                'image' => 'assets/img/blog/blog-9.jpg',
                'start_date' => $at(-40, '09:00'),
                'end_date' => $at(-40, '17:00'),
                'location' => 'Campus IIT',
                'address' => 'Route Mharza',
                'city' => 'Sfax',
                'capacity' => 600,
                'price' => 0,
                'is_free' => true,
                'status' => 'completed',
                'is_featured' => false,
                'registration_open' => false,
                'organizer' => 'Institut International de Technologie',
                'speakers' => ['amine-ben-salah', 'rania-bouaziz'],
                'sessions' => [],
            ],
        ];

        foreach ($events as $payload) {
            $speakerSlugs = $payload['speakers'];
            $sessions = $payload['sessions'];
            $categorySlug = $payload['category'];

            unset($payload['speakers'], $payload['sessions'], $payload['category']);

            $payload['category_id'] = Category::where('slug', $categorySlug)->value('id');

            $event = Event::updateOrCreate(['slug' => $payload['slug']], $payload);

            $speakerIds = Speaker::whereIn('slug', $speakerSlugs)->pluck('id', 'slug');

            $event->speakers()->sync(
                collect($speakerSlugs)
                    ->mapWithKeys(fn ($slug) => [$speakerIds[$slug] => ['role' => 'Intervenant']])
                    ->all()
            );

            $event->sessions()->delete();

            foreach ($sessions as [$dayOffset, $start, $end, $title, $description, $room, $speakerSlug]) {
                $event->sessions()->create([
                    'title' => $title,
                    'description' => $description,
                    'starts_at' => $at($dayOffset, $start),
                    'ends_at' => $at($dayOffset, $end),
                    'room' => $room,
                    'speaker_id' => $speakerIds[$speakerSlug] ?? null,
                ]);
            }
        }
    }
}
