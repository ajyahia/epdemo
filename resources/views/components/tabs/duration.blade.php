@props(['active', 'route', 'tabs' => ['صباحي', 'مسائي', 'archive' => 'الارشيف']])

<ul class="nav nav-pills mb-3 mx-2" role="tablist">
    @foreach ($tabs as $key => $label)
        @php
            $value = is_int($key) ? $label : $key;
            $text = is_int($key) ? $label : $label;
        @endphp
        <li class="nav-item">
            <a href="{{ route($route, ['duration' => $value]) }}"
                class="nav-link {{ $active == $value ? 'active' : '' }}">
                {{ $text }}
            </a>
        </li>
    @endforeach
</ul>
