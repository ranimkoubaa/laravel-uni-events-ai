<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Stringable;

class CancelRegistration extends EventTool
{
    public function name(): string
    {
        return 'cancel_registration';
    }

    public function description(): Stringable|string
    {
        return 'Annuler une inscription existante pour un événement non encore passé.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'reference' => $schema->string()
                ->required()
                ->description('Référence de l\'inscription à annuler.'),
            'email' => $schema->string()
                ->description('E-mail du participant (obligatoire pour les visiteurs non connectés).'),
        ];
    }
}
