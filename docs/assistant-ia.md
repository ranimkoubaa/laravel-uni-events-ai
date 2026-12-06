# Assistant IA avec `laravel/ai`

L'assistant conversationnel du site est construit avec **`laravel/ai`**, le SDK officiel
d'intelligence artificielle de Laravel. C'est l'équivalent Laravel de `symfony/ai-bundle` :
il fournit une API unifiée pour OpenAI, Anthropic, Gemini, Groq, xAI, OpenRouter, etc.

## Pourquoi cette bibliothèque ?

- **Officielle** : maintenue par l'équipe Laravel, stable depuis la v1.
- **Multi-fournisseurs** : un seul code pour Gemini, OpenAI, Anthropic, Groq, xAI…
- **Agents** : classes PHP dédiées avec instructions système, outils et historique.
- **Tools / function calling** : les outils sont des classes qui implémentent `Laravel\Ai\Contracts\Tool`.
- **Testable** : `EventAssistant::fake([...])` remplace le fournisseur pendant les tests.

## Installation

```bash
composer require laravel/ai
php artisan vendor:publish --provider="Laravel\Ai\AiServiceProvider" --tag=ai-config
```

## Configuration

Le fournisseur et le modèle sont pilotés par `.env` :

```env
AI_AGENT_PROVIDER=gemini
AI_AGENT_API_KEY=ta_cle
AI_AGENT_BASE_URL=https://generativelanguage.googleapis.com/v1beta/
AI_AGENT_MODEL=gemini-3.5-flash-lite
AI_AGENT_TIMEOUT=60
AI_AGENT_MAX_ITERATIONS=5
AI_AGENT_TEMPERATURE=0.2
```

`config/ai.php` déclare les fournisseurs. Le bloc Gemini utilise ces variables, avec
repli sur `GEMINI_API_KEY` :

```php
'gemini' => [
    'driver' => 'gemini',
    'key' => env('GEMINI_API_KEY', env('AI_AGENT_API_KEY')),
    'url' => env('AI_AGENT_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta/'),
    'models' => [
        'text' => ['default' => env('AI_AGENT_MODEL', 'gemini-3.5-flash-lite')],
    ],
],
```

Pour changer de fournisseur, il suffit de modifier `AI_AGENT_PROVIDER`, `AI_AGENT_BASE_URL`
et `AI_AGENT_MODEL` (par exemple Groq ou OpenRouter), sans toucher au code.

## Architecture

```text
app/Ai/Agents/EventAssistant.php     → agent : instructions + liste des outils + réglages
app/Ai/Tools/EventTool.php           → classe de base des outils
app/Ai/Tools/SearchEvents.php        → recherche d'événements
app/Ai/Tools/GetEventDetails.php     → détails d'un événement
app/Ai/Tools/CheckEventAvailability.php
app/Ai/Tools/ListTicketTypes.php
app/Ai/Tools/GetRegistrationStatus.php
app/Ai/Tools/CreateRegistration.php
app/Ai/Tools/CancelRegistration.php
app/Ai/Tools/GetEventStats.php       → réservé admin / organisateur

app/Services/Agent/EventAgentService.php  → orchestration + gestion des erreurs
app/Services/Agent/EventAgentToolbox.php  → logique métier (Eloquent, règles, transactions)
app/Http/Controllers/AgentController.php  → endpoint POST /agent/chat
app/Http/Requests/AgentChatRequest.php    → validation du message et de l'historique

resources/views/partials/agent-chat.blade.php  → widget
public/assets/js/agent-chat.js                 → chat (fetch, historique, Markdown)
public/assets/css/agent-chat.css               → styles
```

### Déroulement d'une requête

1. Le navigateur envoie `POST /agent/chat` avec le message et l'historique.
2. `EventAgentService` crée un `EventAssistant` et lui passe l'historique via `withMessages()`.
3. `EventAssistant::prompt()` délègue au SDK, qui appelle le fournisseur configuré.
4. Si le modèle demande un outil, le SDK exécute la classe `Tool` correspondante.
5. L'outil appelle `EventAgentToolbox` (requêtes Eloquent réelles, règles métier).
6. Le résultat est renvoyé au modèle, qui rédige la réponse finale.
7. Le service renvoie `reply`, `tools_used` et `meta` (modèle, nombre d'itérations).

### Réglages de l'agent

`EventAssistant` expose des méthodes lues automatiquement par le SDK :

- `instructions()` : prompt système et contexte utilisateur ;
- `tools()` : outils disponibles (les stats ne sont ajoutées que pour le staff) ;
- `provider()`, `model()`, `timeout()`, `maxSteps()`, `temperature()`.

## Tests

Les tests n'appellent jamais le vrai fournisseur :

```php
EventAssistant::fake(['Bonjour !']);
```

Ils vérifient aussi que les outils sont bien exposés au bon rôle et que la logique métier
(inscriptions, capacité, badges, statistiques) reste correcte.

```bash
php artisan test
vendor/bin/pint --test
```
