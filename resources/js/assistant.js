/**
 * Widget asisten tanya jawab.
 *
 * Mengirim pertanyaan ke POST /asisten/chat lalu membaca balasan streaming
 * (Server-Sent Events) dan menampilkannya bertahap sebagai markdown.
 */

import { marked } from 'marked';
import DOMPurify from 'dompurify';
import { qs, qsa } from './utils';

const MAX_LENGTH_FALLBACK = 400;

const ICON_SEND = '<path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>';
const ICON_STOP = '<path d="M6 6h12v12H6z"/>';

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function renderMarkdown(source) {
    return DOMPurify.sanitize(marked.parse(source));
}

function thinkingHtml(label = 'Sedang berpikir') {
    return `
        <span class="assistant-typing inline-flex items-center gap-1 align-middle" aria-hidden="true">
            <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
            <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
            <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
        </span>
        <span class="ml-2 align-middle text-xs text-ink-subtle">${escapeHtml(label)}...</span>
    `;
}

function avatarHtml() {
    const src = qs('[data-assistant-toggle] img')?.getAttribute('src') ?? '';

    return `
        <span class="assistant-avatar h-7 w-7 shrink-0" aria-hidden="true">
            <img src="${escapeHtml(src)}" alt="" width="1254" height="1254" decoding="async">
        </span>
    `;
}

