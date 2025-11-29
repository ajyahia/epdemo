@props(['href' => null])

<a href="{{ $href ?? url()->previous() }}" class="btn btn-label-primary me-2">
    {{ trim($slot) ?: 'رجوع' }}
</a>
