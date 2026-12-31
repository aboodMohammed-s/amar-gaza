@extends('layouts.app')
@section('title', 'إدارة عمّار')
@section('description', 'لوحة إدارة محمية لمتابعة نشاط عمّار والإشراف على إعلانات السوق.')

{{-- المتغيرات: $stats = ['profiles'=>int,'requests'=>int,'listings'=>int] و $listings
     مهم: احمِ هالمسار بـ middleware (مثلاً can:admin) — الواجهة لا تحمي شي لحالها. --}}
@section('content')
<section class="container page-section">
    <x-page-heading title="لوحة إدارة عمّار" description="تابع نشاط المجتمع وأشرف على إعلانات السوق." />

    <div class="metric-grid">
        <div class="metric">الحسابات<strong>{{ $stats['profiles'] }}</strong></div>
        <div class="metric">طلبات التصليح<strong>{{ $stats['requests'] }}</strong></div>
        <div class="metric">الإعلانات<strong>{{ $stats['listings'] }}</strong></div>
    </div>

    <h2>أحدث إعلانات السوق</h2>
    <div class="data-list">
        @forelse ($listings as $l)
            <article class="data-row">
                <div>
                    <h3>{{ $l->title }}</h3>
                    <p>{{ $l->area }} · {{ $l->status === 'published' ? 'منشور' : 'مخفي' }}</p>
                </div>
                <form method="POST" action="{{ route('admin.listings.toggle', $l->id) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-outline">{{ $l->status === 'published' ? 'إخفاء الإعلان' : 'إعادة النشر' }}</button>
                </form>
            </article>
        @empty
            <div class="empty-state">لا توجد إعلانات بعد.</div>
        @endforelse
    </div>
    {{ $listings->links() }}
</section>
@endsection
