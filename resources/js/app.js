import './bootstrap';
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import collapse from '@alpinejs/collapse';

Alpine.plugin(focus);
Alpine.plugin(collapse);

// Global toast queue: $store.toast.show('Alamat disalin') or window.toast('...', 'error')
Alpine.store('toast', {
    items: [],
    show(message, type = 'success', timeout = 3500) {
        const id = Date.now() + Math.random();
        this.items.push({ id, message, type });
        setTimeout(() => this.dismiss(id), timeout);
    },
    dismiss(id) {
        this.items = this.items.filter((item) => item.id !== id);
    },
});

window.toast = (message, type) => Alpine.store('toast').show(message, type);
window.Alpine = Alpine;

Alpine.start();
