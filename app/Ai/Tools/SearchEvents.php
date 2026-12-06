<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Stringable;

class SearchEvents extends EventTool
{
    public function name(): string
    {
        return 'search_events';
    }

    public function description(): Stringable|string
    {
        return 'Rechercher et lister les événements réels de la plateforme avec leurs dates, lieux, tarifs et places restantes.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()
                ->description('Mot-clé dans le titre, résumé, description, lieu ou ville.'),
            'period' => $schema->string()
                ->enum(['upcoming', 'past', 'all'])
                ->description('Période ciblée (par défaut : upcoming).'),
            'category_slug' => $schema->string()
                ->description('Slug de la catégorie.'),
            'city' => $schema->string()
                ->description('Ville de l\'événement.'),
            'is_free' => $schema->boolean()
                ->description('Filtrer uniquement les événements gratuits (true) ou payants (false).'),
            'include_unpublished' => $schema->boolean()
                ->description('Inclure les brouillons/annulés (réservé au staff authentifié).'),
            'limit' => $schema->integer()
                ->min(1)
                ->max(20)
                ->description('Nombre maximum de résultats (1 à 20, défaut 8).'),
        ];
    }
}
