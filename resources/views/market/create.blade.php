@extends('layouts.app')
@section('title', 'إعلان جديد')
@section('description', 'أضف أثاثاً أو مواد للبيع أو التبادل في سوق عمّار.')
@section('content')
<section class="container page-section">
    <x-page-heading eyebrow="فرصة جديدة" title="غرضك ممكن يفرّح غيرك" description="أضف إعلاناً واضحاً، مع صورة ووصف لحالة الغرض." />
    @guest
    @include('partials.sign-in-gate')
@else
        <form class="form-panel" method="POST" action="{{ route('market.store') }}" enctype="multipart/form-data">
            @csrf
            <label class="field">
                <span>عنوان الإعلان</span>
                <input name="title" value="{{ old('title') }}" required maxlength="150" placeholder="مثلاً: طاولة خشب قابلة للتصليح">
                @error('title')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <div class="form-row">
                <x-select label="نوع الإعلان" name="listing_type" :options="config('amar.listing_types')" selected="sale" required data-listing-type />
                <x-select label="المنطقة" name="area" :options="config('amar.areas')" required />
            </div>
            <label class="field" data-price-field>
                <span>السعر بالشيكل</span>
                <input name="price" type="number" min="0.01" step="0.01" value="{{ old('price') }}">
                @error('price')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <label class="field">
                <span>الوصف وحالة الغرض</span>
                <textarea name="description" rows="5" required minlength="10" maxlength="3000" placeholder="اكتب حالة الغرض، وهل بحاجة لتصليح، وشو بدك مقابله…">{{ old('description') }}</textarea>
                @error('description')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <label class="field">
                <span>صورة الغرض (اختياري)</span>
                <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-image>
                <span class="field-error"></span>
                @error('photo')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <p class="form-small">الصورة حتى 5 ميغابايت. بنشر الإعلان، بتوافق أن عنوانه ووصفه ومنطقته وصورته يظهروا لكل زوار السوق. لا تضف بيانات شخصية أو صور أشخاص دون إذنهم.</p>
            <button class="btn">انشر الإعلان</button>
        </form>
    @endguest
</section>
@endsection
