<x-layout>
    <x-slot:title>قائمه الموظفين</x-slot:title>
    <x-slot:heading>معلومات موظفي المؤسسة</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="nav-align-top mb-4">
            <x-tabs.duration :active="$activeTab" route="employees.index" />

            <div class="tab-content border-0 p-0">
                <div class="tab-pane fade show active" role="tabpanel">
                    <div class="card">
                        <x-page-header title="قائمة الموظفين" :button="['text' => '+ إضافة موظف', 'route' => route('employees.create')]" />

                        {{-- الفلاتر --}}
                        <x-filters.container action="{{ route('employees.index') }}">
                            <input type="hidden" name="duration" value="{{ $activeTab }}">

                            <div class="col-md-3">
                                <input type="text" name="q" class="form-control form-control-sm"
                                    placeholder="بحث بالاسم أو المسمى الوظيفي أو الرقم أو الراتب"
                                    value="{{ request('q') }}" list="q-options" />
                                <datalist id="q-options">
                                    @foreach ($allEmployees as $e)
                                        <option value="{{ $e->name }}">
                                        <option value="{{ $e->job_title }}">
                                        <option value="{{ $e->phone }}">
                                        <option value="{{ $e->salary }}">
                                    @endforeach
                                </datalist>
                            </div>

                            <div class="col-md-3">
                                <x-inputs.select name="gender" class="form-control-sm">
                                    <option value="">النوع</option>
                                    <option value="ذكر" @selected(request('gender') == 'ذكر')>ذكر</option>
                                    <option value="أنثى" @selected(request('gender') == 'أنثى')>أنثى</option>
                                </x-inputs.select>
                            </div>

                            <div class="col-md-3">
                                <input type="text" name="job_title" class="form-control form-control-sm"
                                    placeholder="المسمى الوظيفي" value="{{ request('job_title') }}"
                                    list="job-title-list" />
                                <datalist id="job-title-list">
                                    @foreach ($jobTitles as $title)
                                        <option value="{{ $title }}">
                                    @endforeach
                                </datalist>
                            </div>
                        </x-filters.container>

                        {{-- الجدول --}}
                        <div class="table-responsive text-nowrap">
                            @php
                                $headers = [
                                    'name' => 'الاسم',
                                    'job_title' => 'المسمى الوظيفي',
                                    'gender' => 'النوع',
                                    'phone' => 'رقم الهاتف',
                                    'salary' => 'الراتب',
                                ];

                                if ($activeTab === 'archive') {
                                    $headers['archived_at'] = 'تاريخ الأرشفة';
                                }
                            @endphp

                            <x-tables.advanced :headers="$headers" :rows="$employees" editRoute="employees.edit"
                                deleteRoute="employees.destroy" :pagination="false" :emptyMessage="'لا يوجد موظفين في هذه الفتره'" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- المودالات --}}
        <x-alert-modal name="employee_added" message="تم اضافة الموظف بنجاح" />
        <x-alert-modal name="employee_updated" message="تم تعديل الموظف بنجاح" />
        <x-alert-modal name="employee_deleted" message="تم حذف الموظف بنجاح" />
        <x-alert-modal name="employee_delete_error" type="danger" message="لا يمكن حذف الموظف"
            details="الموظف مرتبط ببيانات أخرى." />
    </div>
</x-layout>
