# IIT Events

Plateforme web de gestion et de réservation des événements de l'**Institut International de Technologie (IIT) — Sfax**, avec un assistant conversationnel basé sur l'intelligence artificielle.

![Page d'accueil](docs/captures/01-accueil.png)

## Fonctionnalités

### Site public
- Accueil avec chiffres clés et prochains événements
- Agenda filtrable (à venir, passés, tous)
- Fiche détaillée : description, intervenants, programme, places restantes
- Annuaire des intervenants, programme, tarifs, actualités, contact, newsletter

### Inscription et espace participant
- Inscription en trois étapes avec calcul automatique du tarif
- Contrôle de capacité et prévention des doublons
- Transaction et verrouillage pour éviter la surréservation
- Confirmation immédiate, badge nominatif avec QR code, certificat PDF
- Espace « Mon espace » : inscriptions, badges, certificats, profil, annulation

### Administration
- Tableau de bord et statistiques
- Gestion des événements, inscriptions, badges et certificats
- Check-in et scan des badges à l'entrée
- Gestion des utilisateurs, salles, formules et demandes d'organisateur
- Cloisonnement : un organisateur ne gère que ses propres événements

### Assistant IA
- Widget de chat disponible sur tout le site
- Réponses construites à partir de la base réelle via des outils
- Recherche d'événements, détails, disponibilité, formules, suivi d'inscription
- Création et annulation d'inscription, statistiques réservées au staff
- Rendu Markdown, historique de conversation, gestion propre des erreurs

## Stack technique

| Élément | Technologie |
|---|---|
| Framework | Laravel 13.17 |
| Langage | PHP 8.3 |
| Base de données | MySQL |
| Front-end | Blade, CSS et JavaScript natifs |
| Intelligence artificielle | [`laravel/ai`](https://github.com/laravel/ai) 1.5 — Gemini 3.5 Flash Lite |
| PDF / QR | Dompdf, Endroid QR Code |
| Tests | PHPUnit — 23 tests, 191 assertions |

## Assistant IA

L'assistant utilise le SDK officiel **`laravel/ai`**, l'équivalent Laravel de `symfony/ai-bundle`.

```text
app/Ai/Agents/EventAssistant.php        agent (instructions, outils, réglages)
app/Ai/Tools/                           8 outils exposés au modèle
app/Services/Agent/EventAgentService.php    orchestration et erreurs
app/Services/Agent/EventAgentToolbox.php    règles métier et requêtes Eloquent
```

Le modèle ne répond jamais au hasard : il appelle des outils qui interrogent la base de données.
La clé API reste côté serveur, dans `.env`.

Configuration :

```env
AI_AGENT_PROVIDER=gemini
AI_AGENT_API_KEY=
AI_AGENT_BASE_URL=https://generativelanguage.googleapis.com/v1beta/
AI_AGENT_MODEL=gemini-3.5-flash-lite
AI_AGENT_TIMEOUT=60
AI_AGENT_MAX_ITERATIONS=5
AI_AGENT_TEMPERATURE=0.2
```

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Configurer ensuite la connexion MySQL et la clé du fournisseur IA dans `.env`.

## Comptes de démonstration

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | `admin@iit.tn` | `password` |
| Participant | `participant@iit.tn` | `password` |

> Ces comptes sont créés par les seeders et destinés à la démonstration. Ils doivent être modifiés avant toute mise en production.

## Tests

```bash
php artisan test
vendor/bin/pint --test
```

Les tests n'appellent jamais le vrai fournisseur : `EventAssistant::fake([...])` simule les réponses.

## Documentation

- [Compte rendu PDF](docs/compte-rendu-ranim-koubaa.pdf) — analyse, architecture, agent IA, tests et captures
- [Documentation de l'assistant](docs/assistant-ia.md)
- [Captures d'écran](docs/captures)

## Structure du projet

```text
app/
├── Ai/                  agent et outils IA
├── Http/Controllers/    contrôleurs publics, participant et admin
├── Models/              15 modèles Eloquent
└── Services/Agent/      orchestration et logique métier de l'assistant

database/migrations/     23 migrations
resources/views/         vues Blade
routes/web.php           80 routes
tests/                   23 tests automatisés
```

## Auteure

**Ranim Koubaa** — 2ème GLNT  
Institut International de Technologie — Sfax
