@props(['title', 'button' => null])

{{-- رأس الصفحة --}}

<div class="d-flex align-items-center justify-content-between">
    <h5 class="card-header">{{ $title }}</h5>
    @if ($button)
        <a href="{{ $button['route'] }}" class="btn btn-success d-block m-3">
            {{ $button['text'] }}
        </a>
    @endif
</div>
