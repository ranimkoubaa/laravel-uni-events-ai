<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Subscriber;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $messages = [
            [
                'name' => 'Leila Bouzid',
                'email' => 'leila.bouzid@example.com',
                'phone' => '+216 25 555 666',
                'subject' => 'Demande d\'information sur le hackathon',
                'message' => 'Bonjour, le hackathon est-il ouvert aux étudiants d\'autres universités ? Merci.',
                'is_read' => false,
            ],
            [
                'name' => 'Mohamed Ali',
                'email' => 'mohamed.ali@example.com',
                'phone' => null,
                'subject' => 'Partenariat entreprise',
                'message' => 'Bonjour, notre entreprise veut rejoindre la Journée Carrière de l\'IIT. Quelle est la procédure ?',
                'is_read' => true,
            ],
        ];

        foreach ($messages as $message) {
            Contact::updateOrCreate(
                ['email' => $message['email'], 'subject' => $message['subject']],
                $message,
            );
        }

        foreach (['etudiant1@iit.tn', 'etudiant2@iit.tn', 'partenaire@example.com'] as $email) {
            Subscriber::firstOrCreate(['email' => $email], ['is_active' => true]);
        }
    }
}
