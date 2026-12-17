import Alpine from 'alpinejs';

/** The same test as App\Support\PhoneNumber: 03XXXXXXXXX, +923XXXXXXXXX or 923XXXXXXXXX, spaces and dashes allowed. */
function isMobileNumber(value) {
    const latin = value.replace(/[۰-۹٠-٩]/g, (digit) => digit.charCodeAt(0) & 15);

    return /^(?:\+92|92|0)3\d{9}$/.test(latin.replace(/[\s-]/g, ''));
}

/** Whether a field takes part: hidden and switched-off fields are not checked or sent. */
function inUse(input) {
    return !input.disabled && input.offsetParent !== null;
}

/** The error text for a field, or nothing when it is fine. The server checks everything again. */
function fieldError(input) {
    const value = input.value.trim();

    if (!inUse(input)) return '';
    if (value === '') return input.dataset.required ?? '';
    if (input.type === 'tel') return isMobileNumber(value) ? '' : input.dataset.format;
    if (input.type === 'email') return input.validity.valid ? '' : input.dataset.format;

    return '';
}

/** Red border, message under the field, and both linked for screen readers. */
function showError(input, text) {
    const message = document.getElementById(`${input.id}-error`);
    if (!message) return;

    message.textContent = text;
    message.hidden = !text;

    if (text) {
        input.setAttribute('aria-invalid', 'true');
        input.setAttribute('aria-describedby', message.id);
    } else {
        input.removeAttribute('aria-invalid');
        input.removeAttribute('aria-describedby');
    }
}

