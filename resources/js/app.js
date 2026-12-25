document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.togglePassword);

        if (!input) return;

        const isVisible = input.type === 'text';
        input.type = isVisible ? 'password' : 'text';
        button.setAttribute('aria-pressed', String(!isVisible));
        button.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
    });
});

const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarCloseControls = document.querySelectorAll('[data-sidebar-close]');

const closeSidebar = () => {
    document.body.classList.remove('sidebar-open');
    sidebarToggle?.setAttribute('aria-expanded', 'false');
    sidebarToggle?.setAttribute('aria-label', 'Open navigation');
};

sidebarToggle?.addEventListener('click', () => {
    const isOpen = document.body.classList.toggle('sidebar-open');

    sidebarToggle.setAttribute('aria-expanded', String(isOpen));
    sidebarToggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
});

sidebarCloseControls.forEach((control) => control.addEventListener('click', closeSidebar));

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeSidebar();
});

document.querySelectorAll('.account-menu').forEach((menu) => {
    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target)) menu.open = false;
    });
});

const roleSelect = document.querySelector('[data-role-select]');
const managerField = document.querySelector('[data-manager-field]');
const managerSelect = document.querySelector('[data-manager-select]');

roleSelect?.addEventListener('change', () => {
    const isExecutive = roleSelect.value === 'executive';

    if (managerField) managerField.hidden = !isExecutive;
    if (!isExecutive && managerSelect) managerSelect.value = '';
});

const addressList = document.querySelector('[data-address-list]');
const addressTemplate = document.querySelector('[data-address-template]');
const addAddressButton = document.querySelector('[data-add-address]');

addAddressButton?.addEventListener('click', () => {
    if (!addressList || !addressTemplate) return;

    const index = Number(addressList.dataset.nextIndex || '0');
    const addressMarkup = addressTemplate.innerHTML.replaceAll('__INDEX__', String(index));
    const holder = document.createElement('div');
    holder.innerHTML = addressMarkup;
    const address = holder.firstElementChild;

    if (!address) return;

    address.querySelector('[data-address-number]').textContent = String(addressList.children.length + 1);
    addressList.append(address);
    addressList.dataset.nextIndex = String(index + 1);
    address.querySelector('input[name$="[line1]"]')?.focus();
});

addressList?.addEventListener('click', (event) => {
    const removeButton = event.target.closest('[data-remove-address]');
    removeButton?.closest('[data-address-row]')?.remove();
});

addressList?.addEventListener('change', (event) => {
    const checkbox = event.target.closest('[data-default-address]');

    if (!checkbox?.checked) return;

    addressList.querySelectorAll('[data-default-address]').forEach((otherCheckbox) => {
        if (otherCheckbox !== checkbox) otherCheckbox.checked = false;
    });
});

const paymentMethodList = document.querySelector('[data-payment-method-list]');
const paymentMethodTemplate = document.querySelector('[data-payment-method-template]');
const addPaymentMethodButton = document.querySelector('[data-add-payment-method]');

addPaymentMethodButton?.addEventListener('click', () => {
    if (!paymentMethodList || !paymentMethodTemplate) return;

    const index = Number(paymentMethodList.dataset.nextIndex || '0');
    const holder = document.createElement('div');
    holder.innerHTML = paymentMethodTemplate.innerHTML.replaceAll('__INDEX__', String(index));
    const method = holder.firstElementChild;

    if (!method) return;

    method.querySelector('[data-payment-method-number]').textContent = String(paymentMethodList.children.length + 1);
    paymentMethodList.append(method);
    paymentMethodList.dataset.nextIndex = String(index + 1);
    method.querySelector('input[name$="[brand]"]')?.focus();
});

paymentMethodList?.addEventListener('click', (event) => {
    const removeButton = event.target.closest('[data-remove-payment-method]');
    removeButton?.closest('[data-payment-method-row]')?.remove();
});

