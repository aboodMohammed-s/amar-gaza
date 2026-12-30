@extends('layouts.app')
@section('title', 'كلمة مرور جديدة')
@section('description', 'عيّن كلمة مرور جديدة لحسابك في عمّار باستخدام رابط الاستعادة.')

{{-- المتغيرات: $token و $email (من رابط الاستعادة) --}}
@section('content')
<section class="container page-section">
    <form class="form-panel" method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <h1>كلمة مرور جديدة</h1>
        <label class="field">
            <span>البريد الإلكتروني</span>
            <input name="email" type="email" dir="ltr" value="{{ old('email', $email ?? '') }}" required>
            @error('email')<span class="field-error">{{ $message }}</span>@enderror
        </label>
        <label class="field">
            <span>كلمة المرور الجديدة</span>
            <input name="password" type="password" minlength="8" required autocomplete="new-password">
            @error('password')<span class="field-error">{{ $message }}</span>@enderror
        </label>
        <label class="field">
            <span>تأكيد كلمة المرور</span>
            <input name="password_confirmation" type="password" minlength="8" required autocomplete="new-password">
        </label>
        <button class="btn">حفظ كلمة المرور</button>
    </form>
</section>
@endsection
