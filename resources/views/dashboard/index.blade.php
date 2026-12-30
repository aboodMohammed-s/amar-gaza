@extends('layouts.app')
@section('title', 'حسابي')
@section('description', 'تابع طلبات التصليح وإعلانات السوق وعدّل ملفك الشخصي في عمّار.')

{{--
  المتغيرات:
  $tab        : requests | listings | messages | profile
  $requests   : طلبات المستخدم + الطلبات الموجّهة له كحرفي
  $listings   : إعلانات المستخدم
  $enquiries  : رسائل السوق (واردة وصادرة)
  $isAdmin    : bool
--}}
@section('content')
@php $tab = $tab ?? request('tab', 'requests'); @endphp
<section class="container page-section">
    @guest
    @include('partials.sign-in-gate')
@else
        <x-page-heading eyebrow="كل حكاياتك في مكان واحد" :title="'أهلاً، ' . (auth()->user()->name ?: 'صديق عمّار')" description="تابع طلباتك وإعلاناتك والرسائل اللي وصلتك.">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline"><x-icon name="log-out" :size="17" /> تسجيل الخروج</button>
            </form>
        </x-page-heading>

        <div class="tabs-row">
            @foreach (['requests' => 'طلبات التصليح', 'listings' => 'إعلاناتي', 'messages' => 'رسائل السوق', 'profile' => 'ملفي الشخصي'] as $id => $name)
                <a href="{{ route('dashboard', ['tab' => $id]) }}" class="{{ $tab === $id ? 'selected' : '' }}">{{ $name }}</a>
            @endforeach
            @if (!empty($isAdmin))
                <a href="{{ route('admin.index') }}">لوحة الإدارة</a>
            @endif
            <a href="{{ route('dashboard', ['tab' => $tab]) }}" class="text-link"><x-icon name="refresh-cw" :size="15" /> تحديث</a>
        </div>

        @if ($errors->any())
            <p class="form-message error" role="alert">{{ $errors->first() }}</p>
        @endif

        @switch($tab)
            @case('listings') @include('dashboard.tabs.listings') @break
            @case('messages') @include('dashboard.tabs.messages') @break
            @case('profile')  @include('dashboard.tabs.profile')  @break
            @default          @include('dashboard.tabs.requests')
        @endswitch
    @endguest
</section>
@endsection
