import Alpine from 'alpinejs';

/** The order bar on phones: hidden while another order button, or the form itself, is on screen. */
Alpine.data('orderBar', (...ids) => ({
    visible: {},
    get shown() {
        return !Object.values(this.visible).some(Boolean);
    },
    init() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => (this.visible[entry.target.id] = entry.isIntersecting));
        });

        ids.map((id) => document.getElementById(id))
            .filter(Boolean)
            .forEach((element) => {
                this.visible[element.id] = true;
                observer.observe(element);
            });
    },
}));

/** The order form: live total, the two optional fields, and one submit only. */
Alpine.data('orderForm', (form) => ({
    ...form,
    sending: false,
    init() {
        // The browser may bring the page back from memory with the button still disabled.
        window.addEventListener('pageshow', () => (this.sending = false));
        this.$nextTick(() => this.$refs.errors?.focus());
    },
    get books() {
        return Number(this.quantity) * this.unitPrice;
    },
    money(amount) {
        return this.moneyFormat.replace(':amount', amount.toLocaleString('en-US'));
    },
}));

Alpine.start();
