<x-layout>
    <x-slot:title>إدارة صلاحيات المعلمين</x-slot:title>
    <x-slot:heading>إدارة صلاحيات المعلمين</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="card">
            <x-page-header title="قائمة المعلمين - إدارة الصلاحيات" />

            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>اسم المستخدم</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse ($teachers as $teacher)
                            <tr>
                                <td>
                                    <strong>{{ $teacher->name }}</strong>
                                </td>
                                <td>
                                    @if ($teacher->username)
                                        <span class="badge bg-label-success">{{ $teacher->username }}</span>
                                    @else
                                        <span class="badge bg-label-secondary">غير محدد</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.permissions.edit', $teacher) }}" class="btn btn-sm btn-primary">
                                        <i class="bx bx-edit"></i> تعديل الصلاحيات
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">لا يوجد معلمين</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- المودالات --}}
        <x-alert-modal name="permissions_updated" message="تم تحديث الصلاحيات بنجاح" />
    </div>
</x-layout>

