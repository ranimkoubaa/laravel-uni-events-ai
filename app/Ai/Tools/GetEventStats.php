<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Stringable;

class GetEventStats extends EventTool
{
    public function name(): string
    {
        return 'get_event_stats';
    }

    public function description(): Stringable|string
    {
        return 'Obtenir les statistiques réelles d\'administration (événements, inscriptions, participants, check-ins, badges, certificats, revenus). Réservé aux administrateurs et organisateurs.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'event_id' => $schema->integer()
                ->description('Filtrer les statistiques sur un événement précis (optionnel).'),
            'slug' => $schema->string()
                ->description('Slug de l\'événement à détailler (optionnel).'),
        ];
    }
}
