/*
 * Assistant IA IIT Events
 * Connexion à POST /agent/chat avec historique de conversation.
 */
(function () {
    'use strict';

    const root = document.getElementById('iit-agent');

    if (!root) {
        return;
    }

    const panel = document.getElementById('iitAgentPanel');
    const toggle = document.getElementById('iitAgentToggle');
    const closeButton = document.getElementById('iitAgentClose');
    const form = document.getElementById('iitAgentForm');
    const input = document.getElementById('iitAgentInput');
    const sendButton = document.getElementById('iitAgentSend');
    const messages = document.getElementById('iitAgentMessages');
    const suggestions = document.getElementById('iitAgentSuggestions');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const endpoint = root.dataset.endpoint;
    const storageKey = 'iit-agent-history-v1';
    const maxHistory = 20;

    let history = loadHistory();
    let isLoading = false;

    function loadHistory() {
        try {
            const parsed = JSON.parse(window.sessionStorage.getItem(storageKey) || '[]');

            if (!Array.isArray(parsed)) {
                return [];
            }

            return parsed
                .filter((entry) => entry && ['user', 'assistant'].includes(entry.role) && typeof entry.content === 'string')
                .slice(-maxHistory);
        } catch (error) {
            return [];
        }
    }

    function saveHistory() {
        try {
            window.sessionStorage.setItem(storageKey, JSON.stringify(history.slice(-maxHistory)));
        } catch (error) {
            // Stockage indisponible (navigation privée) : la conversation reste en mémoire.
        }
    }

    function scrollToBottom() {
        messages.scrollTop = messages.scrollHeight;
    }

    function hideSuggestions() {
        if (suggestions && suggestions.parentNode) {
            suggestions.remove();
        }
    }

    function appendMessage(role, text, formatted = false) {
        const wrapper = document.createElement('div');
        wrapper.className = 'iit-agent-msg ' + (role === 'user' ? 'iit-agent-msg-user' : 'iit-agent-msg-bot');

        const bubble = document.createElement('div');
        bubble.className = 'iit-agent-bubble';

        if (formatted && role === 'assistant') {
            bubble.classList.add('iit-agent-formatted');
            bubble.appendChild(renderFormatted(text));
        } else {
            bubble.textContent = text;
        }

        wrapper.appendChild(bubble);
        messages.appendChild(wrapper);
        scrollToBottom();

        return wrapper;
    }

    function appendInline(parent, text) {
        const pattern = /(\*\*[^*]+\*\*|\*[^*]+\*|`[^`]+`|\[[^\]]+\]\(https?:\/\/[^)\s]+\))/g;
        let lastIndex = 0;

        for (const match of text.matchAll(pattern)) {
            if (match.index > lastIndex) {
                parent.appendChild(document.createTextNode(text.slice(lastIndex, match.index)));
            }

            const token = match[0];

            if (token.startsWith('**')) {
                const strong = document.createElement('strong');
                strong.textContent = token.slice(2, -2);
                parent.appendChild(strong);
            } else if (token.startsWith('*')) {
                const em = document.createElement('em');
                em.textContent = token.slice(1, -1);
                parent.appendChild(em);
            } else if (token.startsWith('`')) {
                const code = document.createElement('code');
                code.textContent = token.slice(1, -1);
                parent.appendChild(code);
            } else {
                const linkMatch = token.match(/^\[([^\]]+)\]\((https?:\/\/[^)]+)\)$/);

                if (linkMatch) {
                    const link = document.createElement('a');
                    link.textContent = linkMatch[1];
                    link.href = linkMatch[2];
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                    parent.appendChild(link);
                } else {
                    parent.appendChild(document.createTextNode(token));
                }
            }

            lastIndex = match.index + token.length;
        }

        if (lastIndex < text.length) {
            parent.appendChild(document.createTextNode(text.slice(lastIndex)));
        }
    }

    function renderFormatted(text) {
        const fragment = document.createDocumentFragment();

        String(text).split('\n').forEach((rawLine) => {
            const line = rawLine.replace(/^\s{0,3}#{1,6}\s+/, '');
            const row = document.createElement('div');
            row.className = 'iit-agent-line';

            if (line.trim() === '') {
                row.innerHTML = '&nbsp;';
            } else {
                appendInline(row, line);
            }

            fragment.appendChild(row);
        });

        return fragment;
    }

    function appendError(text) {
        const wrapper = document.createElement('div');
        wrapper.className = 'iit-agent-msg iit-agent-msg-bot iit-agent-msg-error';

        const bubble = document.createElement('div');
        bubble.className = 'iit-agent-bubble';
        bubble.textContent = text;

        wrapper.appendChild(bubble);
        messages.appendChild(wrapper);
        scrollToBottom();
    }

    function appendTyping() {
        const wrapper = document.createElement('div');
        wrapper.className = 'iit-agent-msg iit-agent-msg-bot';
        wrapper.setAttribute('aria-label', 'L\'assistant écrit');

        const bubble = document.createElement('div');
        bubble.className = 'iit-agent-bubble';

        const dots = document.createElement('span');
        dots.className = 'iit-agent-typing';
        dots.innerHTML = '<span></span><span></span><span></span>';

        bubble.appendChild(dots);
        wrapper.appendChild(bubble);
        messages.appendChild(wrapper);
        scrollToBottom();

        return wrapper;
    }

    function setLoading(loading) {
        isLoading = loading;
        input.disabled = loading;
        sendButton.disabled = loading;
        input.setAttribute('aria-busy', loading ? 'true' : 'false');

        if (!loading && !panel.hidden) {
            input.focus();
        }
    }

    function openPanel() {
        panel.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Fermer l\'assistant IA');

        if (window.matchMedia('(min-width: 768px)').matches) {
            window.setTimeout(() => input.focus(), 80);
        }
    }

    function closePanel() {
        panel.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Ouvrir l\'assistant IA');
        toggle.focus();
    }

    function autoResize() {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 120) + 'px';
    }

    function friendlyError(response, payload) {
        if (payload && typeof payload.error === 'string' && payload.error.trim() !== '') {
            return payload.error;
        }

        if (response && response.status === 419) {
            return 'Votre session a expiré. Rechargez la page puis réessayez.';
        }

        if (response && response.status === 429) {
            return 'Trop de messages envoyés. Patientez une minute avant de réessayer.';
        }

        return 'L\'assistant est momentanément indisponible. Réessayez dans quelques instants.';
    }

    async function sendMessage(rawMessage) {
        const message = String(rawMessage || '').trim();

        if (message === '' || isLoading) {
            return;
        }

        hideSuggestions();
        appendMessage('user', message);
        input.value = '';
        autoResize();
        setLoading(true);

        const typing = appendTyping();
        const priorHistory = history.slice(-maxHistory);
        const controller = new AbortController();
        const timeout = window.setTimeout(() => controller.abort(), 90000);

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    message: message,
                    history: priorHistory,
                }),
                signal: controller.signal,
            });

            const payload = await response.json().catch(() => ({}));

            if (!response.ok || payload.ok !== true) {
                throw new Error(friendlyError(response, payload));
            }

            const reply = String(payload.reply || '').trim();

            if (reply === '') {
                throw new Error('L\'assistant n\'a renvoyé aucune réponse. Réessayez.');
            }

            history.push({ role: 'user', content: message });
            history.push({ role: 'assistant', content: reply });
            history = history.slice(-maxHistory);
            saveHistory();

            typing.remove();
            appendMessage('assistant', reply, true);
        } catch (error) {
            typing.remove();

            if (error.name === 'AbortError') {
                appendError('L\'assistant met trop de temps à répondre. Réessayez.');
            } else {
                appendError(error.message || 'Une erreur est survenue. Réessayez.');
            }
        } finally {
            window.clearTimeout(timeout);
            setLoading(false);
        }
    }

    toggle.addEventListener('click', () => {
        if (panel.hidden) {
            openPanel();
        } else {
            closePanel();
        }
    });

    closeButton.addEventListener('click', closePanel);

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        sendMessage(input.value);
    });

    input.addEventListener('input', autoResize);

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) {
            closePanel();
        }
    });

    suggestions?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-prompt]');

        if (button) {
            sendMessage(button.dataset.prompt);
        }
    });

    if (history.length > 0) {
        hideSuggestions();
        history.forEach((entry) => appendMessage(entry.role, entry.content, entry.role === 'assistant'));
    }

    autoResize();
})();
