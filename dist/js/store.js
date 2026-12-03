// Health Way (طريق الصحة) store: the thread, the country, the catalogue and the product thread.
// Vanilla module, loaded after the kit (kit/system.js, motion.js, layout.js). No dependencies.

const root = document.documentElement;
const isStatic = root.dataset.store === 'static';   // the dist/ mockup; the PHP pages leave it off
const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const readJSON = id => { try { return JSON.parse(document.getElementById(id)?.textContent || 'null'); } catch { return null; } };

// the PHP pages set these on <html>: the distributor's number, the site address and where the pictures live
const SITE = { origin: root.dataset.origin || 'http://health.happiness2u.com', wa: root.dataset.wa || '96181517910' };
const IMG = root.dataset.imgBase ?? 'img/products/';
const FLAGS = root.dataset.flagBase ?? 'img/flags/';
const MARKS = { 1: 'coffee', 2: 'pill', 3: 'droplet', 4: 'sparkles' };
const COUNTRY_AR = { 1: 'تركيا', 2: 'السعودية', 3: 'الأردن', 4: 'الإمارات', 5: 'قطر', 11: 'العراق', 12: 'لبنان' };

// one of a product: the message the PHP pages and every card write; two or more: the count and the total join it
const money = n => String(+n.toFixed(2));
export const orderText = (p, q = 1) => {
  const link = `الرابط: ${SITE.origin}/index.php?product=${p.id}`;
  if (q <= 1) return `مرحبا اريد أن أطلب: ${p.name}\nالسعر: ${p.price} دولار\n${link}\nشكرا جزيلا`;
  const unit = parseFloat(p.price);
  const total = Number.isFinite(unit) ? `\nالمجموع: ${money(unit * q)} دولار` : '';
  return `مرحبا اريد أن أطلب: ${p.name}\nالكمية: ${q}\nالسعر: ${p.price} دولار للوحدة${total}\n${link}\nشكرا جزيلا`;
};
export const orderHref = (p, q = 1) => `https://wa.me/${SITE.wa}?text=${encodeURIComponent(orderText(p, q))}`;
const esc = s => String(s).replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' })[c]);
// the order message as the shopper reads it: one line a row, the link kept left to right
const msgHTML = (p, q = 1) => orderText(p, q).split('\n').map(line => {
  const at = line.indexOf('http');
  return at < 0 ? `<span class="msg-line">${esc(line)}</span>`
    : `<span class="msg-line">${esc(line.slice(0, at))}<bdi class="msg-url" dir="ltr">${esc(line.slice(at))}</bdi></span>`;
}).join('');
const markHTML = cat => `<span class="mark-cat" data-cat="${cat}"><svg class="ic" aria-hidden="true" focusable="false"><use href="#i-${MARKS[cat]}"></use></svg></span>`;
const countWord = n => (n > 10 ? 'منتجاً' : n === 1 ? 'منتج' : n === 2 ? 'منتجان' : 'منتجات');

// ---------------------------------------------------------------- the kit's English labels, in Arabic
$$('.nav__expand').forEach(btn => {
  const label = btn.closest('.nav__item')?.querySelector('.nav__link')?.textContent.trim() || '';
  btn.setAttribute('aria-label', `اعرض روابط ${label}`);
});

// ---------------------------------------------------------------- timestamps: the time now, as a message shows it
const now = new Date();
const hhmm = `${now.getHours()}:${String(now.getMinutes()).padStart(2, '0')}`;
$$('time[data-now]').forEach(t => { t.textContent = hhmm; t.dateTime = now.toISOString(); });

