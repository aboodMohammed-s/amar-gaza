@extends('layouts.app')
@section('title', 'تفاصيل الغرض')
@section('description', 'تفاصيل إعلان غرض قابل لإعادة الاستخدام في سوق عمّار.')

{{-- المتغيرات: $item (id,title,description,area,listing_type,price,photo_url,created_at,user_id) و $owner (name) --}}
@section('content')
@php $types = config('amar.listing_types'); @endphp
<section class="container page-section">
    <a href="{{ route('market.index') }}" class="text-link profile-request">← كل الأغراض</a>
    <div class="detail-grid">
        @if ($item->photo_url)
            <img class="detail-image" src="{{ $item->photo_url }}" alt="{{ $item->title }}">
        @else
            <div class="detail-image empty-state"><x-icon name="armchair" :size="100" /></div>
        @endif
        <div class="detail-panel">
            <span class="tag">{{ $types[$item->listing_type] ?? '' }}</span>
            <h1>{{ $item->title }}</h1>
            <p><x-icon name="map-pin" :size="16" /> {{ $item->area }}</p>
            <h2>{{ $item->listing_type === 'sale' ? rtrim(rtrim(number_format($item->price, 2), '0'), '.') . ' شيكل' : ($types[$item->listing_type] ?? '') }}</h2>
            <p>{{ $item->description }}</p>
            <p class="form-small">أضيف بتاريخ {{ $item->created_at->translatedFormat('j F Y') }}</p>
            <p>صاحب الإعلان: {{ $owner->name ?? 'أحد أعضاء مجتمع عمّار' }}</p>
            <p class="form-small">عمّار لا يبيع الغرض ولا يحصّل دفعات، ولا يضمن حالته. اتفق على التفاصيل مع صاحب الإعلان.</p>

            {{-- التواصل مع صاحب الإعلان --}}
            @guest
                <a href="{{ route('login') }}" class="btn">سجّل دخولك للتواصل مع صاحب الإعلان</a>
            @else
                @if (auth()->id() == $item->user_id)
                    <a href="{{ route('dashboard', ['tab' => 'listings']) }}" class="btn">إدارة إعلاني</a>
                @else
                    <form method="POST" action="{{ route('enquiries.store', $item->id) }}">
                        @csrf
                        <label class="field">
                            <span>رسالتك لصاحب الإعلان</span>
                            <textarea name="message" required minlength="5" maxlength="2000" rows="3" placeholder="اسأل عن الغرض أو احكي شو بتعرض للتبادل…">{{ old('message') }}</textarea>
                            @error('message')<span class="field-error">{{ $message }}</span>@enderror
                        </label>
                        <button class="btn" style="margin-top:12px">إرسال الرسالة</button>
                        <p class="form-small">الرسالة والرد خاصّان بينك وبين صاحب الإعلان. لا يوجد إشعار خارج عمّار؛ راجع حسابك.</p>
                    </form>
                @endif
            @endguest
        </div>
    </div>
</section>
@endsection
