{{-- أمثلة توضيحية تظهر لما ما يكون في إعلانات حقيقية --}}
<p class="sample-note">صور وأمثلة توضيحية — مش إعلانات متاحة حالياً.</p>
<div class="listing-grid">
    @foreach ([
        ['title' => 'كرسي خشب، ولسّه فيه خير', 'image' => 'chair', 'type' => 'للبيع'],
        ['title' => 'طاولة لبيت جديد', 'image' => 'table', 'type' => 'للتبادل'],
        ['title' => 'خشب لفكرة جديدة', 'image' => 'wood', 'type' => 'لإعادة الاستخدام'],
    ] as $s)
        <article class="listing-card sample-card">
            <div class="listing-image">
                <x-photo :name="$s['image']" :alt="$s['title']" />
                <span class="listing-tag">{{ $s['type'] }}</span>
            </div>
            <div class="listing-body">
                <h3>{{ $s['title'] }}</h3>
                <p><x-icon name="map-pin" :size="14" /> غزة · مثال توضيحي</p>
                <span class="sample-label">كل غرض إله فرصة ثانية <x-icon name="recycle" :size="16" /></span>
            </div>
        </article>
    @endforeach
</div>
