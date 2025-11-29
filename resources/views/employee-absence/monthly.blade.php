@php use Carbon\Carbon; @endphp
<x-layout>
    <x-slot:title>سجل الغياب الشهري</x-slot:title>
    <x-slot:heading>سجل الغياب الشهري للموظفين</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="card mb-4 pb-3">
            <x-page-header title="سجل الغياب الشهري" />

            <x-filters.container action="{{ route('employee-absence.monthly') }}">
                <input type="hidden" name="duration" value="{{ $activeTab }}">
                <div class="col-md-4">
                    <label for="selectpickerBasic" class="form-label">السنة</label>
                    <x-inputs.select name="year" class="form-control-sm">
                        @for ($y = now()->year; $y >= now()->year - 3; $y--)
                            <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </x-inputs.select>
                </div>
            </x-filters.container>
        </div>

        <div class="card nav-align-top mb-4 pt-3">
            <x-tabs.duration :active="$activeTab" route="employee-absence.monthly" :tabs="['صباحي', 'مسائي']" />

            <ul class="nav nav-pills mb-3" role="tablist">
                @foreach ($months as $monthNum => $monthName)
                    <li class="nav-item">
                        <button class="nav-link {{ $monthNum == $currentMonth ? 'active' : '' }}" data-bs-toggle="tab"
                                data-bs-target="#month-{{ $monthNum }}">
                            {{ $monthName }}
                        </button>
                    </li>
                @endforeach
            </ul>

            <div class="tab-content border-0 p-0">
                @foreach ($months as $monthNum => $monthName)
                    @php $daysInMonth = Carbon::create($year, $monthNum)->daysInMonth; @endphp
                    <div class="tab-pane fade {{ $monthNum == $currentMonth ? 'show active' : '' }}"
                         id="month-{{ $monthNum }}">
                        <div class="card">
                            <div class="table-responsive text-nowrap">
                                @if ($employees->isNotEmpty())
                                    <x-tables.simple :rows="$employees" :pagination="false">
                                        <x-slot:thead>
                                            <th>#</th>
                                            <th>الاسم</th>
                                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                                @php $carbonDate = Carbon::create($year, $monthNum, $day); @endphp
                                                <th class="text-center">
                                                    {{ $day }}<br>
                                                    <small class="text-muted">{{ $carbonDate->format('D') }}</small>
                                                </th>
                                            @endfor
                                        </x-slot:thead>

                                        @foreach ($employees as $index => $employee)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $employee->name }}</td>
                                                @for ($day = 1; $day <= $daysInMonth; $day++)
                                                    @php
                                                        $carbonDate = Carbon::create($year, $monthNum, $day);
                                                        $date = $carbonDate->toDateString();
                                                        $record = $employee->absences->firstWhere('date', $date);
                                                    @endphp
                                                    <td class="text-center">
                                                        @if ($carbonDate->isFriday())
                                                            <span class="text-muted">عطلة</span>
                                                        @else
                                                            @if ($record)
                                                                @if ($record->is_present)
                                                                    <span class="text-success">✔</span>
                                                                @else
                                                                    <span class="text-danger">✘</span>
                                                                @endif
                                                            @else
                                                                -
                                                            @endif
                                                        @endif
                                                    </td>
                                                @endfor
                                            </tr>
                                        @endforeach
                                    </x-tables.simple>
                                @else
                                    <div class="alert alert-warning m-4">لا يوجد موظفين في هذه الفترة.</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout>