const escape = (text) => text.replace(/[&<>"']/g, (c) => `&#${c.charCodeAt(0)};`);

/**
 * Fills :names in a line of text. Each value is wrapped in <bdi>, so a number keeps
 * its direction inside Urdu. Same rule as App\Support\Text on the server.
 */
function fill(line, values) {
    return escape(line).replace(/:([a-z_]+)/g, (match, name) => (name in values ? `<bdi>${escape(String(values[name]))}</bdi>` : match));
}

/*
 * What the buyer has typed is kept in this tab while they switch language or the page
 * reloads. It is cleared as soon as the order is accepted.
 */
const SAVED_FORM = 'pma-order-form';
const SKIP_FIELDS = ['_token', 'form_token', 'website'];

function saveForm(form) {
    const values = {};
    for (const element of form.elements) {
        if (!element.name || SKIP_FIELDS.includes(element.name)) continue;
        values[element.name] = element.type === 'checkbox' ? element.checked : element.value;
    }
    try {
        sessionStorage.setItem(SAVED_FORM, JSON.stringify(values));
    } catch {
        // Private browsing can refuse storage. The form still works.
    }
}

function restoreForm(form) {
    let values;
    try {
        values = JSON.parse(sessionStorage.getItem(SAVED_FORM) ?? 'null');
    } catch {
        return;
    }
    if (!values) return;

    for (const element of form.elements) {
        if (!(element.name in values)) continue;
        if (element.type === 'checkbox') element.checked = values[element.name];
        else element.value = values[element.name];
        // Lets Alpine's x-model see the value.
        element.dispatchEvent(new Event(element.type === 'checkbox' || element.tagName === 'SELECT' ? 'change' : 'input', { bubbles: true }));
    }
}

/**
 * The order form: live total, copies stepper, checks when a field is left,
 * and sending with fetch so that a failure keeps everything typed.
 */
Alpine.data('orderForm', (settings) => ({
    ...settings,
    sending: false,

    init() {
        const form = this.$root;
        // Old input from the server (a form sent without this script) wins over the saved copy.
        const hasServerErrors = !this.$refs.formError.hidden || form.querySelector('[aria-invalid="true"]');

        if (!hasServerErrors) this.$nextTick(() => restoreForm(form));
        if (sessionStorage.getItem('pma-page-expired')) {
            sessionStorage.removeItem('pma-page-expired');
            this.showFormError(this.pageExpired);
        }

        form.addEventListener('input', () => saveForm(form));
        form.addEventListener('change', () => saveForm(form));

        // The browser may bring the page back from memory with the button still disabled.
        window.addEventListener('pageshow', () => (this.sending = false));

        if (hasServerErrors) this.$nextTick(() => this.focusFirstError());
    },

    get copies() {
        return Math.min(Math.max(Math.trunc(Number(this.quantity)) || 1, 1), this.maxQuantity);
    },

    get total() {
        return this.copies * this.unitPrice + this.deliveryCharge;
    },

    get breakdown() {
        const book = this.unitPrice.toLocaleString('en-US') + (this.copies > 1 ? ` × ${this.copies}` : '');

        return fill(this.breakdownFormat, { book, delivery: this.deliveryCharge.toLocaleString('en-US') });
    },

    step(change) {
        this.quantity = this.copies + change;
        this.quantity = this.copies;
        this.$nextTick(() => saveForm(this.$root));
    },

    money(amount) {
        return this.moneyFormat.replace(':amount', amount.toLocaleString('en-US'));
    },

    /** While typing, an error can only go away. */
    clear(event) {
        const input = event.target;
        if (input.getAttribute('aria-invalid') && fieldError(input) === '') showError(input, '');
    },

    /** A field is checked when the buyer leaves it. */
    check(event) {
        const input = event.target;
        if (!input.dataset || !(input.dataset.required || input.dataset.format)) return;
        // Only once something was typed, or the field was already marked.
        if (input.value.trim() !== '' || input.getAttribute('aria-invalid')) showError(input, fieldError(input));
    },

    showFormError(text) {
        this.$refs.formErrorText.textContent = text;
        this.$refs.formError.hidden = !text;
    },

    focusFirstError() {
        const first = this.$root.querySelector('[aria-invalid="true"]');
        if (first) first.focus();
        else if (!this.$refs.formError.hidden) this.$refs.formError.focus();
    },

    async submit() {
        if (this.sending) return;

        const form = this.$root;
        this.quantity = this.copies;
        this.showFormError('');

        const inputs = [...form.querySelectorAll('[data-required], [data-format]')];
        inputs.forEach((input) => showError(input, fieldError(input)));
        if (inputs.some((input) => fieldError(input))) {
            this.focusFirstError();
            return;
        }

        this.sending = true;
        let response;

        try {
            response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
        } catch {
            response = null;
        }

        const data = response ? await response.json().catch(() => ({})) : {};

        // Only an order the server has saved leads to the thank-you page.
        if (response?.ok && data.redirect) {
            sessionStorage.removeItem(SAVED_FORM);
            window.location.assign(data.redirect);
            return;
        }

        this.sending = false;

        if (response?.status === 419) {
            // The page was open too long. Reload it; what was typed comes back.
            saveForm(form);
            sessionStorage.setItem('pma-page-expired', '1');
            window.location.reload();
            return;
        }

        if (response?.status === 422 && data.errors) {
            for (const [name, messages] of Object.entries(data.errors)) {
                const input = form.elements.namedItem(name);
                if (input instanceof HTMLElement && document.getElementById(`${input.id}-error`) && inUse(input)) {
                    showError(input, messages[0]);
                } else {
                    this.showFormError(messages[0]);
                }
            }
        } else {
            this.showFormError(this.sendError);
        }

        this.focusFirstError();
    },
}));

/** The phone menu. */
Alpine.data('siteNav', () => ({
    open: false,

    init() {
        document.addEventListener('click', (event) => {
            if (this.open && !this.$root.contains(event.target)) this.open = false;
        });
    },

    toggle() {
        this.open = !this.open;
    },

    close() {
        if (!this.open) return;
        this.open = false;
        this.$root.querySelector('.menu-button')?.focus();
    },
}));

/** The row of sample pages: arrows, dots, swipe, and a larger view of a page. */
Alpine.data('slider', () => ({
    atStart: true,
    atEnd: true,
    active: 0,
    caption: '',

    init() {
        new ResizeObserver(() => this.update()).observe(this.$refs.track);
    },

    get items() {
        return [...this.$refs.track.children];
    },

    /** Distance from one page to the next. */
    get stepSize() {
        const [first, second] = this.items;
        return second ? Math.abs(second.offsetLeft - first.offsetLeft) : first.offsetWidth;
    },

    get direction() {
        return getComputedStyle(this.$refs.track).direction === 'rtl' ? -1 : 1;
    },

    update() {
        const track = this.$refs.track;
        const offset = Math.abs(track.scrollLeft);
        this.atStart = offset < 8;
        this.atEnd = offset + track.clientWidth >= track.scrollWidth - 8;
        this.active = this.atEnd ? this.items.length - 1 : Math.round(offset / this.stepSize);
    },

    scrollToOffset(offset) {
        const smooth = !matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.$refs.track.scrollTo({ left: this.direction * offset, behavior: smooth ? 'smooth' : 'auto' });
    },

    move(step) {
        this.scrollToOffset(Math.abs(this.$refs.track.scrollLeft) + step * this.stepSize);
    },

    goTo(index) {
        this.scrollToOffset(index * this.stepSize);
    },

    open(index) {
        const item = this.items[index];
        this.$refs.large.innerHTML = item.querySelector('.sample-sheet').innerHTML;
        this.caption = item.querySelector('.sample-caption').textContent.trim();
        this.$refs.dialog.showModal();
    },

    close() {
        this.$refs.dialog.close();
    },
}));

/**
 * The order bar on phones. It steps aside while the form is on screen or the
 * keyboard is open, so it never covers a field.
 */
Alpine.data('orderBar', () => ({
    formVisible: false,
    typing: false,

    get hidden() {
        return this.formVisible || this.typing;
    },

    init() {
        const card = document.getElementById('order');
        if (card) {
            new IntersectionObserver(([entry]) => (this.formVisible = entry.isIntersecting)).observe(card);
        }

        const isField = (element) => element?.matches?.('input:not([type="checkbox"]), select, textarea');
        document.addEventListener('focusin', (event) => (this.typing = isField(event.target)));
        document.addEventListener('focusout', () => setTimeout(() => (this.typing = isField(document.activeElement)), 0));

        // Some phones keep focus after closing the keyboard: watch the visible height too.
        window.visualViewport?.addEventListener('resize', () => {
            const keyboard = window.visualViewport.height < window.innerHeight * 0.75;
            this.typing = keyboard && isField(document.activeElement);
        });
    },
}));

Alpine.start();
