<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;
use App\Support\Like;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookCatalog
{
    public function search(array $filters): LengthAwarePaginator
    {
        return $this->filter(Book::with(['genre', 'authors', 'publishers'])->withCount(['copies' => fn ($copies) => $copies->where('book_status', '!=', 'Lost')]), $filters)
            ->orderBy('book_title')->orderBy('book_id')->paginate(20)->withQueryString();
    }

    public function searchCollection(array $filters, int $perPage = 5): LengthAwarePaginator
    {
        $matches = $this->filter(Book::query(), $filters);

        // Paginate titles first so their physical copies stay on the same page.
        $titles = (clone $matches)
            ->select('book_title', 'isbn')
            ->groupBy('book_title', 'isbn')
            ->orderBy('book_title')
            ->orderBy('isbn')
            ->paginate($perPage)
            ->withQueryString();

        // Keep the same filters when opening a title's copy list.
        foreach ($titles as $title) {
            $copies = (clone $matches)
                ->where('book_title', $title->book_title)
                ->where('isbn', $title->isbn)
                ->orderBy('book_id')
                ->get();

            $title->setRelation('matchingCopies', $copies);
        }

        return $titles;
    }

    public function searchForMembers(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        $availableCopies = 'MAX(CASE WHEN book_status = ? THEN 1 ELSE 0 END)';

        $query = $this->filter(Book::query(), Arr::only($filters, ['title', 'isbn', 'genre_id']))
            ->with(['genre', 'authors'])
            ->select('book_title', 'isbn', 'genre_id')
            ->selectRaw('MIN(book_id) AS book_id, COUNT(CASE WHEN book_status <> ? THEN 1 END) AS copies_count', ['Lost'])
            ->selectRaw("CASE WHEN {$availableCopies} = 1 THEN ? ELSE ? END AS book_status", ['Available', 'Available', 'Unavailable'])
            ->groupBy('book_title', 'isbn', 'genre_id');

        $status = $filters['book_status'] ?? null;
        if (in_array($status, ['Available', 'Unavailable'], true)) {
            $query->havingRaw("{$availableCopies} = ?", ['Available', (int) ($status === 'Available')]);
            unset($filters['book_status']);
        }

        $copyFilters = array_filter(Arr::only($filters, ['author_id', 'qr', 'book_status']));
        if ($copyFilters !== []) {
            // Copy-level matches select an edition without excluding its other copies from availability.
            $matchingIds = $this->filter(Book::query()->select('book_id'), $copyFilters)->toBase();
            $query->havingRaw(
                'MAX(CASE WHEN book_id IN ('.$matchingIds->toSql().') THEN 1 ELSE 0 END) = 1',
                $matchingIds->getBindings(),
            );
        }

        return $query->orderBy('book_title')
            ->orderBy('isbn')
            ->orderBy('genre_id')
            ->paginate($perPage)
            ->withQueryString();
    }

    private function filter(Builder $query, array $filters): Builder
    {
        return $query->when($filters['title'] ?? null, fn ($query, $title) => $query->where('book_title', 'like', Like::contains($title)))
            ->when($filters['isbn'] ?? null, fn ($query, $isbn) => $query->where('isbn', 'like', Like::contains($isbn)))
            ->when($filters['qr'] ?? null, fn ($query, $qr) => $query->where('book_qr_value', 'like', Like::contains($qr)))
            ->when($filters['genre_id'] ?? null, fn ($query, $id) => $query->where('genre_id', $id))
            ->when($filters['author_id'] ?? null, fn ($query, $id) => $query->whereHas('authors', fn ($authors) => $authors->whereKey($id)))
            ->when($filters['book_status'] ?? null, fn ($query, $status) => $query->where('book_status', $status));
    }

    /** @return Collection<int, Book> */
    public function createCopies(array $data, int $copies = 1): Collection
    {
        $payload = Arr::except($data, ['copies']);
        $payload['book_status'] = 'Available';

        return DB::transaction(function () use ($payload, $copies): Collection {
            $created = collect();
            for ($i = 0; $i < $copies; $i++) {
                $created->push($this->save(new Book, $payload));
            }

            return $created;
        });
    }

    public function save(Book $book, array $data, ?User $actor = null): Book
    {
        return retry(5, function () use ($book, $data, $actor): Book {
            return DB::transaction(function () use ($book, $data, $actor): Book {
                if ($book->exists) {
                    $book = Book::lockForUpdate()->findOrFail($book->getKey());
                    if ($data['book_status'] !== 'Damaged' && $book->hasPendingRepair()) {
                        throw ValidationException::withMessages(['book_status' => 'Record the repair outcome before changing this copy status.']);
                    }
                    $hasOpenLoan = $book->hasOpenLoan();
                    if ($data['book_status'] !== 'Borrowed' && $hasOpenLoan) {
                        throw ValidationException::withMessages(['book_status' => 'Resolve the active loan through circulation before changing this status.']);
                    }
                    if ($data['book_status'] === 'Borrowed' && ! $hasOpenLoan) {
                        throw ValidationException::withMessages(['book_status' => 'Use Book Borrowing to check out this copy.']);
                    }
                }

                $previousStatus = $book->book_status;
                $book->fill(Arr::except($data, ['author_ids', 'publisher_ids']))->save();

                if ($actor && $previousStatus !== $book->book_status) {
                    activity('inventory')->causedBy($actor)->performedOn($book)->event('catalog_condition_updated')
                        ->withProperties([
                            'book_qr_value' => $book->book_qr_value,
                            'previous_status' => $previousStatus,
                            'condition' => $book->book_status,
                        ])
                        ->log('Updated a book copy condition in Book Management');
                }
                $book->authors()->sync($data['author_ids'] ?? []);
                $book->publishers()->sync($data['publisher_ids'] ?? []);

                return $book->load(['genre', 'authors', 'publishers']);
            });
        }, 0, function (\Throwable $error) use ($book): bool {
            if (! $book->exists && $error instanceof UniqueConstraintViolationException) {
                $book->book_qr_value = null;

                return true;
            }

            return false;
        });
    }

    public function archive(Book $book): void
    {
        DB::transaction(function () use ($book): void {
            $book = Book::lockForUpdate()->findOrFail($book->getKey());
            if ($book->book_status === 'Borrowed' || $book->hasOpenLoan()) {
                throw ValidationException::withMessages(['book' => 'Resolve the active loan before archiving this copy.']);
            }

            if ($book->hasPendingRepair()) {
                throw ValidationException::withMessages(['book' => 'Record the repair outcome before archiving this copy.']);
            }

            $book->delete();
        });
    }
}