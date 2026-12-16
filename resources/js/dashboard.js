const menus = () => document.querySelectorAll('details[data-dismissible][open]');

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    menus().forEach((menu) => {
        menu.removeAttribute('open');
        menu.querySelector('summary')?.focus();
    });
});

document.addEventListener('click', (event) => {
    menus().forEach((menu) => {
        if (!menu.contains(event.target)) {
            menu.removeAttribute('open');
        }
    });
});

const root = document.documentElement;
const sidebar = document.getElementById('sidebar');
const toggle = document.querySelector('[data-sidebar-toggle]');

if (sidebar && toggle) {
    const isOpen = () => sidebar.hasAttribute('data-open');
    const focusable = () => sidebar.querySelectorAll('a[href], button:not([disabled])');

    const setOpen = (open) => {
        sidebar.toggleAttribute('data-open', open);
        root.toggleAttribute('data-sidebar-open', open);
        toggle.setAttribute('aria-expanded', String(open));

        if (open) {
            focusable()[0]?.focus();
        } else {
            toggle.focus();
        }
    };

    toggle.addEventListener('click', () => setOpen(!isOpen()));

    document.querySelectorAll('[data-sidebar-close]').forEach((element) => {
        element.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (!isOpen()) {
            return;
        }

        if (event.key === 'Escape') {
            setOpen(false);
        }

        if (event.key === 'Tab') {
            const items = focusable();
            const first = items[0];
            const last = items[items.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
        if (event.matches && isOpen()) {
            sidebar.removeAttribute('data-open');
            root.removeAttribute('data-sidebar-open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
}

if (document.querySelector('[data-tiptap]')) {
    import('./dashboard/editor.js');
}

/*
 * Show and hide a password. The state lives on the button (aria-pressed) and is applied to the input, so it can be
 * applied again after Livewire re-renders the field and puts type="password" back.
 */
const applyPasswordToggle = (button) => {
    const input = document.getElementById(button.dataset.passwordToggle);
    const visible = button.getAttribute('aria-pressed') === 'true';

    if (!input) {
        return;
    }

    input.type = visible ? 'text' : 'password';
    button.setAttribute('aria-label', visible ? button.dataset.hide : button.dataset.show);
    button.querySelector('[data-eye]').hidden = visible;
    button.querySelector('[data-eye-off]').hidden = !visible;
};

document.addEventListener('click', (event) => {
    const button = event.target instanceof Element ? event.target.closest('[data-password-toggle]') : null;

    if (!button) {
        return;
    }

    button.setAttribute('aria-pressed', String(button.getAttribute('aria-pressed') !== 'true'));
    applyPasswordToggle(button);
});

document.addEventListener('livewire:init', () => {
    window.Livewire.hook('morphed', () => {
        document.querySelectorAll('[data-password-toggle]').forEach(applyPasswordToggle);
    });
});

const loginForm = document.querySelector('[data-login-form]');

if (loginForm) {
    const password = loginForm.querySelector('#password');
    const caps = loginForm.querySelector('[data-caps]');
    const submit = loginForm.querySelector('button[type="submit"]');

    password.addEventListener('keydown', (event) => {
        caps.hidden = !event.getModifierState('CapsLock');
    });
    password.addEventListener('blur', () => {
        caps.hidden = true;
    });

    // Stops a second click from sending the form twice while the first request is on its way.
    loginForm.addEventListener('submit', (event) => {
        if (submit.hasAttribute('data-busy')) {
            event.preventDefault();

            return;
        }

        submit.setAttribute('data-busy', '');
        submit.querySelector('[data-submit-text]').textContent = submit.dataset.busyLabel;
    });
}

/*
 * Toasts. Each one closes by itself after its timeout, unless the pointer or the keyboard focus is on it, and has a
 * close button. They are also set up when Livewire adds one to the page after an update.
 */
const closeToast = (toast) => {
    if (toast.hasAttribute('data-closing')) {
        return;
    }

    toast.setAttribute('data-closing', '');

    const remove = () => {
        const stack = toast.parentElement;

        toast.remove();

        if (stack && stack.children.length === 0) {
            stack.remove();
        }
    };

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        remove();
    } else {
        toast.addEventListener('animationend', remove, { once: true });
        window.setTimeout(remove, 400);
    }
};

const setUpToast = (toast) => {
    if (toast.hasAttribute('data-toast-ready')) {
        return;
    }

    toast.setAttribute('data-toast-ready', '');

    const timeout = Number(toast.dataset.timeout) || 5000;
    let timer = null;
    let left = timeout;
    let started = 0;

    const start = () => {
        started = Date.now();
        timer = window.setTimeout(() => closeToast(toast), left);
    };

    const pause = () => {
        window.clearTimeout(timer);
        left -= Date.now() - started;
    };

    toast.addEventListener('mouseenter', pause);
    toast.addEventListener('mouseleave', start);
    toast.addEventListener('focusin', pause);
    toast.addEventListener('focusout', start);
    toast.querySelector('[data-toast-close]')?.addEventListener('click', () => closeToast(toast));

    start();
};

document.querySelectorAll('[data-toast]').forEach(setUpToast);

new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
        mutation.addedNodes.forEach((node) => {
            if (node instanceof Element) {
                if (node.matches('[data-toast]')) {
                    setUpToast(node);
                }

                node.querySelectorAll('[data-toast]').forEach(setUpToast);
            }
        });
    });
}).observe(document.body, { childList: true, subtree: true });

// Confirmation dialog: a button with data-confirm asks first, then replays its click.
const confirmDialog = document.getElementById('confirm-dialog');
let confirmed = null;

document.addEventListener(
    'click',
    (event) => {
        const trigger = event.target instanceof Element ? event.target.closest('[data-confirm]') : null;

        if (!trigger || !confirmDialog) {
            return;
        }

        if (confirmed === trigger) {
            confirmed = null;
            return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();

        confirmDialog.querySelector('[data-confirm-message]').textContent = trigger.dataset.confirm;
        confirmDialog.querySelector('[data-confirm-ok]').textContent = trigger.dataset.confirmLabel ?? 'OK';
        confirmDialog.returnValue = '';
        confirmDialog.addEventListener(
            'close',
            () => {
                if (confirmDialog.returnValue === 'ok' && trigger.isConnected) {
                    confirmed = trigger;
                    trigger.click();
                }
            },
            { once: true },
        );
        confirmDialog.showModal();
    },
    true,
);

// A button with data-dialog-open="id" opens that dialog, and a click on the dimmed backdrop of a dialog marked
// data-dialog closes it. Closing from inside is a form with method="dialog".
document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const trigger = event.target.closest('[data-dialog-open]');

    if (trigger) {
        const dialog = document.getElementById(trigger.dataset.dialogOpen ?? '');

        if (dialog instanceof HTMLDialogElement && !dialog.open) {
            dialog.showModal();
        }

        return;
    }

    if (event.target instanceof HTMLDialogElement && event.target.hasAttribute('data-dialog')) {
        event.target.close();
    }
});

