<?php

namespace App\Exceptions;

use RuntimeException;

class AgentException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $statusCode = 502,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }

    public static function notConfigured(): self
    {
        return new self(
            'Le service d\'agent IA n\'est pas configuré (clé API manquante).',
            503,
        );
    }

    public static function providerError(string $message, int $statusCode = 502, ?\Throwable $previous = null): self
    {
        return new self($message, $statusCode, $previous);
    }

    public static function maxIterationsExceeded(int $maxIterations): self
    {
        return new self(
            "L'agent IA a dépassé la limite de {$maxIterations} appels d'outils sans produire de réponse finale.",
            502,
        );
    }
}
