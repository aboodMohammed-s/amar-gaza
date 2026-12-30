@extends('layouts.app')
@section('title', 'استعادة كلمة المرور')
@section('description', 'اطلب رابطاً لاستعادة كلمة مرور حساب عمّار.')
@section('content')
<section class="container page-section">
    <form class="form-panel" method="POST" action="{{ route('password.email') }}">
        @csrf
        <h1>نسيت كلمة المرور؟</h1>
        <p class="form-small">اكتب بريدك الإلكتروني حتى نبعتلك رابط الاستعادة.</p>
        <label class="field">
            <span>البريد الإلكتروني</span>
            <input name="email" type="email" dir="ltr" value="{{ old('email') }}" required>
            @error('email')<span class="field-error">{{ $message }}</span>@enderror
        </label>
        <button class="btn">إرسال رابط الاستعادة</button>
        <a href="{{ route('login') }}" class="text-link">الرجوع لتسجيل الدخول</a>
    </form>
</section>
@endsection
