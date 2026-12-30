<div class="demo-bar">
    وضع المعاينة (بيانات وهمية) —
    @auth
        <a href="{{ url('/demo/logout') }}">خروج من الحساب التجريبي</a>
    @else
        <a href="{{ url('/demo/login') }}">دخول كمستخدم تجريبي</a>
        <a href="{{ url('/demo/login?role=admin') }}">دخول كمدير</a>
    @endauth
</div>
