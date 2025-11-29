<x-layout>
    <x-slot:title>قائمة الباصات</x-slot:title>
    <x-slot:heading>معلومات الباصات</x-slot:heading>

    <div class="container-xxl container-p-y">
        {{-- التابات --}}
        <div class="nav-align-top mb-4">
            <x-tabs.duration :active="$activeTab" route="buses.index" />

            <div class="tab-content border-0 p-0">
                <div class="tab-pane fade show active" role="tabpanel">
                    <div class="card">
                        <x-page-header title="قائمة الباصات" :button="['text' => '+ إضافة باص', 'route' => route('buses.create')]" />

                        {{-- بحث --}}
                        <x-filters.container action="{{ route('buses.index') }}" method="GET">
                            <input type="hidden" name="duration" value="{{ $activeTab }}">
                            <div class="col-md-5">

                                <input type="text" name="driver_name" class="form-control form-control-sm"
                                    placeholder="بحث باسم السائق..." value="{{ request('driver_name') }}">
                            </div>
                        </x-filters.container>

                        {{-- الجدول --}}
                        <div class="table-responsive text-nowrap">
                            @php
                                $headers = [
                                    'driver_name' => 'اسم السائق',
                                    'number_of_seats' => 'عدد المقاعد',
                                    'taken_seats' => 'المقاعد المشغولة',
                                    'available_seats' => 'المقاعد المتاحة',
                                ];

                                if ($activeTab === 'archive') {
                                    $headers['archived_at'] = 'تاريخ الأرشفة';
                                }
                            @endphp

                            <x-tables.advanced :headers="$headers" :rows="$buses" editRoute="buses.edit"
                                deleteRoute="buses.destroy" :pagination="false" :emptyMessage="'لا يوجد باصات في هذه الفترة'" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- رسائل التنبيه --}}
        <x-alert-modal name="bus_added" message="تم إضافة الباص بنجاح" />
        <x-alert-modal name="bus_updated" message="تم تعديل بيانات الباص بنجاح" />
        <x-alert-modal name="bus_deleted" message="تم حذف الباص بنجاح" />
        <x-alert-modal name="bus_delete_error" type="danger" message="لا يمكن حذف الباص"
            details="هذا الباص مرتبط بسجلات أخرى ولا يمكن حذفه حالياً." />
    </div>
</x-layout>
