<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Stringable;

class GetRegistrationStatus extends EventTool
{
    public function name(): string
    {
        return 'get_registration_status';
    }

    public function description(): Stringable|string
    {
        return 'Consulter le statut réel d\'une inscription (confirmation, paiement, présence, badge QR, certificat).';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'reference' => $schema->string()
                ->description('Référence d\'inscription (ex : IIT-2026-XXXXXX).'),
            'email' => $schema->string()
                ->description('Adresse e-mail associée à l\'inscription (obligatoire pour les visiteurs non connectés).'),
        ];
    }
}
