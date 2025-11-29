@props([
    'months' => [],
    'currentMonth' => '',
    'absences' => collect(),
    'weeklyOffs' => [],
    'specialOffs' => [],
    'dayOffs' => [],
    'offLabel' => 'إجازة',
])

@php
    $absencesByDate = $absences->keyBy('date');
    $normalizedSpecialOffs = collect($specialOffs)
        ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m-d'))
        ->toArray();
@endphp

<ul class="nav nav-pills mb-4">
    @foreach ($months as $key => $name)
        <li class="nav-item">
            <button class="nav-link {{ $key === $currentMonth ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#month-{{ $key }}">
                {{ $name }}
            </button>
        </li>
    @endforeach
</ul>

<div class="tab-content">
    @foreach ($months as $key => $name)
        @php
            [$year, $month] = explode('-', $key);
            $date = \Carbon\Carbon::create($year, $month);
            $daysInMonth = $date->daysInMonth;
            $firstDayIndex = $date->dayOfWeekIso % 7;
            $dayCounter = 1 - $firstDayIndex;
        @endphp

        <div class="tab-pane table-responsive fade {{ $key === $currentMonth ? 'show active' : '' }}"
             id="month-{{ $key }}">
            <h5 class="mb-3">الغياب لشهر {{ $name }}</h5>

            <table class="table table-bordered text-center align-middle">
                <thead>
                <tr>
                    <th>أحد</th>
                    <th>اثنين</th>
                    <th>ثلاثاء</th>
                    <th>أربعاء</th>
                    <th>خميس</th>
                    <th>جمعة</th>
                    <th>سبت</th>
                </tr>
                </thead>
                <tbody>
                @while ($dayCounter <= $daysInMonth)
                    <tr>
                        @for ($i = 0; $i < 7; $i++)
                            @php
                                $currentDate = \Carbon\Carbon::create($year, $month, 1)->addDays($dayCounter - 1);
                                $dateStr = $currentDate->format('Y-m-d');
                                $record = $absencesByDate->get($dateStr);

                                $isWeeklyOff = in_array($i, $weeklyOffs);
                                $isSpecialOff = in_array($dateStr, $normalizedSpecialOffs);
                                $isDayOff = in_array($dayCounter, $dayOffs);
                            @endphp

                            @if ($dayCounter < 1 || $dayCounter > $daysInMonth)
                                <td class="bg-light"></td>
                            @else
                                @if ($isWeeklyOff || $isSpecialOff || $isDayOff)
                                    <td class="bg-light">
                                        <div class="fw-bold">{{ $dayCounter }}</div>
                                        <span class="badge bg-label-warning">{{ $offLabel }}</span>
                                    </td>
                                @else
                                    <td>
                                        <div class="fw-bold">{{ $dayCounter }}</div>
                                        @if ($record)
                                            @if ($record->is_present)
                                                <span class="badge bg-label-success"><i class="fa fa-check"></i></span>
                                            @else
                                                <span class="badge bg-label-danger"><i class="fa fa-times"></i></span>
                                            @endif
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                @endif
                            @endif
                            @php $dayCounter++; @endphp
                        @endfor
                    </tr>
                @endwhile
                </tbody>
            </table>
        </div>
    @endforeach
</div>
