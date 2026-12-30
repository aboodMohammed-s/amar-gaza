@props(['artisan'])
{{-- $artisan: name, craft, area (من جدول users) --}}
<a href="{{ route('artisans.show', $artisan->id) }}" class="artisan-card">
    <div class="artisan-avatar"><x-icon name="hammer" :size="30" /></div>
    <div>
        <span class="tag">{{ $artisan->craft ?: 'حرفي' }}</span>
        <h3>{{ $artisan->name ?: 'حرفي من مجتمع عمّار' }}</h3>
        <p><x-icon name="map-pin" :size="15" /> {{ $artisan->area ?: 'غزة' }}</p>
        <span class="text-link">عرض الملف <x-icon name="arrow-left" :size="15" /></span>
    </div>
</a>
