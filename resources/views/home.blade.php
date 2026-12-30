@extends('layouts.app')
@section('title', 'إيد بتصلّح، وإيد بتعمّر')
@section('description', 'منصة عمّار تربط العائلات في غزة بالحرفيين والورش لإصلاح الأغراض وبيع وتبادل المواد القابلة لإعادة الاستخدام.')

{{-- المتغيرات: $latestListings (آخر 3 إعلانات منشورة) --}}
@section('content')
<section class="hero-section">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="hero-eyebrow"><span class="little-dot"></span> من غزة، ولأهل غزة</span>
            <h1>مش كل إشي انكسر،<br><span>انتهت حكايته.</span></h1>
            <p>كرسي، باب، أو غرض عزيز عليك…<br>عمّار بيوصلك بحرفيين من منطقتك، يصلّحوه ويرجّعوا له الحياة.<br class="desktop-break"> بنصلّح، بنعيد الاستخدام، وبنعمّرها مع بعض.</p>
            <div class="hero-buttons">
                <a href="{{ route('request.create') }}" class="btn">اطلب تصليح <x-icon name="arrow-left" :size="19" /></a>
                <a href="{{ route('market.index') }}" class="btn btn-outline">تصفّح السوق <x-icon name="recycle" :size="19" /></a>
            </div>
            <div class="hero-assurance">
                <span><x-icon name="check" :size="16" /> حرفيون من مجتمعك</span>
                <span><x-icon name="check" :size="16" /> فرصة جديدة لأغراضك</span>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-dots"></div>
            <x-photo name="workshop" alt="يد حرفي تصلّح كرسياً خشبياً في ورشة دافئة" class="hero-photo" fetchpriority="high" />
            <span class="photo-caption">من إيدين بتعرف قيمة الأشياء.</span>
            <div class="reuse-stamp">
                <x-icon name="recycle" :size="32" />
                <strong>صلّحه،<br>ما ترميه.</strong>
                <span>فرصة ثانية</span>
            </div>
            <div class="hero-floating">
                <span class="floating-icon"><x-icon name="sprout" :size="23" /></span>
                <div>
                    <strong>إشي قديم، بداية جديدة.</strong>
                    <span>خير لأهلنا، وخير لبيئتنا.</span>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="values-strip">
    <div class="container">
        <span><x-icon name="wrench" :size="19" /> حرفة بتعمّر</span>
        <span><x-icon name="recycle" :size="20" /> أغراض بتعيش أطول</span>
        <span><x-icon name="handshake" :size="21" /> مجتمع بيسند بعضه</span>
        <span><x-icon name="leaf" :size="20" /> رمي أقل، خير أكثر</span>
    </div>
</div>

<section class="section container">
    <div class="section-heading">
        <div>
            <span class="eyebrow">أهل الصنعة</span>
            <h2>شو بدك تصلّح اليوم؟</h2>
            <p>لكل شغلة أهلها. اختار الحرفة، وخلّي الباقي علينا.</p>
        </div>
        <a href="{{ route('artisans.index') }}" class="text-link">كل الحرفيين والورش <x-icon name="arrow-left" :size="18" /></a>
    </div>
    <x-craft-cards />
</section>

<section class="how-section">
    <div class="container">
        <div class="center-heading">
            <span class="eyebrow">من الفكرة للتصليح</span>
            <h2>بثلاث خطوات، بترجع الحكاية.</h2>
            <p>طلب بسيط، وحرفي قريب، وفرصة جديدة.</p>
        </div>
        <div class="steps-grid">
            @foreach ([
                ['icon' => 'clipboard-list', 'title' => 'احكيلنا شو المشكلة', 'text' => 'اختار الحرفة، اوصف الغرض، وأضف صورة توضح اللي بدك تصلّحه.'],
                ['icon' => 'handshake', 'title' => 'اختار أهل الصنعة', 'text' => 'تصفّح الحرفيين والورش حسب التخصص والمنطقة، واختار الأنسب إلك.'],
                ['icon' => 'sprout', 'title' => 'رجّع لأغراضك الحياة', 'text' => 'تابع طلبك من حسابك، وخلي الغرض يكمل حكايته بدل ما ينرمي.'],
            ] as $i => $step)
                <div class="step">
                    <span class="step-number">0{{ $i + 1 }}</span>
                    <x-icon :name="$step['icon']" :size="30" :stroke="1.5" />
                    <h3>{{ $step['title'] }}</h3>
                    <p>{{ $step['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section container market-preview">
    <div class="section-heading">
        <div>
            <span class="eyebrow">اللي ما بدك إياه، غيرك بحاجة إله</span>
            <h2>سوق الفرص الجديدة</h2>
            <p>أثاث ومواد للبيع أو التبادل. أغراض بتستاهل بيت جديد.</p>
        </div>
        <a href="{{ route('market.index') }}" class="text-link">تصفّح كل الأغراض <x-icon name="arrow-left" :size="18" /></a>
    </div>
    @if (!empty($latestListings) && count($latestListings))
        <div class="listing-grid">
            @foreach ($latestListings as $item)
                <x-listing-card :item="$item" />
            @endforeach
        </div>
    @else
        <x-sample-listings />
    @endif
</section>

<section class="container community-section">
    <div class="community-art">
        <x-icon name="wrench" :size="92" :stroke="1" />
        <x-icon name="sprout" :size="52" :stroke="1.3" />
    </div>
    <div>
        <span class="eyebrow">إيدك بتفرق</span>
        <h2>عندك صنعة؟ أهل غزة بحاجة إلك.</h2>
        <p>انضم لعمّار كحرفي أو صاحب ورشة، وخلّي خبرتك توصل للي محتاجها.</p>
    </div>
    <a href="{{ route('register') }}" class="btn btn-light">انضم لأهل الصنعة <x-icon name="arrow-left" :size="18" /></a>
</section>

<div class="local-note container">
    <x-icon name="map-pin" :size="17" />
    <span>عمّار مش بس تصليح أغراض. عمّار فرصة نعمّر فيها مجتمعنا، غرض ورا غرض.</span>
</div>
@endsection
