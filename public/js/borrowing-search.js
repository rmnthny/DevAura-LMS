(() => {
    const fallback = document.querySelector('.borrowing-search');
    const endpoint = fallback.querySelector('form').action;
    const fields = [
        { id: 'borrower-identifier', query: 'member_query', key: 'members', label: 'Search members',
          hint: 'Enter a name, reference number, or QR', value: row => row.reference_number,
          describe: row => row.name + ' · ' + row.reference_number },
        { id: 'borrow-qr', query: 'book_query', key: 'books', label: 'Search copies',
          hint: 'Enter a title, ISBN, or copy QR', value: row => row.book_qr_value,
          describe: row => row.book_title + ' · ' + row.book_qr_value }
    ];

    for (const field of fields) {
        const input = document.getElementById(field.id);
        if (!input) continue;
        input.placeholder = field.hint;
        const search = document.createElement('button');
        search.type = 'button';
        search.className = 'btn btn-sm btn-outline-primary mt-2';
        search.textContent = field.label;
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
            const url = new URL(endpoint);
            url.searchParams.set(field.query, term);
            try {
                const response = await fetch(url, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error();
                const rows = (await response.json())[field.key];
                if (current !== revision) return;
                status.textContent = rows.length ? 'Choose a matching record below.' : 'No matches found.';
                for (const row of rows) {
                    const choice = document.createElement('button');
                    choice.type = 'button';
                    choice.className = 'btn btn-outline-secondary text-start';
                    choice.textContent = field.describe(row);
                    choice.addEventListener('click', () => {
                        input.value = field.value(row);
                        status.textContent = 'Selected ' + field.describe(row);
                        results.replaceChildren();
                        input.focus();
                    });
                    results.append(choice);
                }
            } catch {
                if (current !== revision) return;
                status.textContent = 'Search could not finish. Retry or use the search form.';
                fallback.hidden = false;
            }
        });
    }
    // Retain server-rendered matches after a non-JavaScript search.
    fallback.hidden = !fallback.querySelector('.borrowing-results');
})();
