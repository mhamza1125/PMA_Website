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

Alpine.start();
