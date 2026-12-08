@props(['routeName', 'icon', 'label', 'value', 'description'])
<a class="metric surface" href="{{ route($routeName) }}">
    <div class="metric-top">
        <span class="metric-icon"><x-icon :name="$icon" /></span>
        <x-icon name="diagonal" />
    </div>
    <span class="metric-label">{{ $label }}</span>
    <strong class="metric-value">{{ number_format($value, 0, ',', '.') }}</strong>
    <span class="metric-description">{{ $description }}</span>
</a>
