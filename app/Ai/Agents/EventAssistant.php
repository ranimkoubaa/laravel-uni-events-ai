<?php

namespace App\Ai\Agents;

use App\Ai\Tools\CancelRegistration;
use App\Ai\Tools\CheckEventAvailability;
use App\Ai\Tools\CreateRegistration;
use App\Ai\Tools\EventTool;
use App\Ai\Tools\GetEventDetails;
use App\Ai\Tools\GetEventStats;
use App\Ai\Tools\GetRegistrationStatus;
use App\Ai\Tools\ListTicketTypes;
use App\Ai\Tools\SearchEvents;
use App\Models\User;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Promptable;
use Stringable;

class EventAssistant implements Agent, HasTools
{
    use Promptable;

    public function __construct(
        protected ?User $user = null,
    ) {}

    /**
     * Instructions système envoyées au modèle.
     */
    public function instructions(): Stringable|string
    {
        $appName = config('iit.name', 'IIT Events');
        $institute = config('iit.institute', 'Institut International de Technologie');
        $today = now()->toDateString();

        $userContext = $this->user !== null
            ? "Utilisateur connecté : {$this->user->nom_complet} (rôle : {$this->user->role_label}, e-mail : {$this->user->email})."
            : 'Utilisateur : visiteur non connecté.';

        return implode("\n", [
            "Tu es l'assistant IA officiel de {$appName} ({$institute}). Date du jour : {$today}.",
            $userContext,
            'Règles strictes :',
            '1. Appuie-toi UNIQUEMENT sur les outils fournis pour consulter les événements, places restantes, formules de billets, inscriptions et statistiques.',
            '2. N\'invente jamais d\'événement, de date, de tarif, de place restante, de référence d\'inscription ou de statistique.',
            '3. Si des paramètres obligatoires manquent pour exécuter une action (ex. inscription ou consultation visiteur), demande-les clairement à l\'utilisateur sans deviner.',
            '4. Avant d\'appeler `create_registration`, assure-toi d\'avoir toutes les informations requises et la confirmation explicite des conditions (`accept_terms: true`).',
            '5. Si un outil renvoie une erreur métier ou de validation, explique-la fidèlement et propose la marche à suivre.',
            '6. Réponds de manière claire et concise dans la langue de l\'utilisateur (français par défaut).',
        ]);
    }

    /**
     * Outils disponibles pour cet utilisateur.
     *
     * @return array<int, EventTool>
     */
    public function tools(): iterable
    {
        $tools = [
            new SearchEvents($this->user),
            new GetEventDetails($this->user),
            new CheckEventAvailability($this->user),
            new ListTicketTypes($this->user),
            new GetRegistrationStatus($this->user),
            new CreateRegistration($this->user),
            new CancelRegistration($this->user),
        ];

        if ($this->user !== null && ($this->user->isAdmin() || $this->user->isOrganizer())) {
            $tools[] = new GetEventStats($this->user);
        }

        return $tools;
    }

    public function provider(): string
    {
        return (string) config('services.ai_agent.provider', 'gemini');
    }

    public function model(): string
    {
        return (string) config('services.ai_agent.model', 'gemini-3.5-flash-lite');
    }

    public function timeout(): int
    {
        return max(5, (int) config('services.ai_agent.timeout', 60));
    }

    public function maxSteps(): int
    {
        return max(1, min(10, (int) config('services.ai_agent.max_iterations', 5)));
    }

    public function temperature(): float
    {
        return (float) config('services.ai_agent.temperature', 0.2);
    }
}
