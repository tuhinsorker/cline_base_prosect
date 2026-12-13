/**
 * Admin front end: Alpine.js (TailAdmin's stack) plus a small modal API.
 *
 * jQuery, DataTables, Select2, SweetAlert2 and Toastr are classic scripts loaded by the layout
 * (resources/views/layouts/partials/scripts.blade.php) before this module, because the inline
 * scripts that yajra/datatables prints need them as globals.
 */
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import persist from '@alpinejs/persist';

Alpine.plugin(collapse);
Alpine.plugin(persist);

/* ------------------------------------------------------------------
 * Modals: markup comes from <x-modal id="...">.
 *   Modal.open('#userModal')   Modal.close('#userModal')
 *   <button data-modal-open="#userModal">   <button data-modal-close>
 * Bootstrap-style calls keep working: $('#x').modal('show'|'hide'),
 * data-bs-toggle="modal" data-bs-target="#x", data-bs-dismiss="modal",
 * and the shown.bs.modal / hidden.bs.modal events.
 * ------------------------------------------------------------------ */
const resolve = (target) => (typeof target === 'string' ? document.querySelector(target) : target);

const fire = (el, name) => {
    el.dispatchEvent(new CustomEvent(name, { bubbles: true }));
    if (window.jQuery) {
        window.jQuery(el).trigger(name + '.bs.modal');
    }
};

const OPEN = '[data-modal][data-state="open"]';
const DURATION = 200; // keep in step with the [data-modal] transitions in app.css

const Modal = {
    isOpen(el) {
        return el?.dataset.state === 'open';
    },
    open(target) {
        const el = resolve(target);
        if (!el || this.isOpen(el)) return;
        clearTimeout(el._modalTimer);
        fire(el, 'show');
        // Start from the closed look, show it, then switch to open on the next frame so CSS animates
        el.dataset.state = 'closed';
        el.classList.remove('hidden');
        el.classList.add('flex');
        void el.offsetHeight;
        el.dataset.state = 'open';
        document.body.classList.add('overflow-hidden');
        const focusable = el.querySelector('[autofocus], input:not([type=hidden]), select, textarea');
        setTimeout(() => focusable?.focus(), 50);
        el._modalTimer = setTimeout(() => fire(el, 'shown'), DURATION);
    },
    close(target) {
        const el = resolve(target);
        if (!el || !this.isOpen(el)) return;
        clearTimeout(el._modalTimer);
        fire(el, 'hide');
        el.dataset.state = 'closed';
        if (!document.querySelector(OPEN)) {
            document.body.classList.remove('overflow-hidden');
        }
        el._modalTimer = setTimeout(() => {
            el.classList.add('hidden');
            el.classList.remove('flex');
            fire(el, 'hidden');
        }, DURATION);
    },
    toggle(target) {
        const el = resolve(target);
        if (el) this.isOpen(el) ? this.close(el) : this.open(el);
    },
};
window.Modal = Modal;

document.addEventListener('click', (e) => {
    const opener = e.target.closest('[data-modal-open], [data-bs-toggle="modal"]');
    if (opener) {
        e.preventDefault();
        Modal.open(opener.dataset.modalOpen || opener.dataset.bsTarget || opener.getAttribute('href'));
        return;
    }
    const closer = e.target.closest('[data-modal-close], [data-bs-dismiss="modal"]');
    if (closer) {
        e.preventDefault();
        Modal.close(closer.closest('[data-modal]'));
    }
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        const open = [...document.querySelectorAll(OPEN)].pop();
        if (open && open.dataset.static === undefined) Modal.close(open);
    }
});

if (window.jQuery) {
    window.jQuery.fn.modal = function (action = 'show') {
        return this.each(function () {
            if (action === 'hide') Modal.close(this);
            else if (action === 'toggle') Modal.toggle(this);
            else Modal.open(this);
        });
    };
}

/* ------------------------------------------------------------------
 * Confirm dialog (SweetAlert2): confirmAction({ title, text }).then(ok => ...)
 * ------------------------------------------------------------------ */
window.confirmAction = ({ title = 'Are you sure?', text = '', confirm = 'Yes', cancel = 'Cancel', danger = true } = {}) => {
    if (!window.Swal) return Promise.resolve(window.confirm(title));
    return window.Swal.fire({
        title,
        text,
        icon: danger ? 'warning' : 'question',
        showCancelButton: true,
        confirmButtonText: confirm,
        cancelButtonText: cancel,
        reverseButtons: true,
        customClass: danger ? { confirmButton: 'swal2-deny' } : {},
    }).then((r) => r.isConfirmed);
};

/* ------------------------------------------------------------------
 * Command palette (shadcn/ui "Command"): markup is
 * resources/views/backend/layouts/partials/command-palette.blade.php.
 * groups = [{ name, items: [{ label, hint?, icon, url? | action? }] }]
 * ------------------------------------------------------------------ */
Alpine.data('commandPalette', (groups = []) => ({
    open: false,
    query: '',
    active: 0,
    isMac: /Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent),

    get filtered() {
        const words = this.query.toLowerCase().trim().split(/\s+/).filter(Boolean);
        let index = 0;
        return groups
            .map((group) => ({
                name: group.name,
                items: group.items
                    .filter((item) => {
                        const text = `${item.label} ${item.hint ?? ''} ${group.name}`.toLowerCase();
                        return words.every((w) => text.includes(w));
                    })
                    .map((item) => ({ ...item, index: index++ })),
            }))
            .filter((group) => group.items.length);
    },

    get flat() {
        return this.filtered.flatMap((group) => group.items);
    },

    init() {
        this.$watch('query', () => this.go(0));
    },

    onGlobalKey(e) {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            this.open ? this.hide() : this.show();
            return;
        }
        const typing = e.target.closest?.('input, textarea, select, [contenteditable="true"]');
        if (e.key === '/' && !typing && !this.open) {
            e.preventDefault();
            this.show();
        }
    },

    show() {
        this.query = '';
        this.active = 0;
        this.open = true;
        document.body.classList.add('overflow-hidden');
        this.$nextTick(() => {
            document.getElementById('command-palette-input')?.focus();
            document.getElementById('command-palette-list')?.scrollTo(0, 0);
        });
    },

    hide() {
        this.open = false;
        if (!document.querySelector('[data-modal][data-state="open"]')) {
            document.body.classList.remove('overflow-hidden');
        }
    },

    move(step) {
        const n = this.flat.length;
        if (n) this.go((this.active + step + n) % n);
    },

    go(i) {
        this.active = Math.max(0, i);
        this.$nextTick(() => document.getElementById(`cmd-item-${this.active}`)?.scrollIntoView({ block: 'nearest' }));
    },

    icon(name) {
        const el = this.$refs.icons.content.querySelector(`[data-icon="${name}"]`)
            || this.$refs.icons.content.querySelector('[data-icon="chevron-right"]');
        return el ? el.innerHTML : '';
    },

    run(item) {
        if (!item) return;
        if (item.url) {
            this.hide();
            window.location.href = item.url;
        } else if (item.action === 'theme') {
            const dark = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', dark);
            localStorage.setItem('darkMode', dark);
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: dark }));
            this.hide();
        } else if (item.action === 'logout') {
            this.$refs.logout.submit();
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();
