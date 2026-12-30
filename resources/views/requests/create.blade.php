@extends('layouts.app')
@section('title', 'طلب تصليح جديد')
@section('description', 'اوصف الغرض المتضرر وأضف صورة واطلب تصليحه عبر عمّار في غزة.')

{{-- يستقبل من الرابط: ?craft=نجارة&artisan=ID --}}
@section('content')
<section class="container page-section">
    <x-page-heading eyebrow="فرصة جديدة لأغراضك" title="شو بدك تصلّح؟" description="احكيلنا عن الغرض والمشكلة، وخلي أهل الصنعة يساعدوك." />
    @guest
    @include('partials.sign-in-gate')
@else
        <form class="form-panel" method="POST" action="{{ route('request.store') }}" enctype="multipart/form-data">
            @csrf
            @if (request('artisan'))
                <input type="hidden" name="artisan_id" value="{{ request('artisan') }}">
                <p class="form-message">هذا الطلب موجّه للحرفي اللي اخترته.</p>
            @endif
            <div class="form-row">
                <x-select label="الحرفة" name="craft" :options="array_keys(config('amar.crafts'))" :selected="request('craft')" required />
                <x-select label="المنطقة" name="area" :options="config('amar.areas')" required />
            </div>
            <label class="field">
                <span>نوع الغرض</span>
                <input name="item_type" value="{{ old('item_type') }}" required maxlength="120" placeholder="مثلاً: كرسي خشب، باب، غسالة…">
                @error('item_type')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <label class="field">
                <span>شو المشكلة؟</span>
                <textarea name="description" rows="5" required minlength="10" maxlength="3000" placeholder="اوصف المشكلة والتصليح اللي محتاجه…">{{ old('description') }}</textarea>
                @error('description')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <label class="field">
                <span><x-icon name="upload" :size="16" /> صورة الغرض (اختياري)</span>
                <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-image>
                <span class="field-error"></span>
                @error('photo')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <p class="form-small">حتى 5 ميغابايت. الصورة محفوظة بشكل خاص وليست منشورة في السوق. الطلب يراه صاحبه والحرفي المحدد والإدارة؛ لا يتم إرسال الطلبات تلقائياً لكل الحرفيين.</p>
            <button class="btn">احفظ طلب التصليح</button>
            <p class="form-small">التكلفة والموعد بحاجة لاتفاق مع الحرفي. لا يتم تحصيل أي مبلغ عبر عمّار.</p>
        </form>
    @endguest
</section>
@endsection
