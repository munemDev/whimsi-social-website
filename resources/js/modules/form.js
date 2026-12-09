/**
 * Progressive enhancement for the inquiry form: submits via fetch, renders
 * server validation errors inline, and only shows success on a 2xx response.
 * Without JS the form posts normally and the server redirects back.
 */
export function initForms() {
    document.querySelectorAll('[data-inquiry-form]').forEach((form) => {
        const status = form.querySelector('[data-form-status]');
        const submit = form.querySelector('[data-submit]');
        const success = form.parentElement.querySelector('[data-form-success]');

        const clearErrors = () => {
            form.querySelectorAll('[data-error-for]').forEach((el) => (el.textContent = ''));
            form.querySelectorAll('[aria-invalid]').forEach((el) => el.removeAttribute('aria-invalid'));
            status.hidden = true; status.textContent = '';
        };

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearErrors();
            submit.classList.add('is-loading'); submit.disabled = true;

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(form),
                    credentials: 'same-origin',
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok) {
                    form.hidden = true;
                    success.hidden = false;
                    success.focus();
                    return;
                }
                if (res.status === 422 && data.errors) {
                    let first = null;
                    Object.entries(data.errors).forEach(([field, msgs]) => {
                        const slot = form.querySelector(`[data-error-for="${field}"]`);
                        if (slot) slot.textContent = msgs[0];
                        const input = form.querySelector(`[name="${field}"]`);
                        if (input) { input.setAttribute('aria-invalid', 'true'); first ??= input; }
                    });
                    status.textContent = 'Please check the highlighted fields.';
                    status.hidden = false;
                    first?.focus();
                    return;
                }
                status.textContent = res.status === 429
                    ? 'Too many attempts. Please wait a few minutes and try again.'
                    : res.status === 419
                        ? 'Your session expired. Please refresh the page and try again.'
                        : (data.message || 'Something went wrong and your message was not sent. Please try again.');
                status.hidden = false;
            } catch {
                status.textContent = 'We could not reach the server. Check your connection and try again.';
                status.hidden = false;
            } finally {
                submit.classList.remove('is-loading'); submit.disabled = false;
            }
        });
    });

    document.querySelector('[data-autofocus]')?.focus();
}
