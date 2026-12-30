<header class="site-header">
    <div class="container nav-row">
        @include('partials.brand')
        <nav class="main-nav" aria-label="القائمة الرئيسية">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية</a>
            <a href="{{ route('artisans.index') }}" class="{{ request()->routeIs('artisans.*') ? 'active' : '' }}">الحرفيون والورش</a>
            <a href="{{ route('market.index') }}" class="{{ request()->routeIs('market.*') ? 'active' : '' }}">سوق إعادة الاستخدام</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">عن عمّار</a>
        </nav>
        <div class="nav-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="login-link">حسابي</a>
            @else
                <a href="{{ route('login') }}" class="login-link">تسجيل الدخول</a>
            @endauth
            <a href="{{ route('request.create') }}" class="btn compact"><x-icon name="plus" :size="17" /> اطلب تصليح</a>
            <button type="button" class="mobile-menu" aria-label="فتح القائمة" aria-expanded="false">
                <span class="icon-open"><x-icon name="menu" :size="24" /></span>
                <span class="icon-close" style="display:none"><x-icon name="x" :size="24" /></span>
            </button>
        </div>
    </div>
</header>