document.querySelectorAll('[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

const chatNewToggle = document.querySelector('[data-chat-new-toggle]');
const chatNewPanel = document.querySelector('#chat-new-conversation');

const openChatCreatePanel = () => {
    if (!chatNewPanel || !chatNewToggle) return;
    chatNewPanel.hidden = false;
    chatNewToggle.setAttribute('aria-expanded', 'true');
    chatNewPanel.querySelector('select')?.focus();
};

chatNewToggle?.addEventListener('click', () => {
    const isOpen = !chatNewPanel.hidden;
    chatNewPanel.hidden = isOpen;
    chatNewToggle.setAttribute('aria-expanded', String(!isOpen));
});
document.querySelectorAll('[data-chat-new-empty]').forEach((button) => button.addEventListener('click', openChatCreatePanel));

const chatPage = document.querySelector('[data-chat-user-channel]');
const chatMessageList = document.querySelector('[data-chat-message-list]');
const chatScroll = document.querySelector('[data-chat-message-scroll]');
const chatComposer = document.querySelector('[data-chat-composer]');
const chatInput = document.querySelector('[data-chat-input]');
const chatAttachmentInput = document.querySelector('[data-chat-attachments]');
const chatAttachmentTrigger = document.querySelector('[data-chat-attachment-trigger]');
const chatAttachmentSelection = document.querySelector('[data-chat-attachment-selection]');
const chatAttachmentNames = document.querySelector('[data-chat-attachment-names]');
const chatAttachmentClear = document.querySelector('[data-chat-attachment-clear]');
const chatError = document.querySelector('[data-chat-error]');
const sidebarChatLink = document.querySelector('[data-sidebar-chat-link]');

const updateSidebarUnread = (amount) => {
    if (!sidebarChatLink) return;
    let badge = sidebarChatLink.querySelector('[data-sidebar-unread]');
    const current = Number.parseInt(badge?.textContent || '0', 10) || 0;
    const next = Math.max(0, current + amount);
    if (next === 0) {
        badge?.remove();
        return;
    }
    if (!badge) {
        badge = document.createElement('span');
        badge.className = 'sidebar-unread-badge';
        badge.dataset.sidebarUnread = '';
        sidebarChatLink.append(badge);
    }
    badge.textContent = next.toLocaleString();
    badge.setAttribute('aria-label', `${next.toLocaleString()} unread messages`);
    badge.title = `${next.toLocaleString()} unread messages`;
};

const setSidebarUnread = (total) => {
    if (!sidebarChatLink) return;
    const badge = sidebarChatLink.querySelector('[data-sidebar-unread]');
    const count = Math.max(0, Number(total) || 0);
    if (count === 0) {
        badge?.remove();
        return;
    }
    if (badge) {
        badge.textContent = count.toLocaleString();
        badge.setAttribute('aria-label', `${count.toLocaleString()} unread messages`);
        badge.title = `${count.toLocaleString()} unread messages`;
        return;
    }
    const nextBadge = document.createElement('span');
    nextBadge.className = 'sidebar-unread-badge';
    nextBadge.dataset.sidebarUnread = '';
    nextBadge.textContent = count.toLocaleString();
    nextBadge.setAttribute('aria-label', `${count.toLocaleString()} unread messages`);
    nextBadge.title = `${count.toLocaleString()} unread messages`;
    sidebarChatLink.append(nextBadge);
};

const setChatUnreadTotal = (total) => {
    const count = Math.max(0, Number(total) || 0);
    const label = document.querySelector('[data-chat-unread-total]');
    if (chatPage) chatPage.dataset.chatUnreadCount = String(count);
    if (label) label.textContent = `${count.toLocaleString()} unread`;
};

const appendChatMessage = (message, ownMessageOverride = null) => {
    if (!chatMessageList) return;

    const existingMessage = chatMessageList.querySelector(`[data-message-id="${message.id}"]`);
    const ownMessage = typeof ownMessageOverride === 'boolean'
        ? ownMessageOverride
        : Number(message.sender_id) === Number(chatPage.dataset.chatUserId);

    if (existingMessage) {
        if (ownMessage && !existingMessage.classList.contains('chat-message-own')) {
            existingMessage.classList.remove('chat-message-incoming');
            existingMessage.classList.add('chat-message-own');
            existingMessage.querySelectorAll('.chat-message-avatar, .chat-message-sender').forEach((element) => element.remove());

            if (!existingMessage.querySelector('[data-read-status]')) {
                const status = document.createElement('span');
                status.className = 'chat-message-read-status';
                status.dataset.readStatus = '';
                status.textContent = 'Unread';
                existingMessage.querySelector('.chat-message-content')?.append(status);
            }
        }

        return;
    }

    const article = document.createElement('article');
    article.className = `chat-message ${ownMessage ? 'chat-message-own' : 'chat-message-incoming'}`;
    article.dataset.messageId = message.id;

    if (!ownMessage) {
        const avatar = document.createElement('span');
        avatar.className = 'chat-message-avatar';
        avatar.textContent = (message.sender_name || '?').slice(0, 1).toUpperCase();
        article.append(avatar);
    }

    const content = document.createElement('div');
    content.className = 'chat-message-content';
    if (!ownMessage && chatPage.dataset.chatIsGroup === '1') {
        const sender = document.createElement('strong');
        sender.className = 'chat-message-sender';
        sender.textContent = message.sender_name || 'Teammate';
        content.append(sender);
    }
    if (message.body) {
        const bubble = document.createElement('div');
        bubble.className = 'chat-message-bubble';
        bubble.textContent = message.body;
        content.append(bubble);
    }
    (message.attachments || []).forEach((attachment) => {
        const link = document.createElement('a');
        link.className = 'chat-attachment-link';
        link.href = attachment.download_url;
        link.download = '';
        const name = document.createElement('span');
        name.textContent = attachment.name;
        const size = document.createElement('small');
        size.textContent = `${(Number(attachment.size) / 1024).toFixed(1)} KB`;
        name.append(size);
        link.append(name);
        content.append(link);
    });
    const time = document.createElement('time');
    time.dateTime = message.created_at;
    time.textContent = new Intl.DateTimeFormat(undefined, { hour: 'numeric', minute: '2-digit' }).format(new Date(message.created_at));
    content.append(time);
    if (ownMessage) {
        const readStatus = document.createElement('span');
        readStatus.className = 'chat-message-read-status';
        readStatus.dataset.readStatus = '';
        readStatus.textContent = 'Unread';
        content.append(readStatus);
    }
    article.append(content);
    chatMessageList.append(article);
    if (chatScroll) chatScroll.scrollTop = chatScroll.scrollHeight;
};

const markChatMessageRead = async (messageId) => {
    if (!chatPage?.dataset.chatReadUrl || !messageId) return;
    const token = document.querySelector('meta[name="csrf-token"]')?.content;

    try {
        const response = await fetch(chatPage.dataset.chatReadUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
            body: JSON.stringify({ message_id: messageId }),
        });
        if (response.ok) {
            const payload = await response.json();
            setSidebarUnread(payload.unread_count);
            setChatUnreadTotal(payload.unread_count);
            const conversationLink = document.querySelector(`[data-conversation-id="${chatPage.dataset.chatConversationId}"]`);
            conversationLink?.querySelector('[data-unread-badge]')?.remove();
        }
    } catch (_) {
        // Server history remains available if read-state updates cannot connect.
    }
};

