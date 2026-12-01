import gsap from 'gsap';

/**
 * The contact tabs on the Contact page: one tab per contact the admin set up (for example Supplier / Distributor
 * and Customer Service). Choosing a tab shows that contact's view and sends the form's WhatsApp message to its
 * number. Tabs follow the usual keys (arrows, Home, End). Without JavaScript the tabs stay hidden, every view
 * shows, and the form goes to the first contact. With reduced motion the view just changes.
 */
document.querySelectorAll('[data-contact-tabs]').forEach((root) => {
    const list = root.querySelector('[data-contact-tablist]');
    const tabs = Array.from(root.querySelectorAll('[data-contact-tab]'));
    const views = Array.from(root.querySelectorAll('[data-contact-view]'));
    const send = root.querySelector('[data-send="whatsapp"]');
    const recipient = root.querySelector('[data-contact-recipient]');
    const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!list || tabs.length < 2 || tabs.length !== views.length) {
        return;
    }

    let current = 0;

    const select = (index, focus = false) => {
        if (index === current) {
            return;
        }

        tabs.forEach((tab, i) => {
            tab.setAttribute('aria-selected', i === index ? 'true' : 'false');
            tab.tabIndex = i === index ? 0 : -1;
        });

        views[current].hidden = true;
        views[index].hidden = false;
        current = index;

        if (focus) {
            tabs[index].focus();
        }

        if (send) {
            send.dataset.wa = tabs[index].dataset.number;
            send.href = `https://wa.me/${tabs[index].dataset.number}`;
        }

        if (recipient) {
            recipient.textContent = tabs[index].dataset.name;
        }

        if (!calm) {
            gsap.fromTo(views[index], { autoAlpha: 0, y: 24 }, { autoAlpha: 1, y: 0, duration: 0.7, ease: 'expo.out', overwrite: true });

            if (recipient) {
                gsap.fromTo(recipient, { autoAlpha: 0, y: 8 }, { autoAlpha: 1, y: 0, duration: 0.5, ease: 'expo.out', overwrite: true });
            }
        }
    };

    list.hidden = false;
    views.forEach((view, i) => {
        view.hidden = i !== 0;
    });

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => select(index));
        tab.addEventListener('keydown', (event) => {
            const rtl = document.documentElement.dir === 'rtl';
            const step = { ArrowRight: rtl ? -1 : 1, ArrowLeft: rtl ? 1 : -1, ArrowDown: 1, ArrowUp: -1 }[event.key];
            let target = null;

            if (step !== undefined) {
                target = (index + step + tabs.length) % tabs.length;
            } else if (event.key === 'Home') {
                target = 0;
            } else if (event.key === 'End') {
                target = tabs.length - 1;
            }

            if (target !== null) {
                event.preventDefault();
                select(target, true);
            }
        });
    });
});
