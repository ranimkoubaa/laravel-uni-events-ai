<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Stringable;

class GetEventDetails extends EventTool
{
    public function name(): string
    {
        return 'get_event_details';
    }

    public function description(): Stringable|string
    {
        return 'Obtenir les détails complets d\'un événement (sessions, intervenants, salle, capacité et places restantes).';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'event_id' => $schema->integer()
                ->description('Identifiant numérique de l\'événement.'),
            'slug' => $schema->string()
                ->description('Slug de l\'événement.'),
        ];
    }
}
