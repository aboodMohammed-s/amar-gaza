@extends('layouts.app')
@section('title', 'سوق إعادة الاستخدام')
@section('description', 'تصفّح أثاثاً ومواد للبيع أو التبادل في غزة وأعطِ الأغراض فرصة جديدة.')

{{-- المتغيرات: $listings (Collection أو Paginator) — الفلاتر: request('q'), request('type') --}}
@section('content')
<section class="container page-section">
    <x-page-heading eyebrow="اللي ما بدك إياه، غيرك بحاجة إله" title="سوق الفرص الجديدة" description="أثاث ومواد قابلة لإعادة الاستخدام. بيع، تبادل، أو أعطِها لحد محتاجها.">
        <a href="{{ route('market.create') }}" class="btn"><x-icon name="plus" :size="18" /> أضف إعلاناً</a>
    </x-page-heading>

    <form method="GET" action="{{ route('market.index') }}" class="filters">
        <label class="field search-field">
            <span>ابحث عن غرض</span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="كرسي، طاولة، خشب…">
        </label>
        <x-select label="نوع الإعلان" name="type" :options="config('amar.listing_types')" :selected="request('type')" all autosubmit />
        <button class="btn" type="submit">بحث</button>
    </form>

    @if (count($listings))
        <div class="listing-grid">
            @foreach ($listings as $item)
                <x-listing-card :item="$item" />
            @endforeach
        </div>
        @if (method_exists($listings, 'links'))
            {{ $listings->withQueryString()->links() }}
        @endif
    @else
        <div class="empty-state" style="margin-bottom:30px">
            <x-icon name="recycle" :size="40" />
            <h2>{{ request('q') || request('type') ? 'ما لقينا أغراض مطابقة' : 'كون أول واحد يفتح فرصة جديدة' }}</h2>
            <p>لسّه ما في إعلانات متاحة هون. عندك غرض قابل لإعادة الاستخدام؟ أضفه للسوق.</p>
            <a href="{{ route('market.create') }}" class="btn">أضف إعلانك</a>
        </div>
        @unless (request('q') || request('type'))
            <x-sample-listings />
        @endunless
    @endif
</section>
@endsection
