(() => {
    const feedback = document.getElementById('login-feedback');
    try {
        if (sessionStorage.getItem('library-sign-in') === 'pending') {
            sessionStorage.removeItem('library-sign-in');
            feedback.hidden = false;
            feedback.textContent = 'Signed in successfully.';
        }
    } catch { /* Browser storage may be disabled. */ }

    window.addEventListener('pageshow', event => {
        if (event.persisted) location.reload();
    });

    const dialog = document.getElementById('action-confirmation');
    const question = document.getElementById('confirmation-question');
    let approved = null;

    document.addEventListener('submit', event => {
        const form = event.target;
        if (!form.dataset.confirm || approved === form) return;
        if (!dialog.showModal) {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
            return;
        }
        event.preventDefault();
        if (dialog.open) return;
        const submitter = event.submitter;
        const details = document.getElementById('confirmation-details');
        const record = document.getElementById('confirmation-record');
        const description = document.getElementById('confirmation-description');
        const confirmButton = document.getElementById('confirmation-submit');

        question.textContent = form.dataset.confirmTitle || form.dataset.confirm;
        record.textContent = form.dataset.confirmRecord || '';
        description.textContent = form.dataset.confirmDescription || '';
        confirmButton.textContent = form.dataset.confirmButton || 'Confirm';

        record.hidden = !record.textContent;
        description.hidden = !description.textContent;
        details.hidden = record.hidden && description.hidden;

        if (details.hidden) {
            dialog.removeAttribute('aria-describedby');
        } else {
            dialog.setAttribute('aria-describedby', 'confirmation-details');
        }        dialog.returnValue = '';
        dialog.addEventListener('close', () => {
            if (dialog.returnValue !== 'confirm') return;
            approved = form;
            try {
                form.requestSubmit(submitter || undefined);
            } finally {
                approved = null;
            }
        }, { once: true });
        dialog.showModal();
    });
})();
