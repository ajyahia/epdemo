{{-- <x-layout>
    <x-slot:title>عرض تفاصيل الراتب</x-slot:title>
    <x-slot:heading>تفاصيل راتب المعلم</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="card">
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>اسم المعلم:</strong> {{ $salary->teacher->name }}
                    </div>
                    <div class="col-md-3">
                        <strong>السنة:</strong> {{ $salary->year }}
                    </div>
                    <div class="col-md-3">
                        <strong>الشهر:</strong> {{ $salary->month }}
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3">
                        <strong>الراتب الأساسي:</strong> {{ $salary->base_salary }}
                    </div>
                    <div class="col-md-3">
                        <strong>خصم الغياب:</strong> {{ $salary->absence_deduction }}
                    </div>
                    <div class="col-md-3">
                        <strong>المكافأة:</strong> {{ $salary->bonus }}
                    </div>
                    <div class="col-md-3">
                        <strong>الخصومات:</strong> {{ $salary->penalty }}
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3">
                        <strong>السلفة:</strong> {{ $salary->loan }}
                    </div>
                    <div class="col-md-3">
                        <strong>الصافي:</strong> {{ $salary->net_salary }}
                    </div>
                    <div class="col-md-3">
                        <strong>تم الدفع؟</strong> {{ $salary->is_paid ? 'نعم' : 'لا' }}
                    </div>
                    <div class="col-md-3">
                        <strong>تاريخ الدفع:</strong> {{ $salary->paid_at ?? 'لم يتم' }}
                    </div>
                </div>

                @if (count($salary->items))
                    <hr>
                    <h6 class="fw-bold">تفاصيل إضافية:</h6>
                    <ul class="list-group">
                        @foreach ($salary->items as $item)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $item['title'] }}</span>
                                <span>{{ $item['price'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

            </div>
        </div>
    </div>

    <x-alert-modal name="salary_updated" message="تم تعديل بيانات الراتب بنجاح" />
</x-layout> --}}
