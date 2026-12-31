@if (count($enquiries))
    <div class="data-list">
        @foreach ($enquiries as $m)
            <article class="data-row">
                <div style="width:100%">
                    <h3>{{ $m->listing->title ?? 'إعلان' }} · {{ $m->seller_id == auth()->id() ? 'رسالة واردة' : 'رسالتك' }}</h3>
                    <p>من: {{ $m->buyer?->name }}</p>
                    <p>{{ $m->message }}</p>

                    @if ($m->reply)<p class="form-message">الرد: {{ $m->reply }}</p>@endif

                    @if ($m->seller_id == auth()->id())
                        <form method="POST" action="{{ route('enquiries.reply', $m->id) }}" class="form-row" style="margin-top:12px">
                            @csrf @method('PATCH')
                            <label class="field">
                                <span>ردّك</span>
                                <input name="reply" required maxlength="2000" value="{{ $m->reply }}">
                            </label>
                            <button class="btn" style="align-self:end">حفظ الرد</button>
                        </form>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <h2>لسّه ما في رسائل</h2>
        <p>رسائل إعلاناتك وردود أصحاب الإعلانات رح تظهر هون.</p>
    </div>
@endif
