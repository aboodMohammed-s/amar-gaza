@extends('layouts.app')
@section('title', 'ملف الحرفي')
@section('description', 'تعرّف على تخصص الحرفي ومنطقته وأرسل طلب تصليح عبر عمّار.')

{{-- المتغيرات: $artisan (id, name, craft, area, bio, account_type) --}}
@section('content')
<section class="container page-section">
    <a href="{{ route('artisans.index') }}" class="text-link profile-request">← كل الحرفيين</a>
    <div class="detail-panel">
        <div class="artisan-avatar"><x-icon name="hammer" :size="32" /></div>
        <h1>{{ $artisan->name ?: 'حرفي من مجتمع عمّار' }}</h1>
        <span class="tag">{{ $artisan->craft ?: 'حرفي' }}</span>
        <p><x-icon name="map-pin" :size="16" /> {{ $artisan->area ?: 'غزة' }}</p>
        <h2>عن {{ $artisan->account_type === 'workshop' ? 'الورشة' : 'الحرفي' }}</h2>
        <p>{{ $artisan->bio ?: 'لم يضف صاحب الحساب نبذة بعد.' }}</p>
        <p class="form-small">هذا ملف أضافه صاحبه، وليس اعتماداً أو ضماناً من عمّار. طلب التصليح يظهر لهذا الحرفي ولصاحب الطلب فقط.</p>
        <a href="{{ route('request.create', ['artisan' => $artisan->id, 'craft' => $artisan->craft]) }}" class="btn">اطلب تصليح من هذا الحرفي</a>
    </div>
</section>
@endsection
