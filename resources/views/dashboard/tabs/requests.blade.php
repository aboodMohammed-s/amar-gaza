@php $statuses = config('amar.request_statuses'); @endphp
@if (count($requests))
    <div class="data-list">
        @foreach ($requests as $r)
            <article class="data-row">
                <div>
                    <h3>{{ $r->item_type }} · {{ $r->craft }}</h3>
                    <p>{{ $r->area }} · {{ $r->created_at->translatedFormat('j F Y') }}</p>
                    <p style="white-space:pre-wrap;margin-top:8px">{{ $r->description }}</p>
                    <span class="tag">{{ $statuses[$r->status] ?? $r->status }}</span>
                    @if ($r->artisan_reply)
                        <p class="form-message">رد الحرفي: {{ $r->artisan_reply }}</p>
                    @endif
                    @if ($r->image_path)
                        <a class="text-link" href="{{ route('requests.image', $r->id) }}" target="_blank" rel="noopener noreferrer">عرض صورة الغرض</a>
                    @endif
                </div>

                {{-- صاحب الطلب: إلغاء (فقط إذا الحالة new) --}}
                @if ($r->user_id == auth()->id() && $r->status === 'new')
                    <form method="POST" action="{{ route('requests.destroy', $r->id) }}" onsubmit="return confirm('بدك تلغي هالطلب؟')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline">إلغاء الطلب</button>
                    </form>
                @endif

                {{-- الحرفي: تغيير الحالة + الرد --}}
                @if ($r->artisan_id == auth()->id())
                    <form method="POST" action="{{ route('requests.update', $r->id) }}" style="min-width:240px" class="stack">
                        @csrf @method('PATCH')
                        <x-select label="حالة الطلب" name="status" :options="$statuses" :selected="$r->status" />
                        <label class="field">
                            <span>ردك لصاحب الطلب</span>
                            <textarea name="artisan_reply" rows="2" maxlength="2000">{{ $r->artisan_reply }}</textarea>
                        </label>
                        <button class="btn">حفظ الحالة والرد</button>
                    </form>
                @endif

                {{-- زر استلام الطلب للحرفي --}}
                @if (!$r->artisan_id && $r->user_id != auth()->id())
                    <form method="POST" action="{{ route('requests.claim', $r->id) }}">
                        @csrf @method('PATCH')
                        <button class="btn">استلم الطلب</button>
                    </form>
                @endif

                {{-- عرض رقم هاتف الطرف الآخر بعد استلام الطلب --}}
                @if ($r->artisan_id && in_array(auth()->id(), [$r->user_id, $r->artisan_id]))
                    @php $other = $r->user_id == auth()->id() ? $r->artisan : $r->user; @endphp
                    <p>{{ $other?->name }}: <a dir="ltr" href="tel:{{ $other?->phone }}">{{ $other?->phone }}</a></p>
                @endif
            </article>
        @endforeach
    </div>
    @if (method_exists($requests, 'links')) {{ $requests->links() }} @endif
@else
    <div class="empty-state">
        <h2>كل تصليح بيبدأ بخطوة</h2>
        <p>لسّه ما عندك طلبات. أضف أول طلب تصليح.</p>
        <a href="{{ route('request.create') }}" class="btn"><x-icon name="plus" :size="16" /> طلب جديد</a>
    </div>
@endif
