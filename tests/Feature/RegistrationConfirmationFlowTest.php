<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationConfirmationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_registration_flow_from_confirmation_to_certificate(): void
    {
        $participant = User::factory()->create([
            'name' => 'Participant IIT',
            'email' => 'participant@iit.tn',
            'role' => 'participant',
        ]);

        $organizer = User::factory()->create([
            'name' => 'Organisateur IIT',
            'email' => 'organisateur@iit.tn',
            'role' => 'organisateur',
        ]);

        $event = Event::create([
            'title' => 'Journée test IIT',
            'slug' => 'journee-test-iit',
            'excerpt' => 'Événement de test pour le parcours d\'inscription.',
            'start_date' => now()->addDays(3)->setTime(9, 0),
            'end_date' => now()->addDays(3)->setTime(17, 0),
            'location' => 'Amphithéâtre IIT',
            'city' => 'Sfax',
            'capacity' => 50,
            'price' => 0,
            'is_free' => true,
            'status' => 'published',
            'registration_open' => true,
            'organisateur_id' => $organizer->id,
        ]);

        $ticket = TicketType::create([
            'name' => 'Étudiant',
            'slug' => 'etudiant-test',
            'price' => 0,
            'max_people' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($participant)
            ->post(route('registrations.store'), [
                'event_id' => $event->id,
                'ticket_type_id' => $ticket->id,
                'first_name' => 'Dorra',
                'last_name' => 'Farhat',
                'email' => 'dorra.farhat@iit.tn',
                'phone' => '+216 20 000 000',
                'institution' => 'IIT Sfax',
                'study_level' => '3e année',
                'participants_count' => 1,
                'terms' => true,
            ])
            ->assertRedirect();

        $registration = Registration::where('email', 'dorra.farhat@iit.tn')->firstOrFail();

        $this->assertSame('confirmed', $registration->status);
        $this->assertSame('paid', $registration->payment_status);
        $this->assertNotNull($registration->badge);
        $this->assertStringStartsWith('BADGE-', $registration->badge->qr_code);
        $this->assertFalse($registration->canGetCertificate());

        $response = $this->actingAs($participant)->get(route('registrations.show', $registration));

        $response->assertOk()
            ->assertSee($registration->reference)
            ->assertSee($event->title)
            ->assertSee('Dorra Farhat')
            ->assertSee('Paiement non requis')
            ->assertSee('Gratuit')
            ->assertDontSee('Non payé')
            ->assertSee('Mon badge')
            ->assertSee('Badge PDF')
            ->assertSee('Certificat PDF')
            ->assertSee($registration->badge->qr_code)
            ->assertSee('Présence non encore confirmée');

        $this->actingAs($participant)
            ->get(route('registrations.certificat.pdf', $registration))
            ->assertForbidden();

        $this->actingAs($participant)
            ->get(route('registrations.certificat', $registration))
            ->assertForbidden();

        $this->actingAs($organizer)
            ->post(route('admin.registrations.check-in', $registration))
            ->assertRedirect();

        $this->assertNotNull($registration->fresh()->checked_in_at);
        $this->assertTrue($registration->fresh()->canGetCertificate());

        $response = $this->actingAs($participant)->get(route('registrations.show', $registration));

        $response->assertOk()
            ->assertSee('Présence confirmée')
            ->assertSee('Certificat PDF');

        $certificatePdf = $this->actingAs($participant)
            ->get(route('registrations.certificat.pdf', $registration));

        $certificatePdf->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $certificatePdf->getContent());

        $badgePdf = $this->actingAs($participant)
            ->get(route('registrations.badge.pdf', $registration));

        $badgePdf->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $badgePdf->getContent());
    }

    public function test_paid_registration_keeps_real_payment_status_and_locks_badge(): void
    {
        $participant = User::factory()->create([
            'name' => 'Participant Payant',
            'email' => 'payant@iit.tn',
            'role' => 'participant',
        ]);

        $event = Event::create([
            'title' => 'Atelier payant IIT',
            'slug' => 'atelier-payant-iit',
            'start_date' => now()->addDays(5)->setTime(10, 0),
            'end_date' => now()->addDays(5)->setTime(13, 0),
            'location' => 'Laboratoire informatique',
            'capacity' => 20,
            'price' => 20,
            'is_free' => false,
            'status' => 'published',
            'registration_open' => true,
        ]);

        $ticket = TicketType::create([
            'name' => 'Participation complète',
            'slug' => 'complete-test',
            'price' => 20,
            'max_people' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($participant)
            ->post(route('registrations.store'), [
                'event_id' => $event->id,
                'ticket_type_id' => $ticket->id,
                'first_name' => 'Sarra',
                'last_name' => 'Tounsi',
                'email' => 'sarra.tounsi@iit.tn',
                'phone' => '+216 22 000 000',
                'participants_count' => 1,
                'terms' => true,
            ])
            ->assertRedirect();

        $registration = Registration::where('email', 'sarra.tounsi@iit.tn')->firstOrFail();

        $this->assertSame('pending', $registration->status);
        $this->assertSame('pending', $registration->payment_status);
        $this->assertNull($registration->badge);

        $this->actingAs($participant)
            ->get(route('registrations.show', $registration))
            ->assertOk()
            ->assertSee('Non payé')
            ->assertSee('20,00 DT')
            ->assertDontSee('Paiement non requis')
            ->assertSee('Badge non disponible');

        $this->actingAs($participant)
            ->get(route('registrations.badge.pdf', $registration))
            ->assertForbidden();
    }
}
