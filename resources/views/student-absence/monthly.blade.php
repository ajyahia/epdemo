<x-layout>
    <x-slot:title>سجل الغياب الشهري</x-slot:title>
    <x-slot:heading>سجل الغياب الشهري للطلاب</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="card mb-4 pb-3">
            {{-- رأس الصفحة --}}
            <x-page-header
                :title="'سجل الغياب الشهري' . ($selectedClass ? ' - ' . $selectedClass->name : '')"
            />


            {{-- الفلاتر --}}
            <x-filters.container action="{{ route('student-absence.monthly') }}">
                <div class="col-md-4">
                    <label class="form-label">السنة</label>
                    <x-inputs.select name="year" class="form-control-sm">
                        @for ($y = now()->year; $y >= now()->year - 3; $y--)
                            <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </x-inputs.select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">الفصل</label>
                    <x-inputs.search-select name="class_id" class="form-control-sm">
                        <option value="">اختر الفصل الدراسي</option>

                        <optgroup label="صباحي">
                            @foreach ($classes->where('duration', 'صباحي') as $class)
                                <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </optgroup>

                        <optgroup label="مسائي">
                            @foreach ($classes->where('duration', 'مسائي') as $class)
                                <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    </x-inputs.search-select>
                </div>
            </x-filters.container>
        </div>

        {{-- التاب الخاص بالأشهر --}}
        <div class="card nav-align-top mb-4 pt-3">
            <ul class="nav nav-pills mb-3" role="tablist">
                @foreach ($months as $monthNum => $monthName)
                    <li class="nav-item">
                        <button class="nav-link {{ $monthNum == $currentMonth ? 'active' : '' }}"
                                data-bs-toggle="tab"
                                data-bs-target="#month-{{ $monthNum }}">
                            {{ $monthName }}
                        </button>
                    </li>
                @endforeach
            </ul>

            {{-- محتوى كل شهر --}}
            <div class="tab-content border-0 p-0">
                @foreach ($months as $monthNum => $monthName)
                    @php
                        $daysInMonth = \Carbon\Carbon::create($year, $monthNum)->daysInMonth;
                    @endphp

                    <div class="tab-pane fade {{ $monthNum == $currentMonth ? 'show active' : '' }}"
                         id="month-{{ $monthNum }}">
                        <div class="card">
                            <div class="table-responsive text-nowrap">
                                <x-tables.simple :rows="$students" :pagination="false">
                                    <x-slot:thead>
                                        <th>#</th>
                                        <th>الاسم</th>
                                        @for ($day = 1; $day <= $daysInMonth; $day++)
                                            @php
                                                $carbonDate = \Carbon\Carbon::create($year, $monthNum, $day);
                                            @endphp
                                            <th class="text-center">
                                                {{ $day }}<br>
                                                <small class="text-muted">{{ $carbonDate->format('D') }}</small>
                                            </th>
                                        @endfor
                                    </x-slot:thead>

                                    @foreach ($students as $index => $student)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $student->name }}</td>
                                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                                @php
                                                    $carbonDate = \Carbon\Carbon::create($year, $monthNum, $day);
                                                    $date = $carbonDate->toDateString();
                                                    $record = $student->absences->firstWhere('date', $date);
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
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout>
