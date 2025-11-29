@props([
    'name' => 'date',
    'placeholder' => 'YYYY-MM-DD',
    'value' => '',
])

@php
    // لو المستخدم حط id في $attributes هنستخدمه، غير كده نحط default flatpickr-date + unique ID
    $inputId = $attributes->get('id') ?? 'flatpickr-date-' . uniqid();
@endphp

<input type="text" name="{{ $name }}" id="{{ $inputId }}" value="{{ old($name, $value) }}"
    placeholder="{{ $placeholder }}" {{ $attributes->merge(['class' => 'form-control']) }} />

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof flatpickr !== 'undefined') {
                flatpickr("#{{ $inputId }}", {
                    dateFormat: "Y-m-d"
                });
            }
        });
    </script>
@endpush
