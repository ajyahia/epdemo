@props([
    'rows' => [],
    'emptyMessage' => 'لا توجد بيانات',
    'pagination' => false,
])

<table class="table table-striped">
    <thead>
        <tr>
            {{ $thead }}
        </tr>
    </thead>
    <tbody>
        {{ $slot }}

        @if (!count($rows))
            <tr>
                <td colspan="100%" class="text-center py-4 fw-bold">
                    {{ $emptyMessage }}
                </td>
            </tr>
        @endif
    </tbody>
</table>

@if ($pagination && method_exists($rows, 'links'))
    <div class="mt-3 d-flex justify-content-center">
        {{ $rows->links('vendor.pagination.default') }}
    </div>
@endif
