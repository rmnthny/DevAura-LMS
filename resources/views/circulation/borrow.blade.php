@extends('layouts.library')

@section('title', 'Book Borrowing')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/borrowing.css') }}">
@endpush

@section('content')
@php
    $selection = array_filter([
        'member' => $member?->getKey(),
        'copy' => $copy?->getKey(),
        'member_query' => $memberQuery,
        'book_query' => $bookQuery,
    ], static fn ($value) => $value !== null && $value !== '');

    $previous = static fn (string $field) =>
        is_scalar(old($field)) ? old($field) : '';

    $checkoutDate = \App\Support\LibraryClock::now();
    $dueDate = $checkoutDate->copy()->addDays($loanDays);
@endphp

<div class="borrowing-page">
    <header class="borrowing-header">
        <div class="borrowing-heading">
            <div>
                <span class="borrowing-eyebrow">Library circulation</span>
                <h1>Book Borrowing</h1>
                <p>Check out an available book copy to a registered borrower.</p>
            </div>
        </div>
    </header>

    @if ($memberUnavailable || $copyUnavailable)
        <div class="alert alert-warning borrowing-alert" role="alert">
            <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>

            <div>
                @if ($memberUnavailable)
                    <div>The selected member is no longer eligible. Select another member.</div>
                @endif

                @if ($copyUnavailable)
                    <div>The selected copy is no longer available. Select another copy.</div>
                @endif
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger borrowing-alert" role="alert">
            <i class="bi bi-exclamation-circle" aria-hidden="true"></i>

            <div>
                <strong>Unable to complete checkout</strong>

                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="borrowing-grid">
        {{-- Checkout form --}}
        <section class="borrowing-card borrowing-checkout"
                 aria-labelledby="checkout-heading">
            <div class="borrowing-card-heading">
                <div>
                    <h2 id="checkout-heading">Checkout Details</h2>
                    <p>Choose the borrower and the exact copy they are taking.</p>
                </div>
            </div>

            <form action="{{ route('circulation.borrow') }}"
                  method="post"
                  class="borrowing-form"
                  autocomplete="off">
                @csrf

                <input type="hidden"
                       name="request_id"
                       value="{{ $previous('request_id') ?: $checkoutId }}">

                <div class="borrowing-field-block">
                    <div class="borrowing-field-heading">
                        <strong>Select / Search Member</strong>
                    </div>

                    @if ($member)
                        <div class="borrowing-selection">
                            <div class="borrowing-selection-content">
                                <small>Selected member</small>
                                <strong>{{ $member->fullName() }}</strong>
                            </div>

                            <a href="{{ route('circulation.borrow.form', \Illuminate\Support\Arr::except($selection, 'member')) }}">
                                Clear member
                            </a>
                        </div>

                        <input type="hidden"
                               name="borrower_account_id"
                               value="{{ $member->getKey() }}">
                    @else
                        <label for="borrower-identifier" class="form-label">
                            Member name, reference number, or QR code
                        </label>

                        <input id="borrower-identifier"
                               name="borrower_identifier"
                               type="text"
                               class="form-control"
                               value="{{ $memberUnavailable ? '' : $previous('borrower_identifier') }}"
                               placeholder="Enter a name, reference number, or QR"
                               maxlength="50"
                               aria-describedby="borrower-input-guide"
                               required
                               @if ($memberQuery === '' && $bookQuery === '' && !$errors->any()) autofocus @endif>

                        <p id="borrower-input-guide" class="borrowing-field-hint">
                            Scan a member QR, enter their ID, or search by name and choose a match.
                        </p>
                    @endif
                </div>

                <div class="borrowing-field-block">
                    <div class="borrowing-field-heading">
                        <strong>Select / Search Book</strong>
                    </div>

                    @if ($copy)
                        <div class="borrowing-selection">
                            <div class="borrowing-selection-content">
                                <small>Selected copy</small>
                                <strong>{{ $copy->book_title }}</strong>
                                <span>Copy #{{ $copy->getKey() }} · {{ $copy->book_qr_value }}</span>
                            </div>

                            <a href="{{ route('circulation.borrow.form', \Illuminate\Support\Arr::except($selection, 'copy')) }}">
                                Clear copy
                            </a>
                        </div>

                        <input type="hidden"
                               name="book_id"
                               value="{{ $copy->getKey() }}">
                    @else
                        <label for="borrow-qr" class="form-label">
                            Book title, ISBN, or copy QR code
                        </label>

                        <input id="borrow-qr"
                               name="book_qr_value"
                               type="text"
                               class="form-control"
                               value="{{ $copyUnavailable ? '' : $previous('book_qr_value') }}"
                               placeholder="Enter a title, ISBN, or copy QR"
                               maxlength="50"
                               aria-describedby="copy-input-guide"
                               required
                               @if ($member && $memberQuery === '' && $bookQuery === '' && !$errors->any()) autofocus @endif>

                        <p id="copy-input-guide" class="borrowing-field-hint">
                            Scan the QR on the book, or search by title or ISBN and choose the matching copy code.
                        </p>
                    @endif
                </div>

                <div class="borrowing-due">
                    <i class="bi bi-calendar-check" aria-hidden="true"></i>

                    <div>
                        <strong>Borrowing period</strong>
                        <p>
                            Return the book by the end of the day,
                            {{ $loanDays }} calendar {{ $loanDays == 1 ? 'day' : 'days' }}
                            after checkout (Manila time).
                        </p>
                    </div>
                </div>

                <div class="borrowing-submit">
                    <button type="submit" class="btn btn-primary w-100">
                        Check out book
                    </button>
                </div>
            </form>
        </section>

        <div class="borrowing-side">
            {{-- The existing search script also uses this GET form as its endpoint. --}}
            <section class="borrowing-card borrowing-search"
                     aria-labelledby="fallback-search-heading">
                <div class="borrowing-card-heading">
                    <div>
                        <h2 id="fallback-search-heading">Search &amp; Select</h2>
                        <p>Find eligible members and available copies.</p>
                    </div>
                </div>

                <form action="{{ route('circulation.borrow.form') }}"
                      method="get"
                      class="borrowing-search-form">
                    @if ($member)
                        <input type="hidden" name="member" value="{{ $member->getKey() }}">
                    @endif

                    @if ($copy)
                        <input type="hidden" name="copy" value="{{ $copy->getKey() }}">
                    @endif

                    <div>
                        <label for="member-query" class="form-label">
                            Member name or reference number
                        </label>

                        <input id="member-query"
                               name="member_query"
                               class="form-control"
                               placeholder="Search members"
                               value="{{ $memberQuery }}"
                               minlength="2"
                               maxlength="80">
                    </div>

                    <div>
                        <label for="copy-query" class="form-label">
                            Available book title or ISBN
                        </label>

                        <input id="copy-query"
                               name="book_query"
                               class="form-control"
                               placeholder="Search available copies"
                               value="{{ $bookQuery }}"
                               maxlength="80">
                    </div>

                    <button class="btn btn-outline-primary" type="submit">
                        Search
                    </button>
                </form>

                @if ($memberQuery !== '')
                    <div class="borrowing-results">
                        <h3>Matching members</h3>

                        <ul>
                            @forelse ($members as $match)
                                <li>
                                    <a href="{{ route('circulation.borrow.form', [...$selection, 'member' => $match->getKey()]) }}">
                                        <span>
                                            {{ $match->fullName() }}
                                            <small>ID ending {{ substr($match->reference_number, -4) }}</small>
                                        </span>
                                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @empty
                                <li class="borrowing-no-results">No eligible members found.</li>
                            @endforelse
                        </ul>
                    </div>
                @endif

                @if ($bookQuery !== '')
                    <div class="borrowing-results">
                        <h3>Available copies</h3>

                        <ul>
                            @forelse ($books as $match)
                                <li>
                                    <a href="{{ route('circulation.borrow.form', [...$selection, 'copy' => $match->getKey()]) }}">
                                        <span>
                                            {{ $match->book_title }}
                                            <small>
                                                Copy #{{ $match->getKey() }} · {{ $match->book_qr_value }}
                                            </small>
                                        </span>
                                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @empty
                                <li class="borrowing-no-results">No available copies found.</li>
                            @endforelse
                        </ul>
                    </div>
                @endif
            </section>

            {{-- Summary values have stable IDs for live selection updates. --}}
            <section class="borrowing-card borrowing-summary"
                     aria-labelledby="borrower-summary-heading">
                <div class="borrowing-card-heading">
                    <h2 id="borrower-summary-heading">Selected Borrower Details</h2>
                </div>

                <p id="borrower-summary-guide"
                   class="borrowing-field-hint"
                   @if ($member) hidden @endif>
                    Choose a member from the search results to see their details.
                </p>

                <dl id="borrower-summary-fields"
                    class="borrowing-summary-list mb-0"
                    @unless ($member) hidden @endunless>
                    <div class="borrowing-summary-row">
                        <dt>Name</dt>
                        <dd id="borrower-summary-name">{{ $member?->fullName() }}</dd>
                    </div>

                    <div class="borrowing-summary-row">
                        <dt>Member ID</dt>
                        <dd id="borrower-summary-reference">{{ $member?->reference_number }}</dd>
                    </div>
                </dl>
            </section>

            <section class="borrowing-card borrowing-summary"
                     aria-labelledby="copy-summary-heading">
                <div class="borrowing-card-heading">
                    <h2 id="copy-summary-heading">Selected Book Copy Summary</h2>
                </div>

                <p id="copy-summary-guide"
                   class="borrowing-field-hint"
                   @if ($copy) hidden @endif>
                    Choose a copy from the search results to verify its title and QR code.
                </p>

                <dl id="copy-summary-fields"
                    class="borrowing-summary-list mb-0"
                    @unless ($copy) hidden @endunless>
                    <div class="borrowing-summary-row">
                        <dt>Book title</dt>
                        <dd id="copy-summary-title">{{ $copy?->book_title }}</dd>
                    </div>

                    <div class="borrowing-summary-row">
                        <dt>Book copy code</dt>
                        <dd id="copy-summary-code">{{ $copy?->book_qr_value }}</dd>
                    </div>
                </dl>
            </section>

            <section class="borrowing-card borrowing-summary"
                     aria-labelledby="due-summary-heading">
                <div class="borrowing-card-heading">
                    <div>
                        <h2 id="due-summary-heading">Due Date Summary</h2>
                        <p>For a checkout completed today, Manila time.</p>
                    </div>
                </div>

                <dl class="borrowing-summary-list mb-0">
                    <div class="borrowing-summary-row">
                        <dt>Checkout date</dt>
                        <dd>
                            <time datetime="{{ $checkoutDate->toDateString() }}">
                                {{ $checkoutDate->format('M j, Y') }}
                            </time>
                        </dd>
                    </div>

                    <div class="borrowing-summary-row">
                        <dt>Due date</dt>
                        <dd>
                            <strong>
                                <time datetime="{{ $dueDate->toDateString() }}">
                                    {{ $dueDate->format('M j, Y') }}
                                </time>
                            </strong>
                        </dd>
                    </div>

                    <div class="borrowing-summary-row">
                        <dt>Borrowing period</dt>
                        <dd>
                            {{ $loanDays }} calendar {{ $loanDays == 1 ? 'day' : 'days' }}
                        </dd>
                    </div>
                </dl>
            </section>

            <section class="borrowing-card borrowing-guidelines"
                     aria-labelledby="guidelines-heading">
                <div class="borrowing-card-heading">
                    <div>
                        <h2 id="guidelines-heading">Circulation Guidelines</h2>
                        <p>Before completing a checkout</p>
                    </div>
                </div>

                <div class="borrowing-guideline">
                    <span>01</span>
                    <p>Confirm the borrower’s registered library account.</p>
                </div>

                <div class="borrowing-guideline">
                    <span>02</span>
                    <p>Match the selected copy code to the QR on the physical book.</p>
                </div>

                <div class="borrowing-guideline">
                    <span>03</span>
                    <p>Check the due date with the borrower.</p>
                </div>

                <div class="borrowing-guideline">
                    <span>04</span>
                    <p>Select <strong>Check out book</strong> to record the loan.</p>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/borrowing-search.js') }}"></script>
@endpush