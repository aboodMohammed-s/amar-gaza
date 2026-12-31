/* سحب القائمة السفلية لإغلاقها */
document.addEventListener('DOMContentLoaded', () => {
  const nav = document.querySelector('.main-nav');
  const btn = document.querySelector('.mobile-menu');
  if (!nav || !btn) return;
  let drag = null, moved = false;

  nav.addEventListener('pointerdown', e => {
    if (drag || !matchMedia('(max-width:760px)').matches) return;
    const base = new DOMMatrix(getComputedStyle(nav).transform).m42; // التقاطها وهي بتتحرك
    drag = { id: e.pointerId, start: e.clientY, base, y: e.clientY, t: e.timeStamp, v: 0, offset: base };
    moved = false;
  });
  nav.addEventListener('pointermove', e => {
    if (!drag || e.pointerId !== drag.id) return;
    const delta = e.clientY - drag.start;
    if (!moved && Math.abs(delta) < 6) return;
    if (!moved) { moved = true; nav.setPointerCapture(e.pointerId); nav.style.transition = 'none'; }
    let y = drag.base + delta;
    if (y < 0) y *= 0.2; // مقاومة مطاطية لفوق
    drag.v = (e.clientY - drag.y) / Math.max(1, e.timeStamp - drag.t);
    drag.y = e.clientY; drag.t = e.timeStamp; drag.offset = y;
    nav.style.transform = `translateY(${y}px)`;
  });
  const end = e => {
    if (!drag || e.pointerId !== drag.id) return;
    const d = drag; drag = null;
    if (!moved) return;
    nav.style.transition = nav.style.transform = '';
    const fast = e.timeStamp - d.t < 100 && d.v > 0.5;
    if (e.type === 'pointerup' && (fast || d.offset > nav.offsetHeight * 0.4)) btn.click();
  };
  nav.addEventListener('pointerup', end);
  nav.addEventListener('pointercancel', end);
  nav.addEventListener('click', e => { if (moved) { e.preventDefault(); moved = false; } }, true);
  addEventListener('keydown', e => { if (e.key === 'Escape' && nav.classList.contains('is-open')) btn.click(); });
});
