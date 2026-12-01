'use strict';

const main = document.getElementById('page-content');
const themeButton = document.getElementById('theme-button');
const studyTitle = 'Design, Development, and Evaluation of a QR Code-Integrated Library Management System for Upper Bicutan National High School';

const chapters = [
    {
        title: 'The Problem and Its Setting',
        intro: 'How the school records library activity and why the team proposed a QR code-integrated system.',
        sections: [
            ['1.1 Introduction', '<p>Attendance, borrowing, returns, and inventory each produce records that library personnel need to retrieve and verify. Keeping those records together can make the history of a visit or a book easier to follow.</p>'],
            ['1.2 Background of the study', `<div class="pair">
                <div><strong>March 26, 2026</strong><p>The initial interview with the Head Librarian documented the library’s daily recordkeeping practices.</p></div>
                <div><strong>November 4, 2026</strong><p>A follow-up consultation gave the team feedback on the prototype and the requirements it needed to address.</p></div>
            </div>`],
            ['1.3 Theoretical framework', '<p>The study uses the DeLone and McLean Information Systems Success Model to guide evaluation. Its dimensions cover system quality, information quality, service quality, use and intention to use, user satisfaction, and net benefits.</p>'],
            ['1.4 Conceptual framework', `<p>The study follows an Input–Process–Output model.</p>
                <figure><div class="flow">
                    <div><strong>1. Input</strong><p>Knowledge, system, software, and hardware requirements.</p></div>
                    <div><strong>2. Process</strong><p>Requirements analysis, system design, development and QR integration, testing, then evaluation.</p></div>
                    <div><strong>3. Output</strong><p>The QR code-integrated library management system developed for UBNHS.</p></div>
                </div><figcaption>Reading order follows the study’s conceptual model in Chapter 1, Figure 2.</figcaption></figure>`],
            ['1.5 Statement of the problem', '<p>The study examines the difficulties of recording, locating, and checking library information across separate manual processes.</p>'],
            ['1.6 Objectives', '<p>The researchers aim to identify library requirements, develop a system for the selected operations, test its functions, and evaluate it with intended users.</p>'],
            ['1.7 Hypothesis', '<p>The manuscript sets out null and alternative hypotheses about improvement in library operations. These cover efficiency, record accuracy, information accessibility, book and inventory monitoring, and overall management.</p>'],
            ['1.8 Scope and limitations', '<p>The project covers selected UBNHS library activities, including attendance, physical book transactions, inventory, audits, member records, and reports. The study is specific to this school and its available resources.</p>'],
            ['1.9 Significance of the study', '<p>The intended beneficiaries include the school, library personnel, students, faculty, and future researchers working on school library systems.</p>'],
            ['1.10 Definition of terms', '<p><strong>Book circulation</strong> covers borrowing and returns. <strong>Book auditing</strong> compares physical materials with recorded inventory. A <strong>QR code</strong> provides a machine-readable identifier.</p>']
        ]
    },
    {
        title: 'Review of Related Literature',
        intro: 'How previous studies connect QR identification, circulation, and inventory with the needs of a school library.',
        sections: [
            ['2.1 Related literature', `<p>The manuscript reviews local and international work on QR technology and library recordkeeping. Three examples show how the same identification method supports different tasks.</p>
                <div class="table-wrap"><table>
                    <thead><tr><th scope="col">Study</th><th scope="col">Library task</th><th scope="col">Relevance to UBNHS</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Singh (2019)</th><td>Book lookup, issuing, returns, and stock monitoring.</td><td>Connects book identification to circulation records.</td></tr>
                        <tr><th scope="row">Md Din &amp; Fazla (2021)</th><td>Retrieving book information, checking availability, and borrowing through web and mobile applications.</td><td>Shows how physical materials can be linked to a digital record.</td></tr>
                        <tr><th scope="row">Aprinaldo (2025)</th><td>Inventory, borrowing, returns, and reporting in a junior high school.</td><td>Provides a school-library setting for comparison.</td></tr>
                    </tbody>
                </table></div>`],
            ['2.2 Synthesis of related literature', '<p>The reviewed work illustrates how identification, circulation, and stock monitoring can share records. The UBNHS study considers how these functions fit the school’s attendance, inventory, and reporting practices. The full chapter contains the wider literature review and its citations.</p>']
        ]
    },
    {
        title: 'Methodology',
        intro: 'How the team plans to develop the prototype, select participants, and evaluate the system.',
        sections: [
            ['3.1 Research design', '<p>The study adopts a developmental research design with a quantitative descriptive-evaluative approach. Development and functional testing address system requirements. Ratings from intended users will support the evaluation.</p>'],
            ['3.2 Population', '<p>The identified population includes 5,275 students and 200 faculty members, for a total of 5,475. The 18 key library stakeholders are already included in this population.</p>'],
            ['3.3 Sampling frame', '<p>The team plans to use official enrollment records, faculty rosters, and library personnel records to identify eligible participants and avoid double counting.</p>'],
            ['3.4 Sample size', `<p>The manuscript uses a 5% margin of error to obtain a planned sample of 373 unique participants.</p>
                <div class="table-wrap"><table>
                    <thead><tr><th scope="col">Participant group</th><th scope="col">Planned sample</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">General library users</th><td>355</td></tr>
                        <tr><th scope="row">Key library stakeholders</th><td>18</td></tr>
                    </tbody>
                    <tfoot><tr><th scope="row">Total</th><td><strong>373</strong></td></tr></tfoot>
                </table></div>
                <p>The stakeholder group includes one Head Librarian, five teachers assigned to the library, and twelve student staff members.</p>`],
            ['3.5 Sampling technique', '<p>The team plans to select key stakeholders purposively for their knowledge of library operations. The remaining participants will be selected through stratified random sampling from eligible students and faculty.</p>']
        ]
    }
];

