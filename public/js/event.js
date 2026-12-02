// Event page: live seat availability (polling), AJAX booking and AJAX waitlist, all via fetch() + JSON.
(function () {
  const root = document.getElementById('event-root');
  if (!root) return;
  const csrf = document.querySelector('meta[name=csrf-token]').content;
  const headers = { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' };
  const form = document.getElementById('book');
  const money = n => '$' + n.toFixed(2);

  function recalc() {
    if (!form) return;
    let n = 0, s = 0;
    form.querySelectorAll('input[data-price]').forEach(i => { const q = +i.value || 0; n += q; s += q * parseFloat(i.dataset.price); });
    document.getElementById('tot').textContent = money(s) + ' for ' + n + ' ticket' + (n === 1 ? '' : 's');
  }

  async function refresh() {
    try {
      const d = await (await fetch(root.dataset.availability, { headers: { 'Accept': 'application/json' } })).json();
      document.getElementById('left').textContent = d.left;
      if (!form) return;
      form.querySelectorAll('input[data-type]').forEach(i => {
        const t = d.types[i.dataset.type]; if (!t) return;
        i.max = Math.min(10, t.left); i.disabled = t.left < 1;
        if (+i.value > t.left) i.value = Math.max(0, t.left);
        document.getElementById('tl' + i.dataset.type).textContent = t.left < 1 ? 'Sold out' : t.left + ' left';
      });
      document.getElementById('submit').disabled = d.left < 1;
      document.getElementById('soldout').classList.toggle('d-none', d.left > 0);
      recalc();
    } catch (e) { /* offline: keep the last numbers */ }
  }

  if (form) {
    form.addEventListener('input', recalc);
    form.addEventListener('submit', async ev => {
      ev.preventDefault();
      const msg = document.getElementById('msg'), btn = document.getElementById('submit');
      btn.disabled = true; msg.replaceChildren();
      try {
        const res = await fetch(root.dataset.book, { method: 'POST', headers, body: new FormData(form) });
        const d = await res.json();
        const box = document.createElement('div');
        if (d.ok) {
          box.className = 'alert alert-success mb-0';
          const b = document.createElement('strong'); b.textContent = d.reference;
          const a = document.createElement('a'); a.href = '/tickets/' + encodeURIComponent(d.reference); a.textContent = 'View ticket';
          box.append('Booked ' + d.count + ' ticket(s) for ' + money(d.total) + '. Reference ', b, ' ', a);
          form.querySelectorAll('input[data-type]').forEach(i => i.value = 0);
        } else {
          box.className = 'alert alert-danger mb-0'; box.textContent = d.error || d.message || 'Booking failed.';
        }
        msg.replaceChildren(box);
      } catch (e) { msg.textContent = 'Network error. Please try again.'; }
      await refresh(); recalc();
    });
  }

  const wl = document.getElementById('wl');
  if (wl) wl.addEventListener('click', async () => {
    const d = await (await fetch(root.dataset.waitlist, { method: 'POST', headers })).json();
    wl.textContent = d.ok ? 'You are on the waitlist' : (d.error || d.message || 'Could not join');
    wl.disabled = !!d.ok;
  });

  setInterval(refresh, 5000);
  recalc();
})();
