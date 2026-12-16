import './bootstrap';
import Alpine from 'alpinejs';

Alpine.data('heroSlider', (total = 0) => ({
    current: 0,
    total,
    timer: null,

    init() {
        if (this.total > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            this.start();
        }
    },

    start() {
        this.stop();
        this.timer = window.setInterval(() => this.next(), 7000);
    },

    stop() {
        if (this.timer !== null) {
            window.clearInterval(this.timer);
            this.timer = null;
        }
    },

    go(index) {
        this.current = index;
        this.start();
    },

    next() {
        this.current = (this.current + 1) % this.total;
    },

    previous() {
        this.current = (this.current - 1 + this.total) % this.total;
    },

    destroy() {
        this.stop();
    },
}));

window.Alpine = Alpine;
Alpine.start();
