<div id="iit-agent" class="iit-agent" data-endpoint="{{ route('agent.chat') }}">
    <button type="button" id="iitAgentToggle" class="iit-agent-toggle" aria-controls="iitAgentPanel"
        aria-expanded="false" aria-label="Ouvrir l'assistant IA">
        <i class="fa fa-comments" aria-hidden="true"></i>
        <span>Assistant IA</span>
    </button>

    <section id="iitAgentPanel" class="iit-agent-panel" aria-label="Assistant IA IIT Events" hidden>
        <header class="iit-agent-header">
            <div class="iit-agent-identity">
                <span class="iit-agent-avatar" aria-hidden="true">
                    <i class="fa fa-graduation-cap"></i>
                </span>
                <div>
                    <strong>Assistant IIT Events</strong>
                    <small><span class="iit-agent-dot" aria-hidden="true"></span> En ligne</small>
                </div>
            </div>

            <button type="button" id="iitAgentClose" class="iit-agent-close" aria-label="Fermer l'assistant">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </header>

        <div id="iitAgentMessages" class="iit-agent-messages" role="log" aria-live="polite">
            <div class="iit-agent-msg iit-agent-msg-bot">
                <div class="iit-agent-bubble">Bonjour 👋 Je suis l'assistant IA d'IIT Events. Posez-moi une question sur les événements, les places disponibles, les tarifs ou les inscriptions.</div>
            </div>

            <div id="iitAgentSuggestions" class="iit-agent-suggestions">
                <button type="button" class="iit-agent-suggestion" data-prompt="Quels sont les prochains événements ?">
                    Prochains événements
                </button>
                <button type="button" class="iit-agent-suggestion" data-prompt="Quelles sont les places restantes pour les prochains événements ?">
                    Places restantes
                </button>
                <button type="button" class="iit-agent-suggestion" data-prompt="Comment s'inscrire à un événement ?">
                    S'inscrire
                </button>
            </div>
        </div>

        <form id="iitAgentForm" class="iit-agent-form">
            <label class="sr-only" for="iitAgentInput">Votre message</label>
            <textarea id="iitAgentInput" class="iit-agent-input" rows="1" maxlength="1000"
                placeholder="Écrivez votre message…" required></textarea>
            <button type="submit" id="iitAgentSend" class="iit-agent-send" aria-label="Envoyer le message">
                <i class="fa fa-paper-plane" aria-hidden="true"></i>
            </button>
        </form>

        <p class="iit-agent-footnote">Assistant IA — réponses générées automatiquement.</p>
    </section>
</div>
