import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
});

const registerCirvoPresence = () => {
    if (!window.Alpine) {
        return;
    }

    if (!window.Alpine.store('cirvoPresence')) {
        window.Alpine.store('cirvoPresence', {
            connected: false,
            onlineUsers: [],
            byRoom(roomId) {
                return this.onlineUsers.filter((u) => Number(u.current_room_id) === Number(roomId));
            },
        });
    }

    const userId = document.body?.dataset?.userId;
    if (!userId || window.__cirvoOfficeSubscribed) {
        return;
    }

    window.__cirvoOfficeSubscribed = true;

    window.Echo.join('office')
        .here((users) => {
            window.Alpine.store('cirvoPresence').connected = true;
            window.Alpine.store('cirvoPresence').onlineUsers = users;
        })
        .joining((user) => {
            const store = window.Alpine.store('cirvoPresence');
            store.onlineUsers = [...store.onlineUsers.filter((u) => u.id !== user.id), user];
        })
        .leaving((user) => {
            const store = window.Alpine.store('cirvoPresence');
            store.onlineUsers = store.onlineUsers.filter((u) => u.id !== user.id);
        })
        .listen('UserEnteredRoom', (payload) => {
            const store = window.Alpine.store('cirvoPresence');
            store.onlineUsers = store.onlineUsers.map((u) =>
                u.id === payload.user_id
                    ? { ...u, current_room_id: payload.room_id, presence_status: payload.presence_status }
                    : u,
            );
        })
        .listen('UserLeftRoom', (payload) => {
            const store = window.Alpine.store('cirvoPresence');
            store.onlineUsers = store.onlineUsers.map((u) =>
                u.id === payload.user_id
                    ? { ...u, current_room_id: null, presence_status: 'online' }
                    : u,
            );
        })
        .listen('UserStatusUpdated', (payload) => {
            const store = window.Alpine.store('cirvoPresence');
            store.onlineUsers = store.onlineUsers.map((u) =>
                u.id === payload.user_id
                    ? { ...u, presence_status: payload.presence_status, current_room_id: payload.room_id }
                    : u,
            );
        });

    window.Echo.private(`user.${userId}`).listen('OfficeInviteSent', (payload) => {
        window.dispatchEvent(new CustomEvent('cirvo-office-invite', { detail: payload }));
    });
};

document.addEventListener('alpine:init', registerCirvoPresence);
document.addEventListener('livewire:navigated', registerCirvoPresence);
