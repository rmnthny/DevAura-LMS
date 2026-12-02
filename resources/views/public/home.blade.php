@extends('layouts.public-site', ['activePage' => 'home'])

@section('title', 'Home | UBNHS Library')

@push('public-page-styles')
    <link rel="stylesheet" href="{{ asset('presentation/presentation.css') }}">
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