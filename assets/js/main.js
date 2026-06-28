// JC MotoDrive – Main JS
document.addEventListener('DOMContentLoaded', () => {

  // Auto-hide alerts
  document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity .5s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 500);
    }, 4000);
  });

  // Quantity controls
  document.querySelectorAll('.qty-btn-minus').forEach(btn => {
    btn.addEventListener('click', () => {
      const inp = btn.parentElement.querySelector('.qty-val');
      if (inp) inp.value = Math.max(1, parseInt(inp.value) - 1);
    });
  });
  document.querySelectorAll('.qty-btn-plus').forEach(btn => {
    btn.addEventListener('click', () => {
      const inp = btn.parentElement.querySelector('.qty-val');
      const max = parseInt(inp?.max || 999);
      if (inp) inp.value = Math.min(max, parseInt(inp.value) + 1);
    });
  });

  // Navbar active highlight
  const current = window.location.pathname.split('/').pop();
  document.querySelectorAll('.nav-links a').forEach(a => {
    if (a.getAttribute('href')?.includes(current) && current) {
      a.classList.add('active');
    }
  });

  // Confirm delete
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      if (!confirm(el.dataset.confirm || 'Are you sure?')) e.preventDefault();
    });
  });

  // Image fallback (in case onerror not supported inline)
  document.querySelectorAll('img[data-fallback]').forEach(img => {
    img.addEventListener('error', () => {
      img.src = img.dataset.fallback;
    });
  });

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const target = document.querySelector(a.getAttribute('href'));
      if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
    });
  });

});
