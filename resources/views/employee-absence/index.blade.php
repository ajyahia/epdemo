@php use Carbon\Carbon; @endphp
<x-layout>
    <x-slot:title>تسجيل غياب الموظفين</x-slot:title>
    <x-slot:heading>تسجيل الغياب اليومي للموظفين</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="nav-align-top mb-4">
            <x-tabs.duration :active="$activeTab" route="employee-absence.index" :tabs="['صباحي', 'مسائي']" />

            <div class="tab-content border-0 p-0">
                <div class="tab-pane fade show active" role="tabpanel">
                    <div class="card">
                        <x-page-header title="تسجيل الغياب اليومي" :button="['text' => 'عرض الغياب الشهري', 'route' => route('employee-absence.monthly')]" />

                        <x-filters.container action="{{ route('employee-absence.index') }}">
                            <input type="hidden" name="duration" value="{{ $activeTab }}">
                            <div class="col-md-4">
                                <label for="flatpickr-date" class="form-label">تاريخ الغياب</label>
                                <x-inputs.date name="date" value="{{ $date }}" class="form-control-sm" />
                            </div>
                        </x-filters.container>

                        @if ($employees->isNotEmpty())
                            @php $carbonDate = Carbon::parse($date); @endphp

                            @if ($carbonDate->isFriday())
                                <div class="alert alert-info m-4">اليوم هو يوم الجمعة، وهو يوم عطلة.</div>
                            @else
                                <form method="POST" action="{{ route('employee-absence.store') }}">
                                    @csrf
                                    <input type="hidden" name="date" value="{{ $date }}">

                                    <div class="table-responsive text-nowrap">
                                        <x-tables.simple :rows="$employees" :pagination="false">
                                            <x-slot:thead>
                                                <th>#</th>
                                                <th>اسم الموظف</th>
                                                <th class="text-center">حضور</th>
                                            </x-slot:thead>

                                            @foreach ($employees as $index => $employee)
                                                @php
                                                    $absence = $employee->absences->firstWhere('date', $date);
                                                    $wasPresent = $absence?->is_present ?? false;
                                                @endphp
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $employee->name }}</td>
                                                    <td class="text-center">
                                                        <input type="hidden" name="employees[{{ $employee->id }}][is_present]" value="false">
                                                        <input type="checkbox"
                                                               name="employees[{{ $employee->id }}][is_present]"
                                                               class="form-check-input presence-checkbox"
                                                               value="true"
                                                            {{ $wasPresent ? 'checked' : '' }}>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </x-tables.simple>
                                    </div>

                                    <div class="card-footer d-flex justify-content-between align-items-center">
                                        <div>
                                            ✅ الحضور: <span id="present-count">0</span> |
                                            ❌ الغياب: <span id="absent-count">0</span>
                                        </div>
                                        <button class="btn btn-primary">تسجيل الغياب</button>
                                    </div>
                                </form>
                            @endif
                        @else
                            <div class="alert alert-warning m-4">لا يوجد موظفين في هذه الفترة.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <x-alert-modal name="absence_stored" message="تم تسجيل الغياب بنجاح" />
        <x-alert-modal name="no_changes" message="لم يتم إجراء أي تغييرات لأن الحالات كانت مسجلة مسبقًا." />
    </div>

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
                cb.addEventListener('change', updateCounts);
            });
        });
    </script>
</x-layout>
