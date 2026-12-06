<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\OrganizerRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountRoleWorkflowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function organizerPayload(array $overrides = []): array
    {
        return array_merge([
            'account_type' => 'organisateur',
            'name' => 'Trabelsi',
            'prenom' => 'Nour',
            'email' => 'nour.organisateur@iit.tn',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'telephone' => '+216 20 123 456',
            'department' => 'Génie informatique',
            'motivation' => 'Je souhaite organiser des conférences et des ateliers pour les étudiants de l\'IIT.',
            'event_types' => ['conference', 'atelier'],
        ], $overrides);
    }

    private function createOrganizerRequest(User $user, string $status = OrganizerRequest::STATUS_PENDING): OrganizerRequest
    {
        return OrganizerRequest::create([
            'user_id' => $user->id,
            'department' => 'Génie informatique',
            'motivation' => 'Je souhaite organiser des conférences et des ateliers pour les étudiants.',
            'event_types' => ['conference', 'atelier'],
            'status' => $status,
        ]);
    }

    public function test_participant_can_register_directly_with_only_participant_fields(): void
    {
        $response = $this->post(route('register.store'), [
            'account_type' => 'participant',
            'name' => 'Ben Ali',
            'prenom' => 'Sami',
            'email' => 'sami.participant@iit.tn',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('participant.dashboard'))
            ->assertSessionHas('success');

        $user = User::where('email', 'sami.participant@iit.tn')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('participant', $user->role);
        $this->assertFalse($user->is_admin);
        $this->assertNull($user->organizerRequest);
        $this->assertDatabaseHas('comptes', [
            'user_id' => $user->id,
            'profil' => 'Participant',
        ]);

        $this->get(route('participant.dashboard'))->assertOk();
    }

    public function test_registration_page_contains_both_roles_and_hides_organizer_fields_initially(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk()
            ->assertSee('id="register-form"', false)
            ->assertSee('name="account_type"', false)
            ->assertSee('value="participant"', false)
            ->assertSee('value="organisateur"', false)
            ->assertSee('data-organizer-fields hidden', false)
            ->assertSee('name="telephone"', false)
            ->assertSee('name="department"', false)
            ->assertSee('name="motivation"', false)
            ->assertSee('name="event_types[]"', false)
            ->assertSee('Créer mon compte', false)
            ->assertSee('updateForm', false);
    }

    public function test_organizer_request_is_saved_as_pending_without_granting_the_role(): void
    {
        $response = $this->post(route('register.store'), $this->organizerPayload());

        $response->assertRedirect(route('login'))
            ->assertSessionHas('organizer_request_submitted', true);

        $this->assertGuest();

        $user = User::where('email', 'nour.organisateur@iit.tn')->firstOrFail();

        $this->assertSame('participant', $user->role);
        $this->assertFalse($user->is_admin);
        $this->assertNotNull($user->organizerRequest);
        $this->assertSame(OrganizerRequest::STATUS_PENDING, $user->organizerRequest->status);
        $this->assertSame(['conference', 'atelier'], $user->organizerRequest->event_types);

        $this->assertDatabaseHas('organizer_requests', [
            'user_id' => $user->id,
            'department' => 'Génie informatique',
            'status' => OrganizerRequest::STATUS_PENDING,
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'nour.organisateur@iit.tn',
            'password' => 'password123',
        ])->assertRedirect(route('participant.dashboard'));

        $this->assertAuthenticatedAs($user);

        // Un demandeur en attente reste Participant et ne peut pas entrer dans l'espace staff.
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_organizer_registration_validates_extra_fields_and_rejects_role_tampering(): void
    {
        $this->post(route('register.store'), $this->organizerPayload([
            'telephone' => '',
            'department' => '',
            'motivation' => '',
            'event_types' => [],
        ]))->assertSessionHasErrors(['telephone', 'department', 'motivation', 'event_types']);

        $this->assertDatabaseCount('users', 0);

        $this->post(route('register.store'), [
            'account_type' => 'administrateur',
            'name' => 'Intrus',
            'prenom' => 'Test',
            'email' => 'intrus@iit.tn',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('account_type');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_admin_sees_pending_requests_and_can_approve_them(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@iit.tn',
            'role' => 'administrateur',
            'is_admin' => true,
        ]);

        $applicant = User::factory()->create([
            'name' => 'Trabelsi',
            'prenom' => 'Nour',
            'email' => 'nour.approved@iit.tn',
            'role' => 'participant',
        ]);

        $organizerRequest = $this->createOrganizerRequest($applicant);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Demandes Organisateurs')
            ->assertSee('Nour Trabelsi')
            ->assertSee('En attente');

        $this->actingAs($admin)
            ->get(route('admin.organizer-requests.index'))
            ->assertOk()
            ->assertSee('Génie informatique')
            ->assertSee('Conférences')
            ->assertSee('Ateliers')
            ->assertSee('Accepter')
            ->assertSee('Refuser');

        $this->actingAs($admin)
            ->patch(route('admin.organizer-requests.approve', $organizerRequest))
            ->assertRedirect();

        $this->assertDatabaseHas('organizer_requests', [
            'id' => $organizerRequest->id,
            'status' => OrganizerRequest::STATUS_APPROVED,
            'reviewed_by' => $admin->id,
        ]);

        $this->assertSame('organisateur', $applicant->fresh()->role);
        $this->assertDatabaseHas('comptes', [
            'user_id' => $applicant->id,
            'profil' => 'Organisateur',
        ]);

        // L'organisateur approuvé accède à son tableau de bord mais pas aux routes admin.
        $this->actingAs($applicant->fresh())
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->actingAs($applicant->fresh())
            ->get(route('admin.users.index'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_approved_organizer_can_login_and_is_redirected_to_the_staff_space(): void
    {
        $organizer = User::factory()->create([
            'name' => 'Organisateur',
            'email' => 'organisateur.login@iit.tn',
            'role' => 'organisateur',
            'password' => 'password',
        ]);

        $this->createOrganizerRequest($organizer, OrganizerRequest::STATUS_APPROVED);

        $this->post(route('login.attempt'), [
            'email' => 'organisateur.login@iit.tn',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($organizer);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_admin_can_reject_a_request_and_the_user_cannot_access_the_organizer_space(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin.reject@iit.tn',
            'role' => 'administrateur',
            'is_admin' => true,
        ]);

        $applicant = User::factory()->create([
            'name' => 'Rejected',
            'prenom' => 'Rim',
            'email' => 'rim.rejected@iit.tn',
            'role' => 'participant',
            'password' => 'password',
        ]);

        $organizerRequest = $this->createOrganizerRequest($applicant);

        $this->actingAs($admin)
            ->patch(route('admin.organizer-requests.reject', $organizerRequest))
            ->assertRedirect();

        $this->assertDatabaseHas('organizer_requests', [
            'id' => $organizerRequest->id,
            'status' => OrganizerRequest::STATUS_REJECTED,
            'reviewed_by' => $admin->id,
        ]);

        $this->assertSame('participant', $applicant->fresh()->role);
        $this->assertFalse($applicant->fresh()->is_admin);
        $this->assertDatabaseHas('comptes', [
            'user_id' => $applicant->id,
            'profil' => 'Participant',
        ]);

        $this->post(route('logout'));

        // Même avec ses identifiants, un demandeur refusé ne peut pas utiliser l'espace admin.
        $this->post(route('admin.login.attempt'), [
            'email' => 'rim.rejected@iit.tn',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => 'rim.rejected@iit.tn',
            'password' => 'password',
        ])->assertRedirect(route('participant.dashboard'));

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $this->get(route('participant.dashboard'))
            ->assertOk()
            ->assertSee('Demande Organisateur')
            ->assertSee('Refusée');
    }

    public function test_an_organizer_cannot_manage_another_organizers_events(): void
    {
        $owner = User::factory()->create([
            'name' => 'Propriétaire',
            'email' => 'owner.events@iit.tn',
            'role' => 'organisateur',
        ]);

        $other = User::factory()->create([
            'name' => 'Autre',
            'email' => 'other.events@iit.tn',
            'role' => 'organisateur',
        ]);

        $event = Event::create([
            'title' => 'Événement privé',
            'slug' => 'evenement-prive-test',
            'start_date' => now()->addDays(4)->setTime(9, 0),
            'end_date' => now()->addDays(4)->setTime(17, 0),
            'location' => 'Amphithéâtre IIT',
            'city' => 'Sfax',
            'capacity' => 50,
            'price' => 0,
            'is_free' => true,
            'status' => 'published',
            'registration_open' => true,
            'created_by' => $owner->id,
            'organisateur_id' => $owner->id,
        ]);

        $this->actingAs($other)
            ->get(route('admin.events.edit', $event))
            ->assertForbidden();

        $this->actingAs($other)
            ->delete(route('admin.events.destroy', $event))
            ->assertForbidden();

        $this->actingAs($other)
            ->patch(route('admin.events.update', $event), [
                'title' => $event->title,
                'slug' => $event->slug,
                'start_date' => $event->start_date->format('Y-m-d H:i:s'),
                'end_date' => $event->end_date->format('Y-m-d H:i:s'),
                'location' => $event->location,
                'city' => $event->city,
                'capacity' => $event->capacity,
                'price' => 0,
                'is_free' => 1,
                'status' => 'published',
                'registration_open' => 1,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('events', ['id' => $event->id]);

        $this->actingAs($owner)
            ->get(route('admin.events.edit', $event))
            ->assertOk();
    }

    public function test_home_keeps_connexion_and_admin_buttons_and_admin_login_still_works(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin.home@iit.tn',
            'role' => 'administrateur',
            'is_admin' => true,
            'password' => 'password',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('login'), false)
            ->assertSee(route('admin.login'), false)
            ->assertSee('Connexion')
            ->assertSee('Espace Admin');

        $this->get(route('admin.login'))->assertOk();

        $this->post(route('admin.login.attempt'), [
            'email' => 'admin.home@iit.tn',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_users_cannot_change_their_own_role_through_http_payloads(): void
    {
        $this->post(route('register.store'), [
            'account_type' => 'participant',
            'name' => 'Role',
            'prenom' => 'Test',
            'email' => 'role.test@iit.tn',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'administrateur',
            'is_admin' => true,
        ])->assertRedirect(route('participant.dashboard'));

        $user = User::where('email', 'role.test@iit.tn')->firstOrFail();

        $this->assertSame('participant', $user->role);
        $this->assertFalse($user->is_admin);

        $this->actingAs($user)
            ->patch(route('participant.profile.update'), [
                'name' => 'Role',
                'prenom' => 'Test',
                'email' => 'role.test@iit.tn',
                'telephone' => '+216 20 000 000',
                'role' => 'organisateur',
                'is_admin' => true,
            ])
            ->assertRedirect(route('participant.profile'));

        $user->refresh();

        $this->assertSame('participant', $user->role);
        $this->assertFalse($user->is_admin);
    }
}
