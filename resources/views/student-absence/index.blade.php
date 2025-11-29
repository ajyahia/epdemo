@php use Carbon\Carbon; @endphp
<x-layout>
    <x-slot:title>تسجيل الغياب</x-slot:title>
    <x-slot:heading>تسجيل الغياب اليومي للطلاب</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="nav-align-top mb-4">
            <x-tabs.duration :active="$activeTab" route="student-absence.index" :tabs="['صباحي', 'مسائي']" />

            <div class="tab-content border-0 p-0">
                <div class="tab-pane fade show active" role="tabpanel">
                    <div class="card">
                        {{-- رأس الصفحة --}}
                        @php
                            $monthlyUrl = route(
                                'student-absence.monthly',
                                array_filter([
                                    'class_id' => $selectedClassId,
                                    'year' => Carbon::parse($date)->year ?? now()->year,
                                ]),
                            );
                        @endphp
                        <x-page-header
                            :title="'تسجيل الغياب اليومي' . (isset($selectedClassId) && $selectedClassId && $selectedClassId !== '__present__' && $selectedClassId !== '__absent__'
        ? ' - ' . optional($classes[$activeTab]->firstWhere('id', $selectedClassId))->name
        : '')"
                            :button="['text' => 'عرض الغياب الشهري', 'route' => route('student-absence.monthly')]"
                        />

                        {{-- الفلاتر --}}
                        <x-filters.container action="{{ route('student-absence.index') }}">
                            <input type="hidden" name="duration" value="{{ $activeTab }}">

                            <div class="col-md-4">
                                <x-inputs.search-select name="class_id" class="form-control-sm">
                                    <option value="">اختر الفصل</option>

                                    {{-- اختيارات عامة لليوم المحدد --}}
                                    <option value="__present__" {{ $selectedClassId === '__present__' ? 'selected' : '' }}>
                                        عرض كل الطلاب الحاضرين (اليوم)
                                    </option>
                                    <option value="__absent__" {{ $selectedClassId === '__absent__' ? 'selected' : '' }}>
                                        عرض كل الطلاب الغائبين (اليوم)
                                    </option>
                                    <option value="" disabled>──────────</option>

                                    @php
                                        $attendedSet = collect($classesWithAttendance ?? []);
                                    @endphp

                                    @foreach ($classes[$activeTab] ?? [] as $class)
                                        @php $hasAttendance = $attendedSet->contains($class->id); @endphp
                                        <option value="{{ $class->id }}" {{ $selectedClassId == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }} {{ $hasAttendance ? '✅' : '❌' }}
                                        </option>
                                    @endforeach
                                </x-inputs.search-select>
                            </div>


                            <div class="col-md-4">
                                <x-inputs.date name="date" id="flatpickr-date" value="{{ $date }}"
                                               placeholder="YYYY-MM-DD" class="form-control-sm" />
                            </div>
                        </x-filters.container>

                        {{-- عرض الطلاب وتسجيل الغياب --}}
                        {{-- عرض الطلاب وتسجيل الغياب --}}
                        @if ($students->isNotEmpty())
                            <form method="POST" action="{{ route('student-absence.store') }}">
                                @csrf
                                <input type="hidden" name="date" value="{{ $date }}">
                                <div class="table-responsive text-nowrap">
                                    <x-tables.simple :rows="$students" :pagination="false">
                                        <x-slot:thead>
                                            <th>#</th>
                                            <th>اسم الطالب</th>
                                            <th class="text-center">حضور</th>
                                        </x-slot:thead>

                                        @foreach ($students as $index => $student)
                                            @php
                                                $absence = $student->absences->firstWhere('date', $date);
                                                $wasPresent = $absence?->is_present ?? false;
                                            @endphp
                                            <tr class="student-row {{ $wasPresent ? 'present' : 'absent' }}">
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $student->name }}</td>
                                                <td class="text-center">
                                                    <input type="hidden"
                                                           name="students[{{ $student->id }}][is_present]"
                                                           value="false">
                                                    <input type="checkbox"
                                                           name="students[{{ $student->id }}][is_present]"
                                                           class="form-check-input presence-checkbox"
                                                           value="true"
                                                        {{ $wasPresent ? 'checked' : '' }}>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </x-tables.simple>
                                </div>

                                <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
                                    <div class="btn-group d-flex flex-wrap gap-1" role="group">
                                        <button type="button" class="btn ms-2 btn-success filter-btn rounded" data-filter="present">
                                            الحضور:
                                            <span id="present-count">0</span>
                                        </button>
                                        <button type="button" class="btn ms-2 btn-danger filter-btn rounded" data-filter="absent">
                                            الغياب:
                                            <span id="absent-count">0</span>
                                        </button>
                                        <button type="button" class="btn ms-2 btn-secondary filter-btn rounded" data-filter="all">
                                            عرض الكل
                                        </button>
                                    </div>
                                    <button class="btn btn-primary mt-1 mt-sm-0">تسجيل الغياب</button>
                                </div>

                            </form>
                        @else
                            @php
                                $carbonDate = Carbon::parse($date);
                            @endphp
                            @if ($carbonDate->isFriday())
                                <div class="alert alert-info m-4">اليوم هو يوم الجمعة، وهو يوم عطلة.</div>
                            @else
                                <div class="alert alert-warning m-4">لا يوجد طلاب في الفصل المحدد.</div>
                            @endif
                        @endif

                    </div>
                </div>
            </div>
        </div>

        {{-- التنبيهات --}}
        <x-alert-modal name="absence_stored" message="تم تسجيل الغياب بنجاح" />
        <x-alert-modal name="no_changes" message="لم يتم إجراء أي تغييرات لأن الحالات كانت مسجلة مسبقًا." />
        <x-alert-modal name="already_taken" message="تم تسجيل الغياب مسبقًا لهذا الفصل في هذا اليوم." />
    </div>

    @if ($alreadyTaken ?? false)
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const modal = new bootstrap.Modal(document.getElementById('already_taken'));
                modal.show();
            });
        </script>
    @endif

    {{-- JavaScript لعدّ الحضور والغياب + الفلترة --}}
    <script>
        function updateCounts() {
            const checkboxes = document.querySelectorAll('.presence-checkbox');
            let present = 0, absent = 0;
            checkboxes.forEach(cb => cb.checked ? present++ : absent++);
            document.getElementById('present-count').textContent = present;
            document.getElementById('absent-count').textContent = absent;
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateCounts();

            document.querySelectorAll('.presence-checkbox').forEach(cb => {
                cb.addEventListener('change', () => {
                    const row = cb.closest('tr');
                    if (cb.checked) {
                        row.classList.add('present');
                        row.classList.remove('absent');
                    } else {
                        row.classList.add('absent');
                        row.classList.remove('present');
                    }
                    updateCounts();
                });
            });

            const filterButtons = document.querySelectorAll('.filter-btn');
            const rows = document.querySelectorAll('.student-row');

            filterButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const filter = btn.dataset.filter;

                    rows.forEach(row => {
                        row.style.display = 'table-row';
                        if (filter === 'present' && !row.classList.contains('present')) {
                            row.style.display = 'none';
                        }
                        if (filter === 'absent' && !row.classList.contains('absent')) {
                            row.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
</x-layout>
