@extends('layouts.app')
@section('title', 'الصفحة مش موجودة')
@section('content')
<section class="container page-section">
    <div class="empty-state">
        <h1 style="font-size:64px;margin:0">404</h1>
        <h2>الصفحة مش موجودة</h2>
        <p>ممكن الرابط تغيّر. ارجع للرئيسية وخلّينا نبدأ من جديد.</p>
        <a href="{{ route('home') }}" class="btn">الرجوع للرئيسية</a>
    </div>
</section>
@endsection
