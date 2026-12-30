@extends('layouts.app')
@section('title', 'تسجيل الدخول')
@section('description', 'سجّل دخولك إلى عمّار لمتابعة طلبات التصليح وإعلاناتك.')
@section('content')
<section class="container page-section">
    <div class="auth-container">
        <div class="auth-title">
            <span class="eyebrow">أهلاً في مجتمع عمّار</span>
            <h1>أهلاً برجعتك</h1>
            <p>سجّل دخولك وتابع طلباتك وإعلاناتك.</p>
        </div>
        <form class="form-panel" method="POST" action="{{ route('login.store') }}">
            @csrf
            <label class="field">
                <span>البريد الإلكتروني</span>
                <input name="email" type="email" dir="ltr" value="{{ old('email') }}" required autocomplete="email">
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <label class="field">
                <span>كلمة المرور</span>
                <input name="password" type="password" dir="ltr" required minlength="8" autocomplete="current-password">
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <label style="display:flex;gap:8px;align-items:center;font-size:12px">
                <input type="checkbox" name="remember" value="1" style="width:auto"> تذكّرني
            </label>
            <a href="{{ route('password.request') }}" class="text-link">نسيت كلمة المرور؟</a>
            <button class="btn">تسجيل الدخول</button>
            <p class="form-small" style="text-align:center">جديد على عمّار؟ <a href="{{ route('register') }}" class="text-link">أنشئ حساباً</a></p>
        </form>
    </div>
</section>
@endsection
