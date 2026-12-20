import { apiFetch } from '../js/api.js';
import { renderLayout } from '../js/layout.js';
import { PAGES } from '../js/config.js';
import { isLoggedIn, currentUserId, redirectToLogin, handleAuthError } from '../js/session.js';
import { setText, setBusy, buildCard } from '../js/ui.js';

const $ = (id) => document.getElementById(id);

renderLayout({ active: 'koleksi' });
$('empty-to-catalog').href = PAGES.katalog;

// Halaman ini hanya untuk pengguna yang sudah login.
if (!isLoggedIn()) {
  redirectToLogin();
} else {
  loadCollection();
}

function showState(name) {
  $('collection-grid').hidden = name !== 'data';
  $('collection-loading').hidden = name !== 'loading';
  $('collection-empty').hidden = name !== 'empty';
  $('collection-error').hidden = name !== 'error';
}

// Kartu katalog + tombol hapus di bawahnya. Tombol tidak boleh di dalam <a>.
function buildCollectionItem(item) {
  const wrap = document.createElement('div');
  wrap.className = 'flex flex-col gap-gutter-sm';

  const card = buildCard(item);
  card.lastElementChild.remove(); // footer "n koleksi" tidak relevan di sini

  const button = document.createElement('button');
  button.type = 'button';
  button.textContent = 'Hapus dari Koleksi';
  button.className = 'bg-destructive text-on-destructive border-2 border-border px-gutter-md py-gutter-sm font-label text-label-lg uppercase cursor-pointer transition-colors duration-state-change hover:bg-on-surface hover:text-surface';
  button.addEventListener('click', () => removeItem(item, button));

  wrap.append(card, button);
  return wrap;
}

async function loadCollection() {
  showState('loading');
  setText($('collection-message'), '');

  try {
    const body = await apiFetch(`/users/${currentUserId()}/collection`);
    const items = body.data?.media ?? [];

    $('collection-count').textContent = `${items.length} judul`;
    $('collection-count').hidden = false;

    if (items.length === 0) {
      showState('empty');
      return;
    }

    $('collection-grid').replaceChildren(...items.map(buildCollectionItem));
    showState('data');
  } catch (err) {
    if (handleAuthError(err)) return;
    setText($('collection-error-msg'), `Gagal memuat koleksi: ${err.message}`);
    showState('error');
  }
}

async function removeItem(item, button) {
  setText($('collection-message'), '');
  setBusy(button, true, 'Menghapus...', 'Hapus dari Koleksi');

  try {
    await apiFetch(`/users/${currentUserId()}/collection/${item.id}`, { method: 'DELETE' });
    await loadCollection();
    // loadCollection mengosongkan pesan; tampilkan konfirmasi setelah daftar dimuat ulang.
    setText($('collection-message'), `"${item.title}" dihapus dari koleksi.`);
  } catch (err) {
    if (handleAuthError(err)) return;
    setText($('collection-message'), err.message);
    setBusy(button, false, 'Menghapus...', 'Hapus dari Koleksi');
  }
}

$('retry-btn').addEventListener('click', loadCollection);
