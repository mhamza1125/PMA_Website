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

/** The same test as App\Support\PhoneNumber: Pakistani mobiles, Urdu and Arabic digits allowed. */
function isMobileNumber(value) {
    const latin = value.replace(/[۰-۹٠-٩]/g, (digit) => digit.charCodeAt(0) & 15);

    return /^(?:\+92|92|0)3\d{9}$/.test(latin.replace(/[\s-]/g, ''));
}

/** The error text for a field, or nothing when it is fine. The server checks everything again. */
function fieldError(input) {
    const value = input.value.trim();

    if (input.disabled || input.offsetParent === null) return '';
    if (value === '') return input.required ? input.dataset.required : '';
    if (input.type === 'tel') return isMobileNumber(value) ? '' : input.dataset.format;
    if (input.type === 'email') return input.validity.valid ? '' : input.dataset.format;

    return '';
}

function showError(input, text) {
    const id = `${input.id}-error`;
    let message = document.getElementById(id);

    if (text && !message) {
        message = document.createElement('p');
        message.id = id;
        message.className = 'mt-2 font-semibold text-danger';
        input.after(message);
    }

    if (message) message.textContent = text;
    if (text) input.setAttribute('aria-invalid', 'true');
    else input.removeAttribute('aria-invalid');

    const described = (input.getAttribute('aria-describedby') ?? '').split(' ').filter((part) => part && part !== id);
    if (text) described.push(id);
    if (described.length) input.setAttribute('aria-describedby', described.join(' '));
    else input.removeAttribute('aria-describedby');
}

/** The order form: live total, copies stepper, errors beside the field, and one submit only. */
Alpine.data('orderForm', (form) => ({
    ...form,
    sending: false,
    init() {
        // Without this script the browser's own messages still work.
        this.$root.noValidate = true;
        // The browser may bring the page back from memory with the button still disabled.
        window.addEventListener('pageshow', () => (this.sending = false));
        this.$nextTick(() => this.$refs.errors?.focus());
    },
    get copies() {
        return Math.min(Math.max(Math.trunc(Number(this.quantity)) || 1, 1), this.maxQuantity);
    },
    get books() {
        return this.copies * this.unitPrice;
    },
    step(change) {
        this.quantity = this.copies + change;
        this.quantity = this.copies;
    },
    money(amount) {
        return this.moneyFormat.replace(':amount', amount.toLocaleString('en-US'));
    },
    /** While typing an error can only go away. */
    clear(event) {
        const input = event.target;
        if (input.getAttribute('aria-invalid') && fieldError(input) === '') showError(input, '');
    },
    /** New errors wait a moment: text that appears mid-click would move the button away. */
    check(event) {
        const input = event.target;
        if (input.dataset.required || input.dataset.format) setTimeout(() => showError(input, fieldError(input)), 200);
    },
    submit(event) {
        this.quantity = this.copies;

        const inputs = [...this.$root.querySelectorAll('[data-required], [data-format]')];
        inputs.forEach((input) => showError(input, fieldError(input)));
        const wrong = inputs.find((input) => fieldError(input));

        if (wrong) {
            event.preventDefault();
            wrong.focus();
        } else {
            this.sending = true;
        }
    },
}));

/** The header: the phone menu, and the link of the section being read is marked. */
Alpine.data('siteNav', () => ({
    open: false,
    current: '',
    init() {
        const observer = new IntersectionObserver(
            (entries) => entries.forEach((entry) => entry.isIntersecting && (this.current = entry.target.id)),
            { rootMargin: '-40% 0px -55% 0px' },
        );

        new Set([...this.$root.querySelectorAll('a[href^="#"]')].map((link) => link.hash.slice(1)))
            .forEach((id) => document.getElementById(id) && observer.observe(document.getElementById(id)));
    },
}));

/** A row of cards that slides sideways. Works the same way round in Urdu. */
Alpine.data('slider', () => ({
    start: true,
    end: true,
    init() {
        new ResizeObserver(() => this.update()).observe(this.$refs.track);
    },
    update() {
        const track = this.$refs.track;
        const offset = Math.abs(track.scrollLeft);
        this.start = offset < 8;
        this.end = offset + track.clientWidth >= track.scrollWidth - 8;
    },
    move(step) {
        const track = this.$refs.track;
        const direction = getComputedStyle(track).direction === 'rtl' ? -1 : 1;
        const smooth = !matchMedia('(prefers-reduced-motion: reduce)').matches;
        track.scrollBy({ left: direction * step * track.clientWidth * 0.85, behavior: smooth ? 'smooth' : 'auto' });
    },
}));

Alpine.start();
