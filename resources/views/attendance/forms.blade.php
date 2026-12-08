<div class="row g-3 attendance-form-grid">

    <!-- REGISTERED LIBRARY MEMBER -->
    <div class="col-md-6">
        <form
            method="post"
            action="{{ $actionUrl }}"
            class="card card-body h-100 attendance-member-form"
            autocomplete="off"
        >
            @csrf

            <input type="hidden" name="type" value="account">

            <h2 class="h5">
                {{ request()->routeIs('kiosk.*') ? 'Library member' : 'Registered account' }}
            </h2>

            <div class="attendance-member-field">
                <label class="form-label" for="attendance-code">
                    QR code value or reference ID
                </label>

                <input
                    id="attendance-code"
                    type="text"
                    name="identifier"
                    class="form-control"
                    placeholder="e.g. UBNHS-2026-0001 or 123456789012"
                    title="Enter a student LRN, employee number, or registered member QR value."
                    pattern="[0-9]{7}|[0-9]{12}|UBNHS-[0-9]{4}-[0-9]{4,}|[A-F0-9]{8}-(?:[A-F0-9]{4}-){3}[A-F0-9]{12}"
                    oninput="this.value = this.value.trim().toUpperCase()"
                    maxlength="50"
                    autocomplete="off"
                    required
                >

                @error('identifier')
                    <span class="text-danger small d-block" role="alert">{{ $message }}</span>
                @enderror
            </div>

            <div class="d-flex gap-2 mt-auto attendance-member-actions">
                <button
                    type="submit"
                    class="btn btn-primary"
                    name="action"
                    value="in"
                >
                    Time In
                </button>

                <button
                    type="submit"
                    class="btn btn-outline-primary"
                    name="action"
                    value="out"
                >
                    Time Out
                </button>
            </div>
        </form>
    </div>

    <!-- WALK-IN VISITOR -->
    <div class="col-md-6">
        <section class="card card-body h-100 attendance-visitor-card">
            <h2 class="h5">Walk-in visitor</h2>

            <!-- VISITOR TIME IN -->
            <details
                class="attendance-visitor-details"
                @if($errors->any() && old('type') === 'visitor' && old('action') === 'in') open @endif
            >
                <summary>
                    <span>Time In</span>
                </summary>

                <form
                    method="post"
                    action="{{ $actionUrl }}"
                    class="attendance-visitor-form"
                    autocomplete="off"
                >
                    @csrf

                    <input type="hidden" name="type" value="visitor">
                    <input type="hidden" name="action" value="in">

                    <label for="visitor-last-name">
                        Last name
                        <input
                            id="visitor-last-name"
                            name="last_name"
                            class="form-control"
                            placeholder="e.g. Dela Cruz"
                            pattern="{{ \App\Support\MemberFieldRules::NAME_PATTERN }}"
                            maxlength="50"
                            required
                        >

                        @error('last_name')
                            <span class="text-danger small d-block" role="alert">{{ $message }}</span>
                        @enderror
                    </label>

                    <label for="visitor-first-name">
                        First name
                        <input
                            id="visitor-first-name"
                            name="first_name"
                            class="form-control"
                            placeholder="e.g. Juan"
                            pattern="{{ \App\Support\MemberFieldRules::NAME_PATTERN }}"
                            maxlength="50"
                            required
                        >

                        @error('first_name')
                            <span class="text-danger small d-block" role="alert">{{ $message }}</span>
                        @enderror
                    </label>

                    <label for="visitor-middle-initial">
                        Middle initial (optional)
                        <input
                            id="visitor-middle-initial"
                            name="middle_initial"
                            class="form-control"
                            placeholder="e.g. M."
                            pattern="{{ \App\Support\MemberFieldRules::INITIAL_PATTERN }}"
                            maxlength="5"
                        >

                        @error('middle_initial')
                            <span class="text-danger small d-block" role="alert">{{ $message }}</span>
                        @enderror
                    </label>

                    <label for="visitor-checkin-email">
                        Email
                        <input
                            id="visitor-checkin-email"
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="e.g. juan@example.com"
                            maxlength="254"
                            required
                        >

                        @if(old('type') === 'visitor' && old('action') === 'in')
                            @error('email')
                                <span class="text-danger small d-block" role="alert">{{ $message }}</span>
                            @enderror
                        @endif
                    </label>

                    <label class="attendance-purpose-field" for="visitor-purpose">
    Purpose of visit

    @php
        $purposes = [
            'Reading',
            'Borrowing',
            'Returning books',
            'Research',
            'Studying',
        ];
    @endphp

    <input
        id="visitor-purpose"
        name="visit_purpose"
        class="form-control"
        list="visitor-purposes"
        placeholder="Search or choose a purpose"
        pattern="{{ implode('|', $purposes) }}"
        title="Choose one of the five listed purposes."
        maxlength="255"
        required
    >

    <datalist id="visitor-purposes">
        @foreach($purposes as $purpose)
            <option value="{{ $purpose }}"></option>
        @endforeach
    </datalist>

    @error('visit_purpose')
        <span class="text-danger small d-block" role="alert">
            {{ $message }}
        </span>
    @enderror
</label>

                    <div class="attendance-visitor-submit">
                        <button type="submit" class="btn btn-primary">
                            Time In
                        </button>
                    </div>
                </form>
            </details>

            <!-- VISITOR TIME OUT -->
            <details
                class="attendance-visitor-details mt-2"
                @if($errors->any() && old('type') === 'visitor' && old('action') === 'out') open @endif
            >
                <summary>
                    <span>Time Out</span>
                </summary>

                <form
                    method="post"
                    action="{{ $actionUrl }}"
                    class="attendance-visitor-form attendance-visitor-checkout"
                    autocomplete="off"
                >
                    @csrf

                    <input type="hidden" name="type" value="visitor">
                    <input type="hidden" name="action" value="out">

                    <label for="visitor-checkout-email">
                        Email used to time in
                        <input
                            id="visitor-checkout-email"
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="e.g. juan@example.com"
                            maxlength="254"
                            required
                        >

                        @if(old('type') === 'visitor' && old('action') === 'out')
                            @error('email')
                                <span class="text-danger small d-block" role="alert">{{ $message }}</span>
                            @enderror
                        @endif
                    </label>

                    <div class="attendance-visitor-submit">
                        <button type="submit" class="btn btn-outline-primary">
                            Time Out
                        </button>
                    </div>
                </form>
            </details>
        </section>
    </div>
</div>