import './bootstrap';
import Alpine from 'alpinejs';

Alpine.data('mobileMenu', () => ({
    open: false,
    toggle() {
        this.open = !this.open;
    },
    close() {
        this.open = false;
    },
}));

Alpine.data('heroSlider', (total = 1) => ({
    current: 0,
    total,
    next() {
        this.current = (this.current + 1) % this.total;
    },
    prev() {
        this.current = (this.current - 1 + this.total) % this.total;
    },
    goTo(index) {
        this.current = index;
    },
}));

window.Alpine = Alpine;

Alpine.start();
