@extends('layouts.public-site', ['activePage' => 'about'])
@section('public-page', 'about')
@section('title', 'About | UBNHS Library')

@section('content')

    @php
        $hasLibraryPhoto = is_file(public_path('images/library-reading-room.jpg'));
        $overviewPhoto = $hasLibraryPhoto ? 'library-reading-room.jpg' : 'school-sideview.jpg';

        $history = [
            [
                'date' => '2005–2006',
                'title' => 'The school opens',
                'text' => 'Then Congressman Alan Peter S. Cayetano introduced House Bill No. 5554 to establish Upper Bicutan National High School. The House approved it on December 14, 2005, and the Senate received it on December 22, 2005. The bill later became law. The Department of Science and Technology, under Secretary Estrella F. Alabastro, granted use of the site behind Upper Bicutan Elementary School through a usufruct agreement with the Department of Education’s Division of Taguig City and Pateros. The school opened with 11 teachers under Mr. Nelson S. Quintong.',
            ],
            [
                'date' => 'Jan 2006',
                'title' => 'Community support',
                'text' => 'Mr. Nestor R. Ramos took over as school head. Partnerships with nongovernmental organizations and the General Parents–Teachers Association helped provide equipment and materials.',
            ],
            [
                'date' => 'Mar 2006',
                'title' => 'First graduation',
                'text' => 'The school held its first graduation in a ceremony on the school grounds.',
            ],
            [
                'date' => 'Jul 2008',
                'title' => 'Campus expansion',
                'text' => 'Mr. Santiago T. Alvis led a building extension to accommodate more students and filled administrative positions to support school operations.',
            ],
            [
                'date' => 'Jul 2010',
                'title' => 'Facilities and staff development',
                'text' => 'Mrs. Guia R. Dela Cruz improved school offices, added two fully functional computer rooms, and supported staff development.',
            ],
            [
                'date' => 'May 2014',
                'title' => 'Facilities and partnerships',
                'text' => 'Dr. Gina R. Poblete assumed leadership on May 15, 2014. She led improvements in facilities and academic performance and strengthened partnerships with local government, nongovernmental organizations, and other school stakeholders.',
            ],
            [
                'date' => 'Dec 2020',
                'title' => 'Leadership transition',
                'text' => 'Dr. Delfin R. Hernandez Jr. assumed office on December 11, 2020, when Dr. Gina R. Poblete was reassigned to Kapt. Eddie T. Reyes Integrated School.',
            ],
            [
                'date' => 'May 2022',
                'title' => 'Focus on academic excellence',
                'text' => 'Dr. Gil M. Teodoro began serving as principal on May 24, 2022, with a focus on academic excellence and continuous improvement.',
            ],
        ];

        $achievements = [
            [
                'title' => 'National Achievement Test',
                'text' => 'UBNHS consistently ranked highly in earlier National Achievement Test results. The National Capital Region recognized the school for achieving one of the largest gains in test scores.',
            ],
            [
                'title' => 'Student competitions',
                'text' => 'Students earned medals in the International Olympiad in Mathematics, placed first in a national poster-making contest, and won regional Population Quiz and On-the-Spot Skills competitions.',
            ],
            [
                'title' => 'Festival and Brigada Eskwela',
                'text' => 'UBNHS won the Banak Festival three consecutive times. In 2015, the school ranked first in the division as the Most Innovative Brigada Eskwela Implementer.',
            ],
            [
                'title' => 'Teacher research',
                'text' => 'Teachers became finalists in the 5th SDO TAPAT Action Research Festival. UBNHS ranked third for the number of teacher-researchers.',
            ],
            [
                'title' => 'Student welfare and partnerships',
                'text' => 'The school strengthened its Child Protection and Anti-Bullying policies, maintained a child-friendly learning environment, held Senior High School career and annual parent and student orientations, and strengthened partnerships with local government and nongovernmental organizations.',
            ],
        ];

        $mapUrl = 'https://www.bing.com/maps?ty=18&q=Upper%20Bicutan%20National%20High%20School&ss=ypid.YN5C4ED8691404CF03&ppois=14.490495681762695_121.05406188964844_Upper%20Bicutan%20National%20High%20School_YN5C4ED8691404CF03~&cp=14.490496~121.054062&v=2';
    @endphp

    <div class="library-about">
        <section class="about-hero" aria-labelledby="about-title">
            <img
                class="about-hero-photo"
                src="{{ asset('images/imgcrsl-2.jpg') }}"
                alt=""
                fetchpriority="high"
            >

            <div class="public-container about-hero-inner">
                <h1 id="about-title">About<br><span>the Library</span></h1>
                <p>Explore our school’s history, achievements, and library services.</p>
            </div>
        </section>

        @php
    $libraryServices = [
        [
            'icon' => 'bi-book',
            'title' => 'Book Borrowing and Returning',
            'description' => 'Provides access to physical books and educational materials through library circulation services.',
        ],
        [
            'icon' => 'bi-people',
            'title' => 'Reading and Study Spaces',
            'description' => 'Offers a learning environment where students can read, study, and participate in academic activities.',
        ],
        [
            'icon' => 'bi-layers',
            'title' => 'Educational Resources',
            'description' => 'Provides printed books, reference materials, and other learning resources that support classroom instruction.',
        ],
        [
            'icon' => 'bi-search',
            'title' => 'Research and Information Support',
            'description' => 'Assists library users in accessing relevant information and educational references for their academic needs.',
        ],
    ];
@endphp

