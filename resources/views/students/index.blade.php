<x-layout>
    <x-slot:title>قائمة الطلاب</x-slot:title>
    <x-slot:heading>معلومات طلاب المؤسسة</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="nav-align-top mb-4">
            <x-tabs.duration :active="$activeTab" route="students.index" />

            <div class="tab-content border-0 p-0">
                <div class="tab-pane fade show active" role="tabpanel">
                    <div class="card">
                        <x-page-header title="قائمة الطلاب" :button="['text' => '+ إضافة طالب', 'route' => route('students.create')]" />
                        <x-filters.container action="{{ route('students.index') }}">
                            <input type="hidden" name="duration" value="{{ $activeTab }}">

                            {{-- الاسم --}}
                            <div class="col-md-2">
                                <input type="text" name="name" class="form-control form-control-sm"
                                       placeholder="الاسم" value="{{ request('name') }}">
                            </div>

                            {{-- السن --}}
                            <div class="col-md-2">
                                <input type="number" name="age" class="form-control form-control-sm" min="1"
                                       placeholder="السن" value="{{ request('age') }}">
                            </div>

                            {{-- الفصل --}}
                            <div class="col-md-2">
                                <x-inputs.select name="academy_class_id" class="form-control-sm">
                                    <option value="">الفصل</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->id }}" @selected(request('academy_class_id') == $class->id)>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </x-inputs.select>
                            </div>

                            {{-- الباص --}}
                            <div class="col-md-2">
                                <x-inputs.select name="bus_id" class="form-control-sm">
                                    <option value="">الباص</option>
                                    @foreach ($buses as $bus)
                                        <option value="{{ $bus->id }}" @selected(request('bus_id') == $bus->id)>
                                            {{ $bus->driver_name ?? 'باص بدون سائق' }}
                                        </option>
                                    @endforeach
                                </x-inputs.select>
                            </div>


                            {{-- النوع --}}
                            <div class="col-md-1">
                                <x-inputs.select name="gender" class="form-control-sm">
                                    <option value="">النوع</option>
                                    <option value="ذكر" @selected(request('gender') == 'ذكر')>ذكر</option>
                                    <option value="أنثى" @selected(request('gender') == 'أنثى')>أنثى</option>
                                </x-inputs.select>
                            </div>

                            {{-- الحالة --}}
                            <div class="col-md-1">
                                <x-inputs.select name="is_eligible" class="form-control-sm">
                                    <option value="">التسجيل الدراسي</option>
                                    <option value="1" @selected(request('is_eligible') == '1')>مؤهل</option>
                                    <option value="0" @selected(request('is_eligible') == '0')>غير مؤهل</option>
                                </x-inputs.select>
                            </div>
                        </x-filters.container>


                        <div class="table-responsive text-nowrap">
                            @php
                            $bus = "bus.driver_name";
                                $headers = [
                                    'name' => 'الاسم',
                                    'gender' => 'النوع',
                                    'age' => 'السن',
                                    'father_phone' => 'رقم ولي الأمر',
                                    'address' => 'العنوان',
                                        'submission_date' => 'تاريخ الالتحاق',
                                    'school_class' => 'الفصل',
                                    'eligible' => 'التسجيل الدراسي',
                                    $bus => 'اسم الباص',
                                ];

                                if ($activeTab === 'archive') {
                                    $headers['archived_at'] = 'تاريخ الأرشفة';
                                    $headers['duration'] = 'الفترة';
                                }
                            @endphp

                            <x-tables.advanced :headers="$headers" :rows="$students" editRoute="students.edit"
                                deleteRoute="students.destroy" showRoute="students.show"  :pagination="false"
                                :emptyMessage="'لا يوجد طلاب في هذه الفتره'" />

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-alert-modal name="student_added" message="تم اضافة الطالب بنجاح" />
        <x-alert-modal name="student_updated" message="تم تعديل الطالب بنجاح" />
        <x-alert-modal name="student_deleted" message="تم حذف الطالب بنجاح" />
        <x-alert-modal name="student_delete_error" type="danger" message="لا يمكن حذف الطالب"
            details="الطالب مرتبط ببيانات أخرى." />
    </div>
</x-layout>
