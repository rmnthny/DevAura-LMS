@extends('layouts.library')

@section('title', $book->exists ? 'Edit Book' : 'Add Book')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/book-form.css') }}">
@endpush

@section('content')
@php
    $isEditing = $book->exists;

    // On a validation retry, an absent checkbox group means it was cleared.
    $retrying = session()->hasOldInput('book_title');

    $selectedAuthors = (array) old(
        'author_ids',
        $isEditing && !$retrying ? $book->authors->modelKeys() : []
    );

    $selectedPublishers = (array) old(
        'publisher_ids',
        $isEditing && !$retrying ? $book->publishers->modelKeys() : []
    );
@endphp

<section class="book-form-page">
    <header class="book-form-header">
        <div class="book-form-heading">
            <span class="book-form-heading-icon" aria-hidden="true">
                <i class="bi {{ $isEditing ? 'bi-pencil-square' : 'bi-book' }}"></i>
            </span>

            <div>
                <h1>@yield('title')</h1>
                <p>
                    {{ $isEditing
                        ? 'Update the information and classification of this book copy.'
                        : 'Register a book title and physical copies in the library catalog.' }}
                </p>
            </div>
        </div>

        @if ($isEditing && $book->book_qr_value)
            <div class="book-form-header-actions">
                <span class="book-form-qr-label">
                    Copy QR
                    <code>{{ $book->book_qr_value }}</code>
                </span>

                @can('books.qr')
                    <a
                        class="btn btn-outline-secondary"
                        href="{{ route('books.label', $book) }}"
                    >
                        <i class="bi bi-printer" aria-hidden="true"></i>
                        Print QR
                    </a>
                @endcan
            </div>
        @endif
    </header>

    @if ($errors->any())
        <div class="alert alert-danger book-form-alert" role="alert">
            <strong>Please review the following:</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $isEditing ? route('books.update', $book) : route('books.store') }}"
        class="book-editor"
        data-confirm="{{ $isEditing ? 'Update this book?' : 'Register this book and its copies?' }}"
    >
        @csrf

        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="book-editor-grid">
            <section
                class="book-editor-card book-editor-details"
                aria-labelledby="book-details-title"
            >
                <div class="book-editor-card-header">
                    <h2 id="book-details-title">Book information</h2>
                    <p>Enter the title, catalog details, and condition.</p>
                </div>

                <div class="book-editor-fields">
                    <div class="book-editor-field book-title-field">
                        <label class="form-label" for="book_title">
                            Book title <span class="book-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="book_title"
                            name="book_title"
                            class="form-control @error('book_title') is-invalid @enderror"
                            maxlength="255"
                            value="{{ old('book_title', $book->book_title) }}"
                            placeholder="Enter the book title"
                            required
                        >

                        @error('book_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="book-editor-field book-isbn-field">
                        <label class="form-label" for="isbn">ISBN</label>

                        <input
                            type="text"
                            id="isbn"
                            name="isbn"
                            class="form-control @error('isbn') is-invalid @enderror"
                            oninput="this.setCustomValidity(this.value.trim() &amp;&amp; !/^(?:[0-9]{13}|[0-9]{9}[0-9X])$/i.test(this.value.replace(/[\s-]/g, '')) ? 'Enter a valid ISBN-10 or ISBN-13.' : '')"
                            placeholder="978-971-011-123-4"
                            value="{{ old('isbn', $book->isbn) }}"
                            aria-describedby="book-isbn-help"
                        >

                        <div class="form-text" id="book-isbn-help">
                            Optional. Enter ISBN-10 or ISBN-13, with or without hyphens.
                            ISBN-10 may end in X.
                        </div>

                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="book-editor-field">
                        <div class="book-editor-label-row">
                            <label class="form-label" for="genre_id">
                                Genre <span class="book-required">*</span>
                            </label>

                            <a
                                href="{{ route('catalog.index', 'genres') }}"
                                class="book-editor-manage-link"
                            >
                                Manage genres
                            </a>
                        </div>

                        <select
                            id="genre_id"
                            name="genre_id"
                            class="form-select @error('genre_id') is-invalid @enderror"
                            required
                        >
                        <option value="" disabled hidden @selected(blank(old('genre_id', $book->genre_id)))>
                            Choose a genre
                        </option>
                            @foreach ($genres as $genre)
                                <option
                                    value="{{ $genre->getKey() }}"
                                    @selected(old('genre_id', $book->genre_id) == $genre->getKey())
                                >
                                    {{ $genre->genre_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('genre_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if ($isEditing)
                        <div class="book-editor-field">
                            <label class="form-label" for="book_status">
                                Status <span class="book-required">*</span>
                            </label>

                            <select
                                id="book_status"
                                name="book_status"
                                class="form-select @error('book_status') is-invalid @enderror"
                                required
                            >
                                @foreach ($statuses as $status)
                                    <option
                                        value="{{ $status }}"
                                        @selected(old('book_status', $book->book_status) === $status)
                                    >
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>

                            @error('book_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <div class="book-editor-field">
                        <label class="form-label" for="date_published">
                            Publication date
                        </label>

                        <input
                            type="date"
                            id="date_published"
                            name="date_published"
                            class="form-control @error('date_published') is-invalid @enderror"
                            max="{{ \App\Support\LibraryClock::date() }}"
                            value="{{ old('date_published', $book->date_published?->format('Y-m-d')) }}"
                        >

                        @error('date_published')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @unless ($isEditing)
                        <div class="book-editor-field">
                            <label class="form-label" for="copies">
                                Copies <span class="book-required">*</span>
                            </label>

                            <input
                                type="text"
                                id="copies"
                                name="copies"
                                class="form-control @error('copies') is-invalid @enderror"
                                inputmode="numeric"
                                pattern="(?:[1-9]|[1-4][0-9]|50)"
                                maxlength="2"
                                title="Enter a whole number from 1 to 50."
                                value="{{ old('copies', 1) }}"
                                required
                            >

                            @error('copies')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endunless
                </div>
            </section>

            <div class="book-editor-related">
                {{-- Authors --}}
                <fieldset class="book-editor-card book-editor-list-card">
                    <legend class="visually-hidden">Authors</legend>

                    <div class="book-editor-card-header book-editor-list-heading">
                        <div>
                            <h2>Authors</h2>
                            <p id="authors-help">Type a name, then select one or more authors.</p>
                        </div>

                        <a
                            href="{{ route('catalog.index', 'authors') }}"
                            class="book-editor-manage-link"
                        >
                            Manage authors
                        </a>
                    </div>

                    <div class="book-picker">
                        <label class="visually-hidden" for="search-authors">
                            Search and select authors
                        </label>

                        <input
                            type="text"
                            id="search-authors"
                            class="form-select"
                            placeholder="Search and select authors"
                            autocomplete="off"
                            aria-controls="authors-options"
                            aria-describedby="authors-help"
                            data-picker-search
                        >

                        <div
                            id="authors-options"
                            class="book-editor-options d-none"
                            role="group"
                            aria-label="Author choices"
                        >
                            @forelse ($authors as $author)
                                <label
                                    class="book-editor-option"
                                    for="author-{{ $author->getKey() }}"
                                >
                                    <input
                                        type="checkbox"
                                        id="author-{{ $author->getKey() }}"
                                        name="author_ids[]"
                                        value="{{ $author->getKey() }}"
                                        class="form-check-input"
                                        @checked(in_array($author->getKey(), $selectedAuthors))
                                    >
                                    <span>{{ $author->fullName() }}</span>
                                </label>
                            @empty
                                <p class="book-editor-empty-options">
                                    No authors yet. Use Manage authors to add one.
                                </p>
                            @endforelse

                            <p class="book-editor-empty-options d-none" data-no-matches role="status">
                                No matching authors. Try another name.
                            </p>
                        </div>
                    </div>

                    @error('author_ids')
                        <p class="book-editor-error" role="alert">{{ $message }}</p>
                    @enderror

                    @error('author_ids.*')
                        <p class="book-editor-error" role="alert">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Publishers --}}
                <fieldset class="book-editor-card book-editor-list-card">
                    <legend class="visually-hidden">Publishers</legend>

                    <div class="book-editor-card-header book-editor-list-heading">
                        <div>
                            <h2>Publishers</h2>
                            <p id="publishers-help">Type a name, then select one or more publishers.</p>
                        </div>

                        <a
                            href="{{ route('catalog.index', 'publishers') }}"
                            class="book-editor-manage-link"
                        >
                            Manage publishers
                        </a>
                    </div>

                    <div class="book-picker">
                        <label class="visually-hidden" for="search-publishers">
                            Search and select publishers
                        </label>

                        <input
                            type="text"
                            id="search-publishers"
                            class="form-select"
                            placeholder="Search and select publishers"
                            autocomplete="off"
                            aria-controls="publishers-options"
                            aria-describedby="publishers-help"
                            data-picker-search
                        >

                        <div
                            id="publishers-options"
                            class="book-editor-options d-none"
                            role="group"
                            aria-label="Publisher choices"
                        >
                            @forelse ($publishers as $publisher)
                                <label
                                    class="book-editor-option"
                                    for="publisher-{{ $publisher->getKey() }}"
                                >
                                    <input
                                        type="checkbox"
                                        id="publisher-{{ $publisher->getKey() }}"
                                        name="publisher_ids[]"
                                        value="{{ $publisher->getKey() }}"
                                        class="form-check-input"
                                        @checked(in_array($publisher->getKey(), $selectedPublishers))
                                    >
                                    <span>{{ $publisher->publisher_name }}</span>
                                </label>
                            @empty
                                <p class="book-editor-empty-options">
                                    No publishers yet. Use Manage publishers to add one.
                                </p>
                            @endforelse

                            <p class="book-editor-empty-options d-none" data-no-matches role="status">
                                No matching publishers. Try another name.
                            </p>
                        </div>
                    </div>

                    @error('publisher_ids')
                        <p class="book-editor-error" role="alert">{{ $message }}</p>
                    @enderror

                    @error('publisher_ids.*')
                        <p class="book-editor-error" role="alert">{{ $message }}</p>
                    @enderror
                </fieldset>
            </div>
        </div>

        <div class="book-editor-actions">
            <span class="book-editor-actions-note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Required fields are marked with *
            </span>

            <div class="book-editor-buttons">
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg" aria-hidden="true"></i>
                    {{ $isEditing ? 'Update Book' : 'Register Book' }}
                </button>
            </div>
        </div>
    </form>
</section>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.book-picker').forEach(picker => {
        const search = picker.querySelector('[data-picker-search]');
        const list = document.getElementById(search.getAttribute('aria-controls'));
        const options = Array.from(list.querySelectorAll('.book-editor-option'));
        const noMatches = list.querySelector('[data-no-matches]');
        const prompt = search.placeholder;

        function filterOptions() {
            const query = search.value.trim().toLocaleLowerCase();
            let matchCount = 0;

            options.forEach(option => {
                const name = option.textContent.trim().toLocaleLowerCase();
                const matches = name.includes(query);

                option.classList.toggle('d-none', !matches);
                if (matches) matchCount++;
            });

            noMatches.classList.toggle('d-none', options.length === 0 || matchCount > 0);
        }

        function openList() {
            search.placeholder = prompt;
            list.classList.remove('d-none');
            filterOptions();
        }

        function closeList() {
            list.classList.add('d-none');
            search.value = '';

            const selectedNames = options
                .filter(option => option.querySelector('input').checked)
                .map(option => option.querySelector('span').textContent.trim());

            search.placeholder = selectedNames[0] ?? prompt;

            if (selectedNames.length > 1) {
                search.placeholder += ` +${selectedNames.length - 1}`;
            }
        }

        search.addEventListener('focus', openList);
        search.addEventListener('click', openList);
        search.addEventListener('input', openList);

        search.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === 'ArrowDown') {
                event.preventDefault();
                openList();
                list.querySelector('.book-editor-option:not(.d-none) input')?.focus();
            }
        });

        picker.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                event.preventDefault();
                search.focus();
                closeList();
            }
        });

        function closeIfOutside(event) {
            if (!list.classList.contains('d-none') && !picker.contains(event.target)) {
                closeList();
            }
        }

        document.addEventListener('focusin', closeIfOutside);
        document.addEventListener('click', closeIfOutside);

        // Show existing selections on Edit Book and after a validation retry.
        closeList();
    });
</script>
@endpush