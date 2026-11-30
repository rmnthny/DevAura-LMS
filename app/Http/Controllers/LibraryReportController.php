<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Services\LibraryReportExport;
use App\Services\LibraryReports;
use App\Support\LibraryClock;
use App\Support\Rbac;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LibraryReportController extends Controller
{
    private const EXPORT_LIMIT = 1000;

    public function index(Request $request, LibraryReports $reports)
    {
        $today = LibraryClock::now()->toImmutable();
        $type = $request->input('type', 'attendance');
        $inventoryAllowed = $request->user()->hasRole(Rbac::SUPERADMIN) && $request->user()->can('inventory.audit');
        abort_if($type === 'inventory' && ! $inventoryAllowed, 403);

        $filters = $this->filters($request, $today, [
            'type' => ['sometimes', Rule::in(['attendance', 'circulation', 'inventory'])],
            'role' => [Rule::excludeIf($type !== 'attendance'), 'nullable', Rule::in(array_keys(LibraryReports::ATTENDANCE_ROLES))],
            'circulation_activity' => [Rule::excludeIf($type !== 'circulation'), 'sometimes', Rule::in(array_keys(LibraryReports::CIRCULATION_ACTIVITIES))],
            'book_title' => [Rule::excludeIf($type !== 'inventory'), 'nullable', 'string', 'max:255'],
            'genre_id' => [Rule::excludeIf($type !== 'inventory'), 'nullable', 'integer', 'exists:genre,genre_id'],
            'published_on' => [Rule::excludeIf($type !== 'inventory'), 'nullable', 'date_format:Y-m-d'],
            'format' => ['sometimes', Rule::in(['pdf', 'xlsx'])],
        ]);
        $filters['type'] ??= 'attendance';
        if ($type === 'circulation') {
            $filters['circulation_activity'] ??= 'checkout';
        }
        $format = $filters['format'] ?? null;
        unset($filters['format']);
        $types = [
            'attendance' => LibraryReports::TYPES['attendance'],
            'circulation' => LibraryReports::TYPES['circulation'],
        ];
        if ($inventoryAllowed) {
            $types['inventory'] = LibraryReports::TYPES['inventory'];
        }

        return $this->respond($reports, $filters['type'], $filters, $today->toDateString(), $format, $types);
    }

    public function audit(Request $request, LibraryReports $reports)
    {
        $today = LibraryClock::now()->toImmutable();
        $filters = $this->filters($request, $today, [
            'area' => ['nullable', 'string', 'max:80'],
            'event' => ['nullable', 'string', 'max:80'],
            'action' => ['nullable', 'string', 'max:255'],
            'transaction' => ['nullable', 'string', 'max:30'],
            'format' => ['sometimes', Rule::in(['pdf', 'xlsx'])],
        ]);
        $format = $filters['format'] ?? null;
        unset($filters['format']);

        return $this->respond($reports, 'activity', $filters, $today->toDateString(), $format, []);
    }

    private function filters(Request $request, CarbonImmutable $today, array $rules): array
    {
        $request->mergeIfMissing([
            'from' => $today->subDays(29)->toDateString(),
            'through' => $today->toDateString(),
        ]);

        return $request->validate($rules + [
            'from' => ['required', 'date_format:Y-m-d'],
            'through' => ['required', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);
    }

    private function respond(LibraryReports $reports, string $type, array $filters, string $today, ?string $format, array $types)
    {
        [$query, $headings, $map] = $reports->build($type, $filters, $today);
        $title = LibraryReports::TYPES[$type];

        if ($format !== null) {
            $records = $query->limit(self::EXPORT_LIMIT + 1)->get();
            if ($records->count() > self::EXPORT_LIMIT) {
                throw ValidationException::withMessages(['through' => 'Narrow the filters to export at most 1,000 records.']);
            }

            $rows = $records->map($map)->all();

            return resolve(LibraryReportExport::class)
                ->download($type, $format, $headings, $rows, $reports->summary($type, $filters, count($rows)));
        }

        $page = $query->paginate(25)->appends($filters);
        $rows = $page->getCollection()->map($map);
        $summary = $reports->summary($type, $filters, $page->total());
        $activity = $type === 'activity';

        $genres = $type === 'inventory' ? Genre::orderBy('genre_name')->pluck('genre_name', 'genre_id') : [];

        $auditFilterOptions = $activity ? $reports->auditFilterOptions($filters, $today) : [];

        $operationalFilterOptions = $activity ? [] : $reports->operationalFilterOptions($type, $types, collect($genres)->all());

        return view('reports.index', compact(
            'title', 'type', 'types', 'headings', 'rows', 'summary', 'page', 'filters',
            'activity', 'genres', 'auditFilterOptions', 'operationalFilterOptions',
        ));
    }
}
