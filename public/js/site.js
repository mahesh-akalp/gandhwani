(function () {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  // ---------- Poster tabs ----------
  $$('.tab').forEach(t => t.addEventListener('click', () => {
    $$('.tab').forEach(x => x.classList.toggle('active', x === t));
    $$('.poster').forEach(p => p.hidden = p.id !== t.dataset.tab);
  }));

  // ---------- Progressive enhancement: reveal, scrollspy, floating button ----------
  document.documentElement.classList.add('js');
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
  } else {
    $$('.rv').forEach(el => el.classList.add('in'));
  }

  // highlight current section in navbar
  const links = $$('.nav-links a');
  if ('IntersectionObserver' in window && links.length) {
    const spy = new IntersectionObserver(es => es.forEach(e => {
      if (e.isIntersecting) links.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + e.target.id));
    }), { rootMargin: '-45% 0px -50% 0px' });
    links.forEach(a => { const s = $(a.getAttribute('href')); if (s) spy.observe(s); });
  }

  // hide floating Contact button over the footer so it never covers text
  const fab = $('.fab'), foot = $('.foot');
  if (fab && foot && 'IntersectionObserver' in window) {
    new IntersectionObserver(([e]) => fab.classList.toggle('hide', e.isIntersecting)).observe(foot);
  }

  // ---------- Contact modal ----------
  const modal = $('#contactModal');
  if (!modal) return;
  const form = $('#contactForm');
  const list = $('#urlList');
  const MAX_URLS = 10;

  // mode: 'contact' (Contact Us buttons) or 'apply' (Apply Now buttons)
  const setMode = mode => {
    $('#f-type').value = mode;
    $$('[data-contact]', modal).forEach(el => el.textContent = el.dataset[mode]);
    $('.apply-only', modal).hidden = mode !== 'apply';
    $('#urlList input').placeholder = mode === 'apply' ? 'Paste your video link' : 'https://instagram.com/...';
    clearErrors();
    $('#cm-success').hidden = true; $('#cm-form-wrap').hidden = false;
  };
  const open = mode => {
    setMode(mode);
    modal.hidden = false; if (fab) fab.classList.add('hide'); document.body.classList.add('lock'); $('[name=name]', form).focus();
  };
  const close = () => {
    modal.hidden = true; document.body.classList.remove('lock'); if (fab) fab.classList.remove('hide');
    // reset to form view for next time
    $('#cm-success').hidden = true; $('#cm-form-wrap').hidden = false;
  };
  $$('[data-open-contact]').forEach(b => b.addEventListener('click', () => open(b.dataset.openContact === 'apply' ? 'apply' : 'contact')));
  $$('[data-close-contact]').forEach(b => b.addEventListener('click', close));
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.hidden) close(); });

  // ---------- Multiple URL fields ----------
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

  // ---------- Submit (AJAX) ----------
  const clearErrors = () => {
    $$('.err[data-err]', form).forEach(e => e.textContent = '');
    $$('input,textarea', form).forEach(i => i.classList.remove('bad'));
    $('#cmError').hidden = true;
  };
  const showErr = (key, msg) => {
    const el = $(`[data-err="${key}"]`, form);
    if (el) el.textContent = msg;
    const inp = $(`[name="${key}"]`, form); if (inp) inp.classList.add('bad');
  };

  form.addEventListener('submit', async e => {
    e.preventDefault();
    clearErrors();
    const btn = $('#cmSubmit'); btn.disabled = true; btn.textContent = 'Sending…';

    try {
      const res = await fetch(form.dataset.action || '/contact', {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': $('meta[name=csrf-token]').content },
        body: new FormData(form),
      });
      const data = await res.json().catch(() => ({}));

      if (res.status === 422) {
        Object.entries(data.errors || {}).forEach(([k, v]) => showErr(k.startsWith('urls') ? 'urls' : k, v[0]));
      } else if (!res.ok) {
        const m = $('#cmError'); m.textContent = data.message || 'Something went wrong. Please try again.'; m.hidden = false;
      } else {
        $('#cm-success-text').textContent = data.message;
        $('#cm-form-wrap').hidden = true; $('#cm-success').hidden = false;
        const keep = $('#f-type').value; form.reset(); $('#f-type').value = keep;
        $$('.url-row', list).slice(1).forEach(r => r.remove());
      }
    } catch (err) {
      const m = $('#cmError'); m.textContent = 'Network error. Please check your connection.'; m.hidden = false;
    } finally {
      btn.disabled = false; btn.textContent = btn.dataset[$('#f-type').value];
    }
  });
})();
