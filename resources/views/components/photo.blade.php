@props(['name', 'alt' => ''])
@php
    // الصور الأربع: workshop / chair / table / wood  → ضعها في public/images/NAME.jpg
    $file = public_path("images/{$name}.jpg");
    $src = file_exists($file) ? asset("images/{$name}.jpg") : asset('images/placeholder.svg');
@endphp
<img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" {{ $attributes }}>
