<div class="{{ $col ?? 'col-md-2 col-sm-4' }}">
    <input type="{{ $type ?? 'text' }}" name="{{ $name }}" class="form-control form-control-sm"
        placeholder="{{ $placeholder ?? '' }}" value="{{ old($name, request($name)) }}" {{ $attributes }}>
</div>
