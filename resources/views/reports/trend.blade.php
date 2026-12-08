@php
    $isAttendance = $heading === 'Attendance';
    $chartId = \Illuminate\Support\Str::slug($heading) . '-heading';

    $chartIcon = $isAttendance ? 'bi-people' : 'bi-arrow-left-right';
    $chartDescription = $isAttendance
        ? 'Daily recorded library visits'
        : 'Daily book checkouts and returns';

    $scale = 1;
    $chartTotal = 0;

    foreach ($trend as $day) {
        foreach (array_keys($series) as $key) {
            $value = (int) ($day[$key] ?? 0);
            $scale = max($scale, $value);
            $chartTotal += $value;
        }
    }
@endphp

<article class="dashboard-chart-card" aria-labelledby="{{ $chartId }}">
    <header class="dashboard-chart-header">
        <div class="dashboard-chart-heading">
            <span class="dashboard-chart-icon" aria-hidden="true">
                <i class="bi {{ $chartIcon }}"></i>
            </span>

            <div>
                <h3 id="{{ $chartId }}">{{ $heading }} Trends</h3>
                <p>{{ $chartDescription }}</p>
            </div>
        </div>

        <span class="dashboard-chart-period">7 days</span>
    </header>

    <div class="dashboard-chart-overview">
        <div>
            <span class="dashboard-chart-total-label">TOTAL ACTIVITY</span>
            <strong class="dashboard-chart-total">
                {{ number_format($chartTotal) }}
            </strong>
        </div>

        <span class="dashboard-chart-overview-icon" aria-hidden="true">
            <i class="bi bi-graph-up-arrow"></i>
        </span>
    </div>

    <div class="dashboard-chart-legend">
        @foreach ($series as $key => $label)
            <span class="dashboard-legend-item">
                <span
                    class="dashboard-legend-dot dashboard-legend-{{ $key }}"
                    aria-hidden="true"
                ></span>
                {{ $label }}
            </span>
        @endforeach
    </div>

    @if ($isAttendance && count($trend) > 0)
        {{-- Attendance: one point per day, including days with zero visits. --}}
        @php
            $points = [];
            $coordinates = [];
            $intervals = max(1, count($trend) - 1);

            foreach (array_values($trend) as $index => $day) {
                $visits = (int) ($day['visits'] ?? 0);
                $x = 30 + 360 * $index / $intervals;
                $y = 82 - 60 * $visits / $scale;

                $points[] = [$x, $y, $visits, $day['label']];
                $coordinates[] = $x . ',' . $y;
            }
        @endphp

        <svg viewBox="0 0 420 110" width="100%" aria-hidden="true">
            <polyline
                points="{{ implode(' ', $coordinates) }}"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
            />

            @foreach ($points as [$x, $y, $visits, $dayLabel])
                <circle cx="{{ $x }}" cy="{{ $y }}" r="3" fill="currentColor" />

                <text
                    x="{{ $x }}"
                    y="{{ $y - 8 }}"
                    text-anchor="middle"
                    fill="currentColor"
                    font-size="12"
                >{{ $visits }}</text>

                <text
                    x="{{ $x }}"
                    y="104"
                    text-anchor="middle"
                    fill="currentColor"
                    font-size="11"
                >{{ $dayLabel }}</text>
            @endforeach
        </svg>

    @elseif ($heading === 'Circulation' && $chartTotal > 0)
        {{-- Circulation: checkouts and returns share the same vertical scale. --}}
        <div class="circulation-columns" aria-hidden="true">
            @foreach ($trend as $day)
                <div class="circulation-day">
                    <svg viewBox="0 0 58 100" class="circulation-plot">
                        @foreach ($series as $key => $label)
                            @php
                                $value = (int) ($day[$key] ?? 0);
                                $height = 68 * $value / $scale;
                                $x = $loop->first ? 6 : 33;
                                $y = 94 - $height;
                            @endphp

                            <rect
                                class="circulation-bar circulation-bar--{{ $key }}"
                                x="{{ $x }}"
                                y="{{ $y }}"
                                width="18"
                                height="{{ $height }}"
                                rx="3"
                            />

                            <text
                                class="circulation-count"
                                x="{{ $x + 9 }}"
                                y="{{ $y - 5 }}"
                                text-anchor="middle"
                            >{{ $value }}</text>
                        @endforeach
                    </svg>

                    <time class="circulation-date" datetime="{{ $day['date'] }}">
                        {{ $day['label'] }}
                    </time>
                </div>
            @endforeach
        </div>
    @endif

    @if ($chartTotal === 0)
        <p class="dashboard-chart-empty">
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            No recorded activity during this period.
        </p>
    @else
        {{-- Screen readers can read each exact value with its date and series. --}}
        <table class="visually-hidden">
            <caption>{{ $heading }} totals by day</caption>
            <thead>
                <tr>
                    <th scope="col">Date</th>
                    @foreach ($series as $label)
                        <th scope="col">{{ $label }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($trend as $day)
                    <tr>
                        <th scope="row">
                            <time datetime="{{ $day['date'] }}">
                                {{ $day['label'] }}
                            </time>
                        </th>
                        @foreach ($series as $key => $label)
                            <td>{{ number_format((int) ($day[$key] ?? 0)) }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <footer class="dashboard-chart-footer">
        <i class="bi bi-info-circle" aria-hidden="true"></i>
        <span>Counts reflect the library's Manila calendar dates.</span>
    </footer>
</article>