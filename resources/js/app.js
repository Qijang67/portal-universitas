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

Alpine.data('agendaFilter', () => ({
    query: '',
    status: 'all',
    category: 'all',
    visibleCount: 0,

    init() {
        this.apply();
        this.$watch('query', () => this.apply());
        this.$watch('status', () => this.apply());
        this.$watch('category', () => this.apply());
    },

    apply() {
        const keyword = this.query.trim().toLowerCase();
        let count = 0;

        this.$refs.items.querySelectorAll('[data-agenda-item]').forEach((item) => {
            const text = (item.textContent || '').toLowerCase();
            const matchesQuery = keyword === '' || text.includes(keyword);
            const matchesStatus = this.status === 'all' || item.dataset.status === this.status;
            const matchesCategory = this.category === 'all' || item.dataset.category === this.category;
            const visible = matchesQuery && matchesStatus && matchesCategory;

            item.hidden = !visible;
            if (visible) {
                count += 1;
            }
        });

        this.visibleCount = count;
    },

    reset() {
        this.query = '';
        this.status = 'all';
        this.category = 'all';
        this.apply();
    },
}));

window.Alpine = Alpine;
Alpine.start();