export function initAssistant() {
    const root = qs('[data-assistant]');
    if (!root) return;

    const endpoint = root.dataset.endpoint;
    const panel = qs('[data-assistant-panel]', root);
    const toggle = qs('[data-assistant-toggle]', root);
    const closeBtn = qs('[data-assistant-close]', root);
    const resetBtn = qs('[data-assistant-reset]', root);
    const scrollArea = qs('[data-assistant-scroll]', root);
    const welcome = qs('[data-assistant-welcome]', root);
    const messages = qs('[data-assistant-messages]', root);
    const form = qs('[data-assistant-form]', root);
    const input = qs('[data-assistant-input]', root);
    const sendBtn = qs('[data-assistant-send]', root);

    const maxLength = Number(input?.getAttribute('maxlength')) || MAX_LENGTH_FALLBACK;

    let open = false;
    let streaming = false;
    let controller = null;
    let conversationStarted = false;

    const scrollToEnd = () => {
        if (scrollArea) scrollArea.scrollTop = scrollArea.scrollHeight;
    };

    const setOpen = (state) => {
        open = state;
        panel.hidden = !state;
        toggle.setAttribute('aria-expanded', String(state));

        if (state) {
            input?.focus();
        } else {
            toggle.focus();
        }
    };

    const setStreaming = (state) => {
        streaming = state;
        if (!sendBtn) return;

        sendBtn.disabled = state;
        sendBtn.innerHTML = state
            ? `<svg viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">${ICON_STOP}</svg>`
            : `<svg viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">${ICON_SEND}</svg>`;
    };

    const autoGrow = () => {
        if (!input) return;
        input.style.height = 'auto';
        input.style.height = `${Math.min(input.scrollHeight, 112)}px`;
        input.style.overflowY = input.scrollHeight > 112 ? 'auto' : 'hidden';
        input.style.paddingTop = input.scrollHeight > 112 ? '' : '0.375rem';
    };

    const appendUser = (text) => {
        const bubble = document.createElement('div');
        bubble.className = 'flex justify-end';
        bubble.innerHTML = `
            <p class="max-w-[85%] rounded-2xl rounded-br-md bg-brand-700 px-3.5 py-2 text-sm leading-6 text-white">${escapeHtml(text)}</p>
        `;
        messages.appendChild(bubble);
        scrollToEnd();
    };

    const appendAssistant = () => {
        const row = document.createElement('div');
        row.className = 'flex items-start gap-2.5';
        row.innerHTML = `
            ${avatarHtml()}
            <div class="assistant-prose min-w-0 max-w-[85%] rounded-2xl rounded-bl-md border border-slate-200 bg-white px-3.5 py-2.5" data-assistant-answer>
                ${thinkingHtml()}
            </div>
        `;
        messages.appendChild(row);
        scrollToEnd();

        return qs('[data-assistant-answer]', row);
    };

    const resetConversation = () => {
        controller?.abort();
        controller = null;

        conversationStarted = false;
        messages.innerHTML = '';
        if (welcome) welcome.hidden = false;
        if (input) {
            input.value = '';
            autoGrow();
        }
        setStreaming(false);
    };

    /**
     * Baca balasan streaming dan tuliskan bertahap ke gelembung jawaban.
     */
    const consume = async (response, target) => {
        const reader = response.body?.getReader();

        if (!reader) {
            target.innerHTML = `<p class="text-sm text-ink-muted">Tidak ada balasan. Coba lagi ya.</p>`;

            return;
        }

        const decoder = new TextDecoder();
        let buffer = '';
        let raw = '';
        let started = false;
        let pending = false;

        const scheduleRender = () => {
            if (pending) return;
            pending = true;

            requestAnimationFrame(() => {
                target.innerHTML = renderMarkdown(raw);
                scrollToEnd();
                pending = false;
            });
        };

        while (true) {
            const { value, done } = await reader.read();
            if (done) break;

            buffer += decoder.decode(value, { stream: true });

            const lines = buffer.split('\n');
            buffer = lines.pop() ?? '';

            for (const line of lines) {
                if (!line.startsWith('data:')) continue;

                let payload;

                try {
                    payload = JSON.parse(line.slice(5).trim());
                } catch {
                    continue;
                }

                if (payload.error) {
                    started = true;
                    target.innerHTML = `<p class="text-sm text-ink-muted">${escapeHtml(payload.error)}</p>`;
                    scrollToEnd();

                    continue;
                }

                if (payload.text) {
                    if (!started) {
                        started = true;
                        raw = '';
                    }

                    raw += payload.text;
                    scheduleRender();
                }
            }
        }

        if (raw) {
            target.innerHTML = renderMarkdown(raw);
        } else if (!started) {
            target.innerHTML = `<p class="text-sm text-ink-muted">Tidak ada balasan. Coba lagi ya.</p>`;
        }

        scrollToEnd();
    };

    const ask = async (text) => {
        const question = text.trim().slice(0, maxLength);
        if (!question || streaming) return;

        conversationStarted = true;
        if (welcome) welcome.hidden = true;

        appendUser(question);

        if (input) {
            input.value = '';
            autoGrow();
        }

        const target = appendAssistant();
        controller = new AbortController();
        setStreaming(true);

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'text/event-stream',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body: JSON.stringify({ message: question }),
                signal: controller.signal,
            });

            if (!response.ok) {
                target.innerHTML = `<p class="text-sm text-ink-muted">Asisten sedang tidak bisa dihubungi. Coba lagi nanti ya.</p>`;

                return;
            }

            await consume(response, target);
        } catch (error) {
            if (error.name !== 'AbortError') {
                target.innerHTML = `<p class="text-sm text-ink-muted">Koneksi terputus. Periksa internet lalu coba lagi.</p>`;
            }
        } finally {
            controller = null;
            setStreaming(false);
            if (open) input?.focus();
        }
    };

    /* --- Interaksi --- */
    toggle.addEventListener('click', () => {
        if (!open) setOpen(true);
        else if (streaming) controller?.abort();
        else setOpen(false);
    });

    closeBtn?.addEventListener('click', () => setOpen(false));
    resetBtn?.addEventListener('click', resetConversation);

    qsa('[data-assistant-suggestion]', root).forEach((chip) => {
        chip.addEventListener('click', () => ask(chip.dataset.assistantSuggestion ?? chip.textContent ?? ''));
    });

    form?.addEventListener('submit', (event) => {
        event.preventDefault();
        ask(input?.value ?? '');
    });

    input?.addEventListener('input', autoGrow);
    input?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            ask(input.value);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && open) setOpen(false);
    });

    document.addEventListener('click', (event) => {
        if (!open || !conversationStarted) return;
        if (root.contains(event.target)) return;

        setOpen(false);
    });

    autoGrow();
}
