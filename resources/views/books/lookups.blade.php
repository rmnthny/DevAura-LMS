@extends('layouts.library')

@section('title', ucfirst($lookup))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/catalog-directory.css') }}">
@endpush

@section('content')
@php
    $singular = [
        'genres' => 'genre',
        'authors' => 'author',
        'publishers' => 'publisher',
    ][$lookup];

    $canEdit = auth()->user()->can('books.update');
    $canDelete = auth()->user()->can('books.delete');

    [$icon, $description, $label, $example, $guide] = match ($lookup) {
        'genres' => [
            'tags',
            'Organize books by subject.',
            'Genre name',
            'History',
            'Search by subject, such as History or Science.',
        ],
        'authors' => [
            'person',
            'Manage the authors linked to your book records.',
            'Author name',
            'Rizal',
            'Enter a first name or last name.',
        ],
        'publishers' => [
            'building',
            'Manage the publishers linked to your books.',
            'Name or type',
            'Phoenix',
            'Enter a publisher name, Individual, or Organization.',
        ],
    };

    $clearUrl = route('catalog.index', [
        $lookup,
        'per_page' => $records->perPage(),
    ]);
@endphp

<section class="catalog-directory">

    {{-- Page heading and add form --}}
    <header class="directory-bar">
        <div class="directory-heading">
            <span class="directory-heading-icon" aria-hidden="true">
                <i class="bi bi-{{ $icon }}"></i>
            </span>

            <div>
                <h1>{{ ucfirst($lookup) }}</h1>
                <p>{{ $description }}</p>
            </div>
        </div>

        @can('books.manage')
            <button
                class="btn btn-primary"
                type="button"
                onclick="document.getElementById('catalog-new').showModal()"
            >
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                Add {{ $singular }}
            </button>

            <dialog
                id="catalog-new"
                class="directory-dialog"
                aria-labelledby="catalog-new-title"
            >
                <h2 id="catalog-new-title">Add {{ $singular }}</h2>

                <form method="post" action="{{ route('catalog.store', $lookup) }}">
                    @csrf

                    @include('books.lookup-fields', [
                        'item' => null,
                        'prefix' => 'new',
                    ])

                    <div class="directory-actions mt-3">
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            onclick="this.closest('dialog').close()"
                        >
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Add {{ $singular }}
                        </button>
                    </div>
                </form>
            </dialog>
        @endcan
    </header>

    {{-- Shared catalog navigation: Books, Genres, Authors, Publishers --}}
    <x-catalog-nav :active="$lookup" />

    {{-- Search uses the existing GET route and q parameter --}}
    <section class="directory-card directory-filter" aria-labelledby="catalog-filter-title">
        <h2 id="catalog-filter-title">Collection filters</h2>

        <form
            id="catalog-filters"
            method="get"
            action="{{ route('catalog.index', $lookup) }}"
        >
            <label for="catalog-q">{{ $label }}</label>

            <div class="directory-controls">
                <input
                    id="catalog-q"
                    type="search"
                    name="q"
                    class="form-control"
                    value="{{ $search }}"
                    maxlength="255"
                    placeholder="e.g. {{ $example }}"
                    aria-describedby="catalog-guide"
                >

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel" aria-hidden="true"></i>
                    Filter
                </button>

                <a href="{{ $clearUrl }}" class="btn btn-outline-secondary">
                    Clear
                </a>
            </div>

            <p id="catalog-guide">{{ $guide }}</p>
        </form>
    </section>

    {{-- Catalog records --}}
    <section class="directory-card" aria-labelledby="catalog-directory-title">
        <header class="directory-bar">
            <div>
                <h2 id="catalog-directory-title">
                    {{ ucfirst($singular) }} directory
                </h2>

                <p>
                    @if($records->isNotEmpty())
                        Showing {{ $records->firstItem() }}–{{ $records->lastItem() }}
                        of {{ $records->total() }}
                        {{ Str::plural($singular, $records->total()) }}@if($search !== '') matching “{{ $search }}”@endif.
                    @elseif($search !== '')
                        No results for “{{ $search }}”.
                    @else
                        0 results on this page.
                    @endif
                </p>
            </div>

            {{-- This selector submits the catalog-filters form above. --}}
            <x-catalog-page-size :paginator="$records" />
        </header>

        <div class="table-responsive">
            <table class="directory-table">
                <thead>
                    <tr>
                        <th scope="col">{{ ucfirst($singular) }} name</th>

                        @if($lookup === 'publishers')
                            <th scope="col">Publisher type</th>
                        @endif

                        @if($canEdit || $canDelete)
                            <th scope="col" class="text-end">Actions</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($records as $item)
                        @php
                            $name = match ($lookup) {
                                'authors' => $item->fullName(),
                                'publishers' => $item->publisher_name,
                                'genres' => $item->genre_name,
                            };

                            $id = 'catalog-edit-'.$item->getKey();
                        @endphp

                        <tr>
                            <th scope="row">{{ $name }}</th>

                            @if($lookup === 'publishers')
                                <td>{{ $item->publisher_type ?: '—' }}</td>
                            @endif

                            @if($canEdit || $canDelete)
                                <td>
                                    <div class="directory-actions">

                                        {{-- Edit the selected record --}}
                                        @if($canEdit)
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                aria-label="Edit {{ $name }}"
                                                onclick="document.getElementById('{{ $id }}').showModal()"
                                            >
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                                Edit
                                            </button>

                                            <dialog
                                                id="{{ $id }}"
                                                class="directory-dialog"
                                                aria-labelledby="{{ $id }}-title"
                                            >
                                                <h2 id="{{ $id }}-title">
                                                    Edit {{ $singular }}
                                                </h2>

                                                <form
                                                    method="post"
                                                    action="{{ route('catalog.update', [$lookup, $item]) }}"
                                                    data-confirm="Update this catalog entry?"
                                                >
                                                    @csrf
                                                    @method('PUT')

                                                    @include('books.lookup-fields', [
                                                        'item' => $item,
                                                        'prefix' => 'existing-'.$item->getKey(),
                                                    ])

                                                    <div class="directory-actions mt-3">
                                                        <button
                                                            type="button"
                                                            class="btn btn-outline-secondary"
                                                            onclick="this.closest('dialog').close()"
                                                        >
                                                            Cancel
                                                        </button>

                                                        <button type="submit" class="btn btn-primary">
                                                            Update {{ $singular }}
                                                        </button>
                                                    </div>
                                                </form>
                                            </dialog>
                                        @endif

                                        {{-- Delete uses the existing confirmation handler --}}
                                        @if($canDelete)
                                            <form
                                                method="post"
                                                action="{{ route('catalog.destroy', [$lookup, $item]) }}"
                                                data-confirm="Delete {{ $name }}?"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    aria-label="Delete {{ $name }}"
                                                >
                                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                                    Delete
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 1 + (int) ($lookup === 'publishers') + (int) ($canEdit || $canDelete) }}">
                                No matching {{ $lookup }}.

                                @if($search !== '')
                                    <a href="{{ $clearUrl }}" class="ms-1">
                                        Clear filters
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Keep the current search and page size when moving between pages. --}}
        @if($records->hasPages())
            {{ $records->withQueryString()->links('pagination::bootstrap-5') }}
        @endif
    </section>
