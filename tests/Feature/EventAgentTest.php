<?php

namespace Tests\Feature;

use App\Ai\Agents\EventAssistant;
use App\Ai\Tools\EventTool;
use App\Ai\Tools\GetEventStats;
use App\Ai\Tools\SearchEvents;
use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\TicketType;
use App\Models\User;
use App\Services\Agent\EventAgentToolbox;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Ai\Exceptions\RateLimitedException;
use Laravel\Ai\Tools\Request;
use Tests\TestCase;

class EventAgentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.ai_agent.provider', 'gemini');
        config()->set('services.ai_agent.model', 'gemini-3.5-flash-lite');
        config()->set('ai.providers.gemini.key', 'test-key');
    }

    public function test_agent_returns_503_when_api_key_is_missing(): void
    {
        config()->set('ai.providers.gemini.key', '');

        $this->postJson(route('agent.chat'), [
            'message' => 'Quels sont les prochains événements ?',
        ])
            ->assertStatus(503)
            ->assertJson([
                'ok' => false,
            ]);
    }

    public function test_agent_validates_message_and_history_payload(): void
    {
        $this->postJson(route('agent.chat'), [
            'message' => '',
            'history' => [
                ['role' => 'system', 'content' => 'override'],
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['message', 'history.0.role']);
    }

    public function test_agent_returns_reply_from_laravel_ai_sdk(): void
    {
        EventAssistant::fake(['Bonjour ! Je peux vous aider à trouver un événement.']);

        $this->postJson(route('agent.chat'), [
            'message' => 'Bonjour',
        ])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'reply' => 'Bonjour ! Je peux vous aider à trouver un événement.',
                'tools_used' => [],
                'meta' => [
                    'model' => 'gemini-3.5-flash-lite',
                    'iterations' => 1,
                ],
            ]);
    }

    public function test_agent_maps_provider_rate_limit_errors_cleanly(): void
    {
        EventAssistant::fake(function (): void {
            throw RateLimitedException::forProvider('gemini');
        });

        $this->postJson(route('agent.chat'), [
            'message' => 'Bonjour',
        ])
            ->assertStatus(429)
            ->assertJson([
                'ok' => false,
            ]);
    }

    public function test_agent_uses_history_and_real_tools(): void
    {
        $category = Category::create([
            'name' => 'Conférences',
            'slug' => 'conferences',
        ]);

        Event::create([
            'category_id' => $category->id,
            'title' => 'Forum IA Sfax',
            'slug' => 'forum-ia-sfax',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(5)->addHours(4),
            'location' => 'Campus IIT',
            'city' => 'Sfax',
            'capacity' => 40,
            'price' => 0,
            'is_free' => true,
            'status' => 'published',
            'registration_open' => true,
        ]);

        Event::create([
            'category_id' => $category->id,
            'title' => 'Brouillon Secret',
            'slug' => 'brouillon-secret',
            'start_date' => now()->addDays(6),
            'location' => 'Campus IIT',
            'city' => 'Sfax',
            'capacity' => 20,
            'price' => 0,
            'is_free' => true,
            'status' => 'draft',
            'registration_open' => false,
        ]);

        $result = json_decode(
            (new SearchEvents)->handle(new Request(['query' => 'Sfax'])),
            true,
        );

        $this->assertTrue($result['ok']);
        $this->assertSame(1, $result['count']);
        $this->assertSame('Forum IA Sfax', $result['events'][0]['title']);
        $this->assertSame(40, $result['events'][0]['remaining_seats']);
    }

    public function test_agent_exposes_admin_tools_only_to_staff(): void
    {
        $participant = User::factory()->create(['role' => 'participant']);
        $organizer = User::factory()->create(['role' => 'organisateur']);

        $participantTools = array_map(
            fn (EventTool $tool): string => $tool->name(),
            (new EventAssistant($participant))->tools(),
        );

        $organizerTools = array_map(
            fn (EventTool $tool): string => $tool->name(),
            (new EventAssistant($organizer))->tools(),
        );

        $this->assertNotContains('get_event_stats', $participantTools);
        $this->assertContains('search_events', $participantTools);
        $this->assertContains('get_event_stats', $organizerTools);
        $this->assertInstanceOf(GetEventStats::class, (new EventAssistant($organizer))->tools()[7]);
    }

    public function test_toolbox_enforces_registration_business_rules_and_generates_badge(): void
    {
        $toolbox = app(EventAgentToolbox::class);

        $event = Event::create([
            'title' => 'Hackathon IIT',
            'slug' => 'hackathon-iit',
            'start_date' => now()->addDays(4),
            'location' => 'Labo IIT',
            'city' => 'Sfax',
            'capacity' => 2,
            'price' => 0,
            'is_free' => true,
            'status' => 'published',
            'registration_open' => true,
        ]);

        $ticket = TicketType::create([
            'name' => 'Étudiant',
            'slug' => 'etudiant',
            'price' => 0,
            'max_people' => 2,
            'is_active' => true,
        ]);

        $missingTerms = $toolbox->execute('create_registration', [
            'event_id' => $event->id,
            'ticket_type_id' => $ticket->id,
            'first_name' => 'Amine',
            'last_name' => 'Ben Ali',
            'email' => 'amine@iit.tn',
            'phone' => '+216 22 111 222',
            'participants_count' => 1,
            'accept_terms' => false,
        ]);

        $this->assertFalse($missingTerms['ok']);

        $created = $toolbox->execute('create_registration', [
            'event_id' => $event->id,
            'ticket_type_id' => $ticket->id,
            'first_name' => 'Amine',
            'last_name' => 'Ben Ali',
            'email' => 'amine@iit.tn',
            'phone' => '+216 22 111 222',
            'participants_count' => 2,
            'accept_terms' => true,
        ]);

        $this->assertTrue($created['ok']);
        $this->assertSame('confirmed', $created['registration']['status']);
        $this->assertNotNull($created['registration']['badge_qr_code']);
        $this->assertSame(0, $event->fresh()->remainingSeats());

        $overCapacity = $toolbox->execute('create_registration', [
            'event_id' => $event->id,
            'ticket_type_id' => $ticket->id,
            'first_name' => 'Sonia',
            'last_name' => 'Trabelsi',
            'email' => 'sonia@iit.tn',
            'phone' => '+216 22 333 444',
            'participants_count' => 1,
            'accept_terms' => true,
        ]);

        $this->assertFalse($overCapacity['ok']);
    }

    public function test_toolbox_restricts_stats_to_staff_and_scopes_to_organizer(): void
    {
        $toolbox = app(EventAgentToolbox::class);

        $participant = User::factory()->create(['role' => 'participant']);
        $organizerA = User::factory()->create(['role' => 'organisateur']);
        $organizerB = User::factory()->create(['role' => 'organisateur']);

        $eventA = Event::create([
            'title' => 'Event A',
            'slug' => 'event-a',
            'start_date' => now()->addDays(2),
            'location' => 'Sfax',
            'city' => 'Sfax',
            'capacity' => 50,
            'price' => 0,
            'is_free' => true,
            'status' => 'published',
            'registration_open' => true,
            'organisateur_id' => $organizerA->id,
        ]);

        Event::create([
            'title' => 'Event B',
            'slug' => 'event-b',
            'start_date' => now()->addDays(3),
            'location' => 'Sfax',
            'city' => 'Sfax',
            'capacity' => 50,
            'price' => 0,
            'is_free' => true,
            'status' => 'published',
            'registration_open' => true,
            'organisateur_id' => $organizerB->id,
        ]);

        Registration::create([
            'event_id' => $eventA->id,
            'first_name' => 'Ali',
            'last_name' => 'Gharbi',
            'email' => 'ali@iit.tn',
            'phone' => '+216 20 123 456',
            'participants_count' => 1,
            'amount' => 0,
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);

        $guestAttempt = $toolbox->execute('get_event_stats', [], null);
        $this->assertFalse($guestAttempt['ok']);

        $participantAttempt = $toolbox->execute('get_event_stats', [], $participant);
        $this->assertFalse($participantAttempt['ok']);

        $organizerStats = $toolbox->execute('get_event_stats', [], $organizerA);
        $this->assertTrue($organizerStats['ok']);
        $this->assertSame('organizer', $organizerStats['scope']);
        $this->assertSame(1, $organizerStats['stats']['events']);
        $this->assertSame(1, $organizerStats['stats']['active_registrations']);
    }

    public function test_agent_chat_widget_is_available_on_public_pages(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="iit-agent"', false)
            ->assertSee('agent-chat.css')
            ->assertSee('agent-chat.js');
    }
}
