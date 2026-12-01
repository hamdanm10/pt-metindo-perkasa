/**
 * The hero "E-commerce" button opens the dialog of online stores. The close button, a click on the dimmed area and
 * Escape (native) close it, and so does opening a store (it opens in a new tab).
 */
document.querySelectorAll('[data-ecommerce-open]').forEach((button) => {
    const dialog = document.getElementById(button.dataset.ecommerceOpen);

    if (!dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    button.addEventListener('click', () => dialog.showModal());

    dialog.querySelector('[data-ecommerce-close]')?.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
    dialog.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => dialog.close()));
});
