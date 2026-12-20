import { apiFetch } from '../js/api.js';
import { renderLayout } from '../js/layout.js';
import { PAGES } from '../js/config.js';
import { isLoggedIn, isCreator, currentUserId, handleAuthError } from '../js/session.js';
import { setText, setBusy, coverElement, categoryBadge, makeBadge } from '../js/ui.js';

const $ = (id) => document.getElementById(id);
const mediaId = new URLSearchParams(location.search).get('id');
const BADGE_NEUTRAL = 'inline-flex items-center border-2 border-border px-gutter-sm py-gutter-xs font-label text-label-sm uppercase bg-surface text-on-surface';
const LABEL_ADD = 'Tambah ke Koleksi';
const LABEL_REMOVE = 'Hapus dari Koleksi';

let media = null;
let inCollection = false;

renderLayout({ active: 'katalog' });

if (!mediaId) {
  showError('Konten tidak ditemukan.');
} else {
  init();
}

async function init() {
  try {
    await loadMedia();
    if (isLoggedIn()) await loadCollectionState();
    render();
    $('detail-loading').hidden = true;
    $('detail-content').hidden = false;
  } catch (err) {
    if (handleAuthError(err)) return;
    showError(err.status === 404 ? 'Konten tidak ditemukan.' : `Gagal memuat konten: ${err.message}`);
  }
}

async function loadMedia() {
  const body = await apiFetch(`/media/${mediaId}`);
  media = body.data;
}

async function loadCollectionState() {
  const body = await apiFetch(`/users/${currentUserId()}/collection`);
  inCollection = (body.data?.media ?? []).some((item) => item.id === media.id);
}

function showError(message) {
  $('detail-loading').hidden = true;
  setText($('detail-error-msg'), message);
  $('detail-error').hidden = false;
}

function render() {
  $('detail-cover').replaceChildren(coverElement(media));
  $('detail-badges').replaceChildren(
    categoryBadge(media.category),
    makeBadge(`${media.users.length} koleksi`, BADGE_NEUTRAL),
  );
  $('detail-year').textContent = media.year;
  $('detail-title').textContent = media.title;
  $('detail-sub').textContent = [media.studio, media.creator].filter(Boolean).join(' • ');

  renderSpecs();
  renderUsers();
  renderCollectButton();

  if (isCreator()) {
    $('creator-panel').hidden = false;
    $('detail-edit-link').href = `${PAGES.formKonten}?id=${media.id}`;
  }
}

function renderSpecs() {
  const items = [
    ['Negara', media.country],
    ['Genre', media.genre],
    ['Volume', media.total_volumes],
    ['Chapter', media.total_chapters],
    ['Durasi', media.duration_minutes ? `${media.duration_minutes} menit` : null],
  ].filter(([, value]) => value !== null && value !== undefined && value !== '');

  $('detail-specs').replaceChildren(...items.map(([label, value]) => {
    const wrap = document.createElement('div');
    const dt = document.createElement('dt');
    dt.className = 'font-label text-label-sm uppercase';
    dt.textContent = label;
    const dd = document.createElement('dd');
    dd.className = 'font-body text-body-md tabular-nums';
    dd.textContent = value;
    wrap.append(dt, dd);
    return wrap;
  }));
}

function renderUsers() {
  const names = media.users.map((user) => user.name);
  $('detail-users-empty').hidden = names.length > 0;
  $('detail-users-list').replaceChildren(...names.map((name) => {
    const li = document.createElement('li');
    li.className = 'py-gutter-sm border-b-2 border-border font-body text-body-lg';
    li.textContent = name;
    return li;
  }));
}

function renderCollectButton() {
  const button = $('detail-collect-btn');
  const loginLink = $('detail-collect-login');

  if (!isLoggedIn()) {
    button.hidden = true;
    loginLink.hidden = false;
    loginLink.href = `${PAGES.login}?next=${encodeURIComponent(location.pathname + location.search)}`;
    return;
  }

  loginLink.hidden = true;
  button.hidden = false;
  button.textContent = inCollection ? LABEL_REMOVE : LABEL_ADD;
}

$('detail-collect-btn').addEventListener('click', async () => {
  const button = $('detail-collect-btn');
  setText($('detail-message'), '');
  setBusy(button, true, 'Memproses...', inCollection ? LABEL_REMOVE : LABEL_ADD);

  try {
    const userId = currentUserId();
    if (inCollection) {
      await apiFetch(`/users/${userId}/collection/${media.id}`, { method: 'DELETE' });
    } else {
      await apiFetch(`/users/${userId}/collection`, { method: 'POST', body: { media_id: media.id } });
    }
    inCollection = !inCollection;
    await loadMedia();
    render();
  } catch (err) {
    if (handleAuthError(err)) return;
    if (err.status === 409) inCollection = true; // sudah ada di koleksi
    if (err.status === 404) inCollection = false; // sudah tidak ada di koleksi
    setText($('detail-message'), err.message);
  } finally {
    setBusy(button, false, 'Memproses...', inCollection ? LABEL_REMOVE : LABEL_ADD);
  }
});

$('detail-delete-btn').addEventListener('click', async () => {
  if (!confirm(`Hapus konten "${media.title}"? Tindakan ini tidak bisa dibatalkan.`)) return;

  const button = $('detail-delete-btn');
  setBusy(button, true, 'Menghapus...', 'Hapus Karya');

  try {
    await apiFetch(`/creator/media/${media.id}`, { method: 'DELETE' });
    location.href = PAGES.creator;
  } catch (err) {
    if (handleAuthError(err)) return;
    setText($('detail-message'), err.message);
    setBusy(button, false, 'Menghapus...', 'Hapus Karya');
  }
});
