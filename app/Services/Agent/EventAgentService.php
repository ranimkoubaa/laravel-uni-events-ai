<?php

namespace App\Services\Agent;

use App\Ai\Agents\EventAssistant;
use App\Exceptions\AgentException;
use App\Models\User;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Log;
use Laravel\Ai\Exceptions\AiException;
use Laravel\Ai\Exceptions\InsufficientCreditsException;
use Laravel\Ai\Exceptions\InvalidApiKeyException;
use Laravel\Ai\Exceptions\ProviderConnectionException;
use Laravel\Ai\Exceptions\ProviderOverloadedException;
use Laravel\Ai\Exceptions\RateLimitedException;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Responses\Data\ToolResult;
use Throwable;

class EventAgentService
{
    protected const UNAVAILABLE_MESSAGE = 'L\'assistant IA est momentanément indisponible (configuration ou crédits du fournisseur).';

    /**
     * Envoie un message à l'agent IA et exécute les appels d'outils nécessaires.
     *
     * @param  list<array{role: string, content: string}>  $history
     * @return array{
     *     reply: string,
     *     tools_used: list<array{name: string, arguments: array<string, mixed>, ok: bool}>,
     *     meta: array{model: string, iterations: int}
     * }
     */
    public function chat(string $message, array $history = [], ?User $user = null): array
    {
        $provider = (string) config('services.ai_agent.provider', 'gemini');

        $this->ensureConfigured($provider);

        $agent = new EventAssistant($user);

        try {
            $response = $agent
                ->withMessages($this->toMessages($history))
                ->prompt($message);
        } catch (Throwable $exception) {
            throw $this->mapProviderException($exception);
        }

        $reply = trim($response->text);

        if ($reply === '') {
            throw AgentException::providerError('Le modèle IA n\'a renvoyé aucune réponse exploitable.');
        }

        return [
            'reply' => $reply,
            'tools_used' => $response->toolResults->map(fn (ToolResult $tool): array => [
                'name' => $tool->name,
                'arguments' => $tool->arguments,
                'ok' => $this->toolSucceeded($tool),
            ])->values()->all(),
            'meta' => [
                'model' => $response->meta->model ?? $agent->model(),
                'iterations' => max(1, $response->steps->count()),
            ],
        ];
    }

    /**
     * Vérifie que le fournisseur IA configuré dispose bien de ses identifiants.
     */
    protected function ensureConfigured(string $provider): void
    {
        $configuration = config("ai.providers.{$provider}");

        if (! is_array($configuration)) {
            throw AgentException::notConfigured();
        }

        $keyOptional = in_array($provider, ['ollama', 'openai-compatible'], true);

        if (! $keyOptional && blank($configuration['key'] ?? null)) {
            throw AgentException::notConfigured();
        }
    }

    /**
     * Convertit l'historique du frontend en messages compréhensibles par le SDK.
     *
     * @param  list<array{role: string, content: string}>  $history
     * @return list<Message>
     */
    protected function toMessages(array $history): array
    {
        $messages = [];

        foreach ($history as $entry) {
            $role = $entry['role'] ?? '';
            $content = trim((string) ($entry['content'] ?? ''));

            if (in_array($role, ['user', 'assistant'], true) && $content !== '') {
                $messages[] = new Message($role, $content);
            }
        }

        return $messages;
    }

    /**
     * Détermine si l'outil a renvoyé un résultat métier positif.
     */
    protected function toolSucceeded(ToolResult $tool): bool
    {
        if (! $tool->successful()) {
            return false;
        }

        $result = is_array($tool->result)
            ? $tool->result
            : json_decode((string) $tool->result, true);

        return is_array($result) && ($result['ok'] ?? false) === true;
    }

    /**
     * Traduit les erreurs du SDK en réponses HTTP propres pour l'application.
     */
    protected function mapProviderException(Throwable $exception): AgentException
    {
        if ($exception instanceof AgentException) {
            return $exception;
        }

        if ($exception instanceof InvalidApiKeyException || $exception instanceof InsufficientCreditsException) {
            Log::warning('AI agent configuration error', ['exception' => $exception->getMessage()]);

            return AgentException::providerError(self::UNAVAILABLE_MESSAGE, 503, $exception);
        }

        if ($exception instanceof RateLimitedException) {
            Log::warning('AI agent rate limited', ['exception' => $exception->getMessage()]);

            return AgentException::providerError(
                'Trop de requêtes vers le fournisseur IA. Réessayez dans un instant.',
                429,
                $exception,
            );
        }

        if ($exception instanceof ProviderOverloadedException || $exception instanceof ProviderConnectionException) {
            Log::warning('AI agent provider unavailable', ['exception' => $exception->getMessage()]);

            return AgentException::providerError(
                'Le fournisseur IA est momentanément indisponible. Réessayez plus tard.',
                502,
                $exception,
            );
        }

        if ($exception instanceof RequestException) {
            $status = $exception->response?->status();
            $apiMessage = $exception->response?->json('error.message')
                ?? $exception->response?->json('0.error.message')
                ?? $exception->response?->json('message');

            Log::warning('AI agent HTTP error', [
                'status' => $status,
                'body' => $exception->response?->body(),
            ]);

            if (in_array($status, [401, 402, 403], true)) {
                return AgentException::providerError(self::UNAVAILABLE_MESSAGE, 503, $exception);
            }

            return AgentException::providerError(
                is_string($apiMessage) && $apiMessage !== ''
                    ? $apiMessage
                    : "Erreur du fournisseur IA (HTTP {$status}).",
                502,
                $exception,
            );
        }

        if ($exception instanceof AiException) {
            Log::warning('AI agent error', ['exception' => $exception->getMessage()]);

            return AgentException::providerError($exception->getMessage(), 502, $exception);
        }

        Log::error('AI agent unexpected error', ['exception' => $exception->getMessage()]);

        return AgentException::providerError(
            'Une erreur inattendue est survenue lors de la génération de la réponse.',
            502,
            $exception,
        );
    }
}
