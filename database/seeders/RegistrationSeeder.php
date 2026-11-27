<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use App\Models\TicketType;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $tickets = TicketType::pluck('id', 'slug');
        $events = Event::pluck('id', 'slug');

        $registrations = [
            [
                'event' => 'iit-tech-summit-2026',
                'ticket' => 'participation-complete',
                'first_name' => 'Mariem',
                'last_name' => 'Ben Ali',
                'email' => 'mariem.benali@iit.tn',
                'phone' => '+216 20 123 456',
                'institution' => 'IIT Sfax',
                'study_level' => '2e année Ingénierie',
                'participants_count' => 1,
                'amount' => 50,
                'status' => 'confirmed',
                'payment_status' => 'paid',
            ],
            [
                'event' => 'iit-tech-summit-2026',
                'ticket' => 'etudiant',
                'first_name' => 'Omar',
                'last_name' => 'Kallel',
                'email' => 'omar.kallel@iit.tn',
                'phone' => '+216 21 987 654',
                'institution' => 'IIT Sfax',
                'study_level' => '1re année Ingénierie',
                'participants_count' => 1,
                'amount' => 0,
                'status' => 'confirmed',
                'payment_status' => 'pending',
            ],
            [
                'event' => 'atelier-laravel-mysql',
                'ticket' => 'participation-complete',
                'first_name' => 'Sarra',
                'last_name' => 'Tounsi',
                'email' => 'sarra.tounsi@iit.tn',
                'phone' => '+216 22 456 789',
                'institution' => 'IIT Sfax',
                'study_level' => '3e année Ingénierie',
                'participants_count' => 1,
                'amount' => 50,
                'status' => 'pending',
                'payment_status' => 'pending',
            ],
            [
                'event' => 'hackathon-iit-innovation',
                'ticket' => 'groupe',
                'first_name' => 'Ahmed',
                'last_name' => 'Bouhlel',
                'email' => 'ahmed.bouhlel@iit.tn',
                'phone' => '+216 23 111 222',
                'institution' => 'IIT Sfax',
                'study_level' => '2e année Ingénierie',
                'participants_count' => 4,
                'amount' => 120,
                'status' => 'confirmed',
                'payment_status' => 'paid',
            ],
            [
                'event' => 'journee-carriere-iit',
                'ticket' => 'etudiant',
                'first_name' => 'Dorra',
                'last_name' => 'Mabrouk',
                'email' => 'dorra.mabrouk@iit.tn',
                'phone' => '+216 24 333 444',
                'institution' => 'IIT Sfax',
                'study_level' => '5e année Ingénierie',
                'participants_count' => 1,
                'amount' => 0,
                'status' => 'cancelled',
                'payment_status' => 'pending',
            ],
            [
                'event' => 'iit-open-day-2026',
                'ticket' => 'etudiant',
                'first_name' => 'Nour',
                'last_name' => 'Hamdi',
                'email' => 'nour.hamdi@iit.tn',
                'phone' => '+216 25 666 777',
                'institution' => 'IIT Sfax',
                'study_level' => '4e année Ingénierie',
                'participants_count' => 1,
                'amount' => 0,
                'status' => 'confirmed',
                'payment_status' => 'paid',
            ],
        ];

        foreach ($registrations as $data) {
            if (! isset($events[$data['event']], $tickets[$data['ticket']])) {
                continue;
            }

            Registration::updateOrCreate(
                [
                    'event_id' => $events[$data['event']],
                    'email' => $data['email'],
                ],
                [
                    'ticket_type_id' => $tickets[$data['ticket']],
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'phone' => $data['phone'],
                    'institution' => $data['institution'],
                    'study_level' => $data['study_level'],
                    'participants_count' => $data['participants_count'],
                    'amount' => $data['amount'],
                    'status' => $data['status'],
                    'payment_status' => $data['payment_status'],
                ],
            );
        }
    }
}
