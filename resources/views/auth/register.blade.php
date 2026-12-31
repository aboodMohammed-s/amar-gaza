@extends('layouts.app')
@section('title', 'إنشاء حساب')
@section('description', 'انضم إلى عمّار كعائلة أو حرفي أو صاحب ورشة في غزة.')
@section('content')
<section class="container page-section">
    <div class="auth-container">
        <div class="auth-title">
            <span class="eyebrow">أهلاً في مجتمع عمّار</span>
            <h1>خلّينا نعمّرها مع بعض</h1>
            <p>حساب واحد، وفرص كثيرة للتصليح وإعادة الاستخدام.</p>
        </div>
        <form class="form-panel" method="POST" action="{{ route('register.store') }}">
            @csrf
            <label class="field">
                <span>الاسم</span>
                <input name="name" value="{{ old('name') }}" required autocomplete="name" maxlength="100">
                @error('name')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <x-select label="نوع الحساب" name="account_type" :options="config('amar.account_types')" selected="family" required data-account-type />
            <x-select label="المنطقة" name="area" :options="config('amar.areas')" required />
            <div data-craft-field>
                <x-select label="التخصص" name="craft" :options="array_keys(config('amar.crafts'))" />
            </div>
            <p class="form-small">ملفات الحرفيين والورش تظهر للزوار. ملفات العائلات خاصة.</p>
            <label class="field">
                <span>البريد الإلكتروني</span>
                <input name="email" type="email" dir="ltr" value="{{ old('email') }}" required autocomplete="email">
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <label class="field">
                <span>رقم الجوال (بيظهر للطرف التاني بالطلب)</span>
                <input name="phone" dir="ltr" inputmode="tel" value="{{ old('phone') }}" required>
                @error('phone')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <label class="field">
                <span>كلمة المرور</span>
                <input name="password" type="password" dir="ltr" required minlength="8" autocomplete="new-password">
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <label class="field">
                <span>تأكيد كلمة المرور</span>
                <input name="password_confirmation" type="password" dir="ltr" required minlength="8" autocomplete="new-password">
            </label>
            <button class="btn">إنشاء حساب</button>
            <p class="form-small" style="text-align:center">عندك حساب؟ <a href="{{ route('login') }}" class="text-link">سجّل دخولك</a></p>
        </form>
    </div>
</section>
@endsection
