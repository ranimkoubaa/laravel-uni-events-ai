<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Stringable;

class ListTicketTypes extends EventTool
{
    public function name(): string
    {
        return 'list_ticket_types';
    }

    public function description(): Stringable|string
    {
        return 'Lister toutes les formules de billets actives avec leurs tarifs, avantages et capacité maximale par inscription.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [];
    }
}
