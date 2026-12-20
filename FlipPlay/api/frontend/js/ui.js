import { PAGES } from './config.js';

const BADGE_BASE = 'inline-flex items-center border-2 border-border px-gutter-sm py-gutter-xs font-label text-label-sm uppercase';
const CATEGORY_CLASS = {
  Anime: 'bg-surface text-on-surface',
  Drama: 'bg-surface text-on-surface',
  Manga: 'bg-surface text-on-surface',
  'Light Novel': 'bg-surface text-on-surface',
};

// Teks kosong menyembunyikan elemen.
export function setText(el, text) {
  el.textContent = text ?? '';
  el.hidden = !text;
}

export function setBusy(button, busy, busyLabel, idleLabel) {
  button.disabled = busy;
  button.textContent = busy ? busyLabel : idleLabel;
}

export function makeBadge(text, className) {
  const span = document.createElement('span');
  span.className = className;
  span.textContent = text;
  return span;
}

export function categoryBadge(category) {
  return makeBadge(category, `${BADGE_BASE} ${CATEGORY_CLASS[category] ?? 'bg-surface text-on-surface'}`);
}

// Teks dari API selalu lewat textContent, bukan innerHTML, supaya aman dari XSS.
const FALLBACK_COVER = `
<svg viewBox="0 0 320 180" class="w-full h-full" aria-hidden="true">
  <rect width="320" height="180" fill="#1D3C8C"></rect>
  <circle cx="110" cy="90" r="52" fill="#F7B538" stroke="#000000" stroke-width="4"></circle>
  <polygon points="180,35 270,145 130,145" fill="#D62828" stroke="#000000" stroke-width="4"></polygon>
</svg>`;

export function coverElement(item) {
  const wrap = document.createElement('div');
  wrap.className = 'aspect-video w-full border-b-2 border-border bg-bauhaus-blue overflow-hidden';
  if (item.thumbnail_url) {
    const img = document.createElement('img');
    img.src = item.thumbnail_url;
    img.alt = `Sampul ${item.title}`;
    img.className = 'w-full h-full object-cover';
    wrap.appendChild(img);
  } else {
    wrap.innerHTML = FALLBACK_COVER; // konstanta lokal, bukan data dari API
  }
  return wrap;
}

export function buildCard(item) {
  const card = document.createElement('a');
  card.href = `${PAGES.detail}?id=${item.id}`;
  card.className = 'bg-surface text-on-surface border-2 border-border flex flex-col h-full transition-colors duration-state-change hover:bg-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-bauhaus-blue';

  const body = document.createElement('div');
  body.className = 'p-gutter-md flex flex-col gap-gutter-sm flex-1';

  const top = document.createElement('div');
  top.className = 'flex items-center gap-gutter-xs';
  const year = document.createElement('span');
  year.className = 'font-mono text-mono-sm tabular-nums text-on-surface/70';
  year.textContent = item.year;
  top.append(categoryBadge(item.category), year);

  const title = document.createElement('h2');
  title.className = 'font-title text-title-lg leading-tight';
  title.textContent = item.title;

  const sub = document.createElement('p');
  sub.className = 'font-body text-body-md';
  sub.textContent = [item.studio, item.creator].filter(Boolean).join(' • ');

  body.append(top, title, sub);

  const foot = document.createElement('div');
  foot.className = 'px-gutter-md pb-gutter-md pt-gutter-sm border-t-2 border-border flex items-center justify-between';
  foot.appendChild(makeBadge(`${item.users?.length ?? 0} koleksi`, `${BADGE_BASE} bg-bauhaus-yellow text-on-secondary`));

  card.append(coverElement(item), body, foot);
  return card;
}

// Pagination dari meta Laravel: current_page dan last_page.
export function renderPagination(nav, meta, onPage) {
  nav.innerHTML = '';
  if (!meta) return;

  const buttonClass = (disabled) =>
    `min-h-11 bg-secondary text-on-secondary border-2 border-border px-gutter-lg py-gutter-sm font-label text-label-lg uppercase ${
      disabled ? 'opacity-40 cursor-not-allowed border-dashed' : 'cursor-pointer transition-colors duration-state-change hover:bg-on-surface hover:text-surface'
    }`;

  const prev = document.createElement('button');
  prev.type = 'button';
  prev.textContent = 'Sebelumnya';
  prev.disabled = meta.current_page <= 1;
  prev.className = buttonClass(prev.disabled);
  prev.addEventListener('click', () => onPage(meta.current_page - 1));

  const next = document.createElement('button');
  next.type = 'button';
  next.textContent = 'Berikutnya';
  next.disabled = meta.current_page >= meta.last_page;
  next.className = buttonClass(next.disabled);
  next.addEventListener('click', () => onPage(meta.current_page + 1));

  const label = document.createElement('span');
  label.className = 'font-label text-label-lg uppercase text-center tabular-nums';
  label.textContent = `Halaman ${meta.current_page} dari ${meta.last_page}`;

  nav.append(prev, label, next);
}

// Tampilkan error 422 di bawah field yang sesuai. Error tanpa field tampil di pesan umum.
export function showFieldErrors(errors, fieldElements, generalEl) {
  const unmatched = [];
  Object.entries(errors ?? {}).forEach(([field, messages]) => {
    const el = fieldElements[field];
    if (el) setText(el, messages[0]);
    else unmatched.push(...messages);
  });
  if (unmatched.length) setText(generalEl, unmatched.join(' '));
}
