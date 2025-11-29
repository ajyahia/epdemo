<x-layout>
    <x-slot:title>قائمه المعلمين</x-slot:title>
    <x-slot:heading>معلومات معلمي المؤسسة</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="nav-align-top mb-4">
            <x-tabs.duration :active="$activeTab" route="teachers.index" />

            <div class="tab-content border-0 p-0">
                <div class="tab-pane fade show active" role="tabpanel">
                    <div class="card">
                        <x-page-header title="قائمة المعلمين" :button="['text' => '+ إضافة معلم', 'route' => route('teachers.create')]" />

                        {{-- الفلاتر --}}
                        <x-filters.container action="{{ route('teachers.index') }}">
                            <input type="hidden" name="duration" value="{{ $activeTab }}">

                            <div class="col-md-3">
                                <input type="text" name="q" class="form-control form-control-sm"
                                    placeholder="بحث بالاسم أو رقم التليفون أو العنوان أو الراتب"
                                    value="{{ request('q') }}" list="q-options" />
                                <datalist id="q-options">
                                    @foreach ($allTeachers as $t)
                                        <option value="{{ $t->name }}">
                                        <option value="{{ $t->phone_number }}">
                                        <option value="{{ $t->address }}">
                                        <option value="{{ $t->salary }}">
                                    @endforeach
                                </datalist>
                            </div>

                            <div class="col-md-3">
                                <x-inputs.select name="gender" class="form-control-sm">
                                    <option value="">النوع</option>
                                    <option value="ذكر" @selected(request('gender') == 'ذكر') selected>ذكر</option>
                                    <option value="أنثى" @selected(request('gender') == 'أنثى')>أنثى</option>
                                </x-inputs.select>
                            </div>

                            <div class="col-md-3">
                                <input type="text" name="subject" class="form-control form-control-sm"
                                    placeholder="المادة" value="{{ request('subject') }}" list="subjects-list" />
                                <datalist id="subjects-list">
                                    @foreach ($subjects as $subject)
                                        <option value="{{ $subject }}">
                                    @endforeach
                                </datalist>
                            </div>
                        </x-filters.container>

                        {{-- الجدول --}}
                        <div class="table-responsive text-nowrap">
                            @php
                                $headers = [
                                    'name' => 'الاسم',
                                    'gender' => 'النوع',
                                    'phone_number' => 'رقم التليفون',
                                    'subject' => 'المادة',
                                    'salary' => 'الراتب',
                                ];

                                if ($activeTab === 'archive') {
                                    $headers['archived_at'] = 'تاريخ الأرشفة';
                                }
                            @endphp

                            <x-tables.advanced :headers="$headers" :rows="$teachers" editRoute="teachers.edit"
                                showRoute="teachers.show" deleteRoute="teachers.destroy" :pagination="false"
                                :emptyMessage="'لا يوجد معلمين في هذه الفتره'" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- المودالات --}}
        <x-alert-modal name="teacher_added" message="تم اضافة المعلم بنجاح" />
        <x-alert-modal name="teacher_updated" message="تم تعديل المعلم بنجاح" />
        <x-alert-modal name="teacher_deleted" message="تم حذف المعلم بنجاح" />
        <x-alert-modal name="teacher_delete_error" type="danger" message="لا يمكن حذف المعلم"
            details="المعلم مرتبط ببيانات أخرى." />
    </div>
</x-layout>