// Sidebar dropdowns slide open and closed. A plain <details> jumps, so the click is taken over here.
document.querySelectorAll('.nav-dropdown').forEach((details) => {
    const summary = details.querySelector('summary');
    const panel = details.querySelector('ul');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    let animation = null;

    summary.addEventListener('click', (event) => {
        event.preventDefault();
        animation?.cancel();
        details.removeAttribute('data-closing');

        if (reduced.matches) {
            details.open = !details.open;
            return;
        }

        const options = { duration: 300, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'forwards' };
        panel.style.overflow = 'hidden';

        if (!details.open) {
            details.open = true;
            const height = panel.offsetHeight;
            animation = panel.animate({ height: ['0px', `${height}px`], opacity: [0, 1] }, options);
        } else {
            const height = panel.offsetHeight;
            animation = panel.animate({ height: [`${height}px`, '0px'], opacity: [1, 0] }, options);
            details.dataset.closing = '';
        }

        const current = animation;
        current.onfinish = () => {
            if (details.hasAttribute('data-closing')) {
                details.open = false;
                details.removeAttribute('data-closing');
            }
            current.cancel();
            panel.style.overflow = '';
        };
    });
});

/*
 * Long forms marked data-guard. Leaving with unsaved changes asks first, and moving between the sections of a
 * form brings its top into view.
 */
const guarded = () => document.querySelector('form[data-guard]');
let unsaved = false;

['input', 'change'].forEach((type) => {
    document.addEventListener(type, (event) => {
        if (event.target instanceof Element && event.target.closest('form[data-guard]')) {
            unsaved = true;
        }
    });
});

window.addEventListener('beforeunload', (event) => {
    if (unsaved && guarded()) {
        event.preventDefault();
        event.returnValue = '';
    }
});

// Adding, removing or picking from a dropdown changes a form without any input event.
document.addEventListener('click', (event) => {
    const button = event.target instanceof Element ? event.target.closest('form[data-guard] button[wire\\:click]') : null;

    if (button && /^(add|remove|move|toggleRemove|select\(|clear)/.test(button.getAttribute('wire:click') ?? '')) {
        unsaved = true;
    }
});

document.addEventListener('livewire:init', () => {
    // Nothing is left to lose after a save, unless it was refused and the form now shows why.
    window.Livewire.hook('commit', ({ commit, succeed }) => {
        if (!commit.calls.some(({ method }) => method === 'save' || method === 'resetPassword')) {
            return;
        }

        const wasUnsaved = unsaved;
        unsaved = false;

        succeed(({ effects }) => {
            if (effects.redirect) {
                return;
            }

            window.setTimeout(() => {
                if (document.querySelector('[data-form-errors]')) {
                    unsaved = wasUnsaved;
                }
            }, 100);
        });
    });
});

window.addEventListener('form-section-changed', () => {
    requestAnimationFrame(() => {
        document.querySelector('[data-form-stepper]')?.scrollIntoView({ block: 'nearest' });
        window.scrollTo({ top: 0 });
        document.querySelector('[data-section-heading]:not([hidden] *)')?.focus({ preventScroll: true });
    });
});
