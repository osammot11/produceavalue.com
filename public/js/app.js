/* Produce a Value — JS vanilla: menu, form audit a due passi, momento dei numeri. */
(() => {
    const doc = document.documentElement;

    /* ---- entrata dell'hero, una volta sola ---- */
    requestAnimationFrame(() => document.querySelectorAll('[data-enter]').forEach((el) => el.classList.add('is-in')));

    /* ---- menu mobile ---- */
    const nav = document.querySelector('[data-nav]');
    const toggle = document.querySelector('[data-menu-toggle]');
    if (nav && toggle) {
        const label = toggle.querySelector('.nav__toggle-label');
        const setOpen = (open) => {
            nav.toggleAttribute('data-open', open);
            toggle.setAttribute('aria-expanded', String(open));
            label.textContent = open ? 'Chiudi' : 'Menu';
            doc.classList.toggle('menu-open', open);
        };
        toggle.addEventListener('click', () => setOpen(!nav.hasAttribute('data-open')));
        nav.querySelectorAll('.nav__links a').forEach((a) => a.addEventListener('click', () => setOpen(false)));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && nav.hasAttribute('data-open')) { setOpen(false); toggle.focus(); }
        });
    }

    /* ---- menu servizi ---- */
    const drop = document.querySelector('[data-drop]');
    if (drop) {
        const btn = drop.querySelector('[data-drop-btn]');
        const setDrop = (open) => {
            drop.toggleAttribute('data-open', open);
            btn.setAttribute('aria-expanded', String(open));
        };
        btn.addEventListener('click', (e) => { e.stopPropagation(); setDrop(!drop.hasAttribute('data-open')); });
        document.addEventListener('click', (e) => { if (!drop.contains(e.target)) setDrop(false); });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && drop.hasAttribute('data-open')) { setDrop(false); btn.focus(); }
        });
        drop.addEventListener('focusout', (e) => {
            if (matchMedia('(min-width: 961px)').matches && !drop.contains(e.relatedTarget)) setDrop(false);
        });
    }

    /* ---- form audit a due passi ---- */
    const form = document.querySelector('.audit');
    if (form) {
        const steps = [...form.querySelectorAll('[data-step]')];
        const now = form.querySelector('[data-step-now]');
        const stepped = form.dataset.steps === 'on';

        const show = (n, focus) => {
            steps.forEach((s) => s.toggleAttribute('data-active', s.dataset.step === String(n)));
            if (now) now.textContent = n;
            if (focus) {
                const first = steps[n - 1].querySelector('input:not([type=hidden]), textarea');
                if (first) first.focus({ preventScroll: true });
                form.scrollIntoView({ block: 'start', behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
            }
        };

        const errorFor = (field, msg) => {
            let el = field.querySelector('.field__error');
            if (!msg) { if (el) el.remove(); field.removeAttribute('data-invalid'); return; }
            if (!el) { el = document.createElement('p'); el.className = 'field__error'; field.appendChild(el); }
            el.textContent = msg;
            field.setAttribute('data-invalid', '');
        };

        const messages = {
            business_type: 'Scegli il tipo di attività.',
            monthly_spend: 'Indica quanto investi al mese in pubblicità.',
            name: 'Scrivi nome e cognome.',
            email: 'Scrivi la tua email, così sappiamo dove risponderti.',
            website: 'Scrivi l’indirizzo del sito o dello store da analizzare.',
            privacy: 'Conferma di aver letto l’informativa privacy.',
            project_type: 'Scegli il tipo di progetto.',
            description: 'Descrivi il progetto in qualche riga.',
        };

        const validate = (scope) => {
            let firstBad = null;
            scope.querySelectorAll('[data-field]').forEach((field) => {
                const name = field.dataset.field;
                const inputs = field.querySelectorAll('input, textarea');
                if (!inputs.length || !messages[name]) return;
                let ok = true;
                const i = inputs[0];
                if (i.type === 'radio') ok = [...inputs].some((r) => r.checked);
                else if (i.type === 'checkbox') ok = i.checked;
                else ok = i.value.trim() !== '';
                let msg = ok ? '' : messages[name];
                if (ok && name === 'description' && i.value.trim().length < 20) {
                    msg = 'Aggiungi qualche dettaglio in più: almeno un paio di frasi.';
                }
                if (ok && name === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(i.value.trim())) {
                    msg = 'Questa email non sembra valida: controlla la chiocciola e il dominio.';
                }
                errorFor(field, msg);
                if (msg && !firstBad) firstBad = i;
            });
            if (firstBad) firstBad.focus();
            return !firstBad;
        };

        // pulisce l'errore appena il campo viene corretto
        form.addEventListener('change', (e) => {
            const field = e.target.closest('[data-field]');
            if (field && field.hasAttribute('data-invalid')) errorFor(field, '');
        });

        if (stepped && steps.length > 1) {
            show(1, false);
            form.querySelector('[data-next]').addEventListener('click', () => { if (validate(steps[0])) show(2, true); });
            form.querySelector('[data-back]').addEventListener('click', () => show(1, true));
        }

        form.addEventListener('submit', (e) => {
            if (!validate(form)) {
                e.preventDefault();
                if (stepped && steps[0].querySelector('[data-invalid]')) show(1, false);
                else if (stepped && steps[1].querySelector('[data-invalid]')) show(2, false);
                return;
            }
            const btn = form.querySelector('[type=submit]');
            btn.disabled = true;
            btn.textContent = 'Invio in corso…';
        });
    }

    const sent = document.querySelector('[data-sent]');
    if (sent) sent.focus({ preventScroll: true });

    /* ---- momento: i numeri dei casi salgono quando il loro gruppo entra ---- */
    document.querySelectorAll('[data-moment="tally"]').forEach((tally) => {
        tally.querySelectorAll('[data-tally]').forEach((el) => {
            const span = document.createElement('span');
            span.textContent = el.textContent;
            el.textContent = '';
            el.appendChild(span);
        });
        const reveal = () => tally.classList.add('is-in');
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                if (entries.some((en) => en.isIntersecting)) { reveal(); io.disconnect(); }
            }, { threshold: 0, rootMargin: '0px 0px -20% 0px' });
            io.observe(tally);
        } else {
            reveal();
        }
    });
})();
