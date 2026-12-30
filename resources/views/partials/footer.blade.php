<footer class="site-footer">
    <div class="container footer-top">
        <div>
            @include('partials.brand')
            <p>إيد بتصلّح، وإيد بتعمّر.<br>مع بعض، بنعطي أغراضنا فرصة جديدة.</p>
        </div>
        <div>
            <h4>اكتشف عمّار</h4>
            <a href="{{ route('artisans.index') }}">الحرفيون والورش</a>
            <a href="{{ route('market.index') }}">سوق إعادة الاستخدام</a>
            <a href="{{ route('about') }}">عن المشروع</a>
        </div>
        <div>
            <h4>خلّينا نعمّرها</h4>
            <a href="{{ route('request.create') }}">اطلب تصليح</a>
            <a href="{{ route('register') }}">انضم كحرفي أو صاحب ورشة</a>
            <a href="{{ route('dashboard') }}">طلباتي وإعلاناتي</a>
        </div>
        <div class="footer-note">
            <x-icon name="map-pin" :size="20" />
            <strong>من غزة، ولأهل غزة.</strong>
            <p>منصة محلية، وفرصة جديدة لكل غرض.</p>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© {{ date('Y') }} عمّار. مشروع طلابي لخدمة المجتمع.</span>
        <span>صُنع بكل محبة <x-icon name="heart" :size="13" /></span>
    </div>
</footer>
