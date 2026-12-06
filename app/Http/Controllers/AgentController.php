<?php

namespace App\Http\Controllers;

use App\Exceptions\AgentException;
use App\Http\Requests\AgentChatRequest;
use App\Services\Agent\EventAgentService;
use Illuminate\Http\JsonResponse;

class AgentController extends Controller
{
    public function __construct(
        protected EventAgentService $agentService,
    ) {}

    public function chat(AgentChatRequest $request): JsonResponse
    {
        try {
            $result = $this->agentService->chat(
                message: $request->validated('message'),
                history: $request->validated('history', []),
                user: $request->user(),
            );

            return response()->json([
                'ok' => true,
                'reply' => $result['reply'],
                'tools_used' => $result['tools_used'],
                'meta' => $result['meta'],
            ]);
        } catch (AgentException $exception) {
            return response()->json([
                'ok' => false,
                'error' => $exception->getMessage(),
            ], $exception->statusCode);
        }
    }
}
