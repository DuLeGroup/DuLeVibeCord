import './bootstrap';

const body = document.body;
const themeOptions = ['dark', 'grape', 'aqua'];
const savedTheme = localStorage.getItem('dulevibecord-theme');

function setTheme(theme) {
    const nextTheme = themeOptions.includes(theme) ? theme : 'dark';
    body.dataset.theme = nextTheme;
    localStorage.setItem('dulevibecord-theme', nextTheme);
    document.querySelectorAll('[data-set-theme]').forEach((button) => {
        button.classList.toggle('active', button.dataset.setTheme === nextTheme);
    });
}

setTheme(savedTheme);

document.querySelectorAll('[data-set-theme]').forEach((button) => {
    button.addEventListener('click', () => setTheme(button.dataset.setTheme));
});

document.querySelector('[data-theme-toggle]')?.addEventListener('click', () => {
    const current = themeOptions.indexOf(body.dataset.theme);
    setTheme(themeOptions[(current + 1) % themeOptions.length]);
});

document.querySelectorAll('[data-dialog]').forEach((button) => {
    button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.dialog);
        if (dialog instanceof HTMLDialogElement) dialog.showModal();
    });
});

document.querySelectorAll('[data-close-dialog]').forEach((button) => {
    button.addEventListener('click', () => button.closest('dialog')?.close());
});

document.querySelectorAll('dialog').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
});

if (document.querySelector('.toast-error')?.dataset.errorContext) {
    const dialog = document.getElementById(document.querySelector('.toast-error').dataset.errorContext);
    if (dialog && !dialog.open) dialog.showModal();
}

const searchInput = document.getElementById('chat-search');
const searchEmpty = document.getElementById('search-empty');

searchInput?.addEventListener('input', () => {
    const query = searchInput.value.trim().toLocaleLowerCase();
    let visible = 0;
    document.querySelectorAll('.conversation-item').forEach((item) => {
        const matches = item.dataset.chatName.includes(query);
        item.hidden = !matches;
        if (matches) visible += 1;
    });
    if (searchEmpty) searchEmpty.hidden = visible > 0 || query.length === 0;
});

document.addEventListener('keydown', (event) => {
    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        searchInput?.focus();
    }
    if (event.key === 'Escape') {
        document.querySelectorAll('dialog[open]').forEach((dialog) => dialog.close());
    }
});

const messageInput = document.getElementById('message-input');
const messageForm = messageInput?.closest('form');
const resizeMessageInput = () => {
    if (!messageInput) return;
    messageInput.style.height = 'auto';
    messageInput.style.height = `${Math.min(messageInput.scrollHeight, 132)}px`;
};

messageInput?.addEventListener('input', resizeMessageInput);
messageInput?.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
        event.preventDefault();
        if (messageInput.value.trim()) messageForm?.requestSubmit();
    }
});
resizeMessageInput();

const emojiPicker = document.getElementById('emoji-picker');
document.querySelector('.emoji-toggle')?.addEventListener('click', () => {
    if (emojiPicker) emojiPicker.hidden = !emojiPicker.hidden;
});

emojiPicker?.querySelectorAll('[data-emoji]').forEach((button) => {
    button.addEventListener('click', () => {
        if (!messageInput) return;
        const start = messageInput.selectionStart;
        const end = messageInput.selectionEnd;
        const emoji = button.dataset.emoji;
        messageInput.setRangeText(emoji, start, end, 'end');
        messageInput.focus();
        resizeMessageInput();
        emojiPicker.hidden = true;
    });
});

document.addEventListener('click', (event) => {
    if (emojiPicker && !event.target.closest('.composer-tools')) emojiPicker.hidden = true;
});

if (window.matchMedia('(max-width: 720px)').matches && document.querySelector('.conversation-item.selected')) {
    body.classList.add('show-chats');
}

document.querySelector('.conversation-item.selected')?.addEventListener('click', () => {
    if (window.matchMedia('(max-width: 720px)').matches) body.classList.add('show-chats');
});

const messageScroll = document.getElementById('message-scroll');
if (messageScroll) messageScroll.scrollTop = messageScroll.scrollHeight;

if (messageScroll?.dataset.updatesUrl) {
    const currentUserId = Number(messageScroll.dataset.currentUserId);
    const isGroup = messageScroll.dataset.isGroup === 'true';
    const csrfToken = document.querySelector('input[name="_token"]')?.value ?? '';
    const messageIds = [...messageScroll.querySelectorAll('[data-message-id]')].map((node) => Number(node.dataset.messageId));
    let lastMessageId = Math.max(0, ...messageIds);

    const makeAvatar = (name) => {
        const avatar = document.createElement('span');
        avatar.className = 'avatar avatar-mini';
        avatar.textContent = [...name][0]?.toLocaleUpperCase() ?? '?';
        return avatar;
    };

    const pollMessages = async () => {
        if (document.visibilityState !== 'visible') return;
        const url = new URL(messageScroll.dataset.updatesUrl, window.location.origin);
        url.searchParams.set('after', String(lastMessageId));

        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!response.ok) return;
            const result = await response.json();
            const keepScroll = messageScroll.scrollHeight - messageScroll.scrollTop - messageScroll.clientHeight < 100;

            result.messages.forEach((message) => {
                const ownMessage = Number(message.user_id) === currentUserId;
                const row = document.createElement('article');
                row.className = `message-row${ownMessage ? ' message-own' : ''}`;
                row.dataset.messageId = String(message.id);

                if (isGroup && !ownMessage) row.append(makeAvatar(message.author));

                const content = document.createElement('div');
                content.className = 'message-content';
                if (isGroup && !ownMessage) {
                    const author = document.createElement('span');
                    author.className = 'message-author';
                    author.textContent = message.author;
                    content.append(author);
                }

                const bubble = document.createElement('div');
                bubble.className = 'message-bubble';
                bubble.textContent = message.body;
                content.append(bubble);

                const meta = document.createElement('div');
                meta.className = 'message-meta';
                const time = document.createElement('time');
                time.className = 'message-time';
                time.textContent = message.time;
                meta.append(time);

                const tools = document.createElement('div');
                tools.className = 'message-tools';
                ['👍', '❤️', '😂'].forEach((emoji) => {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/messages/${message.id}/reactions`;
                    const token = document.createElement('input');
                    token.type = 'hidden';
                    token.name = '_token';
                    token.value = csrfToken;
                    const reaction = document.createElement('button');
                    reaction.className = 'reaction-button';
                    reaction.name = 'reaction';
                    reaction.value = emoji;
                    reaction.textContent = emoji;
                    form.append(token, reaction);
                    tools.append(form);
                });
                meta.append(tools);
                content.append(meta);
                row.append(content);
                messageScroll.append(row);
                lastMessageId = Number(message.id);
            });

            if (keepScroll && result.messages.length) messageScroll.scrollTop = messageScroll.scrollHeight;
        } catch {
            // A temporary network failure should not interrupt the conversation.
        }
    };

    window.setInterval(pollMessages, 4000);
}

const authTabs = document.querySelectorAll('[data-auth-tab]');
const authForms = document.querySelectorAll('[data-auth-form]');

function activateAuthTab(tab) {
    authTabs.forEach((button) => button.classList.toggle('active', button.dataset.authTab === tab));
    authForms.forEach((form) => form.classList.toggle('active', form.dataset.authForm === tab));
}

authTabs.forEach((button) => {
    button.addEventListener('click', () => activateAuthTab(button.dataset.authTab));
});

if (authTabs.length && !document.querySelector('.auth-tab.active')) activateAuthTab('login');
// WRITE ALL JS IN main.js( resources/js/main.js )
