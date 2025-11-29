@php use Carbon\Carbon; @endphp
<x-layout>
    <x-slot:title>مراجعة الكويز: {{ $quiz->title }}</x-slot:title>
    <x-slot:heading>مراجعة الكويز: {{ $quiz->title }}</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-label-secondary">
                        <h5 class="card-title mb-0">تفاصيل الكويز</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">العنوان</label>
                                <div class="form-control-plaintext">{{ $quiz->title }}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">المعلم</label>
                                <div class="form-control-plaintext">{{ $quiz->teacher->name ?? '—' }}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">النوع</label>
                                <div class="form-control-plaintext">{{ $quiz->kind }}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">الفترة</label>
                                <div class="form-control-plaintext">{{ $quiz->duration }}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">الدرجة النهائية</label>
                                <div class="form-control-plaintext">{{ $quiz->final_mark }}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">تاريخ الكويز</label>
                                <div class="form-control-plaintext">{{ $quiz->date ? Carbon::parse($quiz->date)->format('Y-m-d') : '—' }}</div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">الوصف</label>
                                <div class="form-control-plaintext">{{ $quiz->description ?? '—' }}</div>
                            </div>

                            @if($quiz->img)
                            <div class="col-md-12">
                                <label class="form-label fw-bold">الصورة</label>
                                <div>
                                    <img src="{{ asset('storage/' . $quiz->img) }}" alt="Quiz Image" width="200" class="rounded">
                                </div>
                            </div>
                            @endif

                            <div class="col-md-6">
                                <label class="form-label fw-bold">الفصل / المجموعة</label>
                                <div class="form-control-plaintext">{{ $quiz->class_name ?? '—' }}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">نوع الاستهداف</label>
                                <div class="form-control-plaintext">
                                    @if($quiz->target_type === 'class')
                                        فصل
                                    @elseif($quiz->target_type === 'group')
                                        مجموعة طلاب
                                    @elseif($quiz->target_type === 'student')
                                        طالب
                                    @else
                                        —
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">تاريخ الإنشاء</label>
                                <div class="form-control-plaintext">{{ $quiz->created_at->format('Y-m-d H:i:s') }}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">الحالة</label>
                                <div>
                                    <span class="badge bg-label-warning">في انتظار الموافقة</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between gap-3">
                            <form method="POST" action="{{ route('admin.quizzes.approve', $quiz) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg" onclick="return confirm('هل أنت متأكد من الموافقة على هذا الكويز؟')">
                                    <i class="bx bx-check me-1"></i> الموافقة
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.quizzes.reject', $quiz) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-lg" onclick="return confirm('هل أنت متأكد من رفض هذا الكويز؟')">
                                    <i class="bx bx-x me-1"></i> رفض
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>