// ---------------------------------------------------------------- the country (where the prices come from): always lit
const setCountry = (id, flag) => {
  const name = COUNTRY_AR[id];
  if (!name) return;
  $$('[data-country-name]').forEach(el => { el.textContent = name; });
  $$('img[data-country-flag]').forEach(img => { img.src = `${FLAGS}${flag}`; });
  $$('.country__opt').forEach(a => { if (Number(a.dataset.countryId) === id) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current'); });
  $$('.country__btn').forEach(b => b.setAttribute('aria-label', `بلد الأسعار: ${name}`));
};
$$('[data-country]').forEach(menu => {
  menu.addEventListener('click', e => {
    const opt = e.target.closest('.country__opt');
    if (!opt) return;
    if (isStatic) {
      // the mockup has one price list: the country changes its labels, the PHP page reloads with ?country=N
      e.preventDefault();
      const id = Number(opt.dataset.countryId);
      try { localStorage.setItem('hw-country', JSON.stringify({ id, flag: opt.dataset.flag })); } catch {}
      setCountry(id, opt.dataset.flag);
    }
    menu.open = false;
    menu.querySelector('summary')?.focus();
  });
});
document.addEventListener('click', e => { $$('[data-country][open]').forEach(d => { if (!d.contains(e.target)) d.open = false; }); });
document.addEventListener('keydown', e => {
  if (e.key !== 'Escape') return;
  $$('[data-country][open]').forEach(d => { d.open = false; d.querySelector('summary')?.focus(); });
});
if (isStatic) {
  try { const saved = JSON.parse(localStorage.getItem('hw-country') || 'null'); if (saved) setCountry(saved.id, saved.flag); } catch {}
}

// ---------------------------------------------------------------- the order is a message: sending it ticks it
document.addEventListener('click', e => {
  const link = e.target.closest('a.btn--order');
  if (!link) return;
  const scope = link.closest('[data-thread], [data-pthread]');
  const ticks = scope?.querySelector('[data-ticks]');
  if (!ticks) return;
  ticks.classList.add('is-sent');
  ticks.setAttribute('aria-label', 'فُتحت في واتساب');
  ticks.innerHTML = '<svg class="ic" aria-hidden="true" focusable="false"><use href="#i-checks"></use></svg>';
});
// ---------------------------------------------------------------- how many: the hero and the product thread share one control
const qtyOf = scope => Number($('[data-qty-n]', scope)?.textContent) || 1;
const setQty = (scope, q) => {
  const out = $('[data-qty-n]', scope);
  if (!out) return 1;
  q = Math.min(99, Math.max(1, q));
  out.textContent = String(q);
  $('[data-qty="-1"]', scope).disabled = q <= 1;
  $('[data-qty="1"]', scope).disabled = q >= 99;
  return q;
};
document.addEventListener('click', e => {
  const b = e.target.closest('[data-qty]');
  if (!b || b.disabled) return;
  const scope = b.closest('[data-thread], [data-pthread]');
  if (!scope) return;
  const q = setQty(scope, qtyOf(scope) + Number(b.dataset.qty));
  scope.dispatchEvent(new CustomEvent('hw:qty', { detail: q }));
});
// the order bubble was rewritten: one soft pulse, restarted on every press
const pulse = el => { if (!el || reduce) return; el.classList.remove('is-updated'); void el.offsetWidth; el.classList.add('is-updated'); };

const resetTicks = scope => {
  const ticks = scope?.querySelector('[data-ticks]');
  if (!ticks) return;
  ticks.classList.remove('is-sent');
  ticks.setAttribute('aria-label', 'لم تُرسل بعد');
  ticks.innerHTML = '<svg class="ic" aria-hidden="true" focusable="false"><use href="#i-check"></use></svg>';
};

// ---------------------------------------------------------------- home: the hero thread
const thread = $('[data-thread]');
if (thread) {
  const items = readJSON('thread-data') || [];
  const byId = Object.fromEntries(items.map(p => [p.id, p]));
  let current = items[0];
  const status = $('[data-status]', thread);
  const photo = $('.chat__photo', thread);
  const order = $('.thread__order', thread);
  // the header says what the distributor is doing, as a chat does
  const typing = on => {
    if (!status) return;
    status.textContent = on ? 'يكتب…' : status.dataset.idle;
    status.classList.toggle('is-typing', on);
  };
  const ready = () => { thread.classList.add('is-ready'); typing(false); };
  if (reduce || !root.classList.contains('m-enter') || root.classList.contains('thread-safe')) ready();
  else { typing(true); setTimeout(ready, 600); }   // "typing", then the distributor's photo

  // the message and its link: the product picked and how many
  const write = () => {
    const q = qtyOf(thread);
    $('[data-order-msg]', thread).innerHTML = msgHTML(current, q);
    $('[data-order-link]', thread).href = orderHref(current, q);
    resetTicks(thread);
  };
  const fill = p => {
    current = p;
    const img = $('[data-t="img"]', thread);
    img.src = `${IMG}${p.img}`; img.alt = p.name;
    $('[data-t="cat"]', thread).innerHTML = `${markHTML(p.cat)}<span>${esc(p.catName)}</span>`;
    const name = $('[data-t="name"]', thread);
    name.textContent = p.name;
    // the links keep their page (index.html in the mockup, index.php on the server); only the product changes
    const url = new URL(name.getAttribute('href'), location.href);
    url.searchParams.set('product', p.id);
    name.href = $('[data-t="link"]', thread).href = url.href;
    $('.thread__price .price__n', thread).textContent = `$${p.price}`;
    write();
  };
  thread.addEventListener('click', e => {
    const chip = e.target.closest('[data-pick]');
    if (!chip || chip.getAttribute('aria-pressed') === 'true') return;
    const p = byId[chip.dataset.pick];
    if (!p) return;
    $$('[data-pick]', thread).forEach(c => c.setAttribute('aria-pressed', String(c === chip)));
    const pre = new Image(); pre.src = `${IMG}${p.img}`;
    if (reduce) { fill(p); return; }
    // the old photo and message fade, the distributor "types", the new photo arrives from its tail
    thread.classList.add('is-swapping');
    typing(true);
    setTimeout(() => {
      fill(p);
      typing(false);
      photo?.classList.remove('is-new'); void photo?.offsetWidth; photo?.classList.add('is-new');
      requestAnimationFrame(() => thread.classList.remove('is-swapping'));
    }, 420);
  });
  thread.addEventListener('hw:qty', () => { write(); pulse(order); });
}

// ---------------------------------------------------------------- the catalogue: filter, pages, view
const grid = $('[data-grid]');
const PER_PAGE = 12;
if (grid) {
  const cards = $$('.pcard', grid);
  const pager = $('[data-pager]');
  const empty = $('[data-empty]');
  const title = $('[data-catalogue-title]');
  const count = $('[data-count]');
  const word = $('[data-count-word]');
  const baseTitle = document.title;

  const state = () => {
    const q = new URLSearchParams(location.search);
    return { cat: Number(q.get('category')) || 0, page: Math.max(1, Number(q.get('page')) || 1) };
  };
  const urlFor = (cat, page) => {
    const q = new URLSearchParams(location.search);
    q.delete('product');
    cat ? q.set('category', cat) : q.delete('category');
    page > 1 ? q.set('page', page) : q.delete('page');
    const s = q.toString();
    return `${location.pathname}${s ? `?${s}` : ''}`;
  };

  const render = () => {
    const { cat, page } = state();
    const shown = cards.filter(c => !cat || Number(c.dataset.cat) === cat);
    const pages = Math.max(1, Math.ceil(shown.length / PER_PAGE));
    const at = Math.min(page, pages);
    cards.forEach(c => { c.hidden = true; });
    shown.slice((at - 1) * PER_PAGE, at * PER_PAGE).forEach(c => { c.hidden = false; });
    if (empty) empty.hidden = shown.length > 0;
    if (count) count.textContent = shown.length;
    if (word) word.textContent = countWord(shown.length);

    // where you are is lit: the category in the legend, its name in the h1
    let catName = '';
    $$('.legend [data-filter]').forEach(a => {
      const on = (a.dataset.filter === 'all' && !cat) || Number(a.dataset.filter) === cat;
      if (on) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
      if (on && cat) catName = a.querySelector('span:not(.mark-cat):not(.chip__n)')?.textContent || '';
    });
    if (title) title.textContent = catName || 'كل منتجات DXN';
    // the lit chip stays in view in the phone's scrolling row (the row scrolls, never the page)
    const legend = $('.legend'); const lit = legend?.querySelector('[aria-current]');
    if (legend && lit && legend.scrollWidth > legend.clientWidth) {
      const l = lit.getBoundingClientRect(), r = legend.getBoundingClientRect();
      if (l.left < r.left || l.right > r.right) legend.scrollLeft += (l.left + l.width / 2) - (r.left + r.width / 2);
    }
    document.title = catName ? `${catName}: منتجات DXN | طريق الصحة` : baseTitle;

    if (!pager) return;
    pager.hidden = pages < 2;
    if (pages < 2) { pager.innerHTML = ''; return; }
    const arrow = '<svg class="ic" aria-hidden="true" focusable="false"><use href="#i-arrow"></use></svg>';
    let html = `<a class="pager__step" href="${urlFor(cat, at - 1)}" data-page="${at - 1}" ${at === 1 ? 'aria-disabled="true" tabindex="-1"' : ''}><svg class="ic" aria-hidden="true" style="transform:scaleX(-1)"><use href="#i-arrow"></use></svg>السابقة</a>`;
    for (let i = 1; i <= pages; i++) {
      html += `<a href="${urlFor(cat, i)}" data-page="${i}" ${i === at ? 'aria-current="page"' : ''} aria-label="الصفحة ${i}">${i}</a>`;
    }
    html += `<a class="pager__step" href="${urlFor(cat, at + 1)}" data-page="${at + 1}" ${at === pages ? 'aria-disabled="true" tabindex="-1"' : ''}>التالية${arrow}</a>`;
    pager.innerHTML = html;
  };

  const go = (url, focusTop) => {
    history.pushState({}, '', url);
    render();
    if (focusTop) {
      const head = $('.catalogue__head');
      head?.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
    }
  };
  pager?.addEventListener('click', e => {
    const a = e.target.closest('a[data-page]');
    if (!a || a.getAttribute('aria-disabled') === 'true') return;
    e.preventDefault();
    go(a.getAttribute('href'), true);
  });
  $('.legend')?.addEventListener('click', e => {
    const a = e.target.closest('a[data-filter]');
    if (!a || !grid.querySelector('.pcard')) return;
    e.preventDefault();
    go(urlFor(a.dataset.filter === 'all' ? 0 : Number(a.dataset.filter), 1), false);
  });

  // grid or list, kept for the next visit
  const setView = v => {
    grid.dataset.view = v;
    $$('.view-toggle [data-view]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.view === v)));
  };
  $$('.view-toggle [data-view]').forEach(b => b.addEventListener('click', () => {
    setView(b.dataset.view);
    try { localStorage.setItem('hw-view', b.dataset.view); } catch {}
  }));
  try { const v = localStorage.getItem('hw-view'); if (v === 'list' || v === 'grid') setView(v); } catch {}

  render();
  addEventListener('popstate', render);
  document.addEventListener('hw:render', render);
}

// ---------------------------------------------------------------- the product thread: index.html?product=N opens it, Back closes it
const dialog = $('[data-pthread]');
if (dialog) {
  const all = readJSON('catalog-data') || [];
  const byId = Object.fromEntries(all.map(p => [p.id, p]));
  let opener = null;
  let pushed = false;
  let current = null;

  const write = () => {
    if (!current) return;
    const q = qtyOf(dialog);
    $('[data-p="msg"]', dialog).innerHTML = msgHTML(current, q);
    $('[data-p="order"]', dialog).href = orderHref(current, q);
    resetTicks(dialog);
  };
  const fill = p => {
    current = p;
    const img = $('[data-p="img"]', dialog);
    img.src = `${IMG}${p.img}`; img.alt = p.name;
    $('[data-p="cat"]', dialog).innerHTML = `${markHTML(p.cat)}<span>${esc(p.catName)}</span>`;
    $('[data-p="name"]', dialog).textContent = p.name;
    $('[data-p="desc"]', dialog).textContent = p.desc || 'لا يوجد وصف لهذا المنتج بعد. اسأل الموزع عنه في رسالة الطلب.';
    $('[data-p="price"]', dialog).textContent = `$${p.price}`;
    setQty(dialog, 1);   // every product opens at one
    write();
  };
  dialog.addEventListener('hw:qty', () => { write(); pulse($('.thread__order', dialog)); });
  const productParam = () => Number(new URLSearchParams(location.search).get('product')) || 0;
  const open = (id, push) => {
    const p = byId[id];
    if (!p) return;
    fill(p);
    if (push) {
      const q = new URLSearchParams(location.search); q.set('product', id);
      history.pushState({ product: id }, '', `${location.pathname}?${q}`);
      pushed = true;
    }
    if (!dialog.open) dialog.showModal();
    document.title = `${p.name} | طريق الصحة`;
    $('[data-close]', dialog)?.focus();
  };
  const shut = () => { if (dialog.open) dialog.close(); };

  document.addEventListener('click', e => {
    const a = e.target.closest('[data-open-product]');
    if (!a || e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1) return;
    e.preventDefault();
    opener = a.closest('.pcard')?.querySelector('.pcard__name a') || a;
    open(Number(a.dataset.openProduct), true);
  });
  $('[data-close]', dialog)?.addEventListener('click', () => shut());
  dialog.addEventListener('click', e => { if (e.target === dialog) shut(); });   // the backdrop
  dialog.addEventListener('close', () => {
    if (productParam()) {
      if (pushed) { pushed = false; history.back(); }
      else {
        const q = new URLSearchParams(location.search); q.delete('product');
        const s = q.toString();
        history.replaceState({}, '', `${location.pathname}${s ? `?${s}` : ''}`);
      }
    }
    document.dispatchEvent(new Event('hw:render'));
    opener?.focus();
  });
  addEventListener('popstate', () => {
    const id = productParam();
    if (id) open(id, false);
    else { pushed = false; shut(); }
  });
  if (productParam()) open(productParam(), false);
}

// ---------------------------------------------------------------- a signed-in distributor copies their store link
$$('[data-share]').forEach(btn => {
  const label = btn.querySelector('span');
  const idle = label?.textContent || '';
  btn.addEventListener('click', async () => {
    const url = new URL(btn.dataset.share, location.href);
    const id = Number(new URLSearchParams(location.search).get('product'));
    if (id && btn.closest('[data-pthread]')) url.searchParams.set('product', id);
    let ok = false;
    try { await navigator.clipboard.writeText(url.href); ok = true; } catch {}
    if (!label) return;
    label.textContent = ok ? 'نُسخ الرابط' : url.href;
    if (ok) setTimeout(() => { label.textContent = idle; }, 2400);
  });
});
