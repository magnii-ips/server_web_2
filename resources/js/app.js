import './bootstrap';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
    forceTLS: true,
});

function showArticleToast(article = {}) {
    const container = document.getElementById('realtime-notifications');
    if (!container) return;

    const title = article.title ?? 'Новая статья';
    const url = article.url ?? (article.id ? `/articles/${article.id}` : '/articles');

    const toastEl = document.createElement('div');
    toastEl.className = 'toast show border-0 shadow';
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');

    const header = document.createElement('div');
    header.className = 'toast-header bg-dark text-white';

    const strong = document.createElement('strong');
    strong.className = 'me-auto';
    strong.textContent = 'Новая статья';

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'btn-close btn-close-white';
    closeBtn.setAttribute('aria-label', 'Закрыть');
    closeBtn.addEventListener('click', () => toastEl.remove());

    header.append(strong, closeBtn);

    const body = document.createElement('div');
    body.className = 'toast-body bg-white d-flex flex-column gap-2';

    const titleEl = document.createElement('div');
    titleEl.textContent = title;

    const actions = document.createElement('div');
    actions.className = 'd-flex gap-2';

    const link = document.createElement('a');
    link.href = url;
    link.className = 'btn btn-sm btn-primary';
    link.textContent = 'Открыть';

    const reloadBtn = document.createElement('button');
    reloadBtn.type = 'button';
    reloadBtn.className = 'btn btn-sm btn-outline-secondary';
    reloadBtn.textContent = 'Обновить список';
    reloadBtn.addEventListener('click', () => window.location.reload());

    actions.append(link, reloadBtn);
    body.append(titleEl, actions);
    toastEl.append(header, body);
    container.appendChild(toastEl);

    if (window.bootstrap?.Toast) {
        const bsToast = window.bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 8000 });
        bsToast.show();
        toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove(), { once: true });
    } else {
        setTimeout(() => toastEl.remove(), 8000);
    }
}

window.Echo.channel('test')
    .listen('.App\\Events\\NewArticleEvent', (e) => {
        console.log('NewArticleEvent:', e);
        showArticleToast(e.article ?? e);
    });