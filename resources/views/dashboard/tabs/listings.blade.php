@if (count($listings))
    <div class="data-list">
        @foreach ($listings as $l)
            <article class="data-row">
                <div>
                    <h3>{{ $l->title }}</h3>
                    <p>{{ $l->area }} · {{ $l->status === 'published' ? 'منشور' : 'مخفي بواسطة الإدارة' }}</p>
                </div>
                <div class="row-actions">
                    @if ($l->status === 'published')
                        <a href="{{ route('market.show', $l->id) }}" class="btn btn-outline">عرض الإعلان</a>
                    @endif
                    <form method="POST" action="{{ route('listings.destroy', $l->id) }}" onsubmit="return confirm('بدك تحذف الإعلان؟')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline">حذف</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <h2>عندك غرض ممكن يفرّح غيرك؟</h2>
        <a href="{{ route('market.create') }}" class="btn">أضف إعلاناً</a>
    </div>
@endif
<a href="{{ route('market.create') }}" class="text-link" style="margin-top:20px">+ إعلان جديد</a>
