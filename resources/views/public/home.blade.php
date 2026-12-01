@extends('layouts.public-site', ['activePage' => 'home'])

@section('title', 'Home | UBNHS Library')

@push('public-page-styles')
    <link rel="stylesheet" href="{{ asset('presentation/presentation.css') }}">

    <style>
        .editorial-links {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .editorial-links .editorial-card {
            position: relative;
            isolation: isolate;
            display: flex;
            overflow: hidden;
            min-width: 0;
            border-radius: 1rem;
            background: linear-gradient(110deg, #fff9ef 8%, #f1f2ec 55%, #b8d6ed);
            color: #112a48;
            text-decoration: none;
            box-shadow: 0 4px 18px rgb(18 47 76 / 9%);
        }

        .editorial-card > img {
            position: absolute;
            z-index: -1;
            pointer-events: none;
        }

        .editorial-paper > img {
            top: 50%;
            right: 5%;
            width: 26%;
            height: auto;
            max-height: 85%;
            object-fit: contain;
            transform: translateY(-50%) rotate(8deg);
            filter: drop-shadow(2px 5px 4px rgb(25 40 60 / 20%));
        }

        .editorial-school > img {
            inset: 0 0 0 auto;
            width: 57%;
            height: 100%;
            object-fit: cover;
            object-position: 65% center;
            mask-image: linear-gradient(to right, transparent 0%, #000 62%);
        }

        .editorial-copy {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            box-sizing: border-box;
            width: 68%;
            padding: clamp(1rem, 2vw, 1.65rem);
            padding-right: 0.5rem;
        }

        .editorial-copy h2 {
            margin: 0;
            color: inherit;
            font: 700 clamp(1.45rem, 2.5vw, 2.25rem)/1.06 Georgia, serif;
            letter-spacing: -0.025em;
        }

        .editorial-copy p {
            margin: 0.65rem 0 1rem;
            color: inherit;
            font-size: 0.95rem;
            line-height: 1.45;
        }

        .editorial-action {
            display: inline-flex;
            align-items: center;
            gap: 0.55em;
            box-sizing: border-box;
            min-height: 44px;
            margin-top: auto;
            padding: 0.45rem 0.9rem;
            border-radius: 0.55rem;
            background: #1555a2;
            color: #fff;
            font-size: 0.875rem;
            font-weight: 700;
            transition: background-color 160ms ease, transform 120ms ease;
        }

        .editorial-arrow {
            transition: transform 160ms ease;
        }

        @media (hover: hover) {
            .editorial-card:hover .editorial-action {
                background: #104482;
            }

            .editorial-card:hover .editorial-arrow {
                transform: translate(2px, -2px);
            }
        }

        .editorial-card:focus-visible {
            outline: 3px solid #2475c8;
            outline-offset: 3px;
        }

        .editorial-card:active .editorial-action {
            background: #0c3568;
            transform: translateY(2px);
            transition-duration: 0s;
        }

        [data-theme="dark"] .editorial-card {
            background: linear-gradient(110deg, #15263b 25%, #203751 60%, #35577a);
            color: #f4f7fb;
        }

        @media (max-width: 48rem) {
            .editorial-links {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .editorial-card .editorial-action,
            .editorial-card .editorial-arrow,
            .editorial-card:hover .editorial-arrow,
            .editorial-card:active .editorial-action {
                transition: none;
                transform: none;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $campusPhotos = ['imgcrsl-1.jpg', 'imgcrsl-2.jpg', 'imgcrsl-3.jpg'];

        $books = [
            ['Pride and Prejudice', 'Jane Austen', '9780141439518', 'obMP1xBBhh8C'],
            ['Treasure Island', 'Robert Louis Stevenson', '9780141321004', 'HYuMEAAAQBAJ'],
            ['Dracula', 'Bram Stoker', '9780141439846', 'AEBmKZ_UdK4C'],
            ['The Adventures of Huckleberry Finn', 'Mark Twain', '9780141321097', 'o3VpirNYiywC'],
            ['A Tale of Two Cities', 'Charles Dickens', '9780141439600', 'FcOsBmJCJXsC'],
            ['The Outsiders', 'S. E. Hinton', '9780142407332', 'QBvcCwAAQBAJ'],
            ['Frankenstein', 'Mary Shelley', '9780141439471', '6W24a29p9GQC'],
        ];
    @endphp

    <section class="landing-hero" aria-labelledby="landing-title" data-carousel>
        <div class="landing-slides" aria-hidden="true">
            @foreach ($campusPhotos as $photo)
                <img
                    class="landing-slide{{ $loop->first ? ' is-active' : '' }}"
                    src="{{ asset('images/'.$photo) }}"
                    alt=""
                    data-slide
                    @if ($loop->first) fetchpriority="high" @endif
                >
            @endforeach
        </div>

        <div class="public-container landing-hero-inner">
            <div>
                <h1 id="landing-title">Find a book.<br><span>Find your space.</span></h1>
                <p>A space for reading, study, and research.</p>
            </div>
        </div>

<div class="landing-carousel-controls"
     role="group"
     aria-label="Campus photo controls"
     data-controls
     hidden>

    <button type="button"
            class="landing-button"
            aria-label="Previous photo"
            data-prev>
        <svg width="20" height="20" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2.5"
             stroke-linecap="round" stroke-linejoin="round"
             aria-hidden="true" focusable="false">
            <path d="M15 5l-7 7 7 7"/>
        </svg>
    </button>

    <button type="button"
            class="landing-button"
            aria-label="Next photo"
            data-next>
        <svg width="20" height="20" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2.5"
             stroke-linecap="round" stroke-linejoin="round"
             aria-hidden="true" focusable="false">
            <path d="M9 5l7 7-7 7"/>
        </svg>
    </button>
</div>
        </section>

    <div class="public-container landing-content">
        <nav class="editorial-links" aria-label="Web development presentation">
            <a class="editorial-card editorial-paper"
               href="{{ asset('presentation/index.html') }}#research"
               target="_blank"
               rel="noopener noreferrer">
                <img src="{{ asset('presentation/images/chapter-1.jpg') }}"
                     alt=""
                     width="100"
                     height="110">

                <div class="editorial-copy">
                    <h2>Research Paper</h2>
                    <p>Read the study behind the UBNHS library system.</p>

                    <span class="editorial-action">
                        Explore research
                        <span class="editorial-arrow" aria-hidden="true">↗</span>
                    </span>
                    <span class="landing-sr-only"> (opens in a new tab)</span>
                </div>
            </a>

            <a class="editorial-card editorial-school"
               href="{{ asset('presentation/index.html') }}#institution"
               target="_blank"
               rel="noopener noreferrer">
                <img src="{{ asset('images/imgcrsl-2.jpg') }}"
                     alt=""
                     width="100"
                     height="110">

                <div class="editorial-copy">
                    <h2>Client Institution</h2>
                    <p>Explore Upper Bicutan National High School and its library.</p>

                    <span class="editorial-action">
                        Explore institution
                        <span class="editorial-arrow" aria-hidden="true">↗</span>
                    </span>
                    <span class="landing-sr-only"> (opens in a new tab)</span>
                </div>
            </a>
        </nav>

        <section class="landing-glass landing-panel" aria-labelledby="featured-title">
            <div class="landing-section-header">
                <div class="landing-heading">
                    <span class="landing-icon" aria-hidden="true">
                        <i class="bi bi-book"></i>
                    </span>

                    <div>
                        <h2 id="featured-title">Featured books</h2>
                        <p>Discover new reads with Google Books.</p>
                    </div>
                </div>

                <button type="button" class="landing-button" data-book-shuffle hidden>
                    <i class="bi bi-shuffle" aria-hidden="true"></i> Shuffle books
                </button>
            </div>

            <p role="status" class="landing-sr-only" data-book-status></p>

            <div class="landing-book-grid" data-book-grid>
                @foreach ($books as [$title, $author, $isbn, $volume])
                    <a class="landing-book"
                       href="https://books.google.com/books?vid=ISBN{{ $isbn }}"
                       @if ($loop->iteration > 5) hidden @endif>
                        <div class="landing-cover">
                            <img src="https://books.google.com/books/content?id={{ $volume }}&amp;printsec=frontcover&amp;img=1&amp;zoom=1"
                                 alt=""
                                 loading="lazy"
                                 decoding="async"
                                 referrerpolicy="no-referrer">
                        </div>

                        <h3>{{ $title }}</h3>
                        <p>{{ $author }}</p>

                        <span class="landing-book-action">
                            View book <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="landing-calendar-row" aria-labelledby="calendar-title">
            <div class="landing-glass landing-panel landing-calendar-intro">
                <div class="landing-heading">
                    <span class="landing-icon" aria-hidden="true">
                        <i class="bi bi-calendar3"></i>
                    </span>

                    <div>
                        <h2 id="calendar-title">Library calendar</h2>
                        <p>No activities to display.</p>
                    </div>
                </div>
            </div>

            <div class="landing-glass landing-panel" data-calendar hidden>
                <div class="landing-month-controls">
                    <button type="button"
                            class="landing-button"
                            aria-label="Previous month"
                            data-month-step="-1">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>

                    <h3 aria-live="polite" data-month></h3>

                    <button type="button"
                            class="landing-button"
                            aria-label="Next month"
                            data-month-step="1">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>

                <table class="landing-calendar" aria-label="Library calendar month">
                    <thead>
                        <tr>
                            @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                                <th scope="col">{{ $day }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </section>

        <section class="landing-glass landing-panel landing-hours" aria-labelledby="hours-title">
            <div class="landing-heading">
                <span class="landing-icon" aria-hidden="true">
                    <i class="bi bi-clock"></i>
                </span>

                <h2 id="hours-title">Library hours</h2>
            </div>

            <p><time datetime="08:00">8:00 AM</time>–<time datetime="17:00">5:00 PM</time></p>
        </section>
    </div>
@endsection