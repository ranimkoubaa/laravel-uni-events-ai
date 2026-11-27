<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\Certificat;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Relie les données de démonstration selon le diagramme de classes. */
class UmlDataSeeder extends Seeder
{
    public function run(): void
    {
        $organisateur = User::where('email', 'organisateur@iit.tn')->first();
        $administrateur = User::where('email', 'admin@iit.tn')->first();
        $fallbackSalle = Salle::where('nom', 'Campus IIT')->first();

        foreach (Event::all() as $event) {
            $salle = Salle::where('nom', $event->location)->first() ?? $fallbackSalle;

            $event->update([
                'salle_id' => $salle?->id,
                'organisateur_id' => $organisateur?->id,
                'superviseur_id' => $administrateur?->id,
            ]);
        }

        // Relie les inscriptions aux participants.
        $participants = User::where('role', 'participant')->get();

        foreach ($participants as $participant) {
            Registration::where('email', $participant->email)
                ->update(['user_id' => $participant->id]);
        }

        // Crée les badges des inscriptions confirmées.
        foreach (Registration::with('event')->where('status', 'confirmed')->get() as $registration) {
            Badge::genererPour($registration);

            // Certificat pour les événements terminés.
            if ($registration->event && ($registration->event->isPast() || $registration->event->status === 'completed')) {
                Certificat::genererPour($registration);
            }
        }
    }
}
