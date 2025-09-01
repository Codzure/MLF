(function() {
  // Countdown to next Saturday 10:00
  function getNextSaturdayAt10() {
    const now = new Date();
    const target = new Date(now);
    const daysUntilSat = (6 - now.getDay() + 7) % 7;
    if (daysUntilSat === 0 && now.getHours() < 10) {
      target.setHours(10, 0, 0, 0);
    } else {
      target.setDate(now.getDate() + (daysUntilSat || 7));
      target.setHours(10, 0, 0, 0);
    }
    return target.getTime();
  }

  function updateCountdown() {
    const t = getNextSaturdayAt10();
    const now = Date.now();
    let diff = Math.max(0, t - now);
    const d = Math.floor(diff / (1000 * 60 * 60 * 24));
    diff %= (1000 * 60 * 60 * 24);
    const h = Math.floor(diff / (1000 * 60 * 60));
    diff %= (1000 * 60 * 60);
    const m = Math.floor(diff / (1000 * 60));
    diff %= (1000 * 60);
    const s = Math.floor(diff / 1000);
    const set = (id, val) => {
      const el = document.getElementById(id);
      if (el) el.textContent = String(val).padStart(2, '0');
    };
    set('days', d);
    set('hours', h);
    set('minutes', m);
    set('seconds', s);
  }

  // Back to top
  function handleScroll() {
    const btn = document.getElementById('backToTop');
    if (!btn) return;
    if (window.scrollY > 300) {
      btn.classList.add('show');
    } else {
      btn.classList.remove('show');
    }
  }

  window.addEventListener('scroll', handleScroll);
  document.addEventListener('click', function(e) {
    const btn = e.target.closest('#backToTop');
    if (btn) {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  });

  // Init
  document.addEventListener('DOMContentLoaded', function() {
    updateCountdown();
    setInterval(updateCountdown, 1000);
    handleScroll();
  });
})();


