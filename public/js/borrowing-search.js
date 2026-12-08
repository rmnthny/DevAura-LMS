(() => {
    const page = document.querySelector('.borrowing-page');
    const fallback = page?.querySelector('.borrowing-search');
    const form = fallback?.querySelector('form');
    if (!form) return;

    const fields = [
        {
            inputId: 'borrower-identifier', query: 'member_query', key: 'members',
            button: 'Search members', hint: 'Enter a name, reference number, or QR',
            prefix: 'borrower-summary', nameId: 'name', codeId: 'reference',
            nameKey: 'name', codeKey: 'reference_number'
        },
        {
            inputId: 'borrow-qr', query: 'book_query', key: 'books',
            button: 'Search copies', hint: 'Enter a title, ISBN, or copy QR',
            prefix: 'copy-summary', nameId: 'title', codeId: 'code',
            nameKey: 'book_title', codeKey: 'book_qr_value'
        }
    ];

    for (const field of fields) {
        const input = document.getElementById(field.inputId);
        if (!input) continue;

        const summary = id => document.getElementById(field.prefix + '-' + id);
        const guide = summary('guide');
        const details = summary('fields');
        const name = summary(field.nameId);
        const code = summary(field.codeId);

        function showSelection(row) {
            if (!guide || !details || !name || !code) return;
            name.textContent = row?.[field.nameKey] ?? '';
            code.textContent = row?.[field.codeKey] ?? '';
            guide.hidden = Boolean(row);
            details.hidden = !row;
        }

        input.placeholder = field.hint;

        const search = document.createElement('button');
        search.type = 'button';
        search.className = 'btn btn-sm btn-outline-primary mt-2';
        search.textContent = field.button;

        const status = document.createElement('p');
        status.className = 'small mb-0';
        status.setAttribute('role', 'status');

        const results = document.createElement('div');
        results.className = 'd-grid gap-1';
        input.after(search, status, results);

        let revision = 0;

        input.addEventListener('input', () => {
            revision++;
            results.replaceChildren();
            status.textContent = '';
            showSelection(null);
        });

        search.addEventListener('click', async () => {
            const current = ++revision;
            const term = input.value.trim();
            results.replaceChildren();

            if (term.length < 2) {
                status.textContent = 'Enter at least two characters to search.';
                input.focus();
                return;
            }

            status.textContent = 'Searching…';
            const url = new URL(form.action);
            url.searchParams.set(field.query, term);

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' }
                });

                if (!response.ok) throw new Error('Lookup failed');

                const rows = (await response.json())[field.key];
                if (current !== revision) return;
                if (!Array.isArray(rows)) throw new Error('Invalid lookup response');

                status.textContent = rows.length
                    ? 'Choose a matching record below.'
                    : 'No matches found.';

                for (const row of rows) {
                    const label = row[field.nameKey] + ' · ' + row[field.codeKey];
                    const choice = document.createElement('button');

                    choice.type = 'button';
                    choice.className = 'btn btn-outline-secondary text-start';
                    choice.textContent = label;

                    choice.addEventListener('click', () => {
                        input.value = row[field.codeKey];
                        showSelection(row);
                        status.textContent = 'Selected ' + label;
                        results.replaceChildren();
                        input.focus();
                    });

                    results.append(choice);
                }
            } catch {
                if (current !== revision) return;

                status.textContent =
                    'Search could not finish. Retry or use Search & Select.';
                fallback.hidden = false;
            }
        });
    }

    fallback.hidden = !fallback.querySelector('.borrowing-results');
})();