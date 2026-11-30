(() => {
    const carousel = document.querySelector('[data-carousel]');

    if (carousel) {
        const slides = [...carousel.querySelectorAll('[data-slide]')];
        const controls = carousel.querySelector('[data-controls]');
        const previous = controls?.querySelector('[data-prev]');
        const next = controls?.querySelector('[data-next]');

        if (slides.length > 1 && previous && next) {
            let current = 0;

            function move(step) {
                slides[current].classList.remove('is-active');
                current = (current + step + slides.length) % slides.length;
                slides[current].classList.add('is-active');
            }

            previous.addEventListener('click', () => move(-1));
            next.addEventListener('click', () => move(1));
            controls.hidden = false;
        }
    }

    const grid = document.querySelector('[data-book-grid]');

    if (grid) {
        const books = [...grid.children];
        const button = document.querySelector('[data-book-shuffle]');
        const status = document.querySelector('[data-book-status]');
        let featured = books.filter(book => !book.hidden);

        function shuffleBooks(announce) {
            const random = [...books];
            for (let i = random.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [random[i], random[j]] = [random[j], random[i]];
            }

            const next = random.slice(0, 5);

            if (announce && next.every(book => featured.includes(book))) {
                next[4] = random.find(book => !featured.includes(book));
            }

            featured = next;
            for (const book of books) book.hidden = !featured.includes(book);
            for (const book of featured) grid.append(book);

            if (announce) status.textContent = 'Featured books updated.';
        }

        shuffleBooks(false);
        button.hidden = false;
        button.addEventListener('click', () => shuffleBooks(true));
    }

    const calendar = document.querySelector('[data-calendar]');

    if (calendar) {
        const parts = new Intl.DateTimeFormat('en', {
            timeZone: 'Asia/Manila', year: 'numeric', month: 'numeric', day: 'numeric',
        }).formatToParts(new Date());
        const values = Object.fromEntries(parts.map(({ type, value }) => [type, Number(value)]));
        const today = new Date(Date.UTC(values.year, values.month - 1, values.day));
        const title = calendar.querySelector('[data-month]');
        const body = calendar.querySelector('tbody');
        const label = new Intl.DateTimeFormat('en-PH', {
            month: 'long', year: 'numeric', timeZone: 'UTC',
        });
        let month = new Date(Date.UTC(values.year, values.month - 1, 1));

        function render() {
            const year = month.getUTCFullYear();
            const number = month.getUTCMonth();
            const firstDay = month.getUTCDay();
            const lastDay = new Date(Date.UTC(year, number + 1, 0)).getUTCDate();
            const rows = document.createDocumentFragment();
            title.textContent = label.format(month);

            for (let offset = 0; offset < firstDay + lastDay; offset += 7) {
                const row = document.createElement('tr');

                for (let column = 0; column < 7; column++) {
                    const cell = document.createElement('td');
                    const day = offset + column - firstDay + 1;
                    if (day >= 1 && day <= lastDay) {
                        cell.textContent = day;

                        if (Date.UTC(year, number, day) === today.getTime()) {
                            cell.setAttribute('aria-current', 'date');
                        }
                    }

                    row.append(cell);
                }

                rows.append(row);
            }

            body.replaceChildren(rows);
        }

        calendar.querySelectorAll('[data-month-step]').forEach(button => {
            button.addEventListener('click', () => {
                month = new Date(Date.UTC(
                    month.getUTCFullYear(),
                    month.getUTCMonth() + Number(button.dataset.monthStep),
                    1,
                ));
                render();
            });
        });

        calendar.hidden = false;
        render();
    }

    const loader = document.querySelector('[data-page-loader]');

    if (loader && typeof loader.showModal === 'function') {
        let navigating = false;

        window.addEventListener('pageshow', () => {
            navigating = false;
            if (loader.open) loader.close();
        });

        document.addEventListener('click', (event) => {
            if (event.defaultPrevented || event.button !== 0 ||
                event.metaKey || event.ctrlKey || event.altKey || event.shiftKey) return;

            const link = event.target.closest('a[href]');
            if (!link || link.hasAttribute('download') || (link.target && link.target !== '_self')) return;

            const url = new URL(link.href);
            if (url.origin !== location.origin || url.pathname === location.pathname) return;

            event.preventDefault();
            if (navigating) return;

            loader.showModal();
            navigating = true;

            const navigate = () => {
                if (navigating && loader.open) {
                    navigating = false;
                    location.assign(url.href);
                }
            };

            requestAnimationFrame(() => requestAnimationFrame(navigate));
            setTimeout(navigate, 150);
        });
    }
})();