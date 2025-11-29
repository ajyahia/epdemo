@php
    use Illuminate\Support\Str;
@endphp

@props([
    'headers' => [], // ['key' => 'label']
    'rows' => [],
    'primaryKey' => 'id',
    'editRoute' => null,
    'deleteRoute' => null,
    'showRoute' => null,
    'extraActions' => [], // [['label' => 'أرشفة', 'icon' => 'bx-archive', 'route' => 'archive.route']]
    'emptyMessage' => 'لا توجد بيانات',
    'pagination' => false,
])

<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            @foreach ($headers as $key => $label)
                <th>{{ $label }}</th>
            @endforeach
            <th>إجراءات</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rows as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                @foreach ($headers as $key => $label)
                    <td>
                        @if ($key === 'name')
                            @if (isset($row->img) && $row->img)
                                <img src="{{ asset('storage/' . $row->img) }}" alt="{{ $row->name }}"
                                     class="avatar avatar-x pull-up rounded-circle" width="32" height="32">
                                <span class="fw-medium ms-1">{{ $row->name }}</span>
                            @else
                                <span class="fw-medium">{{ $row->name }}</span>
                            @endif
                        @elseif (view()->exists("components.table.cells.{$key}"))
                            <x-dynamic-component :component="'table.cells.' . $key"
                                                 :value="Str::contains($key, '.') ? data_get($row, $key) : $row->$key"
                                                 :row="$row" />
                        @else
                            {{ Str::contains($key, '.') ? data_get($row, $key) : $row->$key }}
                        @endif
                    </td>
                @endforeach

                <td>
                    <div class="dropdown">
                        <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu">
                            @if ($showRoute)
                                <a class="dropdown-item" href="{{ route($showRoute, $row->$primaryKey) }}">
                                    <i class="bx bx-show"></i> عرض
                                </a>
                            @endif
                            @if ($editRoute)
                                <a class="dropdown-item" href="{{ route($editRoute, $row->$primaryKey) }}">
                                    <i class="bx bx-edit-alt"></i> تعديل
                                </a>
                            @endif
                            @foreach ($extraActions as $action)
                                <a class="dropdown-item" href="{{ route($action['route'], $row->$primaryKey) }}">
                                    <i class="bx {{ $action['icon'] }}"></i> {{ $action['label'] }}
                                </a>
                            @endforeach
                            @if ($deleteRoute)
                                <form action="{{ route($deleteRoute, $row->$primaryKey) }}" method="POST"
                                    onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="dropdown-item text-danger">
                                        <i class="bx bx-trash"></i> حذف
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ count($headers) + 2 }}" class="text-center py-4 fw-bold">
                    {{ $emptyMessage }}
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@if ($pagination && method_exists($rows, 'links'))
    <div class="mt-3 d-flex justify-content-center">
        {{ $rows->links('vendor.pagination.default') }}
    </div>
@endif

{{-- <x-tables.advanced
    :headers="[
        'name' => 'اسم الفصل',
        'number_of_seats' => 'عدد المقاعد',
        'taken_seats' => 'المقاعد المشغولة',
        'available_seats' => 'المقاعد المتاحة',
    ]"
    :rows="$classes"
    editRoute="classes.edit"
    deleteRoute="classes.destroy"
    :extraActions="[
        [
            'label' => 'عرض',
            'icon' => 'bx bx-show',
            'route' => fn($row) => route('classes.show', $row->id),
            'class' => 'text-info'
        ],
        [
            'label' => 'طباعة',
            'icon' => 'bx bx-printer',
            'route' => fn($row) => route('classes.print', $row->id),
            'class' => 'text-primary'
        ]
    ]"
    :pagination="true"
/> --}}