</section>

{{-- Publisher name validation follows the selected publisher type. --}}
@if($lookup === 'publishers')
    <script>
        (() => {
            const individualPattern = @json(\App\Http\Requests\SaveCatalogLookupRequest::INDIVIDUAL_PUBLISHER_PATTERN);
            const orgPattern = @json(\App\Http\Requests\SaveCatalogLookupRequest::PUBLISHER_PATTERN);

            document.querySelectorAll('[data-publisher-type]').forEach((select) => {
                const input = document.querySelector(
                    `[data-publisher-name="${select.dataset.publisherType}"]`
                );

                if (!input) return;

                const sync = () => {
                    const isIndividual = select.value === 'Individual';

                    input.pattern = isIndividual ? individualPattern : orgPattern;

                    input.placeholder = isIndividual
                        ? 'e.g. Juan M. Dela Cruz'
                        : 'e.g. Rex Book Store, Inc.';

                    input.title = isIndividual
                        ? 'Use letters, spaces, and initials only (e.g. Juan M. Dela Cruz).'
                        : "Use letters, numbers, spaces, and standard punctuation (. , & ' - /).";
                };

                input.addEventListener('input', () => {
                    if (select.value === 'Individual') {
                        input.value = input.value.replace(/[^\p{L}\p{M} .]/gu, '');
                    }
                });

                select.addEventListener('change', sync);
                sync();
            });
        })();
    </script>
@endif

@endsection