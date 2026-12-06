<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Stringable;

class CheckEventAvailability extends EventTool
{
    public function name(): string
    {
        return 'check_event_availability';
    }

    public function description(): Stringable|string
    {
        return 'Vérifier en temps réel si un événement accepte les inscriptions pour un nombre de participants et calculer le tarif.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'event_id' => $schema->integer()
                ->description('Identifiant de l\'événement.'),
            'slug' => $schema->string()
                ->description('Slug de l\'événement.'),
            'participants_count' => $schema->integer()
                ->min(1)
                ->max(30)
                ->description('Nombre de participants souhaité (1 à 30, défaut 1).'),
            'ticket_type_id' => $schema->integer()
                ->description('Identifiant de la formule de billet.'),
            'ticket_slug' => $schema->string()
                ->description('Slug de la formule de billet.'),
        ];
    }
}
