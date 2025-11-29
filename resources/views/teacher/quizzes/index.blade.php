@php 
use Carbon\Carbon;
$teacher = auth('teacher')->user();
$permissions = $teacher->permissions ?? [];
@endphp
<x-layout>
    <x-slot:title>قائمة الكويزات</x-slot:title>
    <x-slot:heading>قائمة الكويزات</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="nav-align-top mb-4">
            <x-tabs.duration :active="$activeTab" route="teacher.quizzes.index" :tabs="['صباحي', 'مسائي']" />

            <div class="tab-content border-0 p-0">
                <div class="tab-pane fade show active" role="tabpanel">
                    <div class="card">
                        <x-page-header 
                            title="قائمة الكويزات" 
                            :button="($permissions['quiz_create'] ?? false) ? ['text' => '+ إضافة كويز', 'route' => route('teacher.quizzes.create')] : null" 
                        />

                        <x-filters.container action="{{ route('teacher.quizzes.index') }}">
                            <input type="hidden" name="duration" value="{{ $activeTab }}">

                            <div class="col-md-2">
                                <input type="text" name="title" class="form-control form-control-sm"
                                       placeholder="اسم الكويز" value="{{ request('title') }}">
                            </div>
                            <div class="col-md-3">
                                <x-inputs.select name="class_name" class="form-control-sm">
                                    <option value="">-- اختر الفصل / المجموعة --</option>
                                    @foreach(\App\Models\Quiz::where('teacher_id', $teacher->id)->select('class_name')->distinct()->whereNotNull('class_name')->pluck('class_name') as $className)
                                        <option value="{{ $className }}" @selected(request('class_name') == $className)>
                                            {{ $className }}
                                        </option>
                                    @endforeach
                                </x-inputs.select>
                            </div>

                            <div class="col-md-3">
                                <x-inputs.select name="kind" class="form-control-sm">
                                    <option value="">-- اختر النوع --</option>
                                    <option value="أسبوعي" @selected(request('kind') == 'أسبوعي')>أسبوعي</option>
                                    <option value="شهري" @selected(request('kind') == 'شهري')>شهري</option>
                                    <option value="نصف الترم" @selected(request('kind') == 'نصف الترم')>نصف الترم</option>
                                    <option value="نهاية الترم" @selected(request('kind') == 'نهاية الترم')>نهاية الترم</option>
                                    <option value="سنوي" @selected(request('kind') == 'سنوي')>سنوي</option>
                                </x-inputs.select>
                            </div>

                            <div class="col-md-2">
                                <x-inputs.date name="date" id="flatpickr-date"
                                               value="{{ request('date') }}"
                                               placeholder="YYYY-MM-DD"
                                               class="form-control-sm" />
                            </div>
                        </x-filters.container>

                        {{-- جدول الكويزات --}}
                        <div class="table-responsive text-nowrap">
                            <x-tables.simple :rows="$quizzes" :pagination="false">
                                <x-slot:thead>
                                    <th>#</th>
                                    <th>الصورة</th>
                                    <th>العنوان</th>
                                    <th>الوصف</th>
                                    <th>النوع</th>
                                    <th>الفصل / المجموعة</th>
                                    <th>الدرجة النهائية</th>
                                    <th>التاريخ</th>
                                    <th>الفترة</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </x-slot:thead>

                                @forelse ($quizzes as $index => $quiz)
                                    <tr>
                                        <td>{{ $quizzes->firstItem() + $index }}</td>
                                        <td>
                                            @if ($quiz->img)
                                                <img src="{{ asset('storage/' . $quiz->img) }}" alt="Quiz Image"
                                                    width="50" height="50" class="rounded">
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>{{ $quiz->title }}</td>
                                        <td>{{ $quiz->description ?? '-' }}</td>
                                        <td>{{ $quiz->kind }}</td>
                                        <td>{{ $quiz->class_name ?? '—' }}</td>
                                        <td>{{ $quiz->final_mark }}</td>
                                        <td>{{ $quiz->date ? Carbon::parse($quiz->date)->format('Y-m-d') : '—' }}</td>
                                        <td>{{ $quiz->duration }}</td>
                                        <td>
                                            @if($quiz->status === 'pending')
                                                <span class="badge bg-label-warning">في انتظار الموافقة</span>
                                            @elseif($quiz->status === 'approved')
                                                <span class="badge bg-label-success">موافق عليه</span>
                                            @elseif($quiz->status === 'rejected')
                                                <span class="badge bg-label-danger">مرفوض</span>
                                            @else
                                                <span class="badge bg-label-secondary">{{ $quiz->status ?? '—' }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $isPending = $quiz->status === 'pending';
                                                $isRejected = $quiz->status === 'rejected';
                                                $canPerformActions = !$isPending && !$isRejected;
                                                $hasActions = $canPerformActions && (($permissions['grade_view'] ?? false) || 
                                                              ($permissions['quiz_edit'] ?? false) || 
                                                              ($permissions['quiz_delete'] ?? false));
                                            @endphp
                                            @if($hasActions)
                                                <div class="dropdown">
                                                    <button class="btn p-0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        @if($permissions['grade_view'] ?? false)
                                                            <a class="dropdown-item" href="{{ route('teacher.quizzes.grades', $quiz) }}">
                                                                <i class="bx bx-bar-chart-alt-2 me-1"></i> عرض الدرجات
                                                            </a>
                                                        @endif
                                                        @if($permissions['quiz_edit'] ?? false)
                                                            <a class="dropdown-item" href="{{ route('teacher.quizzes.edit', $quiz) }}">
                                                                <i class="bx bx-edit-alt me-1"></i> تعديل
                                                            </a>
                                                        @endif
                                                        @if($permissions['quiz_delete'] ?? false)
                                                            <form method="POST"
                                                                action="{{ route('teacher.quizzes.destroy', $quiz) }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="dropdown-item text-danger"
                                                                    onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                                    <i class="bx bx-trash me-1"></i> حذف
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center">لا توجد كويزات</td>
                                    </tr>
                                @endforelse
                            </x-tables.simple>
                        </div>

                        {{-- Pagination --}}
                        <div class="d-flex justify-content-center mt-3">
                            {{ $quizzes->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- تنبيهات --}}
        <x-alert-modal name="quiz_created" message="تم إضافة الكويز بنجاح" />
        <x-alert-modal name="quiz_updated" message="تم تعديل الكويز بنجاح" />
        <x-alert-modal name="quiz_deleted" message="تم حذف الكويز بنجاح" />
        <x-alert-modal name="quiz_delete_error" type="danger" message="لا يمكن حذف الكويز"
            details="هذا الكويز مرتبط بدرجات أو بيانات أخرى." />

    </div>
</x-layout>