<div class="public-container about-library">
    <section class="about-library-panel" aria-labelledby="about-library-title">
        <h2 class="about-library-heading" id="about-library-title">
            About the UBNHS Library
        </h2>

        <p class="about-library-intro">
            <em>Supporting academic growth through accessible learning resources and library services.</em>
        </p>

        <div class="about-library-overview">
            <img
                class="about-library-photo"
                src="{{ asset('presentation/images/library-use-2.png') }}"
                alt="Students working together at a table inside the UBNHS library"
                loading="lazy"
                decoding="async"
            >

            <div class="about-library-card">
                <h3>Library Overview</h3>
                <p>
                    The Upper Bicutan National High School Library serves as an academic
                    support facility that provides students, teachers, and school personnel
                    with access to educational resources, reading materials, and spaces for
                    learning and research.
                </p>
                <p>
                    The library plays an essential role in promoting literacy, independent
                    learning, and academic development within the school community.
                    Its daily operations include managing library attendance, book
                    circulation, and physical library resources.
                </p>

                <div class="about-library-hours">
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    <div>
                        <strong>Library Operating Hours</strong>
                        <span>
                            <time datetime="08:00">8:00 AM</time> –
                            <time datetime="17:00">5:00 PM</time>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-library-panel" aria-labelledby="about-library-services-title">
        <h2 class="about-library-heading" id="about-library-services-title">
            Library Services
        </h2>

        <div class="about-library-services">
            @foreach ($libraryServices as $service)
                <article class="about-library-card">
                    <span class="about-library-icon" aria-hidden="true">
                        <i class="bi {{ $service['icon'] }}"></i>
                    </span>
                    <h3>{{ $service['title'] }}</h3>
                    <p>{{ $service['description'] }}</p>
                </article>
            @endforeach
        </div>

        <div class="about-library-operations">
            <article class="about-library-card">
                <h3>
                    <i class="bi bi-journal-text" aria-hidden="true"></i>
                    Current Library Operations
                </h3>
                <p>
                    The UBNHS Library primarily relies on manual processes for recording
                    library attendance, verifying library users, and managing book
                    borrowing and returning transactions. These practices involve physical
                    logbooks and paper-based records, which present challenges in record
                    retrieval, monitoring, inventory management, and report preparation.
                </p>
            </article>

            <article class="about-library-card">
                <h3>
                    <i class="bi bi-laptop" aria-hidden="true"></i>
                    Digital Transformation Initiative
                </h3>
                <p>
                    In response to the identified operational challenges, DEVAURA is
                    developing a <strong>QR Code-Integrated Library Management System</strong>
                    designed to streamline library operations through centralized record
                    management, QR code-based identification, and automated processes.
                </p>
                <p>
                    The proposed system aims to improve operational efficiency, record
                    accuracy, accessibility of information, and the overall library
                    management experience.
                </p>
            </article>
        </div>
    </section>
</div>

        <div class="public-container about-content">
            <section class="about-glass about-overview" aria-labelledby="overview-title">
                <div>
                    <h2 id="overview-title">Library overview</h2>
                    <p>
                        The library of Upper Bicutan National High School provides
                        access to learning resources and spaces for reading, studying,
                        and research. It supports the academic growth of students and
                        the wider school community.
                    </p>

                    <ul class="about-services" aria-label="Library services">
                        <li>Book lending and returns</li>
                        <li>Print and learning resources</li>
                        <li>Reading and study spaces</li>
                        <li>Research and information support</li>
                    </ul>
                </div>

                <figure class="about-overview-photo">
                    <img
                        src="{{ asset('images/'.$overviewPhoto) }}"
                        alt=""
                        loading="lazy"
                        decoding="async"
                    >
                    <figcaption>
                        {{ $hasLibraryPhoto ? 'UBNHS Library reading room' : 'Upper Bicutan National High School campus' }}
                    </figcaption>
                </figure>
            </section>

            <section class="about-glass" aria-labelledby="history-title">
                <h2 id="history-title">School history</h2>

                <ol class="about-timeline">
                    @foreach ($history as $milestone)
                        <li>
                            <span class="about-date">{{ $milestone['date'] }}</span>

                            <div>
                                <h3>{{ $milestone['title'] }}</h3>
                                <p>{{ $milestone['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>

            <section class="about-glass about-achievements" aria-labelledby="achievements-title">
                <h2 id="achievements-title">School achievements</h2>

                <div class="about-achievements-layout">
                    @foreach ($achievements as $achievement)
                        <article class="{{ $loop->first ? 'about-achievement-feature' : 'about-achievement-entry' }}">
                            <h3>{{ $achievement['title'] }}</h3>
                            <p>{{ $achievement['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="about-glass about-faq" aria-labelledby="faq-title">
                <h2 id="faq-title">Frequently asked questions</h2>

                <div class="about-faq-list">
                    <details>
                        <summary>What are the library hours?</summary>
                        <p><time datetime="08:00">8:00 AM</time>–<time datetime="17:00">5:00 PM</time>.</p>
                    </details>

                    <details>
                        <summary>Where is the school located?</summary>
                        <p>
                            Upper Bicutan National High School is in Barangay Upper Bicutan,
                            Taguig City. Its 2,500-square-meter campus is behind Upper Bicutan
                            Elementary School, near the DOST Complex, Camp Bagong Diwa,
                            and the Justice Hall–DPWH Compound.
                        </p>
                        <p><a href="{{ $mapUrl }}">View school location</a></p>
                    </details>

                    <details>
                        <summary>How do I contact the school?</summary>
                        <p>
                            Email <a href="mailto:320605@deped.gov.ph">320605@deped.gov.ph</a>
                            or visit the
                            <a href="https://sites.google.com/deped.gov.ph/ubnhs-official/home">official school website</a>.
                        </p>
                    </details>
                </div>
            </section>
        </div>
    </div>
@endsection