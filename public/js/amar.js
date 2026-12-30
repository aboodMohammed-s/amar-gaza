/* عمّار — سكربت الواجهة (بدون مكتبات) */
document.addEventListener('DOMContentLoaded', function () {
  // 1) قائمة الموبايل
  var btn = document.querySelector('.mobile-menu');
  var nav = document.querySelector('.main-nav');
  if (btn && nav) {
    btn.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.setAttribute('aria-label', open ? 'إغلاق القائمة' : 'فتح القائمة');
      btn.querySelector('.icon-open').style.display = open ? 'none' : '';
      btn.querySelector('.icon-close').style.display = open ? '' : 'none';
    });
  }

  // 2) فلاتر البحث: أرسل النموذج تلقائياً عند تغيير القائمة المنسدلة
  document.querySelectorAll('select[data-autosubmit]').forEach(function (s) {
    s.addEventListener('change', function () { s.form.submit(); });
  });

  // 3) إظهار/إخفاء حقل التخصص حسب نوع الحساب
  document.querySelectorAll('[data-account-type]').forEach(function (sel) {
    var form = sel.closest('form');
    var craft = form.querySelector('[data-craft-field]');
    var craftSelect = craft ? craft.querySelector('select') : null;
    function sync() {
      var isFamily = sel.value === 'family';
      if (craft) craft.style.display = isFamily ? 'none' : '';
      if (craftSelect) craftSelect.required = !isFamily;
    }
    sel.addEventListener('change', sync);
    sync();
  });

  // 4) إظهار حقل السعر فقط عند "للبيع"
  document.querySelectorAll('[data-listing-type]').forEach(function (sel) {
    var form = sel.closest('form');
    var price = form.querySelector('[data-price-field]');
    var input = price ? price.querySelector('input') : null;
    function sync() {
      var sale = sel.value === 'sale';
      if (price) price.style.display = sale ? '' : 'none';
      if (input) input.required = sale;
    }
    sel.addEventListener('change', sync);
    sync();
  });

  // 5) فحص الصورة قبل الرفع (jpg/png/webp وأقل من 5MB) — الفحص الحقيقي لازم يتكرر بالـ Controller
  document.querySelectorAll('input[type=file][data-image]').forEach(function (input) {
    input.addEventListener('change', function () {
      var f = input.files && input.files[0];
      var note = input.parentElement.querySelector('.field-error');
      var msg = '';
      if (f && ['image/jpeg', 'image/png', 'image/webp'].indexOf(f.type) === -1) msg = 'اختار صورة بصيغة JPG أو PNG أو WebP.';
      else if (f && f.size > 5 * 1024 * 1024) msg = 'حجم الصورة لازم يكون أقل من 5 ميغابايت.';
      if (msg) { input.value = ''; }
      if (note) note.textContent = msg;
    });
  });
});
