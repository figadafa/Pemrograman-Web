import { apiFetch } from '../js/api.js';
import { renderLayout } from '../js/layout.js';
import { PAGES } from '../js/config.js';
import { requireCreator, handleAuthError } from '../js/session.js';
import { setText, setBusy, coverElement, categoryBadge, makeBadge, renderPagination } from '../js/ui.js';

const $ = (id) => document.getElementById(id);
const state = { page: 1 };
let pending = null;

renderLayout({ active: 'creator' });

if (requireCreator()) {
  init();
}

function init() {
  $('modal-cancel').addEventListener('click', closeDelete);
  $('modal-confirm').addEventListener('click', confirmDelete);
  $('delete-modal').addEventListener('click', (e) => {
    if (e.target.id === 'delete-modal') closeDelete();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeDelete();
  });
  $('cs-retry-btn').addEventListener('click', () => loadList(state.page));

  loadList(1);
}

function showState(name) {
  $('cs-list').hidden = name !== 'list';
  $('cs-loading').hidden = name !== 'loading';
  $('cs-empty').hidden = name !== 'empty';
  $('cs-error').hidden = name !== 'error';
  $('cs-pagination').hidden = name !== 'list';
}

async function loadList(page) {
  state.page = page;
  showState('loading');

  try {
    const body = await apiFetch(`/creator/media?page=${page}`);
    const items = body.data ?? [];

    // Jika halaman ini kosong setelah hapus, mundur ke halaman sebelumnya.
    if (items.length === 0 && page > 1) {
      loadList(page - 1);
      return;
    }

    $('cs-list').replaceChildren(...items.map(buildRow));

    if (items.length === 0) {
      showState('empty');
      return;
    }

    showState('list');
    renderPagination($('cs-pagination'), body.meta, loadList);
  } catch (err) {
    if (handleAuthError(err)) return;
    setText($('cs-error-msg'), `Gagal memuat konten: ${err.message}`);
    showState('error');
  }
}

function buildRow(item) {
  const row = document.createElement('article');
  row.className = 'bg-surface border-2 border-border p-gutter-md flex flex-col md:flex-row items-stretch md:items-center justify-between gap-gutter-md';

  const left = document.createElement('div');
  left.className = 'flex items-center gap-gutter-md';

  const cover = document.createElement('div');
  cover.className = 'w-24 shrink-0';
  cover.appendChild(coverElement(item));

  const info = document.createElement('div');
  info.className = 'flex flex-col gap-gutter-xs';

  const title = document.createElement('h2');
  title.className = 'font-title text-title-lg uppercase';
  title.textContent = item.title;

  const meta = document.createElement('div');
  meta.className = 'flex flex-wrap items-center gap-gutter-sm';
  const year = document.createElement('span');
  year.className = 'font-mono text-mono-sm tabular-nums';
  year.textContent = item.year;
  meta.append(categoryBadge(item.category), year);

  info.append(title, meta);
  left.append(cover, info);

  const actions = document.createElement('div');
  actions.className = 'flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm';

  const edit = document.createElement('a');
  edit.href = `${PAGES.formKonten}?id=${item.id}`;
  edit.className = 'bg-secondary text-on-secondary border-2 border-border px-gutter-lg py-gutter-sm font-label text-label-lg uppercase text-center transition-colors duration-state-change hover:bg-on-surface hover:text-surface';
  edit.textContent = 'Edit';

  const remove = document.createElement('button');
  remove.type = 'button';
  remove.className = 'bg-destructive text-on-destructive border-2 border-border px-gutter-lg py-gutter-sm font-label text-label-lg uppercase cursor-pointer transition-colors duration-state-change hover:bg-on-surface hover:text-surface';
  remove.textContent = 'Hapus';
  remove.addEventListener('click', () => openDelete(item));

  actions.append(edit, remove);
  row.append(left, actions);
  return row;
}

function openDelete(item) {
  pending = item;
  $('modal-title').textContent = `Hapus konten "${item.title}"? Tindakan ini tidak bisa dibatalkan.`;
  $('delete-modal').hidden = false;
  $('modal-confirm').focus();
}

function closeDelete() {
  pending = null;
  $('delete-modal').hidden = true;
}

async function confirmDelete() {
  if (!pending) return;
  const item = pending;
  const button = $('modal-confirm');
  setText($('cs-action-msg'), '');
  setBusy(button, true, 'Menghapus...', 'Hapus');

  try {
    await apiFetch(`/creator/media/${item.id}`, { method: 'DELETE' });
    closeDelete();
    loadList(state.page);
  } catch (err) {
    closeDelete();
    if (handleAuthError(err)) return;
    setText($('cs-action-msg'), `Gagal menghapus "${item.title}": ${err.message}`);
  } finally {
    setBusy(button, false, 'Menghapus...', 'Hapus');
  }
}
