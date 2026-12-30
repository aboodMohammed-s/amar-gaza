@extends('layouts.app')
@section('title', 'الحرفيون والورش')
@section('description', 'ابحث عن حرفي أو ورشة في غزة حسب التخصص والمنطقة.')

{{-- المتغيرات: $artisans (Collection أو Paginator) — الفلاتر تجي من request('q'), request('craft'), request('area') --}}
@section('content')
<section class="container page-section">
    <x-page-heading eyebrow="أهل الصنعة" title="حرفيون من مجتمعك" description="اختار التخصص والمنطقة، وتعرّف على أهل الخبرة القريبين منك." />

    <form method="GET" action="{{ route('artisans.index') }}" class="filters">
        <label class="field search-field">
            <span>ابحث عن حرفي أو ورشة</span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="اسم الحرفي أو الورشة…">
        </label>
        <x-select label="التخصص" name="craft" :options="array_keys(config('amar.crafts'))" :selected="request('craft')" all autosubmit />
        <x-select label="المنطقة" name="area" :options="config('amar.areas')" :selected="request('area')" all autosubmit />
        <button class="btn" type="submit">بحث</button>
    </form>

    @if (count($artisans))
        <div class="artisan-grid">
            @foreach ($artisans as $artisan)
                <x-artisan-card :artisan="$artisan" />
            @endforeach
        </div>
        @if (method_exists($artisans, 'links'))
            {{ $artisans->withQueryString()->links() }}
        @endif
    @else
        <div class="empty-state">
            <x-icon name="hammer" :size="40" />
            <h2>لسّه بنجمع أهل الصنعة</h2>
            <p>
                @if (request()->hasAny(['q', 'craft', 'area']) && (request('q') || request('craft') || request('area')))
                    ما في حرفيين مطابقين للبحث حالياً. جرّب تغيير الاختيارات.
                @else
                    الحرفيون الحقيقيون بيظهروا هون بعد تسجيلهم. عندك صنعة؟ كون من أول المنضمين.
                @endif
            </p>
            <a href="{{ route('register') }}" class="btn">انضم كحرفي</a>
        </div>
    @endif
</section>
@endsection
