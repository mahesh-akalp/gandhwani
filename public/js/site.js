(function () {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  // ---------- Poster tabs ----------
  $$('.tab').forEach(t => t.addEventListener('click', () => {
    $$('.tab').forEach(x => x.classList.toggle('active', x === t));
    $$('.poster').forEach(p => p.hidden = p.id !== t.dataset.tab);
  }));

  // ---------- Reveal on scroll, navbar scrollspy, floating button ----------
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  if ('IntersectionObserver' in window && !reduce) {
    const io = new IntersectionObserver(es => es.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    }), { threshold: .12 });
    $$('.card,.themes li,.fmt,.reward,.timeline li,.banner,.poster,.dl').forEach(el => {
      const i = [...el.parentElement.children].indexOf(el);
      el.style.setProperty('--d', Math.min(i, 8) * 0.07 + 's');
      el.classList.add('rv'); io.observe(el);
    });
  }

  const links = $$('.nav-links a');
  if ('IntersectionObserver' in window && links.length) {
    const spy = new IntersectionObserver(es => es.forEach(e => {
      if (e.isIntersecting) links.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + e.target.id));
    }), { rootMargin: '-45% 0px -50% 0px' });
    links.forEach(a => { const s = $(a.getAttribute('href')); if (s) spy.observe(s); });
  }

  // hide the floating button over the footer so it never covers text
  const fab = $('.fab'), foot = $('.foot');
  if (fab && foot && 'IntersectionObserver' in window) {
    new IntersectionObserver(([e]) => fab.classList.toggle('hide', e.isIntersecting)).observe(foot);
  }

  // ---------- Apply popup ----------
  const modal = $('#applyModal');
  if (!modal) return;
  const form = $('#applyForm');
  const list = $('#urlList');
  const MAX_URLS = 10;

  const open = () => {
    modal.hidden = false;
    if (fab) fab.classList.add('hide');
    document.body.classList.add('lock');
    $('[name=name]', form).focus();
  };
  const close = () => {
    modal.hidden = true;
    document.body.classList.remove('lock');
    if (fab && !(foot && foot.getBoundingClientRect().top < innerHeight)) fab.classList.remove('hide');
    $('#ap-success').hidden = true; $('#ap-form-wrap').hidden = false;
  };
  $$('[data-open-apply]').forEach(b => b.addEventListener('click', open));
  $$('[data-close-apply]').forEach(b => b.addEventListener('click', close));
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.hidden) close(); });

  // multiple video links
  $('#addUrl').addEventListener('click', () => {
    if ($$('.url-row', list).length >= MAX_URLS) return;
    const row = $('.url-row', list).cloneNode(true);
    $('input', row).value = '';
    list.appendChild(row);
    $('input', row).focus();
  });
  list.addEventListener('click', e => {
    if (!e.target.classList.contains('rm')) return;
    const rows = $$('.url-row', list);
    if (rows.length > 1) e.target.closest('.url-row').remove();
    else $('input', rows[0]).value = '';
  });

  // AJAX submit
  const clearErrors = () => {
    $$('.err[data-err]', form).forEach(e => e.textContent = '');
    $$('input,textarea,select', form).forEach(i => i.classList.remove('bad'));
    $('#apError').hidden = true;
  };
  const showErr = (key, msg) => {
    const el = $(`[data-err="${key}"]`, form); if (el) el.textContent = msg;
    const inp = $(`[name="${key}"]`, form); if (inp) inp.classList.add('bad');
  };
  const fail = msg => { const m = $('#apError'); m.textContent = msg; m.hidden = false; };

  form.addEventListener('submit', async e => {
    e.preventDefault();
    clearErrors();
    const btn = $('#apSubmit'); btn.disabled = true; btn.textContent = 'Submitting…';
    try {
      const res = await fetch(form.dataset.action, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': $('input[name=_token]', form).value },
        body: new FormData(form),
      });
      const data = await res.json().catch(() => ({}));
      if (res.status === 422) {
        Object.entries(data.errors || {}).forEach(([k, v]) => showErr(k.startsWith('urls') ? 'urls' : k, v[0]));
      } else if (!res.ok) {
        fail(data.message || 'Something went wrong. Please try again.');
      } else {
        $('#ap-success-text').textContent = data.message;
        $('#ap-form-wrap').hidden = true; $('#ap-success').hidden = false;
        form.reset();
        $$('.url-row', list).slice(1).forEach(r => r.remove());
      }
    } catch (err) {
      fail('Network error. Please check your connection.');
    } finally {
      btn.disabled = false; btn.textContent = 'Submit Application';
    }
  });
})();
