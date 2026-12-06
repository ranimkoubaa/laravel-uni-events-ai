<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Stringable;

class CreateRegistration extends EventTool
{
    public function name(): string
    {
        return 'create_registration';
    }

    public function description(): Stringable|string
    {
        return 'Enregistrer une nouvelle inscription à un événement en appliquant toutes les règles de validation et de capacité.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'event_id' => $schema->integer()
                ->description('Identifiant de l\'événement.'),
            'event_slug' => $schema->string()
                ->description('Slug de l\'événement (si event_id non fourni).'),
            'ticket_type_id' => $schema->integer()
                ->description('Identifiant de la formule de billet.'),
            'ticket_slug' => $schema->string()
                ->description('Slug de la formule de billet (si ticket_type_id non fourni).'),
            'first_name' => $schema->string()
                ->max(100)
                ->required()
                ->description('Prénom du participant.'),
            'last_name' => $schema->string()
                ->max(100)
                ->required()
                ->description('Nom du participant.'),
            'email' => $schema->string()
                ->max(150)
                ->required()
                ->description('Adresse e-mail du participant.'),
            'phone' => $schema->string()
                ->max(30)
                ->required()
                ->description('Numéro de téléphone valide (6 à 30 caractères).'),
            'participants_count' => $schema->integer()
                ->min(1)
                ->max(30)
                ->description('Nombre de participants (1 à 30, défaut 1).'),
            'institution' => $schema->string()
                ->max(150)
                ->description('Établissement ou entreprise (optionnel).'),
            'study_level' => $schema->string()
                ->max(100)
                ->description('Niveau d\'étude ou fonction (optionnel).'),
            'message' => $schema->string()
                ->max(1000)
                ->description('Message complémentaire (optionnel).'),
            'accept_terms' => $schema->boolean()
                ->required()
                ->description('Confirmation explicite que l\'utilisateur accepte les conditions d\'inscription.'),
        ];
    }
}
