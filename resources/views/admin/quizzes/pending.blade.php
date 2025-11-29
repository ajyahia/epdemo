@php use Carbon\Carbon; @endphp
<x-layout>
    <x-slot:title>الكويزات في انتظار الموافقة</x-slot:title>
    <x-slot:heading>الكويزات في انتظار الموافقة</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="card">
            <x-page-header title="الكويزات في انتظار الموافقة" />

            <div class="table-responsive text-nowrap">
                <x-tables.simple :rows="$quizzes" :pagination="false">
                    <x-slot:thead>
                        <th>#</th>
                        <th>الصورة</th>
                        <th>العنوان</th>
                        <th>المعلم</th>
                        <th>النوع</th>
                        <th>الفصل / المجموعة</th>
                        <th>الدرجة النهائية</th>
                        <th>التاريخ</th>
                        <th>الفترة</th>
                        <th>تاريخ الإنشاء</th>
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
                            <td>{{ $quiz->teacher->name ?? '—' }}</td>
                            <td>{{ $quiz->kind }}</td>
                            <td>{{ $quiz->class_name ?? '—' }}</td>
                            <td>{{ $quiz->final_mark }}</td>
                            <td>{{ $quiz->date ? Carbon::parse($quiz->date)->format('Y-m-d') : '—' }}</td>
                            <td>{{ $quiz->duration }}</td>
                            <td>{{ $quiz->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.quizzes.review', $quiz) }}" class="btn btn-sm btn-primary">
                                    <i class="bx bx-search-alt me-1"></i> مراجعة
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center">لا توجد كويزات في انتظار الموافقة</td>
                        </tr>
                    @endforelse
                </x-tables.simple>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $quizzes->links() }}
            </div>
        </div>

        {{-- تنبيهات --}}
        <x-alert-modal name="quiz_approved" message="تم الموافقة على الكويز بنجاح" />
        <x-alert-modal name="quiz_rejected" message="تم رفض الكويز" />
        <x-alert-modal name="error" type="danger" message="حدث خطأ" />
    </div>
</x-layout>

