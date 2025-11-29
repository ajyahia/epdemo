@php
$teacher = auth('teacher')->user();
$permissions = $teacher->permissions ?? [];
$canEdit = $permissions['grade_edit'] ?? false;
@endphp
<x-layout>
    <x-slot:title>درجات الكويز: {{ $quiz->title }}</x-slot:title>
    <x-slot:heading>{{ $canEdit ? 'تعديل درجات الطلاب' : 'عرض درجات الطلاب' }} - "{{ $quiz->title }}"</x-slot:heading>

    <div class="container-xxl container-p-y">
        @if($canEdit)
            <form method="POST" action="{{ route('teacher.quizzes.grades.update', $quiz) }}" class="card">
                @csrf
                @method('PUT')

                <div class="card-header d-flex justify-content-end bg-label-secondary">
                    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                </div>

                <div class="card-body">
                    @if ($grades->isEmpty())
                        <div class="alert alert-warning">
                            لا يوجد طلاب مرتبطين بهذا الكويز.
                        </div>
                    @else
                        <div class="table-responsive">
                            <x-tables.simple :rows="$grades" :pagination="false">
                                <x-slot:thead>
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>التقدير</th>
                                    <th>الدرجة</th>
                                </x-slot:thead>

                                @foreach ($grades as $index => $grade)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $grade->student->name }}</td>
                                        <td>
                                            @php
                                                $studentGrade = $grade->mark;
                                                $finalGrade = $quiz->final_mark;
                                                $badgeClass = '';
                                                $badgeText = '';

                                                $percentage = $finalGrade > 0 ? ($studentGrade / $finalGrade) * 100 : 0;

                                                if ($percentage >= 81) {
                                                    $badgeClass = 'bg-label-success';
                                                    $badgeText = 'ممتاز';
                                                } elseif ($percentage >= 71) {
                                                    $badgeClass = 'bg-label-primary';
                                                    $badgeText = 'جيد جدا';
                                                } elseif ($percentage >= 61) {
                                                    $badgeClass = 'bg-label-info';
                                                    $badgeText = 'جيد';
                                                } elseif ($percentage >= 50) {
                                                    $badgeClass = 'bg-label-warning';
                                                    $badgeText = 'مقبول';
                                                } else {
                                                    $badgeClass = 'bg-label-danger';
                                                    $badgeText = 'راسب';
                                                }
                                            @endphp

                                            <span class="badge {{ $badgeClass }}">{{ $badgeText }}</span>
                                        </td>
                                        <td style="width: 150px;">
                                            <input type="number" 
                                                name="grades[{{ $grade->id }}]"
                                                value="{{ old("grades.{$grade->id}", $grade->mark) }}"
                                                class="form-control form-control-sm" 
                                                min="0"
                                                style="width: 100px; min-width:100px; max-width:100px;"
                                                max="{{ $quiz->final_mark }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </x-tables.simple>
                        </div>
                    @endif
                </div>
            </form>
        @else
            {{-- Read-only view (grade_view only) --}}
            <div class="card">
                <div class="card-body">
                    @if ($grades->isEmpty())
                        <div class="alert alert-info">
                            لا يوجد طلاب مرتبطين بهذا الكويز.
                        </div>
                    @else
                        <div class="table-responsive">
                            <x-tables.simple :rows="$grades" :pagination="false">
                                <x-slot:thead>
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>التقدير</th>
                                    <th>الدرجة</th>
                                </x-slot:thead>

                                @foreach ($grades as $index => $grade)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $grade->student->name }}</td>
                                        <td>
                                            @php
                                                $studentGrade = $grade->mark;
                                                $finalGrade = $quiz->final_mark;
                                                $badgeClass = '';
                                                $badgeText = '';

                                                $percentage = $finalGrade > 0 ? ($studentGrade / $finalGrade) * 100 : 0;

                                                if ($percentage >= 81) {
                                                    $badgeClass = 'bg-label-success';
                                                    $badgeText = 'ممتاز';
                                                } elseif ($percentage >= 71) {
                                                    $badgeClass = 'bg-label-primary';
                                                    $badgeText = 'جيد جدا';
                                                } elseif ($percentage >= 61) {
                                                    $badgeClass = 'bg-label-info';
                                                    $badgeText = 'جيد';
                                                } elseif ($percentage >= 50) {
                                                    $badgeClass = 'bg-label-warning';
                                                    $badgeText = 'مقبول';
                                                } else {
                                                    $badgeClass = 'bg-label-danger';
                                                    $badgeText = 'راسب';
                                                }
                                            @endphp

                                            <span class="badge {{ $badgeClass }}">{{ $badgeText }}</span>
                                        </td>
                                        <td>{{ $grade->mark }}</td>
                                    </tr>
                                @endforeach
                            </x-tables.simple>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <x-alert-modal name="success" message="تم تحديث الدرجات بنجاح" />
</x-layout>

