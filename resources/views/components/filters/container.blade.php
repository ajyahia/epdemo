<form method="{{ $method ?? 'GET' }}" action="{{ $action ?? '' }}" class="card-body pb-0">
    @csrf
    <div class="row g-3 align-items-end">


        {{ $slot }}

        <div class="col-md-2 d-flex">
            <button type="submit" class="btn btn-sm btn-primary me-2">بحث</button>
            <a href="{{ $action ?? url()->current() }}" class="btn btn-sm btn-secondary">مسح</a>
        </div>

    </div>
</form>
