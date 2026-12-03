document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-whitelist-target]');

    if (!button) {
        return;
    }

    const field = document.getElementById(button.dataset.whitelistTarget);

    if (!field) {
        return;
    }

    const address = button.dataset.whitelistAddress;

    field.value = field.value.trim()
        ? field.value.trimEnd() + '\n' + address
        : address;

    field.dispatchEvent(new Event('input', { bubbles: true }));
    field.dispatchEvent(new Event('change', { bubbles: true }));
});
