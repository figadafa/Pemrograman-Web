import { apiFetch } from '../js/api.js';
import { renderLayout } from '../js/layout.js';
import { requireCreator, handleAuthError } from '../js/session.js';
import { setText, setBusy, showFieldErrors } from '../js/ui.js';

const $ = (id) => document.getElementById(id);
const form = $('content-form');
const editId = new URLSearchParams(location.search).get('id');
const IDLE = 'Simpan';

const TEXT_FIELDS = [
  'title', 'category', 'creator', 'year', 'studio', 'country',
  'genre', 'total_volumes', 'duration_minutes', 'total_chapters',
];

const FIELD_ERRORS = {
  title: $('err-judul'),
  category: $('err-kategori'),
  creator: $('err-creator'),
  year: $('err-tahun'),
  thumbnail: $('err-thumb'),
};

renderLayout({ active: 'creator' });

if (requireCreator()) {
  init();
}

function init() {
  $('form-title').textContent = editId ? 'EDIT KONTEN' : 'TAMBAH KONTEN';
  $('thumb-pick-btn').addEventListener('click', () => $('thumb-input').click());
  $('thumb-input').addEventListener('change', onThumbChange);
  form.addEventListener('submit', onSubmit);

  if (editId) {
    loadForEdit();
  }
}

function clearMessages() {
  [...Object.values(FIELD_ERRORS), $('form-general'), $('form-success')]
    .forEach((el) => setText(el, ''));
}

function setPreview(url) {
  const box = $('thumb-preview');
  if (url) {
    const img = document.createElement('img');
    img.src = url;
    img.alt = 'Pratinjau sampul';
    img.className = 'w-full h-full object-cover';
    box.replaceChildren(img);
  } else {
    const placeholder = document.createElement('span');
    placeholder.className = 'w-6 h-6 rounded-full bg-surface-variant border-2 border-border';
    box.replaceChildren(placeholder);
  }
}

function onThumbChange() {
  const file = $('thumb-input').files[0];
  $('thumb-name').textContent = file ? file.name : 'Belum ada file';
  setPreview(file ? URL.createObjectURL(file) : null);
}

async function loadForEdit() {
  try {
    const body = await apiFetch(`/creator/media/${editId}`);
    const media = body.data;

    TEXT_FIELDS.forEach((name) => {
      const el = form.elements[name];
      if (el) el.value = media[name] ?? '';
    });

    $('thumb-name').textContent = media.thumbnail_url ? 'Cover saat ini' : 'Belum ada file';
    setPreview(media.thumbnail_url ?? null);
  } catch (err) {
    if (handleAuthError(err)) return;
    setText($('form-general'), err.status === 404 ? 'Konten tidak ditemukan.' : `Gagal memuat konten: ${err.message}`);
    form.querySelector('button[type="submit"]').disabled = true;
  }
}

async function onSubmit(e) {
  e.preventDefault();
  const button = form.querySelector('button[type="submit"]');
  clearMessages();

  const data = new FormData();
  TEXT_FIELDS.forEach((name) => {
    const el = form.elements[name];
    if (el) data.append(name, el.value.trim());
  });

  const file = $('thumb-input').files[0];
  if (file) data.append('thumbnail', file);

  let path = '/creator/media';
  if (editId) {
    path = `/creator/media/${editId}`;
    data.append('_method', 'PATCH'); // Laravel membaca PATCH dari field ini pada request multipart
  }

  setBusy(button, true, 'Menyimpan...', IDLE);

  try {
    const body = await apiFetch(path, { method: 'POST', body: data });

    if (editId) {
      setText($('form-success'), 'Konten berhasil disimpan.');
      setPreview(body.data?.thumbnail_url ?? null);
    } else {
      setText($('form-success'), 'Konten berhasil ditambahkan.');
      form.reset();
      $('thumb-input').value = '';
      $('thumb-name').textContent = 'Belum ada file';
      setPreview(null);
    }
  } catch (err) {
    if (handleAuthError(err)) return;
    if (err.status === 422) {
      showFieldErrors(err.data?.errors, FIELD_ERRORS, $('form-general'));
    } else {
      setText($('form-general'), err.message);
    }
  } finally {
    setBusy(button, false, 'Menyimpan...', IDLE);
  }
}
