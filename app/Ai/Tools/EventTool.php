<?php

namespace App\Ai\Tools;

use App\Models\User;
use App\Services\Agent\EventAgentToolbox;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

abstract class EventTool implements Tool
{
    public function __construct(
        protected ?User $user = null,
    ) {}

    /**
     * Nom de l'outil exposé au modèle.
     */
    abstract public function name(): string;

    /**
     * Exécute l'outil via la boîte à outils métier.
     */
    public function handle(Request $request): string
    {
        $result = app(EventAgentToolbox::class)->execute(
            $this->name(),
            $request->all(),
            $this->user,
        );

        return json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{"ok":false}';
    }
}
