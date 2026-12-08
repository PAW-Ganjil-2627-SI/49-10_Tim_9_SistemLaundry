@props(['routeName', 'icon', 'label', 'active'])
<a href="{{ route($routeName) }}" @class(['nav-link', 'is-active' => request()->routeIs($active)])
   @if(request()->routeIs($active)) aria-current="page" @endif>
    <x-icon :name="$icon" />
    <span>{{ $label }}</span>
</a>
