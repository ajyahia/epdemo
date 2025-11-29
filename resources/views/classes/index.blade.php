<x-layout>
    <x-slot:title>قائمه الفصول</x-slot:title>
    <x-slot:heading>معلومات فصول المؤسسة</x-slot:heading>

    <div class="container-xxl container-p-y">
        {{-- التابات --}}
        <div class="nav-align-top mb-4">
            <x-tabs.duration :active="$activeTab" route="classes.index" />

            <div class="tab-content border-0 p-0">

                <div class="tab-pane fade show active" role="tabpanel">
                    <div class="card">
                        <x-page-header title="قائمة الفصول" :button="['text' => '+ إضافة فصل', 'route' => route('classes.create')]" />



                        {{-- بحث --}}
                        <x-filters.container action="{{ route('classes.index') }}" method="GET">
                            <input type="hidden" name="duration" value="{{ $activeTab }}">
                            <div class="col-md-5">
                                <input type="text" name="name" class="form-control form-control-sm"
                                    placeholder="البحث..." value="{{ request('name') }}">
                            </div>
                            <div class="col-md-5">

                                <x-inputs.select name="class_id" class="form-control-sm">
                                    <option value="">اختر الفصل</option>
                                    @foreach ($allClasses as $class)
                                        <option value="{{ $class->id }}"
                                            {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </x-inputs.select>
                            </div>
                        </x-filters.container>


                        {{-- الجدول --}}
                        <div class="table-responsive text-nowrap">
                            @php
                                $headers = [
                                    'name' => 'اسم الفصل',
                                    'number_of_seats' => 'عدد المقاعد',
                                    'taken_seats' => 'المقاعد المشغولة',
                                    'available_seats' => 'المقاعد المتاحة',
                                ];

                                if ($activeTab === 'archive') {
                                    $headers['archived_at'] = 'تاريخ الأرشفة';
                                }
                            @endphp

                            <x-tables.advanced :headers="$headers" :rows="$classes" editRoute="classes.edit"
                                deleteRoute="classes.destroy" :pagination="false" :emptyMessage="'لا يوجد فصول في هذه الفتره'" />


                        </div>

                    </div>
                </div>
            </div>
        </div>

        <x-alert-modal name="class_added" message="تم اضافة الفصل بنجاح" />
        <x-alert-modal name="class_updated" message="تم تعديل الفصل بنجاح" />
        <x-alert-modal name="class_deleted" message="تم حذف الفصل بنجاح" />
        <x-alert-modal name="class_delete_error" type="danger" message="لا يمكن حذف الفصل"
            details="يوجد طلاب مرتبطين بهذا الفصل." />


    </div>
</x-layout>