const people = [
    ['Shaina Cuevas', 'Frontend Developer', 'CUEVAS.jpg'],
    ['Ramon Anthony V. Dela Fuente', 'Backend Developer', 'DELAFUENTE.png'],
    ['Kyle E. Mata', 'Documentation Analyst', 'MATA.png'],
    ['Kristine P. Salazar', 'Project Manager', 'SALAZAR.png']
];

const milestones = [
    ['School year 2005–2006', 'Eleven teachers welcomed the first students under Nelson S. Quintong.'],
    ['January 2006', 'Nestor R. Ramos assumed leadership. Parents and community partners helped the school acquire equipment and materials.'],
    ['March 2006', 'The first graduating class held its ceremony on the school grounds.'],
    ['July 2008', 'Under Santiago T. Alvis, the school expanded its building to accommodate its growing population.'],
    ['July 2010', 'Guia R. Dela Cruz led improvements to school offices and the construction of two computer rooms.'],
    ['May 2014', 'Gina R. Poblete strengthened facilities and partnerships supporting school programs.'],
    ['December 2020', 'Delfin R. Hernandez Jr. assumed office as school principal.'],
    ['May 2022', 'Gil M. Teodoro began serving as principal.']
];

function pdfButton(file, label) {
    return `<a class="btn" href="documents/${file}" target="_blank"
        rel="noopener noreferrer" aria-label="${label} (opens in a new tab)">${label} ↗</a>`;
}

function researchPage() {
    const cards = chapters.map((chapter, index) => {
        const number = index + 1;
        const displayNumber = String(number).padStart(2, '0');

        return `
            <a class="overview-chapter" href="#chapter-${number}">
                <div class="overview-chapter-art" aria-hidden="true">
                    <span class="overview-number">${displayNumber}</span>
                    <img src="images/chapter-${number}.jpg" alt="">
                </div>

                <div class="overview-chapter-copy">
                    <h3>
                        <span class="overview-chapter-label">Chapter ${displayNumber}</span>
                        ${chapter.title}
                    </h3>
                    <p>${chapter.intro}</p>
                    <span class="overview-read">
                        Read chapter <span aria-hidden="true">→</span>
                    </span>
                </div>
            </a>`;
    }).join('');

    const portraits = people.map(([name, role, image]) => `
        <figure class="overview-person">
            <img src="images/${image}" alt="" loading="lazy">
            <figcaption>
                <strong>${name}</strong>
                <span>${role}</span>
            </figcaption>
        </figure>
    `).join('');

    return `
        <div class="research-overview">
            <header class="overview-hero">
                <div class="overview-hero-copy">
                    <p class="overview-meta">PUP Taguig Campus · October 2026</p>
                    <h1>${studyTitle}</h1>
                    <p class="overview-intro">
                        The DEVAURA team studied how the UBNHS library records visits,
                        loans, returns, and inventory. Explore the problem, the related
                        studies, and the proposed evaluation.
                    </p>
                    ${pdfButton('DEVAURA-RESEARCH-SUMMARY.pdf', 'Research summary PDF')}
                </div>

                <div class="overview-hero-photo" aria-hidden="true">
                    <img src="../images/imgcrsl-2.jpg" alt="" fetchpriority="high">
                </div>
            </header>

            <section aria-labelledby="overview-chapters-title">
                <h2 id="overview-chapters-title">Research chapters</h2>
                <div class="overview-chapters">${cards}</div>
            </section>

            <section class="overview-team" aria-labelledby="overview-team-title">
                <h2 id="overview-team-title">Meet the researchers</h2>
                <div class="overview-people">${portraits}</div>
            </section>
        </div>`;
}

