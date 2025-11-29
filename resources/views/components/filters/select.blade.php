<div class="{{ $col ?? 'col-md-2 col-sm-4' }}">
    <select name="{{ $name }}" class="form-select form-select-sm" {{ $attributes }}>
        <option value="">{{ $placeholder ?? 'اختر' }}</option>
        @foreach ($options as $value => $label)
            <option value="{{ $value }}" {{ request($name) == $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
</div>
