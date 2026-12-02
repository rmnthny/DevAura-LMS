'use strict';

const main = document.getElementById('page-content');
const themeButton = document.getElementById('theme-button');

const studyTitle =
    'Design, Development, and Evaluation of a QR Code-Integrated Library Management System for Upper Bicutan National High School';

function researchFigure(filename, caption, description) {
    const src = `images/${filename}`;

    return `
        <figure>
            <a href="${src}"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Open full-size diagram: ${caption} (opens in a new tab)">
                <img src="${src}"
                     alt="${description}"
                     loading="lazy"
                     decoding="async"
                     style="display:block; width:100%; max-width:100%; height:auto; object-fit:contain;">
            </a>
            <figcaption>${caption} · Click the diagram to view it at full size.</figcaption>
        </figure>`;
}

function researchTable(caption, headings, rows) {
    const header = headings.map(heading =>
        `<th scope="col">${heading}</th>`
    ).join('');

    const body = rows.map(([label, ...values]) => `
        <tr>
            <th scope="row">${label}</th>
            ${values.map(value => `<td>${value}</td>`).join('')}
        </tr>
    `).join('');

    return `
        <div class="table-wrap">
            <table>
                <caption>${caption}</caption>
                <thead><tr>${header}</tr></thead>
                <tbody>${body}</tbody>
            </table>
        </div>`;
}

