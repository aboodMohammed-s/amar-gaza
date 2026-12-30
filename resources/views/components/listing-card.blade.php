@props(['item'])
{{-- $item: id, title, area, listing_type (sale|exchange|free), price, photo_url (رابط كامل أو null) --}}
@php $types = config('amar.listing_types'); @endphp
<a href="{{ route('market.show', $item->id) }}" class="listing-card">
    <div class="listing-image">
        @if ($item->photo_url)
            <img src="{{ $item->photo_url }}" alt="{{ $item->title }}" loading="lazy">
        @else
            <x-icon name="armchair" :size="65" />
        @endif
        <span class="listing-tag">{{ $types[$item->listing_type] ?? '' }}</span>
    </div>
    <div class="listing-body">
        <h3>{{ $item->title }}</h3>
        <p><x-icon name="map-pin" :size="14" /> {{ $item->area }}</p>
        <div class="listing-bottom">
            <strong>{{ $item->listing_type === 'sale' ? rtrim(rtrim(number_format($item->price, 2), '0'), '.') . ' شيكل' : ($types[$item->listing_type] ?? '') }}</strong>
            <span>شوف التفاصيل <x-icon name="arrow-left" :size="16" /></span>
        </div>
    </div>
</a>
