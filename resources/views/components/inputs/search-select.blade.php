<select {{ $attributes->merge([
    'class' => 'selectpicker w-100 form-control',
    'data-style' => 'btn-default',
    'data-live-search' => 'true'
]) }}>
    {{ $slot }}
</select>