function institutionPage() {
    const timeline = milestones.map(([date, detail]) => `
        <li>
            <strong>${date}</strong>
            <p>${detail}</p>
        </li>
    `).join('');

    return `
        <div class="institution-page">
            <header class="institution-banner">
                <img
                    src="../images/imgcrsl-2.jpg"
                    alt="Upper Bicutan National High School campus"
                    fetchpriority="high"
                >
                <div class="institution-banner-copy">
                    <p class="institution-location">Taguig City</p>
                    <h1>Client Institution</h1>
                    <p class="institution-school-name">
                        Upper Bicutan National High School
                    </p>
                </div>
            </header>

            <section class="institution-profile" aria-labelledby="institution-profile-title">
                <img
                    class="institution-seal"
                    src="../images/school-logo.png"
                    alt="Upper Bicutan National High School seal"
                    width="116"
                    height="116"
                >

                <div>
                    <h2 id="institution-profile-title">School profile</h2>
                    <p>
                        UBNHS serves secondary school learners in Barangay Upper Bicutan,
                        Taguig City. Its 2,500-square-meter campus is near Upper Bicutan
                        Elementary School and the Department of Science and Technology complex.
                    </p>
                    <p>
                        The school library is the setting for DEVAURA’s study of
                        attendance, circulation, inventory, and reporting.
                    </p>

                    <div class="actions institution-links">
                        <a class="btn"
                           href="https://sites.google.com/deped.gov.ph/ubnhs-official/home"
                           target="_blank"
                           rel="noopener noreferrer">
                            Official website ↗
                        </a>
                        <a class="btn"
                           href="https://www.bing.com/maps?q=Upper%20Bicutan%20National%20High%20School&amp;cp=14.490496~121.054062"
                           target="_blank"
                           rel="noopener noreferrer">
                            School location ↗
                        </a>
                    </div>
                </div>
            </section>

            <section aria-labelledby="institution-history-title">
                <h2 id="institution-history-title">School history</h2>
                <details class="institution-history">
                    <summary>Timeline · 2005–2022</summary>
                    <ol class="institution-timeline">${timeline}</ol>
                </details>
            </section>

            <section aria-labelledby="institution-library-title">
                <h2 id="institution-library-title">Inside the library</h2>
                <p class="institution-section-intro">
                    Students use the space for reading and learning sessions.
                    Library personnel manage the visits, book loans, and inventory
                    records that informed the study.
                </p>

                <div class="institution-gallery">
                    <div class="institution-gallery-photo">
                        <img src="images/library-use-1.png"
                             alt="Students seated around a table in the school library"
                             loading="lazy">
                    </div>
                    <div class="institution-gallery-photo">
                        <img src="images/library-use-2.png"
                             alt="A learning session inside the UBNHS library"
                             loading="lazy">
                    </div>
                </div>
            </section>

            <section class="institution-fieldwork" aria-labelledby="institution-fieldwork-title">
                <h2 id="institution-fieldwork-title">Client consultation and fieldwork</h2>
                <p class="institution-section-intro">
                    An initial interview on March 26, 2026 and a follow-up consultation
                    on November 4, 2026 helped the team document library practices
                    and gather prototype feedback.
                </p>

                <div class="institution-fieldwork-grid">
                    <figure class="institution-fieldwork-card">
                        <img src="images/client-interview-1.jpg"
                             alt="Team members gathered beside the library shelves"
                             loading="lazy">
                        <figcaption>Consultation with school library personnel.</figcaption>
                    </figure>

                    <figure class="institution-fieldwork-card">
                        <img src="images/client-interview-2.jpg"
                             alt="The team documenting a conversation in the library"
                             loading="lazy">
                        <figcaption>Documenting the client discussion.</figcaption>
                    </figure>
                </div>
            </section>
        </div>`;
}