chatAttachmentTrigger?.addEventListener('click', () => chatAttachmentInput?.click());
chatAttachmentInput?.addEventListener('change', () => {
    const files = Array.from(chatAttachmentInput.files || []);
    if (chatAttachmentNames) chatAttachmentNames.textContent = files.map((file) => file.name).join(', ');
    if (chatAttachmentSelection) chatAttachmentSelection.hidden = files.length === 0;
});
chatAttachmentClear?.addEventListener('click', () => {
    if (chatAttachmentInput) chatAttachmentInput.value = '';
    if (chatAttachmentNames) chatAttachmentNames.textContent = '';
    if (chatAttachmentSelection) chatAttachmentSelection.hidden = true;
    chatAttachmentTrigger?.focus();
});

chatComposer?.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!chatInput || (!chatInput.value.trim() && !chatAttachmentInput?.files.length)) return;
    const submitButton = chatComposer.querySelector('button[type="submit"]');
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const formData = new FormData(chatComposer);
    formData.set('body', chatInput.value.trim());
    if (submitButton) submitButton.disabled = true;
    if (chatError) chatError.hidden = true;

    try {
        const response = await fetch(chatComposer.action, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
            body: formData,
        });
        const payload = await response.json();
        if (!response.ok) throw new Error(payload.message || 'Message could not be sent. Please try again.');
        appendChatMessage(payload.message, true);
        if (typeof payload.unread_count !== 'undefined') {
            setSidebarUnread(payload.unread_count);
            setChatUnreadTotal(payload.unread_count);
        }
        chatInput.value = '';
        chatInput.style.height = 'auto';
        if (chatAttachmentInput) chatAttachmentInput.value = '';
        if (chatAttachmentSelection) chatAttachmentSelection.hidden = true;
        if (chatAttachmentNames) chatAttachmentNames.textContent = '';
    } catch (error) {
        if (chatError) {
            chatError.textContent = error.message || 'Message could not be sent. Please try again.';
            chatError.hidden = false;
        }
    } finally {
        if (submitButton) submitButton.disabled = false;
        chatInput.focus();
    }
});

