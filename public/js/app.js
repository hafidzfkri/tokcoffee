/* ==========================================================================
   TOKCOFFEE — app.js
   Satu file untuk semua halaman (menggantikan script.js, menu.js, aboutus.js,
   contactus.js, downloadapp.js, Login.js yang isinya banyak duplikat).
   Tiap fitur mengecek elemennya dulu, jadi aman dimuat di mana saja.
   ========================================================================== */
(() => {
  'use strict';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
  const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Navbar mobile ---------- */
  const burger = $('#nav-burger');
  const links = $('#nav-links');
  if (burger && links) {
    const setOpen = (open) => {
      burger.setAttribute('aria-expanded', String(open));
      burger.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
      links.classList.toggle('is-open', open);
    };
    burger.addEventListener('click', (e) => {
      e.stopPropagation();
      setOpen(burger.getAttribute('aria-expanded') !== 'true');
    });
    document.addEventListener('click', (e) => {
      if (!links.contains(e.target)) setOpen(false);
    });
    document.addEventListener('keydown', (e) => e.key === 'Escape' && setOpen(false));
  }

  /* ---------- Menu akun ---------- */
  const acctBtn = $('#acct-btn');
  const acctMenu = $('#acct-menu');
  if (acctBtn && acctMenu) {
    const setAcct = (open) => {
      acctBtn.setAttribute('aria-expanded', String(open));
      acctMenu.classList.toggle('is-open', open);
    };
    acctBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      setAcct(acctBtn.getAttribute('aria-expanded') !== 'true');
    });
    document.addEventListener('click', (e) => {
      if (!acctMenu.contains(e.target)) setAcct(false);
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') { setAcct(false); acctBtn.focus(); }
    });
  }

  /* ---------- Tampilkan / sembunyikan password ---------- */
  $$('[data-toggle-password]').forEach((btn) => {
    const input = document.getElementById(btn.dataset.togglePassword);
    if (!input) return;
    btn.addEventListener('click', () => {
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-pressed', String(show));
      btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    });
  });

  /* ---------- Indikator kekuatan password ---------- */
  const meter = $('[data-strength]');
  if (meter) {
    const input = document.getElementById(meter.dataset.strength);
    const label = $('.meter__label', meter);
    const texts = ['Minimal 6 karakter', 'Masih lemah', 'Lumayan', 'Kuat', 'Mantap'];
    const update = () => {
      const v = input.value;
      let score = 0;
      if (v.length >= 6) score++;
      if (v.length >= 10) score++;
      if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
      if (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) score++;
      if (!v) score = 0;
      meter.dataset.level = String(score);
      if (label) label.textContent = texts[score];
    };
    input.addEventListener('input', update);
    update();
  }

  /* ---------- Tombol submit: status loading + cegah klik ganda ---------- */
  $$('form[data-loading]').forEach((form) => {
    form.addEventListener('submit', () => {
      const btn = $('button[type="submit"]', form);
      if (!btn || !form.checkValidity()) return;
      btn.disabled = true;
      btn.dataset.label = btn.innerHTML;
      btn.textContent = form.dataset.loading;
    });
  });

  /* ---------- Halaman menu: filter, pencarian, favorit (login) ---------- */
  const grid = $('#menu-grid');
  if (grid) {
    const cards = $$('.dish', grid);
    const chips = $$('.chip[data-cat]');
    const search = $('#menu-search');
    const empty = $('#menu-empty');
    const count = $('#menu-count');
    const favKey = grid.dataset.favKey;          // hanya ada kalau user login
    const favCount = $('#fav-count');
    let cat = 'all';

    // favorit disimpan per user di perangkat ini (localStorage)
    let favs = [];
    try { favs = JSON.parse(localStorage.getItem(favKey) || '[]'); } catch { favs = []; }
    const saveFavs = () => { try { localStorage.setItem(favKey, JSON.stringify(favs)); } catch { /* mode privat */ } };

    const paintFavs = () => {
      cards.forEach((c) => {
        const b = $('[data-fav]', c);
        if (b) b.setAttribute('aria-pressed', String(favs.includes(c.dataset.slug)));
      });
      if (favCount) favCount.textContent = favs.length;
    };

    const apply = () => {
      const q = (search?.value || '').trim().toLowerCase();
      let shown = 0;
      cards.forEach((c) => {
        const inCat = cat === 'all' || (cat === 'fav' ? favs.includes(c.dataset.slug) : c.dataset.cat === cat);
        const ok = inCat && (!q || c.dataset.name.includes(q));
        c.hidden = !ok;
        if (ok) shown++;
      });
      if (empty) {
        empty.hidden = shown !== 0;
        const noFav = cat === 'fav' && !favs.length && !q;
        $('#menu-empty-title').textContent = noFav ? 'Belum ada favorit.' : 'Menu itu belum ada.';
        $('#menu-empty-text').textContent = noFav
          ? 'Tekan ikon hati di foto menu untuk menyimpannya di sini.'
          : 'Coba kata kunci lain, atau tampilkan semua menu lagi.';
      }
      if (count) count.textContent = `${shown} menu`;
    };

    const select = (value) => {
      cat = value;
      chips.forEach((c) => c.setAttribute('aria-pressed', String(c.dataset.cat === value)));
      apply();
    };

    if (favKey) {
      grid.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-fav]');
        if (!btn) return;
        const slug = btn.closest('.dish').dataset.slug;
        favs = favs.includes(slug) ? favs.filter((s) => s !== slug) : [...favs, slug];
        saveFavs();
        paintFavs();
        apply();
      });
    }

    chips.forEach((chip) => chip.addEventListener('click', () => select(chip.dataset.cat)));
    search?.addEventListener('input', apply);
    $('#menu-reset')?.addEventListener('click', () => { if (search) search.value = ''; select('all'); });

    paintFavs();
    // /menu?fav=1 langsung membuka tab favorit (link dari dashboard & dropdown akun)
    if (favKey && new URLSearchParams(location.search).get('fav') === '1') select('fav');
    else apply();
  }

  /* ---------- Halaman kontak: tab + kirim via Formspree ---------- */
  const tabs = $$('[role="tab"]');
  if (tabs.length) {
    const select = (tab) => {
      tabs.forEach((t) => {
        const on = t === tab;
        t.setAttribute('aria-selected', String(on));
        t.tabIndex = on ? 0 : -1;
        document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
      });
    };
    tabs.forEach((tab, i) => {
      tab.addEventListener('click', () => select(tab));
      tab.addEventListener('keydown', (e) => {
        const dir = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
        if (!dir) return;
        const next = tabs[(i + dir + tabs.length) % tabs.length];
        select(next); next.focus();
      });
    });
  }

  $$('form[data-formspree]').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const status = $('.form-status', form);
      const btn = $('button[type="submit"]', form);
      const idle = btn.innerHTML;
      btn.disabled = true;
      btn.textContent = 'Mengirim…';
      status.className = 'form-status';
      try {
        const res = await fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
          headers: { Accept: 'application/json' },
        });
        if (!res.ok) throw new Error(res.status);
        status.textContent = 'Pesan terkirim. Terima kasih, kami balas secepatnya!';
        status.classList.add('is-ok');
        form.reset();
      } catch {
        status.textContent = 'Pesan belum terkirim. Cek koneksi kamu lalu coba lagi.';
        status.classList.add('is-error');
      } finally {
        btn.disabled = false;
        btn.innerHTML = idle;
      }
    });
  });

  /* ---------- Halaman unduh app: langkah pemesanan ---------- */
  const stepImg = $('#step-img');
  const steps = $$('.step[data-step]');
  if (stepImg && steps.length) {
    const base = stepImg.dataset.base;
    steps.forEach((s) => s.addEventListener('click', () => {
      steps.forEach((o) => o.setAttribute('aria-pressed', String(o === s)));
      stepImg.src = `${base}/step${s.dataset.step}.webp`;
      stepImg.alt = `Layar aplikasi untuk langkah ${s.dataset.step}`;
    }));
  }

  /* ---------- Sapaan sesuai jam perangkat ---------- */
  $$('[data-greet]').forEach((el) => {
    const h = new Date().getHours();
    el.textContent = h < 11 ? 'Selamat pagi' : h < 15 ? 'Selamat siang' : h < 18 ? 'Selamat sore' : 'Selamat malam';
  });

  /* ---------- Parallax ringan kartu hero (hanya pointer halus) ---------- */
  const stage = $('[data-parallax]');
  if (stage && !reduceMotion && matchMedia('(pointer: fine)').matches) {
    let raf = 0;
    stage.addEventListener('pointermove', (e) => {
      cancelAnimationFrame(raf);
      raf = requestAnimationFrame(() => {
        const r = stage.getBoundingClientRect();
        stage.style.setProperty('--px', ((e.clientX - r.left) / r.width - 0.5).toFixed(3));
        stage.style.setProperty('--py', ((e.clientY - r.top) / r.height - 0.5).toFixed(3));
      });
    });
    stage.addEventListener('pointerleave', () => {
      stage.style.setProperty('--px', 0);
      stage.style.setProperty('--py', 0);
    });
  }
})();