function chapterPage(number) {
    const chapter = chapters[number - 1];

    const heroImages = [
        '../images/imgcrsl-2.jpg',
        'images/library-use-1.png',
        'images/client-interview-1.jpg'
    ];

    const contents = chapter.sections.map(([title], index) => `
        <a href="#chapter-${number}/section-${index + 1}">
            ${title}
        </a>
    `).join('');

    const sections = chapter.sections.map(([title, body], index) => `
        <section class="panel" id="section-${index + 1}" tabindex="-1">
            <h2>${title}</h2>
            ${body}
        </section>
    `).join('');

    const previous = number > 1
        ? `<a class="btn" href="#chapter-${number - 1}">← Previous chapter</a>`
        : '';

    const next = number < chapters.length
        ? `<a class="btn primary" href="#chapter-${number + 1}">Next chapter →</a>`
        : '';

    const openOverview = window.matchMedia('(min-width: 721px)').matches;

    return `
        <a class="btn" href="#research">← Research overview</a>

        <header class="chapter-banner">
            <div class="chapter-heading">
                <span class="eyebrow">Chapter ${number}</span>
                <h1>${chapter.title}</h1>
                <p>${chapter.intro}</p>
            </div>

            <div class="chapter-image">
                <img src="${heroImages[number - 1]}" alt="">
            </div>
        </header>

        <div class="reader">
            <details class="panel toc chapter-index" ${openOverview ? 'open' : ''}>
                <summary>Chapter overview</summary>
                ${contents}
                <img class="chapter-cover"
                     src="images/chapter-${number}.jpg"
                     alt=""
                     loading="lazy">
            </details>

            <article class="reading chapter-text">
                ${sections}
            </article>
        </div>

        <div class="actions chapter-actions">
            ${pdfButton('DEVAURA-CHAPTER-' + number + '.pdf', 'View original chapter PDF')}
            ${previous}
            ${next}
        </div>`;
}

let activePage = '';
let sectionObserver;

function markSection(id) {
    for (const link of main.querySelectorAll('.toc a')) {
        if (link.hash.endsWith('/' + id)) link.setAttribute('aria-current', 'location');
        else link.removeAttribute('aria-current');
    }
}

function render() {
    const [requested, section] = location.hash.slice(1).split('/');
    const chapterMatch = /^chapter-([1-3])$/.exec(requested);
    const page = chapterMatch || requested === 'institution' ? requested : 'research';
    const number = chapterMatch ? Number(chapterMatch[1]) : 0;

    if (activePage !== page) {
        sectionObserver?.disconnect();
        const navigating = Boolean(activePage);
        activePage = page;

        if (number) main.innerHTML = chapterPage(number);
        else if (page === 'institution') main.innerHTML = institutionPage();
        else main.innerHTML = researchPage();

        const title = number ? chapters[number - 1].title
            : page === 'institution' ? 'Client Institution' : 'Research Paper';
        document.title = title + ' | UBNHS Library';

        for (const link of document.querySelectorAll('[data-nav]')) {
            if (link.dataset.nav === (page === 'institution' ? page : 'research')) {
                link.setAttribute('aria-current', 'page');
            } else link.removeAttribute('aria-current');
        }

        if (navigating) main.focus({preventScroll: true});
        window.scrollTo(0, 0);

        if (number) {
            const sections = [...main.querySelectorAll('.reading section')];
            markSection(sections[0].id);
            sectionObserver = new IntersectionObserver(() => {
                const current = sections.filter(item =>
                    item.getBoundingClientRect().top <= window.innerHeight * 0.33
                ).pop() || sections[0];
                markSection(current.id);
            }, {rootMargin: '0px 0px -65% 0px'});
            sections.forEach(item => sectionObserver.observe(item));
        }
    }

    if (number && /^section-\d+$/.test(section || '')) {
        const target = document.getElementById(section);
        if (target) {
            if (window.matchMedia('(max-width: 720px)').matches) {
                main.querySelector('.toc').open = false;
            }
            target.focus({preventScroll: true});
            target.scrollIntoView({block: 'start'});
            markSection(target.id);
        }
    }
}

function syncThemeButton() {
    const dark = document.documentElement.dataset.theme === 'dark';
    themeButton.setAttribute('aria-pressed', String(dark));
    themeButton.textContent = dark ? '☀' : '☾';
}

themeButton.addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = next;
    try { localStorage.setItem('theme', next); } catch {}
    syncThemeButton();
});

document.querySelector('.skip-link').addEventListener('click', event => {
    event.preventDefault();
    main.focus();
});

window.addEventListener('hashchange', render);
syncThemeButton();
render();