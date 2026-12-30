@php
    $crafts = config('amar.crafts');
    $icons = config('amar.craft_icons');
    $i = 0;
@endphp
<div class="craft-grid">
    @foreach ($crafts as $craft => $desc)
        <a href="{{ route('artisans.index', ['craft' => $craft]) }}" class="craft-card craft-{{ $i }}">
            <span class="craft-icon"><x-icon :name="$icons[$i] ?? 'hammer'" :size="28" :stroke="1.6" /></span>
            <strong>{{ $craft }}</strong>
            <span>{{ $desc }}</span>
            <x-icon name="arrow-left" :size="18" />
        </a>
        @php $i++; @endphp
    @endforeach
</div>