const chapters = [
    {
        title: 'The Problem and Its Setting',
        intro: 'How handwritten records shape daily work at the UBNHS library, and how the proposed QR code-integrated system would support attendance, circulation, inventory, and reporting.',
        sections: [
            [
                '1.1 Introduction',
                `<p>A student’s visit, a borrowed book, and a returned copy each leave a record. Library personnel need to connect those records to answer everyday questions: Who borrowed this copy? Has it been returned? Does the inventory match what is on the shelf?</p>

                <p>School libraries support learning by giving students access to educational resources (IFLA &amp; UNESCO, 2025). The study draws on prior work on QR identification and information retrieval (Md Din &amp; Fazla, 2021; Kharat et al., 2025) to propose a system for Upper Bicutan National High School. A QR code identifies a user or a physical book, while a centralized database holds the attendance, transaction, and inventory records.</p>`
            ],
            [
                '1.2 Background of the Study',
                `<p>The researchers interviewed the Head Librarian on <strong>March 26, 2026</strong>. During a face-to-face consultation on <strong>November 4, 2026</strong>, the client reviewed the prototype and gave feedback on how it should support daily library work.</p>

                <div class="pair">
                    <div>
                        <h3>Current manual workflow</h3>
                        <ul>
                            <li>Visitors record attendance in physical logbooks.</li>
                            <li>Personnel document borrowing and returns manually.</li>
                            <li>Checking a transaction can require consulting separate records.</li>
                            <li>The library lacks dedicated, consistently updated inventory and book-auditing records.</li>
                            <li>Preparing reports requires time to gather and verify entries.</li>
                        </ul>
                    </div>
                    <div>
                        <h3>Proposed QR-integrated workflow</h3>
                        <ul>
                            <li>Identify registered users and physical books through QR codes.</li>
                            <li>Connect attendance, borrowing, and returns in a central database.</li>
                            <li>Maintain inventory records and verify physical copies through book audits.</li>
                            <li>Retrieve records and generate reports according to staff access privileges.</li>
                        </ul>
                    </div>
                </div>`
            ],
            [
                '1.3 Theoretical Framework',
                `<p>The study adopts the <strong>DeLone and McLean Information Systems Success Model (2003)</strong>. For example, a borrowing transaction can pass a functional test, while the librarian may still find its record difficult to retrieve. The model gives the researchers a way to examine both the system and the user’s experience.</p>

                ${researchFigure(
                    'research-delone-mclean.png',
                    'Figure 1.3.1. Adapted DeLone and McLean Information Systems Success Model',
                    'The study’s adapted model relates system, information, and service quality to use, intention to use, user satisfaction, and net benefits.'
                )}

                ${researchTable(
                    'Six dimensions used in the evaluation',
                    ['Dimension', 'What participants will assess'],
                    [
                        ['System quality', 'Functionality, usability, reliability, responsiveness, and security.'],
                        ['Information quality', 'Accuracy, completeness, consistency, accessibility, and timeliness of records.'],
                        ['Service quality', 'Technical assistance, guidance, and support available to users.'],
                        ['Use and intention to use', 'How participants interact with the system and whether they intend to continue using it.'],
                        ['User satisfaction', 'Satisfaction with the features, experience, and overall performance.'],
                        ['Net benefits', 'Perceived contributions to efficiency, record accuracy, access to information, and management of library resources.']
                    ]
                )}`
            ],
            [
                '1.4 Conceptual Framework',
                `<p>The <strong>Input–Process–Output model</strong> traces how the team turns knowledge of library operations into a working system and evidence for its evaluation.</p>

                ${researchFigure(
                    'research-ipo.png',
                    'Figure 1.4.1. Conceptual Model of the QR Code-Integrated Library Management System',
                    'Input–Process–Output diagram showing the requirements and technologies, development and evaluation stages, and expected system and evaluation outputs.'
                )}

                <div class="flow">
                    <div>
                        <strong>Input</strong>
                        <p>Knowledge of existing workflows, functional and non-functional requirements, hardware, software, database tools, and QR code technology.</p>
                    </div>
                    <div>
                        <strong>Process</strong>
                        <p>Analyze requirements, design the system, develop and integrate QR codes, test, review and refine, implement, and evaluate.</p>
                    </div>
                    <div>
                        <strong>Output</strong>
                        <p>The expected outputs are an implemented library system, documented functional test results, and quantitative user evaluation findings.</p>
                    </div>
                </div>`
            ],
            [
                '1.5 Statement of the Problem',
                `<p>The consultations identified fragmented records, manual transactions, and gaps in physical inventory verification. The fishbone diagram organizes possible contributing factors under <strong>Environment, People, Method, and Process</strong>.</p>

                ${researchFigure(
                    'research-fishbone.png',
                    'Figure 1.5.1. Fishbone Diagram',
                    'Fishbone diagram grouping potential contributors to library recordkeeping problems under Environment, People, Method, and Process.'
                )}

                <h3>Research questions</h3>
                <ol>
                    <li>How do intended users rate system quality, information quality, and service quality?</li>
                    <li>After hands-on evaluation, what levels of system use, intention to use, and perceived net benefits do participants report?</li>
                    <li>What level of user satisfaction, including overall satisfaction, do participants report?</li>
                </ol>
                <p>The researchers will analyze questionnaire responses descriptively. A separate functional testing checklist will document whether individual system requirements are met.</p>`
            ],
            [
                '1.6 Objectives of the Study',
                `<p><strong>General objective.</strong> Design, develop, implement, and evaluate a QR Code-Integrated Library Management System that supports centralized library operations at UBNHS.</p>
                <ol>
                    <li>Analyze current library processes and identify operational problems and system requirements.</li>
                    <li>Design and develop a centralized system with QR code identification.</li>
                    <li>Test whether the system satisfies its specified functional requirements.</li>
                    <li>Implement the system within the school’s authorized library operations.</li>
                    <li>Evaluate the implemented system using the six DeLone and McLean dimensions, including overall user satisfaction.</li>
                </ol>`
            ],
            [
                '1.7 Scope, Delimitations, and Limitations',
                `<p>The study covers selected UBNHS library activities involving registered students, faculty, authorized library personnel, and visitors. Access depends on each user’s assigned role.</p>

                <h3>Operations covered</h3>
                <p>Attendance, member and personnel management, book management, borrowing and returns, inventory, physical book auditing, and reporting and analytics. Supporting features include QR generation and scanning, role-based access, email OTP verification, notifications, validation, archiving, audit logs, and a public attendance kiosk.</p>

                <h3>Delimitations</h3>
                <p>The project excludes RFID and biometric identification, digital book repositories, fines and payment processing, advance book or seat reservations, and integration with external school information systems.</p>

                <h3>Limitations</h3>
                <p>Hardware availability, connectivity, the accuracy of existing records, participant availability, and differences in technology familiarity may affect implementation and evaluation. Findings will describe the UBNHS setting and participants’ perceptions. The research design does not establish a causal improvement in operations.</p>`
            ],
            [
                '1.8 Significance of the Study',
                `<ul>
                    <li><strong>UBNHS:</strong> Organized records can support oversight of library resources and services.</li>
                    <li><strong>Head Librarian:</strong> Centralized transactions and reports can support supervision of daily operations.</li>
                    <li><strong>Assigned teachers and student staff:</strong> Defined workflows can help personnel carry out and document their assigned tasks.</li>
                    <li><strong>Students and faculty:</strong> Attendance and circulation services can provide a clearer record of visits and book transactions.</li>
                    <li><strong>Future researchers:</strong> The study provides a reference for developing and evaluating QR-integrated school library systems.</li>
                </ul>`
            ],
            [
                '1.9 Definition of Terms',
                `<dl>
                    <dt><strong>QR code</strong></dt><dd>A machine-readable code used to identify library users or books.</dd>
                    <dt><strong>Library management system</strong></dt><dd>A centralized digital platform for selected library operations.</dd>
                    <dt><strong>Book circulation</strong></dt><dd>The recording and monitoring of borrowing and return transactions.</dd>
                    <dt><strong>Book auditing</strong></dt><dd>Verification of physical books against recorded inventory.</dd>
                    <dt><strong>Role-based access control</strong></dt><dd>Access to features according to an authorized user’s role.</dd>
                    <dt><strong>Audit trail</strong></dt><dd>A chronological record of relevant activities and changes within the system.</dd>
                </dl>`
            ]
        ]
    },
    {
        title: 'Review of Related Literature',
        intro: 'Five local and foreign studies show how schools and libraries use identification technology for attendance, circulation, and resource tracking. Their differences help define the scope of the UBNHS project.',
        sections: [
            [
                '2.1 Related Literature and Studies',
                `<p>The studies below address different parts of library work. Their evaluation methods also differ: a software-quality rating, an acceptability score, and a set of acceptance tests answer different questions.</p>

                <h3>Bechayda et al. (2026) · Local study</h3>
                <p>At Bicutan Parochial School in Taguig City, a web-based library system combined RFID and barcodes for attendance, circulation, inventory, and reporting. Its ISO/IEC 25010 evaluation yielded an overall mean of <strong>4.43</strong>, interpreted as “Strongly Agree.” It provides a nearby school example of shared records across services. The UBNHS project uses QR identification and includes dedicated physical book auditing.</p>

                <h3>Md Din and Fazla (2021) · Foreign study</h3>
                <p>At Universiti Tenaga Nasional in Malaysia, a web- and mobile-supported system integrated QR generation and scanning with catalog searches, reservations, borrowing, and information retrieval. The researchers used <strong>17 functional acceptance test cases</strong>. The study informs book identification and circulation at UBNHS. Advance reservations fall outside the UBNHS project’s scope.</p>

                <h3>Acasamoso et al. (2021) · Local study</h3>
                <p>The PUPRBLMS project at the Polytechnic University of the Philippines brought together book and borrower records, circulation, inventory, catalog searching, and reports. It received an overall mean of <strong>4.18</strong>, interpreted as “Highly Acceptable.” For UBNHS, its relevance is the connection between records: a book transaction must remain consistent with both the borrower’s record and the inventory.</p>

                <h3>Teves (2024) · Local study</h3>
                <p>At Fidel Zarceno National High School, a QR-enabled system identified and tracked textbooks and educational materials and supported automated notifications. This public secondary school example informs the UBNHS project’s book identification, inventory monitoring, and notification features.</p>

                <h3>Nugraha et al. (2026) · Foreign study</h3>
                <p>A special library in Indonesia developed and functionally tested a QR attendance prototype to replace its manual guestbook. It provides a focused example of visitor recording. At UBNHS, attendance is one part of a wider platform that also handles book transactions, inventory, and reports.</p>`
            ],
            [
                '2.2 Synthesis of Related Literature',
                `<p>Across the five studies, identification technology helps personnel connect a physical person or resource to a digital record. A scan identifies the item or user. The central database allows authorized personnel to retrieve the relevant attendance, circulation, or inventory information.</p>

                <h3>Research gap</h3>
                <p>Among the reviewed studies, limited attention was given to combining <strong>QR attendance, book circulation, inventory, dedicated physical book auditing, and role-based access</strong> in one platform for a Philippine public secondary school. This combination matters at UBNHS because the librarian needs to reconcile physical copies with inventory while staff and library users have different access privileges.</p>

                <h3>Implication for evaluation</h3>
                <p>UBNHS will document functional compliance through test cases. It will also collect user ratings on system, information, and service quality, use and intention to use, satisfaction, and perceived net benefits. The scores reported by earlier studies belong to those projects.</p>

                <h3>Sources cited in the research summary</h3>
                <ul>
                    <li>Bechayda et al. (2026). <cite>Integrating RFID and Barcode Technologies for Enhanced Library Management in Bicutan Parochial School.</cite> PUP–Taguig undergraduate capstone project.</li>
                    <li>Md Din and Fazla (2021). <a href="https://doi.org/10.1088/1742-6596/1860/1/012018">Web and mobile library management with QR codes</a>.</li>
                    <li>Acasamoso et al. (2021). <a href="https://doi.org/10.1109/HNICEM54116.2021.9731869">PUPRBLMS development and acceptability study</a>.</li>
                    <li>Teves (2024). <a href="https://doi.org/10.69478/JITC2024v6n002a06">QR-enabled educational resource management</a>.</li>
                    <li>Nugraha et al. (2026). <a href="https://doi.org/10.30742/tb.v10i2.5238">QR-based attendance prototype in a special library</a>.</li>
                    <li>DeLone and McLean (2003). <a href="https://doi.org/10.1080/07421222.2003.11045748">The DeLone and McLean Model of Information Systems Success: A Ten-Year Update</a>.</li>
                </ul>`
            ]
        ]
    },
    {
        title: 'Research Methodology',
        intro: 'How the team will develop and verify the system, select 373 participants, and evaluate their experience after hands-on use.',
        sections: [
            [
                '3.1 Research Design',
                `<p>The study uses a <strong>developmental research design</strong> with a <strong>quantitative descriptive-evaluative approach</strong>. The developmental component covers requirements, design, coding, QR integration, functional testing, and implementation. The evaluation component uses numerical ratings based on the six DeLone and McLean dimensions.</p>
                <p>The two components produce different evidence. A passing test documents that a requirement worked under the tested conditions. A questionnaire response records how a participant experienced the system.</p>`
            ],
            [
                '3.2 System Development Procedure',
                `<p>The team uses an <strong>iterative and incremental development model</strong>. A module can return to design or development when testing or stakeholder feedback identifies a problem.</p>
                <ol>
                    <li><strong>Requirements analysis.</strong> Identify operational concerns and requirements through client consultations.</li>
                    <li><strong>System design.</strong> Define the architecture, database structure, interfaces, and workflows.</li>
                    <li><strong>Development and QR integration.</strong> Build the modules and connect scanning and identification to the relevant records.</li>
                    <li><strong>System testing.</strong> Check functional requirements, module integration, and database consistency.</li>
                    <li><strong>Review and refinement.</strong> Address test findings and stakeholder feedback before technical verification and readiness assessment.</li>
                </ol>
                <p>Implementation and quantitative user evaluation follow technical verification and the operational readiness assessment.</p>`
            ],
            [
                '3.3 Population',
                `<p>The identified population comprises Grade 7–12 students and faculty members at UBNHS.</p>
                ${researchTable(
                    'Population identified in the research summary',
                    ['Group', 'Population'],
                    [
                        ['Grade 7', '926'], ['Grade 8', '1,033'],
                        ['Grade 9', '1,062'], ['Grade 10', '825'],
                        ['Grade 11', '742'], ['Grade 12', '687'],
                        ['Total students', '5,275'], ['Faculty members', '200'],
                        ['Total population', '5,475']
                    ]
                )}
                <p>The 18 designated library stakeholders are already counted within the student and faculty groups.</p>`
            ],
            [
                '3.4 Sampling Frame',
                `<p>The researchers will use authorized enrollment records, faculty lists, and library personnel records to identify eligible participants. Cross-checking the lists matters because a student staff member, for example, also appears on the enrollment roster. Each eligible, consenting participant should appear once in the sample.</p>`
            ],
            [
                '3.5 Sample Size',
                `<p>For planning, the study applies Slovin’s formula using a population of <strong>5,475</strong> and a precision parameter of <strong>0.05</strong>.</p>
                <p><strong>n = N / (1 + Ne²)</strong><br>
                n = 5,475 / (1 + 5,475 × 0.05²) = 372.77, rounded to <strong>373 participants</strong>.</p>
                <p>The target consists of <strong>355 general library users</strong> and <strong>18 designated stakeholders</strong>. The summary treats this as a planning estimate because recruitment combines random and purposive sampling.</p>`
            ],
            [
                '3.6 Sampling Technique',
                `<p>The team plans to select 355 general users through proportionate stratified random sampling across student grade levels and faculty. It will purposively select 18 stakeholders with direct knowledge of library operations: <strong>one Head Librarian, five library-assigned teachers, and twelve student staff members</strong>.</p>
                ${researchTable(
                    'Provisional allocation for verification against authorized school records',
                    ['Group', 'Random', 'Purposive', 'Total'],
                    [
                        ['Grade 7', '61', '2', '63'], ['Grade 8', '68', '2', '70'],
                        ['Grade 9', '68', '4', '72'], ['Grade 10', '52', '4', '56'],
                        ['Grade 11', '51', '0', '51'], ['Grade 12', '47', '0', '47'],
                        ['Faculty', '8', '6', '14'], ['Total', '355', '18', '373']
                    ]
                )}`
            ],
            [
                '3.7 Research Instruments and Validation',
                `<h3>Structured evaluation questionnaire</h3>
                <p>The planned 24-item questionnaire is based on the DeLone and McLean model and adapted from Ojo (2017). Participants will rate each item on a four-point scale: 4 = Strongly Agree, 3 = Agree, 2 = Disagree, and 1 = Strongly Disagree.</p>
                ${researchTable(
                    'Distribution of the 24 questionnaire items',
                    ['Evaluation dimension', 'Items'],
                    [
                        ['System quality', '5'], ['Information quality', '5'],
                        ['Service quality', '3'], ['Use and intention to use', '4'],
                        ['User satisfaction', '3'], ['Net benefits', '4'], ['Total', '24']
                    ]
                )}
                <p>The questionnaire will undergo expert validation and pilot testing. Internal consistency will be assessed using Cronbach’s alpha where applicable.</p>
                <h3>Functional testing checklist</h3>
                <p>Each test case records the requirement, expected outcome, actual result, and pass or fail status. This produces a separate record of functional compliance.</p>`
            ],
            [
                '3.8 Data Collection and Statistical Treatment',
                `<ol>
                    <li>Secure institutional authorization and participant consent.</li>
                    <li>Verify eligibility against the sampling records.</li>
                    <li>Provide orientation and conduct hands-on evaluation.</li>
                    <li>Administer the validated questionnaire.</li>
                    <li>Collect, organize, and analyze the responses.</li>
                </ol>
                <p><strong>Frequency and percentage</strong> will show how responses are distributed across ratings. The <strong>weighted mean</strong> will summarize agreement, while the <strong>standard deviation</strong> will describe variation in responses.</p>
                <p>System use, intention to use, and overall satisfaction will be summarized separately. Functional test outcomes will also be reported separately from participant ratings.</p>`
            ],
            [
                '3.9 Technical Verification and Operational Readiness',
                `<div class="pair">
                    <div>
                        <h3>Technical verification</h3>
                        <p>Check system functions, QR integration, database consistency, access controls, and compliance with the library’s requirements.</p>
                    </div>
                    <div>
                        <h3>Operational readiness</h3>
                        <p>Check the available hardware, software, network connection, scanning devices, and initial library records before implementation and formal evaluation.</p>
                    </div>
                </div>`
            ],
            [
                '3.10 Research Ethics, Bias Control, and Nonresponse',
                `<ul>
                    <li><strong>Voluntary participation.</strong> Obtain informed consent, including parental or guardian permission and student assent for minors as required.</li>
                    <li><strong>Confidentiality.</strong> Protect personal information and evaluation responses.</li>
                    <li><strong>Bias control.</strong> Give standardized instructions and assign hands-on activities appropriate to each participant’s role.</li>
                    <li><strong>Nonresponse.</strong> Document withdrawals and incomplete responses. Select eligible replacements for random-sample participants from the same stratum.</li>
                </ul>`
            ],
            [
                '3.11 Systems Analysis and Design',
                `<p>The summary identifies five kinds of design documentation. Each answers a different question about the proposed system.</p>

                <h3>3.11.1 Library processes</h3>
                <p>Process flowcharts document the sequence of work in current and proposed operations. The listed workflows cover the public kiosk, borrowing and returns, book management, library members and personnel, book search, audit reports, and the audit trail.</p>

                <h3>3.11.2 Use case diagrams</h3>
                <p>Use cases describe what each actor can do. The summary identifies the Super Admin, walk-in visitor, admin and staff, and library member. Activities include time-in and time-out, operational reporting, borrowing and returns, and managing personnel, members, and books.</p>

                <h3>3.11.3 Data flow diagrams</h3>
                <p>These diagrams trace how information moves among external actors, processes, and data stores. The listed subjects are registration and login, attendance, catalog and inventory, borrowing, returns and losses, QR generation, and report retrieval.</p>

                <h3>3.11.4 Database schema</h3>
                <p>The proposed system uses MySQL for centralized records and transactions. The schema describes the entities, their attributes, and the relationships that connect them.</p>

                <h3>3.11.5 Data dictionary</h3>
                <p>The data dictionary documents each table and field, its data type, constraints, and purpose. It gives developers a common reference when validating records or maintaining the database.</p>`
            ]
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
    [
        'School year 2005–2006',
        'Eleven teachers welcomed the first students under Nelson S. Quintong.'
    ],
    [
        'January 2006',
        'Nestor R. Ramos assumed leadership. Parents and community partners helped the school acquire equipment and materials.'
    ],
    [
        'March 2006',
        'The first graduating class held its ceremony on the school grounds.'
    ],
    [
        'July 2008',
        'Under Santiago T. Alvis, the school expanded its building to accommodate its growing population.'
    ],
    [
        'July 2010',
        'Guia R. Dela Cruz led improvements to school offices and the construction of two computer rooms.'
    ],
    [
        'May 2014',
        'Gina R. Poblete strengthened facilities and partnerships supporting school programs.'
    ],
    [
        'December 2020',
        'Delfin R. Hernandez Jr. assumed office as school principal.'
    ],
    [
        'May 2022',
        'Gil M. Teodoro began serving as principal.'
    ]
];

function pdfButton(file, label) {
    return `
        <a class="btn"
           href="documents/${file}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="${label} (opens in a new tab)">
            ${label} ↗
        </a>`;
}

function landingPage() {
    const destinations = [
        {
            title: 'Research',
            description: 'Explore the study’s background, related literature, and methodology.',
            image: 'images/chapter-1.jpg',
            imageClass: 'project-paper',
            href: '#research',
            action: 'View Research',
            icon: 'M5 3h10l4 4v14H5z M14 3v5h5 M8 12h8 M8 16h6'
        },
        {
            title: 'Client Institution',
            description: 'Learn about our partner school, Upper Bicutan National High School.',
            image: '../images/imgcrsl-2.jpg',
            imageClass: 'project-campus',
            href: '#institution',
            action: 'View Institution',
            icon: 'M2 21h20 M4 21V10l8-6 8 6v11 M10 21v-6h4v6 M7 11h1 M16 11h1 M12 4V2'
        },
        {
            title: 'System Prototype',
            description: 'Explore the working prototype of the UBNHS library management system.',
            image: 'images/UI--SYSTEM.png',
            imageClass: 'project-screen',
            href: '/home',
            action: 'View Prototype',
            icon: 'M3 4h18v13H3z M1 21h22 M10 8l-2 2 2 2 M14 8l2 2-2 2'
        }
    ];

    const cards = destinations.map(card => `
        <a class="project-card"
           href="${card.href}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="${card.action} (opens in a new tab)">
            <div class="project-card-image ${card.imageClass}">
                <img src="${card.image}" alt="">
            </div>

            <span class="project-card-icon" aria-hidden="true">
                <svg width="30" height="30" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.6"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="${card.icon}"></path>
                </svg>
            </span>

            <h2>${card.title}</h2>
            <p>${card.description}</p>

            <span class="project-action">
                ${card.action} <span aria-hidden="true">→</span>
            </span>
        </a>
    `).join('');

    const portraits = people.map(([name, role, image]) => `
        <figure class="project-person">
            <img src="images/${image}" alt="" loading="lazy">
            <figcaption>
                <strong>${name}</strong>
                <span>${role}</span>
            </figcaption>
        </figure>
    `).join('');

    return `
        <div class="project-home">
            <header class="project-hero">
                <div class="project-hero-copy">
                    <p class="project-kicker">Web Development Project</p>
                    <h1>DEVAURA</h1>
                    <p class="project-title">QR Code-Integrated Library Management System</p>
                    <p class="project-school">for Upper Bicutan National High School (UBNHS)</p>
                    <p class="project-phases">Design · Development · Implementation · Evaluation</p>
                </div>
            </header>

            <nav class="project-cards" aria-label="Explore the project">
                ${cards}
            </nav>

<section class="group-feature" aria-labelledby="acknowledgement">
    <header class="group-feature-banner">
        <h2 id="acknowledgement" tabindex="-1">Acknowledgement</h2>
    </header>

    <div class="group-feature-body">
        <div class="group-feature-intro">
            <h3 class="group-feature-heading" id="about-group" tabindex="-1">
                About Our Group
            </h3>

            <p>
                <strong>DEVAURA</strong> is a team of Information Technology students
                dedicated to developing innovative, reliable, and user-centered
                technological solutions. Our group combines research, system development,
                and collaborative problem-solving to address real-world challenges
                through technology.
            </p>

            <p>
                Through our <strong>QR Code-Integrated Library Management System
                for Upper Bicutan National High School (UBNHS)</strong>, we aim to
                modernize traditional library operations, improve operational efficiency,
                and provide a more organized and accessible library management experience.
            </p>
        </div>

        <div class="group-feature-purpose">
            <article class="group-purpose-card group-mission">
                <svg class="group-purpose-icon" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="13" r="8"/>
                    <circle cx="11" cy="13" r="4"/>
                    <path d="m11 13 8-8m-1-3v4h4"/>
                </svg>
                <div>
                    <h4>Our Mission</h4>
                    <p>
                        To develop practical, innovative, and reliable technological
                        solutions that address institutional needs and enhance operational
                        efficiency through research, collaboration, and continuous improvement.
                    </p>
                </div>
            </article>

            <article class="group-purpose-card group-vision">
                <svg class="group-purpose-icon" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                <div>
                    <h4>Our Vision</h4>
                    <p>
                        To become a competent and innovative team of technology professionals
                        committed to creating meaningful digital solutions that contribute
                        to institutional development and technological advancement.
                    </p>
                </div>
            </article>
        </div>

        <section class="group-feature-values" aria-labelledby="group-values-title">
            <h3 class="group-feature-heading" id="group-values-title">Our Core Values</h3>

            <ul class="group-values-list">
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9 18h6m-5 3h4M8 14a6 6 0 1 1 8 0c-1 .8-1.5 1.8-1.5 3h-5c0-1.2-.5-2.2-1.5-3Z"/>
                    </svg>
                    Innovation
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="9" cy="8" r="3"/>
                        <path d="M3 20v-2a6 6 0 0 1 12 0v2m1-15a3 3 0 0 1 0 6m1 3a5 5 0 0 1 4 5"/>
                    </svg>
                    Collaboration
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3v18m-5 0h10M3 7l9-2 9 2M5 7l-3 7h6L5 7Zm14 0-3 7h6l-3-7Z"/>
                    </svg>
                    Integrity
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z"/>
                    </svg>
                    Excellence
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="8" r="3.5"/>
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                    </svg>
                    User-Centeredness
                </li>
            </ul>
        </section>
    </div>

    <section class="group-feature-team" aria-labelledby="team">
        <h3 class="group-feature-heading" id="team" tabindex="-1">The Team</h3>
        <div class="project-team">${portraits}</div>
    </section>
</section>
        </div>`;
}

// Research overview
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
        </div>`;
}

// Client Institution
function institutionPage() {
    const icons = {
        book: `
            <path d="M12 6C9 4 5 4 2 5v14c3-1 7-1 10 1
                     3-2 7-2 10-1V5c-3-1-7-1-10 1Zm0 0v14"/>
        `,
        calendar: `
            <rect x="3" y="5" width="18" height="16" rx="2"/>
            <path d="M7 3v4m10-4v4M3 10h18"/>
        `,
        layers: `
            <path d="m12 3 10 5-10 5L2 8Zm-9 9 9 5 9-5M3 16l9 5 9-5"/>
        `,
        pin: `
            <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/>
            <circle cx="12" cy="10" r="2.5"/>
        `,
        cap: `
            <path d="m2 9 10-5 10 5-10 5Zm4 2v6c4 3 8 3 12 0v-6m4-2v7"/>
        `,
        people: `
            <circle cx="9" cy="8" r="3"/>
            <path d="M3 20v-2a6 6 0 0 1 12 0v2m1-15a3 3 0 0 1 0 6m1 3a5 5 0 0 1 4 5"/>
        `,
        chart: `
            <path d="M3 21h18M5 18v-5h3v5m3 0V9h3v9m3 0V4h3v14"/>
        `,
        flask: `
            <path d="M9 3h6m-5 0v6L4 19a1.3 1.3 0 0 0 1 2h14
                     a1.3 1.3 0 0 0 1-2L14 9V3M7 15h10"/>
        `,
        clock: `
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 6v6l4 2"/>
        `,
        search: `
            <circle cx="10.5" cy="10.5" r="6.5"/>
            <path d="m16 16 5 5"/>
        `,
        records: `
            <rect x="5" y="4" width="14" height="17" rx="2"/>
            <path d="M9 8h6m-6 4h6m-6 4h4"/>
        `,
        laptop: `
            <rect x="4" y="4" width="16" height="12" rx="1.5"/>
            <path d="M2 20h20l-2-4H4Z"/>
        `
    };

    function icon(name) {
        return `
            <svg class="school-icon"
                 width="24" height="24" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.65"
                 stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true" focusable="false">
                ${icons[name]}
            </svg>`;
    }

    const facts = [
        ['calendar', 'Established', 'School Year 2005–2006'],
        ['layers', 'Institution Type', 'Public Secondary School'],
        ['pin', 'Location', 'Upper Bicutan, Taguig City'],
        ['cap', 'Educational Levels', 'Junior High School and Senior High School']
    ];

    const programs = [
        ['book', 'Junior High School', 'Grades 7–10'],
        ['cap', 'Senior High School', 'Grades 11–12'],
        ['people', 'Alternative Learning System', 'ALS']
    ];

    const strands = [
        ['chart', 'ABM', 'Accountancy, Business and Management'],
        ['layers', 'GAS', 'General Academic Strand'],
        ['people', 'HUMSS', 'Humanities and Social Sciences'],
        ['flask', 'STEM', 'Science, Technology, Engineering, and Mathematics']
    ];

    const services = [
        [
            'book',
            'Book Borrowing and Returning',
            'Provides access to physical books and educational materials through library circulation services.'
        ],
        [
            'people',
            'Reading and Study Spaces',
            'Offers a learning environment where students can read, study, and participate in academic activities.'
        ],
        [
            'layers',
            'Educational Resources',
            'Provides printed books, reference materials, and other learning resources that support classroom instruction.'
        ],
        [
            'search',
            'Research and Information Support',
            'Assists library users in accessing relevant information and educational references for their academic needs.'
        ]
    ];

    function entries(items, className) {
        return items.map(([symbol, title, detail]) => `
            <div class="${className}">
                <span class="school-symbol">${icon(symbol)}</span>
                <div>
                    <strong>${title}</strong>
                    <p>${detail}</p>
                </div>
            </div>
        `).join('');
    }

    const timeline = milestones.map(([date, detail]) => `
        <li>
            <strong>${date}</strong>
            <p>${detail}</p>
        </li>
    `).join('');

    return `
        <div class="school-page">
            <header class="school-banner">
                <div>
                    <p>Client Institution · Taguig City</p>
                    <h1>Upper Bicutan<br>National High School</h1>
                    <p><em>Empowering learners through quality education and continuous institutional development.</em></p>
                </div>
            </header>

            <section class="school-profile" aria-labelledby="school-overview-title">


                <div class="school-profile-copy">
                    <h2 id="school-overview-title">School Overview</h2>
                    <p>
                        Upper Bicutan National High School (UBNHS) is a public secondary
                        educational institution located along General Santos Avenue,
                        Barangay Upper Bicutan, Taguig City. Established in School Year
                        2005–2006, the institution is committed to providing quality and
                        accessible education while fostering academic excellence, personal
                        development, and responsible citizenship among its learners.
                    </p>
                    <p>
                        With a 2,500-square-meter campus, UBNHS continues to improve its
                        educational facilities, academic programs, and learning environment
                        to address the evolving needs of its school community.
                    </p>

                    <h3>School Profile</h3>
                    <p><strong>Institution Name:</strong> Upper Bicutan National High School</p>

                    <div class="school-facts">
                        ${entries(facts, 'school-fact')}
                    </div>

                    <details class="school-history">
                        <summary>School history · 2005–2022</summary>
                        <ol>${timeline}</ol>
                    </details>
                </div>
            </section>

            <section aria-labelledby="school-academics-title">
                <h2 class="school-heading" id="school-academics-title">Academic Offerings</h2>
                <p class="school-intro">
                    UBNHS provides secondary education through the following programs:
                </p>

                <div class="school-programs">
                    ${entries(programs, 'school-program')}
                </div>

                <div class="school-strands">
                    <h3>Senior High School Strands</h3>
                    <div class="school-strand-grid">
                        ${entries(strands, 'school-strand')}
                    </div>
                </div>
            </section>

            <section aria-labelledby="school-library-title">
                <h2 class="school-heading" id="school-library-title">About the UBNHS Library</h2>
                <p class="school-intro">
                    <em>Supporting academic growth through accessible learning resources and library services.</em>
                </p>

                <div class="school-library">
                    <img src="images/library-use-2.png"
                         alt="Students working together at a table inside the UBNHS library"
                         loading="lazy">

                    <div>
                        <h3>Library Overview</h3>
                        <p>
                            The Upper Bicutan National High School Library serves as an
                            academic support facility that provides students, teachers,
                            and school personnel with access to educational resources,
                            reading materials, and spaces for learning and research.
                        </p>
                        <p>
                            The library plays an essential role in promoting literacy,
                            independent learning, and academic development within the
                            school community. Its daily operations include managing
                            library attendance, book circulation, and physical library
                            resources.
                        </p>

                        <p class="school-hours">
                            ${icon('clock')}
                            <span>
                                <strong>Library Operating Hours</strong><br>
                                <time datetime="08:00">8:00 AM</time> –
                                <time datetime="17:00">5:00 PM</time>
                            </span>
                        </p>
                    </div>
                </div>
            </section>

            <section aria-labelledby="school-services-title">
                <h2 class="school-heading" id="school-services-title">Library Services</h2>

                <div class="school-services">
                    ${entries(services, 'school-service')}
                </div>

                <div class="school-operations">
                    <article>
                        <h3>${icon('records')} Current Library Operations</h3>
                        <p>
                            The UBNHS Library primarily relies on manual processes for
                            recording library attendance, verifying library users, and
                            managing book borrowing and returning transactions. These
                            practices involve physical logbooks and paper-based records,
                            which present challenges in record retrieval, monitoring,
                            inventory management, and report preparation.
                        </p>
                    </article>

                    <article>
                        <h3>${icon('laptop')} Digital Transformation Initiative</h3>
                        <p>
                            In response to the identified operational challenges,
                            DEVAURA is developing a
                            <strong>QR Code-Integrated Library Management System</strong>
                            designed to streamline library operations through centralized
                            record management, QR code-based identification, and
                            automated processes.
                        </p>
                        <p>
                            The proposed system aims to improve operational efficiency,
                            record accuracy, accessibility of information, and the overall
                            library management experience.
                        </p>
                    </article>
                </div>
            </section>

            <section aria-labelledby="school-consultation-title">
                <h2 class="school-heading" id="school-consultation-title">
                    Client Consultation and Collaboration
                </h2>
                <p class="school-intro">
                    DEVAURA conducted an initial client interview on
                    <time datetime="2026-03-26">March 26, 2026</time>, followed by a
                    face-to-face consultation on
                    <time datetime="2026-11-04">November 4, 2026</time>,
                    with UBNHS library personnel.
                </p>

                <div class="school-consultations">
                    <figure>
                        <img src="images/client-interview-1.jpg"
                             alt="DEVAURA team members gathered beside the library shelves"
                             loading="lazy">
                        <figcaption>
                            <h3>Understanding Library Procedures</h3>
                            <p>The consultations helped the researchers understand existing library procedures and identify operational challenges.</p>
                        </figcaption>
                    </figure>

                    <figure>
                        <img src="images/client-interview-2.jpg"
                             alt="DEVAURA team members documenting a discussion inside the library"
                             loading="lazy">
                        <figcaption>
                            <h3>Requirements and Prototype Feedback</h3>
                            <p>The team worked with library personnel to establish system requirements and gather feedback on the developed prototype.</p>
                        </figcaption>
                    </figure>
                </div>
            </section>

            <nav class="school-connect" aria-label="Connect with UBNHS">
                <strong>Connect with UBNHS</strong>

                <a href="https://www.bing.com/maps?q=Upper%20Bicutan%20National%20High%20School&amp;cp=14.490496~121.054062"
                   target="_blank" rel="noopener noreferrer">
                    Upper Bicutan, Taguig City, Philippines ↗
                </a>

                <a href="mailto:320605@deped.gov.ph">
                    320605@deped.gov.ph
                </a>

                <a href="https://sites.google.com/deped.gov.ph/ubnhs-official/home"
                   target="_blank" rel="noopener noreferrer">
                    Official School Website ↗
                </a>

                <a href="https://www.facebook.com/Ubnhspageofficial/"
                   target="_blank" rel="noopener noreferrer">
                    Official Facebook Page ↗
                </a>
            </nav>
        </div>`;
}

// Shared reader for Chapters 1, 2, and 3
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

// Presentation navigation
let activePage = '';
let sectionObserver;

function markSection(id) {
    for (const link of main.querySelectorAll('.toc a')) {
        if (link.hash.endsWith('/' + id)) {
            link.setAttribute('aria-current', 'location');
        } else {
            link.removeAttribute('aria-current');
        }
    }
}

function render() {
    const [requested, section] = location.hash.slice(1).split('/');
    const chapterMatch = /^chapter-([1-3])$/.exec(requested);
    const number = chapterMatch ? Number(chapterMatch[1]) : 0;

    let page = 'home';

    if (chapterMatch || requested === 'research' || requested === 'institution') {
        page = requested;
    }

    if (activePage !== page) {
        const navigating = Boolean(activePage);
        sectionObserver?.disconnect();
        activePage = page;

        let title;

        if (number) {
            main.innerHTML = chapterPage(number);
            title = chapters[number - 1].title;
        } else if (page === 'research') {
            main.innerHTML = researchPage();
            title = 'Research Paper';
        } else if (page === 'institution') {
            main.innerHTML = institutionPage();
            title = 'Client Institution';
        } else {
            main.innerHTML = landingPage();
            title = 'Presentation Home';
        }

        document.title = title + ' | UBNHS Library';

        const currentNav = number ? 'research' : page;

        for (const link of document.querySelectorAll('[data-nav]')) {
            if (link.dataset.nav === currentNav) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        }

        if (navigating) {
            main.focus({ preventScroll: true });
        }

        window.scrollTo(0, 0);

        if (number) {
            const sections = [...main.querySelectorAll('.reading section')];
            markSection(sections[0].id);

            sectionObserver = new IntersectionObserver(() => {
                const current = sections.filter(item =>
                    item.getBoundingClientRect().top <= window.innerHeight * 0.33
                ).pop() || sections[0];

                markSection(current.id);
            }, {
                rootMargin: '0px 0px -65% 0px'
            });

            sections.forEach(item => sectionObserver.observe(item));
        }
    }

        if (page === 'home') {
        const homeSections = ['acknowledgement', 'about-group', 'team'];
        const destination = homeSections.includes(requested) ? requested : 'home';

        for (const link of document.querySelectorAll('[data-nav]')) {
            if (link.dataset.nav === destination) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        }

        if (destination === 'home') {
            window.scrollTo(0, 0);
        } else {
            const heading = document.getElementById(destination);

            if (heading) {
                heading.focus({ preventScroll: true });
                heading.scrollIntoView({ block: 'start' });
            }
        }
    }

    if (number && /^section-\d+$/.test(section || '')) {
        const target = document.getElementById(section);

        if (target) {
            if (window.matchMedia('(max-width: 720px)').matches) {
                main.querySelector('.toc').open = false;
            }

            target.focus({ preventScroll: true });
            target.scrollIntoView({ block: 'start' });
            markSection(target.id);
        }
    }
}

// Theme and keyboard navigation
function syncThemeButton() {
    const dark = document.documentElement.dataset.theme === 'dark';
    themeButton.setAttribute('aria-pressed', String(dark));
    themeButton.textContent = dark ? '☀' : '☾';
}

themeButton.addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'dark'
        ? 'light'
        : 'dark';

    document.documentElement.dataset.theme = next;

    try {
        localStorage.setItem('theme', next);
    } catch {
        // The theme still works for this page if storage is unavailable.
    }

    syncThemeButton();
});

document.querySelector('.skip-link').addEventListener('click', event => {
    event.preventDefault();
    main.focus();
});

window.addEventListener('hashchange', render);

syncThemeButton();
render();