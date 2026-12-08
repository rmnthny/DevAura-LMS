@props(['paginator'])

<label class="d-inline-flex align-items-center gap-2 text-nowrap">
    Rows per page

    <select
        class="form-select form-select-sm w-auto"
        name="per_page"
        form="catalog-filters"
        onchange="this.form.requestSubmit()"
    >
        @foreach([5, 10] as $size)
            <option value="{{ $size }}" @selected($paginator->perPage() === $size)>
                {{ $size }}
            </option>
        @endforeach
    </select>
</label>