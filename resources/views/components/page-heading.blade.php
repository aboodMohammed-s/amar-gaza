@props(['title', 'description', 'eyebrow' => null])
<div class="page-heading">
    <div>
        @if ($eyebrow)<span class="eyebrow">{{ $eyebrow }}</span>@endif
        <h1>{{ $title }}</h1>
        <p>{{ $description }}</p>
    </div>
    {{ $slot }}
</div>
