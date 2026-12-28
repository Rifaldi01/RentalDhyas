import 'bootstrap';

/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Echo exposes an expressive API to subscribe to channels and listen for
 * events broadcast by the Laravel back-end.
 */

import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

const pusherCluster = import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'ap1';
const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY ?? '5af8b56c9ba705ddfb37';

// This installation is served from /rentalAdhijasa/public, not the web root.
const broadcastingAuthEndpoint = `${window.location.origin}/rentalAdhijasa/public/broadcasting/auth`;
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: pusherKey,
    cluster: pusherCluster,
    wsHost: import.meta.env.VITE_PUSHER_HOST ?? `ws-${pusherCluster}.pusher.com`,
    wsPort: import.meta.env.VITE_PUSHER_PORT ?? 80,
    wssPort: import.meta.env.VITE_PUSHER_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
    authEndpoint: broadcastingAuthEndpoint,
    auth: {
        headers: csrfToken ? {
            'X-CSRF-TOKEN': csrfToken,
        } : {},
    },
});