chatInput?.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        chatComposer?.requestSubmit();
    }
});
chatInput?.addEventListener('input', () => {
    chatInput.style.height = 'auto';
    chatInput.style.height = `${Math.min(chatInput.scrollHeight, 120)}px`;
});

if (chatScroll) chatScroll.scrollTop = chatScroll.scrollHeight;

if (sidebarChatLink && window.Echo) {
    window.Echo.private(sidebarChatLink.dataset.chatUserChannel).listen('.chat.message.sent', (message) => {
        const sameVisibleConversation = Number(chatPage?.dataset.chatConversationId || 0) === Number(message.conversation_id)
            && document.visibilityState === 'visible';
        if (!sameVisibleConversation && Number(message.sender_id) !== Number(chatPage?.dataset.chatUserId || sidebarChatLink.dataset.chatUserChannel.split('.').at(-1))) {
            updateSidebarUnread(1);
            if (document.querySelector('[data-chat-unread-total]')) {
                setChatUnreadTotal(Number(chatPage.dataset.chatUnreadCount || 0) + 1);
            }
        }
    });
}

if (chatPage && window.Echo) {
    const connectionStatus = document.querySelector('[data-chat-connection]');
    const pusherConnection = window.Echo.connector?.pusher?.connection;
    const setChatConnection = (isConnected) => {
        if (!connectionStatus) return;
        connectionStatus.classList.toggle('is-connected', isConnected);
        connectionStatus.querySelector('span').textContent = isConnected ? 'Live' : 'Reconnecting';
    };
    pusherConnection?.bind('state_change', ({ current }) => setChatConnection(current === 'connected'));
    let previouslyConnected = pusherConnection?.state === 'connected';
    pusherConnection?.bind('connected', () => {
        setChatConnection(true);
        if (previouslyConnected) window.location.reload();
        previouslyConnected = true;
    });
    pusherConnection?.bind('disconnected', () => setChatConnection(false));
    pusherConnection?.bind('error', () => setChatConnection(false));

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState !== 'visible' || !chatMessageList) return;
        const lastMessage = chatMessageList.lastElementChild;
        if (lastMessage && lastMessage.classList.contains('chat-message-own') === false) {
            markChatMessageRead(lastMessage.dataset.messageId);
        }
    });

    window.Echo.private(chatPage.dataset.chatUserChannel)
        .listen('.chat.message.sent', (message) => {
            const currentId = Number(chatPage.dataset.chatConversationId || 0);
            if (Number(message.conversation_id) === currentId) {
                appendChatMessage(message);
                if (document.visibilityState === 'visible' && Number(message.sender_id) !== Number(chatPage.dataset.chatUserId)) {
                    markChatMessageRead(message.id);
                }
                return;
            }

            const conversationLink = document.querySelector(`[data-conversation-id="${message.conversation_id}"]`);
            if (!conversationLink || Number(message.sender_id) === Number(chatPage.dataset.chatUserId)) return;
            const meta = conversationLink.querySelector('.chat-conversation-meta');
            let badge = meta?.querySelector('[data-unread-badge]');
            if (meta && !badge) {
                badge = document.createElement('span');
                badge.className = 'chat-unread-badge';
                badge.dataset.unreadBadge = '';
                meta.append(badge);
            }
            if (badge) badge.textContent = String(Math.min(99, Number.parseInt(badge.textContent || '0', 10) + 1));
        })
        .listen('.chat.messages.read', (notice) => {
            if (Number(notice.conversation_id) !== Number(chatPage.dataset.chatConversationId)
                || Number(notice.reader_id) === Number(chatPage.dataset.chatUserId)) return;
            chatMessageList?.querySelectorAll('.chat-message-own[data-message-id]').forEach((message) => {
                if (Number(message.dataset.messageId) <= Number(notice.last_read_message_id)) {
                    const status = message.querySelector('[data-read-status]');
                    if (status) status.textContent = 'Read';
                }
            });
        })
        .listen('.chat.access.revoked', (notice) => {
            const conversationLink = document.querySelector(`[data-conversation-id="${notice.conversation_id}"]`);
            (conversationLink?.closest('.chat-conversation-row') || conversationLink)?.remove();
            if (Number(chatPage.dataset.chatConversationId || 0) === Number(notice.conversation_id)) window.location.assign('/chat');
        });
}

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';
